<?php
get_header();

global $wp_query;

/**
 * index.php là template dự phòng cho mọi trang danh sách KHÔNG có template riêng, gồm:
 *  - Trang lưu trữ CPT có has_archive: /sofa/, /giuong/, /banan/, /noi-that/, /thi-cong/
 *  - Trang taxonomy chưa có taxonomy-*.php: /loai-sofa/…, /loai-giuong/…, /loai-ban-an/…
 * Trước đây luôn gọi exteriors() → mọi loại đều hiện bằng loop Kiến trúc (post-loop.php),
 * "Xem thêm" cũng gọi REST của posts. Giờ chọn đúng hàm danh sách (và loop) theo post type của trang.
 */
$hv_list_renderers = array(
	'post'          => 'exteriors',
	'interior'      => 'interiors',
	'construction'  => 'constructions',
	'interior_part' => 'interior_parts',
	'portfolio'     => 'portfolios',
	'project'       => 'projects',
	'cproject'      => 'cprojects',
);

$hv_post_type = 'post';

if ( is_post_type_archive() ) {
	$hv_post_type = get_query_var( 'post_type' );
	if ( is_array( $hv_post_type ) ) {
		$hv_post_type = reset( $hv_post_type );
	}
} elseif ( is_tax() ) {
	// Taxonomy chỉ gắn với đúng 1 post type thì dùng post type đó (vd. furniture_cat → furniture)
	$hv_taxonomy = get_taxonomy( get_queried_object()->taxonomy );
	if ( $hv_taxonomy && 1 === count( (array) $hv_taxonomy->object_type ) ) {
		$hv_post_type = reset( $hv_taxonomy->object_type );
	}
}

if ( \HomeViet\Products::exists( $hv_post_type ) ) {
	// Sofa, Giường ngủ, Bàn ăn: 1 hàm danh sách chung (danh sách loại ở inc/class-products.php)
	\HomeViet\Template_Tags::product_type_list( $wp_query, $hv_post_type );
} else {
	$hv_renderer = isset( $hv_list_renderers[ $hv_post_type ] ) ? $hv_list_renderers[ $hv_post_type ] : 'exteriors';
	\HomeViet\Template_Tags::$hv_renderer( $wp_query );
}

get_footer();