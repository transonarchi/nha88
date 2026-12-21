<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-faq  →  tag [hv_faq]
 * (Unyson lấy tên thư mục làm tag, đổi "-" thành "_".
 *  Đặt tiền tố hv- để không đụng shortcode [faq] của plugin khác.)
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Câu hỏi thường gặp', 'homeviet' ),
	'description' => __( 'Danh sách hỏi – đáp dạng đóng/mở, kèm dữ liệu cấu trúc FAQPage', 'homeviet' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-editor-help',
	'popup_size'  => 'large',
);
