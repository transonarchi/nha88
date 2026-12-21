<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Dùng chung CSS với shortcode "content" (cùng wrapper .content-builder: bỏ padding của .fw-container lồng trong).
 * Cùng handle + cùng đường dẫn nên nếu trang có cả hai shortcode thì WordPress chỉ nạp 1 lần.
 */
$hv_ext = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-content',
	$hv_ext->locate_URI( '/shortcodes/content/static/css/style.css' ),
	array(),
	'1.0'
);
