<!doctype html>
<html lang="en">

    
    <head>
        
        <meta charset="utf-8" />
        <title>Printadors | Recovery Password</title>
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
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <script type="text/javascript">

            setTimeout(function() { $('.alert').alert('close'); }, 5000);
        </script>

    </head>

    <body class="authentication-bg">
        <div class="account-pages my-5  pt-sm-5">
            <div class="container">
                <div class="row justify-content-center">

                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div>
                            
                            <a href="index.html" class="mb-5 d-block auth-logo">
                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60" class="logo logo-dark">
                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="" height="60" class="logo logo-light">
                            </a>
                            <div class="card">
                               
                                <div class="card-body p-4"> 
    
                                    <div class="text-center mt-2">
                                        <h5 class="text-primary">Username Recovery</h5>
                                        <p class="text-muted">We'll send you instructions in email.</p>
                                    </div>
                                    <div class="p-2 mt-4">
                                        <!-- <div class="alert alert-success text-center mb-4" role="alert">
                                            Enter your Email and instructions will be sent to you!
                                        </div> -->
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
                                        <form id="recovery_form" class="validate_fields" method="post" action="<?php echo base_url(); ?>forgot_username" autocomplete="off">
            
                                            <div class="mb-3 form-group">
                                                <label class="form-label" for="useremail">Email</label>
                                                <input id="user_email" type="email" class="form-control" placeholder="Email" name="email" required="required" data-error="Email is required.">
                                                <span id="valid_email_result" style="text-align: left;font-size: .875em;"></span>
                                            </div>
                                            
                                            <div class="mt-3 text-end">
                                                <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Submit</button>
                                            </div>
                
    
                                            <div class="mt-4 text-center">
                                                <p class="mb-0">Remember It ? <a href="<?php echo base_url(); ?>login" class="fw-medium text-primary"> Signin </a></p>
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

        <script src="<?php echo base_url(); ?>assets/global/js/bootstrapValidator.min.js"></script>
        <script type="text/javascript">
            $(document).ready(function() {

                $(".validate_fields").submit(function(e, data) {
                    e.preventDefault();
                    var BASE_URL = "<?php echo base_url(); ?>welcome/get_user_entity_types";
                    var email = $('#user_email').val();
                    var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                    if(typeof(email) != "undefined" && email != '') {
                        if(bootstrapValidator.isValid()){
                            $.ajax({
                                type: "POST",
                                data: {
                                    'email': email,
                                },
                                url: BASE_URL,
                                success: function (data) {
                                    // alert(data);
                                    // die;
                                    if(data == 'none'){
                                        $('#valid_email_result').html("<font color='red'>Account not exist with this email  <b>"+email+"</b>. Please check your email.</font>");
                                        $('#valid_email_result').delay(5000).fadeOut();
                                        swal({
                                            title: "Warning!",
                                            html : true,
                                            text: "Account not exist with this email  <b>"+email+"</b>. Please check your email.",
                                            icon: "warning",
                                            button: "Ok!",
                                            type: 'warning'
                                        });
                                    }else{
                                        $('#recovery_form')[0].submit();
                                    }
                                },
                            });
                        }
                    }else{
                        swal({
                            title: "Warning!",
                            text: "Enter Your Email",
                            icon: "warning",
                            button: "Ok!",
                            type: 'warning'
                        });
                    }
                });
                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        email: {
                            validators: {
                                notEmpty: {
                                    message: 'This filed is required '
                                },
                                emailAddress: {
                                    message: 'The input is not a valid email address'
                                }
                            }
                        },
                    }
                });
            });


        </script>
    </body>

</html>
