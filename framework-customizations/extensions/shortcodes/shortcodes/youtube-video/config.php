<?php if (!defined('FW')) die('Forbidden');

$cfg = array();

$cfg['page_builder'] = array(
	'title'         => __('Youtube Video', 'fw'),
	'description'   => __('Add a Youtube Video', 'fw'),
	'tab'           => __('Media Elements', 'fw'),
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'youtube-video-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/youtube-video/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'youtube-video-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/youtube-video/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}