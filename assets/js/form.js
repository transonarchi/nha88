/*
 * Popup đăng ký thi công: mở từ nút [data-open-form], gửi tới REST.
 * Cấu hình từ PHP: window.NHA88 = { restUrl, errorText }.
 */
(function () {
  'use strict';

  const popup = document.getElementById('dang-ky');
  const form = popup.querySelector('form');
  const context = form.querySelector('.context');
  const done = popup.querySelector('.done');
  const error = form.querySelector('.error');
  const fields = form.elements;
  const submit = form.querySelector('[type=submit]');
  const sending = form.querySelector('.sending');
  const submitText = submit.textContent;

  /* Dòng "Nhãn: giá trị" trong ô ngữ cảnh; dùng textContent nên tên có ký tự lạ vẫn an toàn. */
  function line(label, value) {
    const el = document.createElement('span');
    const b = document.createElement('b');
    b.textContent = value;
    el.append(label + ': ', b);
    return el;
  }

  function open(button) {
    const { design, unitName, projectName } = button.dataset;
    form.reset();
    form.hidden = false;
    done.hidden = true;
    showError('');
    fields.design_id.value = design || '';
    fields.context.value = button.dataset.context || '';
    context.hidden = !(unitName || button.dataset.context);
    context.replaceChildren();
    if (unitName) context.append(line('Loại căn hộ', unitName), document.createElement('br'), line('Dự án', projectName));
    else if (button.dataset.context) context.append(line('Đang xem', button.dataset.context));
    popup.showModal();
    fields.phone.focus();
  }

  function showError(message, invalid) {
    error.textContent = message;
    fields.phone.setAttribute('aria-invalid', invalid ? 'true' : 'false');
    if (message) fields.phone.focus();
  }

  /* Đang gửi: khoá nút, đổi chữ và hiện dòng báo để khách biết cần chờ. */
  function setSending(on) {
    submit.disabled = on;
    submit.classList.toggle('is-sending', on);
    submit.textContent = on ? 'Đang gửi…' : submitText;
    sending.textContent = on ? 'Đang gửi thông tin, vui lòng chờ trong giây lát.' : '';
  }

  document.addEventListener('click', (e) => {
    const button = e.target.closest('[data-open-form]');
    if (button) open(button);
  });
  popup.addEventListener('click', (e) => { if (e.target === popup || e.target.closest('.popup-close')) popup.close(); });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (submit.disabled) return;
    if (!/^(0|\+?84)[1-9]\d{8,9}$/.test(fields.phone.value.replace(/[\s.()-]/g, ''))) {
      showError('Số điện thoại chưa đúng, ví dụ 0912 345 678.', true);
      return;
    }
    showError('');

    const data = Object.fromEntries(new FormData(form));
    data.page_url = location.href;
    data.referrer = document.referrer;

    setSending(true);
    try {
      const res = await fetch(NHA88.restUrl, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(data) });
      const json = await res.json().catch(() => ({}));
      if (!res.ok || !json.ok) {
        showError(json.message || NHA88.errorText, res.status === 400);
        return;
      }
      form.hidden = true;
      done.hidden = false;
      // Chỗ nối Google Analytics, Pixel (Cài đặt theme > Mã chèn).
      document.dispatchEvent(new CustomEvent('nha88:lead'));
    } catch (err) {
      showError(NHA88.errorText);
    } finally {
      setSending(false);
    }
  });
})();
