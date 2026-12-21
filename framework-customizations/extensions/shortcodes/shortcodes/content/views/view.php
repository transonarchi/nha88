<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Shortcode [content] — hiển thị một content_builder có sẵn.
 *
 * Chặn:
 *  - content_builder không tồn tại, đã xoá, hoặc ID đó thuộc loại bài khác (page, post…) → không in gì.
 *  - Chưa đăng (nháp, thùng rác…) hoặc đặt mật khẩu → không in gì.
 *  - Lặp vô hạn: content_builder nhúng chính nó, hoặc A nhúng B rồi B nhúng lại A
 *    (hv_embed_enter() trong inc/global-functions.php, dùng chung với shortcode page).
 *
 * @var array $atts
 */

$content_id = ( ! empty( $atts['content_id'] ) && is_array( $atts['content_id'] ) ) ? absint( reset( $atts['content_id'] ) ) : 0;
$xpost      = $content_id ? get_post( $content_id ) : null;

if ( ! $xpost || 'content_builder' !== $xpost->post_type || 'publish' !== $xpost->post_status || post_password_required( $xpost ) ) {
	return;
}

if ( ! hv_embed_enter( $xpost->ID ) ) {
	// Chỉ người biên tập thấy nhắc nhở, khách không thấy gì
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html( '[Nội dung có sẵn] Không thể nhúng nội dung vào chính nó (hoặc nhúng vòng tròn).' ) . '</p>';
	}
	return;
}

$content = $xpost->post_content;
if ( function_exists( 'fw_ext_page_builder_get_post_content' ) ) {
	$content = fw_ext_page_builder_get_post_content( $xpost );
}

$html = wp_get_the_content( $content );
hv_embed_leave();

echo '<div class="content-builder">';
echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- nội dung đã qua filter the_content như hiển thị bình thường
echo '</div>';
