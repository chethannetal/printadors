<?php
/**
 * Signup: package step (loaded into register.php by welcome/get_view_ajax).
 *
 * @var int    $no_of_designer   designers for Application plans (1–4)
 * @var string $coupon_code
 * @var string $plan_type        'application' | 'shopify'
 * @var string $billing          'monthly' | 'annual'
 * @var string $email, $stripe_publishable_key, $stripe_secret_key
 *
 * Pay-as-you-go is no longer offered. Monthly plans: the first payment is the introductory
 * amount (system variable monthly_first_payment, $50 when not set), then the plan price.
 * Annual plans: full price from the first payment. Auth::register charges the same way;
 * the amounts here are what the customer sees.
 * Choosing a plan opens Stripe Checkout (checkout.js) and posts the form to auth/register,
 * as before; register.php copies the chosen package into the hidden fields below.
 * Shopify plans offer an optional one-time "Shopify store setup" add-on (config/shopify_addon.php):
 * each Shopify card has two Stripe buttons (plan only / plan + setup) and the checkbox shows one;
 * the button clicked sets the hidden store_setup field that Auth::register reads.
 */
$no_of_designer = max(1, min(4, (int) (isset($no_of_designer) ? $no_of_designer : 1)));
$coupon_code    = isset($coupon_code) ? strtoupper(preg_replace('/\s+/', '', (string) $coupon_code)) : '';
$plan_type      = (isset($plan_type) && $plan_type === 'shopify') ? 'shopify' : 'application';
$billing        = (isset($billing) && $billing === 'annual') ? 'annual' : 'monthly';
$h = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$money = function ($v) { $v = round((float) $v, 2); return '$' . (floor($v) == $v ? number_format($v) : number_format($v, 2)); };

$intro = $this->aauth->get_system_var('monthly_first_payment');
$intro = (is_numeric($intro) && $intro > 0) ? (float) $intro : 50.0;

// The customer's coupon (checked once, not once per price cell as before).
$coupon = null;
if ($coupon_code !== '' && !empty($stripe_secret_key)) {
  try {
    \Stripe\Stripe::setApiVersion('2020-03-02');
    \Stripe\Stripe::setApiKey("$stripe_secret_key");
    $c = \Stripe\Coupon::retrieve($coupon_code);
    if (!empty($c->valid)) { $coupon = $c; }
  } catch (\Exception $e) {
    $coupon = null;
  }
}
$apply_coupon = function ($amount) use ($coupon) {
  if (!$coupon) { return $amount; }
  if (!empty($coupon->amount_off)) { $amount -= $coupon->amount_off / 100; }
  if (!empty($coupon->percent_off)) { $amount -= $amount * $coupon->percent_off / 100; }
  return max(0, round($amount, 2));
};

// Application plans follow the designer count; Shopify plans are listed as they are.
$rows = $this->db->where('status', 'active')->where_in('time_period', array(1, 12))
                 ->order_by('time_period', 'ASC')->order_by('price', 'ASC')->get('package')->result();
$plans = array();
$monthly_price = array();
foreach ($rows as $p) {
  if (empty($p->price_id)) { continue; }
  $type = ($p->package_type === 'shopify') ? 'shopify' : 'application';
  if ($type === 'application' && (int) $p->no_of_designer !== $no_of_designer) { continue; }
  $cycle = ((int) $p->time_period === 12) ? 'annual' : 'monthly';
  $price = (float) $p->price;
  // Every monthly plan's first payment is the introductory amount (Auth::_start_signup_subscription).
  $has_intro = ($cycle === 'monthly' && abs($price - $intro) > 0.001);
  if (!$has_intro) {
    $first = $apply_coupon($price);
  } elseif ($price > $intro) {
    // Same order as Stripe: introductory discount first, then the customer's coupon.
    $first = $apply_coupon($intro);
  } else {
    // Cheaper plans: the plan price (coupon applies to it) plus a one-time charge up to the intro amount.
    $first = ($intro - $price) + $apply_coupon($price);
  }
  $renew = $apply_coupon($price);
  if ($cycle === 'monthly') { $monthly_price[$type . '|' . (int) $p->no_of_designer] = $price; }
  $plans[] = array('p' => $p, 'type' => $type, 'cycle' => $cycle, 'price' => $price, 'intro' => $has_intro, 'first' => $first, 'renew' => $renew);
}

