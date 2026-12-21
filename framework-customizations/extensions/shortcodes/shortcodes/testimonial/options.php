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
	'testimonials' => array(
		'type' => 'addable-popup',
		'label' => 'Các đánh giá',
		'template' => '{{=title}}',
		'popup-title' => 'Phần tử',
		'size' => 'large', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'title' => array(
				'label' => 'Người đánh giá',
				'type' => 'text',
				'desc' => '',
			),
			'star' => array(
				'label' => 'Số sao',
				'type' => 'number',
				'value' => 5,
				'attr' => [
					'min' => 0,
					'max' => 5,
				],
				'desc' => '',
			),
			'content' => array(
				'type'  => 'textarea',
				'value' => '',
				'label' => 'Lời đánh giá',
			),
			'audio' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'File đọc',
				'files_ext' => array( 'mp3', 'wav', 'mp4' ),
			),
			'image' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Ảnh',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
			'url' => array(
				'label' => 'URL',
				'type' => 'text',
				'desc' => '',
			),
		),
	),
);
