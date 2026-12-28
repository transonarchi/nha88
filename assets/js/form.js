/*
 * Popup có form gửi tới REST: đăng ký thi công, đặt lịch hẹn.
 * Mở từ nút [data-open-form="id popup"]; không ghi id thì mở popup đăng ký thi công.
 * Cấu hình từ PHP: window.NHA88 = { restUrl, errorText }.
 */
(function () {
  'use strict';

  /* Dòng "Nhãn: giá trị" trong ô ngữ cảnh; dùng textContent nên tên có ký tự lạ vẫn an toàn. */
  function line(label, value) {
    const el = document.createElement('span');
    const b = document.createElement('b');
    b.textContent = value;
    el.append(label + ': ', b);
    return el;
  }

  /* Gắn xử lý cho một popup, trả về hàm mở popup. */
  function setup(popup) {
    const form = popup.querySelector('form');
    const context = form.querySelector('.context');
    const done = popup.querySelector('.done');
    const error = form.querySelector('.error');
    const fields = form.elements;
    const submit = form.querySelector('[type=submit]');
    const sending = form.querySelector('.sending');
    const submitText = submit.textContent;

    /* Loại căn hộ hoặc nội dung đang xem: chỉ popup đăng ký thi công có ô này. */
    function fillContext({ design, style, unitName, styleName, projectName, context: text }) {
      fields.design_id.value = design || '';
      fields.style_id.value = style || '';
      fields.context.value = text || '';
      context.hidden = !(unitName || text);
      context.replaceChildren();
      if (unitName) {
        context.append(line('Loại căn hộ', unitName), document.createElement('br'));
        if (styleName) context.append(line('Phong cách', styleName), document.createElement('br'));
        context.append(line('Dự án', projectName));
      } else if (text) context.append(line('Đang xem', text));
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

    /* Chỉ đóng khi cả lúc nhấn và lúc thả đều ở ngoài khung: bôi đen chữ kéo lố ra ngoài hoặc bấm vào lề thì giữ nguyên. */
    function isOutside(e) {
      const box = popup.getBoundingClientRect();
      return e.target === popup && (e.clientX < box.left || e.clientX > box.right || e.clientY < box.top || e.clientY > box.bottom);
    }
    let pressedOutside = false;
    popup.addEventListener('pointerdown', (e) => { pressedOutside = isOutside(e); });
    popup.addEventListener('click', (e) => { if (e.target.closest('.popup-close') || (pressedOutside && isOutside(e))) popup.close(); });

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

    return (button) => {
      form.reset();
      form.hidden = false;
      done.hidden = true;
      showError('');
      if (context) fillContext(button.dataset);
      popup.showModal();
      fields.phone.focus();
    };
  }

  const openers = {};
  document.querySelectorAll('dialog[data-form-popup]').forEach((popup) => { openers[popup.id] = setup(popup); });

  document.addEventListener('click', (e) => {
    const button = e.target.closest('[data-open-form]');
    if (button) openers[button.dataset.openForm || 'dang-ky'](button);
  });
})();
