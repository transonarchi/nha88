<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Demo\Importer;

/**
 * Trang "Nha88 > Dữ liệu mẫu": nút nhập / xoá. Nhập chạy từng bước (mỗi bước một lần tải trang)
 * để không quá thời gian chờ của PHP trên hosting.
 */
final class DemoPage extends AdminService {

	public const SLUG = 'nha88-demo';

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'menu' ] );
		add_action( 'admin_post_nha88_demo_import', [ $this, 'import' ] );
		add_action( 'admin_post_nha88_demo_remove', [ $this, 'remove' ] );
	}

	public function menu(): void {
		add_submenu_page( SettingsPage::SLUG, 'Dữ liệu mẫu', 'Dữ liệu mẫu', 'manage_options', self::SLUG, [ $this, 'render' ] );
	}

	public function render(): void {
		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- chỉ đọc để hiện thông báo.
		$done    = isset( $_GET['done'] ) ? sanitize_key( (string) $_GET['done'] ) : '';
		$removed = isset( $_GET['removed'] ) ? absint( $_GET['removed'] ) : 0;
		// phpcs:enable
		?>
		<div class="wrap">
			<h1>Dữ liệu mẫu</h1>
			<?php if ( 'import' === $done ) : ?>
				<div class="notice notice-success"><p>Đã nhập dữ liệu mẫu. <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank">Xem trang chủ →</a></p></div>
			<?php elseif ( 'remove' === $done ) : ?>
				<div class="notice notice-success"><p>Đã xoá <?php echo esc_html( (string) $removed ); ?> mục dữ liệu mẫu.</p></div>
			<?php endif; ?>

			<div class="card" style="max-width:720px">
				<h2>Nhập dữ liệu giống bản dựng tĩnh</h2>
				<p>Tạo 4 dự án, 18 thiết kế có ảnh theo phòng, 7 phong cách, các gói báo giá, ý kiến khách hàng, trang chủ, trang Báo giá và menu chính. Ảnh mẫu (Unsplash) được tải vào Thư viện Media, mất khoảng 1–3 phút.</p>
				<p>Cài đặt anh đã nhập sẽ <b>không bị ghi đè</b>; chỉ điền những ô còn trống. Nhập lại nhiều lần không tạo trùng.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<?php wp_nonce_field( 'nha88_demo_import' ); ?>
					<input type="hidden" name="action" value="nha88_demo_import">
					<input type="hidden" name="step" value="0">
					<?php submit_button( 'Nhập dữ liệu mẫu', 'primary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card" style="max-width:720px">
				<h2>Xoá dữ liệu mẫu</h2>
				<p>Xoá mọi bài, ảnh, phong cách và menu do dữ liệu mẫu tạo ra. Dữ liệu anh tự nhập <b>không bị xoá</b>.</p>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Xoá toàn bộ dữ liệu mẫu?');">
					<?php wp_nonce_field( 'nha88_demo_remove' ); ?>
					<input type="hidden" name="action" value="nha88_demo_remove">
					<?php submit_button( 'Xoá dữ liệu mẫu', 'delete', 'submit', false, Importer::is_imported() ? [] : [ 'disabled' => 'disabled' ] ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	/** Chạy một bước rồi tự chuyển sang bước sau (form tự gửi), tới khi xong. */
	public function import(): void {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'nha88_demo_import' ) ) {
			wp_die( 'Không có quyền.' );
		}

		$importer = new Importer();
		$step     = isset( $_POST['step'] ) ? absint( $_POST['step'] ) : 0;
		$total    = $importer->total_steps();

		$importer->run_step( $step );

		if ( $step + 1 >= $total ) {
			wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG . '&done=import' ) );
			exit;
		}

		$percent = (int) round( ( $step + 1 ) / $total * 100 );
		?>
		<!doctype html>
		<html lang="vi"><head><meta charset="utf-8"><title>Đang nhập dữ liệu mẫu…</title></head>
		<body style="font:15px/1.5 system-ui;padding:40px;color:#1d2327">
			<h1 style="font-size:20px">Đang nhập dữ liệu mẫu… <?php echo esc_html( (string) $percent ); ?>%</h1>
			<p>Bước <?php echo esc_html( ( $step + 1 ) . '/' . $total ); ?>. Đừng đóng trang này.</p>
			<?php foreach ( $importer->log() as $line ) : ?>
				<div style="color:#646970"><?php echo esc_html( $line ); ?></div>
			<?php endforeach; ?>
			<form id="next" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'nha88_demo_import' ); ?>
				<input type="hidden" name="action" value="nha88_demo_import">
				<input type="hidden" name="step" value="<?php echo esc_attr( (string) ( $step + 1 ) ); ?>">
				<noscript><button type="submit">Tiếp tục</button></noscript>
			</form>
			<script>document.getElementById('next').submit();</script>
		</body></html>
		<?php
		exit;
	}

	public function remove(): void {
		if ( ! current_user_can( 'manage_options' ) || ! check_admin_referer( 'nha88_demo_remove' ) ) {
			wp_die( 'Không có quyền.' );
		}

		$removed = ( new Importer() )->remove();
		wp_safe_redirect( admin_url( 'admin.php?page=' . self::SLUG . '&done=remove&removed=' . $removed ) );
		exit;
	}
}
