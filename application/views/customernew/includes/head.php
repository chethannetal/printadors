<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="Graphic design | Screen Printing | Social Media Graphics| UI/UX Design | Marketing Materials | Color Seperation | DTF | Vectors | Unlimited graphic design | Fast turnaround | Subscription base | Same day Turaround | Printable file ">
<meta property="og:locale" content="en_US">
<link rel="canonical" href="https://printadors.com">
<meta property="og:type" content="website">
<meta property="og:title" content="Printadors - Unlimited Graphic Design Solution">
<meta property="og:description" content="Graphic design | Screen Printing | Social Media Graphics| UI/UX Design | Marketing Materials | Color Seperation | DTF | Vectors | Unlimited graphic design | Fast turnaround | Subscription base | Same day Turaround | Printable file">
<meta property="og:url" content="https://printadors.com/">
<meta property="og:site_name" content="Unlimited Graphic Design Solution">
<title><?php echo (isset($title) && !empty($title)) ? $title : '' ?></title>
<!-- Fav Icon -->
<link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/frontend/imgs/logo/favicon.png">
<!-- Google Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com/">
<link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;?family=Overlock:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&amp;display=swap" rel="stylesheet">
<!-- All CSS files -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/bootstrap.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/all.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/swiper-bundle.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/progressbar.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/meanmenu.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/jquery-ui.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/master.css">
<!-- <link rel="stylesheet" href="<?php //echo base_url(); ?>assets/customernew/css/dashboard-custom.css"> -->
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/dataTables.bootstrap4.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/rowReorder.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/new_project.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/custom_table.css">

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/style.css">
<link href="<?php echo base_url(); ?>assets/global/style.css" rel="stylesheet" type="text/css" />
<link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
<!-- Customer portal design system (loaded last so it wins the cascade) -->
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500..800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/portal.css?v=20261218">
<script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
<script type="text/javascript">

    setTimeout(function() { $('.alert').alert('close'); }, 5000);
</script>

<!-- Google Tag Manager -->
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
})(window,document,'script','dataLayer','GTM-55X2NK75');</script>
<!-- End Google Tag Manager -->

<!-- Google tag (gtag.js) -->
<!-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-755KGTCMD1');
</script> -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WPC46YQF77"></script> 
<script> 
    window.dataLayer = window.dataLayer || []; 
    function gtag(){dataLayer.push(arguments);} 
    gtag('js', new Date()); 
    gtag('config', 'G-WPC46YQF77'); 
