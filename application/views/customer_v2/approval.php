<?php
/**
 * Design approval (v2 design, "Mockup approval" from the view-project mockup).
 * Rendered by Customer::approveDesign() → _approval_v2(). Behaviour: assets/customer-v2/js/approval.js
 *
 * Forms post to the existing handlers with the same fields as before:
 *   one design  -> customer/approve_decline_order_design      (orderdesignid = one id)
 *   all designs -> customer/approve_decline_all_order_design  (orderdesignid = "id, id, …")
 *   fields: action (approve|decline), order_id, approval_design_id, approve_design_description |
 *           decline_design_description, design_attachment[] (decline only), customer_signature, agree_terms
 *
 * @var object $order_details
 * @var array  $designs   id, file, link, note, status, reason, declined, withdraw, date, can_act
 * @var array  $bulk      approve (bool), decline (bool), ids
 * @var array  $counts    status => count
 * @var array  $review    status, sent, answered, withdraw
 */
$base = base_url();
$o    = $order_details;
$id   = (int) $o->id;
$e    = function ($v) { return html_escape((string) $v); };
$order_name = !empty($o->order_name) ? $o->order_name : 'Order #' . $id;

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$labels = array(
  'pending'  => array('Awaiting your review', 'pending'),
  'approved' => array('Approved', 'approved'),
  'declined' => array('Changes requested', 'changes'),
  'withdraw' => array('Withdrawn', 'pending'),
);
$total    = count($designs);
$approved = isset($counts['approved']) ? $counts['approved'] : 0;
$declined = isset($counts['declined']) ? $counts['declined'] : 0;
$pending  = isset($counts['pending']) ? $counts['pending'] : 0;

if ($review['status'] === 'withdraw') {
  $state = array('Withdrawn by the team', '');
} elseif ($total && $approved === $total) {
  $state = array('All designs approved', 'is-approved');
} elseif ($pending === $total) {
  $state = array('Awaiting your review', '');
} elseif ($pending) {
  $state = array(($total - $pending) . ' of ' . $total . ' answered', '');
} else {
  $state = array($declined ? 'Changes requested' : 'Review complete', '');
}

