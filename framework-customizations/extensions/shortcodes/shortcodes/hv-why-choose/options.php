<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

$hv_wc_open_choices = array(
	'self'  => __( 'Cùng tab', 'homeviet' ),
	'blank' => __( 'Tab mới', 'homeviet' ),
	'popup' => __( 'Popup', 'homeviet' ),
);

$options = array(
	array(
		'type'    => 'tab',
		'title'   => __( 'Nội dung', 'homeviet' ),
		'options' => array(
			'title'       => array(
				'type'  => 'text',
				'label' => __( 'Tiêu đề', 'homeviet' ),
				'desc'  => __( 'Để trống nếu không cần tiêu đề.', 'homeviet' ),
				'value' => __( 'Vì sao chọn Home Việt Design', 'homeviet' ),
			),
			'title_tag'   => array(
				'type'    => 'select',
				'label'   => __( 'Thẻ tiêu đề', 'homeviet' ),
				'desc'    => __( 'Chỉ ảnh hưởng SEO, không đổi giao diện. Trang đã có H1 thì chọn H2.', 'homeviet' ),
				'value'   => 'h2',
				'choices' => array(
					'h2' => 'H2',
					'h3' => 'H3',
					'p'  => __( 'Đoạn văn (p)', 'homeviet' ),
				),
			),
			'button_text' => array(
				'type'  => 'text',
				'label' => __( 'Chữ trên nút', 'homeviet' ),
				'desc'  => __( 'Nút nằm bên phải tiêu đề. Để trống chữ hoặc link thì không hiện nút.', 'homeviet' ),
				'value' => __( 'Xem thêm', 'homeviet' ),
			),
			'button_url'  => array(
				'type'  => 'text',
				'label' => __( 'Link của nút', 'homeviet' ),
				'desc'  => __( 'Link đầy đủ (https://…), link nội bộ (/gioi-thieu/), tel:, Zalo hoặc neo (#lien-he).', 'homeviet' ),
				'value' => '',
			),
			'button_open' => array(
				'type'    => 'select',
				'label'   => __( 'Cách mở link của nút', 'homeviet' ),
				'desc'    => __( 'Popup: mở trong khung popup của theme, chỉ áp dụng với link http(s).', 'homeviet' ),
				'value'   => 'self',
				'choices' => $hv_wc_open_choices,
			),
			'items'       => array(
				'type'          => 'addable-popup',
				'label'         => __( 'Các thẻ', 'homeviet' ),
				'desc'          => __( 'Bố cục "1 lớn + 2 nhỏ" đẹp nhất với đúng 3 thẻ. Kéo thả để sắp xếp – thẻ đầu tiên là thẻ lớn.', 'homeviet' ),
				'popup-title'   => __( 'Thêm / sửa thẻ', 'homeviet' ),
				'template'      => '{{- number }} — {{- text }}',
				'size'          => 'medium',
				'value'         => array(),
				'popup-options' => array(
					'image'     => array(
						'type'        => 'upload',
						'label'       => __( 'Ảnh nền', 'homeviet' ),
						'desc'        => __( 'Ảnh phủ kín thẻ, phần thừa bị cắt (giữ tâm ảnh). Thẻ lớn nên dùng ảnh dọc/vuông, thẻ nhỏ dùng ảnh ngang.', 'homeviet' ),
						'images_only' => true,
					),
					'number'    => array(
						'type'  => 'text',
						'label' => __( 'Con số', 'homeviet' ),
						'desc'  => __( 'Vd: 15+, 200+, 1.000+, 98%. Phần số sẽ đếm tăng dần khi cuộn tới; chữ/ký hiệu trước-sau giữ nguyên.', 'homeviet' ),
						'value' => '',
					),
					'text'      => array(
						'type'  => 'textarea',
						'label' => __( 'Mô tả', 'homeviet' ),
						'desc'  => __( 'Một câu ngắn. Xuống dòng được giữ nguyên, không nhận HTML.', 'homeviet' ),
						'value' => '',
						'attr'  => array( 'rows' => 2 ),
					),
					'link_url'  => array(
						'type'  => 'text',
						'label' => __( 'Link của thẻ', 'homeviet' ),
						'desc'  => __( 'Có link thì cả thẻ bấm được và hiện mũi tên →. Để trống = thẻ tĩnh.', 'homeviet' ),
						'value' => '',
					),
					'link_open' => array(
						'type'    => 'select',
						'label'   => __( 'Cách mở link của thẻ', 'homeviet' ),
						'value'   => 'self',
						'choices' => $hv_wc_open_choices,
					),
				),
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => __( 'Hiển thị', 'homeviet' ),
		'options' => array(
			'layout'     => array(
				'type'    => 'select',
				'label'   => __( 'Bố cục (màn hình ≥ 992px)', 'homeviet' ),
				'desc'    => __( 'Màn hình nhỏ hơn tự chuyển: tablet 2 cột (thẻ đầu chiếm cả hàng), mobile 1 cột.', 'homeviet' ),
				'value'   => 'featured',
				'choices' => array(
					'featured' => __( '1 thẻ lớn trái + các thẻ nhỏ phải', 'homeviet' ),
					'grid-3'   => __( 'Lưới đều 3 cột', 'homeviet' ),
					'grid-2'   => __( 'Lưới đều 2 cột', 'homeviet' ),
				),
			),
			'row_height' => array(
				'type'       => 'slider',
				'label'      => __( 'Chiều cao mỗi hàng thẻ (px, desktop)', 'homeviet' ),
				'desc'       => __( 'Bố cục "1 lớn + 2 nhỏ": thẻ lớn cao gấp đôi giá trị này (cộng khoảng cách). Mẫu khoảng 280px.', 'homeviet' ),
				'value'      => 280,
				'properties' => array(
					'min'  => 200,
					'max'  => 480,
					'step' => 10,
				),
			),
			'overlay'    => array(
				'type'       => 'slider',
				'label'      => __( 'Độ tối lớp phủ dưới chữ (%)', 'homeviet' ),
				'desc'       => __( 'Lớp phủ chuyển màu từ đáy thẻ lên, giúp chữ trắng dễ đọc trên ảnh sáng.', 'homeviet' ),
				'value'      => 70,
				'properties' => array(
					'min'  => 0,
					'max'  => 100,
					'step' => 5,
				),
			),
			'counter'    => array(
				'type'         => 'switch',
				'label'        => __( 'Hiệu ứng đếm số', 'homeviet' ),
				'value'        => 'yes',
				'left-choice'  => array( 'value' => 'no', 'label' => __( 'Tắt', 'homeviet' ) ),
				'right-choice' => array( 'value' => 'yes', 'label' => __( 'Bật', 'homeviet' ) ),
			),
		),
	),
);
