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
	'teamboard_items' => array(
		'type' => 'addable-popup',
		'label' => 'Các chuyên gia',
		'template' => '{{=title}}',
		'popup-title' => 'Phần tử',
		'size' => 'small', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'title' => array(
				'label' => 'Tên',
				'type' => 'text',
				'desc' => '',
			),
			'subtitle' => array(
				'label' => 'Chức vụ',
				'type' => 'text',
				'desc' => '',
			),
			'image' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Ảnh',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
		),
	),
);
