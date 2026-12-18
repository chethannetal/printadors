<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Admin :: Customers Report | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.css">
        <!-- datepicker css -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.css">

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
                $data['page'] = 'customers_report';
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
                                    <h4 class="mb-0">Customers</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                            <li class="breadcrumb-item active">Customers</li>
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
                                                $subscription = (isset($_GET['subscription']) && !empty($_GET['subscription'])) ? $_GET['subscription'] : '';
                                                $from_date = (isset($_GET['from_date']) && !empty($_GET['from_date'])) ? $_GET['from_date'] : '';
                                                $to_date = (isset($_GET['to_date']) && !empty($_GET['to_date'])) ? $_GET['to_date'] : '';
                                                $status = (isset($_GET['status']) && !empty($_GET['status'])) ? $_GET['status'] : ''; ?>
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
                                                                            <input type="text" class="form-control to_date" name="to_date" value="<?php echo ((isset($to_date) && !empty($to_date)) ? $to_date : ''); ?>" autocomplete="off" placeholder="To Date">
                                                                            <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Subscription type</label>
                                                                        <select name="subscription" class="form-select">
                                                                            <option value="">Select Subscription Type</option>
                                                                            <option value="1" <?php echo ((isset($subscription) && !empty($subscription) &&  ($subscription == '1')) ? 'selected="selected"' : ''); ?>>Package Subscription</option>
                                                                            <option value="2" <?php echo ((isset($subscription) && !empty($subscription) &&  ($subscription == '2')) ? 'selected="selected"' : ''); ?>>Pay as You Go</option>
                                                                            <option value="3" <?php echo ((isset($subscription) && !empty($subscription) &&  ($subscription == '3')) ? 'selected="selected"' : ''); ?>>Yet to Subscribe</option>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Status</label>
                                                                        <select name="status" class="form-select">
                                                                            <option value="">Select Status</option>
                                                                            <option value="1" <?php echo ((isset($status) && !empty($status) &&  ($status == '1')) ? 'selected="selected"' : ''); ?>>Active</option>
                                                                            <option value="2" <?php echo ((isset($status) && !empty($status) &&  ($status == '2')) ? 'selected="selected"' : ''); ?>>Suspended</option>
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
                                                                            <a href="<?php echo base_url(); ?>admin/customers_report" class="btn btn-warning waves-effect waves-light w-md">Clear</a>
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
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                            <th>Phone</th>
                                                            <th>Subscription Type</th>
                                                            <th>Join Date</th>
                                                            <th>Status</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        $customers = $this->AdminModel->customers_report($from_date,$to_date, $status, $subscription);
                                                        if($customers) { 
                                                           $row=1;
                                                           foreach($customers as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-xs rounded-circle me-2">
                                                                        <span><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></span>
                                                                    </td>
                                                                    <td><?php echo ((isset($list->email_id) && !empty($list->email_id)) ? $list->email_id : ''); ?></td>
                                                                    
                                                                    <td><?php echo ((isset($list->phone_no) && !empty($list->phone_no)) ? $list->phone_no : ''); ?></td>
                                                                    <td><?php echo ((isset($list->subscribed) && !empty($list->subscribed) && ($list->subscribed == 1)) ? 'Package Subscription' : ((isset($list->is_pay_as_you_go_selected) && !empty($list->is_pay_as_you_go_selected) && ($list->is_pay_as_you_go_selected == 1)) ? 'Pay as Go' : 'Yet to Subscribe')); ?></td>
                                                                    <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>
                                                                    <td>
                                                                        <?php echo ((isset($list->status) && !empty($list->status
                                                                        )) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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

            $('#datatable-buttons').DataTable({
                responsive: true,
                dom: 'Bfrtip',
                // buttons: [
                //     'copy', 'csv', 'excel', 'pdf', 'print', 'colvis'
                // ],
                buttons: [
                    {
                        extend: 'pdf',
                        // className: 'btn-info',
                        footer: true,
                        exportOptions: {
                            columns: [0,1,2,3,4,5]
                        }
                    },
                    {
                        extend: 'csv',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5]
                        }
              
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [ 0, 1, 2, 3, 4, 5 ] //Your Column value those you want
                        }
                    },
                    {
                        extend: 'print',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5]
                        }
                    }        
                ]  

            });
        </script>

    </body>
</html>
