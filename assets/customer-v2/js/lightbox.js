/* Shared image preview (lightbox). Usage:
   NPLightbox.open([{ src, name, desc }], startIndex)
   Built on <dialog>, so Esc, focus trapping and the backdrop come for free. */
(function () {
  'use strict';
  let dlg, img, count, desc, name, prev, next, openLink;
  let items = [], idx = 0, lastFocus = null;

  const CLOSE = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>';
  const LEFT = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>';
  const RIGHT = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 6l6 6-6 6"/></svg>';

  function build() {
    dlg = document.createElement('dialog');
    dlg.className = 'np-lb';
    dlg.setAttribute('aria-label', 'Image preview');
    dlg.innerHTML = `
      <div class="np-lb-bar">
        <span class="np-lb-count"></span>
        <span class="np-lb-actions">
          <a class="np-lb-open" target="_blank" rel="noopener noreferrer" hidden>Open original</a>
          <button type="button" class="np-lb-close" aria-label="Close preview">${CLOSE}</button>
        </span>
      </div>
      <div class="np-lb-stage">
        <button type="button" class="np-lb-nav np-lb-prev" aria-label="Previous image">${LEFT}</button>
        <img alt="">
        <button type="button" class="np-lb-nav np-lb-next" aria-label="Next image">${RIGHT}</button>
      </div>
      <p class="np-lb-cap"><span class="np-lb-desc"></span><span class="np-lb-name"></span></p>`;
    document.body.appendChild(dlg);

    img = dlg.querySelector('img');
    count = dlg.querySelector('.np-lb-count');
    desc = dlg.querySelector('.np-lb-desc');
    name = dlg.querySelector('.np-lb-name');
    prev = dlg.querySelector('.np-lb-prev');
    next = dlg.querySelector('.np-lb-next');
    openLink = dlg.querySelector('.np-lb-open');

    dlg.querySelector('.np-lb-close').addEventListener('click', () => dlg.close());
    prev.addEventListener('click', () => show(idx - 1));
    next.addEventListener('click', () => show(idx + 1));
    dlg.addEventListener('click', e => { if (e.target === dlg) dlg.close(); });   // click on the backdrop
    dlg.addEventListener('keydown', e => {
      if (items.length < 2) return;
      if (e.key === 'ArrowLeft') { e.preventDefault(); show(idx - 1); }
      if (e.key === 'ArrowRight') { e.preventDefault(); show(idx + 1); }
    });
    dlg.addEventListener('close', () => {
      img.removeAttribute('src');
      if (lastFocus && document.contains(lastFocus)) lastFocus.focus();
    });
  }

  function show(i) {
    idx = (i + items.length) % items.length;
    const it = items[idx];
    img.src = it.src;
    img.alt = it.desc || it.name || 'Attachment';
    count.textContent = items.length > 1 ? (idx + 1) + ' of ' + items.length : '';
    desc.textContent = it.desc || '';
    name.textContent = it.name || '';
    prev.hidden = next.hidden = items.length < 2;
    const original = /^https?:\/\//i.test(it.src) ? it.src : '';
    openLink.hidden = !original;
    if (original) openLink.href = original;
  }

  window.NPLightbox = {
    open(list, start) {
      if (!list || !list.length) return;
      if (!dlg) build();
      items = list;
      lastFocus = document.activeElement;
      show(start || 0);
      dlg.showModal();
    }
  };
})();
