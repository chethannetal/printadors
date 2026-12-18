<?php
  //$no_of_designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : 1;
?>
<div class="middle">
  <h1>CSS Radio Button</h1>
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
    <li class="bg-ltpurple">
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
    <li class="bg-purple1 active">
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
          <td class="priceltpurple"><span class="txt-l">$<?php echo (isset($mpckage->price) && !empty($mpckage->price)) ? $mpckage->price : ''; ?>/month</span></td>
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
          <td class="pricepurple"><span class="txt-l">$<?php echo (isset($apckage->price) && !empty($apckage->price)) ? $apckage->price : ''; ?>/Year</span><small> (1 Month Off)</small></td>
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
          ?>
          <td class="descriptionltpurple">
          <?php
             if($customer_details->subscribed){
                // $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                if($subscription){
                   if($subscription->package_id == $mpckage->id){
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
          <?php
                   }else{
          ?>
                      <a href="javascript:void(0);" class="btn-started btn-hover change_package" data-packid="<?php echo $mpckage->id; ?>">Change Package</a>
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
             }
          ?>

          <?php
            $time = '12';
            $annual_packages = $this->CommonModel->list_package_by_time_priod_and_designer(12,$no_of_designer);
            if($annual_packages){
              $i = 0;
              foreach ($annual_packages as $key => $apckage) {
          ?>
          <td class="descriptionpurple">
          <?php
             if($customer_details->subscribed){
                // $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
                if($subscription){
                   if($subscription->package_id == $apckage->id){
          ?>
                      <a href="javascript:void(0);" class="btn btn-lg btn-info" disable style="pointer-events: none">Current Package</a>
          <?php
                   }else{
          ?>
                      <a href="javascript:void(0);" class="btn-started btn-hover change_package" data-packid="<?php echo $apckage->id; ?>">Change Package</a>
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
    ?>

    <tr>
      <td><?php echo $no_of_designer ;?> Active Tasks at a Time</td>
      <td class="ltpurple"><i class="fa fa-check text-success"></i></td>
      <td class="purple"><i class="fa fa-check text-success"></i></td>
    </tr>
       
    </tbody>
 </table>
</article>
<script type="text/javascript">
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