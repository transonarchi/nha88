<?php if ( ! defined( 'FW' ) ) {
	die( 'Forbidden' );
}

class FW_Shortcode_Contact_Connect extends FW_Shortcode
{

	public function _init() {
		add_action( 'rest_api_init', [$this, 'rest_api_init'] );
	}

	public function rest_api_init() {
		register_rest_route('theme-api/v1', '/contact-connect/send', [
			'methods'  => 'POST',
			'callback' => [$this, 'handle_contact_connect_send'],
			'permission_callback' => '__return_true',
		]);
	}

	public function handle_contact_connect_send( \WP_REST_Request $request ) {

		$contact_name = ($request->has_param('contact-name'))?sanitize_text_field($request->get_param('contact-name')):'';
		$contact_phone = ($request->has_param('contact-phone'))?sanitize_text_field($request->get_param('contact-phone')):'';
		$connect_phone = ($request->has_param('connect-phone'))?sanitize_text_field($request->get_param('connect-phone')):'';
		$url = ($request->has_param('current-url'))?sanitize_url($request->get_param('current-url')):'';
		$token = ($request->has_param('token'))?$request->get_param('token'):'';
		$ref = isset($_COOKIE['_ref'])?urldecode(base64_decode($_COOKIE['_ref'])):'';
		$urls = ($ref!='') ? $ref.','.$url : $url;
		$response = [
			'sent' => false,
			'name' => $contact_name,
			'phone' => $contact_phone,
			'connect_phone' => $connect_phone,
			'token' => $token,
			'msg' => '',
			'data' => [
				'ref' => $ref,
				'url' => $url,
				'type' => 'contact'
			]
		];

		if( \HomeViet\Common::recaptcha_verify($token, 0.5, 'contactConnectSend') ) {
			if($contact_name!='' && $contact_phone!='' && $connect_phone!='') {

				$mail_to = get_bloginfo('admin_email');
				$mail_headers = array('Content-Type: text/html; charset=UTF-8');

				$admin2_email = \HomeViet\Common::get_admin2_email();

				if(!empty($admin2_email)) {
					foreach ($admin2_email as $key => $value) {
						$mail_headers[] = 'Cc: '.$value;
					}
				}

				ob_start();

				$subject = '[ '.$contact_phone.' ] khách hàng kết nối';

				?>
				<p>Tên khách hàng: <?=esc_html($contact_name)?></p>
				<p>Số điện thoại: <?=esc_html($contact_phone)?></p>
				<p>Người được kết nối: <?=esc_html($connect_phone)?></p>
				
				<p>-------------</p>
				<p>Email gửi từ website: <?=esc_url(home_url())?></p>
				<p>Nguồn: 
				<?php
				if(strpos($urls, 'facebook')!==false || strpos($urls, 'fbclid')!==false) {
					echo 'Facebook';
				} elseif (strpos($urls, 'google')!==false || strpos($urls, 'gclid')!==false) {
					echo 'Google';
				} elseif (strpos($urls, 'youtube')!==false) {
					echo 'Youtube';
				} elseif (strpos($urls, 'zalo')!==false) {
					echo 'Zalo';
				} elseif (strpos($urls, 'tiktok')!==false) {
					echo 'Tiktok';
				} else {
					echo '(Không xác định)';
				}
				?>
				</p>
				<p>Quảng cáo: 
				<?php
				if(preg_match("/(?:.*)utm_content=([^,&]+)(?:.*)/", $urls, $matches)) {
					echo esc_html(str_replace('+', ' ', $matches[1]));
				}
				?>
				</p>
				<p>Thiết bị: <?=esc_html(get_user_agent())?></p>
				<?php
				$body = ob_get_clean();

				//$send = false;
				$send = wp_mail( $mail_to, $subject, $body, $mail_headers );

				if($send) {
					$response['sent'] = true;
					$response['msg'] = 'Thông tin đã được gửi, trợ lý sẽ gọi lại trong thời gian sớm nhất. Xin cảm ơn!';
				} else {
					$response['msg'] = 'Chưa được gửi, xin thử lại, hoặc liên hệ bằng phương thức khác.';
				}
			} else {
				$response['msg'] = 'Thông tin chưa đủ.';
			}
		} else {
			$response['msg'] = 'Chưa được xác nhận.';
		}

		$response = apply_filters( 'contact_connect_submit', $response );
		
		wp_send_json($response);

		return $response;
	}

}