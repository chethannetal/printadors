<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Senior Designer Manager :: Archived Order List | Printadors';
            $this->load->view('senior_designermanager/includes/head',$data); 
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

    </head>

    
    <body>

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">

            
            <?php 
                $this->load->view('senior_designermanager/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'archived_orders';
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
                                                            <th>Designer</th>
                                                            <th>Order Status</th>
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
                                                                    <td><?php echo ((isset($list->designer_name) && !empty($list->designer_name)) ? $list->designer_name : ''); ?> </td>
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
                                                                    <td><a href="<?php echo base_url();?>seniordesignermanager/order_details?id=<?php echo $list->id; ?>" class="btn btn-primary btn-sm">View</a></td>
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
                    $this->load->view('senior_designermanager/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('senior_designermanager/includes/foot'); 
        ?>

    </body>
</html>
