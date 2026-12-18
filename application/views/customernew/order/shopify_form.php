<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Create Product in Shopify</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/shopify_form/css/styles.css">

<style type="text/css">
          
    #shopifyFormLoader {
        display: none;
    }

    .shopify-loader-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;

        width: 100vw;
        height: 100vh;

        background: rgba(0, 0, 0, 0.5);

        z-index: 999999;

        display: flex;
        align-items: center;
        justify-content: center;
    }

    .shopify-loader-box {
        background: #fff;
        padding: 30px 40px;
        border-radius: 8px;
        text-align: center;
        min-width: 280px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
    }

    .shopify-loader-box .spinner-border {
        width: 3rem;
        height: 3rem;
    }

    .shopify-loader-box small {
        display: block;
        margin-top: 8px;
        color: #777;
    }
</style>
</head>
<body>

  <div id="shopifyFormLoader">
    <div class="shopify-loader-overlay">
        <div class="shopify-loader-box">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>

            <div class="mt-2">
                Creating product in Shopify...
            </div>

            <small>
                Please wait, do not close this window.
            </small>
        </div>
    </div>
  </div>

<div class="sheet">
  <div class="sheet-head">
    <div>
      <h1>Create Product in Shopify</h1>
      <p>Set the details, pricing, and variants, then publish when ready.</p>
    </div>
    <button type="button" class="close-btn" id="closeBtn" aria-label="Close">&times;</button>
  </div>

  <div class="sheet-body">
    <form method="post"
                  action="<?php echo base_url('shopify/create-product'); ?>"
                  id="productForm">
      <input type="text"
             name="design_id"
             id="shopify_design_id" value="<?php echo $design_id; ?>">

      <input type="text"
             name="entity_type"
             id="shopify_entity_type" value="<?php echo $entity_type; ?>">

      <input type="text"
             name="product_url"
             id="shopify_product_url" value="<?php echo $product_url; ?>">

      <input type="hidden"
             name="redirect_url"
             value="<?php //echo $redirect_url; ?>">

      <input type="text"
             name="image_urls"
             id="image_urls" value="<?php echo htmlspecialchars($image_urls, ENT_QUOTES, 'UTF-8'); ?>">

      <div class="section-title">Product details</div>

      <div class="field" id="field-name">
        <label for="productName">Product Name<span class="req">*</span></label>
        <input type="text" name="design_name" id="shopify_product_title" placeholder="e.g. Custom Illustrations Apparel Designs" value="<?php echo $design_name; ?>" required>
        <div class="err">Enter a product name.</div>
      </div>

      <div class="field">
        <label for="productDesc">Product Description</label>
        <textarea name="description" id="shopify_product_description" placeholder="Describe the product, materials, and what makes it worth buying..."></textarea>
      </div>

      <div class="section-title">Pricing<span class="hint">Applies to the base product</span></div>

      <div class="row-2">
        <div class="field" id="field-price">
          <label for="price">Price<span class="req">*</span></label>
          <div class="prefix-field">
            <span class="prefix">$</span>
            <input type="number"
                               name="price"
                               id="shopify_product_price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               placeholder="Example: 100.00"
                               required>
          </div>
          <div class="err">Enter a base price.</div>
        </div>
        <div class="field">
          <label for="compareAtPrice">Compare-at Price</label>
          <div class="prefix-field">
            <span class="prefix">$</span>
            <input type="number"
                               name="compare_at_price"
                               id="shopify_compare_at_price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               placeholder="Example: 150.00">
          </div>
          <div class="desc">Original price shown before the discounted price.</div>
        </div>
      </div>

      <div class="field">
        <label for="quantity">Quantity</label>
        <input
                            type="number"
                            class="form-control"
                            name="quantity"
                            id="shopify_quantity"
                            min="1"
                            value="1"
                            required
                        >
      </div>

      <div class="section-title">Product options</div>

      <div class="row-2">
        <div class="field">
          <label for="sizes">Sizes</label>
          <input type="text"
                               id="shopify_sizes"
                               class="form-control"
                               placeholder="Example: S, M, L, XL">
          <div class="desc">Enter sizes separated by commas.</div>
        </div>
        <div class="field">
          <label for="colors">Colors</label>
          <input type="text"
                               id="shopify_colors"
                               class="form-control"
                               placeholder="Example: Red, Blue, Black">
          <div class="desc">Enter colors separated by commas.</div>
        </div>
      </div>

      <button type="button" class="generate-btn" id="generateBtn">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M12 5v14M5 12h14"/></svg>
        Generate Variants
      </button>

      <div class="section-title" style="margin-top:24px;">Variants</div>
      <div class="variants-wrap">
        <div class="variants-scroll">
          <table class="variants" id="variantsTable">
            <thead>
              <tr>
                <th>Size</th>
                <th>Color</th>
                <th>Price</th>
                <th>Compare-at</th>
                <th>Qty</th>
                <th>Discount %</th>
                <th>Final Price</th>
                <th aria-label="Actions"></th>
              </tr>
            </thead>
            <tbody id="variantsBody">
              <!-- rows injected by js/script.js -->
            </tbody>
          </table>
        </div>
        <div class="variants-summary" id="variantsSummary">
          <span><b id="variantCount">0</b> variants</span>
          <span>Total stock: <b id="variantStock">0</b></span>
          <span>Avg. final price: <b id="variantAvg">$0.00</b></span>
        </div>
      </div>

      <!-- Hidden JSON containing variants -->

        <input type="hidden"
               name="variants"
               id="shopify_variants">

      <!-- <div class="section-title">Shipping</div>

      <div class="field">
        <label for="shippingPrice">Shipping Price</label>
        <div class="prefix-field">
          <span class="prefix">$</span>
          <input type="number" id="shippingPrice" name="shippingPrice" min="0" step="0.01" value="0">
        </div>
        <div class="desc">Enter the shipping amount for this product.</div>
      </div> -->

      <div class="field" id="field-type">
        <label for="productType">Product Type<span class="req">*</span></label>
        <input type="text"
                               name="product_type"
                               id="shopify_product_type"
                               class="form-control"
                               required>
        <div class="err">Enter a product type.</div>
      </div>

      <div class="field" id="field-vendor">
        <label for="vendor">Vendor<span class="req">*</span></label>
        <input type="text"
                               name="vendor"
                               id="shopify_vendor"
                               class="form-control"
                               required>
        <div class="err">Enter a vendor.</div>
      </div>

      <div class="field" id="field-status">
        <label for="status">Status<span class="req">*</span></label>
        <select name="status"
                                id="shopify_status"
                                class="form-control"
                                required>

                            <option value="">
                                Select Status
                            </option>

                            <option value="DRAFT">
                                Draft
                            </option>

                            <option value="ACTIVE">
                                Active
                            </option>

                        </select>
      </div>


    </form>
  </div>

  <div class="sheet-foot">
    <button type="button" class="btn btn-cancel" id="cancelBtn">Cancel</button>
    <button type="submit" form="productForm" class="btn btn-confirm" id="createBtn">Create Product</button>
  </div>
