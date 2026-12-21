<?php
namespace HomeViet;

final class Ads {

	private static $instance = null;

	// Một phiên bản Graph API cho mọi lệnh gửi CAPI (trước đây chỗ v20.0, chỗ v23.0).
	const GRAPH_API_VERSION = 'v23.0';

	private function __construct() {

		//add_action( 'wp_footer', [__CLASS__, 'footer_event_scripts'], 100 );

		add_filter( 'contact_submit', [__CLASS__, 'track_contact_submit'] );
		add_filter( 'order_submit', [__CLASS__, 'track_order_submit'] );
		// Form đặt mua Sofa / Giường / Bàn ăn: filter order_{type}_submit (danh sách loại ở inc/class-products.php)
		foreach ( Products::names() as $product_type ) {
			add_filter( 'order_'.$product_type.'_submit', function( $response ) use ( $product_type ) {
				return self::track_order_product_type_submit( $response, $product_type );
			} );
		}
		//add_action( 'wp_footer', [__CLASS__, 'inject_order_product_listener'], 10 );

		add_action( 'wpcf7_submit', [__CLASS__, 'track_wpcf7_submit'], 10, 2 );
		//add_action( 'wp_footer', [__CLASS__, 'inject_mail_sent_listener'], 10, 2 );
		
		add_filter( 'apply_position', [__CLASS__, 'track_apply_position'] );
		// Shortcode Form liên hệ (apply): Hợp tác / Ứng tuyển (framework-customizations/extensions/shortcodes/shortcodes/apply)
		add_filter( 'apply_submit', [__CLASS__, 'track_apply_submit'] );

		add_action( 'purchase', [__CLASS__, 'track_purchase'] );
		add_action( 'send_contact', [__CLASS__, 'track_contact'] );

		// Bảng khảo sát: sau khi Survey_Store đã lưu dòng (inc/class-survey-store.php) => xếp hàng sự kiện Meta
		add_action( 'homeviet_survey_saved', [__CLASS__, 'track_survey_submit'], 10, 2 );
		add_action( 'hv_survey_meta_event', [__CLASS__, 'process_survey_meta_event'] ); // job Action Scheduler

		add_action( 'rest_api_init', [__CLASS__, 'rest_api_init'] );
	}

	public static function rest_api_init() {

		register_rest_route('theme-api/v1', '/fb/event', [
			'methods'  => 'POST',
			'callback' => [__CLASS__, 'handle_track_event'],
			'permission_callback' => '__return_true',
		]);
	}

	/**
	 * Các sự kiện được phép gửi qua endpoint công khai /fb/event.
	 * Thêm sự kiện mới bằng filter, ví dụ trong theme/plugin khác:
	 * add_filter('homeviet_fb_allowed_events', function($e){ $e[] = 'TenSuKien'; return $e; });
	 */
	private static function allowed_track_events() {
		return (array) apply_filters( 'homeviet_fb_allowed_events', [
			'KhachOK',
			'PhongCach',
			'BamChuaGui',
			'Thoat',
			'DangTimHieu',
			'Vao5Trang',
			'Cuon90_NhanNutFixed',
			'Scrolled90_Timer120s',						 
			'Scrolled90',
			'Sale',						 
		]);
	}

