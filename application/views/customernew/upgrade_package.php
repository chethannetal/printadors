<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Axtra HTML5 Template">
    <title>Shop - User Profile</title>
    <!-- Fav Icon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/customernew/imgs/logo/favicon.png">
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
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/dashboard-custom.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/style.css">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-55X2NK75');</script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
    <style type="text/css">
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

   .selected {
       background-color: #745eff;
       }
       .a {
       justify-content: center !important;
       }
       .btn {
       border-radius: 0px;
       }
       .btn,
       .btn:focus,
       .btn:active {
       outline: none !important;
       box-shadow: none !important;
       }
       select {
        padding: 10px 10px 5px;
        border: none;
        width: 98%;
        font-size: 15pt;
        cursor: pointer;
        text-align: center;
    }
    @media only screen and (max-width: 600px) {
      #select-designer {
        font-size: 15pt;
      }
    }
     .packages {
     margin: 10px;
     width: 100%;
     padding-bottom: 1.5em;
     padding-top: 1em;
     height: 100%;
     background-color: #f8f9fa;
     display: flex;
     flex-direction: column;
     align-items: center;
     text-align: center;
     border-radius: 20px;
     flex-wrap: wrap;
     color: #000000;
     }
     .list li {
     font-size: 18px;
     list-style: none;
     border-bottom: 1px solid #f4f4f4;
     padding-inline-start: 0;
     border-width: 1px;
     padding: 10px;
     }
     .first {
     margin-top: 40px;
     border-top: 1px solid #f4f4f4;
     }
     .list {
     width: 80%;
     }
     ol,
     ul {
     padding: 0;
     }
     .top {
     display: flex;
     flex-direction: column;
     align-items: center;
     }
     input,
     label {
     display: inline-block;
     vertical-align: middle;
     margin: 10px 0;
     }
     .button {
     padding: 10px 30px;
     text-decoration: none;
     font-size: 1.4em;
     margin: 15px 15px;
     border-radius: 50px;
     color: #f4f4f4;
     transition: all 0.3s ease 0s;
     }
     .button:hover {
     transform: scale(1.2);
     }
     .button1 {
     background-color: #00cc99;
     }
     .button2 {
     background-color: #ff007c;
     }
     .button3 {
     background-color: #ffae42;
     }
     .package-container {
     display: flex;
     align-items: center;
     justify-content: center;
     flex-wrap: wrap;
     }
  </style>

    <style type="text/css">
         .service__area-4{
            background: #fff;
         }
         .btn-primary{
         background-color: #42A5F5 !important;
         border-color: #42A5F5 !important;
         }
         .cursor-pointer {
         cursor: pointer;
         color: #42A5F5;
         }
         .pic {
         margin-top: 30px;
         margin-bottom: 20px;
         }
         .card-block {
         width: 250px;
         height: 80px;
         border: 1px solid lightgrey;
         border-radius: 5px !important;
         background-color: #FAFAFA;
         margin-bottom: 30px;
         }
         .card-block p {
          font-size: 16pt;
          padding-top: 18px;
         }
         .selected p{
          color: #fff;

         }

         .card-body.show {
         display: block;
         }
         .card {
         padding-bottom: 20px;
         -webkit-box-shadow: none;
         box-shadow: none;

         }
         .radio {
         display: inline-block;
         border-radius: 0;
         box-sizing: border-box;
         cursor: pointer;
         color: #000;
         font-weight: 500;
         -webkit-filter: grayscale(100%);
         -moz-filter: grayscale(100%);
         -o-filter: grayscale(100%);
         -ms-filter: grayscale(100%);
         filter: grayscale(100%);
         }
         .radio:hover {
         box-shadow: 2px 2px 2px 2px rgba(0, 0, 0, 0.1);
         }
         .radio.selected {
         box-shadow: 0px 8px 16px 0px #EEEEEE;
         -webkit-filter: grayscale(0%);
         -moz-filter: grayscale(0%);
         -o-filter: grayscale(0%);
         -ms-filter: grayscale(0%);
         filter: grayscale(0%);
         }
         .selected {
         background-color: #745eff;
         }
         .a {
         justify-content: center !important;
         }
         .btn {
         border-radius: 0px;
         }
         .btn,
         .btn:focus,
         .btn:active {
         outline: none !important;
         box-shadow: none !important;
         }
         select {
            padding: 10px 10px 5px;
            border: none;
            width: 98%;
            font-size: 15pt;
            cursor: pointer;
            text-align: center;
        }
        @media only screen and (max-width: 600px) {
          #select-designer {
            font-size: 15pt;
          }
        }
        article {
         width:100%;
         max-width:1000px;
         margin:0 auto;
         position:relative;
         }
         .newprice ul {
         display:flex;
         top:0px;
         z-index:10;
         padding-bottom:14px;
         }
         .newprice li {
         list-style:none;
         flex:1;
         }
         .newprice li:last-child {
         border-right:1px solid #DDD;
         }
         .newprice li.active button {
         background:#F5F5F5;
         color:#000;
         }
         .newprice button {
         width:100% !important;
         border: 1px solid #DDD;
         border-right:0;
         border-top:0;
         padding: 10px;
         background:#FFF;
         font-size:14px;
         font-weight:bold;
         height:60px;
         color:#999
         }
         table { border-collapse:collapse;  width:100%; }
         th { background:#FFF; display:none; }
         td, th {
         height:53px
         }
         td,th { border:1px solid #DDD; padding:10px; empty-cells:show; }
         td,th {
         text-align:left;
         }
         td+td, th+th {
         text-align:center;
         display:none;
         }
         td.default {
         display:table-cell;
         }
         .bg-grey {
         border-top:3px solid #5E6A71;
         border-bottom:1px solid #fff;  
         background-color:#fff;
         }
         .bg-ltpurple {
         border-top:3px solid #b197b7;
         border-bottom:1px solid #f4eef6;    
         background-color:#f4eef6
         }
         .bg-purple1 {
         border-top:3px solid #714e71;  
         border-bottom:1px solid #e2cee3;  
         background-color:#e2cee3;
         }
         .bg-membership {
         Height:10px !important;
         border-top:3px solid #0097CF;
         }
         .sep {
         background:#55499f;
         font-weight:bold;
         color:white;
         font-size:16px;
         border-top:1px solid #55499f;
         }
         td.short{
         height:20px !important;
         border-bottom:1px solid #fff;    
         background-color:#fff;
         }
         td.shortltpurple{
         height:20px !important;
         border-bottom:1px solid #f4eef6;    
         background-color:#f4eef6;
         display:table-cell;
         }
         td.shortpurple{
         height:20px !important;
         border-bottom:1px solid #e2cee3;  
         background-color:#e2cee3;
/*         display:table-cell;*/
         }
         td.price{
         height:20px !important;
         border-top:0px;
         border-bottom:0px;
         text-align:center;
         }
         td.priceltpurple{
         height:20px !important;
         border-top:0px;
         border-bottom:0px;
         text-align:center;
         background-color:#f4eef6;  
         display:table-cell;
         }
         td.pricepurple{
         height:20px !important;
         border-top:0px;
         border-bottom:0px;
         text-align:center;
         background-color:#e2cee3;
/*         display:table-cell;  */
         }
         td.priceheader{
         height:20px !important;
         border:0;
         font-size:25px;
         font-weight:bold;
         }
         td.description{
         height:20px !important;
         border-top:0px;
         text-align:center;
         border-bottom:0px;
         }
         td.descriptionltpurple{
         height:20px !important;
         border-top:0px;
         text-align:center;
         background-color:#f4eef6;  
         border-bottom:0px; 
         display:table-cell; 
         }
         td.descriptionpurple{
         height:20px !important;
         border-top:0px;
         text-align:center;
         background-color:#e2cee3;  
         border-bottom:0px;  
/*         display:table-cell;  */
         }
         td.grey{
         background-color:#fff;   
         color:#5e6a71;
         }
         td.ltpurple{
         background-color:#f4eef6;   
         display:table-cell;
         color:#8e258d;
         }
         td.purple{
         background-color:#e2cee3;
         color: #8e258d;
         }
         .txt-l { font-size:26px; font-weight:bold; }
         /*--.txt-top { position:relative; top:-9px; left:-15px; }--*/
         .txt-top { position:relative; top:15px; }
         .tick { font-size:18px; color:#5e6a71; }
         .tickltpurple { font-size:18px; color:#b079b1; }
         .tickltpurplesmallfont { font-size:16px; color:#b079b1; }
         .tickpurple { font-size:18px; color:#8e258d; }
         .donotshow {
         border:0;
         background:none;
         }
         .hidetop {
         border-top:1px solid #ddd;
         border-bottom:0px;
         background:none;
         }
         @media (min-width: 640px) {
         .newprice ul {
         display:none;
         }
         td,th {
         display:table-cell !important;
         }
         td,th {
         width: 280px;
         }
         td+td, th+th {
         width: auto;
         }
         }
         .middle {
        width: 100%;
        text-align: center;
        /* Made by */
      }
      .middle h1 {
        font-family: "Inter", sans-serif;
        color: #fff;
      }
      .middle input[type=radio] {
        display: none;
      }
      .middle input[type=radio]:checked + .box {
        background-color: #745eff;
      }
      .middle input[type=radio]:checked + .box span {
        color: white;
        transform: translateY(20px);
      }
      .middle input[type=radio]:checked + .box span:before {
        transform: translateY(0px);
        opacity: 1;
      }
      .middle .box {
        width: 150px;
        height: 150px;
        border-radius: 20px;
        background-color: #eff0f1;
        transition: all 250ms ease;
        will-change: transition;
        display: inline-block;
        text-align: center;
        cursor: pointer;
        position: relative;
        font-family: "Inter", sans-serif;
        font-weight: 900;
        margin: 4px;
      }
      .middle .box:active {
        transform: translateY(10px);
      }
      .middle .box span {
        position: absolute;
        transform: translate(0, 10px);
        left: 0;
        right: 0;
        transition: all 300ms ease;
        font-size: 1.2em;
        user-select: none;
        color: #000;
        font-weight: 400;
      }
      .middle .box span:before {
        font-size: 1.5em;
        font-family: FontAwesome;
        display: block;
        transform: translateY(-80px);
        opacity: 0;
        transition: all 300ms ease-in-out;
        font-weight: normal;
        color: white;
      }
      .middle .male span:before {
        content: "";
      }
      .middle .female span:before {
        content: "";
      }
      .middle p {
        color: #fff;
        font-family: "Inter", sans-serif;
        font-weight: 400;
      }
      .middle p a {
        text-decoration: underline;
        font-weight: bold;
        color: #fff;
      }
      .middle p span:after {
        content: "ç";
        font-family: FontAwesome;
        color: yellow;
      }
      /* stripe button styles */

      .stripe-button-el span {
        height: 45px !important;
        line-height: 30px !important;
        padding: 8px 15px !important;
        font-weight: normal !important;
        font-size: 21px !important;
        font-family: var(--bs-btn-font-family) !important;
        background: #0d6efd !important;
      }

      .stripe-button-el {
        border-radius: 0px !important;
        background: #0d6efd !important;
      }

      .stripe-button-el:hover {
        background-color: #0d4aa5 !important;
      }

      .stripe-button-el:hover + .stripe-button-el span {
          background-color: #0d4aa5 !important;
      }

      .stripe-button-el span:hover {
          color: #fff !important;
          background-color: #0d4aa5 !important;
          border-color: #0d4aa5 !important;
      }
      </style>
   
  </head>
  <body>
    <?php
        $this->load->view('google_analytics_body_tag'); 
    ?>
    <!-- Preloader -->
    <div class="preloader">
      <div class="loading">
        <div class="bar bar1"></div>
        <div class="bar bar2"></div>
        <div class="bar bar3"></div>
        <div class="bar bar4"></div>
        <div class="bar bar5"></div>
        <div class="bar bar6"></div>
        <div class="bar bar7"></div>
        <div class="bar bar8"></div>
      </div>
    </div>
    <!-- Scroll Smoother -->
    <div class="has-smooth" id="has_smooth"></div>
    <!-- Go Top Button -->
    
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <!-- Header area start -->
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <?php
             $user_id = $this->aauth->get_user_id();
             $user = $this->aauth->get_user($user_id);
          ?>
          <!-- Header area end -->
          <!-- account wrapper  -->
          <div class="woocomerce__account">
            <div class="container">
              <div class="woocomerce__account-wrapper">
                <?php
                  $data['page'] = 'profile_settings';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div id="cover-spin">
                    <div class="loader_content">
                        <p>Please wait we are processing!...</p>
                    </div>
                </div>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">
                    
                   
                    <div class="tab-pane fade show active" id="pending_orders" role="tabpanel" aria-labelledby="profile-tab">

                      <div class="container subscription_package">
                        <?php
                          if($customer_details->subscribed){
                          }else{
                        ?>
                        <div class="row">
                          <div class="col-md-12">
                            <p class="text-center"> Have a coupon code ? Enter below to grab discount.</p>
                          </div>
                        </div>
                        <div class="row" style="margin-bottom: 50px">
                          <div class="col-md-4 form-group">
                          </div>
                          <div class="col-md-4 col-md-4 col-12 form-group">
                            <input type="text" class="form-control coupon_to_upper" id="" name="coupon_code" placeholder="Do you have a Coupon Code?. Enter here" onkeyup="this.value=removeSpaces(this.value);" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>">
                            <span id="coupon_result" style="float: left;font-size: .875em;"></span>
                          </div>
                          <div class="col-md-4 form-group">
                            <a href="javascript:void(0);" id="valid_coupon_code" class="btn btn-primary apply_button" style="float: left">Apply Coupon</a>
                            <a href="javascript:void(0);" id="remove_coupon_code" class="btn btn-danger remove_button" style="float: left;display: none">Remove Coupon</a>
                          </div>
                        </div>
                        <?php
                          }
                          $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
                        ?>
                        <div class="middle">
                          <h1>CSS Radio Button</h1>
                          <label>
                            <input class="designer" type="radio" name="no_of_designer" value="1" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '1')) ? 'checked="checked"' : ''); ?>/>
                            <div class="male box">
                              <span>Number of Designers<br> 01</span>
                            </div>
                          </label>

                          <label>
                            <input class="designer" type="radio" name="no_of_designer" value="2" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '2')) ? 'checked="checked"' : ''); ?>/>
                            <div class="male box">
                              <span>Number of Designers <br> 02</span>
                            </div>
                          </label>
                          <label>
                            <input class="designer" type="radio" name="no_of_designer" value="3" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '3')) ? 'checked="checked"' : ''); ?>/>
                            <div class="male box">
                              <span>Number of Designers<br> 03</span>
                            </div>
                          </label>
                          <label>
                            <input class="designer" type="radio" name="no_of_designer" value="4" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '4')) ? 'checked="checked"' : ''); ?>/>
                            <div class="male box">
                              <span>Number of Designers<br> 04</span>
                            </div>
                          </label>
                        </div>
                       
                        <article class="newprice " style="padding-top:40px;">
                          <ul>
                            <?php
                              $time = '1';
                              // $no_of_designer = 1;
                              $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                              if($monthly_packages){
                                $i = 0;
                                foreach ($monthly_packages as $key => $mpckage) {
                            ?>
                            <li class="bg-ltpurple active">
                               <button><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name. '- Monthly' : 'Package'; ?></button>
                            </li>
                            <?php
                                }
                              }
                            ?>
                            <?php
                              $time = '12';
                              $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                              if($annual_packages){
                                $i = 0;
                                foreach ($annual_packages as $key => $apckage) {
                            ?>
                            <li class="bg-purple1">
                               <button><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name . '- Yearly' : 'Package'; ?></button>
                            </li>
                            <?php
                                }
                              }
                            ?>
                            
                            
                         </ul>
                          <table>
                            <thead>
                               <tr>
                                  <th class="donotshow"></th>
                                  <?php
                                    $time = '1';
                                    // $no_of_designer = 1;
                                    $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                                    if($monthly_packages){
                                      $i = 0;
                                      foreach ($monthly_packages as $key => $mpckage) {
                                  ?>
                                  <th class="bg-ltpurple"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></th>
                                  <?php
                                      }
                                    }
                                  ?>
                                  <?php
                                    $time = '12';
                                    $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                                    if($annual_packages){
                                      $i = 0;
                                      foreach ($annual_packages as $key => $apckage) {
                                  ?>
                                  <th class="bg-purple1 default"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></th>
                                  <?php
                                      }
                                    }
                                  ?>
                               </tr>
                            </thead>
                            <tbody>
                               <tr>
                                  <td class="donotshow"></td>
                                
                                  <td class="shortltpurple"><span class="txt-top">Starting At</span></td>
                                  <td class="shortpurple"><span class="txt-top">Starting At</span></td>
                               </tr>
                               <tr>
                                  <td class="priceheader">OUR SERVICES</td>
                                  <?php
                                    $time = '1';
                                    // $no_of_designer = 1;
                                    $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                                    if($monthly_packages){
                                      $i = 0;
                                      foreach ($monthly_packages as $key => $mpckage) {
                                  ?>
                                  <?php 
                                    \Stripe\Stripe::setApiVersion('2020-03-02');
                                    \Stripe\Stripe::setApiKey("$stripe_secret_key");
                                    $oamount = $mpckage->price;
                                    $amount = $mpckage->price;
                                    $coupon_applied = '';
                                    if(isset($coupon_code) && !empty($coupon_code)){
                                      try {
                                        $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                        if($coupon->valid == 'true'){
                                          if(!empty($coupon->amount_off)){
                                              $coupon_applied = 1;
                                              $coupon_cutoff = $coupon->amount_off / 100;
                                              $amount = $amount - $coupon_cutoff;
                                              $amount = (number_format((float)(($amount)), 2, '.', ''));
                                            }
                                          if(!empty($coupon->percent_off)){
                                            $coupon_applied = 1;
                                            $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                            $amount = $amount - $coupon_cutoff;
                                            $amount = (number_format((float)(($amount)), 2, '.', ''));
                                          }
                                        }
                                      } catch (\Stripe\Error\InvalidRequest  $e) {
                                        // $is_valid = 2;
                                      }
                                    }
                                        
                                  ?>
                                  <td class="priceltpurple">
                                    <?php
                                      if($coupon_applied == 1){
                                    ?>
                                        <span class="txt-2"><strike>$<?php echo $oamount; ?>/Month</strike></span><br>
                                    <?php
                                      }
                                    ?>
                                      <span class="txt-l">$<?php echo (isset($amount) && !empty($amount)) ? $amount : ''; ?>/Month</span>
                                  </td>
                                  <?php
                                      }
                                    }
                                  ?>
                                  <?php
                                    $time = '12';
                                    $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                                    if($annual_packages){
                                      $i = 0;
                                      foreach ($annual_packages as $key => $apckage) {
                                        $oamount = $apckage->price;
                                        $amount = $apckage->price;
                                        $coupon_applied = '';
                                        if(isset($coupon_code) && !empty($coupon_code)){
                                          try {
                                            $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                            if($coupon->valid == 'true'){
                                              if(!empty($coupon->amount_off)){
                                                  $coupon_applied = 1;
                                                  $coupon_cutoff = $coupon->amount_off / 100;
                                                  $amount = $amount - $coupon_cutoff;
                                                  $amount = (number_format((float)(($amount)), 2, '.', ''));
                                                }
                                              if(!empty($coupon->percent_off)){
                                                $coupon_applied = 1;
                                                $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                                $amount = $amount - $coupon_cutoff;
                                                $amount = (number_format((float)(($amount)), 2, '.', ''));
                                              }
                                            }
                                          } catch (\Stripe\Error\InvalidRequest  $e) {
                                            // $is_valid = 2;
                                          }
                                        }
                                  ?>
                                  <td class="pricepurple">
                                    <?php
                                      if($coupon_applied == 1){
                                    ?>
                                        <span class="txt-2"><strike>$<?php echo $oamount; ?>/Year</span><small> (1 Month Off)</small></strike><br>
                                    <?php
                                      }
                                    ?>
                                    <span class="txt-l">$<?php echo (isset($amount) && !empty($amount)) ? $amount : ''; ?>/Year</span><small> (1 Month Off)</small>
                                  </td>
                                  <?php
                                      }
                                    }
                                  ?>
                               </tr>
                            
                               <tr>
                                  <td class="donotshow"></td>
                                  <?php
                                    $time = '1';
                                    // $no_of_designer = 1;
                                    $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                                    if($monthly_packages){
                                      $i = 0;
                                      foreach ($monthly_packages as $key => $mpckage) {
                                        $oamount = $mpckage->price;
                                        $amount = $mpckage->price;
                                        $coupon_applied = '';
                                        if(isset($coupon_code) && !empty($coupon_code)){
                                          try {
                                            $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                            if($coupon->valid == 'true'){
                                              if(!empty($coupon->amount_off)){
                                                  $coupon_applied = 1;
                                                  $coupon_cutoff = $coupon->amount_off / 100;
                                                  $amount = $amount - $coupon_cutoff;
                                                  $amount = (number_format((float)(($amount)), 2, '.', ''));
                                                }
                                              if(!empty($coupon->percent_off)){
                                                $coupon_applied = 1;
                                                $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                                $amount = $amount - $coupon_cutoff;
                                                $amount = (number_format((float)(($amount)), 2, '.', ''));
                                              }
                                            }
                                          } catch (\Stripe\Error\InvalidRequest  $e) {
                                            // $is_valid = 2;
                                          }
                                        }
                                  ?>
                                  <td class="descriptionltpurple">
                                  <?php
                                     if($customer_details->subscribed){
                                        $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                        if($subscription){
                                           if($subscription->package_id == $mpckage->id){
                                  ?>
                                              <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
                                  <?php
                                           }else{
                                  ?>
                                              <a href="javascript:void(0);" class="btn btn-lg btn-primary change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
                                  <?php
                                           }
                                        }
                                     }else{
                                  ?>
                                        <form action="<?php echo base_url(); ?>customer/checkout" class="" method="POST">
                                           <input type="hidden" value="<?php echo $mpckage->name; ?>" name="package_name">
                                           <input type="hidden" value="<?php echo $mpckage->id; ?>" name="package_id">
                                           <input type="hidden" value="<?php echo $mpckage->price_id; ?>" name="price_id">
                                           <input type="hidden" value="<?php echo $mpckage->price; ?>" name="amount">
                                           <input type="hidden" value="<?php echo $user_id; ?>" name="user_id">
                                           <input type="hidden" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>" name="coupon">
                                           <script src="https://checkout.stripe.com/checkout.js"
                                             class="stripe-button"
                                             data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                                             data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                             data-name="Printador"
                                             data-panel-label="Pay"
                                             data-label="SUBSCRIBE NOW!"
                                             data-email="<?php echo $user->email; ?>"
                                             data-description="Transaction"
                                             data-amount= "<?php echo $amount*100; ?>"
                                             data-zip-code="false" />
                                           </script>
                                        </form>
                                  <?php
                                     }
                                  ?>
                                  </td>
                                  <?php 
                                        }
                                     }
                                  ?>

                                  <?php
                                    $time = '12';
                                    $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                                    if($annual_packages){
                                      $i = 0;
                                      foreach ($annual_packages as $key => $apckage) {
                                        $oamount = $apckage->price;
                                        $amount = $apckage->price;
                                        $coupon_applied = '';
                                        if(isset($coupon_code) && !empty($coupon_code)){
                                          try {
                                            $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                            if($coupon->valid == 'true'){
                                              if(!empty($coupon->amount_off)){
                                                  $coupon_applied = 1;
                                                  $coupon_cutoff = $coupon->amount_off / 100;
                                                  $amount = $amount - $coupon_cutoff;
                                                  $amount = (number_format((float)(($amount)), 2, '.', ''));
                                                }
                                              if(!empty($coupon->percent_off)){
                                                $coupon_applied = 1;
                                                $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                                $amount = $amount - $coupon_cutoff;
                                                $amount = (number_format((float)(($amount)), 2, '.', ''));
                                              }
                                            }
                                          } catch (\Stripe\Error\InvalidRequest  $e) {
                                            // $is_valid = 2;
                                          }
                                        }
                                  ?>
                                  <td class="descriptionpurple">
                                  <?php
                                     if($customer_details->subscribed){
                                        $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                        if($subscription){
                                           if($subscription->package_id == $apckage->id){
                                  ?>
                                              <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
                                  <?php
                                           }else{
                                  ?>
                                              <a href="javascript:void(0);" class="btn btn-lg btn-primary change_package" data-packid="<?php echo $apckage->id; ?>">Change Package</a>
                                  <?php
                                           }
                                        }
                                     }else{
                                  ?>
                                        <form action="<?php echo base_url(); ?>customer/checkout" class="" method="POST">
                                           <input type="hidden" value="<?php echo $apckage->name; ?>" name="package_name">
                                           <input type="hidden" value="<?php echo $apckage->id; ?>" name="package_id">
                                           <input type="hidden" value="<?php echo $apckage->price_id; ?>" name="price_id">
                                           <input type="hidden" value="<?php echo $apckage->price; ?>" name="amount">
                                           <input type="hidden" value="<?php echo $user_id; ?>" name="user_id">
                                           <input type="hidden" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>" name="coupon">
                                           <script src="https://checkout.stripe.com/checkout.js"
                                             class="stripe-button"
                                             data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                                             data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                             data-name="Printador"
                                             data-panel-label="Pay"
                                             data-label="SUBSCRIBE NOW!"
                                             data-email="<?php echo $user->email; ?>"
                                             data-description="Transaction"
                                             data-amount= "<?php echo $amount*100; ?>"
                                             data-zip-code="false" />
                                           </script>
                                        </form>
                                  <?php
                                     }
                                  ?>
                                  </td>
                                  <?php 
                                      }
                                    }
                                  ?>
                               </tr>
                               <tr>
                                  <td colspan="3" class="sep">Services</td>
                               </tr>
                            <?php 
                            $services = $this->CommonModel->list_services();
                            foreach($services as $serv){  
                              // $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id); 
                              if(isset($serv->slug) && ($serv->slug == 'active_task_at_a_time')){ 
                            ?>
                                <tr>
                                  <td><span class="no_of_task"> <?php echo $no_of_designer ;?> </span>Active Tasks at a Time</td>
                                  <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
                                  <td class="purple"><i class="fa fa-check text-success"></i></td>
                                </tr>
                              <?php
                                }else{
                              ?>
                               <tr>
                                  <td><?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></td>
                                  <?php
                                    $time = '1';
                                    // $no_of_designer = 1;
                                    $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                                    if($monthly_packages){
                                      $i = 0;
                                      foreach ($monthly_packages as $key => $mpckage) {
                                        $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                  ?>
                                  <td class="ltpurple"><?php echo (isset($check_pack->id)) ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>'; ?></td>
                                  <?php 
                                      }
                                    }
                                  ?>
                                  <?php
                                    $time = '12';
                                    $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                                    if($annual_packages){
                                      $i = 0;
                                      foreach ($annual_packages as $key => $apckage) {
                                        $check_apack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                                  ?>
                                  <td class="purple"><?php echo (isset($check_apack->id)) ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>'; ?></td>
                                  <?php 
                                      }
                                    }
                                  ?>
                               </tr>
                            <?php 
                                }
                              }
                            ?>
                            <!-- <tr>
                              <td><?php //echo $no_of_designer ;?> Active Tasks at a Time</td>
                              <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
                              <td class="purple"><i class="fa fa-check text-success"></i></td>
                            </tr> -->
                               
                            </tbody>
                         </table>
                        </article>
                      </div>
                  
                    </div>
                 
                   
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /account wrapper  -->
        </main>
        <?php
            $this->load->view('customernew/includes/footer');
        ?>
        <!-- /footer  -->
      </div>
    </div>
    <!-- All JS files -->
    <script src="<?php echo base_url(); ?>assets/customernew/js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/swiper-bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/counter.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/gsap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/ScrollTrigger.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/ScrollToPlugin.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/ScrollSmoother.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/SplitText.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/chroma.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/mixitup.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/vanilla-tilt.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/jquery.meanmenu.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/jquery-ui.min.js"></script>
    <script>if (window.ScrollSmoother) { ScrollSmoother.create = function () { return { kill: function () {}, scrollTo: function () {}, paused: function () { return false; } }; }; }</script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/main.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew/js/portal.js?v=20261218"></script>
    

    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
  <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
  <script type="text/javascript">
    var BASE_URL = "<?php echo base_url(); ?>";
    $('.coupon_to_upper').keyup(function() {
      this.value = this.value.toLocaleUpperCase();
    });
    
    $( document ).on( "click ", "#valid_coupon_code", function(e){
      var url = BASE_URL + "welcome/validate_coupon";
      var coupon_code = $('input[name=coupon_code]').val();//$(this).val();
      // var email = $('input[name=email]').val();
      // var user_phone = $('input[name=user_phone]').val();
      // var stripe_publishable_key= "<?php //echo $stripe_publishable_key; ?>";
      var designer = $("input[type='radio'][name=no_of_designer]:checked").val();
      var loader_data = '<div class="row justify-content-md-center mb-3"><div class="col-12 col-md-4 col-lg-4 col-xl-3"><img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>" style="margin-top: 50px;"  alt="Loader" /></div></div>';
    // alert(referral_code);
      // alert(password);
      if(typeof(coupon_code) != "undefined" && coupon_code != ''){
        $('#coupon_result').html("");
        $('#coupon_result').css('display','block');

         $.ajax({
            type: "POST",
            data: {
                    'coupon_code': coupon_code
                  },
            url: url,
            dataType: 'json',
            success: function (data) {
              if(data.is_valid == 1){
                // alert('Valid Password');
                $('#coupon_result').html("<font color='green'>Valid Coupon Code</b></font>");
                // $('#coupon_result').delay(5000).fadeOut();

                swal({
                    title: "Success!",
                    text: "The Coupon Code you entered is valid.",
                    icon: "success",
                    button: "Ok!",
                });
                // $('.subscription_package').html(loader_data);
                $.ajax({
                  type:'POST',
                  data: {
                      // 'email': email,
                      // 'user_phone' : user_phone,
                      // 'stripe_publishable_key': stripe_publishable_key,
                      'no_of_designer': designer,
                      'coupon_code': coupon_code
                  },
                  url:"<?php echo base_url(); ?>customer/get_upgrade_package_ajax/",
                  success:function(msg){
                      // $('.package_data').css('display','block');
                      // $(".package_data").html('');
                      $(".subscription_package").html(msg);
                      // $('.form_data').css('display','none');
                      $('.apply_button').css('display','none');
                      $('.remove_button').css('display','block');
                  },
                  error: function(result)
                  {
                      $(".package_data").html("<p><strong style='color:red'>Error while loading payment section</strong></p>");
                  },
                  fail:(function(status) {
                      $(".package_data").html("<p><strong style='color:red'>Failed to load payment section</strong></p>");
                  }),
                  beforeSend:function(d){
                      // $('.payment_section_data').html("<center><strong style='color:red'>Please Wait...<br><img height='25' width='120' src='<?php //echo base_url();?>img/ajax-loader.gif' /></strong></center>");
                      $('.payment_option_data').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
                  }

                });

              }else{
                $('#coupon_result').html("<font color='red'>Invalid Coupon Code</font>");

               $('#coupon_result').delay(5000).fadeOut();
                $("input[name=coupon_code]").val('');
                // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');
              }
            }
         });
      }else{

      }
    });

    $( document ).on( "click ", "#remove_coupon_code", function(e){
      $('input[name=coupon_code]').val('');
      var coupon_code = $('input[name=coupon_code]').val();
      // var email = $('input[name=email]').val();
      // var user_phone = $('input[name=user_phone]').val();
      // var stripe_publishable_key= "<?php //echo $stripe_publishable_key; ?>";
      var designer = $("input[type='radio'][name=no_of_designer]:checked").val();
      var loader_data = '<div class="row justify-content-md-center mb-3"><div class="col-12 col-md-4 col-lg-4 col-xl-3"><img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>" style="margin-top: 50px;"  alt="Loader" /></div></div>';
      swal({
          title: "Info!",
          text: "The Coupon Code is removed.",
          icon: "warning",
          button: "Ok!",
      });

      $('.apply_button').css('display','block');
      $('.remove_button').css('display','none');

      // $('.subscription_package').html(loader_data);
      $.ajax({
        type:'POST',
        data: {
            // 'email': email,
            // 'user_phone' : user_phone,
            // 'stripe_publishable_key': stripe_publishable_key,
            'no_of_designer': designer,
            'coupon_code': coupon_code
        },
        url:"<?php echo base_url(); ?>customer/get_upgrade_package_ajax/",
        success:function(msg){
            $(".subscription_package").html(msg);
        },
        error: function(result)
        {
            $(".package_data").html("<p><strong style='color:red'>Error while loading payment section</strong></p>");
        },
        fail:(function(status) {
            $(".package_data").html("<p><strong style='color:red'>Failed to load payment section</strong></p>");
        }),
        beforeSend:function(d){
            $('.payment_option_data').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
        }

      });
    });

    $(document).on('click','.logout',function(){
      swal({
        title: "Are you sure?",
        text: "You want to Logout!",
        type: "warning",
        showCancelButton: true,
        // confirmButtonColor: '#DD6B55',
        confirmButtonText: 'Yes, I am sure!',
        cancelButtonText: "No, cancel it!",
        confirmButtonClass: 'btn btn-success',
        cancelButtonClass: 'btn btn-danger',
        closeOnConfirm: true,
        closeOnCancel: false
      },
      function(isConfirm) {
        if (isConfirm) {
          window.location.href="<?php echo base_url(); ?>logout";
        } else {
          // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
          swal({
            title: 'Cancelled!',
            timer: 1000,
            // text: 'This User has got ' + new_status + ' !',
            text:"Cancelled",
             type: 'error'
          });
        }
      });
    });
  </script>
  <script type="text/javascript">
    new DataTable('#example', {
	    responsive: true,
	    rowReorder: {
	        selector: 'td:nth-child(2)'
	    }
	});
  </script>

  <script type="text/javascript">
       /* Datatables export */

       $(document).ready(function() {

        $(document).on("DOMNodeRemoved",".stripe_checkout_app", close);
          // $('#stripeform .stripe-button-el').on('click', function()
          //     {
          //       alert(1);      
          // });
        function close(){
            // $("#edit_form").css('pointer-events','');
            // $(".payment_option_data").css('pointer-events','');
            $('#cover-spin').css("display", "block");
        }

          // $( document ).on( "change ", ".designer", function(e){
          //   var designer = $(this).val();
          //   if(designer){
          //     var url = "<?php echo base_url(); ?>customer/upgrade_package?designer="+designer;
          //   }else{
          //     var url = "<?php echo base_url(); ?>customer/upgrade_package";
          //   }
            
          //   window.location.href = url;
          // });

            $( document ).on( "change ", ".designer", function(e){
              var coupon_code = $('input[name=coupon_code]').val();
              if(typeof coupon_code == 'undefined'){
                coupon_code = '';
              }
              // alert(coupon_code);
              // var email = $('input[name=email]').val();
              // var user_phone = $('input[name=user_phone]').val();
              // var stripe_publishable_key= "<?php //echo $stripe_publishable_key; ?>";
              var designer = $(this).val();
              // alert(designer);
              // $('.subscription_package').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
              var loader_data = '<div class="row justify-content-md-center mb-3"><div class="col-12 col-md-4 col-lg-4 col-xl-3"><img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>" style="margin-top: 50px;"  alt="Loader" /></div></div>';
              // $('.subscription_package').html(loader_data);
              $.ajax({
                type:'POST',
                data: {
                    // 'email': email,
                    // 'user_phone' : user_phone,
                    // 'stripe_publishable_key': stripe_publishable_key,
                    'no_of_designer': designer,
                    'coupon_code': coupon_code
                },
                url:"<?php echo base_url(); ?>customer/get_upgrade_package_ajax/",
                success:function(msg){
                    // $('.package_data').css('display','block');
                    // $(".package_data").html('');
                    $(".subscription_package").html(msg);
                    // $('.form_data').css('display','none');
                    if(coupon_code != ''){
                      $('.apply_button').css('display','none');
                      $('.remove_button').css('display','block');
                    }
                },
                error: function(result)
                {
                    $(".package_data").html("<p><strong style='color:red'>Error while loading payment section</strong></p>");
                },
                fail:(function(status) {
                    $(".package_data").html("<p><strong style='color:red'>Failed to load payment section</strong></p>");
                }),
                beforeSend:function(d){
                    // $('.payment_section_data').html("<center><strong style='color:red'>Please Wait...<br><img height='25' width='120' src='<?php //echo base_url();?>img/ajax-loader.gif' /></strong></center>");
                    $('.payment_option_data').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
                }

              });
            });

          $(document).on('click',".change_package", function () {
             var data_pid = $(this).attr('data-packid');
             //alert(data_pid);
             // var url="<?php echo base_url(); ?>store/dashboard/check_current_password";
             var url="<?php echo base_url(); ?>welcome/check_current_password";
             var curl="<?php echo base_url(); ?>customer/change_package/"+data_pid;

             swal({
                title: "Are you sure?",
                // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                text: "You want to change the subscription package!",
                type: "warning",
                showCancelButton: true,
                // confirmButtonColor: '#DD6B55',
                confirmButtonText: 'Yes, I am sure!',
                cancelButtonText: "No, cancel it!",
                confirmButtonClass: 'btn btn-success',
                cancelButtonClass: 'btn btn-danger',
                // closeOnConfirm: false,
                // closeOnCancel: false
             },
             function(isConfirm) {
                if (isConfirm) {
                  swal({
                      title: "Enter Your Password",
                      //text: "Write something interesting:",
                      type: "input",
                      inputType: "password",
                      animation: "slide-from-top",
                      inputPlaceholder: "Enter Your Password",
                      showCancelButton: true,
                      closeOnConfirm: false,
                      closeOnCancel: true,
                  },
                  function(inputValue){
                      if(isConfirm){
                          if (inputValue === false) return false;

                          if (inputValue === "") {
                              swal.showInputError("Please enter the Password!");
                              return false
                          }else{
                              // alert('coming here');
                              $.ajax({
                                  type: "POST",
                                  data: {
                                      'password': inputValue
                                  },
                                  url: url,
                                  dataType: 'json',
                                  success: function (data) {
                                      if(data.status == 1){
                                          $('#cover-spin').css("display", "block");
                                          window.location.href = curl;
                                      }else{
                                          swal({
                                              title: 'Invalid!',
                                              timer: 4000,
                                              // text: 'This User has got ' + new_status + ' !',
                                              text: "The password you have entered is incorrect. Please enter correct password and try again.",
                                              type: 'error'
                                          });
                                      }
                                      // setTimeout(function(){
                                      //       location.reload();
                                      //     }, 1500);

                                  }
                              });
                          }
                      }else{
                          swal({
                              title: 'Cancelled!',
                              timer: 1000,
                              // text: 'This User has got ' + new_status + ' !',
                              text: "You have cancelled the process of subscription cancel.",
                              type: 'error'
                          });
                          setTimeout(function(){
                              location.reload();
                          }, 1000);
                      }

                  });

                  die();
                   // window.location.href = curl;

                } else {
                   // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                   swal({
                      title: 'Cancelled!',
                      timer: 1000,
                      // text: 'This User has got ' + new_status + ' !',
                      text: "Cancelled",
                      type: 'error'
                   });
                }
             });

          });

       });
    </script>
    <script type="text/javascript">
         // Responsive pricing table JS
         
     $("ul").on("click", "li", function() {
       var pos = $(this).index() + 2;
       $("tr")
         .find("td:not(:eq(0))")
         .hide();
       $("td:nth-child(" + pos + ")").css("display", "table-cell");
       $("tr")
         .find("th:not(:eq(0))")
         .hide();
       $("li").removeClass("active");
       $(this).addClass("active");
     });
     
     // Initialize the media query
     var mediaQuery = window.matchMedia("(min-width: 640px)");
     
     // Add a listen event
     mediaQuery.addListener(doSomething);
     
     // Function to do something with the media query
     function doSomething(mediaQuery) {
       if (mediaQuery.matches) {
         $(".sep").attr("colspan", 3);
       } else {
         $(".sep").attr("colspan", 2);
       }
     }
     
     // On load
     doSomething(mediaQuery);
  </script>
  </body>
</html>