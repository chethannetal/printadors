/* Invoices list (v2). Rows come from the server (window.INVOICES_V2, set in
   application/views/customer_v2/invoices.php); the mockup's NPDataTable does the
   search, status pills, sorting, paging and URL state. */
(function () {
  'use strict';
  var cfg = window.INVOICES_V2, T = window.NPDataTable;
  if (!cfg || !T) return;

  var STATUS_CLASS = { Paid: 'ready', Pending: 'todo' };
  var url = function (r) { return r.url ? r.url : cfg.base + 'customer/invoice_details?id=' + encodeURIComponent(r.id); };
  var orderRefs = function (r) { return r.orders.map(function (id) { return 'Order #' + id; }).join(', '); };
  var cmp = function (key) { return function (a, b) { return a[key] < b[key] ? -1 : a[key] > b[key] ? 1 : 0; }; };

  T.create({
    rows: cfg.rows,
    statuses: cfg.statuses,
    statusOf: function (r) { return r.status; },
    searchText: function (r) {
      return [r.number, String(r.id), r.project, r.status, r.method].concat(r.orders.map(function (id) { return '#' + id; })).join(' ');
    },
    rowHref: url,
    noun: ['invoice', 'invoices'],
    emptyText: 'An invoice is created each time you pay for an order.',
    emptyAction: '<a class="np-btn np-btn-primary np-sm" href="' + cfg.base + 'customer/manage_order">Start a project</a>',
    defaultSort: { key: 'issued', dir: 'desc' },
    tiebreak: function (a, b) { return b.id - a.id; },
    columns: [
      { key: 'id', label: 'Invoice', cls: 'od-order', labels: ['Invoice: low to high', 'Invoice: high to low'],
        sort: function (a, b) { return a.id - b.id; }, cell: function (r, h) { return h.hl(r.number); } },
      { key: 'project', label: 'Project', main: true, labels: ['Project: A to Z', 'Project: Z to A'],
        sort: function (a, b) { return a.project.localeCompare(b.project); },
        cell: function (r, h) {
          return '<a class="od-name" href="' + h.esc(url(r)) + '">' + h.hl(r.project) + '</a>' +
            (r.orders.length ? '<span class="od-cats">' + h.hl(orderRefs(r)) + '</span>' : '');
        } },
      { key: 'issued', label: 'Paid on', labels: ['Date: oldest first', 'Date: newest first'], sort: cmp('issued'),
        cell: function (r, h) { return r.issued ? h.date(r.issued) : '—'; } },
      { key: 'method', label: 'Method', labels: ['Method: A to Z', 'Method: Z to A'], sort: cmp('method'),
        cell: function (r, h) { return r.method ? h.hl(r.method) : '—'; } },
      { key: 'amount', label: 'Amount', num: true, labels: ['Amount: low to high', 'Amount: high to low'],
        sort: function (a, b) { return a.amount - b.amount; }, cell: function (r, h) { return h.money(r.amount); } },
      { key: 'status', label: 'Status', labels: ['Status: A to Z', 'Status: Z to A'], sort: cmp('status'),
        cell: function (r, h) { return '<span class="np-chip ' + (STATUS_CLASS[r.status] || 'vp-chip') + '">' + h.hl(r.status) + '</span>'; } }
    ],
    actions: function (r, h) {
      return '<a class="np-btn np-btn-ghost np-sm" href="' + h.esc(url(r)) + '" aria-label="View invoice ' + h.esc(r.number) + '">View</a>' +
        '<a class="np-btn np-btn-ghost np-sm" href="' + h.esc(url(r) + '&print=1') + '" aria-label="Download invoice ' + h.esc(r.number) + '">Download</a>';
    }
  });
})();
