<?php
$shortcodes_extension = fw_ext( 'shortcodes' );

wp_enqueue_style(
	'fw-shortcode-apply',
	$shortcodes_extension->locate_URI( '/shortcodes/apply/static/css/style.css' ),
	['bootstrap'],
	'1.1'
);

wp_enqueue_script(
	'fw-shortcode-apply',
	$shortcodes_extension->locate_URI( '/shortcodes/apply/static/js/script.js' ),
	['jquery'],
	'1.3',
	true
);
