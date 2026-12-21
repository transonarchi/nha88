<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'heading' => array(
		'label' => 'Tiêu đề',
		'type' => 'textarea',
		'desc' => '',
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
	'social_items' => array(
		'type'  => 'multi-upload',
		'value' => '',
		'label' => 'Ảnh bài nổi bật',
		'images_only' => true,
		'sizes' => array_keys($sizes)
	),
);
