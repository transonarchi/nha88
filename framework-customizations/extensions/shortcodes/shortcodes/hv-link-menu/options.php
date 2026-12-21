<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	'items'     => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Các link', 'homeviet' ),
		'desc'          => __( 'Kéo thả để sắp xếp. Mỗi link hiển thị thành 2 nút (chữ + nút >>>) nhưng là cùng 1 link. Dòng thiếu chữ hoặc thiếu link sẽ không hiện.', 'homeviet' ),
		'popup-title'   => __( 'Thêm / sửa link', 'homeviet' ),
		'template'      => '{{- label }}',
		'size'          => 'small',
		'value'         => array(
			array( 'label' => 'Xem toàn bộ', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'yes' ),
			array( 'label' => 'Biệt thự phong cách hiện đại', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'no' ),
			array( 'label' => 'Biệt thự phong cách Tân Cổ Điển', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'no' ),
			array( 'label' => 'Thiết kế & Thi công nội thất', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'no' ),
			array( 'label' => 'Tổng thầu thi công tại Hà Nội', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'no' ),
			array( 'label' => 'Mua sắm đồ rời Sofa, Bàn ghế, Giường', 'url' => '', 'open' => 'self', 'popup' => 'no', 'bold' => 'no' ),
		),
		'popup-options' => array(
			'label' => array(
				'type'  => 'text',
				'label' => __( 'Chữ hiển thị', 'homeviet' ),
				'value' => '',
			),
			'url'   => array(
				'type'  => 'text',
				'label' => __( 'Link', 'homeviet' ),
				'desc'  => __( 'Link đầy đủ (https://…), link nội bộ (/biet-thu-hien-dai/) hoặc neo (#lien-he).', 'homeviet' ),
				'value' => '',
			),
			'open'  => array(
				'type'    => 'select',
				'label'   => __( 'Cách mở link', 'homeviet' ),
				'value'   => 'self',
				'choices' => array(
					'self'  => __( 'Cùng tab', 'homeviet' ),
					'blank' => __( 'Tab mới', 'homeviet' ),
				),
			),
			'popup' => array(
				'type'         => 'switch',
				'label'        => __( 'Mở dạng popup', 'homeviet' ),
				'desc'         => __( 'Bật: link mở trong cửa sổ popup ngay trên trang (thêm class "popup" cho thẻ a) và bỏ qua "Tab mới". Chỉ áp dụng cho link tới trang web (https://… hoặc /đường-dẫn/); link neo #… không dùng popup.', 'homeviet' ),
				'value'        => 'no',
				'left-choice'  => array(
					'value' => 'no',
					'label' => __( 'Tắt', 'homeviet' ),
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => __( 'Bật', 'homeviet' ),
				),
			),
			'bold'  => array(
				'type'         => 'switch',
				'label'        => __( 'Chữ đậm', 'homeviet' ),
				'value'        => 'no',
				'left-choice'  => array(
					'value' => 'no',
					'label' => __( 'Nhạt', 'homeviet' ),
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => __( 'Đậm', 'homeviet' ),
				),
			),
		),
	),
	'frame'     => array(
		'type'         => 'switch',
		'label'        => __( 'Đóng khung', 'homeviet' ),
		'desc'         => __( 'Khung nền tối + viền giống khung ngoài modal Bảng khảo sát. Tắt thì chỉ còn các nút.', 'homeviet' ),
		'value'        => 'yes',
		'left-choice'  => array(
			'value' => 'no',
			'label' => __( 'Tắt', 'homeviet' ),
		),
		'right-choice' => array(
			'value' => 'yes',
			'label' => __( 'Bật', 'homeviet' ),
		),
	),
	'max_width' => array(
		'type'  => 'text',
		'label' => __( 'Chiều rộng tối đa (px)', 'homeviet' ),
		'desc'  => __( 'Cả khối (gồm khung nếu bật) căn giữa, rộng tối đa bằng số này (200 - 1200). Mặc định 580. Mobile luôn rộng 100%.', 'homeviet' ),
		'value' => '580',
	),
);
