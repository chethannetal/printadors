<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Manage Contractor | Printadors';
            $this->load->view('admin/includes/head',$data);
        ?>
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />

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
                $this->load->view('admin/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'contractor';
                $this->load->view('admin/includes/sidebar',$data);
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
                                    <h4 class="mb-0">New Contractor</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">New Contractor</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">

                                <div id="cover-spin">
                                   <div class="loader_content">
                                      <p>Please wait we are processing!...</p>
                                   </div>
                                </div>

                                <div class="card" style="margin-bottom: 0px;">
                                    <div class="card-body">
                                        <h4 class="card-title">New Contractor Form
                                            <a href="<?php echo base_url(); ?>admin/contractors" class="btn btn-sm btn-primary float-end " > <i class="fa fa-arrow-left"> </i> Back to Contractors</a>
                                        </h4>
                                    </div>
                                </div>
                                <div class="card">
                                    <div class="card-body">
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
                                                <div class="col-lg-12">
                                                    <div class="mt-4">
                                                        <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_contractor" autocomplete="off">
                                                            <div class="card-header">
                                                                <h5 class="card-title text-decoration-underline ">Contractor Details</h5>
                                                            </div>
                                                            <div class="row">
                                                                <div class="row g-3">

                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="star_value-field" class="form-label">First Name</label>
                                                                            <input type="text" id="star_value-field" class="form-control" placeholder="Enter First Name" name="first_name" autocomplete="off">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="employee-field" class="form-label">Last Name</label>
                                                                            <input type="text" id="employee-field" class="form-control" placeholder="Enter Last Name" name="last_name">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Contact Email</label>
                                                                            <input type="text" id="check_valid_email" class="form-control" placeholder="Enter Email Id" name="email">
                                                                            <span id="email_result" style="float: left;font-size: .875em;"></span>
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
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Percentage to be Paid</label>
                                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Percentage to be Paid" name="contractor_percentage">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Referral Code</label>
                                                                            <input type="text" id="check_referral_code" class="form-control" placeholder="Enter Referral Code" name="referral_code" onkeyup="this.value=onlyCharinterger(this.value);">
                                                                            <span id="referral_result" style="float: left;font-size: .875em;"></span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Contact Type</label>
                                                                            <select class="form-control" name="contractor_type">
                                                                              <option value="">Select Contact Type</option>
                                                                              <option value="Sales">Sales</option>
                                                                              <option value="Marketing">Marketing</option>
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Address1</label>
                                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Address1" name="address1">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="row g-3">
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Address2</label>
                                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Address2" name="address2">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="industry_type-field" class="form-label">Country</label>
                                                                            <select name="country" id="country" class="form-control select">
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="industry_type-field" class="form-label">State</label>
                                                                            <select name="state" id="state" class="form-control">
                                                                            </select>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">City</label>
                                                                            <select name="city" id="city" class="form-control">
                                                                            </select>
                                                                        </div>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="row g-3">
                                                                    <div class="col-lg-3">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Zip Code</label>
                                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="card-header mt-4">
                                                                <h5 class="card-title text-decoration-underline ">Login Credential</h5>
                                                            </div>

                                                            <div class="row">
                                                                <div class="row g-3">
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Username</label>
                                                                            <input type="text" id="owner-field" class="form-control" placeholder="Enter Username" name="username" readonly="" style="pointer-events: none" >
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Password</label>
                                                                            <input type="password" id="owner-field" class="form-control" placeholder="Enter Password" name="password">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-lg-3 form-group">
                                                                        <div>
                                                                            <label for="owner-field" class="form-label">Confirm Password</label>
                                                                            <input type="password" id="owner-field" class="form-control" placeholder="Enter Confirm Password" name="repassword">
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                            <div class="d-flex flex-wrap gap-3 mt-3 float-end" style="">
                                                                <button type="submit" class="btn btn-primary waves-effect waves-light w-md">Submit</button>
                                                            </div>
                                                        </form>
                                                    </div>
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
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

        <?php
            $this->load->view('admin/includes/foot');
        ?>

        <script src="<?php echo base_url();?>assets/global/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url();?>assets/countrycode/js/intlTelInput.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <script type="text/javascript">
            function onlyCharinterger(string) {
                return string.replace(/[^0-9A-Za-z]/, '');
            }
            $('.validate_fields').on('submit', function(e) {
                var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $(document).ready(function() {
                var BASE_URL = "<?php echo base_url(); ?>";

                $( document ).on( "focusout ", "#check_referral_code", function(e){
                    var url = BASE_URL + "auth/check_valid_referral_code";
                    var referral_code = $(this).val();
                    if(typeof(referral_code) != "undefined" && referral_code != ''){
                        $('#referral_result').html("");
                        $('#referral_result').css('display','block');

                        $.ajax({
                            type: "POST",
                            data: {
                                'referral_code': referral_code
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    $('#referral_result').html("<font color='red'>This Referral code already used</b></font>");
                                    $("input[name=referral_code]").val('');
                                    $('#referral_result').delay(10000).fadeOut();
                                }else{
                                    $('#referral_result').html("<font color='green'>Valid Referral Code</font>");
                                    $('#referral_result').delay(2000).fadeOut();
                                }
                            }
                        });
                    }else{

                    }
                });

                $( document ).on( "focusout ", "#check_valid_email", function(e){
                    var url = BASE_URL + "auth/check_valid_email";
                    // var url = BASE_URL + "auth/check_valid_customer_email_by_store";
                    var username_url = BASE_URL + "auth/generate_user_username_from_email";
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
                                'usergroup': 'contractor'
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    // $('#email_result').html("<font color='red'>Email Already Registered</b></font>");
                                    $('#email_result').html("<font color='red'>Already there is a contractor in this email.</b><br></font>");
                                    $('#check_valid_email').val('');
                                    $("input[name=username]").val('');
                                    $('#email_result').delay(2000).fadeOut();
                                    $('.validate_fields').bootstrapValidator('revalidateField', 'email');
                                }else{
                                    $('#email_result').html("<font color='green'>Valid Email</font>");

                                    $('#email_result').delay(2000).fadeOut();
                                    // $("input[name=referral_code]").val('');
                                    // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');

                                    $.ajax({
                                        type: "POST",
                                        data: {
                                            'email': email
                                        },
                                        url: username_url,
                                        dataType: 'json',
                                        success: function (data) {
                                            // alert(data.username);
                                            if(data.username != 'none'){
                                                $("input[name=username]").val(data.username);
                                                $('.validate_fields').bootstrapValidator('revalidateField', 'username');
                                            }else{
                                            }
                                        }
                                     });

                                }
                            }
                        });
                    }else{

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
                        referral_code: {
                            validators: {
                                notEmpty: {
                                    enabled:false,
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 5,
                                    max: 20,
                                    message: 'The referral code can be between 5 to 20 characters long'
                                },
                                // regexp: {
                                //     regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                //     message: 'Enter first name  like John / Doe'
                                // }
                            }
                        },
                        contractor_percentage: {
                            validators: {
                                notEmpty: {
                                    message: 'The field is required '
                                },
                                regexp: {
                                    // regexp: /^[0-9]+$/i,
                                    // regexp: /^[0-9 .!?"]+$/,
                                    // regexp: /^[0-9]+$/,
                                    regexp: /^(?!\.)(?!.*\.$)(?!.*?\.\.)[0-9_.]+$/,
                                    message: 'Please enter in correct format ex. 10, 10.00 tc.,'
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
