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
    <style type="text/css">
      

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
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">
                    
                   
                    <div class="tab-pane fade show active" id="pending_orders" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="container">
                        <div class="radio-group row justify-content-between px-3 text-center ">                               
                          <div class="col-sm-5">
                          	<?php
    		                        $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
    		                    ?>
                            <div id="dropdown" class="bg-light rounded border" style=" padding-top: 10px;">
                              <p style="font-size: 12pt;">Please select number of designers</p>
                              <select name="no_of_designer" class="bg-light designer">
                                <!-- <option value="0">Click here to select</option> -->
                                <option value="1" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '1')) ? 'selected="selected"' : ''); ?>>1</option>
	                            <option value="2" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '2')) ? 'selected="selected"' : ''); ?>>2</option>
	                            <option value="3" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '3')) ? 'selected="selected"' : ''); ?>>3</option>
	                            <option value="4" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '4')) ? 'selected="selected"' : ''); ?>>4</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row pt-3">
                        <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              	$i = 0;
                              	foreach ($monthly_packages as $key => $mpckage) {
                        ?>
                       
                          			<div class="col-md-6 col-sm-12 col-xs-12">
                            			<div class="packages">
                               				<h1><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></h1>
                               				<h2 class="text1">&dollar;<?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?></h2>
                               				<p class="text-secondary m-0">USD / Month</p>
                               				<ul class="list" style="text-align: left;">
                               				<?php 
                                    			$services = $this->CommonModel->list_services();
                                    			foreach($services as $serv){  
                                      				$check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id); 
                                  			?>
                                  					<li><?php echo (isset($check_pack->id)) ? '<i class="fa fa-check-circle text-success"></i>' : '<i class="fa fa-times-circle text-danger"></i>'; ?> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></li>
                                  			<?php 
                                  				}
                                  			?>
                               				</ul>
                               				<?php
                                         if($customer_details->subscribed){
                                            $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                            if($subscription){
                                               if($subscription->package_id == $mpckage->id){
                                      ?>
                                                  <a href="javascript:void(0);" class="button button3" disable style="pointer-events: none">Current Package</a>
                                      <?php
                                               }else{
                                      ?>
                                                  <a href="javascript:void(0);" class="button button1 change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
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
                        <?php 
      			                    }
      			                }
      			            ?>
                        <?php
                            $time = '12';
                            // $no_of_designer = 1;
                            $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
                            if($annual_packages){
                              	$i = 0;
                              	foreach ($annual_packages as $key => $apckage) {
                        ?>
                       
                          			<div class="col-md-6 col-sm-12 col-xs-12">
                            			<div class="packages">
                               				<h1><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></h1>
                               				<h2 class="text1">&dollar;<?php echo (isset($apckage->price) && !empty($apckage->price)) ? $apckage->price : ''; ?></h2>
                               				<p class="text-secondary m-0">USD / Year</p>
                               				<ul class="list" style="text-align: left;">
                               				<?php 
                                    			$services = $this->CommonModel->list_services();
                                    			foreach($services as $serv){  
                                      				$check_pack = $this->CommonModel->check_package_service($apckage->id,$serv->id); 
                                  			?>
                                  					<li><?php echo (isset($check_pack->id)) ? '<i class="fa fa-check-circle text-success"></i>' : '<i class="fa fa-times-circle text-danger"></i>'; ?> <?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></li>
                                  			<?php 
                                  				}
                                  			?>
                               				</ul>
                               				<?php
                                         if($customer_details->subscribed){
                                            $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                            if($subscription){
                                               if($subscription->package_id == $apckage->id){
                                      ?>
                                                  <a href="javascript:void(0);" class="button button3" disable style="pointer-events: none">Current Package</a>
                                      <?php
                                               }else{
                                      ?>
                                                  <a href="javascript:void(0);" class="button button1 change_package" data-packid="<?php echo $apckage->id; ?>">Change Package</a>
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
    <script src="<?php echo base_url(); ?>assets/customernew/js/main.js"></script>
    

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
              var url = "<?php echo base_url(); ?>customer/upgrade_package?designer="+designer;
            }else{
              var url = "<?php echo base_url(); ?>customer/upgrade_package";
            }
            
            window.location.href = url;
          });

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