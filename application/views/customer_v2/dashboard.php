<?php
/**
 * Customer dashboard (v2 design).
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
$nav        = pt_nav_data();
$first_name = $nav['first_name'];
$new_label  = $nav['is_subscribed'] ? 'New order' : 'Choose a plan';
// Pay-as-you-go is no longer offered: customers without a subscription choose a plan before ordering.
$new_href   = $base . ($nav['is_subscribed'] ? 'customer/manage_order' : 'customer/upgrade_package');

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$status_class = array(
  'pending_for_approval'       => 'awaiting',
  'pending_for_printable_file' => 'final',
  'completed'                  => 'completed',
  'cancelled'                  => 'cancelled',
);

/** One order row in the mockup's .project-row style. */
$project_row = function ($o) use ($base, $status_class) {
  $id    = isset($o->id) ? (int) $o->id : 0;
  $name  = (isset($o->order_name) && $o->order_name !== '') ? $o->order_name : 'Untitled order';
  $stage = isset($o->stage_status) ? $o->stage_status : '';
  $label = pt_stage_label($stage);
  $meta  = array('Order #' . $id);
  if (!empty($o->added_date)) { $meta[] = 'Posted ' . pt_date($o->added_date); }
  if (!empty($o->due_date))   { $meta[] = 'Due ' . pt_date($o->due_date); }
  $action = ($stage === 'pending_for_approval') ? 'Review design' : 'View order details';
  $href   = $base . 'customer/order_details?id=' . $id;
  $mark   = function_exists('mb_substr') ? mb_strtoupper(mb_substr(trim($name), 0, 1)) : strtoupper(substr(trim($name), 0, 1));

  return '<article class="project-row">'
       . '<div class="project-main"><span class="project-mark" aria-hidden="true">' . html_escape($mark) . '</span>'
       . '<div class="project-info"><h3>' . html_escape($name) . '</h3><p>' . html_escape(implode(' · ', $meta)) . '</p></div></div>'
       . '<span class="project-status ' . (isset($status_class[$stage]) ? $status_class[$stage] : '') . '">' . html_escape($label[0]) . '</span>'
       . '<a class="project-action" href="' . $href . '">' . $action . ' <span aria-hidden="true">→</span></a>'
       . '</article>';
};

$data = array('title' => 'Dashboard | Printadors');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
</head>
<body class="dash customer-dash">
<?php $this->load->view('google_analytics_body_tag'); ?>
<?php $this->load->view('customer_v2/partials/topnav'); ?>

