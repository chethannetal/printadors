/* Notes list (v2). Rows come from the server (window.NOTES_V2, set in
   application/views/customer_v2/notes.php); the mockup's NPDataTable does the
   search, Unread/Read pills, sorting, paging and URL state. Opening a note goes to
   the order's notes section, which marks that order's notes as read (as before). */
(function () {
  'use strict';
  var cfg = window.NOTES_V2, T = window.NPDataTable;
  if (!cfg || !T) return;

  var MAX = 140;
  var url = function (r) { return cfg.base + 'customer/order_details?id=' + encodeURIComponent(r.order) + '&comments=1#notesSection'; };
  var cmp = function (key) { return function (a, b) { return a[key] < b[key] ? -1 : a[key] > b[key] ? 1 : 0; }; };
  var excerpt = function (t) { return t.length > MAX ? t.slice(0, MAX).replace(/\s+\S*$/, '') + '…' : t; };

  T.create({
    rows: cfg.rows,
    statuses: cfg.statuses,
    statusOf: function (r) { return r.status; },
    searchText: function (r) { return ['#' + r.order, r.project, r.from, r.role, r.text, r.status].join(' '); },
    rowHref: url,
    noun: ['note', 'notes'],
    emptyText: 'When the team sends you a note about an order, it shows up here.',
    emptyAction: '<a class="np-btn np-btn-primary np-sm" href="' + cfg.base + 'customer/pending_orders">View my orders</a>',
    defaultSort: { key: 'sortkey', dir: 'desc' },
    tiebreak: function (a, b) { return b.id - a.id; },
    columns: [
      { key: 'order', label: 'Order', cls: 'od-order', labels: ['Order: low to high', 'Order: high to low'],
        sort: function (a, b) { return a.order - b.order; }, cell: function (r, h) { return h.hl('#' + r.order); } },
      { key: 'text', label: 'Note', main: true, labels: ['Project: A to Z', 'Project: Z to A'],
        sort: function (a, b) { return a.project.localeCompare(b.project); },
        cell: function (r, h) {
          return '<a class="od-name" href="' + h.esc(url(r)) + '">' + (r.status === 'Unread' ? '<span class="v2-dot" aria-hidden="true"></span>' : '') + h.hl(r.project) + '</a>' +
            '<span class="od-cats v2-note-text">' + h.hl(excerpt(r.text || 'Attachment only')) + '</span>';
        } },
      { key: 'from', label: 'From', labels: ['From: A to Z', 'From: Z to A'], sort: cmp('from'),
        cell: function (r, h) {
          return '<span class="v2-stack">' + (r.from ? h.hl(r.from) : '—') + (r.role ? '<span class="od-cats">' + h.hl(r.role) + '</span>' : '') + '</span>';
        } },
      { key: 'sortkey', label: 'Received', labels: ['Date: oldest first', 'Date: newest first'], sort: cmp('sortkey'),
        cell: function (r, h) { return r.date ? '<span class="v2-stack">' + h.date(r.date) + '<span class="od-cats">' + h.esc(r.time) + '</span></span>' : '—'; } },
      { key: 'status', label: 'Status', labels: ['Status: A to Z', 'Status: Z to A'], sort: cmp('status'),
        cell: function (r, h) { return '<span class="np-chip ' + (r.status === 'Unread' ? 'todo' : 'ready') + '">' + h.hl(r.status) + '</span>'; } }
    ],
    actions: function (r, h) {
      return '<a class="np-btn np-btn-ghost np-sm" href="' + h.esc(url(r)) + '" aria-label="Open note on order #' + h.esc(String(r.order)) + '">' + (r.status === 'Unread' ? 'Read' : 'Open') + '</a>';
    }
  });
})();
