<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi:
 *  - Trang có chứa shortcode [hv_faq] (lúc wp_enqueue_scripts, CSS vào <head>), hoặc
 *  - Lúc render shortcode (CSS/JS in ra footer).
 */

$hv_faq_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-faq' );
$hv_faq_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-faq' );

wp_enqueue_style(
	'hv-faq',
	$hv_faq_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_faq_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-faq',
	$hv_faq_uri . '/static/js/scripts.js',
	array(),
	filemtime( $hv_faq_dir . '/static/js/scripts.js' ),
	true
);
