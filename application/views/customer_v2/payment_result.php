<?php
/**
 * Payment result after paying for a new order (v2 design). Rendered by Customer::payment_result().
 * Previous page: views/payment_notification.php (welcome/payment_notification).
 *
 * @var string      $state       succeeded | processing | failed | unknown
 * @var string      $message     Stripe failure message (failed only)
 * @var object|null $invoice     invoices row (succeeded only)
 * @var array       $orders      orders created by this payment: id, name, type, rush, rush_fee, due, waiting
 * @var array|null  $draft       id, name of the draft still waiting (processing / failed)
 * @var bool        $subscribed
 */
$base  = base_url();
$e     = function ($v) { return html_escape((string) $v); };
$money = function ($v) { return '$' . number_format((float) $v, 2); };
$data  = array('page_css' => array('new-project', 'view-project', 'billing'));

$paid_total = $invoice ? (float) $invoice->grand_total : 0;
$rush_count = count(array_filter($orders, function ($o) { return $o['rush']; }));
$method = ($invoice && !empty($invoice->payment_method)) ? ucwords(str_replace('_', ' ', $invoice->payment_method)) : 'Card';
$draft_name = $draft && $draft['name'] !== '' ? $draft['name'] : 'your order';

$copy = array(
  'succeeded'  => array('PAYMENT RECEIVED', 'Payment successful', count($orders) === 1 ? 'Thank you! Your order has been placed and is waiting for a designer.' : 'Thank you! Your orders have been placed and are waiting for a designer.'),
  'processing' => array('PAYMENT PROCESSING', 'Your payment is being processed', 'Some payment methods take a little while to confirm. We create ' . $draft_name . ' as soon as the payment clears and email you when it is placed. You don’t need to pay again.'),
  'failed'     => array('PAYMENT FAILED', 'Your payment didn’t go through', 'No money was taken and ' . $draft_name . ' has not been placed yet. Your details are saved, so you can try again.'),
  'unknown'    => array('PAYMENT STATUS', 'We couldn’t confirm this payment', 'If you completed the payment, your order appears in your orders list in a few minutes. If it doesn’t, check your saved drafts or contact us.'),
);
list($eyebrow, $heading, $lede) = $copy[$state];
$icon = array(
  'succeeded'  => '<path d="M5 12.5l4.5 4.5L19 7"/>',
  'processing' => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
  'failed'     => '<path d="M7 7l10 10M17 7L7 17"/>',
  'unknown'    => '<circle cx="12" cy="12" r="8.5"/><path d="M12 8v5"/><path d="M12 16.2h.01"/>',
);
$drafts_url = $base . 'customer/' . ($subscribed ? 'unpaid_orders' : 'quotation');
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
    <div class="np-layout v2-result v2-result-<?php echo $e($state); ?>">
      <div class="np-main">

        <section class="np-block v2-result-hero" aria-labelledby="resultTitle">
          <span class="v2-result-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><?php echo $icon[$state]; ?></svg></span>
          <p class="np-preview-eyebrow"><?php echo $eyebrow; ?></p>
          <h1 class="vp-title" id="resultTitle"><?php echo $heading; ?></h1>
          <p class="np-lede"><?php echo $e($lede); ?></p>
          <?php if ($state === 'failed' && $message !== '') { ?>
            <div class="v2-flash bad v2-mt" role="alert"><span><?php echo $e($message); ?></span></div>
          <?php } ?>
          <div class="v2-result-actions">
            <?php if ($state === 'succeeded') { ?>
              <a class="np-btn np-btn-primary" href="<?php echo $base; ?>customer/<?php echo count($orders) === 1 ? 'order_details?id=' . $orders[0]['id'] : 'pending_orders'; ?>"><?php echo count($orders) === 1 ? 'View order' : 'View orders'; ?></a>
              <a class="np-btn np-btn-ghost" href="<?php echo $base; ?>customer/invoice_details?id=<?php echo (int) $invoice->id; ?>">View invoice</a>
              <a class="np-btn np-btn-ghost" href="<?php echo $base; ?>customer/manage_order">Start another project</a>
            <?php } elseif ($state === 'failed') { ?>
              <?php if ($draft) { ?><a class="np-btn np-btn-primary" href="<?php echo $base; ?>customer/preview_order?id=<?php echo (int) $draft['id']; ?>">Try again</a><?php } ?>
              <a class="np-btn np-btn-ghost" href="<?php echo $drafts_url; ?>">Saved drafts</a>
            <?php } elseif ($state === 'processing') { ?>
              <a class="np-btn np-btn-primary" href="<?php echo $base; ?>customer/pending_orders">Go to orders</a>
              <a class="np-btn np-btn-ghost" href="<?php echo $base; ?>customer/dashboard">Dashboard</a>
            <?php } else { ?>
              <a class="np-btn np-btn-primary" href="<?php echo $base; ?>customer/pending_orders">Go to orders</a>
              <a class="np-btn np-btn-ghost" href="<?php echo $drafts_url; ?>">Saved drafts</a>
            <?php } ?>
          </div>
        </section>

        <?php if ($orders) { ?>
          <section class="np-block" aria-labelledby="ordersTitle">
            <h2 id="ordersTitle"><?php echo count($orders) === 1 ? 'Your order' : 'Your orders'; ?></h2>
            <p class="np-lede">We’ve emailed you a confirmation. You can follow each order’s progress from your orders list.</p>
            <ul class="v2-result-list">
              <?php foreach ($orders as $o) { ?>
                <li>
                  <a class="v2-result-order" href="<?php echo $base; ?>customer/order_details?id=<?php echo $o['id']; ?>">
                    <span class="v2-result-name"><?php echo $e($o['name']); ?></span>
                    <span class="v2-result-sub">Order #<?php echo $o['id']; ?><?php echo $o['type'] !== '' ? ' · ' . $e($o['type']) : ''; ?><?php echo $o['due'] ? ' · Due ' . pt_date($o['due']) : ''; ?></span>
                  </a>
                  <span class="v2-result-chips">
                    <?php if ($o['rush']) { ?><span class="np-chip vp-chip">Rush<?php echo $o['rush_fee'] > 0 ? ' ' . $money($o['rush_fee']) : ''; ?></span><?php } ?>
                    <?php if ($o['waiting']) { ?><span class="np-chip todo">Waiting for designer</span><?php } ?>
                  </span>
                </li>
              <?php } ?>
            </ul>
          </section>
        <?php } ?>
      </div>

      <?php if ($state === 'succeeded') { ?>
        <aside class="np-rail" aria-label="Payment summary">
          <div class="np-sum">
            <p class="bl-balance"><?php echo $money($paid_total); ?></p>
            <p class="bl-balance-note">Paid<?php echo !empty($invoice->date_added) ? ' on ' . pt_date($invoice->date_added) : ''; ?></p>
            <dl class="np-sum-stats">
              <div><dt>Invoice</dt><dd>INV-<?php echo (int) $invoice->id; ?></dd></div>
              <div><dt>Orders placed</dt><dd><?php echo count($orders); ?></dd></div>
              <?php if ($rush_count) { ?><div><dt>Rush orders</dt><dd><?php echo $rush_count; ?></dd></div><?php } ?>
              <?php if ((float) $invoice->priority_total > 0) { ?><div><dt>Rush order charges</dt><dd><?php echo $money($invoice->priority_total); ?></dd></div><?php } ?>
              <div><dt>Method</dt><dd><?php echo $e($method); ?></dd></div>
              <div class="total"><dt>Amount paid</dt><dd><?php echo $money($paid_total); ?></dd></div>
            </dl>
            <?php if ($subscribed) { ?><p class="v2-sum-note">Design work is included in your plan. You paid for the faster turnaround only.</p><?php } ?>
            <a class="np-btn np-btn-ghost np-wide" href="<?php echo $base; ?>customer/invoice_details?id=<?php echo (int) $invoice->id; ?>&amp;print=1">Download invoice</a>
          </div>
        </aside>
      <?php } ?>
    </div>
  </div>
</div>

<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array())); ?>
</body>
</html>
