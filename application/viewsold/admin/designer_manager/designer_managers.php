<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Designer Managers | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

    </head>

    
    <body>

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <?php 
                $this->load->view('admin/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'designer_manager';
                $this->load->view('admin/includes/sidebar',$data); 
            ?>
            <?php
                $redirect_url = base_url(uri_string());
                $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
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
                                    <h4 class="mb-0">Designer Managers</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Designer Managers</li>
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
                                            <div>
                                                <a href="<?php echo base_url(); ?>admin/manage_designer_manager" class="btn btn-success waves-effect waves-light mb-3"><i class="fa fa-plus me-1"></i> Add Designer Manager</a> 
                                            </div>
        
                                            <div class="table-responsive mb-4">
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                            <th>Phone</th>
                                                            <th>Join Date</th>
                                                            <th>Status</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        if(isset($designer_managers) && !empty($designer_managers)) { 
                                                           $row=1;
                                                           foreach($designer_managers as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-xs rounded-circle me-2">
                                                                        <span><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></span>
                                                                    </td>
                                                                    <td><?php echo ((isset($list->email) && !empty($list->email)) ? $list->email : ''); ?></td>
                                                                    
                                                                    <td><?php echo ((isset($list->phone) && !empty($list->phone)) ? $list->phone : ''); ?></td>
                                                                    <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>
                                                                    <?php
                                                                        $ban = $this->aauth->is_banned($list->user_id);
                                                                    ?>
                                                                    <td>
                                                                        <?php echo ((isset($ban) && !empty($ban)) ? '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>' : '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>'); ?>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        <a href="#" class="px-2 text-primary  " data-bs-toggle="modal" data-bs-target="#editModal" ><i class="uil uil-eye font-size-18"></i></a>
                                                                        <a href="javascript:void(0);" class="px-2 text-primary   change_password" data-user="<?php echo $list->user_id; ?>" data-name="<?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?>"><i class="uil uil-lock-alt font-size-18"></i></a>
                                                                        <a href="javascript:void(0);" class="px-2 text-primary changestatus" data-user="<?php echo ((isset($list->user_id) && !empty($list->user_id)) ? $list->user_id : ''); ?>" data-id="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" data-status="<?php echo (!empty($ban)) ? 'suspended' : 'active'; ?>"><i class="uil uil-pen font-size-18"></i></a>
                                                                    </td>
                                                                </tr>
                                                    <?php 
                                                                $row++; 
                                                            } 
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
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

        <div id="passwordModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>admin/change_password" method="POST" autocomplete="off">
                        <input type="hidden" class="form-control" name="redirect_url" value="<?php echo ((isset($redirect_url) && !empty($redirect_url)) ? $redirect_url : ''); ?>">
                        <input type="hidden" class="form-control" name="user_id">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myModalLabel">Reset Password - <span class="name">Johan Doe</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">         
                                                                               
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Enter Password</label>
                                        <input type="password" class="form-control" id="formrow-email-input" placeholder="Enter Password" name="password">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Confirm Password</label>
                                        <input type="password" class="form-control" id="formrow-email-input" placeholder="Enter Confirm Password" name="repassword">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Update Password</button>
                        </div>
                    </form>
                </div><!-- /.modal-content -->

               
            </div><!-- /.modal-dialog -->
        </div>
        <div id="editModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">View Profile - #DESIMAN1001 John Doe</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <div class="modal-body">
                       <form>    
                            <div class="row">         
                                                                               
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">First Name</label>
                                        <input type="text" class="form-control" id="formrow-email-input" value="John">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">Last Name</label>
                                        <input type="text" class="form-control" id="formrow-email-input" value="doe">
                                    </div>
                                </div>
                            </div>
                             <div class="row">                                                            
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">Phone Number</label>
                                        <input type="phone" class="form-control" id="formrow-email-input" value="+1 202 345 5656">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">Email Id</label>
                                        <input type="email" class="form-control" id="formrow-email-input" value="johndoe@gmail.com">
                                    </div>
                                </div>
                            </div>
                            <div class="row">    
                              <div class="mb-3">
                                <label class="form-label" for="formrow-Fullname-input">Address</label>
                                <input type="text" class="form-control" id="formrow-Fullname-input" value="Apt 202, DC Street, Sugar Land">
                            </div>                                                        
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">City</label>
                                        <input type="email" class="form-control" id="formrow-email-input" value="Houston">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">State</label>
                                        <input type="email" class="form-control" id="formrow-email-input" value="Texas">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label" for="formrow-email-input">Zip Code</label>
                                        <input type="email" class="form-control" id="formrow-email-input" value="712325">
                                    </div>
                                </div>
                            </div>
                        </form>
                            
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary waves-effect waves-light">Save changes</button>
                    </div>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div>
      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('admin/includes/foot'); 
        ?>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <script type="text/javascript">
            $(document).ready( function () {

                $(document).on('click',".changestatus", function () {
                    var element = $(this);
                    var data_user = $(this).attr("data-user");
                    var data_id = $(this).attr("data-id");
                    var user_status = $(this).attr("data-status");
                    var url, titlel;
                    var new_status;
                    var new_class;
                    var old_class;
                    var new_html;
                    var message;
                    if (user_status == 'active') {
                        message = "The Designer Manager will become Suspend!";
                        url = "<?php echo base_url(); ?>admin/ban";
                        title = 'Make Complete';
                        new_status = 'suspended';
                        new_class = 'btn-danger';
                        old_class = 'btn-success';
                        new_html = '<i class="fa fa-times"></i> Suspended ';

                    } else {
                        message = "The Designer Manager will become Active!";
                        url = "<?php echo base_url(); ?>admin/unban";
                        title = 'Make Pending';
                        new_status = 'active';
                        new_class = 'btn-success';
                        old_class = 'btn-danger';
                        new_html = '<i class="fa fa-check"></i> Active ';

                    }
                    if(typeof(data_id) != "undefined" && data_id !== null){
                        swal({
                            title: "Are you sure?",
                            text: message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: 'btn btn-success',
                            cancelButtonClass: 'btn btn-danger',
                            confirmButtonText: 'Yes, I am sure!',
                            cancelButtonText: "No, cancel it!",
                            closeOnConfirm: true,
                            closeOnCancel: false
                        },
                         function(isConfirm) {
                             if (isConfirm) {
                               // window.location.href = url;
                               // location.reload();
                              $.ajax({
                                  type: "POST",
                                  data: {
                                        'data_id': data_id,
                                        'data_user': data_user,
                                        'data_table' : 'designer_managers'
                                        },
                                  url: url,
                                  dataType: 'json',
                                  success: function (data) {
                                    if(data.status == 1){
                                     swal({
                                       title: 'Success!',
                                        timer: 5000,
                                        text: "The Designer Manager status has got "+ new_status + ' !',
                                        // text: 'Activated Successfully!',
                                        type: 'success'
                                     });
                                   }else{
                                     swal({
                                       title: 'Failed!',
                                       timer: 5000,
                                       text: 'Failed to Update the Status!',
                                       // text: data.message,
                                       type: 'error'
                                     });
                                   }
                                   setTimeout(function(){
                                       location.reload();
                                    }, 3000);
                                 }
                             });
                             } else {
                                 // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                                 swal({
                                    title: 'Cancelled!',
                                    timer: 5000,
                                    // text: 'This User has got ' + new_status + ' !',
                                    text: "The Designer Manager Status is still " + user_status.substr(0,1).toUpperCase()+user_status.substr(1),
                                    type: 'error'
                                 });
                             }
                         });
                  }
                });

                $(document).on('click',".change_password", function () {
                    var data_user = $(this).attr("data-user");
                    var data_name = $(this).attr("data-name");
                    $('[name="user_id"]').val(data_user);
                    $('.name').html(data_name);
                    $('#passwordModal').modal('show');
                });

                $('.reset_password').bootstrapValidator({
                    message: 'This value is not valid',
                    fields: {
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
