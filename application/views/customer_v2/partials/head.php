<?php
/**
 * Customer panel v2 — <head> contents.
 *
 * @var string $title     Page title (optional)
 * @var array  $page_css  Page stylesheets from assets/customer-v2/css, without ".css" (optional)
 *
 * Load order (see assets/customer-v2/README.md):
 * styles → dashboard → page CSS → customer-theme → app (our overrides, always last).
 */
$v2   = base_url() . 'assets/customer-v2/';
$ver  = '20261228d';
$css  = array_merge(array('styles', 'dashboard'), isset($page_css) ? (array) $page_css : array(), array('customer-theme', 'app'));
?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?php echo html_escape(!empty($title) ? $title : 'Printadors'); ?></title>
<link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/frontend/imgs/logo/favicon.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Figtree:wght@400..700&family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<?php foreach ($css as $file) { ?>
<link rel="stylesheet" href="<?php echo $v2; ?>css/<?php echo $file; ?>.css?v=<?php echo $ver; ?>">
<?php } ?>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-55X2NK75');</script>
<!-- End Google Tag Manager -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WPC46YQF77"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-WPC46YQF77');
</script>
