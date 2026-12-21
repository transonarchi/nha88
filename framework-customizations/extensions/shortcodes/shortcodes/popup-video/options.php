<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt',
		'options' => array(
			'video'    => array(
				'type'  => 'upload',
				'label' => __('Video', 'fw'),
				'desc'  => __('Tải video lên', 'fw'),
				'images_only' => false,
				'files_ext' => array( 'mp4', 'avi', 'webm', 'vob' ),
			),
			'thumbnail' => array(
				'type' => 'group',
				'options' => array(
					'image' => array(
						'type'  => 'upload',
						'images_only' => true,
						'label' => __( 'Ảnh thumbnail', 'fw' ),
						'sizes' => array_keys($sizes)
					),
					'size' => array(
						'type' => 'select',
						'value' => 'large',
						'label' => 'Kích thước thumbnail',
						'choices' => $sizes
					),
				)
			),
			
			'ratio' => array(
				'type'  => 'select',
				'value' => '16x9',
				'attr'  => array( 'class' => 'custom-class', 'data-foo' => 'bar' ),
				'label' => __('Ratio', 'fw'),
				'choices' => array(
					'16x9' => __('16 x 9', 'fw'),
					'1x1' => __('1 x 1', 'fw'),
					'21x9' => __('21 x 9', 'fw'),
					'4x3' => __('4 x 3', 'fw')
				)
			),
		)
	),
);
