/*
 * Chi tiết dự án: chuyển tab tòa + lọc nhanh loại căn mà không tải lại trang.
 * Server đã render mọi thẻ (data-toa, data-bed) và đánh dấu tab đang chọn; tab vẫn là link ?toa= khi chưa có JS.
 */
(function () {
  'use strict';
  const N = window.Nha88;
  const root = N.$('[data-towers]');
  if (!root) return;

  const tabs = N.$$('.tab', root);
  const cards = N.$$('.card-design', root);
  const title = N.$('[data-tower-title]', root);
  const chipBox = N.$('[data-bed-chips]', root);
  const notice = N.$('[data-notice-btn]', root);
  const order = (root.dataset.unitOrder || '').split(',');
  const projectName = root.dataset.projectName;
  let tower = (N.$('.tab.active', root) || {}).dataset?.toa || '';
  let bed = '';

  N.setContext({ projectId: root.dataset.projectId, unit: tower });

  const labelOf = (t) => (N.$$('.tab', root).find((x) => x.dataset.toa === t) || {}).dataset?.label || t;

  function renderChips() {
    const beds = new Map();
    cards.forEach((c) => {
      if (c.dataset.toa === tower && c.dataset.bed) {
        beds.set(c.dataset.bed, N.$('.spec span:nth-child(2)', c)?.textContent || c.dataset.bed);
      }
    });
    const list = [...beds.keys()].sort((a, b) => order.indexOf(a) - order.indexOf(b));
    chipBox.innerHTML = '';
    if (list.length < 2) return;
    [['', 'Tất cả'], ...list.map((b) => [b, beds.get(b)])].forEach(([value, label]) => {
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'chip' + (value === bed ? ' active' : '');
      chip.dataset.bed = value;
      chip.textContent = label;
      chipBox.append(chip);
    });
  }

  function renderGrid() {
    let n = 0;
    cards.forEach((c) => {
      const ok = c.dataset.toa === tower && (!bed || c.dataset.bed === bed);
      c.hidden = !ok;
      if (ok) n++;
    });
    title.textContent = labelOf(tower) + ' · ' + n + ' phương án';
    if (notice) notice.dataset.context = projectName + ' – ' + labelOf(tower);
  }

  tabs.forEach((tab) => {
    tab.addEventListener('click', (e) => {
      e.preventDefault();
      tower = tab.dataset.toa;
      bed = '';
      tabs.forEach((t) => {
        t.classList.toggle('active', t === tab);
        t.setAttribute('aria-selected', t === tab ? 'true' : 'false');
      });
      history.replaceState(null, '', tab.href);
      N.setContext({ unit: tower });
      renderChips();
      renderGrid();
    });
  });

  chipBox.addEventListener('click', (e) => {
    const chip = e.target.closest('.chip');
    if (!chip) return;
    bed = chip.dataset.bed;
    N.$$('.chip', chipBox).forEach((c) => c.classList.toggle('active', c === chip));
    renderGrid();
  });
})();
