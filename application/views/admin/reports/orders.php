<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Admin :: Orders Report | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.css">
        <!-- datepicker css -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.css">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />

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
                $data['page'] = 'orders_report';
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
                                    <h4 class="mb-0">Orders</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                            <li class="breadcrumb-item active">Orders</li>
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

                                            <?php  
                                                $from_date = (isset($_GET['from_date']) && !empty($_GET['from_date'])) ? $_GET['from_date'] : '';
                                                $to_date = (isset($_GET['to_date']) && !empty($_GET['to_date'])) ? $_GET['to_date'] : '';
                                                $due_from_date = (isset($_GET['due_from_date']) && !empty($_GET['due_from_date'])) ? $_GET['due_from_date'] : '';
                                                $due_to_date = (isset($_GET['due_to_date']) && !empty($_GET['due_to_date'])) ? $_GET['due_to_date'] : '';
                                                $customer = (isset($_GET['customer']) && !empty($_GET['customer'])) ? $_GET['customer'] : '';
                                                $designer = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : ''; 
                                                $stage_status_value = (isset($_GET['stage_status']) && !empty($_GET['stage_status'])) ? $_GET['stage_status'] : ''; 
                                                $design_approval_status = (isset($_GET['design_approval_status']) && !empty($_GET['design_approval_status'])) ? $_GET['design_approval_status'] : '';
                                            ?>
                                            <div class="col-lg-12">
                                                <div class=" mb-4">                                                      
                                                    <form class="form-horizontal" method="get" action="" autocomplete="off">                                                           
                                                        <div class="row">                                  
                                                            <div class="row g-3">
                                                            
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="star_value-field" class="form-label">From Date</label>
                                                                        <div class="input-group" id="datepicker1">
                                                                            <input type="text" class="form-control from_date" name="from_date" value="<?php echo ((isset($from_date) && !empty($from_date)) ? $from_date : ''); ?>" autocomplete="off" placeholder="From Date">
                                                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="employee-field" class="form-label">To Date</label>
                                                                        <div class="input-group" id="datepicker1">
                                                                            <input type="text" class="form-control to_date" name="to_date" value="<?php echo ((isset($to_date) && !empty($to_date)) ? $to_date : ''); ?>" autocomplete="off" placeholder="Due Date">
                                                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="star_value-field" class="form-label">From Date (Due Date)</label>
                                                                        <div class="input-group" id="datepicker1">
                                                                            <input type="text" class="form-control due_from_date" name="due_from_date" value="<?php echo ((isset($due_from_date) && !empty($due_from_date)) ? $due_from_date : ''); ?>" autocomplete="off" placeholder="From Due Date">
                                                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="employee-field" class="form-label">To Date (Due Date)</label>
                                                                        <div class="input-group" id="datepicker1">
                                                                            <input type="text" class="form-control due_to_date" name="due_to_date" value="<?php echo ((isset($due_to_date) && !empty($due_to_date)) ? $due_to_date : ''); ?>" autocomplete="off" placeholder="To Due Date">
                                                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <?php 
                                                                $customers = $this->AdminModel->get_customers();
                                                            ?>
                                                            <div class="row g-3"> 
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Customer</label>
                                                                        <select name="customer" class="form-select select">
                                                                            <option value="">Select Customer</option>
                                                                        <?php 
                                                                            if($customers){
                                                                                foreach($customers as $list){
                                                                        ?>
                                                                                    <option value="<?php echo $list->id; ?>" <?php echo ((isset($customer) && !empty($customer) &&  ($customer == $list->id)) ? 'selected="selected"' : ''); ?>><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></option>
                                                                        <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <?php 
                                                                    $designers = $this->AdminModel->designers_list();
                                                                ?>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Designer</label>
                                                                        <select name="designer" class="form-select designer_select">
                                                                            <option value="">Select Designer</option>
                                                                        <?php 
                                                                            if($designers){
                                                                                foreach($designers as $list){
                                                                        ?>
                                                                                    <option value="<?php echo $list->id; ?>" <?php echo ((isset($designer) && !empty($designer) &&  ($designer == $list->id)) ? 'selected="selected"' : ''); ?>><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></option>
                                                                        <?php
                                                                                }
                                                                            }
                                                                        ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Stage Status</label>
                                                                        <select name="stage_status" class="form-select">
                                                                            <option value="">Select Stage Status</option>
                                                                            <option value="pending_for_assign" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_assign')) ? 'selected="selected"' : ''); ?>>Pending (To Be Assigned)</option>
                                                                            <option value="pending_for_design" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_design')) ? 'selected="selected"' : ''); ?>>Pending for Design</option>
                                                                            <option value="work_in_progress" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'work_in_progress')) ? 'selected="selected"' : ''); ?>>Work in Progress</option>
                                                                            <option value="pending_for_approval" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_approval')) ? 'selected="selected"' : ''); ?>>Pending for Approval</option>
                                                                            <option value="pending_for_printable_file" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_printable_file')) ? 'selected="selected"' : ''); ?>>Pending for Final File</option>
                                                                            <option value="completed" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'completed')) ? 'selected="selected"' : ''); ?>>Completed</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Design Approval Status</label>
                                                                        <select name="design_approval_status" class="form-select">
                                                                            <option value="">Select</option>
                                                                            <option value="pending" <?php echo ((isset($design_approval_status) && !empty($design_approval_status) &&  ($design_approval_status == 'pending')) ? 'selected="selected"' : ''); ?>>Pending</option>
                                                                            <option value="approved" <?php echo ((isset($design_approval_status) && !empty($design_approval_status) &&  ($design_approval_status == 'approved')) ? 'selected="selected"' : ''); ?>>Approved</option>
                                                                            <option value="declined" <?php echo ((isset($design_approval_status) && !empty($design_approval_status) &&  ($design_approval_status == 'declined')) ? 'selected="selected"' : ''); ?>>Declined</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">                                  
                                                            <div class="row g-3">
                                                            
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <div class="d-flex flex-wrap gap-3 mt-3" style="">
                                                                            <button type="submit" class="btn btn-primary waves-effect waves-light w-md">Submit</button>
                                                                            <a href="<?php echo base_url(); ?>admin/orders_report" class="btn btn-warning waves-effect waves-light w-md">Clear</a>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="table-responsive mb-4">
                                                <table id="datatable-buttons" class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl No</th>
                                                            <th>Order Description</th>
                                                            <th>Customer</th>
                                                            <th>Designer</th>
                                                            <th>Order Date</th>
                                                            <th>Due Date</th>
                                                            <th>Stage Status</th>
                                                            <th>Approval Status</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        $filter_data['from_date'] = $from_date;
                                                        $filter_data['to_date'] = $to_date;
                                                        $filter_data['due_from_date'] = $due_from_date;
                                                        $filter_data['due_to_date'] = $due_to_date;
                                                        $filter_data['customer'] = $customer;
                                                        $filter_data['designer'] = $designer;
                                                        $filter_data['stage_status'] = $stage_status_value;
                                                        $filter_data['design_approval_status'] = $design_approval_status;
                                                        $orders = $this->AdminModel->orders_report($filter_data);
                                                        if($orders) { 
                                                           $row=1;
                                                           foreach($orders as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td><?php echo $row; ?></td>
                                                                    <td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?> 
                                                                    </td>
                                                                    <td><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></td>
                                                                    <td><?php echo ((isset($list->designer_name) && !empty($list->designer_name)) ? $list->designer_name : '<a class="" style="cursor:default;color:#F44336;font-weight:bold;font-size:14px;">Yet to Assign </a>'); ?></td>
                                                                    
                                                                    <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>
                                                                    <td><?php echo (isset($list->due_date) && !empty($list->due_date)) ? date("m-d-Y", strtotime($list->due_date)) : ''; ?></td>
                                                                    <td><?php
                                                                            if($list->stage_status == 'pending_for_assign'){
                                                                                echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending (To Be Assigned)</div>';
                                                                            }elseif($list->stage_status == 'pending_for_design'){
                                                                                echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
                                                                            }elseif($list->stage_status == 'work_in_progress'){
                                                                                echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Work in Progress</div>';
                                                                            }elseif($list->stage_status == 'pending_for_approval'){
                                                                                echo '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Approval</div>';
                                                                            }elseif($list->stage_status == 'pending_for_printable_file'){
                                                                                echo '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Final File</div>';
                                                                            }elseif($list->stage_status == 'completed'){
                                                                                echo '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>';
                                                                            }
                                                                        ?></td>
                                                                    <td>
                                                                        <?php
                                                                            $approval_status = $list->approval_status;
                                                                            echo (empty($approval_status) || $approval_status=='pending') ? ' <a class="" style="cursor:default;color:#F44336;font-weight:bold;font-size:14px;">Pending </a> ' : '  <a class=""'.(($approval_status == 'declined') ? '  style="cursor:default;font-weight:bold;color:#FF5722;font-size:14px;"' : 'style="cursor:default;font-weight:bold;color:#4CAF50;/*padding:7px;*/font-size:14px;"' ).' >'.ucwords($approval_status).' </a>';
                                                                        ?>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>admin/order_details?id=<?php echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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

      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('admin/includes/foot'); 
        ?>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.js"></script>
        <!-- datepicker js -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <!-- Required datatable js -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>
        <!-- Buttons examples -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-buttons/js/dataTables.buttons.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-buttons-bs4/js/buttons.bootstrap4.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/jszip/jszip.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/pdfmake/build/pdfmake.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/pdfmake/build/vfs_fonts.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-buttons/js/buttons.html5.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-buttons/js/buttons.print.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-buttons/js/buttons.colVis.min.js"></script>
        
        <!-- Responsive examples -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>


        <script type="text/javascript">
            // $('.datatable').dataTable( {
            //   "ordering": false
            // });
            $('.designer_select').select2({
               placeholder: "Search Designer",
               width: '100%',
            });
            $('.select').select2({
               placeholder: "Search Customer",
               width: '100%',
            });
            $('.from_date').datepicker({
               format: "mm/dd/yyyy",
               autoclose: true,
               todayHighlight: true,
               // startDate: '-0m'
            }).on('change', function(){
                $('.to_date').datepicker('setStartDate', new Date($(this).val()));
            });

            $('.to_date').datepicker({
               format: "mm/dd/yyyy",
               autoclose: true,
               todayHighlight: true,
               // startDate: '-0m'
            }).on('change', function(){
                $('.from_date').datepicker('setEndDate', new Date($(this).val()));
            });

            $('.due_from_date').datepicker({
               format: "mm/dd/yyyy",
               autoclose: true,
               todayHighlight: true,
               // startDate: '-0m'
            }).on('change', function(){
                $('.due_to_date').datepicker('setStartDate', new Date($(this).val()));
            });

            $('.due_to_date').datepicker({
               format: "mm/dd/yyyy",
               autoclose: true,
               todayHighlight: true,
               // startDate: '-0m'
            }).on('change', function(){
                $('.due_from_date').datepicker('setEndDate', new Date($(this).val()));
            });

            $('#datatable-buttons').DataTable({
                "ordering": false,
                responsive: true,
                dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print', 'colvis'
                // ],
                buttons: [
                    {
                        extend: 'pdf',
                        footer: true,
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6,7]
                        }
                    },
                    {
                        extend: 'csv',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6,7]
                        }
              
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6,7]//Your Column value those you want
                        }
                    },
                    {
                        extend: 'print',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6,7]
                        }
                    }        
                ]  

            });
        </script>

    </body>
</html>
