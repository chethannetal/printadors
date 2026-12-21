/* Order review (v2). Image previews, and the submit link is disabled after the first
   click: save_order / save_pay_as_you_go_order create the order on a GET, so a double
   click could create it twice. */
(function () {
  'use strict';
  document.addEventListener('click', function (e) {
    var b = e.target.closest('.v2-preview');
    if (!b || !window.NPLightbox) return;
    var group = b.closest('.v2-ref-list') || document;
    var all = Array.prototype.slice.call(group.querySelectorAll('.v2-preview'));
    window.NPLightbox.open(all.map(function (x) {
      return { src: x.getAttribute('data-src'), name: x.getAttribute('data-name') || '', desc: x.getAttribute('data-desc') || '' };
    }), Math.max(0, all.indexOf(b)));
  });

  var buttons = Array.prototype.slice.call(document.querySelectorAll('.js-submit-order'));
  var sent = false;
  buttons.forEach(function (b) {
    b.addEventListener('click', function (e) {
      if (sent) { e.preventDefault(); return; }
      sent = true;
      buttons.forEach(function (x) { x.setAttribute('aria-disabled', 'true'); x.classList.add('is-busy'); x.textContent = 'Please wait…'; });
    });
  });
  // Coming back with the browser's Back button restores the page from cache; reload so the buttons work again.
  window.addEventListener('pageshow', function (ev) { if (ev.persisted && sent) location.reload(); });
})();
