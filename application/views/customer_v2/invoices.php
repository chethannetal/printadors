<?php
/**
 * Invoices (v2 design). Rendered by Customer::invoices().
 *
 * @var array $invoices  rows: id, number, project, orders[], issued (Y-m-d), method, amount, status
 * @var array $stats     count, paid, year, year_count, last (Y-m-d)
 *
 * Search, status pills, sorting and paging run in the browser with the mockup's
 * assets/customer-v2/js/data-table.js, configured by js/invoices-list.js.
 */
$base = base_url();
$money = function ($n) { return '$' . number_format((float) $n, 2); };
$plural = function ($n, $word) { return (int) $n . ' ' . ((int) $n === 1 ? $word : $word . 's'); };

$order = array('Paid', 'Pending');
$statuses = array();
foreach ($order as $s) {
  foreach ($invoices as $inv) { if ($inv['status'] === $s) { $statuses[] = $s; break; } }
}

$data = array('title' => 'Invoices | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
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
        <h1 class="od-title">Invoices</h1>
        <p class="od-lede">A receipt for every payment you have made, with the orders it covers.</p>
      </div>
      <a href="<?php echo $base; ?>customer/completed_orders" class="np-btn np-btn-ghost">Completed orders</a>
    </header>

    <div class="bl-stats">
      <div class="bl-stat"><div class="k">Total paid</div><div class="v"><?php echo $money($stats['paid']); ?></div><div class="s"><?php echo $plural($stats['count'], 'invoice'); ?> in all</div></div>
      <div class="bl-stat"><div class="k">Paid in <?php echo date('Y'); ?></div><div class="v"><?php echo $money($stats['year']); ?></div><div class="s"><?php echo $plural($stats['year_count'], 'invoice'); ?> this year</div></div>
      <div class="bl-stat"><div class="k">Last payment</div><div class="v"><?php echo $stats['last'] ? pt_date($stats['last']) : '—'; ?></div><div class="s"><?php echo $stats['last'] ? 'Nothing is due' : 'No payments yet'; ?></div></div>
    </div>

    <section class="od-card" id="odCard" aria-label="Invoices">

      <div class="od-tools">
        <div class="od-toolrow">
          <div class="od-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <label class="np-sr" for="odSearch">Search invoices</label>
            <input type="search" id="odSearch" class="np-control" placeholder="Search by invoice, project or order" autocomplete="off">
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
        <table class="od-table">
          <caption class="np-sr">Invoices</caption>
          <thead id="odHead"></thead>
          <tbody id="odBody">
            <tr class="od-empty"><td colspan="7">Loading invoices…</td></tr>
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
  window.INVOICES_V2 = {
    base: <?php echo json_encode($base); ?>,
    statuses: <?php echo json_encode($statuses); ?>,
    rows: <?php echo json_encode($invoices, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
  };
</script>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('data-table', 'invoices-list'))); ?>
</body>
</html>
