<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	array(
		'type'    => 'tab',
		'title'   => __( 'Nội dung', 'homeviet' ),
		'options' => array(
			'title'     => array(
				'type'  => 'textarea',
				'label' => __( 'Tiêu đề', 'homeviet' ),
				'desc'  => __( 'Xuống dòng được giữ nguyên (vd. tách 2 dòng như mẫu). Để trống nếu không cần.', 'homeviet' ),
				'value' => "Quy trình thiết kế\nbiệt thự tại Home Việt",
				'attr'  => array( 'rows' => 2 ),
			),
			'subtitle'  => array(
				'type'  => 'textarea',
				'label' => __( 'Mô tả ngắn', 'homeviet' ),
				'desc'  => __( '1–2 câu dưới tiêu đề. Để trống nếu không cần.', 'homeviet' ),
				'value' => '',
				'attr'  => array( 'rows' => 2 ),
			),
			'title_tag' => array(
				'type'    => 'select',
				'label'   => __( 'Thẻ tiêu đề', 'homeviet' ),
				'desc'    => __( 'Chỉ ảnh hưởng SEO, không đổi giao diện.', 'homeviet' ),
				'value'   => 'h2',
				'choices' => array(
					'h2' => 'H2',
					'h3' => 'H3',
					'p'  => __( 'Đoạn văn (p)', 'homeviet' ),
				),
			),
			'steps'     => array(
				'type'          => 'addable-popup',
				'label'         => __( 'Các bước', 'homeviet' ),
				'desc'          => __( 'Số thứ tự tự đánh theo vị trí. Kéo thả để sắp xếp.', 'homeviet' ),
				'popup-title'   => __( 'Thêm / sửa bước', 'homeviet' ),
				'template'      => '{{- title }}',
				'size'          => 'small',
				'value'         => array(),
				'popup-options' => array(
					'title' => array(
						'type'  => 'textarea',
						'label' => __( 'Tên bước', 'homeviet' ),
						'desc'  => __( 'Ngắn gọn 3–8 chữ, tự in hoa. Xuống dòng được giữ nguyên trên desktop để ngắt dòng đẹp như mẫu.', 'homeviet' ),
						'value' => '',
						'attr'  => array( 'rows' => 2 ),
					),
					'phase' => array(
						'type'  => 'text',
						'label' => __( 'Bắt đầu giai đoạn', 'homeviet' ),
						'desc'  => __( 'Chỉ điền ở bước ĐẦU TIÊN của mỗi giai đoạn, vd "Khảo sát & Thiết kế". Hiện thành tiêu đề nhóm "GIAI ĐOẠN 01 | …" ở chế độ Danh sách trên mobile; sơ đồ không hiện. Để trống ở các bước còn lại.', 'homeviet' ),
						'value' => '',
					),
				),
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => __( 'Hiển thị', 'homeviet' ),
		'options' => array(
			'cols'   => array(
				'type'    => 'select',
				'label'   => __( 'Số bước mỗi hàng (desktop)', 'homeviet' ),
				'desc'    => __( 'Hàng chẵn chạy ngược chiều (phải → trái) để tạo đường uốn khúc. 12 bước × 4/hàng = 3 hàng như mẫu.', 'homeviet' ),
				'value'   => '4',
				'choices' => array(
					'3' => '3',
					'4' => __( '4 (như mẫu)', 'homeviet' ),
					'5' => '5',
					'6' => '6',
				),
			),
			'mobile_view' => array(
				'type'    => 'select',
				'label'   => __( 'Mobile: mở sẵn chế độ', 'homeviet' ),
				'desc'    => __( 'Dưới 992px có nút chuyển "Danh sách / Sơ đồ luồng". Danh sách dễ đọc hơn trên điện thoại; Sơ đồ luồng phải vuốt ngang.', 'homeviet' ),
				'value'   => 'list',
				'choices' => array(
					'list' => __( 'Danh sách', 'homeviet' ),
					'flow' => __( 'Sơ đồ luồng', 'homeviet' ),
				),
			),
			'scheme' => array(
				'type'    => 'select',
				'label'   => __( 'Nền', 'homeviet' ),
				'desc'    => __( 'Tối: xám than → đen, ánh champagne nhẹ góc trái, theo tông transonarchi.com (khối tự có đệm trên/dưới). Trong suốt: theo nền của Section.', 'homeviet' ),
				'value'   => 'dark',
				'choices' => array(
					'dark'        => __( 'Tối (theo transonarchi.com)', 'homeviet' ),
					'transparent' => __( 'Trong suốt', 'homeviet' ),
				),
			),
		),
	),
);
