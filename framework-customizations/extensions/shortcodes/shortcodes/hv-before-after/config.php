<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: hv-before-after  →  tag [hv_before_after]
 * So sánh 2 ảnh (vd. phối cảnh ↔ thực tế thi công) bằng thanh kéo.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => __( 'Ảnh trước – sau', 'homeviet' ),
	'description' => __( 'So sánh 2 ảnh bằng thanh kéo (phối cảnh ↔ thi công)', 'homeviet' ),
	'tab'         => __( 'Media Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-image-flip-horizontal',
);
