<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_why_choose] hoặc lúc render shortcode.
 * JS chỉ lo hiệu ứng đếm số; tắt JS thì con số vẫn hiện đúng (in sẵn trong HTML).
 */

$hv_wc_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-why-choose' );
$hv_wc_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-why-choose' );

wp_enqueue_style(
	'hv-why-choose',
	$hv_wc_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_wc_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-why-choose',
	$hv_wc_uri . '/static/js/scripts.js',
	array(),
	filemtime( $hv_wc_dir . '/static/js/scripts.js' ),
	true
);
