/**
 * Danh sách Nhà phố: lọc lại (không tải lại trang) và nút "Xem thêm".
 * PHP: inc/class-townhouse-list.php (REST GET theme-api/v1/townhouses/list), CSS: assets/css/townhouse-list.css
 *
 * Mỗi khối [data-th-list] có data-config + data-sig (do server ký, gửi lại nguyên văn), data-page, data-pages.
 * Thanh lọc là <form method="get"> thật: JS tắt thì bấm nút "Lọc" vẫn chạy (server render lại).
 */
(function () {
	'use strict';

	var cfg = window.HVTownhouseList || {};
	if (!cfg.endpoint || !window.fetch || !window.URLSearchParams) {
		return;
	}

	document.documentElement.classList.add('th-js');

	function init(root) {
		if (root.getAttribute('data-th-ready')) {
			return;
		}
		root.setAttribute('data-th-ready', '1');

		var grid = root.querySelector('.th-list__grid');
		var form = root.querySelector('[data-th-filter]');
		var more = root.querySelector('.th-list__more');
		var moreBtn = root.querySelector('.th-list__more-btn');
		var empty = root.querySelector('.th-list__empty');
		var status = root.querySelector('.th-list__status');
		var reset = root.querySelector('.th-filter__reset');
		var urlSync = root.getAttribute('data-url-sync') === '1';
		var controller = null;
		var timer = null;

		var state = {
			page: parseInt(root.getAttribute('data-page'), 10) || 1,
			pages: parseInt(root.getAttribute('data-pages'), 10) || 1
		};

		function filterParams() {
			var params = new URLSearchParams();
			if (!form) {
				return params;
			}
			new FormData(form).forEach(function (value, key) {
				if (value !== '') {
					params.append(key, value);
				}
			});
			return params;
		}

		function sortIsDefault() {
			var sort = form && form.elements.th_sort;
			return !sort || sort.selectedIndex === findDefaultSort(sort);
		}

		function hasFilter(params) {
			var active = !sortIsDefault();
			params.forEach(function (value, key) {
				if (key !== 'th_sort') {
					active = true;
				}
			});
			return active;
		}

		function setStatus(text) {
			if (status) {
				status.textContent = text;
			}
		}

		function updateMore() {
			if (!more) {
				return;
			}
			var visible = state.page < state.pages;
			more.hidden = !visible;
			var bar = more.querySelector('.loaded-bar');
			var cur = more.querySelector('.loaded-page');
			var total = more.querySelector('.loaded-pages');
			if (bar) {
				bar.style.width = (state.pages > 0 ? (100 * state.page / state.pages) : 100) + '%';
			}
			if (cur) {
				cur.textContent = state.page;
			}
			if (total) {
				total.textContent = state.pages;
			}
		}

		function syncUrl(params) {
			if (!urlSync || !window.history || !history.replaceState) {
				return;
			}
			var clean = new URLSearchParams(params.toString());
			if (sortIsDefault()) {
				clean.delete('th_sort'); // giữ URL gọn khi chưa đổi sắp xếp
			}
			var qs = clean.toString();
			history.replaceState(null, '', location.pathname + (qs ? '?' + qs : '') + location.hash);
		}

		/**
		 * @param {number}  page    Trang cần lấy
		 * @param {boolean} replace true: thay toàn bộ lưới (đổi lọc), false: nối thêm (Xem thêm)
		 */
		function load(page, replace) {
			if (controller) {
				controller.abort();
			}
			controller = window.AbortController ? new AbortController() : null;

			var filters = filterParams();
			var query = new URLSearchParams(filters.toString());
			query.set('config', root.getAttribute('data-config'));
			query.set('sig', root.getAttribute('data-sig'));
			query.set('page', page);

			root.setAttribute('aria-busy', 'true');
			if (moreBtn) {
				moreBtn.disabled = true;
			}

			return fetch(cfg.endpoint + '?' + query.toString(), {
				credentials: 'same-origin',
				signal: controller ? controller.signal : undefined
			}).then(function (res) {
				if (!res.ok) {
					throw new Error('HTTP ' + res.status);
				}
				return res.json();
			}).then(function (data) {
				if (!data || data.code !== 1) {
					throw new Error('Bad response');
				}

				if (replace) {
					grid.innerHTML = data.html;
				} else {
					grid.insertAdjacentHTML('beforeend', data.html);
				}

				state.page = data.page;
				state.pages = data.pages;
				root.setAttribute('data-page', state.page);
				root.setAttribute('data-pages', state.pages);

				if (empty) {
					empty.hidden = grid.children.length > 0;
				}
				if (reset) {
					reset.hidden = !hasFilter(filters);
				}
				updateMore();

				if (replace) {
					syncUrl(filters);
					setStatus(grid.children.length > 0 ? cfg.loadedText : cfg.emptyText);
				}
			}).catch(function (err) {
				if (err && err.name === 'AbortError') {
					return;
				}
				setStatus(cfg.errorText || '');
				if (empty && replace) {
					empty.textContent = cfg.errorText || '';
					empty.hidden = false;
				}
			}).then(function () {
				root.removeAttribute('aria-busy');
				if (moreBtn) {
					moreBtn.disabled = false;
				}
			});
		}

		function reload() {
			clearTimeout(timer);
			timer = setTimeout(function () {
				load(1, true);
			}, 120);
		}

		if (form) {
			form.addEventListener('change', reload);
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				reload();
			});
		}

		if (reset) {
			reset.addEventListener('click', function (e) {
				if (!form) {
					return;
				}
				e.preventDefault();
				form.reset();
				// form.reset() trả về giá trị server in sẵn (có thể đang là lọc từ URL) => bỏ chọn thủ công
				Array.prototype.forEach.call(form.elements, function (el) {
					if (el.type === 'checkbox') {
						el.checked = false;
					} else if (el.type === 'radio') {
						el.checked = el.value === '';
					} else if (el.tagName === 'SELECT') {
						el.selectedIndex = el.name === 'th_sort' ? findDefaultSort(el) : 0;
					}
				});
				load(1, true);
			});
		}

		function findDefaultSort(select) {
			// Mặc định sắp xếp của khối = option server đánh dấu khi chưa có lựa chọn của khách: lấy từ data-config
			var def = 'newest';
			try {
				def = JSON.parse(root.getAttribute('data-config')).orderby || 'newest';
			} catch (e) { /* giữ mặc định */ }
			for (var i = 0; i < select.options.length; i++) {
				if (select.options[i].value === def) {
					return i;
				}
			}
			return 0;
		}

		if (moreBtn) {
			moreBtn.addEventListener('click', function () {
				if (state.page < state.pages) {
					load(state.page + 1, false);
				}
			});
		}
	}

	function boot() {
		Array.prototype.forEach.call(document.querySelectorAll('[data-th-list]'), init);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
