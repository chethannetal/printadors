<!doctype html>
<html lang="en">

    
    <head>
        
        <meta charset="utf-8" />
        <title>Register | Printadors </title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Printadors - One Stop solutions for all your Needs!" name="description" />
        <meta content="Printadors" name="author" />
        <!-- App favicon -->

        <!-- Custom CSS -->
        <link href="<?php echo base_url(); ?>assets/global/style.css" rel="stylesheet" type="text/css" />

        <!-- Bootstrap Css -->
        <link href="<?php echo base_url(); ?>assets/minible/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="<?php echo base_url(); ?>assets/minible/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="<?php echo base_url(); ?>assets/minible/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <script type="text/javascript">

            setTimeout(function() { $('.alert').alert('close'); }, 5000);
        </script>

        <style type="text/css">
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
                position:absolute;
                left:48%;top:35%;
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
                position: absolute;
                top: 45% !important;
                left: 37% !important;
                font-weight: bold;
                font-size: 20px;
            }
        </style>

    </head>

    <body class="authentication-bg">
        <div class="account-pages my-5 pt-sm-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="text-center">
                            <a href="index.html" class="mb-5 d-block auth-logo">
                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60" class="logo logo-dark">
                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="" height="60" class="logo logo-light">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="row align-items-center justify-content-center">
                    <div class="col-md-8 col-lg-6 col-xl-12">
                        <div class="card">
                           
                            <div class="card-body p-4"> 

                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Register Account</h5>
                                    <p class="text-muted">Create your Printadors account now.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <?php 
                                        $info = $this->session->flashdata('info');
                                        $error = $this->session->flashdata('error');
                                        $message = $this->session->flashdata('message');
                                    ?>
                                    <?php 
                                        if(isset($info) && !empty($info)){
                                    ?>
                                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                <i class="uil uil-check me-2"></i>
                                                <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                                
                                                </button>
                                            </div>
                                        
                                    <?php
                                        }
                                    ?>

                                    <?php 
                                        if(isset($error) && !empty($error)){
                                    ?>
                                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                <i class="uil uil-exclamation-octagon me-2"></i>
                                                <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                                
                                                </button>
                                            </div>
                                    <?php
                                        }
                                    ?>
                                    <div id="cover-spin">
                                        <div class="loader_content">
                                            <p>Please wait we are processing your account !...</p>
                                        </div>
                                    </div>
                                    <form id="register_form" class="validate_fields" action="<?php echo base_url(); ?>auth/register" method="post" autocomplete="off">
                                        <input type="hidden" name="hide_value">
                                        <div class="form_data">
                                            <div class="row">
                                                <div class="mb-3 col-lg-6 form-group">
                                                    <label class="form-label" for="useremail">First Name</label>
                                                    <input type="text" class="form-control" placeholder="Enter First Name" name="first_name">        
                                                </div>
                                                <div class="mb-3 col-lg-6 form-group">
                                                    <label class="form-label" for="useremail">Last Name</label>
                                                    <input type="text" class="form-control" placeholder="Enter Last Name" name="last_name">        
                                                </div>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3 col-lg-6 form-group">
                                                    <label class="form-label" for="useremail">Email</label>
                                                    <input type="text" id="check_valid_email" class="form-control" placeholder="Enter Email Id" name="email">
                                                    <span id="email_result" style="float: left;font-size: .875em;"></span>       
                                                </div>
                        
                                                <div class="mb-3 col-lg-6 form-group">
                                                    <label class="form-label" for="username">Phone Number</label>
                                                    <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number">
                                                    <input type="hidden"  class="form-control" name="user_phone">
                                                </div>
                                            </div>
                                            <div class="card-header mt-4">
                                                <h5 class="card-title text-decoration-underline ">Login Credential</h5>
                                            </div>
                                            <div class="row">
                                                <div class="mb-3 col-lg-4 form-group">
                                                    <label class="form-label" for="userpassword">Username</label>
                                                    <input id="check_valid_username" type="text" class="form-control" placeholder="Enter Username" name="username"> 
                                                    <span id="valid_username_result" style="float: left !important;font-size: 14px;/*margin-top: -20px;*/"></span>       
                                                </div>

                                                <div class="mb-3 col-lg-4 form-group">
                                                    <label class="form-label" for="userpassword">Password</label>
                                                    <input type="password" class="form-control" placeholder="Enter Password" name="password">        
                                                </div>
                                                <div class="mb-3 col-lg-4 form-group">
                                                    <label class="form-label" for="userpassword">Confirm Password</label>
                                                    <input type="password" class="form-control" placeholder="Enter Confirm Password" name="repassword">        
                                                </div>

                                                <div class="form-check  col-lg-12">
                                                    <label class="form-check-label form-group" for="auth-terms-condition-check"><input type="checkbox" class="form-check-input" id="auth-terms-condition-check" name="terms">I accept <a href="javascript: void(0);" class="text-reset ">Terms and Conditions</a></label>
                                                    
                                                </div>

                                            
                                            </div>
                                            <div class="row">
                                                <div class="mt-3 text-end">
                                                    <button class="btn btn-primary w-sm waves-effect waves-light proceed_to_package" type="button">Next</button>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="package_data" style="display: none;">
                                            
                                        </div>
                                        <div class="mt-4 text-center">
                                            <p class="text-muted mb-0">Already have an account ? <a href="<?php echo base_url(); ?>login" class="fw-medium text-primary"> Login</a></p>
                                        </div>
                                    </form>
                                </div>
            
                            </div>
                        </div>
                        <div class="mt-5 text-center">
                            <p>© <?php echo date('Y');?> Printadors. Developed by <b>Technologies2Go </b></p>
                        </div>

                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container -->
        </div>

        <!-- JAVASCRIPT -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/jquery/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/metismenu/metisMenu.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/simplebar/simplebar.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/node-waves/waves.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/jquery.counterup/jquery.counterup.min.js"></script>

        <!-- App js -->
        <script src="<?php echo base_url(); ?>assets/minible/js/app.js"></script>

        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>

        <script type="text/javascript">
            $(document).ready(function() {

                var BASE_URL = "<?php echo base_url(); ?>";
                $(document).on('click','.stripe-button-el',function(){
                    var package_name = $(this).parent().find('.stripe-button').data("package");//$(this).parent().find('.pdetails').data('package');//$('.stripe-button').data("package");
                    var package_id = $(this).parent().find('.stripe-button').data("packageid");
                    var price_id = $(this).parent().find('.stripe-button').data("priceid");
                    var package_amount = $(this).parent().find('.stripe-button').data("pamount");
                    // alert('package_name = ' + package_name);
                    // alert('package_id = ' + package_id);
                    // alert('price_id = ' + price_id);
                    // alert('package_amount = ' + package_amount);
                    $("input[name=package_name]").val(package_name);
                    $("input[name=package_id]").val(package_id);
                    $("input[name=price_id]").val(price_id);
                    $("input[name=amount]").val(package_amount);
                    $('#cover-spin').css("display", "block");
                });

                $(document).on('click','#register_verification_submit',function(){
                    var email = $('input[name=email]').val();

                    $('.otp_data_wait ').css("display","block");

                    $('#resend').css('display','inline');
                    jQuery.ajax({
                        type: "POST",
                        data: {
                            'email': email
                        },
                        url: "<?php echo base_url(); ?>" + "welcome/send_mail_verification_code",
                        dataType : 'json',
                        success: function(res) {
                            if (res.type == 'success')
                            {
                                $(".form_data").css('pointer-events','none');
                                $('[name="updated_sent_otp"]').val(res.otp);
                                $('[name="updated_otp_id"]').val(res.otp_id);
                                $('.otp_data').css("display","block");
                                $('.otp_data_wait').css("display","none");

                                swal({
                                    title: "Success!",
                                    text: "Please check your email for verification code.",
                                    icon: "success",
                                    button: "Ok!",
                                });

                                $('#register_verification_submit').addClass('hidden');
                                setTimeout(function(){
                                    $('#resend').removeClass('disabled');
                                    // $('#register_verification_submit').addClass('hidden');
                                    $( "#in" ).hide();
                                    $( "#timer" ).hide();
                                }, 119000);

                                var timeoutHandle;
                                function countdown(minutes) {
                                    var seconds = 60;
                                    var mins = minutes
                                    function tick() {
                                        // alert(seconds);
                                        var counter = document.getElementById("timer");
                                        var current_minutes = mins-1
                                        seconds--;
                                        counter.innerHTML =
                                        current_minutes.toString() + ":"  + String(seconds);
                                        if( seconds > 0 ) {
                                            timeoutHandle=setTimeout(tick, 1000);
                                        } else {
                                            if(mins > 1){
                                                // countdown(mins-1);   never reach “00″ issue solved:Contributed by Victor Streithorst
                                                setTimeout(function () { countdown(mins - 1); }, 1000);
                                            }
                                        }
                                    }
                                    tick();
                               }
                                countdown(2);
                            }
                        }
                    });
                    
                });

                $(document).on('click',".verify_otp", function () {
                    var otp_sent = $('[name=updated_sent_otp]').val();
                    var entered_otp = $('[name=otp_code]').val();
                    var data_otpid = $('[name="updated_otp_id"]').val();
                    var register_type = $('input[name="register_type"]:checked').val();
                    if(entered_otp  == otp_sent){
                        swal({
                            title: 'Success!',
                            timer: 1000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:  "Valid OTP",
                            type: 'success'
                        });
                        // $('#contact_form')[0].submit();
                        $('.otp_data').css("display","none");
                        $('.send_otp').css("display","none");
                        $('#resend').css("display","none");
                        $('.request_verification_code_button').css("display","none");
                        $('.pay_as_go_register').css("display","");
                        
                    }else{
                        swal({
                            title: 'Error!',
                            timer: 2000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:  "Invalid OTP",
                            type: 'error'
                        });
                    }
                });

                $(document).on('click',"#resend", function () {

                    var email = $("input[name=email]").val();
                    jQuery.ajax({
                        type: "POST",
                        data: {
                            'email': email
                        },
                        url: "<?php echo base_url(); ?>" + "welcome/send_mail_verification_code",
                        dataType : 'json',
                        success: function(res) {
                            if (res.type == 'success')
                            {
                                $('[name="updated_sent_otp"]').val(res.otp);
                                $('[name="updated_otp_id"]').val(res.otp_id);

                                swal({
                                    title: "Success!",
                                    text: "Please check your email for verification code.",
                                    icon: "success",
                                    button: "Ok!",
                                });

                                setTimeout(function(){
                                    $('#resend').removeClass('disabled');
                                    $( "#in" ).hide();
                                    $( "#timer" ).hide();
                                }, 119000);

                                var timeoutHandle;
                                function countdown(minutes) {
                                    var seconds = 60;
                                    var mins = minutes
                                    function tick() {
                                        var counter = document.getElementById("timer");
                                        var current_minutes = mins-1
                                        seconds--;
                                        counter.innerHTML =
                                        current_minutes.toString() + ":"  + String(seconds);
                                        if( seconds > 0 ) {
                                            timeoutHandle=setTimeout(tick, 1000);
                                        } else {
                                            if(mins > 1){
                                                setTimeout(function () { countdown(mins - 1); }, 1000);
                                            }
                                        }
                                    }
                                    tick();
                                }
                                countdown(2);
                            }
                        }
                    });
                });

                $( document ).on( "focusout ", "#check_valid_email", function(e){
                    var url = BASE_URL + "auth/check_valid_email";
                    var email = $(this).val();
                    var store_id = $('[name=store_id]').val();
                    // alert(referral_code);
                    // alert(password);  
                    if(typeof(email) != "undefined" && email != ''){
                        $('#email_result').html("");
                        $('#email_result').css('display','block');

                        $.ajax({
                            type: "POST",
                            data: {
                                'email': email,
                                'store_id': store_id
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    // $('#email_result').html("<font color='red'>Email Already Registered</b></font>");
                                    $('#email_result').html("<font color='red'>Already there is a customer in this email.</b><br></font>");
                                    $('#check_valid_email').val('');
                                    // $("input[name=username]").val('');
                                    $('#email_result').delay(2000).fadeOut();
                                    $('.validate_fields').bootstrapValidator('revalidateField', 'email');
                                }else{
                                    $('#email_result').html("<font color='green'>Valid Email</font>");

                                    $('#email_result').delay(2000).fadeOut();
                                    // $("input[name=referral_code]").val('');
                                    // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');

                                }
                            }
                        });
                    }else{

                    }
                });

                $(document).on( "focusout ", "#check_valid_username", function(e){
                    // alert(1);
                    var url = BASE_URL + "auth/check_valid_username";
                    var username = $(this).val();
                    // alert(referral_code);
                    // alert(password);  
                    if(typeof(username) != "undefined" && username != ''){
                        $('#valid_username_result').html("");
                        $('#valid_username_result').css('display','block');

                        $.ajax({
                            type: "POST",
                            data: {
                                'username': username
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    $('#valid_username_result').html("<font color='red'>Username <b>'"+username +"'</b> already exist. </font>");
                                    $('#check_valid_username').val('');
                                    // $('#valid_username_result').delay(5000).fadeOut();
                                    $('.form-validate').bootstrapValidator('revalidateField', 'username');
                                }else{
                                    $('#valid_username_result').html("<font color='green'>Valid Username</font>");

                                    $('#valid_username_result').delay(2000).fadeOut();
                                    // $("input[name=referral_code]").val('');
                                    // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');
                                }
                            }
                        });
                    }else{

                    }
                });

                $(".proceed_to_package").on('click', function () {
                    var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                    var email = $('input[name=email]').val();
                    var user_phone = $('input[name=user_phone]').val();
                    var stripe_publishable_key= "<?php echo $stripe_publishable_key; ?>";
                    if(bootstrapValidator.isValid()){

                        $.ajax({
                            type:'POST',
                            data: {
                                'email': email,
                                'user_phone' : user_phone,
                                'stripe_publishable_key': stripe_publishable_key
                            },
                            url:"<?php echo base_url(); ?>welcome/get_view_ajax/",
                            success:function(msg){
                                $('.package_data').css('display','block');
                                $(".package_data").html(msg);
                                $('.form_data').css('display','none');
                            },
                            error: function(result)
                            {
                                $(".package_data").html("<p><strong style='color:red'>Error while loading payment section</strong></p>"); 
                            },
                            fail:(function(status) {
                                $(".package_data").html("<p><strong style='color:red'>Failed to load payment section</strong></p>");
                            }),
                            beforeSend:function(d){
                                // $('.payment_section_data').html("<center><strong style='color:red'>Please Wait...<br><img height='25' width='120' src='<?php //echo base_url();?>img/ajax-loader.gif' /></strong></center>");
                                $('.payment_option_data').html("<p><strong style='color:red'>Please Wait...<br></strong></p>");
                            }

                        });
                        // $('.form_data').css('display','none');
                        // $('.package_data').css('display','block');
                    }else{
                        $('#register_form').submit();
                    }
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

                $("#phone").mask("999-999-9999");
                $("#phone").intlTelInput({
                    // allowDropdown: false,
                    autoHideDialCode: false,
                    autoPlaceholder: "aggressive",
                    dropdownContainer: "body",
                    // excludeCountries: ["us"],
                    formatOnDisplay: false,
                    geoIpLookup: function(callback) {
                        $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                            var countryCode = (resp && resp.country) ? resp.country : "us";
                            callback(countryCode);
                        });
                    },
                    customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                        return "e.g. " + selectedCountryPlaceholder;
                    },
                    initialCountry: "auto",
                    nationalMode: false,
                    // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do','in'],
                    placeholderNumberType: "MOBILE",
                    preferredCountries: ['us', 'ca','in'],
                    separateDialCode: true,
                    utilsScript: "<?php echo base_url().'assets/countrycode/js/utils.js';?>"
                });
                var entered_phone_number = "<?php echo ((isset($user->phone) && !empty($user->phone)) ? $user->phone : ''); ?>";
                if(entered_phone_number){
                    $("#phone").intlTelInput("setNumber", entered_phone_number);
                }
                var value_count = 1;
                $("#phone").on("change" ,function() {
                    if(value_count > 1){
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });
                $("#phone").on("countrychange" ,function() {
                    if(value_count > 1){
                        $("input[name=phone]").val('');
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });

                // $('.validate_fields').on('submit', function(e) {
                $('.proceed_to_package').on('click', function(e) {
                    // e.preventDefault();
                    $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
                    // $(this).submit();
                });

                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        phone  : {
                            validators: {
                                notEmpty: {
                                    // enabled:false,
                                    message: 'This field is required'
                                },
                                callback: {
                                    message: 'The phone number is not valid',
                                    callback: function(value, validator, $field) {
                                    //  reset();
                                        if ($.trim(value)) {
                                            if ($("#phone").intlTelInput("isValidNumber")) {
                                                //  validMsg.removeClass("hide");
                                            } else {
                                                //  $("input[name=phone]").val('');
                                                return {
                                                    valid: false,
                                                    message: 'The input is not valid'
                                                };
                                            }
                                        }
                                        return true;
                                    }
                                }

                            }
                        },

                        first_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The first name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter first name  like John / Doe'
                                }
                            }
                        },
                        last_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The last name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter last name  like John / Doe'
                                }
                            }
                        },
                        email: {
                            validators: {
                                notEmpty: {
                                    message: 'The field is required '
                                },
                                emailAddress: {
                                    message: 'The input is not a valid email address'
                                }
                            }
                        },
                        username: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 6,
                                    // max: 50,
                                    message: 'The Username should be minimum 6 characters long'
                                },
                            }
                        },
                        terms: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                }
                            }
                        },
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                stringLength: {
                                    min: 6,
                                    // max: 15,
                                    message: 'The password must be more than 5 characters long'
                                },
                            }
                        },
                        repassword: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                identical: {
                                    field: 'password',
                                    message: 'The password does not match'
                                }
                            }
                        }
                    }
                });
            });
        </script>
    </body>

</html>