$services = $this->CommonModel->list_services();
$this->config->load('shopify_addon', FALSE, TRUE);
$store_setup_fee = $this->config->item('shopify_store_setup_fee');
$store_setup_fee = (is_numeric($store_setup_fee) && $store_setup_fee > 0) ? (float) $store_setup_fee : 0.0;
$labels = array('application' => 'Application subscription', 'shopify' => 'Shopify subscription');
?>
<section class="plan-step" data-designers="<?php echo $no_of_designer; ?>">
  <style>
    .plan-step{max-width:1080px;margin:0 auto;padding:40px 16px 90px;text-align:left;color:#1d2a22}
    .plan-step h3{font-size:34px;margin:0 0 8px;text-align:center}
    .plan-step .ps-lede{text-align:center;color:#5b6660;margin:0 0 28px}
    .plan-step .ps-controls{display:flex;flex-wrap:wrap;gap:16px;justify-content:center;align-items:center;margin-bottom:18px}
    .plan-step .ps-seg{display:inline-flex;background:#eef2ef;border-radius:999px;padding:4px;gap:4px}
    .plan-step .ps-seg label{margin:0;cursor:pointer}
    .plan-step .ps-seg input{position:absolute;opacity:0;pointer-events:none}
    .plan-step .ps-seg span{display:block;padding:9px 18px;border-radius:999px;font-weight:600;font-size:15px;color:#3f4b44;white-space:nowrap}
    .plan-step .ps-seg input:checked+span{background:#1f5c3d;color:#fff}
    .plan-step .ps-seg input:focus-visible+span{outline:3px solid #9cc7ad;outline-offset:2px}
    .plan-step .ps-seg span.ps-tag{display:inline;padding:0;font-size:12px;font-weight:700;margin-left:6px;opacity:.85;background:none;color:inherit}
    .plan-step .ps-designers{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;align-items:center;margin:6px 0 18px}
    .plan-step .ps-designers p{margin:0 6px 0 0;font-weight:600}
    .plan-step .ps-designers label{margin:0;cursor:pointer}
    .plan-step .ps-designers input{position:absolute;opacity:0}
    .plan-step .ps-designers span{display:block;min-width:44px;text-align:center;padding:8px 12px;border:1px solid #cdd6d0;border-radius:10px;font-weight:600}
    .plan-step .ps-designers input:checked+span{border-color:#1f5c3d;background:#e7f1eb;color:#1f5c3d}
    .plan-step .ps-designers input:focus-visible+span{outline:3px solid #9cc7ad;outline-offset:2px}
    .plan-step .ps-coupon{display:flex;flex-wrap:wrap;gap:10px;justify-content:center;align-items:flex-start;margin:0 0 28px}
    .plan-step .ps-coupon .form-control{max-width:300px}
    .plan-step #coupon_result{display:block;width:100%;text-align:center;font-size:.875em}
    .plan-step .ps-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px}
    .plan-step .ps-card{border:1px solid #dbe3de;border-radius:16px;background:#fff;padding:22px;display:flex;flex-direction:column;box-shadow:0 1px 2px rgba(0,0,0,.04)}
    .plan-step .ps-card[hidden],.plan-step .ps-empty[hidden],.plan-step .ps-designers[hidden]{display:none}
    .plan-step .ps-card h4{font-size:20px;margin:0 0 4px}
    .plan-step .ps-meta{color:#5b6660;font-size:14px;margin:0 0 14px}
    .plan-step .ps-price{font-size:34px;font-weight:800;line-height:1.1;margin:0}
    .plan-step .ps-price small{font-size:15px;font-weight:600;color:#5b6660}
    .plan-step .ps-was{text-decoration:line-through;color:#8a948e;font-size:14px;margin:0}
    .plan-step .ps-then{margin:6px 0 0;font-size:14px;color:#3f4b44}
    .plan-step .ps-save{display:inline-block;margin-top:8px;font-size:12px;font-weight:700;background:#e7f1eb;color:#1f5c3d;padding:3px 8px;border-radius:999px}
    .plan-step .ps-list{list-style:none;padding:0;margin:16px 0;font-size:14px;flex:1}
    .plan-step .ps-list li{padding:5px 0 5px 24px;position:relative}
    .plan-step .ps-list li::before{content:"\2713";position:absolute;left:0;color:#1f7a4a;font-weight:700}
    .plan-step .ps-list li.no{color:#8a948e}
    .plan-step .ps-list li.no::before{content:"\2013";color:#b0b8b3}
    .plan-step .ps-buy .stripe-button-el{width:100%}
    .plan-step .ps-buy[hidden]{display:none!important}
    .plan-step .ps-addon{display:flex;align-items:flex-start;gap:10px;margin:0 0 12px;padding:12px 13px;border:1px solid #dbe3de;border-radius:12px;background:#f7faf8;cursor:pointer;font-weight:400}
    .plan-step .ps-addon:has(input:checked){border-color:#1f5c3d;background:#e7f1eb}
    .plan-step .ps-addon input{flex:none;width:18px;height:18px;margin:2px 0 0;accent-color:#1f5c3d;cursor:pointer}
    .plan-step .ps-addon input:focus-visible{outline:3px solid #9cc7ad;outline-offset:2px}
    .plan-step .ps-addon b{display:block;font-size:14px;font-weight:700;line-height:1.35}
    .plan-step .ps-addon b em{font-style:normal;color:#1f7a4a;white-space:nowrap}
    .plan-step .ps-addon small{display:block;font-size:12.5px;color:#5b6660;line-height:1.45;margin-top:2px}
    .plan-step .ps-due{display:flex;justify-content:space-between;align-items:baseline;margin:0 0 12px;font-size:14px;color:#3f4b44}
    .plan-step .ps-due b{font-size:16px;color:#1d2a22}
    .plan-step .ps-empty{border:1px dashed #cdd6d0;border-radius:16px;padding:28px;text-align:center;color:#5b6660}
    .plan-step .ps-note{margin:20px 0 0;text-align:center;font-size:13px;color:#5b6660}
    @media (max-width:560px){.plan-step h3{font-size:26px}.plan-step .ps-seg span{padding:8px 12px;font-size:14px}}
  </style>

  <h3>Choose your plan</h3>
  <p class="ps-lede">Pick a subscription and how often you’d like to be billed. You can change plans later from your account.</p>

  <input type="hidden" name="register_type" value="subscription">
  <input type="hidden" name="package_name">
  <input type="hidden" name="package_id">
  <input type="hidden" name="price_id">
  <input type="hidden" name="amount">
  <input type="hidden" name="store_setup" value="0">

  <div class="ps-controls">
    <div class="ps-seg" role="radiogroup" aria-label="Subscription type">
      <?php foreach ($labels as $value => $label) { ?>
        <label><input type="radio" name="plan_type" value="<?php echo $value; ?>" <?php echo $plan_type === $value ? 'checked' : ''; ?>><span><?php echo $label; ?></span></label>
      <?php } ?>
    </div>
    <div class="ps-seg" role="radiogroup" aria-label="Billing cycle">
      <label><input type="radio" name="plan_billing" value="monthly" <?php echo $billing === 'monthly' ? 'checked' : ''; ?>><span>Monthly</span></label>
      <label><input type="radio" name="plan_billing" value="annual" <?php echo $billing === 'annual' ? 'checked' : ''; ?>><span>Annual<span class="ps-tag">Save</span></span></label>
    </div>
  </div>

  <div class="ps-designers" role="radiogroup" aria-label="Number of designers" <?php echo $plan_type === 'shopify' ? 'hidden' : ''; ?>>
    <p>Designers</p>
    <?php for ($d = 1; $d <= 4; $d++) { ?>
      <label><input class="designer" type="radio" name="no_of_designer" value="<?php echo $d; ?>" <?php echo $no_of_designer === $d ? 'checked' : ''; ?>><span><?php echo $d; ?></span></label>
    <?php } ?>
  </div>

  <?php /* Coupon entry is hidden. The field stays (empty) because register.php reads input[name=coupon_code]. */ ?>
  <div class="ps-coupon subscription_package" style="display:none" aria-hidden="true">
    <label class="np-sr visually-hidden" for="signupCoupon">Coupon code</label>
    <input type="text" id="signupCoupon" class="form-control coupon_to_upper" name="coupon_code" placeholder="Coupon code (optional)" onkeyup="this.value=removeSpaces(this.value);" value="<?php echo $h($coupon_code); ?>">
    <a href="javascript:void(0);" id="valid_coupon_code" class="btn btn-primary apply_button" <?php echo $coupon ? 'style="display:none"' : ''; ?>>Apply coupon</a>
    <a href="javascript:void(0);" id="remove_coupon_code" class="btn btn-danger remove_button" <?php echo $coupon ? '' : 'style="display:none"'; ?>>Remove coupon</a>
    <span id="coupon_result"><?php echo $coupon ? '<font color="green">Coupon ' . $h($coupon_code) . ' applied.</font>' : ''; ?></span>
  </div>

  <div class="ps-grid">
    <?php foreach ($plans as $pl) {
      $p = $pl['p'];
      $is_month = $pl['cycle'] === 'monthly';
      $unit = $is_month ? '/month' : '/year';
      $designers = (int) $p->no_of_designer;
      $save = 0;
      if (!$is_month && isset($monthly_price[$pl['type'] . '|' . $designers])) {
        $save = $monthly_price[$pl['type'] . '|' . $designers] * 12 - $pl['price'];
      }
      if ($is_month && $pl['intro']) {
        $headline = $money($pl['first']);
        $headline_unit = ' first month';
        $then = 'Then ' . $money($pl['renew']) . '/month from your next renewal.';
        $checkout_desc = 'First month ' . $money($pl['first']) . ', then ' . $money($pl['renew']) . '/month';
      } else {
        $headline = $money($pl['first']);
        $headline_unit = $unit;
        $then = $is_month ? 'Billed every month.' : 'Billed once a year. Renews at ' . $money($pl['renew']) . '/year.';
        $checkout_desc = $money($pl['first']) . ($is_month ? '/month' : '/year');
      }
      $show = ($pl['type'] === $plan_type && $pl['cycle'] === $billing);
    ?>
    <article class="ps-card" data-type="<?php echo $pl['type']; ?>" data-cycle="<?php echo $pl['cycle']; ?>" <?php echo $show ? '' : 'hidden'; ?>>
      <h4><?php echo $h($p->name); ?></h4>
      <p class="ps-meta"><?php echo $labels[$pl['type']]; ?> · <?php echo $is_month ? 'Monthly' : 'Annual'; ?> · <?php echo $designers; ?> designer<?php echo $designers === 1 ? '' : 's'; ?></p>
      <?php if ($coupon && $pl['first'] < ($pl['intro'] ? $intro : $pl['price'])) { ?>
        <p class="ps-was"><?php echo $money($pl['intro'] ? $intro : $pl['price']); ?></p>
      <?php } ?>
      <p class="ps-price"><?php echo $headline; ?><small><?php echo $headline_unit; ?></small></p>
      <p class="ps-then"><?php echo $then; ?></p>
      <?php if ($save > 0) { ?><span class="ps-save">Save <?php echo $money($save); ?> a year vs monthly</span><?php } ?>
      <ul class="ps-list">
        <?php if ($services) { foreach ($services as $serv) {
          if (isset($serv->slug) && $serv->slug === 'active_task_at_a_time') { ?>
            <li><?php echo $designers; ?> active task<?php echo $designers === 1 ? '' : 's'; ?> at a time</li>
          <?php } else {
            $included = $this->CommonModel->check_package_service($p->id, $serv->id); ?>
            <li class="<?php echo isset($included->id) ? '' : 'no'; ?>"><?php echo $h($serv->name); ?><?php echo isset($included->id) ? '' : '<span class="visually-hidden"> (not included)</span>'; ?></li>
          <?php }
        } } ?>
      </ul>
      <?php
        $with_addon = ($pl['type'] === 'shopify' && $store_setup_fee > 0);
        $buttons = array(0 => array((int) round($pl['first'] * 100), $checkout_desc));
        if ($with_addon) {
          $buttons[1] = array((int) round(($pl['first'] + $store_setup_fee) * 100), $checkout_desc . ' + Shopify store setup ' . $money($store_setup_fee));
        }
      ?>
      <?php if ($with_addon) { ?>
        <label class="ps-addon">
          <input type="checkbox" class="ps-addon-toggle">
          <span><b>Add Shopify store setup <em>+<?php echo $money($store_setup_fee); ?></em></b>
          <small>One-time charge. Our team sets up your Shopify store for you.</small></span>
        </label>
        <p class="ps-due">Due today <b data-due="<?php echo $h($money($pl['first'])); ?>" data-due-addon="<?php echo $h($money($pl['first'] + $store_setup_fee)); ?>"><?php echo $money($pl['first']); ?></b></p>
      <?php } ?>
      <?php foreach ($buttons as $addon => $btn) { ?>
      <div class="ps-buy d-grid" data-addon="<?php echo $addon; ?>"<?php echo $addon ? ' hidden' : ''; ?>>
        <script src="https://checkout.stripe.com/checkout.js"
          class="stripe-button"
          data-key="<?php echo $h(isset($stripe_publishable_key) ? $stripe_publishable_key : ''); ?>"
          data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
          data-name="Printadors"
          data-panel-label="Pay {{amount}}"
          data-label="Choose plan"
          data-email="<?php echo $h(isset($email) ? $email : ''); ?>"
          data-description="<?php echo $h($btn[1]); ?>"
          data-amount="<?php echo $btn[0]; ?>"
          data-zip-code="false"
          data-package="<?php echo $h($p->name); ?>"
          data-packageid="<?php echo (int) $p->id; ?>"
          data-priceid="<?php echo $h($p->price_id); ?>"
          data-pamount="<?php echo $h($p->price); ?>"></script>
      </div>
      <?php } ?>
    </article>
    <?php } ?>
    <?php foreach ($labels as $type => $label) { foreach (array('monthly' => 'Monthly', 'annual' => 'Annual') as $cycle => $cycle_label) { ?>
      <div class="ps-empty" data-empty-for="<?php echo $type . '|' . $cycle; ?>" hidden>
        <strong><?php echo $cycle_label; ?> <?php echo $label; ?></strong> isn’t available<?php echo $type === 'application' ? ' for ' . $no_of_designer . ' designer' . ($no_of_designer === 1 ? '' : 's') : ''; ?> right now.
        Please choose <?php echo $cycle === 'monthly' ? 'Annual' : 'Monthly'; ?> billing<?php echo $type === 'application' ? ' or a different number of designers' : ''; ?>, or contact us.
      </div>
    <?php } } ?>
  </div>

  <p class="ps-note">Monthly plans: your first payment is <?php echo $money($intro); ?>, then the plan price from your next renewal. Annual plans are charged the full annual price up front. Prices in USD. Payments are processed securely by Stripe.</p>
</section>
<script type="text/javascript">
  (function () {
    var root = document.querySelector('.plan-step');
    if (!root) return;
    function val(name) { var el = root.querySelector('input[name="' + name + '"]:checked'); return el ? el.value : ''; }
    function update() {
      var type = val('plan_type'), cycle = val('plan_billing'), shown = 0;
      root.querySelectorAll('.ps-card').forEach(function (c) {
        var on = c.getAttribute('data-type') === type && c.getAttribute('data-cycle') === cycle;
        c.hidden = !on; if (on) shown++;
      });
      root.querySelectorAll('.ps-empty').forEach(function (e) { e.hidden = shown > 0 || e.getAttribute('data-empty-for') !== type + '|' + cycle; });
      root.querySelector('.ps-designers').hidden = type === 'shopify';
    }
    root.addEventListener('change', function (e) {
      if (e.target.name === 'plan_type' || e.target.name === 'plan_billing') update();
      if (e.target.classList.contains('ps-addon-toggle')) {
        var card = e.target.closest('.ps-card'), on = e.target.checked, due = card.querySelector('.ps-due b');
        card.querySelectorAll('.ps-buy').forEach(function (b) { b.hidden = (b.getAttribute('data-addon') === '1') !== on; });
        if (due) due.textContent = due.getAttribute(on ? 'data-due-addon' : 'data-due');
      }
    });
    // The Stripe button clicked decides whether the setup is bought (read by Auth::register).
    root.addEventListener('click', function (e) {
      var buy = e.target.closest('.ps-buy');
      var field = root.querySelector('input[name="store_setup"]');
      if (buy && field) field.value = buy.getAttribute('data-addon') === '1' ? '1' : '0';
    }, true);
    update();
  })();
  $('.coupon_to_upper').keyup(function () { this.value = this.value.toLocaleUpperCase(); });
</script>
