<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-media-image',
	$shortcodes_extension->locate_URI( '/shortcodes/media-image/static/css/style.css' ),
	[],
	'1.0'
);

// wp_enqueue_script(
// 	'fw-shortcode-media-image',
// 	$shortcodes_extension->locate_URI( '/shortcodes/media-video/static/js/script.js' ),
// 	['jquery', 'wow'],
// 	false,
// 	true
// );
