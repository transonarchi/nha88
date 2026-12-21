<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-project-videos  →  tag [hv_project_videos]
 *
 * Khối "Video công trình thực tế" (kiểu nhadepshouse.com): cột trái là nhãn nhỏ + tiêu đề + nút trước/sau,
 * bên phải là slider thẻ video (YouTube hoặc mp4 tải lên) (ảnh + nút play + tên video). Bấm thẻ → mở video trong lightbox.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Video công trình thực tế', 'homeviet' ),
	'description' => __( 'Slider video YouTube hoặc mp4 tải lên, bấm để xem trong popup', 'homeviet' ),
	'tab'         => __( 'Media Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-video-alt3',
	'popup_size'  => 'medium',
);
