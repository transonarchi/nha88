<?php
namespace HomeViet;

class Assets {

	private static $instance = null;

	private function __construct() {
		//add_filter( 'tiny_mce_before_init', [$this, 'tiny_mce_before_init'] );
		//add_filter( 'after_setup_theme', [$this, 'editor_style'] );

		add_action('wp_enqueue_scripts', [$this, 'enqueue_styles'], 50);
		add_action('wp_enqueue_scripts', [$this, 'enqueue_scripts'], 50);
		add_action('wp_enqueue_scripts', [$this, 'recaptcha_script'], 21);

	}

	public function editor_style() {
    	$font_url = str_replace( ',', '%2C', '//fonts.googleapis.com/css2?family=Arizonia&family=Fahkwang:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Great+Vibes&family=Inter:wght@400;500;600;700&family=Marmelad&family=Mea+Culpa&family=Water+Brush&display=swap' );
    	add_editor_style( $font_url );
	}

	public function tiny_mce_before_init( $initArray ) {
		if(!isset($initArray['font_formats'])) $initArray['font_formats'] = '';
		$initArray['font_formats'] .= 'Arizonia=Arizonia;Fahkwang=Fahkwang;Great Vibes=Great Vibes;Marmelad=Marmelad;Mea Culpa=Mea Culpa;Water Brush=Water Brush;Inter=Inter;Arial=arial,helvetica,sans-serif;Georgia=georgia,palatino;Helvetica=helvetica;Times New Roman=times new roman,times;';
		return $initArray;
	}

	public static function enqueue_styles() {

		wp_dequeue_style( 'font-awesome' );
		
		wp_register_style( 'animate', THEME_URI.'/assets/css/animate.min.css', [], '4.1.1' );

		wp_register_style( 'bootstrap', THEME_URI.'/libs/bootstrap/css/bootstrap.min.css', [], '5.3.3' );

		wp_register_style( 'swiper', THEME_URI.'/libs/swiper/package/swiper-bundle.min.css', [], '12.1.2' );
		wp_register_style( 'owlcarousel', THEME_URI.'/libs/owlcarousel/assets/owl.carousel.min.css', [], '2.3.4' );
		wp_register_style( 'select2', THEME_URI.'/libs/select2/dist/css/select2.min.css', [], '4.0.13' );
		wp_register_style( 'photoswipe', THEME_URI.'/libs/PhotoSwipe/photoswipe.css', [], '5.4.3' );
		wp_register_style( 'photo-sphere-viewer', THEME_URI.'/libs/photo-sphere-viewer/dist/photo-sphere-viewer.css', [], '4' );

		$deps = [
			//'animate',
			'bootstrap',
			'dashicons',
			//'select2', // chỉ dùng ở admin, frontend không gọi .select2() => không nạp (~94KB)
			'owlcarousel',
			'photoswipe',
			//'swiper'
		];

		wp_enqueue_style( 'TranSon', THEME_URI.'/assets/css/main.css', $deps, date('YmdHis', filemtime(THEME_DIR . '/assets/css/main.css')) );
	}

	/**
	 * Nạp reCAPTCHA v3 kiểu LAZY: không tải api.js của Google ngay khi mở trang (~hàng trăm KB JS,
	 * làm chậm trang ở mọi URL dù trang không có form), mà chỉ tải khi:
	 *  - khách tương tác lần đầu (chạm, cuộn, gõ phím, bấm chuột), hoặc
	 *  - code gọi grecaptcha.ready() (lúc gửi form).
	 *
	 * Không cần sửa các đoạn JS đang dùng `typeof grecaptcha != 'undefined'` + grecaptcha.ready():
	 * stub bên dưới định nghĩa sẵn grecaptcha.ready, xếp callback vào hàng đợi, tải script rồi chạy.
	 * Nếu Google không tải được (mạng chặn, adblock, quá 10 giây) thì trả token rỗng giống hành vi cũ
	 * khi không có grecaptcha => server trả "Chưa xác minh" thay vì nút gửi bị treo.
	 *
	 * Chỉ áp dụng khi theme tự nạp reCAPTCHA; khi Contact Form 7 quản lý reCAPTCHA thì giữ nguyên như cũ.
	 */
	public static function recaptcha_script() {
		$recaptcha_keys = Common::get_recaptcha_keys();

		if(!$recaptcha_keys['ctf7'] && $recaptcha_keys['sitekey']!='' && !wp_script_is('google-recaptcha', 'registered')) {

			$src = add_query_arg(
				[ 'render' => $recaptcha_keys['sitekey'] ],
				'https://www.google.com/recaptcha/api.js'
			);

			// Handle không có src: WordPress chỉ in phần inline script
			wp_register_script( 'hv-recaptcha-lazy', false, [], null, true );
			wp_enqueue_script( 'hv-recaptcha-lazy' );
			wp_add_inline_script( 'hv-recaptcha-lazy', sprintf( self::recaptcha_lazy_js(), wp_json_encode( $src ) ) );
		}
	}

