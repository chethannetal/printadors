(function () {
  'use strict';
  const P = window.NPProfile;
  const toast = window.NPToast;
  const $ = id => document.getElementById(id);

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  const phoneOk = v => {
    const d = v.replace(/\D/g, '');
    return /^[0-9+()\-.\s]+$/.test(v) && d.length >= 7 && d.length <= 15;
  };
  function flag(inputId, bad) {
    const w = $(inputId).closest('.np-field');
    w.classList.toggle('invalid', bad);
    return bad;
  }
  document.querySelectorAll('.pf-card .np-field input').forEach(el =>
    el.addEventListener('input', () => el.closest('.np-field').classList.remove('invalid')));

  /* ---------- fill from the saved profile ---------- */
  const p = P.get();
  let photo = p.photo || '';
  $('pfName').value = p.name;
  $('pfEmail').value = p.email;
  $('pfPhone').value = p.phone;
  $('pfAdditionalEmail').value = p.additionalEmail;
  $('pfAdditionalPhone').value = p.additionalPhone;
  $('pfCompany').value = p.company;
  $('adLine1').value = p.address.line1;
  $('adLine2').value = p.address.line2;
  $('adCity').value = p.address.city;
  $('adState').value = p.address.state;
  $('adZip').value = p.address.zip;
  $('adCountry').value = p.address.country;
  $('ntOrders').checked = p.notify.orderUpdates;
  $('ntPayments').checked = p.notify.paymentReceipts;
  $('ntInvoices').checked = p.notify.invoiceReminders;
  $('ntNews').checked = p.notify.productNews;

  function getAvailableDefaultContacts() {
    const candidates = [
      { key: 'primaryEmail', label: 'Primary email', value: $('pfEmail').value.trim(), valid: value => EMAIL_RE.test(value) },
      { key: 'additionalEmail', label: 'Additional email', value: $('pfAdditionalEmail').value.trim(), valid: value => EMAIL_RE.test(value) },
      { key: 'primaryPhone', label: 'Primary phone', value: $('pfPhone').value.trim(), valid: phoneOk },
      { key: 'additionalPhone', label: 'Additional phone', value: $('pfAdditionalPhone').value.trim(), valid: phoneOk }
    ];
    return candidates.filter(contact => contact.value && contact.valid(contact.value));
  }
  function refreshDefaultContactOptions(preferred) {
    const select = $('pfDefaultContact');
    const current = preferred || select.value || p.defaultNotificationContact;
    const contacts = getAvailableDefaultContacts();
    select.innerHTML = '';
    contacts.forEach(contact => {
      const option = document.createElement('option');
      option.value = contact.key;
      option.textContent = contact.label + ' — ' + contact.value;
      select.appendChild(option);
    });
    if (!contacts.length) {
      const option = document.createElement('option');
      option.value = '';
      option.textContent = 'Add a valid contact to choose';
      select.appendChild(option);
      select.value = '';
      return;
    }
    select.value = contacts.some(contact => contact.key === current) ? current : contacts[0].key;
  }
  refreshDefaultContactOptions(p.defaultNotificationContact);
  ['pfEmail', 'pfAdditionalEmail', 'pfPhone', 'pfAdditionalPhone'].forEach(id => {
    $(id).addEventListener('input', () => refreshDefaultContactOptions());
  });
  $('pfDefaultContact').addEventListener('change', () => {
    $('pfDefaultContact').closest('.np-field').classList.remove('invalid');
  });

  /* ---------- photo ---------- */
  function renderAvatar() {
    const box = $('pfAvatar');
    box.textContent = '';
    if (photo && /^data:image\//.test(photo)) {
      const img = document.createElement('img');
      img.alt = '';
      img.src = photo;
      box.appendChild(img);
    } else {
      box.textContent = P.initials($('pfName').value);
    }
    $('pfRemove').hidden = !photo;
  }
  $('pfName').addEventListener('input', renderAvatar);
  $('pfUpload').addEventListener('click', () => $('pfFile').click());
  $('pfRemove').addEventListener('click', () => { photo = ''; renderAvatar(); toast('Photo removed. Save to apply it.'); });
  $('pfFile').addEventListener('change', () => {
    const f = $('pfFile').files[0];
    $('pfFile').value = '';
    if (!f) return;
    if (!/^image\/(png|jpe?g|webp)$/.test(f.type)) { toast('Choose a PNG, JPG or WebP image.'); return; }
    if (f.size > 8 * 1024 * 1024) { toast('Choose an image under 8 MB.'); return; }
    const url = URL.createObjectURL(f);
    const img = new Image();
    img.onload = () => {
      const s = Math.min(img.width, img.height);
      const c = document.createElement('canvas');
      c.width = c.height = 256;
      c.getContext('2d').drawImage(img, (img.width - s) / 2, (img.height - s) / 2, s, s, 0, 0, 256, 256);
      photo = c.toDataURL('image/jpeg', 0.85);
      URL.revokeObjectURL(url);
      renderAvatar();
      toast('Photo ready. Save to apply it.');
    };
    img.onerror = () => { URL.revokeObjectURL(url); toast('That image could not be read.'); };
    img.src = url;
  });
  renderAvatar();

  /* ---------- save handlers ---------- */
  $('profile').addEventListener('submit', e => {
    e.preventDefault();
    const name = $('pfName').value.trim();
    const email = $('pfEmail').value.trim();
    const phone = $('pfPhone').value.trim();
    const additionalEmail = $('pfAdditionalEmail').value.trim();
    const additionalPhone = $('pfAdditionalPhone').value.trim();
    const defaultNotificationContact = $('pfDefaultContact').value;
    const availableContacts = getAvailableDefaultContacts();
    const bad = [
      flag('pfName', !name),
      flag('pfEmail', !EMAIL_RE.test(email)),
      flag('pfPhone', !!phone && !phoneOk(phone)),
      flag('pfAdditionalEmail', !!additionalEmail && !EMAIL_RE.test(additionalEmail)),
      flag('pfAdditionalPhone', !!additionalPhone && !phoneOk(additionalPhone)),
      flag('pfDefaultContact', !availableContacts.some(contact => contact.key === defaultNotificationContact))
    ].some(Boolean);
    if (bad) { toast('Please fix the highlighted fields.'); return; }
    const ok = P.set({
      name, email, phone, additionalEmail, additionalPhone, defaultNotificationContact,
      company: $('pfCompany').value.trim(), photo
    });
    toast(ok ? 'Profile saved.' : 'Could not save. Try a smaller photo.');
  });

  $('address').addEventListener('submit', e => {
    e.preventDefault();
    const ok = P.set({ address: {
      line1: $('adLine1').value.trim(), line2: $('adLine2').value.trim(), city: $('adCity').value.trim(),
      state: $('adState').value.trim(), zip: $('adZip').value.trim(), country: $('adCountry').value
    } });
    toast(ok ? 'Billing address saved.' : 'Could not save your address.');
  });

  $('notifications').addEventListener('submit', e => {
    e.preventDefault();
    const ok = P.set({ notify: {
      orderUpdates: $('ntOrders').checked, paymentReceipts: $('ntPayments').checked,
      invoiceReminders: $('ntInvoices').checked, productNews: $('ntNews').checked
    } });
    toast(ok ? 'Notification preferences saved.' : 'Could not save your preferences.');
  });

  /* ---------- password (never stored; wire this to your API) ---------- */
  $('pwNew').addEventListener('input', () => {
    const v = $('pwNew').value;
    let score = 0;
    if (v.length >= 8) score++;
    if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
    if (/\d/.test(v)) score++;
    if (/[^A-Za-z0-9]/.test(v)) score++;
    const bar = $('pwBar');
    bar.style.width = (score * 25) + '%';
    bar.style.background = score <= 1 ? 'var(--danger)' : score <= 2 ? 'var(--np-amber)' : 'var(--np-teal)';
  });
  $('security').addEventListener('submit', e => {
    e.preventDefault();
    const cur = $('pwCurrent').value, nw = $('pwNew').value, cf = $('pwConfirm').value;
    const bad = [flag('pwCurrent', !cur), flag('pwNew', nw.length < 8), flag('pwConfirm', nw !== cf || !cf)].some(Boolean);
    if (bad) { toast('Please fix the highlighted fields.'); return; }
    // TODO: send the current and new password to your API.
    $('security').reset();
    $('pwBar').style.width = '0';
    toast('Password updated.');
  });

  /* ---------- section nav: highlight while scrolling, smooth jump on click ---------- */
  const links = Array.from(document.querySelectorAll('#pfNav a'));
  const cards = links.map(a => document.querySelector(a.getAttribute('href')));
  function mark(id) { links.forEach(a => a.setAttribute('aria-current', a.getAttribute('href') === '#' + id ? 'true' : 'false')); }
  mark('profile');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => {
      entries.forEach(en => { if (en.isIntersecting) mark(en.target.id); });
    }, { rootMargin: '-25% 0px -65% 0px' });
    cards.forEach(c => io.observe(c));
  }
  links.forEach((a, i) => a.addEventListener('click', e => {
    e.preventDefault();
    cards[i].scrollIntoView({ behavior: 'smooth', block: 'start' });
    mark(cards[i].id);
    try { history.replaceState(null, '', a.getAttribute('href')); } catch (err) { /* ignore */ }
  }));
})();
