<?php
/**
 * Customer portal app shell: fixed sidebar + topbar.
 *
 * Loaded by every customer page right after <main>. The sidebar is rendered
 * here (not in includes/sidebar.php) so pages without the legacy sidebar,
 * e.g. order details and the order wizard, get the same navigation.
 */
$this->load->helper('portal');
$nav = pt_nav_data();
$active = $nav['active'];
$GLOBALS['pt_app_shell'] = true;

$e = function ($v) { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); };
$base = base_url();

$item = function ($key, $href, $icon, $label, $badge = 0, $tone = '') use ($active, $e) {
  $is = ($key !== '' && $key === $active);
  $html  = '<a href="' . $e($href) . '" class="pt-nav-link' . ($is ? ' is-active' : '') . '"' . ($is ? ' aria-current="page"' : '') . '>';
  $html .= pt_icon($icon) . '<span class="pt-nav-text">' . $e($label) . '</span>';
  if ($badge) {
    $html .= '<span class="pt-badge' . ($tone ? ' pt-badge-' . $tone : '') . '">' . (int) $badge . '</span>';
  }
  return $html . '</a>';
};
?>
<script>document.body.classList.add('pt-app');</script>

<aside class="pt-sidebar" id="ptSidebar" aria-label="Customer navigation">
  <div class="pt-sidebar-head">
    <a class="pt-brand" href="<?php echo $base; ?>customer/dashboard" aria-label="Printadors dashboard">
      <img src="<?php echo $base; ?>assets/customernew/imgs/logo/logo-black.png" alt="Printadors" width="150">
    </a>
    <button type="button" class="pt-icon-btn pt-only-mobile" data-pt-close aria-label="Close menu"><?php echo pt_icon('close', 20); ?></button>
  </div>

  <a class="pt-cta" href="<?php echo $base; ?>customer/manage_order">
    <?php echo pt_icon('plus', 18); ?>
    <span><?php echo $nav['is_subscribed'] ? 'New order' : 'New quotation'; ?></span>
  </a>

  <nav class="pt-nav">
    <?php echo $item('dashboard', $base . 'customer/dashboard', 'home', 'Dashboard'); ?>

    <p class="pt-nav-label">Orders</p>
    <?php echo $item('pending_orders', $base . 'customer/pending_orders', 'clock', 'Pending orders'); ?>
    <?php echo $item('pending_for_approval', $base . 'customer/pending_for_approval', 'eye', 'Pending for approval', $nav['approval_count'], 'warn'); ?>
    <?php echo $item('completed_orders', $base . 'customer/completed_orders', 'check', 'Completed orders'); ?>
    <?php if ($nav['show_cancelled']) { echo $item('cancelled_orders', $base . 'customer/cancelled_orders', 'x-circle', 'Cancelled orders'); } ?>
    <?php if ($nav['is_subscribed']) { echo $item('unpaid_orders', $base . 'customer/unpaid_orders', 'draft', 'Draft / unpaid orders'); } ?>
    <?php if ($nav['is_payg']) { ?>
      <?php echo $item('quotation', $base . 'customer/quotation', 'quote', 'Quotations', $nav['quote_count'], 'alert'); ?>
      <?php echo $item('payment_confirmation_order', $base . 'customer/payment_confirmation_order', 'card', 'Payment confirmation'); ?>
    <?php } ?>

    <p class="pt-nav-label">Workspace</p>
    <?php echo $item('message', $base . 'customer/messages', 'notes', 'Notes', $nav['unread_notes'], 'alert'); ?>
    <?php echo $item('requested_final_file', $base . 'customer/requested_additional_file', 'file', 'Requested final files', $nav['file_requests'], 'alert'); ?>
    <?php echo $item('invoices', $base . 'customer/invoices', 'invoice', 'Invoices'); ?>

    <p class="pt-nav-label">Account</p>
    <?php echo $item('profile_settings', $base . 'customer/profile_settings', 'settings', 'Settings'); ?>
    <a href="javascript:void(0);" class="pt-nav-link logout"><?php echo pt_icon('logout'); ?><span class="pt-nav-text">Sign out</span></a>
  </nav>

  <div class="pt-sidebar-foot">
    <span class="pt-avatar"><?php echo $e($nav['initials']); ?></span>
    <div class="pt-sidebar-user">
      <b><?php echo $e($nav['name']); ?></b>
      <small><?php echo $nav['is_subscribed'] ? 'Subscription plan' : ($nav['is_payg'] ? 'Pay as you go' : 'Customer'); ?></small>
    </div>
  </div>
</aside>
<div class="pt-scrim" data-pt-close></div>

