<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

$sizes = get_image_sizes();

$options = array(
	array(
		'type' => 'tab',
		'title' => 'Cài đặt chung',
		'options' => array(
			'images' => array(
				'type'  => 'multi-upload',
				'value' => '',
				'label' => 'Các ảnh',
				'images_only' => true,
				'sizes' => array_keys($sizes)
			),
			'size' => array(
				'type' => 'select',
				'value' => 'large',
				'label' => 'Kích thước ảnh',
				'choices' => $sizes
			),
			'space' => array(
				'label' => 'Khoảng cách',
				'desc' => '',
				'value' => 20,
				'type' => 'number',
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
			'interval' => array(
				'label' => 'Thời gian tự động',
				'value' => 5,
				'desc'  => 'Thời lượng tự động chuyển giữa các ảnh, tính bằng giây (chỉ có tác dụng khi tự động chuyển ảnh được bật).',
				'type'  => 'numeric'
			),
			'navs' => array(
				'label' => 'Nút trái/phải chuyển ảnh?',
				'desc'  => '',
				'value'  => 1,
				'type'  => 'switch',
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
		'title' => 'Số hiển thị đáp ứng',
		'options' => array(
			'w0' => array(
				'label' => 'Tối thiểu',
				'desc' => '',
				'value' => 1,
				'type' => 'number',
			),
			'w577' => array(
				'label' => 'Độ rộng 577px',
				'desc' => '',
				'value' => 2,
				'type' => 'number',
			),
			'w769' => array(
				'label' => 'Độ rộng 769px',
				'desc' => '',
				'value' => 2,
				'type' => 'number',
			),
			'w993' => array(
				'label' => 'Độ rộng 993px',
				'desc' => '',
				'value' => 3,
				'type' => 'number',
			),
			'w1200' => array(
				'label' => 'Độ rộng 1200px',
				'desc' => '',
				'value' => 4,
				'type' => 'number',
			),
			'w1400' => array(
				'label' => 'Độ rộng 1400px',
				'desc' => '',
				'value' => 5,
				'type' => 'number',
			),
		),
	),
);
