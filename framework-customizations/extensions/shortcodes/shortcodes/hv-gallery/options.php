<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$options = array(
	'medias'  => array(
		'type'        => 'media-gallery',
		'label'       => __( 'Ảnh & Video', 'homeviet' ),
		'desc'        => __( 'Chọn ảnh/video từ thư viện hoặc dán link YouTube, Vimeo. Kéo thả để sắp xếp. Ô bên phải mỗi mục để nhập mô tả (hiện khi rê chuột / chạm vào ảnh, video ở trang ngoài). Video: bấm "Chọn poster" để gắn ảnh đại diện — video MP4 chưa có poster (khung viền vàng) làm trang tải chậm vì trình duyệt phải tải video để lấy khung hình.', 'homeviet' ),
		'media_types' => array( 'image', 'video' ),
		'allow_links' => true,
		'allow_poster' => true, // mục video / link có nút Chọn poster ngay trong danh sách (lưu poster_id)
		'value'       => array(),
	),
	'columns' => array(
		'type'    => 'select',
		'label'   => __( 'Số cột (màn hình lớn)', 'homeviet' ),
		'desc'    => __( 'Mobile luôn 2 cột (riêng tuỳ chọn 2 cột thì mobile 1 cột).', 'homeviet' ),
		'value'   => '4',
		'choices' => array(
			'2' => '2 cột',
			'3' => '3 cột',
			'4' => '4 cột',
		),
	),
	'layout'  => array(
		'type'    => 'select',
		'label'   => __( 'Kiểu hiển thị', 'homeviet' ),
		'desc'    => __( 'So le: mỗi ảnh hẹp hơn ô cột, lệch trái/phải và đẩy xuống theo mẫu 8 ảnh lặp lại (giống "Kiến trúc so le"), mẫu nối tiếp liền mạch khi bấm "Xem thêm". Mobile giảm độ so le; riêng tuỳ chọn 2 cột (mobile 1 cột) thì mobile không so le.', 'homeviet' ),
		'value'   => 'masonry',
		'choices' => array(
			'masonry'        => __( 'Masonry (ảnh lấp đầy cột)', 'homeviet' ),
			'stagger_soft'   => __( 'So le – nhẹ', 'homeviet' ),
			'stagger_normal' => __( 'So le – vừa', 'homeviet' ),
			'stagger_strong' => __( 'So le – mạnh', 'homeviet' ),
		),
	),
	'per_page'   => array(
		'type'  => 'number',
		'attr'  => array( 'min' => 0, 'step' => 1, 'class' => 'fw-option-width-short' ),
		'label' => __( 'Số lượng hiển thị', 'homeviet' ),
		'desc'  => __( 'Số mục hiện lúc đầu, cũng là số mục thêm vào mỗi lần bấm "Xem thêm". Để 0 = hiển thị tất cả. Nên chọn bội số của số cột (vd. 4 cột → 12, 16, 20) để hàng cuối không bị lẻ.', 'homeviet' ),
		'value' => '12',
	),
	// Giữ key 'pagination' (không đổi tên) để các gallery đã lưu vẫn giữ đúng lựa chọn Bật/Tắt
	'pagination' => array(
		'type'         => 'switch',
		'label'        => __( 'Nút "Xem thêm"', 'homeviet' ),
		'desc'         => __( 'Bật: hiện nút bên dưới, mỗi lần bấm thêm "Số lượng hiển thị" mục vào cuối danh sách. Tắt: chỉ hiện N mục đầu tiên (vd. khối giới thiệu ở trang chủ).', 'homeviet' ),
		'value'        => 'yes',
		'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
		'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
	),
	'load_more_text' => array(
		'type'  => 'text',
		'label' => __( 'Chữ trên nút', 'homeviet' ),
		'desc'  => __( 'Để trống = "Xem thêm".', 'homeviet' ),
		'value' => 'Xem thêm',
	),
	'gap'     => array(
		'type'    => 'select',
		'label'   => __( 'Khoảng cách', 'homeviet' ),
		'desc'    => __( 'Gutter của Bootstrap (g-0 … g-4).', 'homeviet' ),
		'value'   => '3',
		'choices' => array(
			'0' => 'Không (g-0)',
			'1' => 'Rất nhỏ (g-1)',
			'2' => 'Nhỏ (g-2)',
			'3' => 'Vừa (g-3)',
			'4' => 'Lớn (g-4)',
		),
	),
);
