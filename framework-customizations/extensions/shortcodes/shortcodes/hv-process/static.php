<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_process] hoặc lúc render shortcode.
 * Sơ đồ và đường cong vẽ bằng CSS (border + pseudo-element); scripts.js chỉ lo nút chuyển Danh sách / Sơ đồ luồng trên mobile.
 */

$hv_proc_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-process' );
$hv_proc_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-process' );

wp_enqueue_style(
	'hv-process',
	$hv_proc_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_proc_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-process',
	$hv_proc_uri . '/static/js/scripts.js',
	array(),
	filemtime( $hv_proc_dir . '/static/js/scripts.js' ),
	true
);
