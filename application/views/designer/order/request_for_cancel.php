<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Designer :: Request for Cancellation | Printadors';
            $this->load->view('designer/includes/head',$data); 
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
                $this->load->view('designer/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'subscription';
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
        
                                            <div class="table-responsive mb-4">
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl No</th>
                                                            <th>Order Details</th>
                                                            <th>Reason</th>
                                                            <th>Request Date</th>
                                                            <th>Status</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        if($request_list) { 
                                                           $row=1;
                                                           foreach($request_list as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo $row++; ?>
                                                                    </td>
                                                                    <?php 
                                                                        $order_details = $this->CommonModel->get_order_details($list->order_id); 
                                                                    ?>
                                                                    <?php
                                                                        if(isset($list->status) && !empty($list->status) && ($list->status == 'pending')){
                                                                    ?>
                                                                            <td><a href="<?php echo base_url(); ?>designer/order_details?id=<?php echo $order_details->id; ?>"><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></a></td>
                                                                    <?php 
                                                                        }else{
                                                                    ?>
                                                                            <td><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></td>
                                                                    <?php
                                                                        }
                                                                    ?>
                                                                    
                                                                    <td><?php echo ((isset($list->reason) && !empty($list->reason)) ? $list->reason : ''); ?></td>
                                                                    <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                    <td><?php echo ((isset($list->status) && !empty($list->status)) ? ucwords($list->status) : ''); ?></td>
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
</html>
