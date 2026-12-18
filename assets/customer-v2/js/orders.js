(function () {
  'use strict';
  const $ = id => document.getElementById(id);

  /* =====================================================================
     CONFIG — replace ORDERS with your API response (same fields as below)
     ===================================================================== */
  const PAGE_SIZES = [10, 25, 50];
  const DEFAULT_SIZE = 10;
  const STATUSES = ['Awaiting payment', 'Draft', 'In progress', 'Completed', 'Cancelled'];
  const STATUS_CLASS = { 'Awaiting payment': 'todo', Draft: 'vp-chip', 'In progress': 'ready', 'Completed': 'ready' };
  const ORDERS_STORAGE_KEY = 'np.orders';
  const FINAL_FILE_REQUEST_KEY = window.FinalFileRequests.key;
  const FINAL_FILE_LABELS = {
    'not-requested': 'Pending request',
    requested: 'Awaiting final file',
    received: 'Received',
    unavailable: 'Unavailable'
  };
  const viewUrl = orderNumber => 'view-project.html?order=' + encodeURIComponent(orderNumber);

  // Sortable columns. `labels` feed the sort menu used on phones.
  const COLUMNS = [
    { key: 'order',   label: 'Order',         labels: ['Order number: low to high', 'Order number: high to low'] },
    { key: 'project', label: 'Project',       labels: ['Project: A to Z', 'Project: Z to A'] },
    { key: 'items',   label: 'Line items',    labels: ['Line items: fewest first', 'Line items: most first'], num: true },
    { key: 'due',     label: 'Due date',      labels: ['Due date: soonest first', 'Due date: latest first'] },
    { key: 'rush',    label: 'Rush total',    labels: ['Rush total: low to high', 'Rush total: high to low'], num: true },
    { key: 'total',   label: 'Total payable', labels: ['Total payable: low to high', 'Total payable: high to low'], num: true },
    { key: 'status',  label: 'Status',        labels: ['Status: A to Z', 'Status: Z to A'] },
    { key: 'fileStatus', label: 'Final file',  labels: ['Final file: A to Z', 'Final file: Z to A'] },
    { key: 'created', label: 'Created',       labels: ['Created: oldest first', 'Created: newest first'] }
  ];
  const SORTERS = {
    order: (a, b) => a.orderNumber.localeCompare(b.orderNumber, undefined, { numeric: true }),
    project: (a, b) => a.projectName.localeCompare(b.projectName),
    items: (a, b) => a.lineItems - b.lineItems,
    due: (a, b) => a.dueDate.localeCompare(b.dueDate),
    rush: (a, b) => a.rushTotal - b.rushTotal,
    total: (a, b) => a.totalPayable - b.totalPayable,
    status: (a, b) => a.status.localeCompare(b.status),
    fileStatus: (a, b) => FINAL_FILE_LABELS[getFinalFileStatus(a.orderNumber)].localeCompare(FINAL_FILE_LABELS[getFinalFileStatus(b.orderNumber)]),
    created: (a, b) => a.createdAt.localeCompare(b.createdAt)
  };

  /* ----- Sample data (deterministic) ----- */
  function addDays(iso, n) {
    const [y, m, d] = iso.split('-').map(Number);
    const t = new Date(y, m - 1, d + n);
    return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
  }
  function buildSample() {
    const names = ['Summer apparel drop', 'Spring catalog', 'Brand refresh', 'Holiday card set', 'Cafe menu redesign', 'Wedding invitation suite',
      'Product launch deck', 'Logo and brand kit', 'Trade show banners', 'Sticker pack', 'Newsletter illustrations', 'Restaurant signage',
      'Album cover art', 'Packaging mockups', 'Mascot design', 'Poster series', 'Business stationery', 'Social animation pack'];
    const cats = ['Test Category 1', 'Test Category 2', 'Logo', 'Apparel Designs', 'Character Or Mascot', 'Pattern', 'Flyer', 'Business Card',
      'Invitation', 'Save the Date', 'Brand Kit', 'Packaging', 'Intro Animation', 'Other'];
    const statuses = ['In progress', 'Completed', 'Awaiting payment', 'Completed', 'In progress', 'Cancelled', 'Draft', 'Completed'];
    const out = [{
      orderNumber: 'PRJ-1042', projectName: 'Test', categories: ['Test Category 1', 'Test Category 2'], lineItems: 2,
      dueDate: '2026-10-12', rushTotal: 30, totalPayable: 30, status: 'In progress', createdAt: '2026-10-09'
    }];
    let seed = 7;
    const rnd = () => (seed = (seed * 16807) % 2147483647) / 2147483647;
    for (let i = 1; i < 47; i++) {
      const picked = [];
      const want = 1 + Math.floor(rnd() * 4);
      for (let k = 0; k < want; k++) {
        const c = cats[Math.floor(rnd() * cats.length)];
        if (picked.indexOf(c) === -1) picked.push(c);
      }
      const created = addDays('2026-10-09', -Math.round(i * 1.6));
      const rush = Math.floor(rnd() * (picked.length + 1)) * 30;
      out.push({
        orderNumber: 'PRJ-' + (1042 - i),
        projectName: names[(i * 5 + Math.floor(rnd() * 3)) % names.length],
        categories: picked, lineItems: picked.length,
        dueDate: addDays(created, 3 + Math.floor(rnd() * 12)),
        rushTotal: rush, totalPayable: rush,
        status: statuses[i % statuses.length], createdAt: created
      });
    }
    return out;
  }
  function loadSavedOrders() {
    try {
      const saved = localStorage.getItem(ORDERS_STORAGE_KEY);
      if (!saved) return [];
      const parsed = JSON.parse(saved);
      if (!Array.isArray(parsed)) throw new Error('Saved orders are not a list.');
      return parsed.filter(order => order && typeof order.orderNumber === 'string' &&
        typeof order.projectName === 'string' && Array.isArray(order.categories) &&
        STATUSES.includes(order.status)).map(order => Object.assign({}, order, {
          lineItems: Number(order.lineItems) || 0,
          dueDate: typeof order.dueDate === 'string' ? order.dueDate : '',
          rushTotal: Number(order.rushTotal) || 0,
          totalPayable: Number(order.totalPayable) || 0,
          createdAt: typeof order.createdAt === 'string' ? order.createdAt : ''
        }));
    } catch (error) {
      showToast('Saved orders could not be read from browser storage.');
      return [];
    }
  }
  const ORDERS = buildSample().concat(loadSavedOrders());
  /* ===================================================================== */

  ORDERS.forEach(o => { o._h = (o.orderNumber + ' ' + o.projectName + ' ' + o.categories.join(' ') + ' ' + o.status).toLowerCase(); });

  /* ---------- helpers ---------- */
  const esc = s => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  const reEsc = s => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const money = n => '$' + Number(n || 0).toFixed(2);
  const ORDER_NOTES_PREFIX = 'np.order-notes.';
  let noteReadErrorShown = false;
  let finalFileRequests = {};
  let finalFileRequestsUnavailable = false;
  let finalFileReadErrorShown = false;
  const selectedOrders = new Set();
  function getOrderNoteCount(orderNumber) {
    try {
      const saved = localStorage.getItem(ORDER_NOTES_PREFIX + orderNumber);
      if (!saved) return 0;
      const notes = JSON.parse(saved);
      if (!Array.isArray(notes)) throw new Error('Saved notes are not a list.');
      return notes.filter(note => note && (typeof note.text === 'string' || Array.isArray(note.attachments))).length;
    } catch (error) {
      if (!noteReadErrorShown) {
        showToast('Saved order notes could not be read.');
        noteReadErrorShown = true;
      }
      return 0;
    }
  }
  function getFinalFileStatus(orderNumber) {
    if (finalFileRequestsUnavailable) return 'unavailable';
    const request = finalFileRequests[orderNumber];
    return request ? request.status : 'not-requested';
  }
  function loadFinalFileRequests() {
    try {
      finalFileRequests = window.FinalFileRequests.list();
      finalFileRequestsUnavailable = false;
    } catch (error) {
      finalFileRequests = {};
      finalFileRequestsUnavailable = true;
      if (!finalFileReadErrorShown) {
        showToast('Final-file request statuses could not be read.');
        finalFileReadErrorShown = true;
      }
    }
  }
  function saveFinalFileRequests(orderNumbers, status) {
    try {
      finalFileRequests = window.FinalFileRequests.update(orderNumbers, status);
      finalFileRequestsUnavailable = false;
      return true;
    } catch (error) {
      showToast('Final-file request status could not be saved.');
      return false;
    }
  }
  function fmtDate(iso) {
    if (!iso) return '';
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('en-US');
  }
  // escape first, then wrap matches of the search words in <mark>
  function hl(text, tokens) {
    const t = String(text);
    if (!tokens.length) return esc(t);
    const re = new RegExp('(' + tokens.map(reEsc).join('|') + ')', 'gi');
    return t.split(re).map((part, i) => (i % 2 ? '<mark>' + esc(part) + '</mark>' : esc(part))).join('');
  }
  // keep keyboard focus on the "same" control after its container is re-rendered
  function keepFocus(container, fn) {
    const a = document.activeElement;
    const fk = a && container.contains(a) ? a.getAttribute('data-fk') : null;
    fn();
    if (!fk) return;
    const el = container.querySelector('[data-fk="' + fk + '"]');
    if (el && !el.disabled) el.focus();
    else { const cur = container.querySelector('[aria-current="page"]'); if (cur) cur.focus(); }
  }

  const ARROW_NONE = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 4l5 6H7zM12 20l-5-6h10z"/></svg>';
  const ARROW_UP = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 5l7 9H5z"/></svg>';
  const ARROW_DOWN = '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 19l-7-9h14z"/></svg>';
  const CHEV_L = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
  const CHEV_R = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

  /* ---------- State (kept in the address bar so a reload keeps your place) ---------- */
  const state = { q: '', status: '', sort: 'created', dir: 'desc', page: 1, size: DEFAULT_SIZE };
  const visibleColumns = () => state.status === 'Draft'
    ? COLUMNS.filter(column => column.key !== 'fileStatus')
    : COLUMNS;

  function readURL() {
    const p = new URLSearchParams(location.search);
    state.q = (p.get('q') || '').slice(0, 100);
    state.status = STATUSES.indexOf(p.get('status')) > -1 ? p.get('status') : '';
    state.sort = COLUMNS.some(c => c.key === p.get('sort')) ? p.get('sort') : 'created';
    if (state.status === 'Draft' && state.sort === 'fileStatus') state.sort = 'created';
    state.dir = p.get('dir') === 'asc' ? 'asc' : 'desc';
    state.size = PAGE_SIZES.indexOf(Number(p.get('size'))) > -1 ? Number(p.get('size')) : DEFAULT_SIZE;
    state.page = Math.max(1, parseInt(p.get('page'), 10) || 1);
  }
  function writeURL() {
    try {
      const p = new URLSearchParams();
      if (state.q) p.set('q', state.q);
      if (state.status) p.set('status', state.status);
      if (state.sort !== 'created' || state.dir !== 'desc') { p.set('sort', state.sort); p.set('dir', state.dir); }
      if (state.size !== DEFAULT_SIZE) p.set('size', state.size);
      if (state.page > 1) p.set('page', state.page);
      const qs = p.toString();
      history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
    } catch (e) { /* e.g. some file:// contexts — the page still works */ }
  }

  /* ---------- Rendering ---------- */
  function renderHead() {
    keepFocus($('odHead'), () => {
      $('odHead').innerHTML = '<tr><th scope="col" class="od-select"><input type="checkbox" id="odSelectPage" aria-label="Select all orders on this page"></th>' + visibleColumns().map(c => {
        const active = state.sort === c.key;
        const aria = active ? (state.dir === 'asc' ? 'ascending' : 'descending') : 'none';
        const arrow = active ? (state.dir === 'asc' ? ARROW_UP : ARROW_DOWN) : ARROW_NONE;
        return `<th scope="col" class="${c.num ? 'num' : ''}" aria-sort="${aria}">
          <button type="button" class="od-sort" data-key="${c.key}" data-fk="${c.key}">${esc(c.label)}${arrow}</button></th>`;
      }).join('') + '<th scope="col"><span class="np-sr">Actions</span></th></tr>';
    });
    $('odSort').innerHTML = visibleColumns().map(c =>
      `<option value="${c.key}:desc">${esc(c.labels[1])}</option><option value="${c.key}:asc">${esc(c.labels[0])}</option>`).join('');
    const sel = $('odSort');
    sel.value = state.sort + ':' + state.dir;
  }

  function renderPills(counts) {
    keepFocus($('odPills'), () => {
      const all = [''].concat(STATUSES);
      $('odPills').innerHTML = all.map(s => `
        <button type="button" class="od-pill" data-status="${esc(s)}" data-fk="s-${esc(s) || 'all'}" aria-pressed="${state.status === s}">
          ${s ? esc(s) : 'All'}<span class="n">${counts[s || 'All']}</span>
        </button>`).join('');
    });
  }
  function emptyRow(filtered) {
    return `<tr class="od-empty"><td colspan="${state.status === 'Draft' ? 10 : 11}">
      <strong>${filtered ? 'No orders match your search' : 'No orders yet'}</strong>
      ${filtered ? 'Try different words, or clear the search and status filter.' : 'Projects you create will show up here.'}
      <br>${filtered
        ? '<button type="button" class="np-btn np-btn-ghost np-sm" id="odReset">Clear search and filters</button>'
        : '<a href="new-project.html" class="np-btn np-btn-primary np-sm">Create your first project</a>'}
    </td></tr>`;
  }

  function renderRows(slice, tokens) {
    if (!slice.length) {
      $('odBody').innerHTML = emptyRow(tokens.length > 0 || !!state.status);
      renderSelectionTools();
      return;
    }
    $('odBody').innerHTML = slice.map(o => {
      const href = viewUrl(o.orderNumber);
      const noteCount = getOrderNoteCount(o.orderNumber);
      const finalFileStatus = getFinalFileStatus(o.orderNumber);
      const finalFileCell = state.status === 'Draft' ? '' :
        `<td data-label="Final file"><span class="od-file-status od-file-status-${finalFileStatus}">${esc(FINAL_FILE_LABELS[finalFileStatus])}</span></td>`;
      const selected = selectedOrders.has(o.orderNumber);
      return `<tr data-href="${esc(href)}" class="${[noteCount ? 'has-notes' : '', selected ? 'is-selected' : ''].filter(Boolean).join(' ')}">
        <td class="od-select" data-label="Select"><input type="checkbox" class="od-row-select" value="${esc(o.orderNumber)}"
          aria-label="Select order ${esc(o.orderNumber)}" ${selected ? 'checked' : ''} ${finalFileRequestsUnavailable ? 'disabled' : ''}></td>
        <td data-label="Order" class="od-order"><span class="od-order-content"><span>${hl(o.orderNumber, tokens)}</span>${noteCount ? `<span class="od-note-badge">${noteCount} ${noteCount === 1 ? 'note' : 'notes'}</span>` : ''}</span></td>
        <td data-label="Project" class="od-main">
          <a class="od-name" href="${esc(href)}">${hl(o.projectName, tokens)}</a>
          <span class="od-cats">${hl(o.categories.join(', '), tokens)}</span>
        </td>
        <td data-label="Line items" class="num">${o.lineItems}</td>
        <td data-label="Due date">${fmtDate(o.dueDate)}</td>
        <td data-label="Rush total" class="num">${money(o.rushTotal)}</td>
        <td data-label="Total payable" class="num">${money(o.totalPayable)}</td>
        <td data-label="Status"><span class="np-chip ${STATUS_CLASS[o.status] || 'vp-chip'}">${hl(o.status, tokens)}</span></td>
        ${finalFileCell}
        <td data-label="Created">${fmtDate(o.createdAt)}</td>
        <td class="od-act"><a class="np-btn np-btn-ghost np-sm" href="${esc(href)}" aria-label="View order ${esc(o.orderNumber)}">View</a></td>
      </tr>`;
    }).join('');
    renderSelectionTools();
  }

  function renderSelectionTools() {
    const checkboxes = Array.from($('odBody').querySelectorAll('.od-row-select'));
    const visibleOrders = checkboxes.map(checkbox => checkbox.value);
    const selectedVisible = visibleOrders.filter(orderNumber => selectedOrders.has(orderNumber)).length;
    const selectPage = $('odSelectPage');
    if (selectPage) {
      selectPage.checked = visibleOrders.length > 0 && selectedVisible === visibleOrders.length;
      selectPage.indeterminate = selectedVisible > 0 && selectedVisible < visibleOrders.length;
      selectPage.disabled = !visibleOrders.length || finalFileRequestsUnavailable;
    }

    const selectedCount = selectedOrders.size;
    $('odSelectionTools').hidden = selectedCount === 0;
    $('odSelectionCount').textContent = selectedCount + (selectedCount === 1 ? ' order selected' : ' orders selected');
    const selectedStates = Array.from(selectedOrders, orderNumber => getFinalFileStatus(orderNumber));
    $('odRequestFinalFile').disabled = finalFileRequestsUnavailable || !selectedStates.some(status => status !== 'requested' && status !== 'unavailable');
    $('odMarkFinalFileReceived').disabled = finalFileRequestsUnavailable || !selectedStates.includes('requested');
  }
  function renderFinalFileRequestLinkCount() {
    if (finalFileRequestsUnavailable) {
      $('odRequestedFilesLinkCount').textContent = '!';
      return;
    }
    $('odRequestedFilesLinkCount').textContent = String(Object.keys(finalFileRequests)
      .filter(orderNumber => finalFileRequests[orderNumber].status === 'requested' ||
        finalFileRequests[orderNumber].status === 'received').length);
  }
  function updateSelectedFinalFileStatus(nextStatus) {
    if (finalFileRequestsUnavailable) {
      showToast('Final-file request statuses are unavailable.');
      return;
    }
    const eligible = Array.from(selectedOrders).filter(orderNumber => {
      const currentStatus = getFinalFileStatus(orderNumber);
      return nextStatus === 'requested' ? currentStatus !== 'requested' : currentStatus === 'requested';
    });
    if (!eligible.length) {
      showToast(nextStatus === 'requested' ? 'No selected orders need a final-file request.' : 'No selected orders are awaiting final files.');
      return;
    }
    if (!saveFinalFileRequests(eligible, nextStatus)) return;
    selectedOrders.clear();
    state.page = 1;
    render();
    showToast((nextStatus === 'requested' ? 'Final file requested for ' : 'Final file marked received for ') +
      eligible.length + (eligible.length === 1 ? ' order.' : ' orders.'));
  }

  function pageItems(cur, total) {
    if (total <= 7) return Array.from({ length: total }, (_, i) => i + 1);
    const out = [1];
    const s = Math.max(2, cur - 1), e = Math.min(total - 1, cur + 1);
    if (s > 2) out.push('…');
    for (let i = s; i <= e; i++) out.push(i);
    if (e < total - 1) out.push('…');
    out.push(total);
    return out;
  }

  function renderFoot(total, pages, start, shown) {
    $('odSummary').textContent = total
      ? 'Showing ' + (start + 1) + '\u2013' + (start + shown) + ' of ' + total + (total === 1 ? ' order' : ' orders')
      : 'No orders to show';

    keepFocus($('odPager'), () => {
      if (pages <= 1) { $('odPager').innerHTML = ''; return; }
      const cur = state.page;
      $('odPager').innerHTML =
        `<button type="button" class="od-pg" data-page="${cur - 1}" data-fk="prev" aria-label="Previous page" ${cur === 1 ? 'disabled' : ''}>${CHEV_L}</button>` +
        pageItems(cur, pages).map(p => p === '…'
          ? '<span class="od-gap" aria-hidden="true">\u2026</span>'
          : `<button type="button" class="od-pg od-num-btn" data-page="${p}" data-fk="p${p}" aria-label="Page ${p}" ${p === cur ? 'aria-current="page"' : ''}>${p}</button>`).join('') +
        `<span class="od-pageinfo">Page ${cur} of ${pages}</span>` +
        `<button type="button" class="od-pg" data-page="${cur + 1}" data-fk="next" aria-label="Next page" ${cur === pages ? 'disabled' : ''}>${CHEV_R}</button>`;
    });
  }

  function render() {
    const tokens = state.q.trim().toLowerCase().split(/\s+/).filter(Boolean);
    const searched = ORDERS.filter(o => tokens.every(t => o._h.indexOf(t) > -1));

    const counts = { All: searched.length };
    STATUSES.forEach(s => { counts[s] = searched.filter(o => o.status === s).length; });
    const cmp = SORTERS[state.sort];
    const dir = state.dir === 'asc' ? 1 : -1;
    const rows = searched.filter(o => !state.status || o.status === state.status)
      .slice().sort((a, b) => (cmp(a, b) * dir) || b.orderNumber.localeCompare(a.orderNumber, undefined, { numeric: true }));

    const pages = Math.max(1, Math.ceil(rows.length / state.size));
    state.page = Math.min(Math.max(1, state.page), pages);
    const start = (state.page - 1) * state.size;
    const slice = rows.slice(start, start + state.size);

    renderHead();
    renderPills(counts);
    renderFinalFileRequestLinkCount();
    renderRows(slice, tokens);
    renderFoot(rows.length, pages, start, slice.length);
    $('odClear').hidden = !$('odSearch').value;
    writeURL();
  }

  /* ---------- Events ---------- */
  let timer;
  $('odSearch').addEventListener('input', () => {
    $('odClear').hidden = !$('odSearch').value;
    selectedOrders.clear();
    Array.from($('odBody').querySelectorAll('.od-row-select')).forEach(checkbox => {
      checkbox.checked = false;
      const row = checkbox.closest('tr');
      if (row) row.classList.remove('is-selected');
    });
    renderSelectionTools();
    clearTimeout(timer);
    timer = setTimeout(() => { state.q = $('odSearch').value; state.page = 1; render(); }, 180);
  });
  $('odSearch').addEventListener('keydown', e => {
    if (e.key === 'Escape' && $('odSearch').value) { e.preventDefault(); $('odClear').click(); }
  });
  $('odClear').addEventListener('click', () => {
    clearTimeout(timer);
    $('odSearch').value = '';
    state.q = ''; state.page = 1;
    selectedOrders.clear();
    render();
    $('odSearch').focus();
  });

  $('odPills').addEventListener('click', e => {
    const b = e.target.closest('.od-pill');
    if (!b) return;
    state.status = b.dataset.status;
    if (state.status === 'Draft' && state.sort === 'fileStatus') state.sort = 'created';
    state.page = 1;
    selectedOrders.clear();
    render();
  });
  $('odHead').addEventListener('click', e => {
    const b = e.target.closest('.od-sort');
    if (!b) return;
    if (state.sort === b.dataset.key) state.dir = state.dir === 'asc' ? 'desc' : 'asc';
    else { state.sort = b.dataset.key; state.dir = 'asc'; }
    state.page = 1;
    render();
  });
  $('odHead').addEventListener('change', e => {
    if (e.target.id !== 'odSelectPage') return;
    const checkboxes = $('odBody').querySelectorAll('.od-row-select');
    Array.from(checkboxes).forEach(checkbox => {
      if (e.target.checked) selectedOrders.add(checkbox.value);
      else selectedOrders.delete(checkbox.value);
      checkbox.checked = e.target.checked;
      const row = checkbox.closest('tr');
      if (row) row.classList.toggle('is-selected', checkbox.checked);
    });
    renderSelectionTools();
  });
  $('odBody').addEventListener('change', e => {
    const checkbox = e.target.closest('.od-row-select');
    if (!checkbox) return;
    if (checkbox.checked) selectedOrders.add(checkbox.value);
    else selectedOrders.delete(checkbox.value);
    const row = checkbox.closest('tr');
    if (row) row.classList.toggle('is-selected', checkbox.checked);
    renderSelectionTools();
  });
  $('odRequestFinalFile').addEventListener('click', () => updateSelectedFinalFileStatus('requested'));
  $('odMarkFinalFileReceived').addEventListener('click', () => updateSelectedFinalFileStatus('received'));
  $('odClearSelection').addEventListener('click', () => {
    selectedOrders.clear();
    render();
  });
  $('odSort').addEventListener('change', e => {
    const [key, dir] = e.target.value.split(':');
    state.sort = key; state.dir = dir; state.page = 1;
    render();
  });

  $('odSize').addEventListener('change', e => {
    state.size = Number(e.target.value);
    state.page = 1;
    render();
  });

  $('odPager').addEventListener('click', e => {
    const b = e.target.closest('.od-pg');
    if (!b || b.disabled) return;
    state.page = Number(b.dataset.page);
    render();
    $('odCard').scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  $('odBody').addEventListener('click', e => {
    if (e.target.closest('#odReset')) {
      clearTimeout(timer);
      $('odSearch').value = '';
      state.q = ''; state.status = ''; state.page = 1;
      selectedOrders.clear();
      render();
      return;
    }
    const tr = e.target.closest('tr[data-href]');
    if (tr && !e.target.closest('a, button, input, label, select')) location.href = tr.dataset.href;
  });

  /* ---------- Mobile nav dropdown ---------- */
  const panel = $('mobilePanel'), scrim = $('scrim'), menuBtn = $('menuBtn');
  function toggleMenu(open) {
    panel.classList.toggle('open', open);
    scrim.classList.toggle('show', open);
    menuBtn.setAttribute('aria-expanded', open);
  }
  function showToast(msg) {
    const t = $('toast');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => t.classList.remove('show'), 2600);
  }
  menuBtn.addEventListener('click', () => toggleMenu(!panel.classList.contains('open')));
  scrim.addEventListener('click', () => toggleMenu(false));
  document.querySelectorAll('[data-soon]').forEach(a =>
    a.addEventListener('click', e => { e.preventDefault(); showToast('This page is not built yet.'); toggleMenu(false); }));

  window.addEventListener('storage', event => {
    if (!event.key || event.key === FINAL_FILE_REQUEST_KEY) {
      loadFinalFileRequests();
      render();
    } else if (event.key.indexOf(ORDER_NOTES_PREFIX) === 0) render();
  });
  window.addEventListener('np:final-file-requests', () => {
    loadFinalFileRequests();
    render();
  });
  window.addEventListener('np:order-notes', render);

  /* ---------- Init ---------- */
  $('odSize').innerHTML = PAGE_SIZES.map(n => `<option value="${n}">${n}</option>`).join('');
  readURL();
  loadFinalFileRequests();
  $('odSearch').value = state.q;
  $('odSize').value = state.size;
  render();
})();
