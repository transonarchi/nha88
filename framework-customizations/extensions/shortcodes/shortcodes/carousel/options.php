<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt',
		'options' => array(
			'images' => array(
				'type' => 'multi-upload',
				'label' => 'Danh sách ảnh',
				'images_only' => true,
				'files_ext' => array( 'png', 'jpg', 'jpeg' ),
				'sizes' => array_keys($sizes)
			),
			'size' => array(
				'type' => 'select',
				'label' => 'Kích thước ảnh hiển thị',
				'value' => 'large',
				'choices' => $sizes
			),
			'autoplay' => array(
				'label' => 'Tự động chạy?',
				'desc'  => '',
				'value'  => 'yes',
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
			'interval' => array(
				'label' => 'Thời gian chuyển ảnh',
				'value' => 5,
				'desc'  => 'Thời lượng tính bằng giây chuyển ảnh. Chỉ có tác dụng khi cho tự động chuyển ảnh.',
				'type'  => 'numeric'
			),
			'dots' => array(
				'label' => 'Chấm vuông chuyển ảnh?',
				'desc'  => '',
				'value'  => 'yes',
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
			'navs' => array(
				'label' => 'Nút trái/phải chuyển ảnh?',
				'desc'  => '',
				'value'  => 'yes',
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
		),
	),
	
);
