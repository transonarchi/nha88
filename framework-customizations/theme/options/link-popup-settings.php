<?php
if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Tab "Popup link điều hướng" trong Giao diện > Theme Settings.
 * Dùng bởi inc/class-link-popup.php (đọc bằng fw_get_db_settings_option()).
 * Giữ nguyên id option khi di chuyển giữa các tab: Unyson lưu theo id, không theo tab.
 */

/*
 * Ô "Các link" lấy NGUYÊN cấu hình từ options của shortcode [hv_link_menu]
 * (framework-customizations/extensions/shortcodes/shortcodes/hv-link-menu/options.php)
 * => popup và shortcode luôn cùng các trường (chữ, link, cách mở, đậm/nhạt), sửa 1 nơi là đủ.
 * Bọc trong closure để biến $options của file shortcode không đè $options của file này.
 */
$hv_lp_items = ( function () {
	$options = array();
	$file    = fw_get_template_customizations_directory( '/extensions/shortcodes/shortcodes/hv-link-menu/options.php' );
	if ( is_file( $file ) ) {
		include $file;
	}
	return isset( $options['items'] ) ? $options['items'] : array( 'type' => 'addable-popup', 'popup-options' => array() );
} )();

$hv_lp_items['label'] = 'Các link trong popup';

$options = array(
	'link_popup' => array(
		'type'    => 'tab',
		'title'   => 'Popup link điều hướng',
		'options' => array(
			'link_popup_enabled' => array(
				'label'        => 'Bật popup link điều hướng',
				'desc'         => 'Popup tự mở ngay khi khách vào trang (không cần cuộn). Khách đóng popup hoặc bấm 1 link trong popup thì popup không mở lại trong thời gian chờ bên dưới.',
				'type'         => 'switch',
				'value'        => 'no',
				'left-choice'  => array(
					'value' => 'no',
					'label' => 'Không',
				),
				'right-choice' => array(
					'value' => 'yes',
					'label' => 'Có',
				),
			),
			'link_popup_pages' => array(
				'label'       => 'Trang cho phép hiển thị popup',
				'desc'        => 'Chỉ các trang được chọn mới có popup. Chưa chọn trang nào = popup không hoạt động ở đâu cả. Công tắc "Bật popup" ở trên luôn có quyền cao hơn. Chỉ áp dụng cho Page (gồm trang chủ tĩnh), không áp dụng cho bài viết, sản phẩm, danh mục.',
				'type'        => 'multi-select',
				'population'  => 'posts',
				'source'      => 'page',
				'prepopulate' => 20,
			),
			'link_popup_delay_seconds' => array(
				'label' => 'Mở sau (giây)',
				'desc'  => 'Số giây chờ kể từ khi vào trang rồi mới mở popup, để khách kịp xem nội dung. 0 = mở luôn. Tối đa 600. Mặc định 0. Lưu ý: nếu bật "Delay JS" ở plugin tối ưu thì thời gian tính từ lúc script được nạp (sau tương tác đầu tiên).',
				'type'  => 'text',
				'value' => '0',
			),
			'link_popup_reopen_minutes' => array(
				'label' => 'Thời gian chờ mở lại (phút)',
				'desc'  => 'Sau khi khách đóng popup (hoặc bấm link trong popup), chờ đủ số phút này (hoặc khách thoát hẳn trình duyệt rồi vào lại) thì popup mới mở lại khi vào trang. Mặc định 15 phút, tối thiểu 1.',
				'type'  => 'text',
				'value' => '15',
			),
			'link_popup_title' => array(
				'label' => 'Tiêu đề popup',
				'desc'  => 'Hiện phía trên danh sách link, cùng kiểu tiêu đề Bảng khảo sát. Để trống thì không hiện tiêu đề.',
				'type'  => 'text',
				'value' => '',
			),
			'link_popup_items' => $hv_lp_items,
			'link_popup_max_width' => array(
				'label' => 'Chiều rộng tối đa danh sách link (px)',
				'desc'  => 'Từ 200 đến 1200. Mặc định 580. Mobile luôn rộng theo màn hình.',
				'type'  => 'text',
				'value' => '580',
			),
			'link_popup_close_text' => array(
				'label' => 'Nhãn nút "Tắt bảng"',
				'desc'  => 'Nút ở đáy popup, căn giữa.',
				'type'  => 'text',
				'value' => 'TẮT BẢNG',
			),
		),
	),
);