	/**
	 * REST POST /wp-json/theme-api/v1/fb/event (công khai).
	 *
	 * Thay đổi so với bản cũ:
	 * - BỎ 'value' => rand(100000,300000) và 'currency': giá trị ngẫu nhiên làm Meta học sai
	 *   (nhất là khi tối ưu theo giá trị/ROAS) và làm sai báo cáo.
	 * - Chỉ nhận event_name trong danh sách cho phép (trước đây ai cũng bơm được tên tuỳ ý vào pixel).
	 * - Giới hạn tần suất theo IP: tối đa 10 sự kiện / 10 phút.
	 * - event_time lấy theo giờ server (không tin giờ client gửi lên).
	 * - Nhận event_id để Meta khử trùng với sự kiện Pixel phía trình duyệt.
	 * - event_source_url phải cùng tên miền với website.
	 * - Gửi sang Meta dạng non-blocking: không giữ request của khách tới 15 giây.
	 */
	public static function handle_track_event( \WP_REST_Request $request ) {

		$params = $request->get_json_params();

		if (empty($params) || !is_array($params)) {
			return new \WP_REST_Response(array('message' => 'No data received'), 400);
		}

		$event_name = sanitize_text_field($params['event_name'] ?? '');

		if (!in_array($event_name, self::allowed_track_events(), true)) {
			return new \WP_REST_Response(array('message' => 'Event not allowed'), 400);
		}

		$client_ip  = get_user_ip_address();
		$user_agent = get_user_agent();

		// Giới hạn tần suất theo IP (transient trượt: mỗi lần gọi gia hạn thêm 10 phút)
		$rate_key = 'hv_fbev_' . md5( (string) $client_ip );
		$count = (int) get_transient($rate_key);
		if ($count >= 10) {
			return new \WP_REST_Response(array('message' => 'Too many requests'), 429);
		}
		set_transient($rate_key, $count + 1, 10 * MINUTE_IN_SECONDS);

		// URL nguồn: chấp nhận event_source_url hoặc url (script cũ gửi 'url'), bắt buộc cùng tên miền
		$event_source_url = esc_url_raw($params['event_source_url'] ?? ($params['url'] ?? ''));
		$site_host = preg_replace('/^www\./', '', (string) wp_parse_url(home_url(), PHP_URL_HOST));
		$url_host  = preg_replace('/^www\./', '', (string) wp_parse_url($event_source_url, PHP_URL_HOST));
		if ($event_source_url === '' || $url_host !== $site_host) {
			$event_source_url = home_url('/');
		}

		$event_id = substr(sanitize_text_field($params['event_id'] ?? ''), 0, 100);
		$fbc      = sanitize_text_field($params['fbc'] ?? '');
		$fbp      = sanitize_text_field($params['fbp'] ?? '');

		$event = [
			'event_name' => $event_name,
			'event_time' => time(),
			'action_source' => 'website',
			'event_source_url' => $event_source_url,
			'user_data' => [
				'client_ip_address' => $client_ip,
				'client_user_agent' => $user_agent,
				'fbc' => !empty($fbc) ? $fbc : null,
				'fbp' => !empty($fbp) ? $fbp : null,
			],
			'custom_data' => [
				'button_clicked' => 'true',
			]
		];

		if ($event_id !== '') {
			$event['event_id'] = $event_id;
		}

		self::meta_send_event(['data' => [$event]], false);

		return new \WP_REST_Response(null, 204);
	}

	/**
	 * Gửi payload lên Meta Conversions API.
	 *
	 * @param array $payload  ['data' => [ ...event ]]
	 * @param bool  $blocking false = gửi rồi trả về ngay, không chờ Meta phản hồi
	 *                        (dùng cho endpoint công khai để không giữ request của khách).
	 * @return array|\WP_Error
	 */
	public static function meta_send_event($payload, $blocking = true) {
		$fb_pixel = fw_get_db_settings_option('fb_pixel');
		$fb_pixel_at = fw_get_db_settings_option('fb_pixel_at');
		$fb_test_event_code = fw_get_db_settings_option('fb_test_event_code');

		// Thiếu pixel ID hoặc access token thì không gọi Meta (tránh request lỗi vô ích)
		if (empty($fb_pixel) || empty($fb_pixel_at)) {
			return new \WP_Error('fb_not_configured', 'Chưa cấu hình Facebook Pixel / Access Token');
		}

		if($fb_test_event_code) {
			$payload['test_event_code'] = $fb_test_event_code;
		}

		// Bắn dữ liệu qua Facebook Graph API bằng wp_remote_post
		$api_url = 'https://graph.facebook.com/' . self::GRAPH_API_VERSION . "/{$fb_pixel}/events?access_token={$fb_pixel_at}";

		$response = wp_remote_post( $api_url, [
			'method'      => 'POST',
			'timeout'     => $blocking ? 15 : 3,
			'blocking'    => (bool) $blocking,
			'headers'     => [
				'Content-Type' => 'application/json; charset=utf-8'
			],
			'body'        => wp_json_encode( $payload )
		]);

		return $response;
	}

