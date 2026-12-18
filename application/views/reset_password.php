<!doctype html>
<html lang="en">


    <head>

        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Graphic design | Screen Printing | Social Media Graphics| UI/UX Design | Marketing Materials | Color Seperation | DTF | Vectors | Unlimited graphic design | Fast turnaround | Subscription base | Same day Turaround | Printable file ">
        <meta property="og:locale" content="en_US">
        <link rel="canonical" href="https://printadors.com">
        <meta property="og:type" content="website">
        <meta property="og:title" content="Printadors - Unlimited Graphic Design Solution">
        <meta property="og:description" content="Graphic design | Screen Printing | Social Media Graphics| UI/UX Design | Marketing Materials | Color Seperation | DTF | Vectors | Unlimited graphic design | Fast turnaround | Subscription base | Same day Turaround | Printable file">
        <meta property="og:url" content="https://printadors.com/">
        <meta property="og:site_name" content="Unlimited Graphic Design Solution">
        <title>Reset Password |Printadors</title>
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
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-55X2NK75');</script>
        <!-- End Google Tag Manager -->

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
    </head>

    <body class="authentication-bg">
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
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
                                    <?php
                                    if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
                                    ?>
                                      <p class="text-muted">Admin has changed your password, please create your new password.</p>
                                    <?php
                                    }else{
                                    ?>
                                      <p class="text-muted">Sign in to continue to Printadors.</p>
                                    <?php
                                    }
                                    ?>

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

                                <?php
                                if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
                                ?>
                                  <form class="validate_password_fields" method="POST" action="<?php echo base_url(); ?>welcome/password_settings" enctype="multipart/form-data" autocomplete="off">
                                <?php
                                }else{
                                ?>
                                  <form class="validate_password_fields" method="POST" action="<?php echo base_url(); ?>welcome/reset_password" enctype="multipart/form-data" autocomplete="off">
                                <?php
                                }
                                ?>


                                        <div class="mb-3 form-group">
                                            <label class="form-label" for="email">Password</label>
                                            <input type="password" placeholder="New Password" name="password" class="form-control">
                                            <input type="hidden" placeholder="User Id" name="user_id" value="<?php echo((isset($user_id) && !empty($user_id)) ? base64_decode($user_id) : ''); ?>" class="form-control">
                                        </div>

                                        <div class="mb-3 form-group">
                                            <label class="form-label" for="userpassword">Confrim Password</label>
                                            <input type="password" placeholder="Confirm Password" name="repassword" class="form-control">
                                        </div>

                                        <div class="mt-3 text-end">
                                            <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Reset Password</button>
                                        </div>

                                    </form>
                                </div>

                            </div>
                        </div>

                        <div class="mt-5 text-center">
                            <p>© <?php echo date('Y');?> Printadors.</p>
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
                $('.validate_password_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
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
