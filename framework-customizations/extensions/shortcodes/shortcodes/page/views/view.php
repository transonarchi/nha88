<?php if ( ! defined( 'FW' ) ) { die( 'Forbidden' ); }
/**
 * Shortcode [page] — hiển thị nội dung của một trang trong trang khác.
 *
 * Cách render giống shortcode "content": lấy nội dung (qua page builder nếu trang dùng page builder),
 * chạy filter the_content rồi bọc trong .content-builder.
 *
 * Chặn:
 *  - Trang chưa đăng / không tồn tại / không phải page.
 *  - Trang đặt mật khẩu (nếu không sẽ lộ nội dung cho người chưa nhập mật khẩu).
 *  - Lặp vô hạn: trang nhúng chính nó, hoặc A nhúng B rồi B nhúng lại A (hv_embed_enter() trong inc/global-functions.php,
 *    dùng chung với shortcode content nên chặn được cả vòng chéo content ↔ page).
 *
 * @var array $atts
 */

$page_id = ( ! empty( $atts['page_id'] ) && is_array( $atts['page_id'] ) ) ? absint( reset( $atts['page_id'] ) ) : 0;
$xpost   = $page_id ? get_post( $page_id ) : null;

$error = '';
if ( ! $xpost || 'page' !== $xpost->post_type || 'publish' !== $xpost->post_status ) {
	$error = 'Chưa chọn trang, hoặc trang đã chọn chưa đăng / không còn tồn tại.';
} elseif ( post_password_required( $xpost ) ) {
	$error = 'Trang đã chọn đặt mật khẩu nên không thể hiển thị.';
} elseif ( ! hv_embed_enter( $xpost->ID ) ) {
	$error = 'Không thể nhúng trang vào chính nó (hoặc nhúng vòng tròn giữa các trang).';
}

if ( '' !== $error ) {
	// Chỉ người biên tập thấy nhắc nhở, khách không thấy gì
	if ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="text-warning small">' . esc_html( '[Nội dung trang] ' . $error ) . '</p>';
	}
	return;
}

$content = $xpost->post_content;
if ( function_exists( 'fw_ext_page_builder_get_post_content' ) ) {
	$content = fw_ext_page_builder_get_post_content( $xpost );
}

$html = wp_get_the_content( $content );
hv_embed_leave();

echo '<div class="content-builder hv-page-embed">';
echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- nội dung trang đã qua filter the_content như hiển thị bình thường
echo '</div>';
