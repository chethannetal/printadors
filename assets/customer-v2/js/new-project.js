(function () {
  'use strict';
  const $ = id => document.getElementById(id);

  /* =====================================================================
     CONFIG — replace these with your real Shopify data / business rules
     ===================================================================== */
  const DEFAULT_RUSH_FEE = 30;      // charged per line item when "Rush order" is on
  const DEFAULT_DUE_DAYS = 3;       // due date is pre-filled this many days from today
  const ORDERS_STORAGE_KEY = 'np.orders';

  const OUTPUTS = ['JPEG', 'PNG', 'PDF', 'EPS', 'AI', 'PSD', 'SVG'];
  const UNITS = ['inches', 'centimeters', 'millimeters', 'pixels'];
  const MEDIUMS = ['Vinyl', 'Paper', 'Canvas', 'Fabric', 'Digital'];
  const STYLES = ['Flat', '3D', 'Realistic', 'Cartoon', 'Minimalist'];
  const ORIENTATIONS = ['Portrait', 'Landscape', 'Square'];

  // Which specification fields each category shows. Every line item also gets:
  // output files, due date, rush order, description, attachments, AI tools, design approval.
  const SPECS = {
    dimensions: ['width', 'height', 'unit', 'medium'],          // e.g. Test Category 1
    style: ['medium', 'style', 'orientation'],                  // e.g. Test Category 2
    all: ['width', 'height', 'unit', 'medium', 'style', 'orientation']
  };

  // Item options: { label, spec: 'dimensions' | 'style' | 'all' (default), rushFee, image }
  const plain = labels => labels.map(label => ({ label }));
  const CATEGORIES = [
    { name: 'Shopify Category', items: [
      { label: 'Test Category 1', spec: 'dimensions' },
      { label: 'Test Category 2', spec: 'style' }
    ] },
    { name: 'Custom Illustrations', items: plain(['Logo', 'Apparel Designs', 'Character Or Mascot', 'Pattern', 'Stickers', 'Comic Panel', 'Poster Art', 'Concept Art']) },
    { name: 'Promotional / Stationery Items', items: plain(['Flyer', 'Brochure', 'Business Card', 'Letterhead']) },
    { name: 'Wedding & Invites', items: plain(['Invitation', 'Save the Date', 'Menu Card', 'Seating Chart']) },
    { name: 'Business Essentials', items: plain(['Brand Kit', 'Presentation', 'Signage', 'Packaging']) },
    { name: 'Motion Graphics', items: plain(['Intro Animation', 'Explainer Video', 'Social Animation']) },
    { name: 'Others', items: plain(['Other']) }
  ];
  /* ===================================================================== */

  const ICON_CHECK = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12.5l4.5 4.5L19 7"/></svg>';
  const ICON_CHEV = '<svg class="np-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';
  const ICON_TRASH = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-7 0 1 13a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2l1-13"/></svg>';
  const svg = d => `<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${d}</svg>`;
  const ICON_LINK = svg('<path d="M10 13a5 5 0 0 0 7.07 0l2.12-2.12a5 5 0 0 0-7.07-7.07L11 5"/><path d="M14 11a5 5 0 0 0-7.07 0L4.8 13.12a5 5 0 0 0 7.07 7.07L13 19"/>');
  const ICON_OUTDENT = svg('<path d="M3 6h18M12 12h9M3 18h18M8 9l-3 3 3 3"/>');
  const ICON_INDENT = svg('<path d="M3 6h18M12 12h9M3 18h18M4 9l3 3-3 3"/>');
  const ICON_TABLE = svg('<rect x="3" y="4" width="18" height="16" rx="1.5"/><path d="M3 10h18M3 15h18M9 4v16M15 4v16"/>');
  const ICON_IMG = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="1.6"/><path d="M21 16l-5-5-8 8"/></svg>';
  const IMG_EXT = /\.(png|jpe?g|gif|webp|svg|bmp|avif)$/i;
  const isImage = f => !!f && (f.type.indexOf('image/') === 0 || IMG_EXT.test(f.name));
  const TABLE_HTML = '<table><tbody><tr><td>&nbsp;</td><td>&nbsp;</td></tr><tr><td>&nbsp;</td><td>&nbsp;</td></tr></tbody></table><p><br></p>';

  let activeGroup = 0;
  let uid = 0;
  const items = []; // { uid, catId, group, label, spec, rushFee, el }

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
  const money = n => '$' + n.toFixed(2);
  function isoDate(offset) {
    const t = new Date();
    t.setDate(t.getDate() + offset);
    return t.getFullYear() + '-' + String(t.getMonth() + 1).padStart(2, '0') + '-' + String(t.getDate()).padStart(2, '0');
  }
  function fmtDate(iso) {
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('en-US');
  }
  const num2 = v => { const n = parseFloat(v); return isNaN(n) ? '' : n.toFixed(2); };

  function showToast(msg) {
    const t = $('toast');
    t.textContent = msg;
    t.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => t.classList.remove('show'), 2800);
  }

  /* ---------- Category tabs + tiles ---------- */
  function renderTabs() {
    $('catTabs').innerHTML = CATEGORIES.map((g, i) => {
      const n = items.filter(it => it.group === g.name).length;
      return `<button type="button" role="tab" class="np-tab" id="tab-${i}" data-index="${i}"
        aria-selected="${i === activeGroup}" tabindex="${i === activeGroup ? 0 : -1}">
        ${esc(g.name)}${n ? `<span class="count">${n}</span>` : ''}
      </button>`;
    }).join('');
  }

  const isSelected = (group, label) => items.some(it => it.catId === group + '::' + label);

  function renderTiles() {
    const g = CATEGORIES[activeGroup];
    $('catGrid').setAttribute('aria-labelledby', 'tab-' + activeGroup);
    $('catGrid').innerHTML = g.items.map(cat => `
      <button type="button" class="np-tile${cat.image ? ' has-img' : ''}" data-group="${esc(g.name)}" data-label="${esc(cat.label)}"
        aria-pressed="${isSelected(g.name, cat.label)}">
        ${cat.image ? `<img src="${esc(cat.image)}" alt="" loading="lazy">` : ''}
        <span class="np-tile-row">
          <span>${esc(cat.label)}</span>
          <span class="np-check" aria-hidden="true">${ICON_CHECK}</span>
        </span>
      </button>`).join('');
  }

  function syncTiles() {
    $('catGrid').querySelectorAll('.np-tile').forEach(b => {
      b.setAttribute('aria-pressed', isSelected(b.dataset.group, b.dataset.label));
    });
  }

  function selectGroup(i, focus) {
    activeGroup = i;
    renderTabs();
    renderTiles();
    if (focus) $('catTabs').querySelector('[aria-selected="true"]').focus();
  }

  $('catTabs').addEventListener('click', e => {
    const tab = e.target.closest('.np-tab');
    if (tab) selectGroup(Number(tab.dataset.index), false);
  });
  $('catTabs').addEventListener('keydown', e => {
    if (!['ArrowRight', 'ArrowLeft', 'Home', 'End'].includes(e.key)) return;
    e.preventDefault();
    const n = CATEGORIES.length;
    let i = activeGroup;
    if (e.key === 'ArrowRight') i = (i + 1) % n;
    else if (e.key === 'ArrowLeft') i = (i - 1 + n) % n;
    else if (e.key === 'Home') i = 0;
    else i = n - 1;
    selectGroup(i, true);
  });

  $('catGrid').addEventListener('click', e => {
    const tile = e.target.closest('.np-tile');
    if (!tile) return;
    const group = tile.dataset.group, label = tile.dataset.label;
    const existing = items.find(it => it.catId === group + '::' + label);
    if (existing) { removeItem(existing); return; }
    const g = CATEGORIES.find(c => c.name === group);
    addItem(group, g.items.find(c => c.label === label));
  });

  /* ---------- Line item template ---------- */
  const opts = (list, ph) => `<option value="">${ph}</option>` + list.map(o => `<option>${esc(o)}</option>`).join('');

  function selectField(cls, id, label, list, ph, err) {
    return `
      <div class="np-field" data-req="select">
        <label class="np-label" for="${id}">${label}<span class="np-req" aria-hidden="true">*</span></label>
        <select id="${id}" class="np-control ${cls}">${opts(list, ph)}</select>
        <p class="np-err">${err}</p>
      </div>`;
  }
  function numField(cls, id, label, ph) {
    return `
      <div class="np-field">
        <label class="np-label" for="${id}">${label}</label>
        <input type="number" id="${id}" class="np-control ${cls}" min="0" step="0.01" inputmode="decimal" placeholder="${ph}">
      </div>`;
  }
  function specField(key, n) {
    switch (key) {
      case 'width': return numField('li-width', 'w-' + n, 'Width', 'Enter width');
      case 'height': return numField('li-height', 'h-' + n, 'Height', 'Enter height');
      case 'unit': return selectField('li-unit', 'unit-' + n, 'Size unit', UNITS, 'Select sizes in', 'Choose a size unit.');
      case 'medium': return selectField('li-medium', 'med-' + n, 'Medium', MEDIUMS, 'Select medium', 'Choose a medium.');
      case 'style': return selectField('li-style', 'style-' + n, 'Style', STYLES, 'Select style', 'Choose a style.');
      case 'orientation': return selectField('li-orientation', 'ori-' + n, 'Orientation', ORIENTATIONS, 'Select orientation', 'Choose an orientation.');
      default: return '';
    }
  }

  function attachRow() {
    return `
      <div class="np-attach-row">
        <button type="button" class="np-thumb li-attach-thumb" data-empty="true" disabled aria-label="No image selected">${ICON_IMG}</button>
        <input type="text" class="np-control li-attach-desc" placeholder="Enter description" aria-label="Attachment description">
        <input type="file" class="np-control li-attach-file" aria-label="Attachment file">
        <button type="button" class="np-btn np-btn-ghost np-sm li-attach-del">Delete</button>
      </div>`;
  }

  function liTemplate(it) {
    const n = it.uid;
    const spec = (SPECS[it.spec] || SPECS.all).map(k => specField(k, n)).join('');
    return `
      <article class="np-li" data-uid="${n}" id="li-${n}">
        <div class="np-li-head">
          <button type="button" class="np-li-toggle" aria-expanded="false" aria-controls="lib-${n}">
            ${ICON_CHEV}
            <span class="np-li-titles">
              <span class="np-li-title">${esc(it.label)}</span>
              <span class="np-li-sub">${esc(it.group)}</span>
            </span>
          </button>
          <span class="np-li-chips">
            <span class="np-chip rush" hidden>Rush +${money(it.rushFee)}</span>
            <span class="np-chip todo li-status">0 left</span>
          </span>
          <button type="button" class="np-icon-btn np-li-del" aria-label="Remove ${esc(it.label)}">${ICON_TRASH}</button>
        </div>
        <div class="np-li-bodywrap">
          <div class="np-li-body" id="lib-${n}">
            <div class="np-li-inner">
              <div class="np-form">

                <div class="np-field full" data-req="chips">
                  <span class="np-label" id="outl-${n}">Desired output files<span class="np-req" aria-hidden="true">*</span></span>
                  <span class="np-help">Choose every format you need.</span>
                  <div class="np-chips" role="group" aria-labelledby="outl-${n}">
                    ${OUTPUTS.map(o => `<label class="np-chipbox"><input type="checkbox" class="li-out" value="${esc(o)}"><span>${esc(o)}</span></label>`).join('')}
                  </div>
                  <p class="np-err">Choose at least one output format.</p>
                </div>

                ${spec}

                <div class="np-field" data-req="date">
                  <label class="np-label" for="due-${n}">Due date<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="date" id="due-${n}" class="np-control li-duedate" min="${isoDate(0)}" value="${isoDate(DEFAULT_DUE_DAYS)}">
                  <p class="np-err">Pick a due date.</p>
                </div>

                <div class="np-field full">
                  <label class="np-switch">
                    <input type="checkbox" class="li-rush">
                    <span class="track" aria-hidden="true"></span>
                    <span><b>Rush order</b><small>Need a quick turnaround on this order? This adds ${money(it.rushFee)} to this item.</small></span>
                  </label>
                </div>

                <div class="np-field full" data-req="rte">
                  <span class="np-label" id="desc-label-${n}">Order description<span class="np-req" aria-hidden="true">*</span></span>
                  <div class="np-rte">
                    <div class="np-rte-bar" role="toolbar" aria-label="Formatting">
                      <select class="np-rte-block" aria-label="Text style">
                        <option value="p">Paragraph</option>
                        <option value="h2">Heading</option>
                        <option value="h3">Subheading</option>
                      </select>
                      <span class="sep"></span>
                      <button type="button" data-cmd="bold" title="Bold" aria-label="Bold"><b>B</b></button>
                      <button type="button" data-cmd="italic" title="Italic" aria-label="Italic"><i>I</i></button>
                      <button type="button" data-cmd="link" title="Link" aria-label="Insert link">${ICON_LINK}</button>
                      <span class="sep"></span>
                      <button type="button" data-cmd="insertUnorderedList" title="Bulleted list" aria-label="Bulleted list">&#8226;</button>
                      <button type="button" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list">1.</button>
                      <span class="sep"></span>
                      <button type="button" data-cmd="outdent" title="Decrease indent" aria-label="Decrease indent">${ICON_OUTDENT}</button>
                      <button type="button" data-cmd="indent" title="Increase indent" aria-label="Increase indent">${ICON_INDENT}</button>
                      <span class="sep"></span>
                      <button type="button" data-cmd="blockquote" title="Quote" aria-label="Quote">&ldquo;</button>
                      <button type="button" data-cmd="table" title="Insert table" aria-label="Insert table">${ICON_TABLE}</button>
                      <span class="sep"></span>
                      <button type="button" data-cmd="undo" title="Undo" aria-label="Undo">&#8630;</button>
                      <button type="button" data-cmd="redo" title="Redo" aria-label="Redo">&#8631;</button>
                    </div>
                    <div class="np-rte-body li-desc" contenteditable="true" role="textbox" aria-multiline="true"
                      aria-labelledby="desc-label-${n}"
                      data-placeholder="Write a detailed description of the project to enhance the designer's understanding."></div>
                  </div>
                  <p class="np-err">Describe what you need.</p>
                </div>

                <div class="np-field full">
                  <label class="np-check-row">
                    <input type="checkbox" class="li-attach-toggle">
                    <span>Are there any attachments?</span>
                  </label>
                  <div class="np-attach" hidden>
                    <div class="np-attach-head"><span></span><span>Image description</span><span>Attachment</span><span></span></div>
                    <div class="li-attach-rows"></div>
                    <div class="np-attach-foot">
                      <button type="button" class="np-btn np-btn-ghost np-sm li-attach-add">Add more attachments</button>
                    </div>
                  </div>
                </div>
              </div>

              <div class="np-li-total">
                <span>Line item total</span>
                <span>Rush order charges <b class="li-total-val">$0.00</b></span>
              </div>
            </div>
          </div>
        </div>
      </article>`;
  }

  /* ---------- Attachment thumbnails + preview ---------- */
  function setThumb(row, file) {
    const btn = row.querySelector('.li-attach-thumb');
    if (row._url) { URL.revokeObjectURL(row._url); row._url = null; }
    delete btn.dataset.src;
    btn.disabled = true;
    btn.dataset.empty = file ? 'false' : 'true';
    btn.innerHTML = ICON_IMG;
    btn.setAttribute('aria-label', file ? file.name + ' (no preview available)' : 'No image selected');
    if (!file) return;

    const badge = () => {
      btn.textContent = ((file.name.split('.').pop() || 'file').slice(0, 4)).toUpperCase();
      btn.disabled = true;
    };
    if (!isImage(file)) { badge(); return; }

    const url = URL.createObjectURL(file);
    row._url = url;
    const im = new Image();
    im.alt = '';
    im.onload = () => {
      if (row._url !== url) return;            // a newer file replaced this one
      btn.textContent = '';
      btn.appendChild(im);
      btn.dataset.src = url;
      btn.disabled = false;
      btn.setAttribute('aria-label', 'Preview ' + file.name);
    };
    im.onerror = badge;                         // e.g. a format the browser can't display
    im.src = url;
  }

  function galleryFor(it, clickedRow) {
    const rows = Array.from(it.el.querySelectorAll('.np-attach-row')).filter(r => r.querySelector('.li-attach-thumb').dataset.src);
    return {
      index: Math.max(0, rows.indexOf(clickedRow)),
      list: rows.map(r => ({
        src: r.querySelector('.li-attach-thumb').dataset.src,
        name: (r.querySelector('.li-attach-file').files[0] || {}).name || '',
        desc: r.querySelector('.li-attach-desc').value.trim()
      }))
    };
  }

  /* ---------- Item lifecycle ---------- */
  function setOpen(it, open) {
    it.el.classList.toggle('open', open);
    it.el.querySelector('.np-li-toggle').setAttribute('aria-expanded', open);
  }

  function addItem(group, cat) {
    uid++;
    const it = {
      uid, group, label: cat.label, catId: group + '::' + cat.label,
      spec: cat.spec || 'all', rushFee: cat.rushFee != null ? cat.rushFee : DEFAULT_RUSH_FEE
    };
    $('lineItems').insertAdjacentHTML('beforeend', liTemplate(it));
    it.el = $('lineItems').lastElementChild;
    items.push(it);
    if (items.length === 1) setOpen(it, true);
    refresh();
    return it;
  }

  function removeItem(it) {
    it.el.querySelectorAll('.np-attach-row').forEach(r => { if (r._url) URL.revokeObjectURL(r._url); });
    it.el.remove();
    items.splice(items.indexOf(it), 1);
    refresh();
  }

  /* ---------- Reading values ---------- */
  function read(it) {
    const q = s => it.el.querySelector(s);
    const val = s => { const e = q(s); return e ? e.value : ''; };
    const attachOn = q('.li-attach-toggle').checked;
    return {
      outputs: Array.from(it.el.querySelectorAll('.li-out:checked')).map(i => i.value),
      width: val('.li-width'), height: val('.li-height'), unit: val('.li-unit'),
      medium: val('.li-medium'), style: val('.li-style'), orientation: val('.li-orientation'),
      dueDate: val('.li-duedate'),
      rush: q('.li-rush').checked,
      descriptionHtml: q('.li-desc').innerHTML,
      descriptionText: q('.li-desc').textContent.trim(),
      attachments: attachOn
        ? Array.from(it.el.querySelectorAll('.np-attach-row')).map(r => ({
            description: r.querySelector('.li-attach-desc').value.trim(),
            file: (r.querySelector('.li-attach-file').files[0] || {}).name || ''
          }))
        : []
    };
  }
  const rushCharge = it => (it.el.querySelector('.li-rush').checked ? it.rushFee : 0);
  const totalPayable = () => items.reduce((sum, it) => sum + rushCharge(it), 0);

  function saveOrder(status) {
    const projectName = $('projectName').value.trim();
    if (!projectName) {
      showToast('Name your project before saving it.');
      $('projectName').focus();
      return false;
    }

    try {
      const saved = localStorage.getItem(ORDERS_STORAGE_KEY);
      const orders = saved ? JSON.parse(saved) : [];
      if (!Array.isArray(orders)) throw new Error('Saved orders are not a list.');
      const lastNumber = orders.reduce((max, order) => {
        const match = order && /^PRJ-(\d+)$/.exec(order.orderNumber || '');
        return match ? Math.max(max, Number(match[1])) : max;
      }, 1042);
      const lineItems = items.map(it => ({
        title: projectName + ' - ' + it.group + ' - ' + it.label,
        category: it.group + ' > ' + it.label,
        ...read(it),
        rushOrderCharges: rushCharge(it)
      }));
      const dueDates = lineItems.map(item => item.dueDate).filter(Boolean).sort();
      const rushTotal = totalPayable();
      orders.push({
        orderNumber: 'PRJ-' + (lastNumber + 1),
        projectName,
        categories: items.map(it => it.label),
        lineItems: items.length,
        dueDate: dueDates[0] || '',
        rushTotal,
        totalPayable: rushTotal,
        status,
        createdAt: isoDate(0),
        details: {
          aiToolsAllowed: $('aiTools').checked,
          designApprovalBy: document.querySelector('input[name="approval"]:checked').value,
          customerEmail: $('custEmail').value.trim(),
          customerPhone: $('custPhone').value.trim(),
          lineItems
        }
      });
      localStorage.setItem(ORDERS_STORAGE_KEY, JSON.stringify(orders));
      return true;
    } catch (error) {
      showToast('Could not save this order in browser storage.');
      return false;
    }
  }

  /* ---------- Required-field tracking ---------- */
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  function isFilled(wrap) {
    const kind = wrap.dataset.req;
    if (kind === 'chips') return !!wrap.querySelector('input:checked');
    if (kind === 'rte') return !!wrap.querySelector('.li-desc').textContent.trim();
    const c = wrap.querySelector('select, input');
    if (kind === 'email') return EMAIL_RE.test(c.value.trim());
    if (kind === 'phone') {
      const digits = c.value.replace(/\D/g, '');
      return /^[0-9+()\-.\s]+$/.test(c.value.trim()) && digits.length >= 7 && digits.length <= 15;
    }
    return !!c.value;
  }
  // required fields that are currently visible (customer contact only counts when "Customer" is chosen)
  const activeReqs = it => Array.from(it.el.querySelectorAll('[data-req]')).filter(w => !w.closest('[hidden]'));
  const missingCount = it => activeReqs(it).filter(w => !isFilled(w)).length;

  function updateStatus(it) {
    const left = missingCount(it);
    const chip = it.el.querySelector('.li-status');
    chip.textContent = left ? left + ' left' : 'Ready';
    chip.title = left ? left + ' required ' + (left === 1 ? 'field' : 'fields') + ' left' : 'All required fields are filled in';
    chip.classList.toggle('ready', left === 0);
    chip.classList.toggle('todo', left > 0);
    it.el.querySelector('.np-chip.rush').hidden = !it.el.querySelector('.li-rush').checked;
    it.el.querySelector('.li-total-val').textContent = money(rushCharge(it));
  }

  /* ---------- Summary rail, bar and review ---------- */
  function renderSummary() {
    const name = $('projectName').value.trim();
    const sn = $('sumName');
    sn.textContent = name || 'Untitled project';
    sn.classList.toggle('muted', !name);

    $('sumList').innerHTML = items.length
      ? items.map(it => `
          <button type="button" class="np-sum-row" data-uid="${it.uid}">
            <span class="np-dot ${missingCount(it) === 0 ? 'ready' : ''}"></span>
            <span>${esc(it.label)}</span>
          </button>`).join('')
      : '<p class="np-sum-empty">Nothing added yet.</p>';

    const total = totalPayable();
    const dates = items.map(it => it.el.querySelector('.li-duedate').value).filter(Boolean).sort();
    const ready = items.filter(it => missingCount(it) === 0).length;

    $('sumCount').textContent = items.length;
    $('sumDue').textContent = dates.length ? fmtDate(dates[0]) : 'Not set';
    $('sumRush').textContent = money(total);
    $('sumTotal').textContent = money(total);

    document.querySelectorAll('.js-pay').forEach(b => { b.textContent = 'Pay ' + money(total); });
    $('barMain').textContent = items.length ? ready + ' of ' + items.length + ' ready' : 'No line items yet';
    $('barSub').textContent = 'Total payable ' + money(total);
  }

  function refresh() {
    items.forEach(updateStatus);
    renderTabs();
    syncTiles();
    renderSummary();
    $('emptyState').hidden = items.length > 0;
  }

  /* ---------- Line item events ---------- */
  const savedRanges = new WeakMap();
  function saveSel(ed) {
    const s = window.getSelection();
    if (s.rangeCount && ed.contains(s.anchorNode)) savedRanges.set(ed, s.getRangeAt(0).cloneRange());
  }
  function restoreSel(ed) {
    if (document.activeElement === ed) return;
    ed.focus();
    const r = savedRanges.get(ed);
    if (r) { const s = window.getSelection(); s.removeAllRanges(); s.addRange(r); }
  }

  function runCmd(li, cmd) {
    const ed = li.querySelector('.li-desc');
    restoreSel(ed);
    if (cmd === 'link') {
      let url = window.prompt('Link address (for example https://example.com)');
      restoreSel(ed);
      if (url) {
        url = url.trim();
        if (!/^(https?:\/\/|mailto:)/i.test(url)) url = 'https://' + url;
        document.execCommand('createLink', false, url);
      }
    } else if (cmd === 'blockquote') {
      document.execCommand('formatBlock', false, 'blockquote');
    } else if (cmd === 'table') {
      document.execCommand('insertHTML', false, TABLE_HTML);
    } else {
      document.execCommand(cmd, false, null);
    }
    ed.dispatchEvent(new Event('input', { bubbles: true }));
  }

  const itemOf = el => {
    const li = el.closest('.np-li');
    return li ? items.find(x => x.uid === Number(li.dataset.uid)) : null;
  };

  $('lineItems').addEventListener('click', e => {
    const it = itemOf(e.target);
    if (!it) return;
    const li = it.el;

    if (e.target.closest('.np-li-toggle')) { setOpen(it, !li.classList.contains('open')); return; }
    if (e.target.closest('.np-li-del')) { removeItem(it); showToast('Line item removed.'); return; }

    const cmd = e.target.closest('[data-cmd]');
    if (cmd) { runCmd(li, cmd.dataset.cmd); return; }

    if (e.target.closest('.li-attach-add')) {
      li.querySelector('.li-attach-rows').insertAdjacentHTML('beforeend', attachRow());
      return;
    }
    const thumb = e.target.closest('.li-attach-thumb');
    if (thumb && !thumb.disabled) {
      const g = galleryFor(it, thumb.closest('.np-attach-row'));
      window.NPLightbox.open(g.list, g.index);
      return;
    }
    const del = e.target.closest('.li-attach-del');
    if (del) {
      const r = del.closest('.np-attach-row');
      if (r._url) URL.revokeObjectURL(r._url);
      r.remove();
    }
  });

  // keep the editor focused (and its selection live) when pressing toolbar buttons
  $('lineItems').addEventListener('mousedown', e => {
    if (e.target.closest('button[data-cmd]')) e.preventDefault();
  });
  $('lineItems').addEventListener('focusout', e => {
    if (e.target.matches && e.target.matches('.li-desc')) saveSel(e.target);
  });

  function onFieldChange(e) {
    const it = itemOf(e.target);
    if (!it) return;

    if (e.target.matches('.np-rte-block')) {
      const ed = it.el.querySelector('.li-desc');
      restoreSel(ed);
      document.execCommand('formatBlock', false, '<' + e.target.value + '>');
      ed.dispatchEvent(new Event('input', { bubbles: true }));
      return;
    }

    if (e.type === 'change' && e.target.matches('.li-attach-file')) {
      setThumb(e.target.closest('.np-attach-row'), e.target.files[0]);
    }

    if (e.target.matches('.li-attach-toggle')) {
      const box = it.el.querySelector('.np-attach');
      const rows = it.el.querySelector('.li-attach-rows');
      box.hidden = !e.target.checked;
      if (e.target.checked && !rows.children.length) rows.innerHTML = attachRow();
    }

    const wrap = e.target.closest('.np-field');
    if (wrap) wrap.classList.remove('invalid');

    updateStatus(it);
    renderSummary();
  }
  $('lineItems').addEventListener('input', onFieldChange);
  $('lineItems').addEventListener('change', onFieldChange);

  $('sumList').addEventListener('click', e => {
    const row = e.target.closest('.np-sum-row');
    if (!row) return;
    const it = items.find(x => x.uid === Number(row.dataset.uid));
    if (!it) return;
    setOpen(it, true);
    it.el.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  /* ---------- Project name ---------- */
  $('projectName').addEventListener('input', () => {
    $('titleWrap').classList.remove('invalid');
    renderSummary();
  });

  /* ---------- Order preferences (asked once for the whole project) ---------- */
  const prefs = $('prefs');
  const prefsRequired = () => Array.from(prefs.querySelectorAll('[data-req]')).filter(w => !w.closest('[hidden]'));

  prefs.addEventListener('change', e => {
    if (!e.target.matches('input[name="approval"]')) return;
    const isCustomer = e.target.value === 'Customer' && e.target.checked;
    $('custBox').hidden = !isCustomer;
    if (isCustomer) $('custEmail').focus();
    else $('custBox').querySelectorAll('.np-field').forEach(f => f.classList.remove('invalid'));
  });
  prefs.addEventListener('input', e => {
    const w = e.target.closest('.np-field');
    if (w) w.classList.remove('invalid');
  });

  /* ---------- Pay ---------- */
  function validate() {
    let problems = 0;
    let first = null;

    const name = $('projectName').value.trim();
    $('titleWrap').classList.toggle('invalid', !name);
    if (!name) { problems++; first = $('projectName'); }

    items.forEach(it => {
      let bad = 0;
      activeReqs(it).forEach(w => {
        const empty = !isFilled(w);
        w.classList.toggle('invalid', empty);
        if (empty) bad++;
      });
      if (bad) {
        problems += bad;
        setOpen(it, true);
        if (!first) first = it.el;
      }
      updateStatus(it);
    });
    renderSummary();

    prefsRequired().forEach(w => {
      const empty = !isFilled(w);
      w.classList.toggle('invalid', empty);
      if (empty) { problems++; if (!first) first = prefs; }
    });

    if (!items.length) {
      showToast('Add at least one line item.');
      $('emptyState').scrollIntoView({ behavior: 'smooth', block: 'center' });
      return false;
    }
    if (problems) {
      showToast(problems + ' required ' + (problems === 1 ? 'field is' : 'fields are') + ' missing.');
      if (first) first.scrollIntoView({ behavior: 'smooth', block: first === $('projectName') ? 'center' : 'start' });
      if (first === $('projectName')) first.focus({ preventScroll: true });
      return false;
    }
    return true;
  }

  function renderOrderPreview() {
    const projectName = $('projectName').value.trim();
    const approval = document.querySelector('input[name="approval"]:checked').value;
    $('previewProjectName').textContent = projectName;
    $('previewPreferences').textContent = 'AI tools: ' + ($('aiTools').checked ? 'allowed' : 'not allowed') +
      ' · Approval: ' + approval +
      (approval === 'Customer' ? ' · ' + $('custEmail').value.trim() + ' · ' + $('custPhone').value.trim() : '');
    $('previewItems').innerHTML = items.map((it, index) => {
      const details = read(it);
      const dimensions = details.width || details.height
        ? (details.width || '—') + ' × ' + (details.height || '—') + (details.unit ? ' ' + details.unit : '')
        : 'Not specified';
      const rows = [
        ['Output files', details.outputs.join(', ') || 'Not selected'],
        ['Dimensions', dimensions],
        ['Medium', details.medium || 'Not specified'],
        ['Style', details.style || 'Not specified'],
        ['Orientation', details.orientation || 'Not specified'],
        ['Due date', details.dueDate ? fmtDate(details.dueDate) : 'Not set'],
        ['Rush order', details.rush ? 'Yes — ' + money(rushCharge(it)) : 'No'],
        ['Description', details.descriptionText || 'None'],
        ['Attachments', details.attachments.map(file => file.description || file.file).filter(Boolean).join(', ') || 'None']
      ];
      return `<article class="np-preview-item">
        <h4>${index + 1}. ${esc(it.group)} · ${esc(it.label)}</h4>
        <dl>${rows.map(([label, value]) => `<div><dt>${esc(label)}</dt><dd>${esc(value)}</dd></div>`).join('')}</dl>
      </article>`;
    }).join('');
    $('previewTotal').textContent = money(totalPayable());
  }

  function pay() {
    if (!validate()) return;
    renderOrderPreview();
    $('orderPreviewDialog').showModal();
  }
  function confirmOrder() {
    if (!saveOrder('Awaiting payment')) return;
    document.querySelectorAll('.js-pay').forEach(b => { b.disabled = true; });
    $('orderPreviewDialog').close();
    showToast('Order saved as unpaid. Taking you to your orders.');
    setTimeout(() => { window.location.href = 'orders.html'; }, 1000);
  }
  function saveDraft() {
    if (!saveOrder('Draft')) return;
    showToast('Draft saved. Opening your orders.');
    setTimeout(() => { window.location.href = 'orders.html?status=Draft'; }, 1000);
  }
  document.querySelectorAll('.js-pay').forEach(b => b.addEventListener('click', pay));
  $('confirmOrder').addEventListener('click', confirmOrder);
  $('editOrder').addEventListener('click', () => $('orderPreviewDialog').close());
  $('saveDraft').addEventListener('click', saveDraft);
  $('saveDraftMobile').addEventListener('click', saveDraft);

  /* ---------- Mobile nav dropdown ---------- */
  const panel = $('mobilePanel'), scrim = $('scrim'), menuBtn = $('menuBtn');
  function toggleMenu(open) {
    panel.classList.toggle('open', open);
    scrim.classList.toggle('show', open);
    menuBtn.setAttribute('aria-expanded', open);
  }
  menuBtn.addEventListener('click', () => toggleMenu(!panel.classList.contains('open')));
  scrim.addEventListener('click', () => toggleMenu(false));
  document.querySelectorAll('[data-soon]').forEach(a =>
    a.addEventListener('click', e => { e.preventDefault(); showToast('This page is not built yet.'); toggleMenu(false); }));

  /* ---------- Init ---------- */
  renderTabs();
  renderTiles();
  refresh();
})();
