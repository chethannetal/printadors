<!DOCTYPE html>
<html lang="en">


  <head>
    <?php
      $data['title'] = 'Printadors :: Login Page';
      $this->load->view('frontend/includes/head',$data);
    ?>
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
      ::placeholder{
        color: #999 !important;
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
                    $changed = $this->input->get('changed');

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
              }else{
                if(isset($changed) && ($changed == 1)){
              ?>
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                  <i class="uil uil-check me-2"></i>
                  Your password has been changed successfully! Thank you.
                  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                  </button>
              </div>
              <?php
                }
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
                    }else{
                      if(isset($changed) && ($changed == 2)){
              ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="uil uil-exclamation-octagon me-2"></i>
                            Failed to Updated Password!
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                            </button>
                        </div>
              <?php
                    }
              }
                ?>
                <div class="row">
                  <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                    <div class="service__left-6">
                      <h2 class="sec-subtile-6">Welcome Back!</h2>
                      <h3 class="sec-title-6 title-anim">Hello again, welcome back!</h3>
                    </div>
                  </div>
                  <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                    <div class="service__right-4">
                      <p>We are constantly rethinking the future by creating the next generation of products, <span>brands
                          and services from a hybrid perspective.</span></p>
                                        </div>
                  </div>
                </div>
                <div class="service__inner-4">
                  <div class="row">
                    <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                      <div class="service__img-left">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/login.png" alt="Service">
                      </div>
                    </div>
                    <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                      <div class="contact__form">
                        <form class="validate_fields" method="post" action="<?php echo base_url(); ?>auth/login" autocomplete="off">
                          <div class="row g-3">
                            <div class="col-xxl-12 col-xl-12 col-12 form-group">
                              <input type="text" id="email" name="username" placeholder="Enter Username" onkeyup="this.value=removeSpaces(this.value);">
                              <div class="woocomerce__signin-formfooter">
                                <a href="<?php echo base_url(); ?>forgot_username" style="float: right;">Forgot Username?</a>
                              </div>
                            </div>
                            <div class="col-xxl-12 col-xl-12 col-12 form-group">
                              <input type="password" name="password" id="userpassword" placeholder="Enter password">
                              <div class="woocomerce__signin-formfooter">
                                <a href="<?php echo base_url(); ?>forgotPassword" style="float: right;">Forgot Password?</a>
                              </div>
                            </div>
                          </div>

                          <div class="row g-3" style="margin-top:20px !important">

                            <div class="col-md-4 col-xxl-4 col-xl-4">
                              <button class="btn-started" type="submit">Login <span><i class="fa-solid fa-arrow-right"></i></span></button>
                            </div>
                            <p>Don’t you have an account? <a href="<?php echo base_url(); ?>register">Sign up</a></p>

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



    <?php
      $this->load->view('frontend/includes/foot');
    ?>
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
                                max: 20,
                                message: 'The password has to be atleast 6-20 characters long'
                            },
                        }
                    }
                }
            });
        });
    </script>

  </body>


</html>
