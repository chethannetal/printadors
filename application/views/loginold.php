<!doctype html>
<html lang="en">

    
    <head>
        
        <meta charset="utf-8" />
        <title>Login |Printadors</title>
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
        <script type="text/javascript">

            setTimeout(function() { $('.alert').alert('close'); }, 5000);
        </script>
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
                    <div class="col-md-8 col-lg-6 col-xl-5">
                        <div class="card">
                        
                            <div class="card-body p-4"> 
                                <div class="text-center mt-2">
                                    <h5 class="text-primary">Welcome Back !</h5>
                                    <p class="text-muted">Sign in to continue to Printadors.</p>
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
                                    

                                    <form class="validate_fields" method="post" action="<?php echo base_url(); ?>auth/login" autocomplete="off">
        
                                        <div class="mb-3 form-group">
                                            <div class="float-end">
                                                <a href="<?php echo base_url(); ?>forgot_username" class="text-muted">Forgot Username?</a>
                                            </div>
                                            <!-- <label class="form-label" for="email">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" placeholder="Enter Email"> -->
                                            <label class="form-label" for="email">Username</label>
                                            <input type="text" class="form-control" id="email" name="username" placeholder="Enter Username" onkeyup="this.value=removeSpaces(this.value);">
                                        </div>
                
                                        <div class="mb-3 form-group">
                                            <div class="float-end">
                                                <a href="<?php echo base_url(); ?>forgotPassword" class="text-muted">Forgot Password?</a>
                                            </div>
                                            <label class="form-label" for="userpassword">Password</label>
                                            <input type="password" name="password" class="form-control" id="userpassword" placeholder="Enter password">
                                        </div>
                
                                        <!-- <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="auth-remember-check">
                                            <label class="form-check-label" for="auth-remember-check">Remember me</label>
                                        </div> -->
                                        
                                        <div class="mt-3 text-end">
                                            <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Log In</button>
                                        </div>
            

                                        <div class="mt-4 text-center">
                                            <p class="mb-0">Don't have an account ? <a href="<?php echo base_url(); ?>register" class="fw-medium text-primary"> Signup now </a> </p>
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

        <script src="<?php echo base_url(); ?>assets/global/js/bootstrapValidator.min.js"></script>
        <script>
            function removeSpaces(string) {
                // return string.split(' ').join('');
                return string.replace(/[` @()|+\=?;:'",<>\{\}\[\]\\\/]/, '');
            }
        </script>
        <script type="text/javascript">
            $(document).ready(function() {
                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        // email: {
                        //     validators: {
                        //         notEmpty: {
                        //             message: 'This filed is required '
                        //         },
                        //         emailAddress: {
                        //             message: 'The input is not a valid email address'
                        //         }
                        //     }
                        // },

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
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'The field is required '
                                },
                                stringLength: {
                                    min: 6,
                                    max: 30,
                                    message: 'The password has to be atleast 5-16 characters long'
                                },
                            }
                        }
                    }
                });
            });
        </script>

    </body>
</html>
