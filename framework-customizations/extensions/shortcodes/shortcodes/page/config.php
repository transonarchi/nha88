<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: page  →  tag [page]
 *
 * Giống shortcode "content" (Nội dung có sẵn) nhưng chọn một Trang (page) thay vì content_builder:
 * hiển thị nội dung của trang đó ngay trong trang đang soạn.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Nội dung trang',
	'description' => 'Hiển thị nội dung của một trang khác trong trang này',
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-admin-page',
	'popup_size'  => 'small',
);