<header class="pt-topbar">
  <button type="button" class="pt-icon-btn pt-only-mobile" id="ptMenuBtn" aria-controls="ptSidebar" aria-expanded="false" aria-label="Open menu"><?php echo pt_icon('menu', 20); ?></button>
  <a class="pt-brand pt-only-mobile" href="<?php echo $base; ?>customer/dashboard" aria-label="Printadors dashboard">
    <img src="<?php echo $base; ?>assets/customernew/imgs/logo/logo-black.png" alt="Printadors" width="120">
  </a>

  <div class="pt-topbar-actions">
    <a class="pt-btn pt-btn-primary pt-btn-sm pt-hide-sm" href="<?php echo $base; ?>customer/manage_order">
      <?php echo pt_icon('plus', 16); ?> <?php echo $nav['is_subscribed'] ? 'New order' : 'New quotation'; ?>
    </a>

    <div class="dropdown">
      <button type="button" class="pt-icon-btn" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false" aria-label="Notifications<?php echo $nav['alert_total'] ? ' (' . (int) $nav['alert_total'] . ' new)' : ''; ?>">
        <?php echo pt_icon('bell', 20); ?>
        <?php if ($nav['alert_total']) { ?><span class="pt-dot"></span><?php } ?>
      </button>
      <div class="dropdown-menu dropdown-menu-end pt-menu pt-menu-wide">
        <p class="pt-menu-title">Needs your attention</p>
        <?php if (!$nav['alert_total']) { ?>
          <div class="pt-menu-empty"><?php echo pt_icon('inbox', 22); ?><span>You're all caught up.</span></div>
        <?php } ?>
        <?php if ($nav['approval_count']) { ?>
          <a class="pt-menu-item" href="<?php echo $base; ?>customer/pending_for_approval"><?php echo pt_icon('eye'); ?><span><b><?php echo (int) $nav['approval_count']; ?> design<?php echo $nav['approval_count'] > 1 ? 's' : ''; ?> to review</b><small>Approve or request changes</small></span></a>
        <?php } ?>
        <?php if ($nav['quote_count']) { ?>
          <a class="pt-menu-item" href="<?php echo $base; ?>customer/quotation"><?php echo pt_icon('quote'); ?><span><b><?php echo (int) $nav['quote_count']; ?> updated quotation<?php echo $nav['quote_count'] > 1 ? 's' : ''; ?></b><small>Review the new price</small></span></a>
        <?php } ?>
        <?php if ($nav['unread_notes']) { ?>
          <a class="pt-menu-item" href="<?php echo $base; ?>customer/messages"><?php echo pt_icon('notes'); ?><span><b><?php echo (int) $nav['unread_notes']; ?> unread note<?php echo $nav['unread_notes'] > 1 ? 's' : ''; ?></b><small>Messages on your orders</small></span></a>
        <?php } ?>
        <?php if ($nav['file_requests']) { ?>
          <a class="pt-menu-item" href="<?php echo $base; ?>customer/requested_additional_file"><?php echo pt_icon('file'); ?><span><b><?php echo (int) $nav['file_requests']; ?> final file request<?php echo $nav['file_requests'] > 1 ? 's' : ''; ?></b><small>Waiting on delivery</small></span></a>
        <?php } ?>
      </div>
    </div>

    <div class="dropdown">
      <button type="button" class="pt-user-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
        <span class="pt-avatar pt-avatar-sm"><?php echo $e($nav['initials']); ?></span>
        <span class="pt-user-name pt-hide-sm"><?php echo $e($nav['name']); ?></span>
        <?php echo pt_icon('chevron', 16); ?>
      </button>
      <div class="dropdown-menu dropdown-menu-end pt-menu">
        <div class="pt-menu-head">
          <span class="pt-avatar"><?php echo $e($nav['initials']); ?></span>
          <span><b><?php echo $e($nav['name']); ?></b><?php if ($nav['email']) { ?><small><?php echo $e($nav['email']); ?></small><?php } ?></span>
        </div>
        <a class="pt-menu-item" href="<?php echo $base; ?>customer/profile_settings"><?php echo pt_icon('user'); ?><span>Profile settings</span></a>
        <a class="pt-menu-item" href="<?php echo $base; ?>customer/invoices"><?php echo pt_icon('invoice'); ?><span>Invoices</span></a>
        <div class="pt-menu-sep"></div>
        <p class="pt-menu-title">Printadors website</p>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>">Home</a>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>why_printadors">Why Printadors?</a>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>how_it_works">How it works</a>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>our_works">Our work</a>
        <?php if (!$nav['is_subscribed']) { ?><a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>price">Pricing</a><?php } ?>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>other_products">Other products</a>
        <a class="pt-menu-item pt-menu-sub" href="<?php echo $base; ?>contact">Contact</a>
        <div class="pt-menu-sep"></div>
        <a class="pt-menu-item pt-menu-danger logout" href="javascript:void(0);"><?php echo pt_icon('logout'); ?><span>Sign out</span></a>
      </div>
    </div>
  </div>
</header>
