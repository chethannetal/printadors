<!doctype html>
<html lang="en">

  <head>
      
    <?php 
      $data['title'] = 'Customer :: Approval Design | Printadors';
      $this->load->view('customer/includes/head',$data); 
    ?>
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style type="text/css">
      .show-img:hover {
          cursor: pointer;
      }
    </style>
  </head>

    
  <body data-layout="horizontal" data-topbar="">

  <!-- <body data-layout="horizontal" data-topbar="colored"> -->

    <!-- Begin page -->
    <div id="layout-wrapper">

        
      <header id="page-topbar">
        <div class="navbar-header">
          <div class="d-flex">
              <!-- LOGO -->
              <div class="navbar-brand-box">
                  <a href="javascript:void(0);" class="logo logo-dark">
                      <span class="logo-sm">
                          <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="50">
                      </span>
                      <span class="logo-lg">
                          <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="50">
                      </span>
                  </a>

                  <a href="javascript:void(0);" class="logo logo-light">
                      <span class="logo-sm">
                          <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="50">
                      </span>
                      <span class="logo-lg">
                          <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="" height="50">
                      </span>
                  </a>
              </div>

              <!-- <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">
                  <i class="fa fa-fw fa-bars"></i>
              </button> -->
          </div>

          <div class="d-flex">

            <!-- <div class="dropdown d-inline-block d-lg-none ms-2">
              <button type="button" class="btn header-item noti-icon waves-effect" id="page-header-search-dropdown"
                  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="uil-search"></i>
              </button>
              <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end p-0"
                  aria-labelledby="page-header-search-dropdown">
      
                <form class="p-3">
                  <div class="m-0">
                    <div class="input-group">
                      <input type="text" class="form-control" placeholder="Search ..." aria-label="Recipient's username">
                      <div class="input-group-append">
                        <button class="btn btn-primary" type="submit"><i class="mdi mdi-magnify"></i></button>
                      </div>
                    </div>
                  </div>
                </form>
              </div>
            </div> -->

            <div class="dropdown d-none d-lg-inline-block ms-1">
              <button type="button" class="btn header-item noti-icon waves-effect" data-bs-toggle="fullscreen">
                <i class="uil-minus-path"></i>
              </button>
            </div>

            <div class="dropdown d-inline-block">
              <button type="button" class="btn header-item waves-effect" id="page-header-user-dropdown"
                  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <img class="rounded-circle header-profile-user" src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="Header Avatar">
                <span class="d-none d-xl-inline-block ms-1 fw-medium font-size-15">User</span>
              </button>
            </div>
          </div>
        </div>
      </header>
      <!-- ========== Left Sidebar Start ========== -->
      <!-- <div class="vertical-menu">

        
        <div class="navbar-brand-box">
          <a href="javascript:void(0);" class="logo logo-dark">
            <span class="logo-sm">
              <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
              <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60">
            </span>
          </a>

          <a href="javascript:void(0);" class="logo logo-light">
            <span class="logo-sm">
              <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
              <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="" height="60">
            </span>
          </a>
        </div>
      </div> -->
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
                  <h4 class="mb-0">Approval / Decline Design</h4>

                  <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                      <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                      <li class="breadcrumb-item active">Approval / Decline Design</li>
                    </ol>
                  </div>

                </div>
              </div>
            </div>
            <!-- end page title -->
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
            <div class="row">
              <div class="col-lg-12">
                <div class="card">
                  <div class="card-body p-4">
                    <div class="card-header">
                      <!-- <h4 class="mt-2" style="margin-bottom: 20px;"><b>Please do not reply to this email or message. You can click on Approve / Decline button below to respond.</b></h4> -->
                      <h4 class="mt-2" style="margin-bottom: 20px;"><b>You can click on Approve / Decline button below to respond.</b></h4>
                      <?php 
                        $user_id = ($order_details && isset($order_details->customer_user_id)) ? $order_details->customer_user_id : '';
                        $user_email = ((isset($order_details->email_id) && !empty($order_details->email_id)) ? $order_details->email_id : '');
                        $user_phone = ((isset($order_details->phone_no) && !empty($order_details->phone_no)) ? $order_details->phone_no : '');
                        if($approval_design_id){
                          $get_approval_design_data = $this->CommonModel->get_order_approval_design_data($approval_design_id);
                          $date = '';
                          if(isset($get_approval_design_data->date_approved) && !empty($get_approval_design_data->date_approved)){
                             $date = date('m-d-Y, h:i A',strtotime($get_approval_design_data->date_approved));
                          }
                          if(isset($get_approval_design_data->date_declined) && !empty($get_approval_design_data->date_declined)){
                             $date = date('m-d-Y, h:i A',strtotime($get_approval_design_data->date_declined));
                          }
                    ?>
                    <h6 class="card-title fw-semibold mb-2">
                      You have design <?php echo ((isset($get_approval_design_data->approval_status) && !empty($get_approval_design_data->approval_status)) ? ucwords($get_approval_design_data->approval_status) : ''); ?> <?php echo ($date) ? 'on date : '.$date : ((isset($get_approval_design_data->date_added) && !empty($get_approval_design_data->date_added)) ? 'from :  '.date('m-d-Y',strtotime($get_approval_design_data->date_added)) : ''); ?>
                    </h6>
                    <?php 
                        } 
                    ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-lg-9">
                <div class="card">
                  <div class="card-body p-4">
                    <div class="card-header">
                      <h5 class="card-title mb-0">Order Details - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>   </h5>
                      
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
                              <td class="fw-medium">Dimensions(W X H) in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? $order_details->sizes : ''); ?></td>
                              <td id="t-client"><?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?></td>
                            </tr>
                            <tr>
                              <td class="fw-medium">Priority</td>
                              <td>
                                  <span class="badge bg-danger" id="t-priority"><?php echo ((isset($order_details->priority) && !empty($order_details->priority)) ? $order_details->priority : 'N / A'); ?></span>
                              </td>
                            </tr>
                            <tr>
                              <td class="fw-medium">Output File Format</td>
                              <td id="t-client"><?php
                              $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                              if($selected_output_file){
                                foreach ($selected_output_file as $key => $value) {
                                  echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                }
                              }
                            ?></td>
                            </tr>
                          </tbody>
                        </table>

                      </div>
                    </div>
                    <h6 class="text-uppercase mb-3">Order Discripation</h6>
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
                                    <td data-title="Images">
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
                                    <td data-title="Comments"><?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'Not Added'); ?></td>
                                </tr>
                            <?php 
                                }
                              }
                            ?>
                             
                          </tbody>
                        </table>
                      </div>
                    </div>
                    
                    <div class="card">
                      <div class="card-header mt-4">
                        <h6 class="card-title fw-semibold mb-0">Mockups / Design images</h6>
                      </div>
                      <div class="card-body">
                        <div class="table-responsive table-card">
                          <table class="table table-nowrap align-middle table-borderless mb-0">
                            <thead>
                              <tr>
                                <th>SL. No</th>
                                 <th scope="col">Mockup</th>
                                 <th scope="col">Description</th>
                                 <th scope="col">Updated On</th>
                                 <th scope="col">Status</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php         
                                $row = 1;
                                foreach ($order_design_data as $design){ 
                              ?>
                                  <tr>
                                    <td data-title="Sl. No" class="sl no">#<?php echo $row++; ?></td>
                                    <td data-title="Mockup" class="thumbnail">
                                    <?php
                                      $file_name = $design->path;
                                      $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                      // echo $extension;
                                      $get_dropbox_data = $this->CommonModel->create_shared_link($design->path);
                                      if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                        if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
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
                                        if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                    ?>
                                          <div class="d-flex">
                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                              <img src="<?php echo base_url().$design->path; ?>" alt="" class="img-fluid d-block show-img" data-path="<?php echo base_url().$design->path; ?>">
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
                                    ?>
                                      
                                    </td>
                                    <td data-title="Description" class="comments"><?php echo ((isset($design->description) && !empty($design->description)) ? $design->description : ''); ?></td>
                                    <td data-title="Update On"><?php echo (isset($design->date) && !empty($design->date)) ? date("m-d-Y", strtotime($design->date)) : ''; ?></td>
                                    <td data-title="Status" class="fw-medium ">
                                    <?php
                                      if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){ 
                                    ?>
                                        <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-primary btn-sm">
                                        <i class="fa fa-download"></i> Download</a>
                                    <?php 
                                      }else{ 
                                    ?>
                                        <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($design->path);?>&file=<?php echo base64_encode($design->path) ;?>" class="btn btn-primary btn-sm"><i class="fa fa-download"></i> Download</a>
                                    <?php 
                                      } 
                                    ?>
                                     
                                    <?php 
                                      if($design->approval_status=="Pending"){ 
                                    ?>
                                        <a class="btn btn-sm btn-success approve_action" data-ordesign="<?php echo $design->id; ?>" data-action="approve" data-id="<?php echo $order_id; ?>" data-user="<?php echo $user_id; ?>" data-adid="<?php echo (isset($approval_design_id) && !empty($approval_design_id)) ? $approval_design_id : ''; ?>"><span class="fas fa-check"></span> Approve </a>
                                        <a class="btn btn-sm btn-warning approve_action" data-ordesign="<?php echo $design->id; ?>" data-action="decline" data-id="<?php echo $order_id; ?>" data-user="<?php echo $user_id; ?>" data-adid="<?php echo (isset($approval_design_id) && !empty($approval_design_id)) ? $approval_design_id : ''; ?>"><span class="fas fa-ban"></span> Decline</span></a>
                                    <?php 
                                      }else{
                                        if($design->approval_status && !empty($design->approval_status)){
                                           echo (($design->approval_status == 'Declined') || ($design->approval_status == 'declined')) ? '<a class="btn btn-sm btn-warning" style="pointer-events: none;"><span class="fas fa-ban"></span> <span class="button-content">Declined</span></a>' : '<a class="btn btn-sm btn-success" style="pointer-events: none;"><span class="fas fa-check"></span> <span class="button-content">Approved</span></a>';
                                        }
                                     } ?>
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
                                    if($order_details->stage_status == 'pending_for_design'){
                                        echo '<div class="btn btn-warning">Pending for Design</div>';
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
                      <div class="d-flex">
                         <h5 class="card-title flex-grow-1 mb-0">Customer Details</h5>
                         <!-- <div class="flex-shrink-0">
                            <a href="javascript:void(0);" class="link-secondary">View Profile</a>
                         </div> -->
                      </div>
                   </div>
                   <div class="card-body">
                      <ul class="list-unstyled mb-0 vstack gap-3">
                         <li>
                            <div class="d-flex align-items-center">
                               <div class="flex-shrink-0">
                                  <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-3.jpg" alt="" class="avatar-sm rounded">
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
                <!--end card-->
              </div>
            </div>
            <!-- end row -->

          </div> <!-- container-fluid -->
        </div>
        <!-- End Page-content -->

        <?php 
          $this->load->view('customer/includes/footer'); 
        ?>
      </div>

      <div id="approve_modal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
               <h5 class="modal-title" id="addAddressModalLabel">Approve Design</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="form-validate" method="post" action="<?php echo base_url(); ?>welcome/approve_decline_order_design" enctype="multipart/form-data">
              <div class="modal-body">
                <div class="row">
                  <div class="mb-3 form-group">
                    <label for="addaddress-textarea" class="form-label">Comments</label>
                    <textarea rows="3" cols="5" name="approve_design_description" class="form-control" placeholder="Write Description"></textarea>
                    <input type="hidden" name="orderdesignid" value="<?php echo $design->id; ?>">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <input type="hidden" name="action" value="approve">
                    <input type="hidden" name="approval_design_id" value="<?php echo (isset($approval_design_id) && !empty($approval_design_id)) ? $approval_design_id : ''; ?>">
                  </div>
                </div>
                <div class="row">
                  <div class="mb-3 form-group">
                    <label for="addaddress-textarea" class="form-label">Signature</label>
                    <input type="text" name="customer_signature" class="form-control" placeholder="Type your Name">
                  </div>
                </div>
                <div class="row">
                  <div class="mb-3 form-group">
                    <input type="checkbox" name="agree_terms" class="" style="margin-right: 5px;"> I agree to <a href="<?php echo base_url(); ?>terms_conditions" target="_blank" style="color: #73b9ff;">Terms & Conditions</a>.
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Save</button>
              </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>

      <div id="decline_modal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="addAddressModalLabel">Reason To Decline</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form class="form-validate" method="post" action="<?php echo base_url(); ?>welcome/approve_decline_order_design" enctype="multipart/form-data">
              <div class="modal-body">
                <div class="row">
                  <div class="mb-3 form-group">
                    <label for="addaddress-textarea" class="form-label">Comments</label>
                    <textarea rows="3" cols="5" name="decline_design_description" class="form-control" placeholder="Write Description"></textarea>
                    <input type="hidden" name="orderdesignid" value="<?php echo $design->id; ?>">
                    <input type="hidden" name="order_id" value="<?php echo $order_id; ?>">
                    <input type="hidden" name="action" value="decline">
                    <input type="hidden" name="approval_design_id" value="<?php echo (isset($approval_design_id) && !empty($approval_design_id)) ? $approval_design_id : ''; ?>">
                  </div>
                </div>
                <div class="row">
                  <div class="mb-3 form-group">
                    <label for="addaddress-textarea" class="form-label">Attachment</label>
                    <input type="file" name="design_attachment[]" class="form-control imageUploadnew">
                  </div>
                </div>
                <div class="row">
                  <div class="mb-3 form-group">
                    <label for="addaddress-textarea" class="form-label">Signature</label>
                    <input type="text" name="customer_signature" class="form-control" placeholder="Type your Name">
                  </div>
                </div>
                <div class="row">
                  <div class="mb-3 form-group">
                    <input type="checkbox" name="agree_terms" class="" style="margin-right: 5px;"> I agree to <a href="<?php echo base_url(); ?>terms_conditions" target="_blank" style="color: #73b9ff;">Terms & Conditions</a>.
                  </div>
                </div>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-success">Save</button>
              </div>
            </form>
          </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
      </div>
      <!-- end main content-->

    </div>
    <!-- END layout-wrapper -->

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
      $this->load->view('customer/includes/foot'); 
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
      $(document).ready(function() {
        $('.approve_action').click(function() {
         var user_id = $(this).data('user');
         var order_id = $(this).data('id');
         var order_designid = $(this).data('ordesign');
         var approval_design_id = $(this).data('adid');
         var action = $(this).data('action');
         $("input[name=orderdesignid]").val(order_designid);
         var BASE_URL = "<?php echo base_url(); ?>";
         //var url = BASE_URL + "admin/user/approve_decline_order_design?order="+order_id+"&adid="+approval_design_id+"&action="+action+"&orderdesignid="+order_designid;
         // alert(user_id);
         // alert(order_id);
         // alert(approval_design_id);
         // alert(order_designid);
         // alert(action);

         if(action == 'approve'){
            swal({
               title: "Are you sure?",
               text: "You want to approve this order design. Once approved, we will start to process the order.",
               type: "warning",
               showCancelButton: true,
               confirmButtonColor: '#DD6B55',
               cancelButtonColor: '#DD6B55',
               confirmButtonText: 'Yes, I am sure!',
               cancelButtonText: "No, cancel it!",
               // confirmButtonClass: 'btn btn-success',
               // cancelButtonClass: 'btn btn-danger',
               // closeOnConfirm: true,
               // closeOnCancel: false
            },
               function(isConfirm) {
                  if (isConfirm) {
                     // $('[name="orderdesignid"]').val(order_designid);
                     $('[name="order_id"]').val(order_id);
                     $('#approve_modal').modal('show');
                  } else {
                  // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                  swal({
                     title: 'Cancelled!',
                     timer: 1000,
                     // text: 'This User has got ' + new_status + ' !',
                     text:  "This order design has got no changes",
                     type: 'error'
                  });
               }
            });
         }

         if(action == 'decline'){
            swal({
               title: "Are you sure?",
               text: "You want to decline this order design. We will not start process the order until you approve.",
               type: "warning",
               showCancelButton: true,
               confirmButtonColor: '#DD6B55',
               confirmButtonText: 'Yes, I am sure!',
               cancelButtonText: "No, cancel it!",
               // confirmButtonClass: 'btn btn-success',
               // cancelButtonClass: 'btn btn-danger',
               // closeOnConfirm: true,
               // closeOnCancel: false
            },
               function(isConfirm) {
               if (isConfirm) {
                  $('[name="orderdesignid"]').val(order_designid);
                  $('[name="order_id"]').val(order_id);
                  $('#decline_modal').modal('show');
               } else {
                  // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                  swal({
                     title: 'Cancelled!',
                     timer: 1000,
                     // text: 'This User has got ' + new_status + ' !',
                     text:  "This order design has got no changes",
                     type: 'error'
                  });
               }
            });
         }

        });

        $('.form-validate').bootstrapValidator({
           message: 'This value is not valid',
           feedbackIcons: {
               valid: 'glyphicon glyphicon-ok',
               invalid: 'glyphicon glyphicon-remove',
               validating: 'glyphicon glyphicon-refresh'
           },
           fields: {
             'design_attachment[]': {
               validators: {
                 notEmpty: {
                     enabled: false,
                     message: 'This is a required field'
                 },
                 file: {
                   extension: 'pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png,tiff,tif',
                   type: 'application/msword,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/zip,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.wordprocessingml.document,application/vnd.ms-excel,image/gif,image/jpeg,image/png,image/tiff',
                   maxSize: 2048 * 1024 * 1024, // 5 MB
                   message: 'The selected file is not valid, it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum.'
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
              'decline_design_description': {
                 validators: {
                    notEmpty: {
                        message: 'This is a required field'
                    }
                 }
              },
              'approve_design_description': {
                 validators: {
                    notEmpty: {
                        message: 'This is a required field'
                    }
                 }
              },
              'customer_signature': {
                 validators: {
                    notEmpty: {
                        message: 'This is a required field'
                    }
                 }
              },

              agree_terms: {
                 validators: {
                    notEmpty: {
                        message: 'This is a required field'
                    }
                 }
              }

           }
        });
      });
    </script>
  </body>
</html>
