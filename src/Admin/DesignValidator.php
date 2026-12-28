<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;
use Nha88\Content\Taxonomy\Style;

/** Nhắc khi loại căn hộ chưa chọn dự án, hoặc có tab chưa chọn phong cách (không hiện được trên web). */
final class DesignValidator extends AdminService {

	public function register(): void {
		add_action( 'admin_notices', [ $this, 'notice' ] );
	}

	public function notice(): void {
		$screen = get_current_screen();

		if ( ! $screen || 'post' !== $screen->base || Design::TYPE !== $screen->post_type ) {
			return;
		}

		$post = get_post();

		if ( ! $post || 'auto-draft' === $post->post_status ) {
			return;
		}

		if ( ! get_post_meta( $post->ID, Meta::DU_AN, true ) ) {
			echo '<div class="notice notice-warning"><p><b>Loại căn hộ này chưa chọn Dự án</b> nên chưa hiện ở trang dự án nào. Chọn ở hộp "Thông tin loại căn hộ" bên dưới.</p></div>';
		}

		$rows = get_post_meta( $post->ID, Meta::PHUONG_AN, true );

		foreach ( is_array( $rows ) ? $rows : [] as $row ) {
			if ( ! term_exists( absint( $row['phong_cach'] ?? 0 ), Style::TAXONOMY ) ) {
				echo '<div class="notice notice-warning"><p><b>Có tab chưa chọn Phong cách</b> (hoặc chọn trùng tab khác, hoặc phong cách đã bị xoá) nên dữ liệu trong tab đó chưa hiện trên web.</p></div>';
				break;
			}
		}
	}
}
