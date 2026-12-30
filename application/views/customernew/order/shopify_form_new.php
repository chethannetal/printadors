<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>Create Product in Shopify</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=IBM+Plex+Mono:wght@500&display=swap" rel="stylesheet">

    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/shopify_form/css/styles.css">

<style type="text/css">

/* Loader shown while the product is being created (submit handler below). */
#shopifyFormLoader[hidden] { display: none !important; }
#shopifyFormLoader {
    position: fixed;
    inset: 0;
    z-index: 999999;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(23, 25, 35, 0.55);
    -webkit-backdrop-filter: blur(2px);
    backdrop-filter: blur(2px);
    animation: sp-fade .2s ease;
}
.sp-loader-box {
    width: 100%;
    max-width: 340px;
    background: var(--panel);
    color: var(--ink);
    border: 1px solid var(--line);
    border-radius: var(--radius-lg);
    box-shadow: var(--shadow-panel);
    padding: 28px 26px 24px;
    text-align: center;
}
.sp-spinner {
    display: block;
    width: 44px;
    height: 44px;
    margin: 0 auto 16px;
    border-radius: 50%;
    border: 4px solid var(--accent-soft);
    border-top-color: var(--accent);
    animation: sp-spin .8s linear infinite;
}
.sp-loader-title { margin: 0; font-size: 16px; font-weight: 700; }
.sp-loader-text { margin: 6px 0 0; font-size: 13px; line-height: 1.5; color: var(--muted); }
.sp-btn-spinner {
    display: inline-block;
    width: 14px;
    height: 14px;
    margin-right: 8px;
    vertical-align: -2px;
    border-radius: 50%;
    border: 2px solid currentColor;
    border-right-color: transparent;
    animation: sp-spin .7s linear infinite;
}
body.sp-busy { overflow: hidden; }
@keyframes sp-spin { to { transform: rotate(360deg); } }
@keyframes sp-fade { from { opacity: 0; } to { opacity: 1; } }
@media (prefers-reduced-motion: reduce) {
    .sp-spinner, .sp-btn-spinner { animation-duration: 2s; }
    #shopifyFormLoader { animation: none; }
}
/* Optional field marker next to a label. */
.field label .opt { margin-left: 5px; font-weight: 500; color: var(--muted); }

/* Generate Variants: hint above the button; the button is grayed out once variants exist. */
.sp-gen-hint { margin: 16px 0 0; font-size: 13px; line-height: 1.5; color: var(--ink-soft); }
.sp-gen-hint + .generate-btn { margin-top: 8px; }
.generate-btn:disabled,
.generate-btn:disabled:hover,
.generate-btn:disabled:active {
    background: var(--line-strong);
    color: var(--muted);
    cursor: not-allowed;
    filter: none;
    transform: none;
}

/* Approved design images (Customer::create_product_page $preview_images) */
.sp-gallery{ display:grid; grid-template-columns:repeat(auto-fill,minmax(130px,1fr)); gap:12px; margin:0 0 22px; }
.sp-thumb{ display:flex; flex-direction:column; border:1px solid var(--line); border-radius:var(--radius-md); background:var(--field-bg); overflow:hidden; text-decoration:none; color:var(--ink-soft); transition:border-color .15s, box-shadow .15s; }
.sp-thumb:hover, .sp-thumb:focus-visible{ border-color:var(--accent); box-shadow:0 0 0 3px var(--accent-soft); color:var(--ink); text-decoration:none; }
.sp-thumb-img{ position:relative; aspect-ratio:1/1; background:var(--panel); display:flex; align-items:center; justify-content:center; }
.sp-thumb img{ width:100%; height:100%; object-fit:contain; display:block; }
.sp-thumb-badge{ position:absolute; top:6px; left:6px; font-size:11px; font-weight:700; line-height:1; padding:4px 7px; border-radius:999px; background:var(--confirm-soft); color:var(--confirm); }
.sp-thumb-name{ font-size:12px; padding:7px 9px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; border-top:1px solid var(--line); }
.sp-gallery-empty{ font-size:13px; color:var(--muted); border:1px dashed var(--line-strong); border-radius:var(--radius-md); padding:14px; margin:0 0 22px; }
</style>
</head>

