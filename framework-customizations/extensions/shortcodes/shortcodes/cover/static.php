<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-cover',
	$shortcodes_extension->locate_URI( '/shortcodes/cover/static/css/style.css' ),
	['bootstrap','swiper'],
	'1.6'
);

wp_enqueue_script(
	'fw-shortcode-cover',
	$shortcodes_extension->locate_URI( '/shortcodes/cover/static/js/script.js' ),
	['jquery','swiper'],
	false,
	true
);
