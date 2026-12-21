<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Framework options
 *
 * @var array $options Fill this array with options to generate framework settings form in backend
 */

$options = array(
	array(
		'context' => 'advanced',
		'title'   => 'Thông tin mở rộng',
		'type'    => 'box',
		'options' => array(
			'_images' => array(
				'type' => 'multi-upload',
				'label' => 'Ảnh slice',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg', 'webp' ),
				'fw-storage' => array(
					'type' => 'post-meta',
					'post-meta' => '_images'
				)
			),
			'location' => array(
				'type' => 'text',
				'label' => 'Địa điểm',
				'desc' => '',
			),
			'display_date' => array(
				'label' => 'Hiển thị ngày đăng?',
				'desc'  => '',
				'value'  => 'no',
				'type'  => 'switch',
				'left-choice' => array(
			        'value' => 'no',
			        'label' => 'Không',
			    ),
			    'right-choice' => array(
			        'value' => 'yes',
			        'label' => 'Có',
			    ),
			),
		)
	),
);
