<?php
/**
 * Choose your plan (v2 design) — customer/register_type, for signed-in customers without a plan.
 * Rendered by Customer::_register_type_v2(). Previous design: customernew/register_type.
 *
 * @var array  $plans       id, name, type (application|shopify), cycle (monthly|annual), designers,
 *                          price, intro (first month at $intro), first (first payment), save, features[name,on]
 * @var array  $designers   type => available numbers of designers
 * @var string $plan_type, $billing   starting selection
 * @var int    $designer
 * @var float  $intro       first payment of a monthly plan for a first plan
 * @var bool   $gets_intro
 * @var bool   $activating  a plan was just paid; waiting for Stripe's confirmation
 * @var string $publishable_key, $checkout_email, $customer_name
 * @var float  $store_setup_fee  optional one-time Shopify store setup add-on (Shopify plans), charged in Customer::checkout
 *
 * Subscribe: Stripe Checkout token → POST customer/checkout (package and price are taken from the database there).
 * Pay-as-you-go is no longer offered.
 */
$base  = base_url();
$h     = function ($s) { return html_escape((string) $s); };
$money = function ($n) { $n = (float) $n; return '$' . (floor($n) == $n ? number_format($n) : number_format($n, 2)); };
$labels = array('application' => 'Application', 'shopify' => 'Shopify');

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$has_type = array('application' => false, 'shopify' => false);
foreach ($plans as $pl) { $has_type[$pl['type']] = true; }

