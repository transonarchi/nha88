<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [category_posts_side_tabs] hoặc lúc render shortcode.
 *
 * Chuyển tab dùng Tab API của Bootstrap (data-bs-toggle="tab", có sẵn phím mũi tên).
 * Lưới là masonry Isotope của loop (khởi tạo trong assets/js/main.js) → script cần 'isotope' + 'imagesloaded'
 * để dựng layout lần đầu mở mỗi tab. Các handle này đã register ở inc/class-assets.php.
 */

$hv_cpst_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/category-posts-side-tabs' );
$hv_cpst_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/category-posts-side-tabs' );

wp_enqueue_style(
	'hv-category-posts-side-tabs',
	$hv_cpst_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_cpst_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-category-posts-side-tabs',
	$hv_cpst_uri . '/static/js/scripts.js',
	array( 'jquery', 'bootstrap', 'imagesloaded', 'isotope' ),
	filemtime( $hv_cpst_dir . '/static/js/scripts.js' ),
	true
);
