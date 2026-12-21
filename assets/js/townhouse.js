/**
 * Trang chi tiết Nhà phố (single-townhouse.php).
 *  1. Danh sách ảnh: desktop (>= lg) xếp dọc; mobile / tablet (< lg) chuyển thành slider Owl Carousel.
 *  2. Form đăng ký tư vấn: gửi SĐT lên REST theme-api/v1/townhouse/consult (inc/class-townhouse.php).
 *
 * Cấu hình do PHP truyền vào biến HVTownhouse (wp_localize_script).
 * Tracking (đợt sau): lắng nghe sự kiện document 'hv:townhouse_lead' (detail: postId, title) phát ra khi gửi thành công.
 */
(function ($) {
	'use strict';

	var cfg = window.HVTownhouse || {};

	/* ------------------------------------------------------------------
	 * 1. Danh sách ảnh <-> slider
	 * ----------------------------------------------------------------*/
	var $gallery = $('.th-gallery');

	if ($gallery.length && $.fn.owlCarousel && window.matchMedia) {
		var mq = window.matchMedia('(max-width: 991.98px)'); // dưới breakpoint lg của Bootstrap

		// Mũi tên dạng SVG (currentColor) nên đổi màu bằng CSS; aria-label gắn sau khi Owl dựng nút
		var chevron = function (d) {
			return '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">'
				+ '<path d="' + d + '" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>';
		};

		var initSlider = function () {
			if ($gallery.hasClass('owl-loaded')) { return; }

			var count = $gallery.children().length,
				multi = count > 1,
				$counter = $();

			if (multi) {
				// Số thứ tự ảnh (vd 2 / 5) thay cho chấm tròn: nhiều ảnh thì chấm tràn dòng, số thì luôn gọn
				$counter = $('<div class="th-gallery__counter" aria-live="polite"></div>');
				$gallery.on('initialized.owl.carousel.th changed.owl.carousel.th', function (e) {
					$counter.text((e.item.index + 1) + ' / ' + e.item.count);
				});
			}

			$gallery.addClass('owl-carousel owl-theme').owlCarousel({
				items: 1,
				loop: false,
				margin: 0,
				nav: multi,
				navText: [chevron('M15 5l-7 7 7 7'), chevron('M9 5l7 7-7 7')],
				dots: false,
				autoHeight: true,
				lazyLoad: false // ảnh đã có loading="lazy" của trình duyệt
			});

			if (multi) {
				$gallery.append($counter);
				$gallery.find('.owl-prev').attr('aria-label', 'Ảnh trước');
				$gallery.find('.owl-next').attr('aria-label', 'Ảnh sau');
			}
		};

		var destroySlider = function () {
			if (!$gallery.hasClass('owl-loaded')) { return; }
			$gallery.off('.th').find('.th-gallery__counter').remove();
			// Owl trả DOM về đúng danh sách ban đầu khi destroy
			$gallery.trigger('destroy.owl.carousel').removeClass('owl-carousel owl-theme owl-loaded owl-hidden');
		};

		var syncGallery = function () {
			if (mq.matches) { initSlider(); } else { destroySlider(); }
		};

		syncGallery();

		if (mq.addEventListener) {
			mq.addEventListener('change', syncGallery);
		} else if (mq.addListener) {
			mq.addListener(syncGallery); // Safari cũ
		}
	}

	/* ------------------------------------------------------------------
	 * 2. Form đăng ký tư vấn
	 * ----------------------------------------------------------------*/
	var $form = $('.th-consult');

	if (!$form.length) { return; }

	var $phone = $form.find('input[name="phone"]'),
		$honeypot = $form.find('input[name="website"]'),
		$btn = $form.find('.th-consult__btn'),
		$msg = $form.find('.th-consult__msg');

	function setMessage(text, type) {
		$msg.removeClass('is-error is-success').addClass(type ? 'is-' + type : '').text(text || '');
	}

	/** Giống sanitize_phone_number() phía PHP: 10 số, bắt đầu bằng 0 (chấp nhận +84 / 84). */
	function normalizePhone(value) {
		var p = String(value).replace(/\D/g, '').replace(/^84/, '0');
		return /^0\d{9}$/.test(p) ? p : '';
	}

	/**
	 * Lấy token reCAPTCHA v3 rồi gọi callback(token). Không có reCAPTCHA (chưa cài khoá / script lỗi) => token rỗng,
	 * server tự quyết định (Common::recaptcha_verify). grecaptcha có stub lazy-load ở Assets::recaptcha_script.
	 */
	function withRecaptcha(action, callback) {
		if (cfg.sitekey && typeof grecaptcha !== 'undefined') {
			grecaptcha.ready(function () {
				grecaptcha.execute(cfg.sitekey, { action: action }).then(callback, function () {
					callback('');
				});
			});
		} else {
			callback('');
		}
	}

	function failDetail(xhr) {
		var data = (xhr && xhr.responseJSON) || {};
		return data.msg || data.message || '';
	}

	$phone.on('input', function () {
		$phone.removeClass('is-invalid');
	});

	function send(phone, token) {
		$.ajax({
			url: cfg.endpoint,
			type: 'POST',
			dataType: 'json',
			contentType: 'application/json; charset=UTF-8',
			data: JSON.stringify({
				post_id: parseInt($form.data('post-id'), 10) || 0,
				phone: phone,
				website: $honeypot.val() || '', // honeypot
				url: window.location.href,
				token: token || ''
			})
		}).done(function (res) {
			if (res && res.code === 1) {
				setMessage(res.msg || cfg.successText, 'success');
				$phone.val('').prop('disabled', true);
				$btn.prop('disabled', true); // giữ khoá để tránh gửi trùng

				// Điểm móc tracking cho đợt sau (GTM / Meta / TikTok...)
				document.dispatchEvent(new CustomEvent('hv:townhouse_lead', {
					detail: { postId: parseInt($form.data('post-id'), 10) || 0, title: String($form.data('title') || '') }
				}));
			} else {
				setMessage((res && res.msg) || cfg.errorText, 'error');
				$btn.prop('disabled', false);
			}
		}).fail(function (xhr) {
			setMessage(failDetail(xhr) || cfg.errorText, 'error');
			$btn.prop('disabled', false);
		});
	}

	$form.on('submit', function (e) {
		e.preventDefault();

		var phone = normalizePhone($phone.val());
		if (!phone) {
			$phone.addClass('is-invalid').trigger('focus');
			setMessage(cfg.phoneText, 'error');
			return;
		}

		setMessage('', '');
		$btn.prop('disabled', true);

		withRecaptcha(cfg.action, function (token) {
			send(phone, token);
		});
	});

})(jQuery);
