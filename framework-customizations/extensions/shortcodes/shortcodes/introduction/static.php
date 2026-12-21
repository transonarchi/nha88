<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-introduction',
	$shortcodes_extension->locate_URI( '/shortcodes/introduction/static/css/style.css' ),
	['bootstrap']
);