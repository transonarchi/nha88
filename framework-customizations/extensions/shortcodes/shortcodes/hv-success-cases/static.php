<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Unyson tự include file này khi trang có [hv_success_cases] hoặc lúc render shortcode.
 *
 * Lazy-load + tự phát/dừng video dùng cơ chế video.lazyvideo có sẵn trong assets/js/main.js.
 * scripts.js ở đây chỉ lo: chuyển câu chuyện (trước/sau) và nút bật/tắt tiếng.
 */

$hv_sc_dir = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-success-cases' );
$hv_sc_uri = fw_get_template_customizations_directory_uri( '/extensions/shortcodes/shortcodes/hv-success-cases' );

wp_enqueue_style(
	'hv-success-cases',
	$hv_sc_uri . '/static/css/styles.css',
	array( 'bootstrap' ),
	filemtime( $hv_sc_dir . '/static/css/styles.css' )
);

wp_enqueue_script(
	'hv-success-cases',
	$hv_sc_uri . '/static/js/scripts.js',
	array(),
	filemtime( $hv_sc_dir . '/static/js/scripts.js' ),
	true
);
