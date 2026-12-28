<?php
/**
 * Customer panel v2 — top navigation, notifications and account menu.
 * Uses real account data via pt_nav_data() (application/helpers/portal_helper.php).
 */
$this->load->helper('portal');
$nav    = pt_nav_data();
$base   = base_url();
$method = strtolower((string) $this->router->fetch_method());

$sections = array(
  'dashboard'    => array('dashboard'),
  'new_order'    => array('manage_order', 'choose_category', 'add_order_details', 'preview_order', 'save_order', 'pay_as_you_go_preview_order'),
  'orders'       => array('pending_orders', 'pending_for_approval', 'completed_orders', 'cancelled_orders', 'unpaid_orders', 'quotation',
                          'payment_confirmation_order', 'order_details', 'edit_order', 'make_rush_order', 'approvedesign', 'requested_additional_file'),
  'invoices'     => array('invoices', 'invoice_details'),
  'subscription' => array('upgrade_package', 'register_type', 'subscription'),
);
$current = '';
foreach ($sections as $key => $methods) {
  if (in_array($method, $methods, true)) { $current = $key; break; }
}
$new_label = 'New order';

$links = array_filter(array(
  array('dashboard', 'customer/dashboard', 'Dashboard'),
  // Pay-as-you-go is no longer offered: without a subscription, Subscription is where to start.
  $nav['is_subscribed'] ? array('new_order', 'customer/manage_order', $new_label) : null,
  array('orders', 'customer/pending_orders', 'Orders'),
  array('invoices', 'customer/invoices', 'Invoices'),
  array('subscription', 'customer/upgrade_package', 'Subscription'),
));
$render_links = function () use ($links, $current, $base) {
  $html = '';
  foreach ($links as $l) {
    $active = ($l[0] === $current);
    $html .= '<a href="' . $base . $l[1] . '" class="nav-link' . ($active ? ' active' : '') . '"' . ($active ? ' aria-current="page"' : '') . '>' . html_escape($l[2]) . '</a>';
  }
  return $html;
};

