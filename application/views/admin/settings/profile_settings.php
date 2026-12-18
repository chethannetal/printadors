<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Profile Settings | Printadors';
         $this->load->view('admin/includes/head',$data); 
      ?>
      <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
      <style type="text/css">
         .setting-item {
         padding: 20px;
         position: relative;
         }
         .form-control:active, .gridjs-input:active, .form-control:focus, .gridjs-input:focus {
         border-color: #ccd2da;
         box-shadow: 0 1px 1px rgb(226 229 236 / 25%), 0 2px 2px rgb(226 229 236 / 20%), 0 4px 4px rgb(226 229 236 / 15%), 0 8px 8px rgb(226 229 236 / 10%);
         }
      </style>
   </head>
   <body>
      <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php 
            $this->load->view('admin/includes/header'); 
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php 
            $data['page'] = 'settings';
            $data['sub_page'] = 'profile_settings';
            $this->load->view('admin/includes/sidebar',$data); 
         ?>
         <?php
            $user = $this->aauth->get_user();
            $user_id = (isset($user->id) && !empty($user->id)) ? $user->id : '';
         ?>
         <!-- Left Sidebar End -->
         <!-- ============================================================== -->
         <!-- Start right Content here -->
         <!-- ============================================================== -->
         <div class="main-content">
            <div class="page-content">
               <div class="container-fluid">
                  <!-- start page title -->
                  <div class="row">
                     <div class="col-12">
                        <div class="page-title-box d-flex align-items-center justify-content-between">
                           <h4 class="mb-0">Profile Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Profile Settings</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end page title -->
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="card">
                           <div class="card-body">
                              <h4 class="card-title">Profile Settings</h4>
                              <div class="row">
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
                                 <div class="col-lg-12 ms-lg-auto">
                                    <div class="mt-5 mt-lg-4">
                                       <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>admin/profile_settings" enctype="multipart/form-data" autocomplete="off">
                                          <input type="hidden" name="user_id" value="<?php echo (isset($user->id) && !empty($user->id)) ? $user->id : '' ?>" id="demo-hor-inputemail" class="form-control">
                                          <div class="setting-item">
                                             <div class="row"> 
                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">First Name</label>
                                                      <input type="text" id="star_value-field" class="form-control" placeholder="Enter First Name" name="fname" value="<?php echo (isset($user->fname) && !empty($user->fname)) ? $user->fname : '' ?>">
                                                   </div>
                                                </div>

                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Last Name</label>
                                                      <input type="text" id="star_value-field" class="form-control" placeholder="Enter Last Name" name="lname" value="<?php echo (isset($user->lname) && !empty($user->lname)) ? $user->lname : '' ?>">
                                                   </div>
                                                </div>

                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Email Id</label>
                                                      <input type="text" id="star_value-field" class="form-control" placeholder="Enter Email Id" value="<?php echo (isset($user->email) && !empty($user->email)) ? $user->email : '' ?>" readonly>
                                                   </div>
                                                </div>

                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Phone Number</label>
                                                      <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($user->phone) && !empty($user->phone)) ? $user->phone : ''); ?>">
                                                      <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($user->phone) && !empty($user->phone)) ? $user->phone : ''); ?>">
                                                   </div>
                                                </div>

                                             </div>
                                             <!-- row -->
                                          </div>
                                          <div class="setting-item">
                                             <div class="row"> 
                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Update Icon</label>
                                                      <input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="profile_icon">
                                                   </div>
                                                </div>
                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Profile Icon</label>
                                                      <div> <img class="card-img img-fluid" src="<?php echo base_url().$user->profile_icon; ?>" alt="" style="width:100px"></div>
                                                      
                                                   </div>
                                                </div>

                                             </div>
                                             <!-- row -->
                                          </div>
                                          <div class="row justify-content-end float-end" >
                                             <div class="col-sm-12">
                                                <div class="d-flex flex-wrap gap-3">
                                                   <button type="submit" class="btn btn-primary waves-effect waves-light w-md">Submit</button>
                                                </div>
                                             </div>
                                          </div>
                                       </form>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end row -->
               </div>
               <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php 
               $this->load->view('admin/includes/footer'); 
            ?>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <!-- JAVASCRIPT -->
      <?php 
         $this->load->view('admin/includes/foot'); 
      ?>

      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
      <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
      <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>

      <script type="text/javascript">
         $(document).ready( function () {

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

            $('.validate_fields').on('submit', function(e) {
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
                                // enabled:true,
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

                    fname: {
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
                    lname: {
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
                }
            });
         });

      </script>
   </body>
</html>