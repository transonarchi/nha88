/**
 * Modal "BẢNG KHẢO SÁT"
 * HTML + REST API: inc/class-survey-modal.php   (biến cấu hình: window.HVSurvey)
 *
 * Hành vi:
 *  1. Tự mở khi khung nhìn (viewport) chạm tới cuối #site-body (đã cuộn xuống hết nội dung chính).
 *  2. Khách đóng modal (TẮT BẢNG / ESC / bấm nền / bấm CẨM NANG / gửi xong) thì modal không mở lại
 *     trong N phút (cfg.reopenMinutes, chỉnh ở Theme Settings > Bảng khảo sát, mặc định 15). Hết N phút thì
 *     điều kiện cuộn xuống cuối trang lại có hiệu lực.
 *  3. Ô số điện thoại + nút Gửi ẩn; bấm "Nhận tư vấn" mới hiện. Bấm Gửi => ajax REST + reCAPTCHA v3.
 *  4. Nút UPLOAD FILE (khung phải, có thể đang ẩn - cfg.uploadEnabled): chọn file JPG/PNG/PDF (<= cfg.uploadMaxBytes)
 *     => ajax multipart lên REST /survey/upload (có % tiến độ) => xong thì hiện ô số điện thoại + Gửi => REST /survey/upload-submit.
 *  5. Nút CẨM NANG XÂY DỰNG (khung phải): bấm => hiện ngay ô số điện thoại + Gửi (giống lúc upload xong)
 *     => REST /survey/guide-submit (không kèm file).
 *
 * jQuery(function($){...}) = document ready của jQuery: nếu DOM đã sẵn sàng (script bị "Delay JS" nạp muộn)
 * thì chạy ngay, không bị lỡ như window.addEventListener('DOMContentLoaded', ...).
 */