</script>
<style type="text/css">
  .show-img:hover {
      cursor: pointer;
  }
	.form-check-input[type=radio] {
	    border-radius: 50%;
	    border: 2px solid #d7d7d7;
	}

	#cover-spin {
        position:fixed;
        width:100%;
        left:0;right:0;top:0;bottom:0;
        background-color: rgba(255,255,255,0.7);
        z-index:9999;
        display:none;
    }

    @-webkit-keyframes spin {
        from {-webkit-transform:rotate(0deg);}
        to {-webkit-transform:rotate(360deg);}
    }

    @keyframes spin {
        from {transform:rotate(0deg);}
        to {transform:rotate(360deg);}
    }

	#cover-spin::after {
        content:'';
        display:block;
        position:absolute;
        left:48%;top:35%;
        width:40px;height:40px;
        border-style:solid;
        /*border-color:black;*/
        border-color: #bf1e2e;
        border-top-color:transparent;
        border-width: 4px;
        border-radius:50%;
        -webkit-animation: spin .8s linear infinite;
        animation: spin .8s linear infinite;
    }
    .loader_content{
        text-align: center;
        position: absolute;
        top: 45% !important;
        left: 37% !important;
        font-weight: bold;
        font-size: 20px;
    }
    ::placeholder{
      color: #999 !important;
    }


    .bell{
      display:block;
      width: 40px;
      height: 30px;
      font-size: 40px;
      margin:50px auto 0;
      color: #9e9e9e;
      -webkit-animation: ring 6s .7s ease-in-out infinite;
      -webkit-transform-origin: 50% 4px;
      -moz-animation: ring 6s .7s ease-in-out infinite;
      -moz-transform-origin: 50% 4px;
      animation: ring 6s .7s ease-in-out infinite;
      transform-origin: 50% 4px;
    }

    @-webkit-keyframes ring {
      0% { -webkit-transform: rotateZ(0); }
      1% { -webkit-transform: rotateZ(30deg); }
      3% { -webkit-transform: rotateZ(-28deg); }
      5% { -webkit-transform: rotateZ(34deg); }
      7% { -webkit-transform: rotateZ(-32deg); }
      9% { -webkit-transform: rotateZ(30deg); }
      11% { -webkit-transform: rotateZ(-28deg); }
      13% { -webkit-transform: rotateZ(26deg); }
      15% { -webkit-transform: rotateZ(-24deg); }
      17% { -webkit-transform: rotateZ(22deg); }
      19% { -webkit-transform: rotateZ(-20deg); }
      21% { -webkit-transform: rotateZ(18deg); }
      23% { -webkit-transform: rotateZ(-16deg); }
      25% { -webkit-transform: rotateZ(14deg); }
      27% { -webkit-transform: rotateZ(-12deg); }
      29% { -webkit-transform: rotateZ(10deg); }
      31% { -webkit-transform: rotateZ(-8deg); }
      33% { -webkit-transform: rotateZ(6deg); }
      35% { -webkit-transform: rotateZ(-4deg); }
      37% { -webkit-transform: rotateZ(2deg); }
      39% { -webkit-transform: rotateZ(-1deg); }
      41% { -webkit-transform: rotateZ(1deg); }

      43% { -webkit-transform: rotateZ(0); }
      100% { -webkit-transform: rotateZ(0); }
    }

    @-moz-keyframes ring {
      0% { -moz-transform: rotate(0); }
      1% { -moz-transform: rotate(30deg); }
      3% { -moz-transform: rotate(-28deg); }
      5% { -moz-transform: rotate(34deg); }
      7% { -moz-transform: rotate(-32deg); }
      9% { -moz-transform: rotate(30deg); }
      11% { -moz-transform: rotate(-28deg); }
      13% { -moz-transform: rotate(26deg); }
      15% { -moz-transform: rotate(-24deg); }
      17% { -moz-transform: rotate(22deg); }
      19% { -moz-transform: rotate(-20deg); }
      21% { -moz-transform: rotate(18deg); }
      23% { -moz-transform: rotate(-16deg); }
      25% { -moz-transform: rotate(14deg); }
      27% { -moz-transform: rotate(-12deg); }
      29% { -moz-transform: rotate(10deg); }
      31% { -moz-transform: rotate(-8deg); }
      33% { -moz-transform: rotate(6deg); }
      35% { -moz-transform: rotate(-4deg); }
      37% { -moz-transform: rotate(2deg); }
      39% { -moz-transform: rotate(-1deg); }
      41% { -moz-transform: rotate(1deg); }

      43% { -moz-transform: rotate(0); }
      100% { -moz-transform: rotate(0); }
    }

    @keyframes ring {
      0% { transform: rotate(0); }
      1% { transform: rotate(30deg); }
      3% { transform: rotate(-28deg); }
      5% { transform: rotate(34deg); }
      7% { transform: rotate(-32deg); }
      9% { transform: rotate(30deg); }
      11% { transform: rotate(-28deg); }
      13% { transform: rotate(26deg); }
      15% { transform: rotate(-24deg); }
      17% { transform: rotate(22deg); }
      19% { transform: rotate(-20deg); }
      21% { transform: rotate(18deg); }
      23% { transform: rotate(-16deg); }
      25% { transform: rotate(14deg); }
      27% { transform: rotate(-12deg); }
      29% { transform: rotate(10deg); }
      31% { transform: rotate(-8deg); }
      33% { transform: rotate(6deg); }
      35% { transform: rotate(-4deg); }
      37% { transform: rotate(2deg); }
      39% { transform: rotate(-1deg); }
      41% { transform: rotate(1deg); }

      43% { transform: rotate(0); }
      100% { transform: rotate(0); }
    }
    
</style>
