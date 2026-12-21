<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'heading'    => array(
		'type'  => 'textarea',
		'label' => 'Tiêu đề',
		'desc'  => ''
	),
	'partners' => array(
		'type' => 'addable-popup',
		'label' => 'Đối tác',
		'template' => '{{=title}}',
		'popup-title' => 'Phần tử',
		'size' => 'small', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'image' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Ảnh',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
			'title' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
		),
	),
);