<body>

<!-- Loader (shown by the submit handler) -->
<div id="shopifyFormLoader" role="alertdialog" aria-modal="true" aria-labelledby="spLoaderTitle" aria-describedby="spLoaderText" hidden>
    <div class="sp-loader-box">
        <span class="sp-spinner" aria-hidden="true"></span>
        <p class="sp-loader-title" id="spLoaderTitle">Creating your product in Shopify...</p>
        <p class="sp-loader-text" id="spLoaderText">This can take up to a minute. Please keep this window open.</p>
    </div>
</div>

<div class="sheet">

    <!-- Header -->
    <div class="sheet-head">

        <div>
            <h1>Create Product in Shopify</h1>

            <p>
                Set the details, pricing, and variants, then publish when ready.
            </p>
        </div>

        <!-- <button
            type="button"
            class="close-btn"
            id="closeBtn"
            aria-label="Close"
        >
            &times;
        </button> -->

        <a
            href="<?php echo (isset($order_id) && !empty($order_id)) ? base_url().'customer/order_details?id='.$order_id : base_url().'customer/completed_orders'; ?>"
            type="button"
            class="close-btn"
            id="closeBtn"
            aria-label="Close"
        >
            &times;
        </a>

    </div>


    <div class="sheet-body">

        <form
            method="post"
            action="<?php echo base_url('shopify/create-product'); ?>"
            id="productForm"
            novalidate
        >

            <!-- Hidden / existing values -->

            <input
                type="hidden"
                name="design_id"
                id="shopify_design_id"
                value="<?php echo $design_id; ?>"
            >

            <input
                type="hidden"
                name="entity_type"
                id="shopify_entity_type"
                value="<?php echo $entity_type; ?>"
            >

            <input
                type="hidden"
                name="product_url"
                id="shopify_product_url"
                value="<?php echo $product_url; ?>"
            >

            <input
                type="hidden"
                name="redirect_url"
                value="<?php // echo $redirect_url; ?>"
            >

            <input
                type="hidden"
                name="image_urls"
                id="image_urls"
                value="<?php echo htmlspecialchars($image_urls, ENT_QUOTES, 'UTF-8'); ?>"
            >

            <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">


            <!-- Approved designs -->

            <div class="section-title">
                <?php $all_ok = !empty($preview_images) && !in_array(false, array_column($preview_images, 'approved'), true);
                echo (!empty($preview_images) && !$all_ok) ? 'Design image' : ((!empty($preview_images) && count($preview_images) > 1) ? 'Approved designs' : 'Approved design'); ?>
                <span class="hint">Added to the product as images</span>
            </div>

            <?php if (!empty($preview_images)) { ?>
            <div class="sp-gallery">
                <?php foreach ($preview_images as $img) { ?>
                <a class="sp-thumb" href="<?php echo html_escape($img['url']); ?>" target="_blank" rel="noopener" title="<?php echo html_escape($img['name']); ?>">
                    <span class="sp-thumb-img">
                        <img src="<?php echo html_escape($img['url']); ?>" alt="<?php echo html_escape($img['name']); ?>" loading="lazy">
                        <?php if ($img['approved']) { ?><span class="sp-thumb-badge">Approved</span><?php } ?>
                    </span>
                    <span class="sp-thumb-name"><?php echo html_escape($img['name']); ?></span>
                </a>
                <?php } ?>
            </div>
            <?php } else { ?>
            <p class="sp-gallery-empty">No approved design images yet. The product is created without images.</p>
            <?php } ?>


            <!-- Product details -->

            <div class="section-title">
                Product details
            </div>


            <div class="field form-group" id="field-name">

                <label for="shopify_product_title">
                    Product Name<span class="req">*</span>
                </label>

                <input
                    type="text"
                    name="design_name"
                    id="shopify_product_title"
                    placeholder="e.g. Custom Illustrations Apparel Designs"
                    value="<?php echo $design_name; ?>"
                    class="form-control"
                    required
                >

                <div class="invalid-feedback">
                    Enter a product name.
                </div>

            </div>


            <div class="field">

                <label for="shopify_product_description">
                    Product Description<span class="opt">(optional)</span>
                </label>

                <textarea
                    name="description"
                    id="shopify_product_description"
                    placeholder="Describe the product, materials, and what makes it worth buying..."
                ></textarea>

            </div>


            <!-- Pricing -->

            <div class="section-title">

                Pricing

                <span class="hint">
                    Applies to the base product
                </span>

            </div>


            <div class="row-2">

                <!-- Price -->

                <div class="field form-group" id="field-price">

                    <label for="shopify_product_price">
                        Price<span class="req">*</span>
                    </label>

                    <div class="prefix-field">

                        <span class="prefix">$</span>

                        <input
                            type="number"
                            name="price"
                            id="shopify_product_price"
                            class="form-control"
                            step="0.01"
                            min="0"
                            placeholder="Example: 100.00"
                            required
                        >

                    </div>
                    <div class="invalid-feedback">
                            Please enter a price.
                        </div>

                </div>


                <!-- Compare-at Price -->

                <div class="field">

                    <label for="shopify_compare_at_price">
                        Compare-at Price<span class="opt">(optional)</span>
                    </label>

                    <div class="prefix-field">

                        <span class="prefix">$</span>

                        <input
                            type="number"
                            name="compare_at_price"
                            id="shopify_compare_at_price"
                            class="form-control"
                            step="0.01"
                            min="0"
                            placeholder="Example: 150.00"
                        >

                    </div>

                    <div class="desc">
                        Original price shown before the discounted price.
                    </div>

                </div>

            </div>


            <!-- Quantity -->

            <div class="field">

                <label for="shopify_quantity">
                    Quantity<span class="req">*</span>
                </label>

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


            <!-- Product options -->

            <div class="section-title">
                Product options
            </div>


            <div class="row-2">

                <!-- Sizes -->

                <div class="field">

                    <label for="shopify_sizes">
                        Sizes
                    </label>

                    <input
                        type="text"
                        id="shopify_sizes"
                        class="form-control"
                        placeholder="Example: S, M, L, XL"
                    >

                    <div class="desc">
                        Enter sizes separated by commas.
                    </div>

                </div>


                <!-- Colors -->

                <div class="field">

                    <label for="shopify_colors">
                        Colors
                    </label>

                    <input
                        type="text"
                        id="shopify_colors"
                        class="form-control"
                        placeholder="Example: Red, Blue, Black"
                    >

                    <div class="desc">
                        Enter colors separated by commas.
                    </div>

                </div>

            </div>


            <!-- Generate variants -->

            <p class="sp-gen-hint" id="generateHint">Click the <b>Generate Variants</b> button to create the product variants.</p>

            <button
                type="button"
                class="generate-btn"
                id="generateBtn"
            >

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M12 5v14M5 12h14"/>
                </svg>

                <span id="generateLabel">Generate Variants</span>

            </button>


            <!-- Variants -->

            <div
                class="section-title"
                style="margin-top:24px;"
            >
                Variants
            </div>


            <div class="variants-wrap">

                <div class="variants-scroll">

                    <table
                        class="variants"
                        id="variantsTable"
                    >

                        <thead>

                            <tr>

                                <th>
                                    Size
                                </th>

                                <th>
                                    Color
                                </th>

                                <th>
                                    Price
                                </th>

                                <th>
                                    Compare-at
                                </th>

                                <th>
                                    Qty
                                </th>

                                <th aria-label="Actions"></th>

                            </tr>

                        </thead>


                        <tbody id="variantsBody">

                            <!-- Rows injected by JavaScript -->

                        </tbody>

                    </table>

                </div>


                <div
                    class="variants-summary"
                    id="variantsSummary"
                >

                    <span>
                        <b id="variantCount">0</b> variants
                    </span>

                    <span>
                        Total stock:
                        <b id="variantStock">0</b>
                    </span>

                    <span>
                        Avg. price:
                        <b id="variantAvg">$0.00</b>
                    </span>

                </div>

            </div>


            <!-- Hidden JSON containing variants -->

            <input
                type="hidden"
                name="variants"
                id="shopify_variants"
            >


            <!-- Product Type -->

            <div
                class="field"
                id="field-type"
            >

                <label for="shopify_product_type">
                    Product Type<span class="opt">(optional)</span>
                </label>

                <input
                    type="text"
                    name="product_type"
                    id="shopify_product_type"
                >

            </div>


            <!-- Vendor -->

            <div
                class="field"
                id="field-vendor"
            >

                <label for="shopify_vendor">
                    Vendor<span class="opt">(optional)</span>
                </label>

                <input
                    type="text"
                    name="vendor"
                    id="shopify_vendor"
                >

            </div>


            <!-- Status -->

            <div
                class="field"
                id="field-status"
            >

                <label for="shopify_status">
                    Status<span class="req">*</span>
                </label>

                <select
                    name="status"
                    id="shopify_status"
                    class="form-control"
                    required
                >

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


    <!-- Footer -->

    <div class="sheet-foot">

        <!-- <button
            type="button"
            class="btn btn-cancel"
            id="cancelBtn"
        >
            Cancel
        </button> -->
        <a  href="<?php echo (isset($order_id) && !empty($order_id)) ? base_url().'customer/order_details?id='.$order_id : base_url().'customer/completed_orders'; ?>" 
            type="button"
            class="btn btn-cancel"
            id="cancelBtn"
            style="text-decoration: none;"
        >
            Go Back
        </a>

        <button
            type="submit"
            form="productForm"
            class="btn btn-confirm"
            id="createBtn"
        >
            Create Product
        </button>

    </div>

