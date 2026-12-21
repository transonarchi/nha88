<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-location-post-links',
	$shortcodes_extension->locate_URI( '/shortcodes/location-post-links/static/css/style.css' ),
	[],
	'1.01'
);

// wp_enqueue_script(
// 	'fw-shortcode-location-post-links',
// 	$shortcodes_extension->locate_URI( '/shortcodes/location-post-links/static/js/script.js' ),
// 	['jquery'],
// 	'1.1',
// 	true
// );
