<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode: category-posts-side-tabs  →  tag [category_posts_side_tabs]
 *
 * Cùng cách chọn tab như [category_posts_tabs] (mỗi tab 1 Loại bài + bộ lọc riêng), khác ở hiển thị:
 *  - Cột trái: tiêu đề, mô tả, các tab dạng nút bo tròn (pill), link "Xem tất cả".
 *  - Cột phải: lưới bài dùng đúng giao diện loop của loại bài (post-loop, interior-loop…) như các shortcode lẻ.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Bài viết theo tab (tab bên trái)',
	'description' => 'Tiêu đề, mô tả, tab dạng nút và link ở cột trái; lưới bài (giao diện loop của theme) ở cột phải',
	'tab'         => __( 'Content Elements', 'fw' ),
	'icon'        => 'dashicons dashicons-index-card',
	'popup_size'  => 'medium',
);
