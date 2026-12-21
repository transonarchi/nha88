<?php
namespace HomeViet;

/**
 * Modal "BẢNG KHẢO SÁT".
 *
 * - Hiển thị: in HTML modal ở wp_footer, JS (assets/js/survey-modal.js) mở khi khách cuộn xuống cuối trang.
 *   Chỉ in ra ở các trang được chọn trong Theme Settings (survey_pages); công tắc survey_enabled đè lên tất cả.
 * - Gửi form: ajax tới REST API  POST /wp-json/theme-api/v1/survey/submit  (không dùng admin-ajax).
 * - Chống spam: reCAPTCHA v3 (action "surveyModal") + honeypot + giới hạn số lần gửi theo IP.
 * - Nội dung chữ / URL nút: Giao diện > Theme Settings > Bảng khảo sát (framework-customizations/theme/options/survey-settings.php).
 *
 * Nút CẨM NANG XÂY DỰNG (khung bên phải, bật ở "Hiện nút Cẩm nang xây dựng"): không phải link.
 *   Bấm => hiện ô số điện thoại + Gửi (giống lúc upload file xong) => POST /wp-json/theme-api/v1/survey/guide-submit
 *   (JSON: phone): gửi mail, lưu Survey Store (không có file_url), sự kiện Meta "GuiSo".
 *
 * Nút UPLOAD FILE (khung bên phải, đang tạm ẩn - bật ở "Hiện nút Upload file") - 2 bước:
 *   1. POST /wp-json/theme-api/v1/survey/upload         (multipart, field "file"): lưu file vào
 *      uploads/hv-survey/YYYY/MM/<tên ngẫu nhiên>, trả về "file token" (đường dẫn tương đối + chữ ký HMAC).
 *   2. POST /wp-json/theme-api/v1/survey/upload-submit  (JSON: phone + file token): gửi mail, lưu Survey Store
 *      (cột file_url, 3 cột ngang/sâu/phong cách để trống), sự kiện Meta "Upfile_GuiSo" (xem Ads::track_survey_submit).
 *   File tải lên mà không gửi số trong UPLOAD_ORPHAN_TTL sẽ bị xoá (job hv_survey_file_cleanup).
 */
class SurveyModal {

	private static $instance = null;

	// Action reCAPTCHA: phải khớp với action JS dùng khi grecaptcha.execute()
	const RECAPTCHA_ACTION        = 'surveyModal';  // gửi số (cả form khảo sát lẫn gửi số sau khi upload)
	const RECAPTCHA_UPLOAD_ACTION = 'surveyUpload'; // bước tải file lên

	// Tối đa số lượt gửi / IP / khoảng thời gian (giây)
	const RATE_LIMIT_MAX    = 5;
	const RATE_LIMIT_WINDOW = HOUR_IN_SECONDS;

	// Tối đa số file tải lên / IP / RATE_LIMIT_WINDOW. Đếm riêng với lượt gửi số vì mỗi lượt upload tốn tới 100MB đĩa.
	const UPLOAD_RATE_LIMIT_MAX = 5;

	// Upload: dung lượng tối đa theo yêu cầu (thực tế còn bị giới hạn bởi PHP upload_max_filesize/post_max_size, xem max_upload_bytes())
	const UPLOAD_MAX_BYTES = 100 * MB_IN_BYTES;

	// Thư mục con trong wp-content/uploads
	const UPLOAD_SUBDIR = 'hv-survey';

	// File đã tải lên nhưng khách không gửi số trong khoảng này thì xoá
	const UPLOAD_ORPHAN_TTL = DAY_IN_SECONDS;
	const CLEANUP_HOOK      = 'hv_survey_file_cleanup';

	// Thời gian chờ mặc định (phút) sau khi khách đóng modal, trước khi được mở lại.
	// Giá trị thực tế lấy từ Theme Settings > Bảng khảo sát (survey_reopen_minutes).
	const REOPEN_DEFAULT_MINUTES = 15;

	private function __construct() {
		add_action( 'rest_api_init', [ $this, 'register_routes' ] );
		add_action( 'wp_enqueue_scripts', [ $this, 'enqueue_assets' ], 60 ); // sau Assets::enqueue_scripts (50) để đã đăng ký 'bootstrap'
		// Phải < 20: wp_print_footer_scripts chạy ở wp_footer priority 20, HTML modal cần có trong DOM trước khi survey-modal.js chạy
		add_action( 'wp_footer', [ $this, 'render_modal' ], 15 );
		// Job xoá file mồ côi (Action Scheduler hoặc WP-Cron đều gọi action này)
		add_action( self::CLEANUP_HOOK, [ __CLASS__, 'cleanup_orphan_file' ] );
	}

	/* ------------------------------------------------------------------
	 * Cài đặt
	 * ----------------------------------------------------------------*/

	private static function opt( $key, $default = '' ) {
		$value = fw_get_db_settings_option( $key, $default );
		return ( is_string( $value ) && '' === trim( $value ) ) ? $default : $value;
	}

	private static function is_enabled() {
		return 'yes' === fw_get_db_settings_option( 'survey_enabled', 'yes' );
	}

	/**
	 * Nút UPLOAD FILE (Theme Settings > Bảng khảo sát > "Hiện nút Upload file", mặc định ẩn).
	 * Tắt thì không in nút + ô chọn file và KHÔNG đăng ký 2 route upload (ẩn nút mà để route mở thì bot vẫn gọi thẳng được).
	 */
	private static function upload_enabled() {
		return 'yes' === fw_get_db_settings_option( 'survey_upload_show', 'no' );
	}

	/** Nút CẨM NANG XÂY DỰNG: bấm thì hiện ô số điện thoại + Gửi (giống lúc upload file xong). */
	private static function guide_enabled() {
		return 'yes' === fw_get_db_settings_option( 'survey_guide_show', 'no' );
	}

