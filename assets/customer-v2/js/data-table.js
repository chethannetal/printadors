/* Reusable list table: search (with highlighting), status filter pills, sortable columns,
   pagination, and state kept in the address bar. Uses the same markup/ids as orders.html
   (odSearch, odClear, odSort, odPills, odHead, odBody, odSummary, odSize, odPager, odCard) and css/orders.css.

   NPDataTable.create({
     rows, columns, statuses, statusOf(row), searchText(row), rowHref(row)?, actions(row, h)?,
     defaultSort: { key, dir }, noun: ['invoice', 'invoices'], emptyAction: '<a ...>'?
   })
   column: { key, label, sort(a, b), cell(row, h), num?, main?, cls?, labels?: [asc, desc] }
   h = { hl(text), esc(text), money(n), date(iso) }                                            */
(function () {
  'use strict';
  const $ = id => document.getElementById(id);

  const esc = s => String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  const reEsc = s => s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
  const money = n => '$' + Number(n || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  function fmtDate(iso) {
    if (!iso) return '';
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('en-US');
  }
  function hl(text, tokens) {
    const t = String(text);
    if (!tokens.length) return esc(t);
    const re = new RegExp('(' + tokens.map(reEsc).join('|') + ')', 'gi');
    return t.split(re).map((part, i) => (i % 2 ? '<mark>' + esc(part) + '</mark>' : esc(part))).join('');
  }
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

  function create(cfg) {
    const sizes = cfg.pageSizes || [10, 25, 50];
    const defSize = cfg.defaultSize || sizes[0];
    const noun = cfg.noun || ['item', 'items'];
    const rows = cfg.rows;
    const cols = cfg.columns;
    const colCount = cols.length + (cfg.actions ? 1 : 0);
    const state = { q: '', status: '', sort: cfg.defaultSort.key, dir: cfg.defaultSort.dir, page: 1, size: defSize };
    rows.forEach(r => { r._h = cfg.searchText(r).toLowerCase(); });

    /* ----- URL state ----- */
    function readURL() {
      const p = new URLSearchParams(location.search);
      state.q = (p.get('q') || '').slice(0, 100);
      state.status = cfg.statuses.indexOf(p.get('status')) > -1 ? p.get('status') : '';
      state.sort = cols.some(c => c.key === p.get('sort')) ? p.get('sort') : cfg.defaultSort.key;
      state.dir = p.get('dir') === 'asc' ? 'asc' : p.get('dir') === 'desc' ? 'desc' : cfg.defaultSort.dir;
      state.size = sizes.indexOf(Number(p.get('size'))) > -1 ? Number(p.get('size')) : defSize;
      state.page = Math.max(1, parseInt(p.get('page'), 10) || 1);
    }
    function writeURL() {
      try {
        const p = new URLSearchParams();
        if (state.q) p.set('q', state.q);
        if (state.status) p.set('status', state.status);
        if (state.sort !== cfg.defaultSort.key || state.dir !== cfg.defaultSort.dir) { p.set('sort', state.sort); p.set('dir', state.dir); }
        if (state.size !== defSize) p.set('size', state.size);
        if (state.page > 1) p.set('page', state.page);
        const qs = p.toString();
        history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
      } catch (e) { /* some file:// contexts block this; the page still works */ }
    }

    /* ----- rendering ----- */
    function renderHead() {
      keepFocus($('odHead'), () => {
        $('odHead').innerHTML = '<tr>' + cols.map(c => {
          const active = state.sort === c.key;
          const aria = active ? (state.dir === 'asc' ? 'ascending' : 'descending') : 'none';
          const arrow = active ? (state.dir === 'asc' ? ARROW_UP : ARROW_DOWN) : ARROW_NONE;
          return `<th scope="col" class="${c.num ? 'num' : ''}" aria-sort="${aria}">
            <button type="button" class="od-sort" data-key="${c.key}" data-fk="${c.key}">${esc(c.label)}${arrow}</button></th>`;
        }).join('') + (cfg.actions ? '<th scope="col"><span class="np-sr">Actions</span></th>' : '') + '</tr>';
      });
      $('odSort').value = state.sort + ':' + state.dir;
    }

    function renderPills(counts) {
      keepFocus($('odPills'), () => {
        $('odPills').innerHTML = [''].concat(cfg.statuses).map(s => `
          <button type="button" class="od-pill" data-status="${esc(s)}" data-fk="s-${esc(s) || 'all'}" aria-pressed="${state.status === s}">
            ${s ? esc(s) : 'All'}<span class="n">${counts[s || 'All']}</span>
          </button>`).join('');
      });
    }

    function renderRows(slice, tokens) {
      if (!slice.length) {
        const filtered = tokens.length > 0 || !!state.status;
        $('odBody').innerHTML = `<tr class="od-empty"><td colspan="${colCount}">
          <strong>${filtered ? 'No ' + noun[1] + ' match your search' : 'No ' + noun[1] + ' yet'}</strong>
          ${filtered ? 'Try different words, or clear the search and filters.' : (cfg.emptyText || '')}
          <br>${filtered ? '<button type="button" class="np-btn np-btn-ghost np-sm" id="odReset">Clear search and filters</button>' : (cfg.emptyAction || '')}
        </td></tr>`;
        return;
      }
      const h = { hl: t => hl(t, tokens), esc, money, date: fmtDate };
      $('odBody').innerHTML = slice.map(r => {
        const href = cfg.rowHref ? cfg.rowHref(r) : '';
        return `<tr${href ? ` data-href="${esc(href)}"` : ''}>` + cols.map(c =>
          `<td data-label="${esc(c.label)}" class="${[c.num ? 'num' : '', c.main ? 'od-main' : '', c.cls || ''].join(' ').trim()}">${c.cell(r, h)}</td>`
        ).join('') + (cfg.actions ? `<td class="od-act">${cfg.actions(r, h)}</td>` : '') + '</tr>';
      }).join('');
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
        ? 'Showing ' + (start + 1) + '\u2013' + (start + shown) + ' of ' + total + ' ' + (total === 1 ? noun[0] : noun[1])
        : 'No ' + noun[1] + ' to show';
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
      const searched = rows.filter(r => tokens.every(t => r._h.indexOf(t) > -1));
      const counts = { All: searched.length };
      cfg.statuses.forEach(s => { counts[s] = searched.filter(r => cfg.statusOf(r) === s).length; });

      const col = cols.find(c => c.key === state.sort);
      const dir = state.dir === 'asc' ? 1 : -1;
      const list = (state.status ? searched.filter(r => cfg.statusOf(r) === state.status) : searched)
        .slice().sort((a, b) => (col.sort(a, b) * dir) || (cfg.tiebreak ? cfg.tiebreak(a, b) : 0));

      const pages = Math.max(1, Math.ceil(list.length / state.size));
      state.page = Math.min(Math.max(1, state.page), pages);
      const start = (state.page - 1) * state.size;
      const slice = list.slice(start, start + state.size);

      renderHead();
      renderPills(counts);
      renderRows(slice, tokens);
      renderFoot(list.length, pages, start, slice.length);
      $('odClear').hidden = !$('odSearch').value;
      writeURL();
      if (cfg.onRender) cfg.onRender(list);
    }

    /* ----- events ----- */
    let timer;
    $('odSearch').addEventListener('input', () => {
      $('odClear').hidden = !$('odSearch').value;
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
      render();
      $('odSearch').focus();
    });
    $('odPills').addEventListener('click', e => {
      const b = e.target.closest('.od-pill');
      if (!b) return;
      state.status = b.dataset.status; state.page = 1;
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
    $('odSort').addEventListener('change', e => {
      const [key, dir] = e.target.value.split(':');
      state.sort = key; state.dir = dir; state.page = 1;
      render();
    });
    $('odSize').addEventListener('change', e => { state.size = Number(e.target.value); state.page = 1; render(); });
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
        render();
        return;
      }
      const tr = e.target.closest('tr[data-href]');
      if (tr && !e.target.closest('a, button')) location.href = tr.dataset.href;
    });

    /* ----- init ----- */
    $('odSize').innerHTML = sizes.map(n => `<option value="${n}">${n}</option>`).join('');
    $('odSort').innerHTML = cols.map(c => {
      const l = c.labels || [c.label + ': low to high', c.label + ': high to low'];
      return `<option value="${c.key}:desc">${esc(l[1])}</option><option value="${c.key}:asc">${esc(l[0])}</option>`;
    }).join('');
    readURL();
    $('odSearch').value = state.q;
    $('odSize').value = state.size;
    render();
    return { render, state };
  }

  window.NPDataTable = { create, esc, money, fmtDate };
})();
