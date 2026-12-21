/**
 * Option type: media-gallery
 * - Mở Media Library (lọc ảnh + video), chọn nhiều file
 * - Thêm link ngoài (YouTube, Vimeo…)
 * - Dạng list: trái là thumbnail, phải là ô nhập mô tả của từng ảnh/video
 * - Kéo thả sắp xếp (jQuery UI Sortable), xoá từng mục
 * - Ghi danh sách theo thứ tự vào input hidden dạng JSON:
 *   [{"id":12,"caption":"Phòng khách"},{"url":"https://youtu.be/...","caption":""},{"id":34,"caption":""}]
 * - allow_poster (data-allow-poster="1"): mục video / link có nút "Chọn poster" → thêm "poster": <ID ảnh> vào mỗi dòng
 */
(function ($, _, fwe) {
	'use strict';

	var YT_REGEX = /(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{11})/;

	/** Ảnh đại diện cho link: chỉ YouTube lấy trực tiếp được (giống get_link_thumb() bên PHP) */
	function linkThumb(url) {
		var m = url.match(YT_REGEX);
		return m ? 'https://i.ytimg.com/vi/' + m[1] + '/hqdefault.jpg' : '';
	}

	/** Chỉ chấp nhận URL http/https hợp lệ, trả về URL đã chuẩn hoá hoặc '' */
	function normalizeLink(raw) {
		var u;
		try {
			u = new URL($.trim(raw));
		} catch (e) {
			return '';
		}
		return (u.protocol === 'http:' || u.protocol === 'https:') ? u.href : '';
	}

	/**
	 * Phần media trong ô thumbnail (img / tên miền / video lấy frame giây 0.5) — giống views/view.php.
	 * Dùng cả khi dựng dòng mới lẫn khi đổi / bỏ poster.
	 */
	function mediaHtml(type, thumb, url, name) {
		if (thumb) {
			return '<img src="' + _.escape(thumb) + '" alt="' + _.escape(name) + '"/>';
		}
		if (type === 'image') {
			return '<img src="' + _.escape(url) + '" alt="' + _.escape(name) + '"/>';
		}
		if (type === 'link') {
			return '<span class="fw-mg-host">' + _.escape(name) + '</span>';
		}
		return '<video src="' + _.escape(url) + '#t=0.5" preload="metadata" muted playsinline></video>';
	}

	/**
	 * Markup 1 item — phải giống views/view.php
	 * d: id, type, url, thumb, defaultThumb, name, caption, removeText, captionPlaceholder, captionMax,
	 *    allowPoster, posterId, l10n
	 */
	function itemHtml(d) {
		var isLink     = d.type === 'link',
			label      = isLink ? d.url : d.name,
			hasPoster  = !!d.allowPoster && d.type !== 'image',
			posterId   = parseInt(d.posterId, 10) || 0,
			l10n       = d.l10n || {},
			badge      = '',
			posterAttr = '',
			posterUi   = '';

		if (d.type !== 'image') {
			badge = '<span class="fw-mg-badge dashicons ' + (isLink ? 'dashicons-admin-links' : 'dashicons-controls-play') + '"></span>';
		}

		if (hasPoster) {
			posterAttr = ' data-poster="' + posterId + '"' +
				' data-default-thumb="' + _.escape(d.defaultThumb || '') + '"' +
				' data-src="' + _.escape(d.url) + '"' +
				' data-name="' + _.escape(d.name) + '"';

			posterUi = '<div class="fw-mg-poster">' +
				'<button type="button" class="button button-small fw-mg-poster-set">' + _.escape(posterId ? l10n.poster_change : l10n.poster_set) + '</button>' +
				'<a href="#" class="fw-mg-poster-remove">' + _.escape(l10n.poster_remove || '') + '</a>' +
				(isLink ? '' : '<span class="fw-mg-poster-missing">' + _.escape(l10n.poster_missing || '') + '</span>') +
				'</div>';
		}

		return '<li class="fw-mg-item fw-mg-' + _.escape(d.type) + (hasPoster && posterId ? ' fw-mg-has-poster' : '') + '" ' +
			(isLink ? 'data-url="' + _.escape(d.url) + '"' : 'data-attid="' + parseInt(d.id, 10) + '"') + posterAttr + '>' +
			'<span class="fw-mg-thumb">' + mediaHtml(d.type, d.thumb, d.url, d.name) + badge + '</span>' +
			'<div class="fw-mg-fields">' +
				'<span class="fw-mg-name" title="' + _.escape(label) + '">' + _.escape(label) + '</span>' +
				'<textarea class="fw-mg-caption" rows="3" maxlength="' + parseInt(d.captionMax || 500, 10) + '"' +
					' placeholder="' + _.escape(d.captionPlaceholder || '') + '">' + _.escape(d.caption || '') + '</textarea>' +
				posterUi +
			'</div>' +
			'<a href="#" class="fw-mg-remove dashicons dashicons-no-alt" title="' + _.escape(d.removeText || '') + '"></a>' +
			'</li>';
	}

	/** Dữ liệu hiển thị từ model attachment của wp.media */
	function attachmentToData(att) {
		var type  = att.get('type'), // 'image' | 'video' | 'audio'
			thumb = '',
			sizes, poster;

		if (type === 'image') {
			sizes = att.get('sizes');
			thumb = sizes ? (sizes.thumbnail || sizes.medium || sizes.full).url : att.get('url');
		} else {
			// Video có Featured image → dùng làm poster; icon mặc định của WP (wp-includes) thì bỏ qua
			poster = att.get('thumb') || att.get('image');
			if (poster && poster.src && poster.src.indexOf('/wp-includes/') === -1) {
				thumb = poster.src;
			}
		}

		return {
			id: att.id,
			type: type,
			url: att.get('url'),
			thumb: thumb,
			defaultThumb: thumb, // Featured image của video (nếu có) — hiện lại khi bỏ poster riêng
			name: att.get('filename') || ''
		};
	}

	/** Đọc danh sách từ DOM theo thứ tự hiện tại (kèm mô tả trong ô nhập của từng dòng) */
	function collectRows($list) {
		return $list.children('.fw-mg-item').map(function () {
			var $li = $(this),
				caption = $li.find('.fw-mg-caption').val() || '',
				row = $li.is('[data-url]')
					? { url: $li.attr('data-url'), caption: caption }
					: { id: parseInt($li.attr('data-attid'), 10), caption: caption };

			// Chỉ dòng có data-poster (option bật allow_poster) mới gửi poster
			if ($li.is('[data-poster]')) {
				row.poster = parseInt($li.attr('data-poster'), 10) || 0;
			}

			return row;
		}).get();
	}

	function collectIds($list) {
		return _.compact(_.pluck(collectRows($list), 'id'));
	}

	function getValueForRows(rows) {
		return {
			value: rows.map(function (r) {
				var v = r.url
					? { type: 'link', attachment_id: 0, url: r.url, caption: r.caption }
					: { attachment_id: r.id, caption: r.caption };

				if (typeof r.poster !== 'undefined') {
					v.poster_id = r.poster;
				}

				return v;
			})
		};
	}

	function triggerChange($el, rows) {
		// API fw.options có từ Unyson 2.6+, kiểm tra để không lỗi ở bản cũ
		if (window.fw && fw.options && fw.options.trigger && fw.options.trigger.changeForEl) {
			fw.options.trigger.changeForEl($el, getValueForRows(rows));
		}
	}

	var init = function () {
		var $wrap      = $(this),
			$input     = $wrap.find('> input[type="hidden"]'),
			$list      = $wrap.find('> .fw-mg-items'),
			$btnAdd    = $wrap.find('.fw-mg-add'),
			$btnClear  = $wrap.find('.fw-mg-clear'),
			$count     = $wrap.find('.fw-mg-count'),
			$linkInput = $wrap.find('.fw-mg-link-input'),
			$linkAdd   = $wrap.find('.fw-mg-link-add'),
			$linkError = $wrap.find('.fw-mg-link-error'),
			l10n       = $wrap.data('l10n') || {},         // jQuery tự parse JSON
			types      = $wrap.data('media-types') || ['image', 'video'],
			captionMax = parseInt($wrap.data('caption-max'), 10) || 500,
			allowPoster = String($wrap.data('allow-poster')) === '1',
			frame      = null,
			posterFrame = null,
			$posterLi   = null; // dòng đang chọn poster

		/** Dữ liệu dùng chung khi dựng 1 dòng mới (ngoài các trường riêng của file/link) */
		function newItemData(data) {
			data.removeText         = l10n.remove;
			data.captionPlaceholder = l10n.caption_placeholder;
			data.captionMax         = captionMax;
			data.caption            = '';
			data.allowPoster        = allowPoster;
			data.posterId           = 0;
			data.l10n               = l10n;
			return data;
		}

		/** Đồng bộ: DOM → input hidden + trạng thái nút */
		function sync() {
			var rows = collectRows($list),
				hasAttachments = _.some(rows, function (r) { return !!r.id; });

			$input.val(JSON.stringify(rows)).trigger('change');
			$wrap.toggleClass('empty', !rows.length);
			$btnAdd.text(hasAttachments ? l10n.button_edit : l10n.button_add);
			$count.text(rows.length);

			triggerChange($wrap, rows);
		}

		/* ---------------- Media Library ---------------- */

		function openFrame() {
			if (!frame) {
				frame = wp.media({
					title: l10n.modal_title,
					button: { text: l10n.modal_button },
					library: { type: types },   // ['image','video'] → chỉ hiện ảnh + video
					multiple: 'add'             // click là chọn thêm, không cần giữ Ctrl
				});

				frame.on('ready', function () {
					frame.modal.$el.addClass('fw-option-type-media-gallery-modal');
				});

				// Mở modal: đánh dấu sẵn các file đang có
				frame.on('open', function () {
					var selection = frame.state().get('selection');

					selection.reset();
					collectIds($list).forEach(function (id) {
						var att = wp.media.attachment(id);
						att.fetch();
						selection.add(att);
					});
				});

				// Bấm nút chọn (chỉ tác động lên file Media Library, link giữ nguyên):
				// - File đang có và vẫn được chọn → GIỮ NGUYÊN vị trí đã kéo thả
				// - File bị bỏ chọn → xoá
				// - File mới → thêm vào cuối
				frame.on('select', function () {
					var selection   = frame.state().get('selection'),
						selectedIds = selection.pluck('id'),
						currentIds  = collectIds($list);

					$list.children('.fw-mg-item[data-attid]').each(function () {
						if (selectedIds.indexOf(parseInt($(this).attr('data-attid'), 10)) === -1) {
							$(this).remove();
						}
					});

					selection.each(function (att) {
						if (currentIds.indexOf(att.id) !== -1) { return; }
						if (types.indexOf(att.get('type')) === -1) { return; } // chặn file sai loại (vd. upload PDF)

						$list.append(itemHtml(newItemData(attachmentToData(att))));
					});

					sync();
				});
			}

			frame.open();
		}

		/* ---------------- Link ngoài ---------------- */

		function addLink() {
			var url = normalizeLink($linkInput.val()),
				exists;

			$linkError.text('');

			if (!url) {
				$linkError.text(l10n.link_invalid);
				$linkInput.trigger('focus');
				return;
			}

			exists = _.some(collectRows($list), function (r) { return r.url === url; });
			if (exists) {
				$linkError.text(l10n.link_duplicate);
				return;
			}

			$list.append(itemHtml(newItemData({
				type: 'link',
				url: url,
				thumb: linkThumb(url),
				defaultThumb: linkThumb(url),
				name: new URL(url).hostname
			})));

			$linkInput.val('');
			sync();
		}

		$linkAdd.on('click', function (e) {
			e.preventDefault();
			addLink();
		});

		// Enter trong ô link: thêm link, KHÔNG submit form (modal shortcode / form post)
		$linkInput.on('keydown', function (e) {
			if (e.which === 13) {
				e.preventDefault();
				e.stopPropagation();
				addLink();
			}
		}).on('input', function () {
			$linkError.text('');
		});

		/* ---------------- Các nút khác ---------------- */

		$btnAdd.on('click', function (e) {
			e.preventDefault();
			openFrame();
		});

		$btnClear.on('click', function (e) {
			e.preventDefault();
			$list.empty();
			sync();
		});

		$list.on('click', '.fw-mg-remove', function (e) {
			e.preventDefault();
			$(this).closest('.fw-mg-item').remove();
			sync();
		});

		/* ---------------- Poster riêng cho từng video / link ---------------- */

		/**
		 * Gắn / bỏ poster cho 1 dòng, cập nhật thumbnail + nhãn nút rồi sync().
		 * posterId = 0 → bỏ poster, thumbnail quay về Featured image / ảnh YouTube / frame video.
		 */
		function setPoster($li, posterId, posterUrl) {
			var type = $li.is('[data-url]') ? 'link' : ($li.hasClass('fw-mg-audio') ? 'audio' : 'video'),
				thumb = posterId ? posterUrl : ($li.attr('data-default-thumb') || ''),
				$thumb = $li.find('> .fw-mg-thumb');

			$li.attr('data-poster', posterId).toggleClass('fw-mg-has-poster', !!posterId);
			$thumb.children('img, video, .fw-mg-host').remove();
			$thumb.prepend(mediaHtml(type, thumb, $li.attr('data-src'), $li.attr('data-name') || ''));
			$li.find('.fw-mg-poster-set').text(posterId ? l10n.poster_change : l10n.poster_set);

			sync();
		}

		function openPosterFrame($li) {
			$posterLi = $li;

			if (!posterFrame) {
				posterFrame = wp.media({
					title: l10n.poster_modal_title,
					button: { text: l10n.poster_modal_button },
					library: { type: 'image' },
					multiple: false
				});

				// Mở modal: chọn sẵn poster hiện tại của dòng đang bấm
				posterFrame.on('open', function () {
					var selection = posterFrame.state().get('selection'),
						current   = $posterLi ? parseInt($posterLi.attr('data-poster'), 10) : 0,
						att;

					selection.reset();
					if (current) {
						att = wp.media.attachment(current);
						att.fetch();
						selection.add(att);
					}
				});

				posterFrame.on('select', function () {
					var att = posterFrame.state().get('selection').first(),
						sizes, url;

					if (!att || !$posterLi || att.get('type') !== 'image') {
						return;
					}

					sizes = att.get('sizes');
					url   = sizes ? (sizes.thumbnail || sizes.medium || sizes.full).url : att.get('url');

					setPoster($posterLi, att.id, url);
				});
			}

			posterFrame.open();
		}

		$list.on('click', '.fw-mg-poster-set', function (e) {
			e.preventDefault();
			openPosterFrame($(this).closest('.fw-mg-item'));
		});

		$list.on('click', '.fw-mg-poster-remove', function (e) {
			e.preventDefault();
			setPoster($(this).closest('.fw-mg-item'), 0, '');
		});

		/* ---------------- Mô tả từng ảnh/video ---------------- */

		// Đang gõ: cập nhật ngay input hidden → bấm Lưu liền sau khi gõ vẫn lưu đúng.
		// Rời ô nhập (textarea bắn "change"): đồng bộ đầy đủ + báo Unyson giá trị đã đổi.
		$list.on('input', '.fw-mg-caption', function () {
			$input.val(JSON.stringify(collectRows($list)));
		}).on('change', '.fw-mg-caption', sync);

		$list.sortable({
			items: '> .fw-mg-item',
			placeholder: 'fw-mg-placeholder',
			forcePlaceholderSize: true,
			axis: 'y',
			tolerance: 'pointer',
			// Kéo được ở mọi chỗ trên dòng, TRỪ ô nhập mô tả (để bôi đen chữ, đặt con trỏ bình thường) và nút xoá.
			// Ghi đè "cancel" làm mất danh sách mặc định của jQuery UI nên phải liệt kê lại input/textarea/button…
			cancel: 'a, input, textarea, button, select, option',
			update: sync
		});
	};

	// Unyson bắn event này mỗi khi render options (trang edit, modal shortcode trong page builder…)
	fwe.on('fw:options:init', function (data) {
		data.$elements
			.find('.fw-option-type-media-gallery:not(.fw-option-initialized)')
			.each(init)
			.addClass('fw-option-initialized');
	});

	// Cho API fw.options.getValueForEl() đọc được giá trị (Unyson 2.6+)
	if (window.fw && fw.options && typeof fw.options.register === 'function') {
		fw.options.register('media-gallery', {
			startListeningForChanges: $.noop,
			getValue: function (optionDescriptor) {
				var value = getValueForRows(collectRows($(optionDescriptor.el).find('.fw-mg-items')));
				value.optionDescriptor = optionDescriptor;
				return value;
			}
		});
	}

})(jQuery, _, fwEvents);