	public static function cleanup_fb_event_logs() {
		global $wpdb;
		$table = $wpdb->prefix . "fb_event_logs";

		// Ví dụ: Xóa log cũ hơn 30 ngày
		$days_to_keep = 7;
		
		$wpdb->query("DELETE FROM $table WHERE created_at < (NOW() - INTERVAL ".$days_to_keep." DAY)");

	}

	public static function footer_event_scripts() {
		?>
		<script type="text/javascript">
		document.addEventListener("DOMContentLoaded", function() {
			jQuery(function($){
				//if(theme.is_user_logged_in=='0') {
			
					$(document).on('click', 'body.page-template-customer-page #footer-buttons-fixed a.link-button', function(e){
						let targetUrl = $(this).attr('href');
						if(targetUrl.match(/^https?:\/\/(www\.)?transonarchi\.com\/?(\?.*)?(#.*)?$/)) {
							e.preventDefault();

							let isRedirected = false;
							let $body = $('body');
							const fbp = getCookie('_fbp'); 
							const fbc = getCookie('_fbc'); // Chỉ có khi người dùng click từ Ads sang
							let eventName = 'KhachOK';
							const eventID = Math.random().toString(36).substr(2,9) + Date.now();

							// Hàm thực hiện chuyển hướng
							function redirectUser() {
								if (!isRedirected && targetUrl && targetUrl !== '#') {
									isRedirected = true;
									// Bật link gốc của nút
									window.location.href = targetUrl; 
								}
							}

							// if($body.hasClass('page-template-customer-page')) {
							// 	eventName = 'KhachOK';
							// }

							fetch("<?php echo site_url('/wp-json/theme-api/v1/fb/event'); ?>", {
								method: "POST",
								headers: { "Content-Type": "application/json" },
								body: JSON.stringify({
									event_name: eventName,
									event_id: eventID,
									fbc: fbc,
									fbp: fbp,
									url: window.location.href
								})
							})
							.then(response => response.json())
							.then(data => {
								//console.log('Đã gửi CAPI, tiến hành chuyển hướng...');
								redirectUser(); // Gửi thành công -> Chuyển hướng
							})
							.catch(error => {
								//console.error('Lỗi khi gửi API, vẫn tiếp tục chuyển hướng...');
								redirectUser(); // Gửi lỗi -> Vẫn phải chuyển hướng để không giữ chân khách
							});

							// 3. CHỐT CHẶN AN TOÀN (FALLBACK TIMEOUT)
							// Đề phòng trường hợp mạng khách hàng quá lag hoặc server phản hồi chậm,
							// chúng ta ép trình duyệt chuyển hướng sau 500 mili-giây để người dùng không thấy web bị đơ.
							setTimeout(function() {
								redirectUser();
							}, 500);

							return false;
						}

						return true;
					});
		
				//}
			});
		});
		</script>
		<?php
	}

	public static function track_apply_position($response) {

		$event_data = [
			// Lấy cookie _fbc và _fbp
			'phone' => $response['data']['phone'],
			'fbc' => isset($_COOKIE['_fbc']) ? sanitize_text_field($_COOKIE['_fbc']) : '',
			'fbp' => isset($_COOKIE['_fbp']) ? sanitize_text_field($_COOKIE['_fbp']) : '',
			'user_agent' => get_user_agent(),
			'ip_address' => get_user_ip_address(),
			'url' => home_url()
		];

		self::fb_send_event('Ứng tuyển', $event_data);

		return $response;
	}

	/**
	 * Tên sự kiện Meta theo loại form của shortcode apply.
	 * Đổi tên: add_filter('homeviet_apply_fb_event', fn( $name, $type ) => ..., 10, 2);
	 */
	public static function apply_event_name( $type ) {
		switch ( $type ) {
			case 'applicant':
				$name = 'Employer_Lead';
				break;
			case 'collaboration':
				$name = 'Partner_Lead';
				break;
			default:
				$name = 'Lead';
		}
		return (string) apply_filters( 'homeviet_apply_fb_event', $name, $type );
	}

	/**
	 * Gửi form shortcode apply thành công (filter apply_submit) => gửi sự kiện Meta CAPI.
	 */
	public static function track_apply_submit( $response ) {
		if ( 1 !== (int) ( $response['code'] ?? 0 ) ) {
			return $response;
		}

		$event_name = self::apply_event_name( $response['data']['type'] ?? '' );
		if ( '' === $event_name ) {
			return $response;
		}

		$event_data = [
			'phone'      => $response['data']['phone'],
			'fbc'        => isset($_COOKIE['_fbc']) ? sanitize_text_field( wp_unslash($_COOKIE['_fbc']) ) : '',
			'fbp'        => isset($_COOKIE['_fbp']) ? sanitize_text_field( wp_unslash($_COOKIE['_fbp']) ) : '',
			'user_agent' => get_user_agent(),
			'ip_address' => get_user_ip_address(),
			'url'        => ! empty( $response['data']['url'] ) ? $response['data']['url'] : home_url('/'),
		];

		self::fb_send_event( $event_name, $event_data );

		return $response;
	}

	public static function track_contact($data) {
		$events = get_post_meta($data['id'], '_events', true);

		// Đơn cũ/thiếu _events: vẫn duyệt đơn nhưng không gửi sự kiện rỗng lên Meta
		if (is_array($events) && !empty($events['event_data']['fb'])) {
			self::fb_send_event('XacNhanSo', $events['event_data']['fb']);
		}
		
		$datetime = get_the_date( 'Y-m-d H:i:s', $data['id'] );

		wp_update_post([
            'ID' => $data['id'],
            'post_status' => 'publish',
            'edit_date' => $datetime
        ]);

        update_post_meta( $data['id'], '_purchase', 1 );
	}

	/**
	 * Bảng khảo sát đã lưu thành công (Survey_Store) => xếp hàng gửi sự kiện Meta.
	 * Móc vào: do_action('homeviet_survey_saved', $row_id, $lead).
	 *
	 * Tên sự kiện mặc định:
	 *   - 'GuiSo'        : gửi số từ form khảo sát (nút NHẬN TƯ VẤN), cùng sự kiện với form liên hệ.
	 *   - 'Upfile_GuiSo' : gửi số sau khi UPLOAD FILE ($lead['file_url'] có giá trị).
	 * Đổi tên hoặc tắt (tham số thứ 2 là $lead, kiểm tra $lead['file_url'] để phân biệt):
	 *   add_filter('homeviet_survey_fb_event', fn( $name, $lead ) => empty( $lead['file_url'] ) ? 'Survey' : $name, 10, 2);
	 *   add_filter('homeviet_survey_fb_event', '__return_empty_string');
	 *
	 * Chống trùng: cùng SĐT đã có sự kiện CÙNG LOẠI (queued/sent) trong N ngày thì không gửi lại.
	 * N mặc định 7, đổi bằng filter homeviet_survey_dedup_days.
	 */
	public static function track_survey_submit( $row_id, $lead ) {
		$is_upload  = ! empty( $lead['file_url'] );
		$event_name = (string) apply_filters( 'homeviet_survey_fb_event', $is_upload ? 'Upfile_GuiSo' : 'GuiSo', $lead );
		$phone      = isset( $lead['phone'] ) ? (string) $lead['phone'] : '';
		if ( '' === $event_name || '' === $phone ) {
			return;
		}

		$row_id = (int) $row_id;

		if ( Survey_Store::meta_sent_recently( self::hash_phone( $phone ), $row_id, $is_upload ) ) {
			Survey_Store::set_meta_status( $row_id, Survey_Store::META_DUPLICATE );
			return;
		}

		// Cookie chỉ đọc được trong request của khách, nên lấy ngay tại đây rồi mới đưa vào job.
		$data = [
			'row_id'     => $row_id,
			'event_name' => $event_name,
			'event_time' => time(),
			'phone'      => $phone,
			'fbc'        => isset( $_COOKIE['_fbc'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_fbc'] ) ) : '',
			'fbp'        => isset( $_COOKIE['_fbp'] ) ? sanitize_text_field( wp_unslash( $_COOKIE['_fbp'] ) ) : '',
			'user_agent' => get_user_agent(),
			'ip_address' => get_user_ip_address(),
			'url'        => isset( $lead['url'] ) ? (string) $lead['url'] : '',
		];

		if ( function_exists( 'as_enqueue_async_action' ) ) {
			as_enqueue_async_action( 'hv_survey_meta_event', [ $data ], 'survey' );
			Survey_Store::set_meta_status( $row_id, Survey_Store::META_QUEUED );
		} else {
			// Không có Action Scheduler: gửi trực tiếp, khách sẽ chờ tối đa ~15 giây nếu Meta chậm.
			self::process_survey_meta_event( $data );
		}
	}

	/**
	 * Job Action Scheduler 'hv_survey_meta_event': gửi sự kiện và ghi kết quả vào dòng khảo sát.
	 * blocking = true vì job chạy nền (không ảnh hưởng khách) và cần biết Meta trả 200 hay không.
	 */
	public static function process_survey_meta_event( $data ) {
		$row_id = isset( $data['row_id'] ) ? (int) $data['row_id'] : 0;
		$ok     = self::fb_send_event( $data['event_name'], $data, true );

		Survey_Store::set_meta_status( $row_id, $ok ? Survey_Store::META_SENT : Survey_Store::META_FAILED );
	}

	public static function track_purchase($data) {
		$events = get_post_meta($data['id'], '_events', true);

		// Đơn cũ/thiếu _events: vẫn duyệt đơn nhưng không gửi sự kiện rỗng lên Meta/TikTok
		if (is_array($events) && !empty($events['event_data']['fb'])) {
			self::fb_send_event('Purchase', $events['event_data']['fb']);
		}

		if(is_array($events) && class_exists('TiktokForBusiness')) {
			include_once THEME_DIR.'/inc/tiktok-for-business/class-tiktok-purchase.php';
			
			\HomeViet\Tiktok_Purchase::track($events);

		}

		
		$datetime = get_the_date( 'Y-m-d H:i:s', $data['id'] );

		wp_update_post([
            'ID' => $data['id'],
            'post_status' => 'publish',
            'edit_date' => $datetime
        ]);

        update_post_meta( $data['id'], '_purchase', 1 );
	}

	public static function inject_mail_sent_listener() {
		ob_start();
	    ?>
	    <!-- Meta Pixel Event Code -->
	    <script type='text/javascript'>
	        document.addEventListener( 'wpcf7mailsent', function( event ) {
	        if( "fb_pxl_code" in event.detail.apiResponse){
	            eval(event.detail.apiResponse.fb_pxl_code);
	        }
	        }, false );
	    </script>
	    <!-- End Meta Pixel Event Code -->
        <?php
        $listener_code = ob_get_clean();
        echo $listener_code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	public static function track_wpcf7_submit( $form, $result ) {
		//debug_log($result);
		$submit_failed    = ('mail_sent' !== $result['status']);
		if ( $submit_failed ) {
			return;
		}

		$submission = \WPCF7_Submission::get_instance();
		
		$form_tags = $form->scan_form_tags();
        $form_data      = self::wpcf7_read_form_data( $form_tags );

		$events = [
			'order_data' => [
				'name' => $form_data['name'],
				'phone' => $form_data['phone'],
				'email' => $form_data['email'],
				'url' => $submission->get_meta('url'),
				'referrer' => base64_decode(isset($_COOKIE['_ref'])?$_COOKIE['_ref']:''),
				'user_agent' => get_user_agent(),
				'ip_address' => get_user_ip_address(),
				'image' => '',
				'product' => $form->name(),
				'type' => 'wpcf7',
				'id' => $form->id(),
			],
			'event_data' => [
				'fb' => [
					// Lấy cookie _fbc và _fbp
					'phone' => $form_data['phone'],
					'fbc' => isset($_COOKIE['_fbc']) ? sanitize_text_field($_COOKIE['_fbc']) : '',
					'fbp' => isset($_COOKIE['_fbp']) ? sanitize_text_field($_COOKIE['_fbp']) : '',
					'user_agent' => get_user_agent(),
					'ip_address' => get_user_ip_address(),
					'url' => $submission->get_meta('url'),
				],
				'tt' => []
			]
		];

		self::fb_send_event('AddToCart', $events['event_data']['fb']);

		if(class_exists('TiktokForBusiness')) {
			include_once THEME_DIR.'/inc/tiktok-for-business/class-tiktok-wpcf7.php';

			$tt_track = \HomeViet\Tiktok_Wpcf7::track($events['order_data']);

			$events['event_data']['tt'] = $tt_track['event_data'];
		}

		if(function_exists('as_enqueue_async_action')) {
			as_enqueue_async_action('add_product_order', [$events], 'order');
		}

	}

	private static function wpcf7_read_form_data( $form_tags ) {
        if ( empty( $form_tags ) ) {
            return array();
        }

        $name      = self::wpcf7_get_name( $form_tags );

        return array(
            'name'      => self::wpcf7_get_name( $form_tags ),
            'email'      => self::wpcf7_get_email( $form_tags ),
            'phone'      => self::wpcf7_get_phone( $form_tags ),
        );
    }

    private static function wpcf7_get_phone( $form_tags ) {
        if ( empty( $form_tags ) ) {
            return null;
        }

        foreach ( $form_tags as $tag ) {
            if ( 'tel' === $tag->basetype ) {
                return isset( $_POST[ $tag->name ] ) ? // phpcs:ignore WordPress.Security.NonceVerification.Missing
                phone_0284(sanitize_phone_number(
                    wp_unslash( $_POST[ $tag->name ] )) // phpcs:ignore WordPress.Security.NonceVerification.Missing
                ) : null;
            }
        }

        return null;
    }

    private static function wpcf7_get_email( $form_tags ) {
        if ( empty( $form_tags ) ) {
            return null;
        }

        foreach ( $form_tags as $tag ) {
            if ( 'email' === $tag->basetype && isset( $_POST[ $tag->name ] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
                return sanitize_text_field( wp_unslash( $_POST[ $tag->name ] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
            }
        }

        return null;
    }

	private static function wpcf7_get_name( $form_tags ) {
        if ( empty( $form_tags ) ) {
            return null;
        }

        foreach ( $form_tags as $tag ) {
            if ( 'text' === $tag->basetype
            && strpos( strtolower( $tag->name ), 'your_name' ) !== false ) {
                return sanitize_text_field(
                        wp_unslash( $_POST[ $tag->name ] ?? null ) // phpcs:ignore WordPress.Security.NonceVerification.Missing
                );
            }
        }

        return null;
    }

    public static function inject_order_product_listener() {
        ob_start();
	    ?>
	    <!-- Meta Pixel Event Code -->
	    <script type='text/javascript'>
	        document.addEventListener( 'orderProduct', function( event ) {
		        if( "fb_pxl_code" in event.detail){
	                if(event.detail.fb_pxl_code!='') {
		               eval(event.detail.fb_pxl_code);
	                }
		        }
	        }, false );
	    </script>
	    <!-- End Meta Pixel Event Code -->
        <?php
        $listener_code = ob_get_clean();
        echo $listener_code; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
    }

    public static function track_contact_submit( $response ) {
		//debug_log($response);

		if(!$response['sent']) return $response;

		$events = [
			'order_data' => [
				'name' => $response['name'],
				'phone' => $response['phone'],
				'url' => $response['data']['url'],
				'referrer' => $response['data']['ref'],
				'user_agent' => get_user_agent(),
				'ip_address' => get_user_ip_address(),
				'type' => $response['data']['type'],
				'image' => '',
				'id' => '',
			],
			'event_data' => [
				'fb' => [
					'phone' => $response['phone'],
					'fbc' => isset($_COOKIE['_fbc']) ? sanitize_text_field($_COOKIE['_fbc']) : '',
					'fbp' => isset($_COOKIE['_fbp']) ? sanitize_text_field($_COOKIE['_fbp']) : '',
					'user_agent' => get_user_agent(),
					'ip_address' => get_user_ip_address(),
					'url' => $response['data']['url'],
				],
				'tt' => []
			]
		];

		self::fb_send_event('GuiSo', $events['event_data']['fb']);

		if(function_exists('as_enqueue_async_action')) {
			as_enqueue_async_action('add_product_order', [$events], 'order');
		}

		return $response;
	}

	/**
	 * Tracking khi gửi form đặt mua Sofa / Giường / Bàn ăn thành công (filter order_{type}_submit ở inc/class-ajax.php).
	 * Trước đây là 3 hàm track_order_furniture_submit(), track_order_giuong_submit(), track_order_banan_submit()
	 * chép y hệt, chỉ khác tên custom event Meta CAPI (giờ lấy từ Products::TYPES[type]['fb_event']).
	 *
	 * @param array  $response      kết quả của Ajax::order_product_type()
	 * @param string $product_type  furniture | giuong | banan
	 */
	public static function track_order_product_type_submit( $response, $product_type ) {
		if($response['code']!=1) return $response;

		$events = [
			'order_data' => [
				// Form chọn mẫu không còn họ tên; tiêu đề đơn sẽ lấy SĐT (xem Background_Process::add_product_order)
				'name' => $response['data']['name'] ?? '',
				'phone' => $response['data']['phone'],
				'url' => $response['data']['url'],
				'referrer' => base64_decode($response['data']['ref']),
				'user_agent' => get_user_agent(),
				'ip_address' => get_user_ip_address(),
				'image' => $response['data']['image'],
				'type' => $response['data']['type'],
				'id' => $response['data']['id'],
			],
			'event_data' => [
				'fb' => [
					// Lấy cookie _fbc và _fbp
					'phone' => $response['data']['phone'],
					'fbc' => isset($_COOKIE['_fbc']) ? sanitize_text_field($_COOKIE['_fbc']) : '',
					'fbp' => isset($_COOKIE['_fbp']) ? sanitize_text_field($_COOKIE['_fbp']) : '',
					'user_agent' => get_user_agent(),
					'ip_address' => get_user_ip_address(),
					'url' => $response['data']['url'],
				],
				'tt' => []
			]
		];

		$fb_event = Products::get( $product_type, 'fb_event' );
		if ( $fb_event ) {
			self::fb_send_event( $fb_event, $events['event_data']['fb'] );
		}

		if(class_exists('TiktokForBusiness')) {
			include_once THEME_DIR.'/inc/tiktok-for-business/class-tiktok-order.php';

			$tt_track = \HomeViet\Tiktok_Order::track($events['order_data']);

			$events['event_data']['tt'] = $tt_track['event_data'];
		}

		// if(function_exists('as_enqueue_async_action')) {
		// 	as_enqueue_async_action('add_product_order', [$events], 'order');
		// }

		return $response;
	}

	public static function track_order_submit( $response ) {
		//debug_log($response);

		if($response['code']!=1) return $response;

		$events = [
			'order_data' => [
				// Form chọn mẫu không còn họ tên; tiêu đề đơn sẽ lấy SĐT (xem Background_Process::add_product_order)
				'name' => $response['data']['name'] ?? '',
				'phone' => $response['data']['phone'],
				'url' => $response['data']['url'],
				'referrer' => base64_decode($response['data']['ref']),
				'user_agent' => get_user_agent(),
				'ip_address' => get_user_ip_address(),
				'image' => $response['data']['image'],
				'type' => $response['data']['type'],
				'id' => $response['data']['id'],
			],
			'event_data' => [
				'fb' => [
					// Lấy cookie _fbc và _fbp
					'phone' => $response['data']['phone'],
					'fbc' => isset($_COOKIE['_fbc']) ? sanitize_text_field($_COOKIE['_fbc']) : '',
					'fbp' => isset($_COOKIE['_fbp']) ? sanitize_text_field($_COOKIE['_fbp']) : '',
					'user_agent' => get_user_agent(),
					'ip_address' => get_user_ip_address(),
					'url' => $response['data']['url'],
				],
				'tt' => []
			]
		];

		self::fb_send_event('AddToCart', $events['event_data']['fb']);

		if(class_exists('TiktokForBusiness')) {
			include_once THEME_DIR.'/inc/tiktok-for-business/class-tiktok-order.php';

			$tt_track = \HomeViet\Tiktok_Order::track($events['order_data']);

			$events['event_data']['tt'] = $tt_track['event_data'];
		}

		if(function_exists('as_enqueue_async_action')) {
			as_enqueue_async_action('add_product_order', [$events], 'order');
		}

		return $response;
	}

	public static function init_ttclid() {
		if (isset($_GET['ttclid']) && !empty($_GET['ttclid'])) {
			setcookie('ttclid', sanitize_text_field($_GET['ttclid']), time() + 30 * DAY_IN_SECONDS, '/');
			$_COOKIE['ttclid'] = sanitize_text_field($_GET['ttclid']);
		}
	}

	/**
	 * Gửi 1 sự kiện lên Meta Conversions API.
	 * @param bool $blocking false (mặc định) = không chờ Meta, không giữ request của khách.
	 *                       true = chờ và trả về true chỉ khi Meta trả HTTP 200.
	 */
	public static function fb_send_event($event_name, $event_data = [], $blocking = false) {
		$fb_pixel = fw_get_db_settings_option('fb_pixel');
		$fb_pixel_at = fw_get_db_settings_option('fb_pixel_at');
		$test_event_code = fw_get_db_settings_option('fb_test_event_code');

		// Thiếu pixel ID / access token thì không gọi Meta (giống meta_send_event)
		if (empty($fb_pixel) || empty($fb_pixel_at)) {
			return false;
		}

		$event_data = is_array($event_data) ? $event_data : [];

		// SĐT chuẩn hoá (84xxxxxxxxx) rồi mới SHA-256: Meta yêu cầu định dạng này để khớp người dùng.
		$hashed_phone = self::hash_phone( $event_data['phone'] ?? '' );

		$event = [
			'event_name'       => $event_name,
			'event_time'       => isset( $event_data['event_time'] ) ? (int) $event_data['event_time'] : time(),
			'action_source'    => 'website',
			'event_source_url' => $event_data['url'] ?? '',
			'user_data' => [
				'ph' => '' !== $hashed_phone ? [ $hashed_phone ] : [],
				'client_user_agent' => $event_data['user_agent'] ?? '',
				'client_ip_address' => $event_data['ip_address'] ?? '',
				'fbc' => $event_data['fbc'] ?? '',
				'fbp' => $event_data['fbp'] ?? '',
			],
		];

		if ($event_name === 'Purchase') {
			// Meta bắt buộc currency + value cho sự kiện Purchase.
			// Trước đây dùng rand(100000,200000): số ngẫu nhiên làm Meta học sai khi tối ưu theo giá trị
			// và làm báo cáo doanh thu/ROAS vô nghĩa. Đơn hàng hiện không lưu giá trị thật nên dùng
			// giá trị CỐ ĐỊNH (mặc định 150.000đ = điểm giữa khoảng cũ, để số liệu không gãy khúc).
			// - Nếu $event_data có 'value' > 0 thì dùng giá trị thật đó.
			// - Đổi mặc định: add_filter('homeviet_fb_purchase_value', fn() => 500000);
			$value = (isset($event_data['value']) && is_numeric($event_data['value']) && $event_data['value'] > 0)
				? (float) $event_data['value']
				: (float) apply_filters('homeviet_fb_purchase_value', 150000);

			$event['custom_data'] = [
				'currency' => 'VND',
				'value'    => $value,
			];
		}

		$payload = [ 'data' => [$event] ];

		if (!empty($test_event_code)) {
			$payload['test_event_code'] = $test_event_code;
		}

		$res = wp_remote_post(
			'https://graph.facebook.com/'.self::GRAPH_API_VERSION.'/'.$fb_pixel.'/events?access_token='.$fb_pixel_at,
			[
				'method'  => 'POST',
				'body'    => wp_json_encode($payload),
				'headers' => ['Content-Type' => 'application/json'],
				'timeout'  => $blocking ? 15 : 3,
				'blocking' => (bool) $blocking,
			]
		);

		//debug_log($res);

		if ( $blocking ) {
			return ! is_wp_error( $res ) && 200 === (int) wp_remote_retrieve_response_code( $res );
		}

		return ! is_wp_error( $res );
	}

	/**
	 * Chuẩn hoá SĐT về dạng quốc tế chỉ gồm chữ số: 0912 345 678 => 84912345678.
	 * Meta yêu cầu SĐT trước khi SHA-256 có mã quốc gia, không có số 0 đầu, không có ký tự khác.
	 */
	public static function normalize_phone( $phone ) {
		$digits = preg_replace( '/\D+/', '', (string) $phone );
		if ( 0 === strpos( $digits, '0' ) ) {
			$digits = '84' . substr( $digits, 1 );
		}
		return $digits;
	}

	/** SHA-256 của SĐT đã chuẩn hoá; chuỗi rỗng nếu không có chữ số nào. */
	public static function hash_phone( $phone ) {
		$normalized = self::normalize_phone( $phone );
		return '' === $normalized ? '' : hash( 'sha256', $normalized );
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Ads::instance();
