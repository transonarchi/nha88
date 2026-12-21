<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}
/**
 * Shortcode: category-posts-stagger  →  tag [category_posts_stagger]
 *
 * Bài Kiến trúc dạng "so le" (staggered / editorial grid, kiểu trang Partners của Alis Lighting).
 * Dữ liệu, card, popup, nút "Xem thêm" giữ nguyên như [category_posts] (render lại chính view của nó);
 * shortcode này chỉ bọc thêm lớp .hv-stagger để CSS đổi số cột và đẩy lệch từng card.
 */
$cfg = array();

$cfg['page_builder'] = array(
	'title'       => 'Kiến trúc so le',
	'description' => 'Hiển thị bài Kiến trúc dạng lưới so le (masonry lệch), lọc giống "Kiến trúc"',
	'tab'         => __( 'Content Elements', 'fw' ),
	'popup_size'  => 'small',
);
