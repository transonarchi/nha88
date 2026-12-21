/*
 * Dựng phần dùng chung (header, footer, modal) và nội dung từng trang từ SITE (data.js).
 * Mỗi trang đặt <body data-page="...">. Khi chuyển sang WordPress:
 *   header/footer -> header.php / footer.php
 *   cardDesign / cardProject -> template-parts/card-*.php
 */
(function () {
  const S = window.SITE;
  const $ = (sel, el) => (el || document).querySelector(sel);
  const $$ = (sel, el) => Array.from((el || document).querySelectorAll(sel));
  const param = (k) => new URLSearchParams(location.search).get(k);
  const img = (id, w) => S.img(id, w);
  const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));

  const projectOf = (slug) => S.projects.find((p) => p.slug === slug);
  const styleOf = (slug) => S.styles.find((s) => s.slug === slug);
  const designsOf = (projectSlug) => S.designs.filter((d) => d.project === projectSlug);
  const bedLabel = (n) => (n === 0 ? 'Studio' : n + 'PN');
  const towersOf = (projectSlug) =>
    [...new Set(designsOf(projectSlug).map((d) => d.toa || 'Khác'))].sort((a, b) => a.localeCompare(b, 'vi', { numeric: true }));
  const projectUrl = (slug, toa) => `du-an-chi-tiet.html?du-an=${slug}` + (toa ? `&toa=${encodeURIComponent(toa)}` : '');
  const designUrl = (slug) => `thiet-ke-chi-tiet.html?slug=${slug}`;

  const ICON = {
    phone: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1.9.4 1.8.7 2.7a2 2 0 0 1-.5 2.1L8 9.8a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.7.7a2 2 0 0 1 1.7 2z"/></svg>',
    chat: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
    doc: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8M8 17h5"/></svg>',
    pin: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>',
    mail: '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg>',
  };

  /* ===================== Phần dùng chung ===================== */
  function layout() {
    const page = document.body.dataset.page;
    const nav = [
      ['index.html', 'Trang chủ', 'home'],
      ['du-an.html', 'Dự án', 'projects'],
      ['thiet-ke.html', 'Thiết kế', 'designs'],
      ['thiet-ke.html?loai=thuc-te', 'Công trình thực tế', 'real'],
      ['bao-gia.html', 'Báo giá', 'quote'],
    ];
    const activeKey = page === 'project' ? 'projects' : page === 'design' ? 'designs' : page === 'designs' && param('loai') === 'thuc-te' ? 'real' : page;
    const header = `
      <header class="site-header">
        <div class="container">
          <a class="logo" href="index.html"><b>${S.brand.name}</b><span>${S.brand.tagline}</span></a>
          <nav class="main-nav">${nav.map(([h, t, k]) => `<a href="${h}" class="${k === activeKey ? 'active' : ''}">${t}</a>`).join('')}</nav>
          <div class="header-cta">
            <a class="hotline" href="tel:${S.brand.hotline.replace(/\s/g, '')}">${ICON.phone}${S.brand.hotline}</a>
            <button class="btn btn-primary btn-sm" data-open-form>Nhận tư vấn</button>
          </div>
          <button class="menu-toggle" aria-label="Mở menu"><span></span><span></span><span></span></button>
        </div>
      </header>`;
    const footer = `
      <footer class="site-footer">
        <div class="container">
          <div class="footer-grid">
            <div>
              <a class="logo" href="index.html"><b>${S.brand.name}</b><span>${S.brand.tagline}</span></a>
              <p style="margin-top:16px">Thiết kế và thi công nội thất trọn gói cho căn hộ chung cư. Có sẵn phương án theo đúng mặt bằng từng tòa.</p>
            </div>
            <div>
              <h4>Dự án</h4>
              <ul>${S.projects.map((p) => `<li><a href="${projectUrl(p.slug)}">${p.name}</a></li>`).join('')}</ul>
            </div>
            <div>
              <h4>Phong cách</h4>
              <ul>${S.styles.slice(0, 6).map((s) => `<li><a href="thiet-ke.html?phong-cach=${s.slug}">${s.name}</a></li>`).join('')}</ul>
            </div>
            <div>
              <h4>Liên hệ</h4>
              <ul>
                <li>${S.brand.address}</li>
                <li>Hotline: <a href="tel:${S.brand.hotline.replace(/\s/g, '')}"><b style="color:#fff">${S.brand.hotline}</b></a></li>
                <li>Email: ${S.brand.email}</li>
                <li><a href="bao-gia.html#lien-he">Gửi yêu cầu báo giá →</a></li>
              </ul>
            </div>
          </div>
          <div class="footer-bottom">
            <span>© 2026 ${S.brand.name}. Bản dựng tĩnh, dữ liệu và hình ảnh minh họa.</span>
            <span>Ảnh mẫu: Unsplash</span>
          </div>
        </div>
      </footer>
      <div class="mobile-bar">
        <a href="tel:${S.brand.hotline.replace(/\s/g, '')}">${ICON.phone}Gọi ngay</a>
        <a href="https://zalo.me/${S.brand.zalo}" target="_blank" rel="noopener">${ICON.chat}Chat Zalo</a>
        <button class="primary" data-open-form>${ICON.doc}Nhận báo giá</button>
      </div>
      <div class="modal" id="consult-modal" role="dialog" aria-modal="true" aria-labelledby="consult-title">
        <div class="modal-box">
          <button class="modal-close" aria-label="Đóng">×</button>
          <h3 id="consult-title">Nhận tư vấn & báo giá</h3>
          <p class="muted" style="font-size:15px">Để lại số điện thoại, kiến trúc sư sẽ gọi lại trong 30 phút (giờ hành chính).</p>
          <div class="modal-context" hidden></div>
          ${consultForm('modal')}
        </div>
      </div>
      <div class="lightbox" id="lightbox">
        <button class="lb-close" aria-label="Đóng">×</button>
        <button class="lb-prev" aria-label="Ảnh trước">‹</button>
        <img alt="">
        <button class="lb-next" aria-label="Ảnh sau">›</button>
      </div>`;
    document.body.insertAdjacentHTML('afterbegin', header);
    document.body.insertAdjacentHTML('beforeend', footer);

    $('.menu-toggle').addEventListener('click', () => document.body.classList.toggle('nav-open'));
    document.addEventListener('click', (e) => {
      const opener = e.target.closest('[data-open-form]');
      if (opener) { e.preventDefault(); openForm(opener.dataset.context); }
    });
    const modal = $('#consult-modal');
    modal.addEventListener('click', (e) => { if (e.target === modal || e.target.closest('.modal-close')) modal.classList.remove('open'); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') { modal.classList.remove('open'); closeLightbox(); } });
    bindForms();
  }

  function consultForm(id, opts) {
    opts = opts || {};
    const projectOptions = S.projects.map((p) => `<option value="${p.slug}" ${opts.project === p.slug ? 'selected' : ''}>${p.name}</option>`).join('');
    return `
      <form class="consult-form" data-form="${id}" novalidate>
        <div class="form-body">
          <label class="field"><span>Họ tên</span><input class="input" name="name" placeholder="Nguyễn Văn A"></label>
          <label class="field"><span>Số điện thoại *</span><input class="input" name="phone" type="tel" required placeholder="09xx xxx xxx"></label>
          ${opts.compact ? '' : `
          <div class="form-row">
            <label class="field"><span>Dự án</span><select class="select" name="project"><option value="">Chọn dự án</option>${projectOptions}<option value="khac">Dự án khác</option></select></label>
            <label class="field"><span>Tòa / mã căn</span><input class="input" name="unit" placeholder="VD: S1.03 - 1208" value="${esc(opts.unit || '')}"></label>
          </div>`}
          <input type="hidden" name="context">
          <button class="btn btn-primary btn-block" type="submit">${opts.button || 'Gửi yêu cầu'}</button>
          <p class="form-note">Thông tin chỉ dùng để tư vấn, không chia sẻ cho bên thứ ba.</p>
        </div>
        <div class="form-success">Đã nhận yêu cầu. Chúng tôi sẽ liên hệ lại sớm nhất!</div>
      </form>`;
  }

  function bindForms() {
    document.addEventListener('submit', (e) => {
      const f = e.target.closest('.consult-form');
      if (!f) return;
      e.preventDefault();
      const phone = f.phone.value.replace(/\D/g, '');
      if (phone.length < 9) { f.phone.focus(); f.phone.style.borderColor = '#c0392b'; return; }
      f.phone.style.borderColor = '';
      f.classList.add('sent'); // Bản tĩnh: chỉ hiện thông báo. WordPress: gửi REST như form Nhà phố hiện có.
    });
  }

  function openForm(context) {
    const modal = $('#consult-modal');
    const f = $('form', modal);
    f.classList.remove('sent');
    f.reset();
    const box = $('.modal-context', modal);
    if (context) { box.hidden = false; box.innerHTML = 'Bạn đang quan tâm: <b>' + esc(context) + '</b>'; f.context.value = context; }
    else box.hidden = true;
    const d = document.body.dataset;
    if (d.projectSlug && f.project) f.project.value = d.projectSlug;
    if (d.unit && f.unit) f.unit.value = d.unit;
    modal.classList.add('open');
    setTimeout(() => f.phone.focus(), 50);
  }

  /* ===================== Lightbox ===================== */
  let lbList = [], lbIdx = 0;
  function openLightbox(list, idx) {
    lbList = list; lbIdx = idx;
    const lb = $('#lightbox');
    showLb();
    lb.classList.add('open');
    lb.onclick = (e) => {
      if (e.target.closest('.lb-prev')) { lbIdx = (lbIdx - 1 + lbList.length) % lbList.length; showLb(); }
      else if (e.target.closest('.lb-next')) { lbIdx = (lbIdx + 1) % lbList.length; showLb(); }
      else if (e.target.tagName !== 'IMG') closeLightbox();
    };
  }
  function showLb() { $('#lightbox img').src = img(lbList[lbIdx], 1800); }
  function closeLightbox() { const lb = $('#lightbox'); if (lb) lb.classList.remove('open'); }

  /* ===================== Thẻ ===================== */
  function cardProject(p) {
    const ds = designsOf(p.slug);
    return `
      <a class="card-project" href="${projectUrl(p.slug)}">
        <div class="ph"><img src="${img(p.img, 800)}" alt="${esc(p.name)}" loading="lazy"><span class="tag-area">${esc(p.area)}</span></div>
        <div class="body">
          <h3>${esc(p.name)}</h3>
          <div class="sub">${esc(p.sub)}</div>
          <div class="meta"><span>${towersOf(p.slug).length} tòa có thiết kế</span><b>${ds.length} thiết kế</b></div>
        </div>
      </a>`;
  }

  function cardDesign(d, opts) {
    opts = opts || {};
    const p = projectOf(d.project);
    const st = styleOf(d.style);
    return `
      <article class="card-design">
        <a class="ph" href="${designUrl(d.slug)}">
          <img src="${img(d.cover, 800)}" alt="${esc(d.title)}" loading="lazy">
          <div class="badges"><span class="badge">${st.name}</span>${d.kind === 'thuc-te' ? '<span class="badge badge-real">Ảnh thực tế</span>' : ''}</div>
        </a>
        ${opts.hideProject ? '' : `<div class="project">${esc(p.name)}</div>`}
        <h3><a href="${designUrl(d.slug)}">${esc(d.title)}</a></h3>
        <div class="spec"><span>Tòa ${esc(d.toa)}</span><span>${bedLabel(d.bedrooms)}</span><span>${d.area} m²</span></div>
        <div class="price">${esc(d.budget)}</div>
      </article>`;
  }

  /* ===================== Trang chủ ===================== */
  function pageHome() {
    $('#hero-img').src = img(S.designs[0].rooms[0].images[1] || S.designs[0].cover, 2000);

    const selP = $('#finder-project'), selT = $('#finder-toa');
    selP.innerHTML = '<option value="">Chọn dự án của bạn</option>' + S.projects.map((p) => `<option value="${p.slug}">${p.name}</option>`).join('');
    const fillTowers = () => {
      const ts = selP.value ? towersOf(selP.value) : [];
      selT.innerHTML = '<option value="">Tất cả các tòa</option>' + ts.map((t) => `<option>${t}</option>`).join('');
      selT.disabled = !selP.value;
    };
    selP.addEventListener('change', fillTowers);
    fillTowers();
    $('#finder').addEventListener('submit', (e) => {
      e.preventDefault();
      if (!selP.value) { selP.focus(); return; }
      location.href = projectUrl(selP.value, selT.value);
    });

    $('#home-projects').innerHTML = S.projects.filter((p) => p.featured).map(cardProject).join('');
    $('#home-designs').innerHTML = S.designs.filter((d) => d.kind === 'mau').slice(0, 8).map((d) => cardDesign(d)).join('');
    $('#home-styles').innerHTML = S.styles.map((s) => `
      <a class="style-item" href="thiet-ke.html?phong-cach=${s.slug}"><div class="ph"><img src="${img(s.img, 500)}" alt="${s.name}" loading="lazy"></div><span>${s.name}</span></a>`).join('');
    $('#home-real').innerHTML = S.designs.filter((d) => d.kind === 'thuc-te').slice(0, 3).map((d) => cardDesign(d)).join('');
    $('#home-quotes').innerHTML = S.testimonials.map((t) => `
      <blockquote class="quote" style="margin:0"><div class="stars">★★★★★</div><p>${esc(t.text)}</p><footer><b>${esc(t.name)}</b><span>${esc(t.where)}</span></footer></blockquote>`).join('');
    $('#home-form').innerHTML = consultForm('home', { button: 'Nhận tư vấn miễn phí' });
  }

  /* ===================== Danh sách dự án ===================== */
  function pageProjects() {
    const areas = [...new Set(S.projects.map((p) => p.area))];
    let area = '', q = '';
    $('#area-chips').innerHTML = ['', ...areas].map((a) => `<button class="chip ${a === '' ? 'active' : ''}" data-area="${esc(a)}">${a || 'Tất cả khu vực'}</button>`).join('');
    const render = () => {
      const list = S.projects.filter((p) => (!area || p.area === area) && (!q || p.name.toLowerCase().includes(q)));
      $('#project-list').innerHTML = list.length ? list.map(cardProject).join('') : '<div class="empty" style="grid-column:1/-1">Không tìm thấy dự án phù hợp.</div>';
      $('#project-count').textContent = list.length + ' dự án';
    };
    $('#area-chips').addEventListener('click', (e) => {
      const b = e.target.closest('.chip'); if (!b) return;
      area = b.dataset.area;
      $$('.chip', $('#area-chips')).forEach((c) => c.classList.toggle('active', c === b));
      render();
    });
    $('#project-search').addEventListener('input', (e) => { q = e.target.value.trim().toLowerCase(); render(); });
    render();
  }

  /* ===================== Chi tiết dự án ===================== */
  function pageProject() {
    const p = projectOf(param('du-an')) || S.projects[0];
    document.title = p.name + ' – Thiết kế nội thất theo tòa | ' + S.brand.name;
    document.body.dataset.projectSlug = p.slug;
    $('#p-img').src = img(p.img, 2000);
    $('#p-name').textContent = p.name;
    $('#p-sub').textContent = p.sub;
    $('#p-crumb').textContent = p.name;
    const ds = designsOf(p.slug);
    const towers = towersOf(p.slug);
    $('#p-facts').innerHTML = [
      ['Khu vực', p.area], ['Bàn giao', p.handover], ['Tòa có thiết kế', towers.length], ['Phương án thiết kế', ds.length],
    ].map(([k, v]) => `<div><span>${k}</span><b>${esc(v)}</b></div>`).join('');
    $('#p-intro').textContent = p.intro;
    $('#p-address').textContent = p.address;
    $('#p-form').innerHTML = consultForm('project', { project: p.slug, compact: true, button: 'Gửi mặt bằng, nhận tư vấn' });

    let toa = param('toa');
    if (!towers.includes(toa)) toa = towers[0];
    let bed = '';

    const renderTabs = () => {
      $('#tower-tabs').innerHTML = towers.map((t) => {
        const n = ds.filter((d) => (d.toa || 'Khác') === t).length;
        return `<button class="tab ${t === toa ? 'active' : ''}" data-toa="${esc(t)}">Tòa ${esc(t)}<span class="count">${n}</span></button>`;
      }).join('');
    };
    const renderGrid = () => {
      const inTower = ds.filter((d) => (d.toa || 'Khác') === toa);
      const beds = [...new Set(inTower.map((d) => d.bedrooms))].sort();
      if (bed !== '' && !beds.includes(+bed)) bed = '';
      $('#bed-chips').innerHTML = ['', ...beds].map((b) => `<button class="chip ${String(b) === String(bed) ? 'active' : ''}" data-bed="${b}">${b === '' ? 'Tất cả' : bedLabel(b)}</button>`).join('');
      const list = inTower.filter((d) => bed === '' || d.bedrooms === +bed);
      $('#tower-title').textContent = `Tòa ${toa} · ${list.length} phương án`;
      $('#tower-designs').innerHTML = list.map((d) => cardDesign(d, { hideProject: true })).join('');
      document.body.dataset.unit = toa;
    };
    $('#tower-tabs').addEventListener('click', (e) => {
      const b = e.target.closest('.tab'); if (!b) return;
      toa = b.dataset.toa; bed = '';
      history.replaceState(null, '', projectUrl(p.slug, toa));
      renderTabs(); renderGrid();
    });
    $('#bed-chips').addEventListener('click', (e) => {
      const b = e.target.closest('.chip'); if (!b) return;
      bed = b.dataset.bed; renderGrid();
    });
    renderTabs(); renderGrid();

    $('#notice-btn').addEventListener('click', () => openForm(p.name + ' – Tòa ' + toa));
    $('#other-projects').innerHTML = S.projects.filter((x) => x.slug !== p.slug).slice(0, 3).map(cardProject).join('');
  }

  /* ===================== Thư viện thiết kế ===================== */
  function pageDesigns() {
    const st = { project: param('du-an') || '', toa: param('toa') || '', style: param('phong-cach') || '', bed: param('loai-can') || '', kind: param('loai') || '' };
    if (st.kind === 'thuc-te') {
      $('#lib-title').textContent = 'Công trình thực tế';
      $('#lib-desc').textContent = 'Ảnh chụp thực tế các căn hộ đã thi công và bàn giao cho khách hàng.';
      $('#lib-crumb').textContent = 'Công trình thực tế';
    }
    const chipGroup = (key, items) => items.map(([v, label]) => `<button class="chip ${st[key] === v ? 'active' : ''}" data-key="${key}" data-val="${esc(v)}">${label}</button>`).join('');

    const renderFilters = () => {
      $('#f-project').innerHTML = '<option value="">Tất cả dự án</option>' + S.projects.map((p) => `<option value="${p.slug}" ${st.project === p.slug ? 'selected' : ''}>${p.name}</option>`).join('');
      const towers = st.project ? towersOf(st.project) : [];
      if (!towers.includes(st.toa)) st.toa = '';
      $('#f-toa-group').hidden = !st.project;
      $('#f-toa').innerHTML = chipGroup('toa', [['', 'Tất cả'], ...towers.map((t) => [t, t])]);
      $('#f-style').innerHTML = chipGroup('style', [['', 'Tất cả'], ...S.styles.map((s) => [s.slug, s.name])]);
      $('#f-bed').innerHTML = chipGroup('bed', [['', 'Tất cả'], ['0', 'Studio'], ['1', '1PN'], ['2', '2PN'], ['3', '3PN']]);
      $('#f-kind').innerHTML = chipGroup('kind', [['', 'Tất cả'], ['mau', 'Phương án mẫu'], ['thuc-te', 'Ảnh thực tế']]);
    };
    const render = () => {
      let list = S.designs.filter((d) =>
        (!st.project || d.project === st.project) && (!st.toa || d.toa === st.toa) && (!st.style || d.style === st.style) &&
        (st.bed === '' || d.bedrooms === +st.bed) && (!st.kind || d.kind === st.kind));
      const sort = $('#f-sort').value;
      if (sort === 'area-asc') list = list.slice().sort((a, b) => a.area - b.area);
      if (sort === 'area-desc') list = list.slice().sort((a, b) => b.area - a.area);
      $('#lib-count').textContent = list.length + ' phương án';
      $('#lib-grid').innerHTML = list.length ? list.map((d) => cardDesign(d)).join('') : '<div class="empty" style="grid-column:1/-1">Chưa có phương án phù hợp. <a class="link-arrow" href="#" data-open-form>Đặt thiết kế riêng →</a></div>';
      const qs = new URLSearchParams();
      if (st.project) qs.set('du-an', st.project); if (st.toa) qs.set('toa', st.toa); if (st.style) qs.set('phong-cach', st.style);
      if (st.bed !== '') qs.set('loai-can', st.bed); if (st.kind) qs.set('loai', st.kind);
      history.replaceState(null, '', 'thiet-ke.html' + (qs.toString() ? '?' + qs : ''));
    };
    $('#filters').addEventListener('click', (e) => {
      const b = e.target.closest('.chip'); if (!b) return;
      st[b.dataset.key] = b.dataset.val; renderFilters(); render();
    });
    $('#f-project').addEventListener('change', (e) => { st.project = e.target.value; st.toa = ''; renderFilters(); render(); });
    $('#f-sort').addEventListener('change', render);
    $('#f-reset').addEventListener('click', () => { Object.keys(st).forEach((k) => (st[k] = '')); renderFilters(); render(); });
    $('.filters-toggle').addEventListener('click', () => $('#filters').classList.toggle('open'));
    renderFilters(); render();
  }

  /* ===================== Chi tiết thiết kế ===================== */
  function pageDesign() {
    const d = S.designs.find((x) => x.slug === param('slug')) || S.designs[0];
    const p = projectOf(d.project);
    const st = styleOf(d.style);
    document.title = d.title + ' – ' + p.name + ' | ' + S.brand.name;
    document.body.dataset.projectSlug = p.slug;
    document.body.dataset.unit = d.toa + ' - ' + d.maCan;

    $('#d-crumbs').innerHTML = `<a href="index.html">Trang chủ</a><span><a href="du-an.html">Dự án</a></span><span><a href="${projectUrl(p.slug)}">${esc(p.name)}</a></span><span><a href="${projectUrl(p.slug, d.toa)}">Tòa ${esc(d.toa)}</a></span><span>${esc(d.title)}</span>`;
    $('#d-title').textContent = d.title;
    $('#d-specs').innerHTML = [
      ['Dự án', `<a href="${projectUrl(p.slug)}">${esc(p.name)}</a>`],
      ['Tòa', `<a href="${projectUrl(p.slug, d.toa)}">${esc(d.toa)}</a>`],
      ['Mã căn', esc(d.maCan)],
      ['Loại căn', bedLabel(d.bedrooms) + ' · ' + d.area + ' m²'],
      ['Phong cách', `<a href="thiet-ke.html?phong-cach=${st.slug}">${st.name}</a>`],
      ['Hình ảnh', d.kind === 'thuc-te' ? 'Ảnh thực tế sau thi công' : 'Phối cảnh 3D'],
    ].map(([k, v]) => `<tr><th>${k}</th><td>${v}</td></tr>`).join('');
    $('#d-budget').textContent = d.budget;
    $('#d-summary').textContent = d.summary;
    $('#d-quote').dataset.context = `${d.title} – ${p.name}, tòa ${d.toa}`;
    $('#d-zalo').href = 'https://zalo.me/' + S.brand.zalo;

    // Thư viện ảnh theo phòng
    let room = 0, idx = 0;
    const all = () => d.rooms[room].images;
    const show = () => {
      $('#g-img').src = img(all()[idx], 1600);
      $('#g-counter').textContent = `${d.rooms[room].name} · ${idx + 1}/${all().length}`;
      $$('#g-thumbs button').forEach((b, i) => b.classList.toggle('active', i === idx));
    };
    const renderRoom = () => {
      $('#room-tabs').innerHTML = d.rooms.map((r, i) => `<button class="tab ${i === room ? 'active' : ''}" data-room="${i}">${esc(r.name)}<span class="count">${r.images.length}</span></button>`).join('');
      $('#g-thumbs').innerHTML = all().map((id, i) => `<button data-i="${i}"><img src="${img(id, 300)}" alt="" loading="lazy"></button>`).join('');
      show();
    };
    $('#room-tabs').addEventListener('click', (e) => { const b = e.target.closest('.tab'); if (!b) return; room = +b.dataset.room; idx = 0; renderRoom(); });
    $('#g-thumbs').addEventListener('click', (e) => { const b = e.target.closest('button'); if (!b) return; idx = +b.dataset.i; show(); });
    $('.gallery-nav.prev').addEventListener('click', (e) => { e.stopPropagation(); idx = (idx - 1 + all().length) % all().length; show(); });
    $('.gallery-nav.next').addEventListener('click', (e) => { e.stopPropagation(); idx = (idx + 1) % all().length; show(); });
    $('#g-main').addEventListener('click', () => openLightbox(d.rooms.flatMap((r) => r.images), d.rooms.slice(0, room).reduce((n, r) => n + r.images.length, 0) + idx));
    renderRoom();

    $('#d-plan').src = d.bedrooms >= 2 ? 'assets/img/mat-bang-2pn.svg' : 'assets/img/mat-bang-1pn.svg';
    $('#d-plan-caption').textContent = `Mặt bằng bố trí nội thất ${esc(d.maCan)} – tòa ${esc(d.toa)} (minh họa)`;
    $('#d-rooms-list').innerHTML = d.rooms.map((r) => `<li><b>${esc(r.name)}</b>${roomNote(r.name, st.name)}</li>`).join('');

    const sameTower = S.designs.filter((x) => x.slug !== d.slug && x.project === d.project && x.toa === d.toa);
    const sameStyle = S.designs.filter((x) => x.slug !== d.slug && x.style === d.style && !sameTower.includes(x));
    $('#same-tower-title').textContent = `Phương án khác tại tòa ${d.toa}`;
    $('#same-tower').innerHTML = sameTower.length ? sameTower.slice(0, 4).map((x) => cardDesign(x, { hideProject: true })).join('') : `<p class="muted">Chưa có phương án khác tại tòa này. <a class="link-arrow" href="${projectUrl(p.slug)}">Xem các tòa khác của ${esc(p.name)} →</a></p>`;
    $('#same-style-title').textContent = `Cùng phong cách ${st.name}`;
    $('#same-style').innerHTML = sameStyle.slice(0, 4).map((x) => cardDesign(x)).join('');
  }

  function roomNote(name, style) {
    if (/khách|chính/i.test(name)) return 'Sofa module, kệ TV kịch trần, rèm 2 lớp, đèn hắt trần theo phong cách ' + style + '.';
    if (/Bếp/.test(name)) return 'Tủ bếp chữ L, mặt đá chống thấm, bàn ăn 4 – 6 ghế, tủ lạnh âm tủ.';
    if (/master/.test(name)) return 'Giường 1m8 có hộc kéo, tủ áo cánh lùa, bàn trang điểm kết hợp làm việc.';
    if (/ngủ/.test(name)) return 'Giường 1m4 – 1m6, tủ áo kịch trần, bàn học gắn tường.';
    return 'Vách kính tắm đứng, tủ lavabo treo tường, gạch chống trơn.';
  }

  /* ===================== Báo giá ===================== */
  function pageQuote() {
    const selP = $('#q-project'), selT = $('#q-toa'), area = $('#q-area');
    selP.innerHTML = '<option value="">Chọn dự án</option>' + S.projects.map((p) => `<option value="${p.slug}">${p.name}</option>`).join('') + '<option value="khac">Dự án khác</option>';
    selP.addEventListener('change', () => {
      const ts = S.projects.some((p) => p.slug === selP.value) ? towersOf(selP.value) : [];
      selT.innerHTML = '<option value="">Chọn tòa</option>' + ts.map((t) => `<option>${t}</option>`).join('');
    });
    $('#q-packages').innerHTML = S.packages.map((k, i) => `
      <label class="pkg"><input type="radio" name="pkg" value="${k.id}" ${i === 2 ? 'checked' : ''}>
        <span><b>${k.name}</b><small>${k.note}</small></span><em>${fmt(k.min)} – ${fmt(k.max)}/m²</em></label>`).join('');
    const calc = () => {
      const a = parseFloat(area.value) || 0;
      const k = S.packages.find((x) => x.id === ($('input[name=pkg]:checked') || {}).value);
      if (!a || !k) { $('#q-result').textContent = '—'; return; }
      $('#q-result').textContent = money(a * k.min) + ' – ' + money(a * k.max);
      $('#q-result-note').textContent = `${a} m² × ${k.name}`;
    };
    area.addEventListener('input', calc);
    $('#q-packages').addEventListener('change', calc);
    calc();
    $('#q-form').innerHTML = consultForm('quote', { button: 'Nhận báo giá chi tiết', compact: true });
    $('#c-list').innerHTML = [
      [ICON.phone, 'Hotline', `<a href="tel:${S.brand.hotline.replace(/\s/g, '')}"><b>${S.brand.hotline}</b></a>`],
      [ICON.chat, 'Zalo', `<a href="https://zalo.me/${S.brand.zalo}" target="_blank" rel="noopener"><b>${S.brand.hotline}</b></a>`],
      [ICON.mail, 'Email', S.brand.email],
      [ICON.pin, 'Văn phòng', S.brand.address],
    ].map(([i, k, v]) => `<li><span class="ico">${i}</span><div><span>${k}</span>${v}</div></li>`).join('');
  }
  const fmt = (n) => (n >= 1e6 ? (n / 1e6).toLocaleString('vi-VN') + ' tr' : (n / 1e3).toLocaleString('vi-VN') + 'k');
  const money = (n) => (n >= 1e9 ? (n / 1e9).toLocaleString('vi-VN', { maximumFractionDigits: 2 }) + ' tỷ' : Math.round(n / 1e6).toLocaleString('vi-VN') + ' triệu');

  /* ===================== Khởi chạy ===================== */
  layout();
  const pages = { home: pageHome, projects: pageProjects, project: pageProject, designs: pageDesigns, design: pageDesign, quote: pageQuote };
  (pages[document.body.dataset.page] || function () {})();
})();
