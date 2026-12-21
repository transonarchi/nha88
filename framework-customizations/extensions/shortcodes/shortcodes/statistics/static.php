<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-statistics',
	$shortcodes_extension->locate_URI( '/shortcodes/statistics/static/css/style.css' ),
	['bootstrap']
);