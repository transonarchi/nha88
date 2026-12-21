<?php if (!defined('FW')) die('Forbidden');

$cfg = array();

$cfg['page_builder'] = array(
	'title'         => 'Owl Carousel',
	'description'   => 'Tạo slide ảnh sử dụng thư viện OwlCarousel',
	'tab'           => __('Media Elements', 'fw'),
	'popup_size'  => 'large'
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'owlcarousel-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/owlcarousel/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'owlcarousel-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/owlcarousel/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}