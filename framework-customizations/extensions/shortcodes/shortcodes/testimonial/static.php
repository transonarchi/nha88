<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-testimonial',
	$shortcodes_extension->locate_URI( '/shortcodes/testimonial/static/css/style.css' ),
	['bootstrap', 'swiper', 'dashicons'],
	'0.1'
);

wp_enqueue_script(
	'fw-shortcode-testimonial',
	$shortcodes_extension->locate_URI( '/shortcodes/testimonial/static/js/script.js' ),
	['jquery', 'swiper'],
	'0.1',
	true
);
