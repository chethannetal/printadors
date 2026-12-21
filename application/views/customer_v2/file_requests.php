<?php
/**
 * Final file requests (v2 design). Rendered by Customer::requested_additional_file().
 *
 * @var array $requests        rows: id, order, project, text, date (Y-m-d), sortkey, delivered (Y-m-d|''), files, status (Waiting|Delivered)
 * @var int   $waiting_count
 * @var int   $delivered_count
 *
 * Requests are made from a completed order's page (customer/request_additional_file).
 * The designer's upload marks them delivered; the files show in that order's Final files
 * section. Search, pills, sorting and paging run in the browser with the mockup's
 * data-table.js, configured by js/file-requests.js.
 */
$base = base_url();
$plural = function ($n, $word) { return (int) $n . ' ' . ((int) $n === 1 ? $word : $word . 's'); };

$info    = $this->session->flashdata('info');
$error   = $this->session->flashdata('error');
$message = $this->session->flashdata('message');

$statuses = array();
foreach (array('Waiting', 'Delivered') as $s) {
  foreach ($requests as $r) { if ($r['status'] === $s) { $statuses[] = $s; break; } }
}
$oldest = '';
foreach ($requests as $r) {
  if ($r['status'] === 'Waiting' && $r['sortkey'] && ($oldest === '' || $r['sortkey'] < $oldest)) { $oldest = $r['sortkey']; }
}

$data = array('title' => 'Final file requests | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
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

    <?php if (!empty($info)) { ?>
      <div class="v2-flash ok" role="status"><span><?php echo !empty($message) ? $message : $info; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>
    <?php if (!empty($error)) { ?>
      <div class="v2-flash bad" role="alert"><span><?php echo !empty($message) ? $message : $error; ?></span><button type="button" data-dismiss-flash aria-label="Dismiss">&times;</button></div>
    <?php } ?>

    <header class="od-head">
      <div>
        <h1 class="od-title">Final file requests</h1>
        <p class="od-lede">Extra formats or versions you asked for after an order was completed. When your designer uploads the file, it appears in the order’s Final files.</p>
      </div>
      <a href="<?php echo $base; ?>customer/completed_orders" class="np-btn np-btn-ghost">Completed orders</a>
    </header>

    <div class="bl-stats">
      <div class="bl-stat"><div class="k">Waiting</div><div class="v"><?php echo (int) $waiting_count; ?></div><div class="s"><?php echo $waiting_count ? 'Your designer is on it' : 'Nothing outstanding'; ?></div></div>
      <div class="bl-stat"><div class="k">Delivered</div><div class="v"><?php echo (int) $delivered_count; ?></div><div class="s"><?php echo $plural(count($requests), 'request'); ?> in all</div></div>
      <div class="bl-stat"><div class="k">Oldest waiting</div><div class="v"><?php echo $oldest ? pt_date($oldest) : '—'; ?></div><div class="s"><?php echo $oldest ? 'Requested on this date' : 'No open requests'; ?></div></div>
    </div>

    <section class="od-card" id="odCard" aria-label="Final file requests">

      <div class="od-tools">
        <div class="od-toolrow">
          <div class="od-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <label class="np-sr" for="odSearch">Search requests</label>
            <input type="search" id="odSearch" class="np-control" placeholder="Search by order, project or message" autocomplete="off">
            <button type="button" class="od-clear" id="odClear" aria-label="Clear search" hidden>
              <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 6l12 12M18 6L6 18"/></svg>
            </button>
          </div>
          <div class="od-sortsel">
            <label class="np-sr" for="odSort">Sort by</label>
            <select id="odSort" class="np-control"></select>
          </div>
        </div>
        <div class="od-pills" id="odPills" role="group" aria-label="Filter by status"></div>
      </div>

      <div class="od-scroll">
        <table class="od-table v2-notes-table">
          <caption class="np-sr">Final file requests</caption>
          <thead id="odHead"></thead>
          <tbody id="odBody">
            <tr class="od-empty"><td colspan="6">Loading requests…</td></tr>
          </tbody>
        </table>
      </div>

      <div class="od-foot">
        <p class="od-summary" id="odSummary" aria-live="polite"></p>
        <div class="od-size">
          <label for="odSize">Rows per page</label>
          <select id="odSize" class="np-control"></select>
        </div>
        <nav class="od-pager" id="odPager" aria-label="Pagination"></nav>
      </div>
    </section>

  </div>
</div>

<script>
  window.FILE_REQUESTS_V2 = {
    base: <?php echo json_encode($base); ?>,
    statuses: <?php echo json_encode($statuses); ?>,
    rows: <?php echo json_encode($requests, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
  };
</script>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('data-table', 'file-requests'))); ?>
</body>
</html>
