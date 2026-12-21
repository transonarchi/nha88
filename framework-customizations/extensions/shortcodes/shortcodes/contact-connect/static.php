<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-contact-connect',
	$shortcodes_extension->locate_URI( '/shortcodes/contact-connect/static/css/style.css' ),
	['bootstrap', 'swiper'],
	'1.3'
);

wp_enqueue_script(
	'fw-shortcode-contact-connect',
	$shortcodes_extension->locate_URI( '/shortcodes/contact-connect/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
