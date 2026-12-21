<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-gallery  →  tag [hv_gallery]
 * (Unyson lấy tên thư mục làm tag, đổi "-" thành "_".
 *  Không đặt tên "gallery" vì sẽ ghi đè shortcode [gallery] mặc định của WordPress.)
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Gallery', 'homeviet' ),
	'description' => __( 'Ảnh, video, link YouTube/Vimeo dạng masonry, click mở lightbox', 'homeviet' ),
	'tab'         => __( 'Media Elements', 'fw' ),
);
