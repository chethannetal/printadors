<?php
/**
 * Customer panel v2 — toast region and scripts. Place just before </body>.
 *
 * @var array $page_js  Page scripts from assets/customer-v2/js, without ".js" (optional)
 */
$v2  = base_url() . 'assets/customer-v2/';
$ver = '20261228d';
?>
<div id="toast" role="status" aria-live="polite"></div>
<script src="<?php echo $v2; ?>js/shell.js?v=<?php echo $ver; ?>"></script>
<?php foreach ((isset($page_js) ? (array) $page_js : array()) as $file) { ?>
<script src="<?php echo $v2; ?>js/<?php echo $file; ?>.js?v=<?php echo $ver; ?>"></script>
<?php } ?>
