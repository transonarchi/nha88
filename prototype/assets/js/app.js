/*
 * Bản dựng tĩnh hai trang: Trang chủ (index.html) và Trang dự án (du-an.html?du-an=slug).
 * Trên WordPress, HTML do server in ra; JS chỉ lọc tức thì, đổi nội dung cột phải và mở popup.
 */
(function () {
  'use strict';
  const S = window.SITE;
  const $ = (sel, el) => (el || document).querySelector(sel);
  const $$ = (sel, el) => Array.from((el || document).querySelectorAll(sel));
  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
  const norm = (s) => s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/đ/g, 'd');
  const param = (k) => new URLSearchParams(location.search).get(k) || '';
  const vnd = (n) => n.toLocaleString('vi-VN') + ' ₫';
  const tel = S.brand.hotline.replace(/\s/g, '');

  /* Ghi tham số lên đường dẫn để gửi link được; bỏ qua nếu trình duyệt chặn. */
  function setUrl(values) {
    const q = new URLSearchParams(location.search);
    Object.entries(values).forEach(([k, v]) => (v ? q.set(k, v) : q.delete(k)));
    try { history.replaceState(null, '', location.pathname + (q.size ? '?' + q : '')); } catch (e) { /* khung xem thử không cho đổi URL */ }
  }

  /* ---------- Đầu trang, chân trang, popup đăng ký ---------- */
  document.body.insertAdjacentHTML('afterbegin', `
    <header class="site-header"><a href="index.html">${esc(S.brand.name)}</a></header>`);
  document.body.insertAdjacentHTML('beforeend', `
    <footer class="site-footer">
      <div class="container footer-grid">
        <div><a class="logo" href="index.html" aria-label="${esc(S.brand.name)}"><b>HV</b><span>HOME VIỆT</span></a></div>
        <div><h2>${esc(S.brand.name)}</h2>${S.brand.info.map((t) => `<p>${esc(t)}</p>`).join('')}</div>
        <div><h2>Liên hệ</h2><p>Email: <a href="mailto:${S.brand.email}">${S.brand.email}</a></p><p>SĐT: <a href="tel:${tel}">${S.brand.hotline}</a></p></div>
        <div><h2>Bản đồ</h2>
          <div class="map" role="img" aria-label="Vị trí bản đồ Google">
            <svg viewBox="0 0 300 170" preserveAspectRatio="xMidYMid slice" aria-hidden="true"><rect width="300" height="170" fill="#262a2c"/><path d="M190 0h110v62q-60 24-110-14z" fill="#20372b"/><path d="M0 128q90-30 160 6t140-10v46H0z" fill="#1c3140"/><g stroke="#454a4d" fill="none"><path stroke-width="9" d="M0 52 300 92M112 0 88 170"/><path stroke-width="4" d="M0 96 300 24M196 0 224 170M40 0 22 170M0 20 180 44"/></g><path d="M150 44a17 17 0 0 0-17 17c0 13 17 30 17 30s17-17 17-30a17 17 0 0 0-17-17z" fill="#bc9b78"/><circle cx="150" cy="61" r="6" fill="#111"/></svg>
            <span>Bản đồ Google nhúng tại đây</span>
          </div>
        </div>
      </div>
      <p class="container footer-note">Bản dựng giao diện. Tên tòa, giá và hình ảnh chỉ để minh họa.</p>
    </footer>
    <div class="mobile-bar"><a href="tel:${tel}">Gọi ngay</a><a href="https://zalo.me/${S.brand.zalo}" target="_blank" rel="noopener">Chat Zalo</a></div>
    <dialog class="popup" id="dang-ky" aria-labelledby="dang-ky-title">
      <button class="popup-close" type="button" aria-label="Đóng">×</button>
      <form novalidate>
        <h2 id="dang-ky-title">Đăng ký thi công</h2>
        <p class="context"></p>
        <label for="f-name">Họ tên</label><input class="input" id="f-name" name="name" autocomplete="name">
        <label for="f-phone">Số điện thoại *</label><input class="input" id="f-phone" name="phone" type="tel" autocomplete="tel" aria-describedby="f-error">
        <p class="error" id="f-error" role="alert"></p>
        <label for="f-note">Nội dung cần tư vấn</label><textarea class="input" id="f-note" name="note" rows="3"></textarea>
        <button class="btn" type="submit">Gửi đăng ký</button>
      </form>
      <p class="done" hidden>Bản dựng giao diện nên chưa gửi đi đâu. Trên web thật, khách sẽ thấy lời xác nhận tại đây.</p>
    </dialog>
    <dialog class="popup popup-video" id="video" aria-label="Xem video">
      <button class="popup-close" type="button" aria-label="Đóng">×</button>
      <div class="player"></div>
    </dialog>`);

  $$('dialog').forEach((d) => d.addEventListener('click', (e) => { if (e.target === d || e.target.closest('.popup-close')) d.close(); }));

  const form = $('#dang-ky form');
  function openForm(unit, style, project) {
    form.reset(); form.hidden = false;
    $('#dang-ky .done').hidden = true; $('#f-error').textContent = '';
    $('.context', form).innerHTML = `Loại căn hộ: <b>${esc(unit)}</b><br>Phong cách: <b>${esc(style)}</b><br>Dự án: <b>${esc(project)}</b>`;
    $('#dang-ky').showModal();
    form.phone.focus();
  }
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    if (!/^(0|\+?84)\d{9}$/.test(form.phone.value.replace(/[\s.-]/g, ''))) {
      $('#f-error').textContent = 'Số điện thoại chưa đúng, ví dụ 0912 345 678.';
      form.phone.focus();
      return;
    }
    form.hidden = true; $('#dang-ky .done').hidden = false;
  });

  function pager(el, total, page, go) {
    el.hidden = total < 2;
    el.innerHTML = Array.from({ length: total }, (_, i) => `<button type="button" data-p="${i + 1}"${i + 1 === page ? ' aria-current="page"' : ''}>${i + 1}</button>`).join('');
    el.onclick = (e) => { const b = e.target.closest('button'); if (b) { go(+b.dataset.p); scrollTo({ top: 0 }); } };
  }

  /* ---------- Trang chủ ---------- */
  function home() {
    const input = $('#tim');
    let page = Math.max(1, parseInt(param('trang'), 10) || 1);
    input.value = param('tim');
    $('.search').addEventListener('submit', (e) => e.preventDefault());

    function render() {
      const words = norm(input.value).split(/\s+/).filter(Boolean);
      const found = S.projects.filter((p) => words.every((w) => norm(p.name).includes(w)));
      const total = Math.ceil(found.length / S.projectsPerPage);
      page = Math.min(page, total || 1);
      $('.count').textContent = words.length ? `${found.length} dự án phù hợp` : `${found.length} dự án`;
      $('.projects').innerHTML = found.slice((page - 1) * S.projectsPerPage, page * S.projectsPerPage).map((p) => `
        <a class="project" href="du-an.html?du-an=${p.slug}" data-slug="${p.slug}"><img src="${p.img}" alt="" width="1200" height="900" loading="lazy"><span>${esc(p.name)}</span></a>`).join('')
        || '<p class="empty">Không tìm thấy dự án nào. Anh/chị thử gõ tên khác.</p>';
      pager($('.pager'), total, page, (n) => { page = n; render(); });
      setUrl({ tim: input.value.trim(), trang: page > 1 ? page : '' });
    }
    input.addEventListener('input', () => { page = 1; render(); });
    $('.projects').addEventListener('click', (e) => {
      const a = e.target.closest('a');
      if (a) try { sessionStorage.setItem('du-an', a.dataset.slug); } catch (err) { /* không bắt buộc */ }
    });
    render();
  }

  /* ---------- Trang dự án ---------- */
  function project() {
    let slug = param('du-an');
    try { slug = slug || sessionStorage.getItem('du-an'); } catch (e) { /* không bắt buộc */ }
    const p = S.projects.find((x) => x.slug === slug) || S.projects[0];
    let page = Math.max(1, parseInt(param('trang'), 10) || 1);
    document.title = `${p.name} | Nội thất Home Việt`;
    $('h1').textContent = p.name;

    function render() {
      const total = Math.ceil(S.units.length / S.unitsPerPage);
      page = Math.min(page, total);
      $('.units').replaceChildren(...S.units.slice((page - 1) * S.unitsPerPage, page * S.unitsPerPage).map((u) => unitBlock(u, p)));
      pager($('.pager'), total, page, (n) => { page = n; render(); });
      setUrl({ trang: page > 1 ? page : '' });
    }
    render();
  }

  /* Slider cuộn ngang 2 dòng (tối đa 3 mục thì 1 dòng). Cuộn thật của trình duyệt nên vuốt được trên điện thoại. */
  function slider(items) {
    return `<div class="slider">
      <div class="track${items.length > 3 ? '' : ' one-row'}" tabindex="0">${items.join('')}</div>
      <button type="button" class="arrow prev" data-dir="-1" aria-label="Ảnh trước" hidden>‹</button>
      <button type="button" class="arrow next" data-dir="1" aria-label="Ảnh sau" hidden>›</button>
    </div>`;
  }
  const gallery = (images, alt) => slider(images.map((src, i) => `
      <button type="button" data-zoom="${i}" aria-label="Phóng to ảnh ${i + 1}"><img src="${src}" alt="${esc(alt)} ${i + 1}" width="1200" height="900" loading="lazy"></button>`));
  function bindSlider(root) {
    const track = $('.track', root);
    if (!track) return;
    const [prev, next] = $$('.arrow', root);
    const update = () => {
      prev.hidden = track.scrollLeft < 4;
      next.hidden = track.scrollLeft + track.clientWidth > track.scrollWidth - 4;
    };
    track.addEventListener('scroll', update, { passive: true });
    new ResizeObserver(update).observe(track);
    [prev, next].forEach((b) => b.addEventListener('click', () => track.scrollBy({ left: b.dataset.dir * track.clientWidth, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' })));
  }

  /* So sánh mặt bằng: kéo ở bất kỳ đâu trên ảnh, hoặc dùng phím mũi tên trên thanh kéo. */
  const compare = (plan, name) => `
    <div class="compare" style="--ratio:${plan.size[0] / plan.size[1]}">
      <img src="${plan.after}" alt="Mặt bằng thiết kế ${esc(name)}" draggable="false">
      <img class="before" src="${plan.before}" alt="Mặt bằng hiện trạng ${esc(name)}" draggable="false">
      <span class="tag">Hiện trạng</span><span class="tag right">Thiết kế</span>
      <input type="range" min="0" max="100" value="50" aria-label="Kéo để so sánh hiện trạng và thiết kế">
      <span class="handle" aria-hidden="true"></span>
    </div>
    <div class="compare-foot"><button type="button" class="pill" data-zoom="1">Xem ảnh lớn</button></div>`;
  function bindCompare(root) {
    const box = $('.compare', root);
    if (!box) return;
    const range = $('input', box);
    const set = (v) => { range.value = v; box.style.setProperty('--x', range.value + '%'); };
    const move = (e) => { const r = box.getBoundingClientRect(); set(((e.clientX - r.left) / r.width) * 100); };
    range.addEventListener('input', () => set(range.value));
    box.addEventListener('pointerdown', (e) => { if (e.button) return; box.setPointerCapture(e.pointerId); move(e); });
    box.addEventListener('pointermove', (e) => { if (box.hasPointerCapture(e.pointerId)) move(e); });
  }
  const estimate = (title, e) => `<div class="estimate"><h3>${title}</h3><p class="price">${vnd(e.price)}</p><ul>${e.items.map((t) => `<li>${esc(t)}</li>`).join('')}</ul></div>`;

  /* Nội dung của một phương án (loại căn + phong cách): chỉ gồm phần có dữ liệu. */
  function panels(u, o) {
    const name = `${u.name} ${o.name}`;
    const list = [{ label: 'Ảnh', images: o.images, html: gallery(o.images, name) }];
    if (o.plan) list.push({ label: 'Mặt bằng', images: [u.current, o.plan], size: u.planSize, html: compare({ before: u.current, after: o.plan, size: u.planSize }, name) });
    if (o.render3d) list.push({ label: '3D', images: o.render3d, html: gallery(o.render3d, `${name} 3D`) });
    if (o.pano) list.push({ label: '360°', pano: o.pano, html: `<div class="pano"></div>${o.pano.length > 1 ? `<div class="rooms">${o.pano.map((r, i) => `<button type="button" class="pill" data-room="${i}" aria-pressed="${!i}">${esc(r.name)}</button>`).join('')}</div>` : ''}` });
    if (o.videos) {
      list.push({ label: 'Video', videos: o.videos, html: slider(o.videos.map((v, i) => `
      <button type="button" data-video="${i}" aria-label="Phát video ${esc(v.name)}"><img src="${v.cover}" alt="" width="1200" height="900" loading="lazy"><span class="play"></span><span class="cap">${esc(v.name)}</span></button>`)) });
    }
    if (o.tho) list.push({ label: 'Dự toán phần thô', html: estimate(`Dự toán phần thô, phong cách ${esc(o.name)}`, o.tho) });
    if (o.go) list.push({ label: 'Đồ gỗ', html: estimate(`Đồ gỗ, phong cách ${esc(o.name)}`, o.go) });
    return list;
  }

  function unitBlock(u, p) {
    const el = document.createElement('section');
    el.className = 'unit';
    el.innerHTML = `
      <div class="side">
        <h2>${esc(u.name)}</h2>
        <p class="of">${esc(p.name)}</p>
        <h3>Phong cách</h3>
        <div class="pills styles">${u.options.map((o, i) => `<button type="button" class="pill" data-style="${i}">${esc(o.name)}</button>`).join('')}</div>
        <h3>Xem</h3>
        <div class="pills parts"></div>
        <button type="button" class="btn" data-dang-ky>Đăng ký thi công</button>
      </div>
      <div class="view"></div>`;
    const view = $('.view', el);
    let option, list, cur, viewer;

    function room(i) {
      if (viewer) { viewer.destroy(); viewer = null; }
      const box = $('.pano', view);
      loadPannellum().then(() => {
        if (!box.isConnected) return;
        viewer = pannellum.viewer(box, { type: 'equirectangular', panorama: cur.pano[i].img, autoLoad: true, hfov: 100, mouseZoom: false, strings: { loadingLabel: 'Đang tải…' } });
      }).catch(() => { box.textContent = 'Không tải được ảnh 360°. Vui lòng thử lại.'; });
      $$('[data-room]', view).forEach((b) => b.setAttribute('aria-pressed', +b.dataset.room === i));
    }
    function show(i) {
      if (viewer) { viewer.destroy(); viewer = null; }
      cur = list[i];
      view.innerHTML = cur.html;
      bindSlider(view);
      bindCompare(view);
      $$('.parts .pill', el).forEach((b) => b.setAttribute('aria-pressed', +b.dataset.i === i));
      if (cur.pano) room(0);
    }
    /* Đổi phong cách: giữ phần đang xem để so sánh (vd. dự toán); phong cách mới không có phần đó thì về Ảnh. */
    function pick(i) {
      option = u.options[i];
      list = panels(u, option);
      $('.parts', el).innerHTML = list.map((x, n) => `<button type="button" class="pill" data-i="${n}">${esc(x.label)}</button>`).join('');
      $$('.styles .pill', el).forEach((b) => b.setAttribute('aria-pressed', +b.dataset.style === i));
      show(Math.max(0, list.findIndex((x) => cur && x.label === cur.label)));
    }
    el.addEventListener('click', (e) => {
      const b = e.target.closest('button');
      if (!b) return;
      if (b.dataset.style) pick(+b.dataset.style);
      else if (b.dataset.i) show(+b.dataset.i);
      else if (b.dataset.room) room(+b.dataset.room);
      else if (b.dataset.zoom) zoom(cur, +b.dataset.zoom);
      else if (b.dataset.video) playVideo(cur.videos[+b.dataset.video]);
      else if ('dangKy' in b.dataset) openForm(u.name, option.name, p.name);
    });
    pick(Math.max(0, u.options.findIndex((o) => o.name === 'Hiện đại')));
    return el;
  }

  function zoom(panel, index) {
    const [width, height] = panel.size || [1200, 900];
    new PhotoSwipe({ dataSource: panel.images.map((src) => ({ src, width, height })), index, bgOpacity: 0.94, closeTitle: 'Đóng', zoomTitle: 'Phóng to', arrowPrevTitle: 'Ảnh trước', arrowNextTitle: 'Ảnh sau' }).init();
  }
  function playVideo(v) {
    $('#video .player').innerHTML = `<img src="${v.cover}" alt=""><p><b>${esc(v.name)}</b><br>Video YouTube sẽ phát tại đây.</p>`;
    $('#video').showModal();
  }

  /* Pannellum chỉ tải khi khách bấm 360° lần đầu. */
  let panoReady;
  function loadPannellum() {
    panoReady = panoReady || new Promise((ok, fail) => {
      document.head.insertAdjacentHTML('beforeend', '<link rel="stylesheet" href="assets/vendor/pannellum/pannellum.css">');
      const s = document.createElement('script');
      s.src = 'assets/vendor/pannellum/pannellum.js';
      s.onload = ok;
      s.onerror = () => { panoReady = null; fail(); };
      document.head.append(s);
    });
    return panoReady;
  }

  ({ home, project })[document.body.dataset.page]();
})();
