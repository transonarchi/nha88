/**
 * Shortcode [hv_before_after]
 * Kéo / chạm / bàn phím → cập nhật biến CSS --hv-ba-pos trên khung .hv-ba.
 *
 * Chuột:   nhấn ở đâu nhảy tới đó, giữ chuột kéo tiếp.
 * Cảm ứng: vuốt NGANG để kéo, chạm nhẹ để nhảy tới; vuốt DỌC vẫn cuộn trang
 *          (CSS touch-action: pan-y → trình duyệt tự lo cuộn dọc và bắn pointercancel).
 * Bàn phím (Tab vào thanh kéo): ← → (Shift = 10%), PageUp/PageDown 10%, Home/End.
 */
(function () {
	'use strict';

	function clamp(v) {
		return Math.max(0, Math.min(100, v));
	}

	function initBa(el) {
		el.classList.add('hv-ba--ready');

		var handle = el.querySelector('.hv-ba__handle'),
			pos    = parseFloat(el.style.getPropertyValue('--hv-ba-pos')) || 50,
			active = null, // pointerId đang kéo
			moved  = false,
			raf    = 0,
			next   = pos;

		/** Ghi vị trí vào CSS — gộp theo requestAnimationFrame để kéo mượt trên máy yếu */
		function set(p) {
			next = clamp(p);
			if (raf) {
				return;
			}
			raf = window.requestAnimationFrame(function () {
				raf = 0;
				pos = next;
				el.style.setProperty('--hv-ba-pos', pos + '%');
				if (handle) {
					var r = Math.round(pos);
					handle.setAttribute('aria-valuenow', r);
					handle.setAttribute('aria-valuetext', r + '%');
				}
			});
		}

		function posFromEvent(e) {
			var rect = el.getBoundingClientRect();
			return rect.width ? (e.clientX - rect.left) / rect.width * 100 : pos;
		}

		function stop() {
			active = null;
			el.classList.remove('is-dragging');
		}

		el.addEventListener('pointerdown', function (e) {
			if (e.pointerType === 'mouse' && e.button !== 0) {
				return; // chỉ chuột trái
			}
			active = e.pointerId;
			moved  = false;
			if (el.setPointerCapture) {
				el.setPointerCapture(e.pointerId); // kéo ra ngoài khung vẫn nhận được move
			}
			if (e.pointerType === 'mouse') {
				e.preventDefault(); // không bôi đen chữ / kéo ảnh
				el.classList.add('is-dragging');
				set(posFromEvent(e));
			}
			// Cảm ứng: chưa đổi vị trí vì có thể người dùng đang định cuộn dọc
		});

		el.addEventListener('pointermove', function (e) {
			if (active !== e.pointerId) {
				return;
			}
			if (!moved) {
				moved = true;
				el.classList.add('is-dragging');
			}
			set(posFromEvent(e));
		});

		el.addEventListener('pointerup', function (e) {
			if (active !== e.pointerId) {
				return;
			}
			if (e.pointerType !== 'mouse' && !moved) {
				set(posFromEvent(e)); // chạm nhẹ → nhảy tới vị trí chạm
			}
			stop();
		});

		// Trình duyệt giành quyền (cuộn dọc) hoặc mất focus
		el.addEventListener('pointercancel', stop);
		el.addEventListener('lostpointercapture', stop);

		if (handle) {
			handle.addEventListener('keydown', function (e) {
				var step = e.shiftKey ? 10 : 1,
					p    = null;

				switch (e.key) {
					case 'ArrowLeft':
					case 'ArrowDown':
						p = pos - step;
						break;
					case 'ArrowRight':
					case 'ArrowUp':
						p = pos + step;
						break;
					case 'PageDown':
						p = pos - 10;
						break;
					case 'PageUp':
						p = pos + 10;
						break;
					case 'Home':
						p = 0;
						break;
					case 'End':
						p = 100;
						break;
				}

				if (p !== null) {
					e.preventDefault();
					pos = clamp(p); // cập nhật ngay để nhấn giữ phím liên tục không bị "đứng" chờ rAF
					set(pos);
				}
			});
		}
	}

	function init() {
		document.querySelectorAll('[data-hv-ba]:not(.hv-ba--ready)').forEach(initBa);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
