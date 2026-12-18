/* Account menu + saved profile, shared by every page.
   - Fills the avatar / name / email in the top-right menu from the saved profile.
   - Exposes window.NPProfile.get() / .set(patch) so the Profile settings page can save changes.
   Profile data lives in localStorage for now; swap get/set for your API when ready. */
(function () {
  'use strict';
  const KEY = 'np.profile';
  const DEFAULTS = {
    name: 'Jane Doe', email: 'jane@example.com', phone: '', additionalEmail: '', additionalPhone: '',
    defaultNotificationContact: 'primaryEmail', company: '', photo: '',
    address: { line1: '', line2: '', city: '', state: '', zip: '', country: 'United States' },
    notify: { orderUpdates: true, paymentReceipts: true, invoiceReminders: true, productNews: false }
  };
  const CONTACT_KEYS = ['primaryEmail', 'additionalEmail', 'primaryPhone', 'additionalPhone'];

  function merge(p) {
    p = p || {};
    const merged = Object.assign({}, DEFAULTS, p, {
      address: Object.assign({}, DEFAULTS.address, p.address),
      notify: Object.assign({}, DEFAULTS.notify, p.notify)
    });
    if (CONTACT_KEYS.indexOf(merged.defaultNotificationContact) === -1) {
      merged.defaultNotificationContact = DEFAULTS.defaultNotificationContact;
    }
    return merged;
  }
  function get() {
    try { return merge(JSON.parse(localStorage.getItem(KEY) || '{}')); }
    catch (e) { return merge({}); }
  }
  function set(patch) {
    const next = merge(Object.assign({}, get(), patch));
    if (patch && patch.address) next.address = Object.assign({}, get().address, patch.address);
    if (patch && patch.notify) next.notify = Object.assign({}, get().notify, patch.notify);
    try {
      localStorage.setItem(KEY, JSON.stringify(next));
    } catch (e) {
      return false;                       // storage full or blocked
    }
    window.dispatchEvent(new CustomEvent('np:profile', { detail: next }));
    return true;
  }
  const initials = name => {
    const parts = String(name || '').trim().split(/\s+/).filter(Boolean);
    if (!parts.length) return '?';
    return (parts[0][0] + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
  };

  function paint() {
    const p = get();
    const safePhoto = /^data:image\/(png|jpe?g|webp);base64,/i.test(p.photo || '') ? p.photo : '';
    document.querySelectorAll('[data-avatar]').forEach(el => {
      el.textContent = '';
      if (safePhoto) {
        const img = document.createElement('img');
        img.alt = '';
        img.src = safePhoto;
        el.appendChild(img);
      } else {
        el.textContent = initials(p.name);
      }
    });
    document.querySelectorAll('[data-pm-name]').forEach(el => { el.textContent = p.name || 'Your account'; });
    document.querySelectorAll('[data-pm-email]').forEach(el => { el.textContent = p.email || ''; });
  }

  window.NPProfile = { get, set, initials };
  window.addEventListener('np:profile', paint);
  paint();

  /* ---- order note notifications ---- */
  const NOTE_KEY_PREFIX = 'np.order-notes.';
  const notificationRoot = document.createElement('div');
  notificationRoot.className = 'np-notifications';
  notificationRoot.innerHTML = `
    <button type="button" class="np-notifications-button" aria-label="Notifications" aria-haspopup="dialog" aria-expanded="false">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path>
      </svg>
      <span class="np-notifications-count" aria-hidden="true" hidden></span>
    </button>
    <section class="np-notifications-panel" role="dialog" aria-label="Order note notifications" tabindex="-1" hidden></section>`;
  const topActions = document.querySelector('.top-actions');
  const profileRoot = document.getElementById('profileMenu');

  const notificationButton = notificationRoot.querySelector('.np-notifications-button');
  const notificationPanel = notificationRoot.querySelector('.np-notifications-panel');
  const notificationCount = notificationRoot.querySelector('.np-notifications-count');
  const escHtml = value => String(value).replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  })[char]);
  const isDesignerPage = /^designer-/.test(location.pathname.split('/').pop() || '');
  const showNotifications = topActions && profileRoot && !isDesignerPage;

  function getOrderNoteNotifications() {
    const orders = [];
    let hasReadError = false;
    try {
      for (let i = 0; i < localStorage.length; i++) {
        const key = localStorage.key(i);
        if (!key || key.indexOf(NOTE_KEY_PREFIX) !== 0) continue;
        try {
          const notes = JSON.parse(localStorage.getItem(key) || '[]');
          if (!Array.isArray(notes)) throw new Error('Saved order notes are not a list.');
          if (!notes.length) continue;
          const latest = notes.reduce((date, note) =>
            note && Number.isFinite(note.createdAt) ? Math.max(date, note.createdAt) : date, 0);
          orders.push({ orderNumber: key.slice(NOTE_KEY_PREFIX.length), count: notes.length, latest });
        } catch (error) {
          hasReadError = true;
        }
      }
    } catch (error) {
      hasReadError = true;
    }
    orders.sort((a, b) => b.latest - a.latest || a.orderNumber.localeCompare(b.orderNumber));
    return { orders, hasReadError };
  }

  function renderOrderNoteNotifications() {
    const result = getOrderNoteNotifications();
    const total = result.orders.reduce((count, order) => count + order.count, 0);
    notificationCount.textContent = total > 99 ? '99+' : String(total);
    notificationCount.hidden = total === 0;
    notificationButton.setAttribute('aria-label', total
      ? 'Notifications, ' + total + (total === 1 ? ' order note' : ' order notes')
      : 'Notifications');
    notificationPanel.innerHTML = `
      <div class="np-notifications-head">
        <h2>Order notes</h2>
        <span>${total} ${total === 1 ? 'note' : 'notes'}</span>
      </div>
      ${result.hasReadError ? '<p class="np-notifications-error" role="alert">Some order notes could not be loaded.</p>' : ''}
      ${result.orders.length ? `<ul>${result.orders.map(order => `
        <li><a href="view-project.html?order=${encodeURIComponent(order.orderNumber)}">
          <b>${escHtml(order.orderNumber)}</b>
          <span>${order.count} ${order.count === 1 ? 'note' : 'notes'}${order.latest ? ' · ' + escHtml(new Date(order.latest).toLocaleDateString()) : ''}</span>
        </a></li>`).join('')}</ul>` : '<p class="np-notifications-empty">No order notes yet.</p>'}`;
  }

  function closeNotifications(returnFocus) {
    notificationPanel.hidden = true;
    notificationButton.setAttribute('aria-expanded', 'false');
    if (returnFocus) notificationButton.focus();
  }

  if (showNotifications) {
    topActions.insertBefore(notificationRoot, profileRoot);
    notificationButton.addEventListener('click', () => {
      const open = notificationPanel.hidden;
      notificationPanel.hidden = !open;
      notificationButton.setAttribute('aria-expanded', String(open));
      if (open) {
        renderOrderNoteNotifications();
        const firstLink = notificationPanel.querySelector('a');
        if (firstLink) firstLink.focus();
        else notificationPanel.focus();
      }
    });
    notificationRoot.addEventListener('keydown', event => {
      if (event.key === 'Escape' && !notificationPanel.hidden) {
        event.preventDefault();
        closeNotifications(true);
      }
    });
    document.addEventListener('click', event => {
      if (!notificationRoot.contains(event.target)) closeNotifications(false);
    });
    window.addEventListener('storage', renderOrderNoteNotifications);
    window.addEventListener('np:order-notes', renderOrderNoteNotifications);
    renderOrderNoteNotifications();
  }

  /* ---- menu behaviour ---- */
  const root = profileRoot;
  if (!root) return;
  const btn = root.querySelector('.pm-btn');
  const panel = root.querySelector('.pm-panel');
  const items = () => Array.from(panel.querySelectorAll('[role="menuitem"]'));

  const here = location.pathname.split('/').pop();
  items().forEach(a => { if (a.getAttribute('href') === here) a.setAttribute('aria-current', 'page'); });

  function open() {
    panel.hidden = false;
    btn.setAttribute('aria-expanded', 'true');
    const first = items()[0];
    if (first) first.focus();
  }
  function close(returnFocus) {
    panel.hidden = true;
    btn.setAttribute('aria-expanded', 'false');
    if (returnFocus) btn.focus();
  }

  btn.addEventListener('click', () => (panel.hidden ? open() : close(false)));
  btn.addEventListener('keydown', e => { if (e.key === 'ArrowDown') { e.preventDefault(); if (panel.hidden) open(); } });
  document.addEventListener('click', e => { if (!root.contains(e.target)) close(false); });
  root.addEventListener('focusout', e => { if (!panel.hidden && e.relatedTarget && !root.contains(e.relatedTarget)) close(false); });
  root.addEventListener('keydown', e => {
    if (panel.hidden) return;
    if (e.key === 'Escape') { e.preventDefault(); close(true); return; }
    const list = items();
    const i = list.indexOf(document.activeElement);
    let n = null;
    if (e.key === 'ArrowDown') n = (i + 1) % list.length;
    else if (e.key === 'ArrowUp') n = (i - 1 + list.length) % list.length;
    else if (e.key === 'Home') n = 0;
    else if (e.key === 'End') n = list.length - 1;
    if (n !== null) { e.preventDefault(); list[n].focus(); }
  });
})();
