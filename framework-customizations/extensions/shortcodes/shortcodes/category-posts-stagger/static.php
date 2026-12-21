<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang chứa [category_posts_stagger] (CSS vào <head>)
 * hoặc lúc render shortcode (CSS in ra footer).
 *
 * Không cần JS riêng: Isotope trong assets/js/main.js đã khởi tạo mọi .posts-masonry,
 * tự đo lại bề rộng item sau khi CSS này áp dụng và relayout khi ảnh tải xong.
 */

$hv_stg_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/category-posts-stagger' );
$hv_stg_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/category-posts-stagger' );

wp_enqueue_style(
	'hv-category-posts-stagger',
	$hv_stg_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_stg_dir . '/static/css/styles.css' )
);
