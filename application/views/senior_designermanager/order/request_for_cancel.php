<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Senior Designer Manager :: Request for Cancellation | Printadors';
            $this->load->view('senior_designermanager/includes/head',$data);
        ?>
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
                $this->load->view('senior_designermanager/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'subscription';
                $this->load->view('senior_designermanager/includes/sidebar',$data);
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
                                    <h4 class="mb-0">Request for Cancel List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Request for Cancel List</li>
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

                                            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                                <li class="nav-item">
                                                    <a class="nav-link active" data-bs-toggle="tab" href="#unread" role="tab"><i class="uil uil-list-ul  font-size-18"></i><span class="d-none d-sm-block">Pending</span></a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link" data-bs-toggle="tab" href="#read" role="tab"><i class="uil uil-list-ul  font-size-18"></i><span class="d-none d-sm-block">Completed</span></a>
                                                </li>

                                            </ul>

                                            <div class="tab-content p-4">
                                                <div class="tab-pane active" id="unread" role="tabpanel">

                                                    <div class="table-responsive mb-4">
                                                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sl No</th>
                                                                    <th>Order Details</th>
                                                                    <th>Reason</th>
                                                                    <th>From Designer</th>
                                                                    <th>To Designer Manager</th>
                                                                    <th>Request Date</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php 
                                                                if($pending_request_list) { 
                                                                   $row=1;
                                                                   foreach($pending_request_list as $list) { 
                                                            ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php echo $row++; ?>
                                                                            </td>
                                                                            <?php
                                                                                $order_details = $this->CommonModel->get_order_details($list->order_id);
                                                                            ?>
                                                                            <td><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></td>

                                                                            <td><?php echo ((isset($list->reason) && !empty($list->reason)) ? $list->reason : ''); ?></td>
                                                                            <td><?php echo ((isset($list->des_fname) && !empty($list->des_fname)) ? $list->des_fname : ''); ?> <?php echo ((isset($list->des_lname) && !empty($list->des_lname)) ? $list->des_lname : ''); ?></td>
                                                                            <td><?php echo ((isset($list->dm_fname) && !empty($list->dm_fname)) ? $list->dm_fname : ''); ?> <?php echo ((isset($list->dm_lname) && !empty($list->dm_lname)) ? $list->dm_lname : ''); ?></td>
                                                                            <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                            <td><?php echo ((isset($list->status) && !empty($list->status)) ? ucwords($list->status) : ''); ?></td>
                                                                            <td>
                                                                                <a class="btn btn-success btn-sm" href="<?php echo base_url(); ?>seniordesignermanager/order_details?id=<?php echo $list->order_id; ?>">View</a>
                                                                                 <?php
                                                                                        if(isset($list->status) && !empty($list->status) && ($list->status == 'pending')){
                                                                                    ?>
                                                                                        <a class="btn btn-primary btn-sm update_status" href="javascript:void(0);" data-id="<?php echo $list->id; ?>" data-order="<?php echo $list->order_id; ?>" data-designer="<?php echo $list->designer_id; ?>" data-designermanager="<?php echo $order_details->assigned_by; ?>">Update Status</a>
                                                                                    <?php 
                                                                                        }
                                                                                        // else{
                                                                                    ?>
                                                                            </td>
                                                                        </tr>
                                                            <?php 
                                                                        // $row++; 
                                                                    } 
                                                                }
                                                            ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>

                                                <div class="tab-pane" id="read" role="tabpanel">

                                                    <div class="table-responsive mb-4">
                                                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th>Sl No</th>
                                                                    <th>Order Details</th>
                                                                    <th>Reason</th>
                                                                    <th>From Designer</th>
                                                                    <th>To Designer Manager</th>
                                                                    <th>Request Date</th>
                                                                    <th>Status</th>
                                                                    <!-- <th>Action</th> -->
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php 
                                                                if($completed_request_list) { 
                                                                   $row=1;
                                                                   foreach($completed_request_list as $list) { 
                                                            ?>
                                                                        <tr>
                                                                            <td>
                                                                                <?php echo $row++; ?>
                                                                            </td>
                                                                            <?php
                                                                                $order_details = $this->CommonModel->get_order_details($list->order_id);
                                                                            ?>
                                                                            <td><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></td>

                                                                            <td><?php echo ((isset($list->reason) && !empty($list->reason)) ? $list->reason : ''); ?></td>
                                                                            <td><?php echo ((isset($list->des_fname) && !empty($list->des_fname)) ? $list->des_fname : ''); ?> <?php echo ((isset($list->des_lname) && !empty($list->des_lname)) ? $list->des_lname : ''); ?></td>
                                                                            <td><?php echo ((isset($list->dm_fname) && !empty($list->dm_fname)) ? $list->dm_fname : ''); ?> <?php echo ((isset($list->dm_lname) && !empty($list->dm_lname)) ? $list->dm_lname : ''); ?></td>
                                                                            <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                            <td><?php echo ((isset($list->status) && !empty($list->status)) ? ucwords($list->status) : ''); ?></td>
                                                                            <!-- <td>
                                                                                <div class="dropdown">
                                                                                   <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                                      <i class="uil uil-ellipsis-v"></i>
                                                                                   </a>
                                                                                   <div class="dropdown-menu dropdown-menu-end">
                                                                                      <a class="dropdown-item update_status" href="javascript:void(0);" data-id="<?php //echo $list->id; ?>" data-order="<?php //echo $list->order_id; ?>">Update Status</a>
                                                                                   </div>
                                                                                </div>
                                                                            </td> -->
                                                                        </tr>
                                                            <?php 
                                                                        // $row++; 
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
                            </div>
                        </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <?php
                    $this->load->view('senior_designermanager/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->
        <?php 
            $designers = $this->SeniordesignermanagerModel->get_designers(1);
            $designer_managers = $this->SeniordesignermanagerModel->get_designer_managers(1);
        ?>
        <div id="statusModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form class="validate_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/update_request_status" enctype="multipart/form-data">
                        
                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="request_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Update Request Status</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="inner mb-3 row form-group">
                                <div class="col-md-12 col-12 mb-3">
                                    <label class="form-label d-block mb-3">Request Status :</label>
                                    <div class="custom-radio form-check form-check-inline">
                                        <label class="form-check-label" for="formRadios1">
                                            <input class="form-check-input approve_decline" type="radio" name="status" id="formRadios1" value="approved">
                                            Approved
                                        </label>
                                    </div>
                                    <div class="custom-radio form-check form-check-inline">
                                        <label class="form-check-label" for="formRadios2">
                                            <input class="form-check-input approve_decline" type="radio" name="status" id="formRadios2" value="declined">
                                            Declined 
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="inner mb-3 row assign_designer_data" style="display: none">
                                <div class="col-12 form-group">
                                  <!-- <input type="hidden" name="order_id" value="<?php //echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>"> -->
                                  <label for="choices-lead-input" class="form-label">Designer Manager</label>
                                  <select class="form-select form-control designer_manager_list" name="design_manager_id">
                                      <option value=""> Select Designer Manager</option>
                                  <?php
                                      if($designer_managers){
                                          foreach ($designer_managers as $des_man) {
                                              $total_orders = $this->SeniordesignermanagerModel->get_pending_order_for_designer_manager($des_man->user_id);
                                  ?>
                                      <option value="<?php echo ((isset($des_man->user_id) && !empty($des_man->user_id)) ? $des_man->user_id   : ''); ?>" ><?php echo ((isset($des_man->first_name) && !empty($des_man->first_name)) ? $des_man->first_name : ''); ?> <?php echo ((isset($des_man->last_name) && !empty($des_man->last_name)) ? $des_man->last_name : ''); ?> ( Pending Orders - <?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0); ?> )</option>
                                  <?php
                                          }
                                      }
                                  ?>
                                  </select>
                                </div>
                                <div class="col-12 form-group">
                                    <label for="choices-lead-input" class="form-label">Designer</label>
                                    <select class="form-select form-control designers_list" name="designer_id">
                                        <option value=""> Select Designer</option>
                                    <?php
                                        if($designers){
                                            foreach ($designers as $des) {
                                                $total_orders = $this->SeniordesignermanagerModel->get_pending_order_for_designer($des->id);
                                    ?>
                                        <option value="<?php echo ((isset($des->id) && !empty($des->id)) ? $des->id : ''); ?>"><?php echo ((isset($des->first_name) && !empty($des->first_name)) ? $des->first_name : ''); ?> <?php echo ((isset($des->last_name) && !empty($des->last_name)) ? $des->last_name : ''); ?> ( Pending Orders - <?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0); ?> )</option>
                                    <?php
                                            }
                                        }
                                    ?>
                                    </select>
                                </div>

                                <div class="col-12 mt-3 form-group">
                                    <label for="choices-lead-input" class="form-label">Comments</label>
                                    <textarea rows="4" class="form-control" name="assign_comments"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="send_work_status">Update</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('senior_designermanager/includes/foot');
        ?>

    </body>
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
    <script type="text/javascript">
        $( ".approve_decline" ).click(function() {
           // alert(1);
           var selected_option = $(this).val();
           if(selected_option == 'approved'){
              $('.assign_designer_data').css('display','block');
           }else{
              $('.assign_designer_data').css('display','none');
           }
        });

        $(document).on('click',".update_status", function () {
            var order_id = $(this).data('order');
            var data_id = $(this).data('id');
            var designer_id = $(this).data('designer');
            var designer_manager_id = $(this).data('designermanager');
            // alert(designer_id);
            if(typeof(data_id) != "undefined" && data_id !== null){
                swal({
                    title: "Are you sure?",
                    text: "You want to update this status!",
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
                        $('[name="order_id"]').val(order_id);
                        $('[name="request_id"]').val(data_id);
                        // $(".designers_list").children("option[value=" +designer_id + "]").hide();
                        $('#statusModal').modal('show');
                        $(".designers_list").children("option[value=" +designer_id + "]").hide();
                        $(".designer_manager_list").find("option[value="+designer_manager_id+"]").attr("selected",true);

                    } else {
                        swal({
                           title: 'Cancelled!',
                           timer: 1000,
                           // text: 'This User has got ' + new_status + ' !',
                           text:  "This order has got no changes",
                           type: 'error'
                        });
                    }
                });
            }

        });

        $('.validate_fields').bootstrapValidator({
            message: 'This value is not valid',
            fields: {
                status: {
                    validators: {
                        notEmpty: {
                            message: 'This field is required'
                        }
                    }
                },
                designer_id: {
                    validators: {
                        notEmpty: {
                            message: 'The field is required '
                        },
                    }
                },
                assign_comments: {
                    validators: {
                        notEmpty: {
                            message: 'The field is required '
                        },
                    }
                },
            }
        });
    </script>
</html>
