/* Customer portal shell: mobile sidebar drawer. Bootstrap handles the topbar dropdowns. */
(function () {
  'use strict';

  var body = document.body;
  var sidebar = document.getElementById('ptSidebar');
  var menuBtn = document.getElementById('ptMenuBtn');
  if (!sidebar || !menuBtn) { return; }

  function setOpen(open) {
    body.classList.toggle('pt-nav-open', open);
    menuBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) {
      var first = sidebar.querySelector('a, button');
      if (first) { first.focus(); }
    }
  }

  menuBtn.addEventListener('click', function () {
    setOpen(!body.classList.contains('pt-nav-open'));
  });

  document.querySelectorAll('[data-pt-close]').forEach(function (el) {
    el.addEventListener('click', function () { setOpen(false); menuBtn.focus(); });
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && body.classList.contains('pt-nav-open')) {
      setOpen(false);
      menuBtn.focus();
    }
  });

  window.addEventListener('resize', function () {
    if (window.innerWidth >= 992 && body.classList.contains('pt-nav-open')) { setOpen(false); }
  });

  // The legacy preloader is redundant in the portal; main.js also hides it on ready.
  var pre = document.querySelector('.preloader');
  if (pre) { pre.style.display = 'none'; }
})();
