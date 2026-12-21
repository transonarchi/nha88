<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-location-posts',
	$shortcodes_extension->locate_URI( '/shortcodes/location-posts/static/css/style.css' ),
	[],
	'1.2'
);

wp_enqueue_script(
	'fw-shortcode-location-posts',
	$shortcodes_extension->locate_URI( '/shortcodes/location-posts/static/js/script.js' ),
	['jquery'],
	'1.1',
	true
);
