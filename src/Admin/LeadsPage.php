<?php
declare(strict_types=1);

namespace Nha88\Admin;

use Nha88\Lead\LeadRepository;
use Nha88\Support\Phone;

/** Trang "Nha88 > Yêu cầu tư vấn": danh sách, tìm, xoá, xuất CSV. */
final class LeadsPage extends AdminService {

	public const SLUG = 'nha88-leads';

	/** Danh sách có số điện thoại khách: chỉ quản trị viên xem và xuất. */
	private const CAPABILITY = 'manage_options';

	public function register(): void {
		add_action( 'admin_menu', [ $this, 'menu' ] );
		add_action( 'admin_post_nha88_leads_export', [ $this, 'export' ] );
		add_action( 'admin_init', [ LeadRepository::class, 'maybe_install' ] );
	}

	public function menu(): void {
		add_submenu_page( SettingsPage::SLUG, 'Yêu cầu tư vấn', 'Yêu cầu tư vấn', self::CAPABILITY, self::SLUG, [ $this, 'render' ] );
	}

	public function render(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			return;
		}

		$table = new LeadListTable();
		$table->process_bulk_action();
		$table->prepare_items();
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Yêu cầu tư vấn</h1>
			<a class="page-title-action" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=nha88_leads_export' ), 'nha88_leads_export' ) ); ?>">Xuất CSV</a>
			<hr class="wp-header-end">
			<form method="get">
				<input type="hidden" name="page" value="<?php echo esc_attr( self::SLUG ); ?>">
				<?php $table->search_box( 'Tìm SĐT / tên / dự án', 'nha88-lead' ); ?>
				<?php $table->display(); ?>
			</form>
		</div>
		<?php
	}

	public function export(): void {
		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( 'Không có quyền.' );
		}
		check_admin_referer( 'nha88_leads_export' );

		nocache_headers();
		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="yeu-cau-tu-van-' . gmdate( 'Ymd-His' ) . '.csv"' );

		$out = fopen( 'php://output', 'w' );
		fwrite( $out, "\xEF\xBB\xBF" ); // BOM để Excel đọc đúng tiếng Việt
		fputcsv( $out, [ 'ID', 'Thời gian', 'Họ tên', 'SĐT', 'Dự án', 'Tòa/căn', 'Loại căn hộ', 'Phong cách', 'Quan tâm', 'Nội dung', 'Dự toán', 'Nguồn', 'Trang gửi', 'Mail' ], escape: '' ); // PHP 8.4+ bắt buộc truyền escape.

		foreach ( LeadRepository::all_for_export() as $row ) {
			fputcsv(
				$out,
				array_map(
					[ self::class, 'csv_cell' ],
					[
						$row['id'],
						get_date_from_gmt( (string) $row['created_at'], 'd/m/Y H:i' ),
						$row['name'],
						Phone::readable( (string) $row['phone'] ),
						$row['project_name'],
						$row['unit'],
						$row['design_title'],
						$row['style_name'],
						$row['context'],
						$row['note'],
						$row['estimate'],
						$row['source'],
						$row['page_url'],
						$row['mail_status'],
					]
				),
				escape: ''
			);
		}

		fclose( $out );
		exit;
	}

	/** Chặn chèn công thức vào Excel (ô bắt đầu bằng = + - @). */
	public static function csv_cell( mixed $value ): string {
		$value = (string) $value;

		return preg_match( '/^[=+\-@\t\r]/', $value ) ? "'" . $value : $value;
	}
}
