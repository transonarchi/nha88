<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi:
 *  - Trang có chứa shortcode [hv_gallery] (lúc wp_enqueue_scripts, CSS vào <head>), hoặc
 *  - Lúc render shortcode (CSS/JS in ra footer).
 *
 */

$hv_gallery_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-gallery' );
$hv_gallery_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-gallery' );

wp_enqueue_style(
	'hv-gallery',
	$hv_gallery_uri . '/static/css/styles.css',
	array( 'bootstrap', 'photoswipe' ),
	filemtime( $hv_gallery_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-gallery',
	$hv_gallery_uri . '/static/js/scripts.js',
	array( 'jquery', 'isotope', 'photoswipe-lightbox' ),
	filemtime( $hv_gallery_dir . '/static/js/scripts.js' ),
	true
);
