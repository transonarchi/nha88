<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$image_sizes = get_image_sizes();

$options = array(
	'heading'    => array(
		'type'  => 'textarea',
		'label' => 'Tiêu đề',
		'desc'  => ''
	),
	'ratio'    => array(
		'type'  => 'number',
		'label' => 'Tỷ lệ kích thước dọc/ngang (%)',
		'desc'  => '',
		'attr'  => [
			'step' => '0.01',
			'min' => 0.01,
		],
		'value'  => 100,
	),
	'awards' => array(
		'type' => 'addable-popup',
		'label' => 'Giải thưởng',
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
				'sizes' => array_keys($image_sizes)
			),
			'title' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
			'note' => array(
				'label' => 'Ghi chú',
				'type' => 'text',
				'desc' => '',
			),
			'url' => array(
				'label' => 'Link',
				'type' => 'text',
				'desc' => '',
			),
		),
	),
);
