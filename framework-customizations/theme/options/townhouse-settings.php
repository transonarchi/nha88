<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Tab "Nhà phố" trong Giao diện > Theme Settings.
 * Dùng bởi inc/class-townhouse.php (đọc bằng fw_get_db_settings_option() / get_option()).
 */

$options = array(
	'townhouse' => array(
		'type'    => 'tab',
		'title'   => 'Nhà phố',
		'options' => array(
			'townhouse_spec_content' => array(
				'label'         => 'Quy cách hồ sơ',
				'desc'          => 'Thông tin chung, hiển thị ở mọi trang Nhà phố (dưới các thông số, trên form đăng ký tư vấn).',
				'type'          => 'wp-editor',
				'size'          => 'large',
				'editor_height' => '300',
				'value'         => '',
				'fw-storage'    => array(
					'type'      => 'wp-option',
					'wp-option' => 'townhouse_spec_content',
				),
			),
			'townhouse_form_title' => array(
				'label' => 'Tiêu đề form đăng ký tư vấn',
				'desc'  => 'Hiển thị phía trên ô số điện thoại. Để trống thì không hiển thị tiêu đề.',
				'type'  => 'text',
				'value' => 'Đăng ký tư vấn',
			),
			'townhouse_form_button_text' => array(
				'label' => 'Nhãn nút gửi form đăng ký tư vấn',
				'type'  => 'text',
				'value' => 'ĐĂNG KÝ TƯ VẤN',
			),
			'townhouse_form_placeholder' => array(
				'label' => 'Gợi ý trong ô số điện thoại',
				'type'  => 'text',
				'value' => 'Nhập số điện thoại của bạn',
			),
			'townhouse_form_success_text' => array(
				'label' => 'Thông báo gửi thành công',
				'type'  => 'textarea',
				'value' => 'Yêu cầu của Quý khách đã được gửi đi. Trợ lý của KTS. Trần Sơn sẽ liên hệ tư vấn trong thời gian sớm nhất. Xin cảm ơn!',
			),
			'townhouse_floor_options' => array(
				'label' => 'Danh sách số tầng',
				'desc'  => 'Các số tầng để chọn ở trang sửa Nhà phố, thanh lọc và shortcode. Nhập các số nguyên (1 đến 99) cách nhau bằng dấu phẩy, ví dụ: 4, 5, 6, 7, 8. Bỏ một số khỏi danh sách không làm mất số tầng đã lưu của các bài cũ.',
				'type'  => 'text',
				'value' => '4, 5, 6, 7, 8',
			),
			'townhouse_archive_heading' => array(
				'label' => 'Tiêu đề trang danh sách',
				'desc'  => 'Tiêu đề (H1) của trang /nha-pho/. Trang Phong cách dùng tên phong cách. Để trống thì không hiển thị tiêu đề.',
				'type'  => 'text',
				'value' => 'Nhà phố',
			),
			'townhouse_archive_per_page' => array(
				'label' => 'Số Nhà phố mỗi lần hiển thị (trang danh sách)',
				'desc'  => 'Cũng là số bài thêm vào mỗi lần bấm Xem thêm (tối đa 24). Nên là bội số của số cột.',
				'type'  => 'text',
				'value' => '12',
			),
			'townhouse_archive_columns' => array(
				'label'   => 'Số cột trên desktop (trang danh sách)',
				'type'    => 'select',
				'value'   => '3',
				'choices' => array(
					'2' => '2 cột',
					'3' => '3 cột',
					'4' => '4 cột',
				),
			),
			'townhouse_filter_width_ranges' => array(
				'type'            => 'addable-popup',
				'label'           => 'Khoảng Mặt tiền trên thanh lọc',
				'desc'            => 'Mỗi dòng là một lựa chọn của khách. Từ / Đến tính bằng m, để trống một đầu nếu không giới hạn (ví dụ "Dưới 5 m": chỉ nhập Đến = 5). Không có dòng nào thì ẩn bộ lọc này.',
				'template'        => '{{=label}}',
				'popup-title'     => 'Khoảng mặt tiền',
				'size'            => 'small',
				'limit'           => 0,
				'add-button-text' => 'Thêm khoảng',
				'sortable'        => true,
				'popup-options'   => array(
					'label' => array(
						'label' => 'Nhãn hiển thị',
						'type'  => 'text',
						'desc'  => 'Ví dụ: Dưới 5 m, 5 - 7 m, Trên 7 m',
					),
					'from'  => array(
						'label' => 'Từ (m)',
						'type'  => 'text',
					),
					'to'    => array(
						'label' => 'Đến (m)',
						'type'  => 'text',
					),
				),
			),
			'townhouse_filter_price_ranges' => array(
				'type'            => 'addable-popup',
				'label'           => 'Khoảng Thiết kế trọn gói trên thanh lọc',
				'desc'            => 'Mỗi dòng là một lựa chọn của khách. Từ / Đến tính bằng đ, nhập số (ví dụ 5000000000), để trống một đầu nếu không giới hạn. Không có dòng nào thì ẩn bộ lọc này.',
				'template'        => '{{=label}}',
				'popup-title'     => 'Khoảng giá',
				'size'            => 'small',
				'limit'           => 0,
				'add-button-text' => 'Thêm khoảng',
				'sortable'        => true,
				'popup-options'   => array(
					'label' => array(
						'label' => 'Nhãn hiển thị',
						'type'  => 'text',
						'desc'  => 'Ví dụ: Dưới 5 tỷ, 5 - 8 tỷ, Trên 8 tỷ',
					),
					'from'  => array(
						'label' => 'Từ (đ)',
						'type'  => 'text',
					),
					'to'    => array(
						'label' => 'Đến (đ)',
						'type'  => 'text',
					),
				),
			),
			'townhouse_apply_menu' => array(
				'label'      => 'Menu trên',
				'desc'       => 'Menu mặc định cho các trang Nhà phố. Từng bài có thể chọn menu riêng (ưu tiên hơn). Để trống (cả ở bài lẫn ở đây) thì không hiển thị menu.',
				'type'       => 'multi-select',
				'population' => 'taxonomy',
				'source'     => 'nav_menu',
				'limit'      => 1,
			),
			'townhouse_display_menu' => array(
				'label'        => 'Hiển thị menu?',
				'desc'         => 'Mặc định cho các trang Nhà phố. Từng bài có thể chọn riêng (ưu tiên hơn).',
				'type'         => 'switch',
				'value'        => 'yes',
				'left-choice'  => array(
					'value' => 'no',
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Có',
				),
			),
		),
	),
);
