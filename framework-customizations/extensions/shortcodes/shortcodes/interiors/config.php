<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Nội thất',
	'description' => 'Hiển thị bài Nội thất của một Phân loại được lựa chọn',
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'small'
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'interiors-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/interiors/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'interiors-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/interiors/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}