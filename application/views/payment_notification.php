<!DOCTYPE html>
<html lang="en">
   <head>
      <?php 
	      $data['title'] = 'Printadors :: Payment Notification';
	      $this->load->view('frontend/includes/head',$data); 
	    ?>
   </head>
   <body>
      <?php 
        $this->load->view('frontend/includes/header'); 
      ?>
      <div id="smooth-wrapper">
         <div id="smooth-content">
            <main>
            	<?php
                   $payment_intent_id = $this->input->get('payment_intent');
                   if(isset($payment_intent_id) && !empty($payment_intent_id)){

                       // $stripe_secret_key = $store_payment_info->stripe_secret_key;
                   		\Stripe\Stripe::setApiVersion('2020-03-02');
                       \Stripe\Stripe::setApiKey("$stripe_secret_key");
                       try{
                           $intent = (isset($payment_intent_id) && !empty($payment_intent_id)) ? \Stripe\PaymentIntent::retrieve($payment_intent_id) : '';
                           $charges = $intent->charges->data;
                           $status = $intent->status;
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
                       <section class="service__area-4" style="padding-top: 50px;">
		                  <div class="container g-0 line_4 pt-150 ">
		                     <div class="row">
		                     </div>
		                     <div class="service__inner-4">
		                        <div class=" d-flex justify-content-center align-items-center">
		                           <div class="col-md-8">
		                              <div class="border border-3 border-success"></div>
		                              <div class="card  bg-white shadow p-5">
		                                 <div class="mb-4 text-center">
		                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-success" width="75" height="75"
		                                       fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
		                                       <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
		                                       <path
		                                          d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
		                                    </svg>
		                                 </div>
		                                 <div class="text-center">
		                                    <h1>Payment Successfull!</h1>
		                                    <p class="mt-4">Thank you for placing your order. </p>
		                                 </div>
		                                 <div class="text-center mt-4">
		                                    <?php
						                        if (!$this->aauth->is_loggedin()) {
						                    ?>
						                    		<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>login" style="width: 95px">Login</a>
                            						<a class="btn btn-sm btn-success" href="<?php echo base_url(); ?>">Home page</a>
                            						
                            				<?php
						                        }else{
						                            $customer = $this->aauth->is_customer();
						                            if($customer){
                    						?>
                    									<a class="btn btn-sm btn-success" href="<?php echo base_url(); ?>customer/pending_orders">Go to Orders</a>
                    									<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>customer/invoices">Go to Invoices</a> 
                    									<script type="text/javascript">
	                            							setTimeout(function () {
															   window.location.href= '<?php echo base_url(); ?>customer/pending_orders'; // the redirect goes here

															},5000);
	                            						</script>
                    						<?php

						                            }else{
						                                $this->logout();
						                                redirect('login');
						                            }
						                        }
						                    ?>
		                                 </div>
		                              </div>
		                           </div>
		                        </div>
		                     </div>
		                  </div>
		               </section>
               <?php
                   }
               ?>
               <?php
                   if(isset($status) && !empty($status) && ($status == 'failed')){
               ?>

	                    <section class="service__area-4" style="padding-top: 50px;">
		                  <div class="container g-0 line_4 pt-150 ">
		                     <div class="row">
		                     </div>
		                     <div class="service__inner-4">
		                        <div class=" d-flex justify-content-center align-items-center">
		                           <div class="col-md-8">
		                              <div class="border border-3 border-danger"></div>
		                              <div class="card  bg-white shadow p-5">
		                                 <div class="mb-4 text-center">
		                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-success" width="75" height="75"
		                                       fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
		                                       <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
		                                       <path
		                                          d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
		                                    </svg>
		                                 </div>
		                                 <div class="text-center">
		                                    <h1>Payment Failed !</h1>
		                                    <p>Order has not been created </p>
		                                 </div>
		                                 <div class="text-center">
		                                    <?php
						                        if (!$this->aauth->is_loggedin()) {
						                    ?>
						                    		<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>login" style="width: 110px">Login</a>
                            						<a class="btn btn-sm btn-success" href="<?php echo base_url(); ?>">Home page</a>
                            				<?php
						                        }else{
						                            $customer = $this->aauth->is_customer();
						                            if($customer){
                    						?>
                    									<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>customer/unpaid_orders">Go to Order</a>
                    									<script type="text/javascript">
	                            							setTimeout(function () {
															   window.location.href= '<?php echo base_url(); ?>customer/unpaid_orders'; // the redirect goes here

															},5000);
	                            						</script> 
                    						<?php

						                            }else{
						                                $this->logout();
						                                redirect('login');
						                            }
						                        }
						                    ?>
		                                 </div>
		                              </div>
		                           </div>
		                        </div>
		                     </div>
		                  </div>
		               </section>
               <?php
                   }
               ?>
               <?php
                   if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending') )){
               ?>
                       <section class="service__area-4" style="padding-top: 50px;">
		                  <div class="container g-0 line_4 pt-150 ">
		                     <div class="row">
		                     </div>
		                     <div class="service__inner-4">
		                        <div class=" d-flex justify-content-center align-items-center">
		                           <div class="col-md-8">
		                              <div class="border border-3 border-info"></div>
		                              <div class="card  bg-white shadow p-5">
		                                 <div class="mb-4 text-center">
		                                    <svg xmlns="http://www.w3.org/2000/svg" class="text-info" width="75" height="75"
		                                       fill="currentColor" class="bi bi-check-circle" viewBox="0 0 16 16">
		                                       <path d="M8 15A7 7 0 1 1 8 1a7 7 0 0 1 0 14zm0 1A8 8 0 1 0 8 0a8 8 0 0 0 0 16z" />
		                                       <path
		                                          d="M10.97 4.97a.235.235 0 0 0-.02.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-1.071-1.05z" />
		                                    </svg>
		                                 </div>
		                                 <div class="text-center">
		                                    <h1>Payment Processing  !</h1>
		                                    <p>Your order will create, once Payment Successful </p>
		                                 </div>
		                                 <div class="text-center">
		                                    <?php
						                        if (!$this->aauth->is_loggedin()) {
						                    ?>
						                    		<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>login" style="width: 110px">Login</a>
                            						<a class="btn btn-sm btn-success" href="<?php echo base_url(); ?>">Home page</a>
                            				<?php
						                        }else{
						                            $customer = $this->aauth->is_customer();
						                            if($customer){
						                            	$customer_details = $this->CommonModel->get_customer_details();
						                            	if(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && ($customer_details->is_pay_as_you_go_selected == 1)){
                    						?>
                    										<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>customer/payment_confirmation_order">Go to Order</a> 

	                    									<script type="text/javascript">
		                            							setTimeout(function () {
																   window.location.href= '<?php echo base_url(); ?>customer/payment_confirmation_order'; // the redirect goes here

																},5000);
		                            						</script>
                    						<?php 
                    										}else{
                    						?>
	                    									<a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>customer/unpaid_orders">Go to Order</a> 

	                    									<script type="text/javascript">
		                            							setTimeout(function () {
																   window.location.href= '<?php echo base_url(); ?>customer/unpaid_orders'; // the redirect goes here

																},5000);
		                            						</script> 
                    						<?php
                    									}

						                            }else{
						                                $this->logout();
						                                redirect('login');
						                            }
						                        }
						                    ?>
		                                 </div>
		                              </div>
		                           </div>
		                        </div>
		                     </div>
		                  </div>
		               </section>
               <?php
                   }
               ?>
               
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
   </body>
</html>