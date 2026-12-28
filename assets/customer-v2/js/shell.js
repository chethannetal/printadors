/* Customer panel v2 shell (server-rendered pages).
   Replaces the mockup's profile-menu.js / nav.js, which painted demo data from localStorage.
   - Account menu, notifications panel and mobile menu toggles
   - Logout confirmation
   - window.NPToast(message) */
(function () {
  'use strict';
  var $ = function (id) { return document.getElementById(id); };

  /* ---------- toast ---------- */
  var toastTimer;
  window.NPToast = function (msg) {
    var t = $('toast');
    if (!t) return;
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('show'); }, 3000);
  };

  /* ---------- generic popover (button + panel) ---------- */
  function popover(root, btnSel, panelSel, itemSel) {
    if (!root) return null;
    var btn = root.querySelector(btnSel);
    var panel = root.querySelector(panelSel);
    if (!btn || !panel) return null;
    var items = function () { return Array.prototype.slice.call(panel.querySelectorAll(itemSel)); };

    function open() {
      panel.hidden = false;
      btn.setAttribute('aria-expanded', 'true');
      var first = items()[0];
      (first || panel).focus();
    }
    function close(returnFocus) {
      if (panel.hidden) return;
      panel.hidden = true;
      btn.setAttribute('aria-expanded', 'false');
      if (returnFocus) btn.focus();
    }
    btn.addEventListener('click', function () { panel.hidden ? open() : close(false); });
    document.addEventListener('click', function (e) { if (!root.contains(e.target)) close(false); });
    root.addEventListener('keydown', function (e) {
      if (panel.hidden) return;
      if (e.key === 'Escape') { e.preventDefault(); close(true); return; }
      var list = items();
      if (!list.length) return;
      var i = list.indexOf(document.activeElement), n = null;
      if (e.key === 'ArrowDown') n = (i + 1) % list.length;
      else if (e.key === 'ArrowUp') n = (i - 1 + list.length) % list.length;
      if (n !== null) { e.preventDefault(); list[n].focus(); }
    });
    return { close: close };
  }

  popover($('profileMenu'), '.pm-btn', '.pm-panel', '[role="menuitem"]');
  popover($('ptNotify'), '.np-notifications-button', '.np-notifications-panel', 'a');

  /* ---------- mobile menu ---------- */
  var panel = $('mobilePanel'), scrim = $('scrim'), menuBtn = $('menuBtn');
  function setMenu(open) {
    if (!panel) return;
    panel.classList.toggle('open', open);
    if (scrim) scrim.classList.toggle('show', open);
    if (menuBtn) menuBtn.setAttribute('aria-expanded', String(open));
  }
  if (menuBtn) menuBtn.addEventListener('click', function () { setMenu(!panel.classList.contains('open')); });
  if (scrim) scrim.addEventListener('click', function () { setMenu(false); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && panel && panel.classList.contains('open')) { setMenu(false); menuBtn.focus(); }
  });

  /* ---------- logout confirmation ---------- */
  document.addEventListener('click', function (e) {
    var link = e.target.closest('[data-confirm-logout]');
    if (link && !window.confirm('Are you sure you want to log out?')) e.preventDefault();
  });

  /* ---------- clickable table rows (tr[data-href]) ---------- */
  document.addEventListener('click', function (e) {
    var tr = e.target.closest('tr[data-href]');
    if (tr && !e.target.closest('a, button, input, label, select, textarea')) window.location.href = tr.getAttribute('data-href');
  });

  /* ---------- Connect Shopify (Shopify-package customers; partials/topnav.php) ---------- */
  var shopDlg = $('shopifyDialog');
  if (shopDlg) {
    var shopForm = $('shopifyForm'), shopInput = $('shopifyShop'), shopErr = $('shopifyErr');
    // Same rules as Shopify::normalize_shop_domain / is_valid_shop_domain.
    var shopDomain = function (v) {
      v = v.trim().toLowerCase().replace(/^https?:\/\//, '').replace(/\/.*$/, '');
      if (v && !/\.myshopify\.com$/.test(v)) v += '.myshopify.com';
      return /^[a-z0-9][a-z0-9-]*\.myshopify\.com$/.test(v) ? v : '';
    };
    document.addEventListener('click', function (e) {
      if (e.target.closest('[data-shopify-connect]')) {
        e.preventDefault();
        setMenu(false);
        shopErr.hidden = true;
        if (shopDlg.showModal) shopDlg.showModal(); else window.location.href = shopForm.action;
        shopInput.focus();
      }
      if (e.target.closest('[data-shopify-cancel]')) shopDlg.close();
    });
    shopInput.addEventListener('input', function () { shopErr.hidden = true; });
    shopForm.addEventListener('submit', function (e) {
      var d = shopDomain(shopInput.value);
      if (!d) { e.preventDefault(); shopErr.hidden = false; shopInput.focus(); return; }
      shopErr.hidden = true;
      shopInput.value = d;
    });
  }

  /* ---------- dismissible flash messages ---------- */
  document.addEventListener('click', function (e) {
    var x = e.target.closest('[data-dismiss-flash]');
    if (x) x.closest('.v2-flash').remove();
  });
})();
