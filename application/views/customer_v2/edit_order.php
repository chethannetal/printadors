<?php
/**
 * Edit order (v2 design). Rendered by Customer::edit_order() → _edit_order_v2().
 * Posts to the same handler with the same fields as before (customer/edit_order?id=…):
 *   order_id, sub_category, output_file[], width, height, sizes, medium, style, orientation,
 *   due_date_by_customer (subscribers), description,
 *   attachment_ids[] + attached_description[] (saved files to keep),
 *   attach_description[] + attach_file[] (new files).
 * Behaviour: assets/customer-v2/js/edit-order.js
 *
 * @var object $order_details
 * @var array  $subs        id => {id, name, group, icon, due_days, sizes, medium, style, orientation}
 * @var array  $groups      [{name, ids[]}]
 * @var int    $current_sub
 * @var bool   $subscribed
 * @var array  $lists       output_file / medium / style / orientation: [{id, name}]
 * @var array  $selected_outputs
 * @var array  $files       saved attachments: id, file (pt_file_links), description
 * @var string $due         current due date (Y-m-d)
 * @var bool   $is_shopify  Shopify-package customer: only description + attachments are shown
 */
$base = base_url();
$o    = $order_details;
$id   = (int) $o->id;
$e    = function ($v) { return html_escape((string) $v); };
$cur  = isset($subs[$current_sub]) ? $subs[$current_sub] : array('name' => '', 'group' => '', 'due_days' => 0, 'sizes' => false, 'medium' => false, 'style' => false, 'orientation' => false);
$min_due = date('Y-m-d', strtotime('+' . (int) $cur['due_days'] . ' days'));
$due_val = ($due !== '' && $due >= $min_due) ? $due : $min_due;
$opts = function ($list, $ph, $val) use ($e) {
  $h = '<option value="">' . $e($ph) . '</option>';
  foreach ($list as $x) { $h .= '<option value="' . $e($x['id']) . '"' . ((string) $val === (string) $x['id'] ? ' selected' : '') . '>' . $e($x['name']) . '</option>'; }
  return $h;
};
$active_group = 0;
foreach ($groups as $gi => $g) { if (in_array($current_sub, $g['ids'], true)) { $active_group = $gi; break; } }
$can_switch = $subscribed && count($subs) > 1;

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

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

    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad v2-flash-top" role="alert"><span><?php echo !empty($message) ? $e(strip_tags($message)) : 'Something went wrong. Please try again.'; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } elseif (!empty($info)) { ?>
      <div class="v2-flash ok v2-flash-top" role="status"><span><?php echo $e(strip_tags((string) $message)); ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <form id="editForm" method="post" action="<?php echo $base; ?>customer/edit_order?id=<?php echo $id; ?>" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="order_id" value="<?php echo $id; ?>">
      <input type="hidden" name="order_name" value="<?php echo $e($o->order_name); ?>">
      <input type="hidden" name="sub_category" id="subCategory" value="<?php echo (int) $current_sub; ?>">

      <div class="np-layout">
        <div class="np-main">
          <header class="np-head">
            <p class="np-preview-eyebrow">EDIT ORDER #<?php echo $id; ?></p>
            <h1 class="vp-title"><?php echo $e($o->order_name); ?></h1>
            <p class="np-lede">You can change the details until a designer is assigned. Your designer sees the updated brief.</p>
          </header>

          <!-- Design type -->
          <section class="np-block vp-feature-block" aria-labelledby="typeTitle">
            <div class="vp-feature-head"><div>
              <h2 id="typeTitle">Design type</h2>
              <p class="np-lede"><?php echo $can_switch ? 'Choose a different design type if you picked the wrong one.' : 'The design type of this order.'; ?></p>
            </div></div>
            <?php if ($can_switch) { ?>
              <div class="np-tabs" role="tablist" aria-label="Categories" id="catTabs">
                <?php foreach ($groups as $gi => $g) { ?>
                  <button type="button" role="tab" class="np-tab" id="tab-<?php echo $gi; ?>" data-index="<?php echo $gi; ?>" aria-selected="<?php echo $gi === $active_group ? 'true' : 'false'; ?>" tabindex="<?php echo $gi === $active_group ? 0 : -1; ?>"><?php echo $e($g['name']); ?></button>
                <?php } ?>
              </div>
              <?php foreach ($groups as $gi => $g) { ?>
                <div class="np-tiles v2-mt" role="tabpanel" aria-labelledby="tab-<?php echo $gi; ?>" data-panel="<?php echo $gi; ?>"<?php echo $gi === $active_group ? '' : ' hidden'; ?>>
                  <?php foreach ($g['ids'] as $sid) { $s = $subs[$sid]; ?>
                    <button type="button" class="np-tile v2-tile" data-sub="<?php echo $sid; ?>" aria-pressed="<?php echo $sid === $current_sub ? 'true' : 'false'; ?>">
                      <span class="np-tile-row">
                        <?php if ($s['icon']) { ?><img class="v2-tile-ic" src="<?php echo $e($s['icon']); ?>" alt="" loading="lazy"><?php } ?>
                        <span class="v2-tile-name"><?php echo $e($s['name']); ?></span>
                        <span class="np-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5L20 7"/></svg></span>
                      </span>
                    </button>
                  <?php } ?>
                </div>
              <?php } ?>
            <?php } else { ?>
              <div class="v2-type-fixed">
                <span class="np-chip vp-chip"><?php echo $e(trim($cur['group'] . ' › ' . $cur['name'], ' ›')); ?></span>
                <?php if (!$subscribed) { ?><p class="v2-sum-note">To change the design type, add a note on the order or contact us.</p><?php } ?>
              </div>
            <?php } ?>
          </section>

          <!-- Details -->
          <section class="np-block vp-feature-block" aria-labelledby="detailsTitle">
            <div class="vp-feature-head"><div><h2 id="detailsTitle">Project details</h2></div></div>
            <div class="np-form">
              <?php if (empty($is_shopify)) { ?>
              <div class="np-field full" data-req="chips">
                <span class="np-label" id="outLabel">Desired output files<span class="np-req" aria-hidden="true">*</span></span>
                <span class="np-help">Choose every format you need.</span>
                <div class="np-chips" role="group" aria-labelledby="outLabel">
                  <?php foreach ($lists['output_file'] as $x) { ?>
                    <label class="np-chipbox"><input type="checkbox" name="output_file[]" value="<?php echo $e($x['id']); ?>"<?php echo in_array((string) $x['id'], $selected_outputs, true) ? ' checked' : ''; ?>><span><?php echo $e($x['name']); ?></span></label>
                  <?php } ?>
                </div>
                <p class="np-err">Choose at least one output format.</p>
              </div>

              <div class="np-field" data-req="text" data-when="sizes"<?php echo $cur['sizes'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fWidth">Width<span class="np-req" aria-hidden="true">*</span></label>
                <input type="text" inputmode="decimal" id="fWidth" name="width" class="np-control" placeholder="Enter width" value="<?php echo $e((float) $o->width > 0 ? $o->width : ''); ?>">
                <p class="np-err">Enter a width.</p>
              </div>
              <div class="np-field" data-req="text" data-when="sizes"<?php echo $cur['sizes'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fHeight">Height<span class="np-req" aria-hidden="true">*</span></label>
                <input type="text" inputmode="decimal" id="fHeight" name="height" class="np-control" placeholder="Enter height" value="<?php echo $e((float) $o->height > 0 ? $o->height : ''); ?>">
                <p class="np-err">Enter a height.</p>
              </div>
              <div class="np-field" data-req="select" data-when="sizes"<?php echo $cur['sizes'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fSizes">Size unit<span class="np-req" aria-hidden="true">*</span></label>
                <select id="fSizes" name="sizes" class="np-control"><?php echo $opts(array(array('id' => 'inches', 'name' => 'Inches'), array('id' => 'mm', 'name' => 'Millimetres'), array('id' => 'feet', 'name' => 'Feet')), 'Select sizes in', $o->sizes); ?></select>
                <p class="np-err">Choose a size unit.</p>
              </div>
              <div class="np-field" data-req="select" data-when="medium"<?php echo $cur['medium'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fMedium">Medium<span class="np-req" aria-hidden="true">*</span></label>
                <select id="fMedium" name="medium" class="np-control"><?php echo $opts($lists['medium'], 'Select medium', $o->medium); ?></select>
                <p class="np-err">Choose a medium.</p>
              </div>
              <div class="np-field" data-req="select" data-when="style"<?php echo $cur['style'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fStyle">Style<span class="np-req" aria-hidden="true">*</span></label>
                <select id="fStyle" name="style" class="np-control"><?php echo $opts($lists['style'], 'Select style', $o->style); ?></select>
                <p class="np-err">Choose a style.</p>
              </div>
              <div class="np-field" data-req="select" data-when="orientation"<?php echo $cur['orientation'] ? '' : ' hidden'; ?>>
                <label class="np-label" for="fOrientation">Orientation<span class="np-req" aria-hidden="true">*</span></label>
                <select id="fOrientation" name="orientation" class="np-control"><?php echo $opts($lists['orientation'], 'Select orientation', $o->orientation); ?></select>
                <p class="np-err">Choose an orientation.</p>
              </div>
              <?php if ($subscribed) { ?>
                <div class="np-field" data-req="date">
                  <label class="np-label" for="fDue">Due date<span class="np-req" aria-hidden="true">*</span></label>
                  <input type="date" id="fDue" name="due_date_by_customer" class="np-control" min="<?php echo $min_due; ?>" value="<?php echo $due_val; ?>">
                  <span class="np-help v2-help-under" id="fDueHelp">Earliest available: <?php echo date('M j, Y', strtotime($min_due)); ?></span>
                  <p class="np-err" id="fDueErr">Pick a due date on or after <?php echo date('M j, Y', strtotime($min_due)); ?>.</p>
                </div>
              <?php } ?>
              <?php } // end: fields not shown to Shopify customers ?>

              <div class="np-field full" data-req="rte">
                <span class="np-label" id="descLabel">Order description<span class="np-req" aria-hidden="true">*</span></span>
                <div class="np-rte">
                  <div class="np-rte-bar" role="toolbar" aria-label="Formatting">
                    <button type="button" data-cmd="bold" title="Bold" aria-label="Bold"><b>B</b></button>
                    <button type="button" data-cmd="italic" title="Italic" aria-label="Italic"><i>I</i></button>
                    <span class="sep"></span>
                    <button type="button" data-cmd="insertUnorderedList" title="Bulleted list" aria-label="Bulleted list">&#8226;</button>
                    <button type="button" data-cmd="insertOrderedList" title="Numbered list" aria-label="Numbered list">1.</button>
                    <span class="sep"></span>
                    <button type="button" data-cmd="link" title="Link" aria-label="Insert link">&#128279;</button>
                    <button type="button" data-cmd="undo" title="Undo" aria-label="Undo">&#8630;</button>
                    <button type="button" data-cmd="redo" title="Redo" aria-label="Redo">&#8631;</button>
                  </div>
                  <div class="np-rte-body" id="descEditor" contenteditable="true" role="textbox" aria-multiline="true" aria-labelledby="descLabel" data-placeholder="Write a detailed description of the project to enhance the designer's understanding."></div>
                </div>
                <textarea name="description" id="descValue" hidden><?php echo $e($o->description); ?></textarea>
                <p class="np-err">Describe what you need.</p>
              </div>
            </div>
          </section>

          <!-- Reference files -->
          <section class="np-block vp-feature-block" aria-labelledby="filesTitle">
            <div class="vp-feature-head"><div>
              <h2 id="filesTitle">Reference files</h2>
              <p class="np-lede">Edit descriptions, remove files you no longer need, or add new ones.</p>
            </div></div>
            <?php if ($files) { ?>
              <div class="np-attach v2-existing-list" id="savedFiles">
                <?php foreach ($files as $f) { $file = $f['file']; ?>
                  <div class="np-attach-row v2-existing">
                    <?php if ($file && $file['is_image'] && $file['view']) { ?>
                      <button type="button" class="np-thumb v2-preview" data-src="<?php echo $e($file['view']); ?>" data-name="<?php echo $e($file['name']); ?>" aria-label="Preview <?php echo $e($file['name']); ?>"><img src="<?php echo $e($file['view']); ?>" alt="" loading="lazy"></button>
                    <?php } else { ?>
                      <span class="np-thumb" aria-hidden="true"><?php echo $file ? $e(strtoupper(substr($file['ext'] ?: 'file', 0, 4))) : '—'; ?></span>
                    <?php } ?>
                    <input type="text" class="np-control" name="attached_description[]" value="<?php echo $e($f['description']); ?>" placeholder="Enter description" aria-label="Description">
                    <span class="v2-file-name" title="<?php echo $e($file ? $file['name'] : ''); ?>"><?php echo $file ? $e($file['name']) : 'Description only'; ?></span>
                    <input type="hidden" name="attachment_ids[]" value="<?php echo (int) $f['id']; ?>">
                    <button type="button" class="np-btn np-btn-ghost np-sm" data-remove-file>Remove</button>
                  </div>
                <?php } ?>
              </div>
            <?php } ?>
            <div class="np-attach v2-mt" id="newFiles">
              <div class="np-attach-head" id="newHead" hidden><span></span><span>Description</span><span>Attachment</span><span></span></div>
              <div id="newRows"></div>
              <div class="np-attach-foot"><button type="button" class="np-btn np-btn-ghost np-sm" id="addFile">Add a file</button></div>
            </div>
          </section>
        </div>

        <aside class="np-rail" aria-label="Order summary">
          <div class="np-sum">
            <h2 class="np-sum-name"><?php echo $e($o->order_name); ?></h2>
            <dl class="np-sum-stats">
              <div><dt>Order</dt><dd>#<?php echo $id; ?></dd></div>
              <div><dt>Design type</dt><dd id="sumType"><?php echo $e($cur['name']); ?></dd></div>
              <?php if (!empty($o->date_added)) { ?><div><dt>Posted</dt><dd><?php echo pt_date($o->date_added); ?></dd></div><?php } ?>
              <div><dt>Rush order</dt><dd><?php echo (int) $o->is_rush_order === 1 ? 'Yes' : 'No'; ?></dd></div>
            </dl>
            <button type="submit" class="np-btn np-btn-primary np-wide js-save">Save changes</button>
            <a class="np-btn np-btn-ghost np-wide" href="<?php echo $base; ?>customer/order_details?id=<?php echo $id; ?>">Cancel</a>
          </div>
        </aside>
      </div>

      <div class="np-bar">
        <div class="np-bar-text"><b>Order #<?php echo $id; ?></b><span>Unsaved changes are lost if you leave</span></div>
        <div class="np-bar-actions"><button type="submit" class="np-btn np-btn-primary js-save">Save changes</button></div>
      </div>
    </form>
  </div>
</div>

<script>
  window.EDIT_ORDER_V2 = { subs: <?php echo json_encode($subs, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?> };
</script>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('lightbox', 'edit-order'))); ?>
</body>
</html>
