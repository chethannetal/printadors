<!doctype html>
<html lang="en">

  <head>

    <?php
      $data['title'] = 'Customer :: Order Details | Printadors';
      $this->load->view('customer/includes/head',$data);
    ?>
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style>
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

  <!-- <body data-layout="horizontal" data-topbar="colored"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">


      <?php
        $this->load->view('customer/includes/header');
      ?>
      <!-- ========== Left Sidebar Start ========== -->
      <?php
        $page = 'orders';
        $back_page_url = 'customer/order_list';
        if($order_details->stage_status == 'completed'){
          $page = 'completed_orders';
          $back_page_url = 'customer/completed_order_list';
        }
        $data['page'] = $page;
        $this->load->view('customer/includes/sidebar',$data);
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
            <!-- end page title -->

            <div class="row">
              <div class="col-lg-9">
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
                <div id="cover-spin">
                    <div class="loader_content">
                        <p>Please wait we are processing!...</p>
                    </div>
                </div>
                <div class="card">
                  <div class="card-body p-4">
                    <div class="card-header">
                      <h5 class="card-title mb-0">Order Details - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>
                        <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url().$back_page_url; ?>"> <i class="fa fa-arrow-left"> </i> Back to order</a>
                      <?php
                        if($order_details->stage_status == 'pending_for_assign' && ($order_details->is_rush_order != 1)){
                      ?>
                          <a class="btn btn-sm btn-success float-end ms-2" href="<?php echo base_url(); ?>customer/make_rush_order?id=<?php echo $order_details->id; ?>"> Make Rush Order</a>
                      <?php
                        }
                      ?>
                      <?php
                        if($order_details->stage_status == 'pending_for_assign'){
                      ?>
                          <a class="btn btn-sm btn-primary float-end ms-2" href="<?php echo base_url(); ?>customer/edit_order?id=<?php echo $order_details->id; ?>"> <i class="fa fa-edit"> </i> Edit Order</a>
                      <?php
                        }
                      ?>

                      </h5>

                    </div>
                    <div class="card-body">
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
                            <tr>
                              <td class="fw-medium">Medium</td>
                              <td id="t-client"><?php echo ((isset($order_details->sub_category) && !empty($order_details->sub_category)) ? $this->CommonModel->get_data_name_by_id($order_details->medium) : ''); ?></td>
                            </tr>
                            <tr>
                              <td class="fw-medium">Dimensions(W X H) in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? $order_details->sizes : ''); ?></td>
                              <td id="t-client"><?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?> in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? '<b>'.$order_details->sizes.'</b>' : ''); ?></td>
                            </tr>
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
                               <td id="c-date"><?php echo (isset($order_details->date_added) && !empty($order_details->date_added)) ? date("m-d-Y", strtotime($order_details->date_added)) : ''; ?></td>
                            </tr>
                            <tr>
                               <td class="fw-medium">Due Date</td>
                               <td id="d-date"><?php echo (isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y", strtotime($order_details->due_date)) : ''; ?></td>
                            </tr>
                          </tbody>
                        </table>

                      </div>
                    </div>
                    <h6 class="text-uppercase mb-3">Order Descripation</h6>
                    <p class="text-muted"><?php echo ((isset($order_details->description) && !empty($order_details->description)) ? $order_details->description : ''); ?>  </p>
                    <div class="card-header">
                       <h6 class="card-title fw-semibold mb-0">Customer Uploaded Files</h6>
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
                                        if(isset($cuf->path) && !empty($cuf->path)){
                                      ?>
                                          <div class="d-flex">
                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                              <img src="<?php echo ((isset($cuf->path) && !empty($cuf->path)) ? base_url().$cuf->path : ''); ?>" alt="" class="img-fluid d-block">
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                              <!-- <h5 class="fs-14"><a href="#" class="text-body">Mockup Design1</a></h5> -->
                                              <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($cuf->path);?>&file=<?php echo base64_encode($cuf->path) ;?>" class="text-muted"><i class="fa fa-download"></i> Download</a>

                                            </div>
                                          </div>
                                      <?php
                                        }else{
                                      ?>
                                          <strong>Not Uploaded</strong>
                                      <?php
                                        }
                                      ?>

                                    </td>
                                    <td><?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'Not Added'); ?></td>
                                  </tr>
                            <?php
                                }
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
                                                                  if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                      ?>
                                                                      <div class="d-flex">
                                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                              <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="img-fluid d-block">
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
                                                                  if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                      ?>
                                                                      <div class="d-flex">
                                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                              <img src="<?php echo base_url().$designer_design->path; ?>" alt="" class="img-fluid d-block">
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
                                                              if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                      ?>
                                                                  <a href="<?php echo $get_dropbox_data['download_url'];?>" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                                      <?php
                                                              }else{
                                                      ?>
                                                                  <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->path);?>&file=<?php echo base64_encode($designer_design->path) ;?>" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                                      <?php
                                                              }
                                                          }else{
                                                              echo "NO IMAGE / No ATTACHMENT";
                                                          }
                                                      ?>
                                                      </td>
                                                      <td><?php echo (isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? $designer_design->reason : 'NO DESCRIPTION'; ?></td>
                                                      <td>
                                                      <?php
                                                          if(!empty($designer_design->declined_path)){
                                                              $file_name = $designer_design->declined_path;
                                                              $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                              // echo $extension;
                                                              $get_dropbox_data_declined = $this->CommonModel->create_shared_link($designer_design->declined_path);
                                                              if(isset($get_dropbox_data_declined['view_url']) && !empty($get_dropbox_data_declined['view_url'])){
                                                                  if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                      ?>
                                                                      <div class="d-flex">
                                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                              <img src="<?php echo $get_dropbox_data_declined['view_url']; ?>" alt="" class="img-fluid d-block">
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
                                                                  if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                      ?>
                                                                      <div class="d-flex">
                                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                              <img src="<?php echo base_url().$designer_design->declined_path; ?>" alt="" class="img-fluid d-block">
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
                                                              if(isset($get_dropbox_data_declined['download_url']) && !empty($get_dropbox_data_declined['download_url'])){
                                                      ?>
                                                                  <a href="<?php echo $get_dropbox_data_declined['download_url'];?>" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                                      <?php
                                                              }else{
                                                      ?>
                                                                  <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->declined_path);?>&file=<?php echo base64_encode($designer_design->declined_path) ;?>" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                                      <?php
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
                                                              }
                                                          }else{
                                                              echo ' ';
                                                          }
                                                      ?>
                                                      </td>
                                                      <td>
                                                          <?php echo (isset($designer_design) && isset($designer_design->date) && !empty($designer_design->date)) ? date("m-d-Y", strtotime($designer_design->date)) : ''; ?>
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
                              <h6 class="card-title fw-semibold mb-0">Printable file</h6>
                          </div>
                          <div class="card-body">
                          <?php
                              foreach ($printable_file as $key => $print_file) {
                          ?>
                              <div class="d-flex align-items-center border border-dashed rounded">
                                  <div class="d-flex flex-grow-1  mb-3">
                                  <?php
                                      // if((!empty($print_file->path)) || (isset($print_file->attachment_link) && !empty($print_file->attachment_link))){
                                      //     if(!empty($print_file->path)){
                                      $file_name = $print_file->path;
                                      $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                      // echo $extension;
                                      $get_dropbox_data = $this->CommonModel->create_shared_link($print_file->path);
                                      if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                  ?>
                                              <a href="javascript:void(0);"><img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                  <?php
                                          }else{
                                  ?>
                                              <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                  <?php
                                          }
                                      }else{
                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                  ?>
                                              <a href="javascript:void(0);"><img src="<?php echo base_url().$print_file->path; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                  <?php
                                          }else{
                                  ?>
                                              <a href="javascript:void(0);"><img src="<?php echo base_url(); ?>assets/file.png" alt="" class="avatar-sm rounded object-cover" width="100%"></a>
                                  <?php
                                          }
                                      }
                                      //     }
                                      // }
                                  ?>

                                  </div>
                                  <div class="flex-grow-1 ms-3">
                                      <h6 class="mb-1"><a href="javascript:void(0);" class="text-body"> <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?></a></h6>
                                  </div>
                                  <div class="d-flex flex-wrap gap-2">
                                  <?php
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
                  <div class="card" <?php echo ((isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'pending_for_assign')) ? 'style="display:none"' : '' ); ?>>
                      <div class="card-header align-items-center d-flex">
                          <h4 class="card-title mb-0 flex-grow-1">Comments</h4>
                      </div>
                      <!-- end card header -->
                      <div class="card-body">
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
                                              <h5 class="fs-13"><?php echo $name; ?> ( <?php echo (isset($note) && isset($note->added_by_entity_type) && !empty($note->added_by_entity_type)) ? ucwords($note->added_by_entity_type) : ''; ?> ) <small class="text-muted ms-2"><?php echo (isset($note) && isset($note->date_added) && !empty($note->date_added)) ? date("m-d-Y,h:m:sA", strtotime($note->date_added)) : ''; ?></small></h5>
                                              <p class="text-muted"><?php echo (isset($note) && isset($note->notes) && !empty($note->notes)) ? $note->notes : ''; ?></p>
                                              <div class="d-flex flex-grow-1  mb-3">
                                              <?php
                                                $notes_attachments = $this->CommonModel->get_attachments('notes',$note->id);
                                                if($notes_attachments){
                                                  foreach($notes_attachments as $notes){
                                              ?>

                                                    <img src="<?php echo base_url().$notes->path; ?>" alt="" class="avatar-sm rounded object-cover" width="100%"><br>
                                                     <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($notes->path);?>&file=<?php echo base64_encode($notes->path) ;?>" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                              <?php
                                                  }
                                                }
                                              ?>
                                              </div>
                                              <?php
                                              $added_to_user = (isset($note->assign_to) && !empty($note->assign_to)) ? $this->aauth->get_user($note->assign_to) : '';
                                              $added_to_name = ((isset($added_to_user->fname) && !empty($added_to_user->fname)) ? $added_to_user->fname : '').((isset($added_to_user->lname) && !empty($added_to_user->lname)) ? ' '.$added_to_user->lname : '');
                                              $group_name = ((isset($added_to_user->group_id) && !empty($added_to_user->group_id)) ? $this->aauth->get_group_name($added_to_user->group_id) : '');
                                              ?>
                                              <h6 class="fs-13">Added To: <?php echo $added_to_name; ?> ( <?php echo $group_name; ?> )</h6>

                                          </div>
                                      </div>
                          <?php
                                  }
                              }
                          ?>
                          </div>
                          <form class="mt-4 notes_form_validate" method="post" action="<?php echo base_url(); ?>welcome/manage_notes" enctype="multipart/form-data">
                              <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                              <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                              <input type="hidden" name="order_user_id" value="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>">
                              <input type="hidden" name="added_by_type" value="customer">
                              <input type="hidden" name="assign_person" value="<?php echo ((isset($order_details->assigned_by) && !empty($order_details->assigned_by)) ? $order_details->assigned_by : ''); ?>">
                              <div class="row g-3">
                                  <div class="col-12 form-group">
                                      <label for="exampleFormControlTextarea1" class="form-label text-body">Leave a Comments</label>
                                      <textarea class="form-control bg-light border-light" name="notes" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your comment..."></textarea>
                                  </div>
                                  <div class="col-12">
                                    <div class="col-12 form-group">
                                      <label class="form-check-label" for="formCheck1">
                                        Do you want to add attachments?
                                        <input class="form-check-input" type="checkbox" id="formCheck1" name="add_attchment" value="yes">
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
                                                     <div class="col-3 col-md-3">
                                                        <div class="form-group">
                                                           <div class="input-group">
                                                              <input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file[]">
                                                           </div>
                                                        </div>
                                                     </div>
                                                     <div class="col-md-2 col-2">
                                                        <div class="d-grid">
                                                           <a href="javascript:void(0);" class="btn btn-warning delete_file">Delete</a>
                                                        </div>
                                                     </div>
                                                  </div>
                                               </div>
                                            </div>
                                            <a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More file</a>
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
                                      <button type="submit" class="btn btn-success" id="send_comments">Post Comments</button>
                                  </div>
                              </div>
                          </form>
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
                            <h5 class="card-title flex-grow-1 mb-0">Order Status</h5>
                        </div>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-0 vstack gap-3">
                            <li>

                                <?php
                                    if($order_details->stage_status == 'pending_for_assign'){
                                        echo '<div class="btn btn-danger">Pending for Assign</div>';
                                    }elseif($order_details->stage_status == 'pending_for_design'){
                                        echo '<div class="btn btn-danger">Pending for Design</div>';
                                    }elseif($order_details->stage_status == 'work_in_progress'){
                                        echo '<div class="btn btn-danger">Work in Progress</div>';
                                    }elseif($order_details->stage_status == 'pending_for_approval'){
                                        echo '<div class="btn btn-warning">Pending for Approval</div>';
                                    }elseif($order_details->stage_status == 'pending_for_printable_file'){
                                        echo '<div class="btn btn-warning">Pending for Printable File</div>';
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
                      <div class="d-flex">
                         <h5 class="card-title flex-grow-1 mb-0">Customer Details</h5>
                         <div class="flex-shrink-0">
                            <a href="javascript:void(0);" class="link-secondary">View Profile</a>
                         </div>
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
                                  <h6 class="fs-14 mb-1"><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></h6>
                                  <p class="text-muted mb-0">Customer</p>
                               </div>
                            </div>
                         </li>
                         <li><i class="ri-mail-line me-2 align-middle text-muted fs-16"></i><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?></li>
                         <li><i class="ri-phone-line me-2 align-middle text-muted fs-16"></i><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></li>
                      </ul>
                   </div>
                </div>

                <!--end card-->
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Address</h5>
                  </div>
                  <div class="card-body">
                    <ul class="list-unstyled vstack gap-2 fs-13 mb-0">
                      <li class="fw-medium fs-14"><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></li>
                      <li><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></li>
                      <li><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?></li>
                      <?php
                        $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : '';
                      ?>
                      <li><?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?> <?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? ', '.$get_customer_address->address2 : ''); ?> <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? ', '. $this->CommonModel->get_location_name($get_customer_address->city) :''); ?></li>
                      <li><?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? $this->CommonModel->get_location_name($get_customer_address->state) :''); ?> <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->country) :''); ?> <?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? ' - '.$get_customer_address->zipcode : '');?></li>
                    </ul>
                  </div>
                </div>
                <!--end card-->
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Approval Details</h5>
                  </div>
                  <div class="card-body">
                    <ul class="list-unstyled vstack gap-2 fs-13 mb-0">
                      <li class="fw-medium fs-14"><?php echo ((isset($order_details->approval_type) && !empty($order_details->approval_type)) ? ucfirst($order_details->approval_type) : ''); ?></li>
                      <?php
                        if(isset($order_details->approval_type) && !empty($order_details->approval_type) && ($order_details->approval_type == 'customer')){
                      ?>
                          <li><?php echo ((isset($order_details->approval_phone_no) && !empty($order_details->approval_phone_no)) ? $order_details->approval_phone_no : ''); ?></li>
                          <li><?php echo ((isset($order_details->approval_email) && !empty($order_details->approval_email)) ? $order_details->approval_email : ''); ?></li>
                      <?php
                        }
                      ?>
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
                                  if($ord_his->order_status == "pending_for_assign"){
                                    $status = 'Pending for Assign';
                                  }elseif($ord_his->order_status == "pending_for_design"){
                                    $status = 'Pending for Design';
                                  }elseif($ord_his->order_status == "work_in_progress"){
                                    $status = 'Work in Progress';
                                  }elseif($ord_his->order_status == "pending_for_approval"){
                                    $status = 'Pending for Approval';
                                  }elseif($ord_his->order_status == "pending_for_printable_file"){
                                    $status = 'Pending for Printable File';
                                  }elseif($ord_his->order_status == "completed"){
                                    $status = 'Completed';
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
            <div id="addAddressModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                    <div class="modal-header">
                       <h5 class="modal-title" id="addAddressModalLabel">Upload Design</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                       <div>
                          <div class="mb-3">
                             <label for="addaddress-textarea" class="form-label">Comments</label>
                             <textarea class="form-control" id="addaddress-textarea" placeholder="Enter comments" rows="2"></textarea>
                          </div>
                          <div>
                             <h5 class="fs-13 mb-1">Upload Files</h5>
                             <p class="text-muted">Add Sample Images.</p>
                             <div class="dropzone">
                                <div class="fallback">
                                   <input name="file" type="file" multiple="multiple">
                                </div>
                                <div class="dz-message needsclick">
                                   <div class="mb-3">
                                      <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                   </div>
                                   <h5>Drop files here or click to upload.</h5>
                                </div>
                             </div>

                             <!-- end dropzon-preview -->
                          </div>
                       </div>
                    </div>
                    <div class="modal-footer">
                       <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                       <button type="button" class="btn btn-success">Save</button>
                    </div>
                 </div>
                 <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
            </div>
            <div id="addAddressModal1" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-dialog-centered">
                 <div class="modal-content">
                    <div class="modal-header">
                       <h5 class="modal-title" id="addAddressModalLabel">Approve/Decline Design</h5>
                       <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                       <div>
                          <div class="form-check mb-2">
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                             <label class="form-check-label" for="flexRadioDefault1">
                             Approve
                             </label>
                          </div>
                          <div class="form-check  mb-2" >
                             <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                             <label class="form-check-label" for="flexRadioDefault2">
                             Decline
                             </label>
                          </div>
                          <div class="mb-3">
                             <label for="addaddress-textarea" class="form-label">Comments</label>
                             <textarea class="form-control" id="addaddress-textarea" placeholder="Enter comments" rows="2"></textarea>
                          </div>
                       </div>
                    </div>
                    <div class="modal-footer">
                       <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                       <button type="button" class="btn btn-success">Save</button>
                    </div>
                 </div>
                 <!-- /.modal-content -->
              </div>
              <!-- /.modal-dialog -->
            </div>
            <!-- end row -->

          </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <?php
          $this->load->view('customer/includes/footer');
        ?>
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
                          <button type="submit" class="btn btn-primary">Share File</button>
                      </div>
                  </form>
              </div>
          </div>
      </div>
      <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->


    <!-- Right bar overlay-->
    <div class="rightbar-overlay"></div>

    <?php
      $this->load->view('customer/includes/foot');
    ?>
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

    <script type="text/javascript">

    $(document).ready(function () {
        // Handler for .ready() called.
        $('html, body').animate({
            scrollTop: $('#comments').offset().top
        }, 1000);
    });


      $('input[name="add_attchment"]').click(function(){

        if($(this).prop("checked") == true){
          $('.post_attachments').css('display','block');
        }else{
          $('.post_attachments').css('display','none');
        }
      });
      $(document).on('click','.add_more_file',function(){
         var row_value = $(this).parent().find('[name="attach_file[]"]').length;
         if(row_value < 5){
           var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                '<div data-repeater-item class="inner mb-3 row">'+
                                   '<div class="col-3 col-md-3">'+
                                      '<div class="form-group">'+
                                         '<div class="input-group">'+
                                            '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file[]">'+
                                         '</div>'+
                                      '</div>'+
                                   '</div>'+
                                   '<div class="col-md-2 col-2">'+
                                      '<div class="d-grid">'+
                                         '<a href="javascript:void(0);" class="btn btn-warning delete_file">Delete</a>'+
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

      $(document).on('click','.delete_file',function(){
         // var desclength = $(this).parent().parent().parent().find('.row_attachment').length;
         // alert(desclength);
         // if(desclength <= 1){
         //    swal({
         //       title: 'Warning!',
         //       // timer: 1000,
         //       html: true,
         //       text: 'You cannot delete all the order line items, Atleast one line item should be available.',
         //       type: 'warning'
         //    });
         // }else{
            $(this).parent().parent().parent().parent().remove();
         // }
      });

      $(document).on('click','#send_comments',function(){
          var bootstrapValidator = $('.notes_form_validate').data('bootstrapValidator');
          if(bootstrapValidator.isValid()){
              $('#cover-spin').css("display", "block");
          }
      });

      $('.notes_form_validate').bootstrapValidator({
          message: 'This value is not valid',
          feedbackIcons: {
              valid: 'glyphicon glyphicon-ok',
              invalid: 'glyphicon glyphicon-remove',
              validating: 'glyphicon glyphicon-refresh'
          },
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
    </script>

  </body>
</html>