	/**
	 * 3 ô chọn của form: field => [option danh sách, option placeholder, danh sách mặc định, placeholder mặc định].
	 * Mặc định phải khớp 'value' trong framework-customizations/theme/options/survey-settings.php.
	 */
	private static function select_fields() {
		return [
			'width' => [ 'survey_width_options', 'survey_width_placeholder', "Dưới 8m\n8 - 10m\n10 - 12m\n12 - 15m\n15 - 20m\nTrên 20m", 'Chiều ngang' ],
			'depth' => [ 'survey_depth_options', 'survey_depth_placeholder', "Dưới 15m\n15 - 20m\n20 - 25m\n25 - 30m\nTrên 30m", 'Chiều sâu' ],
			'style' => [ 'survey_style_options', 'survey_style_placeholder', "Tân cổ điển\nHiện đại\nCổ điển\nChưa quyết định", 'Phong cách' ],
		];
	}

	/** Danh sách lựa chọn của 1 ô chọn (Theme Settings: mỗi dòng 1 lựa chọn). */
	private static function get_options( $field ) {
		$def   = self::select_fields()[ $field ];
		$raw   = (string) self::opt( $def[0], $def[2] );
		$lines = preg_split( '/\r\n|\r|\n/', $raw );
		$lines = array_map( 'sanitize_text_field', $lines );
		return array_values( array_unique( array_filter( $lines, 'strlen' ) ) );
	}

	private static function get_placeholder( $field ) {
		$def = self::select_fields()[ $field ];
		return (string) self::opt( $def[1], $def[3] );
	}

	/** Cả 3 ô chọn đều phải có lựa chọn thì form mới dùng được. */
	private static function has_all_options() {
		foreach ( array_keys( self::select_fields() ) as $field ) {
			if ( empty( self::get_options( $field ) ) ) {
				return false;
			}
		}
		return true;
	}

	private static function render_select( $field ) {
		$placeholder = self::get_placeholder( $field );
		?>
		<div class="survey-field">
			<?php // required: để CSS :invalid tô mờ chữ khi đang ở dòng nhãn (value=""). Form có novalidate nên trình duyệt không tự báo lỗi. ?>
			<select class="form-select survey-input" id="survey-<?php echo esc_attr( $field ); ?>" name="<?php echo esc_attr( $field ); ?>"
				aria-label="<?php echo esc_attr( $placeholder ); ?>" required>
				<option value=""><?php echo esc_html( $placeholder ); ?></option>
				<?php foreach ( self::get_options( $field ) as $option ) : ?>
					<option value="<?php echo esc_attr( $option ); ?>"><?php echo esc_html( $option ); ?></option>
				<?php endforeach; ?>
			</select>
		</div>
		<?php
	}

	/** ID các trang được chọn ở Theme Settings > Bảng khảo sát > "Trang cho phép hiển thị modal". */
	private static function allowed_page_ids() {
		$ids = fw_get_db_settings_option( 'survey_pages', array() );
		return is_array( $ids ) ? array_values( array_filter( array_map( 'absint', $ids ) ) ) : array();
	}

	/**
	 * Trang đang xem có nằm trong danh sách được chọn không.
	 * CHỈ hoạt động với giao diện Page (post type "page"): gồm cả trang chủ khi đặt "Trang chủ hiển thị = một trang tĩnh".
	 * Không hoạt động ở: single của post type khác (post, sản phẩm, công trình...), category, tag, custom taxonomy,
	 * trang lưu trữ, trang tìm kiếm, và cả trang đặt làm "Trang bài viết" (page_for_posts, vì nó hiển thị giao diện danh sách bài).
	 * Danh sách trống => false (không trang nào được phép).
	 */
	private static function is_allowed_page() {
		$allowed = self::allowed_page_ids();
		if ( empty( $allowed ) || ! is_page() ) {
			return false;
		}

		return in_array( (int) get_queried_object_id(), $allowed, true );
	}

	/** Có hiển thị modal ở request này không. */
	private static function should_render() {
		global $popup; // trang landing không có footer (xem Footer::display_footer_html)

		// Công tắc tổng "survey_enabled" kiểm tra trước, đè lên danh sách trang
		return self::is_enabled()
			&& ! is_admin()
			&& ! is_404()
			&& ! is_customize_preview()
			&& ! $popup
			&& self::is_allowed_page()
			&& self::has_all_options();
	}

	/* ------------------------------------------------------------------
	 * Assets
	 * ----------------------------------------------------------------*/

	public function enqueue_assets() {
		if ( ! self::should_render() ) {
			return;
		}

		$css = THEME_DIR . '/assets/css/survey-modal.css';
		$js  = THEME_DIR . '/assets/js/survey-modal.js';

		wp_enqueue_style( 'hv-survey-modal', THEME_URI . '/assets/css/survey-modal.css', [ 'TranSon' ], file_exists( $css ) ? filemtime( $css ) : null );
		wp_enqueue_script( 'hv-survey-modal', THEME_URI . '/assets/js/survey-modal.js', [ 'jquery', 'bootstrap' ], file_exists( $js ) ? filemtime( $js ) : null, true );

		$recaptcha_keys = Common::get_recaptcha_keys();

		wp_localize_script( 'hv-survey-modal', 'HVSurvey', [
			'endpoint'      => esc_url_raw( rest_url( 'theme-api/v1/survey/submit' ) ),
			'sitekey'       => $recaptcha_keys['sitekey'],
			'action'        => self::RECAPTCHA_ACTION,
			// Số phút chờ sau khi đóng modal; tối thiểu 1 phút để tránh cấu hình 0 làm modal hiện liên tục
			'reopenMinutes' => max( 1, (int) self::opt( 'survey_reopen_minutes', self::REOPEN_DEFAULT_MINUTES ) ),
			'preview'       => isset( $_GET['preview'] ) ? 1 : 0,
			'successText'   => (string) self::opt( 'survey_success_text', 'Đã gửi' ),
			'errorText'     => (string) self::opt( 'survey_error_text', 'Gửi lỗi' ),

			// CẨM NANG XÂY DỰNG: gửi số không kèm file
			'guideSubmitEndpoint'  => esc_url_raw( rest_url( 'theme-api/v1/survey/guide-submit' ) ),
			'guidePromptText'      => (string) self::opt( 'survey_guide_prompt_text', '' ), // trống => không hiện lời nhắn

			// UPLOAD FILE
			'uploadEnabled'        => self::upload_enabled() ? 1 : 0,
			'uploadEndpoint'       => esc_url_raw( rest_url( 'theme-api/v1/survey/upload' ) ),
			'uploadSubmitEndpoint' => esc_url_raw( rest_url( 'theme-api/v1/survey/upload-submit' ) ),
			'uploadAction'         => self::RECAPTCHA_UPLOAD_ACTION,
			'uploadMaxBytes'       => self::max_upload_bytes(),
			'uploadExts'           => array_keys( self::upload_exts() ),
		] );
	}

