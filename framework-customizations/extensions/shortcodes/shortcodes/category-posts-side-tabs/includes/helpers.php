<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Helper của [category_posts_side_tabs].
 *
 * Shortcode này không render lại view của shortcode lẻ (category_posts, interiors…) như category-posts-tabs
 * vì cần card riêng. Thay vào đó dựng WP_Query từ CHÍNH định nghĩa option lọc của shortcode lẻ:
 *  - multi-select population=taxonomy, key KHÔNG kết thúc "_exclude" → lọc IN theo taxonomy 'source'
 *  - key kết thúc "_exclude"                                        → lọc NOT IN
 *  - number / per_page                                              → số bài
 * Nhờ vậy loại bài mới thêm vào category-posts-tabs/includes/sources.php dùng được ngay, không phải sửa ở đây.
 */

if ( ! function_exists( 'hv_cpst_taxonomy_filters' ) ) :

	/**
	 * Các option lọc theo taxonomy của 1 loại bài.
	 *
	 * @param string $post_type
	 * @param string $shortcode_tag  Tag shortcode lẻ (xem hv_cpt_sources())
	 * @return array key option => [ 'taxonomy' => ..., 'exclude' => bool ]
	 */
	function hv_cpst_taxonomy_filters( $post_type, $shortcode_tag ) {
		$filters = array();

		foreach ( hv_cpt_source_options( $shortcode_tag ) as $key => $def ) {
			if ( ! is_array( $def ) || 'multi-select' !== fw_akg( 'type', $def ) || 'taxonomy' !== fw_akg( 'population', $def ) ) {
				continue;
			}

			$taxonomy = (string) fw_akg( 'source', $def, '' );
			if ( '' === $taxonomy || ! taxonomy_exists( $taxonomy ) || ! is_object_in_taxonomy( $post_type, $taxonomy ) ) {
				continue;
			}

			// Riêng shortcode Kiến trúc (category_posts): "Địa điểm" chỉ là nhãn hiển thị đè lên card, không phải bộ lọc
			if ( 'post' === $post_type && 'location' === $key ) {
				continue;
			}

			$filters[ $key ] = array(
				'taxonomy' => $taxonomy,
				'exclude'  => '_exclude' === substr( $key, -8 ),
			);
		}

		return $filters;
	}

	/**
	 * WP_Query args cho 1 tab.
	 *
	 * @param string $post_type
	 * @param array  $atts      Bộ lọc của tab (giá trị option của shortcode lẻ)
	 * @param array  $filters   Kết quả hv_cpst_taxonomy_filters()
	 * @return array
	 */
	function hv_cpst_query_args( $post_type, $atts, $filters ) {
		$number = 6;
		foreach ( array( 'number', 'per_page' ) as $key ) {
			if ( ! empty( $atts[ $key ] ) ) {
				$number = (int) $atts[ $key ];
				break;
			}
		}
		$number = max( 1, min( 24, $number ) ); // chặn số quá lớn làm nặng trang

		$args = array(
			'post_type'           => $post_type,
			'post_status'         => 'publish',
			'posts_per_page'      => $number,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true, // không phân trang → bỏ câu đếm SQL_CALC_FOUND_ROWS
		);

		$tax_query = array();
		foreach ( $filters as $key => $filter ) {
			$terms = empty( $atts[ $key ] ) ? array() : array_values( array_filter( array_map( 'absint', (array) $atts[ $key ] ) ) );
			if ( ! $terms ) {
				continue;
			}

			$tax_query[] = array(
				'taxonomy' => $filter['taxonomy'],
				'field'    => 'term_id',
				'terms'    => $terms,
				'operator' => $filter['exclude'] ? 'NOT IN' : 'IN',
			);
		}

		if ( $tax_query ) {
			$tax_query['relation'] = 'AND';
			$args['tax_query']     = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery
		}

		// Đang xem chi tiết 1 bài cùng loại → không lặp lại chính bài đó
		if ( is_singular( $post_type ) ) {
			$args['post__not_in'] = array( get_the_ID() );
		}

		return $args;
	}

	/**
	 * Taxonomy dùng làm nhãn phân loại trên card: bộ lọc IN đầu tiên, bỏ qua địa điểm / phân khúc.
	 *
	 * @param array $filters
	 * @return string
	 */
	function hv_cpst_label_taxonomy( $filters ) {
		foreach ( $filters as $filter ) {
			if ( ! $filter['exclude'] && ! in_array( $filter['taxonomy'], array( 'location', 'segment' ), true ) ) {
				return $filter['taxonomy'];
			}
		}

		return '';
	}

	/**
	 * Tên term đầu tiên của bài trong 1 taxonomy (term cache đã được WP_Query nạp sẵn → không thêm query).
	 *
	 * @param int    $post_id
	 * @param string $taxonomy
	 * @return string
	 */
	function hv_cpst_first_term_name( $post_id, $taxonomy ) {
		if ( '' === $taxonomy ) {
			return '';
		}

		$terms = get_the_terms( $post_id, $taxonomy );

		return ( $terms && ! is_wp_error( $terms ) ) ? $terms[0]->name : '';
	}

endif;
