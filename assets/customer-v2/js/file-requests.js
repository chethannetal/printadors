/* Final file requests (v2). Rows come from the server (window.FILE_REQUESTS_V2, set in
   application/views/customer_v2/file_requests.php); the mockup's NPDataTable does the
   search, Waiting/Delivered pills, sorting, paging and URL state. Each row opens the
   order's Final files section, where delivered files can be downloaded. */
(function () {
  'use strict';
  var cfg = window.FILE_REQUESTS_V2, T = window.NPDataTable;
  if (!cfg || !T) return;

  var MAX = 160;
  var url = function (r) { return cfg.base + 'customer/order_details?id=' + encodeURIComponent(r.order) + '#finalFilesTitle'; };
  var cmp = function (key) { return function (a, b) { return a[key] < b[key] ? -1 : a[key] > b[key] ? 1 : 0; }; };
  var excerpt = function (t) { return t.length > MAX ? t.slice(0, MAX).replace(/\s+\S*$/, '') + '…' : t; };

  T.create({
    rows: cfg.rows,
    statuses: cfg.statuses,
    statusOf: function (r) { return r.status; },
    searchText: function (r) { return ['#' + r.order, r.project, r.text, r.status].join(' '); },
    rowHref: url,
    noun: ['request', 'requests'],
    emptyText: 'Need another format or version of a finished design? Open a completed order and choose “Request final file”.',
    emptyAction: '<a class="np-btn np-btn-primary np-sm" href="' + cfg.base + 'customer/completed_orders">View completed orders</a>',
    defaultSort: { key: 'sortkey', dir: 'desc' },
    tiebreak: function (a, b) { return b.id - a.id; },
    columns: [
      { key: 'order', label: 'Order', cls: 'od-order', labels: ['Order: low to high', 'Order: high to low'],
        sort: function (a, b) { return a.order - b.order; }, cell: function (r, h) { return h.hl('#' + r.order); } },
      { key: 'text', label: 'Request', main: true, labels: ['Project: A to Z', 'Project: Z to A'],
        sort: function (a, b) { return a.project.localeCompare(b.project); },
        cell: function (r, h) {
          return '<a class="od-name" href="' + h.esc(url(r)) + '">' + h.hl(r.project) + '</a>' +
            '<span class="od-cats v2-note-text">' + h.hl(excerpt(r.text || 'No message')) + '</span>';
        } },
      { key: 'sortkey', label: 'Requested', labels: ['Requested: oldest first', 'Requested: newest first'], sort: cmp('sortkey'),
        cell: function (r, h) { return r.date ? h.date(r.date) : '—'; } },
      { key: 'delivered', label: 'Delivered', labels: ['Delivered: oldest first', 'Delivered: newest first'], sort: cmp('delivered'),
        cell: function (r, h) { return r.delivered ? h.date(r.delivered) : (r.status === 'Delivered' ? 'Yes' : '<span class="od-cats">Not yet</span>'); } },
      { key: 'status', label: 'Status', labels: ['Status: A to Z', 'Status: Z to A'], sort: cmp('status'),
        cell: function (r, h) { return '<span class="np-chip ' + (r.status === 'Waiting' ? 'todo' : 'ready') + '">' + h.hl(r.status) + '</span>'; } }
    ],
    actions: function (r, h) {
      var label = r.status === 'Delivered' ? 'Get files' : 'View order';
      return '<a class="np-btn np-btn-ghost np-sm" href="' + h.esc(url(r)) + '" aria-label="' + label + ' for order #' + h.esc(String(r.order)) + '">' + label + '</a>';
    }
  });
})();
