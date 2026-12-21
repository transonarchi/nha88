/**
 * Shortcode [hv_gallery]
 * - Masonry (WordPress core, v4.2.2) xếp lưới cột Bootstrap 5
 * - PhotoSwipe 5 (UMD): ảnh, video MP4, iframe YouTube/Vimeo
 *
 * Phụ thuộc (đã khai báo trong static.php): window.Masonry, window.PhotoSwipe, window.PhotoSwipeLightbox
 */
(function () {
	'use strict';

	var TYPE_VIDEO = 'hv-video',
		TYPE_EMBED = 'hv-embed',
		HIDDEN     = 'd-none', // class Bootstrap; PHP cũng gán d-none cho item của các trang ẩn
		VISIBLE    = '.hv-gallery__col:not(.' + HIDDEN + ')';

	/**
	 * Thumbnail video KHÔNG có poster phải tải chính file video để lấy khung hình → rất nặng.
	 * Chỉ gán src khi video sắp cuộn tới (cách màn hình 300px), không tải ngay lúc mở trang.
	 * Trình duyệt quá cũ không có IntersectionObserver → gán luôn như trước.
	 */
	var thumbObserver = 'IntersectionObserver' in window
		? new IntersectionObserver(function (entries) {
			entries.forEach(function (entry) {
				if (!entry.isIntersecting) {
					return;
				}
				var v = entry.target;
				thumbObserver.unobserve(v);
				// Item có thể vừa bị ẩn do chuyển trang trước khi callback chạy → để lần hiện sau gán
				if (!v.src && !v.closest('.' + HIDDEN)) {
					v.src = v.getAttribute('data-hv-thumb-src');
				}
			});
		}, { rootMargin: '300px 0px' })
		: null;

	/** Theo dõi / gán src cho thumbnail video (không poster) của các item đang hiện */
	function loadVisibleVideoThumbs(grid) {
		grid.querySelectorAll(VISIBLE + ' video[data-hv-thumb-src]:not([src])').forEach(function (v) {
			if (thumbObserver) {
				thumbObserver.observe(v); // observe() lặp lại trên cùng phần tử không tạo bản trùng
			} else {
				v.src = v.getAttribute('data-hv-thumb-src');
			}
		});
	}

	/* ================================================================
	 * MASONRY
	 * ================================================================ */
	function initMasonry(grid) {
		if (typeof window.Masonry === 'undefined') {
			return null; // không có Masonry → vẫn hiển thị dạng lưới Bootstrap bình thường
		}

		var msnry = new window.Masonry(grid, {
			// Chỉ xếp item đang hiện. Item display:none có kích thước 0 → nếu đưa vào sẽ làm sai độ rộng cột.
			itemSelector: VISIBLE,
			percentPosition: true,   // cột theo %, khớp với col-* của Bootstrap
			transitionDuration: 0
		});

		// Mỗi item đã có aspect-ratio nên layout đúng ngay từ đầu.
		// Vẫn layout lại khi ảnh/video tải xong để chắc chắn (vd. font, ảnh lỗi…).
		var timer;
		function relayout() {
			clearTimeout(timer);
			timer = setTimeout(function () { msnry.layout(); }, 60);
		}

		grid.querySelectorAll('img').forEach(function (img) {
			if (!img.complete) {
				img.addEventListener('load', relayout, { once: true });
				img.addEventListener('error', relayout, { once: true });
			}
		});
		grid.querySelectorAll('video').forEach(function (v) {
			v.addEventListener('loadedmetadata', relayout, { once: true });
		});
		window.addEventListener('load', relayout, { once: true });

		return msnry;
	}

	/* ================================================================
	 * NÚT "XEM THÊM"
	 * Mọi item đã có sẵn trong DOM (PHP in ra), item chưa hiện mang class d-none.
	 * Mỗi lần bấm: bỏ d-none cho perPage item kế tiếp → Masonry xếp thêm vào cuối,
	 * lightbox tự lướt được cả các item vừa hiện (vì children = VISIBLE).
	 * ================================================================ */
	function initLoadMore(grid, msnry) {
		var perPage = parseInt(grid.getAttribute('data-per-page'), 10) || 0,
			wrap    = grid.parentNode.querySelector('.hv-gallery__more'),
			btn     = wrap ? wrap.querySelector('.hv-gallery__more-btn') : null,
			status  = grid.parentNode.querySelector('.hv-gallery__more-status'),
			cols    = Array.prototype.slice.call(grid.querySelectorAll('.hv-gallery__col'));

		if (!perPage || !btn || cols.length <= perPage) {
			return;
		}

		var shown       = perPage, // PHP đã hiện sẵn perPage item đầu
			statusLabel = btn.getAttribute('data-l10n-status') || '%1$d / %2$d';

		wrap.hidden = false;

		btn.addEventListener('click', function () {
			var next = cols.slice(shown, shown + perPage);

			next.forEach(function (col) {
				col.classList.remove(HIDDEN);
			});
			shown += next.length;

			loadVisibleVideoThumbs(grid);

			if (msnry) {
				// appended(): chỉ tính vị trí cho các item mới, item cũ đứng yên
				msnry.appended(next);
			}

			if (status) {
				status.textContent = statusLabel.replace('%1$d', shown).replace('%2$d', cols.length);
			}

			if (shown >= cols.length) {
				wrap.hidden = true;
				// Nút biến mất → chuyển focus vào item mới đầu tiên để người dùng bàn phím không bị "lạc" về đầu trang
				var first = next[0] && next[0].querySelector('.hv-gallery__item');
				if (first) {
					first.focus({ preventScroll: true });
				}
			}
		});
	}

	/* ================================================================
	 * MÔ TẢ ẢNH/VIDEO TRÊN MÀN HÌNH CẢM ỨNG
	 * Desktop: CSS :hover lo hết. Điện thoại không có hover nên:
	 *  - Chạm lần 1 vào item CÓ mô tả  → hiện mô tả (thêm class .is-caption-open), CHƯA mở lightbox
	 *  - Chạm lần 2 vào chính item đó  → mở lightbox như bình thường
	 *  - Chạm chỗ khác                 → ẩn mô tả đang mở
	 * Item không có mô tả: chạm 1 lần mở lightbox như cũ.
	 * Muốn chạm 1 lần là mở lightbox ngay (mô tả chỉ hiện ở desktop): bỏ lời gọi initCaptionTouch() trong init().
	 * ================================================================ */
	var CAPTION_OPEN = 'is-caption-open';

	/** Click này có phải do ngón tay / bút chạm không? (chuột và bàn phím → false) */
	function isTouchClick(e) {
		if (e.pointerType) {
			return e.pointerType === 'touch' || e.pointerType === 'pen';
		}
		// Trình duyệt cũ không có pointerType trên sự kiện click: đoán theo thiết bị không có hover
		return !!(window.matchMedia && window.matchMedia('(hover: none)').matches);
	}

	function initCaptionTouch(grid) {
		function closeAll(except) {
			grid.querySelectorAll('.' + CAPTION_OPEN).forEach(function (el) {
				if (el !== except) {
					el.classList.remove(CAPTION_OPEN);
				}
			});
		}

		// Pha CAPTURE trên grid: chạy TRƯỚC listener của PhotoSwipe (PhotoSwipe nghe ở pha bubble trên chính grid),
		// nên stopPropagation() ở đây chặn được việc mở lightbox ở lần chạm đầu.
		grid.addEventListener('click', function (e) {
			var item = e.target.closest ? e.target.closest('.hv-gallery__item') : null;

			if (!item || !grid.contains(item)) {
				return;
			}

			// Item không có mô tả, hoặc không phải thao tác chạm → để lightbox xử lý như cũ
			if (!item.hasAttribute('data-hv-caption') || !isTouchClick(e)) {
				closeAll();
				return;
			}

			// Mô tả đang hiện → đây là lần chạm thứ 2 → cho lightbox mở
			if (item.classList.contains(CAPTION_OPEN)) {
				return;
			}

			e.preventDefault();   // không điều hướng theo href (fallback khi JS lỗi)
			e.stopPropagation();  // không cho PhotoSwipe nhận click này
			closeAll(item);
			item.classList.add(CAPTION_OPEN);
		}, true);

		// Chạm ra ngoài item (khoảng trống giữa các ảnh, phần còn lại của trang) → ẩn mô tả
		document.addEventListener('click', function (e) {
			if (!e.target.closest || !e.target.closest('.hv-gallery__item')) {
				closeAll();
			}
		});
	}

	/* ================================================================
	 * PHOTOSWIPE
	 * ================================================================ */

	/** Thêm autoplay=1 vào URL iframe (người dùng vừa click nên trình duyệt cho phép phát) */
	function withAutoplay(src) {
		try {
			var u = new URL(src, window.location.href);
			u.searchParams.set('autoplay', '1');
			return u.toString();
		} catch (e) {
			return src;
		}
	}

	/** Phát nội dung của slide đang xem. Gọi nhiều lần cũng không sao. */
	function playContent(content) {
		if (!content || !content.element) {
			return;
		}

		if (content.type === TYPE_VIDEO) {
			var video = content.element.querySelector('video');
			if (video && video.paused) {
				var p = video.play();
				if (p && typeof p.catch === 'function') {
					p.catch(function () { /* trình duyệt chặn autoplay → người xem tự bấm play */ });
				}
			}
		} else if (content.type === TYPE_EMBED && !content.element.querySelector('iframe')) {
			// Chỉ tạo iframe khi slide được xem → không tải YouTube/Vimeo của các slide khác
			var iframe = document.createElement('iframe');
			iframe.className = 'd-block w-100 h-100 border-0';
			iframe.src = withAutoplay(content.data.hvSrc);
			iframe.allow = 'autoplay; fullscreen; picture-in-picture; encrypted-media';
			iframe.allowFullscreen = true;
			iframe.setAttribute('frameborder', '0');
			iframe.title = content.data.alt || 'Video';
			content.element.appendChild(iframe);
		}
	}

	/** Dừng nội dung khi rời slide / đóng lightbox */
	function stopContent(content) {
		if (!content || !content.element) {
			return;
		}

		if (content.type === TYPE_VIDEO) {
			var video = content.element.querySelector('video');
			if (video) {
				video.pause();
			}
		} else if (content.type === TYPE_EMBED) {
			content.element.innerHTML = ''; // gỡ iframe = dừng hẳn video YouTube/Vimeo
		}
	}

	function initLightbox(grid) {
		if (typeof window.PhotoSwipeLightbox === 'undefined' || typeof window.PhotoSwipe === 'undefined') {
			return; // thiếu thư viện → click link sẽ mở thẳng file ảnh/video (fallback)
		}

		var lightbox = new window.PhotoSwipeLightbox({
			gallery: grid,
			// Chỉ các item đang hiện (lướt trong những gì đã tải, gồm cả item vừa "Xem thêm").
			// Item "link" (không nhúng được) không có data-pswp-width → mở tab mới.
			children: VISIBLE + ' a[data-pswp-width]',
			pswpModule: window.PhotoSwipe,
			bgOpacity: 0.95,
			// Mặc định PhotoSwipe đóng khi click vào slide không zoom được (video, iframe) → tắt
			clickToCloseNonZoomable: false,
			wheelToZoom: true
		});

		// Đọc URL video / iframe từ data-hv-src của thẻ <a>
		lightbox.addFilter('domItemData', function (itemData, element, linkEl) {
			if (linkEl && linkEl.dataset.hvSrc) {
				itemData.hvSrc = linkEl.dataset.hvSrc;
			}
			if (!itemData.alt && linkEl) {
				itemData.alt = linkEl.getAttribute('aria-label') || '';
			}
			return itemData;
		});

		// Tạo phần tử cho slide video / iframe (thay cho <img> mặc định)
		lightbox.on('contentLoad', function (e) {
			var content = e.content;

			if (content.type !== TYPE_VIDEO && content.type !== TYPE_EMBED) {
				return;
			}

			e.preventDefault();

			var wrap = document.createElement('div');
			// bg-black: nền đen sau video/iframe. KHÔNG gán w-100/h-100 (có !important) cho wrap:
			// PhotoSwipe tự đặt kích thước vừa khung nhìn bằng style inline, !important sẽ đè mất.
			wrap.className = 'hv-pswp-media bg-black hv-pswp-media--' + (content.type === TYPE_VIDEO ? 'video' : 'embed');

			if (content.type === TYPE_VIDEO) {
				var video = document.createElement('video');
				video.className = 'd-block w-100 h-100 object-fit-contain';
				video.src = content.data.hvSrc;
				video.controls = true;
				video.playsInline = true;
				video.preload = 'metadata';
				if (content.data.msrc) {
					video.poster = content.data.msrc;
				}
				wrap.appendChild(video);
			}

			// Không để PhotoSwipe "bắt" thao tác trên thanh điều khiển video (tua, âm lượng…).
			// Đổi lại: trên slide video không vuốt được, dùng nút mũi tên / phím ← → để chuyển.
			wrap.addEventListener('pointerdown', function (ev) {
				ev.stopPropagation();
			});

			content.element = wrap;
		});

		lightbox.on('contentActivate', function (e) {
			playContent(e.content);
		});

		lightbox.on('contentDeactivate', function (e) {
			stopContent(e.content);
		});

		lightbox.on('close', function () {
			var pswp = lightbox.pswp;
			if (pswp && pswp.currSlide) {
				stopContent(pswp.currSlide.content);
			}
		});

		lightbox.init();
	}

	/* ================================================================
	 * INIT
	 * ================================================================ */
	function init() {
		document.querySelectorAll('[data-hv-gallery]:not(.hv-gallery--ready)').forEach(function (grid) {
			grid.classList.add('hv-gallery--ready');
			loadVisibleVideoThumbs(grid);
			var msnry = initMasonry(grid);
			initLoadMore(grid, msnry);
			initCaptionTouch(grid);
			initLightbox(grid);
		});
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
