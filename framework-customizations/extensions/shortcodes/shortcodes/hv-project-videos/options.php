<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	array(
		'type'    => 'tab',
		'title'   => __( 'Nội dung', 'homeviet' ),
		'options' => array(
			'eyebrow'   => array(
				'type'  => 'text',
				'label' => __( 'Nhãn nhỏ', 'homeviet' ),
				'desc'  => __( 'Dòng chữ hoa nhỏ phía trên tiêu đề. Để trống nếu không cần.', 'homeviet' ),
				'value' => __( 'Thực tế công trình', 'homeviet' ),
			),
			'title'     => array(
				'type'  => 'text',
				'label' => __( 'Tiêu đề', 'homeviet' ),
				'value' => __( 'Video công trình thực tế', 'homeviet' ),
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
				'label'         => __( 'Các video', 'homeviet' ),
				'desc'          => __( 'Kéo thả để sắp xếp.', 'homeviet' ),
				'popup-title'   => __( 'Thêm / sửa video', 'homeviet' ),
				'template'      => '{{- title || url || "(Video tải lên)" }}',
				'size'          => 'small',
				'value'         => array(),
				'popup-options' => array(
					// Không khai báo 'source' = video cũ (trước khi có lựa chọn này) → coi là YouTube
					'source'    => array(
						'type'    => 'select',
						'label'   => __( 'Nguồn video', 'homeviet' ),
						'desc'    => __( 'YouTube: điền "Link YouTube". Tải lên: chọn file mp4 hoặc điền link mp4. Ô của nguồn còn lại bỏ qua.', 'homeviet' ),
						'value'   => 'youtube',
						'choices' => array(
							'youtube' => 'YouTube',
							'upload'  => __( 'Video tải lên (mp4)', 'homeviet' ),
						),
					),
					'url'       => array(
						'type'  => 'text',
						'label' => __( 'Link YouTube', 'homeviet' ),
						'desc'  => __( 'Nguồn YouTube. Nhận mọi dạng link: youtube.com/watch?v=…, youtu.be/…, youtube.com/shorts/…, hoặc chỉ mã video 11 ký tự.', 'homeviet' ),
						'value' => '',
					),
					'video'     => array(
						'type'        => 'upload',
						'label'       => __( 'File video (mp4)', 'homeviet' ),
						'desc'        => __( 'Nguồn tải lên. Nên nén H.264, 1080p, dưới ~30MB: hosting tự phục vụ video nên file nặng sẽ tải chậm.', 'homeviet' ),
						'images_only' => false,
						'files_ext'   => array( 'mp4' ),
					),
					'video_url' => array(
						'type'  => 'text',
						'label' => __( 'Hoặc link mp4', 'homeviet' ),
						'desc'  => __( 'Nguồn tải lên. Nếu nhập, link này được ưu tiên hơn file tải lên (vd. video để trên CDN).', 'homeviet' ),
						'value' => '',
					),
					'title'     => array(
						'type'  => 'text',
						'label' => __( 'Tên video', 'homeviet' ),
						'desc'  => __( 'Để trống: YouTube tự lấy tên video (cache 1 tuần); video tải lên lấy tiêu đề file trong Thư viện.', 'homeviet' ),
						'value' => '',
					),
					'thumb'     => array(
						'type'        => 'upload',
						'label'       => __( 'Ảnh đại diện', 'homeviet' ),
						'desc'        => __( 'YouTube: để trống thì dùng thumbnail YouTube. Video tải lên: NÊN có ảnh, để trống thì lấy khung hình đầu video (trình duyệt phải tải thêm dữ liệu video). Tỉ lệ 16:9.', 'homeviet' ),
						'images_only' => true,
					),
				),
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => __( 'Hiển thị', 'homeviet' ),
		'options' => array(
			'scheme'   => array(
				'type'    => 'select',
				'label'   => __( 'Tông màu', 'homeviet' ),
				'desc'    => __( 'Tối: chữ trắng theo tông chung của theme. Sáng: nền be, chữ đen như mẫu nhadepshouse.', 'homeviet' ),
				'value'   => 'dark',
				'choices' => array(
					'dark'  => __( 'Tối (theo theme)', 'homeviet' ),
					'light' => __( 'Sáng (nền be)', 'homeviet' ),
				),
			),
			'per_view' => array(
				'type'    => 'select',
				'label'   => __( 'Số thẻ hiện trên desktop', 'homeviet' ),
				'desc'    => __( 'Số lẻ (2.5) để thẻ cuối bị cắt một phần, gợi ý khách vuốt tiếp. Tablet tự giảm còn 1.6, mobile luôn 1 thẻ trọn khung.', 'homeviet' ),
				'value'   => '2.3',
				'choices' => array(
					'1.5' => '1.5',
					'2'   => '2',
					'2.3' => __( '2.3 (như mẫu)', 'homeviet' ),
					'2.5' => '2.5',
					'3'   => '3',
				),
			),
			'loop'     => array(
				'type'         => 'switch',
				'label'        => __( 'Lặp vòng', 'homeviet' ),
				'desc'         => __( 'Bật: bấm tiếp ở thẻ cuối sẽ quay về đầu. Tắt (như mẫu): nút mờ đi khi tới đầu/cuối.', 'homeviet' ),
				'value'        => 'no',
				'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
				'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
			),
		),
	),
);
