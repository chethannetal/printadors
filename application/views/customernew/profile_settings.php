<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Profile Settings | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/dashboard-custom.css">
    <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
    <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

    <link rel="stylesheet" href=" https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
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
      .img-fluid {
          max-width: 100%;
          height: auto;
      }
      .search_order {
        float: right;
        border: 1px solid #ccc;
        height: 40px;
        padding: 5px;
      }

      .stripe-button-el span {
        height: 52px !important;
        background: #745eff !important;
        padding: 13px 35px !important;
        font-family: "Kanit", sans-serif !important;
        font-size: 16px !important;
        font-weight: 500 !important;
      }

      .stripe-button-el {
        background: #745eff !important;
      }

      .upgrade_button:hover{
        /* background: #057638 !important; */
        background: #4d62c5 !important;
      }
      .cancel_button:hover{
        /* background: #a36701 !important; */
        background: #000000 !important;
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
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <!-- Header area start -->
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <!-- Header area end -->
          <!-- account wrapper  -->
          <div class="woocomerce__account">
            <div class="container">
              <div class="woocomerce__account-wrapper">
                <?php
                  $user = $this->aauth->get_user();
                  $user_id = (isset($user->id) && !empty($user->id)) ? $user->id : '';
                  $data['page'] = 'profile_settings';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">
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
                  <div id="cover-spin">
                      <div class="loader_content">
                          <p>Please wait we are processing!...</p>
                      </div>
                  </div>
                   <div class="tab-pane fade show active" id="user_settings" role="tabpanel" aria-labelledby="contact-tab">
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Settings </span>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <div class="woocomerce__single-productMore fade_bottom">
                          <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button" role="tab" aria-controls="home" aria-selected="true" style="background: none;">Profile </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab" aria-controls="Password" aria-selected="true" style="background: none;">Password Setting </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="false" style="background: none;">Card Details </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="review-tab" data-bs-toggle="tab" data-bs-target="#review" type="button" role="tab" aria-controls="review" aria-selected="false" style="background: none;">Subscription</button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="additional-tab" data-bs-toggle="tab" data-bs-target="#additional" type="button" role="tab" aria-controls="review" aria-selected="false" style="background: none;">Additional Contact</button>
                            </li>
                          </ul>
                          <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
                              <ul class="woocomerce__cart-header">
                                <li>
                                  <i class="fa fa-user"></i> Profile Settings
                                </li>
                              </ul>
                              <div class="woocomerce__checkout-rform">
                                <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>customer/profile_settings" autocomplete="off">
                                  <?php  $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : ''; ?>
                                  <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>" name="customer_id">
                                  <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->id) && !empty($get_customer_address->id)) ? $get_customer_address->id : ''); ?>" name="address_id">
                                  <div class="woocomerce__checkout-frfieldwrapper3">
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="fname">First Name*</label>
                                      <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>" name="first_name">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="lname">Last Name*</label>
                                      <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>" name="last_name">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="phone">Phone*</label>
                                      <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                      <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                    </div>
                                  </div>
                                  <div class="woocomerce__checkout-frfieldwrapper3">
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="email">Email*</label>
                                      <input type="email" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>" name="email_id">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="company">Company</label>
                                      <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->company_name) && !empty($customer_details->company_name)) ? $customer_details->company_name : ''); ?>" name="company_name">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="address">Address 1</label>
                                      <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?>" name="address1">
                                    </div>
                                  </div>
                                  <div class="woocomerce__checkout-frfieldwrapper3">
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="address2">Address 2</label>
                                      <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? $get_customer_address->address2 : ''); ?>" name="address2">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="city">Country</label>
                                      <select name="country" id="country" class="form-control select">
                                         <option value="<?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $get_customer_address->country :''); ?>"
                                            <?php
                                               if(isset($get_customer_address->country) && !empty($get_customer_address->country)){
                                                  echo "selected";
                                               }
                                            ?>
                                         >
                                            <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $this->CommonModel->get_location_name($get_customer_address->country) :''); ?>
                                         </option>
                                      </select>
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="area">State</label>
                                      <select name="state" id="state" class="form-control">
                                         <option value="<?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? $get_customer_address->state :''); ?>"
                                            <?php
                                               if(isset($get_customer_address->state) && !empty($get_customer_address->state)){
                                                  echo "selected";
                                               }
                                            ?>
                                         >
                                            <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? $this->CommonModel->get_location_name($get_customer_address->state) :''); ?>
                                         </option>
                                      </select>
                                    </div>
                                  </div>
                                  <div class="woocomerce__checkout-frfieldwrapper3">
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="pcode">City</label>
                                      <select name="city" id="city" class="form-control">
                                         <option value="<?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $get_customer_address->city :''); ?>"
                                            <?php
                                               if(isset($get_customer_address->city) && !empty($get_customer_address->city)){
                                                  echo "selected";
                                               }
                                            ?>
                                         >
                                            <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $this->CommonModel->get_location_name($get_customer_address->city) :''); ?>
                                         </option>
                                      </select>
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="pcode">Zip Code</label>
                                      <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode" value="<?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? $get_customer_address->zipcode : ''); ?>">
                                    </div>
                                  </div>

                                  <div style="float: right;">
                                    <button class="btn-started" type="submit">Save
                                    </button>
                                  </div>
                                </form>
                              </div>
                            </div>
                            <div class="tab-pane fade show" id="password" role="tabpanel" aria-labelledby="password-tab">

                              <div class="woocomerce__checkout-rform">
                                <ul class="woocomerce__cart-header" style="padding-top: 20px;">
                                  <li>
                                    <i class="fa fa-lock"></i> Password Settings
                                  </li>
                                </ul>
                                <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>customer/password_settings" method="POST" autocomplete="off">
                                  <input type="hidden" name="user_id" value="<?php echo (isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : '' ?>" id="demo-hor-inputemail" class="form-control">
                                  <div class="woocomerce__checkout-frfieldwrapper3">
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="opassword">Current Password</label>
                                      <input type="password" id="oldpassword" class="form-control" placeholder="Enter Current Password" name="oldpassword">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="npassword">New Password</label>
                                      <input type="password" class="form-control" id="username" placeholder="Enter Password" name="password">
                                    </div>
                                    <div class="woocomerce__checkout-rformfield form-group">
                                      <label for="cpassword">Confirm Password</label>
                                      <input type="password" class="form-control" id="userpassword" placeholder="Re-enter password" name="repassword">
                                    </div>
                                  </div>
                                  <div style="float: right;">
                                    <button class="btn-started" type="submit">Save
                                    </button>
                                  </div>
                                </form>
                              </div>
                            </div>
                            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">
                              <div class="card ">
                                <form action="<?php echo base_url(); ?>customer/card_management" class="mb-3" method="POST">
                                    <script src="https://checkout.stripe.com/checkout.js"
                                      class="stripe-button"
                                      data-key="<?php echo $this->stripe_publishable_key; ?>"
                                      data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                      data-name="Printafill"
                                      data-panel-label="Add Card"
                                      data-label="Add New Card"
                                      data-email="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>"
                                      data-description="New Card"
                                      data-zip-code="false" />
                                    </script>
                                </form>
                                <form>
                                  <span id="card-header">Saved cards:</span>
                                  <?php
                                      $card_details = $this->CommonModel->get_credit_card_details($customer_details->user_id,'customer');
                                  // $card_details = $this->CommonModel->get_credit_card_details(24,'customer');
                                      if($card_details){
                                          foreach ($card_details as $ls){
                                  ?>
                                            <div class="row row-1">
                                              <div class="col-2">
                                              <?php
                                                if(isset($ls->brand) && !empty($ls->brand) && ($ls->brand == 'Visa')){
                                              ?>
                                                  <img class="img-fluid" src="https://img.icons8.com/color/48/000000/visa.png" />
                                              <?php
                                            }elseif(isset($ls->brand) && !empty($ls->brand) && ($ls->brand == 'Mastercard')){
                                              ?>
                                                  <img class="img-fluid" src="https://img.icons8.com/color/48/000000/mastercard-logo.png" />
                                              <?php
                                                }else{
                                              ?>
                                                  <img class="img-fluid" src="https://img.icons8.com/color/48/000000/mastercard-logo.png" />
                                              <?php
                                                }
                                              ?>
                                              </div>
                                              <div class="col-3">
                                                <p><?php echo (isset($ls->number) && !empty($ls->number)) ? '**** **** **** '.$ls->number : ''; ?></p>
                                              </div>
                                              <div class="col-2 d-flex justify-content-center">
                                                <p><?php echo (isset($ls->expiry_month) && !empty($ls->expiry_month)) ? $ls->expiry_month : ''; ?> / <?php echo (isset($ls->expiry_year) && !empty($ls->expiry_year)) ? $ls->expiry_year : ''; ?></p>
                                              </div>
                                              <div class="col-1 d-flex justify-content-center">
                                                <p><?php echo (isset($ls->country) && !empty($ls->country)) ? $ls->country : ''; ?></p>
                                              </div>

                                              <div class="col-4 d-flex justify-content-center">
                                                <?php
                                                   if(isset($ls->is_default) && !empty($ls->is_default)){
                                                ?>
                                                  <a href="javascript:void(0);" class="btn-started" style="padding: 15px 10px 15px !important;">Default</a> 
                                                <?php
                                                  }else{
                                                ?>
                                                   <a href="javascript:void(0);" class="btn-started make_default_card" style="padding: 15px 10px 15px !important;margin: 6px;background: #21bf73;" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo $user_id; ?>" data-srcid="<?php echo ((isset($ls->stripe_card_id) && !empty($ls->stripe_card_id)) ? $ls->stripe_card_id : ''); ?>" title="" <?php echo (isset($ls->is_default) && !empty($ls->is_default)) ? 'disabled' : ''; ?>>Make Default</a>
                                                   <a href="javascript:void(0);" class="btn-started remove_card" style="padding: 15px 10px 15px !important;margin: 6px;background: #ff5e5e;" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo $user_id; ?>" data-srcid="<?php echo ((isset($ls->stripe_card_id) && !empty($ls->stripe_card_id)) ? $ls->stripe_card_id : ''); ?>">Remove</a>  
                                                <?php
                                                  }
                                                ?>
                                              </div>
                                            </div>
                                  <?php
                                          }
                                      }
                                  ?>
                                </form>
                              </div>
                            </div>
                            <div class="tab-pane fade" id="review" role="tabpanel" aria-labelledby="review-tab">
                              <div class="col-12 mb-4">
                              <?php
                                if(isset($subscribed) && !empty($subscribed)) {
                                  $subscription_id = (isset($customer_details) && isset($customer_details->stripe_subscription_id) && !empty($customer_details->stripe_subscription_id)) ? $customer_details->stripe_subscription_id : '';
                                  $subscriptiondata = ($subscription_id) ? \Stripe\Subscription::retrieve($subscription_id) : '';
                                  // echo "<pre>";
                                  // print_r($subscriptiondata);
                                  // echo "</pre>";
                                  
                                  $package_details = ($subscribed->package_id) ? $this->CommonModel->get_package_details($subscribed->package_id) : '';
                                  $display_time_period = '';
                                  if($package_details->time_period == 1){
                                      $display_time_period = 'Month';
                                  }
                                  if($package_details->time_period == 12){
                                      $display_time_period = 'Year';
                                  }
                             ?>
                                  <div class="row box-right">
                                    <div class="card bg-primary" style="padding: 1rem 1rem">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-sm-8">
                                                    <p class="text-white font-size-18">Current Package: <b><?php echo ((isset($subscribed->package_name) && !empty($subscribed->package_name)) ? $subscribed->package_name : ''); ?> - <?php echo ((isset($subscribed->package_price) && !empty($subscribed->package_price)) ? '$'. $subscribed->package_price : ''); ?>/ <?php echo ((isset($display_time_period) && !empty($display_time_period)) ? $display_time_period : ''); ?> </b><i class="mdi mdi-arrow-right"></i></p>
                                                    <p class="text-white mt-2" style="font-size: 16px;">As per your request, the current subscription will be canceled at the end of current period : <?php echo (isset($subscribed->end_date) && !empty($subscribed->end_date)) ? date("m-d-Y", strtotime($subscribed->end_date)) : ''; ?></p>
                                                    <div class="mt-4">
                                                      <?php
                                                      if(isset($subscriptiondata->cancel_at_period_end) && !empty($subscriptiondata->cancel_at_period_end)){

                                                      }else{
                                                        ?>
                                                        <a href="<?php echo base_url();?>customer/upgrade_package" class="btn btn-sm btn-success waves-effect waves-light" style="margin: 6px;">Upgrade Account!</a> 
                                                        <a href="javascript: void(0);" class=" btn btn-sm btn-danger  cancel_package" style="background: #e7990b;border: #e7990b;" data-packid="<?php echo $subscribed->package_id; ?>">Cancel Subscription</a>
                                                        <?php
                                                      }
                                                      ?>
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="mt-4 mt-sm-0">
                                                        <p class="text-white font-size-18">Subscribed On: 
                                                        </p>
                                                        <p class="text-white font-size-18">
                                                          <?php echo (isset($subscribed->start_date) && !empty($subscribed->start_date)) ? date("m-d-Y", strtotime($subscribed->start_date)) : ''; ?>
                                                        </p>
                                                        <p class="text-white font-size-18">
                                                          Subscriptions ends on:
                                                        </p>
                                                        <p class="text-white font-size-18">
                                                          <?php echo (isset($subscribed->end_date) && !empty($subscribed->end_date)) ? date("m-d-Y", strtotime($subscribed->end_date)) : ''; ?>
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- end card-body-->
                                    </div>
                                  </div>
                              <?php
                                }else{
                              ?>
                                  <div class="row box-right">
                                    <div class="card bg-primary" style="padding: 1rem 1rem">
                                        <div class="card-body">
                                            <div class="row align-items-center">
                                                <div class="col-sm-8">
                                                    <p class="text-white font-size-18">Current Package: <b>Subscribed with Pay as You Go</b><i class="mdi mdi-arrow-right"></i></p>
                                                    <div class="mt-4">
                                                        <a href="<?php echo base_url();?>customer/upgrade_package" class="btn btn-success waves-effect waves-light">Upgrade Account!</a> 
                                                    </div>
                                                </div>
                                                <div class="col-sm-4">
                                                    <div class="mt-4 mt-sm-0">
                                                    </div>
                                                </div>
                                            </div>
                                        </div> <!-- end card-body-->
                                    </div>
                                  </div>
                              <?php
                                }
                              ?>
                              </div>
                              <div class="woocomerce__cart-right cart-right1">
                                <table id="example" class="display nowrap" style="width:100%">
                                  <thead>
                                    <tr>
                                      <th scope="col" >Description</th>
                                      <th scope="col" >Transaction Date</th>
                                      <th scope="col" >Amount</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
                                    if(isset($subscribed_payment) && !empty($subscribed_payment)) {
                                      $row=1;
                                      foreach($subscribed_payment as $sub_pay) {
                                  ?>
                                    <tr>
                                      <td>
                                        <a><?php echo ((isset($sub_pay->package_name) && !empty($sub_pay->package_name)) ? $sub_pay->package_name : ''); ?></a>
                                      </td>
                                      <td><?php echo (isset($sub_pay->date_added) && !empty($sub_pay->date_added)) ? date("m-d-Y", strtotime($sub_pay->date_added)) : ''; ?></td>
                                      <td><?php echo ((isset($sub_pay->amount) && !empty($sub_pay->amount)) ? '$'.$sub_pay->amount : ''); ?></td>

                                    </tr>
                                <?php
                                    }
                                  }
                                ?>
                                </tbody>
                              </table>
                            </div>
                            </div>
                            <div class="tab-pane fade" id="additional" role="tabpanel" aria-labelledby="additional-tab">
                              <div>
                                <a class="btn-started add_contact" href="javascript:void(0);">
                                  <span>
                                    <i class="fa-solid fa-plus"></i>
                                  </span>Add Contact</a>
                              </div>
                              <div class="table-responsive mt-3">
                                <table id="example1" class="display nowrap" style="width:100%">
                                  <thead>
                                    <tr>
                                      <th scope="col" >Name</th>
                                      <th scope="col" >Email</th>
                                      <th scope="col" >Phone</th>
                                      <th scope="col" >Default</th>
                                    </tr>
                                  </thead>
                                  <tbody>
                                  <?php
                                    if(isset($contact_details) && !empty($contact_details)) {
                                      $row=1;
                                      foreach($contact_details as $ls) {
                                  ?>
                                      <tr>
                                        <td><?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?> <?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?></td>
                                        <td><?php echo (isset($ls->email) && !empty($ls->email)) ? $ls->email : ''; ?></td>
                                        <td><?php echo (isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''; ?></td>
                                        <td>
                                            <?php
                                                if(isset($ls->is_default) && !empty($ls->is_default)){
                                            ?>
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo (isset($customer_details) && isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''; ?>" title="">Primary Contact</a>
                                            <?php
                                                }else{
                                            ?>
                                                    <a href="javascript:void(0);" class="btn btn-sm btn-info waves-effect waves-light make_default" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo (isset($customer_details) && isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''; ?>" data-firstname="<?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>" data-lastname="<?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?>" data-email="<?php echo (isset($ls->email) && !empty($ls->email)) ? $ls->email : ''; ?>" data-phone="<?php echo (isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''; ?>" title="Make Primary" <?php echo (isset($ls->is_default) && !empty($ls->is_default)) ? 'disabled' : ''; ?>> <i class="fa fa-edit" ></i> Make Primary </a>
                                            <?php
                                                }
                                            ?>


                                              <a href="javascript:void(0);" class="btn btn-sm btn-info edit_contact" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-fname="<?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>" data-lname="<?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?>" data-phone="<?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?>" data-email="<?php echo ((isset($ls->email) && !empty($ls->email)) ? $ls->email : ''); ?>" title=""> <i class="fa fa-edit" ></i> Edit </a>
                                          </td>
                                      </tr>
                                  <?php
                                      }
                                    }
                                  ?>
                                  <tbody>
                                </table>
                              </div>
                            </div>
                          </div>
                        </div>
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
    <?php
        $this->load->view('customernew/includes/foot');
    ?>
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
    <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
    <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
    <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>
    <!-- responsive data table JS file -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript">
      new DataTable('#example', {
        responsive: true,
        rowReorder: {
          selector: 'td:nth-child(2)'
        }
      });

      new DataTable('#example1', {
        responsive: true,
        rowReorder: {
          selector: 'td:nth-child(2)'
        }
      });
    </script>
    <script type="text/javascript">
        $(document).ready( function () {

            var BASE_URL = "<?php echo base_url(); ?>";

            $(document).on('click',".make_default_card", function () {
              var element = $(this);
              var datavalue = $(this).attr('data-id');
              var datauser = $(this).attr('data-user');
              var stripe_card_id = $(this).attr('data-srcid');
              var data_text = "Default Card";
              // alert(datavalue);
              var url = "<?php echo base_url(); ?>" + "customer/make_default_credit_card";
              if(typeof(datavalue) != "undefined" && datavalue !== null){
              swal({
                  title: "Are you sure?",
                  text: "You want to Make the "+ data_text +"!",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: '#DD6B55',
                  confirmButtonText: 'Yes, I am sure!',
                  cancelButtonText: "No, cancel it!",
                  closeOnConfirm: true,
                  closeOnCancel: false
              },
               function(isConfirm) {
                   if (isConfirm) {
                     // window.location.href = url;
                     // location.reload();
                     $.ajax({
                         type: "POST",
                         data: {
                                 'card_id': datavalue,
                                 'stripe_card_id': stripe_card_id,
                                 'user_id': datauser,
                               },
                         url: url,
                         dataType: 'json',
                         success: function (data) {
                           if(data.status == 1){
                             swal({
                               title: 'Success!',
                               timer: 1000,
                               text: 'Made Default Card Successfully!',
                               type: 'success'
                             });
                             setTimeout(function(){
                                      location.reload();
                                    }, 1500); 
                           }else{
                             swal({
                               title: 'Failed!',
                               timer: 2000,
                               text: 'Failed to Make Default Card!',
                               // text: data.message,
                               type: 'error'
                             });
                           }
                         }
                     });
                   } else {
                       // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                       swal({
                           title: 'Cancelled!',
                           timer: 1000,
                           // text: 'This User has got ' + new_status + ' !',
                           text:  "The card is not set as the default card.",
                           type: 'error'
                       });
                     }
                   });
                }else{
                }

            });

            $(document).on('click',".remove_card", function () {
              var element = $(this);
              var datavalue = $(this).attr('data-id');
              var datauser = $(this).attr('data-user');
              var stripe_card_id = $(this).attr('data-srcid');
              var data_text = "Card";
              // alert(datavalue);
              var url = "<?php echo base_url(); ?>" + "customer/delete_credit_card";
              if(typeof(datavalue) != "undefined" && datavalue !== null){
              swal({
                  title: "Are you sure?",
                  text: "You want to "+ data_text +"!",
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: '#DD6B55',
                  confirmButtonText: 'Yes, I am sure!',
                  cancelButtonText: "No, cancel it!",
                  closeOnConfirm: true,
                  closeOnCancel: false
              },
               function(isConfirm) {
                   if (isConfirm) {
                     // window.location.href = url;
                     // location.reload();
                     $.ajax({
                         type: "POST",
                         data: {
                                 'card_id': datavalue,
                                 'stripe_card_id': stripe_card_id,
                                 'user_id': datauser,
                               },
                         url: url,
                         dataType: 'json',
                         success: function (data) {
                           if(data.status == 1){
                             swal({
                               title: 'Success!',
                               timer: 1000,
                               text: 'Successfully Deleted Card!',
                               type: 'success'
                             });
                             setTimeout(function(){
                                      location.reload();
                                    }, 1500); 
                           }else{
                             swal({
                               title: 'Failed!',
                               timer: 2000,
                               text: 'Failed to Delete Card!',
                               // text: data.message,
                               type: 'error'
                             });
                           }
                         }
                     });
                   } else {
                       // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                       swal({
                           title: 'Cancelled!',
                           timer: 1000,
                           // text: 'This User has got ' + new_status + ' !',
                           text:  "The "+ data_text +" has not been Deleted",
                           type: 'error'
                       });
                     }
                   });
                }else{
                }

            });

            $(document).on('click',".make_default", function () {
                var element = $(this);
                var datavalue = $(this).attr('data-id');
                var datauser = $(this).attr('data-user');
                var dataemail = $(this).attr('data-email');
                var dataphone = $(this).attr('data-phone');
                var first_name = $(this).attr('data-firstname');
                var last_name = $(this).attr('data-lastname');
                var data_text = "Default Contact";
                // alert(datavalue);
                var url = "<?php echo base_url(); ?>customer/make_default";
                if(typeof(datavalue) != "undefined" && datavalue !== null){
                    swal({
                        title: "Are you sure?",
                        text: "You want to Make the "+ data_text +"!",
                        type: "warning",
                        showCancelButton: true,
                        confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, I am sure!',
                        cancelButtonText: "No, cancel it!",
                        closeOnConfirm: true,
                        closeOnCancel: false
                    },
                    function(isConfirm) {
                        if (isConfirm) {
                            $.ajax({
                                type: "POST",
                                data: {
                                    'data_id': datavalue,
                                    'data_type': 'customer',
                                    'data_user': datauser,
                                    'email': dataemail,
                                    'phone': dataphone,
                                    'first_name': first_name,
                                    'last_name': last_name
                                },
                                url: url,
                                dataType: 'json',
                                success: function (data) {
                                    if(data.status == 1){
                                        swal({
                                            title: 'Success!',
                                            timer: 1000,
                                            text: 'Made Default Contact Successfully!',
                                            type: 'success'
                                        });
                                        setTimeout(function(){
                                            location.reload();
                                        }, 1500);
                                    }else{
                                        swal({
                                            title: 'Failed!',
                                            timer: 2000,
                                            text: 'Failed to Make Default Contact!',
                                            // text: data.message,
                                            type: 'error'
                                        });
                                    }
                                }
                            });
                        } else {
                            // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                            swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text:  "Cancelled",
                                type: 'error'
                            });
                        }
                   });
                }

            });

            $(document).on('click',".add_contact", function () {
                $('#contact_modal').modal('show');
            });

            $(document).on('click',".edit_contact", function () {
                var data_id = $(this).attr("data-id");
                var data_fname = $(this).attr("data-fname");
                var data_lname = $(this).attr("data-lname");
                var data_phone = $(this).attr("data-phone");
                var data_email = $(this).attr("data-email");

                $("input[name=contact_id]").val(data_id);
                $("input[name=additional_first_name]").val(data_fname);
                $("input[name=additional_last_name]").val(data_lname);
                $("#additional_phone").intlTelInput("setNumber", data_phone);
                // $("input[name=additional_contact_phone]").val(data_phone);
                $("input[name=additional_country_phone]").val(data_phone);
                $("input[name=additional_email]").val(data_email);

                swal({
                    title: "Are you sure?",
                    text: "You want to edit this contact!",
                    type: "warning",
                    showCancelButton: true,
                    confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    closeOnConfirm: true,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $('#contact_modal').modal('show');
                    } else {
                        // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                        swal({
                            title: 'Cancelled!',
                            timer: 1000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:  "This contact has got no changes",
                          type: 'error'
                        });
                    }
                });


            });

            $("#additional_phone").mask("999-999-9999");
            $("#additional_phone").intlTelInput({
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
            var entered_phone_number = "<?php echo ((isset($contact_details->phone_no) && !empty($contact_details->phone_no)) ? $contact_details->phone_no : '+1'); ?>";
            if(entered_phone_number){
                $("#additional_phone").intlTelInput("setNumber", entered_phone_number);
            }
            // alert(entered_phone_number);
            var value_count = 1;
            $("#additional_phone").on("change" ,function() {
                if(value_count > 1){
                    $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                }
                value_count ++;
            });
            $("#additional_phone").on("countrychange" ,function() {
                if(value_count > 1){
                    $("input[name=additional_contact_phone]").val('');
                    $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                }
                value_count ++;
            });

            $('.additional_validate_fields').on('submit', function(e) {
                $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                $("input[name=additional_country_phone]").val($("#additional_phone").intlTelInput("getNumber"));
                // $(this).submit();
            });

            $('.additional_validate_fields').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    additional_first_name: {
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
                                message: 'Enter first name  like John  / Doe'
                            }
                        }
                    },
                    additional_last_name: {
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
                                message: 'Enter last name  like John  / Doe'
                            }
                        }
                    },
                    additional_email: {
                        validators: {
                            notEmpty: {
                                message: 'This is a required field'
                            },
                            emailAddress: {
                                message: 'The input is not a valid email address'
                            }
                        }
                    },
                    additional_contact_phone  : {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            },
                            callback: {
                                message: 'The password is not valid',
                                callback: function(value, validator, $field) {
                                    //  reset();
                                    if ($.trim(value)) {
                                        if ($("#additional_phone").intlTelInput("isValidNumber")) {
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

                }
            });

            $(document).on('click',".cancel_package", function () {
              // alert(1);
                var data_pid = $(this).attr('data-packid');
                var url="<?php echo base_url(); ?>welcome/check_current_password";
                var curl="<?php echo base_url(); ?>customer/cancel_package/"+data_pid;
                swal({
                    title: "Are you sure?",
                    text: "You want to cancel subscription!",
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

            $( document ).on( "focusout ", "#oldpassword", function(e){
                // alert(1);
                var url = BASE_URL + "welcome/check_current_password";
                var password = $(this).val();

                if(typeof(password) != "undefined" && password != ''){
                    // alert(url);
                    $.ajax({
                        type: "POST",
                        data: {
                            'password': password
                        },
                        url: url,
                        dataType: 'json',
                        success: function (data) {
                            // alert(data.status);
                            if(data.status == 1){
                                // alert('Valid Password');
                                $('#result').html("<font color='green'>Valid Password</font>");
                                // $('#add_result').html("<span id='result'></span>");
                                $('#authe').removeClass( "disabled" );
                            }else{
                                // $(this).val('0');
                                // alert('Invalid Current Password');
                                $('#result').html("<font color='red'>Invalid Password. You have entered '<b>" + password + "'</></font>");
                                // $('#add_result').html("<span id='result'></span>");
                                $('#authe').addClass( "disabled" );
                                $("input[name=oldpassword]").val('');
                                $('.reset_password').bootstrapValidator('revalidateField', 'oldpassword');
                            }
                        }
                    });
                }else{

                }
            });

            $('.reset_password').bootstrapValidator({
                message: 'This value is not valid',
                feedbackIcons: {
                    valid: 'glyphicon glyphicon-ok',
                    invalid: 'glyphicon glyphicon-remove',
                    validating: 'glyphicon glyphicon-refresh'
                },
                fields: {
                    oldpassword: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            },
                            stringLength: {
                                min: 6,
                                //max: 15,
                                message: 'The password must be more than 5 characters long'
                            },
                        }
                    },
                    password: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            },
                            stringLength: {
                                min: 6,
                                //max: 15,
                                message: 'The password must be more than 5 characters long'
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
             var entered_phone_number = "<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>";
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

             $('.validate_fields').on('submit', function(e) {
                 // e.preventDefault();
                 $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
                 // $(this).submit();
             });


             $('#country').select2({
                 placeholder: "Search Country",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No country were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_country',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,

                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
             });
             $('#state').select2({
                 placeholder: "Search State",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No State were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_state',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,
                             parent_id : $('#country').val(),
                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location_code + ' - ' + value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
             });

             $('#city').select2({
                 placeholder: "Search City",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No City were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_city',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,
                             parent_id : $('#state').val(),
                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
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
                     email_id: {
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
                     password: {
                         validators: {
                             notEmpty: {
                                 message: 'This field is required'
                             },
                             stringLength: {
                                 min: 6,
                                 // max: 15,
                                 message: 'The password must be more than 5 characters long'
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
    <div class="modal fade" id="contact_modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addAddressModalLabel">Add Contact</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form class="additional_validate_fields" method="post" action="<?php echo base_url(); ?>customer/manage_additional_contact" enctype="multipart/form-data" autocomplete="off">
                    <div class="modal-body">
                        <div>
                            <div class="row mb-3">
                                <div class="col-md-6 form-group">
                                    <label class="form-label">First Name</label>
                                    <input type="text" placeholder="John" name="additional_first_name" class="form-control">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label class="form-label">Last Name</label>
                                    <input type="text" placeholder="Deo" name="additional_last_name" class="form-control">
                                </div>
                            </div>
                            <div class="row gy-3">
                                <div class="col-md-6 form-group">
                                    <label for="cc-name" class="form-label">Phone No</label>
                                    <input type="text" class="form-control" id="additional_phone" name="additional_contact_phone" placeholder="Enter Contact Phone">
                                    <input type="hidden"  class="form-control" name="additional_country_phone"/>
                                    <input type="hidden" class="form-control" name="users_id" value="<?php echo ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''); ?>">
                                    <input type="hidden" class="form-control" name="contact_id" value="">
                                </div>

                                <div class="col-md-6 form-group">
                                    <label for="cc-number" class="form-label">Email</label>
                                    <input type="text" placeholder="John@gmail.com" name="additional_email" class="form-control">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-12">
                      <div class="col-md-12">
                        <div class="woocomerce__checkout-frfieldwrapper2">
                          <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="background-color: #f1b44c;border: #f1b44c">Close</button>

                          <button type="submit" class="btn btn-success">Save</button>
                        </div>
                      </div>
                    </div>
                </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
  </body>
</html>
           