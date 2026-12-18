<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Designer :: Archived Order List | Printadors';
            $this->load->view('designer/includes/head',$data); 
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

    </head>

    
    <body>

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <?php 
                $this->load->view('designer/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'archived_orders';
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
                                    <h4 class="mb-0">Archived Order List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Archived Order List</li>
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
        
                                            <div class="table-responsive mb-4">
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Order Details</th>
                                                            <th>Customer</th>
                                                            <th>Date</th>
                                                            <th>Due Date</th>
                                                            <th>Order Status</th>
                                                            <th>Move back to Orders</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        if($archived_orders) { 
                                                           $row=1;
                                                           foreach($archived_orders as $list) { 
                                                    ?>
                                                                <tr>
                                                                  	<td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? '#'.$list->id .' - '.$list->order_name : ''); ?></td>
                                                                    <td><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></td>
                                                                    <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                    <td><?php echo ((isset($list->due_date) && !empty($list->due_date)) ? date("m-d-Y", strtotime($list->due_date
                                                                    	)) : ''); ?></td>
                                                                    <?php 
                                                                    $status = '';
							                                        if($list->stage_status == 'pending_for_design'){
							                                            $status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
							                                        }else if($list->stage_status == 'work_in_progress'){
							                                            $status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Work in Progress</div>';
							                                        }else if($list->stage_status == 'pending_for_approval'){
							                                            $status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Approval</div>';
							                                        }else if($list->stage_status == 'pending_for_printable_file'){
							                                            $status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Final File</div>';
							                                        }
							                                        ?>
                                                                    <td><?php echo ((isset($status) && !empty($status)) ? $status : ''); ?></td>
                                                                    <td><input class="archived" type="checkbox" value="1" name="archived" data-order="<?php echo $list->id;?>" checked="checked"></td>
                                                                    <td><a href="<?php echo base_url();?>designer/order_details?id=<?php echo $list->id; ?>" class="btn btn-primary btn-sm">View</a></td>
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
                        <!-- end row -->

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

    </body>
    <script type="text/javascript">
    	var BASE_URL = "<?php echo base_url(); ?>";
        $(document).on('click',".archived", function () {
            var this_element = $(this);
            var is_checked;
            var val = $(this).val();
            var order_id = $(this).attr("data-order");
            var message;
            var url = BASE_URL + "designer/do_unarchived";
               // alert(order_id);
            message = "The order will be moved back to the active orders list!";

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
                          'order_id': order_id,
                          'value': val
                          },
                    url: url,
                    dataType: 'json',
                    success: function (data) {
                      if(data.status == 1){
                       swal({
                         title: 'Success!',
                          timer: 1000,
                          text: data.message,
                          // text: 'Activated Successfully!',
                          type: 'success'
                       });
                     }else{
                       swal({
                         title: 'Failed!',
                         timer: 2000,
                         text: 'Failed to Update!',
                         // text: data.message,
                         type: 'error'
                       });
                     }
                     location.reload();
                   }
               });
               } else {
              if(is_checked == true){
                    this_element.prop("checked", true);
                  }
                  if(is_checked == false){
                    this_element.prop("checked", false);
                  }
                    // $(this).attr("checked", false);
                    // document.querySelector('.myCheckBox').checked = false
                    // alert($(this).prop("checked", false));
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
        });
    </script>
</html>
