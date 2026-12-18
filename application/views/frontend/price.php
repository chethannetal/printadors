<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/frontend/css/pricing-3.css">
    <style type="text/css">

      .cursor-pointer {
            cursor: pointer;
            color: #42A5F5;
        }

        .pic {
/*            margin-top: 30px;*/
/*            margin-bottom: 20px;*/
            margin: 25px 35px;
        }

        .card-block {
            width: 200px;
            border: 1px solid lightgrey;
            border-radius: 5px !important;
/*            background-color: #FAFAFA;*/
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
            background-color: #E0F2F1;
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
    </style>
</head>


<body>
  <?php
    $this->load->view('google_analytics_body_tag'); 
  ?>
  <!-- Header area start -->
      <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  
  <!-- Header area end -->


  <!-- Offcanvas area start -->
  
  <!-- Offcanvas area end -->


  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
       <section class="bsb-pricing-3   py-5 py-xl-8 price__area  pb-140">
          <div class="container pt-150">
            <div class="radio-group row justify-content-md-center text-center a mb-5">
              <div class="col-auto mr-sm-2 mx-1 card-block  py-0 text-center radio  " data-value="pay_as_go">
                  <div class="flex-row">
                      <div class="col">
                          <div class="pic"> 
                            <img class="irc_mut img-fluid" src="<?php echo base_url(); ?>assets/frontend/imgs/6r0XCez.png" width="100" height="100"> 
                          </div>
                          <p>Pay As You Go</p>
                      </div>
                  </div>
              </div>
              <div class="col-auto ml-sm-2 mx-1 card-block  py-0 text-center radio selected " data-value="subscription">
                  <div class="flex-row">
                      <div class="col">
                          <div class="pic">
                            <img class="irc_mut img-fluid" src="<?php echo base_url(); ?>assets/frontend/imgs/bGCqROr.png"  width="100" height="100">
                          </div>
                          <p>Subscription</p>
                      </div>
                  </div>
              </div>
              
          </div>
          <div class="row justify-content-md-center pay_as_go" style="display: none;">
            <div class="col-12 col-md-10 col-lg-8 col-xl-7">
              <h3 class="fs-5 mb-2 text-secondary text-center text-uppercase">Pay as You Go</h3>
              <h2 class="display-5 mb-5 mb-xl-9 text-center">Pay and place order, need to give content</h2>
              
            </div>
            <div class="card-body col-lg-12 p-4">
              <p>A "pay-as-you-go" subscription model for a Printador application typically means that users are billed based on their usage or the features they access within the application. Here's how such a subscription model might work for a graphic design application.</p>
              <p>This model offers flexibility for users who may not need constant access to the graphic design application or who have varying usage patterns. It allows them to pay only for what they use, making it a cost-effective solution for both occasional and regular users.</p>
            </div>
          </div>
            <div class="row justify-content-md-center subscription_package">
              <div class="col-12 col-md-10 col-lg-8 col-xl-7">
                <h3 class="fs-5 mb-2 text-secondary text-center text-uppercase">Our Pricing</h3>
                <h2 class="display-5 mb-5 mb-xl-9 text-center">We offer simple, reasonable, and diaphanous pricing plans.</h2>
                
              </div>
              <?php
                $no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
              ?>
              <div class="col-12 col-md-10 col-lg-8 col-xl-7">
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

            </div>
          </div>

          <div class="container subscription_package">
            <div class="row">
              <div class="col-12">
                <div class="container-fluid bg-light border pb-4 mt-md-6 shadow">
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
                                if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                              ?>
                                  <a href="<?php echo base_url(); ?>login" class="btn btn-lg btn-outline-primary">Choose a Package</a>
                              <?php
                                }else{
                                  $customer_details = $this->CustomerModel->get_customer_details();
                                  if($customer_details->subscribed){ 
                                    $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                    if($subscription){ 
                                      if($subscription->package_id == $mpckage->id){
                              ?> 
                                        <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                              <?php
                                      }
                                    }
                                  }else{
                              ?>
                                    <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                              <?php
                                  }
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
                                    <?php echo (isset($check_pack->id)) ? '<i class="fa fa-check-circle text-success"></i>' : '<i class="fa fa-times-circle text-danger"></i>'; ?>
                                    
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
                                if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
                              ?>
                                  <a href="<?php echo base_url(); ?>login" class="btn btn-lg btn-outline-primary">Choose a Package</a>
                              <?php
                                }else{
                                  $customer_details = $this->CustomerModel->get_customer_details();
                                  if($customer_details->subscribed){ 
                                    $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                                    if($subscription){ 
                                      if($subscription->package_id == $apckage->id){
                              ?> 
                                        <a href="#!" class="btn btn-lg btn-primary">Current Plan</a>
                              <?php
                                      }
                                    }
                                  }else{
                              ?>
                                    <a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-lg btn-primary">Choose Plan</a>
                              <?php
                                  }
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
                                    <?php echo (isset($check_pack->id)) ? '<i class="fa fa-check-circle text-success"></i>' : '<i class="fa fa-times-circle text-danger"></i>'; ?>
                                    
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


</body>

<script type="text/javascript">
  $( document ).on( "change ", ".designer", function(e){
    var designer = $(this).val();
    if(designer){
      var url = "<?php echo base_url(); ?>price?designer="+designer;
    }else{
      var url = "<?php echo base_url(); ?>price";
    }
    
    window.location.href = url;
  });

  $(document).on('click','.radio-group .radio',function(){
  // $('.radio-group .radio').click(function () {
      $('.selected .fa').removeClass('fa-check');
      $('.radio').removeClass('selected');
      var data_value = $(this).attr('data-value');
      if(data_value == 'subscription'){
          $('.subscription_package').css('display','');
          $('.pay_as_go').css('display','none');
      }else if(data_value == 'pay_as_go'){
          $('.subscription_package').css('display','none');
          $('.pay_as_go').css('display','');
      }
      $(this).addClass('selected');
  });
</script>
</html>