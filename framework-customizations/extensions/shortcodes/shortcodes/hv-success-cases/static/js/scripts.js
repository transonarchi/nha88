/**
 * Shortcode [hv_success_cases]
 *
 * 1. Hiệu ứng cuộn (giống reveal-banner của sunyaofurniture.com, viết lại không cần thư viện Motion):
 *    Gọi H = chiều cao khối, vh = chiều cao màn hình, top = mép trên khối so với màn hình.
 *    - p1: chạy từ lúc mép trên khối chạm đáy màn hình (top = vh) đến khi đã cuộn thêm 60% H
 *          → khung media mở từ cửa sổ hẹp ra toàn màn hình.
 *    - p2: chạy trong 15% H kế tiếp → lớp phủ tối dần + chữ hiện ra.
 *    Phần còn lại của khối: màn hình vẫn ghim (sticky) cho người xem đọc chữ / xem video rồi mới cuộn đi.
 *    JS chỉ ghi 2 biến CSS --hv-sc-p1 / --hv-sc-p2; clip-path, opacity, transform do styles.css tính.
 *    Chỉ cập nhật trong requestAnimationFrame và chỉ với khối đang gần khung nhìn → nhẹ, không giật.
 *
 * 2. Chuyển câu chuyện: nút trước/sau (vòng lặp) + vuốt ngang (mobile).
 *    Câu không chọn có thuộc tính hidden → main.js (lazyvideo) tự dừng/không tải video đó.
 *
 * 3. Nút bật/tắt tiếng: bật tiếng video này thì tắt tiếng mọi video khác của shortcode trên trang.
 */
(function () {
	'use strict';

	var REVEAL_END = 0.6;   // p1 kết thúc ở 60% chiều cao khối
	var TEXT_LEN = 0.15;    // p2 kéo dài 15% chiều cao khối

	function clamp01(v) {
		return v < 0 ? 0 : (v > 1 ? 1 : v);
	}

	function pad(n) {
		return (n < 10 ? '0' : '') + n;
	}

	/* =================== 1. Hiệu ứng cuộn =================== */
	var blocks = [];
	var ticking = false;

	function update() {
		ticking = false;
		var vh = window.innerHeight;

		blocks.forEach(function (el) {
			var rect = el.getBoundingClientRect();
			// Ngoài khung nhìn quá xa → bỏ qua (giá trị đã chốt ở 0 hoặc 1 từ lần trước)
			if (rect.top > vh * 1.5 || rect.bottom < -vh * 0.5) {
				return;
			}
			var h = rect.height || 1;
			var scrolled = vh - rect.top;                 // đã cuộn bao nhiêu kể từ lúc mép trên chạm đáy màn hình
			var p1 = clamp01(scrolled / (h * REVEAL_END));
			var p2 = clamp01((scrolled - h * REVEAL_END) / (h * TEXT_LEN));

			el.style.setProperty('--hv-sc-p1', p1.toFixed(4));
			el.style.setProperty('--hv-sc-p2', p2.toFixed(4));
			el.classList.toggle('is-text-off', p2 < 0.02);
		});
	}

	function requestUpdate() {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(update);
		}
	}

	function initScroll() {
		// Người dùng bật "giảm chuyển động": giữ mặc định CSS (p1 = p2 = 1), không gắn sự kiện cuộn
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}
		blocks = Array.prototype.slice.call(document.querySelectorAll('[data-hv-sc]'));
		if (!blocks.length) {
			return;
		}
		update();
		window.addEventListener('scroll', requestUpdate, { passive: true });
		window.addEventListener('resize', requestUpdate, { passive: true });
	}

	/* =================== 3. Tiếng =================== */
	function setSound(btn, on) {
		var frame = btn.closest('.hv-sc__frame');
		var video = frame ? frame.querySelector('video') : null;
		if (!video) {
			return;
		}
		video.muted = !on;
		btn.setAttribute('aria-pressed', on ? 'true' : 'false');
		btn.setAttribute('aria-label', on ? btn.getAttribute('data-label-on') : btn.getAttribute('data-label-off'));
		if (on && video.paused && video.currentSrc) {
			video.play().catch(function () {});
		}
	}

	document.addEventListener('click', function (e) {
		var btn = e.target.closest('.hv-sc__sound');
		if (!btn) {
			return;
		}
		var on = btn.getAttribute('aria-pressed') !== 'true';
		if (on) {
			document.querySelectorAll('.hv-sc__sound[aria-pressed="true"]').forEach(function (b) {
				if (b !== btn) {
					setSound(b, false);
				}
			});
		}
		setSound(btn, on);
	});

	/* =================== 2. Chuyển câu chuyện =================== */
	function initSlider(root) {
		var slides = root.querySelectorAll('.hv-sc__slide');
		var cases = root.querySelectorAll('.hv-sc__case');
		var total = slides.length;
		if (total < 2) {
			return;
		}

		var current = 0;
		var counter = root.querySelector('.hv-sc__current');

		function show(next) {
			next = (next + total) % total;
			if (next === current) {
				return;
			}

			// Tắt tiếng + dừng video đang phát trước khi ẩn
			var oldBtn = slides[current].querySelector('.hv-sc__sound');
			var oldVideo = slides[current].querySelector('video');
			if (oldBtn) {
				setSound(oldBtn, false);
			}
			if (oldVideo && !oldVideo.paused) {
				oldVideo.pause();
			}

			slides[current].hidden = true;
			if (cases[current]) { cases[current].hidden = true; }

			slides[next].hidden = false;
			if (cases[next]) { cases[next].hidden = false; }

			current = next;
			if (counter) {
				counter.textContent = pad(current + 1);
			}
			// Khung vừa hiện được IntersectionObserver của main.js bắt → tự tải và phát
		}

		var prev = root.querySelector('[data-hv-sc-prev]');
		var nextBtn = root.querySelector('[data-hv-sc-next]');
		if (prev) {
			prev.addEventListener('click', function () { show(current - 1); });
		}
		if (nextBtn) {
			nextBtn.addEventListener('click', function () { show(current + 1); });
		}

		// Vuốt ngang ≥ 50px trên màn hình ghim (không chặn cuộn dọc: listener passive)
		var area = root.querySelector('.hv-sc__sticky');
		var x0 = null;
		var y0 = null;
		if (area) {
			area.addEventListener('touchstart', function (e) {
				x0 = e.touches[0].clientX;
				y0 = e.touches[0].clientY;
			}, { passive: true });
			area.addEventListener('touchend', function (e) {
				if (x0 === null) {
					return;
				}
				var dx = e.changedTouches[0].clientX - x0;
				var dy = e.changedTouches[0].clientY - y0;
				x0 = y0 = null;
				if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) {
					show(current + (dx < 0 ? 1 : -1));
				}
			}, { passive: true });
		}
	}

	function init() {
		initScroll();
		document.querySelectorAll('[data-hv-sc]').forEach(initSlider);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