<div class="main">
  <main class="customer-home">

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <section class="welcome">
      <div class="welcome-copy">
        <p class="eyebrow">YOUR PRINTADORS SPACE</p>
        <h1>Welcome back<?php echo $first_name !== '' ? ', ' . html_escape($first_name) : ''; ?></h1>
        <p>Keep your projects moving. Here’s what’s happening with your designs.</p>
      </div>
      <a href="<?php echo $new_href; ?>" class="start-project">
        <span class="start-icon" aria-hidden="true">＋</span>
        <span><b><?php echo $nav['is_subscribed'] ? 'Start a project' : 'Choose a plan'; ?></b><small><?php echo $nav['is_subscribed'] ? 'Tell us what you’d like designed' : 'Subscribe to start placing orders'; ?></small></span>
        <span class="start-arrow" aria-hidden="true">↗</span>
      </a>
    </section>

    <section class="customer-stats" aria-label="Your account overview">
      <a class="customer-stat" href="<?php echo $base; ?>customer/pending_orders">
        <span class="stat-icon" aria-hidden="true"><?php echo pt_icon('clock', 18); ?></span>
        <span class="stat-copy"><span>Pending orders</span><b><?php echo (int) $stats['pending']; ?></b></span>
      </a>
      <a class="customer-stat" href="<?php echo $base; ?>customer/pending_for_approval">
        <span class="stat-icon waiting" aria-hidden="true"><?php echo pt_icon('eye', 18); ?></span>
        <span class="stat-copy"><span>Awaiting your approval</span><b><?php echo (int) $stats['pending_for_approval']; ?></b></span>
      </a>
      <a class="customer-stat" href="<?php echo $base; ?>customer/pending_orders?stage_status=pending_for_printable_file">
        <span class="stat-icon file" aria-hidden="true"><?php echo pt_icon('file', 18); ?></span>
        <span class="stat-copy"><span>Awaiting final file</span><b><?php echo (int) $stats['awaiting_final_file']; ?></b></span>
      </a>
      <a class="customer-stat" href="<?php echo $base; ?>customer/completed_orders">
        <span class="stat-icon done" aria-hidden="true"><?php echo pt_icon('check', 18); ?></span>
        <span class="stat-copy"><span>Completed</span><b><?php echo (int) $stats['completed']; ?></b></span>
      </a>
    </section>

    <div class="home-grid">
      <div class="home-main">

        <?php if ($approval_queue) { ?>
        <section class="projects-panel" aria-labelledby="approvalTitle">
          <div class="section-heading">
            <div><p class="eyebrow">NEEDS YOUR REVIEW</p><h2 id="approvalTitle">Waiting for your approval</h2></div>
            <a href="<?php echo $base; ?>customer/pending_for_approval" class="text-link">View all <span aria-hidden="true">→</span></a>
          </div>
          <div class="project-list"><?php foreach ($approval_queue as $o) { echo $project_row($o); } ?></div>
        </section>
        <?php } ?>

        <?php if ($final_file_queue) { ?>
        <section class="projects-panel" aria-labelledby="finalTitle">
          <div class="section-heading">
            <div><p class="eyebrow">ON THE WAY</p><h2 id="finalTitle">Pending for final file</h2></div>
            <a href="<?php echo $base; ?>customer/pending_orders?stage_status=pending_for_printable_file" class="text-link">View all <span aria-hidden="true">→</span></a>
          </div>
          <div class="project-list"><?php foreach ($final_file_queue as $o) { echo $project_row($o); } ?></div>
        </section>
        <?php } ?>

        <section class="projects-panel" aria-labelledby="projectsTitle">
          <div class="section-heading">
            <div><p class="eyebrow">YOUR WORK</p><h2 id="projectsTitle">Recent projects</h2></div>
            <a href="<?php echo $base; ?>customer/pending_orders" class="text-link">View all orders <span aria-hidden="true">→</span></a>
          </div>
          <div class="project-list">
            <?php if ($latest_order) { foreach ($latest_order as $o) { echo $project_row($o); } } else { ?>
              <p class="project-list-empty">No projects yet. <a href="<?php echo $new_href; ?>"><?php echo $new_label; ?> →</a></p>
            <?php } ?>
          </div>
        </section>
      </div>

      <aside class="home-side">
        <section class="next-step" aria-labelledby="nextStepTitle">
          <span class="side-icon" aria-hidden="true">✦</span>
          <p class="eyebrow">A GOOD NEXT STEP</p>
          <h2 id="nextStepTitle">Have another idea?</h2>
          <p><?php echo $nav['is_subscribed'] ? 'Share the details with us and we’ll help bring your next design to life.' : 'Tell us what you need and we’ll send you a quotation.'; ?></p>
          <a href="<?php echo $new_href; ?>" class="side-link"><?php echo $nav['is_subscribed'] ? 'Create a project' : 'Choose a plan'; ?> <span aria-hidden="true">→</span></a>
        </section>

        <section class="help-panel" aria-labelledby="accountLinksTitle">
          <p class="eyebrow">ACCOUNT</p>
          <h2 id="accountLinksTitle">Everything in one place</h2>
          <a href="<?php echo $base; ?>customer/invoices">
            <span class="link-icon" aria-hidden="true">▤</span>
            <span><b>Invoices</b><small><?php echo $invoices ? 'Latest: Invoice #' . (int) $invoices[0]->id . (isset($invoices[0]->added_date) ? ' · ' . pt_date($invoices[0]->added_date) : '') : 'View and download your invoices'; ?></small></span>
            <span class="link-arrow" aria-hidden="true">→</span>
          </a>
          <a href="<?php echo $base; ?>customer/messages">
            <span class="link-icon" aria-hidden="true">✉</span>
            <span><b>Notes</b><small>Messages on your orders</small></span>
            <?php if ($nav['unread_notes']) { ?><span class="link-badge" aria-label="<?php echo (int) $nav['unread_notes']; ?> unread"><?php echo (int) $nav['unread_notes']; ?></span><?php } else { ?><span class="link-arrow" aria-hidden="true">→</span><?php } ?>
          </a>
          <a href="<?php echo $base; ?>customer/requested_additional_file">
            <span class="link-icon" aria-hidden="true">⇩</span>
            <span><b>Requested final files</b><small>Extra file formats you asked for</small></span>
            <?php if ($nav['file_requests']) { ?><span class="link-badge" aria-label="<?php echo (int) $nav['file_requests']; ?> pending"><?php echo (int) $nav['file_requests']; ?></span><?php } else { ?><span class="link-arrow" aria-hidden="true">→</span><?php } ?>
          </a>
          <?php if ($nav['is_payg']) { ?>
          <a href="<?php echo $base; ?>customer/quotation">
            <span class="link-icon" aria-hidden="true">$</span>
            <span><b>Quotations</b><small>Prices sent by our team</small></span>
            <?php if ($nav['quote_count']) { ?><span class="link-badge"><?php echo (int) $nav['quote_count']; ?></span><?php } else { ?><span class="link-arrow" aria-hidden="true">→</span><?php } ?>
          </a>
          <?php } ?>
          <a href="<?php echo $base; ?>customer/upgrade_package">
            <span class="link-icon" aria-hidden="true">✦</span>
            <span><b>Subscription</b><small><?php echo $nav['is_subscribed'] ? 'View your package and upgrade' : 'Choose a package'; ?></small></span>
            <span class="link-arrow" aria-hidden="true">→</span>
          </a>
          <a href="<?php echo $base; ?>customer/profile_settings">
            <span class="link-icon" aria-hidden="true">◉</span>
            <span><b>Profile settings</b><small>Details, contacts and payment cards</small></span>
            <span class="link-arrow" aria-hidden="true">→</span>
          </a>
        </section>
      </aside>
    </div>
  </main>
</div>

<?php $this->load->view('customer_v2/partials/scripts'); ?>
</body>
</html>
