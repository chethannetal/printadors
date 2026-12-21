/* Edit order (v2). The form posts normally to customer/edit_order?id=…; this adds the
   design-type picker, the fields each design type needs, the description editor,
   reference-file rows and the same required-field checks as before. */
(function () {
  'use strict';
  var cfg = window.EDIT_ORDER_V2 || { subs: {} };
  var $ = function (id) { return document.getElementById(id); };
  var form = $('editForm');
  if (!form) return;

  var IMG_EXT = /\.(png|jpe?g|gif|webp|jfif)$/i;
  var ICON_IMG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>';

  /* ---------- description: keep only simple formatting (same rules as the new-order page) ---------- */
  var ALLOWED = { P: 1, BR: 1, B: 1, STRONG: 1, I: 1, EM: 1, U: 1, UL: 1, OL: 1, LI: 1, H2: 1, H3: 1, BLOCKQUOTE: 1, A: 1 };
  var DROP = { SCRIPT: 1, STYLE: 1, IFRAME: 1, OBJECT: 1, EMBED: 1, LINK: 1, META: 1, FORM: 1, INPUT: 1, BUTTON: 1, TEXTAREA: 1, SELECT: 1, SVG: 1, MATH: 1, IMG: 1 };
  function sanitize(html) {
    var tpl = document.createElement('template');
    tpl.innerHTML = html || '';
    (function clean(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (ch) {
        if (ch.nodeType === 3) return;
        if (ch.nodeType !== 1 || DROP[ch.tagName]) { ch.remove(); return; }
        clean(ch);
        if (!ALLOWED[ch.tagName]) { ch.replaceWith.apply(ch, Array.prototype.slice.call(ch.childNodes)); return; }
        Array.prototype.slice.call(ch.attributes).forEach(function (a) { if (!(ch.tagName === 'A' && a.name === 'href')) ch.removeAttribute(a.name); });
        if (ch.tagName === 'A') {
          var href = ch.getAttribute('href') || '';
          if (/^(https?:\/\/|mailto:)/i.test(href)) { ch.setAttribute('target', '_blank'); ch.setAttribute('rel', 'noopener noreferrer'); }
          else ch.removeAttribute('href');
        }
      });
    })(tpl.content);
    return tpl.innerHTML;
  }
  var editor = $('descEditor'), descValue = $('descValue');
  var initial = descValue.value;
  // Older orders were saved as plain text; keep their line breaks.
  editor.innerHTML = /<[a-z][\s\S]*>/i.test(initial) ? sanitize(initial) : initial.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/\n/g, '<br>');
  var savedRange = null;
  document.addEventListener('selectionchange', function () {
    var s = window.getSelection();
    if (s.rangeCount && editor.contains(s.anchorNode)) savedRange = s.getRangeAt(0).cloneRange();
  });
  form.querySelector('.np-rte-bar').addEventListener('mousedown', function (e) { if (e.target.closest('button')) e.preventDefault(); });
  form.querySelector('.np-rte-bar').addEventListener('click', function (e) {
    var b = e.target.closest('[data-cmd]'); if (!b) return;
    editor.focus();
    if (savedRange) { var s = window.getSelection(); s.removeAllRanges(); s.addRange(savedRange); }
    var cmd = b.getAttribute('data-cmd');
    if (cmd === 'link') {
      var url = window.prompt('Link address (for example https://example.com)');
      if (url) { url = url.trim(); if (!/^(https?:\/\/|mailto:)/i.test(url)) url = 'https://' + url; document.execCommand('createLink', false, url); }
    } else {
      document.execCommand(cmd, false, null);
    }
    editor.dispatchEvent(new Event('input', { bubbles: true }));
  });

  /* ---------- design type ---------- */
  var tabs = $('catTabs');
  function showPanel(i, focus) {
    tabs.querySelectorAll('.np-tab').forEach(function (t) {
      var on = Number(t.dataset.index) === i;
      t.setAttribute('aria-selected', on); t.tabIndex = on ? 0 : -1;
      if (on && focus) t.focus();
    });
    form.querySelectorAll('[data-panel]').forEach(function (p) { p.hidden = Number(p.dataset.panel) !== i; });
  }
  if (tabs) {
    tabs.addEventListener('click', function (e) { var t = e.target.closest('.np-tab'); if (t) showPanel(Number(t.dataset.index), false); });
    tabs.addEventListener('keydown', function (e) {
      var keys = ['ArrowRight', 'ArrowLeft', 'Home', 'End']; if (keys.indexOf(e.key) === -1) return;
      e.preventDefault();
      var all = tabs.querySelectorAll('.np-tab'), n = all.length, i = Number(tabs.querySelector('[aria-selected="true"]').dataset.index);
      i = e.key === 'ArrowRight' ? (i + 1) % n : e.key === 'ArrowLeft' ? (i - 1 + n) % n : e.key === 'Home' ? 0 : n - 1;
      showPanel(i, true);
    });
  }
  function isoDate(days) {
    var d = new Date(); d.setDate(d.getDate() + (days || 0));
    return d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
  }
  function fmtDate(iso) { var p = iso.split('-'); return new Date(+p[0], p[1] - 1, +p[2]).toLocaleDateString(undefined, { month: 'short', day: 'numeric', year: 'numeric' }); }
  function applySub(id) {
    var s = cfg.subs[id]; if (!s) return;
    $('subCategory').value = id;
    form.querySelectorAll('.v2-tile').forEach(function (t) { t.setAttribute('aria-pressed', Number(t.dataset.sub) === id); });
    // Show only the fields this design type needs; hidden fields are not sent.
    form.querySelectorAll('[data-when]').forEach(function (f) {
      var on = !!s[f.getAttribute('data-when')];
      f.hidden = !on; f.classList.remove('invalid');
      f.querySelectorAll('input, select').forEach(function (c) { c.disabled = !on; });
    });
    var due = $('fDue');
    if (due) {
      var min = isoDate(s.due_days);
      due.min = min;
      if (!due.value || due.value < min) due.value = min;
      $('fDueHelp').textContent = 'Earliest available: ' + fmtDate(min);
      $('fDueErr').textContent = 'Pick a due date on or after ' + fmtDate(min) + '.';
    }
    if ($('sumType')) $('sumType').textContent = s.name;
  }
  form.addEventListener('click', function (e) {
    var t = e.target.closest('.v2-tile'); if (t) applySub(Number(t.dataset.sub));
  });
  applySub(Number($('subCategory').value));

  /* ---------- reference files ---------- */
  function newRow() {
    var d = document.createElement('div');
    d.className = 'np-attach-row v2-new-att';
    d.innerHTML = '<button type="button" class="np-thumb li-attach-thumb" disabled aria-label="No image selected">' + ICON_IMG + '</button>' +
      '<input type="text" class="np-control" name="attach_description[]" placeholder="Enter description" aria-label="Description">' +
      '<input type="file" class="np-control" name="attach_file[]" aria-label="File">' +
      '<button type="button" class="np-btn np-btn-ghost np-sm" data-remove-file>Delete</button>';
    return d;
  }
  function syncHead() { $('newHead').hidden = !$('newRows').children.length; }
  $('addFile').addEventListener('click', function () {
    var r = newRow(); $('newRows').appendChild(r); syncHead(); r.querySelector('input[type="text"]').focus();
  });
  form.addEventListener('click', function (e) {
    var del = e.target.closest('[data-remove-file]'); if (!del) return;
    var row = del.closest('.np-attach-row');
    if (row._url) URL.revokeObjectURL(row._url);
    var list = row.parentNode;
    row.remove();
    if (list.id === 'savedFiles' && !list.children.length) list.remove();
    syncHead();
  });
  form.addEventListener('change', function (e) {
    if (!e.target.matches('input[type="file"]')) return;
    var row = e.target.closest('.np-attach-row'), btn = row.querySelector('.li-attach-thumb'), file = e.target.files[0];
    if (row._url) { URL.revokeObjectURL(row._url); row._url = null; }
    btn.disabled = true; btn.innerHTML = ICON_IMG; delete btn.dataset.src;
    if (!file) return;
    if (!(file.type.indexOf('image/') === 0 || IMG_EXT.test(file.name))) { btn.textContent = (file.name.split('.').pop() || 'file').slice(0, 4).toUpperCase(); return; }
    row._url = URL.createObjectURL(file);
    btn.innerHTML = '<img src="' + row._url + '" alt="">';
    btn.disabled = false; btn.dataset.src = row._url; btn.dataset.name = file.name;
    btn.classList.add('v2-preview');
  });
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.v2-preview'); if (!b || !window.NPLightbox || b.disabled) return;
    var all = Array.prototype.slice.call(form.querySelectorAll('.v2-preview:not([disabled])'));
    window.NPLightbox.open(all.map(function (x) { return { src: x.dataset.src, name: x.dataset.name || '', desc: '' }; }), Math.max(0, all.indexOf(b)));
  });

  /* ---------- checks before saving (same required fields as before) ---------- */
  function ok(w) {
    if (w.hidden) return true;
    var kind = w.getAttribute('data-req');
    if (kind === 'chips') return !!w.querySelector('input:checked');
    if (kind === 'rte') return editor.textContent.trim() !== '';
    var c = w.querySelector('input, select');
    if (kind === 'date') return !!c.value && (!c.min || c.value >= c.min);
    return c.value.trim() !== '';
  }
  form.addEventListener('input', function (e) { var w = e.target.closest('[data-req]'); if (w) w.classList.remove('invalid'); });
  form.addEventListener('change', function (e) { var w = e.target.closest('[data-req]'); if (w) w.classList.remove('invalid'); });
  var sending = false;
  form.addEventListener('submit', function (e) {
    if (sending) { e.preventDefault(); return; }
    var first = null;
    form.querySelectorAll('[data-req]').forEach(function (w) {
      var good = ok(w); w.classList.toggle('invalid', !good);
      if (!good && !first) first = w;
    });
    if (first) {
      e.preventDefault();
      first.scrollIntoView({ behavior: 'smooth', block: 'center' });
      var c = first.querySelector('input:not([type="hidden"]), select, [contenteditable]'); if (c) c.focus({ preventScroll: true });
      return;
    }
    descValue.value = sanitize(editor.innerHTML);
    sending = true;
    form.querySelectorAll('.js-save').forEach(function (b) { b.disabled = true; b.textContent = 'Saving…'; });
  });
})();
