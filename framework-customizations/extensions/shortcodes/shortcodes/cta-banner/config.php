<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: cta-banner  →  tag [cta_banner]
 *
 * Banner ảnh nền toàn khối + lớp phủ tối + dòng chữ + nút kêu gọi (link tuỳ chỉnh),
 * kiểu banner "Liên hệ tư vấn" ở amazgroup.vn.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Banner CTA', 'homeviet' ),
	'description' => __( 'Ảnh nền + lớp phủ + dòng chữ + nút liên kết tuỳ chỉnh', 'homeviet' ),
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'medium',
);
