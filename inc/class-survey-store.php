<?php
namespace HomeViet;

/**
 * Lưu mỗi lượt gửi Bảng khảo sát thành công vào bảng riêng {prefix}hv_survey_submission,
 * và hiển thị danh sách ở Quản trị > Công cụ (Tools) > Khảo sát.
 *
 * Luồng:
 *   SurveyModal::handle_submit()
 *     -> do_action('homeviet_survey_submitted', $lead)           (priority 5: Survey_Store::save_submission)
 *         -> INSERT 1 dòng, rồi do_action('homeviet_survey_saved', $row_id, $lead)
 *             -> Ads::track_survey_submit (priority 10): chống trùng SĐT, xếp hàng sự kiện Meta
 */
class Survey_Store {

	private static $instance = null;

	const DB_VERSION        = '1.1'; // 1.1: thêm cột file_url (nút UPLOAD FILE)
	const OPTION_DB_VERSION = 'hv_survey_db_version';
	const ADMIN_SLUG        = 'hv-survey-list';

	// Trạng thái sự kiện Meta của 1 dòng khảo sát
	const META_NONE      = 'none';      // chưa gửi (ví dụ đã tắt bằng filter)
	const META_QUEUED    = 'queued';    // đã xếp hàng Action Scheduler
	const META_SENT      = 'sent';      // Meta trả 200
	const META_FAILED    = 'failed';    // Meta lỗi hoặc không gọi được
	const META_DUPLICATE = 'duplicate'; // số này đã có sự kiện trong khoảng chống trùng, bỏ qua

