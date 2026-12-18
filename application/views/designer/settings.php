<!doctype html>
<html lang="en">
   <head>
        <?php 
            $data['title'] = 'Designer :: Profile Settings | Printadors';
            $this->load->view('designer/includes/head',$data); 
        ?>
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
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
        <style>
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
   <body>
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php 
            $this->load->view('designer/includes/header'); 
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php 
            $data['page'] = 'settings';
            $this->load->view('designer/includes/sidebar',$data); 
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
                                <div id="cover-spin">
                                    <div class="loader_content">
                                        <p>Please wait we are processing!...</p>
                                    </div>
                                </div>
                                <?php  $get_designer_address = ($designer_details->id) ? $this->CommonModel->get_address($designer_details->id, 'designer') : ''; ?>
                                <div class="col-lg-12 ms-lg-auto">
                                    <div class="mt-5 mt-lg-4">
                                       <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>designer/settings" autocomplete="off">     
                                            <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : ''); ?>" name="designer_id">
                                            <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_designer_address->id) && !empty($get_designer_address->id)) ? $get_designer_address->id : ''); ?>" name="address_id">                                      
                                            <div class="row">                                  
                                                <div class="row g-3">
                                                
                                                    <div class="col-lg-3 form-group">
                                                        <div>
                                                            <label for="star_value-field" class="form-label">First Name</label>
                                                            <input type="text" id="star_value-field" class="form-control" placeholder="Enter First Name" name="first_name" autocomplete="off" value="<?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 form-group">
                                                        <div>
                                                            <label for="employee-field" class="form-label">Last Name</label>
                                                            <input type="text" id="employee-field" class="form-control" placeholder="Enter Last Name" name="last_name" value="<?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 form-group">
                                                        <div>
                                                            <label for="owner-field" class="form-label">Contact Email</label>
                                                            <input type="text" id="check_valid_email" class="form-control" placeholder="Enter Email Id" name="email" value="<?php echo ((isset($designer_details->email) && !empty($designer_details->email)) ? $designer_details->email : ''); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3 form-group">
                                                        <div>
                                                            <label for="owner-field" class="form-label">Contact Number</label>
                                                            <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number">
                                                            <input type="hidden"  class="form-control" name="user_phone">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">                                  
                                                <div class="row g-3">
                                                   
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="owner-field" class="form-label">Address1</label>
                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Address1" name="address1" value="<?php echo ((isset($get_designer_address->address1) && !empty($get_designer_address->address1)) ? $get_designer_address->address1 : ''); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="owner-field" class="form-label">Address2</label>
                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Address2" name="address2" value="<?php echo ((isset($get_designer_address->address2) && !empty($get_designer_address->address2)) ? $get_designer_address->address2 : ''); ?>">
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="industry_type-field" class="form-label">Country</label>
                                                            <select name="country" id="country" class="form-control select">
                                                                <option value="<?php echo $get_designer_address->country;?>" 
                                                                    <?php
                                                                       if(isset($get_designer_address->country) && !empty($get_designer_address->country)){
                                                                          echo "selected";
                                                                       }
                                                                    ?>
                                                                >
                                                                    <?php echo ((isset($get_designer_address->country) && !empty($get_designer_address->country)) ? $this->CommonModel->get_location_name($get_designer_address->country) :''); ?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="industry_type-field" class="form-label">State</label>
                                                            <select name="state" id="state" class="form-control">
                                                                <option value="<?php echo $get_designer_address->state;?>" 
                                                                    <?php
                                                                       if(isset($get_designer_address->state) && !empty($get_designer_address->state)){
                                                                          echo "selected";
                                                                       }
                                                                    ?>
                                                                >
                                                                    <?php echo ((isset($get_designer_address->state) && !empty($get_designer_address->state)) ? $this->CommonModel->get_location_name($get_designer_address->state) :''); ?>
                                                                </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row">                                  
                                                <div class="row g-3">
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="owner-field" class="form-label">City</label>
                                                            <select name="city" id="city" class="form-control">
                                                                <option value="<?php echo $get_designer_address->city;?>" 
                                                                    <?php
                                                                       if(isset($get_designer_address->city) && !empty($get_designer_address->city)){
                                                                          echo "selected";
                                                                       }
                                                                    ?>
                                                                >
                                                                    <?php echo ((isset($get_designer_address->city) && !empty($get_designer_address->city)) ? $this->CommonModel->get_location_name($get_designer_address->city) :''); ?>
                                                                 </option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-3">
                                                        <div>
                                                            <label for="owner-field" class="form-label">Zip Code</label>
                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode" value="<?php echo ((isset($get_designer_address->zipcode) && !empty($get_designer_address->zipcode)) ? $get_designer_address->zipcode : ''); ?>">
                                                        </div>
                                                    </div>
                                                  
                                                </div>
                                            </div>
                                           
                                            <div class="d-flex flex-wrap gap-3 mt-3 float-end" style="">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light w-md" id="update_profle">Update</button>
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

                  <div class="row">
                     <div class="col-lg-12">
                        <div class="card">
                           <div class="card-body">
                              <h4 class="card-title">Password Settings</h4>
                              <div class="row">
                                <div class="col-lg-12 ms-lg-auto">
                                    <div class="mt-5 mt-lg-4">
                                       <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>designer/password_settings" method="POST" autocomplete="off">
                                          <input type="hidden" name="user_id" value="<?php echo (isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : '' ?>" id="demo-hor-inputemail" class="form-control">
                                          <div class="setting-item">
                                             <div class="row"> 
                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Current Password</label>
                                                      <input type="password" id="oldpassword" class="form-control" placeholder="Enter Current Password" name="oldpassword">
                                                      <span id="add_result"><span id="result"></span></span>
                                                   </div>
                                                </div>

                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">New Password</label>
                                                      <input type="password" id="star_value-field" class="form-control password" placeholder="Enter Password" name="password">
                                                   </div>
                                                </div>

                                                <div class="col-lg-3 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Confirm Password</label>
                                                      <input type="password" id="star_value-field" class="form-control repassword" placeholder="Enter Confirm Password" name="repassword">
                                                   </div>
                                                </div>

                                             </div>
                                             <!-- row -->
                                          </div>
                                          <div class="row justify-content-end float-end" >
                                             <div class="col-sm-12">
                                                <div class="d-flex flex-wrap gap-3">
                                                   <button type="submit" class="btn btn-primary waves-effect waves-light w-md" id="update_password">Update</button>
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
               $this->load->view('designer/includes/footer'); 
            ?>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <!-- JAVASCRIPT -->
      <?php 
         $this->load->view('designer/includes/foot'); 
      ?>

        <script src="<?php echo base_url();?>assets/global/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url();?>assets/countrycode/js/intlTelInput.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <script type="text/javascript">
            $(document).ready( function () {

                $(document).on('click','#update_profle',function(){
                    var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                    if(bootstrapValidator.isValid()){
                        $('#cover-spin').css("display", "block");
                    }
                });

                $(document).on('click','#update_password',function(){
                    var bootstrapValidator = $('.reset_password').data('bootstrapValidator');
                    if(bootstrapValidator.isValid()){
                        $('#cover-spin').css("display", "block");
                    }
                });

                var BASE_URL = "<?php echo base_url(); ?>";
                $( document ).on( "focusout ", "#oldpassword", function(e){
                    // alert(1);
                    var url = BASE_URL + "welcome/check_current_password";
                    var password = $(this).val();
                    
                    if(typeof(password) != "undefined" && password != ''){
                        // alert(url);
                        $.ajax({
                            type: "POST",
                            data: {
                                'password': password
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                // alert(data.status);
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    $('#result').html("<font color='green'>Valid Password</font>");
                                    // $('#add_result').html("<span id='result'></span>");
                                    $('#authe').removeClass( "disabled" );
                                }else{
                                    // $(this).val('0');
                                    // alert('Invalid Current Password');
                                    $('#result').html("<font color='red'>Invalid Password. You have entered '<b>" + password + "'</></font>");
                                    // $('#add_result').html("<span id='result'></span>");
                                    $('#authe').addClass( "disabled" );
                                    $("input[name=oldpassword]").val('');
                                    $('.reset_password').bootstrapValidator('revalidateField', 'oldpassword');
                                }
                            }
                        });
                    }else{

                    }
                });

                $('.reset_password').bootstrapValidator({
                    message: 'This value is not valid',
                    feedbackIcons: {
                        valid: 'glyphicon glyphicon-ok',
                        invalid: 'glyphicon glyphicon-remove',
                        validating: 'glyphicon glyphicon-refresh'
                    },
                    fields: {
                        oldpassword: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                stringLength: {
                                    min: 6,
                                    //max: 15,
                                    message: 'The password must be more than 5 characters long'
                                },
                            }
                        },
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                stringLength: {
                                    min: 6,
                                    //max: 15,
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
                var entered_phone_number = "<?php echo ((isset($designer_details->phone) && !empty($designer_details->phone)) ? $designer_details->phone : ''); ?>";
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


                $('#country').select2({
                    placeholder: "Search Country",
                    width: '100%',
                    language: {
                        noResults: function (params) {
                            return "No country were found";
                        }
                    },
                    allowClear: true,
                    maximumSelectionSize: 1,
                    minimumInputLength:0,
                    ajax: {
                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_country',
                        dataType: 'json',
                        async: true,
                        data:{
                            pagination:false
                        },
                        data: function (keyword) {
                            return {
                                search_param : keyword.term,

                            };
                        },
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function(value) {
                                    return {
                                        text : value.location,
                                        id : value.slug,
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    escapeMarkup: function (markup) { return markup; },
                });
                $('#state').select2({
                    placeholder: "Search State",
                    width: '100%',
                    language: {
                        noResults: function (params) {
                            return "No State were found";
                        }
                    },
                    allowClear: true,
                    maximumSelectionSize: 1,
                    minimumInputLength:0,
                    ajax: {
                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_state',
                        dataType: 'json',
                        async: true,
                        data:{
                            pagination:false
                        },
                        data: function (keyword) {
                            return {
                                search_param : keyword.term,
                                parent_id : $('#country').val(),
                            };
                        },
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function(value) {
                                    return {
                                        text : value.location_code + ' - ' + value.location,
                                        id : value.slug,
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    escapeMarkup: function (markup) { return markup; },
                });

                $('#city').select2({
                    placeholder: "Search City",
                    width: '100%',
                    language: {
                        noResults: function (params) {
                            return "No City were found";
                        }
                    },
                    allowClear: true,
                    maximumSelectionSize: 1,
                    minimumInputLength:0,
                    ajax: {
                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_city',
                        dataType: 'json',
                        async: true,
                        data:{
                            pagination:false
                        },
                        data: function (keyword) {
                            return {
                                search_param : keyword.term,
                                parent_id : $('#state').val(),
                            };
                        },
                        processResults: function (data) {
                            return {
                                results: $.map(data.data, function(value) {
                                    return {
                                        text : value.location,
                                        id : value.slug,
                                    }
                                })
                            };
                        },
                        cache: true
                    },
                    escapeMarkup: function (markup) { return markup; },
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