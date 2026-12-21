<?php
namespace HomeViet;

class Ajax {

	private static $instance = null;

	private function __construct() {

		add_action('wp_ajax_order_product', [$this, 'order_product']);
		add_action('wp_ajax_nopriv_order_product', [$this, 'order_product']);

		add_action('wp_ajax_get_seo_post', [$this, 'ajax_get_seo_post']);
		add_action('wp_ajax_nopriv_get_seo_post', [$this, 'ajax_get_seo_post']);

		// Form đặt mua Sofa / Giường / Bàn ăn: action order_{type} (danh sách loại ở inc/class-products.php)
		foreach (Products::names() as $product_type) {
			$callback = function() use ($product_type) {
				$this->order_product_type($product_type);
			};
			add_action('wp_ajax_order_'.$product_type, $callback);
			add_action('wp_ajax_nopriv_order_'.$product_type, $callback);
		}

	}

	/**
	 * Ajax gửi form đặt mua Sofa / Giường / Bàn ăn (modal #order-{type} ở inc/class-footer.php).
	 * Trước đây là 3 hàm order_furniture(), order_giuong(), order_banan() chép y hệt, chỉ khác tên loại.
	 *
	 * Option đọc: {type}_loop_order_button_text, {type}_loop_order_premium_button_text, {type}_quote_button_text (Theme Settings)
	 *             {type}_order_popup_title, {type}_order_premium_popup_title, {type}_quote_popup_title (wp_options)
	 * Filter:     order_{type}_submit (tracking Meta CAPI / TikTok ở inc/class-ads.php)
	 *
	 * @param string $product_type  furniture | giuong | banan
	 */
	public function order_product_type($product_type) {
		if(!Products::exists($product_type)) {
			wp_send_json(['code' => -2, 'msg' => 'Thông tin đã nhập không hợp lệ! Xin thử lại.', 'data' => [], 'fb_pxl_code' => '']);
		}

		$attachment = isset($_REQUEST['attachment']) ? absint($_REQUEST['attachment']) : 0;
		$code = isset($_REQUEST['code']) ? sanitize_text_field($_REQUEST['code']) : '';
		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;
		// Form nội thất chỉ còn SĐT (đã bỏ họ tên)
		$phone = isset($_REQUEST['phone']) ? sanitize_text_field(wp_unslash($_REQUEST['phone'])) : '';
		$type = isset($_REQUEST['ctype']) ? sanitize_key($_REQUEST['ctype']) : 'normal';
		if(!in_array($type, ['normal', 'premium', 'quote'], true)) {
			$type = 'normal';
		}
		$url = isset($_REQUEST['url']) ? esc_url_raw(base64_decode(wp_unslash($_REQUEST['url']))) : '';
		$ref = isset($_COOKIE['_ref']) ? sanitize_text_field(wp_unslash($_COOKIE['_ref'])) : '';
		$referrer = urldecode(base64_decode($ref).','.$url);
		$token = isset($_REQUEST['token']) ? sanitize_text_field(wp_unslash($_REQUEST['token'])) : '';

		$response = [
			'code' => 0,
			'msg' => '',
			'data' => [
				'code' => $code,
				'id' => $id,
				'name' => '', // giữ key để hook order_{type}_submit (nếu có) không lỗi undefined index
				'phone' => $phone,
				'ref' => $ref,
				'url' => $url,
				'type' => $type
			],
			'fb_pxl_code' => ''
		];

		if( \HomeViet\Common::recaptcha_verify($token, 0.5, 'orderFurniture') ) {

			if($attachment && $id && ''!=$code && ''!=$phone) {

				$attachment_img = wp_get_attachment_url( $attachment );

				$mail_to = get_bloginfo('admin_email');
				$mail_headers = array('Content-Type: text/html; charset=UTF-8');

				$admin2_email = \HomeViet\Common::get_admin2_email();

				if(!empty($admin2_email)) {
					foreach ($admin2_email as $key => $value) {
						$mail_headers[] = 'Cc: '.$value;
					}
				}

				ob_start();

				// Subject: "[ SĐT ] Yêu cầu tư vấn nội thất: <nhãn nút>" — không còn họ tên nên SĐT là định danh chính
				switch ($type) {
					case 'premium':
						$type_label = fw_get_db_settings_option($product_type.'_loop_order_premium_button_text');
						$popup_title = get_option($product_type.'_order_premium_popup_title', '');
						break;
					case 'quote':
						// Nút báo giá ở trang chi tiết dùng option {type}_quote_button_text,
						// popup dùng option {type}_quote_popup_title (class-footer.php)
						$type_label = fw_get_db_settings_option($product_type.'_quote_button_text');
						$popup_title = get_option($product_type.'_quote_popup_title', '');
						break;
					default:
						$type_label = fw_get_db_settings_option($product_type.'_loop_order_button_text');
						$popup_title = get_option($product_type.'_order_popup_title', '');
						break;
				}
				$type_label = ('' != trim((string) $type_label)) ? wp_strip_all_tags($type_label) : 'Đặt mua';
				$subject = '[ '.$phone.' ] Yêu cầu tư vấn nội thất: '.$type_label;

				?>
				<p style='font-weight:bold;'><?=esc_html($popup_title)?></p>
				<p>Khách hàng gửi yêu cầu tư vấn nội thất (chỉ để lại số điện thoại).</p>
				<p>Số điện thoại: <a href="tel:<?=esc_attr($phone)?>"><?=esc_html($phone)?></a></p>
				<p>Loại yêu cầu: <?=esc_html($type_label)?></p>
				<p>Trang mẫu: <a href="<?=esc_url(get_permalink($id))?>"><?=esc_html(get_the_title($id))?></a></p>
				<p>Mã mẫu: <?=esc_html($code)?></p>
				<p>Ảnh mẫu:</p>
				<p><img src="<?=esc_url($attachment_img)?>" style='width:100%;height:auto;'></p>
				<p>-------------</p>
				<p>Email gửi từ website: <?=esc_url(home_url())?></p>
				
				<p>Nguồn: 
				<?php
				if(strpos($referrer, 'facebook')!==false || strpos($referrer, 'fbclid')!==false) {
					echo 'Facebook';
				} elseif (strpos($referrer, 'google')!==false || strpos($referrer, 'gclid')!==false) {
					echo 'Google';
				} elseif (strpos($referrer, 'youtube')!==false) {
					echo 'Youtube';
				} elseif (strpos($referrer, 'zalo')!==false) {
					echo 'Zalo';
				} elseif (strpos($referrer, 'tiktok')!==false) {
					echo 'Tiktok';
				} else {
					echo '(Không xác định)';
				}

				?>
				</p>
				<p>Quảng cáo: 
				<?php
				if(preg_match("/(?:.*)utm_content=([^,&]+)(?:.*)/", $referrer, $matches)) {
					echo esc_html(str_replace('+', ' ', $matches[1]));
				}
				?>
				</p>
				<p>Thiết bị: <?=esc_html(get_user_agent())?></p>
				<?php
				$body = ob_get_clean();
				
				$send = wp_mail( $mail_to, $subject, $body, $mail_headers );
				
				//$send = true;

				if($send) {
					
					$response['data']['title'] = ('publish' === get_post_status($id)) ? get_the_title($id) : '';
					$response['data']['image'] = $attachment_img;
					
					$response['code'] = 1;
					$response['msg'] = '<p><strong>Yêu cầu của Quý khách đã được gửi đi.</strong> Trợ lý của KTS. Trần Sơn sẽ liên hệ tư vấn trong thời gian sớm nhất.</p><p>Xin cảm ơn!</p>';

				} else {
					$response['code'] = -3;
					$response['msg'] = 'Yêu cầu chưa được gửi đi! Vui lòng liên hệ với ban quản trị về sự cố này.';
				}
			} else {
				$response['code'] = -2;
				$response['msg'] = 'Thông tin đã nhập không hợp lệ! Xin thử lại.';
			}
			
		} else {
			$response['code'] = -1;
			$response['msg'] = 'Chưa xác minh! Xin thử lại.';
		}
		
		$response = apply_filters( 'order_'.$product_type.'_submit', $response );
		
		wp_send_json($response);
		
		die;
	}

