<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Danh sách loại bài dùng được trong shortcode [category_posts_tabs].
 *
 * Mỗi loại ánh xạ tới shortcode lẻ đang có của loại đó:
 *  - Option lọc của tab = options.php của shortcode lẻ (lấy động).
 *  - Nội dung tab       = views/view.php của shortcode lẻ (render lại y nguyên: card, popup, "Xem thêm").
 * → Thêm loại mới chỉ cần thêm 1 dòng ở đây (với điều kiện loại đó đã có shortcode lẻ).
 *
 * @return array post_type => [ 'label' => nhãn hiển thị, 'shortcode' => tag shortcode lẻ ]
 */
if ( ! function_exists( 'hv_cpt_sources' ) ) {
	function hv_cpt_sources() {
		return array(
			'post'          => array( 'label' => 'Kiến trúc',        'shortcode' => 'category_posts' ),
			'interior'      => array( 'label' => 'Nội thất',         'shortcode' => 'interiors' ),
			'construction'  => array( 'label' => 'Thi công',         'shortcode' => 'constructions' ),
			'interior_part' => array( 'label' => 'Dự án nội thất',   'shortcode' => 'interior_parts' ),
			'portfolio'     => array( 'label' => 'Dự án kiến trúc',  'shortcode' => 'portfolios' ),
			'furniture'     => array( 'label' => 'Sofa',             'shortcode' => 'furnitures' ),
			'giuong'        => array( 'label' => 'Giường ngủ',       'shortcode' => 'giuongs' ),
			'banan'         => array( 'label' => 'Bàn ăn',           'shortcode' => 'banans' ),
		);
	}
}

/**
 * Option lọc của một shortcode lẻ, đã bỏ container (tab/box) và bỏ các option không hợp với tab
 * (tiêu đề/ID/class riêng của khối – trong tab thì tiêu đề chính là tên tab).
 *
 * @param string $shortcode_tag
 * @return array
 */
if ( ! function_exists( 'hv_cpt_source_options' ) ) {
	function hv_cpt_source_options( $shortcode_tag ) {
		$ext = fw_ext( 'shortcodes' );
		if ( ! $ext ) {
			return array();
		}

		$shortcode = $ext->get_shortcode( $shortcode_tag );
		if ( ! $shortcode || ! is_array( $shortcode->get_options() ) ) {
			return array();
		}

		$options = fw_extract_only_options( $shortcode->get_options() );
		unset( $options['title'], $options['html_id'], $options['html_class'] );

		return $options;
	}
}
