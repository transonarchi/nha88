/**
 * Shortcode [hv_process] — chuyển tab "Danh sách" / "Sơ đồ luồng" (chỉ hiện dưới 992px).
 * Chuẩn WAI-ARIA tabs: bấm hoặc phím ← → / Home / End để chuyển; panel ẩn hiện bằng class is-active.
 * Không phụ thuộc jQuery.
 */
(function () {
	'use strict';

	function activate(section, tab, focus) {
		var tabs = section.querySelectorAll('.hv-proc__tab');
		tabs.forEach(function (t) {
			var on = t === tab;
			t.classList.toggle('is-active', on);
			t.setAttribute('aria-selected', on ? 'true' : 'false');
			t.setAttribute('tabindex', on ? '0' : '-1');
			var panel = document.getElementById(t.getAttribute('aria-controls'));
			if (panel) { panel.classList.toggle('is-active', on); }
		});
		if (focus) { tab.focus(); }
	}

	function init(section) {
		if (section.dataset.hvProcReady) { return; }
		section.dataset.hvProcReady = '1';

		var list = section.querySelector('.hv-proc__tabs');
		if (!list) { return; }
		var tabs = Array.prototype.slice.call(list.querySelectorAll('.hv-proc__tab'));

		list.addEventListener('click', function (e) {
			var tab = e.target.closest('.hv-proc__tab');
			if (tab) { activate(section, tab, false); }
		});

		list.addEventListener('keydown', function (e) {
			var i = tabs.indexOf(document.activeElement);
			if (i < 0) { return; }
			var next = null;
			if (e.key === 'ArrowRight') { next = tabs[(i + 1) % tabs.length]; }
			else if (e.key === 'ArrowLeft') { next = tabs[(i - 1 + tabs.length) % tabs.length]; }
			else if (e.key === 'Home') { next = tabs[0]; }
			else if (e.key === 'End') { next = tabs[tabs.length - 1]; }
			if (next) { e.preventDefault(); activate(section, next, true); }
		});
	}

	function boot() {
		document.querySelectorAll('section.hv-proc').forEach(init);
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', boot);
	} else {
		boot();
	}
})();
