<div class="row">
    <div class="col-lg-12 p-4">
        <p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>
    </div>
</div>
<div class="row">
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
    <div class="col-lg-12 p-4">
        <p>The standard chunk of Lorem Ipsum used since the 1500s is reproduced below for those interested. Sections 1.10.32 and 1.10.33 from "de Finibus Bonorum et Malorum" by Cicero are also reproduced in their exact original form, accompanied by English versions from the 1914 translation by H. Rackham.</p>
    </div>
    <div class="col mt-3 request_verification_code_button" style="text-align: left;">
        <a id="register_verification_submit" class="btn btn-primary">Request a Verification Code</a>
        <a id="resend" href="javascript:void(0);" class="btn btn-danger disabled" style="display: none;">Resend<span id="in"> in </span> <span id="timer">2.00<sapn></a>
    </div>

    <div class="form-group otp_data_wait mt-4" style="display: none;text-align: left;">
        <p><strong style='color:red'>Please Wait...<br></strong></p>
    </div>

    <div class="form-group otp_data mt-4" style="display: none;">
        <p class="" style="font-weight: bold;margin-bottom: 0px;text-align: left;"><u>OTP:</u></p>
        <div class="col-sm-4">
            <input type="text" class="form-control" name="otp_code" placeholder="Enter OTP" value="">
        </div>
        <div class="col-sm-3 mt-4" style="text-align: left;">
            <a style="" class="btn btn-primary btn-sm verify_otp" data-user="<?php //echo $user_id; ?>">Verify OTP</a>
        </div>
    </div>
    <input type="hidden" name="updated_sent_otp" value="" class="form-control">
    <input type="hidden" name="updated_otp_id" value="" class="form-control">

    <div class="row pay_as_go_register" style="display: none;text-align: left;">
        <div class="mt-3 text-end">
            <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Register</button>
        </div>
    </div>
    
</div>
<div class="row subscription_package" style="display: none;">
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
                         <!-- <form action="<?php echo base_url(); ?>customer/checkout" class="" method="POST"> -->
                                <input type="hidden" name="package_name">
                                <input type="hidden" name="package_id">
                                <input type="hidden" name="price_id">
                                <input type="hidden" name="amount">
                                <!-- <input type="hidden" value="<?php echo $user_id; ?>" name="user_id"> -->
                                <script src="https://checkout.stripe.com/checkout.js"
                                class="stripe-button"
                                data-key="<?php echo (isset($stripe_publishable_key) && !empty($stripe_publishable_key)) ? $stripe_publishable_key : ''; ?>"
                                data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                data-name="Printador"
                                data-panel-label="Pay"
                                data-label="SUBSCRIBE NOW!"
                                data-email="<?php echo $email; ?>"
                                data-description="Transaction"
                                data-amount= "<?php echo $mpckage->price*100; ?>"
                                data-zip-code="false" 
                                data-package="<?php echo $mpckage->name; ?>"
                                data-packageid="<?php echo $mpckage->id; ?>"
                                data-priceid="<?php echo $mpckage->price_id; ?>"
                                data-pamount="<?php echo $mpckage->price; ?>" />

                                </script>
                            <!-- </form> -->

                            
                        </div>
                    </div>
                </div>
            </div>
<?php 
        }
    }
?>

</div>