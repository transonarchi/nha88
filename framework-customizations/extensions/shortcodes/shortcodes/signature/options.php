<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'signature_heading'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề',
		'desc'  => ''
	),
	'signatures' => array(
		'type' => 'addable-popup',
		'label' => 'Các phương diện nổi bật',
		'template' => '{{=heading}}',
		'popup-title' => 'Phần tử',
		'size' => 'small', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'heading' => array(
				'label' => 'Tiêu đề',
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
