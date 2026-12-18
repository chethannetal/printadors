/* Profile settings (v2). Forms post to the existing handlers; this adds the same
   validation rules as the previous page, the country/state/city lists, contact and
   card actions (same AJAX endpoints and fields), and Stripe Checkout for "Add card". */
(function () {
  'use strict';
  var cfg = window.PROFILE_V2 || {};
  var $ = function (id) { return document.getElementById(id); };
  var toast = function (m) { if (window.NPToast) window.NPToast(m); };

  /* ---------- validation (rules from the previous page) ---------- */
  var NAME_RE = /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/;
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  function phoneOk(v) { var d = v.replace(/\D/g, ''); return /^\+?[\d\s().-]+$/.test(v) && d.length >= 7 && d.length <= 15; }
  var RULES = {
    name: function (v) { return v.length >= 2 && v.length <= 50 && NAME_RE.test(v); },
    email: function (v) { return EMAIL_RE.test(v); },
    phone: phoneOk,
    current: function (v) { return v.length > 0; },
    min6: function (v) { return v.length >= 6; },
    match: function (v, f) { var n = f.querySelector('[data-v="min6"] input'); return v.length > 0 && (!n || v === n.value); }
  };
  function validate(form) {
    var first = null;
    form.querySelectorAll('[data-v]').forEach(function (w) {
      var input = w.querySelector('input, select, textarea');
      var ok = RULES[w.getAttribute('data-v')](input.value.trim(), form);
      w.classList.toggle('invalid', !ok);
      if (!ok && !first) first = input;
    });
    if (first) first.focus();
    return !first;
  }
  document.addEventListener('input', function (e) {
    var w = e.target.closest('[data-v]');
    if (w) w.classList.remove('invalid');
  });
  function busy(form, label) {
    form.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = true; if (label) b.textContent = label; });
  }

  var profileForm = $('profileForm');
  profileForm.addEventListener('submit', function (e) {
    if (!validate(profileForm)) {
      e.preventDefault();
      var bad = profileForm.querySelector('.invalid');
      if (bad) bad.closest('.pf-card').scrollIntoView({ behavior: 'smooth', block: 'start' });
      return;
    }
    busy(profileForm, 'Saving…');
  });

  /* ---------- section nav highlight ---------- */
  var navLinks = Array.prototype.slice.call(document.querySelectorAll('#pfNav a[href^="#"]'));
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (en) {
        if (!en.isIntersecting) return;
        navLinks.forEach(function (a) { a.setAttribute('aria-current', a.getAttribute('href') === '#' + en.target.id ? 'true' : 'false'); });
      });
    }, { rootMargin: '-90px 0px -60% 0px' });
    navLinks.forEach(function (a) { var s = document.querySelector(a.getAttribute('href')); if (s) io.observe(s); });
  }

  /* ---------- country / state / city (welcome/fetch_*) ---------- */
  var country = $('adCountry'), state = $('adState'), city = $('adCity');
  var loaded = { country: '', state: '', city: '' };
  function fill(select, rows, label, keep) {
    var cur = keep ? select.value : '';
    select.innerHTML = '<option value="">' + label + '</option>' + rows.map(function (r) {
      var o = document.createElement('option');
      o.value = r.slug; o.textContent = r.text;
      if (r.slug === cur) o.selected = true;
      return o.outerHTML;
    }).join('');
  }
  function load(kind, parent) {
    var url = cfg.base + 'welcome/fetch_' + kind + (parent ? '?parent_id=' + encodeURIComponent(parent) : '');
    return fetch(url, { credentials: 'same-origin' }).then(function (r) { return r.json(); }).then(function (res) {
      return (res && res.data ? res.data : []).map(function (x) {
        return { slug: x.slug, text: kind === 'state' && x.location_code ? x.location_code + ' - ' + x.location : x.location };
      });
    });
  }
  function ensure(kind, select, parent, label) {
    var key = parent || '-';
    if (loaded[kind] === key) return;
    loaded[kind] = key;
    load(kind, parent).then(function (rows) { fill(select, rows, label, true); }).catch(function () { loaded[kind] = ''; });
  }
  // Lists load when the field is used, so the page does not fetch thousands of cities up front.
  country.addEventListener('focus', function () { ensure('country', country, '', 'Select a country'); });
  state.addEventListener('focus', function () { if (country.value) ensure('state', state, country.value, 'Select a state'); });
  city.addEventListener('focus', function () { if (state.value) ensure('city', city, state.value, 'Select a city'); });
  country.addEventListener('change', function () {
    fill(state, [], 'Select a state'); fill(city, [], 'Select a city');
    loaded.state = loaded.city = '';
    if (country.value) ensure('state', state, country.value, 'Select a state');
  });
  state.addEventListener('change', function () {
    fill(city, [], 'Select a city'); loaded.city = '';
    if (state.value) ensure('city', city, state.value, 'Select a city');
  });

  /* ---------- dialogs ---------- */
  document.querySelectorAll('[data-close-dialog]').forEach(function (b) {
    b.addEventListener('click', function () { b.closest('dialog').close(); });
  });
  var confirmDialog = $('confirmDialog'), confirmAction = null;
  function ask(title, text, okLabel, danger, fn) {
    $('confirmTitle').textContent = title;
    $('confirmText').textContent = text;
    $('confirmOk').textContent = okLabel;
    $('confirmOk').classList.toggle('subscription-cancel-confirm', !!danger);
    confirmAction = fn;
    confirmDialog.showModal();
  }
  confirmDialog.addEventListener('close', function () {
    var fn = confirmAction; confirmAction = null;
    if (confirmDialog.returnValue === 'confirm' && fn) fn();
  });
  function post(path, body) {
    return fetch(cfg.base + path, {
      method: 'POST', credentials: 'same-origin',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
      body: new URLSearchParams(body).toString()
    }).then(function (r) { return r.json(); });
  }

  /* ---------- contacts ---------- */
  var contactDialog = $('contactDialog'), contactForm = $('contactForm');
  function openContact(d) {
    contactForm.reset();
    contactForm.querySelectorAll('.invalid').forEach(function (w) { w.classList.remove('invalid'); });
    contactForm.elements.contact_id.value = d ? d.id : '';
    $('contactTitle').textContent = d ? 'Edit contact' : 'Add contact';
    if (d) { $('ctFirst').value = d.first; $('ctLast').value = d.last; $('ctEmail').value = d.email; $('ctPhone').value = d.phone; }
    contactDialog.showModal();
    $('ctFirst').focus();
  }
  $('addContact').addEventListener('click', function () { openContact(null); });
  document.addEventListener('click', function (e) {
    var ed = e.target.closest('[data-edit-contact]');
    if (ed) {
      openContact({ id: ed.getAttribute('data-edit-contact'), first: ed.dataset.first || '', last: ed.dataset.last || '', email: ed.dataset.email || '', phone: ed.dataset.phone || '' });
      return;
    }
    var pr = e.target.closest('[data-primary-contact]');
    if (pr) {
      var who = pr.dataset.name || 'this contact';
      ask('Make ' + who + ' the primary contact?', 'Their name, email and phone will be used on your account and on your orders.', 'Make primary', false, function () {
        pr.disabled = true;
        post('customer/make_default', { data_id: pr.getAttribute('data-primary-contact'), data_type: 'customer' })
          .then(function (d) {
            if (d && String(d.status) === '1') { toast('Primary contact updated.'); setTimeout(function () { location.reload(); }, 700); }
            else { pr.disabled = false; toast('Could not change the primary contact. Please try again.'); }
          })
          .catch(function () { pr.disabled = false; toast('Could not change the primary contact. Please try again.'); });
      });
    }
  });
  contactForm.addEventListener('submit', function (e) {
    if (!validate(contactForm)) { e.preventDefault(); return; }
    contactForm.elements.additional_contact_phone.value = $('ctPhone').value.trim();
    busy(contactForm, 'Saving…');
  });

  /* ---------- saved cards ---------- */
  document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-card-action]');
    if (!b) return;
    var body = { card_id: b.getAttribute('data-card'), stripe_card_id: b.getAttribute('data-src') };
    var remove = b.getAttribute('data-card-action') === 'remove';
    var go = function () {
      b.disabled = true;
      post(remove ? 'customer/delete_credit_card' : 'customer/make_default_credit_card', body)
        .then(function (d) {
          if (d && String(d.status) === '1') { toast(remove ? 'Card removed.' : 'Default card updated.'); setTimeout(function () { location.reload(); }, 700); }
          else { b.disabled = false; toast(remove ? 'Could not remove the card.' : 'Could not change the default card.'); }
        })
        .catch(function () { b.disabled = false; toast('Something went wrong. Please try again.'); });
    };
    if (remove) ask('Remove this card?', (b.dataset.label || 'This card') + ' will be removed from your account and from Stripe.', 'Remove card', true, go);
    else ask('Make this your default card?', 'Future subscription payments will be charged to this card.', 'Make default', false, go);
  });

  var addCard = $('addCard');
  if (addCard) {
    addCard.addEventListener('click', function () {
      if (!window.StripeCheckout || !cfg.stripeKey) { toast('Card entry could not load. Please refresh and try again.'); return; }
      // Same Stripe Checkout as before; the token goes to customer/card_management.
      var handler = window.StripeCheckout.configure({
        key: cfg.stripeKey,
        image: cfg.base + 'assets/minible/images/logo-sm.png',
        locale: 'auto',
        token: function (token) {
          var f = $('cardForm');
          f.elements.stripeToken.value = token.id;
          f.elements.stripeEmail.value = token.email || '';
          addCard.disabled = true; addCard.textContent = 'Saving…';
          f.submit();
        }
      });
      handler.open({ name: 'Printadors', description: 'New card', panelLabel: 'Add card', email: cfg.email || undefined, zipCode: false });
    });
  }

  /* ---------- password ---------- */
  var pwForm = $('security'), pwNew = $('pwNew'), bar = $('pwBar');
  pwNew.addEventListener('input', function () {
    var v = pwNew.value, s = 0;
    if (v.length >= 6) s++; if (v.length >= 10) s++;
    if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++; if (/\d/.test(v)) s++; if (/[^A-Za-z0-9]/.test(v)) s++;
    bar.style.width = (v ? Math.max(10, s * 20) : 0) + '%';
    bar.style.backgroundColor = s >= 4 ? 'var(--confirm)' : s >= 2 ? '#d49b2b' : 'var(--danger)';
  });
  pwForm.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate(pwForm)) return;
    busy(pwForm, 'Checking…');
    // Same live check as before (welcome/check_current_password); the server checks again.
    post('welcome/check_current_password', { password: $('pwCurrent').value })
      .then(function (d) {
        if (d && String(d.status) === '1') { pwForm.submit(); return; }
        $('pwCurrentErr').textContent = 'That password is incorrect.';
        $('pwCurrent').closest('.np-field').classList.add('invalid');
        $('pwCurrent').select();
        pwForm.querySelectorAll('button[type="submit"]').forEach(function (b) { b.disabled = false; b.textContent = 'Update password'; });
      })
      .catch(function () { pwForm.submit(); });
  });
  $('pwCurrent').addEventListener('input', function () { $('pwCurrentErr').textContent = 'Enter your current password.'; });
})();
