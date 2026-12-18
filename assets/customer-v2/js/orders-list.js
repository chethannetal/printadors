/* Orders list (v2) — pending / awaiting approval / completed.
   Talks to the existing endpoints with the same query parameters as the previous pages:
   keywords, stage_status, order_direction, page_limit, page_number.
   Config comes from window.ORDERS_V2 (set in application/views/customer_v2/orders.php). */
(function () {
  'use strict';
  var cfg = window.ORDERS_V2;
  if (!cfg) return;
  var $ = function (id) { return document.getElementById(id); };
  var body = $('odBody');

  var STAGES = {
    pending_for_assign: ['Pending (to be assigned)', 'vp-chip'],
    pending_for_design: ['Pending for design', 'ready'],
    work_in_progress: ['Work in progress', 'ready'],
    pending_for_approval: ['Pending for approval', 'todo'],
    pending_for_printable_file: ['Pending for final file', 'todo'],
    completed: ['Completed', 'ready'],
    cancelled: ['Cancelled', 'bad']
  };
  var PAGE_SIZES = ['10', '25', '50'];
  var CHEV_L = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
  var CHEV_R = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  // API dates come as mm-dd-YYYY
  function fmtDate(v) {
    var m = /^(\d{2})-(\d{2})-(\d{4})$/.exec(v || '');
    if (!m) return v ? esc(v) : '—';
    return new Date(+m[3], +m[1] - 1, +m[2]).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }

  /* ---------- state <-> URL (same parameter names as before) ---------- */
  var state = { keywords: '', stage_status: '', order_direction: '', page_limit: '10', page_number: 1 };
  function readURL() {
    var p = new URLSearchParams(location.search);
    state.keywords = (p.get('keywords') || '').replace(/,/g, ' ').slice(0, 100);
    state.stage_status = STAGES[p.get('stage_status')] ? p.get('stage_status') : '';
    state.order_direction = p.get('order_direction') === 'desc' ? 'desc' : (p.get('order_direction') === 'asc' ? 'asc' : '');
    state.page_limit = PAGE_SIZES.indexOf(p.get('page_limit')) > -1 ? p.get('page_limit') : '10';
    state.page_number = Math.max(1, parseInt(p.get('page_number'), 10) || 1);
  }
  function query() {
    var p = new URLSearchParams();
    var kw = state.keywords.trim().replace(/[^a-z0-9]+/gi, ',').replace(/^,|,$/g, '');
    if (kw) p.set('keywords', kw);
    if (state.stage_status && cfg.tab === 'pending') p.set('stage_status', state.stage_status);
    if (state.order_direction) p.set('order_direction', state.order_direction);
    if (state.page_limit !== '10') p.set('page_limit', state.page_limit);
    if (state.page_number > 1) p.set('page_number', state.page_number);
    return p.toString();
  }

  /* ---------- rendering ---------- */
  function actions(o) {
    var id = encodeURIComponent(o.id);
    var view = cfg.base + 'customer/order_details?id=' + id;
    var approval = o.approval_link ? cfg.base + 'customer/' + o.approval_link : view;
    var html = [];
    if (o.stage_status === 'pending_for_approval') {
      html.push('<a class="np-btn np-btn-primary np-sm" href="' + esc(approval) + '">Review design</a>');
    }
    html.push('<a class="np-btn np-btn-ghost np-sm" href="' + esc(view) + '">View</a>');
    if (cfg.tab === 'pending') {
      if (o.stage_status === 'pending_for_assign') {
        html.push('<a class="np-btn np-btn-ghost np-sm" href="' + cfg.base + 'customer/edit_order?id=' + id + '">Edit</a>');
        if (String(o.is_rush_order) !== '1') {
          html.push('<a class="np-btn np-btn-ghost np-sm" href="' + cfg.base + 'customer/make_rush_order?id=' + id + '">Rush</a>');
        }
      }
      html.push('<a class="np-btn np-btn-ghost np-sm" href="' + esc(view) + '&amp;comments=1">Notes</a>');
      if (cfg.canCancel && o.stage_status === 'pending_for_assign') {
        html.push('<button type="button" class="np-btn np-btn-ghost np-sm v2-danger" data-cancel-order="' + esc(o.id) + '" data-order-name="' + esc(o.order_name) + '">Cancel</button>');
      }
    }
    return '<div class="v2-actions">' + html.join('') + '</div>';
  }

  function row(o) {
    var st = STAGES[o.stage_status] || [String(o.stage_status || '').replace(/_/g, ' '), 'vp-chip'];
    var view = cfg.base + 'customer/order_details?id=' + encodeURIComponent(o.id);
    var rush = String(o.is_rush_order) === '1' ? ' <span class="np-chip vp-chip v2-rush">Rush</span>' : '';
    return '<tr data-href="' + esc(view) + '">' +
      '<td data-label="Order" class="od-order">#' + esc(o.id) + '</td>' +
      '<td data-label="Project" class="od-main"><a class="od-name" href="' + esc(view) + '">' + esc(o.order_name || 'Untitled order') + '</a>' + rush +
        (o.designer_name ? '<span class="od-cats">Designer: ' + esc(o.designer_name) + '</span>' : '') + '</td>' +
      '<td data-label="Posted">' + fmtDate(o.added_date) + '</td>' +
      '<td data-label="Due date">' + fmtDate(o.due_date) + '</td>' +
      '<td data-label="Status"><span class="np-chip ' + st[1] + '">' + esc(st[0]) + '</span></td>' +
      '<td class="od-act">' + actions(o) + '</td>' +
    '</tr>';
  }

  function emptyRow(msg, filtered) {
    return '<tr class="od-empty"><td colspan="6"><strong>' + esc(msg) + '</strong>' +
      (filtered ? 'Try different words or clear the filters.<br><button type="button" class="np-btn np-btn-ghost np-sm" id="odReset">Clear search and filters</button>'
                : 'Orders will appear here as soon as there are some.') + '</td></tr>';
  }

  function pageItems(cur, total) {
    if (total <= 7) return Array.from({ length: total }, function (_, i) { return i + 1; });
    var out = [1], s = Math.max(2, cur - 1), e = Math.min(total - 1, cur + 1), i;
    if (s > 2) out.push('…');
    for (i = s; i <= e; i++) out.push(i);
    if (e < total - 1) out.push('…');
    out.push(total);
    return out;
  }

  function renderFoot(total, page, size) {
    var pages = Math.max(1, Math.ceil(total / size));
    var start = total ? (page - 1) * size + 1 : 0;
    var end = Math.min(page * size, total);
    $('odSummary').textContent = total ? 'Showing ' + start + '–' + end + ' of ' + total + (total === 1 ? ' order' : ' orders') : '';
    if (pages <= 1) { $('odPager').innerHTML = ''; return; }
    $('odPager').innerHTML =
      '<button type="button" class="od-pg" data-page="' + (page - 1) + '" aria-label="Previous page"' + (page === 1 ? ' disabled' : '') + '>' + CHEV_L + '</button>' +
      pageItems(page, pages).map(function (p) {
        return p === '…' ? '<span class="od-gap" aria-hidden="true">…</span>'
          : '<button type="button" class="od-pg od-num-btn" data-page="' + p + '" aria-label="Page ' + p + '"' + (p === page ? ' aria-current="page"' : '') + '>' + p + '</button>';
      }).join('') +
      '<span class="od-pageinfo">Page ' + page + ' of ' + pages + '</span>' +
      '<button type="button" class="od-pg" data-page="' + (page + 1) + '" aria-label="Next page"' + (page === pages ? ' disabled' : '') + '>' + CHEV_R + '</button>';
  }

  /* ---------- loading ---------- */
  var request = 0;
  function load() {
    var qs = query();
    try { history.replaceState(null, '', cfg.pageUrl + (qs ? '?' + qs : '')); } catch (e) { /* ignore */ }
    var mine = ++request;
    body.setAttribute('aria-busy', 'true');
    body.classList.add('is-loading');

    fetch(cfg.endpoint + (qs ? '?' + qs : ''), { credentials: 'same-origin', headers: { Accept: 'application/json' } })
      .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
      .then(function (res) {
        if (mine !== request) return;
        var filtered = !!(state.keywords || state.stage_status);
        if (res && res.status === 'success' && res.orders && res.orders.length) {
          body.innerHTML = res.orders.map(row).join('');
          var page = parseInt(res.filters && res.filters.page_number, 10) || state.page_number;
          var size = parseInt(res.filters && res.filters.page_limit, 10) || parseInt(state.page_limit, 10);
          renderFoot(parseInt(res.total_count, 10) || res.orders.length, page, size);
        } else if (state.page_number > 1 && !(res && res.orders && res.orders.length)) {
          state.page_number = 1;                 // e.g. page out of range after filtering
          load();
          return;
        } else {
          body.innerHTML = emptyRow(filtered ? 'No orders match your search' : 'No orders here yet', filtered);
          renderFoot(0, 1, 10);
        }
      })
      .catch(function () {
        if (mine !== request) return;
        body.innerHTML = '<tr class="od-empty"><td colspan="6"><strong>Orders could not be loaded</strong>Check your connection and try again.<br><button type="button" class="np-btn np-btn-ghost np-sm" id="odRetry">Try again</button></td></tr>';
        $('odSummary').textContent = '';
        $('odPager').innerHTML = '';
      })
      .then(function () {
        if (mine !== request) return;
        body.setAttribute('aria-busy', 'false');
        body.classList.remove('is-loading');
      });
  }

  /* ---------- controls ---------- */
  var search = $('odSearch'), clear = $('odClear'), stage = $('odStage'), dir = $('odDir'), size = $('odSize');
  function syncControls() {
    search.value = state.keywords;
    clear.hidden = !search.value;
    if (stage) stage.value = state.stage_status;
    dir.value = state.order_direction === 'desc' ? 'desc' : '';
    size.value = state.page_limit;
  }

  var timer;
  search.addEventListener('input', function () {
    clear.hidden = !search.value;
    clearTimeout(timer);
    timer = setTimeout(function () { state.keywords = search.value; state.page_number = 1; load(); }, 300);
  });
  search.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && search.value) { e.preventDefault(); clear.click(); }
    if (e.key === 'Enter') { e.preventDefault(); clearTimeout(timer); state.keywords = search.value; state.page_number = 1; load(); }
  });
  clear.addEventListener('click', function () {
    clearTimeout(timer);
    search.value = ''; clear.hidden = true;
    state.keywords = ''; state.page_number = 1;
    load(); search.focus();
  });
  if (stage) stage.addEventListener('change', function () { state.stage_status = stage.value; state.page_number = 1; load(); });
  dir.addEventListener('change', function () { state.order_direction = dir.value; state.page_number = 1; load(); });
  size.addEventListener('change', function () { state.page_limit = size.value; state.page_number = 1; load(); });

  $('odPager').addEventListener('click', function (e) {
    var b = e.target.closest('.od-pg');
    if (!b || b.disabled) return;
    state.page_number = parseInt(b.getAttribute('data-page'), 10) || 1;
    load();
    $('odCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
  body.addEventListener('click', function (e) {
    if (e.target.closest('#odReset')) {
      state.keywords = ''; state.stage_status = ''; state.page_number = 1;
      syncControls(); load();
    } else if (e.target.closest('#odRetry')) {
      load();
    }
  });

  /* ---------- cancel order (pending, subscribed, not yet assigned) ----------
     Same server flow as before: verify password at welcome/check_current_password,
     then go to customer/cancel_order/{id}, which cancels and redirects back with a message. */
  var dlg = $('cancelDialog');
  if (dlg && cfg.canCancel) {
    var form = $('cancelForm'), pw = $('cancelPassword'), err = $('cancelError'), submit = $('cancelSubmit');
    var orderId = null;
    function setError(msg) {
      err.textContent = msg;
      pw.closest('.np-field').classList.toggle('invalid', !!msg);
    }
    body.addEventListener('click', function (e) {
      var b = e.target.closest('[data-cancel-order]');
      if (!b) return;
      orderId = b.getAttribute('data-cancel-order');
      $('cancelTitle').textContent = 'Cancel order #' + orderId + '?';
      $('cancelText').textContent = '“' + (b.getAttribute('data-order-name') || 'This order') + '” will be cancelled. This can\'t be undone. Enter your account password to confirm.';
      form.reset(); setError('');
      dlg.showModal();
      pw.focus();
    });
    dlg.querySelector('[data-close-cancel]').addEventListener('click', function () { dlg.close(); });
    form.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!pw.value) { setError('Enter your password.'); pw.focus(); return; }
      submit.disabled = true;
      setError('');
      fetch(cfg.base + 'welcome/check_current_password', {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8', 'X-Requested-With': 'XMLHttpRequest' },
        body: 'password=' + encodeURIComponent(pw.value)
      })
        .then(function (r) { return r.json(); })
        .then(function (data) {
          if (data && String(data.status) === '1') {
            window.location.href = cfg.base + 'customer/cancel_order/' + encodeURIComponent(orderId);
          } else {
            submit.disabled = false;
            setError('That password is incorrect. Please try again.');
            pw.select();
          }
        })
        .catch(function () {
          submit.disabled = false;
          setError('Could not verify your password. Please try again.');
        });
    });
  }

  /* ---------- init ---------- */
  readURL();
  syncControls();
  load();
})();
