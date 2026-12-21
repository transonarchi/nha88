<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
$sizes = get_image_sizes();

$options = array(
	'service_heading'    => array(
		'type'  => 'text',
		'label' => 'Tiêu đề dịch vụ',
		'desc'  => ''
	),
	'services' => array(
		'type' => 'addable-popup',
		'label' => 'Dịch vụ',
		'template' => '{{=heading}}',
		'popup-title' => 'Dịch vụ',
		'size' => 'large', // small, medium, large
		'limit' => 0, // limit the number of popup`s that can be added
		'add-button-text' => 'Thêm',
		'sortable' => true,
		'popup-options' => array(
			'heading' => array(
				'label' => 'Tiêu đề',
				'type' => 'text',
				'desc' => '',
			),
			'desc_group'    => array(
				'type'   => 'group',
				'options' => [
					'description'    => array(
						'type'   => 'wp-editor',
						'label' => 'Mô tả',
						'desc'  => '',
						'size'	 => 'large',
						'editor_height' => '600'
					),
					'desc_more' => array(
						'type'         => 'text',
						'label'        => 'Text nút xem thêm',
						'desc'        => 'Bỏ trống để hiển thị toàn bộ.',
						'value' => ''
					),
				]
			),
			'images' => array(
				'type'  => 'multi-upload',
				'value' => '',
				'label' => 'Ảnh Slice',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
			'images_button_text' => array(
				'label' => 'Nhãn nút Slice',
				'type' => 'text',
				'value' => 'Xem thêm...',
				'desc' => '',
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
							'label' => 'Các ảnh',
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
			'project' => array(
				'type'     => 'multi-picker',
				'label'    => false,
				'desc'     => false,
				'picker' => array(
					'type' => array(
						'type'    => 'select',
						'label'   => 'Loại dự án',
						'desc'    => '',
						'choices' => array(
							'none' => '---',
							'exterior' => 'Kiến trúc',
							'interior' => 'Nội thất',
							'construction'  => 'Thi công',
						)
					)
				),
				'choices'     => array(
					'exterior' => array(
						'category' => array(
							'label' => 'Chuyên mục hiển thị',
							'desc' => '',
							'type' => 'multi-select',
							'population' => 'taxonomy',
							'source' => 'category',
							'limit' => 1,
						),
						'segment' => array(
							'label' => 'Phân khúc hiển thị',
							'desc' => '',
							'type' => 'multi-select',
							'population' => 'taxonomy',
							'source' => 'segment',
							'limit' => 1,
						),
					),
					'interior' => array(
						'interior_cat' => array(
							'label' => 'Chuyên mục hiển thị',
							'desc' => '',
							'type' => 'multi-select',
							'population' => 'taxonomy',
							'source' => 'interior_cat',
							'limit' => 1,
						),
					),
					'construction' => array(
						'construction_cat' => array(
							'label' => 'Chuyên mục hiển thị',
							'desc' => '',
							'type' => 'multi-select',
							'population' => 'taxonomy',
							'source' => 'construction_cat',
							'limit' => 1,
						),
					),
				)
			),
			
			'per' => array(
				'label' => 'Số dự án hiển thị',
				'type' => 'number',
				'desc' => '',
				'value' => -1,
			),
			'url' => array(
				'label' => 'URL',
				'type' => 'text',
				'desc' => '',
			),
			'text_link' => array(
				'label' => 'Nhãn link',
				'type' => 'text',
				'value' => '',
				'desc' => '',
			),
		),
	),
);
