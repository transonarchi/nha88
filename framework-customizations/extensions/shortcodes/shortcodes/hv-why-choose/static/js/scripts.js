/**
 * Shortcode [hv_why_choose] — hiệu ứng đếm số.
 *
 * Mỗi .hv-wc__number[data-hv-count] chứa sẵn chuỗi cuối cùng (vd "1.200+", "15W+", "98%").
 * Khi phần tử vào khung nhìn: tách cụm số đầu tiên, đếm từ 0 → giá trị đó trong ~1.8s (easeOutCubic),
 * phần chữ trước/sau giữ nguyên. Dấu phân cách hàng nghìn ("." hoặc ",") giữ đúng kiểu đã nhập.
 * Không hỗ trợ IntersectionObserver hoặc người dùng bật "giảm chuyển động" → giữ nguyên chuỗi gốc.
 */
(function () {
	'use strict';

	var DURATION = 1800;

	function init() {
		var els = document.querySelectorAll('.hv-wc__number[data-hv-count]');
		if (!els.length || !('IntersectionObserver' in window)) {
			return;
		}
		if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
			return;
		}

		var io = new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					io.unobserve(entry.target);
					run(entry.target);
				}
			});
		}, { threshold: 0.6 });

		Array.prototype.forEach.call(els, function (el) {
			io.observe(el);
		});
	}

	function run(el) {
		var original = el.textContent;
		var m = original.match(/\d[\d.,]*/);
		if (!m) {
			return;
		}

		var raw = m[0].replace(/[.,]+$/, '');          // bỏ dấu chấm/phẩy cuối câu nếu có
		var sep = raw.indexOf('.') > -1 ? '.' : (raw.indexOf(',') > -1 ? ',' : '');
		var target = parseInt(raw.replace(/[.,]/g, ''), 10);
		if (!target || target < 2) {
			return;
		}

		var before = original.slice(0, m.index);
		var after = original.slice(m.index + raw.length);
		var start = null;

		// Giữ chỗ cho trình đọc màn hình: đọc giá trị cuối, không đọc từng bước đếm
		el.setAttribute('aria-label', original.trim());

		function format(n) {
			var s = String(n);
			return sep ? s.replace(/\B(?=(\d{3})+(?!\d))/g, sep) : s;
		}

		function step(ts) {
			if (start === null) {
				start = ts;
			}
			var p = Math.min(1, (ts - start) / DURATION);
			var eased = 1 - Math.pow(1 - p, 3);
			el.textContent = before + format(Math.round(target * eased)) + after;
			if (p < 1) {
				window.requestAnimationFrame(step);
			} else {
				el.textContent = original;          // chốt đúng chuỗi gốc
			}
		}

		el.textContent = before + '0' + after;
		window.requestAnimationFrame(step);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
