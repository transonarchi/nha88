<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-post-image-slide',
	$shortcodes_extension->locate_URI( '/shortcodes/post-image-slide/static/css/style.css' ),
	['owlcarousel'],
	'0.1'
);

wp_enqueue_script(
	'fw-shortcode-post-image-slide',
	$shortcodes_extension->locate_URI('/shortcodes/post-image-slide/static/js/script.js'),
	array('jquery', 'owlcarousel'),
	'0.2',
	true
);
