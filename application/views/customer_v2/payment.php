<?php
/**
 * Rush / order payment (v2 design). Rendered by Customer::_payment_v2() for:
 *   kind 'draft' – a new order with a rush charge (from save_order)
 *   kind 'rush'  – making an existing order a rush order (from make_rush_order)
 *
 * Same Stripe flow as before (Payment Element + Link): the script asks $create for a client
 * secret, then stripe.confirmPayment() returns to $return, which records the payment.
 * The amount shown here is only for display; the server sets the amount it charges.
 *
 * @var string $kind, $heading, $lede, $project, $create, $return, $back, $back_label, $email, $stripe_key
 * @var array  $payload  sent to $create as items[0]
 * @var array  $lines    name, note, amount
 * @var float  $amount
 */
$base  = base_url();
$e     = function ($v) { return html_escape((string) $v); };
$money = function ($v) { return '$' . number_format((float) $v, 2); };
$data  = array('title' => $heading . ' | Printadors', 'page_css' => array('new-project', 'view-project', 'billing'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
<script src="https://js.stripe.com/v3/"></script>
</head>
<body class="dash">
<?php $this->load->view('google_analytics_body_tag'); ?>
<?php $this->load->view('customer_v2/partials/topnav'); ?>

<div class="main">
  <div class="np">

    <a href="<?php echo $e($back); ?>" class="np-back">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      <?php echo $e($back_label); ?>
    </a>

    <div class="np-layout v2-pay">
      <div class="np-main">
        <header class="np-head">
          <p class="np-preview-eyebrow">SECURE PAYMENT</p>
          <h1 class="vp-title"><?php echo $e($heading); ?></h1>
          <p class="np-lede"><?php echo $e($lede); ?></p>
        </header>

        <section class="np-block vp-feature-block" aria-labelledby="payTitle">
          <div class="v2-pay-head">
            <h2 id="payTitle">Payment details</h2>
            <span class="v2-pay-lock"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>Processed by Stripe</span>
          </div>

          <form id="payment-form" novalidate>
            <div id="link-authentication-element"></div>
            <div id="payment-element" class="v2-mt"></div>
            <div class="v2-pay-loading" id="payLoading" aria-live="polite">Loading secure payment form…</div>
            <div id="payment-message" class="v2-pay-msg" role="alert" hidden></div>
            <button type="submit" id="submit" class="np-btn np-btn-primary np-wide v2-mt" disabled>
              <span id="button-text">Pay <?php echo $money($amount); ?></span>
            </button>
            <p class="v2-sum-note">Your card details go straight to Stripe and are never stored by Printadors.</p>
          </form>
        </section>
      </div>

      <aside class="np-rail" aria-label="Payment summary">
        <div class="np-sum">
          <h2 class="np-sum-name"><?php echo $e($project !== '' ? $project : 'Your order'); ?></h2>
          <dl class="np-sum-stats">
            <?php foreach ($lines as $l) { ?>
              <div><dt><?php echo $e($l['name']); ?><?php if ($l['note'] !== '') { ?><small class="v2-line-note"><?php echo $e($l['note']); ?></small><?php } ?></dt><dd><?php echo $money($l['amount']); ?></dd></div>
            <?php } ?>
            <div class="total"><dt>Total due today</dt><dd><?php echo $money($amount); ?></dd></div>
          </dl>
          <a class="np-btn np-btn-ghost np-wide" href="<?php echo $e($back); ?>"><?php echo $e($back_label); ?></a>
        </div>
      </aside>
    </div>
  </div>
</div>

<script>
  window.PAYMENT_V2 = <?php echo json_encode(array(
    'key'     => $stripe_key,
    'create'  => $create,
    'return'  => $return,
    'email'   => $email,
    'payload' => $payload,
  ), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES); ?>;
</script>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('payment-page'))); ?>
</body>
</html>
