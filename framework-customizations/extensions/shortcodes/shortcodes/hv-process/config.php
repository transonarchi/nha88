<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-process  →  tag [hv_process]
 *
 * Khối "Quy trình …" (kiểu nhadepshouse.com):
 *  - Desktop: sơ đồ uốn khúc (zigzag) – các bước nối bằng đường kẻ, cuối mỗi hàng là đường cong vòng xuống hàng sau.
 *  - Tông màu theo transonarchi.com: nền tối, chữ trắng, nhấn champagne #bc9b78.
 *  - Mobile/tablet: nút chuyển "Danh sách" (chia theo giai đoạn, số lớn) / "Sơ đồ luồng" (sơ đồ vuốt ngang).
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Quy trình (sơ đồ bước)', 'homeviet' ),
	'description' => __( 'Các bước quy trình dạng sơ đồ uốn khúc, mobile chuyển thành danh sách dọc', 'homeviet' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-randomize',
	'popup_size'  => 'medium',
);
