<?php
namespace HomeViet;

/**
 * Lưu mỗi lượt đăng ký tư vấn Nhà phố vào bảng riêng {prefix}hv_townhouse_lead,
 * và hiển thị ở Quản trị > Công cụ (Tools) > Lead Nhà phố.
 *
 * Lưu DB TRƯỚC khi gửi mail (xem Townhouse::handle_consult): mail lỗi hoặc rơi vào spam thì lead vẫn còn,
 * và có sẵn nguồn / quảng cáo để đối chiếu kênh nào ra khách.
 *
 * post_title là bản chụp lúc gửi, để bài bị đổi tên hoặc xoá thì lead vẫn đọc được.
 */
class Townhouse_Lead_Store {

	private static $instance = null;

	const DB_VERSION        = '1.0';
	const OPTION_DB_VERSION = 'hv_townhouse_lead_db_version';
	const ADMIN_SLUG        = 'hv-townhouse-lead-list';

	// Trạng thái gửi email của 1 lead
	const MAIL_PENDING = 'pending';
	const MAIL_SENT    = 'sent';
	const MAIL_FAILED  = 'failed';

	private function __construct() {
		add_action( 'init', [ $this, 'maybe_upgrade' ], 5 );

		if ( is_admin() ) {
			add_action( 'admin_menu', [ $this, 'admin_menu' ], 20 );
		}
	}

	public static function table() {
		global $wpdb;
		return $wpdb->prefix . 'hv_townhouse_lead';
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
			post_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
			post_title VARCHAR(255) NOT NULL DEFAULT '',
			phone VARCHAR(20) NOT NULL DEFAULT '',
			source VARCHAR(50) NOT NULL DEFAULT '',
			ad VARCHAR(191) NOT NULL DEFAULT '',
			url TEXT NULL,
			referrer TEXT NULL,
			user_agent TEXT NULL,
			ip_address VARCHAR(45) NOT NULL DEFAULT '',
			mail_status VARCHAR(20) NOT NULL DEFAULT 'pending',
			PRIMARY KEY  (id),
			KEY post_created (post_id, created_at),
			KEY phone_created (phone, created_at),
			KEY created_at (created_at)
		) {$charset};";

		dbDelta( $sql );
		update_option( self::OPTION_DB_VERSION, self::DB_VERSION );
	}

	/**
	 * Thêm 1 dòng lead.
	 *
	 * @param array $lead phone, post_id, post_title, source, ad, url, referrer
	 * @return int ID dòng vừa thêm, 0 nếu lỗi.
	 */
	public static function insert( array $lead ) {
		global $wpdb;

		$row = [
			'created_at'  => current_time( 'mysql' ),
			'post_id'     => (int) ( $lead['post_id'] ?? 0 ),
			'post_title'  => mb_substr( (string) ( $lead['post_title'] ?? '' ), 0, 255 ),
			'phone'       => (string) ( $lead['phone'] ?? '' ),
			'source'      => (string) ( $lead['source'] ?? '' ),
			'ad'          => mb_substr( (string) ( $lead['ad'] ?? '' ), 0, 191 ),
			'url'         => (string) ( $lead['url'] ?? '' ),
			'referrer'    => (string) ( $lead['referrer'] ?? '' ),
			'user_agent'  => get_user_agent(),
			'ip_address'  => get_user_ip_address(),
			'mail_status' => self::MAIL_PENDING,
		];

		if ( false === $wpdb->insert( self::table(), $row ) ) {
			error_log( 'HomeViet townhouse: không lưu được lead: ' . $wpdb->last_error );
			return 0;
		}

		return (int) $wpdb->insert_id;
	}

	public static function set_mail_status( $row_id, $status ) {
		global $wpdb;

		$row_id = (int) $row_id;
		if ( $row_id > 0 ) {
			$wpdb->update( self::table(), [ 'mail_status' => $status ], [ 'id' => $row_id ], [ '%s' ], [ '%d' ] );
		}
	}

	/* ------------------------------------------------------------------
	 * Trang quản trị
	 * ----------------------------------------------------------------*/

	/** Công cụ (tools.php) > Lead Nhà phố. URL: /wp-admin/tools.php?page=hv-townhouse-lead-list */
	public function admin_menu() {
		add_submenu_page(
			'tools.php',
			'Lead Nhà phố',
			'Lead Nhà phố',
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
		require_once THEME_DIR . '/inc/admin/class-townhouse-lead-list-table.php';

		$list = new Townhouse_Lead_List_Table();
		$list->prepare_items();
		?>
		<div class="wrap">
			<h1>Lead Nhà phố</h1>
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

Townhouse_Lead_Store::instance();
