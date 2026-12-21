<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	'brand_heading' => array(
		'label' => 'Tiêu đề',
		'type' => 'textarea',
		'desc' => '',
	),
	'brands' => array(
		'type' => 'addable-popup',
		'label' => 'Các thương hiệu',
		'template' => '{{=heading}}',
		'popup-title' => 'Phần tử',
		'size' => 'small',
		'limit' => 0,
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
			'heading' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
			'description' => array(
				'label' => 'Mô tả',
				'type' => 'text',
				'desc' => '',
			),
			'url' => array(
				'label' => 'URL',
				'type' => 'text',
				'desc' => '',
			),
		),
	),
);
