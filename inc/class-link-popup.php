<?php
namespace HomeViet;

/**
 * Popup "LINK ĐIỀU HƯỚNG".
 *
 * - Nội dung: danh sách nút link giống shortcode [hv_link_menu] (dùng chung view + CSS của shortcode:
 *   framework-customizations/extensions/shortcodes/shortcodes/hv-link-menu/).
 * - Cài đặt: Giao diện > Theme Settings > Popup link điều hướng
 *   (framework-customizations/theme/options/link-popup-settings.php).
 * - Hiển thị: in HTML modal ở wp_footer (priority 15), JS (assets/js/link-popup.js) mở NGAY khi vào trang.
 *   Chỉ in ở các Page được chọn (link_popup_pages); công tắc link_popup_enabled đè lên tất cả.
 * - Phiên: giống Bảng khảo sát (cookie phiên hv_lp_closed + thời gian chờ link_popup_reopen_minutes),
 *   khác ở chỗ mở khi truy cập trang chứ không chờ cuộn cuối trang. Xem chú thích trong link-popup.js.
 * - Không có form, không gọi server => không cần nonce/REST. Dữ liệu ra trang đều qua sanitize/esc trong view shortcode.
 */
class LinkPopup {

	private static $instance = null;

	const REOPEN_DEFAULT_MINUTES = 15;
	const MAX_WIDTH_DEFAULT      = 580;
	const DELAY_MAX_SECONDS      = 600; // chặn trên để cấu hình nhầm (vd 60000) không làm popup coi như không bao giờ mở

	// Thư mục shortcode dùng chung view + CSS
	const SHORTCODE_DIR = '/extensions/shortcodes/shortcodes/hv-link-menu';

