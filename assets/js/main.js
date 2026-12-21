/*
 * Nha88 – phần dùng chung mọi trang: menu điện thoại, modal tư vấn, gửi form (REST + reCAPTCHA v3 tải lười).
 * Cấu hình từ PHP: window.NHA88 = { restUrl, siteKey, action, success, errorText }.
 * Trang khác đặt ngữ cảnh form qua window.Nha88.setContext({ projectId, unit, designId }).
 */
(function () {
  'use strict';

  const CFG = window.NHA88 || {};
  const $ = (sel, el) => (el || document).querySelector(sel);
  const $$ = (sel, el) => Array.from((el || document).querySelectorAll(sel));
  const context = { projectId: '', unit: '', designId: '' };

  /* ---------- Menu điện thoại ---------- */
  const toggle = $('.menu-toggle');
  if (toggle) {
    toggle.addEventListener('click', () => {
      const open = document.body.classList.toggle('nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  /* ---------- reCAPTCHA v3: chỉ tải khi khách bắt đầu điền form ---------- */
  let recaptchaPromise = null;
  function loadRecaptcha() {
    if (!CFG.siteKey) return Promise.resolve(null);
    if (!recaptchaPromise) {
      recaptchaPromise = new Promise((resolve) => {
        const s = document.createElement('script');
        s.src = 'https://www.google.com/recaptcha/api.js?render=' + encodeURIComponent(CFG.siteKey);
        s.async = true;
        s.onload = () => window.grecaptcha.ready(() => resolve(window.grecaptcha));
        s.onerror = () => resolve(null);
        document.head.appendChild(s);
      });
    }
    return recaptchaPromise;
  }
  async function recaptchaToken() {
    const g = await loadRecaptcha();
    if (!g) return '';
    try { return await g.execute(CFG.siteKey, { action: CFG.action || 'lead' }); } catch (e) { return ''; }
  }
  document.addEventListener('focusin', (e) => { if (e.target.closest('.consult-form')) loadRecaptcha(); });

  /* ---------- Modal tư vấn ---------- */
  const modal = $('#consult-modal');
  let lastFocus = null;

  function openForm(text) {
    if (!modal) return;
    const form = $('form', modal);
    resetForm(form);
    const box = $('.modal-context', modal);
    if (text) {
      box.hidden = false;
      box.textContent = '';
      box.append('Bạn đang quan tâm: ');
      const b = document.createElement('b');
      b.textContent = text;
      box.append(b);
    } else {
      box.hidden = true;
    }
    form.elements.context.value = text || '';
    if (context.projectId && form.elements.project_id) form.elements.project_id.value = context.projectId;
    if (context.unit && form.elements.unit) form.elements.unit.value = context.unit;
    form.elements.design_id.value = context.designId || '';
    lastFocus = document.activeElement;
    modal.hidden = false;
    modal.classList.add('open');
    document.body.classList.remove('nav-open');
    setTimeout(() => form.elements.phone.focus(), 50);
  }

  function closeForm() {
    if (!modal || !modal.classList.contains('open')) return;
    modal.classList.remove('open');
    modal.hidden = true;
    if (lastFocus) lastFocus.focus();
  }

  document.addEventListener('click', (e) => {
    const opener = e.target.closest('[data-open-form]');
    if (opener) { e.preventDefault(); openForm(opener.dataset.context || ''); }
  });
  if (modal) {
    modal.addEventListener('click', (e) => { if (e.target === modal || e.target.closest('.modal-close')) closeForm(); });
  }
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeForm(); });

  /* ---------- Gửi form ---------- */
  function resetForm(form) {
    form.classList.remove('sent', 'sending');
    form.reset();
    showError(form, '');
  }

  function showError(form, message) {
    const box = $('.form-error', form);
    if (!box) return;
    box.textContent = message;
    box.hidden = !message;
  }

  document.addEventListener('submit', async (e) => {
    const form = e.target.closest('.consult-form');
    if (!form) return;
    e.preventDefault();
    if (form.classList.contains('sending')) return;

    const phone = form.elements.phone;
    if (phone.value.replace(/\D/g, '').length < 9) {
      phone.classList.add('is-invalid');
      phone.focus();
      showError(form, 'Anh/chị nhập giúp số điện thoại để kiến trúc sư gọi lại.');
      return;
    }
    phone.classList.remove('is-invalid');
    showError(form, '');

    const data = Object.fromEntries(new FormData(form).entries());
    if (!form.closest('#consult-modal') && !data.design_id && context.designId) data.design_id = context.designId;
    data.page_url = location.href;
    data.referrer = document.referrer;

    form.classList.add('sending');
    try {
      data.token = await recaptchaToken();
      const res = await fetch(CFG.restUrl, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.ok) throw new Error(json.message || CFG.errorText);
      form.classList.add('sent');
      document.dispatchEvent(new CustomEvent('nha88:lead', { detail: { form: form.dataset.form } }));
    } catch (err) {
      showError(form, err.message || CFG.errorText);
    } finally {
      form.classList.remove('sending');
    }
  });

  window.Nha88 = {
    $, $$, openForm,
    setContext(values) { Object.assign(context, values); },
    readJson(id) {
      const el = document.getElementById(id);
      try { return el ? JSON.parse(el.textContent) : null; } catch (e) { return null; }
    },
  };
})();
