<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi:
 *  - Trang có chứa shortcode [category_posts_tabs] (lúc wp_enqueue_scripts, CSS vào <head>), hoặc
 *  - Lúc render shortcode (CSS/JS in ra footer).
 *
 * Phụ thuộc: 'bootstrap' (Tab API), 'isotope' + 'imagesloaded' (re-layout masonry khi đổi tab).
 * Các handle này đã register trong inc/class-assets.php.
 */

$hv_cpt_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/category-posts-tabs' );
$hv_cpt_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/category-posts-tabs' );

wp_enqueue_style(
	'hv-category-posts-tabs',
	$hv_cpt_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_cpt_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-category-posts-tabs',
	$hv_cpt_uri . '/static/js/scripts.js',
	array( 'jquery', 'bootstrap', 'imagesloaded', 'isotope' ),
	filemtime( $hv_cpt_dir . '/static/js/scripts.js' ),
	true
);
