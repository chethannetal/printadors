<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Admin :: Order Details | Printadors';
            $this->load->view('admin/includes/head',$data);
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <style type="text/css">
            .download_image{
                bottom: 0; 
                position: absolute;
                transform: translate(0, 1px);
                left: 0;
                right: 0; 
                min-height: 35px;
                font-size: 12pt;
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
                $page = 'orders';
                $back_page_url = 'admin/order_list';
                if($order_details->stage_status == 'completed'){
                    $page = 'completed_orders';
                    $back_page_url = 'admin/completed_order_list';
                }elseif($order_details->stage_status == 'pending_for_assign'){
                    $page = 'pending_for_assign';
                    $back_page_url = 'admin/pending_for_assign';
                }
                $data['page'] = $page;
                $this->load->view('admin/includes/sidebar',$data);
            ?>
            <?php
                $redirect_url = base_url(uri_string());
                $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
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
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-9">
                                <div class="card">
                                    <div class="card-body p-4">
                                        <div class="row">
                                            <div class="col-md-12"> 
                                                <div class="float-end">
                                                    
                                                
                                                    <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url().$back_page_url; ?>"> <i class="fa fa-arrow-left"> </i> Back to order</a>
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <div class="card-body">
                                            <h5 class="card-title mb-0">Order Details - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>
                                            
                                            </h5>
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
                                                                                class="card-img-top"
                                                                                alt="" style="display: block; max-width: 100%;"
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
                                                            echo "<tr><td colspan='2' class='text-center'> No Data Found </td></tr>";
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
                                                                                            class="card-img-top"
                                                                                            alt="" style="display: block; max-width: 100%;"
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
                                                                            <?php echo (isset($designer_design) && isset($designer_design->withdraw_reason) && !empty($designer_design->withdraw_reason)) ? 'Withdraw Reason: '.wordwrap($designer_design->withdraw_reason,50,"<br>\n") : ''; ?></td>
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
                                                                                            class="card-img-top"
                                                                                            alt="" style="display: block; max-width: 100%;"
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
                                                                                }elseif(($designer_design->approval_status == "Withdraw") || ($designer_design->approval_status == "withdraw")){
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
                                                                        <a href="javascript:void(0);"><img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }
                                                                }else{
                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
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
                                                                        <a href="javascript:void(0);"><img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }
                                                                }else{
                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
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
                                                                        <a href="javascript:void(0);"><img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo $get_dropbox_data['view_url']; ?>"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                                            <?php
                                                                    }
                                                                }else{
                                                                    if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover show-img" width="100%" data-path="<?php echo base_url().$print_file->path; ?>"></a>
                                                            <?php
                                                                    }else{
                                                            ?>
                                                                        <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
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
                                    $note_list = $this->AdminModel->get_notes($order_details->id,'order');
                                    if($note_list){
                                     ?>

                                        <div class="card">
                                            <div class="card-header align-items-center d-flex">
                                                <h4 class="card-title mb-0 flex-grow-1">Notes</h4>
                                            </div>
                                            <!-- end card header -->
                                            <div class="card-body">
                                                <div data-simplebar  class="px-3 mx-n3 mb-2">
                                                <?php
                                                    // $note_list = $this->AdminModel->get_notes($order_details->id,'order');
                                                    if($note_list){
                                                        foreach($note_list as $note){
                                                            $user = (isset($note->added_by) && !empty($note->added_by)) ? $this->aauth->get_user($note->added_by) : '';
                                                            $name = ((isset($user->fname) && !empty($user->fname)) ? $user->fname : '').((isset($user->lname) && !empty($user->lname)) ? ' '.$user->lname : '');

                                                            $added_by_user = (isset($note->added_by) && !empty($note->added_by)) ? $this->aauth->get_user($note->added_by) : '';
                                                            $added_by_group_name = ((isset($added_by_user->group_id) && !empty($added_by_user->group_id)) ? $this->aauth->get_group_abbrevation($added_by_user->group_id) : '');
                                                ?>
                                                            <div class="d-flex mb-4">
                                                                <div class="flex-shrink-0">
                                                                    <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-xs rounded-circle" />
                                                                </div>
                                                                <div class="flex-grow-1 ms-3">
                                                                    <h5 class="fs-13"><?php echo $name; ?> ( <?php echo $added_by_group_name; ?> ) <small class="text-muted ms-2"><?php echo (isset($note) && isset($note->date_added) && !empty($note->date_added)) ? date("m-d-Y", strtotime($note->date_added)) : ''; ?></small></h5>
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
                                                                                    class="card-img-top"
                                                                                    alt="Waterfall" style="display: block; margin-left: auto; margin-right: auto; max-width: 100%;"
                                                                                  />
                                                                                  <div class="card-body text-center" >
                                                                                   
                                                                                    <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($notes->path);?>&file=<?php echo base64_encode($notes->path) ;?>" class="btn btn-sm btn-light download_image"  > <i class="fa fa-download"> </i> Download</a>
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
                                                                    $group_name = ((isset($added_to_user->group_id) && !empty($added_to_user->group_id)) ? $this->aauth->get_group_abbrevation($added_to_user->group_id) : '');
                                                                    ?>
                                                                    <p>Added To: <?php echo $added_to_name; ?> ( <?php echo $group_name; ?> )</p>

                                                                </div>
                                                            </div>
                                                <?php
                                                        }
                                                    }
                                                ?>
                                                </div>
                                                <!-- <form class="mt-4 notes_form_validate" method="post" action="<?php echo base_url(); ?>welcome/manage_notes" enctype="multipart/form-data">
                                                    <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                                                    <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                                    <input type="hidden" name="order_user_id" value="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>">
                                                    <input type="hidden" name="added_by_type" value="designer">
                                                    <input type="hidden" name="assign_person" value="29">
                                                    <div class="row g-3">
                                                        <div class="col-12 form-group">
                                                            <label for="exampleFormControlTextarea1" class="form-label text-body">Leave a Comments</label>
                                                            <textarea class="form-control bg-light border-light" name="notes" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your comment..."></textarea>
                                                        </div>
                                                        <div class="col-6">
                                                            <div class="col-6 form-group">
                                                                <label for="choices-lead-input" class="form-label">Send To</label>
                                                                <select class="form-select form-control" name="assign_person">
                                                                    <option value=""> Select Customer / Designer</option>
                                                                    <option value="<?php //echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>"><?php //echo ((isset($order_details->first_name) && !empty($order_details->first_name)) ? $order_details->first_name : ''); ?> <?php //echo ((isset($order_details->last_name) && !empty($order_details->last_name)) ? $order_details->last_name : ''); ?> ( Customer )</option>
                                                                    <option value="<?php //echo ((isset($order_details->designer_user_id) && !empty($order_details->designer_user_id)) ? $order_details->designer_user_id : ''); ?>"><?php //echo ((isset($order_details->designer_name) && !empty($order_details->designer_name)) ? $order_details->designer_name : ''); ?> ( Designer ) </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-12 text-end">
                                                            <button type="submit" class="btn btn-success">Post Comments</button>
                                                        </div>
                                                    </div>
                                                </form> -->
                                            </div>
                                            <!-- end card body -->
                                        </div>
                                    <?php
                                      }
                                   ?>

                                   <?php
                                     $get_review = $this->CommonModel->get_order_review_by_customer($order_details->customer_user_id,$order_details->id);
                                     $get_review_details = (isset($get_review->id) && !empty($get_review->id)) ? $this->CommonModel->get_order_review_details_by_id($get_review->id) : '';
                                     $get_review_questions = $this->CommonModel->get_review_questions();

                                     if($get_review && $get_review_details){
                                       // echo "<pre>";
                                       // print_r($get_review);
                                       // print_r($get_review_details);
                                       // echo "</pre>";
                                   ?>

                                   <div class="card" id="review_overview">
                                     <div class="card-header">
                                       <h6 class="card-title fw-semibold mb-0">Review Overview</h6>
                                     </div>
                                     <div class="card-body">
                                       <div class=" mb-2">
                                         <div class="d-flex mb-4">
                                           <div class="flex-shrink-0">
                                             <img src="<?php echo base_url(); ?>assets/frontend/imgs/avatar.png" alt="" class="avatar-xs rounded-circle" />
                                           </div>
                                           <div class="flex-grow-1 ms-3">
                                             <h5 class="fs-13">
                                               <?php
                                               $customer_details = (isset($get_review->customer_user_id) && !empty($get_review->customer_user_id)) ? $this->CommonModel->get_customer_details_by_user_id($get_review->customer_user_id) : '';
                                               echo (isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '' ; ?> <?php echo (isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : '' ;
                                               ?>
                                               <small class="text-muted ms-2">
                                               <?php echo (isset($get_review->date_added) && !empty($get_review->date_added)) ?  date('m-d-Y', strtotime($get_review->date_added)) : ''; ?>
                                               </small>
                                             </h5>
                                             <div>
                                               <p class="text-left" style="padding-bottom:1px;">
                                                 <span class="text-muted"><?php echo (isset($get_review->ratings) && !empty($get_review->ratings)) ? $get_review->ratings.'.0' : ''; ?></span>
                                                 <?php
                                                 if(isset($get_review->ratings) && !empty($get_review->ratings)){
                                                   for ($i=0; $i < $get_review->ratings; $i++) {
                                                 ?>
                                                     <span class="fa fa-star star-active"></span>
                                                 <?php
                                                   }
                                                 }
                                                  ?>

                                               </p>
                                               <p>
                                               <?php echo (isset($get_review->comments) && !empty($get_review->comments)) ? $get_review->comments : ''; ?>
                                             </p>
                                             </div>
                                             <?php
                                               foreach ($get_review_details as $key => $review) {
                                                 $get_review_question_by_id = (isset($review->review_question_id) && !empty($review->review_question_id)) ? $this->CommonModel->get_review_question_by_id($review->review_question_id) : '';
                                                 $get_review_question_answer_by_id = (isset($review->review_answer_id) && !empty($review->review_answer_id)) ? $this->CommonModel->get_review_question_answer_by_id($review->review_answer_id) : '';
                                            ?>
                                                 <h6 class="pt-4"><?php
                                                   echo (isset($get_review_question_by_id->question) && !empty($get_review_question_by_id->question)) ? $get_review_question_by_id->question : '';
                                                  ?>
                                                  <small style=" color:#a5a5a5; padding-left:50px;">
                                                    <?php
                                                      echo (isset($get_review_question_answer_by_id->answer) && !empty($get_review_question_answer_by_id->answer)) ? $get_review_question_answer_by_id->answer : '';
                                                     ?>
                                                  </small>
                                                 </h6>
                                               <?php
                                                 }
                                               ?>

                                           </div>
                                         </div>
                                       </div>
                                     </div>
                                   </div>


                                   <?php
                                     }
                                     ?>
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
                                                    }elseif($order_details->stage_status == 'cancelled'){
                                                        echo '<div class="btn btn-danger">Cancelled</div>';
                                                    }
                                                ?>
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                <?php
                                    if(isset($order_details->designer_id) && !empty($order_details->designer_id)){
                                ?>
                                        <!-- <div class="card">
                                            <div class="card-header">
                                                <div class="d-flex">
                                                    <h5 class="card-title flex-grow-1 mb-0">Assigned Designer</h5>
                                                    <div class="flex-shrink-0">
                                                        <a href="javascript:void(0);" class="link-secondary reassign">Re-Assign</a>
                                                        <a href="javascript:void(0);" class="link-danger cancel_reassign" style="display: none;:red">Cancel Re-Assign</a>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">

                                                <div class="mb-3">
                                                    <div class="col-12">
                                                        <label for="choices-lead-input" class="form-label"><strong><?php echo ((isset($order_details->designer_name) && !empty($order_details->designer_name)) ? $order_details->designer_name : 'N / A'); ?></strong></label>
                                                    </div>

                                                </div>

                                            </div>

                                        </div> -->
                                <?php
                                    }else{
                                ?>
                                        <!-- <div class="card">
                                            <div class="card-header">
                                                <h5 class="card-title mb-0">Assign Designer</h5>
                                            </div>
                                            <div class="card-body">
                                                <form class="validate_assign_designer_fields" method="post" action="<?php echo base_url(); ?>admin/manage_assign_designer" autocomplete="off">
                                                    <div class="mb-3">
                                                        <div class="col-12 form-group">
                                                            <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                                            <label for="choices-lead-input" class="form-label">Designer</label>
                                                            <select class="form-select form-control" name="designer_id">
                                                                <option value=""> Select Designer</option>
                                                            <?php
                                                                if($designers){
                                                                    foreach ($designers as $des) {
                                                            ?>
                                                                <option value="<?php echo ((isset($des->id) && !empty($des->id)) ? $des->id : ''); ?>"><?php echo ((isset($des->first_name) && !empty($des->first_name)) ? $des->first_name : ''); ?> <?php echo ((isset($des->last_name) && !empty($des->last_name)) ? $des->last_name : ''); ?></option>
                                                            <?php
                                                                    }
                                                                }
                                                            ?>
                                                            </select>
                                                        </div>

                                                        <div class="col-12 mt-3 form-group">
                                                            <label for="choices-lead-input" class="form-label">Comments</label>
                                                            <textarea rows="4" class="form-control" name="assign_comments"></textarea>
                                                        </div>

                                                    </div>
                                                    <button class="btn btn-primary btn-sm" type="submit"><i class="ri-check align-bottom me-1" ></i> Submit</button>
                                                </form>

                                            </div>

                                        </div> -->
                                <?php
                                    }
                                ?>

                                <!-- <div class="card re_assign_designer" style="display:none">
                                    <div class="card-header">
                                        <h5 class="card-title mb-0">Assign Designer</h5>
                                    </div>
                                    <div class="card-body">
                                        <form class="validate_assign_designer_fields" method="post" action="<?php echo base_url(); ?>admin/manage_assign_designer" autocomplete="off">
                                            <div class="mb-3">
                                                <div class="col-12 form-group">
                                                    <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                                    <label for="choices-lead-input" class="form-label">Designer</label>
                                                    <select class="form-select form-control" name="designer_id">
                                                        <option value=""> Select Designer</option>
                                                    <?php
                                                        if($designers){
                                                            foreach ($designers as $des) {
                                                    ?>
                                                        <option value="<?php echo ((isset($des->id) && !empty($des->id)) ? $des->id : ''); ?>"><?php echo ((isset($des->first_name) && !empty($des->first_name)) ? $des->first_name : ''); ?> <?php echo ((isset($des->last_name) && !empty($des->last_name)) ? $des->last_name : ''); ?></option>
                                                    <?php
                                                            }
                                                        }
                                                    ?>
                                                    </select>
                                                </div>

                                                <div class="col-12 mt-3 form-group">
                                                    <label for="choices-lead-input" class="form-label">Comments</label>
                                                    <textarea rows="4" class="form-control" name="assign_comments"></textarea>
                                                </div>

                                            </div>
                                            <button class="btn btn-primary btn-sm" type="submit"><i class="ri-check align-bottom me-1" ></i> Submit</button>
                                        </form>

                                    </div>

                                </div> -->
                                <!--end card-->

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
                                                        if($ord_his->order_status == "pending_for_assign"){
                                                            $status = 'Pending (To Be Assigned)';
                                                        }elseif($ord_his->order_status == "pending_for_design"){
                                                            $status = 'Pending for Design';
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
                    $this->load->view('admin/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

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
                            <button type="submit" class="btn btn-primary">Share File</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('admin/includes/foot');
        ?>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

        <script type="text/javascript">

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


            $(".reassign").on('click', function () {
                $('.re_assign_designer').css('display','block');
                $('.cancel_reassign').css('display','block');
                $(this).css('display','none');
            });

            $(".cancel_reassign").on('click', function () {
                $('.re_assign_designer').css('display','none');
                $('.reassign').css('display','block');
                $(this).css('display','none');
            });

            $('.validate_assign_designer_fields').bootstrapValidator({
                message: 'This value is not valid',

                fields: {
                    designer_id: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                    assign_comments: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                }
            });

        </script>

    </body>
</html>
