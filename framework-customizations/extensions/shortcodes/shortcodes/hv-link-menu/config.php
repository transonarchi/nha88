<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-link-menu  →  tag [hv_link_menu]
 *
 * Danh sách nút link xếp dọc, mỗi link hiển thị thành 2 nút: chữ (nền be) + nút >>> (nền xanh).
 * Hai nút nằm trong CÙNG 1 thẻ <a> nên bấm bên nào cũng mở cùng link.
 * Thay cho bản popup "Menu chào khách" trước đây: giờ đặt trực tiếp vào nội dung trang bằng page builder.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Menu nút link', 'homeviet' ),
	'description' => __( 'Danh sách nút link: chữ + nút >>>, chỉnh đậm/nhạt từng link', 'homeviet' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-menu-alt',
	'popup_size'  => 'medium',
);
