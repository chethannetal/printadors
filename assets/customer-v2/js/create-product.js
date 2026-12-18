(function () {
  const COLOR_MAP = {
    red: '#D64545', black: '#1C1C1E', blue: '#3B6CE0', white: '#FFFFFF', green: '#2F9E5B',
    yellow: '#E4B93A', pink: '#E56AA6', purple: '#7B5FDB', grey: '#9AA0AC', gray: '#9AA0AC',
    orange: '#E28A3D', navy: '#243B6B', beige: '#D8C9AE', brown: '#7A5233', teal: '#2C9B9B'
  };

  const sizesInput = document.getElementById('sizes');
  const colorsInput = document.getElementById('colors');
  const priceInput = document.getElementById('price');
  const compareAtInput = document.getElementById('compareAtPrice');
  const qtyInput = document.getElementById('quantity');
  const variantsBody = document.getElementById('variantsBody');
  const variantCountEl = document.getElementById('variantCount');
  const variantStockEl = document.getElementById('variantStock');
  const variantAvgEl = document.getElementById('variantAvg');

  function parseList(str) {
    return str.split(',').map(s => s.trim().toLowerCase()).filter(Boolean);
  }

  function fmt(n) {
    if (isNaN(n)) return '0.00';
    return n.toFixed(2);
  }

  function swatchColor(name) {
    return COLOR_MAP[name] || '#C7C9D1';
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  function generateVariants() {
    const sizes = parseList(sizesInput.value);
    const colors = parseList(colorsInput.value);
    const basePrice = parseFloat(priceInput.value) || 0;
    const baseCompare = parseFloat(compareAtInput.value) || null;
    const baseQty = parseInt(qtyInput.value, 10) || 0;

    variantsBody.innerHTML = '';

    if (!sizes.length || !colors.length) {
      variantsBody.innerHTML = '<tr><td colspan="8"><div class="variants-empty">Add at least one size and one color, then generate variants.</div></td></tr>';
      updateSummary(0, 0, 0);
      return;
    }

    const rows = [];
    sizes.forEach(size => {
      colors.forEach(color => {
        rows.push({ size, color });
      });
    });

    rows.forEach(({ size, color }) => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><span class="size-pill">${escapeHtml(size)}</span></td>
        <td>
          <span class="swatch-cell">
            <span class="swatch" style="background:${swatchColor(color)}"></span>
            ${escapeHtml(color)}
          </span>
        </td>
        <td><input type="number" class="v-price" min="0" step="0.01" value="${fmt(basePrice)}"></td>
        <td><input type="number" class="v-compare" min="0" step="0.01" placeholder="Compare-at" value="${baseCompare !== null ? fmt(baseCompare) : ''}"></td>
        <td><input type="number" class="v-qty" min="0" step="1" value="${baseQty}"></td>
        <td><input type="number" class="v-discount" min="0" max="100" step="1" value="0"></td>
        <td class="final v-final">$${fmt(basePrice)}</td>
        <td>
          <button type="button" class="v-delete" title="Remove variant" aria-label="Remove variant">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-7 0 1 13a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2l1-13" />
            </svg>
          </button>
        </td>
      `;
      variantsBody.appendChild(tr);
    });

    variantsBody.querySelectorAll('tr').forEach(row => {
      const priceEl = row.querySelector('.v-price');
      const discountEl = row.querySelector('.v-discount');
      const finalEl = row.querySelector('.v-final');
      const recompute = () => {
        const p = parseFloat(priceEl.value) || 0;
        const d = Math.min(100, Math.max(0, parseFloat(discountEl.value) || 0));
        const final = p * (1 - d / 100);
        finalEl.textContent = '$' + fmt(final);
        updateTotals();
      };
      priceEl.addEventListener('input', recompute);
      discountEl.addEventListener('input', recompute);
      row.querySelector('.v-qty').addEventListener('input', updateTotals);
      row.querySelector('.v-delete').addEventListener('click', () => {
        row.remove();
        if (!variantsBody.querySelector('tr')) {
          variantsBody.innerHTML = '<tr><td colspan="8"><div class="variants-empty">All variants removed. Adjust sizes/colors and generate again to rebuild the list.</div></td></tr>';
        }
        updateTotals();
      });
    });

    updateTotals();
  }

  function updateTotals() {
    const rows = variantsBody.querySelectorAll('tr');
    let count = 0, stock = 0, sumFinal = 0;
    rows.forEach(row => {
      const finalEl = row.querySelector('.v-final');
      if (!finalEl) return;
      count++;
      const qty = parseInt(row.querySelector('.v-qty').value, 10) || 0;
      stock += qty;
      sumFinal += parseFloat(finalEl.textContent.replace('$', '')) || 0;
    });
    updateSummary(count, stock, count ? sumFinal / count : 0);
  }

  function updateSummary(count, stock, avg) {
    variantCountEl.textContent = count;
    variantStockEl.textContent = stock;
    variantAvgEl.textContent = '$' + fmt(avg);
  }

  document.getElementById('generateBtn').addEventListener('click', generateVariants);

  // Validation + submit
  const form = document.getElementById('productForm');
  const requiredFields = [
    { id: 'productName', wrap: 'field-name' },
    { id: 'price', wrap: 'field-price' },
    { id: 'productType', wrap: 'field-type' },
    { id: 'vendor', wrap: 'field-vendor' },
  ];

  function validate() {
    let valid = true;
    requiredFields.forEach(f => {
      const el = document.getElementById(f.id);
      const wrap = document.getElementById(f.wrap);
      const filled = el.value && el.value.toString().trim() !== '';
      wrap.classList.toggle('invalid', !filled);
      if (!filled) valid = false;
    });
    return valid;
  }

  requiredFields.forEach(f => {
    document.getElementById(f.id).addEventListener('input', () => {
      const wrap = document.getElementById(f.wrap);
      const el = document.getElementById(f.id);
      if (el.value && el.value.toString().trim() !== '') {
        wrap.classList.remove('invalid');
      }
    });
  });

  function showToast(msg) {
    const toast = document.getElementById('toast');
    toast.textContent = msg;
    toast.classList.add('show');
    clearTimeout(showToast._t);
    showToast._t = setTimeout(() => toast.classList.remove('show'), 2600);
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    if (!validate()) {
      showToast('Please fill in all required fields.');
      const firstInvalid = document.querySelector('.field.invalid');
      if (firstInvalid) firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // Collect the full payload — wire this up to your Shopify API call.
    const payload = {
      productName: document.getElementById('productName').value.trim(),
      productDescription: document.getElementById('productDesc').value.trim(),
      price: parseFloat(document.getElementById('price').value) || 0,
      compareAtPrice: parseFloat(document.getElementById('compareAtPrice').value) || null,
      quantity: parseInt(document.getElementById('quantity').value, 10) || 0,
      sizes: parseList(sizesInput.value),
      colors: parseList(colorsInput.value),
      variants: Array.from(variantsBody.querySelectorAll('tr')).map(row => {
        const sizeEl = row.querySelector('.size-pill');
        if (!sizeEl) return null;
        return {
          size: sizeEl.textContent.trim(),
          color: row.querySelector('.swatch-cell').textContent.trim(),
          price: parseFloat(row.querySelector('.v-price').value) || 0,
          compareAtPrice: parseFloat(row.querySelector('.v-compare').value) || null,
          quantity: parseInt(row.querySelector('.v-qty').value, 10) || 0,
          discountPercent: parseFloat(row.querySelector('.v-discount').value) || 0,
          finalPrice: parseFloat(row.querySelector('.v-final').textContent.replace('$', '')) || 0
        };
      }).filter(Boolean),
      shippingPrice: parseFloat(document.getElementById('shippingPrice').value) || 0,
      productType: document.getElementById('productType').value.trim(),
      vendor: document.getElementById('vendor').value.trim(),
      status: document.getElementById('status').value,
      publishAfterCreation: document.getElementById('publishAfter').checked
    };

    console.log('Product payload', payload);
    showToast('Product created successfully.');
    setTimeout(() => { window.location.href = 'dashboard.html'; }, 900);
  });

  document.getElementById('cancelBtn').addEventListener('click', function () {
    window.location.href = 'dashboard.html';
  });
  // closeBtn is now a plain <a href="dashboard.html">, no JS needed for it.

  // Initial render
  generateVariants();

  // Mobile nav dropdown (dashboard shell)
  const panel = document.getElementById('mobilePanel');
  const scrim = document.getElementById('scrim');
  const menuBtn = document.getElementById('menuBtn');
  function toggleMenu(open) {
    panel.classList.toggle('open', open);
    scrim.classList.toggle('show', open);
    menuBtn.setAttribute('aria-expanded', open);
  }
  if (menuBtn) menuBtn.addEventListener('click', () => toggleMenu(!panel.classList.contains('open')));
  if (scrim) scrim.addEventListener('click', () => toggleMenu(false));
  document.querySelectorAll('[data-soon]').forEach(a =>
    a.addEventListener('click', e => { e.preventDefault(); showToast('This page is not built yet.'); toggleMenu(false); }));
})();