	/* ------------------------------------------------------------------
	 * Upload: cấu hình
	 * ----------------------------------------------------------------*/

	/** Đuôi file cho phép => MIME. Kiểm tra thật bằng wp_check_filetype_and_ext() (đọc nội dung file, không tin đuôi). */
	private static function upload_exts() {
		return [
			'jpg'  => 'image/jpeg',
			'jpeg' => 'image/jpeg',
			'png'  => 'image/png',
			'pdf'  => 'application/pdf',
		];
	}

	/** Dạng 'jpg|jpeg' => mime mà wp_handle_upload() nhận ở override 'mimes'. */
	private static function upload_mimes() {
		return [
			'jpg|jpeg' => 'image/jpeg',
			'png'      => 'image/png',
			'pdf'      => 'application/pdf',
		];
	}

	/**
	 * Dung lượng tối đa thực tế = min(100MB, giới hạn của máy chủ).
	 * wp_max_upload_size() = min(upload_max_filesize, post_max_size) trong php.ini. Nếu hosting đang đặt < 100MB
	 * thì file lớn hơn sẽ bị PHP vứt bỏ trước khi tới WordPress, nên phải báo đúng con số này cho khách.
	 */
	private static function max_upload_bytes() {
		$server = (int) wp_max_upload_size();
		return $server > 0 ? min( self::UPLOAD_MAX_BYTES, $server ) : self::UPLOAD_MAX_BYTES;
	}

	/* ------------------------------------------------------------------
	 * HTML modal
	 * ----------------------------------------------------------------*/

	public function render_modal() {
		if ( ! self::should_render() ) {
			return;
		}

		$upload_enabled = self::upload_enabled();
		?>
		<div class="modal fade" id="modal-survey" tabindex="-1" aria-labelledby="modal-survey-title" aria-hidden="true">
			<div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
				<div class="modal-content rounded-0">
					<div class="modal-body">

						<h2 class="survey-title" id="modal-survey-title"><?php echo esc_html( self::opt( 'survey_title', 'BẢNG KHẢO SÁT' ) ); ?></h2>

						<!-- Honeypot dùng chung cho mọi form trong modal (khảo sát + UPLOAD FILE): người thật không thấy, bot hay điền.
						     Để ngoài các form: trước đây nằm trong form cột trái, form đó bị comment HTML thì ô này mất khỏi DOM,
						     JS gửi website="undefined" => server coi là bot, trả "giả thành công" không kèm file => báo lỗi tải lên. -->
						<div class="survey-hp" aria-hidden="true">
							<label>Website <input type="text" name="website" id="survey-website" tabindex="-1" autocomplete="off"></label>
						</div>

						<div class="row g-3 g-lg-4 survey-columns">

							<!-- Cột trái: form (trên mobile nằm trên) -->
							<!-- <div class="col-12 col-md-6">
								<form id="survey-form" class="survey-panel survey-form-panel" novalidate>
									<p class="survey-side-title survey-form-title"><?php echo esc_html( self::opt( 'survey_form_title', 'DÀNH CHO KHÁCH HÀNG' ) ); ?></p>

									<?php
									self::render_select( 'width' );
									self::render_select( 'depth' );
									self::render_select( 'style' );
									?>

									<div class="survey-field survey-phone-row" id="survey-phone-row" hidden>
										<div class="input-group">
											<input type="tel" inputmode="tel" class="form-control survey-input" id="survey-phone" name="phone" autocomplete="tel"
												placeholder="<?php echo esc_attr( self::opt( 'survey_phone_placeholder', 'Số điện thoại' ) ); ?>"
												aria-label="<?php echo esc_attr( self::opt( 'survey_phone_placeholder', 'Số điện thoại' ) ); ?>">
											<button type="submit" class="btn survey-btn survey-btn-send" id="survey-submit"><?php echo esc_html( self::opt( 'survey_submit_text', 'Gửi' ) ); ?></button>
										</div>
									</div>

									<div class="survey-message" id="survey-message" role="status" aria-live="polite"></div>

									<button type="button" class="btn survey-btn survey-btn-suggest" id="survey-suggest" aria-controls="survey-phone-row" aria-expanded="false">
										<?php echo esc_html( self::opt( 'survey_suggest_button_text', '' ) ); ?>
									</button>
								</form>
							</div> -->

							<!-- Cột phải: đang tham khảo + UPLOAD FILE (trên mobile nằm dưới form) -->
							<div class="col-12">
								<form id="survey-upload-form" class="survey-panel survey-side-panel" novalidate>
									<?php if(self::opt( 'survey_side_title', '' )): ?>
									<p class="survey-side-title"><?php echo esc_html( self::opt( 'survey_side_title', '' ) ); ?></p>
									<?php
									endif;

									// Nội dung tùy biến (wp-editor) giữa tiêu đề và nút UPLOAD FILE; trống thì bỏ qua
									$side_content = trim( (string) self::opt( 'survey_side_content', '' ) );
									if ( '' !== $side_content ) :
										?>
										<div class="survey-side-content">
											<?php echo wp_kses_post( do_shortcode( wpautop( $side_content ) ) ); ?>
										</div>
									<?php endif; ?>

									<?php if ( $upload_enabled ) : ?>
										<?php
										// Ô chọn file: ẩn bằng CSS (không dùng display:none để iOS cũ vẫn mở được hộp chọn file khi JS gọi .click())
										$accept = '.' . implode( ',.', array_keys( self::upload_exts() ) ) . ',' . implode( ',', array_unique( self::upload_exts() ) );
										?>
										<input type="file" class="survey-file-input" id="survey-file" name="file" tabindex="-1" aria-hidden="true"
											accept="<?php echo esc_attr( $accept ); ?>">
									<?php endif; ?>

									<!-- Cụm đáy khung phải (ô SĐT, thông báo, nút): margin-top:auto ghim xuống đáy, thẳng hàng nút NHẬN TƯ VẤN bên trái -->
									<div class="survey-side-actions">

										<?php if ( self::guide_enabled() || $upload_enabled ) : ?>
										<!-- Luôn hiện (không cần bấm nút). Chưa có file => gửi theo Cẩm nang; đã tải file => gửi kèm file -->
										<div class="survey-field survey-phone-row" id="survey-upload-phone-row">
											<div class="input-group">
												<input type="tel" inputmode="tel" class="form-control survey-input" id="survey-upload-phone" name="phone" autocomplete="tel"
													placeholder="<?php echo esc_attr( self::opt( 'survey_phone_placeholder', 'Số điện thoại' ) ); ?>"
													aria-label="<?php echo esc_attr( self::opt( 'survey_phone_placeholder', 'Số điện thoại' ) ); ?>">
												<button type="submit" class="btn survey-btn survey-btn-send" id="survey-upload-submit"><?php echo esc_html( self::opt( 'survey_submit_text', 'Gửi' ) ); ?></button>
											</div>
										</div>
										<?php endif; ?>

										<!-- Thông báo tải lên / gửi số: ngay trên nút CẨM NANG / UPLOAD FILE -->
										<div class="survey-message" id="survey-upload-message" role="status" aria-live="polite"></div>

										<?php if ( self::guide_enabled() ) : ?>
											<!-- Nhãn chế độ (không phải nút bấm): ô số điện thoại luôn hiện, gửi số khi chưa có file => /survey/guide-submit -->
											<div class="btn survey-btn survey-btn-guide is-static" id="survey-guide">
												<?php echo esc_html( self::opt( 'survey_guide_text', 'CẨM NANG XÂY DỰNG' ) ); ?>
											</div>
										<?php endif; ?>

										<?php if ( $upload_enabled ) : ?>
											<button type="button" class="btn survey-btn survey-btn-upload" id="survey-upload" aria-controls="survey-upload-phone-row">
												<?php echo esc_html( self::opt( 'survey_upload_text', 'UPLOAD FILE' ) ); ?>
											</button>
										<?php endif; ?>
									</div>
								</form>
							</div>

						</div>
					</div>

					<!-- Đáy modal: chỉ còn nút TẮT BẢNG, căn giữa (đã bỏ nút [X]).
					     Nằm ngoài .modal-body nên luôn hiện khi nội dung modal phải cuộn (modal-dialog-scrollable). -->
					<div class="survey-footer">
						<button type="button" class="survey-close survey-close-text" data-bs-dismiss="modal">
							<?php echo esc_html( self::opt( 'survey_close_text', 'TẮT BẢNG' ) ); ?>
						</button>
					</div>
				</div>
			</div>
		</div>
		<?php
	}

