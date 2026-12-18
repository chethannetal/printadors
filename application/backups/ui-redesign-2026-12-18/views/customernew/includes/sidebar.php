<?php $customer_details = $this->CustomerModel->get_customer_details(); ?>
<div class="woocomerce__account-left">
  <div class="woocomerce__account-titlewrapper">
    <span class="woocomerce__account-title">Welcome <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>!</span>
  </div>
  <?php 
    // $customer_subbscription = $this->CustomerModel->get_customer_subscription_package();
    // echo '<pre';
    // print_r($customer_subbscription);
    // echo "</pre>";
    // $details = $this->CustomerModel->check_shopify_order_limit($customer_details->user_id);
    // echo '<pre>';
    // print_r($details);
    // echo '</pre>';
    if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
  ?>
      <div style="margin-bottom: 30px;">
        <a class="btn-started" href="<?php echo base_url(); ?>customer/manage_order">
          <span>
            <i class="fa-solid fa-plus"></i>
          </span> New Order </a>
      </div>
  <?php 
    }else{
  ?>
      <div style="margin-bottom: 30px;">
        <a class="btn-started" href="<?php echo base_url(); ?>customer/manage_order">
          <span>
            <i class="fa-solid fa-plus"></i>
          </span> New Quotation </a>
      </div>
  <?php 
    }
  ?>

  <?php 
   //  $check_connection = $this->CustomerModel->get_connection_by_user($customer_details->user_id); 
    // if(!$check_connection) {
  ?>

  <!-- <div style="margin-bottom: 30px;">
    <a class="btn-started" href="<?php //echo site_url('shopify/connect'); ?>">
      <span>
        <i class="fa-solid fa-link"></i>
      </span> Connect Shopify </a>
  </div> -->
  <?php 
    // }else{
  ?>
     <!--  <div style="margin-bottom: 30px;">
        <a class="btn btn-success" href="javascript:void(0);" style="padding: 10px 10px 10px 5px;cursor: default;">
          <span>
            <i class="fa-solid fa-circle-check"></i>
          </span> Shopify Connected </a>
      </div> -->
  <?php
    // }
  ?>
  <ul class="woocomerce__account-menus" id="myTab" role="tablist">
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/dashboard" class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'dashboard')) ? 'active' :'' ?>"  role="tab" aria-controls="user_profile" aria-selected="true">Dashboard</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/pending_orders" class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'pending_orders')) ? 'active' :'' ?>"   role="tab" aria-controls="pending_orders" aria-selected="false">Pending Orders</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/pending_for_approval" class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'pending_for_approval')) ? 'active' :'' ?>"  role="tab" aria-controls="pending_for_approval" aria-selected="false">Pending For Approval</a>
    </li>
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/completed_orders"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'completed_orders')) ? 'active' :'' ?>"  role="tab" aria-controls="completed_orders" aria-selected="false">Completed Orders</a>
    </li>
    <?php 
      if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
    ?>
        <li class="nav-item" role="presentation">
          <a href="<?php echo base_url(); ?>customer/cancelled_orders"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'cancelled_orders')) ? 'active' :'' ?>"  role="tab" aria-controls="cancelled_orders" aria-selected="false">Cancelled Orders</a>
        </li>
    <?php 
      }else{
        $cancel_order_count = $this->CustomerModel->get_cancelled_orders();
        if($cancel_order_count){
    ?>
          <li class="nav-item" role="presentation">
            <a href="<?php echo base_url(); ?>customer/cancelled_orders"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'cancelled_orders')) ? 'active' :'' ?>"  role="tab" aria-controls="cancelled_orders" aria-selected="false">Cancelled Orders</a>
          </li>
    <?php
        }
      }
    ?>
    <?php 
      if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
    ?>
        <li class="nav-item" role="presentation">
          <a href="<?php echo base_url(); ?>customer/unpaid_orders"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'unpaid_orders')) ? 'active' :'' ?>"  role="tab" aria-controls="unpaid_orders" aria-selected="false">Draft / Unpaid Orders</a>
        </li>
    <?php 
      }
    ?>
    <?php 
      if(isset($customer_details->is_pay_as_you_go_selected) &&  !empty($customer_details->is_pay_as_you_go_selected)){
        $get_updated_quotes = $this->CustomerModel->get_updated_quotes();
    ?>
        <li class="nav-item" role="presentation">
          <a href="<?php echo base_url(); ?>customer/quotation"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'quotation')) ? 'active' :'' ?>"  role="tab" aria-controls="quotation" aria-selected="false">Quotation

          <span class="float-end"><?php echo (isset($get_updated_quotes) && !empty($get_updated_quotes) && (count($get_updated_quotes) > 0)) ? '<i class="fa fa-bell bell" style="font-size: 25px !important;margin-top: 0px !important;color: #f46a6a !important;margin-right: 10px;"></i>' : ''; ?></span> <span class="badge rounded-pill bg-danger float-end"><?php echo (isset($get_updated_quotes) && !empty($get_updated_quotes)) ? count($get_updated_quotes) : ''; ?></span>
        </a>
        </li>

        <li class="nav-item" role="presentation">
          <a href="<?php echo base_url(); ?>customer/payment_confirmation_order"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'payment_confirmation_order')) ? 'active' :'' ?>"  role="tab" aria-controls="quotation" aria-selected="false">Payment Confirmation Orders</a>
        </li>
    <?php 
      }
    ?>
    <!-- <li class="nav-item" role="presentation">
      <a href="message.html"  class="nav-link"  role="tab" aria-controls="user_message" aria-selected="false">Messages</a>
    </li> -->
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/invoices"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'invoices')) ? 'active' :'' ?>" id="contact-tab"  role="tab" aria-controls="invoice" aria-selected="false">Invoices</a>
    </li>
    <?php
      $user_id = $this->aauth->get_user_id();
      $unread_message = $this->CommonModel->get_user_order_notes('order',$user_id);
    ?>
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/messages"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'message')) ? 'active' :'' ?>" id="contact-tab"  role="tab" aria-controls="messages" aria-selected="false">Notes<span class="float-end"><?php echo (isset($unread_message) && !empty($unread_message)) ? '<i class="fa-sharp fa-solid fa-bell fa-fw fa-2x fa-beat-fade" style="font-size: 30px !important;margin-top: 0px !important;margin-right: 15px !important;color: #f46a6a !important;"></i>' : ''; ?></span></a>
    </li>
    <?php
      $requested_final_file = $this->CustomerModel->get_requested_additional_pending_final_file_list();
    ?>
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/requested_additional_file"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'requested_final_file')) ? 'active' :'' ?>" id="contact-tab"  role="tab" aria-controls="messages" aria-selected="false">Requested Final File<span class="float-end"><?php echo (isset($requested_final_file) && !empty($requested_final_file)) ? '<i class="fa-sharp fa-solid fa-bell fa-fw fa-2x fa-beat-fade" style="font-size: 15px !important;margin-top: 0px !important;margin-right: 15px !important;color: #f46a6a !important;"></i>' : ''; ?></span></a>
    </li>
    <!-- <li class="nav-item" role="presentation">
      <a href="<?php //echo base_url(); ?>customer/reviews_list"  class="nav-link <?php //echo (isset($page) && !empty($page) && ($page == 'reviews')) ? 'active' :'' ?>" role="tab" aria-controls="reviews" aria-selected="false">Reviews</a>
    </li> -->
    <li class="nav-item" role="presentation">
      <a href="<?php echo base_url(); ?>customer/profile_settings"  class="nav-link <?php echo (isset($page) && !empty($page) && ($page == 'profile_settings')) ? 'active' :'' ?>" role="tab" aria-controls="user_settings" aria-selected="false">Settings</a>
    </li>
    <li  href="" class="nav-item" role="presentation">
      <a href="javascript:void(0);" class="nav-link logout" role="tab" aria-selected="false">Sign out</a>
    </li>
  </ul>
</div>
