<?php
  if($customer_details->subscribed){
  }else{
?>
    <div class="row">
      <div class="col-md-12">
        <p class="text-center"> Have a coupon code ? Enter below to grab discount.</p>
      </div>
    </div>
    <div class="row" style="margin-bottom: 50px">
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
  }
?>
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
          <?php
             if($customer_details->subscribed){
                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                if($subscription){
                   if($subscription->package_id == $mpckage->id){
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
          <?php
                   }else{
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-primary change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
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
                   <input type="hidden" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>" name="coupon">
                   <script src="https://checkout.stripe.com/checkout.js"
                     class="stripe-button"
                     data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                     data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                     data-name="Printador"
                     data-panel-label="Pay"
                     data-label="SUBSCRIBE NOW!"
                     data-email="<?php echo $user->email; ?>"
                     data-description="Transaction"
                     data-amount= "<?php echo $amount*100; ?>"
                     data-zip-code="false" />
                   </script>
                </form>
          <?php
             }
          ?>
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
          <?php
             if($customer_details->subscribed){
                $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                if($subscription){
                   if($subscription->package_id == $apckage->id){
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
          <?php
                   }else{
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-primary change_package" data-packid="<?php echo $apckage->id; ?>">Change Package</a>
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
                   <input type="hidden" value="<?php echo ((isset($coupon_code) && !empty($coupon_code)) ? $coupon_code : '' ); ?>" name="coupon">
                   <script src="https://checkout.stripe.com/checkout.js"
                     class="stripe-button"
                     data-key="<?php echo (isset($publishable_key) && !empty($publishable_key)) ? $publishable_key : $this->stripe_publishable_key; ?>"
                     data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                     data-name="Printador"
                     data-panel-label="Pay"
                     data-label="SUBSCRIBE NOW!"
                     data-email="<?php echo $user->email; ?>"
                     data-description="Transaction"
                     data-amount= "<?php echo $amount*100; ?>"
                     data-zip-code="false" />
                   </script>
                </form>
          <?php
             }
          ?>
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
<script type="text/javascript">
         // Responsive pricing table JS
      $('.coupon_to_upper').keyup(function() {
        this.value = this.value.toLocaleUpperCase();
      });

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