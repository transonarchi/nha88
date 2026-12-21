<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_before_after] hoặc lúc render shortcode.
 */

$hv_ba_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-before-after' );
$hv_ba_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-before-after' );

wp_enqueue_style(
	'hv-before-after',
	$hv_ba_uri . '/static/css/styles.css',
	array( 'bootstrap', 'dashicons' ),
	filemtime( $hv_ba_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-before-after',
	$hv_ba_uri . '/static/js/scripts.js',
	array(),
	filemtime( $hv_ba_dir . '/static/js/scripts.js' ),
	true
);
