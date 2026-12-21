<?php
/**
 * Danh sách bài Sofa / Giường / Bàn ăn của shortcode page builder furnitures / giuongs / banans.
 * Trước đây là 3 file views/view.php chép y hệt, chỉ khác tên loại.
 *
 * Cách gọi (trong framework-customizations/extensions/shortcodes/shortcodes/{type}s/views/view.php):
 *   get_template_part( 'template-parts/product/shortcode', null, array( 'type' => 'giuong', 'atts' => $atts ) );
 *
 * Option của shortcode (per_page, {type}_cats, {type}_cats_exclude): inc/products/options-shortcode.php
 */
$type = isset( $args['type'] ) ? (string) $args['type'] : '';
if ( ! \HomeViet\Products::exists( $type ) ) {
	return;
}
$atts = isset( $args['atts'] ) ? (array) $args['atts'] : array();

$per_page = !empty($atts['per_page']) ? intval($atts['per_page']) : 8;

// Đang ở trang chi tiết cùng loại thì không hiện lại chính bài đó
$current_id = (is_singular($type))?get_the_ID():0;

?>
<div class="fw-shortcode-<?=esc_attr($type)?>s">
<?php

	$query_args = [
		'post_type' => $type,
		'posts_per_page' => $per_page,
		'post_status' => 'publish'
	];

	$tax_query = [];

	if ( ! empty( $atts[$type.'_cats'] ) ) {
		$tax_query[$type.'_cat'] = [
			'taxonomy' => $type.'_cat',
			'field' => 'term_id',
			'terms' => $atts[$type.'_cats']
		];
	}

	if ( ! empty( $atts[$type.'_cats_exclude'] ) ) {
		$tax_query[$type.'_cat_not_in'] = [
			'taxonomy' => $type.'_cat',
			'field' => 'term_id',
			'terms' => $atts[$type.'_cats_exclude'],
			'operator' => 'NOT IN',
		];
	}

	if($tax_query) {
		$query_args['tax_query'] = $tax_query;
	}

	if($current_id) {
		$query_args['post__not_in'] = [$current_id];
	}

	$query = new \WP_Query($query_args);

	\HomeViet\Template_Tags::product_type_list($query, $type);

	?>
</div>
