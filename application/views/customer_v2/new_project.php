<?php
/**
 * Start a project / Request a quotation (v2 design) — single page.
 * Rendered by Customer::_new_project_v2(). Behaviour: assets/customer-v2/js/new-order.js
 *
 * Submission: new-order.js calls customer/new_project_save (creates the draft + line items),
 * then submits this form to the existing customer/add_order_details handler, which saves the
 * details/attachments and redirects to customer/preview_order (existing review + checkout).
 *
 * @var array      $categories
 * @var array      $lists          output_file|medium|style|orientation => [{id,name}]
 * @var float      $rush_amount
 * @var float      $package_price
 * @var array|null $draft
 * @var bool       $limit_reached
 * @var string     $limit_message
 */
$base = base_url();
$nav  = pt_nav_data();
$subscribed = $nav['is_subscribed'];

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$config = array(
  'base'          => $base,
  'saveUrl'       => $base . 'customer/new_project_save',
  'draftsUrl'     => $subscribed ? $base . 'customer/unpaid_orders' : $base . 'customer/quotation',
  'subscribed'    => (bool) $subscribed,
  'shopify'       => !empty($is_shopify),   // line items show only description + attachments
  'rushAmount'    => (float) $rush_amount,
  'packagePrice'  => (float) $package_price,
  'categories'    => $categories,
  'lists'         => $lists,
  'draft'         => $draft,
);
$data = array('page_css' => array('new-project', 'lightbox'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php $this->load->view('customer_v2/partials/head', $data); ?>
</head>
<body class="dash np-body">
<?php $this->load->view('google_analytics_body_tag'); ?>
<?php $this->load->view('customer_v2/partials/topnav'); ?>

<div class="main">
  <div class="np">

    <a href="<?php echo $base; ?>customer/<?php echo $subscribed ? 'pending_orders' : 'quotation'; ?>" class="np-back">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      <?php echo $subscribed ? 'Back to orders' : 'Back to quotations'; ?>
    </a>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <?php if ($limit_reached) { ?>
      <section class="np-block v2-limit" aria-labelledby="limitTitle">
        <h1 id="limitTitle" class="bl-h1 v2-limit-title">You’ve reached your order limit</h1>
        <p class="np-lede"><?php echo html_escape($limit_message ? $limit_message : 'Your order creation limit has been reached.'); ?> Upgrade your package to create more orders.</p>
        <a class="np-btn np-btn-primary" href="<?php echo $base; ?>customer/upgrade_package">View packages</a>
      </section>
    <?php } else { ?>

    <form id="npForm" action="<?php echo $base; ?>customer/add_order_details" method="post" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="order_temporary_id" id="orderTempId" value="<?php echo $draft ? (int) $draft['id'] : ''; ?>">
      <input type="hidden" name="sub_total" id="fSubTotal" value="0">
      <input type="hidden" name="priority_total" id="fPriorityTotal" value="0">
      <input type="hidden" name="grand_total" id="fGrandTotal" value="0">
      <input type="hidden" name="user_phone" id="fUserPhone" value="">

      <div class="np-layout">
        <div class="np-main">
          <h1 class="np-sr"><?php echo $subscribed ? 'Start a new project' : 'Request a quotation'; ?></h1>

          <section class="np-hero">
            <div class="np-title-wrap" id="titleWrap">
              <label for="projectName" class="np-sr">Project name</label>
              <input type="text" id="projectName" name="order_name" class="np-title" placeholder="Name your project" autocomplete="off" maxlength="120"
                value="<?php echo $draft ? html_escape($draft['order_name']) : ''; ?>">
              <p class="np-hint">This is how the order appears in your list, so pick something you'll recognize later.</p>
              <p class="np-err">Give your project a name to continue.</p>
            </div>
          </section>

          <section class="np-block" aria-labelledby="pickHead">
            <h2 id="pickHead">What do you need designed?</h2>
            <p class="np-lede">Pick every type you need. Each one becomes a line item below.</p>
            <div class="np-tabs" id="catTabs" role="tablist" aria-label="Design categories"></div>
            <div class="np-tiles" id="catGrid" role="tabpanel"></div>
            <div class="v2-flash ok v2-upsell" id="upsell" hidden>
              <span>Great news! Your selection is worth more than our monthly package. Subscribe for unlimited orders.</span>
              <a class="np-btn np-btn-primary np-sm" href="<?php echo $base; ?>customer/upgrade_package">See packages</a>
            </div>
          </section>

          <section class="np-block" aria-labelledby="liHead">
            <h2 id="liHead">Line items</h2>
            <p class="np-lede">Fill in the details for each design. Required fields are marked with *.</p>
            <div id="lineItems" class="np-li-list"></div>
            <div class="np-empty" id="emptyState">No line items yet. Pick a design type above and its details will appear here.</div>
          </section>

          <section class="np-block" aria-labelledby="prefHead">
            <h2 id="prefHead">Order preferences</h2>
            <p class="np-lede">These apply to the whole project, so you only answer them once.</p>
            <div class="np-prefs" id="prefs">
              <label class="np-switch">
                <input type="checkbox" id="aiTools" name="ai_tool" value="1"<?php echo ($draft && $draft['ai_tool']) ? ' checked' : ''; ?>>
                <span class="track" aria-hidden="true"></span>
                <span><b>Is it OK to use AI tools?</b><small>Lets the designer use AI tools on this project.</small></span>
              </label>
              <label class="np-switch">
                <input type="checkbox" id="wantPrint" name="want_print" value="1"<?php echo ($draft && !empty($draft['want_print'])) ? ' checked' : ''; ?>>
                <span class="track" aria-hidden="true"></span>
                <span><b>Do you want us to print?</b><small>Turn on if you'd like us to print your designs once they're finished.</small></span>
              </label>
              <fieldset class="np-fs">
                <legend class="np-label">Does this order require design approval?<span class="np-req" aria-hidden="true">*</span></legend>
                <div class="np-seg">
                  <label><input type="radio" name="approval_type" value="myself" checked><span>Myself</span></label>
                  <label><input type="radio" name="approval_type" value="customer"><span>Customer</span></label>
                </div>
                <div class="np-cust" id="custBox" hidden>
                  <div class="np-field" data-req="email">
                    <label class="np-label" for="custEmail">Customer email<span class="np-req" aria-hidden="true">*</span></label>
                    <input type="email" id="custEmail" name="approval_email" class="np-control" placeholder="name@example.com" autocomplete="off">
                    <p class="np-err">Enter a valid email address.</p>
                  </div>
                  <div class="np-field" data-req="phone">
                    <label class="np-label" for="custPhone">Customer phone number<span class="np-req" aria-hidden="true">*</span></label>
                    <input type="tel" id="custPhone" class="np-control" inputmode="tel" placeholder="+1 555 123 4567" autocomplete="off">
                    <p class="np-help v2-help-under">Include the country code, for example +1.</p>
                    <p class="np-err">Enter a valid phone number.</p>
                  </div>
                </div>
              </fieldset>
            </div>
          </section>
        </div>

        <aside class="np-rail" aria-label="Project summary">
          <div class="np-sum">
            <h2 class="np-sum-name muted" id="sumName">Untitled project</h2>
            <div class="np-sum-list" id="sumList"></div>
            <dl class="np-sum-stats">
              <div><dt>Line items</dt><dd id="sumCount">0</dd></div>
              <?php if ($subscribed && empty($is_shopify)) { ?><div><dt>Earliest due date</dt><dd id="sumDue">Not set</dd></div><?php } ?>
              <div<?php echo !empty($is_shopify) ? ' hidden' : ''; ?>><dt>Rush order total</dt><dd id="sumRush"><?php echo $subscribed ? '$0.00' : 'Quoted'; ?></dd></div>
              <div class="total"><dt><?php echo $subscribed ? 'Total payable' : 'Price'; ?></dt><dd id="sumTotal"><?php echo $subscribed ? '$0.00' : 'Quoted after review'; ?></dd></div>
            </dl>
            <button type="button" class="np-btn np-btn-ghost np-wide js-draft">Save draft</button>
            <button type="button" class="np-btn np-btn-primary np-wide js-review"><?php echo $subscribed ? 'Review order' : 'Review request'; ?></button>
            <a href="<?php echo $base; ?>customer/dashboard" class="np-cancel">Cancel</a>
          </div>
        </aside>
      </div>
    </form>
    <?php } ?>
  </div>
</div>

<?php if (!$limit_reached) { ?>
<div class="np-bar" id="mobileBar">
  <div class="np-bar-text"><b id="barMain">No line items yet</b><span id="barSub"><?php echo $subscribed ? 'Total payable $0.00' : 'Price quoted after review'; ?></span></div>
  <div class="np-bar-actions">
    <button type="button" class="np-btn np-btn-ghost js-draft">Save draft</button>
    <button type="button" class="np-btn np-btn-primary js-review">Review</button>
  </div>
</div>

<dialog class="np-preview-dialog" id="orderPreviewDialog" aria-labelledby="orderPreviewTitle" aria-describedby="orderPreviewDescription">
  <div class="np-preview-head">
    <p class="np-preview-eyebrow"><?php echo $subscribed ? 'ORDER REVIEW' : 'QUOTATION REQUEST'; ?></p>
    <h2 id="orderPreviewTitle"><?php echo $subscribed ? 'Review your order' : 'Review your request'; ?></h2>
    <p id="orderPreviewDescription"><?php echo $subscribed
      ? 'Check your project details before continuing. Your order is saved, then you’ll confirm it on the next page.'
      : 'Check your project details before continuing. We’ll save your request, then you can submit it for a quotation on the next page.'; ?></p>
  </div>
  <div class="np-preview-content">
    <h3 id="previewProjectName"></h3>
    <p class="np-preview-preferences" id="previewPreferences"></p>
    <div class="np-preview-items" id="previewItems"></div>
    <?php if ($subscribed) { ?>
    <dl class="np-preview-total"><dt>Total payable</dt><dd id="previewTotal"></dd></dl>
    <?php } ?>
  </div>
  <div class="np-preview-actions">
    <button type="button" class="np-btn np-btn-ghost" id="editOrder">Back to editing</button>
    <button type="button" class="np-btn np-btn-primary" id="confirmOrder">Save and continue</button>
  </div>
</dialog>

<div class="v2-busy" id="busy" hidden><div class="v2-busy-card" role="status"><span class="v2-spinner" aria-hidden="true"></span><span id="busyText">Saving your project…</span></div></div>

<script>window.NEW_ORDER_V2 = <?php echo json_encode($config, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;</script>
<?php } ?>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => $limit_reached ? array() : array('lightbox', 'new-order'))); ?>
</body>
</html>
