<?php
/**
 * Customer dashboard.
 * Data is prepared in Customer::dashboard(); this view only renders it.
 *
 * @var object      $customer_details
 * @var array       $stats            pending | pending_for_approval | awaiting_final_file | completed
 * @var array|false $approval_queue   oldest 5 orders awaiting design approval
 * @var array|false $final_file_queue oldest 5 orders awaiting the final file
 * @var array|false $latest_order     latest 5 orders
 * @var array|false $invoices         latest 5 invoices
 */
$base       = base_url();
$first_name = (isset($customer_details->first_name) && $customer_details->first_name !== '') ? $customer_details->first_name : '';
$subscribed = !empty($customer_details->subscribed);
$new_label  = $subscribed ? 'New order' : 'New quotation';
$hour       = (int) date('G');
$greeting   = ($hour < 12) ? 'Good morning' : (($hour < 18) ? 'Good afternoon' : 'Good evening');
$nav        = pt_nav_data();

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

/** Renders a compact order list (used by three panels). */
$order_rows = function ($orders, $meta_label, $meta_field) use ($base) {
  if (!$orders) {
    return '';
  }
  $html = '<ul class="pt-rows">';
  foreach ($orders as $o) {
    $id    = isset($o->id) ? (int) $o->id : 0;
    $name  = (isset($o->order_name) && $o->order_name !== '') ? $o->order_name : 'Untitled order';
    $stage = pt_stage_label(isset($o->stage_status) ? $o->stage_status : '');
    $meta  = isset($o->$meta_field) ? pt_date($o->$meta_field) : '—';
    $html .= '<li><a class="pt-row" href="' . $base . 'customer/order_details?id=' . $id . '">'
           . '<span class="pt-row-main"><span class="pt-row-title">' . html_escape($name) . '</span>'
           . '<span class="pt-row-sub">Order #' . $id . '</span></span>'
           . '<span class="pt-row-meta" title="' . html_escape($meta_label) . '">' . html_escape($meta_label) . ' ' . $meta . '</span>'
           . '<span class="pt-status pt-status-' . $stage[1] . '">' . html_escape($stage[0]) . '</span>'
           . '</a></li>';
  }
  return $html . '</ul>';
};
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
      $data['title'] = 'Dashboard | Printadors';
      $this->load->view('customernew/includes/head', $data);
    ?>
  </head>
  <body>
    <?php $this->load->view('google_analytics_body_tag'); ?>
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <?php $this->load->view('customernew/includes/header'); ?>

          <div class="pt-page">

            <?php if (!empty($info)) { ?>
              <div class="alert alert-success alert-dismissible fade show pt-flash" role="alert">
                <?php echo !empty($message) ? $message : $info; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php } ?>
            <?php if (!empty($error)) { ?>
              <div class="alert alert-danger alert-dismissible fade show pt-flash" role="alert">
                <?php echo !empty($message) ? $message : $error; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            <?php } ?>

            <header class="pt-page-head">
              <div>
                <p class="pt-eyebrow"><?php echo date('l, F j'); ?></p>
                <h1 class="pt-h1"><?php echo $greeting . ($first_name !== '' ? ', ' . html_escape($first_name) : ''); ?></h1>
                <p class="pt-lede">Here's where your design projects stand today.</p>
              </div>
              <div class="pt-head-actions">
                <a class="pt-btn pt-btn-ghost" href="<?php echo $base; ?>customer/pending_orders">View orders</a>
                <a class="pt-btn pt-btn-primary" href="<?php echo $base; ?>customer/manage_order"><?php echo pt_icon('plus', 16); ?> <?php echo $new_label; ?></a>
              </div>
            </header>

            <section class="pt-stats" aria-label="Order overview">
              <a class="pt-stat" href="<?php echo $base; ?>customer/pending_orders">
                <span class="pt-stat-top"><span class="pt-stat-label">Pending orders</span><span class="pt-stat-icon pt-tone-info"><?php echo pt_icon('clock', 18); ?></span></span>
                <span class="pt-stat-value"><?php echo (int) $stats['pending']; ?></span>
                <span class="pt-stat-foot">In progress with our designers <?php echo pt_icon('arrow', 14); ?></span>
              </a>
              <a class="pt-stat" href="<?php echo $base; ?>customer/pending_for_approval">
                <span class="pt-stat-top"><span class="pt-stat-label">Pending for approval</span><span class="pt-stat-icon pt-tone-warn"><?php echo pt_icon('eye', 18); ?></span></span>
                <span class="pt-stat-value"><?php echo (int) $stats['pending_for_approval']; ?></span>
                <span class="pt-stat-foot"><?php echo $stats['pending_for_approval'] ? 'Waiting on your review' : 'Nothing to review'; ?> <?php echo pt_icon('arrow', 14); ?></span>
              </a>
              <a class="pt-stat" href="<?php echo $base; ?>customer/pending_orders?stage_status=pending_for_printable_file">
                <span class="pt-stat-top"><span class="pt-stat-label">Awaiting final file</span><span class="pt-stat-icon pt-tone-brand"><?php echo pt_icon('file', 18); ?></span></span>
                <span class="pt-stat-value"><?php echo (int) $stats['awaiting_final_file']; ?></span>
                <span class="pt-stat-foot">Approved, final file on the way <?php echo pt_icon('arrow', 14); ?></span>
              </a>
              <a class="pt-stat" href="<?php echo $base; ?>customer/completed_orders">
                <span class="pt-stat-top"><span class="pt-stat-label">Completed orders</span><span class="pt-stat-icon pt-tone-ok"><?php echo pt_icon('check', 18); ?></span></span>
                <span class="pt-stat-value"><?php echo (int) $stats['completed']; ?></span>
                <span class="pt-stat-foot">Delivered and ready to use <?php echo pt_icon('arrow', 14); ?></span>
              </a>
            </section>

            <div class="pt-grid">
              <div class="pt-col">

                <section class="pt-panel" aria-labelledby="approvalHead">
                  <div class="pt-panel-head">
                    <div><h2 id="approvalHead">Needs your approval</h2><p>Review designs so we can finish them.</p></div>
                    <a class="pt-link" href="<?php echo $base; ?>customer/pending_for_approval">View all <?php echo pt_icon('arrow', 14); ?></a>
                  </div>
                  <?php if ($approval_queue) { echo $order_rows($approval_queue, 'Due', 'due_date'); } else { ?>
                    <div class="pt-empty"><?php echo pt_icon('check', 26); ?><b>You're all caught up</b><p>New designs to review will show up here.</p></div>
                  <?php } ?>
                </section>

                <section class="pt-panel" aria-labelledby="finalHead">
                  <div class="pt-panel-head">
                    <div><h2 id="finalHead">Pending for final file</h2><p>Approved designs being prepared for delivery.</p></div>
                    <a class="pt-link" href="<?php echo $base; ?>customer/pending_orders?stage_status=pending_for_printable_file">View all <?php echo pt_icon('arrow', 14); ?></a>
                  </div>
                  <?php if ($final_file_queue) { echo $order_rows($final_file_queue, 'Due', 'due_date'); } else { ?>
                    <div class="pt-empty"><?php echo pt_icon('file', 26); ?><b>No final files pending</b><p>Orders appear here once you approve a design.</p></div>
                  <?php } ?>
                </section>

                <section class="pt-panel" aria-labelledby="recentHead">
                  <div class="pt-panel-head">
                    <div><h2 id="recentHead">Recent orders</h2><p>Your five latest orders.</p></div>
                    <a class="pt-link" href="<?php echo $base; ?>customer/pending_orders">All orders <?php echo pt_icon('arrow', 14); ?></a>
                  </div>
                  <?php if ($latest_order) { echo $order_rows($latest_order, 'Posted', 'added_date'); } else { ?>
                    <div class="pt-empty"><?php echo pt_icon('inbox', 26); ?><b>No orders yet</b><p>Start your first project and it will appear here.</p>
                      <a class="pt-btn pt-btn-primary pt-btn-sm" style="margin-top:8px" href="<?php echo $base; ?>customer/manage_order"><?php echo pt_icon('plus', 16); ?> <?php echo $new_label; ?></a>
                    </div>
                  <?php } ?>
                </section>

              </div>

              <aside class="pt-col">
                <section class="pt-promo">
                  <span class="pt-promo-icon"><?php echo pt_icon('sparkle', 18); ?></span>
                  <h2>Have another idea?</h2>
                  <p><?php echo $subscribed ? 'Share the details and our designers will get started.' : 'Tell us what you need and we\'ll send you a quotation.'; ?></p>
                  <a class="pt-btn pt-btn-primary pt-btn-sm" href="<?php echo $base; ?>customer/manage_order"><?php echo $new_label; ?> <?php echo pt_icon('arrow', 14); ?></a>
                </section>

                <section class="pt-panel" aria-labelledby="quickHead">
                  <div class="pt-panel-head"><h2 id="quickHead">Shortcuts</h2></div>
                  <nav class="pt-quick">
                    <a href="<?php echo $base; ?>customer/messages">
                      <span class="pt-quick-icon"><?php echo pt_icon('notes'); ?></span>
                      <span><b>Notes</b><small>Messages on your orders</small></span>
                      <?php if ($nav['unread_notes']) { ?><span class="pt-badge pt-badge-alert"><?php echo (int) $nav['unread_notes']; ?></span><?php } ?>
                    </a>
                    <a href="<?php echo $base; ?>customer/requested_additional_file">
                      <span class="pt-quick-icon"><?php echo pt_icon('file'); ?></span>
                      <span><b>Requested final files</b><small>Extra file formats you asked for</small></span>
                      <?php if ($nav['file_requests']) { ?><span class="pt-badge pt-badge-alert"><?php echo (int) $nav['file_requests']; ?></span><?php } ?>
                    </a>
                    <?php if ($nav['is_payg']) { ?>
                    <a href="<?php echo $base; ?>customer/quotation">
                      <span class="pt-quick-icon"><?php echo pt_icon('quote'); ?></span>
                      <span><b>Quotations</b><small>Prices sent by our team</small></span>
                      <?php if ($nav['quote_count']) { ?><span class="pt-badge pt-badge-alert"><?php echo (int) $nav['quote_count']; ?></span><?php } ?>
                    </a>
                    <?php } ?>
                    <a href="<?php echo $base; ?>customer/profile_settings">
                      <span class="pt-quick-icon"><?php echo pt_icon('settings'); ?></span>
                      <span><b>Settings</b><small>Profile, contacts and cards</small></span>
                    </a>
                  </nav>
                </section>

                <section class="pt-panel" aria-labelledby="invHead">
                  <div class="pt-panel-head">
                    <h2 id="invHead">Recent invoices</h2>
                    <a class="pt-link" href="<?php echo $base; ?>customer/invoices">View all <?php echo pt_icon('arrow', 14); ?></a>
                  </div>
                  <?php if ($invoices) { ?>
                    <ul class="pt-rows">
                      <?php foreach ($invoices as $inv) {
                        $inv_id = isset($inv->id) ? (int) $inv->id : 0;
                        $total  = isset($inv->grand_total) ? $inv->grand_total : '';
                        $total  = is_numeric($total) ? '$' . number_format((float) $total, 2) : html_escape($total);
                      ?>
                        <li><a class="pt-row" href="<?php echo $base; ?>customer/invoice_details?id=<?php echo $inv_id; ?>">
                          <span class="pt-row-main">
                            <span class="pt-row-title">Invoice #<?php echo $inv_id; ?></span>
                            <span class="pt-row-sub"><?php echo isset($inv->added_date) ? pt_date($inv->added_date) : ''; ?><?php echo !empty($inv->order_id) ? ' · Order #' . (int) $inv->order_id : ''; ?></span>
                          </span>
                          <span class="pt-amount"><?php echo $total !== '' ? $total : '—'; ?></span>
                          <span class="pt-row-go"><?php echo pt_icon('arrow', 16); ?></span>
                        </a></li>
                      <?php } ?>
                    </ul>
                  <?php } else { ?>
                    <div class="pt-empty"><?php echo pt_icon('invoice', 26); ?><b>No invoices yet</b><p>Invoices for your orders will be listed here.</p></div>
                  <?php } ?>
                </section>
              </aside>
            </div>
          </div>
        </main>
        <?php $this->load->view('customernew/includes/footer'); ?>
      </div>
    </div>
    <?php $this->load->view('customernew/includes/foot'); ?>
  </body>
</html>