	/* ------------------------------------------------------------------
	 * REST API
	 * ----------------------------------------------------------------*/

	public function register_routes() {
		register_rest_route( 'theme-api/v1', '/survey/submit', [
			'methods'             => \WP_REST_Server::CREATABLE, // POST
			'callback'            => [ $this, 'handle_submit' ],
			// Form công khai cho khách chưa đăng nhập; bảo vệ bằng reCAPTCHA + honeypot + rate limit.
			// Cố ý KHÔNG dùng nonce wp_rest: trang được cache thì nonce cũ làm khách bị từ chối oan.
			'permission_callback' => '__return_true',
		] );

		// CẨM NANG XÂY DỰNG: gửi số điện thoại (không kèm file). Cùng cơ chế bảo vệ như trên.
		if ( self::guide_enabled() ) {
			register_rest_route( 'theme-api/v1', '/survey/guide-submit', [
				'methods'             => \WP_REST_Server::CREATABLE,
				'callback'            => [ $this, 'handle_guide_submit' ],
				'permission_callback' => '__return_true',
			] );
		}

		// Nút UPLOAD FILE đang ẩn thì không mở 2 route nhận file
		if ( ! self::upload_enabled() ) {
			return;
		}

		// Bước 1 của UPLOAD FILE: nhận file (multipart/form-data). Cùng cơ chế bảo vệ như trên.
		register_rest_route( 'theme-api/v1', '/survey/upload', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ $this, 'handle_upload' ],
			'permission_callback' => '__return_true',
		] );

		// Bước 2 của UPLOAD FILE: gửi số điện thoại kèm file token nhận được ở bước 1.
		register_rest_route( 'theme-api/v1', '/survey/upload-submit', [
			'methods'             => \WP_REST_Server::CREATABLE,
			'callback'            => [ $this, 'handle_upload_submit' ],
			'permission_callback' => '__return_true',
		] );
	}

	private static function error( $message, $status ) {
		return new \WP_REST_Response( [ 'code' => 0, 'msg' => $message ], $status );
	}

	/**
	 * Kiểm tra chung cho mọi endpoint: form đang bật, honeypot, reCAPTCHA v3.
	 *
	 * @param array $honeypot_data Dữ liệu trả về "giả thành công" khi bot dính honeypot.
	 * @return \WP_REST_Response|null Response để trả ngay, hoặc null nếu hợp lệ.
	 */
	private static function precheck( \WP_REST_Request $request, $recaptcha_action, $honeypot_data = [] ) {
		if ( ! self::is_enabled() ) {
			return self::error( 'Biểu mẫu đang tắt.', 403 );
		}

		// Honeypot: bot điền ô ẩn => giả vờ thành công, không làm gì.
		if ( '' !== trim( (string) $request->get_param( 'website' ) ) ) {
			return new \WP_REST_Response( array_merge( [ 'code' => 1, 'msg' => '' ], $honeypot_data ), 200 );
		}

		$token = (string) $request->get_param( 'token' );
		if ( ! Common::recaptcha_verify( $token, 0.5, $recaptcha_action ) ) {
			return self::error( 'Chưa xác minh được bạn không phải robot.', 403 );
		}

		return null;
	}

	/** Khoá transient đếm số lần theo IP. $scope: 'hv_survey_' (gửi số) hoặc 'hv_survey_file_' (tải file). */
	private static function rate_key( $scope ) {
		return $scope . md5( self::get_ip() );
	}

	private static function rate_hit( $rate_key ) {
		set_transient( $rate_key, (int) get_transient( $rate_key ) + 1, self::RATE_LIMIT_WINDOW );
	}

	/** Header mail chung: To = admin, Cc = admin2 (cùng kiểu với các form khác của theme). */
	private static function mail_headers() {
		$headers = [ 'Content-Type: text/html; charset=UTF-8' ];
		foreach ( Common::get_admin2_email() as $cc ) {
			if ( is_email( $cc ) ) {
				$headers[] = 'Cc: ' . $cc;
			}
		}
		return $headers;
	}

	public function handle_submit( \WP_REST_Request $request ) {

		// 1-2. Form bật + honeypot + reCAPTCHA v3
		$stop = self::precheck( $request, self::RECAPTCHA_ACTION );
		if ( $stop ) {
			return $stop;
		}

		// 3. Giới hạn số lần gửi theo IP
		$rate_key = self::rate_key( 'hv_survey_' );
		$count    = (int) get_transient( $rate_key );
		if ( $count >= self::RATE_LIMIT_MAX ) {
			return self::error( 'Gửi quá nhiều lần, vui lòng thử lại sau.', 429 );
		}

		// 4. Validate + sanitize dữ liệu
		// 3 ô chọn: giá trị gửi lên phải nằm đúng trong danh sách đã cài ở Theme Settings
		$values = [];
		foreach ( array_keys( self::select_fields() ) as $field ) {
			$value = sanitize_text_field( wp_unslash( (string) $request->get_param( $field ) ) );
			if ( ! in_array( $value, self::get_options( $field ), true ) ) {
				return self::error( 'Vui lòng chọn ' . mb_strtolower( self::get_placeholder( $field ) ) . '.', 400 );
			}
			$values[ $field ] = $value;
		}

		$phone = sanitize_phone_number( sanitize_text_field( wp_unslash( (string) $request->get_param( 'phone' ) ) ) );
		$url   = esc_url_raw( (string) $request->get_param( 'url' ) );

		if ( '' === $phone ) {
			return self::error( 'Số điện thoại không hợp lệ.', 400 );
		}

		// 5. Gửi mail (cùng kiểu với các form khác của theme: To = admin, Cc = admin2)
		$subject = sprintf( '[ %s ] Khảo sát: ngang %s, sâu %s - %s', $phone, $values['width'], $values['depth'], $values['style'] );
		$body    = self::build_mail_body( $phone, $values, $url );

		$sent = wp_mail( get_bloginfo( 'admin_email' ), $subject, $body, self::mail_headers() );

		if ( ! $sent ) {
			return self::error( 'Không gửi được email.', 500 );
		}

		self::rate_hit( $rate_key );

		/**
		 * Hook: khách gửi bảng khảo sát và email đã gửi thành công.
		 *
		 * Chỉ chạy khi wp_mail() trả true; KHÔNG chạy với bot dính honeypot, reCAPTCHA trượt,
		 * vượt giới hạn gửi hay dữ liệu không hợp lệ => nơi móc vào chỉ nhận lead thật.
		 * Chạy trong REST request của khách nên vẫn đọc được cookie trình duyệt (_fbc, _fbp, ttclid...).
		 * Đang dùng: Ads::track_survey_submit (inc/class-ads.php) đẩy sự kiện Meta CAPI.
		 *
		 * @param array $lead {
		 *     @type string $phone    Số điện thoại đã chuẩn hoá (0xxxxxxxxx).
		 *     @type string $width    Chiều ngang khách chọn.
		 *     @type string $depth    Chiều sâu khách chọn.
		 *     @type string $style    Phong cách khách chọn.
		 *     @type string $url      Trang khách đang xem khi gửi.
		 *     @type string $referrer Chuỗi nguồn (cookie _ref đã giải mã + url), giống nội dung email.
		 *     @type string $source   Nguồn đã nhận diện: Facebook / Google / Tiktok / Zalo / Youtube / (Không xác định).
		 *     @type string $file_url Link file khách tải lên. Chỉ có khi gửi từ nút UPLOAD FILE (khi đó width/depth/style rỗng).
		 * }
		 */
		$referrer = self::get_referrer( $url );
		do_action( 'homeviet_survey_submitted', [
			'phone'    => $phone,
			'width'    => $values['width'],
			'depth'    => $values['depth'],
			'style'    => $values['style'],
			'url'      => $url,
			'referrer' => $referrer,
			'source'   => self::detect_source( $referrer ),
		] );

		return new \WP_REST_Response( [ 'code' => 1, 'msg' => 'OK' ], 200 );
	}

	/* ------------------------------------------------------------------
	 * UPLOAD FILE
	 * ----------------------------------------------------------------*/

	/**
	 * Bước 1: nhận file. Response thành công: { code: 1, file: "<file token>", name: "<tên gốc>" }.
	 *
	 * Không đưa file vào Thư viện Media (không tạo attachment) vì:
	 *  - Form công khai: file rác/spam không làm bẩn Media, không sinh trang attachment công khai.
	 *  - Không sinh thumbnail cho ảnh 100MB (tốn CPU/RAM, dễ timeout trên shared hosting).
	 */
	public function handle_upload( \WP_REST_Request $request ) {

		// Kiểm tra có file trước reCAPTCHA: khi request vượt post_max_size, PHP bỏ toàn bộ body
		// (mất cả token reCAPTCHA) => nếu kiểm tra reCAPTCHA trước, khách sẽ nhận thông báo "robot" sai lệch.
		$files = $request->get_file_params();
		$file  = isset( $files['file'] ) && is_array( $files['file'] ) ? $files['file'] : null;

		if ( null === $file && '' === trim( (string) $request->get_param( 'website' ) ) ) {
			return self::error( self::too_large_message(), 413 );
		}

		$stop = self::precheck( $request, self::RECAPTCHA_UPLOAD_ACTION, [ 'file' => '', 'name' => '' ] );
		if ( $stop ) {
			return $stop;
		}

		$rate_key = self::rate_key( 'hv_survey_file_' );
		if ( (int) get_transient( $rate_key ) >= self::UPLOAD_RATE_LIMIT_MAX ) {
			return self::error( 'Tải lên quá nhiều lần, vui lòng thử lại sau.', 429 );
		}

		// Lỗi upload của PHP
		$err = isset( $file['error'] ) ? (int) $file['error'] : UPLOAD_ERR_NO_FILE;
		if ( UPLOAD_ERR_INI_SIZE === $err || UPLOAD_ERR_FORM_SIZE === $err ) {
			return self::error( self::too_large_message(), 413 );
		}
		if ( UPLOAD_ERR_OK !== $err ) {
			return self::error( 'Tải file lên không thành công, vui lòng thử lại.', 400 );
		}

		$size = isset( $file['size'] ) ? (int) $file['size'] : 0;
		if ( $size <= 0 ) {
			return self::error( 'File rỗng.', 400 );
		}
		if ( $size > self::max_upload_bytes() ) {
			return self::error( self::too_large_message(), 413 );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';

		// Đổi thư mục lưu sang uploads/hv-survey/YYYY/MM chỉ trong lần gọi này
		$subdir     = '/' . self::UPLOAD_SUBDIR . '/' . wp_date( 'Y/m' );
		$dir_filter = static function ( $dirs ) use ( $subdir ) {
			$dirs['subdir'] = $subdir;
			$dirs['path']   = $dirs['basedir'] . $subdir;
			$dirs['url']    = $dirs['baseurl'] . $subdir;
			return $dirs;
		};

		add_filter( 'upload_dir', $dir_filter );
		$result = wp_handle_upload( $file, [
			'test_form'                => false, // REST không gửi field action=wp_handle_upload
			'test_type'                => true,  // wp_check_filetype_and_ext(): đọc nội dung, chặn file đổi đuôi (vd .php đổi thành .jpg)
			'mimes'                    => self::upload_mimes(),
			'unique_filename_callback' => [ __CLASS__, 'random_filename' ],
		] );
		remove_filter( 'upload_dir', $dir_filter );

		if ( ! is_array( $result ) || isset( $result['error'] ) || empty( $result['file'] ) ) {
			$msg = is_array( $result ) && ! empty( $result['error'] ) ? (string) $result['error'] : '';
			// Thông báo của WP khi sai loại file là tiếng Anh/chung chung => thay bằng câu dễ hiểu
			if ( '' === $msg || false !== stripos( $msg, 'type' ) || false !== stripos( $msg, 'permitted' ) ) {
				$msg = 'Chỉ nhận file ' . self::exts_label() . '.';
			}
			return self::error( $msg, 400 );
		}

		self::protect_upload_dir();
		self::rate_hit( $rate_key );

		$rel = self::relative_upload_path( $result['file'] );
		if ( '' === $rel ) {
			wp_delete_file( $result['file'] );
			return self::error( 'Không lưu được file.', 500 );
		}

		self::schedule_cleanup( $rel );

		return new \WP_REST_Response( [
			'code' => 1,
			'msg'  => 'OK',
			'file' => self::make_file_token( $rel ),
			'name' => sanitize_file_name( (string) ( $file['name'] ?? '' ) ),
		], 200 );
	}

	/**
	 * Bước 2: gửi số điện thoại cho file đã tải lên.
	 * Hoạt động như nút NHẬN TƯ VẤN: cùng rate limit gửi số, mail, hook homeviet_survey_submitted
	 * (=> Survey_Store lưu dòng, Ads đẩy sự kiện Meta "Upfile_GuiSo").
	 */
	public function handle_upload_submit( \WP_REST_Request $request ) {

		$stop = self::precheck( $request, self::RECAPTCHA_ACTION );
		if ( $stop ) {
			return $stop;
		}

		$rate_key = self::rate_key( 'hv_survey_' );
		if ( (int) get_transient( $rate_key ) >= self::RATE_LIMIT_MAX ) {
			return self::error( 'Gửi quá nhiều lần, vui lòng thử lại sau.', 429 );
		}

		$file = self::resolve_file_token( (string) $request->get_param( 'file' ) );
		if ( null === $file ) {
			return self::error( 'File không còn tồn tại, vui lòng tải lên lại.', 400 );
		}

		$phone = sanitize_phone_number( sanitize_text_field( wp_unslash( (string) $request->get_param( 'phone' ) ) ) );
		$url   = esc_url_raw( (string) $request->get_param( 'url' ) );

		if ( '' === $phone ) {
			return self::error( 'Số điện thoại không hợp lệ.', 400 );
		}

		$subject = sprintf( '[ %s ] Upload file: %s', $phone, wp_basename( $file['path'] ) );
		$body    = self::build_upload_mail_body( $phone, $file['url'], $url );

		if ( ! wp_mail( get_bloginfo( 'admin_email' ), $subject, $body, self::mail_headers() ) ) {
			return self::error( 'Không gửi được email.', 500 );
		}

		self::rate_hit( $rate_key );

		// Cùng hook với form khảo sát; width/depth/style rỗng, có thêm file_url.
		$referrer = self::get_referrer( $url );
		do_action( 'homeviet_survey_submitted', [
			'phone'    => $phone,
			'width'    => '',
			'depth'    => '',
			'style'    => '',
			'url'      => $url,
			'referrer' => $referrer,
			'source'   => self::detect_source( $referrer ),
			'file_url' => $file['url'],
		] );

		return new \WP_REST_Response( [ 'code' => 1, 'msg' => 'OK' ], 200 );
	}

	/**
	 * Gửi số điện thoại từ nút CẨM NANG XÂY DỰNG (không kèm file).
	 * Giống bước 2 của UPLOAD FILE: cùng reCAPTCHA/honeypot, rate limit gửi số, mail, hook homeviet_survey_submitted
	 * (=> Survey_Store lưu dòng, Ads đẩy sự kiện Meta "GuiSo" vì không có file_url).
	 * $lead['form'] = 'guide' để phân biệt nếu cần (vd filter homeviet_survey_fb_event).
	 */
	public function handle_guide_submit( \WP_REST_Request $request ) {

		$stop = self::precheck( $request, self::RECAPTCHA_ACTION );
		if ( $stop ) {
			return $stop;
		}

		$rate_key = self::rate_key( 'hv_survey_' );
		if ( (int) get_transient( $rate_key ) >= self::RATE_LIMIT_MAX ) {
			return self::error( 'Gửi quá nhiều lần, vui lòng thử lại sau.', 429 );
		}

		$phone = sanitize_phone_number( sanitize_text_field( wp_unslash( (string) $request->get_param( 'phone' ) ) ) );
		$url   = esc_url_raw( (string) $request->get_param( 'url' ) );

		if ( '' === $phone ) {
			return self::error( 'Số điện thoại không hợp lệ.', 400 );
		}

		$label   = (string) self::opt( 'survey_guide_text', 'CẨM NANG XÂY DỰNG' );
		$subject = sprintf( '[ %s ] %s', $phone, $label );
		$body    = self::build_upload_mail_body( $phone, '', $url, $label );

		if ( ! wp_mail( get_bloginfo( 'admin_email' ), $subject, $body, self::mail_headers() ) ) {
			return self::error( 'Không gửi được email.', 500 );
		}

		self::rate_hit( $rate_key );

		$referrer = self::get_referrer( $url );
		do_action( 'homeviet_survey_submitted', [
			'phone'    => $phone,
			'width'    => '',
			'depth'    => '',
			'style'    => '',
			'url'      => $url,
			'referrer' => $referrer,
			'source'   => self::detect_source( $referrer ),
			'file_url' => '',
			'form'     => 'guide',
		] );

		return new \WP_REST_Response( [ 'code' => 1, 'msg' => 'OK' ], 200 );
	}

	private static function exts_label() {
		return strtoupper( implode( ', ', array_diff( array_keys( self::upload_exts() ), [ 'jpeg' ] ) ) );
	}

	private static function too_large_message() {
		return 'File vượt quá dung lượng cho phép (tối đa ' . size_format( self::max_upload_bytes() ) . ').';
	}

	/**
	 * Tên file ngẫu nhiên, khó đoán: link file không bị dò ra (khách gửi bản vẽ/sổ đỏ là thông tin riêng tư).
	 * Dạng: 19120530-k3j9x0q2m8p7a1b4c6d5.pdf (ngày giờ + 20 ký tự ngẫu nhiên).
	 */
	public static function random_filename( $dir, $name, $ext ) {
		$ext = strtolower( (string) $ext ); // $ext có sẵn dấu chấm, vd ".JPG"
		do {
			$filename = wp_date( 'dHis' ) . '-' . strtolower( wp_generate_password( 20, false, false ) ) . $ext;
		} while ( file_exists( trailingslashit( $dir ) . $filename ) );
		return $filename;
	}

	/** Chặn liệt kê thư mục + chặn thực thi script trong uploads/hv-survey (Apache/LiteSpeed đọc .htaccess). */
	private static function protect_upload_dir() {
		$base = trailingslashit( wp_upload_dir( null, false )['basedir'] ) . self::UPLOAD_SUBDIR;

		$htaccess = $base . '/.htaccess';
		if ( ! file_exists( $htaccess ) ) {
			$rules = "Options -Indexes\n"
				. "<FilesMatch \"\\.(php|php\\d|phtml|phar|pl|py|cgi|sh|html?|svg|js)$\">\n"
				. "\tRequire all denied\n"
				. "</FilesMatch>\n"
				. "<IfModule mod_headers.c>\n"
				. "\tHeader set X-Robots-Tag \"noindex, nofollow\"\n"
				. "\tHeader set X-Content-Type-Options \"nosniff\"\n"
				. "</IfModule>\n";
			@file_put_contents( $htaccess, $rules ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}

		$index = $base . '/index.php';
		if ( ! file_exists( $index ) ) {
			@file_put_contents( $index, "<?php\n// Silence is golden.\n" ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		}
	}

	/** Đường dẫn tuyệt đối => 'hv-survey/2026/10/xxx.pdf'; '' nếu không nằm trong uploads/hv-survey. */
	private static function relative_upload_path( $abs ) {
		$base = wp_normalize_path( trailingslashit( wp_upload_dir( null, false )['basedir'] ) );
		$abs  = wp_normalize_path( (string) $abs );

		if ( 0 !== strpos( $abs, $base . self::UPLOAD_SUBDIR . '/' ) ) {
			return '';
		}
		return substr( $abs, strlen( $base ) );
	}

	/** Đường dẫn tương đối hợp lệ? Chỉ chấp nhận đúng dạng do random_filename() tạo ra (chặn ../ và đuôi lạ). */
	private static function is_valid_relative_path( $rel ) {
		$exts = implode( '|', array_map( 'preg_quote', array_keys( self::upload_exts() ) ) );
		return (bool) preg_match( '#^' . preg_quote( self::UPLOAD_SUBDIR, '#' ) . '/\d{4}/\d{2}/\d{8}-[a-z0-9]{20}\.(' . $exts . ')$#', $rel );
	}

	/**
	 * File token = base64url( đường dẫn tương đối | HMAC ).
	 * Ký bằng wp_hash (salt của site) để khách không tự sửa token trỏ sang file người khác
	 * hay file bất kỳ trên máy chủ. Không lưu trạng thái phía server => không vướng cache trang.
	 */
	private static function make_file_token( $rel ) {
		$raw = $rel . '|' . wp_hash( 'hv_survey_file|' . $rel, 'auth' );
		return rtrim( strtr( base64_encode( $raw ), '+/', '-_' ), '=' );
	}

	/** @return array{path:string,url:string}|null */
	private static function resolve_file_token( $token ) {
		$token = preg_replace( '/[^A-Za-z0-9\-_]/', '', $token );
		if ( '' === $token || strlen( $token ) > 500 ) {
			return null;
		}

		$raw = base64_decode( strtr( $token, '-_', '+/' ), true );
		if ( false === $raw || false === strpos( $raw, '|' ) ) {
			return null;
		}

		list( $rel, $sig ) = explode( '|', $raw, 2 );

		if ( ! self::is_valid_relative_path( $rel ) || ! hash_equals( wp_hash( 'hv_survey_file|' . $rel, 'auth' ), $sig ) ) {
			return null;
		}

		$uploads = wp_upload_dir( null, false );
		$path    = trailingslashit( $uploads['basedir'] ) . $rel;
		if ( ! is_file( $path ) ) {
			return null; // đã bị job dọn file xoá
		}

		return [
			'path' => $path,
			'url'  => trailingslashit( $uploads['baseurl'] ) . $rel,
		];
	}

	/** Hẹn giờ xoá file nếu khách không gửi số. Ưu tiên Action Scheduler (theme đang dùng cho sự kiện Meta). */
	private static function schedule_cleanup( $rel ) {
		$when = time() + self::UPLOAD_ORPHAN_TTL;
		if ( function_exists( 'as_schedule_single_action' ) ) {
			as_schedule_single_action( $when, self::CLEANUP_HOOK, [ $rel ], 'survey' );
		} else {
			wp_schedule_single_event( $when, self::CLEANUP_HOOK, [ $rel ] );
		}
	}

	/** Job: file không có dòng nào trong Survey Store trỏ tới (khách chưa gửi số) => xoá. */
	public static function cleanup_orphan_file( $rel ) {
		global $wpdb;

		$rel = (string) $rel;
		if ( ! self::is_valid_relative_path( $rel ) ) {
			return;
		}

		$uploads = wp_upload_dir( null, false );
		$url     = trailingslashit( $uploads['baseurl'] ) . $rel;

		// So khớp theo phần đuôi đường dẫn: vẫn đúng nếu sau này đổi http/https hoặc tên miền.
		$used = (int) $wpdb->get_var( $wpdb->prepare(
			'SELECT COUNT(*) FROM ' . Survey_Store::table() . ' WHERE file_url = %s OR file_url LIKE %s',
			$url,
			'%' . $wpdb->esc_like( '/' . $rel )
		) );

		if ( 0 === $used ) {
			wp_delete_file( trailingslashit( $uploads['basedir'] ) . $rel );
		}
	}

	/* ------------------------------------------------------------------
	 * Helpers
	 * ----------------------------------------------------------------*/

	private static function get_ip() {
		return isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	}

	/** Nguồn truy cập, theo cách các form khác của theme đang làm (cookie _ref do JS ghi). */
	private static function detect_source( $referrer ) {
		if ( false !== strpos( $referrer, 'facebook' ) || false !== strpos( $referrer, 'fbclid' ) ) {
			return 'Facebook';
		}
		if ( false !== strpos( $referrer, 'google' ) || false !== strpos( $referrer, 'gclid' ) ) {
			return 'Google';
		}
		if ( false !== strpos( $referrer, 'youtube' ) ) {
			return 'Youtube';
		}
		if ( false !== strpos( $referrer, 'zalo' ) ) {
			return 'Zalo';
		}
		if ( false !== strpos( $referrer, 'tiktok' ) ) {
			return 'Tiktok';
		}
		return '(Không xác định)';
	}

	/** Chuỗi nguồn truy cập: cookie _ref (base64, JS ghi) + url trang gửi. */
	private static function get_referrer( $url ) {
		$ref = isset( $_COOKIE['_ref'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_ref'] ) ) : '';
		return urldecode( base64_decode( $ref ) . ',' . $url );
	}

	private static function build_mail_body( $phone, $values, $url ) {
		$referrer = self::get_referrer( $url );

		$ad = '';
		if ( preg_match( '/(?:.*)utm_content=([^,&]+)(?:.*)/', $referrer, $matches ) ) {
			$ad = str_replace( '+', ' ', $matches[1] );
		}

		$user_agent = isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '';

		ob_start();
		?>
		<p style="font-weight:bold;"><?php echo esc_html( self::opt( 'survey_title', 'BẢNG KHẢO SÁT' ) ); ?> - <?php echo esc_html( self::opt( 'survey_suggest_button_text', 'Nhận 3 gợi ý từ KTS. Trần Sơn' ) ); ?></p>
		<p>Số điện thoại: <strong><?php echo esc_html( $phone ); ?></strong></p>
		<p>Chiều ngang: <?php echo esc_html( $values['width'] ); ?></p>
		<p>Chiều sâu: <?php echo esc_html( $values['depth'] ); ?></p>
		<p>Phong cách: <?php echo esc_html( $values['style'] ); ?></p>
		<p>-------------</p>
		<p>Email gửi từ website: <?php echo esc_url( home_url() ); ?></p>
		<p>Trang gửi: <?php echo esc_html( $url ); ?></p>
		<p>Nguồn: <?php echo esc_html( self::detect_source( $referrer ) ); ?></p>
		<p>Quảng cáo: <?php echo esc_html( $ad ); ?></p>
		<p>Thiết bị: <?php echo esc_html( $user_agent ); ?></p>
		<?php
		return ob_get_clean();
	}

	/**
	 * Mail cho lượt gửi số từ nút UPLOAD FILE (có link file) hoặc CẨM NANG XÂY DỰNG ($file_url rỗng, $label = nhãn nút).
	 * Phần nguồn/thiết bị giống mail khảo sát.
	 */
	private static function build_upload_mail_body( $phone, $file_url, $url, $label = '' ) {
		if ( '' === $label ) {
			$label = (string) self::opt( 'survey_upload_text', 'UPLOAD FILE' );
		}
		$referrer = self::get_referrer( $url );

		$ad = '';
		if ( preg_match( '/(?:.*)utm_content=([^,&]+)(?:.*)/', $referrer, $matches ) ) {
			$ad = str_replace( '+', ' ', $matches[1] );
		}

		ob_start();
		?>
		<p style="font-weight:bold;"><?php echo esc_html( self::opt( 'survey_title', 'BẢNG KHẢO SÁT' ) ); ?> - <?php echo esc_html( $label ); ?></p>
		<p>Số điện thoại: <strong><?php echo esc_html( $phone ); ?></strong></p>
		<?php if ( '' !== $file_url ) : ?>
			<p>File: <a href="<?php echo esc_url( $file_url ); ?>"><?php echo esc_html( $file_url ); ?></a></p>
		<?php endif; ?>
		<p>-------------</p>
		<p>Email gửi từ website: <?php echo esc_url( home_url() ); ?></p>
		<p>Trang gửi: <?php echo esc_html( $url ); ?></p>
		<p>Nguồn: <?php echo esc_html( self::detect_source( $referrer ) ); ?></p>
		<p>Quảng cáo: <?php echo esc_html( $ad ); ?></p>
		<p>Thiết bị: <?php echo esc_html( get_user_agent() ); ?></p>
		<?php
		return ob_get_clean();
	}

	public static function instance() {
		if ( empty( self::$instance ) ) {
			self::$instance = new self;
		}
		return self::$instance;
	}
}

SurveyModal::instance();