$alerts = array();
if ($nav['approval_count']) { $alerts[] = array('customer/pending_for_approval', $nav['approval_count'] . ' design' . ($nav['approval_count'] > 1 ? 's' : '') . ' to review', 'Approve or request changes'); }
if ($nav['quote_count'])    { $alerts[] = array('customer/quotation', $nav['quote_count'] . ' updated quotation' . ($nav['quote_count'] > 1 ? 's' : ''), 'Review the new price'); }
if ($nav['unread_notes'])   { $alerts[] = array('customer/messages', $nav['unread_notes'] . ' unread note' . ($nav['unread_notes'] > 1 ? 's' : ''), 'Messages on your orders'); }
if ($nav['file_requests'])  { $alerts[] = array('customer/requested_additional_file', $nav['file_requests'] . ' final file request' . ($nav['file_requests'] > 1 ? 's' : ''), 'Waiting on delivery'); }
$alert_total = (int) $nav['alert_total'];
?>
<header class="topnav">
  <div class="topnav-inner">
    <a class="brand" href="<?php echo $base; ?>customer/dashboard" aria-label="Printadors dashboard">
      <img class="brand-img" src="<?php echo $base; ?>assets/customernew/imgs/logo/logo-black.png" alt="Printadors">
    </a>
    <nav class="toplinks" aria-label="Main navigation"><?php echo $render_links(); ?></nav>
    <div class="top-actions">

      <?php if ($nav['is_shopify']) { ?>
        <?php if ($nav['shopify_shop'] !== '') { ?>
          <span class="v2-shop-status" title="Connected to <?php echo html_escape($nav['shopify_shop']); ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7"/></svg>
            <span class="v2-shop-label">Shopify connected</span>
          </span>
        <?php } else { ?>
          <button type="button" class="np-btn np-btn-primary np-sm v2-shop-btn" data-shopify-connect>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/></svg>
            <span class="v2-shop-label">Connect Shopify</span>
          </button>
        <?php } ?>
      <?php } ?>

      <div class="np-notifications" id="ptNotify">
        <button type="button" class="np-notifications-button" aria-haspopup="dialog" aria-expanded="false"
          aria-label="Notifications<?php echo $alert_total ? ', ' . $alert_total . ' new' : ''; ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"></path><path d="M10 21h4"></path></svg>
          <span class="np-notifications-count" aria-hidden="true"<?php echo $alert_total ? '' : ' hidden'; ?>><?php echo $alert_total > 99 ? '99+' : $alert_total; ?></span>
        </button>
        <section class="np-notifications-panel" role="dialog" aria-label="Notifications" tabindex="-1" hidden>
          <div class="np-notifications-head"><h2>Needs your attention</h2><span><?php echo $alert_total; ?> new</span></div>
          <?php if ($alerts) { ?>
            <ul>
              <?php foreach ($alerts as $a) { ?>
                <li><a href="<?php echo $base . $a[0]; ?>"><b><?php echo html_escape($a[1]); ?></b><span><?php echo html_escape($a[2]); ?></span></a></li>
              <?php } ?>
            </ul>
          <?php } else { ?>
            <p class="np-notifications-empty">You're all caught up.</p>
          <?php } ?>
        </section>
      </div>

      <div class="pm" id="profileMenu">
        <button type="button" class="pm-btn" aria-haspopup="menu" aria-expanded="false" aria-label="Account menu">
          <span class="pm-avatar"><?php echo html_escape($nav['initials']); ?></span>
        </button>
        <div class="pm-panel" role="menu" aria-label="Account" hidden>
          <div class="pm-head">
            <span class="pm-avatar pm-lg"><?php echo html_escape($nav['initials']); ?></span>
            <div><b><?php echo html_escape($nav['name']); ?></b><span><?php echo html_escape($nav['email']); ?></span></div>
          </div>
          <div class="pm-sep" role="separator"></div>
          <a role="menuitem" href="<?php echo $base; ?>customer/profile_settings">Profile settings</a>
          <a role="menuitem" href="<?php echo $base; ?>customer/profile_settings#cards">Payment methods</a>
          <a role="menuitem" href="<?php echo $base; ?>customer/upgrade_package">Subscription</a>
          <a role="menuitem" href="<?php echo $base; ?>customer/invoices">Invoices</a>
          <a role="menuitem" href="<?php echo $base; ?>customer/messages">Notes</a>
          <div class="pm-sep" role="separator"></div>
          <a role="menuitem" href="<?php echo $base; ?>logout" class="pm-out" data-confirm-logout>Log out</a>
        </div>
      </div>
      <button type="button" class="menu-btn" id="menuBtn" aria-label="Open menu" aria-expanded="false" aria-controls="mobilePanel">&#9776;</button>
    </div>
  </div>
  <nav class="mobile-panel" id="mobilePanel" aria-label="Mobile navigation">
    <?php echo $render_links(); ?>
    <?php if ($nav['is_shopify'] && $nav['shopify_shop'] === '') { ?>
      <a href="<?php echo $base; ?>shopify/connect" class="nav-link" data-shopify-connect>Connect Shopify</a>
    <?php } ?>
    <a href="<?php echo $base; ?>customer/profile_settings" class="nav-link">Profile settings</a>
    <a href="<?php echo $base; ?>logout" class="nav-link logout" data-confirm-logout>Log out</a>
  </nav>
</header>
<div class="scrim" id="scrim"></div>
<?php if ($nav['is_shopify'] && $nav['shopify_shop'] === '') { ?>
<dialog class="v2-shop-dialog" id="shopifyDialog" aria-labelledby="shopifyDialogTitle">
  <form method="get" action="<?php echo $base; ?>shopify/connect" id="shopifyForm" novalidate>
    <h3 id="shopifyDialogTitle">Connect your Shopify store</h3>
    <p>Connect your store to publish your approved designs to Shopify as products. You’ll be taken to Shopify to approve the connection, then brought back here.</p>
    <label class="v2-shop-field-label" for="shopifyShop">Shopify store address</label>
    <div class="v2-shop-input">
      <input type="text" id="shopifyShop" name="shop" placeholder="your-store" autocomplete="off" autocapitalize="off" spellcheck="false" inputmode="url">
      <span aria-hidden="true">.myshopify.com</span>
    </div>
    <p class="v2-shop-hint">Find it in your Shopify admin under Settings › Domains. Example: <b>your-store.myshopify.com</b></p>
    <p class="v2-shop-err" id="shopifyErr" role="alert" hidden>Enter your store’s .myshopify.com address, for example your-store.myshopify.com.</p>
    <div class="v2-shop-actions">
      <button type="button" class="np-btn np-btn-ghost" data-shopify-cancel>Cancel</button>
      <button type="submit" class="np-btn np-btn-primary">Continue to Shopify</button>
    </div>
  </form>
</dialog>
<?php } ?>
