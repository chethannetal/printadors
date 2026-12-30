<?php
/**
 * Order details (v2 design, based on the "view project" mockup).
 * Data is prepared in Customer::_order_details_v2(). Behaviour: assets/customer-v2/js/order-details.js
 *
 * Forms post to the existing handlers (unchanged):
 *   notes            -> welcome/manage_notes
 *   share final file -> welcome/share_printable_file
 *   request file     -> customer/request_additional_file
 *   review           -> customer/review
 */
$base  = base_url();
$o     = $order_details;
$id    = (int) $o->id;
$nav   = pt_nav_data();
$stage = (string) $o->stage_status;
$stage_label = pt_stage_label($stage);
$chip = array('neutral' => 'vp-chip', 'info' => 'ready', 'warn' => 'todo', 'ok' => 'ready', 'bad' => 'bad');
$e = function ($v) { return html_escape((string) $v); };
$money = function ($v) { return '$' . number_format((float) $v, 2); };

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$create_url = function ($params) use ($base) { return $base . 'customer/create_product_page?' . http_build_query($params); };
$order_name = !empty($o->order_name) ? $o->order_name : 'Order #' . $id;

/** File thumbnail (image preview button or extension badge). */
$thumb = function ($file, $caption = '') use ($e) {
  if (!$file) { return '<span class="np-thumb" aria-hidden="true">—</span>'; }
  if ($file['is_image'] && $file['view']) {
    return '<button type="button" class="np-thumb v2-preview" data-src="' . $e($file['view']) . '" data-name="' . $e($file['name']) . '" data-desc="' . $e($caption) . '" aria-label="Preview ' . $e($file['name']) . '">'
         . '<img src="' . $e($file['view']) . '" alt="" loading="lazy"></button>';
  }
  return '<span class="np-thumb" aria-hidden="true">' . $e(strtoupper(substr($file['ext'] ?: 'file', 0, 4))) . '</span>';
};
$design_status = array(
  'approved' => array('Approved', 'approved'),
  'declined' => array('Changes requested', 'changes'),
  'pending'  => array('Awaiting review', 'pending'),
  'withdraw' => array('Withdrawn', 'pending'),
);
$approved_count = 0;
foreach ($designs as $d) { if ($d['status'] === 'approved') { $approved_count++; } }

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

    <a href="<?php echo $e($back_url); ?>" class="np-back">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 18l-6-6 6-6"/></svg>
      Back to orders
    </a>

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if ($has_display_notes && $stage !== 'cancelled') { ?>
      <div class="v2-flash warn v2-flash-top" role="note"><span>This order has notes. Please review them so you don’t miss any important details.</span><a class="np-btn np-btn-ghost np-sm" href="#notesSection">View notes</a></div>
    <?php } ?>

    <div class="np-layout">
      <div class="np-main">

        <header class="vp-hero">
          <div class="vp-hero-top">
            <div class="vp-heading">
              <h1 class="vp-title"><?php echo $e($order_name); ?></h1>
              <div class="vp-meta">
                <span class="np-chip <?php echo $chip[$stage_label[1]]; ?>"><?php echo $e($stage_label[0]); ?></span>
                <span><span class="k">Order</span> #<?php echo $id; ?></span>
                <?php if (!empty($o->date_added)) { ?><span><span class="k">Posted</span> <?php echo pt_date($o->date_added); ?></span><?php } ?>
                <?php if (!empty($o->due_date)) { ?><span><span class="k">Due</span> <?php echo pt_date($o->due_date); ?></span><?php } ?>
                <?php if (!empty($o->is_rush_order) && $o->is_rush_order == 1) { ?><span class="np-chip vp-chip">Rush order</span><?php } ?>
                <?php if (!empty($rush_pending)) { ?><span class="np-chip vp-chip">Rush payment processing</span><?php } ?>
              </div>
            </div>
            <div class="v2-hero-actions">
              <?php if ($stage === 'pending_for_assign') { ?>
                <a class="np-btn np-btn-ghost np-sm" href="<?php echo $base; ?>customer/edit_order?id=<?php echo $id; ?>">Edit order</a>
                <?php if ($o->is_rush_order != 1 && empty($rush_pending)) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $base; ?>customer/make_rush_order?id=<?php echo $id; ?>">Rush this order</a><?php } ?>
              <?php } ?>
              <?php if ($shopify['can_create_order']) { ?>
                <a class="np-btn np-btn-primary np-sm" href="<?php echo $e($create_url(array('design_id' => $id, 'entity_type' => 'order', 'design_name' => $o->order_name, 'image_urls' => json_encode($shopify['image_urls']), 'oid' => $id))); ?>"><span aria-hidden="true">＋</span> Create Shopify product</a>
              <?php } elseif ($shopify['order_url']) { ?>
                <a class="np-btn np-btn-primary np-sm" href="<?php echo $e($shopify['order_url']); ?>" target="_blank" rel="noopener">View product in Shopify <span aria-hidden="true">↗</span></a>
              <?php } elseif (!empty($shopify['needs_connect'])) { ?>
                <a class="np-btn np-btn-ghost np-sm" href="<?php echo $base; ?>shopify/connect" data-shopify-connect title="Connect your Shopify store to create products from these designs">Connect Shopify to create products</a>
              <?php } ?>
            </div>
          </div>
        </header>

        <?php if ($designs) { ?>
        <section class="np-block vp-feature-block" aria-labelledby="mockupTitle">
          <div class="vp-feature-head">
            <div>
              <p class="vp-eyebrow">DESIGN REVIEW</p>
              <h2 id="mockupTitle">Designs and mockups</h2>
              <p class="np-lede">Designs from your designer, with their notes and your responses.</p>
            </div>
            <?php if ($stage === 'pending_for_approval') { ?>
              <div class="v2-review-cta">
                <span class="vp-approval-state">Awaiting your review</span>
                <?php if (!empty($o->approval_link)) { ?><a class="np-btn np-btn-primary np-sm" href="<?php echo $base . 'customer/' . $e($o->approval_link); ?>">Review designs</a><?php } ?>
              </div>
            <?php } elseif ($approved_count) { ?>
              <span class="vp-approval-state is-approved"><?php echo $approved_count === count($designs) ? 'All designs approved' : $approved_count . ' of ' . count($designs) . ' approved'; ?></span>
            <?php } ?>
          </div>
          <div class="vp-mockup-card">
            <?php foreach ($designs as $i => $d) {
              $st = isset($design_status[$d['status']]) ? $design_status[$d['status']] : array(ucwords($d['status']), 'pending'); ?>
              <article class="vp-mockup-item<?php echo ($d['file'] && $d['file']['is_image']) ? '' : ' v2-mockup-nofile'; ?>">
                <?php if ($d['file'] && $d['file']['is_image'] && $d['file']['view']) { ?>
                  <button type="button" class="vp-mockup-preview v2-preview" data-src="<?php echo $e($d['file']['view']); ?>" data-name="<?php echo $e($d['file']['name']); ?>" data-desc="<?php echo $e($d['remarks']); ?>" aria-label="Preview design <?php echo $i + 1; ?>">
                    <img src="<?php echo $e($d['file']['view']); ?>" alt="Design <?php echo $i + 1; ?>" loading="lazy">
                    <span class="vp-preview-hint">Click to enlarge</span>
                  </button>
                <?php } ?>
                <div class="vp-mockup-info">
                  <div class="vp-mockup-card-title">
                    <div><span class="vp-file-kicker">DESIGN <?php echo $i + 1; ?><?php echo $d['date'] ? ' · ' . pt_date($d['date']) : ''; ?></span>
                      <h3><?php echo $d['file'] ? $e($d['file']['name']) : 'Design ' . ($i + 1); ?></h3></div>
                    <?php if ($d['status']) { ?><span class="vp-mockup-decision <?php echo $st[1]; ?>"><?php if ($st[1] === 'changes') { ?><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3.5 2.5 20h19L12 3.5z"/><path d="M12 10v4.5"/><path d="M12 17.3h.01"/></svg><?php } ?><?php echo $e($st[0]); ?></span><?php } ?>
                  </div>
                  <?php if ($d['remarks']) { ?>
                    <div class="vp-designer-comment"><b>Designer note</b><p><?php echo $e($d['remarks']); ?></p></div>
                  <?php } ?>
                  <?php if ($d['reason']) { ?><p class="vp-customer-comment"><b>Your feedback:</b> <?php echo $e($d['reason']); ?></p><?php } ?>
                  <?php if ($d['withdraw']) { ?><p class="vp-customer-comment"><b>Withdraw reason:</b> <?php echo $e($d['withdraw']); ?></p><?php } ?>
                  <?php if ($d['declined']) { ?>
                    <p class="vp-customer-attachments"><b>Your attachment:</b> <a href="<?php echo $e($d['declined']['download']); ?>"><?php echo $e($d['declined']['name']); ?></a></p>
                  <?php } ?>
                  <div class="vp-mockup-actions v2-mt">
                    <?php if ($d['file'] && $d['file']['download']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($d['file']['download']); ?>">Download</a><?php } ?>
                    <?php if ($d['link']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($d['link']); ?>" target="_blank" rel="noopener">Open file link <span aria-hidden="true">↗</span></a><?php } ?>
                    <?php if ($d['can_create']) { ?>
                      <a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($create_url(array('design_id' => $d['id'], 'entity_type' => 'design', 'design_name' => $o->order_name, 'product_url' => $d['product_url'], 'oid' => $id))); ?>">Create Shopify product</a>
                    <?php } elseif ($d['shopify_url']) { ?>
                      <a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($d['shopify_url']); ?>" target="_blank" rel="noopener">View in Shopify <span aria-hidden="true">↗</span></a>
                    <?php } ?>
                  </div>
                </div>
              </article>
            <?php } ?>
          </div>
        </section>
        <?php } ?>

        <?php if ($finals || $stage === 'completed') { ?>
        <section class="np-block vp-feature-block" aria-labelledby="finalFilesTitle">
          <div class="vp-feature-head">
            <div>
              <p class="vp-eyebrow">READY TO USE</p>
              <h2 id="finalFilesTitle">Final files</h2>
              <p class="np-lede">Download your approved artwork or share it with someone.</p>
            </div>
          </div>
          <div class="vp-final-files">
            <?php if ($finals) { foreach ($finals as $f) {
              $share = $f['file'] ? $f['file']['download'] : $f['link']; ?>
              <div class="vp-final-file">
                <?php echo $f['file'] && $f['file']['is_image'] && $f['file']['view']
                  ? $thumb($f['file'], $f['description'])
                  : '<span class="vp-file-icon" aria-hidden="true">' . $e($f['file'] ? strtoupper(substr($f['file']['ext'] ?: 'file', 0, 4)) : 'LINK') . '</span>'; ?>
                <span class="vp-file-info">
                  <b title="<?php echo $e($f['file'] ? $f['file']['name'] : $f['link']); ?>"><?php echo $e($f['file'] ? $f['file']['name'] : 'File link'); ?></b>
                  <small><?php echo $e($f['label']); ?><?php echo $f['description'] ? ' · ' . $e($f['description']) : ''; ?></small>
                </span>
                <span class="v2-file-actions">
                  <?php if ($f['file'] && $f['file']['download']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($f['file']['download']); ?>">Download</a><?php } ?>
                  <?php if ($f['link']) { ?><a class="np-btn np-btn-ghost np-sm" href="<?php echo $e($f['link']); ?>" target="_blank" rel="noopener">Open link</a><?php } ?>
                  <?php if ($share) { ?><button type="button" class="np-btn np-btn-ghost np-sm" data-share="<?php echo $e($share); ?>">Share</button><?php } ?>
                  <?php if ($f['link'] && $f['file']) { ?><button type="button" class="np-btn np-btn-ghost np-sm" data-share="<?php echo $e($f['link']); ?>">Share link</button><?php } ?>
                </span>
              </div>
            <?php } } else { ?>
              <p class="vp-no-files">Final files will appear here once they’re delivered.</p>
            <?php } ?>
          </div>
          <?php if ($stage === 'completed') { ?>
          <div class="vp-final-file-request">
            <div>
              <h3>Need another final file?</h3>
              <p><?php echo $final_request ? 'You requested an additional final file' . (!empty($final_request->date_added) ? ' on ' . pt_date($final_request->date_added) : '') . '. It’s on the way.' : 'Ask your designer for another format or version of the final artwork.'; ?></p>
            </div>
            <?php if (!$final_request) { ?><button type="button" class="np-btn np-btn-primary np-sm" id="requestFinalFile">Request final file</button><?php } ?>
          </div>
          <?php } ?>
        </section>
        <?php } ?>

        <section class="np-block" aria-labelledby="specHead">
          <h2 id="specHead">Order details</h2>
          <p class="np-lede">What you asked for in this order.</p>
          <article class="np-li open v2-spec-card">
            <div class="np-li-head">
              <span class="np-li-titles">
                <span class="np-li-title"><?php echo $e($spec['category'] ?: $order_name); ?></span>
                <span class="np-li-sub">Order #<?php echo $id; ?></span>
              </span>
              <span class="np-li-chips">
                <?php if (!empty($o->is_rush_order) && $o->is_rush_order == 1) { ?><span class="np-chip vp-chip">Rush<?php echo ($rush_charge > 0) ? ' +' . $money($rush_charge) : ''; ?></span><?php } ?>
                <?php if (!empty($o->due_date)) { ?><span class="np-chip vp-chip">Due <?php echo pt_date($o->due_date); ?></span><?php } ?>
              </span>
            </div>
            <div class="np-li-inner">
              <dl class="vp-grid">
                <div class="wide"><dt>Desired output files</dt><dd>
                  <?php if ($spec['outputs']) { ?><div class="vp-pills"><?php foreach ($spec['outputs'] as $out) { ?><span class="vp-pill"><?php echo $e($out); ?></span><?php } ?></div>
                  <?php } else { ?><span class="muted">Not set</span><?php } ?></dd></div>
                <?php if ($spec['dimensions']) { ?><div><dt>Width × height</dt><dd><?php echo $e($spec['dimensions']); ?></dd></div><?php } ?>
                <?php if ($spec['medium']) { ?><div><dt>Medium</dt><dd><?php echo $e($spec['medium']); ?></dd></div><?php } ?>
                <?php if ($spec['style']) { ?><div><dt>Style</dt><dd><?php echo $e($spec['style']); ?></dd></div><?php } ?>
                <?php if ($spec['orientation']) { ?><div><dt>Orientation</dt><dd><?php echo $e($spec['orientation']); ?></dd></div><?php } ?>
                <div><dt>Rush order</dt><dd><?php echo (!empty($o->is_rush_order) && $o->is_rush_order == 1) ? 'Yes' : 'No'; ?></dd></div>
                <?php if ($rush_payment) { ?><div><dt>Rush payment</dt><dd><?php echo $money($rush_payment['amount']); ?> paid<?php echo $rush_payment['date'] ? ' on ' . pt_date($rush_payment['date']) : ''; ?></dd></div><?php } ?>
                <?php if (!empty($rush_pending)) { ?><div><dt>Rush payment</dt><dd>Processing. The order becomes a rush order once the payment clears.</dd></div><?php } ?>
                <div><dt>Status</dt><dd><?php echo $e($stage_label[0]); ?></dd></div>
                <div class="wide"><dt>Order description</dt><dd class="vp-rich"><?php echo $spec['description'] !== '' ? $spec['description'] : '<span class="muted">Not set</span>'; ?></dd></div>
                <div class="wide"><dt>Reference files</dt><dd>
                  <?php if ($references) { ?>
                    <div class="vp-attach">
                      <div class="vp-attach-head"><span></span><span>Description</span><span>File</span></div>
                      <?php foreach ($references as $r) { ?>
                        <div class="vp-attach-row">
                          <?php echo $thumb($r['file'], $r['description']); ?>
                          <span><?php echo $r['description'] !== '' ? $e($r['description']) : '<span class="muted">No description</span>'; ?></span>
                          <span><?php echo ($r['file'] && $r['file']['download']) ? '<a href="' . $e($r['file']['download']) . '">' . $e($r['file']['name']) . '</a>' : '<span class="muted">No file</span>'; ?></span>
                        </div>
                      <?php } ?>
                    </div>
                  <?php } else { ?><span class="muted">No reference files</span><?php } ?>
                </dd></div>
              </dl>
            </div>
          </article>
        </section>

        <section class="np-block" aria-labelledby="prefHead">
          <h2 id="prefHead">Order preferences</h2>
          <p class="np-lede">These apply to the whole order.</p>
          <div class="np-prefs">
            <dl class="vp-grid">
              <div><dt>Is it OK to use AI tools?</dt><dd><?php echo (!empty($o->ai_tool) && $o->ai_tool == 1) ? 'Yes' : 'No'; ?></dd></div>
              <div><dt>Do you want us to print?</dt><dd><?php echo !empty($o->want_print) ? 'Yes' : 'No'; ?></dd></div>
              <div><dt>Design approval by</dt><dd><?php echo ($o->approval_type === 'customer') ? 'Customer' : 'Myself'; ?></dd></div>
              <?php if ($o->approval_type === 'customer') { ?>
                <div><dt>Customer email</dt><dd><?php echo $o->approval_email ? '<a href="mailto:' . $e($o->approval_email) . '">' . $e($o->approval_email) . '</a>' : '<span class="muted">Not set</span>'; ?></dd></div>
                <div><dt>Customer phone number</dt><dd><?php echo $o->approval_phone_no ? '<a href="tel:' . $e(preg_replace('/[^\d+]/', '', $o->approval_phone_no)) . '">' . $e($o->approval_phone_no) . '</a>' : '<span class="muted">Not set</span>'; ?></dd></div>
              <?php } ?>
            </dl>
          </div>
        </section>

        <?php if ($stage !== 'cancelled') { ?>
        <section class="np-block vp-feature-block vp-order-notes-section" id="notesSection" aria-labelledby="orderNotesTitle">
          <div class="vp-feature-head">
            <div>
              <p class="vp-eyebrow">ORDER UPDATES</p>
              <h2 id="orderNotesTitle">Notes for this order</h2>
              <p class="np-lede"><?php echo $stage === 'completed' ? 'Notes shared on this order.' : 'Send a note to the team working on this order. You can attach files.'; ?></p>
            </div>
          </div>
          <?php if ($stage !== 'completed') { ?>
          <form id="noteForm" class="v2-note-form" method="post" action="<?php echo $base; ?>welcome/manage_notes" enctype="multipart/form-data" novalidate>
            <input type="hidden" name="redirect_url" value="<?php echo $e($redirect_url); ?>">
            <input type="hidden" name="order_id" value="<?php echo $id; ?>">
            <input type="hidden" name="order_user_id" value="<?php echo (int) $o->customer_user_id; ?>">
            <input type="hidden" name="added_by_type" value="customer">
            <input type="hidden" name="assign_person" value="<?php echo $e($o->assigned_by); ?>">
            <div class="np-field" data-req="text">
              <label class="np-label" for="noteText">Your note<span class="np-req" aria-hidden="true">*</span></label>
              <textarea id="noteText" name="notes" class="np-control v2-textarea" rows="3" placeholder="Write your note…"></textarea>
              <p class="np-err">Write a note before sending.</p>
            </div>
            <label class="np-check-row v2-mt"><input type="checkbox" name="add_attchment" value="yes" id="noteAttachToggle"><span>Add attachments</span></label>
            <div class="np-attach" id="noteAttachBox" hidden>
              <div id="noteAttachRows"></div>
              <div class="np-attach-foot"><button type="button" class="np-btn np-btn-ghost np-sm" id="noteAttachAdd">Add another file</button></div>
            </div>
            <div class="vp-review-actions"><button type="submit" class="np-btn np-btn-primary np-sm">Send note</button></div>
          </form>
          <?php } ?>
          <div class="vp-order-notes">
            <?php if ($notes) { ?>
              <ol class="vp-order-timeline">
                <?php foreach ($notes as $n) { ?>
                  <li class="vp-order-timeline-entry">
                    <span class="vp-order-timeline-marker" aria-hidden="true"></span>
                    <article class="vp-order-note">
                      <header class="vp-order-note-meta">
                        <b><?php echo $n['mine'] ? 'You' : $e($n['by'] ?: 'Printadors team'); ?><?php echo $n['role'] ? ' · ' . $e($n['role']) : ''; ?></b>
                        <time><?php echo $n['date'] ? pt_date($n['date'], 'M j, Y g:i A') : ''; ?></time>
                      </header>
                      <?php if ($n['text'] !== '') { ?><p><?php echo $e($n['text']); ?></p><?php } ?>
                      <?php if ($n['files']) { ?>
                        <div class="vp-order-note-attachments">
                          <?php foreach ($n['files'] as $f) { ?>
                            <div class="vp-order-note-attachment v2-note-file">
                              <?php echo $thumb($f); ?>
                              <div><a href="<?php echo $e($f['download']); ?>"><?php echo $e($f['name']); ?></a><span>Download</span></div>
                            </div>
                          <?php } ?>
                        </div>
                      <?php } ?>
                      <?php if ($n['to']) { ?><p class="v2-note-to">Sent to <?php echo $e($n['to']); ?><?php echo $n['to_role'] ? ' (' . $e($n['to_role']) . ')' : ''; ?></p><?php } ?>
                    </article>
                  </li>
                <?php } ?>
              </ol>
            <?php } else { ?>
              <p class="vp-order-notes-empty">No notes have been added to this order yet.</p>
            <?php } ?>
          </div>
        </section>
        <?php } ?>

        <?php if ($review || $review_questions) { ?>
        <section class="np-block vp-feature-block vp-review-section" aria-labelledby="reviewSectionTitle">
          <div class="vp-feature-head">
            <div>
              <p class="vp-eyebrow">YOUR EXPERIENCE</p>
              <h2 id="reviewSectionTitle"><?php echo $review ? 'Your review' : 'Leave a review'; ?></h2>
              <p class="np-lede"><?php echo $review ? 'Thanks for sharing your feedback.' : 'Your feedback helps us make every project better.'; ?></p>
            </div>
          </div>
          <?php if ($review) { ?>
            <div class="v2-review-summary">
              <div class="v2-stars-static" aria-label="<?php echo (int) $review['ratings']; ?> out of 5 stars">
                <?php for ($i = 1; $i <= 5; $i++) { ?><span class="<?php echo $i <= $review['ratings'] ? 'on' : ''; ?>" aria-hidden="true">★</span><?php } ?>
                <small><?php echo $review['date'] ? pt_date($review['date']) : ''; ?></small>
              </div>
              <?php if ($review['comments'] !== '') { ?><p><?php echo nl2br($e($review['comments'])); ?></p><?php } ?>
              <?php if ($review['qa']) { ?>
                <dl class="vp-grid v2-mt"><?php foreach ($review['qa'] as $qa) { ?><div><dt><?php echo $e($qa['q']); ?></dt><dd><?php echo $e($qa['a']); ?></dd></div><?php } ?></dl>
              <?php } ?>
            </div>
          <?php } else { ?>
            <button type="button" class="np-btn np-btn-primary" id="openReview">Write a review</button>
            <form class="vp-review-form" id="reviewForm" method="post" action="<?php echo $base; ?>customer/review" hidden novalidate>
              <input type="hidden" name="redirect_url" value="<?php echo $e($redirect_url); ?>">
              <input type="hidden" name="order_id" value="<?php echo $id; ?>">
              <input type="hidden" name="order_user_id" value="<?php echo (int) $o->customer_user_id; ?>">
              <input type="hidden" name="added_by_type" value="customer">
              <?php foreach ($review_questions as $k => $q) { ?>
                <fieldset class="vp-rating" data-question>
                  <input type="hidden" name="question[]" value="<?php echo (int) $q['id']; ?>">
                  <legend><?php echo $e($q['question']); ?></legend>
                  <div class="v2-answers">
                    <?php foreach ($q['answers'] as $a) { ?>
                      <label class="np-chipbox"><input type="radio" name="answer<?php echo (int) $k; ?>" value="<?php echo (int) $a['id']; ?>"><span><?php echo $e($a['answer']); ?></span></label>
                    <?php } ?>
                  </div>
                </fieldset>
              <?php } ?>
              <fieldset class="vp-rating" data-rating>
                <legend>Overall rating</legend>
                <div class="vp-stars" role="radiogroup" aria-label="Overall rating">
                  <?php for ($i = 5; $i >= 1; $i--) { ?>
                    <input type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>">
                    <label for="rating<?php echo $i; ?>" aria-label="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>" title="<?php echo $i; ?> star<?php echo $i > 1 ? 's' : ''; ?>">★</label>
                  <?php } ?>
                </div>
              </fieldset>
              <label class="vp-review-label" for="reviewComment">Tell us more</label>
              <textarea id="reviewComment" name="comments" rows="3" maxlength="1000" placeholder="Share any other feedback about your experience."></textarea>
              <div class="vp-review-actions">
                <button type="button" class="np-btn np-btn-ghost np-sm" id="cancelReview">Cancel</button>
                <button type="submit" class="np-btn np-btn-primary np-sm">Submit review</button>
              </div>
            </form>
          <?php } ?>
        </section>
        <?php } ?>
      </div>

      <aside class="np-rail" aria-label="Order summary">
        <div class="np-sum">
          <h2 class="np-sum-name"><?php echo $e($order_name); ?></h2>
          <dl class="np-sum-stats">
            <div><dt>Order</dt><dd>#<?php echo $id; ?></dd></div>
            <div><dt>Status</dt><dd><?php echo $e($stage_label[0]); ?></dd></div>
            <?php if (!empty($o->date_added)) { ?><div><dt>Posted</dt><dd><?php echo pt_date($o->date_added); ?></dd></div><?php } ?>
            <?php if (!empty($o->due_date)) { ?><div><dt>Due date</dt><dd><?php echo pt_date($o->due_date); ?></dd></div><?php } ?>
            <?php if (!empty($o->designer_name)) { ?><div><dt>Designer</dt><dd><?php echo $e($o->designer_name); ?></dd></div><?php } ?>
            <?php if ($nav['is_subscribed'] || $rush_payment) { ?>
              <div><dt>Rush order charge</dt><dd><?php echo $money($rush_charge); ?><?php echo $rush_payment ? ' (paid)' : ''; ?></dd></div>
              <div class="total"><dt>Total</dt><dd><?php echo $money($order_total); ?></dd></div>
            <?php } ?>
          </dl>
          <?php if ($stage === 'pending_for_approval' && !empty($o->approval_link)) { ?>
            <a class="np-btn np-btn-primary np-wide" href="<?php echo $base . 'customer/' . $e($o->approval_link); ?>">Review designs</a>
          <?php } ?>
          <?php if ($stage !== 'cancelled' && $stage !== 'completed') { ?><a class="np-btn np-btn-ghost np-wide" href="#notesSection">Add a note</a><?php } ?>
          <button type="button" class="np-btn np-btn-ghost np-wide" id="printBtn">Print</button>
        </div>
      </aside>
    </div>
  </div>
</div>

<dialog class="bl-dialog v2-form-dialog" id="shareDialog" aria-labelledby="shareTitle">
  <form method="post" action="<?php echo $base; ?>welcome/share_printable_file" id="shareForm" novalidate>
    <h3 id="shareTitle">Share final file</h3>
    <p>We’ll email a download link to the address you enter.</p>
    <input type="hidden" name="order_id" value="<?php echo $id; ?>">
    <input type="hidden" name="redirect_url" value="<?php echo $e($redirect_url); ?>">
    <input type="hidden" name="download_path" id="sharePath" value="">
    <div class="np-field v2-dialog-field" data-req="email">
      <label class="np-label" for="shareEmail">Email<span class="np-req" aria-hidden="true">*</span></label>
      <input type="email" id="shareEmail" name="email" class="np-control" autocomplete="email" required>
      <p class="np-err">Enter a valid email address.</p>
    </div>
    <div class="np-field v2-dialog-field" data-req="text">
      <label class="np-label" for="shareMessage">Message<span class="np-req" aria-hidden="true">*</span></label>
      <textarea id="shareMessage" name="message" class="np-control" rows="3" required></textarea>
      <p class="np-err">Add a short message.</p>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-dialog>Cancel</button>
      <button type="submit" class="np-btn np-btn-primary">Send</button>
    </div>
  </form>
</dialog>

<?php if ($stage === 'completed' && !$final_request) { ?>
<dialog class="bl-dialog v2-form-dialog" id="requestDialog" aria-labelledby="requestTitle">
  <form method="post" action="<?php echo $base; ?>customer/request_additional_file" id="requestForm" novalidate>
    <h3 id="requestTitle">Request an additional final file</h3>
    <p>Tell your designer which format or version you need.</p>
    <input type="hidden" name="order_id" value="<?php echo $id; ?>">
    <input type="hidden" name="redirect_url" value="<?php echo $e($redirect_url); ?>">
    <div class="np-field v2-dialog-field" data-req="text">
      <label class="np-label" for="requestMessage">Message<span class="np-req" aria-hidden="true">*</span></label>
      <textarea id="requestMessage" name="message" class="np-control" rows="4" required placeholder="For example: a transparent PNG at 3000 px wide."></textarea>
      <p class="np-err">Describe the file you need.</p>
    </div>
    <div class="bl-dialog-actions">
      <button type="button" class="np-btn np-btn-ghost" data-close-dialog>Cancel</button>
      <button type="submit" class="np-btn np-btn-primary">Send request</button>
    </div>
  </form>
</dialog>
<?php } ?>

<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('lightbox', 'order-details'))); ?>
</body>
</html>
