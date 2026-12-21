<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-social',
	$shortcodes_extension->locate_URI( '/shortcodes/social/static/css/style.css' ),
	['bootstrap'],
	'1.1'
);

//wp_enqueue_script('photoswipe-lightbox');

wp_enqueue_script(
	'fw-shortcode-social',
	$shortcodes_extension->locate_URI( '/shortcodes/social/static/js/script.js' ),
	['jquery','imagesloaded','isotope'],
	'1.0',
	true
);
