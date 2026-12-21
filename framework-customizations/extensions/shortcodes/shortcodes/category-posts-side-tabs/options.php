<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }

/*
 * Lấy nguyên option "Danh sách tab" của category-posts-tabs (Loại bài + bộ lọc động theo loại)
 * → thêm loại bài mới vào includes/sources.php bên đó thì shortcode này cũng có luôn.
 */
require dirname( dirname( __FILE__ ) ) . '/category-posts-tabs/options.php';
$hv_cpst_tabs = $options['tabs'];

$options = array(
	array(
		'type'    => 'tab',
		'title'   => 'Nội dung',
		'options' => array(
			'title'      => array(
				'type'  => 'text',
				'label' => 'Tiêu đề',
				'desc'  => 'Ví dụ: Studio. Để trống nếu không cần.',
				'value' => '',
			),
			'title_tag'  => array(
				'type'    => 'select',
				'label'   => 'Thẻ tiêu đề',
				'desc'    => 'Trang đã có H1 thì chọn H2. Tên bài trong card do loop của loại bài quyết định.',
				'value'   => 'h2',
				'choices' => array(
					'h2' => 'H2',
					'h3' => 'H3',
				),
			),
			'desc'       => array(
				'type'  => 'textarea',
				'label' => 'Mô tả dưới tiêu đề',
				'desc'  => 'Một dòng ngắn, ví dụ: "Biệt thự tân cổ điển và hiện đại đã thiết kế".',
				'value' => '',
			),
			'tabs'       => $hv_cpst_tabs,
			'link'       => array(
				'type'  => 'text',
				'label' => 'Link',
				'desc'  => 'Đường dẫn của nút cuối cột trái. Để trống = không hiện nút.',
				'value' => '',
			),
			'link_label' => array(
				'type'  => 'text',
				'label' => 'Nhãn link',
				'value' => 'Xem tất cả',
			),
		),
	),
	array(
		'type'    => 'tab',
		'title'   => 'Hiển thị',
		'options' => array(
			'columns' => array(
				'type'    => 'select',
				'label'   => 'Số cột (màn hình lớn)',
				'desc'    => 'Card dùng giao diện loop của từng loại bài nên khá rộng: 2 cột là mặc định. Máy tính bảng 2 cột, điện thoại 1 cột.',
				'value'   => '2',
				'choices' => array(
					'2' => '2 cột',
					'3' => '3 cột',
				),
			),
			'sticky'  => array(
				'type'         => 'switch',
				'label'        => 'Cột trái bám theo khi cuộn',
				'desc'         => 'Màn hình lớn: cột trái đứng yên trong khi cuộn qua lưới bài dài.',
				'value'        => 'yes',
				'left-choice'  => array( 'value' => 'no', 'label' => 'Tắt' ),
				'right-choice' => array( 'value' => 'yes', 'label' => 'Bật' ),
			),
		),
	),
);
