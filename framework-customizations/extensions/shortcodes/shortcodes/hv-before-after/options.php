<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	'before_image'  => array(
		'type'        => 'upload',
		'label'       => __( 'Ảnh trước (bên trái)', 'homeviet' ),
		'desc'        => __( 'Tỉ lệ khung lấy theo ảnh này (nếu chọn "Theo ảnh trước"). Nên dùng 2 ảnh cùng tỉ lệ, cùng góc chụp.', 'homeviet' ),
		'images_only' => true,
	),
	'before_label'  => array(
		'type'  => 'text',
		'label' => __( 'Nhãn ảnh trước', 'homeviet' ),
		'desc'  => __( 'Để trống = không hiện nhãn.', 'homeviet' ),
		'value' => 'BEFORE',
	),
	'after_image'   => array(
		'type'        => 'upload',
		'label'       => __( 'Ảnh sau (bên phải)', 'homeviet' ),
		'images_only' => true,
	),
	'after_label'   => array(
		'type'  => 'text',
		'label' => __( 'Nhãn ảnh sau', 'homeviet' ),
		'value' => 'AFTER',
	),
	'start'         => array(
		'type'       => 'slider',
		'label'      => __( 'Vị trí thanh kéo ban đầu (%)', 'homeviet' ),
		'desc'       => __( '50 = chính giữa. Tính từ cạnh trái.', 'homeviet' ),
		'value'      => 50,
		'properties' => array(
			'min'  => 5,
			'max'  => 95,
			'step' => 1,
		),
	),
	'ratio'         => array(
		'type'    => 'select',
		'label'   => __( 'Tỉ lệ khung', 'homeviet' ),
		'desc'    => __( 'Ảnh được cắt vừa khung (object-fit: cover), giữ tâm ảnh.', 'homeviet' ),
		'value'   => 'auto',
		'choices' => array(
			'auto' => __( 'Theo ảnh trước', 'homeviet' ),
			'16x9' => '16:9',
			'3x2'  => '3:2',
			'4x3'  => '4:3',
			'1x1'  => '1:1',
			'4x5'  => '4:5 (dọc)',
		),
	),
	'caption'       => array(
		'type'  => 'textarea',
		'label' => __( 'Chú thích', 'homeviet' ),
		'desc'  => __( 'Hiện dưới ảnh. Để trống nếu không cần.', 'homeviet' ),
		'value' => '',
	),
);
