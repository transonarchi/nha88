/*
 * Ô tìm và lưới dự án (trang chủ, khối Lưới dự án): lọc dự án ngay khi gõ và sang trang không tải lại cả trang.
 * Server vẫn là nơi lọc: JS tải ?tim=…&trang=… rồi thay phần kết quả. Không có JS thì form và link chạy bình thường.
 */
(function () {
  'use strict';

  const form = document.querySelector('.search');
  const input = form.elements.tim;
  const count = document.querySelector('.count');
  const results = document.querySelector('[data-results]');
  let timer, request;
  let shown = input.value.trim();

  async function load(url, scroll) {
    if (request) request.abort();
    const current = request = new AbortController();
    results.setAttribute('aria-busy', 'true');
    try {
      const res = await fetch(url, { signal: current.signal });
      if (!res.ok) throw new Error(res.status);
      const page = new DOMParser().parseFromString(await res.text(), 'text/html');
      results.replaceChildren(...page.querySelector('[data-results]').childNodes);
      count.textContent = page.querySelector('.count').textContent;
      history.replaceState(null, '', url);
      if (scroll) {
        if (form.closest('.b-projects')) form.scrollIntoView(); // scroll-padding-top trong main.css chừa chỗ cho đầu trang dính
        else scrollTo({ top: 0 });
      }
    } catch (e) {
      if (e.name === 'AbortError') return;
      location.href = url; // mạng hoặc server lỗi: để trình duyệt tự mở trang
    }
    if (current === request) results.removeAttribute('aria-busy');
  }

  function search() {
    clearTimeout(timer);
    const keyword = input.value.trim();
    if (keyword === shown) return;
    shown = keyword;
    const url = new URL(form.action);
    if (keyword) url.searchParams.set('tim', keyword);
    load(url.href);
  }

  // Gõ tiếng Việt: đợi bộ gõ ghép xong dấu rồi mới tìm.
  input.addEventListener('input', (e) => {
    clearTimeout(timer);
    if (!e.isComposing) timer = setTimeout(search, 200);
  });
  input.addEventListener('compositionend', () => { timer = setTimeout(search, 200); });
  form.addEventListener('submit', (e) => { e.preventDefault(); search(); });

  results.addEventListener('click', (e) => {
    const link = e.target.closest('.pager a');
    if (!link || e.ctrlKey || e.metaKey || e.shiftKey || e.button) return;
    e.preventDefault();
    load(link.href, true);
  });
})();
