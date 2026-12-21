/**
 * Admin Nhà phố (màn hình sửa bài + danh sách): ô checkbox Số tầng và Phong cách chỉ chọn được 1, hoặc không chọn ô nào.
 * Chỉ là tiện lợi cho người nhập; server vẫn tự ép lại khi lưu (inc/class-townhouse.php).
 */
jQuery(function ($) {
	'use strict';

	// Gắn ở document để vẫn chạy với term mới thêm bằng ajax / Quick Edit
	[
		'#th-floors-box-list input[type="checkbox"]',
		'#taxonomy-townhouse_style input[type="checkbox"]', // metabox Phong cách mặc định của WP (cả tab "All" và "Most Used")
		'.inline-edit-row .townhouse_style-checklist input[type="checkbox"]' // Quick Edit ở danh sách
	].forEach(function (selector) {
		$(document).on('change', selector, function () {
			if (this.checked) {
				$(selector).not(this).prop('checked', false);
			}
		});
	});
});
