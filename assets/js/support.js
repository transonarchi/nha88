/* Nút hỗ trợ góc dưới phải: đóng mở bảng nút Zalo, gọi điện, đặt lịch hẹn. */
(function () {
  'use strict';

  const support = document.querySelector('.support');
  if (!support) return;

  const toggle = support.querySelector('.support-toggle');
  const menu = support.querySelector('.support-menu');

  function show(on) {
    menu.hidden = !on;
    toggle.setAttribute('aria-expanded', String(on));
  }

  toggle.addEventListener('click', () => show(menu.hidden));
  menu.addEventListener('click', (e) => { if (e.target.closest('.support-item')) show(false); });
  document.addEventListener('click', (e) => { if (!support.contains(e.target)) show(false); });
  document.addEventListener('keydown', (e) => {
    if (e.key !== 'Escape' || menu.hidden) return;
    show(false);
    toggle.focus();
  });
})();
