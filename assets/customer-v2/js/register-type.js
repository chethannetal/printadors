/* Choose your plan (v2) — customer/register_type.
   - Plan type / billing / designers filter the server-rendered plan cards (no reload).
   - Subscribe: Stripe Checkout token → POST customer/checkout, same as the Subscription page.
   - Just paid: the page re-checks every few seconds until Stripe confirms the plan. */
(function () {
  'use strict';
  var cfg = window.REGISTER_TYPE_V2 || {};
  var $ = function (id) { return document.getElementById(id); };
  var toast = function (m) { if (window.NPToast) window.NPToast(m); };

  /* ---------- waiting for Stripe's confirmation ---------- */
  if (cfg.activating) {
    var tries = 0;
    try { tries = parseInt(sessionStorage.getItem('rtActivatingTries') || '0', 10) || 0; } catch (e) { /* storage blocked */ }
    if (tries < 12) {
      try { sessionStorage.setItem('rtActivatingTries', String(tries + 1)); } catch (e) { /* ignore */ }
      setTimeout(function () { location.reload(); }, 5000);
    }
    return;
  }
  try { sessionStorage.removeItem('rtActivatingTries'); } catch (e) { /* ignore */ }

  /* ---------- filters ---------- */
  var list = $('rtPlans'), empty = $('rtEmpty'), emptyText = $('rtEmptyText'), designerGroup = $('rtDesignerGroup');
  if (!list) return;
  var cards = Array.prototype.slice.call(list.querySelectorAll('.subscription-plan'));
  function picked(name) {
    var el = document.querySelector('input[name="' + name + '"]:checked');
    return el ? el.value : '';
  }
  function apply() {
    var type = picked('rt_type'), cycle = picked('rt_billing'), designers = picked('rt_designer');
    var shown = 0;
    cards.forEach(function (c) {
      var ok = c.getAttribute('data-type') === type && c.getAttribute('data-cycle') === cycle &&
        (type === 'shopify' || c.getAttribute('data-designers') === designers);
      c.hidden = !ok;
      if (ok) shown++;
    });
    list.className = 'subscription-plans' + (shown && shown < 3 ? ' v2-plans-' + shown : '');
    list.hidden = !shown;
    if (designerGroup) designerGroup.hidden = (type === 'shopify');
    if (empty) {
      empty.hidden = !!shown;
      emptyText.textContent = 'There is no ' + (cycle === 'annual' ? 'annual' : 'monthly') + ' ' +
        ((cfg.labels && cfg.labels[type]) || type) + ' plan' + (type === 'shopify' ? '' : ' for ' + designers + ' designer' + (designers === '1' ? '' : 's')) +
        '. Try ' + (cycle === 'annual' ? 'monthly' : 'annual') + ' billing' + (type === 'shopify' ? '.' : ' or a different number of designers.');
    }
    // Keep the choice in the address so a reload (or coming back after an error) shows the same plans.
    try {
      var q = new URLSearchParams();
      q.set('type', type); q.set('billing', cycle);
      if (type !== 'shopify' && designers) q.set('designer', designers);
      history.replaceState(null, '', location.pathname + '?' + q.toString());
    } catch (e) { /* ignore */ }
  }
  document.querySelectorAll('input[name="rt_type"], input[name="rt_billing"], input[name="rt_designer"]').forEach(function (r) {
    r.addEventListener('change', apply);
  });
  apply();

  /* ---------- Shopify store setup add-on (one-time, added to the amount paid today) ---------- */
  var money = function (cents) {
    var n = cents / 100;
    return '$' + (n % 1 === 0 ? n.toLocaleString('en-US') : n.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));
  };
  function addonCents(form) {
    var a = form && form.querySelector('input[name="store_setup"]');
    return (a && a.checked) ? (parseInt(a.getAttribute('data-addon'), 10) || 0) : 0;
  }
  function updateDue(form) {
    var due = form.querySelector('[data-due]'), b = form.querySelector('[data-subscribe]');
    if (due && b) due.textContent = money((parseInt(b.getAttribute('data-amount'), 10) || 0) + addonCents(form));
  }
  document.querySelectorAll('input[name="store_setup"]').forEach(function (a) {
    a.addEventListener('change', function () { updateDue(a.form); });
    updateDue(a.form); // a checkbox the browser restored after Back
  });

  /* ---------- subscribe (Stripe Checkout) ---------- */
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
    var extra = addonCents(pendingForm);
    var amount = (parseInt(b.getAttribute('data-amount'), 10) || 0) + extra;
    handler.open({
      name: 'Printadors', description: b.getAttribute('data-label') + (extra ? ' + Shopify store setup ' + money(extra) : ''), panelLabel: 'Pay {{amount}}',
      amount: amount || undefined, currency: 'usd',
      email: cfg.email || undefined, zipCode: false
    });
  });
})();
