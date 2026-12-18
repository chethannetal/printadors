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
	  <link rel="stylesheet" href="style.css">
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
	    .avatar span{
	         width: 100%;
		    border-radius: 50%;
		    text-align: center !important;
	    }
	    .avatar{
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
	   	@media print {
	  		body {
	    		visibility: hidden;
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

  

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
        <!-- Header area start -->
        <?php
            $this->load->view('customernew/includes/header');
        ?>
        <!-- Header area end -->
        <!-- account wrapper  -->
        <div class="woocomerce__account" >
           
              <div class="container">
                 <div class="col-md-12">
                  <div class="container-fluid">
					  <div id="ui-view" data-select2-id="ui-view" class="pt-100 pb-100">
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
					    <div id="section-to-print">
					      <div class="card ">
					        <div class="card-header">Invoice <strong>#<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?></strong>
					          <div class="float-end">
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
                          			<a class="btn btn-sm btn-secondary  mr-1 d-print-none" href="#" onclick="javascript:window.print();" data-abc="true">
					            	<i class="fa fa-print"></i> Print </a>
					          </div>
					         
					        </div>
					        <div class="card-body">
					          <div class="row mb-4">
					            <div class="col-sm-4">
					              <h6 class="mb-3">From:</h6>
					              <div>
					                <strong>Printadors LLC.,</strong>
					              </div>
					              <div>10701 Corporate Drive, Suite 378 Stafford, </div>
					              <div>Texas 77477</div>
					              <div>Email: info@printadors.com</div>
					              <!-- <div>Phone: +48 123 456 789</div> -->
					            </div>
					            <div class="col-sm-4">
					              <h6 class="mb-3">To:</h6>
					              <?php  $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : ''; ?>
					              <div>
					                <strong><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></strong>
					              </div>
					              <div><?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?> <?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? ', '.$get_customer_address->address2 : ''); ?></div>
					              <div><?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $this->CommonModel->get_location_name($get_customer_address->city) :''); ?> <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->state) :''); ?><?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $this->CommonModel->get_location_name($get_customer_address->country) :''); ?> <?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? ' - '.$get_customer_address->zipcode : '');?></div>
					              <div>Email: <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?></div>
					              <div>Phone: <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></div>
					            </div>
					            <div class="col-sm-4">
					              <h6 class="mb-3">Details:</h6>
					              <div>Invoice <strong>#<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?></strong>
					              </div>
					              <div>Invoice Date <strong>#<?php echo (isset($invoice_details->date_added) && !empty($invoice_details->date_added)) ? date("m-d-Y", strtotime($invoice_details->date_added)) : ''; ?></strong>
					              </div>
					            </div>
					          </div>
					          <div class="table-responsive-sm">
					            <table class="table table-striped">
					              <thead>
					                <tr>
					                  <th class="center">#</th>
					                  <th>Order Details</th>
					                  <th>Price</th>
					                  <th class="center">Rush Order Charge</th>
					                  <th class="right">Total</th>
					                </tr>
					              </thead>
					              <tbody>
						              <?php
	                                    $order_details = (isset($invoice_details->id) && !empty($invoice_details->id)) ? $this->CommonModel->get_order_details_by_invoice($invoice_details->id) : '';
	                                   if($order_details){
	                                   	$row = 1;
	                                     foreach($order_details as $od){
	                                  ?>
						                <tr>
						                  <td class="center"><?php echo $row++; ?></td>
						                  <?php
	                                        $sub_category_details = $this->CommonModel->get_sub_category_details($od->sub_category);
	                                      ?>
						                  <td class="left">#<?php echo (isset($od->id) && !empty($od->id)) ? 'ORD'.$od->id : ''; ?>, <?php echo (isset($od->order_name) && !empty($od->order_name)) ? $od->order_name : ''; ?></td>
                                          <?php 
                                            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
                                          ?>
                                            <td class="center">Unlimited</td>
                                          <?php 
                                            }else{
                                          ?>
                                            <td class="center">$<?php echo (isset($od->price) && !empty($od->price)) ? $od->price : '0.00'; ?></td>
                                          <?php
                                            }
                                          ?>
						                  
						                  <td class="center">$<?php echo (isset($od->priority_charge) && !empty($od->priority_charge)) ? $od->priority_charge : '0.00'; ?></td>
						                  <td class="right">$<?php echo (isset($od->total) && !empty($od->total)) ? $od->total : '0.00'; ?></td>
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
					          <div class="row">
					          	<div class="col-lg-4 col-sm-5">
					            </div>
					            <div class="col-lg-4 col-sm-5">
					            </div>
					            <div class="col-lg-4 col-sm-5 ml-auto">
					              <table class="table table-clear">
					                <tbody>
                                    <?php 
                                        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
                                        }else{
                                    ?>
					                  <tr>
					                    <td class="left">
					                      <strong>Subtotal</strong>
					                    </td>
					                    <td class="right">$<?php echo (isset($invoice_details->sub_total) && !empty($invoice_details->sub_total)) ? $invoice_details->sub_total : '0.00'; ?></td>
					                  </tr>
                                    <?php 
                                        }
                                    ?>
					                  <tr>
					                    <td class="left">
					                      <strong>RUSH ORDER AMOUNT</strong>
					                    </td>
					                    <td class="right">$<?php echo (isset($invoice_details->priority_total) && !empty($invoice_details->priority_total)) ? $invoice_details->priority_total : '0.00'; ?></td>
					                  </tr>
                                    <?php 
                                        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
                                        }else{
                                    ?>
					                  <tr>
					                    <td class="left">
					                      <strong>Total</strong>
					                    </td>
					                    <td class="right">
					                      <strong>$<?php echo (isset($invoice_details->grand_total) && !empty($invoice_details->grand_total)) ? $invoice_details->grand_total : '0.00'; ?></strong>
					                    </td>
					                  </tr>
                                    <?php 
                                        }
                                    ?>
					                </tbody>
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