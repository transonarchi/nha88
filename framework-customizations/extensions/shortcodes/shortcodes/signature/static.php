<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-signature',
	$shortcodes_extension->locate_URI( '/shortcodes/signature/static/css/style.css' ),
	['bootstrap', 'swiper']
);

wp_enqueue_script(
	'fw-shortcode-signature',
	$shortcodes_extension->locate_URI( '/shortcodes/signature/static/js/script.js' ),
	['jquery', 'swiper'],
	false,
	true
);
