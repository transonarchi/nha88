<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-slideshow',
	$shortcodes_extension->locate_URI( '/shortcodes/slideshow/static/css/style.css' ),
	['bootstrap', 'swiper', 'dashicons']
);

wp_enqueue_script(
	'fw-shortcode-slideshow',
	$shortcodes_extension->locate_URI( '/shortcodes/slideshow/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