jQuery(function ($) {
	'use strict';

	var cfg = window.HVSurvey;
	if (!cfg) { return; }

	var $modal = $('#modal-survey');
	if (!$modal.length || typeof bootstrap === 'undefined' || !bootstrap.Modal) { return; }

	var $form       = $('#survey-form'),
		$width      = $('#survey-width'),
		$depth      = $('#survey-depth'),
		$style      = $('#survey-style'),
		$phone      = $('#survey-phone'),
		$honeypot   = $('#survey-website'),
		$phoneRow   = $('#survey-phone-row'),
		$btnSuggest = $('#survey-suggest'),
		$btnSubmit  = $('#survey-submit'),
		$message    = $('#survey-message');

	/* ------------------------------------------------------------------
	 * Thời gian chờ sau khi đóng modal
	 *  - hv_sv_closed: cookie PHIÊN (không có expires/max-age) lưu mốc thời gian (ms) được phép mở lại.
	 *    Hai cách để modal hoạt động lại:
	 *      1. Hết thời gian chờ: so sánh Date.now() với mốc lưu trong cookie.
	 *      2. Khách thoát trình duyệt: cookie phiên bị trình duyệt xoá => lần sau vào là modal hoạt động lại.
	 *    JS không bắt được sự kiện "đóng trình duyệt" (beforeunload/pagehide cũng chạy khi chuyển trang,
	 *    không phân biệt được), nên dựa vào cơ chế cookie phiên của trình duyệt.
	 *    Lưu ý: Chrome/Edge bật "Tiếp tục từ nơi bạn đã dừng" sẽ khôi phục cookie phiên; trình duyệt mobile
	 *    hiếm khi thực sự kết thúc phiên => khi đó chỉ còn cách 1 (timeout) có tác dụng.
	 *  - closedUntil: bản sao trong bộ nhớ, dự phòng khi trình duyệt chặn cookie.
	 * Dùng cookie thay vì sessionStorage vì sessionStorage tính riêng từng tab (mở tab mới là modal hiện lại).
	 * ----------------------------------------------------------------*/
	var COOKIE_CLOSED = 'hv_sv_closed',
		REOPEN_MINUTES = parseInt(cfg.reopenMinutes, 10) || 15,
		REOPEN_MS      = REOPEN_MINUTES * 60 * 1000;

	var closedUntil = 0; // mốc thời gian (ms) trước đó modal không được mở lại

	function svGetCookie(name) {
		var m = document.cookie.match(new RegExp('(?:^|; )' + name + '=([^;]*)'));
		return m ? decodeURIComponent(m[1]) : '';
	}

	// Cookie PHIÊN: cố ý KHÔNG đặt expires/max-age để trình duyệt xoá khi thoát.
	// (setCookie() trong main.js luôn có expires nên không dùng được.)
	function svSetSessionCookie(name, value) {
		document.cookie = name + '=' + encodeURIComponent(value) +
			'; path=/; SameSite=Lax' +
			(location.protocol === 'https:' ? '; Secure' : '');
	}

	function markClosed() {
		closedUntil = Date.now() + REOPEN_MS;
		svSetSessionCookie(COOKIE_CLOSED, String(closedUntil));
	}

	/** Đang trong thời gian chờ? */
	function isClosed() {
		var fromCookie = parseInt(svGetCookie(COOKIE_CLOSED), 10) || 0;
		return Date.now() < Math.max(closedUntil, fromCookie);
	}

	/* ------------------------------------------------------------------
	 * Mở modal khi cuộn xuống cuối #site-body
	 * ----------------------------------------------------------------*/
	var modal = new bootstrap.Modal($modal[0]),
		isOpen = false,
		ticking = false,
		BOTTOM_GAP = 150; // px: sai số cho phép (thanh địa chỉ mobile co giãn nên cần chừa)

	/**
	 * Khung nhìn đã chạm cuối #site-body chưa?
	 * Đáy #site-body nằm trên hoặc ngay dưới đáy khung nhìn (cộng sai số) => đã cuộn tới cuối.
	 * Nếu không tìm thấy #site-body (theme con/trang đặc biệt) thì dùng đáy của cả trang.
	 */
	function reachedSiteBodyEnd() {
		var siteBody = document.getElementById('site-body');

		if (siteBody) {
			return siteBody.getBoundingClientRect().bottom <= window.innerHeight + BOTTOM_GAP;
		}

		var fullHeight = Math.max(document.documentElement.scrollHeight, document.body.scrollHeight);
		return (window.scrollY + window.innerHeight) >= (fullHeight - BOTTOM_GAP);
	}

	function maybeOpen() {
		ticking = false;

		// wp_localize_script đổi mọi giá trị thành chuỗi: '0' là truthy nên phải so sánh tường minh
		if (String(cfg.preview) === '1' || isOpen || isClosed()) { return; }
		if ($('body').hasClass('modal-open')) { return; } // đang có modal khác, không chen ngang

		// Chỉ mở khi khách thực sự cuộn xuống (scrollY > 0), không mở ngay lúc tải trang
		if (window.scrollY > 0 && reachedSiteBodyEnd()) {
			modal.show();
		}
	}

	window.addEventListener('scroll', function () {
		if (!ticking) {
			ticking = true;
			window.requestAnimationFrame(maybeOpen);
		}
	}, { passive: true }); // passive: không chặn cuộn mượt trên mobile

	// Kiểm tra ngay 1 lần: khi bật "Delay JS", script chỉ chạy sau tương tác đầu tiên - lúc đó khách
	// có thể đã ở cuối trang rồi và sẽ không có thêm sự kiện scroll nào nữa.
	maybeOpen();

	// Bootstrap 5 phát sự kiện DOM thường; jQuery .on() vẫn bắt được
	$modal
		.on('shown.bs.modal', function () { isOpen = true; })
		// Mọi cách đóng (TẮT BẢNG, ESC, bấm nền) đều đi qua sự kiện này
		.on('hidden.bs.modal', function () {
			isOpen = false;
			markClosed();
		});

	/* ------------------------------------------------------------------
	 * Form
	 * ----------------------------------------------------------------*/
	function showPhoneRow() {
		if ($phoneRow.prop('hidden')) {
			$phoneRow.prop('hidden', false);
			$btnSuggest.attr('aria-expanded', 'true');
		}
		$phone.trigger('focus');
	}

	$btnSuggest.on('click', showPhoneRow);

	/** Ghi thông báo vào 1 ô .survey-message. type: 'success' | 'error' | '' (chữ trắng, dùng cho tiến độ). */
	/**
	 * Giá trị ô honeypot (#survey-website). Luôn trả chuỗi: thiếu ô trong DOM thì .val() = undefined,
	 * FormData sẽ gửi thành chữ "undefined" => server tưởng bot điền honeypot, bỏ qua file khách tải lên.
	 */
	function honeypotVal() {
		var v = $honeypot.val();
		return typeof v === 'string' ? v : '';
	}

	function setMsg($el, text, type) {
		$el
			.text(text || '')
			.removeClass('is-success is-error')
			.addClass(text && type ? 'is-' + type : '');
	}

	function setMessage(text, type) {
		setMsg($message, text, type);
	}

	/**
	 * Lấy token reCAPTCHA v3 rồi gọi callback(token). Không có reCAPTCHA (chưa cài khoá / script lỗi) => token rỗng,
	 * server tự quyết định (Common::recaptcha_verify).
	 * Cùng cách main.js đang làm với form đặt mua (grecaptcha có stub lazy load ở Assets::recaptcha_script).
	 */
	function withRecaptcha(action, callback) {
		if (cfg.sitekey && typeof grecaptcha != 'undefined') {
			grecaptcha.ready(function () {
				grecaptcha.execute(cfg.sitekey, { action: action }).then(callback, function () {
					callback('');
				});
			});
		} else {
			callback('');
		}
	}

	/** Thông báo lỗi từ response: handle_* trả {code, msg}; lỗi của WP REST trả {message}; nginx 413 trả HTML. */
	function failDetail(xhr) {
		if (xhr && xhr.status === 413) { return tooLargeText(); }
		var data = (xhr && xhr.responseJSON) || {};
		return data.msg || data.message || '';
	}

	/** Giống sanitize_phone_number() phía PHP: 10 số, bắt đầu bằng 0 (chấp nhận +84 / 84). */
	function normalizePhone(value) {
		var p = String(value).replace(/\D/g, '').replace(/^84/, '0');
		return /^0\d{9}$/.test(p) ? p : '';
	}

	/** Thông báo "Vui lòng chọn ..." lấy từ dòng nhãn đầu tiên của ô chọn (đổi được ở Theme Settings). */
	function selectMessage($select) {
		return 'Vui lòng chọn ' + $select.find('option').first().text().toLowerCase() + '.';
	}

	function validate() {
		var fields = [
			[$width, $width.val() !== '', selectMessage($width)],
			[$depth, $depth.val() !== '', selectMessage($depth)],
			[$style, $style.val() !== '', selectMessage($style)],
			[$phone, normalizePhone($phone.val()) !== '', 'Số điện thoại không hợp lệ.']
		], firstError = '';

		$.each(fields, function (i, f) {
			var valid = f[1];
			f[0].toggleClass('is-invalid', !valid);
			if (!valid && !firstError) {
				firstError = f[2];
				f[0].trigger('focus');
			}
		});

		return firstError;
	}

	$form.on('input change', '.survey-input', function () {
		$(this).removeClass('is-invalid');
	});

	var ajax_survey = null;

	function submit_survey(token) {
		ajax_survey = $.ajax({
			url: cfg.endpoint,
			type: 'POST',
			dataType: 'json',
			contentType: 'application/json; charset=UTF-8',
			data: JSON.stringify({
				width: $width.val(),
				depth: $depth.val(),
				style: $style.val(),
				phone: normalizePhone($phone.val()),
				website: honeypotVal(), // honeypot
				url: window.location.href,
				token: token || ''
			})
		}).done(function (res) {
			if (res && res.code === 1) {
				setMessage(cfg.successText, 'success');
				$form[0].reset();
				markClosed(); // gửi xong thì chờ N phút rồi mới được mở lại
				$btnSubmit.prop('disabled', true); // giữ khoá để tránh gửi trùng
			} else {
				setMessage(cfg.errorText + (res && res.msg ? ' - ' + res.msg : ''), 'error');
				$btnSubmit.prop('disabled', false);
			}
		}).fail(function (xhr) {
			var detail = failDetail(xhr);
			setMessage(cfg.errorText + (detail ? ' - ' + detail : ''), 'error');
			$btnSubmit.prop('disabled', false);
		}).always(function () {
			ajax_survey = null;
			$btnSubmit.removeClass('is-loading');
		});
	}

	$form.on('submit', function (e) {
		e.preventDefault();

		if (ajax_survey !== null || $btnSubmit.hasClass('is-loading')) { return false; }

		// Enter khi ô điện thoại còn ẩn: hiện ô điện thoại thay vì gửi
		if ($phoneRow.prop('hidden')) {
			showPhoneRow();
			return false;
		}

		setMessage('', '');

		var err = validate();
		if (err) {
			setMessage(err, 'error');
			return false;
		}

		$btnSubmit.prop('disabled', true).addClass('is-loading');

		withRecaptcha(cfg.action, submit_survey);

		return false;
	});

	/* ------------------------------------------------------------------
	 * UPLOAD FILE (khung phải)
	 * ----------------------------------------------------------------*/
	var $upForm      = $('#survey-upload-form'),
		$file        = $('#survey-file'),
		$btnUpload   = $('#survey-upload'),
		$btnGuide    = $('#survey-guide'),
		$upPhoneRow  = $('#survey-upload-phone-row'),
		$upPhone     = $('#survey-upload-phone'),
		$upSubmit    = $('#survey-upload-submit'),
		$upMessage   = $('#survey-upload-message');

	// Nút UPLOAD FILE ẩn thì không có #survey-file: các .on() bên dưới gắn vào tập rỗng, không lỗi.
	// Chỉ dừng khi không có nút nào dùng ô số điện thoại của khung phải.
	if (!$upForm.length || (!$file.length && !$btnGuide.length)) { return; }

	var UP_MAX   = parseInt(cfg.uploadMaxBytes, 10) || 100 * 1024 * 1024,
		UP_EXTS  = $.isArray(cfg.uploadExts) && cfg.uploadExts.length ? cfg.uploadExts : ['jpg', 'jpeg', 'png', 'pdf'],
		fileToken = '',   // token server trả về sau khi tải lên xong; rỗng = chưa có file hợp lệ
		guideOn   = $btnGuide.length > 0, // bật Cẩm nang => gửi số khi chưa có file đi theo Cẩm nang
		ajax_upload = null,
		ajax_upsend = null;

	function formatMB(bytes) {
		return Math.floor(bytes / 1024 / 1024) + 'MB';
	}

	function tooLargeText() {
		// Đọc thẳng cfg (không dùng UP_MAX) vì failDetail() của form khảo sát cũng gọi hàm này
		return 'File vượt quá dung lượng cho phép (tối đa ' + formatMB(parseInt(cfg.uploadMaxBytes, 10) || 100 * 1024 * 1024) + ').';
	}

	function extsText() {
		return $.grep(UP_EXTS, function (e) { return e !== 'jpeg'; }).join(', ').toUpperCase();
	}

	/** Kiểm tra trước khi gửi: đuôi file + dung lượng. Server vẫn kiểm tra lại (đọc nội dung file thật). */
	function checkFile(f) {
		var ext = (f.name.split('.').pop() || '').toLowerCase();
		if ($.inArray(ext, UP_EXTS) === -1) { return 'Chỉ nhận file ' + extsText() + '.'; }
		if (f.size <= 0) { return 'File rỗng.'; }
		if (f.size > UP_MAX) { return tooLargeText(); }
		return '';
	}

	function setUploading(on) {
		$btnUpload.prop('disabled', on).toggleClass('is-loading', on);
		$upSubmit.prop('disabled', on);
	}

	// Ô số điện thoại + Gửi luôn hiện sẵn (PHP không còn render thuộc tính hidden).
	// #survey-guide giờ là nhãn chế độ, không bấm được => không gắn sự kiện click.
	// Lời nhắn Cẩm nang (nếu có cấu hình) hiện ngay từ đầu.
	if (guideOn && cfg.guidePromptText) {
		setMsg($upMessage, cfg.guidePromptText, '');
	}

	// Bấm UPLOAD FILE => mở hộp chọn file
	$btnUpload.on('click', function () {
		if (ajax_upload !== null || ajax_upsend !== null) { return; }
		$file.val(''); // chọn lại đúng file cũ vẫn phát sinh sự kiện change
		$file.trigger('click');
	});

	$file.on('change', function () {
		var f = this.files && this.files[0];
		if (!f) { return; }

		var err = checkFile(f);
		if (err) {
			setMsg($upMessage, err, 'error');
			return;
		}

		// Chọn file mới => bỏ file cũ (nếu có), khách phải chờ file mới tải xong mới gửi số được
		fileToken = '';
		setUploading(true);
		setMsg($upMessage, 'Đang tải lên 0%', '');

		withRecaptcha(cfg.uploadAction, function (token) {
			var fd = new FormData();
			fd.append('file', f);
			fd.append('website', honeypotVal()); // honeypot dùng chung với form khảo sát
			fd.append('token', token || '');

			ajax_upload = $.ajax({
				url: cfg.uploadEndpoint,
				type: 'POST',
				dataType: 'json',
				data: fd,
				processData: false, // FormData giữ nguyên, trình duyệt tự đặt multipart boundary
				contentType: false,
				xhr: function () {
					var x = $.ajaxSettings.xhr();
					if (x.upload) {
						x.upload.addEventListener('progress', function (e) {
							if (e.lengthComputable) {
								// 99% tối đa: 100% chỉ hiện khi server xử lý xong (kiểm tra file, lưu đĩa)
								setMsg($upMessage, 'Đang tải lên ' + Math.min(99, Math.floor(e.loaded / e.total * 100)) + '%', '');
							}
						});
					}
					return x;
				}
			}).done(function (res) {
				if (res && res.code === 1 && res.file) {
					fileToken = res.file;
					setMsg($upMessage, 'Đã tải lên: ' + (res.name || f.name) + '. Vui lòng để lại số điện thoại.', 'success');
					$upPhone.trigger('focus');
				} else {
					setMsg($upMessage, cfg.errorText + (res && res.msg ? ' - ' + res.msg : ''), 'error');
				}
			}).fail(function (xhr) {
				var detail = failDetail(xhr);
				setMsg($upMessage, cfg.errorText + (detail ? ' - ' + detail : ''), 'error');
			}).always(function () {
				ajax_upload = null;
				setUploading(false);
			});
		});
	});

	$upPhone.on('input', function () {
		$(this).removeClass('is-invalid');
	});

	// Bấm Gửi (hoặc Enter trong ô số điện thoại) - hoạt động như nút Gửi của NHẬN TƯ VẤN
	$upForm.on('submit', function (e) {
		e.preventDefault();

		if (ajax_upload !== null || ajax_upsend !== null) { return false; }

		// Đã có file => gửi kèm file; chưa có file => gửi theo Cẩm nang (nếu Cẩm nang đang bật)
		var isGuide = !fileToken && guideOn;

		if (!isGuide && !fileToken) {
			setMsg($upMessage, 'Vui lòng tải file lên trước.', 'error');
			return false;
		}

		var phone = normalizePhone($upPhone.val());
		$upPhone.toggleClass('is-invalid', !phone);
		if (!phone) {
			setMsg($upMessage, 'Số điện thoại không hợp lệ.', 'error');
			$upPhone.trigger('focus');
			return false;
		}

		setMsg($upMessage, '', '');
		$upSubmit.prop('disabled', true).addClass('is-loading');
		$btnUpload.prop('disabled', true);

		withRecaptcha(cfg.action, function (token) {
			var payload = {
				phone: phone,
				website: honeypotVal(),
				url: window.location.href,
				token: token || ''
			};
			if (!isGuide) { payload.file = fileToken; }

			ajax_upsend = $.ajax({
				// Cẩm nang: gửi số không kèm file; Upload: gửi số kèm file token
				url: isGuide ? cfg.guideSubmitEndpoint : cfg.uploadSubmitEndpoint,
				type: 'POST',
				dataType: 'json',
				contentType: 'application/json; charset=UTF-8',
				data: JSON.stringify(payload)
			}).done(function (res) {
				if (res && res.code === 1) {
					setMsg($upMessage, cfg.successText, 'success');
					$upPhone.val('');
					fileToken = ''; // muốn gửi thêm thì tải file khác
					markClosed();   // gửi xong thì chờ N phút rồi mới được mở lại (giống form khảo sát)
					$upSubmit.prop('disabled', true); // giữ khoá để tránh gửi trùng
				} else {
					setMsg($upMessage, cfg.errorText + (res && res.msg ? ' - ' + res.msg : ''), 'error');
					$upSubmit.prop('disabled', false);
				}
			}).fail(function (xhr) {
				var detail = failDetail(xhr);
				setMsg($upMessage, cfg.errorText + (detail ? ' - ' + detail : ''), 'error');
				$upSubmit.prop('disabled', false);
			}).always(function () {
				ajax_upsend = null;
				$upSubmit.removeClass('is-loading');
				$btnUpload.prop('disabled', false);
			});
		});

		return false;
	});
});
