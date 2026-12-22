<?php
/**
 * Orders (v2 design) — one page, five lists, switched by tabs.
 * Rendered by Customer::_orders_v2().
 *
 * @var string      $tab               pending|approval|completed|cancelled|drafts
 * @var array       $counts            per-tab totals
 * @var int         $is_subscribed
 * @var array|false $cancelled_orders  (cancelled tab)
 * @var array       $draft_orders      (drafts tab)
 *
 * pending / approval / completed rows are loaded by assets/customer-v2/js/orders-list.js
 * from the existing api/customer/orders endpoints (same filters as before).
 */
$base = base_url();
$nav  = pt_nav_data();

$tabs = array(
  'pending'   => array('customer/pending_orders', 'Pending'),
  'approval'  => array('customer/pending_for_approval', 'Awaiting approval'),
  'completed' => array('customer/completed_orders', 'Completed'),
);
if ($nav['show_cancelled']) { $tabs['cancelled'] = array('customer/cancelled_orders', 'Cancelled'); }
if ($nav['is_subscribed'])  { $tabs['drafts']    = array('customer/unpaid_orders', 'Drafts / unpaid'); }

$ajax = array(
  'pending'   => 'api/customer/orders',
  'approval'  => 'api/customer/orders/pending_for_approval',
  'completed' => 'api/customer/orders/completed',
);
$is_ajax = isset($ajax[$tab]);

