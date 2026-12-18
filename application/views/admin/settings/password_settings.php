<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Password Settings | Printadors';
         $this->load->view('admin/includes/head',$data); 
      ?>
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
            $data['sub_page'] = 'password_settings';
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
                           <h4 class="mb-0">Password Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Password Settings</li>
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
                              <h4 class="card-title">Password Settings</h4>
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
                                       <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>admin/password_settings" method="POST" autocomplete="off">
                                          <input type="hidden" name="user_id" value="<?php echo (isset($user->id) && !empty($user->id)) ? $user->id : '' ?>" id="demo-hor-inputemail" class="form-control">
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
         });

      </script>
   </body>
</html>