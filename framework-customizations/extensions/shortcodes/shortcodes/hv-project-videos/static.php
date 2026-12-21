<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_project_videos] hoặc lúc render shortcode.
 * Swiper (handle 'swiper') đã đăng ký sẵn trong inc/class-assets.php → chỉ nạp khi trang có khối này.
 */

$hv_pv_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-project-videos' );
$hv_pv_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-project-videos' );

wp_enqueue_style(
	'hv-project-videos',
	$hv_pv_uri . '/static/css/styles.css',
	array( 'bootstrap', 'swiper' ),
	filemtime( $hv_pv_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-project-videos',
	$hv_pv_uri . '/static/js/scripts.js',
	array( 'swiper' ),
	filemtime( $hv_pv_dir . '/static/js/scripts.js' ),
	true
);