	public function ajax_get_seo_post() {
		$response = [
			'results' => []
		];

		$search = isset($_REQUEST['search']) ? sanitize_text_field($_REQUEST['search']) : '';

		if($search!='' && mb_strlen($search)>1) {
	
			$args = [
				'post_type' => 'seo_post',
				'post_status' => 'publish',
				'numberposts' => 50, // endpoint công khai: giới hạn số kết quả, không lấy -1 (tất cả)
				's' => $search,
				'custom_search' => 1,
				'fields' => 'ids',
				'suppress_filters' => 0
				
			];

			$posts = get_posts($args);

			if(!is_wp_error( $posts ) && $posts) {

				foreach ($posts as $id) {
					$response['results'][] = [
						'id' => get_permalink( $id ),
						'text' => get_post_field( 'post_title', $id )
					];
				}

			}
		}

		wp_send_json( $response );
	}

	public function order_product() {

		$attachment = isset($_REQUEST['attachment']) ? absint($_REQUEST['attachment']) : 0;
		$code = isset($_REQUEST['code']) ? sanitize_text_field($_REQUEST['code']) : '';
		$id = isset($_REQUEST['id']) ? absint($_REQUEST['id']) : 0;
		// Form chọn mẫu chỉ còn SĐT (đã bỏ họ tên)
		$phone = isset($_REQUEST['phone']) ? sanitize_text_field(wp_unslash($_REQUEST['phone'])) : '';
		$type = isset($_REQUEST['ctype']) ? sanitize_key($_REQUEST['ctype']) : 'normal';
		// 'quote': nút báo giá ở single-furniture.php cũng mở modal order-product
		if(!in_array($type, ['normal', 'premium', 'quote'], true)) {
			$type = 'normal';
		}
		$url = isset($_REQUEST['url']) ? esc_url_raw(base64_decode(wp_unslash($_REQUEST['url']))) : '';
		$ref = isset($_COOKIE['_ref']) ? sanitize_text_field(wp_unslash($_COOKIE['_ref'])) : '';
		$referrer = urldecode(base64_decode($ref).','.$url);
		$token = isset($_REQUEST['token']) ? sanitize_text_field(wp_unslash($_REQUEST['token'])) : '';

		$response = [
			'code' => 0,
			'msg' => '',
			'data' => [
				'code' => $code,
				'id' => $id,
				'name' => '', // giữ key để các hook order_submit cũ không lỗi undefined index
				'phone' => $phone,
				'ref' => $ref,
				'url' => $url,
				'type' => $type
			],
			'fb_pxl_code' => ''
		];

		if( \HomeViet\Common::recaptcha_verify($token, 0.5, 'orderProduct') ) {

			if($attachment && $id && ''!=$code && ''!=$phone) {

				$attachment_img = wp_get_attachment_url( $attachment );

				$mail_to = get_bloginfo('admin_email');
				$mail_headers = array('Content-Type: text/html; charset=UTF-8');

				$admin2_email = \HomeViet\Common::get_admin2_email();

				if(!empty($admin2_email)) {
					foreach ($admin2_email as $key => $value) {
						$mail_headers[] = 'Cc: '.$value;
					}
				}

				//$mail_to = 'qqngochv@gmail.com';

				ob_start();

				// Subject: "[ SĐT ] Yêu cầu tư vấn: <nhãn nút>" — không còn họ tên nên SĐT là định danh chính của khách
				switch ($type) {
					case 'premium':
						$type_label = fw_get_db_settings_option('product_loop_order_premium_button_text');
						$popup_title = get_option('product_order_premium_popup_title', '');
						break;
					case 'quote':
						$type_label = fw_get_db_settings_option('furniture_quote_button_text');
						$popup_title = get_option('furniture_quote_popup_title', '');
						break;
					default:
						$type_label = fw_get_db_settings_option('product_loop_order_button_text');
						$popup_title = get_option('product_order_popup_title', '');
						break;
				}
				$type_label = ('' != trim((string) $type_label)) ? wp_strip_all_tags($type_label) : 'Chọn mẫu';
				$subject = '[ '.$phone.' ] Yêu cầu tư vấn: '.$type_label;

				?>
				<p style='font-weight:bold;'><?=esc_html($popup_title)?></p>
				<p>Khách hàng gửi yêu cầu tư vấn mẫu thiết kế (chỉ để lại số điện thoại).</p>
				<p>Số điện thoại: <a href="tel:<?=esc_attr($phone)?>"><?=esc_html($phone)?></a></p>
				<p>Loại yêu cầu: <?=esc_html($type_label)?></p>
				<p>Trang mẫu: <a href="<?=esc_url(get_permalink($id))?>"><?=esc_html(get_the_title($id))?></a></p>
				<p>Mã mẫu: <?=esc_html($code)?></p>
				<p>Ảnh mẫu:</p>
				<p><img src="<?=esc_url($attachment_img)?>" style='width:100%;height:auto;'></p>
				<p>-------------</p>
				<p>Email gửi từ website: <?=esc_url(home_url())?></p>
				
				<p>Nguồn: 
				<?php
				if(strpos($referrer, 'facebook')!==false || strpos($referrer, 'fbclid')!==false) {
					echo 'Facebook';
				} elseif (strpos($referrer, 'google')!==false || strpos($referrer, 'gclid')!==false) {
					echo 'Google';
				} elseif (strpos($referrer, 'youtube')!==false) {
					echo 'Youtube';
				} elseif (strpos($referrer, 'zalo')!==false) {
					echo 'Zalo';
				} elseif (strpos($referrer, 'tiktok')!==false) {
					echo 'Tiktok';
				} else {
					echo '(Không xác định)';
				}
				?>
				</p>
				<p>Quảng cáo: 
				<?php
				if(preg_match("/(?:.*)utm_content=([^,&]+)(?:.*)/", $referrer, $matches)) {
					echo esc_html(str_replace('+', ' ', $matches[1]));
				}
				?>
				</p>
				<p>Thiết bị: <?=esc_html(get_user_agent())?></p>
				<?php
				$body = ob_get_clean();

				$send = wp_mail( $mail_to, $subject, $body, $mail_headers );

				//$send = true;

				if($send) {

					$response['data']['title'] = ('publish' === get_post_status($id)) ? get_the_title($id) : '';
					$response['data']['image'] = $attachment_img;

					$response['code'] = 1;
					$response['msg'] = '<p><strong>Yêu cầu của Quý khách đã được gửi đi.</strong> Trợ lý của KTS. Trần Sơn sẽ liên hệ tư vấn trong thời gian sớm nhất.</p><p>Xin cảm ơn!</p>';

				} else {
					$response['code'] = -3;
					$response['msg'] = 'Yêu cầu chưa được gửi đi! Vui lòng liên hệ với ban quản trị về sự cố này.';
				}
			} else {
				$response['code'] = -2;
				$response['msg'] = 'Thông tin đã nhập không hợp lệ! Xin thử lại.';
			}

		} else {
			$response['code'] = -1;
			$response['msg'] = 'Chưa xác minh! Xin thử lại.';
		}

		$response = apply_filters( 'order_submit', $response );
		
		wp_send_json($response);
		
		die;
	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}
Ajax::instance();