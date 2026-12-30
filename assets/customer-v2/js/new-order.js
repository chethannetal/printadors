/* Start a project (v2) — single-page order form.
   Config: window.NEW_ORDER_V2 (application/views/customer_v2/new_project.php)

   Submission keeps the existing server flow:
     1. POST customer/new_project_save  -> creates/updates the draft + one line item per design type
     2. submit #npForm to customer/add_order_details (multipart) -> saves details/attachments,
        then redirects to customer/preview_order (existing review, payment and checkout).
   Field names below match the previous add_order_details forms exactly. */
(function () {
  'use strict';
  var cfg = window.NEW_ORDER_V2;
  if (!cfg) return;
  var $ = function (id) { return document.getElementById(id); };
  var form = $('npForm');
  var SHOP = !!cfg.shopify;     // Shopify customers: only description + attachments per line item

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  var money = function (n) { return '$' + Number(n || 0).toFixed(2); };
  function isoDate(offsetDays) {
    var t = new Date(); t.setDate(t.getDate() + (offsetDays || 0));
    return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
  }
  function fmtDate(iso) {
    if (!iso) return '';
    var p = iso.split('-').map(Number);
    return new Date(p[0], p[1] - 1, p[2]).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }
  var toast = function (m) { if (window.NPToast) window.NPToast(m); };
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  function phoneOk(v) {
    var d = v.replace(/\D/g, '');
    return /^[0-9+()\-.\s]+$/.test(v) && d.length >= 7 && d.length <= 15;
  }

  // Keep only simple formatting in descriptions (same idea as the mockup's sanitizer).
  var ALLOWED = { P: 1, BR: 1, B: 1, STRONG: 1, I: 1, EM: 1, U: 1, UL: 1, OL: 1, LI: 1, H2: 1, H3: 1, BLOCKQUOTE: 1, A: 1 };
  var DROP = { SCRIPT: 1, STYLE: 1, IFRAME: 1, OBJECT: 1, EMBED: 1, LINK: 1, META: 1, FORM: 1, INPUT: 1, BUTTON: 1, TEXTAREA: 1, SELECT: 1, SVG: 1, MATH: 1, IMG: 1 };
  function sanitize(html) {
    var tpl = document.createElement('template');
    tpl.innerHTML = html || '';
    (function clean(node) {
      Array.prototype.slice.call(node.childNodes).forEach(function (ch) {
        if (ch.nodeType === 3) return;
        if (ch.nodeType !== 1) { ch.remove(); return; }
        if (DROP[ch.tagName]) { ch.remove(); return; }
        clean(ch);
        if (!ALLOWED[ch.tagName]) { ch.replaceWith.apply(ch, Array.prototype.slice.call(ch.childNodes)); return; }
        Array.prototype.slice.call(ch.attributes).forEach(function (a) {
          if (!(ch.tagName === 'A' && a.name === 'href')) ch.removeAttribute(a.name);
        });
        if (ch.tagName === 'A') {
          var href = ch.getAttribute('href') || '';
          if (/^(https?:\/\/|mailto:)/i.test(href)) { ch.setAttribute('target', '_blank'); ch.setAttribute('rel', 'noopener noreferrer'); }
          else ch.removeAttribute('href');
        }
      });
    })(tpl.content);
    return tpl.innerHTML.trim();
  }

  /* ---------- catalogue ---------- */
  var SUBS = {};               // id -> { sub, group, groupIndex }
  cfg.categories.forEach(function (g, gi) {
    g.items.forEach(function (s) { SUBS[s.id] = { sub: s, group: g.name, groupIndex: gi }; });
  });
  var SIZE_UNITS = [['inches', 'inches'], ['mm', 'mm'], ['feet', 'feet']];

  var ICON_CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"/></svg>';
  var ICON_CHEV = '<svg class="np-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
  var ICON_TRASH = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-7 0 1 13a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2l1-13"/></svg>';
  var ICON_IMG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>';
  var IMG_EXT = /\.(png|jpe?g|gif|webp|bmp|avif)$/i;

  var activeGroup = 0;
  var uid = 0;
  var items = [];              // { uid, subId, el, detailId, price }

  /* ---------- tabs + tiles ---------- */
  function renderTabs() {
    $('catTabs').innerHTML = cfg.categories.map(function (g, i) {
      var n = items.filter(function (it) { return SUBS[it.subId].groupIndex === i; }).length;
      return '<button type="button" role="tab" class="np-tab" id="tab-' + i + '" data-index="' + i + '" aria-selected="' + (i === activeGroup) + '" tabindex="' + (i === activeGroup ? 0 : -1) + '">' +
        esc(g.name) + (n ? '<span class="count">' + n + '</span>' : '') + '</button>';
    }).join('');
  }
  var selected = function (id) { return items.some(function (it) { return it.subId === id; }); };
  function renderTiles() {
    var g = cfg.categories[activeGroup];
    if (!g) { $('catGrid').innerHTML = '<p class="np-sum-empty">No design types are available right now.</p>'; return; }
    $('catGrid').setAttribute('aria-labelledby', 'tab-' + activeGroup);
    $('catGrid').innerHTML = g.items.map(function (s) {
      return '<button type="button" class="np-tile v2-tile" data-sub="' + s.id + '" aria-pressed="' + selected(s.id) + '">' +
        '<span class="np-tile-row">' +
          (s.icon ? '<img class="v2-tile-ic" src="' + esc(s.icon) + '" alt="" loading="lazy" onerror="this.remove()">' : '') +
          '<span class="v2-tile-name">' + esc(s.name) + '</span>' +
          '<span class="np-check" aria-hidden="true">' + ICON_CHECK + '</span>' +
        '</span></button>';
    }).join('');
  }
  function syncTiles() {
    $('catGrid').querySelectorAll('.np-tile').forEach(function (b) { b.setAttribute('aria-pressed', selected(Number(b.dataset.sub))); });
  }
  function selectGroup(i, focus) {
    activeGroup = i; renderTabs(); renderTiles();
    if (focus) $('catTabs').querySelector('[aria-selected="true"]').focus();
  }
  $('catTabs').addEventListener('click', function (e) {
    var t = e.target.closest('.np-tab'); if (t) selectGroup(Number(t.dataset.index), false);
  });
  $('catTabs').addEventListener('keydown', function (e) {
    if (['ArrowRight', 'ArrowLeft', 'Home', 'End'].indexOf(e.key) === -1) return;
    e.preventDefault();
    var n = cfg.categories.length, i = activeGroup;
    if (e.key === 'ArrowRight') i = (i + 1) % n; else if (e.key === 'ArrowLeft') i = (i - 1 + n) % n; else if (e.key === 'Home') i = 0; else i = n - 1;
    selectGroup(i, true);
  });
  $('catGrid').addEventListener('click', function (e) {
    var tile = e.target.closest('.np-tile'); if (!tile) return;
    var id = Number(tile.dataset.sub);
    var existing = items.filter(function (it) { return it.subId === id; })[0];
    if (existing) { removeItem(existing, true); return; }
    var it = addItem(id, null);
    setOpen(it, true);
  });

  /* ---------- line item template ---------- */
  function opts(list, ph, val) {
    return '<option value="">' + esc(ph) + '</option>' + list.map(function (o) {
      return '<option value="' + esc(o.id) + '"' + (String(val) === String(o.id) ? ' selected' : '') + '>' + esc(o.name) + '</option>';
    }).join('');
  }
  function field(show, html) { show = show && !SHOP; return '<div class="np-field' + (show ? '' : ' v2-off') + '"' + (show ? '' : ' hidden') + '>' + html + '</div>'; }

  function liTemplate(it, pre) {
    var s = SUBS[it.subId].sub, n = it.uid;
    pre = pre || {};
    var outSel = (pre.output_file || []).map(String);
    var due = pre.due_date && pre.due_date >= isoDate(s.due_days) ? pre.due_date : isoDate(s.due_days);
    var units = SIZE_UNITS.map(function (u) { return { id: u[0], name: u[1] }; });

    var existingAtt = (pre.attachments || []).map(function (a) {
      return '<div class="np-attach-row v2-existing" data-existing>' +
        '<span class="np-thumb" aria-hidden="true">' + esc(((a.name || 'file').split('.').pop() || 'FILE').slice(0, 4).toUpperCase()) + '</span>' +
        '<input type="text" class="np-control li-ex-desc" value="' + esc(a.description) + '" placeholder="Enter description" aria-label="Attachment description">' +
        '<span class="v2-file-name" title="' + esc(a.name) + '">' + esc(a.name || 'Saved description') + '</span>' +
        '<input type="hidden" class="li-ex-id" value="' + esc(a.id) + '"><input type="hidden" class="li-ex-path" value="' + esc(a.path) + '">' +
        '<button type="button" class="np-btn np-btn-ghost np-sm li-attach-del">Remove</button></div>';
    }).join('');

    return '<article class="np-li" data-uid="' + n + '" id="li-' + n + '">' +
      '<input type="hidden" class="li-detail" value="' + esc(it.detailId || '') + '">' +
      '<input type="hidden" class="li-rowcount" value="">' +
      '<input type="hidden" class="li-price" value="' + Number(it.price || 0) + '">' +
      '<input type="hidden" class="li-prio" value="0">' +
      '<input type="hidden" class="li-rowtotal" value="0">' +
      '<div class="np-li-head">' +
        '<button type="button" class="np-li-toggle" aria-expanded="false" aria-controls="lib-' + n + '">' + ICON_CHEV +
          '<span class="np-li-titles"><span class="np-li-title">' + esc(s.name) + '</span><span class="np-li-sub">' + esc(SUBS[it.subId].group) + '</span></span></button>' +
        '<span class="np-li-chips"><span class="np-chip rush" hidden>Rush' + (cfg.rushAmount ? ' +' + money(cfg.rushAmount) : '') + '</span><span class="np-chip todo li-status">0 left</span></span>' +
        '<button type="button" class="np-icon-btn np-li-del" aria-label="Remove ' + esc(s.name) + '">' + ICON_TRASH + '</button>' +
      '</div>' +
      '<div class="np-li-bodywrap"><div class="np-li-body" id="lib-' + n + '"><div class="np-li-inner"><div class="np-form">' +

        '<div class="np-field full" data-req="chips"' + (SHOP ? ' hidden' : '') + '><span class="np-label" id="outl-' + n + '">Desired output files<span class="np-req" aria-hidden="true">*</span></span>' +
          '<span class="np-help">Choose every format you need.</span>' +
          '<div class="np-chips" role="group" aria-labelledby="outl-' + n + '">' +
            cfg.lists.output_file.map(function (o) {
              return '<label class="np-chipbox"><input type="checkbox" class="li-out" value="' + esc(o.id) + '"' + (outSel.indexOf(String(o.id)) > -1 ? ' checked' : '') + '><span>' + esc(o.name) + '</span></label>';
            }).join('') +
          '</div><p class="np-err">Choose at least one output format.</p></div>' +

        field(s.sizes, '<label class="np-label" for="w-' + n + '">Width<span class="np-req" aria-hidden="true">*</span></label><input type="text" inputmode="decimal" id="w-' + n + '" class="np-control li-width" placeholder="Enter width" value="' + esc(pre.width || '') + '"><p class="np-err">Enter a width.</p>').replace('class="np-field', 'data-req="text" class="np-field') +
        field(s.sizes, '<label class="np-label" for="h-' + n + '">Height<span class="np-req" aria-hidden="true">*</span></label><input type="text" inputmode="decimal" id="h-' + n + '" class="np-control li-height" placeholder="Enter height" value="' + esc(pre.height || '') + '"><p class="np-err">Enter a height.</p>').replace('class="np-field', 'data-req="text" class="np-field') +
        field(s.sizes, '<label class="np-label" for="unit-' + n + '">Size unit<span class="np-req" aria-hidden="true">*</span></label><select id="unit-' + n + '" class="np-control li-sizes">' + opts(units, 'Select sizes in', pre.sizes) + '</select><p class="np-err">Choose a size unit.</p>').replace('class="np-field', 'data-req="select" class="np-field') +
        field(s.medium, '<label class="np-label" for="med-' + n + '">Medium<span class="np-req" aria-hidden="true">*</span></label><select id="med-' + n + '" class="np-control li-medium">' + opts(cfg.lists.medium, 'Select medium', pre.medium) + '</select><p class="np-err">Choose a medium.</p>').replace('class="np-field', 'data-req="select" class="np-field') +
        field(s.style, '<label class="np-label" for="sty-' + n + '">Style<span class="np-req" aria-hidden="true">*</span></label><select id="sty-' + n + '" class="np-control li-style">' + opts(cfg.lists.style, 'Select style', pre.style) + '</select><p class="np-err">Choose a style.</p>').replace('class="np-field', 'data-req="select" class="np-field') +
        field(s.orientation, '<label class="np-label" for="ori-' + n + '">Orientation<span class="np-req" aria-hidden="true">*</span></label><select id="ori-' + n + '" class="np-control li-orientation">' + opts(cfg.lists.orientation, 'Select orientation', pre.orientation) + '</select><p class="np-err">Choose an orientation.</p>').replace('class="np-field', 'data-req="select" class="np-field') +

        (cfg.subscribed
          ? '<div class="np-field" data-req="date"' + (SHOP ? ' hidden' : '') + '><label class="np-label" for="due-' + n + '">Due date<span class="np-req" aria-hidden="true">*</span></label>' +
            '<input type="date" id="due-' + n + '" class="np-control li-due" min="' + isoDate(s.due_days) + '" value="' + due + '">' +
            '<span class="np-help v2-help-under">Earliest available: ' + esc(fmtDate(isoDate(s.due_days))) + '</span><p class="np-err">Pick a due date on or after ' + esc(fmtDate(isoDate(s.due_days))) + '.</p></div>'
          : '') +

        '<div class="np-field full"' + (SHOP ? ' hidden' : '') + '><label class="np-switch"><input type="checkbox" class="li-rush" value="1"' + (pre.rush && !SHOP ? ' checked' : '') + '>' +
          '<span class="track" aria-hidden="true"></span><span><b>Rush order</b><small>Need a quick turnaround on this order?' +
          (cfg.rushAmount ? ' This adds ' + money(cfg.rushAmount) + ' to this item.' : ' Any rush charge is included in your quotation.') + '</small></span></label></div>' +

        '<div class="np-field full" data-req="rte"><span class="np-label" id="desc-label-' + n + '">Order description<span class="np-req" aria-hidden="true">*</span></span>' +
          '<div class="np-rte"><div class="np-rte-bar" role="toolbar" aria-label="Formatting">' +
            '<button type="button" data-cmd="bold" title="Bold" aria-label="Bold"><b>B</b></button>' +
            '<button type="button" data-cmd="italic" title="Italic" aria-label="Italic"><i>I</i></button>' +
            '<span class="sep"></span>' +
            '<button type="button" data-cmd="insertUnorderedList" title="Bulleted list" aria-label="Bulleted list">&#8226;</button>' +
            '<button type="button" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list">1.</button>' +
            '<span class="sep"></span>' +
            '<button type="button" data-cmd="link" title="Link" aria-label="Insert link">&#128279;</button>' +
            '<button type="button" data-cmd="undo" title="Undo" aria-label="Undo">&#8630;</button>' +
            '<button type="button" data-cmd="redo" title="Redo" aria-label="Redo">&#8631;</button>' +
          '</div><div class="np-rte-body li-desc" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="desc-label-' + n + '"' +
            ' data-placeholder="Write a detailed description of the project to enhance the designer\'s understanding."></div></div>' +
          '<textarea class="li-desc-val" hidden></textarea><p class="np-err">Describe what you need.</p></div>' +

        '<div class="np-field full">' +
          (existingAtt ? '<span class="np-label">Saved attachments</span><div class="np-attach v2-existing-list">' + existingAtt + '</div>' : '') +
          '<label class="np-check-row' + (existingAtt ? ' v2-mt' : '') + '"' + (SHOP ? ' hidden' : '') + '><input type="checkbox" class="li-attach-toggle"' + (SHOP ? ' checked' : '') + '><span>' + (existingAtt ? 'Add more attachments?' : 'Are there any attachments?') + '</span></label>' +
          (SHOP ? '<span class="np-label' + (existingAtt ? ' v2-mt' : '') + '">' + (existingAtt ? 'Add more attachments' : 'Attachments') + '</span>' : '') +
          '<div class="np-attach li-attach-box"' + (SHOP ? '' : ' hidden') + '><div class="np-attach-head"><span></span><span>Description</span><span>Attachment</span><span></span></div>' +
            '<div class="li-attach-rows">' + (SHOP ? attachRow() : '') + '</div>' +
            '<div class="np-attach-foot"><button type="button" class="np-btn np-btn-ghost np-sm li-attach-add">Add more attachments</button></div></div>' +
        '</div>' +

      '</div>' +
      '<div class="np-li-total"' + (SHOP ? ' hidden' : '') + '><span>Line item total</span><span>Rush order charges <b class="li-total-val">$0.00</b></span></div>' +
      '</div></div></div></article>';
  }

  function attachRow() {
    return '<div class="np-attach-row v2-new-att">' +
      '<button type="button" class="np-thumb li-attach-thumb" data-empty="true" disabled aria-label="No image selected">' + ICON_IMG + '</button>' +
      '<input type="text" class="np-control li-attach-desc" placeholder="Enter description" aria-label="Attachment description">' +
      '<input type="file" class="np-control li-attach-file" aria-label="Attachment file">' +
      '<input type="hidden" class="li-attach-presence" value="1">' +
      '<button type="button" class="np-btn np-btn-ghost np-sm li-attach-del">Delete</button></div>';
  }

  /* ---------- item lifecycle ---------- */
  function setOpen(it, open) {
    it.el.classList.toggle('open', open);
    it.el.querySelector('.np-li-toggle').setAttribute('aria-expanded', open);
  }
  function addItem(subId, pre) {
    uid++;
    var it = { uid: uid, subId: subId, detailId: pre ? pre.detail_id : '', price: pre ? pre.price : 0 };
    $('lineItems').insertAdjacentHTML('beforeend', liTemplate(it, pre));
    it.el = $('lineItems').lastElementChild;
    if (pre && pre.description) it.el.querySelector('.li-desc').innerHTML = sanitize(pre.description);
    items.push(it);
    refresh();
    return it;
  }
  function hasContent(it) {
    var q = function (s) { return it.el.querySelector(s); };
    return !!(it.el.querySelector('.li-out:checked') || q('.li-desc').textContent.trim() || it.el.querySelector('[data-existing]') ||
      Array.prototype.some.call(it.el.querySelectorAll('.li-attach-file'), function (f) { return f.files.length; }));
  }
  function removeItem(it, ask) {
    if (ask && hasContent(it) && !window.confirm('Remove ' + SUBS[it.subId].sub.name + ' and the details you entered for it?')) return;
    it.el.querySelectorAll('.np-attach-row').forEach(function (r) { if (r._url) URL.revokeObjectURL(r._url); });
    it.el.remove();
    items.splice(items.indexOf(it), 1);
    refresh();
  }

  /* ---------- reading + validation ---------- */
  function wrapFilled(w) {
    var kind = w.dataset.req;
    if (kind === 'chips') return !!w.querySelector('input:checked');
    if (kind === 'rte') return !!w.querySelector('.li-desc').textContent.trim();
    var c = w.querySelector('select, input');
    if (kind === 'email') return EMAIL_RE.test(c.value.trim());
    if (kind === 'phone') return phoneOk(c.value.trim());
    if (kind === 'date') return !!c.value && (!c.min || c.value >= c.min);
    return !!String(c.value).trim();
  }
  var activeReqs = function (root) {
    return Array.prototype.filter.call(root.querySelectorAll('[data-req]'), function (w) { return !w.closest('[hidden]'); });
  };
  var missing = function (it) { return activeReqs(it.el).filter(function (w) { return !wrapFilled(w); }).length; };
  var rushOn = function (it) { return it.el.querySelector('.li-rush').checked; };

  function updateItem(it) {
    var left = missing(it);
    var chip = it.el.querySelector('.li-status');
    chip.textContent = left ? left + ' left' : 'Ready';
    chip.classList.toggle('ready', left === 0);
    chip.classList.toggle('todo', left > 0);
    it.el.querySelector('.np-chip.rush').hidden = !rushOn(it);
    var prio = rushOn(it) ? cfg.rushAmount : 0;
    var price = Number(it.el.querySelector('.li-price').value) || 0;
    it.el.querySelector('.li-prio').value = prio;
    it.el.querySelector('.li-rowtotal').value = price + prio;
    it.el.querySelector('.li-total-val').textContent = cfg.subscribed ? money(prio) : 'Quoted';
  }

  function totals() {
    var sub = 0, prio = 0, grand = 0;
    items.forEach(function (it) {
      sub += Number(it.el.querySelector('.li-price').value) || 0;
      prio += Number(it.el.querySelector('.li-prio').value) || 0;
      grand += Number(it.el.querySelector('.li-rowtotal').value) || 0;
    });
    $('fSubTotal').value = sub.toFixed(2);
    $('fPriorityTotal').value = prio.toFixed(2);
    $('fGrandTotal').value = grand.toFixed(2);
    return { sub: sub, prio: prio, grand: grand };
  }

  function renderSummary() {
    var name = $('projectName').value.trim();
    $('sumName').textContent = name || 'Untitled project';
    $('sumName').classList.toggle('muted', !name);
    $('sumList').innerHTML = items.length ? items.map(function (it) {
      return '<button type="button" class="np-sum-row" data-uid="' + it.uid + '"><span class="np-dot ' + (missing(it) === 0 ? 'ready' : '') + '"></span><span>' + esc(SUBS[it.subId].sub.name) + '</span></button>';
    }).join('') : '<p class="np-sum-empty">Nothing added yet.</p>';

    var t = totals();
    var ready = items.filter(function (it) { return missing(it) === 0; }).length;
    $('sumCount').textContent = items.length;
    if (cfg.subscribed && $('sumDue')) {
      var dates = items.map(function (it) { return it.el.querySelector('.li-due').value; }).filter(Boolean).sort();
      $('sumDue').textContent = dates.length ? fmtDate(dates[0]) : 'Not set';
    }
    if (cfg.subscribed) {
      $('sumRush').textContent = money(t.prio);
      $('sumTotal').textContent = money(t.grand);
      $('barSub').textContent = 'Total payable ' + money(t.grand);
    }
    $('barMain').textContent = items.length ? ready + ' of ' + items.length + ' ready' : 'No line items yet';

    // Pay-as-you-go: suggest a subscription when the selection is worth more than the cheapest package (as before).
    if (!cfg.subscribed) {
      var worth = items.reduce(function (s, it) { return s + (Number(SUBS[it.subId].sub.price) || 0); }, 0);
      $('upsell').hidden = !(cfg.packagePrice > 0 && worth >= cfg.packagePrice);
    }
  }

  function refresh() {
    items.forEach(updateItem);
    renderTabs(); syncTiles(); renderSummary();
    $('emptyState').hidden = items.length > 0;
  }

  /* ---------- rich text ---------- */
  var savedRanges = new WeakMap();
  function saveSel(ed) { var s = window.getSelection(); if (s.rangeCount && ed.contains(s.anchorNode)) savedRanges.set(ed, s.getRangeAt(0).cloneRange()); }
  function restoreSel(ed) {
    if (document.activeElement === ed) return;
    ed.focus();
    var r = savedRanges.get(ed);
    if (r) { var s = window.getSelection(); s.removeAllRanges(); s.addRange(r); }
  }
  function runCmd(li, cmd) {
    var ed = li.querySelector('.li-desc');
    restoreSel(ed);
    if (cmd === 'link') {
      var url = window.prompt('Link address (for example https://example.com)');
      restoreSel(ed);
      if (url) { url = url.trim(); if (!/^(https?:\/\/|mailto:)/i.test(url)) url = 'https://' + url; document.execCommand('createLink', false, url); }
    } else {
      document.execCommand(cmd, false, null);
    }
    ed.dispatchEvent(new Event('input', { bubbles: true }));
  }

  /* ---------- attachment thumbnails ---------- */
  function setThumb(row, file) {
    var btn = row.querySelector('.li-attach-thumb');
    if (row._url) { URL.revokeObjectURL(row._url); row._url = null; }
    delete btn.dataset.src;
    btn.disabled = true;
    btn.innerHTML = ICON_IMG;
    btn.setAttribute('aria-label', file ? file.name + ' (no preview available)' : 'No image selected');
    if (!file) return;
    if (!(file.type.indexOf('image/') === 0 || IMG_EXT.test(file.name))) {
      btn.textContent = ((file.name.split('.').pop() || 'file').slice(0, 4)).toUpperCase();
      return;
    }
    var url = URL.createObjectURL(file);
    row._url = url;
    var im = new Image(); im.alt = '';
    im.onload = function () {
      if (row._url !== url) return;
      btn.textContent = ''; btn.appendChild(im);
      btn.dataset.src = url; btn.disabled = false;
      btn.setAttribute('aria-label', 'Preview ' + file.name);
    };
    im.src = url;
  }

  /* ---------- line item events ---------- */
  var itemOf = function (el) {
    var li = el.closest('.np-li');
    return li ? items.filter(function (x) { return x.uid === Number(li.dataset.uid); })[0] : null;
  };
  $('lineItems').addEventListener('click', function (e) {
    var it = itemOf(e.target); if (!it) return;
    var li = it.el;
    if (e.target.closest('.np-li-toggle')) { setOpen(it, !li.classList.contains('open')); return; }
    if (e.target.closest('.np-li-del')) { removeItem(it, true); return; }
    var cmd = e.target.closest('[data-cmd]');
    if (cmd) { runCmd(li, cmd.dataset.cmd); return; }
    if (e.target.closest('.li-attach-add')) { li.querySelector('.li-attach-rows').insertAdjacentHTML('beforeend', attachRow()); return; }
    var thumb = e.target.closest('.li-attach-thumb');
    if (thumb && !thumb.disabled && window.NPLightbox) {
      var rows = Array.prototype.filter.call(li.querySelectorAll('.v2-new-att'), function (r) { return r.querySelector('.li-attach-thumb').dataset.src; });
      window.NPLightbox.open(rows.map(function (r) {
        return { src: r.querySelector('.li-attach-thumb').dataset.src, name: (r.querySelector('.li-attach-file').files[0] || {}).name || '', desc: r.querySelector('.li-attach-desc').value.trim() };
      }), Math.max(0, rows.indexOf(thumb.closest('.np-attach-row'))));
      return;
    }
    var del = e.target.closest('.li-attach-del');
    if (del) {
      var r = del.closest('.np-attach-row');
      if (r._url) URL.revokeObjectURL(r._url);
      r.remove();
      updateItem(it); renderSummary();
    }
  });
  $('lineItems').addEventListener('mousedown', function (e) { if (e.target.closest('button[data-cmd]')) e.preventDefault(); });
  $('lineItems').addEventListener('focusout', function (e) { if (e.target.matches && e.target.matches('.li-desc')) saveSel(e.target); });

  function onFieldChange(e) {
    var it = itemOf(e.target); if (!it) return;
    if (e.target.matches('.li-width, .li-height')) {
      var clean = e.target.value.replace(/[^\d.]/g, '');      // as before: digits and dot only
      if (clean !== e.target.value) e.target.value = clean;
    }
    if (e.type === 'change' && e.target.matches('.li-attach-file')) setThumb(e.target.closest('.np-attach-row'), e.target.files[0]);
    if (e.target.matches('.li-attach-toggle')) {
      var box = it.el.querySelector('.li-attach-box'), rows = it.el.querySelector('.li-attach-rows');
      box.hidden = !e.target.checked;
      if (e.target.checked && !rows.children.length) rows.innerHTML = attachRow();
    }
    var wrap = e.target.closest('.np-field');
    if (wrap) wrap.classList.remove('invalid');
    updateItem(it); renderSummary();
  }
  $('lineItems').addEventListener('input', onFieldChange);
  $('lineItems').addEventListener('change', onFieldChange);

  $('sumList').addEventListener('click', function (e) {
    var row = e.target.closest('.np-sum-row'); if (!row) return;
    var it = items.filter(function (x) { return x.uid === Number(row.dataset.uid); })[0]; if (!it) return;
    setOpen(it, true);
    it.el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });
  $('projectName').addEventListener('input', function () { $('titleWrap').classList.remove('invalid'); renderSummary(); });

  /* ---------- preferences ---------- */
  var prefs = $('prefs');
  function syncApproval() {
    var customer = form.querySelector('input[name="approval_type"]:checked').value === 'customer';
    $('custBox').hidden = !customer;
    if (!customer) $('custBox').querySelectorAll('.np-field').forEach(function (f) { f.classList.remove('invalid'); });
    return customer;
  }
  prefs.addEventListener('change', function (e) {
    if (e.target.matches('input[name="approval_type"]') && syncApproval()) $('custEmail').focus();
  });
  prefs.addEventListener('input', function (e) { var w = e.target.closest('.np-field'); if (w) w.classList.remove('invalid'); });

  /* ---------- field names (must match add_order_details) ---------- */
  function setName(el, name) { if (el) { el.name = name; el.disabled = false; } }
  function renumber() {
    items.forEach(function (it, idx) {
      var n = idx + 1, el = it.el, q = function (s) { return el.querySelector(s); };
      setName(q('.li-detail'), 'order_details_id[]');
      q('.li-rowcount').value = n; setName(q('.li-rowcount'), 'row_count[]');
      setName(q('.li-price'), 'price[]');
      setName(q('.li-prio'), 'priority_amount[]');
      setName(q('.li-rowtotal'), 'row_total[]');
      el.querySelectorAll('.li-out').forEach(function (c) { setName(c, 'output_file' + n + '[]'); });
      setName(q('.li-rush'), 'rush_order' + n);
      // Every array field is sent for every line (empty when the design type doesn't use it) so indexes stay aligned.
      ['width', 'height', 'sizes', 'medium', 'style', 'orientation'].forEach(function (f) {
        var c = q('.li-' + f);
        if (c.closest('[hidden]')) c.value = '';
        setName(c, f + '[]');
      });
      if (cfg.subscribed) setName(q('.li-due'), 'due_date_by_customer[]');
      var ta = q('.li-desc-val');
      ta.value = sanitize(q('.li-desc').innerHTML);
      setName(ta, 'description[]');

      // Saved attachments (kept unless removed) — keyed by the line item id, as before.
      el.querySelectorAll('[data-existing]').forEach(function (r) {
        var id = it.detailId;
        setName(r.querySelector('.li-ex-id'), 'attachment_ids' + id + '[]');
        setName(r.querySelector('.li-ex-path'), 'attached_path' + id + '[]');
        setName(r.querySelector('.li-ex-desc'), 'attached_description' + id + '[]');
      });
      // New attachments — keyed by row number, as before. Only sent when "attachments" is on.
      var on = q('.li-attach-toggle').checked;
      el.querySelectorAll('.v2-new-att').forEach(function (r) {
        var d = r.querySelector('.li-attach-desc'), f = r.querySelector('.li-attach-file'), p = r.querySelector('.li-attach-presence');
        if (on) { setName(d, 'attach_description' + n + '[]'); setName(f, 'attach_file' + n + '[]'); setName(p, 'attach_files_presence' + n + '[]'); }
        else { d.disabled = f.disabled = p.disabled = true; }
      });
    });
    $('fUserPhone').value = syncApproval() ? $('custPhone').value.trim().replace(/[^\d+]/g, '') : '';
    totals();
  }

  /* ---------- validation + review ---------- */
  function validate() {
    var problems = 0, first = null;
    var name = $('projectName').value.trim();
    $('titleWrap').classList.toggle('invalid', !name);
    if (!name) { problems++; first = $('projectName'); }

    items.forEach(function (it) {
      var bad = 0;
      activeReqs(it.el).forEach(function (w) { var empty = !wrapFilled(w); w.classList.toggle('invalid', empty); if (empty) bad++; });
      if (bad) { problems += bad; setOpen(it, true); if (!first) first = it.el; }
      updateItem(it);
    });
    if (syncApproval()) {
      activeReqs(prefs).forEach(function (w) { var empty = !wrapFilled(w); w.classList.toggle('invalid', empty); if (empty) { problems++; if (!first) first = prefs; } });
    }
    renderSummary();

    if (!items.length) {
      toast('Add at least one design type.');
      $('pickHead').scrollIntoView({ behavior: 'smooth', block: 'start' });
      return false;
    }
    if (problems) {
      toast(problems + ' required ' + (problems === 1 ? 'field is' : 'fields are') + ' missing.');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: first === $('projectName') ? 'center' : 'start' });
      if (first === $('projectName')) first.focus({ preventScroll: true });
      return false;
    }
    return true;
  }

  function optName(list, id) { var o = list.filter(function (x) { return String(x.id) === String(id); })[0]; return o ? o.name : ''; }
  function renderPreview() {
    $('previewProjectName').textContent = $('projectName').value.trim();
    var customer = syncApproval();
    $('previewPreferences').textContent = 'AI tools: ' + ($('aiTools').checked ? 'allowed' : 'not allowed') +
      ' · Print: ' + ($('wantPrint') && $('wantPrint').checked ? 'yes' : 'no') +
      ' · Approval: ' + (customer ? 'Customer · ' + $('custEmail').value.trim() + ' · ' + $('custPhone').value.trim() : 'Myself');
    $('previewItems').innerHTML = items.map(function (it, i) {
      var q = function (s) { return it.el.querySelector(s); }, s = SUBS[it.subId].sub;
      var outs = Array.prototype.map.call(it.el.querySelectorAll('.li-out:checked'), function (c) { return optName(cfg.lists.output_file, c.value); });
      var rows = SHOP ? [] : [['Output files', outs.join(', ') || 'Not selected']];
      if (s.sizes && !SHOP) rows.push(['Dimensions', q('.li-width').value + ' × ' + q('.li-height').value + ' ' + q('.li-sizes').value]);
      if (s.medium && !SHOP) rows.push(['Medium', optName(cfg.lists.medium, q('.li-medium').value)]);
      if (s.style && !SHOP) rows.push(['Style', optName(cfg.lists.style, q('.li-style').value)]);
      if (s.orientation && !SHOP) rows.push(['Orientation', optName(cfg.lists.orientation, q('.li-orientation').value)]);
      if (cfg.subscribed && !SHOP) rows.push(['Due date', fmtDate(q('.li-due').value)]);
      if (!SHOP) rows.push(['Rush order', rushOn(it) ? 'Yes' + (cfg.rushAmount ? ' — ' + money(cfg.rushAmount) : '') : 'No']);
      rows.push(['Description', q('.li-desc').textContent.trim()]);
      var atts = Array.prototype.map.call(it.el.querySelectorAll('[data-existing] .v2-file-name'), function (x) { return x.textContent; });
      if (q('.li-attach-toggle').checked) {
        it.el.querySelectorAll('.v2-new-att').forEach(function (r) {
          var f = r.querySelector('.li-attach-file').files[0], d = r.querySelector('.li-attach-desc').value.trim();
          if (f || d) atts.push(f ? f.name : d);
        });
      }
      rows.push(['Attachments', atts.join(', ') || 'None']);
      return '<article class="np-preview-item"><h4>' + (i + 1) + '. ' + esc(SUBS[it.subId].group) + ' · ' + esc(s.name) + '</h4><dl>' +
        rows.map(function (r) { return '<div><dt>' + esc(r[0]) + '</dt><dd>' + esc(r[1]) + '</dd></div>'; }).join('') + '</dl></article>';
    }).join('');
    if (cfg.subscribed) $('previewTotal').textContent = money(totals().grand);
  }

  /* ---------- saving ---------- */
  var busy = false;
  function setBusy(on, text) {
    busy = on;
    $('busy').hidden = !on;
    if (text) $('busyText').textContent = text;
    document.querySelectorAll('.js-review, .js-draft, #confirmOrder').forEach(function (b) { b.disabled = on; });
  }

  // Step 1: create/update the draft and its line items; get their ids.
  function saveDraftRecord() {
    var fd = new FormData();
    fd.append('order_name', $('projectName').value.trim());
    fd.append('order_temporary_id', $('orderTempId').value);
    items.forEach(function (it) { fd.append('sub_category[]', it.subId); });
    return fetch(cfg.saveUrl, { method: 'POST', body: fd, credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' } })
      .then(function (r) {
        return r.json().catch(function () { throw new Error('Your session may have expired. Please log in again and retry.'); });
      })
      .then(function (res) {
        if (!res || res.status !== 'success') throw new Error((res && res.message) || 'Your project could not be saved.');
        $('orderTempId').value = res.order_temporary_id;
        var bySub = {};
        (res.items || []).forEach(function (x) { bySub[x.sub_category] = x.id; });
        items.forEach(function (it) {
          if (!bySub[it.subId]) throw new Error('A line item could not be saved. Please try again.');
          it.detailId = bySub[it.subId];
          it.el.querySelector('.li-detail').value = it.detailId;
        });
        renumber();
      });
  }

  function continueToCheckout() {
    if (busy) return;
    setBusy(true, 'Saving your project…');
    saveDraftRecord()
      .then(function () {
        setBusy(true, 'Uploading details and attachments…');
        $('orderPreviewDialog').close();
        form.submit();                       // -> customer/add_order_details -> customer/preview_order
      })
      .catch(function (err) { setBusy(false); toast(err.message); });
  }

  function saveAsDraft() {
    if (busy) return;
    if (!$('projectName').value.trim()) { $('titleWrap').classList.add('invalid'); $('projectName').focus(); toast('Name your project before saving it.'); return; }
    if (!items.length) { toast('Pick at least one design type before saving.'); return; }
    setBusy(true, 'Saving draft…');
    saveDraftRecord()
      .then(function () {
        return fetch(form.action, { method: 'POST', body: new FormData(form), credentials: 'same-origin' });
      })
      .then(function (r) {
        if (!r.ok) throw new Error('Your draft could not be saved.');
        toast('Draft saved.');
        setTimeout(function () { window.location.href = cfg.draftsUrl; }, 700);
      })
      .catch(function (err) { setBusy(false); toast(err.message); });
  }

  document.querySelectorAll('.js-review').forEach(function (b) {
    b.addEventListener('click', function () { if (validate()) { renumber(); renderPreview(); $('orderPreviewDialog').showModal(); } });
  });
  document.querySelectorAll('.js-draft').forEach(function (b) { b.addEventListener('click', saveAsDraft); });
  $('confirmOrder').addEventListener('click', continueToCheckout);
  $('editOrder').addEventListener('click', function () { $('orderPreviewDialog').close(); });
  form.addEventListener('submit', function (e) { if (!busy) { e.preventDefault(); } });   // Enter key never submits half-saved data
  form.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && e.target.matches('input:not([type="checkbox"]):not([type="radio"])')) e.preventDefault();
  });

  /* ---------- init (incl. resuming a draft) ---------- */
  var draft = cfg.draft;
  if (draft && draft.items) {
    draft.items.forEach(function (d) { if (SUBS[d.sub_category]) addItem(d.sub_category, d); });
    var first = draft.items[0];
    if (first && first.approval_type === 'customer') {
      form.querySelector('input[name="approval_type"][value="customer"]').checked = true;
      $('custEmail').value = first.approval_email || '';
      $('custPhone').value = first.approval_phone || '';
    }
    if (items[0]) { setOpen(items[0], true); activeGroup = SUBS[items[0].subId].groupIndex; }
  }
  syncApproval();
  renderTabs();
  renderTiles();
  refresh();
})();
