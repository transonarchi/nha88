<?php
namespace HomeViet;

/**
 * Danh sách Nhà phố: trang lưu trữ /nha-pho/, trang Phong cách /phong-cach-nha-pho/{slug}/, shortcode page builder [townhouses],
 * thanh lọc cho khách và nút "Xem thêm". Cả 3 nơi dùng chung 1 hàm render (self::render) và 1 card (template-parts/townhouse/card.php).
 *
 * Cấu trúc:
 *   - "config" (do server tạo, ký HMAC bằng API::sign_args): số bài mỗi lần, lọc cố định (phong cách, tầng, ngang, giá), sắp xếp, bài loại trừ.
 *     Gắn vào data-config / data-sig của khối .th-list; khách không sửa được.
 *   - "visitor" (khách chọn ở thanh lọc, tham số th_style, th_floors[], th_width, th_price, th_sort): luôn được ép kiểu/whitelist,
 *     rồi gộp (AND) với config để dựng WP_Query. Khách không đưa được query tuỳ ý.
 *   - REST GET theme-api/v1/townhouses/list: nhận config + sig + page + tham số th_*, trả HTML card (lọc lại và "Xem thêm" dùng chung route này).
 *
 * Giao diện: assets/css/townhouse-list.css, assets/js/townhouse-list.js
 * Cài đặt (Theme Settings > Nhà phố): townhouse_archive_*, townhouse_filter_width_ranges, townhouse_filter_price_ranges
 */
final class Townhouse_List {

	private static $instance = null;

	const MAX_PER_PAGE = 24;
	const MAX_PAGE     = 200;

	/** Giá trị sắp xếp hợp lệ => nhãn */
	const SORTS = [
		'newest'     => 'Mới nhất',
		'price_asc'  => 'Giá thấp đến cao',
		'price_desc' => 'Giá cao đến thấp',
		'width_asc'  => 'Chiều ngang nhỏ đến lớn',
		'width_desc' => 'Chiều ngang lớn đến nhỏ',
	];

	private static $assets_localized = false;

