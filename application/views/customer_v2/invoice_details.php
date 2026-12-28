<?php
/**
 * Invoice (v2 design). Rendered by Customer::invoice_details() after the ownership check.
 *
 * @var object $invoice         invoices row
 * @var object $customer        customers row of the logged-in customer
 * @var bool   $subscribed      design work is included in the customer's plan (only rush fees are charged)
 * @var array  $lines           order_id, name, category, rush, price, rush_fee, total, files[] (pt_file_links)
 * @var array  $bill_to         address lines
 * @var string $payment_result  Stripe charge status when arriving from checkout ('' otherwise)
 * @var string $payment_error   Stripe failure message
 * @var bool   $from_checkout
 * @var string $number          (optional) invoice number shown, e.g. RUSH-12 for a rush payment
 * @var bool   $is_rush         (optional) rush-order payment made later (Customer::rush_invoice_details)
 */
$base  = base_url();
$money = function ($n) { return '$' . number_format((float) $n, 2); };
$num   = !empty($number) ? $number : 'INV-' . (int) $invoice->id;
$is_rush = !empty($is_rush);
$paid  = ((int) $invoice->payment_status === 1);
$total = (float) $invoice->grand_total;
$date  = !empty($invoice->date_added) ? pt_date($invoice->date_added) : '';
$name  = trim((isset($customer->first_name) ? $customer->first_name : '') . ' ' . (isset($customer->last_name) ? $customer->last_name : ''));
$method = !empty($invoice->payment_method) ? ucfirst($invoice->payment_method) : 'Card';

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$data = array('title' => $num . ' | Invoice | Printadors', 'page_css' => array('new-project', 'billing'));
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

    <?php if ($from_checkout) { ?>
      <a href="<?php echo $base; ?>customer/dashboard" class="np-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        Back to dashboard
      </a>
    <?php } else { ?>
      <a href="<?php echo $base; ?>customer/invoices" class="np-back">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
        Back to invoices
      </a>
    <?php } ?>

    <?php if ($payment_result === 'succeeded') { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span>Payment successful!</span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } elseif ($payment_result === 'failed') { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span>Your payment failed.<?php echo $payment_error ? ' ' . html_escape($payment_error) : ' Please try again.'; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } elseif ($payment_result === 'pending' || $payment_result === 'processing') { ?>
      <div class="v2-flash warn v2-flash-top" role="status"><span>Your payment is being processed. We will update you once it is complete.</span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <div class="np-layout v2-invoice">

      <div class="np-main">
        <header>
          <h1 class="bl-title"><?php echo $num; ?></h1>
          <div class="bl-meta">
            <span class="np-chip <?php echo $paid ? 'ready' : 'todo'; ?>"><?php echo $paid ? 'Paid' : 'Pending'; ?></span>
            <?php if ($date) { ?><span><span class="k">Issued</span> <?php echo $date; ?></span><?php } ?>
            <span><span class="k">Method</span> <?php echo html_escape($method); ?></span>
          </div>
        </header>

        <section class="bl-paper" aria-label="Invoice details">
          <div class="bl-parties">
            <div>
              <h3>From</h3>
              <p><b>Printadors LLC.</b><br>10701 Corporate Drive, Suite 378<br>Stafford, Texas 77477<br>info@printadors.com</p>
            </div>
            <div>
              <h3>Bill to</h3>
              <p><b><?php echo html_escape($name !== '' ? $name : 'Your account'); ?></b>
                <?php foreach ($bill_to as $l) { ?><br><?php echo html_escape($l); ?><?php } ?>
                <?php if (!empty($customer->email_id)) { ?><br><?php echo html_escape($customer->email_id); ?><?php } ?>
                <?php if (!empty($customer->phone_no)) { ?><br><?php echo html_escape($customer->phone_no); ?><?php } ?>
              </p>
            </div>
            <div>
              <h3>Details</h3>
              <p>Invoice <b><?php echo $num; ?></b>
                <?php if ($date) { ?><br>Date <?php echo $date; ?><?php } ?>
                <br><?php echo count($lines) === 1 ? '1 order' : count($lines) . ' orders'; ?>
              </p>
            </div>
          </div>

          <table class="bl-lines v2-inv-lines">
            <caption class="np-sr">Invoice lines</caption>
            <thead><tr><th scope="col">Description</th><th scope="col" class="num">Amount</th></tr></thead>
            <tbody>
              <?php if ($lines) { foreach ($lines as $l) { ?>
                <tr>
                  <td>
                    <a class="v2-inv-order" href="<?php echo $base; ?>customer/order_details?id=<?php echo $l['order_id']; ?>"><?php echo html_escape($l['name']); ?></a>
                    <span class="v2-inv-sub">
                      Order #<?php echo $l['order_id']; ?><?php echo $l['category'] !== '' ? ' · ' . html_escape($l['category']) : ''; ?>
                      <?php if ($subscribed) { ?> · Design included in your plan<?php } ?>
                      <?php if ($l['rush_fee'] > 0) { ?> · Rush fee <?php echo $money($l['rush_fee']); ?><?php } ?>
                    </span>
                    <?php if ($l['files']) { ?>
                      <span class="v2-inv-files">
                        <?php foreach ($l['files'] as $f) {
                          $href = $f['view'] !== '' ? $f['view'] : $f['download']; ?>
                          <a href="<?php echo html_escape($href); ?>" target="_blank" rel="noopener" title="<?php echo html_escape($f['name']); ?>">
                            <?php if ($f['is_image'] && $f['view'] !== '') { ?>
                              <img src="<?php echo html_escape($f['view']); ?>" alt="" loading="lazy">
                            <?php } else { ?>
                              <span class="v2-inv-ext"><?php echo html_escape(strtoupper(substr($f['ext'] !== '' ? $f['ext'] : 'file', 0, 4))); ?></span>
                            <?php } ?>
                            <span class="np-sr"><?php echo html_escape($f['name']); ?></span>
                          </a>
                        <?php } ?>
                      </span>
                    <?php } ?>
                  </td>
                  <td class="num"><?php echo $subscribed ? $money($l['rush_fee']) : $money($l['total']); ?></td>
                </tr>
              <?php } } else { ?>
                <tr><td><?php echo html_escape(!empty($invoice->order_name) ? $invoice->order_name : 'Order payment'); ?></td><td class="num"><?php echo $money($total); ?></td></tr>
              <?php } ?>
            </tbody>
          </table>

          <dl class="bl-totals">
            <?php if (!$subscribed && !$is_rush) { ?>
              <div><dt>Subtotal</dt><dd><?php echo $money($invoice->sub_total); ?></dd></div>
            <?php } ?>
            <div><dt>Rush order charges</dt><dd><?php echo $money($invoice->priority_total); ?></dd></div>
            <?php if ((float) $invoice->tax_total > 0) { ?>
              <div><dt>Tax</dt><dd><?php echo $money($invoice->tax_total); ?></dd></div>
            <?php } ?>
            <div><dt>Total</dt><dd><?php echo $money($total); ?></dd></div>
            <?php if ($paid) { ?>
              <div><dt>Amount paid</dt><dd>&minus;<?php echo $money($total); ?></dd></div>
            <?php } ?>
            <div class="total"><dt>Balance due</dt><dd><?php echo $money($paid ? 0 : $total); ?></dd></div>
          </dl>
        </section>
      </div>

      <aside class="np-rail" aria-label="Invoice summary">
        <div class="np-sum">
          <p class="bl-balance"><?php echo $money($total); ?></p>
          <p class="bl-balance-note"><?php echo $paid ? 'Paid in full' . ($date ? ' on ' . $date : '') . '. Nothing is due.' : 'Payment is being processed.'; ?></p>
          <div class="bl-actions">
            <button type="button" class="np-btn np-btn-primary" id="printBtn">Download PDF</button>
            <?php if (count($lines) === 1) { ?>
              <a class="np-btn np-btn-ghost" href="<?php echo $base; ?>customer/order_details?id=<?php echo $lines[0]['order_id']; ?>">View order</a>
            <?php } ?>
            <a class="np-btn np-btn-ghost" href="<?php echo $base; ?>customer/invoices">All invoices</a>
          </div>
          <ul class="bl-history">
            <li><h3>Payment</h3></li>
            <li>
              <span><?php echo html_escape($method); ?><small><?php echo $date ? $date : '—'; ?></small></span>
              <span class="amt"><?php echo $money($total); ?><span class="np-chip <?php echo $paid ? 'ready' : 'todo'; ?>"><?php echo $paid ? 'Succeeded' : 'Pending'; ?></span></span>
            </li>
            <?php if (!empty($invoice->payment_intent_id)) { ?>
              <li><small class="v2-inv-ref">Reference <?php echo html_escape($invoice->payment_intent_id); ?></small></li>
            <?php } ?>
          </ul>
        </div>
      </aside>

    </div>
  </div>
</div>

<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('invoice-details'))); ?>
</body>
</html>
