<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="UTF-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="description" content="Axtra HTML5 Template">
      <link rel="icon" type="image/x-icon" href="assets/imgs/logo/favicon.png">
      <title>Printadors - Unlimited Graphic Design Solution</title>
      <!-- Fav Icon -->
      <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/frontend/imgs/icon/logo-3.html">
      <!-- Google Fonts -->
      <link rel="preconnect" href="https://fonts.googleapis.com/">
      <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
      <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&amp;display=swap" rel="stylesheet">
      <!-- All CSS files -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/bootstrap.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/all.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/swiper-bundle.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/progressbar.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/meanmenu.min.css">
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/master.css">      
      <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/new_project.css"> -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/style.css">
      <!-- Google Tag Manager -->
      <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-55X2NK75');</script>
      <!-- End Google Tag Manager -->

      <!-- Google tag (gtag.js) -->
      <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
      <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-755KGTCMD1');
      </script>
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
        content: "";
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
        content: "";
        font-family: FontAwesome;
        color: yellow;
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
      <button id="scroll_top" class="scroll-top"><i class="fa-solid fa-arrow-up"></i></button>
      <!-- Header area start -->
         <?php 
    		    $this->load->view('frontend/includes/header'); 
    		  ?>
      <!-- Header area end -->
      <div id="smooth-wrapper">
         <div id="smooth-content">
            <main>
               <section class="service__area-4" style="padding-top: 50px;">
                  <div class="container g-0 line_4 pt-150 ">
                     <div class="row justify-content-center">
                        <div class="col-md-12">
                           <div class="card text-center justify-content-center  card-1 border-0 bg-white px-sm-2">
                              <div class="card-body show  ">
                                 <div class="row">
                                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                                       <div class="service__left-6" style="text-align: center;">
                                          <h3 class="sec-title-6 title-anim" >Please select the option below to continue!
                                       </div>
                                       </h3>
                                       <p>We are constantly rethinking the future by creating the next generation of products, <span>brands
                                          and services from a hybrid perspective.</span>
                                       </p>
                                    </div>
                                 </div>
                              </div>
                              <div class="radio-group row justify-content-between px-3 text-center a">
                                <div class="col-sm-3">  </div>
                                <div class="col-sm-3">
                                  <div class="col-auto mr-sm-2 mx-1 card-block  py-0 text-center radio  "  data-value="pay_as_go">
                                    <div class="flex-row">
                                      <div class="col">                                         
                                        <p>Pay As You Go</p>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="col-sm-3">
                                  <div class="col-auto ml-sm-2 mx-1 card-block  py-0 text-center radio selected" data-value="subscription">
                                    <div class="flex-row">
                                      <div class="col">                                         
                                        <p>Subscription</p>
                                      </div>
                                    </div>
                                  </div>
                                </div>

                                <!-- <div class="col-sm-3">
                                  <div class="col-auto ml-sm-2 mx-1 card-block  py-0 text-center radio" data-value="shopify">
                                    <div class="flex-row">
                                      <div class="col">                                         
                                        <p>Shopify</p>
                                      </div>
                                    </div>
                                  </div>
                                </div> -->
                                <div class="col-sm-3">  </div>
                                <!--  <div class="col-sm-6">
                                    <div id="dropdown" class="bg-light rounded border" style=" padding-top: 10px;">
                                      <p style="font-size: 12pt;">Please select number of designers</p>
                                      <select name="storename" id="storename" class="bg-light">
                                        <option value="0">Click here to select</option>
                                        <option value="1">01</option>
                                        <option value="2">02</option>
                                        <option value="3">03</option>
                                      </select>
                                    </div>
                                  </div> -->
                              </div>
                              <div class=" pay_as_go" style="display: none;">
                                <div class="col-12 col-md-12 col-lg-12 col-xl-12">
                                  <h3 class="fs-5 mb-2 text-secondary text-uppercase">Pay as You Go</h3>
                                  
                                </div>
                                <div class="card-body col-lg-12 p-4">
                                  <p style="text-align: left !important">A "pay-as-you-go" subscription model for a Printador application typically means that users are billed based on their usage or the features they access within the application. Here's how such a subscription model might work for a graphic design application.</p>
                                  <p style="text-align: left !important">This model offers flexibility for users who may not need constant access to the graphic design application or who have varying usage patterns. It allows them to pay only for what they use, making it a cost-effective solution for both occasional and regular users.</p>
                                  <p style="text-align: left !important">Register and start requesting a quote for your projects today. We will respond within 24 hours. Once you accept the quote and make the payment, we will begin working on your artwork immediately.</p>
                                </div>
                                <div class="row">
                                  <div class="mt-4">
                                    <a class="btn-started btn-hover" href="<?php echo base_url(); ?>register">Register</a>
                                  </div>
                                </div>
                              </div>
                              <div class=" subscription_package">
                                <?php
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
                                    <li class="bg-purple1 ">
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
                                          <td class="priceltpurple"><span class="txt-l">$<?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?>/Month</span></td>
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
                                          <td class="pricepurple"><span class="txt-l">$<?php echo (isset($apckage->price) && !empty($apckage->price)) ? $apckage->price : ''; ?>/Year</span><small> (1 Month Off)</small></td>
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
                                          ?>
                                          <td class="descriptionltpurple">
                                          <?php 
                                            if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                                          ?>
                                              <a href="<?php echo base_url(); ?>register" class="btn-started btn-hover">Choose a Package</a>
                                          <?php
                                            }else{
                                              $customer_details = $this->CustomerModel->get_customer_details();
                                              if($customer_details->subscribed){ 
                                                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                                if($subscription){ 
                                                  if($subscription->package_id == $mpckage->id){
                                          ?> 
                                                    <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                                          <?php
                                                  }
                                                }
                                              }else{
                                          ?>
                                                <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                                          <?php
                                              }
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
                                          ?>
                                          <td class="descriptionpurple">
                                          <?php 
                                            if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                                          ?>
                                              <a href="<?php echo base_url(); ?>register" class="btn-started btn-hover">Choose a Package</a>
                                          <?php
                                            }else{
                                              $customer_details = $this->CustomerModel->get_customer_details();
                                              if($customer_details->subscribed){ 
                                                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                                if($subscription){ 
                                                  if($subscription->package_id == $apckage->id){
                                          ?> 
                                                    <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                                          <?php
                                                  }
                                                }
                                              }else{
                                          ?>
                                                <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                                          <?php
                                              }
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
                                      <td><span class="no_of_task"> 1 </span>Active Tasks at a Time</td>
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
                                      <td><span class="no_of_task"> 1 </span>Active Tasks at a Time</td>
                                      <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
                                      <td class="purple"><i class="fa fa-check text-success"></i></td>
                                    </tr> -->
                                       
                                    </tbody>
                                 </table>
                                </article>
                              </div>
                              <div class="shopify_package">
                                <?php
                                  $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
                                ?>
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
                                    <li class="bg-purple1 ">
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
                                          <td class="priceltpurple"><span class="txt-l">$<?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?>/Month</span></td>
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
                                          <td class="pricepurple"><span class="txt-l">$<?php echo (isset($apckage->price) && !empty($apckage->price)) ? $apckage->price : ''; ?>/Year</span><small> (1 Month Off)</small></td>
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
                                          ?>
                                          <td class="descriptionltpurple">
                                          <?php 
                                            if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                                          ?>
                                              <a href="<?php echo base_url(); ?>register" class="btn-started btn-hover">Choose a Package</a>
                                          <?php
                                            }else{
                                              $customer_details = $this->CustomerModel->get_customer_details();
                                              if($customer_details->subscribed){ 
                                                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                                if($subscription){ 
                                                  if($subscription->package_id == $mpckage->id){
                                          ?> 
                                                    <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                                          <?php
                                                  }
                                                }
                                              }else{
                                          ?>
                                                <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                                          <?php
                                              }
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
                                          ?>
                                          <td class="descriptionpurple">
                                          <?php 
                                            if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                                          ?>
                                              <a href="<?php echo base_url(); ?>register" class="btn-started btn-hover">Choose a Package</a>
                                          <?php
                                            }else{
                                              $customer_details = $this->CustomerModel->get_customer_details();
                                              if($customer_details->subscribed){ 
                                                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                                if($subscription){ 
                                                  if($subscription->package_id == $apckage->id){
                                          ?> 
                                                    <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                                          <?php
                                                  }
                                                }
                                              }else{
                                          ?>
                                                <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                                          <?php
                                              }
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
                                      <td><span class="no_of_task"> 1 </span>Active Tasks at a Time</td>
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
                                      <td><span class="no_of_task"> 1 </span>Active Tasks at a Time</td>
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
               </section>
            </main>
            <!-- Footer area start -->
            <?php 
        		$this->load->view('frontend/includes/footer'); 
      		?>
            <!-- Footer area end -->
         </div>
      </div>
      <!-- All JS files -->
      <script src="<?php echo base_url(); ?>assets/frontend/js/jquery-3.6.0.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/bootstrap.bundle.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/swiper-bundle.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/counter.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/gsap.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/ScrollTrigger.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/ScrollToPlugin.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/ScrollSmoother.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/SplitText.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/chroma.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/mixitup.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/vanilla-tilt.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/jquery.meanmenu.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/frontend/js/main.js"></script>
      <script type="text/javascript">
        $(document).on('click','.radio-group .radio',function(){
        // $('.radio-group .radio').click(function () {
            $('.selected .fa').removeClass('fa-check');
            $('.radio').removeClass('selected');
            var data_value = $(this).attr('data-value');
            if(data_value == 'subscription'){
                $('.subscription_package').css('display','');
                $('.pay_as_go').css('display','none');
                $('.shopify_package').css('display','none');
            }else if(data_value == 'pay_as_go'){
                $('.subscription_package').css('display','none');
                $('.pay_as_go').css('display','');
                $('.shopify_package').css('display','none');
            }else if(data_value == 'shopify'){
                $('.subscription_package').css('display','none');
                $('.pay_as_go').css('display','none');
                $('.shopify_package').css('display','');
            }
            $(this).addClass('selected');
        });
         $(document).ready(function () {
            // $( document ).on( "change ", ".designer", function(e){
            //   var designer = $(this).val();
            //   if(designer){
            //     var url = "<?php echo base_url(); ?>price?designer="+designer;
            //   }else{
            //     var url = "<?php echo base_url(); ?>price";
            //   }
              
            //   window.location.href = url;
            // });
            $( document ).on( "change ", ".designer", function(e){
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
                    'no_of_designer': designer
                },
                url:"<?php echo base_url(); ?>welcome/get_price_ajax/",
                success:function(msg){
                    // $('.package_data').css('display','block');
                    // $(".package_data").html('');
                    $(".subscription_package").html(msg);
                    // $('.form_data').css('display','none');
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

           $('.radio-group .radio').click(function () {
               $('.selected .fa').removeClass('fa-check');
               $('.radio').removeClass('selected');
               $(this).addClass('selected');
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