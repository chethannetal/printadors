/* Payment (v2). Same Stripe flow as the previous checkout pages:
   1. POST {items:[payload]} to cfg.create → { clientSecret }   (the server sets the amount)
   2. mount the Link + Payment Elements
   3. stripe.confirmPayment() → Stripe returns the customer to cfg.return, which records the payment */
(function () {
  'use strict';
  var cfg = window.PAYMENT_V2 || {};
  var $ = function (id) { return document.getElementById(id); };
  var form = $('payment-form'), btn = $('submit'), label = $('button-text'), msg = $('payment-message'), loading = $('payLoading');
  var payLabel = label.textContent;

  function show(type, text) {
    msg.hidden = false;
    msg.className = 'v2-pay-msg ' + type;
    msg.textContent = text;
  }
  function busy(on) {
    btn.disabled = on;
    label.textContent = on ? 'Processing…' : payLabel;
  }

  if (!window.Stripe || !cfg.key) {
    loading.hidden = true;
    show('bad', 'The payment form could not load. Check your connection and refresh the page.');
    return;
  }
  var stripe = window.Stripe(cfg.key);
  var css = getComputedStyle(document.documentElement);
  var token = function (name, fallback) { return (css.getPropertyValue(name) || '').trim() || fallback; };
  var elements = null;

  fetch(cfg.create, {
    method: 'POST', credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    body: JSON.stringify({ items: [Object.assign({ email: cfg.email }, cfg.payload)] })
  })
    .then(function (r) { return r.json().catch(function () { return {}; }); })
    .then(function (res) {
      loading.hidden = true;
      if (!res || !res.clientSecret) {
        show('bad', (res && res.error) || 'We could not start the payment. Please go back and try again.');
        return;
      }
      elements = stripe.elements({
        clientSecret: res.clientSecret,
        appearance: {
          theme: 'stripe',
          variables: {
            colorPrimary: token('--np-teal', '#2f5d46'),
            colorText: token('--ink', '#1d1f1c'),
            borderRadius: '10px',
            fontFamily: 'inherit'
          }
        }
      });
      elements.create('linkAuthentication', { defaultValues: { email: cfg.email || '' } }).mount('#link-authentication-element');
      var pe = elements.create('payment', { layout: 'tabs' });
      pe.on('ready', function () { btn.disabled = false; });
      pe.mount('#payment-element');
    })
    .catch(function () {
      loading.hidden = true;
      show('bad', 'We could not start the payment. Check your connection and refresh the page.');
    });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!elements || btn.disabled) return;
    msg.hidden = true;
    busy(true);
    stripe.confirmPayment({
      elements: elements,
      confirmParams: { return_url: cfg.return, receipt_email: cfg.email || undefined }
    }).then(function (result) {
      // Only reached when the payment could not be confirmed; otherwise Stripe redirects.
      var err = result && result.error;
      show('bad', err && (err.type === 'card_error' || err.type === 'validation_error') ? err.message : 'Something went wrong with the payment. Please try again.');
      busy(false);
    });
  });

  // Coming back from a bank redirect with the status in the URL (as before).
  var secret = new URLSearchParams(location.search).get('payment_intent_client_secret');
  if (secret) {
    stripe.retrievePaymentIntent(secret).then(function (r) {
      var s = r && r.paymentIntent && r.paymentIntent.status;
      if (s === 'succeeded') show('ok', 'Payment received. Thank you!');
      else if (s === 'processing') show('info', 'Your payment is processing.');
      else show('bad', 'Your payment was not successful. Please try again.');
    });
  }
})();
