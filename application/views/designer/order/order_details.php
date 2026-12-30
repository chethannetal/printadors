<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Designer :: Orders Details | Printadors';
            $this->load->view('designer/includes/head',$data);
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

        <style>
            .download_image{
                  bottom: 0; 
                  position: absolute;
                  transform: translate(0, 1px);
                  left: 0;
                  right: 0; 
                  min-height: 35px;
                  font-size: 12pt;
              }
            #cover-spin {
                position:fixed;
                width:100%;
                left:0;right:0;top:0;bottom:0;
                background-color: rgba(255,255,255,0.7);
                z-index:9999;
                display:none;
            }

            @-webkit-keyframes spin {
                from {-webkit-transform:rotate(0deg);}
                to {-webkit-transform:rotate(360deg);}
            }

            @keyframes spin {
                from {transform:rotate(0deg);}
                to {transform:rotate(360deg);}
            }

            #cover-spin::after {
                content:'';
                display:block;
                position:absolute;
                left:48%;top:35%;
                width:40px;height:40px;
                border-style:solid;
                /*border-color:black;*/
                border-color: #bf1e2e;
                border-top-color:transparent;
                border-width: 4px;
                border-radius:50%;
                -webkit-animation: spin .8s linear infinite;
                animation: spin .8s linear infinite;
            }
            .loader_content{
                text-align: center;
                position: absolute;
                top: 45% !important;
                left: 37% !important;
                font-weight: bold;
                font-size: 20px;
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
                $page = 'orders';
                $back_page_url = 'designer/order_list';
                if($order_details->stage_status == 'completed'){
                    $page = 'completed_orders';
                    $back_page_url = 'designer/completed_order_list';
                }
                $data['page'] = $page;
                $this->load->view('designer/includes/sidebar',$data);
            ?>
            <?php
                $redirect_url = base_url(uri_string());
                $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
                $user = $this->aauth->get_user();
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
                                    <h4 class="mb-0">Orders Details</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Orders Details</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                            <?php
                                }
                            ?>
                        </div>
                        <!-- end page title -->
                        <div id="cover-spin">
                            <div class="loader_content">
                                <p>Please wait we are processing!...</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-9">
                                <div class="card">
                                    <div class="card-body p-4">
                                    <?php
                                      $note_list = $this->CommonModel->get_display_notes($order_details->id,'order',$user->id);
                                      if($note_list){
                                     ?>
                                      <!-- <p style="color: #121212;font-weight: 500;font-size: 18px;border-radius: 9px;padding: 15px 20px;background-color: #f3f3f3;border: 1px solid #c5c5c5;margin-bottom: 20px;"> -->
                                        <p style="color: #ffffff;font-weight: 500;font-size: 18px;border-radius: 9px;padding: 15px 20px;background-color: #bf202f;border: 1px solid #bf202f;margin-bottom: 20px;">
                                      It appears that there are notes included in this order. Please review them to ensure you do not overlook any crucial details. </p>
                                      <?php
                                      }
                                      ?>
                                        <div class="row">
                                            <div class="col-md-12"> 
                                                <div class="float-end">
                                                <?php
                                                    if(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'pending_for_approval')){
                                                        $get_approval_design_details = ($order_details->id) ? $this->DesignerModel->get_approval_design_by_orderid($order_details->id) : '';
                                                        if(isset($get_approval_design_details) && ($get_approval_design_details->id))
                                                ?>
                                                            <a class="btn btn-sm btn-warning  withdraw_designs" href="javascript:void(0);" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>" data-approvaldesid="<?php echo ((isset($get_approval_design_details->id) && !empty($get_approval_design_details->id)) ? $get_approval_design_details->id : ''); ?>"> Withdraw Order Designs</a>

                                                            <a class="btn btn-sm btn-success  upload_temp_printable_file" href="javascript:void(0);" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>" data-approvaldesid="<?php echo ((isset($get_approval_design_details->id) && !empty($get_approval_design_details->id)) ? $get_approval_design_details->id : ''); ?>"> Upload Temporary Printable File</a>
                                                <?php 
                                                    }
                                                ?>
                                                <?php 
                                                    $request_for_cancel_details = $this->DesignerModel->get_request_for_cancel_details($order_details->id);
                                                    if(isset($request_for_cancel_details->status) && !empty($request_for_cancel_details->status) && ($request_for_cancel_details->status == 'pending')){
                                                    }else{
                                                ?>
                                                    <?php
                                                        if(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status != 'completed')){
                                                    ?>
                                                           

                                                                    <a class="btn btn-sm btn-danger  request_for_cancel" href="javascript:void(0);" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"> Request for Cancel</a>
                                                                
                                                    <?php
                                                        }
                                                    ?>
                                                
                                              

                                                    <?php
                                                        if(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'pending_for_design')){
                                                    ?>
                                                            <a class="btn btn-sm btn-primary  update_work_status" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>"><i class="fas fa-user-clock"></i> Update Work Status</a>


                                                    <?php
                                                        }elseif(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'work_in_progress')){
                                                    ?>
                                                            <a class="btn btn-sm btn-warning  upload_working_file " data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"> <i class="fa fa-upload"> </i> Upload Working (Raw) File</a>

                                                            <a class="btn btn-sm btn-success  upload_design" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"> <i class="fa fa-upload"> </i> Upload Design</a>
                                                    <?php
                                                        }elseif(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'pending_for_printable_file')){
                                                    ?>
                                                            <a class="btn btn-sm btn-warning  upload_working_file " data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designerid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"> <i class="fa fa-upload"> </i> Upload Working (Raw) File</a>

                                                            <a href="javascript:void(0);" class="btn btn-primary  btn-sm upload_printable_file" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>" data-phone="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>" data-email="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>"><i class="fa fa-upload"></i> Upload Final File</a>
                                                    <?php
                                                        }
                                                    ?>
                                                <?php 
                                                    }
                                                ?>
                                                <?php 
                                                    $requested_final_file_details = $this->DesignerModel->get_requested_additional_final_file_details($order_details->id);
                                                    if(isset($requested_final_file_details) && !empty($requested_final_file_details)){
                                                        if($requested_final_file_details->status == 0){
                                                ?>
                                                        <a href="javascript:void(0);" class="btn btn-primary  btn-sm upload_additional_final_file" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>" data-phone="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>" data-email="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>"><i class="fa fa-upload"></i> Upload Supplementary Final File</a>
                                                <?php 
                                                        }
                                                    }
                                                ?>
                                                <a class="btn btn-sm btn-info  " href="<?php echo base_url().$back_page_url; ?>"> <i class="fa fa-arrow-left"> </i> Back to order</a>
                                                <?php 
                                                    if(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'completed')){
                                                ?>
                                                        <a href="javascript:void(0);" class="btn btn-primary  btn-sm upload_printable_file" data-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" data-designid="<?php echo ((isset($order_details->designer_id) && !empty($order_details->designer_id)) ? $order_details->designer_id : ''); ?>" data-user="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>" data-phone="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>" data-email="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>"><i class="fa fa-upload"></i> Upload Final File</a>
                                                <?php 
                                                    }
                                                ?>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="card-body">
                                            <h4 class="card-title mb-4">Order Details - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>
                                            </h4>
                                            <div class="table-responsive table-card">
                                                <table class="table table-borderless align-middle mb-0">
                                                    <tbody>
                                                        <tr>
                                                            <td class="fw-medium">Order ID</td>
                                                            <td>#<span id="t-no"><?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?></span> </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Order Name</td>
                                                            <td><span id="t-no"><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?></span> </td>
                                                        </tr>
                                                        <?php
                                                            $category_details = $this->CommonModel->get_category_details($order_details->category);
                                                        ?>
                                                        <tr>
                                                            <td class="fw-medium">Category</td>
                                                            <td id="t-client"><?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?></td>
                                                        </tr>
                                                        <?php
                                                            $sub_category_details = $this->CommonModel->get_sub_category_details($order_details->sub_category);
                                                        ?>
                                                        <tr>
                                                            <td class="fw-medium">Sub Category</td>
                                                            <td id="t-client"><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></td>
                                                        </tr>
                                                        
                                                        <?php 
                                                            if(isset($order_details->sizes) && !empty($order_details->sizes)){
                                                        ?>
                                                                <tr>
                                                                    <td class="fw-medium">Dimensions(W X H) in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? $order_details->sizes : ''); ?></td>
                                                                    <td id="t-client"><?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?> in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? '<b>'.$order_details->sizes.'</b>' : ''); ?></td>
                                                                </tr>
                                                        <?php 
                                                            }
                                                        ?>
                                                        <?php 
                                                            if(isset($order_details->medium) && !empty($order_details->medium)){
                                                        ?>
                                                                <tr>
                                                                    <td class="fw-medium">Medium</td>
                                                                    <td id="t-client"><?php echo ((isset($order_details->medium) && !empty($order_details->medium)) ? $this->CommonModel->get_data_name_by_id($order_details->medium) : ''); ?></td>
                                                                </tr>
                                                        <?php 
                                                            }
                                                        ?>
                                                        <?php 
                                                            if(isset($order_details->style) && !empty($order_details->style)){
                                                        ?>
                                                                <tr>
                                                                    <td class="fw-medium">Style</td>
                                                                    <td id="t-client"><?php echo ((isset($order_details->style) && !empty($order_details->style)) ? $this->CommonModel->get_data_name_by_id($order_details->style) : ''); ?></td>
                                                                </tr>
                                                        <?php 
                                                            }
                                                        ?>
                                                        <?php 
                                                            if(isset($order_details->orientation) && !empty($order_details->orientation)){
                                                        ?>
                                                                <tr>
                                                                    <td class="fw-medium">Orientation</td>
                                                                    <td id="t-client"><?php echo ((isset($order_details->orientation) && !empty($order_details->orientation)) ? $this->CommonModel->get_data_name_by_id($order_details->orientation) : ''); ?></td>
                                                                </tr>
                                                        <?php 
                                                            }
                                                        ?>

                                                        <tr>
                                                            <td class="fw-medium">Rush Order</td>
                                                            <td>
                                                                <?php echo ((isset($order_details->is_rush_order) && !empty($order_details->is_rush_order && ($order_details->is_rush_order == 1))) ? '<b style="color: red">Yes</b>' : '<b>No</b>'); ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Output File Format</td>
                                                            <td id="t-client">
                                                            <?php
                                                                $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                                                                if($selected_output_file){
                                                                    foreach ($selected_output_file as $key => $value) {
                                                                        echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                                                    }
                                                                }
                                                            ?>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Create Date</td>
                                                            <td id="c-date"><?php echo (isset($order_details->date_added) && !empty($order_details->date_added)) ? date("m-d-Y h:i A", strtotime($order_details->date_added)) : 'N / A'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Due Date</td>
                                                            <td id="d-date"><?php echo (isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y h:i A", strtotime($order_details->due_date)) : 'N / A'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Design Sent On</td>
                                                            <td id="d-date"><?php echo (isset($order_details->approval_design_sent_date) && !empty($order_details->approval_design_sent_date)) ? date("m-d-Y h:i A", strtotime($order_details->approval_design_sent_date)) : 'N / A'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Design Approved On</td>
                                                            <td id="d-date"><?php echo (isset($order_details->date_approved) && !empty($order_details->date_approved)) ? date("m-d-Y h:i A", strtotime($order_details->date_approved)) : 'N / A'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td class="fw-medium">Completed On</td>
                                                            <td id="d-date"><?php echo (isset($order_details->completed_date    ) && !empty($order_details->completed_date  )) ? date("m-d-Y h:i A", strtotime($order_details->completed_date )) : 'N / A'; ?></td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                            </div>
                                        </div>
                                        <h6 class="text-uppercase mb-3">Order Description</h6>
                                        <p class="text-muted"><?php echo ((isset($order_details->description) && !empty($order_details->description)) ? $order_details->description : ''); ?></p>
                                        <div class="card-header">
                                            <h6 class="card-title fw-semibold mb-0">Uploaded Images or Sample images</h6>
                                        </div>
                                        <div class="card-body">
                                            <div class="table-responsive table-card">
                                                <table class="table table-nowrap align-middle table-borderless mb-0">
                                                    <thead class="table-light text-muted">
                                                        <tr>
                                                            <th scope="col">Sample Images</th>
                                                            <th scope="col">Comments</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        $customer_uploaded_files = $this->CommonModel->get_attachments('order',$order_details->id);
                                                        if($customer_uploaded_files){
                                                            foreach ($customer_uploaded_files as $cuf) {
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php
                                                                            if(!empty($cuf->path)){
                                                                              $file_name = $cuf->path;
                                                                              $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                              // echo $extension;
                                                                              $get_dropbox_data = $this->CommonModel->create_shared_link($cuf->path);
                                                                              if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                                                if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                          ?>
                                                                            <div class="card" style="max-width: 120px; ">
                                                                              <img
                                                                                src="<?php echo $get_dropbox_data['view_url']; ?>"
                                                                                class="card-img-top show-img"
                                                                                alt="" style="display: block; max-width: 100%;" data-path="<?php echo $get_dropbox_data['view_url']; ?>"
                                                                              />
                                                                              <div class="card-body text-center" style="padding: 8px;" >
                                                                               
                                                                              <?php 
                                                                                if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                              ?>
                                                                                <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                              <?php 
                                                                                }
                                                                              ?>
                                                                              </div>
                                                                            </div>
                                                                          <?php
                                                                                }else{
                                                                          ?>
                                                                            <div class="card" style="max-width: 120px; ">
                                                                              <img
                                                                                src="<?php echo base_url(); ?>assets/file.png"
                                                                                class="card-img-top"
                                                                                alt="" style="display: block; max-width: 100%;"
                                                                              />
                                                                              <div class="card-body text-center" style="padding: 8px;" >
                                                                               
                                                                              <?php 
                                                                                if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                              ?>
                                                                                <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                              <?php 
                                                                                }
                                                                              ?>
                                                                              </div>
                                                                            </div>
                                                                          <?php
                                                                                }
                                                                              }else{
                                                                                if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                          ?>
                                                                            <div class="card" style="max-width: 120px; ">
                                                                              <img
                                                                                src="<?php echo base_url().$cuf->path; ?>"
                                                                                class="card-img-top show-img"
                                                                                alt="" style="display: block; max-width: 100%;" data-path="<?php echo base_url().$cuf->path; ?>"
                                                                              />
                                                                              <div class="card-body text-center" style="padding: 8px;" >
                                                                                <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($cuf->path);?>&file=<?php echo base64_encode($cuf->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                              </div>
                                                                            </div>
                                                                          <?php
                                                                                }else{
                                                                          ?>
                                                                            <div class="card" style="max-width: 120px; ">
                                                                              <img
                                                                                src="<?php echo base_url(); ?>assets/file.png"
                                                                                class="card-img-top"
                                                                                alt="" style="display: block; max-width: 100%;"
                                                                              />
                                                                              <div class="card-body text-center" style="padding: 8px;" >
                                                                                <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($cuf->path);?>&file=<?php echo base64_encode($cuf->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                              </div>
                                                                            </div>
                                                                          <?php
                                                                                }
                                                                              }
                                                                            }else{
                                                                              echo "NO IMAGE / No ATTACHMENT";
                                                                            }
                                                                          ?>
                                                                    </td>
                                                                    <td><?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'Not Added'); ?></td>
                                                                </tr>
                                                    <?php
                                                            }
                                                        }else{
                                                            echo "<tr class='text-center'><td colspan='2'> No Data Were Found</td></tr>";
                                                        }
                                                    ?>

                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                        if(!empty($designer_design_data)){
                                            $row_num = 0;
                                    ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="card-title fw-semibold mb-0">Mockups / Design images</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive table-card">
                                                        <table class="table table-nowrap align-middle table-borderless mb-0">
                                                            <thead class="table-light text-muted">
                                                                <tr>
                                                                    <th>Sl.No</th>
                                                                    <th>Designer Remarks</th>
                                                                    <th>Designer File</th>
                                                                    <th>Customer Comments</th>
                                                                    <th>Customer Added File</th>
                                                                    <th>Customer Approval Status</th>
                                                                    <th>Date</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php
                                                                foreach ($designer_design_data as $key => $designer_design) {
                                                                $row_num += 1;
                                                            ?>
                                                                    <tr>
                                                                        <td>#<?php echo $row_num; ?></td>
                                                                        <?php
                                                                            if(isset($designer_design->entity_type) && !empty($designer_design->entity_type) && ($designer_design->entity_type == 'order')){
                                                                        ?>
                                                                                <td><?php echo (isset($designer_design->description) && !empty($designer_design->description)) ? $designer_design->description: ((isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? $designer_design->reason : 'NO REASON'); ?></td>
                                                                        <?php
                                                                            }else{
                                                                        ?>
                                                                                <td></td>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        <td>
                                                                        <?php
                                                                            if(!empty($designer_design->path)){
                                                                                $file_name = $designer_design->path;
                                                                                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                                // echo $extension;
                                                                                $get_dropbox_data = $this->CommonModel->create_shared_link($designer_design->path);
                                                                                if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                            <img
                                                                                              src="<?php echo $get_dropbox_data['view_url']; ?>"
                                                                                              class="card-img-top show-img"
                                                                                              alt="" style="display: block; max-width: 100%;" data-path="<?php echo $get_dropbox_data['view_url']; ?>"
                                                                                            />
                                                                                            <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <?php 
                                                                                              if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                                            ?>
                                                                                              <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                            <?php 
                                                                                              }
                                                                                            ?>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                            <img
                                                                                              src="<?php echo base_url(); ?>assets/file.png"
                                                                                              class="card-img-top"
                                                                                              alt="" style="display: block; max-width: 100%;"
                                                                                            />
                                                                                            <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <?php 
                                                                                              if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                                            ?>
                                                                                              <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                            <?php 
                                                                                              }
                                                                                            ?>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }else{
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                          <img
                                                                                            src="<?php echo base_url().$designer_design->path; ?>"
                                                                                            class="card-img-top show-img"
                                                                                            alt="" style="display: block; max-width: 100%;" data-path="<?php echo base_url().$designer_design->path; ?>"
                                                                                          />
                                                                                          <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->path);?>&file=<?php echo base64_encode($designer_design->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                          </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                          <img
                                                                                            src="<?php echo base_url(); ?>assets/file.png"
                                                                                            class="card-img-top"
                                                                                            alt="" style="display: block; max-width: 100%;"
                                                                                          />
                                                                                          <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->path);?>&file=<?php echo base64_encode($designer_design->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                          </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }
                                                                            }
                                                                            // else{
                                                                            //     echo "NO IMAGE / No ATTACHMENT";
                                                                            // }

                                                                            if(isset($designer_design->attachment_link) && !empty($designer_design->attachment_link)){
                                                                               if(!empty($designer_design->path)){
                                                                                  echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                                               }

                                                                                echo '<a href="'.$this->CommonModel->fix_url($designer_design->attachment_link).'" target="_blank" style="color: #4bafe1;  background-color: rgba(75,175,225,.1);">Click here to download file</a>';
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                        <td><?php echo (isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? 'Customer Decline Reason: '.wordwrap($designer_design->reason,50,"<br>\n") : 'NO DESCRIPTION'; ?><br>
                                                                            <?php echo (isset($designer_design) && isset($designer_design->withdraw_reason) && !empty($designer_design->withdraw_reason)) ? 'Withdraw Reason: '.wordwrap($designer_design->withdraw_reason,50,"<br>\n") : ''; ?>
                                                                        </td>
                                                                        <td>
                                                                        <?php
                                                                            if(!empty($designer_design->declined_path)){
                                                                                $file_name = $designer_design->declined_path;
                                                                                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                                // echo $extension;
                                                                                $get_dropbox_data_declined = $this->CommonModel->create_shared_link($designer_design->declined_path);
                                                                                if(isset($get_dropbox_data_declined['view_url']) && !empty($get_dropbox_data_declined['view_url'])){
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                            <img
                                                                                              src="<?php echo $get_dropbox_data_declined['view_url']; ?>"
                                                                                              class="card-img-top show-img"
                                                                                              alt="" style="display: block; max-width: 100%;" data-path="<?php echo $get_dropbox_data_declined['view_url']; ?>"
                                                                                            />
                                                                                            <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <?php 
                                                                                              if(isset($get_dropbox_data_declined['download_url']) && !empty($get_dropbox_data_declined['download_url'])){
                                                                                            ?>
                                                                                              <a href="<?php echo $get_dropbox_data_declined['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                            <?php 
                                                                                              }
                                                                                            ?>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                            <img
                                                                                              src="<?php echo base_url(); ?>assets/file.png"
                                                                                              class="card-img-top"
                                                                                              alt="" style="display: block; max-width: 100%;"
                                                                                            />
                                                                                            <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <?php 
                                                                                              if(isset($get_dropbox_data_declined['download_url']) && !empty($get_dropbox_data_declined['download_url'])){
                                                                                            ?>
                                                                                              <a href="<?php echo $get_dropbox_data_declined['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                            <?php 
                                                                                              }
                                                                                            ?>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }else{
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                          <img
                                                                                            src="<?php echo base_url().$designer_design->declined_path; ?>"
                                                                                            class="card-img-top show-img"
                                                                                            alt="" style="display: block; max-width: 100%;" data-path="<?php echo base_url().$designer_design->declined_path; ?>"
                                                                                          />
                                                                                          <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->declined_path);?>&file=<?php echo base64_encode($designer_design->declined_path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                          </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="card" style="max-width: 120px; ">
                                                                                          <img
                                                                                            src="<?php echo base_url(); ?>assets/file.png"
                                                                                            class="card-img-top"
                                                                                            alt="" style="display: block; max-width: 100%;"
                                                                                          />
                                                                                          <div class="card-body text-center" style="padding: 8px;" >
                                                                                            <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->declined_path);?>&file=<?php echo base64_encode($designer_design->declined_path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                          </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }
                                                                            }else{
                                                                                echo "NO IMAGE / No ATTACHMENT";
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                        <td class="fw-medium ">
                                                                        <?php
                                                                            if(isset($designer_design) && isset($designer_design->approval_status) && !empty($designer_design->approval_status)){
                                                                                if(($designer_design->approval_status == "Approved") || ($designer_design->approval_status == "approved")){
                                                                                    echo "<span class='badge bg-success'>".ucwords($designer_design->approval_status)."</span>";
                                                                                }elseif(($designer_design->approval_status == "declined") || ($designer_design->approval_status == "Declined")){
                                                                                    echo "<span class='badge bg-danger'>".ucwords($designer_design->approval_status)."</span>";
                                                                                }elseif(($designer_design->approval_status == "Pending") || ($designer_design->approval_status == "pending")){
                                                                                    echo "<span class='badge bg-warning'>".ucwords($designer_design->approval_status)."</span>";
                                                                                }elseif(($designer_design->approval_status == "Withdraw") || ($designer_design->approval_status == "Withdraw")){
                                                                                    echo "<span class='badge bg-warning'>Withdrawn</span>";
                                                                                }
                                                                            }else{
                                                                                echo ' ';
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo (isset($designer_design) && isset($designer_design->date) && !empty($designer_design->date)) ? date("m-d-Y h:i A", strtotime($designer_design->date)) : ''; ?>
                                                                        </td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            ?>
                                                           </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>

                                    <?php
                                        if(!empty($printable_file)){
                                    ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title fw-semibold mb-0">Printable(Final) file</h6>
                                            </div>
                                            <div class="card-body">
                                            <?php
                                                foreach ($printable_file as $key => $print_file) {
                                            ?>
                                                <div class="d-flex align-items-center border border-dashed rounded">
                                                    <div class="d-flex flex-grow-1  mb-3">
                                                    <?php
                                                        // if((!empty($print_file->path)) || (isset($print_file->attachment_link) && !empty($print_file->attachment_link))){
                                                    if(!empty($print_file->path)){
                                                        $file_name = $print_file->path;
                                                        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                        // echo $extension;
                                                        $get_dropbox_data = $this->CommonModel->create_shared_link($print_file->path);
                                                        if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }else{
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo base_url().$print_file->path; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }
                                                    }
                                                        // }

                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                      if(!empty($print_file->path)){
                                                        echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                      }

                                                      echo '<a href="'.$this->CommonModel->fix_url($print_file->attachment_link).'" target="_blank" style="color: #4bafe1;  background-color: rgba(75,175,225,.1);">Click here to download file</a>';
                                                    }
                                                    ?>

                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><a href="javascript:void(0);" class="text-body"> <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?></a></h6>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><?php echo (isset($print_file->date_added) && !empty($print_file->date_added)) ? date("m-d-Y h:i A", strtotime($print_file->date_added)) : ''; ?></h6>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                    <?php
                                                    if(!empty($print_file->path)){
                                                        if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }else{
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }
                                                    }
                                                    ?>

                                                    <?php

                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                        $share_path = $this->CommonModel->fix_url($print_file->attachment_link);
                                                        if(!empty($print_file->path)){
                                                            echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                        }
                                                    ?>
                                                        <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $this->CommonModel->fix_url($print_file->attachment_link); ?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                    }
                                                    ?>



                                                    </div>
                                                </div>
                                            <?php
                                                }
                                            ?>
                                            </div>
                                        </div>
                                    <?php
                                        }
                                    ?>

                                    <?php
                                        if(!empty($additional_printable_file)){
                                    ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title fw-semibold mb-0">Additional Printable(Final) file</h6>
                                            </div>
                                            <div class="card-body">
                                            <?php
                                                foreach ($additional_printable_file as $key => $print_file) {
                                            ?>
                                                <div class="d-flex align-items-center border border-dashed rounded">
                                                    <div class="d-flex flex-grow-1  mb-3">
                                                    <?php
                                                        // if((!empty($print_file->path)) || (isset($print_file->attachment_link) && !empty($print_file->attachment_link))){
                                                    if(!empty($print_file->path)){
                                                        $file_name = $print_file->path;
                                                        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                        // echo $extension;
                                                        $get_dropbox_data = $this->CommonModel->create_shared_link($print_file->path);
                                                        if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }else{
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo base_url().$print_file->path; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }
                                                    }
                                                        // }

                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                      if(!empty($print_file->path)){
                                                        echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                      }

                                                      echo '<a href="'.$this->CommonModel->fix_url($print_file->attachment_link).'" target="_blank" style="color: #4bafe1;  background-color: rgba(75,175,225,.1);">Click here to download file</a>';
                                                    }
                                                    ?>

                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><a href="javascript:void(0);" class="text-body"> <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?></a></h6>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><?php echo (isset($print_file->date_added) && !empty($print_file->date_added)) ? date("m-d-Y h:i A", strtotime($print_file->date_added)) : ''; ?></h6>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                    <?php
                                                    if(!empty($print_file->path)){
                                                        if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }else{
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }
                                                    }
                                                    ?>

                                                    <?php
                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                    $share_path = $this->CommonModel->fix_url($print_file->attachment_link);
                                                      if(!empty($print_file->path)){
                                                        echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                      }
                                                  ?>
                                                  <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $this->CommonModel->fix_url($print_file->attachment_link); ?>"><i class="uil uil-share me-2"></i> Share</a>
                                                  <?php
                                                    }
                                                  ?>



                                                    </div>
                                                </div>
                                            <?php
                                                }
                                            ?>
                                            </div>
                                        </div>
                                    <?php
                                        }
                                    ?>

                                    <?php
                                        if(!empty($designer_work_file_data)){
                                            $row_num = 0;
                                    ?>
                                            <div class="card">
                                                <div class="card-header">
                                                    <h6 class="card-title fw-semibold mb-0">Designer Work(Raw) File</h6>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive table-card">
                                                        <table class="table table-nowrap align-middle table-borderless mb-0">
                                                            <thead class="table-light text-muted">
                                                                <tr>
                                                                    <th>Sl.No</th>
                                                                    <th>Description</th>
                                                                    <th>Designer File</th>
                                                                    <th>Date</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php
                                                                foreach ($designer_work_file_data as $key => $designer_design) {
                                                                $row_num += 1;
                                                            ?>
                                                                    <tr>
                                                                        <td>#<?php echo $row_num; ?></td>
                                                                        <td><?php echo (isset($designer_design->description) && !empty($designer_design->description)) ? $designer_design->description: ((isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? $designer_design->reason : 'NO DESCRIPTION'); ?></td>
                                                                        <td>
                                                                        <?php
                                                                            if(!empty($designer_design->path)){
                                                                                $file_name = $designer_design->path;
                                                                                $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                                // echo $extension;
                                                                                $get_dropbox_data = $this->CommonModel->create_shared_link($designer_design->path);
                                                                                if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="d-flex">
                                                                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                                                <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="img-fluid d-block show-img" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="d-flex">
                                                                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block">
                                                                                            </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }else{
                                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                        <div class="d-flex">
                                                                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                                                <img src="<?php echo base_url().$designer_design->path; ?>" alt="" class="img-fluid d-block show-img" data-path="<?php echo base_url().$designer_design->path; ?>">
                                                                                            </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }else{
                                                                        ?>
                                                                                        <div class="d-flex">
                                                                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block">
                                                                                            </div>
                                                                                        </div>
                                                                        <?php
                                                                                    }
                                                                                }

                                                                            }else{
                                                                                echo "NO IMAGE / No ATTACHMENT";
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php echo (isset($designer_design) && isset($designer_design->date_added) && !empty($designer_design->date_added)) ? date("m-d-Y", strtotime($designer_design->date_added)) : ''; ?>
                                                                        </td>
                                                                        <td>
                                                                        <?php
                                                                            if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                        ?>
                                                                                <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($designer_design->path);?>" href="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-file-download ms-2"></i>   Download </a>
                                                                        <?php
                                                                            }else{
                                                                        ?>
                                                                                <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($designer_design->path);?>" href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->path);?>&file=<?php echo base64_encode($designer_design->path) ;?>"><i class="uil uil-file-download ms-2"></i>   Download </a>
                                                                        <?php
                                                                            }
                                                                        ?>
                                                                        </td>
                                                                    </tr>
                                                            <?php
                                                                }
                                                            ?>
                                                           </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                    <?php
                                        }
                                    ?>

                                    <?php
                                        if(!empty($temp_printable_file)){
                                    ?>
                                        <div class="card">
                                            <div class="card-header">
                                                <h6 class="card-title fw-semibold mb-0">Temporary Printable(Final) file</h6>
                                            </div>
                                            <div class="card-body">
                                            <?php
                                                foreach ($temp_printable_file as $key => $print_file) {
                                            ?>
                                                <div class="d-flex align-items-center border border-dashed rounded">
                                                    <div class="d-flex flex-grow-1  mb-3">
                                                    <?php
                                                        // if((!empty($print_file->path)) || (isset($print_file->attachment_link) && !empty($print_file->attachment_link))){
                                                    if(!empty($print_file->path)){
                                                        $file_name = $print_file->path;
                                                        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                        // echo $extension;
                                                        $get_dropbox_data = $this->CommonModel->create_shared_link($print_file->path);
                                                        if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }else{
                                                            if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                    ?>
                                                                <img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo base_url().$print_file->path; ?>">
                                                    <?php
                                                            }else{
                                                    ?>
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%">
                                                    <?php
                                                            }
                                                        }
                                                    }
                                                        // }

                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                      if(!empty($print_file->path)){
                                                        echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                      }

                                                      echo '<a href="'.$this->CommonModel->fix_url($print_file->attachment_link).'" target="_blank" style="color: #4bafe1;  background-color: rgba(75,175,225,.1);">Click here to download file</a>';
                                                    }
                                                    ?>

                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"> <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?></h6>
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="mb-1"><?php echo (isset($print_file->date_added) && !empty($print_file->date_added)) ? date("m-d-Y h:i A", strtotime($print_file->date_added)) : ''; ?></h6>
                                                    </div>
                                                    <div class="d-flex flex-wrap gap-2">
                                                    <?php
                                                    if(!empty($print_file->path)){
                                                        if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $get_dropbox_data['download_url'];?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }else{
                                                    ?>
                                                            <a class="btn btn-secondary  waves-effect waves-light" title="<?php echo basename($print_file->path);?>" href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-file-download ms-2"></i>   Download </a>

                                                            <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($print_file->path);?>&file=<?php echo base64_encode($print_file->path) ;?>"><i class="uil uil-share me-2"></i> Share</a>
                                                    <?php
                                                        }
                                                    }

                                                    if(isset($print_file->attachment_link) && !empty($print_file->attachment_link)){
                                                    $share_path = $this->CommonModel->fix_url($print_file->attachment_link);
                                                      if(!empty($print_file->path)){
                                                        echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                      }
                                                    ?>

                                                    <a href="javascript:void(0);" class="btn btn-primary waves-effect waves-light share_link" data-path="<?php echo $this->CommonModel->fix_url($print_file->attachment_link); ?>"><i class="uil uil-share me-2"></i> Share</a>
                                                  <?php
                                                    }
                                                  ?>



                                                    </div>
                                                </div>
                                            <?php
                                                }
                                            ?>
                                            </div>
                                        </div>
                                    <?php
                                        }
                                    ?>
                                    
                                    <div class="card">
                                        <div class="card-body" >
                                            <h6 class="card-title fw-semibold mb-0">Is it ok to use AI tool? : <?php echo ((isset($order_details->ai_tool) && !empty($order_details->ai_tool) && ($order_details->ai_tool == 1)) ? 'Yes' : 'No'); ?></h6>
                                            <h6 class="card-title fw-semibold mb-0 mt-2">Do you want us to print? : <?php echo (!empty($order_details->want_print)) ? 'Yes' : 'No'; ?></h6>
                                        </div>
                                    </div>
                                    <div class="card" id="comments">
                                        <div class="card-header align-items-center d-flex">
                                            <h4 class="card-title mb-0 flex-grow-1">Notes</h4>
                                        </div>
                                        <!-- end card header -->
                                        <div class="card-body" >
                                            <div data-simplebar  class="px-3 mx-n3 mb-2">
                                            <?php
                                                $note_list = $this->CommonModel->get_notes($order_details->id,'order',$user->id);
                                                if($note_list){
                                                    foreach($note_list as $note){
                                                        $user = (isset($note->added_by) && !empty($note->added_by)) ? $this->aauth->get_user($note->added_by) : '';
                                                        $name = ((isset($user->fname) && !empty($user->fname)) ? $user->fname : '').((isset($user->lname) && !empty($user->lname)) ? ' '.$user->lname : '');
                                            ?>
                                                        <div class="d-flex mb-4">
                                                            <div class="flex-shrink-0">
                                                                <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-xs rounded-circle" />
                                                            </div>
                                                            <div class="flex-grow-1 ms-3">
                                                                <h5 class="fs-13"><?php echo $name; ?>  <?php echo (isset($note) && isset($note->added_by_entity_type) && !empty($note->added_by_entity_type) && ($note->added_by_entity_type !='designer')) ? '(' .ucwords($note->added_by_entity_type). ')' : ''; ?>  <small class="text-muted ms-2"><?php echo (isset($note) && isset($note->date_added) && !empty($note->date_added)) ? date("m-d-Y", strtotime($note->date_added)) : ''; ?></small></h5>
                                                                <p class="text-muted"><?php echo (isset($note) && isset($note->notes) && !empty($note->notes)) ? $note->notes : ''; ?></p>
                                                                <!-- images attachments -->
                                                                  <div class="container">
                                                                    <div class="row">
                                                                    <?php
                                                                      $notes_attachments = $this->CommonModel->get_attachments('notes',$note->id);
                                                                      if($notes_attachments){
                                                                        foreach($notes_attachments as $notes){
                                                                    ?>
                                                                          <div class="col-lg-2 d-flex align-items-stretch">
                                                                            <div class="card">
                                                                              <img
                                                                                src="<?php echo base_url().$notes->path; ?>"
                                                                                class="card-img-top show-img"
                                                                                alt="Waterfall" style="display: block; margin-left: auto; margin-right: auto; max-width: 100%;" data-path="<?php echo base_url().$notes->path; ?>"
                                                                              />
                                                                              <div class="card-body text-center" >
                                                                               
                                                                                <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($notes->path);?>&file=<?php echo base64_encode($notes->path) ;?>" class="btn btn-sm btn-light download_image"> <i class="fa fa-download"> </i> Download</a>
                                                                              </div>
                                                                            </div>
                                                                          </div>
                                                                      <?php
                                                                          }
                                                                        }
                                                                      ?>
                                                                    </div>
                                                                  </div>

                                                                  <!-- End image attachments -->
                                                                <?php
                                                                $added_to_user = (isset($note->assign_to) && !empty($note->assign_to)) ? $this->aauth->get_user($note->assign_to) : '';
                                                                $added_to_name = ((isset($added_to_user->fname) && !empty($added_to_user->fname)) ? $added_to_user->fname : '').((isset($added_to_user->lname) && !empty($added_to_user->lname)) ? ' '.$added_to_user->lname : '');
                                                                $group_name = ((isset($added_to_user->group_id) && !empty($added_to_user->group_id)) ? $this->aauth->get_group_name($added_to_user->group_id) : '');
                                                                ?>
                                                                <p>Added To: <?php echo $added_to_name; ?>  <?php echo ((isset($group_name) && !empty($group_name) && ($group_name != 'Designer')) ? '(' .$group_name. ')' : '') ; ?></p>

                                                            </div>
                                                        </div>
                                            <?php
                                                    }
                                                }
                                            ?>
                                            </div>
                                        <?php
                                            if($order_details->stage_status == 'completed'){
                                            }else{
                                        ?>
                                            <form class="mt-4 notes_form_validate" method="post" action="<?php echo base_url(); ?>welcome/manage_notes" enctype="multipart/form-data">
                                                <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                                                <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                                <input type="hidden" name="order_user_id" value="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>">
                                                <input type="hidden" name="added_by_type" value="designer">
                                                <input type="hidden" name="assign_person" value="<?php echo ((isset($order_details->assigned_by) && !empty($order_details->assigned_by)) ? $order_details->assigned_by : ''); ?>">
                                                <div class="row g-3">
                                                    <div class="col-12 form-group">
                                                        <label for="exampleFormControlTextarea1" class="form-label text-body">Enter Notes</label>
                                                        <textarea class="form-control bg-light border-light" name="notes" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your notes..."></textarea>
                                                    </div>
                                                    <div class="col-12">
                                                        <div class="col-12 form-group">
                                                            <label class="form-check-label" for="formCheck1">
                                                                Do you want to add attachments?
                                                                <input  type="checkbox" id="formCheck1" name="add_attchment" value="yes">
                                                            </label>
                                                        </div>
                                                    </div>
                                                    <div class="col-12 post_attachments" style="display: none">
                                                        <div class="col-12 form-group">
                                                            <div data-repeater-list="outer-group" class="outer">
                                                                <h5 class="font-size-14 mb-4"><i class="fa fa-arrow-right text-primary me-1"></i> Upload Files </h5>
                                                                <div class="outer">
                                                                    <div class="line_item_attachment mb-4">
                                                                        <div class="inner form-group line_item_attachment_details">
                                                                            <div data-repeater-item class="inner mb-3 row">
                                                                                <div class="col-5 col-md-5">
                                                                                    <div class="form-group">
                                                                                        <div class="input-group">
                                                                                            <input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file[]">
                                                                                            <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="col-md-2 col-2">
                                                                                    <div class="d-grid">
                                                                                        <a href="javascript:void(0);" class="btn btn-warning delete_comments_file">Delete</a>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <a href="javascript:void(0);" class="btn btn-primary add_more_comments_file">Add More file</a>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="col-6">
                                                        <div class="col-6 form-group">
                                                            <label for="choices-lead-input" class="form-label">Send To</label>
                                                            <select class="form-select form-control" name="assign_person">
                                                                <option value=""> Select Customer / Designer</option>
                                                                <option value="<?php //echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"><?php //echo ((isset($order_details->first_name) && !empty($order_details->first_name)) ? $order_details->first_name : ''); ?> <?php //echo ((isset($order_details->last_name) && !empty($order_details->last_name)) ? $order_details->last_name : ''); ?> ( Customer )</option>
                                                                <option value="<?php //echo ((isset($order_details->designer_user_id) && !empty($order_details->designer_user_id)) ? $order_details->designer_user_id : ''); ?>"><?php //echo ((isset($order_details->designer_name) && !empty($order_details->designer_name)) ? $order_details->designer_name : ''); ?> ( Designer ) </option>
                                                            </select>
                                                        </div>
                                                    </div> -->
                                                    <div class="col-12 text-end">
                                                        <button type="submit" class="btn btn-success" id="send_comments">Save Notes</button>
                                                    </div>
                                                </div>
                                            </form>
                                        <?php 
                                            }
                                        ?>
                                        </div>
                                        <!-- end card body -->
                                    </div>
                                </div>
                                <!--end card-->
                             </div>
                            <div class="col-xl-3">
                                <!--end card-->
                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex">
                                            <h5 class="card-title flex-grow-1 mb-0">Customer Details</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0 vstack gap-3">
                                            <li>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-sm rounded">
                                                    </div>
                                                    <div class="flex-grow-1 ms-3">
                                                        <h6 class="fs-14 mb-1"><?php echo ((isset($order_details->first_name) && !empty($order_details->first_name)) ? $order_details->first_name : ''); ?> <?php echo ((isset($order_details->last_name) && !empty($order_details->last_name)) ? $order_details->last_name : ''); ?></h6>
                                                        <p class="text-muted mb-0">Customer</p>
                                                    </div>
                                                </div>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-flex">
                                            <h5 class="card-title flex-grow-1 mb-0">Order Status</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0 vstack gap-3">
                                            <li>

                                                <?php
                                                    if($order_details->stage_status == 'pending_for_assign'){
                                                        echo '<div class="btn btn-danger">Pending (To Be Assigned)</div>';
                                                    }elseif($order_details->stage_status == 'pending_for_design'){
                                                        echo '<div class="btn btn-danger">Pending for Design</div>';
                                                    }elseif($order_details->stage_status == 'work_in_progress'){
                                                        echo '<div class="btn btn-danger">Work in Progress</div>';
                                                    }elseif($order_details->stage_status == 'pending_for_approval'){
                                                        echo '<div class="btn btn-warning">Pending for Approval</div>';
                                                    }elseif($order_details->stage_status == 'pending_for_printable_file'){
                                                        echo '<div class="btn btn-warning">Pending for Final File</div>';
                                                    }elseif($order_details->stage_status == 'completed'){
                                                        echo '<div class="btn btn-success">Completed</div>';
                                                    }
                                                ?>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <div class="card">
                                    <div class="card-header">
                                        <div class="d-sm-flex align-items-center">
                                            <h5 class="card-title flex-grow-1 mb-0">Order History</h5>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <div class="">
                                            <ul class="verti-timeline list-unstyled">
                                            <?php
                                                $order_history = $this->CommonModel->order_history($order_details->id);
                                                if($order_history){
                                                    foreach($order_history as $ord_his){
                                                        $status = '';
                                                        if($ord_his->order_status == "pending_for_design"){
                                                            $status = 'Pending for Design';
                                                        }elseif($ord_his->order_status == "pending_for_assign"){
                                                            $status = 'Pending (To be Assigned)';
                                                        }elseif($ord_his->order_status == "work_in_progress"){
                                                            $status = 'Work in Progress';
                                                        }elseif($ord_his->order_status == "pending_for_approval"){
                                                            $status = 'Pending for Approval';
                                                        }elseif($ord_his->order_status == "pending_for_printable_file"){
                                                            $status = 'Pending for Final File';
                                                        }elseif($ord_his->order_status == "completed"){
                                                            $status = 'Completed';
                                                        }elseif($ord_his->order_status == "pending_for_upload_additional_file"){
                                                            $status = 'Requested for Additonal Final File';
                                                        }
                                            ?>
                                                        <li class="event-list">
                                                            <div class="event-date text-primar"><?php echo (isset($ord_his->date_added) && !empty($ord_his->date_added)) ? date("m-d-Y", strtotime($ord_his->date_added)) : ''; ?></div>
                                                            <h5><?php echo $status; ?></h5>
                                                            <p class="text-muted"><?php echo (isset($ord_his->description) && !empty($ord_his->description)) ? $ord_his->description : ''; ?></p>
                                                        </li>
                                            <?php
                                                    }
                                                }
                                            ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                                <!--end card-->
                                <!--end card-->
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

        <div id="withdraw_design_modal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form class="withdraw_validate_fields" method="post" action="<?php echo base_url(); ?>designer/withdraw_approval_designs" enctype="multipart/form-data">

                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="approval_design_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Withdraw of Approval Designs</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="inner mb-3 row">
                                <div class="col-md-12 col-12">
                                    <label class="form-label">Enter Reasons Withdrawing :</label>
                                    <textarea class=" form-control " placeholder="Enter Work Comments " name="withdraw_reason"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="withdraw_design">Update</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="request_for_cancel" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form class="request_validate_fields" method="post" action="<?php echo base_url(); ?>designer/manage_request_for_cancel" enctype="multipart/form-data">

                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">

                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="data_to_designer_id" value="">

                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Request for Cancel</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="inner mb-3 row">
                                <div class="col-md-12 col-12">
                                    <label class="form-label">Enter Reason :</label>
                                    <textarea class=" form-control " placeholder="Enter Reason " name="reason"></textarea>
                                </div>
                            </div>


                            <h5 class="modal-title mt-4 mb-4" id="addAddressModalLabel">Upload Working File</h5>

                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-5 col-5 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-3 col-md-5">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning request_for_cancel_delete_work_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary request_for_cancel_add_more_work_file">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="send_cancel_request">Request</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="update_work_status" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form class="validate_fields" method="post" action="<?php echo base_url(); ?>designer/update_work_status" enctype="multipart/form-data">

                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Update Work Status</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="inner mb-3 row">
                                <div class="col-md-12 col-12 mb-3">
                                    <label class="form-label d-block mb-3">Work Status :</label>
                                    <div class="custom-radio form-check form-check-inline">
                                        <label class="form-check-label" for="formRadios1">
                                            <input class="form-check-input" type="radio" name="stage_status" id="formRadios1" value="work_in_progress" checked>
                                            Work in Progress
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-12 col-12">
                                    <label class="form-label">Enter Comments :</label>
                                    <textarea class=" form-control " placeholder="Enter Work Comments " name="work_comment"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="send_work_status">Update</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="upload_design" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form class="form-validate" id="upload_design_form" method="post" action="<?php echo base_url(); ?>designer/upload_and_send_for_approval" enctype="multipart/form-data">

                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="data_to_designer_id" value="">
                        <input type="hidden" name="approval_design_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Upload Design</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-4 col-12 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control imageUploadnew" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-12 col-md-3">
                                           <div class="form-group">
                                              <label>or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>
                                              <textarea rows="1" cols="5" name="design_attachment_link[]" class="form-control design_attachment_link" placeholder="Enter Link"></textarea>
                                           </div>
                                        </div>
                                        <div class="col-md-1 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More file</a>

                            <hr style="color: #7b8190;">

                            <div class="modal-header">
                                <h5 class="modal-title" id="addAddressModalLabel">Upload Temporary Printable(Final) File</h5>
                                <!-- <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button> -->
                            </div>

                            <div class="print_file_line_item_attachment mb-4" style="">
                                <!--<div class="inner print_file_line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-5 col-5 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="print_file_design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-3 col-md-5">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="print_file_design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_temp_print_file_including_design" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div> -->
                            </div>
                            <p class="text_to_temp_file"> Do you want to add Temporary Printable (Final) File? Click on below Add Final File Button.</p>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_temp_print_file_including_design">Add Final File</a>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_temp_print_file_including_design" style="display: none;">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <!-- <button type="submit" class="btn btn-success" id="upload_design_submit">Upload</button> -->
                            <button type="button" class="btn btn-success" id="upload_design_submit">Upload</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="upload_printable_file" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form class="print-form-validate" id="upload_print_file_form" method="post" action="<?php echo base_url(); ?>designer/upload_print_file" enctype="multipart/form-data">
                        <?php
                            $redirect_url = base_url(uri_string());
                            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
                        ?>
                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="data_to_design_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Upload Printable(Final) File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-4 col-12 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control imageUploadnew" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 form-group">
                                            <label class="form-label">or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>
                                            <textarea class=" form-control print_attachment_link" placeholder="Enter Link" name="design_attachment_link[]"></textarea>
                                        </div>
                                        <div class="col-md-1 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_print_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_print_file">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <!-- <button type="submit" class="btn btn-success" id="upload_printfile_submit">Submit</button> -->
                            <button type="button" class="btn btn-success" id="upload_printfile_submit">Save</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div class="modal fade" id="share_download_link" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form class="validate_share_link_fields" method="post" id="brand_validate" action="<?php echo base_url(); ?>welcome/share_printable_file" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Share Printable file</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" class="form-control">
                            <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>" class="form-control">
                            <input type="hidden" name="download_path" placeholder="User Id"  class="form-control" value="">
                            <div class="mb-3 form-group">
                                <label for="recipient-name" class="col-form-label">Email:</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                            <div class="mb-3 form-group">
                                <label for="message-text" class="col-form-label">Message:</label>
                                <textarea class="form-control" id="message-text" name="message"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="send_printablefile">Share File</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div id="upload_working_file" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form class="form-validate-work-file" method="post" action="<?php echo base_url(); ?>designer/upload_working_file" enctype="multipart/form-data">

                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="data_to_designer_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Upload Working File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-5 col-5 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-3 col-md-5">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_work_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_work_file">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-success" id="upload_workfile_submit">Upload</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="upload_additional_final_file" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form class="additional-print-form-validate" id="upload_additional_print_file_form" method="post" action="<?php echo base_url(); ?>designer/upload_additional_print_file" enctype="multipart/form-data">
                        <?php
                            $redirect_url = base_url(uri_string());
                            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
                        ?>
                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="data_to_design_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Upload Additional Printable(Final) File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-4 col-12 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control imageUploadnew" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 form-group">
                                            <label class="form-label">or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>
                                            <textarea class=" form-control additional_print_attachment_link" placeholder="Enter Link" name="design_attachment_link[]"></textarea>
                                        </div>
                                        <div class="col-md-1 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_additional_print_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_additional_print_file">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <!-- <button type="submit" class="btn btn-success" id="upload_additional_printfile_submit">Save</button> -->
                            <button type="button" class="btn btn-success" id="upload_additional_printfile_submit">Save</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div id="upload_temporary_printable_file" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <form class="temp-print-form-validate" id="upload_temp_print_file_form" method="post" action="<?php echo base_url(); ?>designer/upload_temporary_print_file" enctype="multipart/form-data">
                        <?php
                            $redirect_url = base_url(uri_string());
                            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
                        ?>
                        <input type="hidden" name="order_id" value="">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                        <input type="hidden" name="user_id" value="">
                        <input type="hidden" name="approval_design_id" value="">
                        <div class="modal-header">
                            <h5 class="modal-title" id="addAddressModalLabel">Upload Temporary Printable(Final) File</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="line_item_attachment mb-4">
                                <div class="inner line_item_attachment_details">
                                    <div class="inner mb-3 row">
                                        <div class="col-md-4 col-12 form-group">
                                            <label class="form-label">Enter Description :</label>
                                            <textarea class=" form-control " placeholder="Enter Description " name="design_attachment_description[]"></textarea>
                                        </div>
                                        <div class="col-12 col-md-4">
                                            <div class="form-group">
                                                <label class="form-label">Attachment :</label>
                                                <div class="input-group">
                                                    <input type="file" class="form-control imageUploadnew" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">
                                                    <small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 col-12 form-group">
                                            <label class="form-label">or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>
                                            <textarea class=" form-control temp_print_attachment_link" placeholder="Enter Link" name="design_attachment_link[]"></textarea>
                                        </div>
                                        <div class="col-md-1 col-2">
                                            <div class="d-grid">
                                                <a href="javascript:void(0);" class="btn btn-warning delete_temp_print_file" style="margin-top: 30px;">Delete</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <a href="javascript:void(0);" class="btn btn-primary add_more_temp_print_file">Add More file</a>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                            <!-- <button type="submit" class="btn btn-success" id="upload_temp_printfile_submit">Save</button> -->
                            <button type="button" class="btn btn-success" id="upload_temp_printfile_submit">Save</button>
                        </div>
                    </form>
                </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
        </div>

        <div  id="my-modal" class=" modal fade" aria-labelledby="my-modalLabel" aria-hidden="true" tabindex="-1" role="dialog">
            <div class="modal-dialog" data-dismiss="modal">
                <div class="modal-content"  >              
                    <div class="modal-body" id="aapendimg">
                      
                      
                    </div> 
                </div>
            </div>
        </div>

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('designer/includes/foot');
        ?>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

        <script type="text/javascript">
            $(".show-img").click(function() {
                var path = $(this).data('path');
                // alert(path.....     
                var image_model = '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button><img src="'+path+'" class="img-responsive" style="width: 100%;">';
                // alert(image_model);
                $("#aapendimg").html(image_model);
                $('#my-modal').modal('show');
            });
        </script>
        
        <script type="text/javascript">

            function getAllIndexes(arr, val) {
                var indexes = [], i = -1;
                while ((i = arr.indexOf(val, i+1)) != -1){
                    // indexes.push(i);
                    indexes.push(i+1);
                }
                return indexes;
              }

              $(document).on('click','#upload_printfile_submit',function(){
              var no_select_medium_Array = new Array();
              $(".print_attachment_link").each(function() {
                   // alert($(this).val());
                   var arrval = $(this).val();
                   // var vidFileLength = $("#videoUploadFile")[0].files.length;
                   var attachmentval = $(this).parent().parent().parent().find(".imageUploadnew");
                   var attachmentval_len = attachmentval[0].files.length;
                   // alert(attachmentval_len);
                   var finalvalue = 'nope';
                   if((arrval != '' && arrval != null) || (attachmentval_len != '0')){
                     finalvalue = arrval;
                   }
                   no_select_medium_Array.push(finalvalue);
              });

              var bootstrapValidator = $('.print-form-validate').data('bootstrapValidator');
              // console.log(no_select_medium_Array);
              // debugger;
              if(bootstrapValidator.isValid()){
                // alert('hi21');
                 if(jQuery.inArray("nope", no_select_medium_Array) != -1) {
                   var indexes = getAllIndexes(no_select_medium_Array, "nope");
                     swal({
                            title: "Warning!",
                            text: "You missed to upload attachment or enter link in Line item "+indexes+". Please Upload or enter link and try again",
                            icon: "warning",
                            button: "Ok!",
                         });
                     $('#upload_printable_file').modal();
                 } else {
                     $('#upload_print_file_form')[0].submit();
                     $('#cover-spin').css("display", "block");
                 }
              }else{
                // swal({
                //    title: "Warning!",
                //    text: "Please fill all required fields and try again",
                //    icon: "warning",
                //    button: "Ok!",
                // });
                 $(".print-form-vlidate").submit();
              }

              if (!localStorage.getItem("reclick")) {
              /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
                  localStorage.setItem("reclick", "true");
                  $("#upload_printfile_submit").trigger("click");
              }
              /* after reclick remove "reclick" from localStorage */
              else {
                  localStorage.removeItem("reclick");
                  // localStorage.clear(); // or clear it, instead
              }
           });

           $(document).on('click','#upload_additional_printfile_submit',function(){

              var no_select_medium_Array = new Array();
              $(".additional_print_attachment_link").each(function() {
                   // alert($(this).val());
                   var arrval = $(this).val();
                   // var vidFileLength = $("#videoUploadFile")[0].files.length;
                   var attachmentval = $(this).parent().parent().parent().find(".imageUploadnew");
                   var attachmentval_len = attachmentval[0].files.length;
                   // alert(attachmentval_len);
                   var finalvalue = 'nope';
                   if((arrval != '' && arrval != null) || (attachmentval_len != '0')){
                     finalvalue = arrval;
                   }
                   no_select_medium_Array.push(finalvalue);
              });

              var bootstrapValidator = $('.additional-print-form-validate').data('bootstrapValidator');
              // console.log(no_select_medium_Array);
              // debugger;
              if(bootstrapValidator.isValid()){
                 if(jQuery.inArray("nope", no_select_medium_Array) != -1) {
                   var indexes = getAllIndexes(no_select_medium_Array, "nope");
                     swal({
                            title: "Warning!",
                            text: "You missed to upload attachment or enter link in Line item "+indexes+". Please Upload or enter link and try again",
                            icon: "warning",
                            button: "Ok!",
                         });
                     $('#upload_additional_printable_file').modal();
                 } else {
                     $('#upload_additional_print_file_form')[0].submit();
                     $('#cover-spin').css("display", "block");
                 }
              }else{
                // swal({
                //    title: "Warning!",
                //    text: "Please fill all required fields and try again",
                //    icon: "warning",
                //    button: "Ok!",
                // });
                 $(".additional-print-form-validate").submit();
              }

              if (!localStorage.getItem("reclick")) {
              /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
                  localStorage.setItem("reclick", "true");
                  $("#upload_additional_printfile_submit").trigger("click");
              }
              /* after reclick remove "reclick" from localStorage */
              else {
                  localStorage.removeItem("reclick");
                  // localStorage.clear(); // or clear it, instead
              }
           });

           $(document).on('click','#upload_temp_printfile_submit',function(){

              var no_select_medium_Array = new Array();
              $(".temp_print_attachment_link").each(function() {
                   // alert($(this).val());
                   var arrval = $(this).val();
                   // var vidFileLength = $("#videoUploadFile")[0].files.length;
                   var attachmentval = $(this).parent().parent().parent().find(".imageUploadnew");
                   var attachmentval_len = attachmentval[0].files.length;
                   // alert(attachmentval_len);
                   var finalvalue = 'nope';
                   if((arrval != '' && arrval != null) || (attachmentval_len != '0')){
                     finalvalue = arrval;
                   }
                   no_select_medium_Array.push(finalvalue);
              });

              var bootstrapValidator = $('.temp-print-form-validate').data('bootstrapValidator');
              // console.log(no_select_medium_Array);
              // debugger;
              if(bootstrapValidator.isValid()){
                 if(jQuery.inArray("nope", no_select_medium_Array) != -1) {
                   var indexes = getAllIndexes(no_select_medium_Array, "nope");
                     swal({
                            title: "Warning!",
                            text: "You missed to upload attachment or enter link in Line item "+indexes+". Please Upload or enter link and try again",
                            icon: "warning",
                            button: "Ok!",
                         });
                     $('#upload_temporary_printable_file').modal();
                 } else {
                     $('#upload_temp_print_file_form')[0].submit();
                     $('#cover-spin').css("display", "block");
                 }
              }else{
                // swal({
                //    title: "Warning!",
                //    text: "Please fill all required fields and try again",
                //    icon: "warning",
                //    button: "Ok!",
                // });
                 $(".temp-print-form-validate").submit();
              }

              if (!localStorage.getItem("reclick")) {
              /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
                  localStorage.setItem("reclick", "true");
                  $("#upload_temp_printfile_submit").trigger("click");
              }
              /* after reclick remove "reclick" from localStorage */
              else {
                  localStorage.removeItem("reclick");
                  // localStorage.clear(); // or clear it, instead
              }
           });

            $(document).on('click',".add_temp_print_file_button", function () {
                $(this).css('display','none');
                $('.text_to_temp_file').css('display','none');
                $('.print_file_line_item_attachment').css("display", "block");
                $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment_description[]');
                $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment[]');
                $('.add_more_temp_print_file_including_design').css("display", "initial");
            });
            // start of uploading temporary printable file data


            $(document).on('click',".upload_temp_printable_file", function () {
                // alert(1);
                var data_id = $(this).attr("data-id");
                var data_user = $(this).attr("data-user");
                var data_email = $(this).attr("data-email");
                var data_phone = $(this).attr("data-phone");
                var data_approval_design_id = $(this).attr("data-approvaldesid");
                $('input[name="order_id"]').val(data_id);
                $('input[name="user_id"]').val(data_user);
                $('input[name="approval_design_id"]').val(data_approval_design_id);
                $("#upload_temporary_printable_file").modal('show');
            });

            // $(document).on('click','#upload_temp_printfile_submit',function(){
            //     var bootstrapValidator = $('.temp-print-form-validate').data('bootstrapValidator');
            //     if(bootstrapValidator.isValid()){
            //         $('#cover-spin').css("display", "block");
            //     }
            // });

            $(document).on('click','.add_more_temp_print_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-4 col-12 form-group">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-4 form-group">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control imageUploadnew" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-md-3 col-12 form-group">'+
                                                    '<label class="form-label">or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>'+
                                                    '<textarea class=" form-control temp_print_attachment_link" placeholder="Enter Link" name="design_attachment_link[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-md-1 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_print_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.temp-print-form-validate').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');
                    validator.addField('design_attachment_link[]');

                    $('.temp-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.temp-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                    $('.temp-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_link[]');
                }else{
                    swal({
                       title: 'Warning!',
                       timer: 5000,
                       html: true,
                       text: 'You cannot add more than 5 attachments.',
                       type: 'warning'
                    });
                }
            });

            $(document).on('click','.delete_temp_print_file',function(){
                // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
                var row_value = $('.temp-print-form-validate').find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value <= 1){
                    swal({
                        title: 'Warning!',
                        // timer: 1000,
                        html: true,
                        text: 'You cannot delete all the line items, Atleast one line item should be available.',
                        type: 'warning'
                    });
                }else{
                    $(this).parent().parent().parent().remove();
                    $('.temp-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.temp-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
            });

            $('.temp-print-form-validate').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },

                    'design_attachment_link[]': {
                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });

            // end of uploading temporary printable file data

             $(document).on('click','.add_more_temp_print_file_including_design',function(){
                $('.text_to_temp_file').css('display','none');
                $(this).html('Add More Final File');
                var row_value = $(this).parent().find('[name="print_file_design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                    var file_content = '<div class="inner print_file_line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-4 col-12 form-group">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="print_file_design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-4 form-group">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control imageUploadnew" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="print_file_design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-3">'+
                                                   '<div class="form-group">'+
                                                      '<label>or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>'+
                                                      '<textarea name="print_file_design_attachment_link[]" class="form-control print_file_attachment_link" placeholder="Enter Link"></textarea>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-md-1 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_temp_print_file_including_design" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".print_file_line_item_attachment").append(file_content);
                    var validator = $('.form-validate').data('bootstrapValidator');
                    validator.addField('print_file_design_attachment_description[]');
                    validator.addField('print_file_design_attachment[]');
                    validator.addField('print_file_design_attachment_link[]');

                    $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment_description[]');
                    $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment[]');
                    $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment_link[]');
                }else{
                    swal({
                       title: 'Warning!',
                       timer: 5000,
                       html: true,
                       text: 'You cannot add more than 5 attachments.',
                       type: 'warning'
                    });
                }
            });

            $(document).on('click','.delete_temp_print_file_including_design',function(){
                // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
                var row_value = $('.form-validate').find('[name="print_file_design_attachment_description[]"]').length;
                // alert(row_value);
                // if(row_value <= 1){
                //     swal({
                //         title: 'Warning!',
                //         // timer: 1000,
                //         html: true,
                //         text: 'You cannot delete all the line items, Atleast one line item should be available.',
                //         type: 'warning'
                //     });
                // }else{
                //     $(this).parent().parent().parent().remove();
                //     $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment_description[]');
                //     $('.validate').bootstrapValidator('revalidateField', 'print_file_design_attachment[]');
                // }


                if(row_value < 2){
                    $('.text_to_temp_file').css('display','inherit');
                    $('.add_more_temp_print_file_including_design').html('Add Final File');
                    $('.add_temp_print_file_button').css('display','initial');
                }
                // $('.add_more_temp_print_file_including_design').css('display','none');
                $(this).parent().parent().parent().remove();
                $('.form-validate').bootstrapValidator('revalidateField', 'print_file_design_attachment_description[]');
                $('.validate').bootstrapValidator('revalidateField', 'print_file_design_attachment[]');
                
                
                
            });

            $(document).on('click',".upload_additional_final_file", function () {
                // alert(1);
                var data_id = $(this).attr("data-id");
                var data_user = $(this).attr("data-user");
                var data_email = $(this).attr("data-email");
                var data_phone = $(this).attr("data-phone");
                var data_designid = $(this).attr("data-designid");
                $('input[name="order_id"]').val(data_id);
                $('input[name="user_id"]').val(data_user);
                $('input[name="data_to_design_id"]').val(data_designid);
                $("#upload_additional_final_file").modal('show');
            });

            // $(document).on('click','#upload_additional_printfile_submit',function(){
            //     var bootstrapValidator = $('.additional-print-form-validate').data('bootstrapValidator');
            //     if(bootstrapValidator.isValid()){
            //         $('#cover-spin').css("display", "block");
            //     }
            // });

            $(document).on('click','.add_more_additional_print_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-4 col-12 form-group">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-4 form-group">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control imageUploadnew" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-3">'+
                                                   '<div class="form-group">'+
                                                      '<label>or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>'+
                                                      '<textarea name="design_attachment_link[]" class="form-control additional_print_attachment_link" placeholder="Enter Link"></textarea>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-md-1 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_print_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.additional-print-form-validate').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');
                    validator.addField('design_attachment_link[]');

                    $('.additional-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.additional-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                    $('.additional-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_link[]');
                }else{
                    swal({
                       title: 'Warning!',
                       timer: 5000,
                       html: true,
                       text: 'You cannot add more than 5 attachments.',
                       type: 'warning'
                    });
                }
            });

            $(document).on('click','.delete_additional_print_file',function(){
                // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
                var row_value = $('.additional-print-form-validate').find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value <= 1){
                    swal({
                        title: 'Warning!',
                        // timer: 1000,
                        html: true,
                        text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                        type: 'warning'
                    });
                }else{
                    $(this).parent().parent().parent().remove();
                    $('.additional-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.additional-print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
            });

            $('.additional-print-form-validate').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                    'design_attachment_link[]': {
                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });
            
            $(document).on('click','#withdraw_design',function(){
                var bootstrapValidator = $('.withdraw_validate_fields').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $('.withdraw_validate_fields').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    withdraw_reason: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            }
                        }
                    },
                }
            });

            $(document).on('click',".withdraw_designs", function () {
                // alert(1);
                var order_id = $(this).attr("data-id");
                var design_user = $(this).attr("data-user");
                var designerid = $(this).attr("data-designerid");
                var approval_design_id = $(this).attr("data-approvaldesid");
                var url="<?php echo base_url(); ?>welcome/check_current_password";
                var curl="<?php echo base_url(); ?>designer/withdraw_approval_designs?order_id="+order_id+"&approval_design_id="+approval_design_id;
                swal({
                    title: "Are you sure?",
                    text: "You want to withdraw the order designs!",
                    type: "warning",
                    showCancelButton: true,
                    // confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    confirmButtonClass: 'btn btn-success',
                    cancelButtonClass: 'btn btn-danger',
                    // closeOnConfirm: false,
                    // closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {

                        $('input[name="order_id"]').val(order_id);
                        $('input[name="approval_design_id"]').val(approval_design_id);
                        $("#withdraw_design_modal").modal('show');

                    } else {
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
                // $("#upload_design").modal('show');
            });

            $('input[name="add_attchment"]').click(function(){

                if($(this).prop("checked") == true){
                    $('.post_attachments').css('display','block');
                }else{
                    $('.post_attachments').css('display','none');
                }
            });
            $(document).on('click','.add_more_comments_file',function(){
                var row_value = $(this).parent().find('[name="attach_file[]"]').length;
                if(row_value < 5){
                    var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                        '<div data-repeater-item class="inner mb-3 row">'+
                                           '<div class="col-5 col-md-5">'+
                                              '<div class="form-group">'+
                                                 '<div class="input-group">'+
                                                    '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file[]">'+
                                                    '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                 '</div>'+
                                              '</div>'+
                                           '</div>'+
                                           '<div class="col-md-2 col-2">'+
                                              '<div class="d-grid">'+
                                                 '<a href="javascript:void(0);" class="btn btn-warning delete_comments_file">Delete</a>'+
                                              '</div>'+
                                           '</div>'+
                                        '</div>'+
                                     '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                }else{
                    swal({
                       title: 'Warning!',
                       timer: 5000,
                       html: true,
                       text: 'You cannot add more than 5 attachments.',
                       type: 'warning'
                    });
                }
            });

            $(document).on('click','.delete_comments_file',function(){
                $(this).parent().parent().parent().parent().remove();
            });

            // $(document).on('click','#upload_design_submit',function(){
            //     var bootstrapValidator = $('.form-validate').data('bootstrapValidator');
            //     if(bootstrapValidator.isValid()){
            //         $('#cover-spin').css("display", "block");
            //     }
            // });

            $(document).on('click','#upload_workfile_submit',function(){
                var bootstrapValidator = $('.form-validate-work-file').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            // $(document).on('click','#upload_printfile_submit',function(){
            //     var bootstrapValidator = $('.print-form-validate').data('bootstrapValidator');
            //     if(bootstrapValidator.isValid()){
            //         $('#cover-spin').css("display", "block");
            //     }
            // });

            $(document).on('click','#send_comments',function(){
                var bootstrapValidator = $('.notes_form_validate').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $(document).on('click','#send_printablefile',function(){
                var bootstrapValidator = $('.validate_share_link_fields').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $(document).on('click','#send_work_status',function(){
                var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $(document).on('click','#send_cancel_request',function(){
                var bootstrapValidator = $('.request_validate_fields').data('bootstrapValidator');
                if(bootstrapValidator.isValid()){
                    $('#cover-spin').css("display", "block");
                }
            });

            $('.validate_fields').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    work_comment: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            }
                        }
                    },
                }
            });

            $('.notes_form_validate').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    notes: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            }
                        }
                    },
                    // assign_person: {
                    //     validators: {
                    //         notEmpty: {
                    //             message: 'This field is required'
                    //         }
                    //     }
                    // }
                }
            });
            $(document).on('click',".upload_design", function () {
                // alert(1);
                var data_id = $(this).attr("data-id");
                var data_user = $(this).attr("data-user");
                var data_designerid = $(this).attr("data-designerid");
                $('input[name="order_id"]').val(data_id);
                $('input[name="user_id"]').val(data_user);
                $('input[name="data_to_designer_id"]').val(data_designerid);
                $("#upload_design").modal('show');
            });

            $(document).on('click',".upload_working_file", function () {
                // alert(1);
                var data_id = $(this).attr("data-id");
                var data_user = $(this).attr("data-user");
                var data_designerid = $(this).attr("data-designerid");
                $('input[name="order_id"]').val(data_id);
                $('input[name="user_id"]').val(data_user);
                $('input[name="data_to_designer_id"]').val(data_designerid);
                $("#upload_working_file").modal('show');
            });

            $(document).on('click',".update_work_status", function () {
                var data_id = $(this).attr("data-id");
                $('input[name="order_id"]').val(data_id);
                $("#update_work_status").modal('show');
            });

            $(document).on('click',".request_for_cancel", function () {
                var data_id = $(this).attr("data-id");
                $('input[name="order_id"]').val(data_id);
                $("#request_for_cancel").modal('show');
            });

            $(document).on('click',".upload_printable_file", function () {
                // alert(1);
                var data_id = $(this).attr("data-id");
                var data_user = $(this).attr("data-user");
                var data_email = $(this).attr("data-email");
                var data_phone = $(this).attr("data-phone");
                var data_designid = $(this).attr("data-designid");
                $('input[name="order_id"]').val(data_id);
                $('input[name="user_id"]').val(data_user);
                $('input[name="data_to_design_id"]').val(data_designid);
                $("#upload_printable_file").modal('show');
            });

            $(document).on('click',".share_link", function () {
                var path = $(this).attr("data-path");
                swal({
                    title: "Are you sure?",
                    text: "You want to share this printable file!",
                    type: "warning",
                    showCancelButton: true,
                    // confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    confirmButtonClass: 'btn btn-success',
                    cancelButtonClass: 'btn btn-danger',
                    closeOnConfirm: true,
                    closeOnCancel: false
                },
                function(isConfirm) {
                    if (isConfirm) {
                        $('input[name="download_path"]').val(path);
                        $("#share_download_link").modal('show');
                        // window.location.href = url;
                        // location.reload();
                    } else {
                        // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                        swal({
                            title: 'Cancelled!',
                            timer: 1000,
                            // text: 'This User has got ' + new_status + ' !',
                            text:"Cancelled",
                            type: 'error'
                        });
                    }
                });
            });

            $('.validate_share_link_fields').bootstrapValidator({
                message: 'This value is not valid',

                fields: {
                    email: {
                        validators: {
                            notEmpty: {
                                message: 'This is a required field'
                            },
                            emailAddress: {
                                message: 'The input is not a valid email address'
                            }
                        }
                    },
                    message: {
                        validators: {
                            notEmpty: {
                                message: 'This is a required field'
                            },
                        }
                    },
                }
            });

            $(document).on('click','.add_more_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                // if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-4 col-12  form-group">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-4">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control imageUploadnew" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-3">'+
                                                   '<div class="form-group">'+
                                                      '<label>or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>'+
                                                      '<textarea rows="1" cols="5" name="design_attachment_link[]" class="form-control design_attachment_link" placeholder="Enter Link"></textarea>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-md-1 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.form-validate').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');
                    validator.addField('design_attachment_link[]');

                    $('.form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                    $('.form-validate').bootstrapValidator('revalidateField', 'design_attachment_link[]');
                // }else{
                //     swal({
                //        title: 'Warning!',
                //        timer: 5000,
                //        html: true,
                //        text: 'You cannot add more than 5 attachments.',
                //        type: 'warning'
                //     });
                // }
            });

            $(document).on('click','.delete_file',function(){
               // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
               var row_value = $('.form-validate').find('[name="design_attachment_description[]"]').length;
               // alert(row_value);
               if(row_value <= 1){
                  swal({
                     title: 'Warning!',
                     // timer: 1000,
                     html: true,
                     text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                     type: 'warning'
                  });
               }else{
                  $(this).parent().parent().parent().remove();
                  $('.form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                  $('.form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
               }
                
            });

            $(document).on('click','.add_more_work_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-5 col-5">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-3 col-md-5">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-md-2 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_work_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.form-validate-work-file').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');

                    $('.form-validate-work-file').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.form-validate-work-file').bootstrapValidator('revalidateField', 'design_attachment[]');
                }else{
                    swal({
                        title: 'Warning!',
                        timer: 5000,
                        html: true,
                        text: 'You cannot add more than 5 attachments.',
                        type: 'warning'
                    });
                }
            });

            $(document).on('click','.delete_work_file',function(){
                var row_value = $('.form-validate-work-file').find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value <= 1){
                    swal({
                        title: 'Warning!',
                        // timer: 1000,
                        html: true,
                        text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                        type: 'warning'
                    });
                }else{
                    $(this).parent().parent().parent().remove();
                    $('.form-validate-work-file').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.form-validate-work-file').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
            });

            $(document).on('click','.request_for_cancel_add_more_work_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-5 col-5">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-3 col-md-5">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-md-2 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning request_for_cancel_delete_work_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.request_validate_fields').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');

                    $('.request_validate_fields').bootstrapValidator('enableFieldValidators', 'design_attachment_description[]', true);
                    $('.request_validate_fields').bootstrapValidator('enableFieldValidators', 'design_attachment[]', true);

                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment[]');
                }else{
                    swal({
                        title: 'Warning!',
                        timer: 5000,
                        html: true,
                        text: 'You cannot add more than 5 attachments.',
                        type: 'warning'
                    });
                }
            });

            $(document).on('click','.request_for_cancel_delete_work_file',function(){
                var row_value = $('.request_validate_fields').find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value <= 2){
                    $('.request_validate_fields').bootstrapValidator('enableFieldValidators', 'design_attachment_description[]', false);
                    $('.request_validate_fields').bootstrapValidator('enableFieldValidators', 'design_attachment[]', false);

                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
                if(row_value <= 1){
                    swal({
                        title: 'Warning!',
                        // timer: 1000,
                        html: true,
                        text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                        type: 'warning'
                    });
                }else{
                    $(this).parent().parent().parent().remove();
                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.request_validate_fields').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
            });

            $(document).on('click','.add_more_print_file',function(){
                var row_value = $(this).parent().find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                // if(row_value < 5){
                    var file_content = '<div class="inner line_item_attachment_details">'+
                                            '<div class="inner mb-3 row">'+
                                                '<div class="col-md-4 col-12 form-group">'+
                                                    '<label class="form-label">Enter Description :</label>'+
                                                    '<textarea class=" form-control " placeholder="Enter Description" name="design_attachment_description[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-12 col-md-4 form-group">'+
                                                    '<div class="form-group">'+
                                                        '<label class="form-label">Attachment :</label>'+
                                                        '<div class="input-group">'+
                                                            '<input type="file" class="form-control imageUploadnew" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="design_attachment[]">'+
                                                            '<small>it should be (pdf, doc, docx, zip, xls, xlsx, jpg, jpeg, png) and 2048 MB at maximum</small>'+
                                                        '</div>'+
                                                    '</div>'+
                                                '</div>'+
                                                '<div class="col-md-3 col-12 form-group">'+
                                                    '<label class="form-label">or Add Link to the file (Eg: Google Drive, Drop Box, etc)</label>'+
                                                    '<textarea class=" form-control print_attachment_link" placeholder="Enter Link" name="design_attachment_link[]"></textarea>'+
                                                '</div>'+
                                                '<div class="col-md-1 col-2">'+
                                                    '<div class="d-grid">'+
                                                        '<a href="javascript:void(0);" class="btn btn-warning delete_print_file" style="margin-top: 30px;">Delete</a>'+
                                                    '</div>'+
                                                '</div>'+
                                            '</div>';
                    $(this).parent().find(".line_item_attachment").append(file_content);
                    var validator = $('.print-form-validate').data('bootstrapValidator');
                    validator.addField('design_attachment_description[]');
                    validator.addField('design_attachment[]');
                    validator.addField('design_attachment_link[]');

                    $('.print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                    $('.print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_link[]');
                // }else{
                //     swal({
                //        title: 'Warning!',
                //        timer: 5000,
                //        html: true,
                //        text: 'You cannot add more than 5 attachments.',
                //        type: 'warning'
                //     });
                // }
            });

            $(document).on('click','.delete_print_file',function(){
                // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
                var row_value = $('.print-form-validate').find('[name="design_attachment_description[]"]').length;
                // alert(row_value);
                if(row_value <= 1){
                    swal({
                        title: 'Warning!',
                        // timer: 1000,
                        html: true,
                        text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                        type: 'warning'
                    });
                }else{
                    $(this).parent().parent().parent().remove();
                    $('.print-form-validate').bootstrapValidator('revalidateField', 'design_attachment_description[]');
                    $('.print-form-validate').bootstrapValidator('revalidateField', 'design_attachment[]');
                }
            });

            function getAllIndexes(arr, val) {
                var indexes = [], i = -1;
                while ((i = arr.indexOf(val, i+1)) != -1){
                    // indexes.push(i);
                    indexes.push(i+1);
                }
                return indexes;
            }


            $(document).on('click','#upload_design_submit',function(){

              var no_select_medium_Array = new Array();
              $(".design_attachment_link").each(function() {
                   // alert($(this).val());
                   var arrval = $(this).val();
                   // var vidFileLength = $("#videoUploadFile")[0].files.length;
                   var attachmentval = $(this).parent().parent().parent().find(".imageUploadnew");
                   var attachmentval_len = attachmentval[0].files.length;
                   // alert(attachmentval_len);
                   var finalvalue = 'nope';
                   if((arrval != '' && arrval != null) || (attachmentval_len != '0')){
                     finalvalue = arrval;
                   }
                   no_select_medium_Array.push(finalvalue);
              });

              var no_select_link_Array = new Array();
              $(".print_file_attachment_link").each(function() {
                   // alert($(this).val());
                   var arrvall = $(this).val();
                   // var vidFileLength = $("#videoUploadFile")[0].files.length;
                   var attachmentvall = $(this).parent().parent().parent().find(".imageUploadnew");
                   var attachmentval_lenn = attachmentvall[0].files.length;
                   // alert(attachmentval_len);
                   var finalvaluee = 'nope';
                   if((arrvall != '' && arrvall != null) || (attachmentval_lenn != '0')){
                     finalvaluee = arrvall;
                   }
                   no_select_link_Array.push(finalvaluee);
              });

              var bootstrapValidator = $('.form-validate').data('bootstrapValidator');
              // console.log(no_select_medium_Array);
              // debugger;
              if(bootstrapValidator.isValid()){
                 if((jQuery.inArray("nope", no_select_medium_Array) != -1) || (jQuery.inArray("nope", no_select_link_Array) != -1)) {
                    var msg = '';
                    if(jQuery.inArray("nope", no_select_medium_Array) != -1){
                        var indexes = getAllIndexes(no_select_medium_Array, "nope");
                        msg += "You missed to upload attachment or enter link in Line item "+indexes+". Please Upload or enter link and try again.";
                        // swal({
                        //     title: "Warning!",
                        //     text: "You missed to upload attachment or enter link in Line item "+indexes+". Please Upload or enter link and try again",
                        //     icon: "warning",
                        //     button: "Ok!",
                        //  });
                    }

                    if(jQuery.inArray("nope", no_select_link_Array) != -1){
                        var tindexes = getAllIndexes(no_select_link_Array, "nope");
                        msg += " <br> You missed to upload attachment or enter link in Temporary Printable File Line item "+tindexes+". Please Upload or enter link and try again.";
                        // swal({
                        //     title: "Warning!",
                        //     text: "You missed to upload attachment or enter link in Temporary Printable File Line item "+tindexes+". Please Upload or enter link and try again",
                        //     icon: "warning",
                        //     button: "Ok!",
                        //  });
                    }
                    
                    swal({
                        title: "Warning!",
                        text: msg,
                        html: true,
                        icon: "warning",
                        button: "Ok!",
                    });
                    $('#myModal1').modal();

                 } else {
                     $('#upload_design_form')[0].submit();
                     $('#cover-spin').css("display", "block");
                 }
              }else{
                // swal({
                //    title: "Warning!",
                //    text: "Please fill all required fields and try again",
                //    icon: "warning",
                //    button: "Ok!",
                // });
                 $(".form-validate").submit();
              }

              if (!localStorage.getItem("reclick")) {
              /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
                  localStorage.setItem("reclick", "true");
                  $("#upload_design_submit").trigger("click");
              }
              /* after reclick remove "reclick" from localStorage */
              else {
                  localStorage.removeItem("reclick");
                  // localStorage.clear(); // or clear it, instead
              }
           });

            $('.form-validate').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                // message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },

                    'design_attachment_link[]': {
                      validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                          }
                      },

                    'print_file_design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'print_file_design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },

                    'print_file_design_attachment_link[]': {
                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });

            $('.form-validate-work-file').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                // message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });

            $('.print-form-validate').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                // enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },

                    'design_attachment_link[]': {
                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });
            $('.request_validate_fields').bootstrapValidator({
                message: 'This value is not valid',
                fields: {
                    reason: {
                        validators: {
                            notEmpty: {
                                message: 'This field is required'
                            }
                        }
                    },
                    'design_attachment[]': {

                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            },
                            file: {
                                // extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png',
                                // type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png',
                                maxSize: 2048 * 1024 * 1024, // 5 MB
                                // message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
                            }
                        }
                    },
                    'design_attachment_description[]': {
                        validators: {
                            notEmpty: {
                                enabled: false,
                                message: 'This is a required field'
                            }
                        }
                    },
                }
            });
        </script>

    </body>
</html>
