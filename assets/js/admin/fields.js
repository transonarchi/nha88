/*
 * Ô nhập của theme trong admin: chọn ảnh (wp.media), thư viện ảnh kéo-thả, danh sách lặp, tab Cài đặt theme.
 * Dùng uỷ quyền sự kiện để chạy cả với dòng mới thêm vào danh sách lặp.
 */
(function () {
  'use strict';

  const $$ = (sel, el) => Array.from((el || document).querySelectorAll(sel));

  /* ---------- Chọn ảnh ---------- */
  function pick(box) {
    const multiple = box.dataset.nha88Media === 'multiple';
    const input = box.querySelector('input[type=hidden]');
    const frame = wp.media({
      title: multiple ? 'Chọn ảnh' : 'Chọn một ảnh',
      library: { type: 'image' },
      multiple: multiple ? 'add' : false,
      button: { text: 'Dùng ảnh này' },
    });

    frame.on('select', () => {
      const chosen = frame.state().get('selection').toJSON();
      if (multiple) {
        const list = box.querySelector('.nha88-gallery');
        const ids = input.value ? input.value.split(',') : [];
        chosen.forEach((att) => {
          if (ids.includes(String(att.id))) return;
          ids.push(String(att.id));
          list.append(galleryItem(att));
        });
        input.value = ids.join(',');
      } else {
        const att = chosen[0];
        input.value = att.id;
        const preview = box.querySelector('.nha88-media__preview');
        preview.textContent = '';
        const img = document.createElement('img');
        img.src = ((att.sizes && (att.sizes.thumbnail || att.sizes.medium)) || att).url;
        img.alt = '';
        preview.append(img);
        box.querySelector('[data-media-clear]').hidden = false;
      }
    });
    frame.open();
  }

  function galleryItem(att) {
    const li = document.createElement('li');
    li.dataset.id = att.id;
    li.draggable = true;
    const img = document.createElement('img');
    img.src = ((att.sizes && att.sizes.thumbnail) || att).url;
    img.alt = '';
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'nha88-gallery__remove';
    btn.setAttribute('aria-label', 'Bỏ ảnh');
    btn.textContent = '×';
    li.append(img, btn);
    return li;
  }

  function syncGallery(list) {
    const input = list.closest('.nha88-media').querySelector('input[type=hidden]');
    input.value = $$('li', list).map((li) => li.dataset.id).join(',');
  }

  /* ---------- Danh sách lặp ---------- */
  function addRow(rep) {
    const tpl = rep.querySelector(':scope > template');
    const i = Number(rep.dataset.next || 0);
    rep.dataset.next = i + 1;
    const rows = rep.querySelector(':scope > .nha88-repeater__rows');
    rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replace(/__i__/g, String(i)));
    const first = rows.lastElementChild.querySelector('input:not([type=hidden]), textarea');
    if (first) first.focus();
  }

  document.addEventListener('click', (e) => {
    const t = e.target;
    const media = t.closest('.nha88-media');

    if (t.closest('[data-media-pick]') && media) {
      e.preventDefault();
      pick(media);
      return;
    }

    if (t.closest('[data-media-clear]') && media) {
      e.preventDefault();
      media.querySelector('input[type=hidden]').value = '';
      media.querySelector('.nha88-media__preview').textContent = '';
      t.hidden = true;
      return;
    }

    if (t.closest('.nha88-gallery__remove')) {
      e.preventDefault();
      const list = t.closest('.nha88-gallery');
      list.removeChild(t.closest('li'));
      syncGallery(list);
      return;
    }

    const rep = t.closest('[data-nha88-repeater]');
    if (t.closest('[data-repeater-add]') && rep) {
      e.preventDefault();
      addRow(rep);
      return;
    }

    const row = t.closest('.nha88-repeater__row');
    if (!row) return;

    if (t.closest('[data-repeater-remove]')) {
      e.preventDefault();
      row.parentNode.removeChild(row);
    } else if (t.closest('[data-repeater-up]')) {
      e.preventDefault();
      if (row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
    } else if (t.closest('[data-repeater-down]')) {
      e.preventDefault();
      if (row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
    } else if (t.closest('.nha88-repeater__head') && !t.closest('button')) {
      row.classList.toggle('is-collapsed');
    }
  });

  // Tiêu đề dòng cập nhật theo ô được chọn làm tiêu đề.
  document.addEventListener('input', (e) => {
    const row = e.target.closest('.nha88-repeater__row');
    if (!row) return;
    const title = row.querySelector('.nha88-repeater__title');
    const key = title && title.dataset.titleField;
    if (key && e.target.name && e.target.name.endsWith('[' + key + ']')) {
      const el = e.target;
      title.textContent = (el.value && (el.selectedOptions ? el.selectedOptions[0].text : el.value)) || 'Dòng mới';
    }
  });

  // Ô số tiền: 85000000 -> 85.000.000
  document.addEventListener('input', (e) => {
    if (!('nha88Money' in e.target.dataset)) return;
    e.target.value = e.target.value.replace(/\D/g, '').replace(/^0+/, '').replace(/\B(?=(\d{3})+$)/g, '.');
  });

  /* ---------- Kéo thả ảnh trong thư viện ---------- */
  let dragging = null;
  document.addEventListener('dragstart', (e) => {
    const li = e.target.closest && e.target.closest('.nha88-gallery li');
    if (!li) return;
    dragging = li;
    li.classList.add('is-dragging');
    e.dataTransfer.effectAllowed = 'move';
  });
  document.addEventListener('dragover', (e) => {
    if (!dragging) return;
    const over = e.target.closest && e.target.closest('.nha88-gallery li');
    if (!over || over === dragging || over.parentNode !== dragging.parentNode) return;
    e.preventDefault();
    const rect = over.getBoundingClientRect();
    over.parentNode.insertBefore(dragging, e.clientX > rect.left + rect.width / 2 ? over.nextSibling : over);
  });
  document.addEventListener('dragend', () => {
    if (!dragging) return;
    dragging.classList.remove('is-dragging');
    syncGallery(dragging.parentNode);
    dragging = null;
  });

  /* ---------- Tab trang Cài đặt theme ---------- */
  const tabs = document.querySelector('[data-nha88-tabs]');
  if (tabs) {
    const show = (key) => {
      const links = $$('.nav-tab', tabs);
      if (!links.some((a) => a.dataset.tab === key)) key = links[0].dataset.tab;
      links.forEach((a) => a.classList.toggle('nav-tab-active', a.dataset.tab === key));
      $$('[data-tab-panel]').forEach((p) => p.classList.toggle('is-active', p.dataset.tabPanel === key));
      // Giữ tab đang mở sau khi bấm Lưu.
      const referer = document.querySelector('input[name=_wp_http_referer]');
      if (referer) referer.value = referer.value.replace(/#.*$/, '') + '#' + key;
    };
    tabs.addEventListener('click', (e) => {
      const a = e.target.closest('.nav-tab');
      if (!a) return;
      e.preventDefault();
      history.replaceState(null, '', '#' + a.dataset.tab);
      show(a.dataset.tab);
    });
    show(location.hash.slice(1));
  }
})();
