/*
 * Chi tiết thiết kế: ảnh lớn theo phòng, ảnh nhỏ, trước/sau, mở PhotoSwipe 5 cho toàn bộ ảnh.
 * Dữ liệu ảnh đọc từ các thẻ <a> trong .thumbs (data-room, data-mid, data-pswp-width/height).
 */
(function () {
  'use strict';
  const N = window.Nha88;
  const root = N.$('[data-gallery]');
  const aside = N.$('.aside-card');

  if (aside) {
    N.setContext({ projectId: aside.dataset.projectId, unit: aside.dataset.unit, designId: aside.dataset.designId });
  }
  if (!root) return;

  const img = N.$('[data-gallery-img]', root);
  const counter = N.$('[data-gallery-counter]', root);
  const items = N.$$('[data-gallery-thumbs] a', root);
  const tabs = N.$$('.room-tabs .tab', root);
  let room = '0';
  let index = 0; // vị trí trong toàn bộ ảnh

  const inRoom = () => items.filter((a) => a.dataset.room === room);

  function show(i) {
    const item = items[i];
    if (!item) return;
    index = i;
    room = item.dataset.room;
    img.src = item.dataset.mid;
    img.removeAttribute('srcset');
    counter.textContent = item.dataset.roomName + ' · ' + item.dataset.roomPos;
    items.forEach((a) => {
      a.classList.toggle('active', a === item);
      a.hidden = a.dataset.room !== room;
    });
    tabs.forEach((t) => {
      t.classList.toggle('active', t.dataset.room === room);
      t.setAttribute('aria-selected', t.dataset.room === room ? 'true' : 'false');
    });
  }

  function step(delta) {
    const list = inRoom();
    const pos = list.indexOf(items[index]);
    show(items.indexOf(list[(pos + delta + list.length) % list.length]));
  }

  tabs.forEach((tab) => tab.addEventListener('click', () => {
    show(items.findIndex((a) => a.dataset.room === tab.dataset.room));
  }));

  items.forEach((a, i) => a.addEventListener('click', (e) => { e.preventDefault(); show(i); }));

  const prev = N.$('[data-gallery-prev]', root);
  const next = N.$('[data-gallery-next]', root);
  if (prev) prev.addEventListener('click', (e) => { e.stopPropagation(); step(-1); });
  if (next) next.addEventListener('click', (e) => { e.stopPropagation(); step(1); });

  N.$('[data-gallery-main]', root).addEventListener('click', (e) => {
    if (e.target.closest('button') || !window.PhotoSwipe || !items.length) return;
    const pswp = new window.PhotoSwipe({
      dataSource: items.map((a) => ({ src: a.href, width: +a.dataset.pswpWidth || 1600, height: +a.dataset.pswpHeight || 1067, alt: a.dataset.roomName })),
      index,
      bgOpacity: 0.94,
      showHideAnimationType: 'fade',
      closeTitle: 'Đóng', zoomTitle: 'Phóng to', arrowPrevTitle: 'Ảnh trước', arrowNextTitle: 'Ảnh sau', errorMsg: 'Không tải được ảnh',
    });
    pswp.on('change', () => show(pswp.currIndex));
    pswp.init();
  });

  document.addEventListener('keydown', (e) => {
    if (document.querySelector('.pswp') || e.target.closest('input, textarea, select')) return;
    if (e.key === 'ArrowLeft') step(-1);
    if (e.key === 'ArrowRight') step(1);
  });
})();
