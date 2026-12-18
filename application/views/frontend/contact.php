<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style type="text/css">
      .contact__form input {
        margin-bottom: 10px;
      }
      .contact__form textarea {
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
  <!-- Header area start -->
      <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  
  <!-- Header area end -->


  <!-- Offcanvas area start -->
  
  <!-- Offcanvas area end -->

  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
        <section class="contact__area-6">
          <div class="container g-0 pt-120 pb-110">
            <span class="line-3"></span>
            <div class="row">
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                <div class="sec-title-wrapper">
                  <h2 class="sec-title-2 animation__char_come">Let’s get in touch</h2>
                </div>
              </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                <div class="contact__text">
                  <!-- <p>Great! We're excited to hear from you and let's start something special together. call us for any enquiry.</p> -->
                  <p>Great! We're excited to hear from you and look forward to start something special together.  Please reach out with any enquiries.</p>
                </div>
              </div>
            </div>
            <div class="row contact__btm">
              <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                <div class="contact__info">
                  <h3 class="sub-title-anim-top animation__word_come">Don't be afraid! <br>Say Hello</h3>
                  <ul>
                    <!-- <li><a href="tel:+(2)578365379">+(2) 578 - 365 - 379</a></li> -->
                    <li><a href="mailto:info@printadors.com">info@printadors.com</a></li>
                    <li><span>10701 Corporate Drive, Suite 378 Stafford, <br> Texas 77477</span></li>
                  </ul>
                </div>
              </div>
              <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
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
                <div class="contact__form">
                  <form class="validate_fields" id="contact_form" action="<?php echo base_url(); ?>contact" method="POST">
                    <input type="text" name="hide_value" placeholder="Name *" style="display: none;">
                    <input type="text" name="requested_code" placeholder="Name *" value="ABC123XYZ" style="display: none;">
                    <div class="row g-3">
                      <div class="col-xxl-6 col-xl-6 col-12 form-group">
                        <input type="text" name="name" placeholder="Name *">
                      </div>
                      <div class="col-xxl-6 col-xl-6 col-12 form-group">
                        <input type="email" name="email" placeholder="Email *">
                      </div>
                    </div>
                    <div class="row g-3">
                      <div class="col-xxl-6 col-xl-6 col-12 form-group">
                        <input type="text" name="contact_phone" id="phone" placeholder="Phone *">
                        <input type="hidden" class="input"  name="country_phone" placeholder="Phone Number"/>
                      </div>
                      <div class="col-xxl-6 col-xl-6 col-12 form-group">
                        <input type="text" name="subject" placeholder="Subject *">
                      </div>
                    </div>
                    <div class="row g-3">
                      <div class="col-12 form-group">
                        <textarea name="message" placeholder="Messages *"></textarea>
                      </div>
                    </div>

                    <div class="row g-3 mt-2">
                      <div class="col-xxl-6 col-xl-6 col-12 form-group">
                        <script src='https://www.google.com/recaptcha/api.js'></script>
                        <div class="g-recaptcha" data-sitekey="6LfrkZ0pAAAAAOcxNYqqTKLNK38l93YJaB3cR7Hl"></div> <!-- Site Key -->
                      <!-- Site Key -->
                      </div>
                    </div>

                    <div class="row g-3" style="margin-top:10px">
                      <div class="col-md-6 col-xxl-6 col-xl-6">
                        <!-- <button class="btn-started" type="submit">Submit <span><i
                          class="fa-solid fa-arrow-right"></i></span></button> -->
                          <button class="btn-started" id="contact_submit">Submit <span><i
                          class="fa-solid fa-arrow-right"></i></span></button>
                          
                      </div>
                    </div>
                  </form>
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
    <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
    <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
    <script src="<?php echo base_url(); ?>assets/global/js/bootstrapValidator.min.js"></script>
    <script type="text/javascript">
        $(document).ready(function() {

          $(document).on('click','#contact_submit',function(){
            var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
            if(bootstrapValidator.isValid()){
              // alert('yes');
              if(grecaptcha.getResponse() === "") {
                // alert('Error: \n please validate the Captcha test');
                swal({
                   title: "Warning!",
                   text: "please validate the Captcha test",
                   icon: "warning",
                   button: "Ok!",
                });
             }else{
              $("input[name=country_phone]").val($("#phone").intlTelInput("getNumber"));
              $('#contact_form')[0].submit();
             }
            }else{
              // alert('no');
              swal({
                 title: "Warning!",
                 text: "Please fill all required fields",
                 icon: "warning",
                 button: "Ok!",
              });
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
            var entered_phone_number = "<?php echo (!empty($phone))? $phone : '';?>";
            if(entered_phone_number){
            $("#phone").intlTelInput("setNumber", entered_phone_number);
            }
            var value_count = 1;
            $("#phone").on("change" ,function() {
              if(value_count > 1){
                $('.validate_fields').bootstrapValidator('revalidateField', 'contact_phone');
              }
              value_count ++;
            });
            $("#phone").on("countrychange" ,function() {
              if(value_count > 1){
             $("input[name=contact_phone]").val('');
             $('validate_fields').bootstrapValidator('revalidateField', 'contact_phone');
            }
            value_count ++;
            });

            $('.validate_fields').on('submit', function(e) {
              // e.preventDefault();
              $("input[name=country_phone]").val($("#phone").intlTelInput("getNumber"));
              // $(this).submit();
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

                    name: {
                        validators: {
                            notEmpty: {
                                message: 'This is a required field'
                            },
                        }
                    },
                    subject: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                    contact_phone  : {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            },
                            callback: {
                                message: 'The password is not valid',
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
                    message: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    }
                }
            });
        });
    </script>

</body>


</html>