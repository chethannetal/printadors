/* Shared by the billing and settings pages: mobile menu toggle, "not built yet" links, and toasts.
   Exposes window.NPToast(message). */
(function () {
  'use strict';
  const $ = id => document.getElementById(id);
  let timer;
  function toast(msg) {
    const t = $('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(timer);
    timer = setTimeout(() => t.classList.remove('show'), 3000);
  }
  window.NPToast = toast;

  const panel = $('mobilePanel'), scrim = $('scrim'), btn = $('menuBtn');
  if (!panel || !btn) return;
  function setOpen(open) {
    panel.classList.toggle('open', open);
    if (scrim) scrim.classList.toggle('show', open);
    btn.setAttribute('aria-expanded', open);
  }
  btn.addEventListener('click', () => setOpen(!panel.classList.contains('open')));
  if (scrim) scrim.addEventListener('click', () => setOpen(false));
  document.querySelectorAll('[data-soon]').forEach(a =>
    a.addEventListener('click', e => { e.preventDefault(); toast('This page is not built yet.'); setOpen(false); }));
})();
