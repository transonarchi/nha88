<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-awards',
	$shortcodes_extension->locate_URI( '/shortcodes/awards/static/css/style.css' ),
	['bootstrap', 'swiper', 'dashicons'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-awards',
	$shortcodes_extension->locate_URI( '/shortcodes/awards/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
