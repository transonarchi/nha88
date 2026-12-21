<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode: category-posts-tabs  →  tag [category_posts_tabs]
 * (Unyson lấy tên thư mục làm tag, đổi "-" thành "_".)
 *
 * Hiển thị bài viết theo tab; mỗi tab chọn một Loại bài (Kiến trúc, Nội thất, Thi công, Dự án nội thất,
 * Dự án kiến trúc, Sofa, Giường ngủ, Bàn ăn) với bộ lọc riêng, render lại view của shortcode lẻ tương ứng.
 * Danh sách loại: includes/sources.php
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Bài viết theo tab',
	'description' => 'Mỗi tab một loại bài (Kiến trúc, Nội thất, Thi công, Dự án, Sofa, Giường, Bàn ăn) với bộ lọc riêng',
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'medium',
);
