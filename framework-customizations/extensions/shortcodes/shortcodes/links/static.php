<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-links',
	$shortcodes_extension->locate_URI( '/shortcodes/links/static/css/style.css' ),
	['bootstrap'],
	'0.2'
);
