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
		'label' => 'Tiêu đề nút gửi',
		'desc'  => ''
	),
	'contact_phone_title'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề nút chat',
		'desc'  => ''
	),
	'contact_call_title'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề nút gọi',
		'desc'  => 'Liên hệ KTS. TRẦN SƠN'
	),
	'contact_phone'    => array(
		'type'  => 'text',
		'label' => 'Số điện thoại',
		'desc'  => ''
	),
	'offices' => array(
		'type' => 'addable-popup',
		'label' => 'Chi nhánh',
		'template' => '{{=title}}',
		'popup-title' => 'Chi nhánh',
		'size' => 'small', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'title' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
			'description'    => array(
				'type'  => 'textarea',
				'label' => 'Mô tả',
				'desc'  => ''
			),
			'style' => array(
				'type'     => 'multi-picker',
				'label'    => false,
				'desc'     => false,
				'picker' => array(
					'type' => array(
						'type'    => 'select',
						'label'   => 'Kiểu media',
						'desc'    => '',
						'choices' => array(
							'image' => 'Ảnh',
							'slider' => 'Slider',
							'video'  => 'Video',
						)
					)
				),
				'choices'     => array(
					'image' => array(
						'image' => array(
							'type'  => 'upload',
							'value' => '',
							'label' => 'Ảnh',
							'images_only' => true,
							'sizes' => array_keys($sizes)
						),
					),
					'slider' => array(
						'images' => array(
							'type'  => 'multi-upload',
							'value' => '',
							'label' => 'Ảnh',
							'images_only' => true,
							'sizes' => array_keys($sizes)
						),
					),
					'video' => array(
						'video' => array(
							'type'  => 'upload',
							'value' => '',
							'label' => 'Video',
							'images_only' => false,
							'files_ext' => array( 'mp4' ),
						),
						'poster' => array(
							'type'  => 'upload',
							'value' => '',
							'label' => 'Ảnh poster',
							'images_only' => true
						),
					),
				)
			),
		),
	),
);
