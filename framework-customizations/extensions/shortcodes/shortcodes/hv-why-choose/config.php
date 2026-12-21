<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-why-choose  →  tag [hv_why_choose]
 *
 * Khối "Vì sao chọn …": tiêu đề + nút bên phải, lưới thẻ ảnh có con số lớn (đếm tăng dần khi cuộn tới)
 * và dòng mô tả. Bố cục mặc định 1 thẻ lớn bên trái + 2 thẻ chồng bên phải (kiểu sunyaofurniture.com).
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Vì sao chọn chúng tôi', 'homeviet' ),
	'description' => __( 'Lưới thẻ ảnh + con số nổi bật + mô tả, có nút "Xem thêm"', 'homeviet' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-awards',
	'popup_size'  => 'medium',
);
