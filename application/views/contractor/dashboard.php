<!doctype html>
<html lang="en">


    <head>

        <?php
            $data['title'] = 'Contractor :: Dashboard | Printadors';
            $this->load->view('contractor/includes/head',$data);
        ?>
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <style type="text/css">
            #referral_code:focus {
                outline: none;
            }
            #referral_code {font-weight:bold;}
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
                $this->load->view('contractor/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'dashboard';
                $this->load->view('contractor/includes/sidebar',$data);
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
                                    <h4 class="mb-0">Welcome <?php echo ((isset($contractor_details->first_name) && !empty($contractor_details->first_name)) ? $contractor_details->first_name : ''); ?> <?php echo ((isset($contractor_details->last_name) && !empty($contractor_details->last_name)) ? $contractor_details->last_name : ''); ?>!</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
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

                                      <div id="basic-example" role="application" class="wizard clearfix">
                                        <div class="steps clearfix">
                                          <ul role="tablist">
                                            <!-- <li role="tab" class="first current" aria-disabled="false" aria-selected="true"> -->
                                            <li role="tab" class="first current" aria-disabled="false">
                                              <a id="basic-example-t-0" href="#basic-example-h-0" aria-controls="basic-example-p-0" style="cursor: default;">
                                                <!-- <span class="current-info audible">current step: </span> -->
                                                <span class="number">1.</span> Refer A Friend
                                              </a>
                                            </li>
                                              <li role="tab" class="disabled" aria-disabled="true">
                                                <a id="basic-example-t-1" href="#basic-example-h-1" aria-controls="basic-example-p-1" style="cursor: default;">
                                                  <span class="number">2.</span> Your Friend Subscribes To A Package
                                                </a>
                                              </li>
                                              <li role="tab" class="first current" aria-disabled="true">
                                                <a id="basic-example-t-2" href="#basic-example-h-2" aria-controls="basic-example-p-2" style="cursor: default;">
                                                  <span class="number">3.</span> You Earn Money
                                                </a>
                                              </li>
                                              <!-- <li role="tab" class="disabled last" aria-disabled="true">
                                                <a id="basic-example-t-3" href="#basic-example-h-3" aria-controls="basic-example-p-3">
                                                  <span class="number">4.</span> Confirm Detail
                                                </a>
                                              </li> -->
                                            </ul>
                                          </div>
                                          <!-- <div class="content clearfix">

                                          </div> -->
                                      </div>

                                        <div class="row mt-5">
                                          <div class="col-md-4">
                                          </div>
                                          <div class="col-md-4 text-center">
                                            <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal"> Invite Now</button>
                                          </div>
                                          <div class="col-md-4">

                                          </div>
                                        </div>

                                        <div class="row mt-3">
                                          <div class="col-md-4">
                                          </div>
                                          <div class="col-md-4 text-center">
                                            <h5>(or)</h5>
                                            
                                            <p>Share your referral code : <b><input type="text" id="referral_code" value="<?php echo ((isset($contractor_details->referral_code) && !empty($contractor_details->referral_code)) ? $contractor_details->referral_code : ''); ?>" style="border: none;width: 20%;"> </b>  <a href="javascript:void(0);" class="btn btn-default btn-sm" title="Copy the Referral Code" onclick="myFunction()"><i class="uil-copy" style="font-size: 20px;"></i></a></p>
                                            <!-- <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal"> Invite Now</button> -->
                                          </div>
                                          <div class="col-md-4">

                                          </div>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                           <div class="modal-dialog">
                              <div class="modal-content">
                                 <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>contractor/invite_friend" autocomplete="off">
                                    <div class="modal-header">
                                       <h5 class="modal-title" id="myModalLabel">Invite a Friend</h5>
                                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">


                                       <div class="row">
                                          <div class="col-md-12">
                                             <div class="mb-3 form-group">
                                                <label class="form-label" for="formrow-email-input">Phone Number</label>
                                                <input type="text" class="form-control"  name="phone_no"  id="phone" placeholder="e.g. 81234 56789">
                                                <input type="hidden"  class="form-control" name="country_phone">
                                             </div>
                                          </div>
                                        </div>
                                        <div class="row">
                                          <div class="col-md-12">
                                             <div class="mb-3 form-group">
                                                <label class="form-label" for="formrow-email-input">Email Id</label>
                                                <input type="text" placeholder="John@gmail.com" class="form-control" id="formrow-email-input" name="email">
                                             </div>
                                          </div>
                                       </div>





                                    </div>
                                    <div class="modal-footer">
                                       <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                       <button type="submit" class="btn btn-primary waves-effect waves-light">Invite</button>
                                    </div>

                                 </form>
                              </div><!-- /.modal-content -->
                           </div><!-- /.modal-dialog -->
                        </div>



                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


                <?php
                    $this->load->view('contractor/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->



        <!-- Right Sidebar -->
        <?php
            $this->load->view('contractor/includes/rightsidebar');
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('contractor/includes/foot');
        ?>
        <script src="<?php echo base_url();?>assets/minible/js/pages/form-wizard.init.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

        <script type="text/javascript">
            function myFunction() {
                var referral_code = $('#referral_code').val();
                var copyText = document.getElementById("referral_code");
                // alert(referral_code);
                copyText.select();
                copyText.setSelectionRange(0, 99999);
                document.execCommand("copy");
                
                swal({
                   html: true,
                   title: 'Success!',
                   timer: 2000,
                   text: 'Copied Referral Code <b style="color: #bf202f;">'+ referral_code+'</b> Successfully!',
                   type: 'success'
                 });
                // var tooltip = document.getElementById("myTooltip");
                // tooltip.innerHTML = "Copied: " + copyText.value;
              }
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
     var entered_phone_number = "";
     if(entered_phone_number){
       $("#phone").intlTelInput("setNumber", entered_phone_number);
     }
     // alert(entered_phone_number);
     var value_count = 1;
     $("#phone").on("change" ,function() {
       if(value_count > 1){
         $('.validate_fields').bootstrapValidator('revalidateField', 'phone_no');
       }
       value_count ++;
     });
     $("#phone").on("countrychange" ,function() {
       if(value_count > 1){
        $("input[name=phone_no]").val('');
        $('.validate_fields').bootstrapValidator('revalidateField', 'phone_no');
       }
     value_count ++;
     });

   $('.validate_fields').on('submit', function(e) {
     // alert($("#phone").intlTelInput("getNumber"));
     // e.preventDefault();
     $("input[name=country_phone]").val($("#phone").intlTelInput("getNumber"));
     // $(this).submit();
   });

             $('.validate_fields').bootstrapValidator({
                message: 'This value is not valid',

                fields: {
                   phone_no  : {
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

                   email: {
                      validators: {
                         notEmpty: {
                            message: 'This is a required field'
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
