<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-teamboard',
	$shortcodes_extension->locate_URI( '/shortcodes/teamboard/static/css/style.css' ),
	['bootstrap'],
	filemtime( __DIR__ . '/static/css/style.css' )
);