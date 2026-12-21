<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang chứa [cta_banner] (CSS vào <head>)
 * hoặc lúc render shortcode (CSS in ra footer). Không cần JS:
 * nút "Popup" dùng cơ chế a.popup có sẵn trong assets/js/main.js.
 */

$hv_cta_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/cta-banner' );
$hv_cta_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/cta-banner' );

wp_enqueue_style(
	'hv-cta-banner',
	$hv_cta_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_cta_dir . '/static/css/styles.css' )
);
