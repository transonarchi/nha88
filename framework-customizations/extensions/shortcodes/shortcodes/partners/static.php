<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-partners',
	$shortcodes_extension->locate_URI( '/shortcodes/partners/static/css/style.css' ),
	['bootstrap', 'swiper', 'dashicons']
);

wp_enqueue_script(
	'fw-shortcode-partners',
	$shortcodes_extension->locate_URI( '/shortcodes/partners/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
