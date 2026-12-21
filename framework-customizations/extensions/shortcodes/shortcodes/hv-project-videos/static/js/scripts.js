/**
 * Shortcode [hv_project_videos] — Video công trình thực tế
 *  1. Khởi tạo Swiper cho từng khối section[data-hv-pv] (cấu hình đọc từ data-hv-pv).
 *  2. Ảnh YouTube: maxresdefault thiếu thì YouTube trả ảnh xám 120×90 → đổi sang hqdefault.
 *  3. Bấm thẻ → mở <dialog>: YouTube dùng iframe youtube-nocookie, mp4 tải lên dùng <video controls>; cả hai tự phát.
 *     Trong popup có nút trước/sau + phím ← → để chuyển video của cùng khối; slider phía sau trượt theo.
 *     Đóng thì gỡ iframe/video để dừng hẳn.
 *  4. Mỗi video được xem đẩy sự kiện 'hv_video_open' vào dataLayer
 *     (video_source, video_id, video_title, video_trigger) để đo trong GTM / GA4.
 * Không phụ thuộc jQuery.
 */
(function () {
	'use strict';

	var ID_RE = /^[A-Za-z0-9_-]{11}$/;

	/* ---------- 1. Slider ---------- */
	function initSlider(section) {
		var el = section.querySelector('.swiper');
		if (!el || el.swiper || typeof window.Swiper !== 'function') {
			return; // không có Swiper: CSS fallback vẫn cho cuộn ngang bằng tay
		}

		var cfg = {};
		try { cfg = JSON.parse(section.getAttribute('data-hv-pv') || '{}'); } catch (e) {}
		var perView = parseFloat(cfg.perView) || 2.3;

		new window.Swiper(el, {
			slidesPerView: 1,              // mobile: 1 video trọn khung, không lộ thẻ bên cạnh
			spaceBetween: 16,
			loop: !!cfg.loop,
			grabCursor: true,
			watchOverflow: true,           // ít thẻ, không cần trượt → Swiper khoá + ẩn nút
			navigation: {
				prevEl: section.querySelector('.hv-pv__prev'),
				nextEl: section.querySelector('.hv-pv__next')
			},
			a11y: {
				prevSlideMessage: 'Video trước',
				nextSlideMessage: 'Video tiếp theo'
			},
			breakpoints: {
				576: { slidesPerView: 1.6, spaceBetween: 24 },
				992: { slidesPerView: perView, spaceBetween: 32 }
			}
		});
	}

	/* ---------- 2. Ảnh YouTube dự phòng ---------- */
	function checkThumb(img) {
		if (img.dataset.hvChecked) { return; }
		var fallback = img.getAttribute('data-fallback');
		// Ảnh maxres thật rộng 1280px; bản "không tồn tại" rộng 120px (hoặc lỗi tải hẳn)
		if (fallback && img.complete && img.naturalWidth > 0 && img.naturalWidth <= 120) {
			img.dataset.hvChecked = '1';
			img.src = fallback;
		} else if (img.complete && img.naturalWidth > 120) {
			img.dataset.hvChecked = '1';
		}
	}

	function initThumbs(section) {
		section.querySelectorAll('img.hv-pv__img--yt').forEach(function (img) {
			img.addEventListener('load', function () { checkThumb(img); });
			img.addEventListener('error', function () {
				var fallback = img.getAttribute('data-fallback');
				if (fallback && !img.dataset.hvChecked) {
					img.dataset.hvChecked = '1';
					img.src = fallback;
				}
			});
			checkThumb(img); // ảnh có thể đã tải xong trước khi script chạy
		});
	}

	/* ---------- 3. Popup video ---------- */
	// Trạng thái popup: khối đang xem (section), danh sách thẻ theo đúng thứ tự admin, vị trí hiện tại
	var dialog = null, frame = null, els = {};
	var state = { section: null, cards: [], index: 0, loop: false };

	var ICON_PREV = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m15 18-6-6 6-6"/></svg>';
	var ICON_NEXT = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="m9 18 6-6-6-6"/></svg>';

	function getDialog() {
		if (dialog) { return dialog; }

		dialog = document.createElement('dialog');
		dialog.className = 'hv-pv-dialog';
		dialog.setAttribute('aria-label', 'Video');
		dialog.innerHTML =
			'<button type="button" class="hv-pv-dialog__close d-inline-flex align-items-center justify-content-center" aria-label="Đóng video">' +
				'<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M18 6 6 18M6 6l12 12"/></svg>' +
			'</button>' +
			'<div class="hv-pv-dialog__frame"></div>' +
			'<div class="hv-pv-dialog__bar d-flex align-items-center gap-3">' +
				'<button type="button" class="hv-pv-dialog__arrow hv-pv-dialog__prev d-inline-flex align-items-center justify-content-center" aria-label="Video trước">' + ICON_PREV + '</button>' +
				'<div class="hv-pv-dialog__caption flex-grow-1 text-center" aria-live="polite">' +
					'<span class="hv-pv-dialog__title d-block"></span>' +
					'<span class="hv-pv-dialog__count d-block"></span>' +
				'</div>' +
				'<button type="button" class="hv-pv-dialog__arrow hv-pv-dialog__next d-inline-flex align-items-center justify-content-center" aria-label="Video tiếp theo">' + ICON_NEXT + '</button>' +
			'</div>';
		document.body.appendChild(dialog);

		frame = dialog.querySelector('.hv-pv-dialog__frame');
		els.prev = dialog.querySelector('.hv-pv-dialog__prev');
		els.next = dialog.querySelector('.hv-pv-dialog__next');
		els.title = dialog.querySelector('.hv-pv-dialog__title');
		els.count = dialog.querySelector('.hv-pv-dialog__count');

		dialog.querySelector('.hv-pv-dialog__close').addEventListener('click', function () {
			dialog.close();
		});
		els.prev.addEventListener('click', function () { go(-1); });
		els.next.addEventListener('click', function () { go(1); });

		// Phím ← → chuyển video. Bỏ qua khi focus đang ở <video> (phím mũi tên lúc đó là tua video)
		dialog.addEventListener('keydown', function (e) {
			if (e.target && e.target.tagName === 'VIDEO') { return; }
			if (e.key === 'ArrowLeft') { e.preventDefault(); go(-1); }
			else if (e.key === 'ArrowRight') { e.preventDefault(); go(1); }
		});

		// Bấm ra nền tối (ngoài khung video) → đóng
		dialog.addEventListener('click', function (e) {
			if (e.target === dialog) { dialog.close(); }
		});
		// Đóng bằng nút, nền hoặc phím Esc đều đi qua sự kiện 'close'
		dialog.addEventListener('close', function () {
			clearMedia();
			document.documentElement.classList.remove('hv-pv-lock');
			var card = state.cards[state.index];
			if (card) { card.focus({ preventScroll: true }); } // trả focus về thẻ đang xem (slider đã trượt tới đó)
			state.section = null;
			state.cards = [];
		});

		return dialog;
	}

	// Gỡ video đang phát: dừng hẳn, ngắt tải mp4 dở, không chạy ngầm
	function clearMedia() {
		if (!frame) { return; }
		var v = frame.querySelector('video');
		if (v) { v.pause(); v.removeAttribute('src'); v.load(); }
		frame.innerHTML = '';
	}

	// Popup YouTube: iframe youtube-nocookie tự phát
	function buildYouTube(id, title) {
		var iframe = document.createElement('iframe');
		iframe.src = 'https://www.youtube-nocookie.com/embed/' + id + '?autoplay=1&rel=0&modestbranding=1&playsinline=1';
		iframe.title = title || 'Video YouTube';
		iframe.allow = 'autoplay; encrypted-media; picture-in-picture; fullscreen';
		iframe.allowFullscreen = true;
		iframe.referrerPolicy = 'strict-origin-when-cross-origin';
		return iframe;
	}

	// Popup mp4: <video controls> tự phát CÓ tiếng (khách vừa bấm → trình duyệt cho phép);
	// trình duyệt vẫn chặn thì tắt tiếng rồi phát lại, khách tự bật tiếng bằng thanh điều khiển.
	function buildVideo(src, title, dlg) {
		var video = document.createElement('video');
		video.src = src;
		video.controls = true;
		video.autoplay = true;
		video.playsInline = true;
		video.preload = 'auto';
		video.setAttribute('controlsList', 'nodownload');
		if (title) { video.setAttribute('aria-label', title); }
		// Server không có kích thước (link mp4 nhập tay) → đo chiều thật để đổi khung dọc/ngang
		video.addEventListener('loadedmetadata', function () {
			if (video.videoWidth && video.videoHeight) {
				dlg.classList.toggle('hv-pv-dialog--vertical', video.videoHeight > video.videoWidth);
			}
		});
		return video;
	}

	function playVideo(video) {
		var p = video.play();
		if (p && typeof p.catch === 'function') {
			p.catch(function () {
				video.muted = true;
				video.play().catch(function () {});
			});
		}
	}

	// Đọc thông tin video từ thẻ; null nếu dữ liệu không hợp lệ
	function readCard(card) {
		var isUpload = card.getAttribute('data-source') === 'upload';
		var id = card.getAttribute('data-video-id') || '';
		var src = card.getAttribute('data-video-src') || '';
		if (isUpload ? !/^https?:\/\//i.test(src) : !ID_RE.test(id)) { return null; }
		return {
			isUpload: isUpload,
			id: id,
			src: src,
			title: card.getAttribute('data-video-title') || '',
			vertical: card.getAttribute('data-vertical') === '1'
		};
	}

	// Nạp video thứ index của khối đang xem vào popup (dùng cho cả lúc mở và lúc chuyển)
	function loadIndex(index, trigger) {
		var card = state.cards[index];
		var v = card && readCard(card);
		if (!v) { return false; }
		state.index = index;

		clearMedia();
		dialog.classList.toggle('hv-pv-dialog--vertical', v.vertical);
		var media = v.isUpload ? buildVideo(v.src, v.title, dialog) : buildYouTube(v.id, v.title);
		frame.appendChild(media);
		if (v.isUpload) { playVideo(media); }

		updateBar();
		if (trigger === 'popup_nav') { syncSlider(); } // lúc mở từ thẻ thì thẻ đã nằm trong khung nhìn, khỏi trượt

		/* ---------- 4. Đo lường ---------- */
		window.dataLayer = window.dataLayer || [];
		window.dataLayer.push({
			event: 'hv_video_open',
			video_source: v.isUpload ? 'upload' : 'youtube',
			video_id: v.isUpload ? v.src.split('/').pop().split('?')[0] : v.id, // mp4: dùng tên file làm mã
			video_title: v.title,
			video_trigger: trigger // 'card' = bấm thẻ trên trang, 'popup_nav' = chuyển trong popup
		});
		return true;
	}

	// Tên video, số thứ tự, trạng thái nút trước/sau
	function updateBar() {
		var total = state.cards.length;
		var card = state.cards[state.index];
		els.title.textContent = card.getAttribute('data-video-title') || '';
		els.count.textContent = total > 1 ? (state.index + 1) + ' / ' + total : '';
		dialog.classList.toggle('hv-pv-dialog--single', total < 2);
		els.prev.disabled = !state.loop && state.index === 0;
		els.next.disabled = !state.loop && state.index === total - 1;
	}

	// Cho slider phía sau trượt theo, để đóng popup là thấy đúng thẻ vừa xem
	function syncSlider() {
		var sw = state.section && state.section.querySelector('.swiper');
		sw = sw && sw.swiper;
		if (!sw) { return; }
		if (state.loop && typeof sw.slideToLoop === 'function') { sw.slideToLoop(state.index, 0); }
		else { sw.slideTo(state.index, 0); }
	}

	// Chuyển video: dir = -1 (trước) / 1 (sau); bỏ qua thẻ hỏng dữ liệu
	function go(dir) {
		var total = state.cards.length;
		if (total < 2) { return; }
		var i = state.index;
		for (var step = 0; step < total - 1; step++) {
			i += dir;
			if (i < 0 || i >= total) {
				if (!state.loop) { return; }
				i = (i + total) % total;
			}
			if (loadIndex(i, 'popup_nav')) { return; }
		}
	}

	function openVideo(card, section) {
		if (!readCard(card)) { return false; }

		var dlg = getDialog();
		if (typeof dlg.showModal !== 'function') { return false; } // trình duyệt quá cũ → để link mở tab mới

		// Thẻ theo thứ tự admin nhập (data-index), không theo DOM: chế độ lặp vòng Swiper xếp lại DOM
		var cards = Array.prototype.slice.call(section.querySelectorAll('.hv-pv__card'));
		cards.sort(function (a, b) {
			return (+a.getAttribute('data-index') || 0) - (+b.getAttribute('data-index') || 0);
		});
		var cfg = {};
		try { cfg = JSON.parse(section.getAttribute('data-hv-pv') || '{}'); } catch (e) {}

		state.section = section;
		state.cards = cards;
		state.loop = !!cfg.loop;

		document.documentElement.classList.add('hv-pv-lock');
		dlg.showModal(); // mở trước rồi mới gắn video để lệnh play() vẫn nằm trong cú bấm của khách
		return loadIndex(Math.max(0, cards.indexOf(card)), 'card');
	}

	function initCards(section) {
		section.addEventListener('click', function (e) {
			var card = e.target.closest('.hv-pv__card');
			if (!card || !section.contains(card)) { return; }
			// Giữ Ctrl/Cmd/Shift hoặc chuột giữa → để trình duyệt mở link tab mới như thường
			if (e.ctrlKey || e.metaKey || e.shiftKey || e.button === 1) { return; }
			if (openVideo(card, section)) { e.preventDefault(); }
		});
	}

	/* ---------- Khởi động ---------- */
	function init() {
		document.querySelectorAll('section[data-hv-pv]').forEach(function (section) {
			if (section.dataset.hvPvReady) { return; }
			section.dataset.hvPvReady = '1';
			initSlider(section);
			initThumbs(section);
			initCards(section);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