	private function __construct() {
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 60 ); // sau Assets::enqueue_scripts (50) để đã đăng ký 'bootstrap'
		// Phải < 20: wp_print_footer_scripts chạy ở wp_footer priority 20, HTML modal cần có trong DOM trước khi link-popup.js chạy
		add_action( 'wp_footer', [ $this, 'render_modal' ], 15 );
		// Chẩn đoán cho admin khi popup không hiện (comment HTML, xem debug_comment())
		add_action( 'wp_footer', [ $this, 'debug_comment' ], 16 );
	}

	/* ------------------------------------------------------------------
	 * Cài đặt
	 * ----------------------------------------------------------------*/

	private static function opt( $key, $default = '' ) {
		$value = fw_get_db_settings_option( $key, $default );
		return ( is_string( $value ) && '' === trim( $value ) ) ? $default : $value;
	}

	private static function is_enabled() {
		return 'yes' === fw_get_db_settings_option( 'link_popup_enabled', 'no' );
	}

	private static function allowed_page_ids() {
		$ids = fw_get_db_settings_option( 'link_popup_pages', array() );
		return is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
	}

	/** Giống SurveyModal::is_allowed_page(): chỉ Page (gồm trang chủ tĩnh). Danh sách trống => false. */
	private static function is_allowed_page() {
		$allowed = self::allowed_page_ids();
		if ( empty( $allowed ) || ! is_page() ) {
			return false;
		}
		return in_array( (int) get_queried_object_id(), $allowed, true );
	}

	/** Danh sách link thô (view shortcode tự sanitize + loại dòng thiếu chữ/link). */
	private static function items() {
		$items = fw_get_db_settings_option( 'link_popup_items', array() );
		return is_array( $items ) ? $items : array();
	}

	/** Có ít nhất 1 link đủ chữ + link hợp lệ (cùng điều kiện với view shortcode) */
	private static function has_items() {
		foreach ( self::items() as $row ) {
			if ( is_array( $row )
				&& '' !== trim( sanitize_text_field( (string) ( $row['label'] ?? '' ) ) )
				&& '' !== esc_url( trim( (string) ( $row['url'] ?? '' ) ) ) ) {
				return true;
			}
		}
		return false;
	}

	private static function max_width() {
		$w = (int) self::opt( 'link_popup_max_width', self::MAX_WIDTH_DEFAULT );
		return max( 200, min( 1200, $w ?: self::MAX_WIDTH_DEFAULT ) );
	}

	/**
	 * Từng điều kiện hiển thị (tên => đạt hay không). Tách riêng để debug_comment() chỉ ra điều kiện nào trượt.
	 * Thứ tự = thứ tự kiểm tra; điều kiện rẻ đứng trước.
	 */
	private static function checks() {
		global $popup; // trang landing không có footer (xem Footer::display_footer_html)

		return [
			'Công tắc "Bật popup" = Có'                 => self::is_enabled(),
			'Không phải trang admin'                    => ! is_admin(),
			'Không phải trang 404'                      => ! is_404(),
			'Không phải Customizer'                     => ! is_customize_preview(),
			'Không phải trang landing ($popup)'         => ! $popup,
			'Trang đang xem là Page được chọn'          => self::is_allowed_page(),
			'Có ít nhất 1 link đủ chữ + link hợp lệ'    => self::has_items(),
		];
	}

	/** Có hiển thị popup ở request này không. Gọi nhiều lần trong 1 request nên lưu kết quả. */
	private static function should_render() {
		static $result = null;
		if ( null === $result ) {
			$result = ! in_array( false, self::checks(), true );
		}
		return $result;
	}

	/**
	 * Chẩn đoán cho quản trị viên: popup không hiện thì in 1 comment HTML ở cuối trang nêu điều kiện bị trượt.
	 * Chỉ user có quyền manage_options thấy (khách không thấy, nên không lộ cấu hình).
	 * Xem: đăng nhập admin > mở trang > Ctrl+U > tìm "LinkPopup".
	 * Lưu ý: trang được plugin cache phục vụ cho khách thì không qua PHP => muốn thấy phải đăng nhập (đa số plugin
	 * cache bỏ qua user đăng nhập).
	 */
	public function debug_comment() {
		if ( ! current_user_can( 'manage_options' ) || is_admin() || self::should_render() ) {
			return;
		}

		$lines = [];
		foreach ( self::checks() as $label => $ok ) {
			$lines[] = ( $ok ? '[OK]   ' : '[TRƯỢT] ' ) . $label;
		}
		$lines[] = 'ID trang đang xem: ' . (int) get_queried_object_id() . ( is_page() ? ' (Page)' : ' (không phải Page)' );
		$lines[] = 'ID trang đã chọn: ' . ( self::allowed_page_ids() ? implode( ', ', self::allowed_page_ids() ) : '(chưa chọn)' );
		$lines[] = 'Số dòng link đã lưu: ' . count( self::items() );

		// "--" trong comment HTML có thể đóng comment sớm => tách ra
		$text = str_replace( '--', '- -', implode( "\n", $lines ) );
		echo "\n<!-- LinkPopup: popup KHÔNG hiển thị ở trang này\n" . esc_html( $text ) . "\n-->\n";
	}

	/* ------------------------------------------------------------------
	 * Assets
	 * ----------------------------------------------------------------*/

	public function enqueue_assets() {
		if ( ! self::should_render() ) {
			return;
		}

		// CSS nút link của shortcode (handle 'hv-link-menu' trùng với static.php của shortcode
		// => trang vừa có shortcode vừa có popup chỉ nạp 1 lần)
		$lm_dir = fw_get_template_customizations_directory( self::SHORTCODE_DIR );
		$lm_uri = fw_get_template_customizations_directory_uri( self::SHORTCODE_DIR );
		$lm_css = $lm_dir . '/static/css/styles.css';
		wp_enqueue_style( 'hv-link-menu', $lm_uri . '/static/css/styles.css', [ 'bootstrap' ], file_exists( $lm_css ) ? filemtime( $lm_css ) : null );

		$css = THEME_DIR . '/assets/css/link-popup.css';
		$js  = THEME_DIR . '/assets/js/link-popup.js';

		wp_enqueue_style( 'hv-link-popup', THEME_URI . '/assets/css/link-popup.css', [ 'TranSon', 'hv-link-menu' ], file_exists( $css ) ? filemtime( $css ) : null );
		wp_enqueue_script( 'hv-link-popup', THEME_URI . '/assets/js/link-popup.js', [ 'jquery', 'bootstrap' ], file_exists( $js ) ? filemtime( $js ) : null, true );

		wp_localize_script( 'hv-link-popup', 'HVLinkPopup', [
			// tối thiểu 1 phút để tránh cấu hình 0 làm popup hiện ở mọi lần chuyển trang
			'reopenMinutes' => max( 1, (int) self::opt( 'link_popup_reopen_minutes', self::REOPEN_DEFAULT_MINUTES ) ),
			// Số giây chờ trước khi mở: 0 = mở luôn; ép về [0, DELAY_MAX_SECONDS] (ô text có thể bị nhập chữ/số âm)
			'delaySeconds'  => max( 0, min( self::DELAY_MAX_SECONDS, (int) self::opt( 'link_popup_delay_seconds', 0 ) ) ),
			'preview'       => isset( $_GET['preview'] ) ? 1 : 0, // phpcs:ignore WordPress.Security.NonceVerification -- chỉ đọc cờ xem trước
		] );
	}

	/* ------------------------------------------------------------------
	 * HTML modal
	 * ----------------------------------------------------------------*/

	public function render_modal() {
		if ( ! self::should_render() ) {
			return;
		}

		$title     = (string) self::opt( 'link_popup_title', '' );
		$max_width = self::max_width();

		// Dùng chung view shortcode: frame = 'no' vì .modal-content của popup đã là khung (nền tối + viền)
		$list = fw_render_view(
			fw_get_template_customizations_directory( self::SHORTCODE_DIR . '/views/view.php' ),
			[
				'atts' => [
					'items'     => self::items(),
					'frame'     => 'no',
					'max_width' => $max_width,
				],
			]
		);

		// Chiều rộng modal = danh sách link + padding 2 bên (2 x 20px) + viền (2 x 1px)
		$dialog_style = '--bs-modal-width:' . ( $max_width + 42 ) . 'px;';
		?>
		<div class="modal fade" id="modal-link-popup" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" style="<?php echo esc_attr( $dialog_style ); ?>"
			<?php echo '' !== $title ? 'aria-labelledby="modal-link-popup-title"' : 'aria-label="' . esc_attr__( 'Menu điều hướng', 'homeviet' ) . '"'; ?> aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content rounded-0">
					<div class="modal-body">
						<?php if ( '' !== $title ) : ?>
							<h2 class="lp-title" id="modal-link-popup-title"><?php echo esc_html( $title ); ?></h2>
						<?php endif; ?>

						<?php echo $list; // phpcs:ignore WordPress.Security.EscapeOutput -- view shortcode đã sanitize/esc từng giá trị ?>
					</div>

					<div class="lp-footer">
						<button type="button" class="lp-close" data-bs-dismiss="modal">
							<?php echo esc_html( self::opt( 'link_popup_close_text', 'TẮT BẢNG' ) ); ?>
						</button>
					</div>
				</div>
			</div>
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

LinkPopup::instance();
