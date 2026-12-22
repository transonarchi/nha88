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
    rows.insertAdjacentHTML('beforeend', tpl.innerHTML.replaceAll(rep.dataset.mark, String(i)));
    if (rep.classList.contains('is-tabs')) { openTab(rep, rows.lastElementChild); return; }
    const first = rows.lastElementChild.querySelector('input:not([type=hidden]), textarea');
    if (first) first.focus();
  }

  /* ---------- Danh sách lặp dạng tab (phương án theo phong cách) ---------- */
  // Theo id bài: địa chỉ trang đổi sau khi bấm Cập nhật.
  const TAB_KEY = 'nha88-tab-' + ((document.getElementById('post_ID') || {}).value || '');
  const rowsOf = (rep) => $$(':scope > .nha88-repeater__rows > .nha88-repeater__row', rep);
  const titleOf = (row) => row.querySelector('.nha88-repeater__title').textContent;

  /* Mở một tab: vẽ lại thanh tab theo thứ tự dòng, khoá phong cách đã dùng ở tab khác. */
  function openTab(rep, active) {
    const rows = rowsOf(rep);
    let bar = rep.querySelector(':scope > .nha88-tabbar');
    if (!bar) {
      bar = document.createElement('div');
      bar.className = 'nha88-tabbar';
      rep.prepend(bar);
      bar.addEventListener('click', (e) => { if (e.target.dataset.tab) openTab(rep, rowsOf(rep)[e.target.dataset.tab]); });
    }
    active = active || rows[0];
    rows.forEach((row) => row.classList.toggle('is-active', row === active));
    bar.replaceChildren(...rows.map((row, i) => {
      const tab = document.createElement('button');
      tab.type = 'button';
      tab.dataset.tab = i;
      tab.textContent = titleOf(row);
      tab.setAttribute('aria-pressed', row === active);
      return tab;
    }), rep.querySelector(':scope > [data-repeater-add]') || bar.lastElementChild);
    // Giữ tab đang mở sau khi bấm Cập nhật.
    try { sessionStorage.setItem(TAB_KEY, titleOf(active)); } catch (err) { /* không bắt buộc */ }

    const selects = rows.map((row) => row.querySelector('select[name$="[' + rep.dataset.unique + ']"]')).filter(Boolean);
    selects.forEach((select) => $$('option', select).forEach((option) => {
      option.disabled = option.value !== '' && selects.some((other) => other !== select && other.value === option.value);
    }));
  }

  $$('.nha88-repeater.is-tabs').forEach((rep) => {
    // Xếp tab theo tên phong cách, giống thứ tự nút trên trang dự án.
    const rows = rowsOf(rep).sort((a, b) => titleOf(a).localeCompare(titleOf(b), 'vi', { numeric: true }));
    rep.querySelector(':scope > .nha88-repeater__rows').append(...rows);
    let saved = '';
    try { saved = sessionStorage.getItem(TAB_KEY); } catch (err) { /* không bắt buộc */ }
    openTab(rep, rows.find((row) => titleOf(row) === saved));
  });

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
    const isTab = rep.classList.contains('is-tabs');

    if (t.closest('[data-repeater-remove]')) {
      e.preventDefault();
      if (isTab && !confirm('Xoá phong cách "' + titleOf(row) + '" cùng mọi dữ liệu trong tab này?')) return;
      const next = row.nextElementSibling || row.previousElementSibling;
      row.parentNode.removeChild(row);
      if (isTab) openTab(rep, next);
      return;
    }

    if (t.closest('[data-repeater-up]')) {
      e.preventDefault();
      if (row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
    } else if (t.closest('[data-repeater-down]')) {
      e.preventDefault();
      if (row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
    } else if (!isTab && t.closest('.nha88-repeater__head') && !t.closest('button')) {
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
      const rep = row.closest('[data-nha88-repeater]');
      if (rep.classList.contains('is-tabs')) openTab(rep, row);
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
