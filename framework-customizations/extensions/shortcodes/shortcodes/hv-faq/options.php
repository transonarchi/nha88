<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	'title'       => array(
		'type'  => 'text',
		'label' => __( 'Tiêu đề', 'homeviet' ),
		'desc'  => __( 'Để trống nếu không cần tiêu đề.', 'homeviet' ),
		'value' => __( 'Câu hỏi thường gặp', 'homeviet' ),
	),
	'title_tag'   => array(
		'type'    => 'select',
		'label'   => __( 'Thẻ tiêu đề', 'homeviet' ),
		'desc'    => __( 'Câu hỏi tự dùng thẻ nhỏ hơn 1 cấp (tiêu đề H2 → câu hỏi H3). Trang đã có H1 thì chọn H2.', 'homeviet' ),
		'value'   => 'h2',
		'choices' => array(
			'h2' => 'H2',
			'h3' => 'H3',
			'h4' => 'H4',
		),
	),
	'items'       => array(
		'type'          => 'addable-popup',
		'label'         => __( 'Câu hỏi', 'homeviet' ),
		'desc'          => __( 'Thêm câu hỏi, kéo thả để sắp xếp.', 'homeviet' ),
		'popup-title'   => __( 'Thêm / sửa câu hỏi', 'homeviet' ),
		'template'      => '{{- question }}',
		'size'          => 'large',
		'value'         => array(),
		'popup-options' => array(
			'question' => array(
				'type'  => 'text',
				'label' => __( 'Câu hỏi', 'homeviet' ),
			),
			'answer'   => array(
				'type'  => 'wp-editor',
				'size'  => 'large',
				'label' => __( 'Trả lời', 'homeviet' ),
			),
		),
	),
	'open_first'  => array(
		'type'         => 'switch',
		'label'        => __( 'Mở sẵn câu đầu tiên', 'homeviet' ),
		'value'        => 'yes',
		'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
		'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
	),
	'single_open' => array(
		'type'         => 'switch',
		'label'        => __( 'Chỉ mở 1 câu một lúc', 'homeviet' ),
		'desc'         => __( 'Bật: mở câu này thì câu đang mở tự đóng. Tắt: mở được nhiều câu cùng lúc.', 'homeviet' ),
		'value'        => 'yes',
		'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
		'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
	),
	'schema'      => array(
		'type'         => 'switch',
		'label'        => __( 'Dữ liệu cấu trúc FAQPage', 'homeviet' ),
		'desc'         => __( 'Chèn JSON-LD schema.org/FAQPage giúp Google và các công cụ AI hiểu nội dung hỏi – đáp. Google đã ngừng hiển thị FAQ rich result (5/2026) nhưng markup vẫn hợp lệ. Mỗi trang chỉ xuất 1 khối FAQPage (của shortcode đầu tiên bật tuỳ chọn này).', 'homeviet' ),
		'value'        => 'yes',
		'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
		'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
	),
);
