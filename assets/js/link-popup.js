/**
 * Popup "LINK ĐIỀU HƯỚNG"
 * HTML: inc/class-link-popup.php   (biến cấu hình: window.HVLinkPopup)
 *
 * Hành vi:
 *  1. Tự mở khi khách vào trang (khác Bảng khảo sát: không chờ cuộn cuối trang), sau cfg.delaySeconds giây
 *     (0 = mở luôn). Hết giờ chờ thì kiểm tra lại điều kiện: trong lúc chờ khách có thể đã mở modal khác
 *     (Bảng khảo sát) hoặc tab khác đã đóng popup (cookie dùng chung giữa các tab).
 *  2. Khách đóng popup (TẮT BẢNG / ESC / bấm nền) HOẶC bấm 1 link trong popup thì popup không mở lại
 *     trong N phút (cfg.reopenMinutes, Theme Settings > Popup link điều hướng, mặc định 15).
 *     Bấm link phải tính là "đã đóng": khách chuyển trang thì sự kiện hidden.bs.modal không kịp chạy,
 *     nếu không ghi mốc thì trang kế tiếp (nếu cũng được chọn) sẽ bật popup lại ngay.
 *
 * Phiên (giống survey-modal.js, cookie riêng nên đóng popup này không ảnh hưởng Bảng khảo sát):
 *  - hv_lp_closed: cookie PHIÊN (không expires/max-age) lưu mốc thời gian (ms) được phép mở lại.
 *    Hết thời gian chờ HOẶC khách thoát trình duyệt (cookie phiên bị xoá) => popup hoạt động lại.
 *    Lưu ý: Chrome/Edge "Tiếp tục từ nơi bạn đã dừng" khôi phục cookie phiên; mobile hiếm khi kết thúc phiên
 *    => khi đó chỉ còn cơ chế hết thời gian chờ.
 *  - closedUntil: bản sao trong bộ nhớ, dự phòng khi trình duyệt chặn cookie.
 *  - Dùng cookie thay vì sessionStorage vì sessionStorage tính riêng từng tab.
 *
 * jQuery(function($){...}): DOM đã sẵn sàng (script bị "Delay JS" nạp muộn) thì chạy ngay.
 */
jQuery(function ($) {
	'use strict';

	var cfg = window.HVLinkPopup;
	if (!cfg) { return; }

	var $modal = $('#modal-link-popup');
	if (!$modal.length || typeof bootstrap === 'undefined' || !bootstrap.Modal) { return; }

	var COOKIE_CLOSED = 'hv_lp_closed',
		REOPEN_MS     = (parseInt(cfg.reopenMinutes, 10) || 15) * 60 * 1000,
		closedUntil   = 0;

	function lpGetCookie(name) {
		var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
		return m ? decodeURIComponent(m[1]) : '';
	}

	// Cookie PHIÊN: cố ý KHÔNG đặt expires/max-age để trình duyệt xoá khi thoát.
	function lpSetSessionCookie(name, value) {
		document.cookie = name + '=' + encodeURIComponent(value) +
			'; path=/; SameSite=Lax' +
			(location.protocol === 'https:' ? '; Secure' : '');
	}

	function markClosed() {
		closedUntil = Date.now() + REOPEN_MS;
		lpSetSessionCookie(COOKIE_CLOSED, String(closedUntil));
	}

	function isClosed() {
		var fromCookie = parseInt(lpGetCookie(COOKIE_CLOSED), 10) || 0;
		return Date.now() < Math.max(closedUntil, fromCookie);
	}

	var modal = new bootstrap.Modal($modal[0]);

	$modal
		// Mọi cách đóng (TẮT BẢNG, ESC, bấm nền) đều đi qua sự kiện này
		.on('hidden.bs.modal', markClosed)
		// Bấm link: ghi mốc trước khi trình duyệt rời trang (link tab mới thì đóng popup luôn cho gọn)
		.on('click', '.hv-lm__item', function () {
			markClosed();
			if (this.target === '_blank') { modal.hide(); }
		});

	// wp_localize_script đổi mọi giá trị thành chuỗi: '0' là truthy nên phải so sánh tường minh
	if (String(cfg.preview) === '1') { return; }

	function maybeOpen() {
		if (isClosed()) { return; }
		if ($('body').hasClass('modal-open')) { return; } // đang có modal khác, không chen ngang
		modal.show();
	}

	var delayMs = Math.max(0, parseInt(cfg.delaySeconds, 10) || 0) * 1000;

	if (delayMs > 0) {
		window.setTimeout(maybeOpen, delayMs);
	} else {
		maybeOpen();
	}
});
