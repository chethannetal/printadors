<?php
/**
 * Subscription (v2 design). Rendered by Customer::_subscription_v2().
 *
 * @var bool        $subscribed
 * @var object|null $current               active subscription row
 * @var object|null $current_pkg           its package row
 * @var bool        $cancel_at_period_end  Stripe: cancellation requested
 * @var string      $renews_on             Y-m-d (end of current period)
 * @var int         $designer              selected number of designers
 * @var array       $designer_options
 * @var array|null  $coupon                code, valid, amount_off, percent_off
 * @var array       $plans                 id, name, description, period, price, final, current, features[name,on]
 * @var array       $payments              subscription_payment rows
 * @var string      $publishable_key, $checkout_email
 *
 * Actions use the existing handlers: customer/checkout (Stripe Checkout token),
 * customer/change_package/{id} and customer/cancel_package/{id} after
 * welcome/check_current_password, and welcome/validate_coupon.
 */
$base  = base_url();
$money = function ($n) { $n = (float) $n; return '$' . (floor($n) == $n ? number_format($n) : number_format($n, 2)); };
$unit  = function ($pkg) { return ($pkg && (int) $pkg->time_period === 12) ? 'year' : 'month'; };
$coupon_ok = $coupon && $coupon['valid'];

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$data = array('title' => 'Subscription | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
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
  <main class="np subscription-page">
    <header class="subscription-heading">
      <div>
        <p class="subscription-eyebrow">YOUR ACCOUNT</p>
        <h1 class="bl-h1">Subscription</h1>
        <p class="bl-lede">View your current package and choose the right fit as your business grows.</p>
      </div>
    </header>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo html_escape(!empty($message) ? $message : 'Saved.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo html_escape(!empty($message) ? $message : 'Something went wrong. Please try again.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <section class="subscription-current" aria-labelledby="currentPlanTitle">
      <?php if ($subscribed && $current) { ?>
        <div class="subscription-current-main">
          <span class="subscription-plan-icon" aria-hidden="true">✦</span>
          <div>
            <p class="subscription-eyebrow">CURRENT PACKAGE
              <?php if ($cancel_at_period_end) { ?>
                <span class="subscription-status is-canceled">Cancels <?php echo $renews_on ? pt_date($renews_on) : 'at period end'; ?></span>
              <?php } else { ?>
                <span class="subscription-status">Active</span>
              <?php } ?>
            </p>
            <h2 id="currentPlanTitle"><?php echo html_escape($current->package_name ? $current->package_name : 'Subscription'); ?></h2>
            <p><?php echo $current_pkg ? (int) $current_pkg->no_of_designer . ' ' . ((int) $current_pkg->no_of_designer === 1 ? 'designer' : 'designers') . ' · billed every ' . $unit($current_pkg) : 'Subscription package'; ?></p>
          </div>
        </div>
        <div class="subscription-current-side">
          <div class="subscription-current-price">
            <strong><?php echo $money($current->package_price); ?></strong><span>/ <?php echo $unit($current_pkg); ?></span>
          </div>
          <?php if (!$cancel_at_period_end) { ?>
            <button type="button" class="np-btn np-btn-ghost np-sm subscription-cancel" id="cancelSubscription"
              data-package="<?php echo (int) $current->package_id; ?>" data-name="<?php echo html_escape($current->package_name); ?>">Cancel subscription</button>
          <?php } ?>
        </div>
        <dl class="subscription-details">
          <div><dt>Billing cycle</dt><dd><?php echo $unit($current_pkg) === 'year' ? 'Yearly' : 'Monthly'; ?></dd></div>
          <div><dt>Subscribed on</dt><dd><?php echo !empty($current->start_date) ? pt_date($current->start_date) : '—'; ?></dd></div>
          <div><dt><?php echo $cancel_at_period_end ? 'Ends on' : 'Next renewal'; ?></dt><dd><?php echo $renews_on ? pt_date($renews_on) : '—'; ?></dd></div>
          <?php /* Coupons are not shown. */ if (false) { ?><div><dt>Coupon</dt><dd><?php echo html_escape($current->coupon_code); ?></dd></div><?php } ?>
        </dl>
        <?php if ($cancel_at_period_end) { ?>
          <p class="v2-sub-note">As you requested, this subscription will be cancelled at the end of the current period<?php echo $renews_on ? ', on ' . pt_date($renews_on) : ''; ?>. You can keep ordering until then.</p>
        <?php } ?>
      <?php } else { ?>
        <div class="subscription-current-main">
          <span class="subscription-plan-icon" aria-hidden="true">✦</span>
          <div>
            <p class="subscription-eyebrow">CURRENT PACKAGE <span class="subscription-status is-canceled">No subscription</span></p>
            <h2 id="currentPlanTitle">No plan yet</h2>
            <p>Choose a monthly or annual plan below to place new orders. Your existing orders, quotations and invoices stay available.</p>
          </div>
        </div>
      <?php } ?>
    </section>

    <div class="subscription-plans-heading">
      <div>
        <h2><?php echo $subscribed ? 'Change package' : 'Choose a package'; ?></h2>
        <p>Pick how many designers work on your tasks at the same time.</p>
      </div>
    </div>

    <div class="v2-sub-tools">
      <?php if (count($designer_options) > 1) { ?>
      <nav class="od-pills" aria-label="Number of designers">
        <?php foreach ($designer_options as $n) {
          $q = array('designer' => $n);
          if ($coupon_ok) { $q['coupon'] = $coupon['code']; } ?>
          <a class="od-pill" href="<?php echo $base; ?>customer/upgrade_package?<?php echo html_escape(http_build_query($q)); ?>" aria-pressed="<?php echo $n === $designer ? 'true' : 'false'; ?>"<?php echo $n === $designer ? ' aria-current="page"' : ''; ?>>
            <?php echo $n; ?> <?php echo $n === 1 ? 'designer' : 'designers'; ?>
          </a>
        <?php } ?>
      </nav>
      <?php } else { ?><span></span><?php } ?>

      <?php /* Coupon entry is hidden (not offered on this page). */ if (false) { ?>
        <form class="v2-coupon" id="couponForm" novalidate>
          <label class="np-sr" for="couponCode">Coupon code</label>
          <input type="text" id="couponCode" class="np-control" placeholder="Coupon code" autocomplete="off" maxlength="40"
            value="<?php echo $coupon ? html_escape($coupon['code']) : ''; ?>"<?php echo $coupon_ok ? ' readonly' : ''; ?>>
          <?php if ($coupon_ok) { ?>
            <button type="button" class="np-btn np-btn-ghost" id="couponRemove">Remove</button>
          <?php } else { ?>
            <button type="submit" class="np-btn np-btn-ghost" id="couponApply">Apply</button>
          <?php } ?>
          <p class="v2-coupon-msg<?php echo $coupon && !$coupon_ok ? ' bad' : ($coupon_ok ? ' ok' : ''); ?>" id="couponMsg" role="status">
            <?php if ($coupon_ok) { ?>Coupon <?php echo html_escape($coupon['code']); ?> applied: <?php echo $coupon['percent_off'] ? rtrim(rtrim(number_format($coupon['percent_off'], 2), '0'), '.') . '% off' : $money($coupon['amount_off']) . ' off'; ?>.<?php } elseif ($coupon) { ?>That coupon code is not valid.<?php } ?>
          </p>
        </form>
      <?php } ?>
    </div>

    <?php if ($plans) { ?>
      <section class="subscription-plans v2-plans-<?php echo count($plans); ?>" id="subscriptionPlans" aria-label="Available subscription packages">
        <?php foreach ($plans as $i => $p) {
          $featured = (!$p['current'] && $p['period'] === 'year'); ?>
          <article class="subscription-plan<?php echo $p['current'] ? ' is-current' : ''; ?><?php echo $featured ? ' is-featured' : ''; ?>">
            <?php if ($featured) { ?><span class="subscription-popular">BEST VALUE</span><?php } ?>
            <div class="subscription-plan-top">
              <span class="subscription-plan-number"><?php echo $p['period'] === 'year' ? 'YEARLY' : 'MONTHLY'; ?></span>
              <?php if ($p['current']) { ?><span class="subscription-plan-current">Your plan</span><?php } ?>
            </div>
            <h3><?php echo html_escape($p['name']); ?></h3>
            <p class="subscription-plan-description"><?php echo $p['description'] !== '' ? html_escape($p['description']) : ($p['period'] === 'year' ? 'Billed once a year (1 month off).' : 'Billed every month. Cancel any time.'); ?></p>
            <p class="subscription-plan-price">
              <?php if ($p['final'] < $p['price']) { ?><s class="v2-was"><?php echo $money($p['price']); ?></s><?php } ?>
              <strong><?php echo $money($p['final']); ?></strong><span>/ <?php echo $p['period']; ?></span>
            </p>
            <ul>
              <?php foreach ($p['features'] as $f) { ?>
                <li class="<?php echo $f['on'] ? '' : 'v2-off'; ?>"><span aria-hidden="true"><?php echo $f['on'] ? '✓' : '–'; ?></span><?php echo html_escape($f['name']); ?><?php echo $f['on'] ? '' : '<span class="np-sr"> (not included)</span>'; ?></li>
              <?php } ?>
            </ul>
            <?php if ($p['current']) { ?>
              <button type="button" class="np-btn np-btn-ghost" disabled aria-current="true">Current package</button>
            <?php } elseif ($subscribed) { ?>
              <button type="button" class="np-btn <?php echo $featured ? 'np-btn-primary' : 'np-btn-ghost'; ?>" data-change-package="<?php echo $p['id']; ?>"
                data-name="<?php echo html_escape($p['name'] . ' (' . ($p['period'] === 'year' ? 'yearly' : 'monthly') . ')'); ?>" data-price="<?php echo html_escape($money($p['price']) . ' per ' . $p['period']); ?>">Change to this package</button>
            <?php } else { ?>
              <form method="post" action="<?php echo $base; ?>customer/checkout" class="v2-checkout-form">
                <input type="hidden" name="package_name" value="<?php echo html_escape($p['name']); ?>">
                <input type="hidden" name="package_id" value="<?php echo $p['id']; ?>">
                <input type="hidden" name="amount" value="<?php echo html_escape($p['price']); ?>">
                <input type="hidden" name="coupon" value="<?php echo $coupon_ok ? html_escape($coupon['code']) : ''; ?>">
                <input type="hidden" name="stripeToken" value="">
                <input type="hidden" name="stripeEmail" value="">
                <button type="button" class="np-btn <?php echo $featured ? 'np-btn-primary' : 'np-btn-ghost'; ?>" data-subscribe
                  data-amount="<?php echo (int) round($p['final'] * 100); ?>" data-label="<?php echo html_escape($p['name'] . ' · ' . $money($p['final']) . ' / ' . $p['period']); ?>">Subscribe</button>
              </form>
            <?php } ?>
          </article>
        <?php } ?>
      </section>
    <?php } else { ?>
      <div class="bl-notfound"><strong>No packages for this team size</strong>Choose a different number of designers.</div>
    <?php } ?>

    <div class="bl-head">
      <div>
        <h2>Subscription payments</h2>
        <p>Every payment for your subscription.</p>
      </div>
      <a href="<?php echo $base; ?>customer/invoices" class="np-btn np-btn-ghost np-sm">Order invoices</a>
    </div>
    <section class="od-card" aria-label="Subscription payments">
      <div class="od-scroll">
        <table class="od-table">
          <caption class="np-sr">Subscription payments</caption>
          <thead><tr>
            <th scope="col"><span class="v2-th">Package</span></th>
            <th scope="col"><span class="v2-th">Date</span></th>
            <th scope="col"><span class="v2-th">Paid until</span></th>
            <th scope="col" class="num"><span class="v2-th">Amount</span></th>
          </tr></thead>
          <tbody id="payBody">
            <?php if ($payments) { foreach (array_reverse($payments) as $pay) { ?>
              <tr data-pay>
                <td data-label="Package" class="od-main"><span class="od-name"><?php echo html_escape($pay->package_name ? $pay->package_name : 'Subscription'); ?></span>
                  <?php if (false) { /* Coupons are not shown. */ ?><span class="od-cats">Coupon <?php echo html_escape($pay->coupon_code); ?></span><?php } ?></td>
                <td data-label="Date"><?php echo !empty($pay->date_added) ? pt_date($pay->date_added) : '—'; ?></td>
                <td data-label="Paid until"><?php echo !empty($pay->current_period_end) ? pt_date($pay->current_period_end) : '—'; ?></td>
                <td data-label="Amount" class="num"><?php echo '$' . number_format((float) $pay->amount, 2); ?></td>
              </tr>
            <?php } } else { ?>
              <tr class="od-empty"><td colspan="4"><strong>No subscription payments yet</strong>Payments appear here after you subscribe.</td></tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <?php if ($payments) { ?>
      <div class="od-foot" id="payFoot">
        <p class="od-summary" id="paySummary" aria-live="polite"></p>
        <div class="od-size">
          <label for="paySize">Rows per page</label>
          <select id="paySize" class="np-control">
            <option value="10">10</option><option value="25">25</option><option value="50">50</option>
          </select>
        </div>
        <nav class="od-pager" id="payPager" aria-label="Payments pagination"></nav>
      </div>
      <?php } ?>
    </section>
  </main>
</div>

<!-- Password confirmation for change / cancel (welcome/check_current_password, as before) -->
<dialog class="bl-dialog" id="confirmDialog" aria-labelledby="confirmTitle">
  <form id="confirmForm" novalidate>
    <h3 id="confirmTitle">Change your package?</h3>
    <p id="confirmText"></p>
    <div class="np-field v2-dialog-field">
      <label class="np-label" for="confirmPassword">Password</label>
      <input type="password" id="confirmPassword" class="np-control" autocomplete="current-password">
      <p class="np-err" id="confirmError" role="alert"></p>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-dialog id="confirmCancel">Keep current package</button>
      <button type="submit" class="np-btn np-btn-primary" id="confirmSubmit">Confirm</button>
    </div>
  </form>
</dialog>

<script>
  window.SUBSCRIPTION_V2 = {
    base: <?php echo json_encode($base); ?>,
    designer: <?php echo (int) $designer; ?>,
    stripeKey: <?php echo json_encode((string) $publishable_key); ?>,
    email: <?php echo json_encode((string) $checkout_email); ?>
  };
</script>
<?php if (!$subscribed) { ?><script src="https://checkout.stripe.com/checkout.js"></script><?php } ?>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('subscription-page'))); ?>
</body>
</html>