</div>

<div id="toast"></div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script type="text/javascript">
  (function () {
  const COLOR_MAP = {
    red: '#D64545', black: '#1C1C1E', blue: '#3B6CE0', white: '#FFFFFF', green: '#2F9E5B',
    yellow: '#E4B93A', pink: '#E56AA6', purple: '#7B5FDB', grey: '#9AA0AC', gray: '#9AA0AC',
    orange: '#E28A3D', navy: '#243B6B', beige: '#D8C9AE', brown: '#7A5233', teal: '#2C9B9B'
  };

  const sizesInput = document.getElementById('shopify_sizes');
  const colorsInput = document.getElementById('shopify_colors');
  const priceInput = document.getElementById('shopify_product_price');
  const compareAtInput = document.getElementById('shopify_compare_at_price');
  const qtyInput = document.getElementById('shopify_quantity');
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
    alert(1);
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
        <td><input type="number" class="v-price variant-price" min="0" step="0.01" value="${fmt(basePrice)}"></td>
        <td><input type="number" class="v-compare variant-compare-at-price" min="0" step="0.01" placeholder="Compare-at" value="${baseCompare !== null ? fmt(baseCompare) : ''}"></td>
        <td><input type="number" class="v-qty quantity" min="0" step="1" value="${baseQty}"></td>
        <td><input type="number" class="v-discount variant-discount" min="0" max="100" step="1" value="0"></td>
        <td class="final v-final variant-final-price">$${fmt(basePrice)}</td>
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
  });

  document.getElementById('cancelBtn').addEventListener('click', function () {
    showToast('Cancelled — no changes were saved.');
  });
  document.getElementById('closeBtn').addEventListener('click', function () {
    showToast('Cancelled — no changes were saved.');
  });

  // Initial render
  generateVariants();
})();

</script>
<script type="text/javascript">
  
  $('#productForm').on('submit', function (event) {

        var form = this;

        if (form.checkValidity() === false) {

            event.preventDefault();
            event.stopPropagation();

            $(form).addClass('was-validated');

            return false;

        }

        $(form).addClass('was-validated');

        // Collect variants

        var variants = [];

        $('#variantsBody tr').each(function (index) {

            var size = $(this).find('td:eq(0)').text().trim();

            var color = $(this).find('td:eq(1)').text().trim();

            var price = $(this)
                .find('.variant-price')
                .val();

            var compareAtPrice = $(this)
                .find('.variant-compare-at-price')
                .val();

            var discount = $(this)
                .find('.variant-discount')
                .val();

            var finalPrice = $(this)
                .find('.variant-final-price')
                .val();

             var quantity = $(this)
                .find('.quantity')
                .val();


            variants.push({

                size: size,

                color: color,

                price: price,

                compare_at_price: compareAtPrice,
                quantity: quantity,

                discount: discount,

                final_price: finalPrice

            });

        });


        // Make sure at least one variant exists
        if (variants.length === 0) {

            event.preventDefault();

            alert('Please generate at least one product variant.');

            return false;
        }


        // Put variants JSON into hidden field

        $('#shopify_variants').val(
          JSON.stringify(variants)
        );


        


        $('#shopifyFormLoader').show();
        // $('#shopifyFormLoader').css("display", "block");

        $('#createBtn')
            .prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm"></span> Creating...');

            // Form submits normally


          });
</script>
</body>
</html>
