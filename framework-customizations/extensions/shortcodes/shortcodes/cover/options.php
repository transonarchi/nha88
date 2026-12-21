<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => __('General', 'fw'),
		'options' => array(
			'video' => array(
				'type'  => 'upload',
				'value' => '',
				'label' => 'Tải lên Video',
				//'desc' => 'Video tải lên có dung lượng tối đa 100MB.',
				'images_only' => false,
				'files_ext' => array( 'mp4' ),
			),
			'video_url'    => array(
				'type'  => 'text',
				'label' => 'Video URL(mp4)',
				'desc'  => 'Nếu trường này có thì sẽ được ưu tiên dùng thay cho video tải lên ở trên.'
			),
			'thumbnail' => array(
				'type'  => 'upload',
				'label' => 'Ảnh đại diện',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
			'autoplay' => array(
				'type'  => 'switch',
				'value' => 1,
				'label' => 'Tự động chạy',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
			'controls' => array(
				'type'  => 'switch',
				'value' => 0,
				'label' => 'Thanh điều khiển',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
			'loop' => array(
				'type'  => 'switch',
				'value' => 1,
				'label' => 'Chạy liên tục',
				'left-choice' => array(
					'value' => 0,
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 1,
					'label' => 'Có',
				),
			),
		),
	),
	array(
		'type' => 'tab',
		'title' => 'Văn bản',
		'options' => array(
			'text_align' => array(
				'type'    => 'select',
				'label'   => __( 'Căn văn bản', 'homeviet' ),
				'desc'    => __( 'Giữa: tiêu đề, dòng chữ nhỏ, mô tả đều căn giữa (kiểu khối số liệu "1000+").', 'homeviet' ),
				'value'   => 'left',
				'choices' => array(
					'left'   => __( 'Trái (mặc định)', 'homeviet' ),
					'center' => __( 'Giữa', 'homeviet' ),
				),
			),
			'cover_eyebrow' => array(
				'type'  => 'text',
				'label' => __( 'Dòng chữ nhỏ phía trên', 'homeviet' ),
				'desc'  => __( 'Hiện phía trên tiêu đề, chữ in hoa giãn cách (vd. "RICH VARIETY"). Để trống nếu không cần.', 'homeviet' ),
				'value' => '',
			),
			'cover_headings' => array(
				'type' => 'addable-popup',
				'label' => 'Dòng tiêu đề',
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
					)
					
				),
			),
			'cover_description'    => array(
				'type'  => 'textarea',
				'label' => 'Mô tả ngắn',
				'desc'  => '',
				'attr'  => ['rows'=>2],
			),
			'cover_content'    => array(
				'label' => 'Mô tả',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '600'
			),
			'images' => array(
				'type'  => 'multi-upload',
				'value' => '',
				'label' => 'Slideshow',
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
	/*
	array(
		'type' => 'tab',
		'title' => 'Nút CTA',
		'options' => array(
			'title'    => array(
				'type'  => 'text',
				'label' => 'Tiêu đề nút',
				'desc'  => ''
			),
			// 'popup_title'    => array(
			// 	'type'  => 'text',
			// 	'label' => 'Tiêu đề popup',
			// 	'desc'  => ''
			// ),
			'popup_content'    => array(
				'label' => 'Nội dung popup',
				'desc'  => '',
				'type'  => 'wp-editor',
				'value' => '',
				'size' => 'large',
				'editor_height' => '600'
			),
		),
	),
	*/
);