	private function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'maybe_enqueue_assets' ], 60 );
		add_action( 'pre_get_posts', [ $this, 'lighten_main_query' ] );
		add_filter( 'posts_orderby', [ $this, 'posts_orderby' ], 10, 2 );
	}

	/* ------------------------------------------------------------------
	 * Hook
	 * ----------------------------------------------------------------*/

	/**
	 * Trang lưu trữ / Phong cách tự chạy WP_Query riêng (self::render) nên query chính chỉ cần 1 bài.
	 * Vẫn giữ để WP trả 404 đúng khi chưa có bài nào.
	 */
	public function lighten_main_query( \WP_Query $query ) {
		if ( is_admin() || ! $query->is_main_query() ) {
			return;
		}
		if ( $query->is_post_type_archive( Townhouse::POST_TYPE ) || $query->is_tax( Townhouse::TAX ) ) {
			$query->set( 'posts_per_page', 1 );
			$query->set( 'no_found_rows', true );
		}
	}

	/**
	 * Sắp xếp theo giá / chiều ngang mà bài chưa nhập giá trị (trống hoặc 0) luôn xếp cuối, cả khi tăng lẫn giảm.
	 * Chỉ chạy khi query có biến hv_th_sort (do self::build_query_args đặt).
	 */
	public function posts_orderby( $orderby, $query ) {
		$mode = $query->get( 'hv_th_sort' );
		if ( ! in_array( $mode, [ 'price_asc', 'price_desc', 'width_asc', 'width_desc' ], true ) ) {
			return $orderby;
		}
		global $wpdb;

		$key = ( 0 === strpos( $mode, 'price' ) ) ? '_th_price' : '_th_width';
		$dir = ( '_desc' === substr( $mode, -5 ) ) ? 'DESC' : 'ASC';

		$expr = $wpdb->prepare(
			"NULLIF(CAST((SELECT pm.meta_value FROM {$wpdb->postmeta} pm WHERE pm.post_id = {$wpdb->posts}.ID AND pm.meta_key = %s LIMIT 1) AS DECIMAL(14,1)), 0)",
			$key
		);

		return "({$expr} IS NULL) ASC, {$expr} {$dir}, {$wpdb->posts}.post_date DESC, {$wpdb->posts}.ID DESC";
	}

	/* ------------------------------------------------------------------
	 * Assets
	 * ----------------------------------------------------------------*/

	public function maybe_enqueue_assets() {
		if ( is_post_type_archive( Townhouse::POST_TYPE ) || is_tax( Townhouse::TAX ) ) {
			self::enqueue_assets();
			return;
		}
		// Trang có shortcode [townhouses] (page builder lưu shortcode vào post_content).
		if ( is_singular() ) {
			$post = get_queried_object();
			if ( $post instanceof \WP_Post && has_shortcode( $post->post_content, 'townhouses' ) ) {
				self::enqueue_assets();
			}
		}
	}

	/** Gọi được cả lúc đang render (shortcode đặt ở nơi has_shortcode không thấy); style/script enqueue muộn sẽ in ở footer. */
	public static function enqueue_assets() {
		$css = THEME_DIR . '/assets/css/townhouse-list.css';
		$js  = THEME_DIR . '/assets/js/townhouse-list.js';

		wp_enqueue_style( 'hv-townhouse-list', THEME_URI . '/assets/css/townhouse-list.css', [ 'TranSon' ], file_exists( $css ) ? filemtime( $css ) : null );
		wp_enqueue_script( 'hv-townhouse-list', THEME_URI . '/assets/js/townhouse-list.js', [], file_exists( $js ) ? filemtime( $js ) : null, true );

		if ( ! self::$assets_localized ) {
			self::$assets_localized = true;
			wp_localize_script( 'hv-townhouse-list', 'HVTownhouseList', [
				'endpoint'  => esc_url_raw( rest_url( 'theme-api/v1/townhouses/list' ) ),
				'errorText' => 'Chưa tải được danh sách, vui lòng thử lại.',
				'loadedText' => 'Đã cập nhật danh sách.',
				'emptyText' => 'Không có nhà phố phù hợp với bộ lọc.',
			] );
		}
	}

	/* ------------------------------------------------------------------
	 * Cấu hình, lọc, query
	 * ----------------------------------------------------------------*/

	/** Chuẩn hoá config về đúng kiểu/giới hạn. Dùng cho cả config từ shortcode lẫn config khách gửi lại (đã qua kiểm tra chữ ký). */
	public static function normalize_config( $raw ) {
		$raw = is_array( $raw ) ? $raw : [];

		$per_page = (int) ( $raw['per_page'] ?? 9 );
		$per_page = max( 1, min( self::MAX_PER_PAGE, $per_page ) );

		$style = [];
		foreach ( (array) ( $raw['style'] ?? [] ) as $id ) {
			$id = (int) $id;
			if ( $id > 0 ) {
				$style[] = $id;
			}
		}

		$floors = [];
		foreach ( (array) ( $raw['floors'] ?? [] ) as $f ) {
			$f = (int) $f;
			if ( Townhouse::is_valid_floor( $f ) ) {
				$floors[] = $f;
			}
		}

		$orderby = (string) ( $raw['orderby'] ?? 'newest' );
		if ( ! isset( self::SORTS[ $orderby ] ) ) {
			$orderby = 'newest';
		}

		return [
			'per_page'  => $per_page,
			'style'     => array_values( array_unique( $style ) ),
			'floors'    => array_values( array_unique( $floors ) ),
			'width_min' => max( 0.0, round( (float) ( $raw['width_min'] ?? 0 ), 1 ) ),
			'width_max' => max( 0.0, round( (float) ( $raw['width_max'] ?? 0 ), 1 ) ),
			'price_min' => max( 0, (int) round( (float) ( $raw['price_min'] ?? 0 ) ) ),
			'price_max' => max( 0, (int) round( (float) ( $raw['price_max'] ?? 0 ) ) ),
			'orderby'   => $orderby,
			'exclude'   => max( 0, (int) ( $raw['exclude'] ?? 0 ) ),
		];
	}

	/** "5-7" => [5.0, 7.0]; "-5" => [0, 5.0]; "7-" => [7.0, 0]. Không hợp lệ => null. 0 nghĩa là không giới hạn. */
	private static function parse_range( $value ) {
		if ( ! is_string( $value ) || ! preg_match( '/^(\d{0,12}(?:\.\d)?)-(\d{0,12}(?:\.\d)?)$/', $value, $m ) ) {
			return null;
		}
		if ( '' === $m[1] && '' === $m[2] ) {
			return null;
		}
		return [ (float) $m[1], (float) $m[2] ];
	}

	/**
	 * Đọc lựa chọn của khách từ $_GET hoặc tham số REST. Chỉ nhận các khoá th_*, mọi giá trị đều được whitelist/ép kiểu.
	 *
	 * @return array{style:int[], style_slug:string, floors:int[], width:string, price:string, sort:string}
	 */
	public static function visitor_from_request( $src ) {
		$src = is_array( $src ) ? wp_unslash( $src ) : [];

		$style_slug = '';
		$style_ids  = [];
		if ( isset( $src['th_style'] ) && is_string( $src['th_style'] ) && '' !== $src['th_style'] ) {
			$term = get_term_by( 'slug', sanitize_title( $src['th_style'] ), Townhouse::TAX );
			if ( $term && ! is_wp_error( $term ) ) {
				$style_ids  = [ (int) $term->term_id ];
				$style_slug = $term->slug;
			}
		}

		$floors = [];
		if ( isset( $src['th_floors'] ) ) {
			foreach ( (array) $src['th_floors'] as $f ) {
				$f = is_scalar( $f ) ? (int) $f : 0;
				if ( Townhouse::is_valid_floor( $f ) ) {
					$floors[] = $f;
				}
			}
		}

		$width = ( isset( $src['th_width'] ) && is_string( $src['th_width'] ) && self::parse_range( $src['th_width'] ) ) ? $src['th_width'] : '';
		$price = ( isset( $src['th_price'] ) && is_string( $src['th_price'] ) && self::parse_range( $src['th_price'] ) ) ? $src['th_price'] : '';

		$sort = ( isset( $src['th_sort'] ) && is_string( $src['th_sort'] ) && isset( self::SORTS[ $src['th_sort'] ] ) ) ? $src['th_sort'] : '';

		return [
			'style'      => $style_ids,
			'style_slug' => $style_slug,
			'floors'     => array_values( array_unique( $floors ) ),
			'width'      => $width,
			'price'      => $price,
			'sort'       => $sort,
		];
	}

	/** Gộp lọc cố định (config) với lựa chọn của khách: giao (AND) giữa các nhóm và với config. */
	private static function effective_filters( array $config, array $visitor ) {
		$impossible = false;

		$style = $config['style'];
		if ( ! empty( $visitor['style'] ) ) {
			$style = empty( $style ) ? $visitor['style'] : array_values( array_intersect( $visitor['style'], $style ) );
			if ( empty( $style ) ) {
				$impossible = true;
			}
		}

		$floors = $config['floors'];
		if ( ! empty( $visitor['floors'] ) ) {
			$floors = empty( $floors ) ? $visitor['floors'] : array_values( array_intersect( $visitor['floors'], $floors ) );
			if ( empty( $floors ) ) {
				$impossible = true;
			}
		}

		$wmin = $config['width_min'];
		$wmax = $config['width_max'];
		if ( $visitor['width'] ) {
			[ $vmin, $vmax ] = self::parse_range( $visitor['width'] );
			$wmin = max( $wmin, round( $vmin, 1 ) );
			$wmax = ( $wmax > 0 && $vmax > 0 ) ? min( $wmax, round( $vmax, 1 ) ) : max( $wmax, round( $vmax, 1 ) );
		}

		$pmin = $config['price_min'];
		$pmax = $config['price_max'];
		if ( $visitor['price'] ) {
			[ $vmin, $vmax ] = self::parse_range( $visitor['price'] );
			$pmin = max( $pmin, (int) round( $vmin ) );
			$pmax = ( $pmax > 0 && $vmax > 0 ) ? min( $pmax, (int) round( $vmax ) ) : max( $pmax, (int) round( $vmax ) );
		}

		if ( ( $wmax > 0 && $wmin > $wmax ) || ( $pmax > 0 && $pmin > $pmax ) ) {
			$impossible = true;
		}

		return [
			'style'      => $style,
			'floors'     => $floors,
			'width_min'  => $wmin,
			'width_max'  => $wmax,
			'price_min'  => $pmin,
			'price_max'  => $pmax,
			'orderby'    => $visitor['sort'] ?: $config['orderby'],
			'impossible' => $impossible,
		];
	}

	/** Dựng tham số WP_Query từ config + lựa chọn của khách. */
	public static function build_query_args( array $config, array $visitor, $paged = 1 ) {
		$f = self::effective_filters( $config, $visitor );

		$args = [
			'post_type'           => Townhouse::POST_TYPE,
			'post_status'         => 'publish',
			'posts_per_page'      => $config['per_page'],
			'paged'               => max( 1, min( self::MAX_PAGE, (int) $paged ) ),
			'ignore_sticky_posts' => true,
			'orderby'             => [ 'date' => 'DESC', 'ID' => 'DESC' ],
		];

		if ( in_array( $f['orderby'], [ 'price_asc', 'price_desc', 'width_asc', 'width_desc' ], true ) ) {
			$args['hv_th_sort'] = $f['orderby']; // xử lý ở posts_orderby()
		}

		if ( $config['exclude'] ) {
			$args['post__not_in'] = [ $config['exclude'] ];
		}

		if ( $f['impossible'] ) {
			$args['post__in'] = [ 0 ]; // không bài nào thoả
			return $args;
		}

		if ( ! empty( $f['style'] ) ) {
			$args['tax_query'] = [ [
				'taxonomy'         => Townhouse::TAX,
				'field'            => 'term_id',
				'terms'            => $f['style'],
				'include_children' => false,
			] ];
		}

		$meta = [];
		if ( ! empty( $f['floors'] ) ) {
			$meta[] = [ 'key' => '_th_floors', 'value' => $f['floors'], 'compare' => 'IN', 'type' => 'NUMERIC' ];
		}
		if ( $f['width_min'] > 0 || $f['width_max'] > 0 ) {
			$meta[] = self::range_clause( '_th_width', $f['width_min'], $f['width_max'], 'DECIMAL(10,1)' );
		}
		if ( $f['price_min'] > 0 || $f['price_max'] > 0 ) {
			$meta[] = self::range_clause( '_th_price', $f['price_min'], $f['price_max'], 'NUMERIC' );
		}
		if ( ! empty( $meta ) ) {
			$args['meta_query'] = array_merge( [ 'relation' => 'AND' ], $meta );
		}

		return $args;
	}

	private static function range_clause( $key, $min, $max, $type ) {
		if ( $min > 0 && $max > 0 ) {
			return [ 'key' => $key, 'value' => [ $min, $max ], 'compare' => 'BETWEEN', 'type' => $type ];
		}
		if ( $min > 0 ) {
			return [ 'key' => $key, 'value' => $min, 'compare' => '>=', 'type' => $type ];
		}
		return [ 'key' => $key, 'value' => $max, 'compare' => '<=', 'type' => $type ];
	}

	/* ------------------------------------------------------------------
	 * Khoảng lọc (Theme Settings > Nhà phố)
	 * ----------------------------------------------------------------*/

	/**
	 * @param string $kind 'width' | 'price'
	 * @return array<int,array{label:string,value:string}> value có dạng "5-7", "-5", "7-"
	 */
	public static function get_ranges( $kind ) {
		$rows = fw_get_db_settings_option( 'width' === $kind ? 'townhouse_filter_width_ranges' : 'townhouse_filter_price_ranges', [] );
		$out  = [];

		if ( ! is_array( $rows ) ) {
			return $out;
		}

		foreach ( $rows as $row ) {
			if ( ! is_array( $row ) ) {
				continue;
			}
			$from = self::clean_number( $row['from'] ?? '', 'width' === $kind );
			$to   = self::clean_number( $row['to'] ?? '', 'width' === $kind );
			if ( '' === $from && '' === $to ) {
				continue;
			}
			$label = trim( (string) ( $row['label'] ?? '' ) );
			if ( '' === $label ) {
				continue;
			}
			$out[] = [ 'label' => $label, 'value' => $from . '-' . $to ];
		}

		return $out;
	}

	/** "5,5" / "5.5" => "5.5"; "120000000" => "120000000"; không phải số hoặc <= 0 => "" */
	private static function clean_number( $value, $decimal ) {
		$value = str_replace( ',', '.', trim( (string) $value ) );
		if ( '' === $value || ! is_numeric( $value ) || (float) $value <= 0 ) {
			return '';
		}
		if ( $decimal ) {
			$value = rtrim( rtrim( number_format( round( (float) $value, 1 ), 1, '.', '' ), '0' ), '.' );
		} else {
			$value = (string) (int) round( (float) $value );
		}
		return $value;
	}

	/* ------------------------------------------------------------------
	 * Render
	 * ----------------------------------------------------------------*/

	/** In các card của 1 WP_Query (dùng chung cho lần hiển thị đầu và REST). */
	public static function render_cards( \WP_Query $query, $eager_count = 0 ) {
		$i = 0;
		while ( $query->have_posts() ) {
			$query->the_post();
			get_template_part( 'template-parts/townhouse/card', null, [ 'eager' => $i < $eager_count ] );
			$i++;
		}
		wp_reset_postdata();
	}

	/**
	 * In khối danh sách đầy đủ: thanh lọc (tuỳ chọn) + lưới card + nút Xem thêm.
	 *
	 * @param array $config  Đã qua normalize_config().
	 * @param array $visitor Kết quả visitor_from_request() (hoặc rỗng).
	 * @param array $opts    cols_d (2-4), cols_m (1-2), show_more, show_filter, url_sync, form_action, hide_style
	 */
	public static function render( array $config, array $visitor, array $opts = [] ) {
		$opts = wp_parse_args( $opts, [
			'cols_d'      => 3,
			'cols_m'      => 1,
			'show_more'   => true,
			'show_filter' => false,
			'url_sync'    => false,
			'form_action' => '',
			'hide_style'  => false,
		] );
		$opts['cols_d'] = in_array( (int) $opts['cols_d'], [ 2, 3, 4 ], true ) ? (int) $opts['cols_d'] : 3;
		$opts['cols_m'] = in_array( (int) $opts['cols_m'], [ 1, 2 ], true ) ? (int) $opts['cols_m'] : 1;

		$visitor = wp_parse_args( $visitor, self::visitor_from_request( [] ) );

		self::enqueue_assets();

		$query = new \WP_Query( self::build_query_args( $config, $visitor, 1 ) );
		$pages = (int) $query->max_num_pages;
		$sig   = API::sign_args( $config );

		$classes = 'th-list th-cols-d-' . $opts['cols_d'] . ' th-cols-m-' . $opts['cols_m'];
		?>
		<div class="<?php echo esc_attr( $classes ); ?>"
			data-th-list
			data-config="<?php echo esc_attr( wp_json_encode( $config ) ); ?>"
			data-sig="<?php echo esc_attr( $sig ); ?>"
			data-page="1"
			data-pages="<?php echo esc_attr( $pages ); ?>"
			data-url-sync="<?php echo $opts['url_sync'] ? '1' : '0'; ?>">

			<?php
			if ( $opts['show_filter'] ) {
				self::render_filter_bar( $config, $visitor, $opts );
			}
			?>

			<div class="th-list__status visually-hidden" role="status" aria-live="polite"></div>

			<div class="th-list__grid">
				<?php self::render_cards( $query, $opts['cols_d'] ); ?>
			</div>

			<p class="th-list__empty"<?php echo $query->have_posts() ? ' hidden' : ''; ?>>Không có nhà phố phù hợp với bộ lọc.</p>

			<?php if ( $opts['show_more'] ) : ?>
			<div class="th-list__more"<?php echo ( $pages > 1 ) ? '' : ' hidden'; ?>>
				<div class="load-bar"><div class="loaded-bar" style="width: <?php echo esc_attr( $pages > 0 ? round( 100 / $pages, 2 ) : 100 ); ?>%;"><div class="loaded-num"><div><span class="loaded-page">1</span>/<span class="loaded-pages"><?php echo esc_html( $pages ); ?></span></div></div></div></div>
				<button class="th-list__more-btn" type="button">Xem thêm</button>
			</div>
			<?php endif; ?>
		</div>
		<?php
	}

	private static function render_filter_bar( array $config, array $visitor, array $opts ) {
		// Phong cách: tất cả hoặc chỉ những phong cách config cho phép
		$styles = [];
		if ( ! $opts['hide_style'] ) {
			$term_args = [ 'taxonomy' => Townhouse::TAX, 'hide_empty' => true, 'orderby' => 'name' ];
			if ( ! empty( $config['style'] ) ) {
				$term_args['include'] = $config['style'];
			}
			$found = get_terms( $term_args );
			$styles = is_array( $found ) ? $found : [];
		}

		$floor_options = Townhouse::get_floor_options();
		$floors        = ! empty( $config['floors'] ) ? array_values( array_intersect( $floor_options, $config['floors'] ) ) : $floor_options;

		$width_ranges = self::get_ranges( 'width' );
		$price_ranges = self::get_ranges( 'price' );

		$has_filter = ! empty( $visitor['style'] ) || ! empty( $visitor['floors'] ) || $visitor['width'] || $visitor['price'] || $visitor['sort'];

		$uid = wp_unique_id( 'thf-' );
		?>
		<form class="th-filter" method="get" action="<?php echo esc_url( $opts['form_action'] ); ?>" data-th-filter>

			<?php if ( count( $styles ) > 1 ) : ?>
			<fieldset class="th-filter__group">
				<legend>Phong cách</legend>
				<div class="th-filter__chips">
					<label class="th-chip"><input type="radio" name="th_style" value=""<?php checked( $visitor['style_slug'], '' ); ?>><span>Tất cả</span></label>
					<?php foreach ( $styles as $term ) : ?>
					<label class="th-chip"><input type="radio" name="th_style" value="<?php echo esc_attr( $term->slug ); ?>"<?php checked( $visitor['style_slug'], $term->slug ); ?>><span><?php echo esc_html( $term->name ); ?></span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<?php endif; ?>

			<?php if ( count( $floors ) > 1 ) : ?>
			<fieldset class="th-filter__group">
				<legend>Số tầng</legend>
				<div class="th-filter__chips">
					<?php foreach ( $floors as $n ) : ?>
					<label class="th-chip"><input type="checkbox" name="th_floors[]" value="<?php echo esc_attr( $n ); ?>"<?php checked( in_array( $n, $visitor['floors'], true ) ); ?>><span><?php echo esc_html( $n ); ?> tầng</span></label>
					<?php endforeach; ?>
				</div>
			</fieldset>
			<?php endif; ?>

			<?php if ( ! empty( $width_ranges ) ) : ?>
			<div class="th-filter__group th-filter__group--select">
				<label for="<?php echo esc_attr( $uid ); ?>-width">Chiều ngang</label>
				<select id="<?php echo esc_attr( $uid ); ?>-width" name="th_width">
					<option value="">Tất cả</option>
					<?php foreach ( $width_ranges as $r ) : ?>
					<option value="<?php echo esc_attr( $r['value'] ); ?>"<?php selected( $visitor['width'], $r['value'] ); ?>><?php echo esc_html( $r['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>

			<?php if ( ! empty( $price_ranges ) ) : ?>
			<div class="th-filter__group th-filter__group--select">
				<label for="<?php echo esc_attr( $uid ); ?>-price">Thiết kế trọn gói</label>
				<select id="<?php echo esc_attr( $uid ); ?>-price" name="th_price">
					<option value="">Tất cả</option>
					<?php foreach ( $price_ranges as $r ) : ?>
					<option value="<?php echo esc_attr( $r['value'] ); ?>"<?php selected( $visitor['price'], $r['value'] ); ?>><?php echo esc_html( $r['label'] ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
			<?php endif; ?>

			<div class="th-filter__actions">
				<button type="submit" class="th-filter__submit">Lọc</button>
				<a class="th-filter__reset" href="<?php echo esc_url( $opts['form_action'] ?: '#' ); ?>"<?php echo $has_filter ? '' : ' hidden'; ?>>Xóa lọc</a>
			</div>

			<div class="th-filter__group th-filter__group--select th-filter__group--sort">
				<label for="<?php echo esc_attr( $uid ); ?>-sort">Sắp xếp</label>
				<select id="<?php echo esc_attr( $uid ); ?>-sort" name="th_sort">
					<?php foreach ( self::SORTS as $value => $label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>"<?php selected( $visitor['sort'] ?: $config['orderby'], $value ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</div>
		</form>
		<?php
	}

	/* ------------------------------------------------------------------
	 * Shortcode page builder [townhouses] (framework-customizations/extensions/shortcodes/shortcodes/townhouses)
	 * ----------------------------------------------------------------*/

	public static function render_shortcode( array $atts ) {
		$floors = [];
		foreach ( (array) ( $atts['floors'] ?? [] ) as $f ) {
			$floors[] = (int) $f;
		}

		$config = self::normalize_config( [
			'per_page'  => $atts['per_page'] ?? 9,
			'style'     => $atts['styles'] ?? [],
			'floors'    => $floors,
			'width_min' => str_replace( ',', '.', (string) ( $atts['width_min'] ?? '' ) ),
			'width_max' => str_replace( ',', '.', (string) ( $atts['width_max'] ?? '' ) ),
			'price_min' => $atts['price_min'] ?? 0,
			'price_max' => $atts['price_max'] ?? 0,
			'orderby'   => $atts['orderby'] ?? 'newest',
			// Đang ở trang chi tiết Nhà phố thì không gợi ý lại chính bài đó
			'exclude'   => is_singular( Townhouse::POST_TYPE ) ? get_the_ID() : 0,
		] );

		echo '<div class="fw-shortcode-townhouses">';
		self::render( $config, [], [
			'cols_d'      => (int) ( $atts['cols_d'] ?? 3 ),
			'cols_m'      => (int) ( $atts['cols_m'] ?? 1 ),
			'show_more'   => 'no' !== ( $atts['show_more'] ?? 'yes' ),
			'show_filter' => 'yes' === ( $atts['show_filter'] ?? 'no' ),
			'url_sync'    => false, // 1 trang có thể có nhiều shortcode, không ghi trạng thái lọc lên URL
			'form_action' => '',
		] );
		echo '</div>';
	}

	/* ------------------------------------------------------------------
	 * Trang lưu trữ /nha-pho/ và trang Phong cách
	 * ----------------------------------------------------------------*/

	public static function render_archive() {
		$is_tax   = is_tax( Townhouse::TAX );
		$term     = $is_tax ? get_queried_object() : null;
		$per_page = (int) fw_get_db_settings_option( 'townhouse_archive_per_page', 12 );
		$cols     = (int) fw_get_db_settings_option( 'townhouse_archive_columns', 3 );

		$config = self::normalize_config( [
			'per_page' => $per_page > 0 ? $per_page : 12,
			'style'    => ( $term instanceof \WP_Term ) ? [ $term->term_id ] : [],
		] );

		$heading = $term instanceof \WP_Term
			? $term->name
			: trim( (string) fw_get_db_settings_option( 'townhouse_archive_heading', 'Nhà phố' ) );

		$action = $term instanceof \WP_Term ? get_term_link( $term ) : get_post_type_archive_link( Townhouse::POST_TYPE );

		?>
		<div class="th-archive container-xxl">
			<?php if ( '' !== $heading ) : ?>
			<h1 id="entry-heading" class="text-center h3 py-3 m-0"><?php echo esc_html( $heading ); ?></h1>
			<?php endif; ?>
			<?php
			self::render( $config, self::visitor_from_request( $_GET ), [ // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- chỉ đọc bộ lọc công khai, đã whitelist trong visitor_from_request()
				'cols_d'      => $cols,
				'cols_m'      => 1,
				'show_more'   => true,
				'show_filter' => true,
				'url_sync'    => true,
				'form_action' => is_wp_error( $action ) ? '' : $action,
				'hide_style'  => $term instanceof \WP_Term, // trang Phong cách đã cố định phong cách
			] );
			?>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------
	 * REST: lọc lại / Xem thêm
	 * ----------------------------------------------------------------*/

	public function register_routes() {
		register_rest_route( 'theme-api/v1', '/townhouses/list', [
			'methods'             => \WP_REST_Server::READABLE, // GET
			'callback'            => [ $this, 'handle_list' ],
			'permission_callback' => '__return_true', // dữ liệu công khai; config được ký HMAC, tham số khách được whitelist
		] );
	}

	public function handle_list( \WP_REST_Request $request ) {
		$raw_config = json_decode( (string) $request->get_param( 'config' ), true );
		$sig        = (string) $request->get_param( 'sig' );

		if ( ! API::verify_args( $raw_config, $sig ) ) {
			return new \WP_REST_Response( [ 'code' => 0, 'msg' => 'Yêu cầu không hợp lệ.' ], 403 );
		}

		$config  = self::normalize_config( $raw_config );
		$visitor = self::visitor_from_request( $request->get_params() );
		$page    = max( 1, min( self::MAX_PAGE, (int) $request->get_param( 'page' ) ) );

		$query = new \WP_Query( self::build_query_args( $config, $visitor, $page ) );

		ob_start();
		self::render_cards( $query, 0 );
		$html = ob_get_clean();

		return rest_ensure_response( [
			'code'  => 1,
			'html'  => $html,
			'page'  => $page,
			'pages' => (int) $query->max_num_pages,
			'found' => (int) $query->found_posts,
		] );
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self;
		}
		return self::$instance;
	}
}
Townhouse_List::instance();
