<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

/**
 * Shortcode "Form liên hệ" (apply): form Hợp tác / Ứng tuyển.
 *
 * Gửi qua REST POST /wp-json/theme-api/v1/apply/send (static/js/script.js).
 * - reCAPTCHA: \HomeViet\Common::recaptcha_verify(), action 'applySend'
 * - Email: tới admin_email, CC danh sách admin2_email (Theme Settings), giống form apply-position / đặt mua
 * - Sự kiện Meta: filter 'apply_submit' => \HomeViet\Ads::track_apply_submit() (inc/class-ads.php)
 *   tên sự kiện theo loại form: applicant => Employer_Lead, collaboration => Partner_Lead
 */
class FW_Shortcode_Apply extends FW_Shortcode
{
	/** Các loại form hợp lệ => nhãn hiển thị trong email */
	const TYPES = [
		'collaboration' => 'Hợp tác',
		'applicant'     => 'Ứng tuyển',
	];

	public function _init() {
		add_action( 'rest_api_init', [$this, 'rest_api_init'] );
	}

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/apply/send', [
			'methods'  => 'POST',
			'callback' => [$this, 'handle_apply_send'],
			'permission_callback' => '__return_true',
		]);
	}

	public function handle_apply_send( \WP_REST_Request $request ) {

		$name     = sanitize_text_field( (string) $request->get_param('apply-name') );
		$phone    = sanitize_phone_number( (string) $request->get_param('apply-phone') ); // 0xxxxxxxxx hoặc '' nếu sai
		$subject  = sanitize_text_field( (string) $request->get_param('apply-subject') );
		$province = sanitize_text_field( (string) $request->get_param('apply-province') ); // người dùng tự nhập
		$type     = sanitize_key( (string) $request->get_param('apply-type') );
		$token    = sanitize_text_field( (string) $request->get_param('token') );

		if ( ! isset( self::TYPES[ $type ] ) ) {
			$type = '';
		}

		$url = esc_url_raw( urldecode( base64_decode( (string) $request->get_param('url') ) ) );
		$ref = isset($_COOKIE['_ref']) ? sanitize_text_field( wp_unslash($_COOKIE['_ref']) ) : '';
		$referrer = urldecode( base64_decode($ref) ).','.$url;

		$response = [
			'code' => 0,
			'sent' => false,
			'msg'  => '',
			'data' => [
				'name'     => $name,
				'phone'    => $phone,
				'province' => $province,
				'type'     => $type,
				'url'      => $url,
				'ref'      => $ref,
			],
		];

		if ( ! \HomeViet\Common::recaptcha_verify( $token, 0.5, 'applySend' ) ) {
			$response['code'] = -1;
			$response['msg']  = 'Chưa xác minh! Xin thử lại.';
			return $response;
		}

		if ( '' === $type || '' === $name || '' === $phone ) {
			$response['code'] = -2;
			$response['msg']  = ( '' === $phone && '' !== (string) $request->get_param('apply-phone') )
				? 'Số điện thoại chưa hợp lệ! Xin kiểm tra lại.'
				: 'Thông tin chưa đủ.';
			return $response;
		}

		$type_label = self::TYPES[ $type ];
		if ( '' === $subject ) {
			$subject = $type_label;
		}

		$mail_to = get_bloginfo('admin_email');
		$mail_headers = ['Content-Type: text/html; charset=UTF-8'];

		foreach ( array_filter( \HomeViet\Common::get_admin2_email() ) as $cc ) {
			$mail_headers[] = 'Cc: '.$cc;
		}

		$mail_subject = '[ '.$phone.' ] '.$type_label.': '.$subject;

		ob_start();
		?>
		<p style='font-weight:bold;'><?=esc_html(mb_strtoupper($type_label))?></p>
		<p>Họ tên: <?=esc_html($name)?></p>
		<p>Số điện thoại: <a href="tel:<?=esc_attr($phone)?>"><?=esc_html($phone)?></a></p>
		<?php if ( '' !== $province ) { ?>
			<p>Địa điểm: <?=esc_html($province)?></p>
		<?php } ?>
		<p>Form: <?=esc_html($subject)?></p>
		<p>-------------</p>
		<p>Email gửi từ website: <?=esc_url(home_url())?></p>
		<p>Trang gửi: <?=esc_html($url)?></p>
		<p>Nguồn: <?=esc_html( self::detect_source( $referrer ) )?></p>
		<p>Quảng cáo: <?php
			if ( preg_match( '/utm_content=([^,&]+)/', $referrer, $matches ) ) {
				echo esc_html( str_replace( '+', ' ', $matches[1] ) );
			}
		?></p>
		<p>Thiết bị: <?=esc_html( get_user_agent() )?></p>
		<?php
		$body = ob_get_clean();

		if ( wp_mail( $mail_to, $mail_subject, $body, $mail_headers ) ) {
			$response['code'] = 1;
			$response['sent'] = true;
			$response['msg']  = 'Gửi thành công, xin cảm ơn!';
		} else {
			$response['code'] = -3;
			$response['msg']  = 'Chưa được gửi, xin thử lại, hoặc liên hệ bằng phương thức khác.';
		}

		// Tracking Meta CAPI (inc/class-ads.php), chỉ gửi khi code == 1
		return apply_filters( 'apply_submit', $response );
	}

	private static function detect_source( $referrer ) {
		if ( strpos($referrer, 'facebook') !== false || strpos($referrer, 'fbclid') !== false ) {
			return 'Facebook';
		} elseif ( strpos($referrer, 'google') !== false || strpos($referrer, 'gclid') !== false ) {
			return 'Google';
		} elseif ( strpos($referrer, 'youtube') !== false ) {
			return 'Youtube';
		} elseif ( strpos($referrer, 'zalo') !== false ) {
			return 'Zalo';
		} elseif ( strpos($referrer, 'tiktok') !== false ) {
			return 'Tiktok';
		}
		return '(Không xác định)';
	}

}
