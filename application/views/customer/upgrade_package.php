<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Customer :: Upgrade Package | Printadors';
         $this->load->view('customer/includes/head',$data); 
      ?>
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
      <style type="text/css">
         .setting-item {
            padding: 20px;
            position: relative;
         }
         .form-control:active, .gridjs-input:active, .form-control:focus, .gridjs-input:focus {
            border-color: #ccd2da;
            box-shadow: 0 1px 1px rgb(226 229 236 / 25%), 0 2px 2px rgb(226 229 236 / 20%), 0 4px 4px rgb(226 229 236 / 15%), 0 8px 8px rgb(226 229 236 / 10%);
         }
      </style>
   </head>
   <body>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php 
            $this->load->view('customer/includes/header'); 
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php 
            $data['page'] = 'subscription';
            $this->load->view('customer/includes/sidebar',$data); 
         ?>
         <?php
            $user_id = $this->aauth->get_user_id();
            $user = $this->aauth->get_user($user_id);
         ?>
         <!-- Left Sidebar End -->
         <!-- ============================================================== -->
         <!-- Start right Content here -->
         <!-- ============================================================== -->
         <div class="main-content">
            <div class="page-content">
               <div class="container-fluid">

                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Upgrade Package</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Upgrade Package</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="text-center mb-5">
                                    <h4>Choose your Package plan</h4>

                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                        <div class="row justify-content-center">
                            <div class="col-lg-12">
                                <div class="row">
                                 <?php
                                    $time = '1';
                                    $monthly_packages = $this->CommonModel->list_package_by_time_priod($time);
                                    if($monthly_packages){
                                       $i = 0;
                                       foreach ($monthly_packages as $key => $mpckage) {
                                 ?>
                                          <div class="col-xl-4">
                                             <div class="card pricing-box">
                                                <div class="card-body p-4">
                                                   <div class="text-center">
                                                       
                                                      <div class="mt-3">
                                                         <h5 class="mb-1"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h5>
                                                      </div>
                                                       
                                                      <div class="py-3">
                                                           <i class="uil uil-medal h1 text-primary"></i>
                                                      </div>
                                                   </div>
                                                   
           
                                                   <ul class="list-unstyled plan-features mt-3 text-start">
                                                   <?php 
                                                      $services = $this->CommonModel->list_services();
                                                      foreach($services as $serv){  
                                                         $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id); 
                                                   ?>
                                                         <li><?php echo (isset($check_pack->id)) ? '<strong><i class="fas fa-check-circle"></i>' : '<strong style="color: red;"><i class="fas fa-times-circle"></i>'; ?> </strong> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></li>
                                                   <?php 
                                                      }
                                                   ?>
                                                   </ul>
           
                                                   <div class="py-4 text-center">
                                                      <h3><sup><small>$</small></sup> <?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?>/ <span class="font-size-13 text-muted">Per month</span></h3>
                                                   </div>
           
                                                   <div class="text-center plan-btn my-2">
                                                   <?php 
                                                      if($customer_details->subscribed){ 
                                                         $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                                         if($subscription){ 
                                                            if($subscription->package_id == $mpckage->id){ 
                                                   ?>
                                                               <a href="javascript:void(0);" class="btn btn-success waves-effect waves-light" disable>Current Package</a>
                                                   <?php
                                                            }else{
                                                   ?>
                                                               <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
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
                                                            <script src="https://checkout.stripe.com/checkout.js"
                                                              class="stripe-button"
                                                              data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                                                              data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                                              data-name="Printador"
                                                              data-panel-label="Pay"
                                                              data-label="SUBSCRIBE NOW!"
                                                              data-email="<?php echo $user->email; ?>"
                                                              data-description="Transaction"
                                                              data-amount= "<?php echo $mpckage->price*100; ?>"
                                                              data-zip-code="false" />
                                                            </script>
                                                         </form>
                                                   <?php      
                                                      }
                                                   ?>

                                                            
                                                   </div>
                                                </div>
                                             </div>
                                          </div>
                                 <?php 
                                       }
                                    }
                                 ?>

                                </div>
                                <!-- end row -->
                            </div>
                        </div>
                        <!-- end row -->
                        
                    </div>
               <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php 
               $this->load->view('customer/includes/footer'); 
            ?>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php 
         $this->load->view('customer/includes/foot'); 
      ?>

      <script type="text/javascript">
         /* Datatables export */
         
         $(document).ready(function() {

            $(document).on('click',".change_package", function () {
               var data_pid = $(this).attr('data-packid');
               //alert(data_pid);
               // var url="<?php echo base_url(); ?>store/dashboard/check_current_password";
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

                     window.location.href = curl;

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
   </body>
</html>