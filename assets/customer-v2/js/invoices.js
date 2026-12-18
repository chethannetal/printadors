(function () {
  'use strict';
  const B = window.NPBilling;
  const T = window.NPDataTable;
  const $ = id => document.getElementById(id);

  const STATUS_CLASS = { Unpaid: 'todo', Overdue: 'bad', Paid: 'ready', Refunded: 'vp-chip' };
  const invoiceUrl = id => 'invoice.html?id=' + encodeURIComponent(id);

  /* ---- stat tiles ---- */
  const sum = list => list.reduce((s, i) => s + i.amount, 0);
  const by = s => B.invoices.filter(i => i.status === s);
  const open = B.invoices.filter(i => i.status === 'Unpaid' || i.status === 'Overdue');
  const tile = (k, v, s, warn) => `<div class="bl-stat${warn ? ' warn' : ''}"><div class="k">${k}</div><div class="v">${T.money(v)}</div><div class="s">${s}</div></div>`;
  const n = (list, word) => list.length + ' ' + (list.length === 1 ? word : word + 's');
  $('blStats').innerHTML =
    tile('Outstanding', sum(open), n(open, 'invoice') + ' waiting for payment', false) +
    tile('Overdue', sum(by('Overdue')), n(by('Overdue'), 'invoice') + ' past the due date', by('Overdue').length > 0) +
    tile('Paid', sum(by('Paid')), n(by('Paid'), 'invoice') + ' settled', false);

  /* ---- table ---- */
  const cmp = key => (a, b) => (a[key] < b[key] ? -1 : a[key] > b[key] ? 1 : 0);

  T.create({
    rows: B.invoices,
    statuses: B.INVOICE_STATUSES,
    statusOf: r => r.status,
    searchText: r => [r.id, r.orderNumber, r.projectName, r.status].concat(r.lines.map(l => l.description)).join(' '),
    rowHref: r => invoiceUrl(r.id),
    noun: ['invoice', 'invoices'],
    defaultSort: { key: 'issued', dir: 'desc' },
    tiebreak: (a, b) => b.id.localeCompare(a.id, undefined, { numeric: true }),
    columns: [
      { key: 'id', label: 'Invoice', cls: 'od-order', labels: ['Invoice: low to high', 'Invoice: high to low'],
        sort: (a, b) => a.id.localeCompare(b.id, undefined, { numeric: true }), cell: (r, h) => h.hl(r.id) },
      { key: 'project', label: 'Project', main: true, labels: ['Project: A to Z', 'Project: Z to A'],
        sort: (a, b) => a.projectName.localeCompare(b.projectName),
        cell: (r, h) => `<a class="od-name" href="${h.esc(invoiceUrl(r.id))}">${h.hl(r.projectName)}</a><span class="od-cats">${h.hl(r.orderNumber)}</span>` },
      { key: 'issued', label: 'Issued', labels: ['Issued: oldest first', 'Issued: newest first'], sort: cmp('issuedAt'), cell: r => T.fmtDate(r.issuedAt) },
      { key: 'due', label: 'Due', labels: ['Due: soonest first', 'Due: latest first'], sort: cmp('dueAt'), cell: r => T.fmtDate(r.dueAt) },
      { key: 'amount', label: 'Amount', num: true, labels: ['Amount: low to high', 'Amount: high to low'],
        sort: (a, b) => a.amount - b.amount, cell: r => T.money(r.amount) },
      { key: 'status', label: 'Status', labels: ['Status: A to Z', 'Status: Z to A'], sort: (a, b) => a.status.localeCompare(b.status),
        cell: (r, h) => `<span class="np-chip ${STATUS_CLASS[r.status] || 'vp-chip'}">${h.hl(r.status)}</span>` }
    ],
    actions: (r, h) => `<a class="np-btn np-btn-ghost np-sm" href="${h.esc(invoiceUrl(r.id))}" aria-label="View invoice ${h.esc(r.id)}">View</a>
      <a class="np-btn np-btn-ghost np-sm" href="${h.esc(invoiceUrl(r.id) + '&print=1')}" aria-label="Download invoice ${h.esc(r.id)}">Download</a>`
  });
})();
