/* Design approval (v2). One dialog serves the four actions of the previous page
   (approve / decline one design, approve / decline all) and posts the same fields
   to the same handlers; see application/views/customer_v2/approval.php. */
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };

  /* ---------- image previews (lightbox) ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.v2-preview');
    if (!b || !window.NPLightbox) return;
    var all = Array.prototype.slice.call(document.querySelectorAll('.vp-mockup-card .v2-preview'));
    window.NPLightbox.open(all.map(function (x) {
      return { src: x.getAttribute('data-src'), name: x.getAttribute('data-name') || '', desc: '' };
    }), Math.max(0, all.indexOf(b)));
  });

  var dlg = $('decideDialog'), form = $('decideForm');
  if (!dlg || !form) return;
  var comment = $('decideComment'), fileField = $('decideFileField'), submit = $('decideSubmit');
  var ids = form.elements.orderdesignid;

  var TEXT = {
    approve: {
      one: ['Approve this design?', 'Approve “{name}”. Once every design is approved, your designer prepares the final files.', 'Approve design', 'Comments', 'For example: Looks great, thank you!'],
      all: ['Approve all designs?', 'Approve every design in this review. Your designer then prepares the final files.', 'Approve all', 'Comments', 'For example: All approved, thank you!']
    },
    decline: {
      one: ['Request changes?', 'Tell your designer what to change on “{name}”. The order goes back to design and is not finished until you approve the new version.', 'Request changes', 'What would you like changed?', 'Be as specific as you can: colours, text, layout…'],
      all: ['Request changes on all designs?', 'Tell your designer what to change. The order goes back to design and is not finished until you approve the new versions.', 'Request changes', 'What would you like changed?', 'Be as specific as you can: colours, text, layout…']
    }
  };

  function open(action, scope, designId, name) {
    var t = TEXT[action][scope];
    form.reset();
    form.querySelectorAll('.invalid').forEach(function (w) { w.classList.remove('invalid'); });
    form.action = form.getAttribute(scope === 'all' ? 'data-all' : 'data-one');
    form.elements.action.value = action;
    ids.value = scope === 'all' ? ids.getAttribute('data-all-ids') : designId;
    // The handlers read approve_design_description or decline_design_description.
    comment.name = action === 'approve' ? 'approve_design_description' : 'decline_design_description';
    comment.placeholder = t[4];
    fileField.hidden = action !== 'decline';
    $('decideTitle').textContent = t[0];
    $('decideText').textContent = t[1].replace('{name}', name || 'this design');
    $('decideCommentLabel').firstChild.nodeValue = t[3];
    submit.textContent = t[2];
    submit.disabled = false;
    dlg.showModal();
    comment.focus();
  }

  document.addEventListener('click', function (e) {
    var one = e.target.closest('[data-decide]');
    if (one) { open(one.getAttribute('data-decide'), 'one', one.getAttribute('data-design'), one.getAttribute('data-name')); return; }
    var all = e.target.closest('[data-decide-all]');
    if (all) open(all.getAttribute('data-decide-all'), 'all');
  });
  document.querySelectorAll('[data-close-dialog]').forEach(function (b) {
    b.addEventListener('click', function () { b.closest('dialog').close(); });
  });

  /* Same required fields as before: comment, signature and the terms box. */
  function valid() {
    var first = null;
    form.querySelectorAll('[data-req]').forEach(function (w) {
      var c = w.querySelector('input, textarea');
      var ok = w.getAttribute('data-req') === 'check' ? c.checked : c.value.trim() !== '';
      w.classList.toggle('invalid', !ok);
      if (!ok && !first) first = c;
    });
    if (first) first.focus();
    return !first;
  }
  form.addEventListener('input', function (e) { var w = e.target.closest('[data-req]'); if (w) w.classList.remove('invalid'); });
  form.addEventListener('change', function (e) { var w = e.target.closest('[data-req]'); if (w) w.classList.remove('invalid'); });
  form.addEventListener('submit', function (e) {
    if (!valid()) { e.preventDefault(); return; }
    submit.disabled = true;
    submit.textContent = 'Sending…';
    form.querySelectorAll('[data-close-dialog]').forEach(function (b) { b.disabled = true; });
  });
})();
