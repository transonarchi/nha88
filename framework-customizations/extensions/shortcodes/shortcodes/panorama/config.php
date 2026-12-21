<?php if (!defined('FW')) die('Forbidden');

$cfg = array();

$cfg['page_builder'] = array(
	'title'         => 'Panorama',
	'description'   => 'Trình xem ảnh 360',
	'tab'           => __('Media Elements', 'fw'),
	'popup_size'  => 'large'
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'panorama-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/panorama/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'panorama-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/panorama/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}