/* Báo giá: chọn dự án → tòa, ước tính chi phí = diện tích × đơn giá gói; gửi kèm số liệu vào form. */
(function () {
  'use strict';
  const N = window.Nha88;
  const root = N.$('[data-quote]');
  if (!root) return;

  const data = N.readJson('nha88-finder') || [];
  const selP = N.$('[data-quote-project]', root);
  const selT = N.$('[data-quote-tower]', root);
  const area = N.$('[data-quote-area]', root);
  const result = N.$('[data-quote-result]');
  const note = N.$('[data-quote-note]');
  const form = N.$('.consult-form[data-form="quote"]');

  const num = (n, d) => n.toLocaleString('vi-VN', { maximumFractionDigits: d });
  const money = (n) => (n >= 1e9 ? num(n / 1e9, 2) + ' tỷ' : num(Math.round(n / 1e6), 0) + ' triệu');

  selP.addEventListener('change', () => {
    const p = data.find((x) => String(x.id) === selP.value);
    selT.innerHTML = '';
    selT.append(new Option('Chọn tòa', ''));
    (p ? p.towers : []).forEach((t) => selT.append(new Option(t, t)));
    sync();
  });

  function calc() {
    const a = parseFloat(String(area.value).replace(',', '.')) || 0;
    const pkg = N.$('input[name="pkg"]:checked', root);
    if (!a || !pkg) {
      result.textContent = '—';
      note.textContent = '';
      return '';
    }
    const text = money(a * +pkg.dataset.min) + ' – ' + money(a * +pkg.dataset.max);
    result.textContent = text;
    note.textContent = num(a, 1) + ' m² × ' + pkg.dataset.name;
    return pkg.dataset.name + ', ' + num(a, 1) + ' m²: ' + text;
  }

  function sync() {
    const estimate = calc();
    if (!form) return;
    form.elements.estimate.value = estimate;
    form.elements.project_id.value = /^\d+$/.test(selP.value) ? selP.value : '';
    form.elements.unit.value = selT.value;
    form.elements.context.value = selP.value === 'khac' ? 'Báo giá – dự án khác' : 'Báo giá';
  }

  area.addEventListener('input', sync);
  selT.addEventListener('change', sync);
  root.addEventListener('change', (e) => { if (e.target.name === 'pkg') sync(); });
  sync();
})();
