/* Order details (v2). Forms post to the existing handlers; this file only adds
   previews, dialogs, attachment rows and the same validation rules as before. */
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };
  var toast = function (m) { if (window.NPToast) window.NPToast(m); };
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  /* ---------- image previews (lightbox) ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.v2-preview');
    if (!b || !window.NPLightbox) return;
    var group = b.closest('.vp-mockup-card, .vp-final-files, .vp-attach, .vp-order-note') || document;
    var all = Array.prototype.slice.call(group.querySelectorAll('.v2-preview'));
    window.NPLightbox.open(all.map(function (x) {
      return { src: x.getAttribute('data-src'), name: x.getAttribute('data-name') || '', desc: x.getAttribute('data-desc') || '' };
    }), Math.max(0, all.indexOf(b)));
  });

  /* ---------- validation helper ---------- */
  function check(form) {
    var first = null;
    form.querySelectorAll('[data-req]').forEach(function (w) {
      if (w.closest('[hidden]')) return;
      var c = w.querySelector('input, textarea, select');
      var v = (c.value || '').trim();
      var ok = w.dataset.req === 'email' ? EMAIL_RE.test(v) : v !== '';
      w.classList.toggle('invalid', !ok);
      if (!ok && !first) first = c;
    });
    if (first) first.focus();
    return !first;
  }
  document.addEventListener('input', function (e) {
    var w = e.target.closest('[data-req]');
    if (w) w.classList.remove('invalid');
  });
  function lockOnSubmit(form) {
    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = true; b.textContent = 'Sending…'; });
  }

  /* ---------- dialogs ---------- */
  document.querySelectorAll('[data-close-dialog]').forEach(function (b) {
    b.addEventListener('click', function () { b.closest('dialog').close(); });
  });
  function bindDialogForm(form) {
    if (!form) return;
    form.addEventListener('submit', function (e) {
      if (!check(form)) { e.preventDefault(); return; }
      lockOnSubmit(form);
    });
  }

  // Share a final file (welcome/share_printable_file, same fields as before)
  var shareDialog = $('shareDialog');
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-share]');
    if (!b || !shareDialog) return;
    $('shareForm').reset();
    $('shareForm').querySelectorAll('.invalid').forEach(function (w) { w.classList.remove('invalid'); });
    $('sharePath').value = b.getAttribute('data-share');
    shareDialog.showModal();
    $('shareEmail').focus();
  });
  bindDialogForm($('shareForm'));

  // Request an additional final file (customer/request_additional_file)
  if ($('requestFinalFile') && $('requestDialog')) {
    $('requestFinalFile').addEventListener('click', function () {
      $('requestForm').reset();
      $('requestDialog').showModal();
      $('requestMessage').focus();
    });
    bindDialogForm($('requestForm'));
  }

  /* ---------- notes (welcome/manage_notes) ---------- */
  var noteForm = $('noteForm');
  if (noteForm) {
    var toggle = $('noteAttachToggle'), box = $('noteAttachBox'), rows = $('noteAttachRows');
    function noteRow() {
      return '<div class="np-attach-row v2-note-att"><span class="np-thumb" aria-hidden="true">FILE</span>' +
        '<input type="file" name="attach_file[]" class="np-control" aria-label="Attachment file">' +
        '<span class="v2-file-name"></span>' +
        '<button type="button" class="np-btn np-btn-ghost np-sm" data-remove-note-file>Remove</button></div>';
    }
    function syncAttach() {
      box.hidden = !toggle.checked;
      if (toggle.checked && !rows.children.length) rows.innerHTML = noteRow();
      rows.querySelectorAll('input[type="file"]').forEach(function (f) { f.disabled = !toggle.checked; });
    }
    toggle.addEventListener('change', syncAttach);
    $('noteAttachAdd').addEventListener('click', function () {
      if (rows.children.length >= 10) { toast('You can attach up to 10 files to one note.'); return; }
      rows.insertAdjacentHTML('beforeend', noteRow());
    });
    rows.addEventListener('click', function (e) {
      var b = e.target.closest('[data-remove-note-file]');
      if (!b) return;
      b.closest('.np-attach-row').remove();
      if (!rows.children.length) { toggle.checked = false; syncAttach(); }
    });
    rows.addEventListener('change', function (e) {
      if (!e.target.matches('input[type="file"]')) return;
      var f = e.target.files[0], row = e.target.closest('.np-attach-row');
      row.querySelector('.np-thumb').textContent = f ? ((f.name.split('.').pop() || 'file').slice(0, 4).toUpperCase()) : 'FILE';
    });
    noteForm.addEventListener('submit', function (e) {
      if (!check(noteForm)) { e.preventDefault(); return; }
      if (toggle.checked) {
        // drop empty file rows so the server only receives real files
        rows.querySelectorAll('input[type="file"]').forEach(function (f) { if (!f.files.length) f.disabled = true; });
        if (!rows.querySelector('input[type="file"]:not([disabled])')) { toggle.checked = false; }
      }
      lockOnSubmit(noteForm);
    });
    syncAttach();
  }

  /* ---------- review (customer/review) ---------- */
  var reviewForm = $('reviewForm');
  if (reviewForm) {
    $('openReview').addEventListener('click', function () {
      reviewForm.hidden = false;
      $('openReview').hidden = true;
      reviewForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
    $('cancelReview').addEventListener('click', function () {
      reviewForm.hidden = true;
      $('openReview').hidden = false;
    });
    reviewForm.addEventListener('submit', function (e) {
      // Same rules as before: every question answered, a star rating and a comment.
      var missing = [];
      reviewForm.querySelectorAll('[data-question]').forEach(function (q, i) {
        var answered = !!q.querySelector('input[type="radio"]:checked');
        q.classList.toggle('v2-unanswered', !answered);
        if (!answered) missing.push(i + 1);
      });
      if (missing.length) { e.preventDefault(); toast('Please answer question ' + missing.join(', ') + '.'); return; }
      if (!reviewForm.querySelector('input[name="rating"]:checked')) { e.preventDefault(); toast('Please give a star rating.'); return; }
      if (!$('reviewComment').value.trim()) { e.preventDefault(); $('reviewComment').focus(); toast('Please add a comment.'); return; }
      lockOnSubmit(reviewForm);
    });
    reviewForm.addEventListener('change', function (e) {
      var q = e.target.closest('[data-question]');
      if (q) q.classList.remove('v2-unanswered');
    });
  }

  /* ---------- print ---------- */
  if ($('printBtn')) $('printBtn').addEventListener('click', function () { window.print(); });
})();