$data = array('page_css' => array('new-project', 'view-project', 'lightbox', 'billing'));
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
  <div class="np">

    <a href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>" class="np-back">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      Back to order
    </a>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo !empty($message) ? $e(strip_tags($message)) : ''; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $e(strip_tags($message)) : 'Something went wrong. Please try again.'; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if ($review['status'] === 'withdraw') { ?>
      <div class="v2-flash warn v2-flash-top" role="note"><span>The team withdrew these designs<?php echo $review['withdraw'] !== '' ? ': ' . $e($review['withdraw']) : '.'; ?> They will send new designs for you to review.</span></div>
    <?php } ?>

    <div class="np-layout">
      <div class="np-main">

        <header class="vp-hero">
          <div class="vp-hero-top">
            <div class="vp-heading">
              <h1 class="vp-title"><?php echo $e($order_name); ?></h1>
              <div class="vp-meta">
                <span><span class="k">Order</span> #<?php echo $id; ?></span>
                <?php if ($review['sent']) { ?><span><span class="k">Sent for review</span> <?php echo pt_date($review['sent']); ?></span><?php } ?>
                <?php if ($review['answered']) { ?><span><span class="k">Answered</span> <?php echo pt_date($review['answered']); ?></span><?php } ?>
              </div>
            </div>
          </div>
        </header>

        <section class="np-block vp-feature-block" aria-labelledby="mockupTitle">
          <div class="vp-feature-head">
            <div>
              <p class="vp-eyebrow">DESIGN REVIEW</p>
              <h2 id="mockupTitle">Mockup approval</h2>
              <p class="np-lede"><?php echo $pending && $review['status'] !== 'withdraw'
                ? 'Review each design, read the designer’s note, and approve it or request changes. We start the final files once every design is approved.'
                : 'Your answers for this set of designs.'; ?></p>
            </div>
            <span class="vp-approval-state <?php echo $state[1]; ?>" aria-live="polite"><?php echo $e($state[0]); ?></span>
          </div>

          <div class="vp-mockup-card">
            <?php if (!$designs) { ?>
              <p class="vp-no-files">There are no designs in this review.</p>
            <?php } ?>
            <?php foreach ($designs as $i => $d) {
              $st = isset($labels[$d['status']]) ? $labels[$d['status']] : array(ucwords($d['status']), 'pending');
              $name = $d['note'] !== '' ? $d['note'] : ($d['file'] ? $d['file']['name'] : 'Design ' . ($i + 1));
              $is_img = $d['file'] && $d['file']['is_image'] && $d['file']['view']; ?>
              <article class="vp-mockup-item<?php echo $is_img ? '' : ' v2-mockup-nofile'; ?>" id="design-<?php echo $d['id']; ?>">
                <?php if ($is_img) { ?>
                  <button type="button" class="vp-mockup-preview v2-preview" data-src="<?php echo $e($d['file']['view']); ?>" data-name="<?php echo $e($name); ?>" data-desc="" aria-label="Preview design <?php echo $i + 1; ?>">
                    <img src="<?php echo $e($d['file']['view']); ?>" alt="Design <?php echo $i + 1; ?>" loading="lazy">
                    <span class="vp-preview-hint">Click to enlarge</span>
                  </button>
                <?php } ?>
                <div class="vp-mockup-info">
                  <div class="vp-mockup-card-title">
                    <div><span class="vp-file-kicker">DESIGN <?php echo $i + 1; ?> OF <?php echo $total; ?><?php echo $d['date'] ? ' · ' . pt_date($d['date']) : ''; ?></span>
                      <h3><?php echo $e($name); ?></h3></div>
                    <span class="vp-mockup-decision <?php echo $st[1]; ?>"><?php echo $e($st[0]); ?></span>
                  </div>
                  <?php if (!$is_img && $d['file']) { ?>
                    <p class="v2-file-line"><span class="np-thumb" aria-hidden="true"><?php echo $e(strtoupper(substr($d['file']['ext'] ?: 'file', 0, 4))); ?></span><?php echo $e($d['file']['name']); ?></p>
                  <?php } ?>
                  <?php if ($d['reason'] !== '') { ?><p class="vp-customer-comment"><b>Your comment:</b> <?php echo $e($d['reason']); ?></p><?php } ?>
                  <?php if ($d['declined']) { ?>
                    <p class="vp-customer-attachments"><b>Your attachment:</b> <a href="<?php echo $e($d['declined']['download']); ?>"><?php echo $e($d['declined']['name']); ?></a></p>
                  <?php } ?>
                  <?php if ($d['withdraw'] !== '') { ?><p class="vp-customer-comment"><b>Withdraw reason:</b> <?php echo $e($d['withdraw']); ?></p><?php } ?>
                  <div class="vp-mockup-actions v2-mt">
                    <?php if ($d['can_act']) { ?>
                      <button type="button" class="np-btn np-btn-primary np-sm" data-decide="approve" data-design="<?php echo $d['id']; ?>" data-name="<?php echo $e($name); ?>">Approve</button>
                      <button type="button" class="np-btn np-btn-ghost np-sm" data-decide="decline" data-design="<?php echo $d['id']; ?>" data-name="<?php echo $e($name); ?>">Request changes</button>
                    <?php } ?>
                    <?php if ($d['file'] && $d['file']['download']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($d['file']['download']); ?>">Download</a><?php } ?>
                    <?php if ($d['link']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($d['link']); ?>" target="_blank" rel="noopener">Open file link <span aria-hidden="true">↗</span></a><?php } ?>
                  </div>
                </div>
              </article>
            <?php } ?>
          </div>
        </section>
      </div>

      <aside class="np-rail" aria-label="Review summary">
        <div class="np-sum">
          <h2 class="np-sum-name"><?php echo $e($order_name); ?></h2>
          <dl class="np-sum-stats">
            <div><dt>Order</dt><dd>#<?php echo $id; ?></dd></div>
            <div><dt>Designs</dt><dd><?php echo $total; ?></dd></div>
            <div><dt>Approved</dt><dd><?php echo $approved; ?></dd></div>
            <div><dt>Changes requested</dt><dd><?php echo $declined; ?></dd></div>
            <div class="total"><dt>Waiting for you</dt><dd><?php echo $review['status'] === 'withdraw' ? 0 : $pending; ?></dd></div>
          </dl>
          <?php if ($bulk['approve']) { ?>
            <button type="button" class="np-btn np-btn-primary np-wide" data-decide-all="approve"><?php echo $total > 1 ? 'Approve all designs' : 'Approve design'; ?></button>
          <?php } ?>
          <?php if ($bulk['decline']) { ?>
            <button type="button" class="np-btn np-btn-ghost np-wide" data-decide-all="decline"><?php echo $total > 1 ? 'Request changes on all' : 'Request changes'; ?></button>
          <?php } ?>
          <a class="np-btn np-btn-ghost np-wide" href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>&amp;comments=1#notesSection">Ask a question</a>
        </div>
      </aside>
    </div>
  </div>
</div>

<!-- Approve / request changes. The script switches the form between the single and "all" handlers. -->
<dialog class="bl-dialog v2-form-dialog" id="decideDialog" aria-labelledby="decideTitle">
  <form method="post" id="decideForm" enctype="multipart/form-data" novalidate
        data-one="<?php echo $base; ?>customer/approve_decline_order_design"
        data-all="<?php echo $base; ?>customer/approve_decline_all_order_design"
        action="<?php echo $base; ?>customer/approve_decline_order_design">
    <h3 id="decideTitle">Approve design</h3>
    <p id="decideText"></p>
    <input type="hidden" name="action" value="approve">
    <input type="hidden" name="order_id" value="<?php echo $id; ?>">
    <input type="hidden" name="approval_design_id" value="<?php echo (int) $approval_design_id; ?>">
    <input type="hidden" name="orderdesignid" value="" data-all-ids="<?php echo $e($bulk['ids']); ?>">
    <div class="np-field v2-dialog-field" data-req="text">
      <label class="np-label" for="decideComment" id="decideCommentLabel">Comments<span class="np-req" aria-hidden="true">*</span></label>
      <textarea id="decideComment" name="approve_design_description" class="np-control" rows="3" maxlength="2000"></textarea>
      <p class="np-err">Add a comment.</p>
    </div>
    <div class="np-field v2-dialog-field" id="decideFileField" hidden>
      <label class="np-label" for="decideFile">Reference file <span class="np-opt">(optional)</span></label>
      <input type="file" id="decideFile" name="design_attachment[]" class="np-control">
      <p class="np-hint">Attach a sketch or example to show the changes you want.</p>
    </div>
    <div class="np-field v2-dialog-field" data-req="text">
      <label class="np-label" for="decideSign">Signature<span class="np-req" aria-hidden="true">*</span></label>
      <input type="text" id="decideSign" name="customer_signature" class="np-control" autocomplete="name" placeholder="<?php echo $e($signature !== '' ? $signature : 'Type your full name'); ?>">
      <p class="np-err">Type your name as your signature.</p>
    </div>
    <div class="np-field v2-dialog-field" data-req="check">
      <label class="np-check-row"><input type="checkbox" name="agree_terms" value="1" id="decideTerms"><span>I agree to the <a href="<?php echo $base; ?>terms_conditions" target="_blank" rel="noopener">Terms &amp; Conditions</a>.</span></label>
      <p class="np-err">Please agree to the Terms &amp; Conditions.</p>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-dialog>Cancel</button>
      <button type="submit" class="np-btn np-btn-primary" id="decideSubmit">Approve</button>
    </div>
  </form>
</dialog>

<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('lightbox', 'approval'))); ?>
</body>
</html>
