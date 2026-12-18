<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Senior Designer Manager :: Pending Quotation | Printadors';
            $this->load->view('senior_designermanager/includes/head',$data); 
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
                $this->load->view('senior_designermanager/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'pending_quotes';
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
                                    <h4 class="mb-0">Pending Quotation</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Pending Quotation</li>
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
        
                                            <div class="col-xxl-12">
                                                <div class="card mt-xxl-n5">
                                                    <div class="card-header">
                                                        <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                                            <li class="nav-item">
                                                                <a class="nav-link text-body active" data-bs-toggle="tab" href="#pending" role="tab"><i class="fas fa-home"></i> Pending Quotation</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link text-body" data-bs-toggle="tab" href="#updated" role="tab"><i class="fas fa-home"></i> Updated Quotation</a>
                                                            </li>
                                                            <li class="nav-item">
                                                                <a class="nav-link text-body" data-bs-toggle="tab" href="#declined" role="tab"><i class="fas fa-home"></i> Declined Quotation</a>
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div class="card-body p-4">
                                                        <div class="tab-content">
                                                            <div class="tab-pane active" id="pending" role="tabpanel">

                                                                <div>
                                                                    <div class="table-responsive mb-4">
                                                                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Customer Details</th>
                                                                                    <th>Quote Details</th>
                                                                                    <th>Total Amount</th>
                                                                                    <th>Created Date</th>
                                                                                    <th style="width: 120px;">Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            <?php 
                                                                                if(isset($pending_quotes) && !empty($pending_quotes)) { 
                                                                                   $row=1;
                                                                                   foreach($pending_quotes as $list) { 
                                                                            ?>
                                                                                        <tr>
                                                                                            <td>
                                                                                                <?php $customer_details = $this->CommonModel->get_customer_details_by_user_id($list->customer_user_id); ?>
                                                                                                <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></br>
                                                                                                <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> </br><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>
                                                                                            </td>
                                                                                            <td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></td>
                                                                                            
                                                                                            <td><?php echo ((isset($list->grand_total) && !empty($list->grand_total)) ? '$'.$list->grand_total : 'N / A'); ?></td>
                                                                                            <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                                            <td>
                                                                                                <a href="<?php echo base_url(); ?>seniordesignermanager/manage_quotes?id=<?php echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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
                                                            <div class="tab-pane" id="updated" role="tabpanel">

                                                                <div>
                                                                    <div class="table-responsive mb-4">
                                                                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Customer Details</th>
                                                                                    <th>Quote Details</th>
                                                                                    <th>Total Amount</th>
                                                                                    <th>Created Date</th>
                                                                                    <th style="width: 120px;">Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            <?php 
                                                                                if(isset($updated_quotes) && !empty($updated_quotes)) { 
                                                                                   $row=1;
                                                                                   foreach($updated_quotes as $list) { 
                                                                            ?>
                                                                                        <tr>
                                                                                            <td>
                                                                                                <?php $customer_details = $this->CommonModel->get_customer_details_by_user_id($list->customer_user_id); ?>
                                                                                                <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></br>
                                                                                                <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> </br><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>
                                                                                            </td>
                                                                                            <td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></td>
                                                                                            
                                                                                            <td><?php echo ((isset($list->grand_total) && !empty($list->grand_total)) ? '$'.$list->grand_total : 'N / A'); ?></td>
                                                                                            <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                                            <td>
                                                                                                <a href="<?php echo base_url(); ?>seniordesignermanager/manage_quotes?id=<?php echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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
                                                            <div class="tab-pane" id="declined" role="tabpanel">

                                                                <div>
                                                                    <div class="table-responsive mb-4">
                                                                        <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                                            <thead>
                                                                                <tr>
                                                                                    <th>Customer Details</th>
                                                                                    <th>Quote Details</th>
                                                                                    <!-- <th>Declined Reason</th> -->
                                                                                    <th>Created Date</th>
                                                                                    <th style="width: 120px;">Action</th>
                                                                                </tr>
                                                                            </thead>
                                                                            <tbody>
                                                                            <?php 
                                                                                if(isset($declined_quotes) && !empty($declined_quotes)) { 
                                                                                   $row=1;
                                                                                   foreach($declined_quotes as $list) { 
                                                                            ?>
                                                                                        <tr>
                                                                                            <td>
                                                                                                <?php $customer_details = $this->CommonModel->get_customer_details_by_user_id($list->customer_user_id); ?>
                                                                                                <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></br>
                                                                                                <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> </br><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>
                                                                                            </td>
                                                                                            <td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></td>
                                                                                            
                                                                                            <!-- <td><?php //echo ((isset($list->declined_reason) && !empty($list->declined_reason)) ? $list->declined_reason : 'N / A'); ?></td> -->
                                                                                            <td><?php echo ((isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''); ?></td>
                                                                                            <td>
                                                                                                <a href="<?php echo base_url(); ?>seniordesignermanager/manage_quotes?id=<?php echo $list->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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
