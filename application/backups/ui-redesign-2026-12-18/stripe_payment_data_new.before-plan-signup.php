<section class="service__area-4" style="padding-top: 50px;">
  <div class="container g-0 line_4 pt-150 ">
     <div class="row justify-content-center">
        <div class="col-md-12">
           <div class="card text-center justify-content-center  card-1 border-0 bg-white px-sm-2">
              <div class="card-body show  ">
                 <div class="row">
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                       <div class="service__left-6" style="text-align: center;">
                          <h3 class="sec-title-6 title-anim" >Please select the option below to continue!
                       </div>
                       </h3>
                       <p>We are constantly rethinking the future by creating the next generation of products, <span>brands
                          and services from a hybrid perspective.</span>
                       </p>
                    </div>
                 </div>
              </div>
              <div class="radio-group row justify-content-between px-3 text-center a">
                <div class="col-sm-3">  </div>
                <div class="col-sm-3">
                  <div class="col-auto mr-sm-2 mx-1 card-block  py-0 text-center radio  "  data-value="pay_as_go">
                    <div class="flex-row">
                      <div class="col">                                         
                        <p>Pay As You Go</p>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="col-auto ml-sm-2 mx-1 card-block  py-0 text-center radio selected" data-value="subscription">
                    <div class="flex-row">
                      <div class="col">                                         
                        <p>Subscription</p>
                      </div>
                    </div>
                  </div>
                </div>
                <input type="hidden" name="register_type" value="subscription">
                <div class="col-sm-3">  </div>
                <!--  <div class="col-sm-6">
                    <div id="dropdown" class="bg-light rounded border" style=" padding-top: 10px;">
                      <p style="font-size: 12pt;">Please select number of designers</p>
                      <select name="storename" id="storename" class="bg-light">
                        <option value="0">Click here to select</option>
                        <option value="1">01</option>
                        <option value="2">02</option>
                        <option value="3">03</option>
                      </select>
                    </div>
                  </div> -->
              </div>
              <div class=" pay_as_go" style="display: none;">
                <div class="card-body col-lg-12 p-4">
                        <p style="text-align: left !important">A "pay-as-you-go" subscription model for a Printador application typically means that users are billed based on their usage or the features they access within the application. Here's how such a subscription model might work for a graphic design application.</p>
                        <p style="text-align: left !important">This model offers flexibility for users who may not need constant access to the graphic design application or who have varying usage patterns. It allows them to pay only for what they use, making it a cost-effective solution for both occasional and regular users.</p>
                        <p style="text-align: left !important">Register and start requesting a quote for your projects today. We will respond within 24 hours. Once you accept the quote and make the payment, we will begin working on your artwork immediately.</p>
                      </div>
                      <div class="col mt-3 request_verification_code_button mb-3" style="/*text-align: left;*/">
                          <a id="register_verification_submit" class="btn btn-primary">Request a Verification Code</a>
                          <a id="resend" href="javascript:void(0);" class="btn btn-danger disabled" style="display: none;">Resend<span id="in"> in </span> <span id="timer">2.00<sapn></a>
                      </div>

                      <div class="form-group otp_data_wait mt-3 mb-3" style="display: none;/*text-align: left;*/">
                          <p><strong style='color:red'>Please Wait...<br></strong></p>
                      </div>

                      <div class="row form-group otp_data mt-4" style="display: none;text-align: center">
                          <p class="mb-3 mt-3" style="font-weight: bold;margin-bottom: 0px;/*text-align: left;*/"><u>OTP:</u></p>
                          <div class="col-sm-4">
                          </div>
                          <div class="col-sm-4">
                              <input type="text" class="form-control" name="otp_code" placeholder="Enter OTP" value="">
                              <a style="" class="btn btn-primary btn-sm verify_otp mt-3 mb-3" data-user="<?php //echo $user_id; ?>">Verify OTP</a>
                          </div>
                          <div class="col-sm-4">
                          </div>
                          <!-- <div class="col-sm-3 mt-4" style="text-align: left;">
                              <a style="" class="btn btn-primary btn-sm verify_otp" data-user="<?php //echo $user_id; ?>">Verify OTP</a>
                          </div> -->
                      </div>
                      <input type="hidden" name="updated_sent_otp" value="" class="form-control">
                      <input type="hidden" name="updated_otp_id" value="" class="form-control">

                      <div class="row pay_as_go_register" style="display: none;text-align: left;">
                          <div class="mt-4 text-end">
                              <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Register</button>
                          </div>
                      </div>
              </div>
              <div class=" subscription_package">
                <div class="row">
                  <div class="col-md-12">
                    <p> Have a coupon code ? Enter below to grab discount.</p>
                  </div>
                </div>
                <div class="row" style="margin-bottom: 100px">
                  <div class="col-md-4 form-group">
                  </div>
                  <div class="col-md-4 col-md-4 col-12 form-group">
                    <input type="text" class="form-control coupon_to_upper" id="" name="coupon_code" placeholder="Do you have a Coupon Code?. Enter here" onkeyup="this.value=removeSpaces(this.value);" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>">
                    <span id="coupon_result" style="float: left;font-size: .875em;"></span>
                  </div>
                  <div class="col-md-4 form-group">
                    <a href="javascript:void(0);" id="valid_coupon_code" class="btn btn-primary apply_button" style="float: left">Apply Coupon</a>
                    <a href="javascript:void(0);" id="remove_coupon_code" class="btn btn-danger remove_button" style="float: left;display: none">Remove Coupon</a>
                  </div>
                </div>
                <?php
                  //$no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
                ?>
                <div class="middle">
                  <!-- <h1>CSS Radio Button</h1> -->
                  <label>
                    <input class="designer" type="radio" name="no_of_designer" value="1" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '1')) ? 'checked="checked"' : ''); ?>/>
                    <div class="male box">
                      <span>Number of Designers<br> 01</span>
                    </div>
                  </label>

                  <label>
                    <input class="designer" type="radio" name="no_of_designer" value="2" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '2')) ? 'checked="checked"' : ''); ?>/>
                    <div class="male box">
                      <span>Number of Designers <br> 02</span>
                    </div>
                  </label>
                  <label>
                    <input class="designer" type="radio" name="no_of_designer" value="3" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '3')) ? 'checked="checked"' : ''); ?>/>
                    <div class="male box">
                      <span>Number of Designers<br> 03</span>
                    </div>
                  </label>
                  <label>
                    <input class="designer" type="radio" name="no_of_designer" value="4" <?php echo ((isset($no_of_designer) && !empty($no_of_designer) &&  ($no_of_designer == '4')) ? 'checked="checked"' : ''); ?>/>
                    <div class="male box">
                      <span>Number of Designers<br> 04</span>
                    </div>
                  </label>
                </div>
               
                <article class="newprice " style="padding-top:40px;">
                  <ul>
                    <?php
                      $time = '1';
                      // $no_of_designer = 1;
                      $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                      if($monthly_packages){
                        $i = 0;
                        foreach ($monthly_packages as $key => $mpckage) {
                    ?>
                    <li class="bg-ltpurple active">
                       <button><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name. '- Monthly' : 'Package'; ?></button>
                    </li>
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
                    <li class="bg-purple1 ">
                       <button><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name . '- Yearly' : 'Package'; ?></button>
                    </li>
                    <?php
                        }
                      }
                    ?>
                    
                    
                 </ul>
                  <table>
                    <thead>
                       <tr>
                          <th class="donotshow"></th>
                          <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              $i = 0;
                              foreach ($monthly_packages as $key => $mpckage) {
                          ?>
                          <th class="bg-ltpurple"><?php echo (isset($mpckage->name) && !empty($mpckage->name)) ? $mpckage->name : 'Package'; ?></th>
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
                          <th class="bg-purple1 default"><?php echo (isset($apckage->name) && !empty($apckage->name)) ? $apckage->name : 'Package'; ?></th>
                          <?php
                              }
                            }
                          ?>
                       </tr>
                    </thead>
                    <tbody>
                       <tr>
                          <td class="donotshow"></td>
                        
                          <td class="shortltpurple"><span class="txt-top">Starting At</span></td>
                          <td class="shortpurple"><span class="txt-top">Starting At</span></td>
                       </tr>
                       <tr>
                          <td class="priceheader">OUR SERVICES</td>
                          <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              $i = 0;
                              foreach ($monthly_packages as $key => $mpckage) {
                          ?>
                          <?php 
                          \Stripe\Stripe::setApiVersion('2020-03-02');
                          \Stripe\Stripe::setApiKey("$stripe_secret_key");
                          $oamount = $mpckage->price;
                          $amount = $mpckage->price;
                          $coupon_applied = '';
                          if(isset($coupon_code) && !empty($coupon_code)){
                            try {
                              $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                              if($coupon->valid == 'true'){
                                if(!empty($coupon->amount_off)){
                                    $coupon_applied = 1;
                                    $coupon_cutoff = $coupon->amount_off / 100;
                                    $amount = $amount - $coupon_cutoff;
                                    $amount = (number_format((float)(($amount)), 2, '.', ''));
                                  }
                                if(!empty($coupon->percent_off)){
                                  $coupon_applied = 1;
                                  $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                  $amount = $amount - $coupon_cutoff;
                                  $amount = (number_format((float)(($amount)), 2, '.', ''));
                                }
                              }
                            } catch (\Stripe\Error\InvalidRequest  $e) {
                              // $is_valid = 2;
                            }
                          }
                              
                          ?>
                          <td class="priceltpurple">
                          <?php
                            if($coupon_applied == 1){
                          ?>
                              <span class="txt-2"><strike>$<?php echo $oamount; ?>/Month</strike></span><br>
                          <?php
                            }
                          ?>
                            <span class="txt-l">$<?php echo (isset($amount) && !empty($amount)) ? $amount : ''; ?>/Month</span>
                            
                          </td>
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
                                $oamount = $apckage->price;
                                $amount = $apckage->price;
                                $coupon_applied = '';
                                if(isset($coupon_code) && !empty($coupon_code)){
                                  try {
                                    $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                    if($coupon->valid == 'true'){
                                      if(!empty($coupon->amount_off)){
                                          $coupon_applied = 1;
                                          $coupon_cutoff = $coupon->amount_off / 100;
                                          $amount = $amount - $coupon_cutoff;
                                          $amount = (number_format((float)(($amount)), 2, '.', ''));
                                        }
                                      if(!empty($coupon->percent_off)){
                                        $coupon_applied = 1;
                                        $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                        $amount = $amount - $coupon_cutoff;
                                        $amount = (number_format((float)(($amount)), 2, '.', ''));
                                      }
                                    }
                                  } catch (\Stripe\Error\InvalidRequest  $e) {
                                    // $is_valid = 2;
                                  }
                                }
                          ?>
                          <td class="pricepurple">
                            <?php
                              if($coupon_applied == 1){
                            ?>
                                <span class="txt-2"><strike>$<?php echo $oamount; ?>/Year</span><small> (1 Month Off)</small></strike><br>
                            <?php
                              }
                            ?>
                            <span class="txt-l">$<?php echo (isset($amount) && !empty($amount)) ? $amount : ''; ?>/Year</span><small> (1 Month Off)</small>
                          </td>
                          <?php
                              }
                            }
                          ?>
                       </tr>
                    
                       <tr>
                          <td class="donotshow"></td>
                          <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              $i = 0;
                              foreach ($monthly_packages as $key => $mpckage) {
                                $oamount = $mpckage->price;
                                $amount = $mpckage->price;
                                $coupon_applied = '';
                                if(isset($coupon_code) && !empty($coupon_code)){
                                  try {
                                    $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                    if($coupon->valid == 'true'){
                                      if(!empty($coupon->amount_off)){
                                          $coupon_applied = 1;
                                          $coupon_cutoff = $coupon->amount_off / 100;
                                          $amount = $amount - $coupon_cutoff;
                                          $amount = (number_format((float)(($amount)), 2, '.', ''));
                                        }
                                      if(!empty($coupon->percent_off)){
                                        $coupon_applied = 1;
                                        $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                        $amount = $amount - $coupon_cutoff;
                                        $amount = (number_format((float)(($amount)), 2, '.', ''));
                                      }
                                    }
                                  } catch (\Stripe\Error\InvalidRequest  $e) {
                                    // $is_valid = 2;
                                  }
                                }
                          ?>
                          <td class="descriptionltpurple">
                          <div class="d-grid gap-2 my-4">
                                  <input type="hidden" name="package_name">
                                  <input type="hidden" name="package_id">
                                  <input type="hidden" name="price_id">
                                  <input type="hidden" name="amount">
                                  <script src="https://checkout.stripe.com/checkout.js"
                                  class="stripe-button"
                                  data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                  data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                  data-name="Printador"
                                  data-panel-label="Pay"
                                  data-label="Choose Plan"
                                  data-email="<?php echo $email; ?>"
                                  data-description="Transaction"
                                  data-amount= "<?php echo $amount*100; ?>"
                                  data-zip-code="false"
                                  data-package="<?php echo $mpckage->name; ?>"
                                  data-packageid="<?php echo $mpckage->id; ?>"
                                  data-priceid="<?php echo $mpckage->price_id; ?>"
                                  data-pamount="<?php echo $mpckage->price; ?>" />

                                  </script>
                                </div>
                          </td>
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
                                $oamount = $apckage->price;
                                $amount = $apckage->price;
                                $coupon_applied = '';
                                if(isset($coupon_code) && !empty($coupon_code)){
                                  try {
                                    $coupon = \Stripe\Coupon::retrieve("$coupon_code");
                                    if($coupon->valid == 'true'){
                                      if(!empty($coupon->amount_off)){
                                          $coupon_applied = 1;
                                          $coupon_cutoff = $coupon->amount_off / 100;
                                          $amount = $amount - $coupon_cutoff;
                                          $amount = (number_format((float)(($amount)), 2, '.', ''));
                                        }
                                      if(!empty($coupon->percent_off)){
                                        $coupon_applied = 1;
                                        $coupon_cutoff = ($coupon->percent_off / 100) * $amount;
                                        $amount = $amount - $coupon_cutoff;
                                        $amount = (number_format((float)(($amount)), 2, '.', ''));
                                      }
                                    }
                                  } catch (\Stripe\Error\InvalidRequest  $e) {
                                    // $is_valid = 2;
                                  }
                                }
                          ?>
                          <td class="descriptionpurple">
	                          <div class="d-grid gap-2 my-4">
	                              <input type="hidden" name="package_name">
	                              <input type="hidden" name="package_id">
	                              <input type="hidden" name="price_id">
	                              <input type="hidden" name="amount">
	                              <script src="https://checkout.stripe.com/checkout.js"
	                              class="stripe-button"
	                              data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
	                              data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
	                              data-name="Printador"
	                              data-panel-label="Pay"
	                              data-label="Choose Plan"
	                              data-email="<?php echo $email; ?>"
	                              data-description="Transaction"
	                              data-amount= "<?php echo $amount*100; ?>"
	                              data-zip-code="false"
	                              data-package="<?php echo $apckage->name; ?>"
	                              data-packageid="<?php echo $apckage->id; ?>"
	                              data-priceid="<?php echo $apckage->price_id; ?>"
	                              data-pamount="<?php echo $apckage->price; ?>" />

	                              </script>
	                            </div>
                          	</td>
                          <?php 
                              }
                            }
                          ?>
                       </tr>
                       <tr>
                          <td colspan="3" class="sep">Services</td>
                       </tr>
                    <?php 
                      $services = $this->CommonModel->list_services();
                      foreach($services as $serv){  
                        // $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id); 
                        if(isset($serv->slug) && ($serv->slug == 'active_task_at_a_time')){
              		  ?>
                        <tr>
                          <td><span class="no_of_task"> <?php echo $no_of_designer ;?> </span>Active Tasks at a Time</td>
                          <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
                          <td class="purple"><i class="fa fa-check text-success"></i></td>
                        </tr>
                      <?php
                        }else{
                      ?>

                       <tr>
                          <td><?php echo (isset($serv->name) && !empty($serv->name)) ? $serv->name : ''; ?></td>
                          <?php
                            $time = '1';
                            // $no_of_designer = 1;
                            $monthly_packages = $this->CommonModel->list_package_by_time_priod_and_designer(1,$no_of_designer);
                            if($monthly_packages){
                              $i = 0;
                              foreach ($monthly_packages as $key => $mpckage) {
                                $check_pack = $this->CommonModel->check_package_service($mpckage->id,$serv->id);
                          ?>
                          <td class="ltpurple"><?php echo (isset($check_pack->id)) ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>'; ?></td>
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
                                $check_apack = $this->CommonModel->check_package_service($apckage->id,$serv->id);
                          ?>
                          <td class="purple"><?php echo (isset($check_apack->id)) ? '<i class="fa fa-check text-success"></i>' : '<i class="fa fa-times text-danger"></i>'; ?></td>
                          <?php 
                              }
                            }
                          ?>
                       </tr>
                    <?php 
                        }
                      }
                    ?>
                    <!-- <tr>
                      <td><?php //echo $no_of_designer ;?> Active Tasks at a Time</td>
                      <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
                      <td class="purple"><i class="fa fa-check text-success"></i></td>
                    </tr> -->
                       
                    </tbody>
                 </table>
                </article>
              </div>
              
            </div>
        </div>
     </div>
  </div>
</section>
<script type="text/javascript">
  $('.coupon_to_upper').keyup(function() {
    this.value = this.value.toLocaleUpperCase();
  });
         // Responsive pricing table JS
         
     $("ul").on("click", "li", function() {
       var pos = $(this).index() + 2;
       $("tr")
         .find("td:not(:eq(0))")
         .hide();
       $("td:nth-child(" + pos + ")").css("display", "table-cell");
       $("tr")
         .find("th:not(:eq(0))")
         .hide();
       $("li").removeClass("active");
       $(this).addClass("active");
     });
     
     // Initialize the media query
     var mediaQuery = window.matchMedia("(min-width: 640px)");
     
     // Add a listen event
     mediaQuery.addListener(doSomething);
     
     // Function to do something with the media query
     function doSomething(mediaQuery) {
       if (mediaQuery.matches) {
         $(".sep").attr("colspan", 3);
       } else {
         $(".sep").attr("colspan", 2);
       }
     }
     
     // On load
     doSomething(mediaQuery);
  </script>