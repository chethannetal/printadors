<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Designers | Printadors';
            $this->load->view('designer/includes/head',$data); 
        ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/admin-resources/rwd-table/rwd-table.min.css" rel="stylesheet" type="text/css">
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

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
                $data['page'] = 'notification';
                $this->load->view('designer/includes/sidebar',$data); 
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
                                    <h4 class="mb-0">Notification</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Notification</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        <?php
                            $starred_value = (isset($_GET['starred'])) ? $_GET['starred'] : '';
                        ?>
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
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
                                        <div class="row mb-4">
                                            <div class="col-lg-3">
                                                <div class="form-group">
                                                    <label for="exampleInputEmail1">View by Starred / Unstarred:</label>
                                                    <select name="starred_unstarred" class="form-select form-control starred_unstarred">
                                                        <option value="">Select Option </option>
                                                        <option value="1" <?php echo ((isset($starred_value) && !empty($starred_value) &&  ($starred_value == '1')) ? 'selected="selected"' : ''); ?>>Starred</option>
                                                        <option value="2" <?php echo (($starred_value == '2') ? 'selected="selected"' : ''); ?>>Unstarred</option>
                                                          
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-lg-3">
                                                <br>
                                                <button class="clear btn btn-success btn-sm" type="button"> Clear </button>
                                            </div>
                                        </div>
                                        <div class="row mb-4">
                                            <div class="col-lg-6">
                                                <ul class="list-inline mb-0">
                                                    <li class="list-inline-item">
                                                        <input type="checkbox" name="select_all" class="custom-checkbox" id="select_all">
                                                    </li>
                                                    <li class="list-inline-item">
                                                        <a href="<?php echo base_url(); ?>designer/notification" title="" class="btn btn-default mrg5R" style="margin-left: 10px;">
                                                            <i class="fas fa-redo"></i>
                                                        </a>
                                                    </li>
                                                    <li class="list-inline-item dropdown">
                                                        <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                            <i class="uil uil-ellipsis-v"></i>
                                                        </a>
                                                    
                                                        <div class="dropdown-menu dropdown-menu-end" style="">
                                                            <a href="javascript:void(0);" title="Mark All Read" class="dropdown-item mark_read"><i class="fas fa-eye"></i> Mark as Read</a>
                                                            <a href="javascript:void(0);" title="Mark All Read" class="dropdown-item mark_unread"><i class="fas fa-eye-slash"></i> Mark as Unread</a>      
                                                            <a href="javascript:void(0);" title="Mark as Starred" class="dropdown-item mark_starred"><i class="fas fa-star" style="color: #EED202"></i> Mark as Starred</a>
                                                            <a href="javascript:void(0);" title="Mark as Unstarred" class="dropdown-item mark_unstarred"><i class="far fa-star"></i> Mark as Unstarred</a>
                                                            <a href="javascript:void(0);" class="dropdown-item font-red delete" title="Delete"><i class="fas fa-trash"></i> Delete</a>
                                                        </div>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="table-rep-plugin">
                                            <div class="table-responsive mb-0" data-pattern="priority-columns">
                                                <form class="form-horizontal"  action="<?php echo base_url();?>designer/do_notification_action" method="POST" id="notification_update_form">
                                                    <input type="hidden" name="action" value="">
                                                    <table id="tech-companies-1" class="table">
                                                        <tbody>
                                                        <?php 
                                                            $notification = ($starred_value) ? $this->DesignerModel->get_designer_notification(0,$starred_value) : $this->DesignerModel->get_designer_notification();
                                                            if($notification){
                                                                foreach($notification as $noty){
                                                        ?>
                                                                    <tr>
                                                                        <td>
                                                                            <input type="checkbox" name="notification_id[]" class="custom-checkbox admin_notification"  value="<?php echo $noty->id; ?>">
                                                                        </td>
                                                                        <td>
                                                                        <?php
                                                                            if(isset($noty->is_read) && !empty($noty->is_read)){
                                                                        ?>
                                                                                <i class="fas fa-eye make_action" data-id="<?php echo $noty->id; ?>" data-action="unread"></i>
                                                                        <?php
                                                                            }else{
                                                                        ?>
                                                                                <i class="fas fa-eye-slash make_action" data-id="<?php echo $noty->id; ?>" data-action="read"></i>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        <?php
                                                                            if(isset($noty->is_starred) && !empty($noty->is_starred)){
                                                                        ?>
                                                                                <i class="fas fa-star make_action" data-id="<?php echo $noty->id; ?>" data-action="unstarred" style="color: #EED202"></i>
                                                                        <?php
                                                                            }else{
                                                                        ?>
                                                                                <i class="far fa-star  make_action" data-id="<?php echo $noty->id; ?>" data-action="starred"></i>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo ((isset($noty->description) && !empty($noty->description)) ? $noty->description : ''); ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo ((isset($noty->date_added) && !empty($noty->date_added)) ? date("m-d-Y", strtotime($noty->date_added)) : ''); ?>
                                                                        </td>
                                                                        <td>
                                                                            <a href="javascript:void(0);" class="remove_data" data-id="<?php echo $noty->id; ?>" data-text="Notification" title="Delete"><i class="fas fa-trash"></i></a>
                                                                        </td>
                                                                        
                                                                    </tr>
                                                        <?php 
                                                                } 
                                                            }else{
                                                                echo "<h4 style='text-align: center;padding: 40px 10px;'>No Notification Found</h4>";
                                                            }
                                                        ?>
                                                        </tbody>
                                                    </table>
                                                </form>
                                            </div>
        
                                        </div>
        
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div> <!-- end row -->
                    </div> <!-- container-fluid -->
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

        <?php 
            $this->load->view('designer/includes/foot'); 
        ?>
        <script src="<?php //echo base_url(); ?>assets/minible/libs/admin-resources/rwd-table/rwd-table.min.js"></script>
        <script src="<?php //echo base_url(); ?>assets/minible/js/pages/table-responsive.init.js"></script>
        <script type="text/javascript">
            var BASE_URL = "<?php echo base_url(); ?>";
            $(document).ready(function(){

                $("#select_all").change(function(){  //"select all" change
                    $(".admin_notification").prop('checked', $(this).prop("checked")); //change all ".checkbox" checked status
                });

                $('.starred_unstarred').on('change', function() {
                    var starred = this.value;
                    if(starred){
                        var url = "<?php echo base_url(); ?>designer/notification?starred="+starred;
                        window.location.href = url;
                    }else{
                        var url = "<?php echo base_url(); ?>designer/notification";
                        window.location.href = url;
                    }
              
                    // alert(url);
                });

                $('.clear').on('click', function () {
                    var url = "<?php echo base_url(); ?>designer/notification";
                    window.location.href = url;
                });

                //".checkbox" change
                $('.admin_notification').change(function(){
                    //uncheck "select all", if one of the listed checkbox item is unchecked
                    if(false == $(this).prop("checked")){ //if this item is unchecked
                        $("#select_all").prop('checked', false); //change "select all" checked status to false
                    }
                    //check "select all" if all checkbox items are checked
                    if ($('.admin_notification:checked').length == $('.admin_notification').length ){
                        $("#select_all").prop('checked', true);
                    }
                });

                $(document).on('click',".make_action", function () {
                    var data_id = $(this).attr("data-id");
                    var data_action = $(this).attr("data-action");
                    // alert(data_action);
                    $("input[name=action]").val('read');
                    var url="<?php echo base_url(); ?>welcome/do_notification_action";

                    $.ajax({
                        type: "POST",
                        data: {
                            'action': data_action,
                            'notification_id': data_id
                        },
                        url: url,
                        dataType: 'json',
                        success: function (data) {
                            if(data.status == 1){
                                location.reload();
                            }else{
                            }                    

                        }
                    });
                    // alert(total);
                  
                });


                $(document).on('click',".delete", function () {
                    // alert('hi');
                    $("input[name=action]").val('delete');
                    var total=$('input[name="notification_id[]"]:checked').length;
                    var select_all_check = $('input[type="checkbox"]').prop("checked");
                    // alert(select_all_check);
                    var url="<?php echo base_url(); ?>welcome/check_current_password";
                  
                    if(total > 0){
                        // alert(total);
                        if(select_all_check == true){

                            swal({
                                title: "Are you sure?",
                                // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                                text: "You want to Delete all notifications!",
                                type: "warning",
                                showCancelButton: true,
                                // confirmButtonColor: '#DD6B55',
                                confirmButtonText: 'Yes, I am sure!',
                                cancelButtonText: "No, cancel it!",
                                confirmButtonClass: 'btn btn-success',
                                cancelButtonClass: 'btn btn-danger',
                                // closeOnConfirm: false,
                                // closeOnCancel: false
                            },
                            function(isConfirm) {
                                if (isConfirm) {

                                    swal({
                                        title: "Enter Your Password",
                                        //text: "Write something interesting:",
                                        type: "input",
                                        inputType: "password",
                                        animation: "slide-from-top",
                                        inputPlaceholder: "Enter Your Password",
                                        showCancelButton: true,
                                        closeOnConfirm: false,
                                        closeOnCancel: true,
                                    },
                                    function(inputValue){
                                        if(isConfirm){
                                            if (inputValue === false) return false;

                                            if (inputValue === "") {
                                                swal.showInputError("Please enter the Password!");
                                                return false
                                            }else{
                                                // alert('coming here');
                                                $.ajax({
                                                    type: "POST",
                                                    data: {
                                                        'password': inputValue
                                                    },
                                                    url: url,
                                                    dataType: 'json',
                                                    success: function (data) {
                                                        if(data.status == 1){
                                                            $('#notification_update_form')[0].submit();
                                                        }else{
                                                            swal({
                                                                title: 'Invalid!',
                                                                timer: 4000,
                                                                // text: 'This User has got ' + new_status + ' !',
                                                                text: "The password you have entered is incorrect. Please enter correct password and try again.",
                                                                type: 'error'
                                                            });
                                                        }
                                                    }
                                                });
                                            }
                                        }else{
                                            swal({
                                                title: 'Cancelled!',
                                                timer: 1000,
                                                // text: 'This User has got ' + new_status + ' !',
                                                text: "This will be still under "+medium_current_status+" Stage.",
                                                type: 'error'
                                            });
                                            setTimeout(function(){
                                                location.reload();
                                            }, 1000);
                                        }
                                        
                                    });
                                
                                    die();

                                } else {
                                    // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                                    swal({
                                        title: 'Cancelled!',
                                        timer: 1000,
                                        // text: 'This User has got ' + new_status + ' !',
                                        text: "Cancelled",
                                        type: 'error'
                                    });
                                }
                            });

                            // alert('yes');die();
                        }else{
                            swal({
                                title: "Are you sure?",
                                // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                                text: "You want to delete selected notification!",
                                type: "warning",
                                showCancelButton: true,
                                // confirmButtonColor: '#DD6B55',
                                confirmButtonText: 'Yes, I am sure!',
                                cancelButtonText: "No, cancel it!",
                                confirmButtonClass: 'btn btn-success',
                                cancelButtonClass: 'btn btn-danger',
                                // closeOnConfirm: false,
                                // closeOnCancel: false
                            },
                            function(isConfirm) {
                                if (isConfirm) {
                                    $('#notification_update_form')[0].submit(); 
                                } else {
                                    // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                                    swal({
                                        title: 'Cancelled!',
                                        timer: 1000,
                                        // text: 'This User has got ' + new_status + ' !',
                                        text: "Cancelled.",
                                        type: 'error'
                                    });
                                }
                            });
                      
                        }
                    }else{
                        swal({
                            title: "Warning!",
                            text: "Select atleast one Notification",
                            icon: "warning",
                            button: "Ok!",
                        });
                    }
                });

                $(document).on('click',".mark_read", function () {
                  // alert('hi');
                  $("input[name=action]").val('read');
                  var total=$('input[name="notification_id[]"]:checked').length;
                  if(total > 0){
                    // alert(total);
                    swal({
                      title: "Are you sure?",
                      // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                      text: "You want to mark this notification read!",
                      type: "warning",
                      showCancelButton: true,
                      // confirmButtonColor: '#DD6B55',
                      confirmButtonText: 'Yes, I am sure!',
                      cancelButtonText: "No, cancel it!",
                      confirmButtonClass: 'btn btn-success',
                      cancelButtonClass: 'btn btn-danger',
                      // closeOnConfirm: false,
                      // closeOnCancel: false
                    },
                       function(isConfirm) {
                          if (isConfirm) {
                            $('#notification_update_form')[0].submit(); 
                          } else {
                             // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                             swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text: "Cancelled.",
                                type: 'error'
                             });
                          }
                       });
                  }else{
                    swal({
                      title: "Warning!",
                      text: "Select atleast one Notification",
                      icon: "warning",
                      button: "Ok!",
                    });
                  }
                });

                $(document).on('click',".mark_unread", function () {
                  // alert('hi');
                  $("input[name=action]").val('unread');
                  var total=$('input[name="notification_id[]"]:checked').length;
                  if(total > 0){
                    // alert(total);
                    swal({
                      title: "Are you sure?",
                      // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                      text: "You want to mark this notification unread!",
                      type: "warning",
                      showCancelButton: true,
                      // confirmButtonColor: '#DD6B55',
                      confirmButtonText: 'Yes, I am sure!',
                      cancelButtonText: "No, cancel it!",
                      confirmButtonClass: 'btn btn-success',
                      cancelButtonClass: 'btn btn-danger',
                      // closeOnConfirm: false,
                      // closeOnCancel: false
                    },
                       function(isConfirm) {
                          if (isConfirm) {
                            $('#notification_update_form')[0].submit(); 
                          } else {
                             // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                             swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text: "Cancelled.",
                                type: 'error'
                             });
                          }
                       });
                  }else{
                    swal({
                      title: "Warning!",
                      text: "Select atleast one Notification",
                      icon: "warning",
                      button: "Ok!",
                    });
                  }
                });

                $(document).on('click',".mark_starred", function () {
                  // alert('hi');
                  $("input[name=action]").val('starred');
                  var total=$('input[name="notification_id[]"]:checked').length;
                  if(total > 0){
                    // alert(total);
                    swal({
                      title: "Are you sure?",
                      // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                      text: "You want to mark this notification starred!",
                      type: "warning",
                      showCancelButton: true,
                      // confirmButtonColor: '#DD6B55',
                      confirmButtonText: 'Yes, I am sure!',
                      cancelButtonText: "No, cancel it!",
                      confirmButtonClass: 'btn btn-success',
                      cancelButtonClass: 'btn btn-danger',
                      // closeOnConfirm: false,
                      // closeOnCancel: false
                    },
                       function(isConfirm) {
                          if (isConfirm) {
                            $('#notification_update_form')[0].submit(); 
                          } else {
                             // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                             swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text: "Cancelled.",
                                type: 'error'
                             });
                          }
                       });
                  }else{
                    swal({
                      title: "Warning!",
                      text: "Select atleast one Notification",
                      icon: "warning",
                      button: "Ok!",
                    });
                  }
                });

                $(document).on('click',".mark_unstarred", function () {
                  // alert('hi');
                  $("input[name=action]").val('unstarred');
                  var total=$('input[name="notification_id[]"]:checked').length;
                  if(total > 0){
                    // alert(total);
                    swal({
                      title: "Are you sure?",
                      // text: "The "+data_type + " "+data_name+ " will become " + new_status + "!",
                      text: "You want to mark this notification Unstarred!",
                      type: "warning",
                      showCancelButton: true,
                      // confirmButtonColor: '#DD6B55',
                      confirmButtonText: 'Yes, I am sure!',
                      cancelButtonText: "No, cancel it!",
                      confirmButtonClass: 'btn btn-success',
                      cancelButtonClass: 'btn btn-danger',
                      // closeOnConfirm: false,
                      // closeOnCancel: false
                    },
                       function(isConfirm) {
                          if (isConfirm) {
                            $('#notification_update_form')[0].submit(); 
                          } else {
                             // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                             swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text: "Cancelled.",
                                type: 'error'
                             });
                          }
                       });
                  }else{
                    swal({
                      title: "Warning!",
                      text: "Select atleast one Notification",
                      icon: "warning",
                      button: "Ok!",
                    });
                  }
                });

              $(document).on('click',".remove_data", function () {
                 var element = $(this);
                 var datavalue = $(this).attr('data-id');
                 var data_text = $(this).attr('data-text');
                 // alert(datavalue);
                 var url = BASE_URL + "designer/delete_notification";
                 if(typeof(datavalue) != "undefined" && datavalue !== null){
                  swal({
                           title: "Are you sure?",
                           text: "You want to delete the "+ data_text +"!",
                           type: "warning",
                           showCancelButton: true,
                           confirmButtonColor: '#DD6B55',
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
                                         'data_id': datavalue,
                                         // 'data_type': 'order',
                                         //'table': 'tax_settings'
                                       },
                                 url: url,
                                 dataType: 'json',
                                 success: function (data) {
                                   if(data.status == 1){
                                       //element.parent().parent().remove();
                                     swal({
                                       title: 'Success!',
                                       timer: 1000,
                                       text: 'Removed Successfully!',
                                       type: 'success'
                                     });
                                     setTimeout(function(){
                                            location.reload();
                                          }, 1500);  
                                   }else{
                                     swal({
                                       title: 'Failed!',
                                       timer: 2000,
                                       text: 'Failed to Remove!',
                                       // text: data.message,
                                       type: 'error'
                                     });
                                     setTimeout(function(){
                                            location.reload();
                                          }, 1500);  
                                   }
                                 }
                             });
                           } else {
                               // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                               swal({
                                   title: 'Cancelled!',
                                   timer: 1000,
                                   // text: 'This User has got ' + new_status + ' !',
                                   text:  "The "+ data_text +" has not Deleted",
                                   type: 'error'
                               });
                               setTimeout(function(){
                                            location.reload();
                                          }, 1500);  
                           }
                       });
                }else{
                 element.parent().parent().remove();
                }

               });
             });  
            </script>
    </body>
</html>