$intro = array(
  'pending'   => 'Orders our designers are working on. Edit, rush or cancel orders that are not assigned yet.',
  'approval'  => 'Designs that are waiting for you. Approve them or request changes.',
  'completed' => 'Finished orders with their final files.',
  'cancelled' => 'Orders you cancelled.',
  'drafts'    => 'Orders you started but have not submitted or paid for yet.',
);

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$data = array('title' => $tabs[$tab][1] . ' orders | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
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
  <div class="np od">

    <header class="od-head">
      <div>
        <h1 class="od-title">Orders</h1>
        <p class="od-lede"><?php echo $intro[$tab]; ?></p>
      </div>
      <div class="od-head-actions">
        <a href="<?php echo $base; ?>customer/requested_additional_file" class="np-btn np-btn-ghost od-request-page-link">Final file requests <span><?php echo (int) $nav['file_requests']; ?></span></a>
        <a href="<?php echo $base . ($nav['is_subscribed'] ? 'customer/manage_order' : 'customer/upgrade_package'); ?>" class="np-btn np-btn-primary"><?php echo $nav['is_subscribed'] ? 'New order' : 'Choose a plan'; ?></a>
      </div>
    </header>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <section class="od-card" id="odCard" aria-label="<?php echo html_escape($tabs[$tab][1]); ?> orders">

      <div class="od-tools">
        <nav class="od-pills" aria-label="Order lists">
          <?php foreach ($tabs as $key => $t) { $on = ($key === $tab); ?>
            <a class="od-pill" href="<?php echo $base . $t[0]; ?>" aria-pressed="<?php echo $on ? 'true' : 'false'; ?>"<?php echo $on ? ' aria-current="page"' : ''; ?>>
              <?php echo html_escape($t[1]); ?><span class="n"><?php echo (int) $counts[$key]; ?></span>
            </a>
          <?php } ?>
          <?php if ($nav['is_payg']) { ?>
            <a class="od-pill" href="<?php echo $base; ?>customer/quotation">Quotations<?php echo $nav['quote_count'] ? '<span class="n">' . (int) $nav['quote_count'] . '</span>' : ''; ?></a>
            <a class="od-pill" href="<?php echo $base; ?>customer/payment_confirmation_order">Payment confirmation</a>
          <?php } ?>
        </nav>

        <?php if ($is_ajax) { ?>
        <form class="od-toolrow v2-filters" id="odFilters" role="search" onsubmit="return false;">
          <div class="od-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <label class="np-sr" for="odSearch">Search orders</label>
            <input type="search" id="odSearch" name="keywords" class="np-control" placeholder="Search by order name or number" autocomplete="off">
            <button type="button" class="od-clear" id="odClear" aria-label="Clear search" hidden>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
          </div>
          <?php if ($tab === 'pending') { ?>
          <div class="v2-select">
            <label class="np-sr" for="odStage">Stage</label>
            <select id="odStage" name="stage_status" class="np-control">
              <option value="">All stages</option>
              <option value="pending_for_assign">Pending (to be assigned)</option>
              <option value="pending_for_design">Pending for design</option>
              <option value="work_in_progress">Work in progress</option>
              <option value="pending_for_approval">Pending for approval</option>
              <option value="pending_for_printable_file">Pending for final file</option>
            </select>
          </div>
          <?php } ?>
          <div class="v2-select">
            <label class="np-sr" for="odDir">Sort</label>
            <select id="odDir" name="order_direction" class="np-control">
              <option value="">Oldest first</option>
              <option value="desc">Newest first</option>
            </select>
          </div>
        </form>
        <?php } ?>
      </div>

      <div class="od-scroll">
        <table class="od-table v2-table">
          <caption class="np-sr"><?php echo html_escape($tabs[$tab][1]); ?> orders</caption>

          <?php if ($is_ajax) { ?>
            <thead><tr>
              <th scope="col"><span class="v2-th">Order</span></th>
              <th scope="col"><span class="v2-th">Project</span></th>
              <th scope="col"><span class="v2-th">Posted</span></th>
              <th scope="col"><span class="v2-th">Due date</span></th>
              <th scope="col"><span class="v2-th">Status</span></th>
              <th scope="col"><span class="np-sr">Actions</span></th>
            </tr></thead>
            <tbody id="odBody" aria-live="polite" aria-busy="true">
              <tr class="od-empty"><td colspan="6">Loading orders…</td></tr>
            </tbody>

          <?php } elseif ($tab === 'cancelled') { ?>
            <thead><tr>
              <th scope="col"><span class="v2-th">Order</span></th>
              <th scope="col"><span class="v2-th">Project</span></th>
              <th scope="col"><span class="v2-th">Cancelled on</span></th>
              <th scope="col"><span class="v2-th">Status</span></th>
              <th scope="col"><span class="np-sr">Actions</span></th>
            </tr></thead>
            <tbody>
              <?php if (!empty($cancelled_orders)) { foreach ($cancelled_orders as $o) { $id = (int) $o->id; ?>
                <tr data-href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>">
                  <td data-label="Order" class="od-order">#<?php echo $id; ?></td>
                  <td data-label="Project" class="od-main"><a class="od-name" href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>"><?php echo html_escape(!empty($o->order_name) ? $o->order_name : 'Untitled order'); ?></a></td>
                  <td data-label="Cancelled on"><?php echo !empty($o->cancel_date) ? pt_date($o->cancel_date) : '—'; ?></td>
                  <td data-label="Status"><span class="np-chip bad">Cancelled</span></td>
                  <td class="od-act"><a class="np-btn np-btn-ghost np-sm" href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>">View</a></td>
                </tr>
              <?php } } else { ?>
                <tr class="od-empty"><td colspan="5"><strong>No cancelled orders</strong>Orders you cancel will be listed here.</td></tr>
              <?php } ?>
            </tbody>

          <?php } else { /* drafts */ ?>
            <thead><tr>
              <th scope="col"><span class="v2-th">Project</span></th>
              <th scope="col"><span class="v2-th">Started</span></th>
              <th scope="col" class="num"><span class="v2-th">Amount</span></th>
              <th scope="col"><span class="v2-th">Status</span></th>
              <th scope="col"><span class="np-sr">Actions</span></th>
            </tr></thead>
            <tbody>
              <?php if (!empty($draft_orders)) { foreach ($draft_orders as $o) {
                $id = (int) $o->id;
                $processing = isset($o->payment_status) && in_array($o->payment_status, array('pending', 'processing'), true);
                $amount = (isset($o->grand_total) && $o->grand_total !== '' && is_numeric($o->grand_total)) ? '$' . number_format((float) $o->grand_total, 2) : '—';
              ?>
                <tr>
                  <td data-label="Project" class="od-main"><span class="od-name"><?php echo html_escape(!empty($o->order_name) ? $o->order_name : 'Untitled order'); ?></span></td>
                  <td data-label="Started"><?php echo !empty($o->date_added) ? pt_date($o->date_added) : '—'; ?></td>
                  <td data-label="Amount" class="num"><?php echo $amount; ?></td>
                  <td data-label="Status"><?php echo $processing ? '<span class="np-chip todo">Payment processing</span>' : '<span class="np-chip vp-chip">Draft</span>'; ?></td>
                  <td class="od-act">
                    <?php if ($processing) { ?>
                      <span class="v2-muted">Your order is being processed</span>
                    <?php } else { ?>
                      <a class="np-btn np-btn-primary np-sm" href="<?php echo $base; ?>customer/manage_order?id=<?php echo $id; ?>">Complete order</a>
                    <?php } ?>
                  </td>
                </tr>
              <?php } } else { ?>
                <tr class="od-empty"><td colspan="5"><strong>No drafts</strong>Orders you start and save for later will appear here.<br>
                  <a class="np-btn np-btn-primary np-sm" href="<?php echo $base; ?>customer/manage_order">New order</a></td></tr>
              <?php } ?>
            </tbody>
          <?php } ?>
        </table>
      </div>

      <?php if ($is_ajax) { ?>
      <div class="od-foot">
        <p class="od-summary" id="odSummary" aria-live="polite"></p>
        <div class="od-size">
          <label for="odSize">Rows per page</label>
          <select id="odSize" name="page_limit" class="np-control">
            <option value="10">10</option><option value="25">25</option><option value="50">50</option>
          </select>
        </div>
        <nav class="od-pager" id="odPager" aria-label="Pagination"></nav>
      </div>
      <?php } ?>
    </section>
  </div>
</div>

<?php if ($tab === 'pending' && $is_subscribed) { ?>
<dialog class="bl-dialog" id="cancelDialog" aria-labelledby="cancelTitle">
  <form id="cancelForm" novalidate>
    <h3 id="cancelTitle">Cancel this order?</h3>
    <p id="cancelText">This can't be undone. Enter your account password to confirm.</p>
    <div class="np-field v2-dialog-field">
      <label class="np-label" for="cancelPassword">Password</label>
      <input type="password" id="cancelPassword" class="np-control" autocomplete="current-password" required>
      <p class="np-err" id="cancelError" role="alert"></p>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-cancel>Keep order</button>
      <button type="submit" class="np-btn np-btn-primary subscription-cancel-confirm" id="cancelSubmit">Cancel order</button>
    </div>
  </form>
</dialog>
<?php } ?>

<?php if ($is_ajax) { ?>
<script>
  window.ORDERS_V2 = {
    base: <?php echo json_encode($base); ?>,
    endpoint: <?php echo json_encode($base . $ajax[$tab]); ?>,
    pageUrl: <?php echo json_encode($base . $tabs[$tab][0]); ?>,
    tab: <?php echo json_encode($tab); ?>,
    canCancel: <?php echo ($tab === 'pending' && $is_subscribed) ? 'true' : 'false'; ?>
  };
</script>
<?php } ?>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => $is_ajax ? array('orders-list') : array())); ?>
</body>
</html>