	private static function recaptcha_lazy_js() {
		return <<<'JS'
(function (w, d) {
	var src = %s, state = 0, queue = [], timer; // state: 0 chưa tải, 1 đang tải, 2 đã tải, 3 lỗi

	function stubReady(cb) {
		if (state === 3) { cb(); return; }
		queue.push(cb);
		if (state === 2) { flush(); } else { load(); }
	}

	// Chuyển callback đang chờ sang grecaptcha thật
	function flush() {
		var q = queue; queue = [];
		q.forEach(function (cb) {
			var g = w.grecaptcha;
			if (g && typeof g.execute === 'function' && g.ready === stubReady) {
				cb(); // thư viện đã sẵn sàng nhưng còn giữ ready của stub
			} else if (g && typeof g.ready === 'function' && g.ready !== stubReady) {
				g.ready(cb);
			} else {
				// Cơ chế chính thức của Google: hàm trong ___grecaptcha_cfg.fns tự chạy khi reCAPTCHA sẵn sàng
				var c = '___grecaptcha_cfg';
				w[c] = w[c] || {};
				(w[c].fns = w[c].fns || []).push(cb);
			}
		});
	}

	function fail() {
		if (state >= 2) { return; }
		state = 3;
		w.grecaptcha = {
			ready: function (cb) { cb(); },
			execute: function () { return Promise.resolve(''); }
		};
		var q = queue; queue = [];
		q.forEach(function (cb) { cb(); });
	}

	function load() {
		if (state) { return; }
		state = 1;
		var s = d.createElement('script');
		s.src = src;
		s.async = true;
		s.onload = function () {
			if (state !== 1) { return; }
			state = 2;
			clearTimeout(timer);
			flush();
		};
		s.onerror = fail;
		timer = setTimeout(fail, 10000);
		d.head.appendChild(s);
	}

	if (typeof w.grecaptcha === 'undefined') {
		w.grecaptcha = { ready: stubReady };
	}

	['pointerdown', 'keydown', 'touchstart', 'scroll'].forEach(function (e) {
		w.addEventListener(e, load, { once: true, passive: true });
	});
})(window, document);
JS;
	}

	public static function enqueue_scripts() {
		wp_scripts()->add_data( 'jquery', 'group', 1 );
		wp_scripts()->add_data( 'jquery-core', 'group', 1 );
		wp_scripts()->add_data( 'jquery-migrate', 'group', 1 );

		wp_dequeue_style( 'wp-block-library' );
	    wp_dequeue_style( 'wp-block-library-theme' );
	    wp_dequeue_style( 'wc-block-style' ); // Remove WooCommerce block CSS

	    //wp_enqueue_script('lodash');

		wp_register_script( 'wow', THEME_URI.'/assets/js/wow.min.js', [], '1.3.0', true);

		wp_register_script( 'bootstrap', THEME_URI.'/libs/bootstrap/js/bootstrap.bundle.min.js', ['jquery'], '5.3.3', true);
		wp_register_script( 'owlcarousel', THEME_URI.'/libs/owlcarousel/owl.carousel.min.js', ['jquery'], '2.3.4', true);
		wp_register_script( 'select2', THEME_URI.'/libs/select2/dist/js/select2.full.min.js', ['jquery'], '4.0.13', true);
		wp_register_script( 'isotope', THEME_URI.'/libs/isotope/isotope.pkgd.min.js', ['jquery'], '3.0.6', true);
		wp_register_script( 'photoswipe', THEME_URI.'/libs/PhotoSwipe/photoswipe.umd.min.js', ['jquery'], '5.4.3', true);
		wp_register_script( 'photoswipe-lightbox', THEME_URI.'/libs/PhotoSwipe/photoswipe-lightbox.umd.min.js', ['photoswipe'], '5.4.3', true);
		wp_register_script( 'three', THEME_URI.'/libs/threejs/build/three.min.js', [], '0.158.0', true);
		wp_register_script( 'browser', THEME_URI.'/libs/browserjs/lib/browser-2.0.0.js', [], '2.0.0', true);
		wp_register_script( 'photo-sphere-viewer', THEME_URI.'/libs/photo-sphere-viewer/dist/photo-sphere-viewer.js', ['three', 'browser'], '4', true);
		wp_register_script( 'swiper', THEME_URI.'/libs/swiper/package/swiper-bundle.min.js', [], '12.1.2', true);

		//wp_register_script( 'jquery-number-format', THEME_URI.'/assets/js/jquery-number-format.js', [], '', true);

		$deps = [
			'jquery',
			//'wow',
			'bootstrap',
			'imagesloaded',
			'isotope',
			//'select2', // chỉ dùng ở admin, frontend không gọi .select2() => không nạp (~94KB)
			'owlcarousel',
			'photoswipe-lightbox',
			//'swiper',
			//'lodash',
			//'jquery-number-format',
		];
		
		wp_enqueue_script( 'TranSon', THEME_URI.'/assets/js/main.js', $deps, date('YmdHis', filemtime(THEME_DIR . '/assets/js/main.js')), true);

	}
	
	public static function instance() {
		if(empty(self::$instance))
			self::$instance = new self;

		return self::$instance;
	}

}
Assets::instance();
