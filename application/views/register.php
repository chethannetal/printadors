<!DOCTYPE html>
<html lang="en">


<head>
    <?php
      $data['title'] = 'Printadors :: Register Page';
      $this->load->view('frontend/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

     <style type="text/css">
        @media only screen and (max-width: 767px) {
            .service__right-4 p {
                font-size: 16px;
                padding-right: 0;
                padding-top: 50px;
            }
        }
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
    <style type="text/css">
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
            width: 200px;
            border: 1px solid lightgrey;
            border-radius: 5px !important;
            background-color: #FAFAFA;
            margin-bottom: 30px;
        }

        .card-body.show {
            display: block;
        }

        .card {
            padding-bottom: 20px;
            box-shadow: 2px 2px 6px 0px rgb(200, 167, 216);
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
           position:fixed;
           left:48%;
           top:13%;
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
           position: fixed;
           top: 15% !important;
           left: 43% !important;
           font-weight: bold;
           font-size: 20px;
        }
        ::placeholder{
          color: #999 !important;
        }
    </style>
    <style type="text/css">
      .contact__form .form-group {
        margin-bottom: 25px;
      }
      .contact__form input {
        margin-bottom: 10px;
      }
      .help-block{
          color: #fa6374;
      }
      .form-group.has-error > input {
          border-color: #fa6374;
          padding-right: calc(1.5em + 0.94rem);
          background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23f46a6a'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23f46a6a' stroke='none'/%3e%3c/svg%3e");
          background-repeat: no-repeat;
          background-position: right calc(0.375em + 0.235rem) center;
          background-size: calc(0.75em + 0.47rem) calc(0.75em + 0.47rem);
      }
      .form-group.has-success > input {
          border-color: var(--bs-form-valid-border-color);
          padding-right: calc(1.5em + 0.94rem);
          background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2334c38f' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
          background-repeat: no-repeat;
          background-position: right calc(0.375em + 0.235rem) center;
          background-size: calc(0.75em + 0.47rem) calc(0.75em + 0.47rem);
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
  <?php
      $this->load->view('frontend/includes/header');
    ?>
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>

        <section class="service__area-4 pt-150 ">
            <div class="container g-0 line_4  pb-140" style="padding-top: 50px;">
              <!-- <div class="line-col-4">
                <div></div>
                <div></div>
                <div></div>
                <div></div>
              </div> -->

              <div class="row">
                <?php  
                    $referral_code = (isset($_GET['rcode']) && !empty($_GET['rcode'])) ? $_GET['rcode'] : '';
                ?>
                <?php
                    $info = $this->session->flashdata('info');
                    $error = $this->session->flashdata('error');
                    $message = $this->session->flashdata('message');
                ?>
                <?php
                    if(isset($info) && !empty($info)){
                ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="uil uil-check me-2"></i>
                            <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                            </button>
                        </div>

                <?php
                    }
                ?>

                <?php
                    if(isset($error) && !empty($error)){
                ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="uil uil-exclamation-octagon me-2"></i>
                            <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                            </button>
                        </div>
                <?php
                    }
                ?>
              </div>
              <div class="service__inner-4">
                <div class="row">
                  <form id="register_form" class="validate_fields" action="<?php echo base_url(); ?>auth/register" method="post" autocomplete="off">
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12 form_data" >
                        <div class="row">
                            
                        
                      <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                        <div class="service__left-6">
                          <h2 class="sec-subtile-6">Register Now!</h2>
                          <h3 class="sec-title-6 title-anim">Want to get started </br> right away? </h3>
                        </div>
                        <div class="service__img-left">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/signup.png" alt="Service">
                        </div>
                      </div>
                      <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                        <div class="contact__form">
                          <div class="service__right-4">



                            <p>We are constantly rethinking the future by creating the next generation of products, <span>brands
                                and services from a hybrid perspective.</span></p>
                          </div>
                          <div class="form_dataa">
                            <input type="hidden" name="hide_value">
                            <div class="row g-3">
                              <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="text" name="first_name" placeholder="First Name *">
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="text" name="last_name" placeholder="Last Name *">
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="text" id="check_valid_email" name="email" placeholder="Email Id *">
                                  <span id="email_result" style="float: left;font-size: .875em;"></span>
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="text" name="phone" id="phone" placeholder="Phone *">
                                  <input type="hidden"  class="form-control" name="user_phone">
                                </div>
                              </div>
                              <div class="row">
                                <div class="col-xxl-12 col-xl-12 col-12 form-group">
                                  <input type="text" id="check_valid_username"  name="username" placeholder="User Name *">
                                  <span id="valid_username_result" style="float: left !important;font-size: 14px;/*margin-top: -20px;*/"></span>
                                </div>
                              </div>

                              <div class="row">
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="Password" name="password" placeholder="Password *">
                                </div>
                                <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="Password" name="repassword" placeholder="Confirm Password *">
                                </div>
                              </div>

                              <div class="row">
                                <div class="col-xxl-12 col-xl-12 col-12 form-group">
                                  <input type="text" id="valid_referral_code" name="referral_code" placeholder="Do you have a Referral Code?. Enter here" value="<?php echo ((isset($referral_code) && !empty($referral_code)) ? $referral_code : ''); ?>">
                                  <span id="referral_result" style="float: left;font-size: .875em;"></span>
                                </div>

                                <!-- <div class="col-xxl-6 col-xl-6 col-6 form-group">
                                  <input type="Password" name="repassword" placeholder="Confirm Password *">
                                </div> -->
                              </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4 col-xxl-4 col-xl-4">
                                  <a class="btn-started proceed_to_package" href="javascript:void(0);">Next <span><i
                                    class="fa-solid fa-arrow-right"></i></span></a>
                                </div>
                                <div class="col-md-8 col-xxl-8 col-xl-8">
                                    <p style="float: right;">Already have an account? <a href="<?php echo base_url(); ?>login">Sign In</a></p>
                                </div>


                            </div>


                          </div>

                        </div>
                      </div>
                    </div>
                    </div>
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                      <div class="package_data" style="display: none">
                        
                      </div>
                    </div>
                  </form>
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
  <?php
    $this->load->view('frontend/includes/foot');
  ?>
  <script src="<?php echo base_url(); ?>assets/global/js/bootstrapValidator.min.js"></script>
  <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
  <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>

  <script type="text/javascript">
    function removeSpaces(string) {
      return string.split(' ').join('');
    }
  $(document).ready(function () {
    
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

    $( document ).on( "change ", ".designer", function(e){
      var coupon_code = $('input[name=coupon_code]').val();
      var email = $('input[name=email]').val();
      var user_phone = $('input[name=user_phone]').val();
      var stripe_publishable_key= "<?php echo $stripe_publishable_key; ?>";
      var designer = $(this).val();
      // alert(designer);
      // $('.subscription_package').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
      var loader_data = '<div class="row justify-content-md-center mb-3"><div class="col-12 col-md-4 col-lg-4 col-xl-3"><img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>" style="margin-top: 50px;"  alt="Loader" /></div></div>';
      $('.subscription_package').html(loader_data);
      $.ajax({
        type:'POST',
        data: {
            'email': email,
            'user_phone' : user_phone,
            'stripe_publishable_key': stripe_publishable_key,
            'no_of_designer': designer,
            'coupon_code': coupon_code,
            'plan_type': $('.plan-step input[name=plan_type]:checked').val() || '',
            'billing': $('.plan-step input[name=plan_billing]:checked').val() || ''
        },
        url:"<?php echo base_url(); ?>welcome/get_view_ajax/",
        success:function(msg){
            // $('.package_data').css('display','block');
            // $(".package_data").html('');
            $(".package_data").html(msg);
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

      // if(designer == 1){
      //   $('.designer_1').css('display','contents');
      //   $('.designer_2').css('display','none');
      //   $('.designer_3').css('display','none');
      //   $('.designer_4').css('display','none');
      // }else if(designer == 2){
      //   $('.designer_1').css('display','none');
      //   $('.designer_2').css('display','contents');
      //   $('.designer_3').css('display','none');
      //   $('.designer_4').css('display','none');
      // }else if(designer == 3){
      //   $('.designer_1').css('display','none');
      //   $('.designer_2').css('display','none');
      //   $('.designer_3').css('display','contents');
      //   $('.designer_4').css('display','none');
      // }else if(designer == 4){
      //   $('.designer_1').css('display','none');
      //   $('.designer_2').css('display','none');
      //   $('.designer_3').css('display','none');
      //   $('.designer_4').css('display','contents');
      // }
    });

    var BASE_URL = "<?php echo base_url(); ?>";

    $( document ).on( "click ", "#valid_coupon_code", function(e){
      var url = BASE_URL + "welcome/validate_coupon";
      var coupon_code = $('input[name=coupon_code]').val();//$(this).val();
      var email = $('input[name=email]').val();
      var user_phone = $('input[name=user_phone]').val();
      var stripe_publishable_key= "<?php echo $stripe_publishable_key; ?>";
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
                $('.subscription_package').html(loader_data);
                $.ajax({
                  type:'POST',
                  data: {
                      'email': email,
                      'user_phone' : user_phone,
                      'stripe_publishable_key': stripe_publishable_key,
                      'no_of_designer': designer,
                      'coupon_code': coupon_code,
            'plan_type': $('.plan-step input[name=plan_type]:checked').val() || '',
            'billing': $('.plan-step input[name=plan_billing]:checked').val() || ''
                  },
                  url:"<?php echo base_url(); ?>welcome/get_view_ajax/",
                  success:function(msg){
                      // $('.package_data').css('display','block');
                      // $(".package_data").html('');
                      $(".package_data").html(msg);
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
      var email = $('input[name=email]').val();
      var user_phone = $('input[name=user_phone]').val();
      var stripe_publishable_key= "<?php echo $stripe_publishable_key; ?>";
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

      $('.subscription_package').html(loader_data);
      $.ajax({
        type:'POST',
        data: {
            'email': email,
            'user_phone' : user_phone,
            'stripe_publishable_key': stripe_publishable_key,
            'no_of_designer': designer,
            'coupon_code': coupon_code,
            'plan_type': $('.plan-step input[name=plan_type]:checked').val() || '',
            'billing': $('.plan-step input[name=plan_billing]:checked').val() || ''
        },
        url:"<?php echo base_url(); ?>welcome/get_view_ajax/",
        success:function(msg){
            $(".package_data").html(msg);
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

    $( document ).on( "mouseleave ", "#valid_referral_code", function(e){
      var url = BASE_URL + "auth/check_valid_referral_code";
      var referral_code = $(this).val();
    // alert(referral_code);
      // alert(password);
      if(typeof(referral_code) != "undefined" && referral_code != ''){
        $('#referral_result').html("");
        $('#referral_result').css('display','block');

         $.ajax({
            type: "POST",
            data: {
                    'referral_code': referral_code
                  },
            url: url,
            dataType: 'json',
            success: function (data) {
              if(data.status == 1){
                // alert('Valid Password');
               $('#referral_result').html("<font color='green'>Valid Referral Code</b></font>");
               $('#referral_result').delay(10000).fadeOut();
              }else{
                $('#referral_result').html("<font color='red'>Invalid Referral Code</font>");

               // $('#referral_result').delay(2000).fadeOut();
                $("input[name=referral_code]").val('');
                // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');
              }
            }
         });
      }else{

      }
    });

            $(document).on('click','.radio-group .radio',function(){
            // $('.radio-group .radio').click(function () {
                $('.selected .fa').removeClass('fa-check');
                $('.radio').removeClass('selected');
                var data_value = $(this).attr('data-value');
                if(data_value == 'subscription'){
                    $('.subscription_package').css('display','');
                    $('.pay_as_go').css('display','none');
                    $('input[name=register_type]').val(data_value);
                }else if(data_value == 'pay_as_go'){
                    $('.subscription_package').css('display','none');
                    $('.pay_as_go').css('display','');
                    $('input[name=register_type]').val(data_value);
                }
                $(this).addClass('selected');
            });

            $(document).on('click','.back_to_form',function(){
                $('.package_data').css('display','none');
                $('.form_data').css('display','inline-flex');
                $(".form_data").css('pointer-events','');
            });
        });
            $(document).ready(function() {

                var BASE_URL = "<?php echo base_url(); ?>";
                $(document).on('click','.stripe-button-el',function(){
                    var package_name = $(this).parent().find('.stripe-button').data("package");//$(this).parent().find('.pdetails').data('package');//$('.stripe-button').data("package");
                    var package_id = $(this).parent().find('.stripe-button').data("packageid");
                    var price_id = $(this).parent().find('.stripe-button').data("priceid");
                    var package_amount = $(this).parent().find('.stripe-button').data("pamount");
                    // alert('package_name = ' + package_name);
                    // alert('package_id = ' + package_id);
                    // alert('price_id = ' + price_id);
                    // alert('package_amount = ' + package_amount);
                    $("input[name=package_name]").val(package_name);
                    $("input[name=package_id]").val(package_id);
                    $("input[name=price_id]").val(price_id);
                    $("input[name=amount]").val(package_amount);
                    $('#cover-spin').css("display", "block");
                });

                $(document).on('click','#register_verification_submit',function(){
                    var email = $('input[name=email]').val();
                    var first_name = $('input[name=first_name]').val();

                    $('.otp_data_wait ').css("display","block");

                    $('#resend').css('display','inline');
                    jQuery.ajax({
                        type: "POST",
                        data: {
                            'email': email,
                            'first_name' : first_name
                        },
                        url: "<?php echo base_url(); ?>" + "welcome/send_mail_verification_code",
                        dataType : 'json',
                        success: function(res) {
                            if (res.type == 'success')
                            {
                                $(".form_data").css('pointer-events','none');
                                $('[name="updated_sent_otp"]').val(res.otp);
                                $('[name="updated_otp_id"]').val(res.otp_id);
                                $('.otp_data').css("display","flex");
                                $('.otp_data_wait').css("display","none");

                                swal({
                                    title: "Success!",
                                    text: "Please check your email for verification code.",
                                    icon: "success",
                                    button: "Ok!",
                                });

                                $('#register_verification_submit').addClass('disabled');
                                setTimeout(function(){
                                    $('#resend').removeClass('disabled');
                                    // $('#register_verification_submit').addClass('hidden');
                                    $( "#in" ).hide();
                                    $( "#timer" ).hide();
                                }, 119000);

                                var timeoutHandle;
                                function countdown(minutes) {
                                    var seconds = 60;
                                    var mins = minutes
                                    function tick() {
                                        // alert(seconds);
                                        var counter = document.getElementById("timer");
                                        var current_minutes = mins-1
                                        seconds--;
                                        counter.innerHTML =
                                        current_minutes.toString() + ":"  + String(seconds);
                                        if( seconds > 0 ) {
                                            timeoutHandle=setTimeout(tick, 1000);
                                        } else {
                                            if(mins > 1){
                                                // countdown(mins-1);   never reach “00″ issue solved:Contributed by Victor Streithorst
                                                setTimeout(function () { countdown(mins - 1); }, 1000);
                                            }
                                        }
                                    }
                                    tick();
                               }
                                countdown(2);
                            }
                        }
                    });

                });

                $(document).on('click',".verify_otp", function () {
                    var otp_sent = $('[name=updated_sent_otp]').val();
                    var entered_otp = $('[name=otp_code]').val();
                    var data_otpid = $('[name="updated_otp_id"]').val();
                    var register_type = $('input[name="register_type"]:checked').val();
                    if(entered_otp  == otp_sent){
                        swal({
                            title: 'Success!',
                            timer: 1000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:  "Valid OTP",
                            type: 'success'
                        });
                        // $('#contact_form')[0].submit();
                        $('.otp_data').css("display","none");
                        $('.send_otp').css("display","none");
                        $('#resend').css("display","none");
                        $('.request_verification_code_button').css("display","none");
                        $('.pay_as_go_register').css("display","");

                    }else{
                        swal({
                            title: 'Error!',
                            timer: 2000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:  "Invalid OTP",
                            type: 'error'
                        });
                    }
                });

                $(document).on('click',"#resend", function () {

                    var email = $("input[name=email]").val();
                    var first_name = $('input[name=first_name]').val();
                    jQuery.ajax({
                        type: "POST",
                        data: {
                            'email': email,
                            'first_name': first_name
                        },
                        url: "<?php echo base_url(); ?>" + "welcome/send_mail_verification_code",
                        dataType : 'json',
                        success: function(res) {
                            if (res.type == 'success')
                            {
                                $('[name="updated_sent_otp"]').val(res.otp);
                                $('[name="updated_otp_id"]').val(res.otp_id);

                                swal({
                                    title: "Success!",
                                    text: "Please check your email for verification code.",
                                    icon: "success",
                                    button: "Ok!",
                                });

                                setTimeout(function(){
                                    $('#resend').removeClass('disabled');
                                    $( "#in" ).hide();
                                    $( "#timer" ).hide();
                                }, 119000);

                                var timeoutHandle;
                                function countdown(minutes) {
                                    var seconds = 60;
                                    var mins = minutes
                                    function tick() {
                                        var counter = document.getElementById("timer");
                                        var current_minutes = mins-1
                                        seconds--;
                                        counter.innerHTML =
                                        current_minutes.toString() + ":"  + String(seconds);
                                        if( seconds > 0 ) {
                                            timeoutHandle=setTimeout(tick, 1000);
                                        } else {
                                            if(mins > 1){
                                                setTimeout(function () { countdown(mins - 1); }, 1000);
                                            }
                                        }
                                    }
                                    tick();
                                }
                                countdown(2);
                            }
                        }
                    });
                });

                $( document ).on( "focusout ", "#check_valid_email", function(e){
                    var url = BASE_URL + "auth/check_valid_email";
                    var email = $(this).val();
                    var store_id = $('[name=store_id]').val();
                    // alert(referral_code);
                    // alert(password);
                    if(typeof(email) != "undefined" && email != ''){
                        $('#email_result').html("");
                        $('#email_result').css('display','block');

                        $.ajax({
                            type: "POST",
                            data: {
                                'email': email,
                                'usergroup': 'customer'
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    // $('#email_result').html("<font color='red'>Email Already Registered</b></font>");
                                    $('#email_result').html("<font color='red'>Already there is a customer in this email.</b><br></font>");
                                    $('#check_valid_email').val('');
                                    // $("input[name=username]").val('');
                                    $('#email_result').delay(5000).fadeOut();
                                    $('.validate_fields').bootstrapValidator('revalidateField', 'email');
                                }else{
                                    $('#email_result').html("<font color='green'>Valid Email</font>");

                                    $('#email_result').delay(3000).fadeOut();
                                    // $("input[name=referral_code]").val('');
                                    // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');

                                }
                            }
                        });
                    }else{

                    }
                });

                $(document).on( "focusout ", "#check_valid_username", function(e){
                    // alert(1);
                    var url = BASE_URL + "auth/check_valid_username";
                    var username = $(this).val();
                    // alert(referral_code);
                    // alert(password);
                    if(typeof(username) != "undefined" && username != ''){
                        $('#valid_username_result').html("");
                        $('#valid_username_result').css('display','block');

                        $.ajax({
                            type: "POST",
                            data: {
                                'username': username
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    $('#valid_username_result').html("<font color='red'>Username <b>'"+username +"'</b> already exist. </font>");
                                    $('#check_valid_username').val('');
                                    $('#valid_username_result').delay(5000).fadeOut();
                                    $('.validate_fields').bootstrapValidator('revalidateField', 'username');
                                }else{
                                    $('#valid_username_result').html("<font color='green'>Valid Username</font>");

                                    $('#valid_username_result').delay(3000).fadeOut();
                                    // $("input[name=referral_code]").val('');
                                    // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');
                                }
                            }
                        });
                    }else{

                    }
                });

                // Browser autofill, password managers and some mobile keyboards fill fields without the
                // 'input' event the validator listens for. It then kept an old result, e.g. "This is a
                // required field" under a last name that was filled in. Re-check a field whenever the
                // browser reports a change, and re-check every field before moving on.
                function revalidateSignupFields(only) {
                    var bv = $('.validate_fields').data('bootstrapValidator');
                    if (!bv || !bv.options || !bv.options.fields) { return; }
                    $.each(only ? [only] : Object.keys(bv.options.fields), function (i, name) {
                        if (bv.options.fields[name] && $('#register_form [name="' + name + '"]').length) {
                            bv.revalidateField(name);
                        }
                    });
                }
                $('#register_form').on('change', 'input[type=text], input[type=password]', function () {
                    if (this.name && this.name !== 'phone') { revalidateSignupFields(this.name); }
                });

                $(".proceed_to_package").on('click', function () {
                    revalidateSignupFields();
                    var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                    var email = $('input[name=email]').val();
                    var user_phone = $('input[name=user_phone]').val();
                    var stripe_publishable_key= "<?php echo $stripe_publishable_key; ?>";
                    if(bootstrapValidator.isValid()){

                        $.ajax({
                            type:'POST',
                            data: {
                                'email': email,
                                'user_phone' : user_phone,
                                'stripe_publishable_key': stripe_publishable_key,
                                'no_of_designer': 1,
                                'coupon_code': ''
                            },
                            url:"<?php echo base_url(); ?>welcome/get_view_ajax/",
                            success:function(msg){
                                $('.package_data').css('display','block');
                                $(".package_data").html(msg);
                                $('.form_data').css('display','none');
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
                        // $('.form_data').css('display','none');
                        // $('.package_data').css('display','block');
                    }else{
                        $('#register_form').submit();
                    }
                });

                $(document).on('click','.register_type',function(){
                // $(".register_type").on('click', function () {
                    var data_value = $(this).val();
                    if(data_value == 'subscription'){
                        $('.subscription_package').css('display','');
                        $('.pay_as_go').css('display','none');
                    }else if(data_value == 'pay_as_go'){
                        $('.subscription_package').css('display','none');
                        $('.pay_as_go').css('display','');
                    }
                });

                $("#phone").mask("999-999-9999");
                $("#phone").intlTelInput({
                    // allowDropdown: false,
                    autoHideDialCode: false,
                    autoPlaceholder: "aggressive",
                    dropdownContainer: "body",
                    // excludeCountries: ["us"],
                    formatOnDisplay: false,
                    geoIpLookup: function(callback) {
                        $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                            var countryCode = (resp && resp.country) ? resp.country : "us";
                            callback(countryCode);
                        });
                    },
                    customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                        return "e.g. " + selectedCountryPlaceholder;
                    },
                    initialCountry: "auto",
                    nationalMode: false,
                    // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do','in'],
                    placeholderNumberType: "MOBILE",
                    preferredCountries: ['us', 'ca','in'],
                    separateDialCode: true,
                    utilsScript: "<?php echo base_url().'assets/countrycode/js/utils.js';?>"
                });
                var entered_phone_number = "<?php echo ((isset($user->phone) && !empty($user->phone)) ? $user->phone : ''); ?>";
                if(entered_phone_number){
                    $("#phone").intlTelInput("setNumber", entered_phone_number);
                }
                var value_count = 1;
                $("#phone").on("change" ,function() {
                    if(value_count > 1){
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });
                $("#phone").on("countrychange" ,function() {
                    if(value_count > 1){
                        $("input[name=phone]").val('');
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });

                // $('.validate_fields').on('submit', function(e) {
                $('.proceed_to_package').on('click', function(e) {
                    // e.preventDefault();
                    $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
                    // $(this).submit();
                });

                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        phone  : {
                            validators: {
                                notEmpty: {
                                    // enabled:false,
                                    message: 'This field is required'
                                },
                                callback: {
                                    message: 'The phone number is not valid',
                                    callback: function(value, validator, $field) {
                                    //  reset();
                                        if ($.trim(value)) {
                                            if ($("#phone").intlTelInput("isValidNumber")) {
                                                //  validMsg.removeClass("hide");
                                            } else {
                                                //  $("input[name=phone]").val('');
                                                return {
                                                    valid: false,
                                                    message: 'The input is not valid'
                                                };
                                            }
                                        }
                                        return true;
                                    }
                                }

                            }
                        },

                        first_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The first name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter first name  like John / Doe'
                                }
                            }
                        },
                        last_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The last name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter last name  like John / Doe'
                                }
                            }
                        },
                        email: {
                            validators: {
                                notEmpty: {
                                    message: 'The field is required '
                                },
                                emailAddress: {
                                    message: 'The input is not a valid email address'
                                }
                            }
                        },
                        username: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 6,
                                    // max: 50,
                                    message: 'The Username should be minimum 6 characters long'
                                },
                            }
                        },
                        terms: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                }
                            }
                        },
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                stringLength: {
                                    min: 6,
                                    max: 20,
                                    // message: 'The password must be more than 5 characters long'
                                    message: 'The password has to be atleast 6-20 characters long'
                                },
                            }
                        },
                        repassword: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                identical: {
                                    field: 'password',
                                    message: 'The password does not match'
                                }
                            }
                        }
                    }
                });
            });
        </script>

</body>


</html>
