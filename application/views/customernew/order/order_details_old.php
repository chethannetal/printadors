<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Axtra HTML5 Template">
    <title>Printadors :: Order Details - Customer</title>
    <!-- Fav Icon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/customernew/imgs/logo/favicon.png">
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com/">
    <link rel="preconnect" href="https://fonts.gstatic.com/" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600;700&amp;family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&amp;?family=Overlock:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&amp;display=swap" rel="stylesheet">
    <!-- All CSS files -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.3/umd/popper.min.js" integrity="sha384-vFJXuSJphROIrBnz7yo7oB41mKfc8JzQZiCq4NCceLEaO4IHwicKwpJf9c9IpFgh" crossorigin="anonymous"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0-beta.2/js/bootstrap.min.js" integrity="sha384-alpBpkh1PFOepccYVYDB4do5UnbKysX5WZXm3XxPqe5iKTfUKjNkCk9SaVuEZflJ" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/swiper-bundle.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/progressbar.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/meanmenu.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/jquery-ui.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/master.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/style.css">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <link href="<?php echo base_url(); ?>assets/global/style.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript">

        setTimeout(function() { $('.alert').alert('close'); }, 5000);
    </script>
    <style type="text/css">
      .avatar span {
        width: 100%;
        border-radius: 50%;
        text-align: center !important;
      }

      .avatar {
        font-size: 1rem;
        display: inline-flex;
        width: 48px;
        height: 48px;
        color: #fff;
        border-radius: 50%;
        background-color: #adb5bd;
        align-items: center;
        justify-content: center;
      }
      .simplebar-content-wrapper {
    direction: inherit;
    -webkit-box-sizing: border-box!important;
    box-sizing: border-box!important;
    position: relative;
    display: block;
    height: 100%;
    width: auto;
    visibility: visible;
    overflow: auto;
    max-width: 100%;
    max-height: 100%;
    scrollbar-width: none;
    padding: 0!important;
}
.avatar-xs {
    height: 2.2rem;
    width: 2.2rem;
}
    </style>
  </head>
  <body>
    <!-- Preloader -->
    <div class="preloader">
      <div class="loading">
        <div class="bar bar1"></div>
        <div class="bar bar2"></div>
        <div class="bar bar3"></div>
        <div class="bar bar4"></div>
        <div class="bar bar5"></div>
        <div class="bar bar6"></div>
        <div class="bar bar7"></div>
        <div class="bar bar8"></div>
      </div>
    </div>
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <!-- Header area start -->
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <?php
            $redirect_url = base_url(uri_string());
            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
            $user = $this->aauth->get_user();
          ?>
          <!-- Header area end -->
          <!-- account wrapper  -->
          <div class="woocomerce__account">
            <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
            <div class="container">
              <div class="col-md-12">
                <div class="invoice">
                  <!-- begin invoice-company -->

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
                  <div class="invoice-company text-inverse f-w-600">
                    <span class="pull-right hidden-print">
                      <a href="<?php echo base_url(); ?>customer/pending_orders" class="btn btn-sm btn-white m-b-10 p-l-5">
                        <i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a>
                      <a href="javascript:;" class="btn btn-sm btn-white m-b-10 p-l-5">
                        <i class="fa fa-edit t-plus-1 text-danger fa-fw fa-lg"></i> Edit Order </a>
                      <!-- <a href="javascript:;" class="btn btn-sm btn-white m-b-10 p-l-5">
                        <i class="fa fa-close t-plus-1 text-danger fa-fw fa-lg"></i> Cancel This order </a> -->
                    </span> Order Details : #<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?> <h2>Order Details - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?></h2>
                  </div>
                  <!-- end invoice-company -->
                  <!-- begin invoice-header -->
                  <div class="row"></div>
                  <!-- end invoice-header -->
                  <div class="row">
                    <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                      <!-- <h6 class="text-end about-sub-right">Line Item #1</h6> -->
                      <div class="section_wrapper ">
                        <h4 class="react_border">
                          <span><?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?></span>
                        </h4>
                      </div>
                      <div class="job__detail-wrapper">
                        <h3><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?></h3>
                        <ul class="job__detail-meta">
                          <li>
                            <span>Posted On</span> <?php echo (isset($order_details->date_added) && !empty($order_details->date_added)) ? date("m-d-Y", strtotime($order_details->date_added)) : ''; ?>
                          </li>
                          <li>
                            <span>Due Date</span> <?php echo (isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y", strtotime($order_details->due_date)) : ''; ?>
                          </li>
                          <li>
                            <span>Output File Type</span> <?php
                              $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                              if($selected_output_file){
                                foreach ($selected_output_file as $key => $value) {
                                  echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                }
                              }
                            ?>
                          </li>
                          <?php
                            if(isset($order_details->medium) && !empty($order_details->medium)){
                          ?>
                              <li>
                                <span>Medium</span> <?php echo ((isset($order_details->medium) && !empty($order_details->medium)) ? $this->CommonModel->get_data_name_by_id($order_details->medium) : ''); ?>
                              </li>
                          <?php
                            }
                          ?>
                          <li>
                            <span>Rush Order</span> <?php echo ((isset($order_details->is_rush_order) && !empty($order_details->is_rush_order && ($order_details->is_rush_order == 1))) ? '<b style="color: red">Yes</b>' : '<b>No</b>'); ?>
                          </li>
                          <li>
                            <span>Width X Height in Sizes</span> <?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?> in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? '<b>'.$order_details->sizes.'</b>' : ''); ?>
                          </li>
                        </ul>
                        <div class="job__detail-sidebar">
                          <?php
                            $category_details = $this->CommonModel->get_category_details($order_details->category);
                            $sub_category_details = $this->CommonModel->get_sub_category_details($order_details->sub_category);
                          ?>
                          <ul>
                            <li>
                              <span>Category > Sub category</span> <?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?> > <?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?>
                            </li>
                          </ul>
                          <div class="job__detail-content">
                            <h3>Description</h3>
                            <p><?php echo ((isset($order_details->description) && !empty($order_details->description)) ? $order_details->description : ''); ?></p>
                            <h3>Reference images Uploaded by Customer</h3>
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
                                                <img src="<?php echo ((isset($cuf->path) && !empty($cuf->path)) ? base_url().$cuf->path : ''); ?>" alt="" class="img-fluid d-block" width="120px">
                                                <div style="padding-top: 20px;text-align: center;">
                                                  <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($cuf->path);?>&file=<?php echo base64_encode($cuf->path) ;?>" class="text-muted">
                                                    <i class="fa fa-download"></i> Download </a>
                                                </div>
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
                                        <td><?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'Not Added'); ?> </td>
                                      </tr>
                                <?php
                                    }
                                  }
                                ?>
                                </tbody>
                              </table>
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
                                                            <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }else{
                                                ?>
                                                        <div class="d-flex">
                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                            <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }
                                                    }else{
                                                      if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                ?>
                                                        <div class="d-flex">
                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                            <img src="<?php echo base_url().$designer_design->path; ?>" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }else{
                                                ?>
                                                        <div class="d-flex">
                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                            <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block" width="120px">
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
                                                            <img src="<?php echo $get_dropbox_data_declined['view_url']; ?>" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }else{
                                                ?>
                                                        <div class="d-flex">
                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                            <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }
                                                    }else{
                                                      if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG'){
                                                ?>
                                                        <div class="d-flex">
                                                          <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                            <img src="<?php echo base_url().$designer_design->declined_path; ?>" alt="" class="img-fluid d-block" width="120px">
                                                          </div>
                                                        </div>
                                                <?php
                                                      }else{
                                                ?>
                                                        <div class="d-flex">
                                                            <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                                <img src="<?php echo base_url(); ?>assets/file.png" alt="" class="img-fluid d-block" width="120px">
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

                                                                <img src="<?php echo base_url().$notes->path; ?>" alt="" class="img-fluid d-block" width="10%"><br>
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
                          </div>
                        </div>

                      </div>
                    </div>
                    <!-- begin invoice-note -->
                  </div>
                </div>
              </div>
            </div>

            <!-- /account wrapper  -->
        </main>
        <?php
            $this->load->view('customernew/includes/footer');
        ?>
        <!-- /footer  -->
      </div>
    </div>
    <!-- All JS files -->
    <?php
        $this->load->view('customernew/includes/foot');
    ?>
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
   <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="exampleModalLabel">Modal title</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
             <div>
                <div class="form-check mb-2">
                   <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1" checked>
                   <label class="form-check-label" for="flexRadioDefault1">
                   Approve
                   </label>
                </div>
                <div class="form-check  mb-2" >
                   <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" >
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
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary">Submit</button>
        </div>
      </div>
    </div>
  </div>
    <script type="text/javascript">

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
