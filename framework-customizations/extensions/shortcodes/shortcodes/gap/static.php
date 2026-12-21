<?php if (!defined('FW')) die('Forbidden');

$shortcodes_extension = fw_ext('shortcodes');
wp_enqueue_style(
	'fw-shortcode-gap',
	$shortcodes_extension->locate_URI('/shortcodes/gap/static/css/style.css')
);

