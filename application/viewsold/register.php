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
                                    <h5 class="text-primary">Register Account</h5>
                                    <p class="text-muted">Create your Printadors account now.</p>
                                </div>
                                <div class="p-2 mt-4">
                                    <form action="index.html">
                                      <div class="mb-3">
                                            <label class="form-label" for="useremail">First Name</label>
                                            <input type="email" class="form-control" id="useremail" placeholder="Enter First Name">        
                                        </div>
                                          <div class="mb-3">
                                            <label class="form-label" for="useremail">Last Name</label>
                                            <input type="email" class="form-control" id="useremail" placeholder="Enter Last Name">        
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label" for="useremail">Email</label>
                                            <input type="email" class="form-control" id="useremail" placeholder="Enter email">        
                                        </div>
                
                                        <div class="mb-3">
                                            <label class="form-label" for="username">Phone Number</label>
                                            <input type="text" class="form-control" id="username" placeholder="Enter Phone Number">
                                        </div>
                
                                        <div class="mb-3">
                                            <label class="form-label" for="userpassword">Username</label>
                                            <input type="text" class="form-control" id="userpassword" placeholder="Enter Username">        
                                        </div>

                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="auth-terms-condition-check">
                                            <label class="form-check-label" for="auth-terms-condition-check">I accept <a href="javascript: void(0);" class="text-reset ">Terms and Conditions</a></label>
                                        </div>

                                    
                                        
                                        <div class="mt-3 text-end">
                                            <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Register</button>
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

    </body>

</html>
