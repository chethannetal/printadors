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
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Choose your Subscription: </span>
                      </div>
                      <div class="row mt-4">
  										    <div class="col-lg-6 ">
  										        <label class="form-label d-block mb-3">Subscription Type :</label>
  										        <div class="custom-radio form-check form-check-inline">
  										            <label class="form-check-label" for="formRadios1">
  										                <input class="form-check-input register_type" type="radio" name="register_type" id="formRadios1" value="subscription">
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
  										        <p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>
  										    </div>

  										    <div class="row pay_as_go_register" style="text-align: left;">
  										    	<form action="<?php echo base_url(); ?>customer/update_register_type"  method="POST">
  											        <div class="col-3  text-end">
  											            <button class="btn btn-primary btn-sm" type="submit">Update</button>
  											        </div>
  											    </form>
  										    </div>

  										</div>
                      <div class="container-fluid mt-5 mb-5 subscription_package" style="overflow-x:auto;display: none;">
                          <table class="table bg-white table-bordered">
                              <tbody>
                                <?php
                                  $time = '1';
                                  $monthly_packages = $this->CommonModel->list_package_by_time_priod($time);
                                  if($monthly_packages){
                                ?>
                                    <?php
                                      $services = $this->CommonModel->list_services();
                                      if($services){
                                        $i = 1;
                                        foreach($services as $serv){
                                          // $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                          if($i == 1){
                                    ?>
                                            <tr>
                                                <th scope="column"><span class="font-weight-bold">Pick a Plan</span></th>
                                                <?php
                                                  foreach ($monthly_packages as $key => $mpckage) {
                                                ?>
                                                    <td>
                                                        <div class="d-flex flex-row justify-content-between align-items-baseline mt-0"> <span class="font-weight-bold"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></span></div>
                                                        <div class="price d-flex flex-row align-items-center"> <span class="margins">$</span> <span class="amount"><?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?></span> <span class="margins">/month</span> </div>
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

                                                    </td>
                                                <?php
                                                  }
                                                ?>
                                            </tr>
                                      <?php
                                            }
                                      ?>
                                          <tr>
                                              <th scope="row"> <span class="d-block"><?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></span>  </th>
                                              <?php
                                                foreach ($monthly_packages as $key => $mpckage) {
                                                  $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                                              ?>
                                                <td>
                                                    <?php echo (isset($check_pack->id)) ? '<div class="text-center check"> <i class="fa fa-check"></i> </div>' : '<div class="text-center check"> <i class="fa fa-times" style="color: red"></i> </div>'; ?>
                                                </td>
                                              <?php
                                                }
                                              ?>
                                          </tr>
                                    <?php
                                          $i++;
                                        }
                                      }
                                    ?>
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
