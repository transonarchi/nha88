<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Text Block', 'fw' ),
	'description' => __( 'Add a Text Block', 'fw' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'large'
);

if(is_admin()) {
	wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );
	wp_enqueue_style( 'text-block-admin-css', fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/text-block/static/css/options.css'), ['animate'] );

	wp_enqueue_script(
		'text-block-admin-js',
		fw_get_template_customizations_directory_uri('/extensions/shortcodes/shortcodes/text-block/static/js/options.js'),
		array('jquery', 'fw-events'),
		false,
		true
	);
}