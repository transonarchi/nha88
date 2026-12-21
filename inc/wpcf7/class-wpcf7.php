<?php
namespace HomeViet;

/**
 * 
 */
class WPCF7 {
	
	private static $instance = null;

	private function __construct() {
		
		/**
		 * Disables REFILL function in WPCF7 if Recaptcha is in use
		 */
		//add_action('wp_enqueue_scripts', [$this, 'wpcf7_recaptcha_no_refill'], 15, 0);


		add_action( 'wpcf7_before_send_mail', [$this, 'wpcf7_before_send_mail'] );

	}

	public function wpcf7_before_send_mail($contact_form) {
		$submission = \WPCF7_Submission::get_instance();
		//debug_log($submission);

		$props = $contact_form->get_properties();

		$ref = isset($_COOKIE['_ref'])?$_COOKIE['_ref']:'';
		$referrer = urldecode(base64_decode($ref).','.$submission->get_meta('url'));
		ob_start();
		?>
		<p>Nguồn: 
		<?php
		if(strpos($referrer, 'facebook')!==false || strpos($referrer, 'fbclid')!==false) {
			echo 'Facebook';
		} elseif (strpos($referrer, 'google')!==false || strpos($referrer, 'gclid')!==false) {
			echo 'Google';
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
		if( preg_match("/(?:.*)utm_content=([^,&]+)(?:.*)/", $referrer, $matches) ) {
				echo esc_html(str_replace('+', ' ', $matches[1]));
			}
		?>
		</p>
		<?php
		$props['mail']['body'] .= ob_get_clean();
		
		$contact_form->set_properties($props);
	}

	public function wpcf7_recaptcha_no_refill() {
		$service = \WPCF7_RECAPTCHA::get_instance();

		if ( ! $service->is_active() ) {
			return;
		}
		//debug_log($service);
		wp_add_inline_script('contact-form-7', 'wpcf7.cached = 0;', 'before' );
	}


	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}
}

WPCF7::instance();