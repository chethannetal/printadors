<!DOCTYPE html>
<html lang="en">


  <head>
    <?php 
      $data['title'] = 'Printadors :: Forgot Username';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style type="text/css">
      .contact__form input {
        margin-bottom: 10px;
      }
      .help-block{
          color: #fa6374;
      }
      .form-group.has-error > input {
          border-color: #fa6374;
          padding-right: calc(1.5em + 0.94rem);
          background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23f46a6a'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23f46a6a' stroke='none'/%3e%3c/svg%3e");
          background-repeat: no-repeat;
          background-position: right calc(0.375em + 0.235rem) center;
          background-size: calc(0.75em + 0.47rem) calc(0.75em + 0.47rem);
      }
      .form-group.has-success > input {
          border-color: var(--bs-form-valid-border-color);
          padding-right: calc(1.5em + 0.94rem);
          background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 8 8'%3e%3cpath fill='%2334c38f' d='M2.3 6.73.6 4.53c-.4-1.04.46-1.4 1.1-.8l1.1 1.4 3.4-3.8c.6-.63 1.6-.27 1.2.7l-4 4.6c-.43.5-.8.4-1.1.1z'/%3e%3c/svg%3e");
          background-repeat: no-repeat;
          background-position: right calc(0.375em + 0.235rem) center;
          background-size: calc(0.75em + 0.47rem) calc(0.75em + 0.47rem);
      }
    </style>
  </head>


  <body>
    <?php
      $this->load->view('google_analytics_body_tag'); 
    ?>
    <?php 
      $this->load->view('frontend/includes/header'); 
    ?> 

    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <section class="service__area-4" style="padding-top: 50px;">
              <div class="container g-0 line_4 pt-150 pb-140">
                <!-- <div class="line-col-4">
                  <div></div>
                  <div></div>
                  <div></div>
                  <div></div>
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

                <div class="row">
                  <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                    <div class="service__left-6">
                      <h2 class="sec-subtile-6">Username Recovery!</h2>
                      <h3 class="sec-title-6 title-anim">Opps! No worries just a click away to username recovery</h3>
                    </div>
                  </div>
                  <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                    <div class="service__right-4">
                      <p>To recover your username, please enter your registered email address.  We will send instructions to your email.</span></p>
                    </div>
                  </div>
                </div>
                <div class="service__inner-4">
                  <div class="row">
                    <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                      <div class="service__img-left">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/service/4/service-1.png" alt="Service">
                      </div>
                    </div>
                    <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                     <div class="contact__form">
                        <form id="recovery_form" class="validate_fields" method="post" action="<?php echo base_url(); ?>forgot_username" autocomplete="off">
                          <div class="row g-3">
                            <div class="col-xxl-12 col-xl-12 col-12 form-group">
                              <input id="user_email" type="email" placeholder="Email" name="email" required="required" data-error="Email is required.">
                              <span id="valid_email_result" style="text-align: left;font-size: .875em;"></span>
                            </div>                                    
                          </div>                    
                          <div class="row g-3" style="margin-top: 10px">
                              <div class="col-md-6 col-xxl-6 col-xl-6">
                                <button class="btn-started" type="submit">Submit <span><i class="fa-solid fa-arrow-right"></i></span></button>
                              </div>
                              <p>Remember It ? <a href="<?php echo base_url(); ?>login">Login</a></p>
                          </div>
                        </form>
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

    <script src="<?php echo base_url(); ?>assets/global/js/bootstrapValidator.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {

            $(".validate_fields").submit(function(e, data) {
                e.preventDefault();
                e.stopImmediatePropagation();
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
                                    $('#valid_email_result').html("<font color='red'>The account associated with the email <b>"+email+"</b> does not exist.  Please verify your email address.</font>");
                                    $('#valid_email_result').delay(5000).fadeOut();
                                    swal({
                                        title: "Warning!",
                                        html : true,
                                        text: "The account associated with the email <b>"+email+"</b> does not exist.  Please verify your email address.",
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