	private function __construct() {
		add_action( 'init', [ $this, 'maybe_upgrade' ], 5 );
		add_action( 'homeviet_survey_submitted', [ $this, 'save_submission' ], 5 );

		if ( is_admin() ) {
			add_action( 'admin_menu', [ $this, 'admin_menu' ], 20 );
		}
	}

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'hv_survey_submission';
	}

	/**
	 * Tạo / nâng cấp bảng khi DB_VERSION thay đổi.
	 * Không dùng after_switch_theme: site đã kích hoạt theme từ trước nên hook đó không chạy lại khi deploy.
	 */
	public function maybe_upgrade() {
		if ( self::DB_VERSION === get_option( self::OPTION_DB_VERSION ) ) {
			return;
		}

		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$table   = self::table();
		$charset = $wpdb->get_charset_collate();

		// Lưu ý dbDelta: 2 khoảng trắng sau PRIMARY KEY, mỗi KEY một dòng.
		$sql = "CREATE TABLE {$table} (
			id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
			created_at DATETIME NOT NULL,
			phone VARCHAR(20) NOT NULL DEFAULT '',
			phone_hash CHAR(64) NOT NULL DEFAULT '',
			width VARCHAR(191) NOT NULL DEFAULT '',
			depth VARCHAR(191) NOT NULL DEFAULT '',
			style VARCHAR(191) NOT NULL DEFAULT '',
			file_url TEXT NULL,
			source VARCHAR(50) NOT NULL DEFAULT '',
			url TEXT NULL,
			referrer TEXT NULL,
			user_agent TEXT NULL,
			ip_address VARCHAR(45) NOT NULL DEFAULT '',
			meta_status VARCHAR(20) NOT NULL DEFAULT 'none',
			PRIMARY KEY  (id),
			KEY phone_hash_created (phone_hash, created_at),
			KEY created_at (created_at)
		) {$charset};";

		dbDelta( $sql );
		update_option( self::OPTION_DB_VERSION, self::DB_VERSION );
	}

	/**
	 * Priority 5 trên hook: luôn lưu dòng trước khi Ads đẩy sự kiện Meta,
	 * để dữ liệu còn đó kể cả khi Meta lỗi hoặc đã tắt sự kiện.
	 */
	public function save_submission( $lead ) {
		global $wpdb;

		$phone = isset( $lead['phone'] ) ? (string) $lead['phone'] : '';
		if ( '' === $phone ) {
			return;
		}

		$row = [
			'created_at'  => current_time( 'mysql' ),
			'phone'       => $phone,
			'phone_hash'  => Ads::hash_phone( $phone ),
			'width'       => (string) ( $lead['width'] ?? '' ),
			'depth'       => (string) ( $lead['depth'] ?? '' ),
			'style'       => (string) ( $lead['style'] ?? '' ),
			'file_url'    => (string) ( $lead['file_url'] ?? '' ), // rỗng = gửi từ form khảo sát
			'source'      => (string) ( $lead['source'] ?? '' ),
			'url'         => (string) ( $lead['url'] ?? '' ),
			'referrer'    => (string) ( $lead['referrer'] ?? '' ),
			'user_agent'  => get_user_agent(),
			'ip_address'  => get_user_ip_address(),
			'meta_status' => self::META_NONE,
		];

		$ok = $wpdb->insert( self::table(), $row );
		if ( false === $ok ) {
			error_log( 'HomeViet survey: không lưu được dòng khảo sát: ' . $wpdb->last_error );
			return;
		}

		do_action( 'homeviet_survey_saved', (int) $wpdb->insert_id, $lead );
	}

	/**
	 * Số này (theo hash) đã có dòng ở trạng thái queued/sent trong N ngày gần đây chưa?
	 * N mặc định 7. Đổi: add_filter('homeviet_survey_dedup_days', fn() => 14); 0 = tắt chống trùng.
	 *
	 * Chống trùng tính RIÊNG theo loại: lượt khảo sát (GuiSo) chỉ so với lượt khảo sát, lượt UPLOAD FILE
	 * (Upfile_GuiSo) chỉ so với lượt upload. Hai sự kiện khác tên là 2 chuyển đổi khác nhau trên Meta,
	 * nên khách đã gửi khảo sát rồi upload file vẫn được tính cả Upfile_GuiSo.
	 *
	 * @param string $phone_hash Kết quả Ads::hash_phone().
	 * @param int    $exclude_id Bỏ qua chính dòng đang xử lý.
	 * @param bool   $is_upload  true = lượt gửi từ nút UPLOAD FILE (dòng có file_url).
	 */
	public static function meta_sent_recently( $phone_hash, $exclude_id = 0, $is_upload = false ) {
		global $wpdb;

		$days = (int) apply_filters( 'homeviet_survey_dedup_days', 7 );
		if ( $days <= 0 || '' === $phone_hash ) {
			return false;
		}

		// created_at lưu theo giờ site (current_time), nên so sánh bằng wp_date cùng múi giờ.
		$since = wp_date( 'Y-m-d H:i:s', time() - $days * DAY_IN_SECONDS );

		$count = (int) $wpdb->get_var( $wpdb->prepare(
			'SELECT COUNT(*) FROM ' . self::table() . ' WHERE phone_hash = %s AND id <> %d AND meta_status IN (%s, %s) AND created_at >= %s'
				. ( $is_upload ? " AND file_url <> ''" : " AND ( file_url IS NULL OR file_url = '' )" ),
			$phone_hash,
			(int) $exclude_id,
			self::META_QUEUED,
			self::META_SENT,
			$since
		) );

		return $count > 0;
	}

	public static function set_meta_status( $row_id, $status ) {
		global $wpdb;

		$row_id = (int) $row_id;
		if ( $row_id > 0 ) {
			$wpdb->update( self::table(), [ 'meta_status' => $status ], [ 'id' => $row_id ], [ '%s' ], [ '%d' ] );
		}
	}

	/* ------------------------------------------------------------------
	 * Trang quản trị
	 * ----------------------------------------------------------------*/

	/** Công cụ (tools.php) > Khảo sát. URL: /wp-admin/tools.php?page=hv-survey-list */
	public function admin_menu() {
		add_submenu_page(
			'tools.php',
			'Khảo sát',
			'Khảo sát',
			'manage_options',
			self::ADMIN_SLUG,
			[ $this, 'render_page' ]
		);
	}

	public function render_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Bạn không có quyền xem trang này.', 'homeviet' ) );
		}

		if ( ! class_exists( '\WP_List_Table' ) ) {
			require_once ABSPATH . 'wp-admin/includes/class-wp-list-table.php';
		}
		require_once THEME_DIR . '/inc/admin/class-survey-list-table.php';

		$list = new Survey_List_Table();
		$list->prepare_items();
		?>
		<div class="wrap">
			<h1>Khảo sát nhận được</h1>
			<?php $list->display(); ?>
		</div>
		<?php
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self;
		}

		return self::$instance;
	}
}

Survey_Store::instance();
