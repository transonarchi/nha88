/* Thư viện thiết kế: tự gửi bộ lọc khi đổi dự án / sắp xếp; nút "Bộ lọc" trên điện thoại. */
(function () {
  'use strict';
  const N = window.Nha88;
  const form = N.$('#filters');
  if (!form) return;

  N.$$('[data-auto-submit]').forEach((el) => {
    el.addEventListener('change', () => {
      if (el.name === 'du-an') {
        // Đổi dự án thì bỏ lọc tòa của dự án cũ.
        N.$$('input[name="toa"]', form).forEach((i) => i.remove());
      }
      // Bỏ tham số rỗng cho URL gọn.
      N.$$('input, select', form).forEach((i) => { if (!i.value) i.disabled = true; });
      const sort = N.$('select[name="sap-xep"]');
      if (sort && sort.value === 'moi') sort.disabled = true;
      form.submit();
    });
  });

  const toggle = N.$('.filters-toggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const open = form.classList.toggle('open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
})();
