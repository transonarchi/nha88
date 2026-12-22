<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Content\Meta;
use Nha88\Content\PostType\Design;

/** Nhắc khi loại căn hộ chưa chọn dự án (không hiện được ở trang dự án nào). */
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

		if ( $post && 'auto-draft' !== $post->post_status && ! get_post_meta( $post->ID, Meta::DU_AN, true ) ) {
			echo '<div class="notice notice-warning"><p><b>Loại căn hộ này chưa chọn Dự án</b> nên chưa hiện ở trang dự án nào. Chọn ở hộp "Thông tin loại căn hộ" bên dưới.</p></div>';
		}
	}
}
