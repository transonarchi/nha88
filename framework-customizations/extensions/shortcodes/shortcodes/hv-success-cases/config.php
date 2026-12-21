<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-success-cases  →  tag [hv_success_cases]
 *
 * Khối "Câu chuyện khách hàng" kiểu reveal banner: khung video mở từ cửa sổ hẹp ra toàn màn hình khi cuộn,
 * màn hình ghim lại trong lúc tiêu đề, mô tả, nút hiện dần ở góc dưới trái (kiểu sunyaofurniture.com).
 * Nhiều câu chuyện → có nút trước/sau để chuyển.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Câu chuyện khách hàng', 'homeviet' ),
	'description' => __( 'Video mở rộng theo cuộn + chữ hiện dần + nút tư vấn (nên đặt trong Section full width)', 'homeviet' ),
	'tab'         => __( 'Media Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-format-video',
	'popup_size'  => 'medium',
);
