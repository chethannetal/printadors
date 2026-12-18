<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Admin :: Subscription List | Printadors';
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
                $data['page'] = 'subscription';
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
                                    <h4 class="mb-0">Subscription List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Subscription List</li>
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
                                                            <th>Customer Details</th>
                                                            <th>Package</th>
                                                            <th>Price</th>
                                                            <th>Start Date</th>
                                                            <th>End Date</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        if($subscription_list) { 
                                                           $row=1;
                                                           foreach($subscription_list as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></br>
                                                                        <?php echo ((isset($list->email_id) && !empty($list->email_id)) ? $list->email_id : ''); ?> </br><?php echo ((isset($list->phone_no) && !empty($list->phone_no)) ? $list->phone_no : ''); ?>
                                                                    </td>
                                                                    <?php 
                                                                        $subscriber = $this->AdminModel->get_subscriber_details($list->stripe_subscription_id); 
                                                                    ?>
                                                                    <td><?php echo ((isset($subscriber->package_name) && !empty($subscriber->package_name)) ? $subscriber->package_name : ''); ?></td>
                                                                    
                                                                    <td><?php echo ((isset($subscriber->package_price) && !empty($subscriber->package_price)) ? '$'.$subscriber->package_price : '$0'); ?></td>
                                                                    <td><?php echo ((isset($subscriber->start_date) && !empty($subscriber->start_date)) ? date("m-d-Y", strtotime($subscriber->start_date)) : ''); ?></td>
                                                                    <td><?php echo ((isset($subscriber->end_date) && !empty($subscriber->end_date)) ? date("m-d-Y", strtotime($subscriber->end_date)) : ''); ?></td>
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

    </body>
</html>
