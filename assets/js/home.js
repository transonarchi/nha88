/* Trang chủ: ô tìm Dự án ▸ Tòa. Danh sách tòa lấy từ JSON in sẵn trong trang (#nha88-finder). */
(function () {
  'use strict';
  const N = window.Nha88;
  const form = N.$('#finder');
  const data = N.readJson('nha88-finder') || [];
  if (!form) return;

  const selP = N.$('#finder-project', form);
  const selT = N.$('#finder-toa', form);

  function fillTowers() {
    const p = data.find((x) => String(x.id) === selP.value);
    selT.innerHTML = '';
    selT.append(new Option('Tất cả các tòa', ''));
    (p ? p.towers : []).forEach((t) => selT.append(new Option('Tòa ' + t, t)));
    selT.disabled = !p || !p.towers.length;
  }

  selP.addEventListener('change', fillTowers);
  fillTowers();

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const p = data.find((x) => String(x.id) === selP.value);
    if (!p) { selP.focus(); return; }
    const url = new URL(p.url, location.href);
    if (selT.value) url.searchParams.set('toa', selT.value);
    location.href = url.toString();
  });
})();