$data = array('title' => 'Choose your plan | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
</head>
<body class="dash">
<?php $this->load->view('google_analytics_body_tag'); ?>

<?php /* Without a plan the other pages lead back here, so the header only offers logging out. */ ?>
<header class="topnav rt-topnav">
  <div class="topnav-inner">
    <a class="brand" href="<?php echo $base; ?>customer/register_type" aria-label="Printadors">
      <img class="brand-img" src="<?php echo $base; ?>assets/customernew/imgs/logo/logo-black.png" alt="Printadors">
    </a>
    <div class="top-actions">
      <a href="<?php echo $base; ?>logout" class="np-btn np-btn-ghost np-sm" data-confirm-logout>Log out</a>
    </div>
  </div>
</header>

<div class="main">
  <main class="np subscription-page rt-page">
    <header class="subscription-heading">
      <div>
        <p class="subscription-eyebrow"><?php echo $customer_name !== '' ? 'WELCOME, ' . $h(function_exists('mb_strtoupper') ? mb_strtoupper($customer_name) : strtoupper($customer_name)) : 'WELCOME'; ?></p>
        <h1 class="bl-h1">Choose your plan</h1>
        <p class="bl-lede">Pick a subscription to start placing orders with your design team.</p>
      </div>
    </header>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo $h(!empty($message) ? $message : 'Saved.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo $h(!empty($message) ? $message : 'Something went wrong. Please try again.'); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <?php if ($activating) { ?>
      <section class="subscription-current rt-activating" aria-labelledby="rtActivatingTitle" id="rtActivating">
        <div class="subscription-current-main">
          <span class="subscription-plan-icon" aria-hidden="true">✦</span>
          <div>
            <p class="subscription-eyebrow">PAYMENT RECEIVED <span class="subscription-status">Activating</span></p>
            <h2 id="rtActivatingTitle">We're switching on your plan</h2>
            <p>Stripe is confirming your payment. This usually takes a few seconds, and this page will move on by itself.</p>
          </div>
        </div>
        <div class="subscription-current-side">
          <a href="<?php echo $base; ?>customer/register_type" class="np-btn np-btn-primary np-sm">Check again</a>
        </div>
      </section>
    <?php } else { ?>

    <section class="rt-controls" aria-label="Plan options">
      <?php if ($has_type['application'] && $has_type['shopify']) { ?>
      <fieldset class="rt-group">
        <legend>Subscription</legend>
        <div class="np-seg">
          <?php foreach (array('application', 'shopify') as $t) { ?>
            <label><input type="radio" name="rt_type" value="<?php echo $t; ?>"<?php echo $plan_type === $t ? ' checked' : ''; ?>><span><?php echo $labels[$t]; ?></span></label>
          <?php } ?>
        </div>
      </fieldset>
      <?php } else { ?>
        <input type="radio" name="rt_type" value="<?php echo $plan_type; ?>" checked hidden>
      <?php } ?>

      <fieldset class="rt-group">
        <legend>Billing</legend>
        <div class="np-seg">
          <label><input type="radio" name="rt_billing" value="monthly"<?php echo $billing === 'monthly' ? ' checked' : ''; ?>><span>Monthly</span></label>
          <label><input type="radio" name="rt_billing" value="annual"<?php echo $billing === 'annual' ? ' checked' : ''; ?>><span>Annual <em class="rt-tag">Save</em></span></label>
        </div>
      </fieldset>

      <?php if (count($designers['application']) > 1) { ?>
      <fieldset class="rt-group" id="rtDesignerGroup"<?php echo $plan_type === 'shopify' ? ' hidden' : ''; ?>>
        <legend>Designers</legend>
        <div class="np-seg">
          <?php foreach ($designers['application'] as $n) { ?>
            <label><input type="radio" name="rt_designer" value="<?php echo $n; ?>"<?php echo $designer === $n ? ' checked' : ''; ?>><span><?php echo $n; ?></span></label>
          <?php } ?>
        </div>
      </fieldset>
      <?php } elseif ($designers['application']) { ?>
        <input type="radio" name="rt_designer" value="<?php echo (int) $designers['application'][0]; ?>" checked hidden>
      <?php } ?>
    </section>

    <?php if ($gets_intro) { ?>
      <p class="rt-offer"><strong>New customer offer:</strong> your first month on any monthly plan is <?php echo $money($intro); ?>. From your next renewal you pay the regular plan price.</p>
    <?php } ?>

    <?php if ($plans) { ?>
    <section class="subscription-plans" id="rtPlans" aria-live="polite" aria-label="Available plans">
      <?php foreach ($plans as $pl) {
        $is_month = ($pl['cycle'] === 'monthly');
        $show = ($pl['type'] === $plan_type && $pl['cycle'] === $billing && ($pl['type'] === 'shopify' || $pl['designers'] === $designer));
        $unit = $is_month ? 'month' : 'year';
        if ($pl['intro']) {
          $then = 'Then ' . $money($pl['price']) . '/month from your next renewal.';
          $label = $pl['name'] . ' · ' . $money($pl['first']) . ' first month, then ' . $money($pl['price']) . '/month';
        } else {
          $then = $is_month ? 'Billed every month. Cancel any time.' : 'Billed once a year.' . ($pl['save'] > 0 ? ' Save ' . $money($pl['save']) . ' a year vs monthly.' : '');
          $label = $pl['name'] . ' · ' . $money($pl['first']) . ' / ' . $unit;
        } ?>
        <article class="subscription-plan<?php echo !$is_month ? ' is-featured' : ''; ?>" data-type="<?php echo $pl['type']; ?>" data-cycle="<?php echo $pl['cycle']; ?>" data-designers="<?php echo $pl['designers']; ?>"<?php echo $show ? '' : ' hidden'; ?>>
          <?php if (!$is_month && $pl['save'] > 0) { ?><span class="subscription-popular">BEST VALUE</span><?php } ?>
          <div class="subscription-plan-top">
            <span class="subscription-plan-number"><?php echo strtoupper($labels[$pl['type']]); ?> · <?php echo $is_month ? 'MONTHLY' : 'ANNUAL'; ?></span>
          </div>
          <h3><?php echo $h($pl['name']); ?></h3>
          <p class="subscription-plan-description"><?php echo $pl['designers']; ?> <?php echo $pl['designers'] === 1 ? 'designer' : 'designers'; ?> working on your tasks</p>
          <p class="subscription-plan-price">
            <strong><?php echo $money($pl['first']); ?></strong><span><?php echo $pl['intro'] ? 'first month' : '/ ' . $unit; ?></span>
          </p>
          <p class="rt-then"><?php echo $h($then); ?></p>
          <?php /* Only what the plan includes (one plan is shown at a time, so there is nothing to compare side by side). */ ?>
          <ul>
            <?php foreach ($pl['features'] as $f) { if (!$f['on']) { continue; } ?>
              <li><span aria-hidden="true">✓</span><?php echo $h($f['name']); ?></li>
            <?php } ?>
          </ul>
          <form method="post" action="<?php echo $base; ?>customer/checkout" class="v2-checkout-form">
            <?php if ($pl['type'] === 'shopify' && $store_setup_fee > 0) { ?>
              <label class="rt-addon">
                <input type="checkbox" name="store_setup" value="1" data-addon="<?php echo (int) round($store_setup_fee * 100); ?>">
                <span class="rt-addon-text">
                  <b>Add Shopify store setup <em>+<?php echo $money($store_setup_fee); ?></em></b>
                  <small>One-time charge. Our team sets up your Shopify store for you.</small>
                </span>
              </label>
              <p class="rt-due">Due today <b data-due><?php echo $money($pl['first']); ?></b></p>
            <?php } ?>
            <input type="hidden" name="package_name" value="<?php echo $h($pl['name']); ?>">
            <input type="hidden" name="package_id" value="<?php echo $pl['id']; ?>">
            <input type="hidden" name="amount" value="<?php echo $h($pl['price']); ?>">
            <input type="hidden" name="coupon" value="">
            <input type="hidden" name="stripeToken" value="">
            <input type="hidden" name="stripeEmail" value="">
            <button type="button" class="np-btn <?php echo !$is_month ? 'np-btn-primary' : 'np-btn-ghost'; ?>" data-subscribe
              data-amount="<?php echo (int) round($pl['first'] * 100); ?>" data-label="<?php echo $h($label); ?>">Subscribe</button>
          </form>
        </article>
      <?php } ?>
    </section>
    <div class="bl-notfound" id="rtEmpty" hidden><strong>No plan for this choice yet</strong><span id="rtEmptyText">Try a different billing cycle or number of designers.</span></div>
    <?php } else { ?>
      <div class="bl-notfound"><strong>No plans available right now</strong>Please contact us and we'll set up your account.</div>
    <?php } ?>

    <p class="rt-note">Prices in USD. <?php echo $gets_intro ? 'Monthly plans: first payment ' . $money($intro) . ', then the plan price. ' : ''; ?>Annual plans are charged the full annual price up front. Payments are processed securely by Stripe. You can change or cancel your plan later on the Subscription page.</p>
    <?php } ?>
  </main>
</div>

<script>
  window.REGISTER_TYPE_V2 = {
    base: <?php echo json_encode($base); ?>,
    stripeKey: <?php echo json_encode((string) $publishable_key); ?>,
    email: <?php echo json_encode((string) $checkout_email); ?>,
    activating: <?php echo $activating ? 'true' : 'false'; ?>,
    labels: <?php echo json_encode($labels); ?>
  };
</script>
<?php if (!$activating && $plans) { ?><script src="https://checkout.stripe.com/checkout.js"></script><?php } ?>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('register-type'))); ?>
</body>
</html>
