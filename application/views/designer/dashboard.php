<!doctype html>
<html lang="en">


    <head>

        <?php
            $data['title'] = 'Designer :: Dashboard | Printadors';
            $this->load->view('designer/includes/head',$data);
        ?>
        <link rel="stylesheet" type="text/css" href="<?php echo base_url(); ?>assets/minible/libs/toastr/build/toastr.min.css">
        <style>
            .card{
                min-width: 100%;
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
                $this->load->view('designer/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'dashboard';
                $this->load->view('designer/includes/sidebar',$data);
                // $declined_order_count = ((isset($declined_order) && !empty($declined_order)) ? count($declined_order) : 0 );
            ?>
            <!-- Left Sidebar End -->
            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">
                        <!-- <div class="position-fixed top-0 center-0 p-3" style="z-index: 11;">
                            <div id="liveToast" class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
                                <div class="toast-header">
                                    <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" class="me-2" height="18">
                                    <strong class="me-auto">Minible</strong>
                                    <small class="text-muted">11 mins ago</small>
                                    <button type="button" class="btn-close" data-bs-dismiss="toast"
                                        aria-label="Close"></button>
                                </div>
                                <div class="toast-body">
                                    Hello, world! This is a toast message.
                                </div>
                            </div>
                        </div> -->
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Welcome <?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?> <?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?>!</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Dashboard</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end mt-2">
                                            <div id="total-revenue-chart" data-colors='["--bs-primary"]'></div>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo (isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0 ; ?></span></h4>
                                            <p class="text-muted mb-0">Total Orders</p>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end mt-2">
                                            <div id="orders-chart" data-colors='["--bs-success"]'> </div>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo (isset($pending_orders->total) && !empty($pending_orders->total)) ? $pending_orders->total : 0 ; ?></span></h4>
                                            <p class="text-muted mb-0">Pending Orders</p>
                                        </div>                                       
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end mt-2">
                                            <div id="customers-chart" data-colors='["--bs-primary"]'> </div>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo (isset($declined_orders->total) && !empty($declined_orders->total)) ? $declined_orders->total : 0 ; ?></span></h4>
                                            <p class="text-muted mb-0">Declined Orders</p>
                                        </div>                                      
                                    </div>
                                </div>
                            </div> <!-- end col-->

                            <div class="col-md-6 col-xl-3">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end mt-2">
                                            <div id="growth-chart" data-colors='["--bs-warning"]'></div>
                                        </div>
                                        <div>
                                            <h4 class="mb-1 mt-1"> <span data-plugin="counterup"><?php echo (isset($completed_orders->total) && !empty($completed_orders->total)) ? $completed_orders->total : 0 ; ?></span></h4>
                                            <p class="text-muted mb-0">Completed Orders</p>
                                        </div>                                      
                                    </div>
                                </div>
                            </div> <!-- end col-->
                        </div> <!-- end row-->

                        <div class="row">      
                            <div class="col-xl-6 d-flex align-items-stretch">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <div class="dropdown">
                                                <a  href="<?php echo base_url(); ?>designer/order_list?stage_status=work_in_progress" >
                                                    <span class="text-muted"><u>View All</u></span>
                                                </a>                                               
                                            </div>
                                        </div>
                                        <h4 class="card-title mb-4">Work in Progress</h4>

                                        <div data-simplebar style="max-height: 339px;">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-centered table-nowrap">
                                                    <tbody>
                                                    <?php
                                                        if($work_in_progress_order){
                                                            foreach($work_in_progress_order as $list){
                                                    ?>
                                                                <tr>     
                                                                    <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"> #<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?> </a></td>                                   
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><h6 class="font-size-15 mb-1 fw-normal"><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></h6></a>                                                                
                                                                    </td>
                                                                    
                                                                </tr>
                                                    <?php
                                                            }
                                                        }else{
                                                    ?>
                                                                <tr>

                                                                    <td colspan="2" class="text-center">No Orders Found</td>
                                                                </tr>
                                                    <?php
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div> <!-- enbd table-responsive-->
                                        </div> <!-- data-sidebar-->
                                    </div><!-- end card-body-->
                                </div> <!-- end card-->
                            </div><!-- end Col -->
                            <div class="col-xl-6 d-flex align-items-stretch">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <div class="dropdown">
                                                <a  href="<?php echo base_url(); ?>designer/rush_order" >
                                                    <span class="text-muted"><u>View All</u></span>
                                                </a>                                               
                                            </div>
                                        </div>
                                        <h4 class="card-title mb-4">Rush Orders</h4>

                                        <div data-simplebar style="max-height: 339px;">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-centered table-nowrap">
                                                    <tbody>
                                                    <?php
                                                        if($rush_order){
                                                            foreach($rush_order as $list){
                                                    ?>
                                                                <tr>     
                                                                    <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"> #<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?> </a></td>                                   
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><h6 class="font-size-15 mb-1 fw-normal"><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></h6></a>                                                                
                                                                    </td>
                                                                    
                                                                </tr>
                                                    <?php
                                                            }
                                                        }else{
                                                    ?>
                                                                <tr>

                                                                    <td colspan="2" class="text-center">No Orders Found</td>
                                                                </tr>
                                                    <?php
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div> <!-- enbd table-responsive-->
                                        </div> <!-- data-sidebar-->
                                    </div><!-- end card-body-->
                                </div> <!-- end card-->
                            </div><!-- end Col -->
                        </div> <!-- end row-->

                        <div class="row">      
                            <div class="col-xl-6 d-flex align-items-stretch">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <div class="dropdown">
                                                <a  href="<?php echo base_url(); ?>designer/order_list?stage_status=pending_for_design" >
                                                    <span class="text-muted"><u>View All</u></span>
                                                </a>                                               
                                            </div>
                                        </div>
                                        <h4 class="card-title mb-4">Pending for Design</h4>

                                        <div data-simplebar style="max-height: 339px;">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-centered table-nowrap">
                                                    <tbody>
                                                    <?php
                                                        if($pending_for_design_order){
                                                            foreach($pending_for_design_order as $list){
                                                    ?>
                                                                <tr>     
                                                                    <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"> #<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?> </a></td>                                   
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><h6 class="font-size-15 mb-1 fw-normal"><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></h6></a>                                                                
                                                                    </td>
                                                                    
                                                                </tr>
                                                    <?php
                                                            }
                                                        }else{
                                                    ?>
                                                                <tr>

                                                                    <td colspan="2" class="text-center">No Orders Found</td>
                                                                </tr>
                                                    <?php
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div> <!-- enbd table-responsive-->
                                        </div> <!-- data-sidebar-->
                                    </div><!-- end card-body-->
                                </div> <!-- end card-->
                            </div><!-- end Col -->
                            <div class="col-xl-6 d-flex align-items-stretch">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="float-end">
                                            <div class="dropdown">
                                                <a  href="<?php echo base_url(); ?>designer/order_list?stage_status=pending_for_printable_file" >
                                                    <span class="text-muted"><u>View All</u></span>
                                                </a>                                               
                                            </div>
                                        </div>
                                        <h4 class="card-title mb-4">Pending for Printable File Orders</h4>

                                        <div data-simplebar style="max-height: 339px;">
                                            <div class="table-responsive">
                                                <table class="table table-borderless table-centered table-nowrap">
                                                    <tbody>
                                                    <?php
                                                        if($pending_for_printable_file_order){
                                                            foreach($pending_for_printable_file_order as $list){
                                                    ?>
                                                                <tr>     
                                                                    <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"> #<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?> </a></td>                                   
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><h6 class="font-size-15 mb-1 fw-normal"><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></h6></a>                                                                
                                                                    </td>
                                                                    
                                                                </tr>
                                                    <?php
                                                            }
                                                        }else{
                                                    ?>
                                                                <tr>

                                                                    <td colspan="2" class="text-center">No Orders Found</td>
                                                                </tr>
                                                    <?php
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
                                            </div> <!-- enbd table-responsive-->
                                        </div> <!-- data-sidebar-->
                                    </div><!-- end card-body-->
                                </div> <!-- end card-->
                            </div><!-- end Col -->
                        </div> <!-- end row-->
                        <!-- end page title -->
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <h4 class="card-title mb-4">Latest Orders</h4>
                                        <div class="table-responsive">
                                            <table class="table table-centered table-nowrap mb-0">
                                                <thead class="table-light">
                                                    <tr>

                                                        <th>Order Details</th>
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

                                                                <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="text-body fw-bold">#<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id. ' - ' : ''); ?>

                                                                    <!-- <p> -->
                                                                        <?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?>
                                                                    <!-- </p>  -->
                                                                </a></td>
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
                                                                    <a href="<?php //echo base_url(); ?>designer/order_details?id=<?php //echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="btn btn-primary btn-sm btn-rounded waves-effect waves-light">
                                                                        View Details
                                                                    </a>
                                                                </td> -->
                                                            </tr>
                                                <?php
                                                        }
                                                    }else{
                                                ?>
                                                            <tr>

                                                                <td colspan="4" class="text-center"><strong >No Orders Found</strong></td>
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
                    $this->load->view('designer/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->



        <!-- Right Sidebar -->
        <?php
            $this->load->view('designer/includes/rightsidebar');
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
                $this->load->view('designer/includes/foot');
            ?>

    </body>

</html>
