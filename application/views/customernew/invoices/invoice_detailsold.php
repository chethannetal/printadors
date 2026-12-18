<!DOCTYPE html>
<html lang="en">


<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Axtra HTML5 Template">

  <title>Printadors :: Invoice Details -  Customer</title>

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
  <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/style.css">
  <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/customernew/css/custom_table.css">
  <script type="text/javascript">

      setTimeout(function() { $('.alert').alert('close'); }, 5000);
  </script>
  <style type="text/css">
    .avatar span {
      width: 100%;
      border-radius: 50%;
      text-align: center !important;
    }

    .avatar {
      font-size: 1rem;
      display: inline-flex;
      width: 48px;
      height: 48px;
      color: #fff;
      border-radius: 50%;
      background-color: #adb5bd;
      align-items: center;
      justify-content: center;
    }

    .simplebar-content-wrapper {
      direction: inherit;
      -webkit-box-sizing: border-box !important;
      box-sizing: border-box !important;
      position: relative;
      display: block;
      height: 100%;
      width: auto;
      visibility: visible;
      overflow: auto;
      max-width: 100%;
      max-height: 100%;
      scrollbar-width: none;
      padding: 0 !important;
    }

    .avatar-xs {
      height: 2.2rem;
      width: 2.2rem;
    }

  @media print {
    body {
      visibility: hidden;
    }

    .hide_print{
      visibility: hidden !important;
    }
    #section-to-print {
      visibility: visible;
      position: absolute;
      left: 0;
      top: 0;
    }
  }


  </style>
</head>

