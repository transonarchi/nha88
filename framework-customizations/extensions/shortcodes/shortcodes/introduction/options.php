<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'heading' => array(
		'label' => 'Tiêu đề',
		'type' => 'text',
		'desc' => '',
	),
	'content' => array(
		'type'  => 'textarea',
		'label' => 'Mô tả',
		'desc'  => ''
	),
	'image' => array(
		'type'  => 'upload',
		'value' => '',
		'label' => 'Ảnh',
		'images_only' => true,
		'sizes' => array_keys($sizes)
	),
	'button_title'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề nút',
		'desc'  => ''
	),
	'button_url'    => array(
		'type'  => 'text',
		'label' => 'URL',
		'desc'  => ''
	),
);
