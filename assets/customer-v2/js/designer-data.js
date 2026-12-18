(function () {
  'use strict';

  const projects = [
    {
      order: 'PRJ-1042', name: 'Summer apparel drop', client: 'Olivia Chen', category: 'Apparel design · Brand kit',
      status: 'In progress', due: '2026-10-27', progress: 68, icon: '✎', action: 'Open project brief',
      aiToolsAllowed: true, designApprovalBy: 'Customer',
      lineItems: [{
        category: 'Custom Illustrations > Apparel Designs',
        outputFiles: ['PNG', 'SVG', 'PDF'], width: '12', height: '12', sizeUnit: 'inches',
        medium: 'Fabric', style: 'Flat', orientation: 'Square',
        dueDate: '2026-10-27', rushOrder: true,
        description: '<p>Create a small collection of summer apparel graphics that feels bright, relaxed, and consistent with the supplied brand references.</p><ul><li>Keep the logo centered.</li><li>Match the supplied brand red.</li></ul>',
        attachments: [{ description: 'Brand logo and color reference', file: 'summer-brand-guide.pdf' }]
      }, {
        category: 'Business Essentials > Brand Kit',
        outputFiles: ['PDF', 'SVG'], width: '', height: '', sizeUnit: '',
        medium: 'Digital', style: 'Minimalist', orientation: '',
        dueDate: '2026-10-29', rushOrder: false,
        description: '<p>Prepare a compact color and usage guide to accompany the apparel artwork.</p>',
        attachments: []
      }]
    },
    {
      order: 'PRJ-1039', name: 'Cafe menu redesign', client: 'Juniper & Co.', category: 'Print design · Menu',
      status: 'New brief', due: '2026-10-29', progress: 0, icon: '▤', action: 'Review project brief',
      aiToolsAllowed: false, designApprovalBy: 'Myself',
      lineItems: [{
        category: 'Business Essentials > Menu',
        outputFiles: ['PDF', 'PNG'], width: '11', height: '17', sizeUnit: 'inches',
        medium: 'Paper', style: 'Minimalist', orientation: 'Portrait',
        dueDate: '2026-10-29', rushOrder: false,
        description: '<p>Refresh the cafe menu so seasonal drinks and breakfast items are easier to scan, while keeping the warm, neighborhood feel of the existing identity.</p><p>Use the supplied logo and current menu copy.</p>',
        attachments: [{ description: 'Current menu copy', file: 'juniper-current-menu.pdf' }, { description: 'Cafe logo', file: 'juniper-logo.png' }]
      }]
    },
    {
      order: 'PRJ-1037', name: 'Wedding invitation suite', client: 'Mia Reynolds', category: 'Invitation · Stationery',
      status: 'Needs review', due: '2026-10-25', progress: 90, icon: '✦', action: 'Open project brief',
      aiToolsAllowed: false, designApprovalBy: 'Customer',
      lineItems: [{
        category: 'Wedding & Invites > Invitation',
        outputFiles: ['PDF', 'PNG'], width: '5', height: '7', sizeUnit: 'inches',
        medium: 'Paper', style: 'Minimalist', orientation: 'Portrait',
        dueDate: '2026-10-25', rushOrder: false,
        description: '<p>Prepare an elegant invitation suite for a garden wedding. The latest concept is ready for client feedback before preparing final print files.</p><p>Please keep the palette sage and warm ivory.</p>',
        attachments: [{ description: 'Wedding moodboard', file: 'garden-wedding-moodboard.jpg' }]
      }, {
        category: 'Wedding & Invites > RSVP Card',
        outputFiles: ['PDF'], width: '3.5', height: '5', sizeUnit: 'inches',
        medium: 'Paper', style: 'Minimalist', orientation: 'Portrait',
        dueDate: '2026-10-25', rushOrder: false,
        description: '<p>Create a matching RSVP card using the approved invitation concept.</p>',
        attachments: []
      }]
    },
    {
      order: 'PRJ-1034', name: 'Restaurant signage', client: 'North & Pine', category: 'Signage · Illustration',
      status: 'In progress', due: '2026-10-31', progress: 42, icon: '◈', action: 'Open project brief',
      aiToolsAllowed: true, designApprovalBy: 'Myself',
      lineItems: [{
        category: 'Business Essentials > Signage',
        outputFiles: ['SVG', 'PDF', 'EPS'], width: '24', height: '36', sizeUnit: 'inches',
        medium: 'Vinyl', style: 'Flat', orientation: 'Portrait',
        dueDate: '2026-10-31', rushOrder: true,
        description: '<p>Design a welcoming entrance sign and a matching window graphic for a new neighborhood restaurant.</p><p>Artwork should remain legible from the street.</p>',
        attachments: [{ description: 'Exterior photo and logo', file: 'north-pine-storefront.jpg' }]
      }]
    },
    {
      order: 'PRJ-1028', name: 'Brand refresh', client: 'Form & Field', category: 'Logo · Brand kit',
      status: 'Completed', due: '2026-10-18', progress: 100, icon: '✓', action: 'View completed project',
      aiToolsAllowed: false, designApprovalBy: 'Customer',
      lineItems: [{
        category: 'Custom Illustrations > Logo',
        outputFiles: ['SVG', 'PNG', 'PDF'], width: '', height: '', sizeUnit: '',
        medium: 'Digital', style: 'Minimalist', orientation: '',
        dueDate: '2026-10-18', rushOrder: false,
        description: '<p>Update the visual identity with a flexible logo suite and a concise guide for day-to-day use.</p><p>Approved and delivered.</p>',
        attachments: [{ description: 'Existing identity reference', file: 'form-field-brand-reference.pdf' }]
      }]
    }
  ];

  const DB_NAME = 'printadors-designer-files';
  const STORE_NAME = 'assets';
  const REVIEWS_DB_NAME = 'printadors-mockup-reviews';
  const REVIEWS_STORE_NAME = 'reviews';
  const SAMPLE_REVIEW_ORDER = 'PRJ-1042';
  const samplePreview = version => {
    const accent = version === 1 ? '#39755b' : '#b04b3c';
    const mark = version === 1 ? '#e8b44e' : '#39755b';
    const svg = `<svg xmlns="http://www.w3.org/2000/svg" width="720" height="480" viewBox="0 0 720 480"><rect width="720" height="480" rx="24" fill="#edf3ec"/><circle cx="610" cy="92" r="78" fill="#dce9db"/><ellipse cx="360" cy="408" rx="150" ry="18" fill="#ccd8cc"/><path d="M270 115l55-27h70l55 27 69 68-57 57-37-36v150H295V204l-37 36-57-57z" fill="#fffdf8" stroke="#d4ddd3" stroke-width="7" stroke-linejoin="round"/><path d="M325 88c7 35 22 53 35 53s28-18 35-53" fill="none" stroke="#d4ddd3" stroke-width="7"/><path d="M322 222c12-18 31-20 43-3 12-17 31-15 43 3-3 25-20 43-43 57-23-14-40-32-43-57z" fill="${accent}"/><circle cx="365" cy="239" r="8" fill="${mark}"/><text x="360" y="370" text-anchor="middle" font-family="Arial,sans-serif" font-size="22" font-weight="700" fill="#526557">SUMMER TEE · MOCKUP 0${version}</text></svg>`;
    return 'data:image/svg+xml;charset=utf-8,' + encodeURIComponent(svg);
  };
  let databasePromise;
  let reviewsDatabasePromise;

  function openDatabase() {
    if (!('indexedDB' in window)) return Promise.reject(new Error('This browser does not support local file storage.'));
    if (databasePromise) return databasePromise;
    databasePromise = new Promise((resolve, reject) => {
      const request = indexedDB.open(DB_NAME, 1);
      request.onupgradeneeded = () => {
        const db = request.result;
        if (!db.objectStoreNames.contains(STORE_NAME)) db.createObjectStore(STORE_NAME, { keyPath: 'id' });
      };
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error || new Error('Could not open local file storage.'));
      request.onblocked = () => reject(new Error('Local file storage is blocked by another open Printadors tab. Close the other tab and try again.'));
    });
    return databasePromise;
  }

  function openReviewsDatabase() {
    if (!('indexedDB' in window)) return Promise.reject(new Error('This browser does not support local review history.'));
    if (reviewsDatabasePromise) return reviewsDatabasePromise;
    reviewsDatabasePromise = new Promise((resolve, reject) => {
      const request = indexedDB.open(REVIEWS_DB_NAME, 1);
      request.onupgradeneeded = () => {
        const db = request.result;
        if (!db.objectStoreNames.contains(REVIEWS_STORE_NAME)) {
          const store = db.createObjectStore(REVIEWS_STORE_NAME, { keyPath: 'id' });
          store.createIndex('order', 'order', { unique: false });
        }
      };
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error || new Error('Could not open local review history.'));
      request.onblocked = () => reject(new Error('Local review history is blocked by another Printadors tab.'));
    });
    return reviewsDatabasePromise;
  }

  function requestResult(request) {
    return new Promise((resolve, reject) => {
      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error || new Error('The file operation failed.'));
    });
  }

  function transactionComplete(transaction) {
    return new Promise((resolve, reject) => {
      transaction.oncomplete = resolve;
      transaction.onerror = () => reject(transaction.error || new Error('The file operation could not be saved.'));
      transaction.onabort = () => reject(transaction.error || new Error('The file operation was cancelled.'));
    });
  }

  const STATUS_KEY = 'printadors.designer-project-statuses';
  const VALID_STATUSES = ['New brief', 'In progress', 'Needs review', 'Completed'];

  function getStatusOverrides() {
    const saved = localStorage.getItem(STATUS_KEY);
    if (!saved) return {};
    const overrides = JSON.parse(saved);
    if (!overrides || typeof overrides !== 'object' || Array.isArray(overrides)) {
      throw new Error('Saved project statuses have an invalid format.');
    }
    return overrides;
  }

  function withSavedStatus(project, overrides) {
    const status = Object.prototype.hasOwnProperty.call(overrides, project.order)
      ? overrides[project.order]
      : project.status;
    if (!VALID_STATUSES.includes(status)) throw new Error('Saved project status for ' + project.order + ' is invalid.');
    return Object.assign({}, project, { status });
  }

  function all() {
    const overrides = getStatusOverrides();
    return projects.map(project => withSavedStatus(project, overrides));
  }

  function find(order) {
    const project = projects.find(item => item.order === order);
    if (!project) return null;
    return withSavedStatus(project, getStatusOverrides());
  }

  function updateStatus(order, status) {
    if (!VALID_STATUSES.includes(status)) throw new Error('Choose a valid project status.');
    if (!projects.some(project => project.order === order)) throw new Error('The project could not be found.');
    const overrides = getStatusOverrides();
    overrides[order] = status;
    localStorage.setItem(STATUS_KEY, JSON.stringify(overrides));
  }

  async function listFiles(order, kind) {
    const db = await openDatabase();
    const transaction = db.transaction(STORE_NAME, 'readonly');
    const records = await requestResult(transaction.objectStore(STORE_NAME).getAll());
    return records.filter(record => record.order === order && record.kind === kind)
      .sort((a, b) => a.createdAt - b.createdAt);
  }

  async function saveFiles(order, kind, files) {
    const db = await openDatabase();
    const records = files.map((file, index) => {
      const source = file.file || file;
      const id = (window.crypto && crypto.randomUUID)
        ? crypto.randomUUID()
        : Date.now().toString(36) + Math.random().toString(36).slice(2) + index;
      return {
        id, order, kind, name: source.name, type: source.type || 'application/octet-stream',
        size: source.size, createdAt: Date.now() + index, blob: source,
        comment: typeof file.comment === 'string' ? file.comment : ''
      };
    });
    const transaction = db.transaction(STORE_NAME, 'readwrite');
    const complete = transactionComplete(transaction);
    const store = transaction.objectStore(STORE_NAME);
    records.forEach(record => store.add(record));
    await complete;
    return records.map(record => record.id);
  }

  async function removeFile(id) {
    const db = await openDatabase();
    const transaction = db.transaction(STORE_NAME, 'readwrite');
    const complete = transactionComplete(transaction);
    transaction.objectStore(STORE_NAME).delete(id);
    await complete;
  }

  async function updateFileComment(id, comment) {
    const db = await openDatabase();
    const transaction = db.transaction(STORE_NAME, 'readwrite');
    const complete = transactionComplete(transaction);
    const store = transaction.objectStore(STORE_NAME);
    const request = store.get(id);
    request.onsuccess = () => {
      if (!request.result) {
        transaction.abort();
        return;
      }
      request.result.comment = comment;
      store.put(request.result);
    };
    await complete;
  }

  async function listReviews(order) {
    const db = await openReviewsDatabase();
    const transaction = db.transaction(REVIEWS_STORE_NAME, 'readwrite');
    const complete = transactionComplete(transaction);
    const store = transaction.objectStore(REVIEWS_STORE_NAME);
    const records = await requestResult(store.index('order').getAll(order));
    if (!records.length && order === SAMPLE_REVIEW_ORDER) {
      const now = Date.now();
      const samples = [
        {
          id: 'sample-review-PRJ-1042-01',
          order,
          decision: 'changes_requested',
          mockupName: 'summer-apparel-concept-v1.png',
          mockupPreview: samplePreview(1),
          comment: 'Could you make the chest graphic a little smaller and move it up slightly? Please keep the current colors.',
          attachments: ['placement-reference.jpg'],
          createdAt: now - 3 * 24 * 60 * 60 * 1000,
          sample: true
        },
        {
          id: 'sample-review-PRJ-1042-02',
          order,
          decision: 'changes_requested',
          mockupName: 'summer-apparel-concept-v2.png',
          mockupPreview: samplePreview(2),
          comment: 'The new placement looks good. Please use the darker red from the brand guide for the final mockup.',
          attachments: [],
          createdAt: now - 24 * 60 * 60 * 1000,
          sample: true
        }
      ];
      samples.forEach(review => store.add(review));
      await complete;
      return samples.sort((a, b) => b.createdAt - a.createdAt);
    }
    const missingSamplePreviews = records.filter(review =>
      review.sample && !review.mockupPreview && /^summer-apparel-concept-v([12])\.png$/.test(review.mockupName || ''));
    missingSamplePreviews.forEach(review => {
      const version = Number(review.mockupName.match(/v([12])\.png$/)[1]);
      review.mockupPreview = samplePreview(version);
      store.put(review);
    });
    await complete;
    return records.sort((a, b) => b.createdAt - a.createdAt);
  }

  async function saveReview(order, review) {
    const db = await openReviewsDatabase();
    const id = (window.crypto && crypto.randomUUID)
      ? crypto.randomUUID()
      : Date.now().toString(36) + Math.random().toString(36).slice(2);
    const record = Object.assign({}, review, { id, order, createdAt: Date.now() });
    const transaction = db.transaction(REVIEWS_STORE_NAME, 'readwrite');
    const complete = transactionComplete(transaction);
    transaction.objectStore(REVIEWS_STORE_NAME).add(record);
    await complete;
    return id;
  }

  window.DesignerData = { all, find, updateStatus, listFiles, saveFiles, removeFile, updateFileComment, listReviews, saveReview };
})();
