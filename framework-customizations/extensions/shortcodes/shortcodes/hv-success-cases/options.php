<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	array(
		'type'    => 'tab',
		'title'   => __( 'Nội dung', 'homeviet' ),
		'options' => array(
			'title'     => array(
				'type'  => 'text',
				'label' => __( 'Tiêu đề', 'homeviet' ),
				'desc'  => __( 'Dùng chung cho mọi câu chuyện. Để trống nếu không cần.', 'homeviet' ),
				'value' => __( 'Câu chuyện khách hàng', 'homeviet' ),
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
			'items'     => array(
				'type'          => 'addable-popup',
				'label'         => __( 'Các câu chuyện', 'homeviet' ),
				'desc'          => __( 'Từ 2 câu chuyện trở lên sẽ hiện nút trước/sau. Kéo thả để sắp xếp.', 'homeviet' ),
				'popup-title'   => __( 'Thêm / sửa câu chuyện', 'homeviet' ),
				'template'      => '{{- label || description }}',
				'size'          => 'medium',
				'value'         => array(),
				'popup-options' => array(
					'video'       => array(
						'type'        => 'upload',
						'label'       => __( 'Video (mp4)', 'homeviet' ),
						'desc'        => __( 'Video dọc 9:16 quay bằng điện thoại là hợp nhất. Nên nén còn dưới ~15MB. Video tự phát (tắt tiếng) khi cuộn tới, có nút bật tiếng.', 'homeviet' ),
						'images_only' => false,
						'files_ext'   => array( 'mp4' ),
					),
					'video_url'   => array(
						'type'  => 'text',
						'label' => __( 'Hoặc link video mp4', 'homeviet' ),
						'desc'  => __( 'Nếu nhập, link này được ưu tiên hơn video tải lên (vd. video để trên CDN).', 'homeviet' ),
						'value' => '',
					),
					'poster'      => array(
						'type'        => 'upload',
						'label'       => __( 'Ảnh đại diện', 'homeviet' ),
						'desc'        => __( 'Bắt buộc. Hiện trong lúc video tải, đồng thời làm nền mờ phía sau. Không có video thì khung giữa hiện ảnh này.', 'homeviet' ),
						'images_only' => true,
					),
					'label'       => array(
						'type'  => 'text',
						'label' => __( 'Tên công trình / khách hàng', 'homeviet' ),
						'desc'  => __( 'Dòng nhỏ phía trên mô tả, vd "Biệt thự tân cổ điển – Hải Phòng". Để trống nếu không cần.', 'homeviet' ),
						'value' => '',
					),
					'description' => array(
						'type'  => 'textarea',
						'label' => __( 'Mô tả', 'homeviet' ),
						'desc'  => __( 'Xuống dòng được giữ nguyên, không nhận HTML.', 'homeviet' ),
						'value' => '',
						'attr'  => array( 'rows' => 4 ),
					),
					'button_text' => array(
						'type'  => 'text',
						'label' => __( 'Chữ trên nút', 'homeviet' ),
						'desc'  => __( 'Để trống chữ hoặc link thì không hiện nút.', 'homeviet' ),
						'value' => __( 'Tư vấn ngay', 'homeviet' ),
					),
					'button_url'  => array(
						'type'  => 'text',
						'label' => __( 'Link của nút', 'homeviet' ),
						'desc'  => __( 'Link đầy đủ, link nội bộ (/lien-he/), tel:, Zalo hoặc neo (#form-lien-he).', 'homeviet' ),
						'value' => '',
					),
					'button_open' => array(
						'type'    => 'select',
						'label'   => __( 'Cách mở link', 'homeviet' ),
						'desc'    => __( 'Popup: mở trong khung popup của theme, chỉ áp dụng với link http(s).', 'homeviet' ),
						'value'   => 'self',
						'choices' => array(
							'self'  => __( 'Cùng tab', 'homeviet' ),
							'blank' => __( 'Tab mới', 'homeviet' ),
							'popup' => __( 'Popup', 'homeviet' ),
						),
					),
				),
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => __( 'Hiển thị', 'homeviet' ),
		'options' => array(
			'ratio'   => array(
				'type'    => 'select',
				'label'   => __( 'Tỉ lệ video', 'homeviet' ),
				'desc'    => __( 'Video dọc: đặt giữa màn hình, hai bên là ảnh đại diện làm mờ. Video ngang 16:9: phủ kín màn hình.', 'homeviet' ),
				'value'   => '9x16',
				'choices' => array(
					'9x16' => __( '9:16 (dọc, như mẫu)', 'homeviet' ),
					'4x5'  => '4:5',
					'1x1'  => '1:1',
					'16x9' => __( '16:9 (ngang, phủ kín)', 'homeviet' ),
				),
			),
			'scroll'  => array(
				'type'    => 'select',
				'label'   => __( 'Độ dài hiệu ứng cuộn', 'homeviet' ),
				'desc'    => __( 'Tổng chiều cao khối. Khung video mở rộng dần khi khối cuộn vào, sau đó ghim lại trong lúc chữ hiện ra. Càng dài hiệu ứng càng chậm. Mẫu sunyao dùng 200%.', 'homeviet' ),
				'value'   => '200',
				'choices' => array(
					'150' => __( '150% chiều cao màn hình', 'homeviet' ),
					'200' => __( '200% chiều cao màn hình', 'homeviet' ),
					'250' => __( '250% chiều cao màn hình', 'homeviet' ),
				),
			),
			'overlay' => array(
				'type'       => 'slider',
				'label'      => __( 'Độ tối lớp phủ khi chữ hiện (%)', 'homeviet' ),
				'desc'       => __( 'Lớp phủ tối dần từ 0 đến giá trị này cùng lúc chữ hiện ra, đậm hơn ở góc dưới trái nơi đặt chữ.', 'homeviet' ),
				'value'      => 55,
				'properties' => array(
					'min'  => 20,
					'max'  => 90,
					'step' => 5,
				),
			),
			'sound'   => array(
				'type'         => 'switch',
				'label'        => __( 'Nút bật/tắt tiếng', 'homeviet' ),
				'desc'         => __( 'Trình duyệt chỉ cho tự phát khi tắt tiếng; nút này để khách chủ động bật.', 'homeviet' ),
				'value'        => 'yes',
				'left-choice'  => array( 'value' => 'no', 'label' => __( 'Ẩn', 'homeviet' ) ),
				'right-choice' => array( 'value' => 'yes', 'label' => __( 'Hiện', 'homeviet' ) ),
			),
		),
	),
);
