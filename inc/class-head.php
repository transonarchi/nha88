<?php
namespace HomeViet;

class Head {

	private static $instance = null;

	private function __construct() {
		add_action('wp_head', [$this, 'head_var_scripts'], 5);
		add_action('wp_head', [$this, 'head_scripts'], 50);
		add_action('wp_head', [$this, 'head_open_graph'], 50);
	}

	public function head_open_graph() {
		if(is_page() || is_singular()) {
			global $post;
			$title = get_the_title($post->ID);
			$url = get_permalink($post->ID);
			//$description = wp_trim_words($post->post_content, 25, '...');
			$description = '';
			$image = get_the_post_thumbnail_url($post->ID, 'full');

			echo '<meta property="og:title" content="' . esc_attr($title) . '" />';
			echo '<meta property="og:type" content="article" />';
			echo '<meta property="og:url" content="' . esc_url($url) . '" />';
			echo '<meta property="og:image" content="' . esc_url($image) . '" />';
			echo '<meta property="og:description" content="' . esc_attr($description) . '" />';

			echo '<meta name="twitter:card" content="summary_large_image" />';
		}
	}

	public function head_var_scripts() {
		$recaptcha_keys = Common::get_recaptcha_keys();

		$data = [
			'home_url'=>esc_url(home_url()), 
			'ajax_url'=>esc_url(admin_url('admin-ajax.php')),
			'sitekey'=>$recaptcha_keys['sitekey'],
			'is_user_logged_in' => (is_user_logged_in())?1:0,
			'preview' => (isset($_GET['preview']))?1:0,
			'popup_content_timeout' => intval(fw_get_db_settings_option('popup_content_timeout', 120)),
			'nonce' => wp_create_nonce( 'global' ),
			// Sofa / Giường / Bàn ăn: main.js gắn sự kiện modal đặt mua, "Đẩy lên đầu"... theo danh sách này
			'product_types' => Products::names(),

		];

		$API = [
			'root'  => esc_url_raw(rest_url()).'theme-api',
			'nonce' => wp_create_nonce('wp_rest'),
		];

		?>
		<script type="text/javascript">
			var API = JSON.parse('<?=json_encode($API)?>');
			var theme = JSON.parse('<?=json_encode($data)?>');
	
			const isValidUrl = urlString=> {
				let httpRegex = /^https?:\/\/(?:www\.)?[-a-zA-Z0-9@:%._\+~#=]{1,256}\.[a-zA-Z0-9()]{1,6}\b(?:[-a-zA-Z0-9()@:%_\+.~#?&\/=]*)$/;
				return httpRegex.test(urlString);
			}

			function is_mobile() {
				if( /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent) ) {
					return true;
				}
				return false;
			}

			function setTodayCookie(name, value) {
				// Lấy thời điểm hiện tại
				const now = new Date();

				// Tạo mốc hết hạn cuối ngày (23:59:59.999)
				const expire = new Date();
				expire.setHours(23, 59, 59, 999);

				// Ghi cookie
				document.cookie = name + "=" + value + ";expires=" + expire.toUTCString() + ";path=/";
			}

			function setCookie(name, value, days) {
				let d = new Date();
				d.setTime(d.getTime() + (days*24*60*60*1000));
				document.cookie = name + "=" + value + ";expires=" + d.toUTCString() + ";path=/";
			}

			function getCookie(name) {
				let match = document.cookie.match(new RegExp('(^| )' + name + '=([^;]+)'));
				return match ? match[2] : "";
			}

			function deleteCookie(name) {
				document.cookie = name +'=; Path=/; Expires=Thu, 01 Jan 1970 00:00:01 GMT;';
			}

			function add_query_url(key,value,url) {
				let new_url = new URL(url);
				let search_params = new_url.searchParams;
				search_params.append(key, value);
				new_url.search = search_params.toString();
				return new_url.toString();
			}

			function remove_query_url(key,url) {
				let new_url = new URL(url);
				let search_params = new_url.searchParams;
				search_params.delete(key);
				new_url.search = search_params.toString();
				return new_url.toString();
			}

			function debounce(func, wait = 250) { // Default wait time of 250ms
				let timeout;
				return function executedFunction(...args) {
					clearTimeout(timeout); // Clear any previous timeout
					timeout = setTimeout(() => func.apply(this, args), wait);
				};
			}

			function throttle(func, wait = 250) {
				let isWaiting = false;
				return function executedFunction(...args) {
					if (!isWaiting) {
						func.apply(this, args);
						isWaiting = true;
						setTimeout(() => {
							isWaiting = false;
						}, wait);
					}
				};
			}

			async function CopyToClipboard(text) {
				try {
					await navigator.clipboard.writeText(text);
					//console.log('Content copied to clipboard');
					return true
				} catch (err) {
					//console.error('Failed to copy: ', err);
					return false;
				}
			}

			function getParam(name) {
				let params = new URLSearchParams(window.location.search);
				return params.get(name);
			}
			
			let ref = getCookie('_ref');
			if(ref=='') {
				ref = window.btoa((document.referrer=='')?window.location.href:document.referrer);
				setCookie('_ref', ref, 1);
			} else {
				let aref = window.atob(ref).split(',');
				if(document.referrer!=aref[aref.length-1]) {
					ref = window.btoa(window.atob(ref)+','+document.referrer);
				}
				setCookie('_ref', ref, 1);
			}
		</script>
		<?php
	}

	public static function head_scripts() {
		?>
		<style type="text/css">
			.grecaptcha-badge {
				right: -999999px!important;
			}
		</style>
		<script type="text/javascript">
			window.addEventListener('DOMContentLoaded', function(){
				const root = document.documentElement;
				function observe(el, cssVar) {
					if (!el) return;
					new ResizeObserver(entries => {
						let height;
						if (entries[0].borderBoxSize) {
							height = entries[0].borderBoxSize[0].blockSize;
						} else {
							// fallback cho browser cũ
							height = el.offsetHeight;
						}
						root.style.setProperty(cssVar, height + 'px');
					}).observe(el);
				}
				observe(document.getElementById('site-header'), '--site-header--height');
				observe(document.getElementById('site-footer'), '--site-footer--height');
				observe(document.getElementById('footer-buttons-fixed'), '--footer-buttons-fixed--height');
			});
		</script>
		<?php
		$custom_script = fw_get_db_settings_option('head_code', '');
		if(''!=$custom_script) {
			echo $custom_script;
		}

	}

	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Head::instance();