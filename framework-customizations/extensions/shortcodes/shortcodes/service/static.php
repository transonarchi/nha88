<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-service',
	$shortcodes_extension->locate_URI( '/shortcodes/service/static/css/style.css' ),
	['bootstrap', 'swiper', 'photoswipe'],
	'1.8'
);

wp_enqueue_script(
	'fw-shortcode-service',
	$shortcodes_extension->locate_URI( '/shortcodes/service/static/js/script.js' ),
	['jquery','swiper','photoswipe-lightbox'],
	'1.2',
	true
);
