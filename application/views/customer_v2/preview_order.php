<?php
/**
 * Order review (v2 design, the mockup's "Review your order" step as a page).
 * Rendered by Customer::preview_order() → _preview_order_v2().
 *
 * The buttons go to the same places as before:
 *   subscriber        -> customer/save_order?id=…  (rush charge → Stripe checkout, otherwise the order is created)
 *   pay as you go     -> customer/save_pay_as_you_go_order?id=…  (creates a quotation request)
 *   edit              -> customer/manage_order?id=…  (the single-page new order form)
 *
 * @var int    $temp_id
 * @var string $project
 * @var bool   $ai_tool
 * @var bool   $want_print  "Do you want us to print?"
 * @var array  $items      name, category, outputs[], rush, rush_fee, dimensions, medium, style, orientation, due, description (safe HTML), files[]
 * @var bool   $subscribed
 * @var float  $rush_total
 * @var array  $submit     url, label, note
 */
$base  = base_url();
$e     = function ($v) { return html_escape((string) $v); };
$money = function ($v) { return '$' . number_format((float) $v, 2); };
$count = count($items);
$title = $project !== '' ? $project : 'Untitled project';

$data = array('title' => 'Review your order | Printadors', 'page_css' => array('new-project', 'view-project', 'lightbox', 'billing'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
</head>
<body class="dash">
<?php $this->load->view('google_analytics_body_tag'); ?>
<?php $this->load->view('customer_v2/partials/topnav'); ?>

<div class="main">
  <div class="np">

    <a href="<?php echo $e($edit_url); ?>" class="np-back">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      Back to editing
    </a>

    <div class="np-layout">
      <div class="np-main">

        <header class="np-head">
          <p class="np-preview-eyebrow">ORDER REVIEW</p>
          <h1 class="vp-title"><?php echo $e($title); ?></h1>
          <p class="np-lede">Check every detail before you <?php echo $subscribed ? 'submit' : 'send it for a quote'; ?>. To change anything, go back to editing. Nothing is lost.</p>
          <p class="np-preview-preferences v2-mt">
            <?php echo $count; ?> line item<?php echo $count === 1 ? '' : 's'; ?> · AI tools <?php echo $ai_tool ? 'allowed' : 'not allowed'; ?> · <?php echo !empty($want_print) ? 'Print by us' : 'No printing'; ?>
          </p>
        </header>

        <?php if (!$items) { ?>
          <section class="np-block"><p class="vp-no-files">This draft has no line items yet. <a href="<?php echo $e($edit_url); ?>">Add one</a>.</p></section>
        <?php } ?>

        <?php foreach ($items as $i => $it) { ?>
        <section class="np-block vp-feature-block v2-review-item" aria-labelledby="item<?php echo $i; ?>">
          <div class="v2-review-item-head">
            <div>
              <p class="vp-file-kicker">LINE ITEM <?php echo $i + 1; ?> OF <?php echo $count; ?></p>
              <h2 id="item<?php echo $i; ?>"><?php echo $e($it['name'] !== '' ? $it['name'] : 'Line item ' . ($i + 1)); ?></h2>
              <?php if ($it['category'] !== '') { ?><p class="np-lede"><?php echo $e($it['category']); ?></p><?php } ?>
            </div>
            <?php if ($it['rush']) { ?><span class="np-chip todo">Rush order</span><?php } ?>
          </div>

          <div class="np-preview-item">
            <dl>
              <div><dt>Output files</dt><dd><?php echo $it['outputs'] ? $e(implode(', ', $it['outputs'])) : '—'; ?></dd></div>
              <div><dt>Rush order</dt><dd><?php echo $it['rush'] ? 'Yes' : 'No'; ?></dd></div>
              <?php if ($it['dimensions'] !== '') { ?><div><dt>Width × height</dt><dd><?php echo $e($it['dimensions']); ?></dd></div><?php } ?>
              <?php if ($it['medium'] !== '') { ?><div><dt>Medium</dt><dd><?php echo $e($it['medium']); ?></dd></div><?php } ?>
              <?php if ($it['style'] !== '') { ?><div><dt>Style</dt><dd><?php echo $e($it['style']); ?></dd></div><?php } ?>
              <?php if ($it['orientation'] !== '') { ?><div><dt>Orientation</dt><dd><?php echo $e($it['orientation']); ?></dd></div><?php } ?>
              <?php if ($it['due'] !== '') { ?><div><dt>Due date</dt><dd><?php echo pt_date($it['due']); ?></dd></div><?php } ?>
              <?php if ($subscribed) { ?><div><dt>Rush order charge</dt><dd><?php echo $money($it['rush_fee']); ?></dd></div><?php } ?>
            </dl>
          </div>

          <?php if ($it['description'] !== '') { ?>
            <div class="v2-review-desc">
              <h3>Description</h3>
              <div class="vp-rich"><?php echo $it['description']; ?></div>
            </div>
          <?php } ?>

          <?php if ($it['files']) { ?>
            <div class="v2-review-files">
              <h3>Reference files</h3>
              <ul class="v2-ref-list">
                <?php foreach ($it['files'] as $f) { $file = $f['file']; ?>
                  <li>
                    <?php if ($file['is_image'] && $file['view']) { ?>
                      <button type="button" class="np-thumb v2-preview" data-src="<?php echo $e($file['view']); ?>" data-name="<?php echo $e($file['name']); ?>" data-desc="<?php echo $e($f['description']); ?>" aria-label="Preview <?php echo $e($file['name']); ?>"><img src="<?php echo $e($file['view']); ?>" alt="" loading="lazy"></button>
                    <?php } else { ?>
                      <span class="np-thumb" aria-hidden="true"><?php echo $e(strtoupper(substr($file['ext'] ?: 'file', 0, 4))); ?></span>
                    <?php } ?>
                    <div>
                      <b><?php echo $e($file['name']); ?></b>
                      <span><?php echo $f['description'] !== '' ? $e($f['description']) : 'No description'; ?></span>
                    </div>
                  </li>
                <?php } ?>
              </ul>
            </div>
          <?php } ?>
        </section>
        <?php } ?>
      </div>

      <aside class="np-rail" aria-label="Order summary">
        <div class="np-sum">
          <h2 class="np-sum-name"><?php echo $e($title); ?></h2>
          <dl class="np-sum-stats">
            <div><dt>Line items</dt><dd><?php echo $count; ?></dd></div>
            <div><dt>AI tools</dt><dd><?php echo $ai_tool ? 'Allowed' : 'Not allowed'; ?></dd></div>
            <div><dt>Print by us</dt><dd><?php echo !empty($want_print) ? 'Yes' : 'No'; ?></dd></div>
            <?php if ($subscribed) { ?>
              <div><dt>Design work</dt><dd>Included in plan</dd></div>
              <div class="total"><dt>Rush order total</dt><dd><?php echo $money($rush_total); ?></dd></div>
            <?php } else { ?>
              <div class="total"><dt>Price</dt><dd>Quoted by our team</dd></div>
            <?php } ?>
          </dl>
          <?php if ($items) { ?>
            <a class="np-btn np-btn-primary np-wide js-submit-order" href="<?php echo $e($submit['url']); ?>"><?php echo $e($submit['label']); ?></a>
          <?php } ?>
          <a class="np-btn np-btn-ghost np-wide" href="<?php echo $e($edit_url); ?>">Back to editing</a>
          <p class="v2-sum-note"><?php echo $e($submit['note']); ?></p>
        </div>
      </aside>
    </div>
  </div>
</div>

<?php if ($items) { ?>
<!-- Phone: the mockup's sticky bottom bar, so the button is always in reach. -->
<div class="np-bar">
  <div class="np-bar-text"><b><?php echo $count; ?> line item<?php echo $count === 1 ? '' : 's'; ?></b><span><?php echo $subscribed ? 'Rush order total ' . $money($rush_total) : 'Price quoted after review'; ?></span></div>
  <div class="np-bar-actions">
    <a class="np-btn np-btn-primary js-submit-order" href="<?php echo $e($submit['url']); ?>"><?php echo $e($submit['label']); ?></a>
  </div>
</div>
<?php } ?>

<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('lightbox', 'preview-order'))); ?>
</body>
</html>
