<?php
/**
 * Notes (v2 design). Rendered by Customer::messages().
 *
 * @var array $notes         rows: id, order, project, text, from, role, date (Y-m-d), time, sortkey, status (Unread|Read)
 * @var int   $unread_count
 * @var int   $order_count
 *
 * Notes are read on the order page (customer/order_details?id=…&comments=1), which marks
 * that order's notes as read, the same as before. Search, pills, sorting and paging run in
 * the browser with the mockup's data-table.js, configured by js/notes-list.js.
 */
$base = base_url();
$plural = function ($n, $word) { return (int) $n . ' ' . ((int) $n === 1 ? $word : $word . 's'); };

$statuses = array();
foreach (array('Unread', 'Read') as $s) {
  foreach ($notes as $n) { if ($n['status'] === $s) { $statuses[] = $s; break; } }
}
$latest = '';
foreach ($notes as $n) { if ($n['sortkey'] > $latest) { $latest = $n['sortkey']; } }

$data = array('title' => 'Notes | Printadors', 'page_css' => array('new-project', 'orders', 'billing'));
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
        <h1 class="od-title">Notes</h1>
        <p class="od-lede">Messages from the Printadors team about your orders. Open a note to read it in full and reply on the order.</p>
      </div>
      <a href="<?php echo $base; ?>customer/pending_orders" class="np-btn np-btn-ghost">My orders</a>
    </header>

    <div class="bl-stats">
      <div class="bl-stat"><div class="k">Unread</div><div class="v"><?php echo (int) $unread_count; ?></div><div class="s"><?php echo $unread_count ? 'Waiting for you' : 'You are all caught up'; ?></div></div>
      <div class="bl-stat"><div class="k">Orders with notes</div><div class="v"><?php echo (int) $order_count; ?></div><div class="s"><?php echo $plural(count($notes), 'note'); ?> in all</div></div>
      <div class="bl-stat"><div class="k">Latest note</div><div class="v"><?php echo $latest ? pt_date($latest) : '—'; ?></div><div class="s"><?php echo $latest ? 'Most recent message' : 'No notes yet'; ?></div></div>
    </div>

    <section class="od-card" id="odCard" aria-label="Notes">

      <div class="od-tools">
        <div class="od-toolrow">
          <div class="od-search">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
            <label class="np-sr" for="odSearch">Search notes</label>
            <input type="search" id="odSearch" class="np-control" placeholder="Search by order, project, sender or note" autocomplete="off">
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
          <caption class="np-sr">Notes</caption>
          <thead id="odHead"></thead>
          <tbody id="odBody">
            <tr class="od-empty"><td colspan="6">Loading notes…</td></tr>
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
  window.NOTES_V2 = {
    base: <?php echo json_encode($base); ?>,
    statuses: <?php echo json_encode($statuses); ?>,
    rows: <?php echo json_encode($notes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>
  };
</script>
<?php $this->load->view('customer_v2/partials/scripts', array('page_js' => array('data-table', 'notes-list'))); ?>
</body>
</html>
