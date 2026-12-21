<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

// Version theo thời điểm sửa file CSS: mỗi lần sửa CSS, URL đổi ?ver= nên trình duyệt/cache tự tải bản mới
$brand_css_rel  = '/shortcodes/brand/static/css/style.css';
$brand_css_path = $shortcodes_extension->locate_path( $brand_css_rel );

wp_enqueue_style(
	'fw-shortcode-brand',
	$shortcodes_extension->locate_URI( $brand_css_rel ),
	['bootstrap'],
	$brand_css_path ? filemtime( $brand_css_path ) : null
);