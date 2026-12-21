/**
 * Shortcode [category_posts_side_tabs]
 *
 * Lưới trong mỗi tab là loop của theme (Isotope + Owl + hiệu ứng parallax khởi tạo ở assets/js/main.js).
 * Cách xử lý giống [category_posts_tabs] (xem static/js/scripts.js của shortcode đó).
 *
 * VẤN ĐỀ: main.js khởi tạo lúc tải trang. Khi đó tab ẩn có display:none → width = 0 → mọi card chồng
 * ở (0,0). Đợi tab hiện rồi mới layout thì card "bay" từ góc về chỗ, chồng thêm fade của Bootstrap
 * và hiệu ứng trượt .parallax-content → animation rất xấu.
 *
 * CÁCH XỬ LÝ (chỉ cho LẦN ĐẦU mở mỗi tab):
 *  1. Bắt 'show.bs.tab' (trước khi Bootstrap đổi tab) → preventDefault() để chặn lại.
 *  2. Cho pane đích "hiện tàng hình" (display:block + visibility:hidden, absolute) để đo được width.
 *  3. Layout tức thì: tắt transition Isotope, refresh Owl, bật sẵn trạng thái parallax đã hiện.
 *  4. Đợi ảnh tải (tối đa MAX_WAIT ms) → layout lại lần cuối → gỡ trạng thái đo.
 *  5. Gọi lại Tab.show() → Bootstrap fade-in một layout đã hoàn chỉnh.
 * Các lần mở sau pane đã đúng layout nên để Bootstrap chạy bình thường.
 */
(function ($) {
	'use strict';

	var MAX_WAIT = 1200;           // ms – không để người dùng chờ quá lâu nếu ảnh chậm
	var READY    = 'hvCpstReady';  // data-hv-cpst-ready="1" trên pane đã layout xong
	var PILL     = 'hv-cpst__pill';

	// Lưới masonry của mọi loại bài (khớp danh sách Isotope khởi tạo trong assets/js/main.js)
	var MASONRY = [
		'.posts-masonry', '.interiors-masonry', '.interior_parts-masonry', '.constructions-masonry',
		'.portfolios-masonry', '.giuongs-masonry', '.banans-masonry', '.furnitures-masonry',
		'.projects-masonry', '.cprojects-masonry'
	].join(', ');
	var pending = null;            // pane đang chuẩn bị (để huỷ nếu người dùng bấm tab khác)

	/** Layout tức thì (không animation) cho mọi masonry + carousel trong pane */
	function layoutInstant(pane) {
		var $pane = $(pane);

		$pane.find('.owl-carousel.owl-loaded').trigger('refresh.owl.carousel');

		$pane.find(MASONRY).each(function () {
			var $grid = $(this);
			var iso = $grid.data('isotope');
			if (!iso) return;

			var oldDuration = iso.options.transitionDuration;
			iso.options.transitionDuration = 0; // Outlayer: duration 0 → đặt vị trí thẳng, không transition
			$grid.isotope('layout');
			iso.options.transitionDuration = oldDuration;
		});
	}

	/** Bật sẵn trạng thái "đã hiện" của hiệu ứng parallax (main.js) để card không trượt khi tab hiện */
	function settleParallax(pane) {
		$(pane).find('.parallax-content, [data-parallax]').addClass('is-show');
	}

	/** Chờ ảnh trong pane tải xong, có giới hạn thời gian */
	function waitImages(pane, done) {
		var finished = false;
		function finish() {
			if (finished) return;
			finished = true;
			done();
		}

		setTimeout(finish, MAX_WAIT);

		if ($.fn.imagesLoaded) {
			$(pane).imagesLoaded().always(finish);
		} else {
			finish();
		}
	}

	function prepareAndShow(button, pane) {
		pending = pane;

		pane.classList.add('hv-cpst__pane--measuring', 'hv-cpst__pane--no-anim');
		button.classList.add('hv-cpst__pill--loading');
		settleParallax(pane);

		// 1 frame để trình duyệt áp dụng display:block trước khi đo
		window.requestAnimationFrame(function () {
			layoutInstant(pane); // layout ngay theo width thật (ảnh WP có width/height nên đã giữ chỗ)

			waitImages(pane, function () {
				button.classList.remove('hv-cpst__pill--loading');

				// Người dùng đã bấm sang tab khác trong lúc chờ → bỏ, lần sau mở lại sẽ chuẩn bị lại
				if (pending !== pane) {
					pane.classList.remove('hv-cpst__pane--measuring', 'hv-cpst__pane--no-anim');
					return;
				}
				pending = null;

				layoutInstant(pane); // lần cuối, sau khi ảnh lazy đã có kích thước thật
				pane.classList.remove('hv-cpst__pane--measuring');
				pane.dataset[READY] = '1';

				if (window.bootstrap && window.bootstrap.Tab) {
					window.bootstrap.Tab.getOrCreateInstance(button).show();
				}

				// Gỡ chặn transition sau khi fade của Bootstrap đã bắt đầu
				setTimeout(function () {
					pane.classList.remove('hv-cpst__pane--no-anim');
				}, 400);
			});
		});
	}

	// Pane đang active lúc tải trang đã được main.js layout đúng
	$(function () {
		$('.hv-cpst__pane.active').each(function () {
			this.dataset[READY] = '1';
		});
	});

	// Dùng addEventListener thuần (Bootstrap 5 phát native event, bubbles: true)
	document.addEventListener('show.bs.tab', function (e) {
		var button = e.target;
		if (!button.classList || !button.classList.contains(PILL)) return;

		var pane = document.querySelector(button.getAttribute('data-bs-target'));
		if (!pane) return;

		if (pane.dataset[READY] === '1') {
			pending = null; // bấm sang tab đã sẵn sàng → huỷ tab đang chuẩn bị (nếu có)
			return;         // để Bootstrap chuyển tab bình thường
		}

		e.preventDefault();
		if (pending === pane) return; // đang chuẩn bị đúng tab này rồi (bấm liên tục)

		prepareAndShow(button, pane);
	});

	// Sau khi tab hiện: ảnh lazy ở xa phía dưới (chưa kịp tải trong MAX_WAIT) tải xong thì layout lại
	document.addEventListener('shown.bs.tab', function (e) {
		var button = e.target;
		if (!button.classList || !button.classList.contains(PILL)) return;

		var pane = document.querySelector(button.getAttribute('data-bs-target'));
		if (!pane || !$.fn.imagesLoaded) return;

		$(pane).find(MASONRY).each(function () {
			var $grid = $(this);
			if (!$grid.data('isotope')) return;
			$grid.imagesLoaded(function () {
				$grid.isotope('layout');
			});
		});
	});
})(jQuery);
