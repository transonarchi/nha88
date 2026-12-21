<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	array(
		'type'    => 'tab',
		'title'   => __( 'Nội dung', 'homeviet' ),
		'options' => array(
			'image'       => array(
				'type'        => 'upload',
				'label'       => __( 'Ảnh nền', 'homeviet' ),
				'desc'        => __( 'Nên dùng ảnh ngang ≥ 1920px. Ảnh được phủ kín khối, phần thừa bị cắt.', 'homeviet' ),
				'images_only' => true,
			),
			'text'        => array(
				'type'  => 'textarea',
				'label' => __( 'Dòng chữ', 'homeviet' ),
				'desc'  => __( 'Xuống dòng sẽ được giữ nguyên. Không nhận HTML.', 'homeviet' ),
				'value' => '',
				'attr'  => array( 'rows' => 2 ),
			),
			'text_tag'    => array(
				'type'    => 'select',
				'label'   => __( 'Thẻ HTML của dòng chữ', 'homeviet' ),
				'desc'    => __( 'Chỉ ảnh hưởng SEO, không đổi giao diện. Mỗi trang chỉ nên có 1 thẻ H1 (thường là tiêu đề trang) → banner nên để Đoạn văn hoặc H2.', 'homeviet' ),
				'value'   => 'p',
				'choices' => array(
					'p'  => __( 'Đoạn văn (p)', 'homeviet' ),
					'h2' => 'H2',
					'h3' => 'H3',
				),
			),
			'button_text' => array(
				'type'  => 'text',
				'label' => __( 'Chữ trên nút', 'homeviet' ),
				'desc'  => __( 'Để trống chữ hoặc link thì không hiện nút.', 'homeviet' ),
				'value' => 'Liên hệ tư vấn',
			),
			'button_url'  => array(
				'type'  => 'text',
				'label' => __( 'Link của nút', 'homeviet' ),
				'desc'  => __( 'Link đầy đủ (https://…), link nội bộ (/lien-he/), số điện thoại (tel:0912345678), Zalo (https://zalo.me/…) hoặc neo trong trang (#form-lien-he).', 'homeviet' ),
				'value' => '',
			),
			'button_open' => array(
				'type'    => 'select',
				'label'   => __( 'Cách mở link', 'homeviet' ),
				'desc'    => __( 'Popup: mở trang trong khung popup của theme (giống shortcode Links), chỉ áp dụng với link http(s).', 'homeviet' ),
				'value'   => 'self',
				'choices' => array(
					'self'  => __( 'Cùng tab', 'homeviet' ),
					'blank' => __( 'Tab mới', 'homeviet' ),
					'popup' => __( 'Popup', 'homeviet' ),
				),
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => __( 'Hiển thị', 'homeviet' ),
		'options' => array(
			'height'  => array(
				'type'    => 'select',
				'label'   => __( 'Chiều cao', 'homeviet' ),
				'desc'    => __( 'Theo tỉ lệ ảnh: hiện trọn ảnh như amazgroup.vn (ảnh 2000×1020 → khối cao ~½ bề ngang). Trên mobile luôn cao tối thiểu 260px để chữ không bị chật.', 'homeviet' ),
				'value'   => 'ratio',
				'choices' => array(
					'ratio' => __( 'Theo tỉ lệ ảnh', 'homeviet' ),
					'50'    => __( '50% chiều cao màn hình', 'homeviet' ),
					'70'    => __( '70% chiều cao màn hình', 'homeviet' ),
					'100'   => __( 'Toàn màn hình', 'homeviet' ),
				),
			),
			'overlay' => array(
				'type'       => 'slider',
				'label'      => __( 'Độ tối lớp phủ (%)', 'homeviet' ),
				'desc'       => __( 'Ảnh càng sáng/nhiều chi tiết thì càng cần tối để chữ trắng dễ đọc. Mẫu amazgroup khoảng 40–50%.', 'homeviet' ),
				'value'      => 45,
				'properties' => array(
					'min'  => 0,
					'max'  => 90,
					'step' => 5,
				),
			),
			'hover_zoom' => array(
				'type'         => 'switch',
				'label'        => __( 'Phóng ảnh khi rê chuột', 'homeviet' ),
				'value'        => 'yes',
				'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
				'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
			),
		),
	),
);
