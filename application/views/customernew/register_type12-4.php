<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Axtra HTML5 Template">
    <title>Printadors :: Upgrade Package - Customer</title>
    <!-- Fav Icon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/customernew//imgs/logo/favicon.png">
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
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/master.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/dashboard-custom.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew//css/responsive.dataTables.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/style.css">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style type="text/css">
      .search_order {
        float: right;
        border: 1px solid #ccc;
        height: 40px;
        padding: 5px;
      }

      .amount {
        font-size: 40px;
        font-weight: 700
      }

      .margins {
        margin-top: 16px
      }

      .outline-button {
        background-color: transparent !important;
        border-color: #8E24AA !important;
        color: #8E24AA
      }

      .outline-button:hover,
      .outline-button:active,
      .outline-button:visited,
      .outline-button:focus {
        background-color: #8E24AA !important;
        border-color: #8E24AA !important;
        color: #fff;
        outline: 0 !important;
        box-shadow: none !important
      }

      .normal-button {
        background-color: #8E24AA !important;
        border-color: #8E24AA !important;
        color: #fff
      }

      .normal-button:hover,
      .normal-button:active,
      .normal-button:visited,
      .normal-button:focus {
        background-color: #760a92 !important;
        border-color: #760a92 !important;
        outline: 0 !important;
        box-shadow: none !important;
        color: #fff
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
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">


                    <div class="tab-pane fade show active" id="pending_orders" role="tabpanel" aria-labelledby="profile-tab">
                      <div id="cover-spin">
                          <div class="loader_content">
                             <p>Please wait we are processing!...</p>
                          </div>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Choose your Subscription: </span>
                      </div>
                      <div class="row mt-4">
        						    <div class="col-lg-6 ">
        						        <label class="form-label d-block mb-3">Subscription Type :</label>
        						        <div class="custom-radio form-check form-check-inline">
        						            <label class="form-check-label" for="formRadios1">
        						                <input class="form-check-input register_type" type="radio" name="register_type" id="formRadios1" value="subscription" checked>
        						                Subscription
        						            </label>
        						        </div>
        						        <div class="custom-radio form-check form-check-inline">
        						            <label class="form-check-label" for="formRadios2">
        						                <input class="form-check-input register_type" type="radio" name="register_type" id="formRadios2" value="pay_as_go">
        						                Pay as You Go
        						            </label>
        						        </div>

        						    </div>
        						</div>
                      	<div class="row pay_as_go" style="display: none;">
            						    <div class="col-lg-12 p-4 job__detail-content">
            						        <p>A "pay-as-you-go" subscription model for a Printador application typically means that users are billed based on their usage or the features they access within the application. Here's how such a subscription model might work for a graphic design application.</p>
                                <p>This model offers flexibility for users who may not need constant access to the graphic design application or who have varying usage patterns. It allows them to pay only for what they use, making it a cost-effective solution for both occasional and regular users.</p>
            						    </div>

            						    <div class="row pay_as_go_register" style="text-align: left;">
            						    	<form action="<?php echo base_url(); ?>customer/update_register_type"  method="POST">
            							        <div class="col-3  text-end">
            							            <button class="btn btn-primary btn-sm" type="submit">Update</button>
            							        </div>
            							    </form>
            						    </div>

            						</div>

                      <?php
                        $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
                      ?>
                      <div class="col-12 col-md-10 col-lg-8 col-xl-7 mb-5 mt-2 subscription_package">
                        <div id="dropdown" class="bg-light rounded border text-center" style=" padding-top: 10px;">
                          <p style="font-size: 12pt;">Please select number of designers</p>
                          <select name="no_of_designer" class="bg-light designer">
                            <!-- <option value="">Click here to select</option> -->
                            <option value="1" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '1')) ? 'selected="selected"' : ''); ?>>1</option>
                            <option value="2" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '2')) ? 'selected="selected"' : ''); ?>>2</option>
                            <option value="3" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '3')) ? 'selected="selected"' : ''); ?>>3</option>
                            <option value="4" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '4')) ? 'selected="selected"' : ''); ?>>4</option>
                          </select>
                        </div>
                      </div>


                      <div class="container-fluid bg-light border pb-4 mt-md-6 shadow subscription_package" style="overflow-x:auto;">
                        
                        <div class="row">
                          <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              $i = 0;
                              foreach ($monthly_packages as $key => $mpckage) {
                          ?>
                                <div class="col-12 col-md-6">
                                <?php echo (isset($mpckage->name) && !empty($mpckage->name) && ($mpckage->name == 'Test pack1')) ? '<div class="card bg-white border-0 border-top pt-md-6 shadow-sm bsb-pricing-popular">' : '<div class="card border-0 bg-transparent">'; ?>
                                  
                                    <div class="card-body p-4 p-xxl-5">
                                      <h2 class="h4 mb-2"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h2>
                                      <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                      <hr class="my-4 border-dark-subtle">
                                      <h4 class="display-3 fw-bold text-primary m-0">$<?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?></h4>
                                      <p class="text-secondary m-0">USD / Month</p>
                                      <div class="d-grid gap-2 my-4">
                                      <?php
                                         if($customer_details->subscribed){
                                            $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                            if($subscription){
                                               if($subscription->package_id == $mpckage->id){
                                      ?>
                                                  <a href="javascript:void(0);" class="btn btn-sm btn-outline-primary btn-block outline-button" disable style="pointer-events: none">Current Package</a>
                                      <?php
                                               }else{
                                      ?>
                                                  <a href="javascript:void(0);" class="btn btn-sm btn-outline-primary btn-block normal-button change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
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
                                      <ul class="list-group list-group-flush m-0">
                                      <?php 
                                        $services = $this->CommonModel->list_services();
                                        foreach($services as $serv){  
                                          $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id); 
                                      ?>
                                          <li class="list-group-item bg-transparent">
                                            <?php echo (isset($check_pack->id)) ? '<i class="fa fa-check" style="color:green"></i>' : '<i class="fa fa-times" style="color:red"></i>'; ?>
                                            
                                              <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                            </svg>
                                            <span><?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                          </li>
                                      <?php 
                                        }
                                      ?>
                                      </ul>
                                    </div>
                                  </div>
                                </div>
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
                                <div class="col-12 col-md-6">
                                <?php echo (isset($apckage->name) && !empty($apckage->name) && ($apckage->name == 'Test pack1')) ? '<div class="card bg-white border-0 border-top pt-md-6 shadow-sm bsb-pricing-popular">' : '<div class="card border-0 bg-transparent">'; ?>
                                  
                                    <div class="card-body p-4 p-xxl-5">
                                      <h2 class="h4 mb-2"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h2>
                                      <!-- <p class="text-secondary m-0">Scale as you go from</p> -->
                                      <hr class="my-4 border-dark-subtle">
                                      <h4 class="display-3 fw-bold text-primary m-0">$<?php echo (isset($apckage->price) && !empty($apckage->price)) ? $apckage->price : ''; ?></h4>
                                      <p class="text-secondary m-0">USD / Year</p>
                                      <div class="d-grid gap-2 my-4">
                                      <?php
                                         if($customer_details->subscribed){
                                            $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                            if($subscription){
                                               if($subscription->package_id == $apckage->id){
                                      ?>
                                                  <a href="javascript:void(0);" class="btn btn-sm btn-outline-primary btn-block outline-button" disable style="pointer-events: none">Current Package</a>
                                      <?php
                                               }else{
                                      ?>
                                                  <a href="javascript:void(0);" class="btn btn-sm btn-outline-primary btn-block normal-button change_package" data-packid="<?php echo $apckage->id; ?>">Change Package</a>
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
                                               <script src="https://checkout.stripe.com/checkout.js"
                                                 class="stripe-button"
                                                 data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                                                 data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                                 data-name="Printador"
                                                 data-panel-label="Pay"
                                                 data-label="SUBSCRIBE NOW!"
                                                 data-email="<?php echo $user->email; ?>"
                                                 data-description="Transaction"
                                                 data-amount= "<?php echo $apckage->price*100; ?>"
                                                 data-zip-code="false" />
                                               </script>
                                            </form>
                                      <?php
                                         }
                                      ?>
                                      </div>
                                      <ul class="list-group list-group-flush m-0">
                                      <?php 
                                        $services = $this->CommonModel->list_services();
                                        foreach($services as $serv){  
                                          $check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id); 
                                      ?>
                                          <li class="list-group-item bg-transparent">
                                            <?php echo (isset($check_pack->id)) ? '<i class="fa fa-check" style="color:green"></i>' : '<i class="fa fa-times" style="color:red"></i>'; ?>
                                            
                                              <path d="M10.97 4.97a.75.75 0 0 1 1.07 1.05l-3.99 4.99a.75.75 0 0 1-1.08.02L4.324 8.384a.75.75 0 1 1 1.06-1.06l2.094 2.093 3.473-4.425a.267.267 0 0 1 .02-.022z" />
                                            </svg>
                                            <span><?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>
                                          </li>
                                      <?php 
                                        }
                                      ?>
                                      </ul>
                                    </div>
                                  </div>
                                </div>
                          <?php
                              }
                            }
                          ?>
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
    <script src="<?php echo base_url(); ?>assets/customernew//js/jquery-3.6.0.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/swiper-bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/counter.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/gsap.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/ScrollTrigger.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/ScrollToPlugin.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/ScrollSmoother.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/SplitText.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/chroma.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/mixitup.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/vanilla-tilt.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/jquery.meanmenu.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/jquery-ui.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.0.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/jquery.dataTables.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/dataTables.rowReorder.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/customernew//js/dataTables.responsive.min.js"></script>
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

       	$( document ).on( "change ", ".designer", function(e){
            var designer = $(this).val();
            if(designer){
              var url = "<?php echo base_url(); ?>customer/register_type?designer="+designer;
            }else{
              var url = "<?php echo base_url(); ?>customer/register_type";
            }
            
            window.location.href = url;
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

       });
    </script>
  </body>
</html>
