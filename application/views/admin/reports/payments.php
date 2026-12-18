<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Admin :: Payments Report | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.css">
        <!-- datepicker css -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.css">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
<style type="text/css">
    td {
  white-space: normal !important; 
  word-wrap: break-word;  
}
table {
  table-layout: fixed;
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
                $data['page'] = 'payments_report';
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
                                    <h4 class="mb-0">Payments</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Reports</a></li>
                                            <li class="breadcrumb-item active">Payments</li>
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
                                                $customer = (isset($_GET['customer']) && !empty($_GET['customer'])) ? $_GET['customer'] : '';
                                                $from_date = (isset($_GET['from_date']) && !empty($_GET['from_date'])) ? $_GET['from_date'] : '';
                                                $to_date = (isset($_GET['to_date']) && !empty($_GET['to_date'])) ? $_GET['to_date'] : '';
                                                $payment_method = (isset($_GET['payment_method']) && !empty($_GET['payment_method'])) ? $_GET['payment_method'] : ''; ?>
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
                                                                <?php 
                                                                    $customers = $this->AdminModel->get_customers();
                                                                ?>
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
                                                                <div class="col-lg-3 form-group">
                                                                    <div>
                                                                        <label for="owner-field" class="form-label">Payment Method</label>
                                                                        <select name="payment_method" class="form-select">
                                                                            <option value="">Select Payment Method</option>
                                                                            <option value="card" <?php echo ((isset($payment_method) && !empty($payment_method) &&  ($payment_method == 'card')) ? 'selected="selected"' : ''); ?>>Card</option>
                                                                            <option value="cashapp" <?php echo ((isset($payment_method) && !empty($payment_method) &&  ($payment_method == 'cashapp')) ? 'selected="selected"' : ''); ?>>Cash App</option>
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
                                                                            <a href="<?php echo base_url(); ?>admin/payments_report" class="btn btn-warning waves-effect waves-light w-md">Clear</a>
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
                                                            <th width="80">Invoice No</th>
                                                            <th width="400">Order Details</th>
                                                            <th>Customer Details</th>
                                                            <th>Invoice Date</th>
                                                            <th>Amount</th>
                                                            <th>Transaction</th>
                                                            <th>Payment Method</th>
                                                            <!-- <th style="width: 120px;">Action</th> -->
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        $filter_data['from_date'] = $from_date;
                                                        $filter_data['to_date'] = $to_date;
                                                        $filter_data['customer'] = $customer;
                                                        $filter_data['payment_method'] = $payment_method;
                                                        $customers = $this->AdminModel->payments_report($filter_data);
                                                        if($customers) { 
                                                           $row=1;
                                                           foreach($customers as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td><?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>
                                                                    </td>
                                                                <!-- <?php 
                                                                    // $order_details = '';
                                                                    // $selected_order_id = (isset($list->order_id) && !empty($list->order_id)) ? (explode(', ', $list->order_id)) : '';
                                                                    // foreach ($selected_order_id as $key => $value) {
                                                                    //     if(isset($value) && !empty($value)){
                                                                    //             $order_data = $this->CommonModel->get_order_details($value);
                                                                    //             $order_details .= '<ul class="list-inline mb-0">';
                                                                    //                $order_details .= '<li class="list-inline-item"> <span class="fw-medium">'.$order_data->id.' - '.$order_data->order_name.'</span></li>';
                                                                    //             $order_details .='</ul>';
                                                                            
                                                                    //     }
                                                                    // }
                                                                    // $orders = ($order_details) ? $order_details : 'No Order';
                                                                ?> -->
                                                                   <td style="word-wrap: break-word;"><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></td>
                                                                <?php 
                                                                    $customer_details = $this->AdminModel->customer_details($list->customer_id);
                                                                ?>
                                                                    <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                                    <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>
                                                                    <td><?php echo ((isset($list->grand_total) && !empty($list->grand_total)) ? '$'.$list->grand_total : ''); ?></td>
                                                                    <td><?php echo ((isset($list->payment_intent_id) && !empty($list->payment_intent_id)) ? $list->payment_intent_id : ''); ?></td>
                                                                    <td><?php echo ((isset($list->payment_method) && !empty($list->payment_method)) ? $list->payment_method : ''); ?></td>
                                                                    <!-- <td><a href="<?php //echo base_url(); ?>admin/invoice_details?id=<?php //echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a></td> -->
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
                            columns: [0,1,2,3,4,5,6]
                        }
                    },
                    {
                        extend: 'csv',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6]
                        }
              
                    },
                    {
                        extend: 'excel',
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6]//Your Column value those you want
                        }
                    },
                    {
                        extend: 'print',
                        footer: false,
                        exportOptions: {
                            columns: [0,1,2,3,4,5,6]
                        }
                    }        
                ]  

            });
        </script>

    </body>
</html>
