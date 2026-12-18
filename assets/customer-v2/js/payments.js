(function () {
  'use strict';
  const B = window.NPBilling;
  const T = window.NPDataTable;
  const $ = id => document.getElementById(id);

  const STATUS_CLASS = { Succeeded: 'ready', Pending: 'todo', Failed: 'bad', Refunded: 'vp-chip' };
  const invoiceUrl = id => 'invoice.html?id=' + encodeURIComponent(id);
  const invById = id => B.invoices.find(i => i.id === id);

  /* ---- stat tiles ---- */
  const sum = s => B.payments.filter(p => p.status === s).reduce((t, p) => t + p.amount, 0);
  const cnt = s => B.payments.filter(p => p.status === s).length;
  const tile = (k, v, s) => `<div class="bl-stat"><div class="k">${k}</div><div class="v">${T.money(v)}</div><div class="s">${s}</div></div>`;
  const pl = (n, w) => n + ' ' + (n === 1 ? w : w + 's');
  $('blStats').innerHTML =
    tile('Paid', sum('Succeeded'), pl(cnt('Succeeded'), 'payment')) +
    tile('Pending', sum('Pending'), pl(cnt('Pending'), 'payment') + ' still processing') +
    tile('Refunded', sum('Refunded'), pl(cnt('Refunded'), 'refund'));

  /* ---- payment methods (kept in memory for this demo) ---- */
  const methods = B.methods.map(m => Object.assign({}, m));

  function renderMethods() {
    $('methods').innerHTML = methods.length ? methods.map(m => `
      <article class="bl-card${m.isDefault ? ' is-default' : ''}" data-id="${T.esc(m.id)}">
        <div class="bl-card-top">
          <span class="bl-brand" aria-hidden="true">${T.esc(m.brand.slice(0, 4))}</span>
          <span class="bl-card-main">
            <b>${T.esc(B.methodLabel(m))}</b>
            <span>Expires ${T.esc(m.exp)}</span>
            <span>${T.esc(m.holder)}</span>
          </span>
          ${m.isDefault ? '<span class="np-chip ready">Default</span>' : ''}
        </div>
        <div class="bl-card-actions">
          ${m.isDefault ? '' : '<button type="button" class="np-btn np-btn-ghost np-sm" data-act="default">Make default</button>'}
          <button type="button" class="np-btn np-btn-ghost np-sm" data-act="remove">Remove</button>
        </div>
      </article>`).join('')
      : '<div class="bl-nomethods" style="grid-column:1/-1">No payment methods on file.</div>';
  }

  let pendingRemove = null;
  $('methods').addEventListener('click', e => {
    const btn = e.target.closest('[data-act]');
    if (!btn) return;
    const id = btn.closest('.bl-card').dataset.id;
    const m = methods.find(x => x.id === id);
    if (btn.dataset.act === 'default') {
      methods.forEach(x => { x.isDefault = x.id === id; });
      renderMethods();
      window.NPToast(B.methodLabel(m) + ' is now your default card.');
    } else {
      pendingRemove = m;
      $('confirmText').textContent = B.methodLabel(m) + ' will be removed from your account.';
      $('confirmDlg').showModal();
    }
  });
  $('confirmDlg').addEventListener('close', () => {
    if ($('confirmDlg').returnValue === 'ok' && pendingRemove) {
      const wasDefault = pendingRemove.isDefault;
      methods.splice(methods.indexOf(pendingRemove), 1);
      if (wasDefault && methods[0]) methods[0].isDefault = true;
      renderMethods();
      window.NPToast('Card removed.');
    }
    pendingRemove = null;
  });
  $('addMethod').addEventListener('click', () => {
    // Card numbers should only ever be typed into your payment provider's secure fields (for example Stripe Elements).
    window.NPToast('Connect your payment provider to collect card details securely.');
  });
  renderMethods();

  /* ---- table ---- */
  const cmp = key => (a, b) => (a[key] < b[key] ? -1 : a[key] > b[key] ? 1 : 0);
  T.create({
    rows: B.payments,
    statuses: B.PAYMENT_STATUSES,
    statusOf: r => r.status,
    searchText: r => [r.id, r.invoiceId, r.method, r.status, (invById(r.invoiceId) || {}).projectName || ''].join(' '),
    rowHref: r => invoiceUrl(r.invoiceId),
    noun: ['payment', 'payments'],
    defaultSort: { key: 'date', dir: 'desc' },
    tiebreak: (a, b) => b.id.localeCompare(a.id),
    columns: [
      { key: 'id', label: 'Payment', cls: 'od-order', labels: ['Payment: low to high', 'Payment: high to low'],
        sort: (a, b) => a.id.localeCompare(b.id), cell: (r, h) => h.hl(r.id) },
      { key: 'date', label: 'Date', labels: ['Date: oldest first', 'Date: newest first'], sort: cmp('date'), cell: r => T.fmtDate(r.date) },
      { key: 'invoice', label: 'Invoice', main: true, labels: ['Invoice: low to high', 'Invoice: high to low'],
        sort: (a, b) => a.invoiceId.localeCompare(b.invoiceId, undefined, { numeric: true }),
        cell: (r, h) => `<a class="od-name" href="${h.esc(invoiceUrl(r.invoiceId))}">${h.hl(r.invoiceId)}</a><span class="od-cats">${h.hl((invById(r.invoiceId) || {}).projectName || '')}</span>` },
      { key: 'method', label: 'Method', labels: ['Method: A to Z', 'Method: Z to A'], sort: (a, b) => a.method.localeCompare(b.method), cell: (r, h) => h.hl(r.method) },
      { key: 'amount', label: 'Amount', num: true, labels: ['Amount: low to high', 'Amount: high to low'],
        sort: (a, b) => a.amount - b.amount, cell: r => T.money(r.amount) },
      { key: 'status', label: 'Status', labels: ['Status: A to Z', 'Status: Z to A'], sort: (a, b) => a.status.localeCompare(b.status),
        cell: (r, h) => `<span class="np-chip ${STATUS_CLASS[r.status] || 'vp-chip'}">${h.hl(r.status)}</span>` }
    ],
    actions: (r, h) => `<a class="np-btn np-btn-ghost np-sm" href="${h.esc(invoiceUrl(r.invoiceId))}" aria-label="View invoice ${h.esc(r.invoiceId)}">View invoice</a>`
  });
})();
