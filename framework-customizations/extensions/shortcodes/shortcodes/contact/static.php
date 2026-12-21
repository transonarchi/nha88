<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-contact',
	$shortcodes_extension->locate_URI( '/shortcodes/contact/static/css/style.css' ),
	['bootstrap', 'swiper'],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-contact',
	$shortcodes_extension->locate_URI( '/shortcodes/contact/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
