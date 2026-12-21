<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Thi công',
	'description' => 'Hiển thị bài Thi công của một Phân loại được lựa chọn',
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'small'
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'constructions-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/constructions/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'constructions-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/constructions/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}