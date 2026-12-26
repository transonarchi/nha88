/*
 * Trang dự án: đổi nội dung cột phải, slider, so sánh mặt bằng, 360°, video, xem ảnh phóng to.
 * Cấu hình từ PHP: window.NHA88_PROJECT = { pannellumUrl }.
 */
(function () {
  'use strict';

  const $ = (sel, el) => (el || document).querySelector(sel);
  const $$ = (sel, el) => Array.from((el || document).querySelectorAll(sel));
  const smooth = () => (matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth');

  /* ---------- Slider: cuộn thật của trình duyệt, nút chỉ cuộn giúp ---------- */
  function bindSlider(root) {
    const track = $('.track', root);
    const prev = $('.prev', root);
    const next = $('.next', root);
    const update = () => {
      prev.hidden = track.scrollLeft < 4;
      next.hidden = track.scrollLeft + track.clientWidth > track.scrollWidth - 4;
    };
    const move = (dir) => track.scrollBy({ left: dir * track.clientWidth, behavior: smooth() });
    track.addEventListener('scroll', update, { passive: true });
    prev.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    new ResizeObserver(update).observe(track); // chạy cả khi phần đang ẩn được mở
  }

  /* ---------- So sánh mặt bằng: kéo bất kỳ đâu trên ảnh, hoặc phím mũi tên ---------- */
  function bindCompare(box) {
    const range = $('input', box);
    const set = (value) => { range.value = value; box.style.setProperty('--x', range.value + '%'); };
    const move = (e) => { const r = box.getBoundingClientRect(); set(((e.clientX - r.left) / r.width) * 100); };
    range.addEventListener('input', () => set(range.value));
    box.addEventListener('pointerdown', (e) => { if (e.button) return; box.setPointerCapture(e.pointerId); move(e); });
    box.addEventListener('pointermove', (e) => { if (box.hasPointerCapture(e.pointerId)) move(e); });
  }

  /* ---------- 360°: Pannellum chỉ tải khi khách mở lần đầu ---------- */
  let pannellumReady;
  function loadPannellum() {
    pannellumReady = pannellumReady || new Promise((resolve, reject) => {
      const css = document.createElement('link');
      css.rel = 'stylesheet';
      css.href = NHA88_PROJECT.pannellumUrl + 'pannellum.css';
      const js = document.createElement('script');
      js.src = NHA88_PROJECT.pannellumUrl + 'pannellum.js';
      js.onload = resolve;
      js.onerror = () => { pannellumReady = null; reject(new Error('pannellum')); };
      document.head.append(css, js);
    });
    return pannellumReady;
  }

  /* ---------- Phóng to ảnh, phát video ---------- */
  function zoom(link) {
    const links = $$('[data-zoom]', link.closest('[data-panel]'));
    new PhotoSwipe({
      dataSource: links.map((a) => ({ src: a.href, width: +a.dataset.width, height: +a.dataset.height, alt: $('img', a) ? $('img', a).alt : '' })),
      index: links.indexOf(link), bgOpacity: 0.94,
      closeTitle: 'Đóng', zoomTitle: 'Phóng to', arrowPrevTitle: 'Ảnh trước', arrowNextTitle: 'Ảnh sau', errorMsg: 'Không tải được ảnh',
    }).init();
  }

  const video = $('#video');
  function play(link) {
    const frame = document.createElement('iframe');
    frame.src = 'https://www.youtube-nocookie.com/embed/' + link.dataset.video + '?autoplay=1&rel=0';
    frame.title = link.getAttribute('aria-label');
    frame.allow = 'autoplay; encrypted-media; fullscreen; picture-in-picture';
    frame.allowFullscreen = true;
    frame.referrerPolicy = 'strict-origin-when-cross-origin';
    $('.player', video).replaceChildren(frame);
    video.showModal();
  }
  video.addEventListener('click', (e) => { if (e.target === video || e.target.closest('.popup-close')) video.close(); });
  video.addEventListener('close', () => $('.player', video).replaceChildren()); // đóng popup là tắt tiếng

  /* Điện thoại: video rộng hết khung, thay bằng ảnh bìa nét hơn nếu YouTube có (không có thì trả ảnh xám 120px). */
  function sharpenCovers(panel) {
    if (!panel || !matchMedia('(max-width: 767.98px)').matches) return;
    $$('[data-video] img[src*="/hqdefault."]', panel).forEach((img) => {
      const hd = new Image();
      hd.onload = () => { if (hd.naturalWidth > 480) { img.src = hd.src; img.style.scale = 'none'; } };
      hd.src = img.src.replace('/hqdefault.', '/maxresdefault.');
    });
  }

  /* ---------- Khối loại căn hộ ---------- */
  $$('[data-unit]').forEach((unit) => {
    const panels = $$('[data-panel]', unit);
    const tabs = $$('[data-show]', unit);
    const styles = $$('[data-variant]', unit);
    const register = $('[data-open-form]', unit);
    let viewer = null;

    function closePano() {
      if (viewer) viewer.destroy();
      viewer = null;
    }

    function openPano(room) {
      const panel = room.closest('[data-panel]');
      const box = $('.pano', panel);
      closePano();
      box.textContent = '';
      $$('[data-pano]', panel).forEach((b) => b.setAttribute('aria-pressed', b === room));
      loadPannellum().then(() => {
        // Khách có thể đã đổi phòng hoặc sang phần khác trong lúc tải.
        if (viewer || box.closest('[hidden]') || room.getAttribute('aria-pressed') !== 'true') return;
        viewer = pannellum.viewer(box, {
          type: 'equirectangular', panorama: room.dataset.pano, autoLoad: true, hfov: 100, mouseZoom: false,
          strings: { loadingLabel: 'Đang tải…', fileAccessError: 'Không tải được ảnh %s.', noPanoramaError: 'Chưa có ảnh 360°.', genericWebGLError: 'Trình duyệt này không xem được ảnh 360°.', textureSizeError: 'Ảnh 360° quá lớn với thiết bị này.' },
        });
      }).catch(() => { box.textContent = 'Không tải được ảnh 360°. Vui lòng thử lại.'; });
    }

    function show(index) {
      closePano();
      panels.forEach((p) => { p.hidden = p.dataset.panel !== index; });
      tabs.forEach((b) => b.setAttribute('aria-pressed', b.dataset.show === index));
      sharpenCovers($('[data-panel]:not([hidden])', unit));
      const room = $('[data-panel]:not([hidden]) [data-pano]', unit);
      if (room) openPano(room);
    }

    /* Đổi phong cách: giữ phần đang xem để so sánh (vd. dự toán); phong cách mới không có phần đó thì về phần đầu. */
    function pick(style) {
      const current = tabs.find((b) => b.getAttribute('aria-pressed') === 'true');
      $$('[data-parts]', unit).forEach((row) => { row.hidden = row.dataset.parts !== style.dataset.variant; });
      styles.forEach((b) => b.setAttribute('aria-pressed', b === style));
      register.dataset.style = style.dataset.style;
      register.dataset.styleName = style.textContent;
      const next = $$('[data-parts]:not([hidden]) [data-show]', unit);
      const same = next.find((b) => b.textContent === current.textContent) || next[0];
      show(same.dataset.show);
      // Điện thoại: hàng nút vuốt ngang, đưa nút đang chọn vào khung nhìn.
      same.parentNode.scrollLeft = same.offsetLeft - same.parentNode.offsetLeft - 20;
    }

    $$('.slider', unit).forEach(bindSlider);
    $$('[data-compare]', unit).forEach(bindCompare);
    // Phần mở sẵn là ảnh 360° (chưa có ảnh thiết kế): chạy luôn.
    const firstRoom = $('[data-panel]:not([hidden]) [data-pano]', unit);
    if (firstRoom) openPano(firstRoom);
    sharpenCovers($('[data-panel]:not([hidden])', unit));

    unit.addEventListener('click', (e) => {
      const el = e.target.closest('button, a');
      if (!el || e.ctrlKey || e.metaKey || e.shiftKey) return;
      if ('variant' in el.dataset) pick(el);
      else if ('show' in el.dataset) show(el.dataset.show);
      else if ('pano' in el.dataset) openPano(el);
      else if ('zoom' in el.dataset) { e.preventDefault(); zoom(el); }
      else if ('video' in el.dataset) { e.preventDefault(); play(el); }
    });
  });
})();