<body>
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
            <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
              <div class="container">
                 <div class="col-md-12">
                    <div class="invoice" id="section-to-print">
                       <!-- begin invoice-company -->
                       <?php
                           $payment_intent_id = $this->input->get('payment_intent');
                           if(isset($payment_intent_id) && !empty($payment_intent_id)){

                               // $stripe_secret_key = $store_payment_info->stripe_secret_key;
                               \Stripe\Stripe::setApiKey("$stripe_secret_key");
                               try{
                                   $intent = (isset($payment_intent_id) && !empty($payment_intent_id)) ? \Stripe\PaymentIntent::retrieve($payment_intent_id) : '';
                                   $charges = $intent->charges->data;
                                   // $status = $intent->status;
                                   // echo "<pre>";
                                   //  print_r($intent);
                                   //  echo "</pre>";
                                   //  die();
                                   $status = '';
                                   $failure_message = '';
                                   foreach($charges as $value){
                                       $order_id = $value->description;
                                       $status = $value->status;
                                       $failure_message = $value->failure_message;;
                                   }
                               }catch (Exception $e){
                               }

                           }
                       ?>
                       <?php
                           if(isset($status) && !empty($status) && ($status == 'succeeded')){
                       ?>
                               <div class="alert alert-success alert-dismissible fade show" role="alert">
                                   <i class="uil uil-check me-2"></i>
                                   Payment successful!
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                       <?php
                           }
                       ?>
                       <?php
                           if(isset($status) && !empty($status) && ($status == 'failed')){
                       ?>

                               <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                   <i class="uil uil-exclamation-octagon me-2"></i>
                                   <?php echo (isset($status) && !empty($status)) ? 'Failed!. '.$failure_message : 'Something went wrong. Your payment was not successful, please try again.'; ?>
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                       <?php
                           }
                       ?>
                       <?php
                           if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending') )){
                       ?>
                               <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                   <i class="uil uil-check me-2"></i>
                                   Your payment is under processing. Once it is completed we will update you.
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                       <?php
                           }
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
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                                   <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                               </div>
                       <?php
                           }
                       ?>
                       <div class="invoice-company text-inverse f-w-600">
                          <span class="pull-right hidden-print">
                          <?php
                            if(isset($payment_intent_id) && !empty($payment_intent_id)){
                          ?>
                              <a href="<?php echo base_url(); ?>customer/dashboard" class="btn btn-sm btn-white m-b-10 p-l-5 hide_print"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Dashboard</a>
                          <?php
                            }else{
                          ?>
                              <a href="<?php echo base_url(); ?>customer/invoices" class="btn btn-sm btn-white m-b-10 p-l-5 hide_print"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to invoice</a>
                          <?php
                            }
                          ?>
                          <a href="javascript:;" onclick="window.print()" class="btn btn-sm btn-white m-b-10 p-l-5 hide_print"><i class="fa fa-print t-plus-1 fa-fw fa-lg"></i> Print</a>
                          </span>
                          Invoice Details : #<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?>
                       </div>
                       <!-- end invoice-company -->
                       <!-- begin invoice-header -->
                       <div class="row">
                          <div class="invoice-header">
                            <div class="invoice-from">
                               <small>from</small>
                               <address class="m-t-5 m-b-5">
                                  <strong class="text-inverse">Printadors, Inc.</strong><br>
                                  Street Address<br>
                                  City, Zip Code<br>
                                  Phone: (123) 456-7890<br>
                                  Fax: (123) 456-7890
                               </address>
                            </div>
                            <div class="invoice-to">
                               <small>to</small>
                               <address class="m-t-5 m-b-5">
                                 <?php  $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : ''; ?>
                                  <strong class="text-inverse"><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></strong><br>
                                  <?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?> <?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? ', '.$get_customer_address->address2 : ''); ?><br>
                                  <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $this->CommonModel->get_location_name($get_customer_address->city) :''); ?> <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->state) :''); ?><br>
                                  <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $this->CommonModel->get_location_name($get_customer_address->country) :''); ?> <?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? ' - '.$get_customer_address->zipcode : '');?><br>
                                  Email Id: <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?><br>
                                  Phone: <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>
                               </address>
                            </div>
                            <div class="invoice-date">
                               <small>Invoice Date</small>
                               <div class="date text-inverse m-t-5"><?php echo (isset($invoice_details->date_added) && !empty($invoice_details->date_added)) ? date("m-d-Y", strtotime($invoice_details->date_added)) : ''; ?></div>
                               <div class="invoice-detail">
                                  #<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?><br>
                               </div>
                            </div>
                          </div>
                       </div>
                       <!-- end invoice-header -->
                       <!-- begin invoice-content -->
                       <div class="invoice-content">
                          <!-- begin table-responsive -->
                          <div class="table-responsive">
                             <table class="table table-invoice">
                                <thead>
                                   <tr>
                                      <th>Order Details</th>
                                      <th class="text-center" width="10%">Price</th>
                                      <th class="text-center" width="10%">Rush Order Charge</th>
                                      <th class="text-right" width="20%">Total</th>
                                   </tr>
                                </thead>
                                <tbody>
                                <?php
                                  $order_details = (isset($invoice_details->id) && !empty($invoice_details->id)) ? $this->CommonModel->get_order_details_by_invoice($invoice_details->id) : '';
                                  if($order_details){
                                    foreach($order_details as $od){
                                ?>
                                       <tr>
                                          <td>
                                              <?php
                                                $sub_category_details = $this->CommonModel->get_sub_category_details($od->sub_category);
                                              ?>
                                             <span class="text-inverse">#<?php echo (isset($od->id) && !empty($od->id)) ? 'ORD'.$od->id : ''; ?>, <?php echo (isset($od->order_name) && !empty($od->order_name)) ? $od->order_name : ''; ?></span><br>
                                             <small><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></small>
                                          </td>
                                          <td class="text-center">$<?php echo (isset($od->price) && !empty($od->price)) ? $od->price : '0.00'; ?></td>
                                          <td class="text-center">$<?php echo (isset($od->priority_charge) && !empty($od->priority_charge)) ? $od->priority_charge : '0.00'; ?></td>
                                          <td class="text-right">$<?php echo (isset($od->total) && !empty($od->total)) ? $od->total : '0.00'; ?></td>
                                       </tr>
                                      <?php
                                        $printable_file =  ($od->id) ? $this->CommonModel->get_printable_file($od->id) : '';
                                        if(!empty($printable_file)){
                                          foreach ($printable_file as $key => $print_file) {
                                      ?>
                                          <tr>
                                            <td class="thumbnail" colspan="4">
                                              <?php
                                                  // if((!empty($print_file->path)) || (isset($print_file->attachment_link) && !empty($print_file->attachment_link))){
                                                  //     if(!empty($print_file->path)){
                                                  $file_name = $print_file->path;
                                                  $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                  // echo $extension;
                                                  $get_dropbox_data = $this->CommonModel->create_shared_link($print_file->path);
                                                  if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                      if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                              ?>
                                                          <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" style="width:100px">
                                              <?php
                                                      }else{
                                              ?>
                                                          <img src="<?php echo base_url(); ?>assets/file.png" alt="" style="width:100px">
                                              <?php
                                                      }
                                                  }else{
                                                      if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                              ?>
                                                          <img src="<?php echo base_url().$print_file->path; ?>" alt="" style="width:100px">
                                              <?php
                                                      }else{
                                              ?>
                                                          <img src="<?php echo base_url(); ?>assets/file.png" alt="" style="width:100px">
                                              <?php
                                                      }
                                                  }
                                                  //     }
                                                  // }
                                              ?>
                                            </td>
                                          </tr>
                                        <?php
                                          }
                                        ?>
                                      <?php
                                        }
                                      ?>
                               <?php
                                    }
                                  }
                               ?>
                                </tbody>
                             </table>
                          </div>
                          <!-- end table-responsive -->
                          <!-- begin invoice-price -->
                          <div class="invoice-price">
                             <div class="invoice-price-left">
                                <div class="invoice-price-row">
                                   <div class="sub-price">
                                      <small>SUBTOTAL</small>
                                      <span class="text-inverse">$<?php echo (isset($invoice_details->sub_total) && !empty($invoice_details->sub_total)) ? $invoice_details->sub_total : '0.00'; ?></span>
                                   </div>
                                   <div class="sub-price">
                                      <i class="fa fa-plus text-muted"></i>
                                   </div>
                                   <div class="sub-price">
                                      <small>RUSH ORDER AMOUNT</small>
                                      <span class="text-inverse">$<?php echo (isset($invoice_details->priority_total) && !empty($invoice_details->priority_total)) ? $invoice_details->priority_total : '0.00'; ?></span>
                                   </div>
                                </div>
                             </div>
                             <div class="invoice-price-right">
                                <small>TOTAL</small> <span class="f-w-600">$<?php echo (isset($invoice_details->grand_total) && !empty($invoice_details->grand_total)) ? $invoice_details->grand_total : '0.00'; ?></span>
                             </div>
                          </div>
                          <!-- end invoice-price -->
                       </div>
                       <!-- end invoice-content -->
                       <!-- begin invoice-footer -->
                       <div class="invoice-footer">
                          <p class="text-center m-b-5 f-w-600">
                             THANK YOU FOR YOUR BUSINESS
                          </p>
                          <p class="text-center">
                             <span class="m-r-10"><i class="fa fa-fw fa-lg fa-globe"></i> printadors.com</span>
                             <span class="m-r-10"><i class="fa fa-fw fa-lg fa-phone-volume"></i> T:016-18192302</span>
                             <span class="m-r-10"><i class="fa fa-fw fa-lg fa-envelope"></i> printadors@gmail.com</span>
                          </p>
                       </div>
                       <!-- end invoice-footer -->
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



  <?php
      $this->load->view('customernew/includes/foot');
  ?>



</body>
</html>
