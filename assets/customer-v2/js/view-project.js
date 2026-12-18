(function () {
  'use strict';
  const $ = id => document.getElementById(id);
  const MAX_REVIEW_FILE_SIZE = 20 * 1024 * 1024;
  const MAX_REVIEW_FILES = 10;

  /* =====================================================================
     DATA — replace with your API response. Same shape as the New Project
     page's payload, plus orderNumber / status / createdAt for the header.
     ===================================================================== */
  // Demo images. In real data, set `url` to the uploaded file's address.
  const art = (bg, fg, label) => 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480">' +
    '<rect width="640" height="480" fill="' + bg + '"/><circle cx="320" cy="200" r="110" fill="' + fg + '"/>' +
    '<text x="320" y="400" font-family="Arial,sans-serif" font-size="40" font-weight="700" text-anchor="middle" fill="' + fg + '">' + label + '</text></svg>');
  const mockupArt = () => 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(
    '<svg xmlns="http://www.w3.org/2000/svg" width="960" height="720" viewBox="0 0 960 720">' +
    '<rect width="960" height="720" rx="32" fill="#e9f2e9"/>' +
    '<circle cx="790" cy="120" r="150" fill="#dcebdc"/><ellipse cx="484" cy="620" rx="212" ry="24" fill="#cbd9cc"/>' +
    '<path d="M356 148 426 112h116l70 36 95 92-80 78-45-44v236H378V274l-45 44-80-78z" fill="#fffdf8" stroke="#d6ded5" stroke-width="8" stroke-linejoin="round"/>' +
    '<path d="M426 112c8 44 28 67 58 67s50-23 58-67" fill="none" stroke="#d6ded5" stroke-width="8"/>' +
    '<path d="M446 318c22-28 52-30 72-4 20-26 50-24 72 4-4 40-30 70-72 92-42-22-68-52-72-92z" fill="#39755b"/>' +
    '<path d="M481 353h74" stroke="#e9f2e9" stroke-width="8" stroke-linecap="round"/>' +
    '<text x="480" y="565" text-anchor="middle" font-family="Arial,sans-serif" font-size="24" font-weight="700" fill="#526557">FRONT CHEST · MOCKUP 01</text></svg>');

  const PROJECT = {
    orderNumber: 'PRJ-1042',
    status: 'In progress',
    createdAt: '2026-10-09',
    projectName: 'Test',
    aiToolsAllowed: true,
    designApprovalBy: 'Customer',          // 'Myself' | 'Customer'
    customerEmail: 'jane@example.com',
    customerPhone: '+1 (555) 123-4567',
    lineItems: [
      {
        category: 'Shopify Category > Test Category 1',
        outputFiles: ['JPEG', 'PNG', 'PDF', 'EPS'],
        width: '12', height: '12', sizeUnit: 'inches',
        medium: 'Vinyl', style: '', orientation: '',
        dueDate: '2026-10-12',
        rushOrder: true, rushOrderCharges: 30,
        description: '<h2>Front chest print</h2><p>Two-color <b>vinyl</b> design for the <i>Summer drop</i> tee.</p><ul><li>Keep the logo centered</li><li>Match brand red</li></ul>',
        attachments: [
          { description: 'Brand logo', file: 'logo.png', url: art('#FDE7E4', '#E23B2E', 'LOGO') },
          { description: 'Colour reference', file: 'colors.pdf', url: '' },
          { description: 'Front mockup', file: 'mockup.svg', url: mockupArt() }
        ]
      },
      {
        category: 'Shopify Category > Test Category 2',
        outputFiles: ['PNG', 'SVG'],
        width: '', height: '', sizeUnit: '',
        medium: 'Digital', style: 'Flat', orientation: 'Landscape',
        dueDate: '2026-10-14',
        rushOrder: false, rushOrderCharges: 0,
        description: '<p>Flat illustration for the website banner.</p>',
        attachments: []
      }
    ],
    finalFiles: [
      { name: 'front-chest-artwork.svg', type: 'SVG artwork', size: '18 KB', url: art('#f5f7f2', '#39755b', 'FRONT ARTWORK') },
      { name: 'brand-color-reference.svg', type: 'Color reference', size: '12 KB', url: art('#eef4ec', '#66806f', 'COLOR GUIDE') }
    ]
  };
  const requestedOrder = new URLSearchParams(location.search).get('order');
  if (requestedOrder && /^[A-Za-z0-9-]{1,40}$/.test(requestedOrder)) PROJECT.orderNumber = requestedOrder;

  // Status chip colour: 'todo' (amber), 'ready' (teal); anything else is neutral grey.
  const STATUS_CLASS = { 'Awaiting payment': 'todo', 'In progress': 'ready', 'Completed': 'ready' };
  /* ===================================================================== */

  const CHEV = '<svg class="np-chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

  /* ---------- helpers ---------- */
  function esc(s) {
    return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }
  const money = n => '$' + Number(n || 0).toFixed(2);
  function fmtDate(iso) {
    if (!iso) return '';
    const [y, m, d] = iso.split('-').map(Number);
    return new Date(y, m - 1, d).toLocaleDateString('en-US');
  }
  function loadOrderNotes() {
    let saved;
    try {
      saved = localStorage.getItem(NOTES_STORAGE_KEY);
    } catch (error) {
      showToast('Could not load notes for this order. Browser storage is unavailable.');
      return [];
    }
    if (!saved) return [];
    try {
      const parsed = JSON.parse(saved);
      if (!Array.isArray(parsed)) throw new Error('Saved notes have an unexpected format.');
      return parsed.filter(note => note && (typeof note.text === 'string' || Array.isArray(note.attachments)) &&
        Number.isFinite(note.createdAt) && Number.isFinite(new Date(note.createdAt).getTime()));
    } catch (error) {
      showToast('Saved notes for this order could not be read.');
      return [];
    }
  }
  function renderOrderNotes() {
    $('orderNotes').innerHTML = orderNotes.length
      ? `<ol class="vp-order-timeline">${orderNotes.slice().sort((a, b) => a.createdAt - b.createdAt).map(note => {
        const created = new Date(note.createdAt);
        const attachmentEntries = Array.isArray(note.attachments)
          ? note.attachments
          : (Array.isArray(note.attachmentIds) ? note.attachmentIds.map(fileId => ({ fileId, text: '' })) : []);
        const attachmentsHtml = attachmentEntries.length
          ? `<div class="vp-order-note-attachments">${attachmentEntries.map(attachment => {
            const file = orderNoteFiles.find(item => item.id === attachment.fileId);
            if (!file) return `<div class="vp-order-note-attachment"><p class="vp-order-note-files-missing">An attachment could not be loaded.</p></div>`;
            const url = URL.createObjectURL(file.blob);
            noteAttachmentUrls.push(url);
            return `<div class="vp-order-note-attachment"><div><a href="${url}" download="${esc(file.name)}">${esc(file.name)}</a><span>${formatNoteFileSize(file.size)}</span></div>${attachment.text ? `<p>${esc(attachment.text)}</p>` : ''}</div>`;
          }).join('')}</div>`
          : '';
        const noteText = typeof note.text === 'string' && note.text ? `<p>${esc(note.text)}</p>` : '';
        return `<li class="vp-order-timeline-entry"><span class="vp-order-timeline-marker" aria-hidden="true"></span><article class="vp-order-note"><header class="vp-order-note-meta"><b>Order note</b><time datetime="${created.toISOString()}">${esc(created.toLocaleString())}</time></header>${noteText}${attachmentsHtml}</article></li>`;
      }).join('')}</ol>`
      : '<p class="vp-order-notes-empty">No notes have been added to this order.</p>';
  }
  async function loadOrderNoteFiles() {
    try {
      orderNoteFiles = await window.DesignerData.listFiles(PROJECT.orderNumber, 'note-attachment');
    } catch (error) {
      orderNoteFiles = [];
      showToast('Notes loaded, but attachments could not be loaded. ' + (error && error.message ? error.message : ''));
    }
    noteAttachmentUrls.forEach(url => URL.revokeObjectURL(url));
    noteAttachmentUrls = [];
    renderOrderNotes();
  }
  async function saveOrderNote(attachments) {
    let attachmentIds = [];
    try {
      attachmentIds = await window.DesignerData.saveFiles(
        PROJECT.orderNumber, 'note-attachment', attachments.map(attachment => attachment.file)
      );
    } catch (error) {
      showToast('Note attachments could not be saved. ' + (error && error.message ? error.message : 'Please try again.'));
      return false;
    }
    const noteAttachments = attachments.map((attachment, index) => ({
      fileId: attachmentIds[index],
      text: attachment.text.trim()
    }));
    const nextNotes = orderNotes.concat({ createdAt: Date.now(), attachments: noteAttachments });
    try {
      localStorage.setItem(NOTES_STORAGE_KEY, JSON.stringify(nextNotes));
    } catch (error) {
      const cleanupErrors = [];
      for (const id of attachmentIds) {
        try {
          await window.DesignerData.removeFile(id);
        } catch (cleanupError) {
          cleanupErrors.push(cleanupError);
        }
      }
      showToast(cleanupErrors.length
        ? 'Your note could not be saved and some attachment files could not be removed.'
        : 'Your note could not be saved. Check browser storage and try again.');
      return false;
    }
    orderNotes = nextNotes;
    window.dispatchEvent(new CustomEvent('np:order-notes', {
      detail: { orderNumber: PROJECT.orderNumber, count: orderNotes.length }
    }));
    await loadOrderNoteFiles();
    return true;
  }
  const num2 = v => { const n = parseFloat(v); return isNaN(n) ? '' : n.toFixed(2); };
  const val = v => (v ? esc(v) : '<span class="muted">Not set</span>');
  const safeUrl = u => (/^https?:\/\//i.test(u || '') ? u : '');
  const IMG_EXT = /\.(png|jpe?g|gif|webp|svg|bmp|avif)$/i;
  // image sources we are willing to show: web addresses or inline images
  const imgSrc = u => (/^(https?:\/\/|data:image\/(png|jpe?g|gif|webp|svg\+xml|avif);)/i.test(u || '') ? u : '');
  const isPreviewable = a => !!(a && imgSrc(a.url) && IMG_EXT.test(a.file || ''));
  let customerMockups = [];
  let customerMockupReviews = [];
  let orderNotes = [];
  let orderNoteFiles = [];
  let noteAttachmentUrls = [];
  let pendingNoteAttachments = [{ file: null, text: '' }];
  let orderNoteFilesReady = Promise.resolve();
  let finalFileRequest = { status: 'not-requested', updatedAt: '' };
  let finalFileRequestUnavailable = false;
  let finalFileRequestReadErrorShown = false;
  const NOTES_STORAGE_KEY = 'np.order-notes.' + PROJECT.orderNumber;
  const fallbackMockup = () => (PROJECT.lineItems || []).flatMap(it => it.attachments || [])
    .find(file => /mockup/i.test(file.description || '') && isPreviewable(file));
  const reviewForMockup = mockup => customerMockupReviews.find(review =>
    (mockup.id && review.mockupId === mockup.id) ||
    (!review.mockupId && review.mockupName === mockup.name)
  );

  async function saveCustomerMockupReview(mockup, decision, comment, files) {
    let attachmentIds = [];
    const review = {
      decision,
      mockupId: mockup && mockup.id ? mockup.id : '',
      mockupName: mockup.name || mockup.file || 'Design mockup',
      mockupPreview: mockup.id ? '' : imgSrc(mockup.url),
      comment,
      attachments: files.map(file => file.name),
      attachmentIds
    };
    try {
      if (files.length) {
        attachmentIds = await window.DesignerData.saveFiles(PROJECT.orderNumber, 'review-attachment', files);
        review.attachmentIds = attachmentIds;
      }
      const id = await window.DesignerData.saveReview(PROJECT.orderNumber, review);
      customerMockupReviews = [{
        ...review,
        id,
        order: PROJECT.orderNumber,
        createdAt: Date.now()
      }, ...customerMockupReviews.filter(savedReview =>
        savedReview.mockupId !== review.mockupId ||
        (!review.mockupId && savedReview.mockupName !== review.mockupName)
      )];
    } catch (error) {
      const cleanupErrors = [];
      for (const id of attachmentIds) {
        try {
          await window.DesignerData.removeFile(id);
        } catch (cleanupError) {
          cleanupErrors.push(cleanupError);
        }
      }
      showToast('Your review could not be saved. ' +
        (error && error.message ? error.message : 'Please try again.') +
        (cleanupErrors.length ? ' Some uploaded files could not be removed.' : ''));
      return false;
    }
    try {
      customerMockupReviews = await window.DesignerData.listReviews(PROJECT.orderNumber);
    } catch (error) {
      showToast('Your review was saved, but its status could not be refreshed. Reload the page to confirm it.');
    }
    return true;
  }

  // Keep only simple formatting from the saved description.
  const ALLOWED = new Set(['P', 'BR', 'B', 'STRONG', 'I', 'EM', 'U', 'UL', 'OL', 'LI', 'H2', 'H3', 'BLOCKQUOTE', 'A', 'TABLE', 'THEAD', 'TBODY', 'TR', 'TD', 'TH', 'DIV', 'SPAN']);
  const DROP = new Set(['SCRIPT', 'STYLE', 'IFRAME', 'OBJECT', 'EMBED', 'LINK', 'META', 'FORM', 'INPUT', 'BUTTON', 'TEXTAREA', 'SELECT', 'SVG', 'MATH']);
  function sanitize(html) {
    const tpl = document.createElement('template');
    tpl.innerHTML = html || '';
    (function clean(node) {
      Array.from(node.childNodes).forEach(ch => {
        if (ch.nodeType === 3) return;
        if (ch.nodeType !== 1) { ch.remove(); return; }
        const tag = ch.tagName;
        if (DROP.has(tag)) { ch.remove(); return; }
        clean(ch);
        if (!ALLOWED.has(tag)) { ch.replaceWith(...Array.from(ch.childNodes)); return; }
        Array.from(ch.attributes).forEach(a => { if (!(tag === 'A' && a.name === 'href')) ch.removeAttribute(a.name); });
        if (tag === 'A') {
          const href = ch.getAttribute('href') || '';
          if (/^(https?:\/\/|mailto:)/i.test(href)) {
            ch.setAttribute('target', '_blank');
            ch.setAttribute('rel', 'noopener noreferrer');
          } else {
            ch.removeAttribute('href');
          }
        }
      });
    })(tpl.content);
    return tpl.innerHTML;
  }

  function splitCategory(c) {
    const parts = String(c || '').split(' > ');
    return { group: parts.length > 1 ? parts[0] : '', label: parts[parts.length - 1] || 'Line item' };
  }

  const row = (label, html, wide) => `<div${wide ? ' class="wide"' : ''}><dt>${esc(label)}</dt><dd>${html}</dd></div>`;

  function thumbHtml(a, cardIndex, k) {
    if (isPreviewable(a)) {
      return `<button type="button" class="np-thumb vp-thumb" data-card="${cardIndex}" data-att="${k}" aria-label="Preview ${esc(a.file)}"><img src="${esc(imgSrc(a.url))}" alt="" loading="lazy"></button>`;
    }
    const ext = ((a.file || '').split('.').pop() || 'file').slice(0, 4).toUpperCase();
    return `<span class="np-thumb" aria-hidden="true">${esc(a.file ? ext : '')}</span>`;
  }

  function attachHtml(list, cardIndex) {
    if (!list || !list.length) return '<span class="muted">No attachments</span>';
    return `<div class="vp-attach">
      <div class="vp-attach-head"><span></span><span>Image description</span><span>Attachment</span></div>
      ${list.map((a, k) => {
        const url = safeUrl(a.url);
        const file = a.file ? (url ? `<a href="${esc(url)}" target="_blank" rel="noopener noreferrer">${esc(a.file)}</a>` : esc(a.file)) : '<span class="muted">No file</span>';
        return `<div class="vp-attach-row">${thumbHtml(a, cardIndex, k)}<span>${a.description ? esc(a.description) : '<span class="muted">No description</span>'}</span><span>${file}</span></div>`;
      }).join('')}
    </div>`;
  }

  /* ---------- Render ---------- */
  function liHtml(it, i) {
    const n = i + 1;
    const { group, label } = splitCategory(it.category);
    const hasDims = !!(it.sizeUnit || it.width || it.height);
    const desc = sanitize(it.description);
    const hasDesc = !!desc.replace(/<[^>]*>/g, '').trim();
    const charge = it.rushOrder ? (it.rushOrderCharges || 0) : 0;

    const rows = [];
    rows.push(row('Desired output files',
      (it.outputFiles && it.outputFiles.length)
        ? `<div class="vp-pills">${it.outputFiles.map(o => `<span class="vp-pill">${esc(o)}</span>`).join('')}</div>`
        : val(''), true));
    if (hasDims) {
      rows.push(row('Width', val(num2(it.width))));
      rows.push(row('Height', val(num2(it.height))));
      rows.push(row('Size unit', val(it.sizeUnit)));
    }
    if (it.medium) rows.push(row('Medium', val(it.medium)));
    if (it.style) rows.push(row('Style', val(it.style)));
    if (it.orientation) rows.push(row('Orientation', val(it.orientation)));
    rows.push(row('Due date', val(fmtDate(it.dueDate))));
    rows.push(row('Rush order', it.rushOrder ? 'Yes' : 'No'));
    rows.push(row('Order description', hasDesc ? desc : '<span class="muted">Not set</span>', true).replace('<dd>', '<dd class="vp-rich">'));
    rows.push(row('Attachments', attachHtml(it.attachments, i), true));

    return `
      <article class="np-li open" id="li-${n}">
        <div class="np-li-head">
          <button type="button" class="np-li-toggle" aria-expanded="true" aria-controls="lib-${n}">
            ${CHEV}
            <span class="np-li-titles">
              <span class="np-li-title">${esc(label)}</span>
              <span class="np-li-sub">${esc(group)}</span>
            </span>
          </button>
          <span class="np-li-chips">
            ${it.rushOrder ? `<span class="np-chip vp-chip">Rush +${money(charge)}</span>` : ''}
            ${it.dueDate ? `<span class="np-chip vp-chip">Due ${fmtDate(it.dueDate)}</span>` : ''}
          </span>
        </div>
        <div class="np-li-bodywrap">
          <div class="np-li-body" id="lib-${n}">
            <div class="np-li-inner">
              <dl class="vp-grid">${rows.join('')}</dl>
              <div class="np-li-total">
                <span>Line item total</span>
                <span>Rush order charges <b>${money(charge)}</b></span>
              </div>
            </div>
          </div>
        </div>
      </article>`;
  }

  function render() {
    const p = PROJECT;
    const items = p.lineItems || [];
    const name = p.projectName || 'Untitled project';

    document.title = name + ' | Project';
    $('vpTitle').textContent = name;

    const statusCls = STATUS_CLASS[p.status] || 'vp-chip';
    $('vpMeta').innerHTML = [
      p.status ? `<span class="np-chip ${statusCls}">${esc(p.status)}</span>` : '',
      p.orderNumber ? `<span><span class="k">Order</span> ${esc(p.orderNumber)}</span>` : '',
      p.createdAt ? `<span><span class="k">Created</span> ${fmtDate(p.createdAt)}</span>` : ''
    ].join('');

    renderMockup();
    renderFinalFiles();
    renderFinalFileRequest();

    $('liLede').textContent = items.length + (items.length === 1 ? ' line item' : ' line items') + ' on this project.';
    $('lineItems').innerHTML = items.map(liHtml).join('');
    $('emptyState').hidden = items.length > 0;
    $('toggleAll').hidden = items.length === 0;

    // Order preferences (asked once for the whole project)
    const rows = [
      row('Is it OK to use AI tools?', p.aiToolsAllowed ? 'Yes' : 'No'),
      row('Does this order require design approval?', val(p.designApprovalBy))
    ];
    if (p.designApprovalBy === 'Customer') {
      rows.push(row('Customer email', p.customerEmail ? `<a href="mailto:${esc(p.customerEmail)}">${esc(p.customerEmail)}</a>` : val('')));
      rows.push(row('Customer phone number', p.customerPhone ? `<a href="tel:${esc(String(p.customerPhone).replace(/[^\d+]/g, ''))}">${esc(p.customerPhone)}</a>` : val('')));
    }
    $('prefs').innerHTML = `<dl class="vp-grid">${rows.join('')}</dl>`;

    // Summary rail
    const rush = items.reduce((s, it) => s + (it.rushOrder ? (it.rushOrderCharges || 0) : 0), 0);
    const dates = items.map(it => it.dueDate).filter(Boolean).sort();
    $('sumName').textContent = name;
    $('sumList').innerHTML = items.map((it, i) => `
      <button type="button" class="np-sum-row" data-index="${i + 1}">
        <span class="np-dot ready"></span>
        <span>${esc(splitCategory(it.category).label)}</span>
      </button>`).join('');
    $('sumCount').textContent = items.length;
    $('sumDue').textContent = dates.length ? fmtDate(dates[0]) : 'Not set';
    $('sumRush').textContent = money(rush);
    $('sumTotal').textContent = money(p.totalPayable != null ? p.totalPayable : rush);
  }

  function renderMockup() {
    if (!customerMockups.length) {
      $('mockupCard').innerHTML = '<p class="vp-no-files">A mockup preview will appear here when it is ready.</p>';
      return;
    }
    $('mockupCard').innerHTML = customerMockups.map((mockup, index) => {
      const review = reviewForMockup(mockup);
      const approved = review && review.decision === 'approved';
      const status = review
        ? approved ? 'Approved' : 'Changes requested'
        : 'Awaiting approval';
      const statusClass = review ? approved ? 'approved' : 'changes' : 'pending';
      const url = mockup.url;
      const name = mockup.name || 'Design mockup';
      const comment = mockup.comment
        ? `<div class="vp-designer-comment"><b>Designer note</b><p>${esc(mockup.comment)}</p></div>`
        : '';
      const reviewerComment = review && review.comment
        ? `<p class="vp-customer-comment"><b>Your feedback:</b> ${esc(review.comment)}</p>`
        : '';
      const reviewerAttachments = review && Array.isArray(review.attachments) && review.attachments.length
        ? `<p class="vp-customer-attachments"><b>Attachments:</b> ${review.attachments.map(esc).join(', ')}</p>`
        : '';
      const reviewerFeedback = reviewerComment + reviewerAttachments;
      const actions = review
        ? reviewerFeedback
        : `<div class="vp-mockup-actions">
            <button type="button" class="np-btn np-btn-primary np-sm" data-approve-mockup="${index}">Approve mockup</button>
            <button type="button" class="np-btn np-btn-ghost np-sm" data-toggle-changes="${index}">Request changes</button>
          </div>
          <form class="vp-mockup-feedback" data-mockup-feedback="${index}" hidden>
            <label for="mockupFeedback${index}">What would you like changed?</label>
            <textarea id="mockupFeedback${index}" name="comment" rows="3" maxlength="1000" placeholder="Share a few details to help the designer update this mockup."></textarea>
            <label for="mockupFeedbackFiles${index}">Reference attachments <span>(optional)</span></label>
            <input id="mockupFeedbackFiles${index}" name="attachments" type="file" accept="image/*,.pdf,.svg,.ai,.eps,.psd" multiple>
            <small class="vp-feedback-upload-hint">Attach up to 10 files, 20 MB each.</small>
            <div class="vp-revision-actions">
              <button type="button" class="np-btn np-btn-ghost np-sm" data-cancel-changes="${index}">Cancel</button>
              <button type="submit" class="np-btn np-btn-primary np-sm">Send feedback</button>
            </div>
          </form>`;
      return `<article class="vp-mockup-item" data-mockup-id="${esc(mockup.id || '')}">
        <button type="button" class="vp-mockup-preview vp-thumb" data-mockup-preview="${index}" aria-label="Preview ${esc(name)}">
          <img src="${esc(url)}" alt="Preview of ${esc(name)}">
          <span class="vp-preview-hint">Click to enlarge</span>
        </button>
        <div class="vp-mockup-info">
          <div class="vp-mockup-card-title"><div><span class="vp-file-kicker">MOCKUP ${index + 1}</span><h3>${esc(name)}</h3></div><span class="vp-mockup-decision ${statusClass}">${status}</span></div>
          <p>Review this design and approve it or request a revision.</p>
          ${comment}
          ${actions}
        </div>
      </article>`;
    }).join('');

    const approvedCount = customerMockups.filter(mockup => {
      const review = reviewForMockup(mockup);
      return review && review.decision === 'approved';
    }).length;
    const reviewedCount = customerMockups.filter(mockup => reviewForMockup(mockup)).length;
    const allApproved = approvedCount === customerMockups.length;
    $('approvalState').textContent = allApproved
      ? 'All mockups approved'
      : reviewedCount
        ? reviewedCount + ' of ' + customerMockups.length + ' reviewed'
        : 'Awaiting your review';
    $('approvalState').classList.toggle('is-approved', allApproved);
  }

  async function loadSavedMockupReview() {
    try {
      const files = await window.DesignerData.listFiles(PROJECT.orderNumber, 'mockup');
      customerMockups = files.map(file => ({
        id: file.id,
        name: file.name,
        comment: file.comment || '',
        url: URL.createObjectURL(file.blob)
      })).filter(file => /\.(png|jpe?g|gif|webp|svg|bmp|avif)$/i.test(file.name));
      if (!customerMockups.length) {
        const mockup = fallbackMockup();
        if (mockup) customerMockups = [{ id: '', name: mockup.file, comment: '', url: imgSrc(mockup.url) }];
      }
      customerMockupReviews = await window.DesignerData.listReviews(PROJECT.orderNumber);
      renderMockup();
    } catch (error) {
      showToast('Mockup review status could not be loaded. ' + (error && error.message ? error.message : ''));
    }
  }

  function renderFinalFiles() {
    const files = PROJECT.finalFiles || [];
    $('finalFiles').innerHTML = files.length ? files.map(file => `
      <div class="vp-final-file">
        <span class="vp-file-icon" aria-hidden="true">SVG</span>
        <span class="vp-file-info"><b>${esc(file.name)}</b><small>${esc(file.type)} <span aria-hidden="true">·</span> ${esc(file.size)}</small></span>
        <a class="np-btn np-btn-ghost np-sm" href="${esc(file.url)}" download="${esc(file.name)}" aria-label="Download ${esc(file.name)}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4"/><path d="M5 17v3h14v-3"/></svg>
          Download
        </a>
      </div>`).join('') : '<p class="vp-no-files">Final files will appear here once your project is complete.</p>';
  }
  function renderFinalFileRequest() {
    const status = $('finalFileRequestStatus');
    const button = $('requestFinalFile');
    if (finalFileRequestUnavailable) {
      status.textContent = 'The final-file request status is unavailable.';
      button.textContent = 'Request final file';
      button.disabled = true;
      return;
    }
    if (finalFileRequest.status === 'requested') {
      status.textContent = 'Requested ' + new Date(finalFileRequest.updatedAt).toLocaleString() + '. Awaiting delivery.';
      button.textContent = 'Request sent';
      button.disabled = true;
    } else if (finalFileRequest.status === 'received') {
      status.textContent = 'Final file received ' + new Date(finalFileRequest.updatedAt).toLocaleString() + '.';
      button.textContent = 'Request another final file';
      button.disabled = false;
    } else {
      status.textContent = 'No final-file request has been sent for this order.';
      button.textContent = 'Request final file';
      button.disabled = false;
    }
  }
  function loadFinalFileRequest() {
    try {
      finalFileRequest = window.FinalFileRequests.get(PROJECT.orderNumber);
      finalFileRequestUnavailable = false;
    } catch (error) {
      finalFileRequestUnavailable = true;
      if (!finalFileRequestReadErrorShown) {
        showToast('Final-file request status could not be read.');
        finalFileRequestReadErrorShown = true;
      }
    }
    renderFinalFileRequest();
  }

  /* ---------- Interactions ---------- */
  function setOpen(card, open) {
    card.classList.toggle('open', open);
    card.querySelector('.np-li-toggle').setAttribute('aria-expanded', open);
  }
  function syncToggleAll() {
    const cards = Array.from(document.querySelectorAll('.np-li'));
    $('toggleAll').textContent = cards.length && cards.every(c => c.classList.contains('open')) ? 'Collapse all' : 'Expand all';
  }

  function formatNoteFileSize(bytes) {
    return bytes < 1024 * 1024
      ? Math.max(1, Math.round(bytes / 1024)) + ' KB'
      : (bytes / (1024 * 1024)).toFixed(1) + ' MB';
  }
  function renderPendingNoteAttachments() {
    $('pendingNoteAttachments').innerHTML = pendingNoteAttachments.map((attachment, index) => `
      <fieldset class="vp-note-attachment">
        <legend>Attachment ${index + 1}</legend>
        <label for="noteAttachmentFile${index}">File</label>
        <input id="noteAttachmentFile${index}" type="file" data-note-file="${index}">
        ${attachment.file ? `<small class="vp-note-selected-file">${esc(attachment.file.name)} · ${formatNoteFileSize(attachment.file.size)}</small>` : ''}
        <label for="noteAttachmentText${index}">Note for this attachment</label>
        <textarea id="noteAttachmentText${index}" rows="2" maxlength="1000" data-note-text="${index}" placeholder="Add context for this attachment...">${esc(attachment.text)}</textarea>
        ${pendingNoteAttachments.length > 1 ? `<button type="button" class="vp-remove-note-file" data-remove-note-attachment="${index}">Remove attachment</button>` : ''}
      </fieldset>`).join('');
    $('addNoteAttachment').disabled = pendingNoteAttachments.length >= 10;
  }

  $('pendingNoteAttachments').addEventListener('change', event => {
    const input = event.target.closest('[data-note-file]');
    if (!input) return;
    const file = input.files && input.files[0];
    if (!file) return;
    if (file.size > 20 * 1024 * 1024) {
      input.value = '';
      showToast(file.name + ' is larger than the 20 MB per-file limit.');
      return;
    }
    pendingNoteAttachments[Number(input.dataset.noteFile)].file = file;
    renderPendingNoteAttachments();
  });
  $('pendingNoteAttachments').addEventListener('input', event => {
    const textarea = event.target.closest('[data-note-text]');
    if (textarea) pendingNoteAttachments[Number(textarea.dataset.noteText)].text = textarea.value;
  });
  $('pendingNoteAttachments').addEventListener('click', event => {
    const button = event.target.closest('[data-remove-note-attachment]');
    if (!button) return;
    pendingNoteAttachments.splice(Number(button.dataset.removeNoteAttachment), 1);
    if (!pendingNoteAttachments.length) pendingNoteAttachments.push({ file: null, text: '' });
    renderPendingNoteAttachments();
  });
  $('addNoteAttachment').addEventListener('click', () => {
    if (pendingNoteAttachments.length >= 10) return;
    pendingNoteAttachments.push({ file: null, text: '' });
    renderPendingNoteAttachments();
    $('pendingNoteAttachments').lastElementChild.querySelector('input[type="file"]').focus();
  });

  $('orderNoteForm').addEventListener('submit', async e => {
    e.preventDefault();
    const missingFile = pendingNoteAttachments.findIndex(attachment => !attachment.file && attachment.text.trim());
    if (missingFile !== -1) {
      $('pendingNoteAttachments').querySelector('[data-note-file="' + missingFile + '"]').focus();
      showToast('Choose a file for each attachment note, or remove the empty attachment.');
      return;
    }
    const attachments = pendingNoteAttachments.filter(attachment => attachment.file)
      .map(attachment => ({ file: attachment.file, text: attachment.text }));
    if (!attachments.length) {
      $('pendingNoteAttachments').querySelector('input[type="file"]').focus();
      showToast('Add at least one attachment to your note.');
      return;
    }
    const form = $('orderNoteForm');
    const controls = Array.from(form.elements);
    controls.forEach(control => { control.disabled = true; });
    await orderNoteFilesReady;
    const saved = await saveOrderNote(attachments);
    controls.forEach(control => { control.disabled = false; });
    if (!saved) return;
    const attachmentCount = attachments.length;
    pendingNoteAttachments = [{ file: null, text: '' }];
    renderPendingNoteAttachments();
    showToast(attachmentCount + (attachmentCount === 1 ? ' attachment note added to order ' : ' attachment notes added to order ') + PROJECT.orderNumber + '.');
  });

  $('lineItems').addEventListener('click', e => {
    const th = e.target.closest('.vp-thumb');
    if (th) {
      const shown = (PROJECT.lineItems[Number(th.dataset.card)].attachments || [])
        .map((a, k) => ({ a, k })).filter(x => isPreviewable(x.a));
      window.NPLightbox.open(
        shown.map(x => ({ src: imgSrc(x.a.url), name: x.a.file, desc: x.a.description })),
        Math.max(0, shown.findIndex(x => x.k === Number(th.dataset.att)))
      );
      return;
    }
    const t = e.target.closest('.np-li-toggle');
    if (!t) return;
    const card = t.closest('.np-li');
    setOpen(card, !card.classList.contains('open'));
    syncToggleAll();
  });

  $('mockupCard').addEventListener('click', async e => {
    const preview = e.target.closest('[data-mockup-preview]');
    if (preview) {
      const mockup = customerMockups[Number(preview.dataset.mockupPreview)];
      if (mockup) window.NPLightbox.open([{ src: mockup.url, name: mockup.name, desc: mockup.comment }], 0);
      return;
    }
    const approve = e.target.closest('[data-approve-mockup]');
    if (approve) {
      const mockup = customerMockups[Number(approve.dataset.approveMockup)];
      approve.disabled = true;
      const saved = await saveCustomerMockupReview(mockup, 'approved', 'Mockup approved. No changes requested.');
      if (!saved) { approve.disabled = false; return; }
      renderMockup();
      showToast('Mockup approved.');
      return;
    }
    const toggle = e.target.closest('[data-toggle-changes]');
    if (toggle) {
      const form = $('mockupCard').querySelector('[data-mockup-feedback="' + toggle.dataset.toggleChanges + '"]');
      form.hidden = false;
      form.querySelector('textarea').focus();
      return;
    }
    const cancel = e.target.closest('[data-cancel-changes]');
    if (cancel) {
      const form = $('mockupCard').querySelector('[data-mockup-feedback="' + cancel.dataset.cancelChanges + '"]');
      form.reset();
      form.hidden = true;
    }
  });
  $('mockupCard').addEventListener('submit', async e => {
    const form = e.target.closest('[data-mockup-feedback]');
    if (!form) return;
    e.preventDefault();
    const comment = form.elements.comment.value.trim();
    if (!comment) {
      form.elements.comment.focus();
      showToast('Add a comment about the changes you need.');
      return;
    }
    const files = Array.from(form.elements.attachments.files || []);
    if (files.length > MAX_REVIEW_FILES) {
      form.elements.attachments.focus();
      showToast('Attach no more than ' + MAX_REVIEW_FILES + ' files to one change request.');
      return;
    }
    const oversizedFile = files.find(file => file.size > MAX_REVIEW_FILE_SIZE);
    if (oversizedFile) {
      form.elements.attachments.focus();
      showToast(oversizedFile.name + ' is larger than the 20 MB per-file limit.');
      return;
    }
    const submit = form.querySelector('[type="submit"]');
    submit.disabled = true;
    const mockup = customerMockups[Number(form.dataset.mockupFeedback)];
    const saved = await saveCustomerMockupReview(mockup, 'changes_requested', comment, files);
    submit.disabled = false;
    if (!saved) return;
    renderMockup();
    showToast('Your feedback has been sent for this mockup.');
  });

  $('openReview').addEventListener('click', () => {
    $('reviewForm').hidden = false;
    $('reviewThanks').hidden = true;
    $('processRating5').focus();
    $('reviewForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
  });

  $('cancelReview').addEventListener('click', () => {
    $('reviewForm').hidden = true;
    $('reviewForm').reset();
  });

  $('reviewForm').addEventListener('submit', e => {
    e.preventDefault();
    const processRating = $('reviewForm').querySelector('input[name="processRating"]:checked');
    const designerRating = $('reviewForm').querySelector('input[name="designerRating"]:checked');
    const recommendRating = $('reviewForm').querySelector('input[name="recommendRating"]:checked');
    const comment = $('reviewComment').value.trim();
    if (!processRating || !designerRating || !recommendRating) {
      const firstMissing = !processRating ? 'processRating5' : !designerRating ? 'designerRating5' : 'recommend0';
      $(firstMissing).focus();
      showToast('Please answer all three rating questions.');
      return;
    }
    $('reviewForm').hidden = true;
    $('reviewThanks').innerHTML = `<b>Thanks for sharing your feedback!</b><span>Process: ${processRating.value}/5 · Designer: ${designerRating.value}/5 · Recommend Printadors: ${recommendRating.value}/10</span>${comment ? `<span>${esc(comment)}</span>` : ''}`;
    $('reviewThanks').hidden = false;
    $('reviewForm').reset();
    showToast('Your review has been recorded.');
  });

  $('toggleAll').addEventListener('click', () => {
    const cards = Array.from(document.querySelectorAll('.np-li'));
    const open = !cards.every(c => c.classList.contains('open'));
    cards.forEach(c => setOpen(c, open));
    syncToggleAll();
  });

  $('sumList').addEventListener('click', e => {
    const r = e.target.closest('.np-sum-row');
    if (!r) return;
    const card = $('li-' + r.dataset.index);
    setOpen(card, true);
    syncToggleAll();
    card.scrollIntoView({ behavior: 'smooth', block: 'start' });
  });

  $('printBtn').addEventListener('click', () => window.print());
  $('requestFinalFile').addEventListener('click', () => {
    try {
      window.FinalFileRequests.update([PROJECT.orderNumber], 'requested');
      showToast('Final file requested for this order.');
    } catch (error) {
      showToast('Final-file request could not be saved.');
    }
  });
  $('shareProject').addEventListener('click', async () => {
    const shareData = { title: PROJECT.projectName + ' | Printadors', text: 'Take a look at my Printadors project.', url: location.href };
    try {
      if (navigator.share) {
        await navigator.share(shareData);
        return;
      }
      if (navigator.clipboard && navigator.clipboard.writeText) {
        await navigator.clipboard.writeText(shareData.url);
        showToast('Project link copied to clipboard.');
        return;
      }
    } catch (error) {
      if (error && error.name === 'AbortError') return;
    }
    $('shareFallback').hidden = false;
    $('shareUrl').value = shareData.url;
    $('shareUrl').focus();
    $('shareUrl').select();
    showToast('Project link selected. Copy it to share.');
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
    if (!event.key || event.key === window.FinalFileRequests.key) loadFinalFileRequest();
  });
  window.addEventListener('np:final-file-requests', event => {
    if (!event.detail || event.detail.orderNumbers.includes(PROJECT.orderNumber)) loadFinalFileRequest();
  });

  loadFinalFileRequest();
  render();
  orderNotes = loadOrderNotes();
  orderNoteFilesReady = loadOrderNoteFiles();
  window.addEventListener('pagehide', () => noteAttachmentUrls.forEach(url => URL.revokeObjectURL(url)));
  renderPendingNoteAttachments();
  syncToggleAll();
  loadSavedMockupReview();
})();
