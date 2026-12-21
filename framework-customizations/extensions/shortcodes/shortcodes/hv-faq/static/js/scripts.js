/**
 * Shortcode [hv_faq]
 * Bấm câu hỏi → bật/tắt class .is-open trên .hv-faq__item và cập nhật aria-expanded.
 * Hiệu ứng đóng/mở nằm hết trong CSS (grid-template-rows), JS không đo chiều cao.
 *
 * data-single="1": mở câu này thì đóng các câu khác trong cùng khối.
 * Mở sẵn câu hỏi theo hash: /trang/#hv-faq-1-q2 (id của nút câu hỏi) → tự mở và cuộn tới.
 */
(function () {
	'use strict';

	var OPEN = 'is-open';

	function setOpen(item, open) {
		item.classList.toggle(OPEN, open);
		var btn = item.querySelector('.hv-faq__toggle');
		if (btn) {
			btn.setAttribute('aria-expanded', open ? 'true' : 'false');
		}
	}

	function openItem(faq, item) {
		if (faq.getAttribute('data-single') === '1') {
			faq.querySelectorAll('.hv-faq__item.' + OPEN).forEach(function (other) {
				if (other !== item) {
					setOpen(other, false);
				}
			});
		}
		setOpen(item, true);
	}

	function initFaq(faq) {
		faq.classList.add('hv-faq--ready');

		faq.addEventListener('click', function (e) {
			var btn = e.target.closest ? e.target.closest('.hv-faq__toggle') : null;
			if (!btn || !faq.contains(btn)) {
				return;
			}

			var item = btn.closest('.hv-faq__item');
			if (item.classList.contains(OPEN)) {
				setOpen(item, false);
			} else {
				openItem(faq, item);
			}
		});
	}

	/** Mở câu hỏi có id trùng hash trên URL */
	function openFromHash() {
		var id = window.location.hash.slice(1);
		if (!id) {
			return;
		}
		var btn = document.getElementById(id);
		if (!btn || !btn.classList.contains('hv-faq__toggle')) {
			return;
		}
		var faq = btn.closest('[data-hv-faq]');
		openItem(faq, btn.closest('.hv-faq__item'));
		btn.scrollIntoView({ block: 'center' });
	}

	function init() {
		document.querySelectorAll('[data-hv-faq]:not(.hv-faq--ready)').forEach(initFaq);
		openFromHash();
	}

	window.addEventListener('hashchange', openFromHash);

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
