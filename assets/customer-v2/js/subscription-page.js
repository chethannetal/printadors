/* Subscription (v2). Same server flow as the previous page:
   - coupon: welcome/validate_coupon, then the page reloads with ?coupon= (prices recalculated on the server)
   - subscribe: Stripe Checkout token → POST customer/checkout
   - change / cancel: password check at welcome/check_current_password →
     customer/change_package/{id} or customer/cancel_package/{id}                       */
(function () {
  'use strict';
  var cfg = window.SUBSCRIPTION_V2 || {};
  var $ = function (id) { return document.getElementById(id); };
  var toast = function (m) { if (window.NPToast) window.NPToast(m); };
  function post(path, body) {
    return fetch(cfg.base + path, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
      body: new URLSearchParams(body).toString()
    }).then(function (r) { return r.json(); });
  }
  function pageUrl(coupon) {
    var p = new URLSearchParams();
    p.set('designer', cfg.designer);
    if (coupon) p.set('coupon', coupon);
    return cfg.base + 'customer/upgrade_package?' + p.toString();
  }

  /* ---------- coupon ---------- */
  var couponForm = $('couponForm');
  if (couponForm) {
    var code = $('couponCode'), msg = $('couponMsg');
    code.addEventListener('input', function () {
      var pos = code.selectionStart;
      code.value = code.value.replace(/\s+/g, '').toUpperCase();
      try { code.setSelectionRange(pos, pos); } catch (e) { /* ignore */ }
      msg.textContent = ''; msg.className = 'v2-coupon-msg';
    });
    couponForm.addEventListener('submit', function (e) {
      e.preventDefault();
      var v = code.value.trim();
      if (!v) { code.focus(); return; }
      var btn = $('couponApply'); btn.disabled = true; btn.textContent = 'Checking…';
      post('welcome/validate_coupon', { coupon_code: v })
        .then(function (d) {
          if (d && String(d.is_valid) === '1') { location.href = pageUrl(v); return; }
          msg.textContent = 'That coupon code is not valid.'; msg.className = 'v2-coupon-msg bad';
          btn.disabled = false; btn.textContent = 'Apply';
        })
        .catch(function () { msg.textContent = 'Could not check the coupon. Please try again.'; msg.className = 'v2-coupon-msg bad'; btn.disabled = false; btn.textContent = 'Apply'; });
    });
    var rm = $('couponRemove');
    if (rm) rm.addEventListener('click', function () { location.href = pageUrl(''); });
  }

  /* ---------- subscribe (Stripe Checkout, as before) ---------- */
  var handler = null, pendingForm = null, pendingBtn = null;
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-subscribe]');
    if (!b) return;
    if (!window.StripeCheckout || !cfg.stripeKey) { toast('Payment could not load. Please refresh and try again.'); return; }
    if (!handler) {
      handler = window.StripeCheckout.configure({
        key: cfg.stripeKey,
        image: cfg.base + 'assets/minible/images/logo-sm.png',
        locale: 'auto',
        token: function (token) {
          if (!pendingForm) return;
          pendingForm.elements.stripeToken.value = token.id;
          pendingForm.elements.stripeEmail.value = token.email || '';
          document.querySelectorAll('[data-subscribe]').forEach(function (x) { x.disabled = true; });
          pendingBtn.textContent = 'Subscribing…';
          pendingForm.submit();
        }
      });
    }
    pendingForm = b.closest('form'); pendingBtn = b;
    handler.open({
      name: 'Printadors', description: b.getAttribute('data-label'), panelLabel: 'Pay {{amount}}',
      amount: parseInt(b.getAttribute('data-amount'), 10) || undefined, currency: 'usd',
      email: cfg.email || undefined, zipCode: false
    });
  });

  /* ---------- payments table paging (rows are rendered by the server, newest first) ---------- */
  (function () {
    var body = $('payBody'), pager = $('payPager'), summary = $('paySummary'), sizeSel = $('paySize');
    if (!body || !pager) return;
    var rows = Array.prototype.slice.call(body.querySelectorAll('tr[data-pay]'));
    var page = 1, size = 10;
    var CHEV_L = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
    var CHEV_R = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
    function items(cur, total) {
      var out = [], i;
      if (total <= 7) { for (i = 1; i <= total; i++) out.push(i); return out; }
      var s = Math.max(2, cur - 1), e = Math.min(total - 1, cur + 1);
      out.push(1); if (s > 2) out.push('…');
      for (i = s; i <= e; i++) out.push(i);
      if (e < total - 1) out.push('…'); out.push(total);
      return out;
    }
    function render() {
      var total = rows.length, pages = Math.max(1, Math.ceil(total / size));
      page = Math.min(Math.max(1, page), pages);
      var start = (page - 1) * size, end = Math.min(start + size, total);
      rows.forEach(function (r, i) { r.hidden = i < start || i >= end; });
      summary.textContent = 'Showing ' + (start + 1) + '–' + end + ' of ' + total + ' payment' + (total === 1 ? '' : 's');
      // Hide the size picker when every payment already fits on one page.
      sizeSel.closest('.od-size').hidden = total <= 10;
      if (pages <= 1) { pager.innerHTML = ''; return; }
      pager.innerHTML =
        '<button type="button" class="od-pg" data-page="' + (page - 1) + '" aria-label="Previous page"' + (page === 1 ? ' disabled' : '') + '>' + CHEV_L + '</button>' +
        items(page, pages).map(function (p) {
          return p === '…' ? '<span class="od-gap" aria-hidden="true">…</span>'
            : '<button type="button" class="od-pg od-num-btn" data-page="' + p + '" aria-label="Page ' + p + '"' + (p === page ? ' aria-current="page"' : '') + '>' + p + '</button>';
        }).join('') +
        '<span class="od-pageinfo">Page ' + page + ' of ' + pages + '</span>' +
        '<button type="button" class="od-pg" data-page="' + (page + 1) + '" aria-label="Next page"' + (page === pages ? ' disabled' : '') + '>' + CHEV_R + '</button>';
    }
    pager.addEventListener('click', function (e) {
      var b = e.target.closest('[data-page]');
      if (!b || b.disabled) return;
      page = parseInt(b.getAttribute('data-page'), 10);
      render();
      var f = pager.querySelector('[aria-current="page"]') || pager.querySelector('.od-pg:not([disabled])');
      if (f) f.focus();
      var top = body.closest('.od-card').getBoundingClientRect().top;
      if (top < 0) body.closest('.od-card').scrollIntoView({ block: 'start' });
    });
    sizeSel.addEventListener('change', function () { size = parseInt(sizeSel.value, 10) || 10; page = 1; render(); });
    render();
  })();

  /* ---------- change / cancel with password ---------- */
  var dlg = $('confirmDialog'), form = $('confirmForm'), pw = $('confirmPassword'), err = $('confirmError'), submit = $('confirmSubmit');
  var target = null;
  function setError(m) { err.textContent = m; pw.closest('.np-field').classList.toggle('invalid', !!m); }
  function open(opts) {
    target = opts.url;
    $('confirmTitle').textContent = opts.title;
    $('confirmText').textContent = opts.text;
    submit.textContent = opts.ok;
    submit.classList.toggle('subscription-cancel-confirm', !!opts.danger);
    $('confirmCancel').textContent = opts.keep;
    form.reset(); setError(''); submit.disabled = false;
    dlg.showModal(); pw.focus();
  }
  document.querySelectorAll('[data-close-dialog]').forEach(function (b) { b.addEventListener('click', function () { b.closest('dialog').close(); }); });

  document.addEventListener('click', function (e) {
    var ch = e.target.closest('[data-change-package]');
    if (ch) {
      open({
        url: cfg.base + 'customer/change_package/' + encodeURIComponent(ch.getAttribute('data-change-package')),
        title: 'Change to ' + ch.getAttribute('data-name') + '?',
        text: 'Your subscription will switch to this package (' + ch.getAttribute('data-price') + '). The difference is charged or credited right away. Enter your password to confirm.',
        ok: 'Change package', keep: 'Keep current package', danger: false
      });
    }
  });
  var cancelBtn = $('cancelSubscription');
  if (cancelBtn) cancelBtn.addEventListener('click', function () {
    open({
      url: cfg.base + 'customer/cancel_package/' + encodeURIComponent(cancelBtn.getAttribute('data-package')),
      title: 'Cancel your subscription?',
      text: (cancelBtn.getAttribute('data-name') || 'Your package') + ' will stay active until the end of the current period and then stop renewing. Enter your password to confirm.',
      ok: 'Cancel subscription', keep: 'Keep subscription', danger: true
    });
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!pw.value) { setError('Enter your password.'); pw.focus(); return; }
    submit.disabled = true; setError('');
    post('welcome/check_current_password', { password: pw.value })
      .then(function (d) {
        if (d && String(d.status) === '1') {
          submit.textContent = 'Please wait…';
          $('confirmCancel').disabled = true;
          location.href = target;           // the server takes a few seconds, then returns here with a message
        } else {
          submit.disabled = false; setError('That password is incorrect. Please try again.'); pw.select();
        }
      })
      .catch(function () { submit.disabled = false; setError('Could not verify your password. Please try again.'); });
  });
})();