</div>


<div id="toast"></div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>


<script type="text/javascript">

(function () {

    const COLOR_MAP = {

        red: '#D64545',
        black: '#1C1C1E',
        blue: '#3B6CE0',
        white: '#FFFFFF',
        green: '#2F9E5B',
        yellow: '#E4B93A',
        pink: '#E56AA6',
        purple: '#7B5FDB',
        grey: '#9AA0AC',
        gray: '#9AA0AC',
        orange: '#E28A3D',
        navy: '#243B6B',
        beige: '#D8C9AE',
        brown: '#7A5233',
        teal: '#2C9B9B'

    };


    const sizesInput =
        document.getElementById('shopify_sizes');

    const colorsInput =
        document.getElementById('shopify_colors');

    const priceInput =
        document.getElementById('shopify_product_price');

    const compareAtInput =
        document.getElementById('shopify_compare_at_price');

    const qtyInput =
        document.getElementById('shopify_quantity');

    const variantsBody =
        document.getElementById('variantsBody');

    const variantCountEl =
        document.getElementById('variantCount');

    const variantStockEl =
        document.getElementById('variantStock');

    const variantAvgEl =
        document.getElementById('variantAvg');


    function parseList(str) {

        return str
            .split(',')
            .map(s => s.trim().toLowerCase())
            .filter(Boolean);

    }


    function fmt(n) {

        if (isNaN(n)) {
            return '0.00';
        }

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

        const sizes =
            parseList(sizesInput.value);

        const colors =
            parseList(colorsInput.value);

        const basePrice =
            parseFloat(priceInput.value) || 0;

        const baseCompare =
            parseFloat(compareAtInput.value) || null;

        const baseQty =
            parseInt(qtyInput.value, 10) || 0;


        variantsBody.innerHTML = '';


        if (!sizes.length || !colors.length) {

            variantsBody.innerHTML =
                '<tr>' +
                    '<td colspan="6">' +
                        '<div class="variants-empty">' +
                            'Add at least one size and one color, then generate variants.' +
                        '</div>' +
                    '</td>' +
                '</tr>';

            updateSummary(0, 0, 0);

            return;
        }


        const rows = [];


        sizes.forEach(size => {

            colors.forEach(color => {

                rows.push({
                    size,
                    color
                });

            });

        });


        rows.forEach(({ size, color }) => {

            const tr =
                document.createElement('tr');


            tr.innerHTML = `

                <td>
                    <span class="size-pill">
                        ${escapeHtml(size)}
                    </span>
                </td>


                <td>

                    <span class="swatch-cell">

                        <span
                            class="swatch"
                            style="background:${color}"
                        ></span>

                        ${escapeHtml(color)}

                    </span>

                </td>


                <td>

                    <input
                        type="number"
                        class="v-price form-control variant-price"
                        min="0"
                        step="0.01"
                        value="${fmt(basePrice)}"
                        required
                    >

                </td>


                <td>

                    <input
                        type="number"
                        class="v-compare variant-compare-at-price"
                        min="0"
                        step="0.01"
                        placeholder="Compare-at"
                        value="${baseCompare !== null ? fmt(baseCompare) : ''}"
                    >

                </td>


                <td>

                    <input
                        type="number"
                        class="v-qty form-control quantity"
                        min="0"
                        step="1"
                        value="${baseQty}"
                        required
                    >

                </td>


                <td>

                    <button
                        type="button"
                        class="v-delete"
                        title="Remove variant"
                        aria-label="Remove variant"
                    >

                        <svg
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2.2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >

                            <path d="M4 7h16M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2m-7 0 1 13a2 2 0 0 0 2 2h4a2 2 0 0 0 2-2l1-13"/>

                        </svg>

                    </button>

                </td>

            `;


            variantsBody.appendChild(tr);

        });


        variantsBody
            .querySelectorAll('tr')
            .forEach(row => {

                row
                    .querySelector('.v-price')
                    .addEventListener('input', updateTotals);


                row
                    .querySelector('.v-qty')
                    .addEventListener('input', updateTotals);


                row
                    .querySelector('.v-delete')
                    .addEventListener('click', () => {

                        row.remove();


                        if (!variantsBody.querySelector('tr')) {

                            variantsBody.innerHTML =
                                '<tr>' +
                                    '<td colspan="6">' +
                                        '<div class="variants-empty">' +
                                            'All variants removed. Adjust sizes/colors and generate again to rebuild the list.' +
                                        '</div>' +
                                    '</td>' +
                                '</tr>';

                        }


                        updateTotals();

                    });

            });


        updateTotals();

    }


    function updateTotals() {

        const rows =
            variantsBody.querySelectorAll('tr');


        let count = 0;

        let stock = 0;

        let sumPrice = 0;


        rows.forEach(row => {

            const priceEl =
                row.querySelector('.v-price');


            if (!priceEl) {
                return;
            }


            count++;


            const qty =
                parseInt(
                    row.querySelector('.v-qty').value,
                    10
                ) || 0;


            const price =
                parseFloat(priceEl.value) || 0;


            stock += qty;

            sumPrice += price;

        });


        updateSummary(
            count,
            stock,
            count ? sumPrice / count : 0
        );

    }


    function updateSummary(
        count,
        stock,
        avg
    ) {

        variantCountEl.textContent =
            count;

        variantStockEl.textContent =
            stock;

        variantAvgEl.textContent =
            '$' + fmt(avg);

    }


    const generateBtn = document.getElementById('generateBtn');
    const generateHint = document.getElementById('generateHint');
    const generateLabel = document.getElementById('generateLabel');
    const HINT_READY = generateHint.innerHTML;

    function setGenerated(done) {
        generateBtn.disabled = done;
        generateLabel.textContent = done ? 'Variants Generated' : 'Generate Variants';
        generateHint.innerHTML = done
            ? 'Variants created below. Change the sizes or colors to generate them again.'
            : HINT_READY;
    }

    generateBtn.addEventListener('click', function () {
        generateVariants();
        // Only gray it out when variants were actually created (sizes and colors were filled in).
        setGenerated(!!variantsBody.querySelector('.size-pill'));
    });

    [sizesInput, colorsInput].forEach(function (input) {
        input.addEventListener('input', function () { setGenerated(false); });
    });

    // All variants deleted: allow generating again.
    variantsBody.addEventListener('click', function (e) {
        if (e.target.closest('.v-delete')) {
            setTimeout(function () {
                if (!variantsBody.querySelector('.size-pill')) { setGenerated(false); }
            }, 0);
        }
    });


    /*
     * Validation
     */

    const form =
        document.getElementById('productForm');



    function showToast(msg) {

        const toast =
            document.getElementById('toast');


        toast.textContent = msg;

        toast.classList.add('show');


        clearTimeout(showToast._t);


        showToast._t =
            setTimeout(
                () => toast.classList.remove('show'),
                2600
            );

    }


    /*
     * Form submit
     */

    form.addEventListener(
        'submit',
        function (e) {

             e.preventDefault();

            var form = this;

            // Trigger Bootstrap validation
            $(form).addClass('was-validated');

            // Check required fields
            if (form.checkValidity() === false) {
                e.stopPropagation();

                // Scroll to first invalid field
                var firstInvalid = form.querySelector(':invalid');

                if (firstInvalid) {
                    firstInvalid.focus();
                    firstInvalid.scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }

                return false;
            }


            // if (!validate()) {

            //     showToast(
            //         'Please fill in all required fields.'
            //     );


            //     const firstInvalid =
            //         document.querySelector(
            //             '.field.invalid'
            //         );


            //     if (firstInvalid) {

            //         firstInvalid.scrollIntoView({
            //             behavior: 'smooth',
            //             block: 'center'
            //         });

            //     }


            //     return;

            // }


            /*
             * Collect variants
             *
             * Only:
             * size
             * color
             * price
             * compare_at_price
             * quantity
             */

            const variants =
                Array.from(
                    variantsBody.querySelectorAll('tr')
                )
                .map(row => {

                    const sizeEl =
                        row.querySelector('.size-pill');


                    if (!sizeEl) {
                        return null;
                    }


                    return {

                        size:
                            sizeEl.textContent.trim(),

                        color:
                            row
                                .querySelector('.swatch-cell')
                                .textContent
                                .trim(),

                        price:
                            parseFloat(
                                row
                                    .querySelector('.variant-price')
                                    .value
                            ) || 0,

                        compare_at_price:
                            parseFloat(
                                row
                                    .querySelector('.variant-compare-at-price')
                                    .value
                            ) || null,

                        quantity:
                            parseInt(
                                row
                                    .querySelector('.quantity')
                                    .value,
                                10
                            ) || 0

                    };

                })
                .filter(Boolean);


            /*
             * Make sure at least one variant exists
             */

            if (!variants.length) {

                alert(
                    'Please generate at least one product variant.'
                );

                return;

            }


            /*
             * Put variants JSON into hidden field
             */

            document
                .getElementById('shopify_variants')
                .value =
                JSON.stringify(variants);


            /*
             * Show loader
             */

            document.getElementById('shopifyFormLoader').hidden = false;
            document.body.classList.add('sp-busy');


            /*
             * Disable create button
             */

            $('#createBtn')
                .prop('disabled', true)
                .html(
                    '<span class="sp-btn-spinner" aria-hidden="true"></span>Creating...'
                );


            /*
             * Allow normal form submission
             */

            form.submit();

        }
    );


    /*
     * Cancel
     */

    document
        .getElementById('cancelBtn')
        .addEventListener(
            'click',
            function () {

                showToast(
                    'Cancelled — no changes were saved.'
                );

            }
        );


    /*
     * Close
     */

    document
        .getElementById('closeBtn')
        .addEventListener(
            'click',
            function () {

                showToast(
                    'Cancelled — no changes were saved.'
                );

            }
        );


    /*
     * Initial render
     */

    generateVariants();


    window.addEventListener('pageshow', function (e) {
        if (!e.persisted) { return; }
        document.getElementById('shopifyFormLoader').hidden = true;
        document.body.classList.remove('sp-busy');
        $('#createBtn').prop('disabled', false).text('Create Product');
    });

})();

</script>

</body>
</html>