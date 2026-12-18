<!doctype html>
<html lang="en">

    
    <head>

        <?php 
            $data['title'] = 'Dashboard | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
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
                $data['page'] = 'dashboard';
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
                                    <h4 class="mb-0">Dashboard</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Printadors</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div>
                                            <h4 class="mb-1 mt-1"><?php echo ((isset($total_revenue->total_revenue) && !empty($total_revenue->total_revenue)) ? '$'.$total_revenue->total_revenue : '$0.00'); ?></span></h4>
                                            <p class="text-muted mb-0">Total Revenue by Subscription</p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col-->
                            
                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div>
                                            <h4 class="mb-1 mt-1"><?php echo ((isset($total_invoice_amount->invoice_amount) && !empty($total_invoice_amount->invoice_amount)) ? '$'.$total_invoice_amount->invoice_amount : '$0.00'); ?></span></h4>
                                            <p class="text-muted mb-0">Total Revenue by Pay as Go</p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div>
                                            <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo ((isset($total_order->total_order) && !empty($total_order->total_order)) ? $total_order->total_order : '0'); ?></span></h4>
                                            <p class="text-muted mb-0">Total Orders</p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div>
                                            <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo ((isset($total_customer->customer) && !empty($total_customer->customer)) ? $total_customer->customer : '0'); ?></span></h4>
                                            <p class="text-muted mb-0">Total Customers</p>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- end col-->
                        </div> <!-- end row-->

                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Recent Orders</h4>
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                     
                                                        <th>Order Details</th>
                                                        <th>Customer Name</th>
                                                        <th>Assigned To</th>
                                                        <th>Status</th>
                                                        <th>Created On</th>
                                                        <th>Due Date</th>
                                                        <!-- <th>View Details</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                    if($latest_order){
                                                        foreach($latest_order as $list){
                                                ?>
                                                            <tr>
                                                               
                                                                <td><a href="<?php echo base_url(); ?>admin/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="text-body fw-bold">#<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id.' - ' : ''); ?>

                                                                    <!-- <p> -->
                                                                        <?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?>
                                                                    <!-- </p> -->
                                                                    </a>  </td>
                                                                <td><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></td>
                                                                <td><?php echo ((isset($list->designer_name) && !empty($list->designer_name)) ? $list->designer_name : 'Not Assigned'); ?></td>
                                                                <td>
                                                                <?php
                                                                    if($list->stage_status == 'pending_for_assign'){
                                                                        echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending (To Be Assigned)</div>';
                                                                    }else if($list->stage_status == 'pending_for_design'){
                                                                        echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
                                                                    }else if($list->stage_status == 'work_in_progress'){
                                                                        echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Work in Progress</div>';
                                                                    }else if($list->stage_status == 'pending_for_approval'){
                                                                        echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Approval</div>';
                                                                    }else if($list->stage_status == 'pending_for_printable_file'){
                                                                        echo '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Final File</div>';
                                                                    }else if($list->stage_status == 'completed'){
                                                                        echo '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>';
                                                                    }
                                                                ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?>
                                                                </td>
                                                                <td>
                                                                    <?php echo (isset($list->due_date) && !empty($list->due_date)) ? date("m-d-Y", strtotime($list->due_date)) : ''; ?>
                                                                </td>
                                                                <!-- <td>
                                                                    <a href="<?php //echo base_url(); ?>admin/order_details?id=<?php //echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light">
                                                                        View Details
                                                                    </a>
                                                                </td> -->
                                                            </tr>
                                                <?php 
                                                        }
                                                    }
                                                ?>
                                                    
                                                  
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
                                    </div>
                                </div>
                            </div>
                        </div>


                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Latest Transaction</h4>
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>Invocie ID</th>
                                                        <th>Order Details</th>
                                                        <th>Total</th>
                                                        <th>Payment Status</th>
                                                        <th>Payment Method</th>
                                                        <th>Date</th>
                                                        <!-- <th>View Details</th> -->
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php 
                                                    if($invoices){
                                                        foreach($invoices as $list){
                                                ?>
                                                    <tr>
                                                        <td><a href="<?php echo base_url(); ?>admin/invoice_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="text-body fw-bold">#<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?></a> </td>
                                                        <?php 
                                                            $order_details = '';
                                                            if($list->order_id){
                                                                $selected_order_id = (isset($list->order_id) && !empty($list->order_id)) ? (explode(', ', $list->order_id)) : '';
                                                                foreach ($selected_order_id as $key => $value) {
                                                                    if(isset($value) && !empty($value)){
                                                                        $order_data = $this->CommonModel->get_order_details($value);
                                                                        $order_details .= '<a href="javascript: void(0);" class="text-body fw-bold">#'.$order_data->id.'</a>';
                                                                        $order_details .= '<p>'.$order_data->order_name.'</p>';
                                                                        
                                                                    }
                                                                }
                                                                $orders = ($order_details) ? $order_details : 'No Order';
                                                            }
                                                        ?>
                                                        <td><?php echo (isset($orders) && !empty($orders)) ? $orders : ''; ?></td>
                                                        <td>
                                                            <?php echo ((isset($list->grand_total) && !empty($list->grand_total)) ? '$'.$list->grand_total : '$0.00'); ?>
                                                        </td>
                                                        <td>
                                                            <span class="badge rounded-pill bg-success-subtle text-success font-size-12">Paid</span>
                                                        </td>
                                                        <td>
                                                            <?php echo ((isset($list->payment_method) && !empty($list->payment_method)) ? ucfirst($list->payment_method) : 'N / A'); ?>
                                                        </td>
                                                        <td>
                                                            <?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?>
                                                        </td>
                                                        <!-- <td>
                                                            <a href="<?php //echo base_url(); ?>admin/invoice_details?id=<?php //echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light">
                                                                View Details
                                                            </a>
                                                        </td> -->
                                                    </tr>
                                                <?php 
                                                        }
                                                    }else{
                                                ?>
                                                            <tr>
                                                               
                                                                <td colspan="6" class="text-center"><strong >No Invoices Found</strong></td>
                                                            </tr>
                                                <?php 
                                                    }
                                                ?>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- end table-responsive -->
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

        

        <!-- Right Sidebar -->
        <?php 
            $this->load->view('admin/includes/rightsidebar'); 
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('admin/includes/foot'); 
        ?>

    </body>

</html>