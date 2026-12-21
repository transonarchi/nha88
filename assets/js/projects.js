/* Danh sách dự án: lọc khu vực + tìm tên tức thì (không tải lại trang). */
(function () {
  'use strict';
  const N = window.Nha88;
  const root = N.$('[data-project-list]');
  if (!root) return;

  const cards = N.$$('.card-project', root);
  const search = N.$('[data-project-search]', root);
  const count = N.$('[data-project-count]', root);
  const empty = N.$('[data-project-empty]', root);
  const chips = N.$('[data-region-chips]', root);
  let region = (N.$('.chip.active', chips || root) || {}).dataset?.region || '';
  let q = '';

  const norm = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');

  function render() {
    let n = 0;
    cards.forEach((card) => {
      const ok = (!region || card.dataset.region === region) && (!q || norm(card.dataset.name).includes(q));
      card.hidden = !ok;
      if (ok) n++;
    });
    count.textContent = n + ' dự án';
    empty.hidden = n > 0;
  }

  if (chips) {
    chips.addEventListener('click', (e) => {
      const chip = e.target.closest('.chip');
      if (!chip) return;
      e.preventDefault();
      region = chip.dataset.region;
      N.$$('.chip', chips).forEach((c) => c.classList.toggle('active', c === chip));
      history.replaceState(null, '', chip.href);
      render();
    });
  }
  search.addEventListener('input', () => { q = norm(search.value.trim()); render(); });
})();
