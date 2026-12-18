<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Axtra HTML5 Template">
    <title>Printadors :: Order Details - Customer</title>
    <!-- Fav Icon -->
    <link rel="icon" type="image/x-icon" href="<?php echo base_url(); ?>assets/customernew//imgs/logo/favicon.png">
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
    <link rel="stylesheet"  href="<?php echo base_url(); ?>assets/customernew/css/custom_table.css">

    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <link href="<?php echo base_url(); ?>assets/global/style.css" rel="stylesheet" type="text/css" />
    <script type="text/javascript">

        setTimeout(function() { $('.alert').alert('close'); }, 5000);
    </script>
    <!-- Google Tag Manager -->
    <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
    new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
    j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
    'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
    })(window,document,'script','dataLayer','GTM-55X2NK75');</script>
    <!-- End Google Tag Manager -->

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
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
        -webkit-box-sizing: border-box !important;
        box-sizing: border-box !important;
        position: relative;
        display: block;
        height: 100%;
        width: auto;
        visibility: visible;
        overflow: auto;
        max-width: 100%;
        max-height: 100%;
        scrollbar-width: none;
        padding: 0 !important;
      }

      .avatar-xs {
        height: 2.2rem;
        width: 2.2rem;
      }
      .cart-table tbody td.thumbnail img {
    height: 110px !important;
}

      .star {
        font-size: 12pt;
      }
      .checked {
        color: orange;
      }
      .rating {
      display: flex;
      flex-direction: row-reverse;
      justify-content: center;
      }
      .rating > input{ display:none;}

      .rating > label {
      position: relative;
      width: 1.1em;
      font-size: 2vw;
      color: #FFD700;
      cursor: pointer;
      }
      .rating > label::before{
      content: "\2605";
      position: absolute;
      opacity: 0;
      }
      .rating > label:hover:before,
      .rating > label:hover ~ label:before {
      opacity: 1 !important;
      }
      .rating > input:checked ~ label:before{
      opacity:1;
      }
      .rating:hover > input:checked ~ label:before{ opacity: 0.4; }

      .show-img:hover{
        cursor: pointer;
      }
    </style>


      <!-- <style>
        .shopify-loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 99999;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .shopify-loader-box {
            background: #fff;
            padding: 30px 40px;
            border-radius: 8px;
            text-align: center;
            min-width: 280px;
            box-shadow: 0 5px 25px rgba(0,0,0,.3);
        }

        .shopify-loader-box .spinner-border {
            width: 3rem;
            height: 3rem;
        }

        .shopify-loader-box small {
            display: block;
            margin-top: 8px;
            color: #777;
        }
        </style> -->
        <style type="text/css">
          
          #shopifyFormLoader {
              display: none;
          }

          .shopify-loader-overlay {
              position: fixed;
              top: 0;
              left: 0;
              right: 0;
              bottom: 0;

              width: 100vw;
              height: 100vh;

              background: rgba(0, 0, 0, 0.5);

              z-index: 999999;

              display: flex;
              align-items: center;
              justify-content: center;
          }

          .shopify-loader-box {
              background: #fff;
              padding: 30px 40px;
              border-radius: 8px;
              text-align: center;
              min-width: 280px;
              box-shadow: 0 5px 25px rgba(0, 0, 0, 0.3);
          }

          .shopify-loader-box .spinner-border {
              width: 3rem;
              height: 3rem;
          }

          .shopify-loader-box small {
              display: block;
              margin-top: 8px;
              color: #777;
          }
        </style>
  </head>
  <body>
    <?php
        $this->load->view('google_analytics_body_tag'); 
    ?>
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

                  <?php
                    $note_list = $this->CommonModel->get_display_notes($order_details->id,'order',$user->id);
                    if($note_list){
                   ?>
                    <!-- <p style="color: #121212;font-weight: 500;font-size: 18px;border-radius: 9px;padding: 15px 20px;background-color: #f3f3f3;border: 1px solid #c5c5c5;margin-bottom: 20px;"> -->
                    <p style="color: #ffffff;font-weight: 500;font-size: 18px;border-radius: 9px;padding: 15px 20px;background-color: #bf202f;border: 1px solid #bf202f;margin-bottom: 20px;">
                    It appears that there are notes included in this order. Please review them to ensure you do not overlook any crucial details.</p>
                  <?php
                    }
                  ?>

                  <?php 
                    $back_page_url = 'customer/pending_orders';
                    if($order_details->stage_status == 'pending_for_approval'){
                        $back_page_url = 'customer/pending_for_approval';
                    }
                    if($order_details->stage_status == 'completed'){
                        $back_page_url = 'customer/completed_orders';
                    }
                    if($order_details->stage_status == 'cancelled'){
                        $back_page_url = 'customer/cancelled_orders';
                    }
                  ?>

                  <!-- begin invoice-company -->
                  <div class="invoice-company text-inverse f-w-600">
                    <span class="pull-right hidden-print">
                    <a href="<?php echo base_url().$back_page_url; ?>" class="btn btn-sm btn-white m-b-10 p-l-5">
                      <i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a>
                    <?php
                      if($order_details->stage_status == 'pending_for_assign'){
                    ?>
                        <a href="<?php echo base_url(); ?>customer/edit_order?id=<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" class="btn btn-sm btn-white m-b-10 p-l-5"><i class="fa fa-edit t-plus-1 text-danger fa-fw fa-lg"></i> Edit Order </a>
                    <?php
                      }
                    ?>
                    <?php
                      if($order_details->stage_status == 'pending_for_assign' && ($order_details->is_rush_order != 1)){
                    ?>
                        <a class="btn btn-sm btn-white m-b-10 p-l-5" href="<?php echo base_url(); ?>customer/make_rush_order?id=<?php echo $order_details->id; ?>"><i class="fa fa-edit t-plus-1 text-danger fa-fw fa-lg"></i> Rush This Order</a>
                    <?php
                      }
                    ?>
                    <?php

                      if($order_details->stage_status == 'completed'){
                        $requested_final_file_details = $this->CustomerModel->get_requested_additional_final_file_details($order_details->id);
                        if(isset($requested_final_file_details) && !empty($requested_final_file_details)){
                        }else{
                    ?>
                          <a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light request_additional_file"><i class="fa fa-file-o t-plus-1 fa-fw fa-lg"></i> Request for an Additional Final File</a>
                    <?php
                        }
                      }

                      $any_design_used = false;
                      if(!empty($designer_design_data)){

                        foreach ($designer_design_data as $designer_design) {

                            if (
                                $this->CustomerModel->check_is_product_created(
                                    $designer_design->id
                                )
                            ) {
                                $any_design_used = true;
                                break;
                            }
                        }

                        $order_used = $this->CustomerModel->check_is_order_product_created($order_details->id);

                        if (!$any_design_used && !$order_used) {
                    ?>



                          <button
                              type="button"
                              class="btn btn-sm btn-success create-shopify-product-using-order"
                              data-order-id="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>"
                              data-design-name="<?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>"
                          >
                              Create Product in Shopify
                          </button>
                      <?php
                        }
                      }
                      if($order_used){
                        if(isset($order_used->shopify_product_url) && !empty($order_used->shopify_product_url)){
                      ?>
                          <a
                              href="<?php echo $order_used->shopify_product_url; ?>"
                              class="btn btn-sm btn-success"
                              target="_blank"
                          >
                              Edit / View Product in Shopify
                          </a>
                      <?php

                        }
                      }
                      ?>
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
                          
                          <li>
                            <span>Rush Order</span> <?php echo ((isset($order_details->is_rush_order) && !empty($order_details->is_rush_order && ($order_details->is_rush_order == 1))) ? '<b style="color: red">Yes</b>' : '<b>No</b>'); ?>
                          </li>
                          <?php
                            if(isset($order_details->sizes) && !empty($order_details->sizes)){
                          ?>
                            <li>
                              <span>Width X Height in Sizes</span> <?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?> in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? '<b>'.$order_details->sizes.'</b>' : ''); ?>
                            </li>
                          <?php
                            }
                          ?>
                          <?php
                            if(isset($order_details->medium) && !empty($order_details->medium)){
                          ?>
                              <li>
                                <span>Medium</span> <?php echo ((isset($order_details->medium) && !empty($order_details->medium)) ? $this->CommonModel->get_data_name_by_id($order_details->medium) : ''); ?>
                              </li>
                          <?php
                            }
                          ?>
                          <?php
                            if(isset($order_details->style) && !empty($order_details->style)){
                          ?>
                              <li>
                                <span>Style</span> <?php echo ((isset($order_details->style) && !empty($order_details->style)) ? $this->CommonModel->get_data_name_by_id($order_details->style) : ''); ?>
                              </li>
                          <?php
                            }
                          ?>
                          <?php
                            if(isset($order_details->orientation) && !empty($order_details->orientation)){
                          ?>
                              <li>
                                <span>Orientation</span> <?php echo ((isset($order_details->orientation) && !empty($order_details->orientation)) ? $this->CommonModel->get_data_name_by_id($order_details->orientation) : ''); ?>
                              </li>
                          <?php
                            }
                          ?>
                          <li>
                            <span>Status</span>
                            <?php
                                if($order_details->stage_status == 'pending_for_assign'){
                                    echo 'Pending (To Be Assigned)';
                                }elseif($order_details->stage_status == 'pending_for_design'){
                                    echo 'Pending for Design';
                                }elseif($order_details->stage_status == 'work_in_progress'){
                                    echo 'Work in Progress';
                                }elseif($order_details->stage_status == 'pending_for_approval'){
                                    echo 'Pending for Approval';
                                }elseif($order_details->stage_status == 'pending_for_printable_file'){
                                    echo 'Pending for Final File';
                                }elseif($order_details->stage_status == 'completed'){
                                    echo 'Completed';
                                }elseif($order_details->stage_status == 'cancelled'){
                                    echo 'Cancelled';
                                }
                            ?>
                          </li>
                        </ul>
                        <div class="order__detail-sidebar">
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
                            <div class="card-header">
                              <h6 class="card-title fw-semibold mb-0">Reference images Uploaded by Customer</h6>
                            </div>
                            <div class="table-responsive">
                              <table class="table cart-table">
                                <thead>
                                  <tr>
                                    <th scope="col">Sample image </th>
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
                                      <td class="thumbnail">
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

                                    <td class="comments"> <?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'Not Added'); ?> </td>
                                  </tr>
                                  <?php
                                      }
                                    }else{
                                  ?>
                                      <tr>
                                        <td colspan="2" style="text-align: center"> No Data were Found</td>
                                      </tr>
                                  <?php
                                    }
                                  ?>
                                </tbody>
                              </table>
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
                                <div class="table-responsive">
                                  <table class="table cart-table">
                                    <thead>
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
                                        $product_url = "";
                                        $image_urls = [];
                                        foreach ($designer_design_data as $key => $designer_design) {
                                          $row_num += 1;
                                      ?>
                                      <tr>
                                        <td data-title="Sl. No">#<?php echo $row_num; ?></td>
                                        <?php
                                          if(isset($designer_design->entity_type) && !empty($designer_design->entity_type) && ($designer_design->entity_type == 'order')){
                                        ?>
                                            <td data-title="Designer Remarks"><?php echo (isset($designer_design->description) && !empty($designer_design->description)) ? $designer_design->description: ((isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? $designer_design->reason : 'NO REASON'); ?></td>
                                        <?php
                                          }else{
                                        ?>
                                            <td data-title="Designer Remarks"></td>
                                        <?php
                                          }
                                        ?>
                                        <td data-title="Designer File" class="thumbnail">

                                          <?php
                                            if(!empty($designer_design->path)){
                                              $file_name = $designer_design->path;
                                              $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                              // echo $extension;
                                              $get_dropbox_data = $this->CommonModel->create_shared_link($designer_design->path);
                                              if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                  $product_url = $get_dropbox_data['view_url'];
                                                  if(isset($designer_design->approval_status) && ($designer_design->approval_status == "Approved") || ($designer_design->approval_status == "approved")){
                                                    $image_urls[] = $get_dropbox_data['view_url'];
                                                  }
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
                                                  $product_url = base_url().$designer_design->path;
                                                  if(isset($designer_design->approval_status) && ($designer_design->approval_status == "Approved") || ($designer_design->approval_status == "approved")){
                                                    $image_urls[] = base_url().$designer_design->path;
                                                  }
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
                                              //if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                          ?>
                                          <!-- <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-light btn-sm mt-2 border-light" style="min-width: 110px;text-align: center;">
                                            <i class="fa fa-download align-bottom me-1"></i> Download </a> -->
                                            <?php
                                                //}else{
                                            ?>
                                            <!-- <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($designer_design->path);?>&file=<?php echo base64_encode($designer_design->path) ;?>" class="btn btn-light btn-sm mt-2 border-light" style="min-width: 110px;text-align: center;">
                                              <i class="fa fa-download align-bottom me-1"></i> Download </a> -->
                                              <?php
                                                  //}
                                                }

                                                // else{
                                                //   echo "NO IMAGE / No ATTACHMENT";
                                                // }

                                                if(isset($designer_design->attachment_link) && !empty($designer_design->attachment_link)){
                                                   if(!empty($designer_design->path)){
                                                      echo "<hr style='opacity: 1;color: #ebebeb;'>";
                                                   }

                                                    echo '<a href="'.$this->CommonModel->fix_url($designer_design->attachment_link).'" target="_blank" style="color: #4bafe1;  background-color: rgba(75,175,225,.1);">Click here to download file</a>';
                                                }
                                              ?>
                                              <?php //echo $product_url; ?>
                                              <?php 
                                                $design_existing =  $this->CustomerModel->check_is_product_created($designer_design->id);
                                                $order_existing = $this->CustomerModel->check_is_order_product_created($order_details->id);
                                                // if (!$design_existing || !$order_existing) {
                                                if (!$design_existing && !$order_existing) {
                                              ?>
                                                  <button
                                                      type="button"
                                                      class="btn btn-success create-shopify-product"
                                                      data-design-id="<?php echo $designer_design->id; ?>"
                                                      data-design-name="<?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>"
                                                      data-product-url="<?php echo $product_url; ?>"
                                                  >
                                                      Create Product in Shopify
                                                  </button>
                                              <?php
                                                }

                                                if($design_existing){
                                                  if(isset($design_existing->shopify_product_url) && !empty($design_existing->shopify_product_url)){
                                              ?>
                                                    <a
                                                        href="<?php echo $design_existing->shopify_product_url; ?>"
                                                        class="btn btn-sm btn-success" 
                                                        target="_blank"
                                                    >
                                                        Edit / View Product in Shopify
                                                    </a>
                                                <?php

                                                  }
                                                }
                                              ?>
                                        </td>
                                        <td data-title="Customer Comments" class="comments"> <?php echo (isset($designer_design) && isset($designer_design->reason) && !empty($designer_design->reason)) ? 'Customer Decline Reason: '.wordwrap($designer_design->reason,50,"<br>\n") : 'NO DESCRIPTION'; ?><br><?php echo (isset($designer_design) && isset($designer_design->withdraw_reason) && !empty($designer_design->withdraw_reason)) ? 'Withdraw Reason: '.wordwrap($designer_design->withdraw_reason,50,"<br>\n") : ''; ?> </td>
                                        <td data-title="Customer File" class="thumbnail">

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
                                        <td data-title="Status">
                                          <p><?php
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
                                          ?></p>
                                        </td>
                                        <td data-title="Updated On">
                                          <p><?php echo (isset($designer_design) && isset($designer_design->date) && !empty($designer_design->date)) ? date("m-d-Y", strtotime($designer_design->date)) : ''; ?></p>
                                        </td>
                                        <!-- <td data-title="Action">
                                          <div class="hstack gap-2 justify-content-center">
                                            <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#exampleModal">
                                              <i class="ri-check align-bottom me-1"></i> Decline </button>
                                            <button type="button" class="btn btn-sm btn-primary" data-toggle="modal" data-target="#exampleModal">Approve</button>
                                          </div>
                                        </td> -->
                                      </tr>
                                      <?php
                                        }

                                        // echo "<pre>";
                                        // print_r($image_urls);
                                        // echo "</pre>";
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
                                      <div class="table-responsive">
                                        <table class="table cart-table">
                                          <tbody>
                                            <?php
                                              foreach ($printable_file as $key => $print_file) {
                                            ?>
                                              <tr>
                                                <td class="thumbnail">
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
                                                              <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="show-img" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                  <?php
                                                          }else{
                                                  ?>
                                                              <img src="<?php echo base_url(); ?>assets/file.png" alt="" >
                                                  <?php
                                                          }
                                                      }else{
                                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                  ?>
                                                              <img src="<?php echo base_url().$print_file->path; ?>" alt="" class="show-img" data-path="<?php echo base_url().$print_file->path; ?>">
                                                  <?php
                                                          }else{
                                                  ?>
                                                              <img src="<?php echo base_url(); ?>assets/file.png" alt="">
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
                                                </td>
                                                <td class="comments">
                                                  <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?>
                                                </td>
                                                <td data-title="action">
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
                              if(!empty($additional_printable_file)){
                            ?>
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="card-title fw-semibold mb-0">Additional Printable(Final) file</h6>
                                    </div>
                                    <div class="card-body">
                                      <div class="table-responsive">
                                        <table class="table cart-table">
                                          <tbody>
                                            <?php
                                              foreach ($additional_printable_file as $key => $print_file) {
                                            ?>
                                              <tr>
                                                <td class="thumbnail">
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
                                                              <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" class="show-img" data-path="<?php echo $get_dropbox_data['view_url']; ?>">
                                                  <?php
                                                          }else{
                                                  ?>
                                                              <img src="<?php echo base_url(); ?>assets/file.png" alt="" >
                                                  <?php
                                                          }
                                                      }else{
                                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                  ?>
                                                              <img src="<?php echo base_url().$print_file->path; ?>" alt="" class="show-img" data-path="<?php echo base_url().$print_file->path; ?>">
                                                  <?php
                                                          }else{
                                                  ?>
                                                              <img src="<?php echo base_url(); ?>assets/file.png" alt="">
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
                                                </td>
                                                <td class="comments">
                                                  <?php echo (isset($print_file) && isset($print_file->description) && !empty($print_file->description)) ? $print_file->description : 'NO DESCRIPTION'; ?>
                                                </td>
                                                <td data-title="action">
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
                            <div class="card">
                              <div class="card-body">
                                <div class="row">
                                        <div class="col-md-8">
                                          <h4 class="mb-3 text-left">Is it ok to use AI tool? : <?php echo ((isset($order_details->ai_tool) && !empty($order_details->ai_tool) && ($order_details->ai_tool == 1)) ? 'Yes' : 'No'); ?></h4>
                                        </div>
                                      </div>
                              </div>
                            </div>
                            <?php
                              if($order_details->stage_status == 'cancelled'){
                              }else{
                            ?>
                            <div class="card"  id="comments">
                              <div class="card-header">
                                <h6 class="card-title fw-semibold mb-0">Notes</h6>
                              </div>
                              <div class="card-body">
                              <?php
                                if($order_details->stage_status == 'completed'){
                                }else{
                              ?>
                                <form class="mt-4 notes_form_validate" method="post" action="<?php echo base_url(); ?>welcome/manage_notes" enctype="multipart/form-data">

                                  <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                                  <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                  <input type="hidden" name="order_user_id" value="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>">
                                  <input type="hidden" name="added_by_type" value="customer">
                                  <input type="hidden" name="assign_person" value="<?php echo ((isset($order_details->assigned_by) && !empty($order_details->assigned_by)) ? $order_details->assigned_by : ''); ?>">

                                  <div class="row g-3">
                                    <div class="col-12 form-group">
                                      <label for="exampleFormControlTextarea1" class="form-label text-body">Enter Notes</label>
                                      <textarea class="form-control bg-light border-light" name="notes" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your Notes..."></textarea>
                                    </div>


                                  
                                    <div class="footer__chekbox">
                                      <label> Do you want to add attachments?</label>
                                      <input  type="checkbox" id="formCheck1" name="add_attchment" value="yes">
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

                                    <div class="col-12 text-end">
                                      <!-- <button type="button" class="btn btn-ghost-secondary btn-icon waves-effect me-1">
                                        <i class="ri-attachment-line fs-16"></i>
                                      </button> -->
                                      <button type="submit" class="btn btn-success" id="send_comments">Save Notes</button>
                                    </div>
                                  </div>
                                </form>
                              <?php
                                }
                              ?>

                                <div class=" mb-2">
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
                                                      <h5 class="fs-13"><?php echo $name; ?> <?php echo (isset($note) && isset($note->added_by_entity_type) && !empty($note->added_by_entity_type) && ($note->added_by_entity_type != 'customer')) ? '(' .ucwords($note->added_by_entity_type). ')' : ''; ?> <small class="text-muted ms-2"><?php echo (isset($note) && isset($note->date_added) && !empty($note->date_added)) ? date("m-d-Y", strtotime($note->date_added)) : ''; ?></small></h5>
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
                                                      <p>Added To: <?php echo $added_to_name; ?> <?php echo ((isset($group_name) && !empty($group_name) && ($group_name != 'Customer')) ? '(' .$group_name. ')' : ' N / A') ; ?></p>

                                                  </div>
                                              </div>
                                  <?php
                                          }
                                      }
                                  ?>
                                </div>
                              </div>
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
                              if($order_details->stage_status == 'completed' && (!$get_review)){
                            ?>
                            <div class="card"  id="reviews">
                              <div class="card-header">
                                <h6 class="card-title fw-semibold mb-0">Write a Review</h6>
                              </div>
                              <div class="card-body">
                                <form class="mt-4 review_form_validate" method="post" action="<?php echo base_url(); ?>customer/review" enctype="multipart/form-data">

                                  <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                                  <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>">
                                  <input type="hidden" name="order_user_id" value="<?php echo ((isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : ''); ?>">
                                  <input type="hidden" name="added_by_type" value="customer">

                                  <div class="row g-3">
                                    <?php
                                      if($get_review_questions){
                                        foreach ($get_review_questions as $key => $que) {
                                          $answers = array();
                                          $answers = $this->CommonModel->get_review_question_answers($que->id);
                                    ?>
                                          <div class="col-12 form-group">
                                            <input class="review_count" type="hidden" value="0">
                                            <input type="hidden" name="question[]" value="<?php echo $que->id; ?>">
                                            <label for="exampleFormControlTextarea1" class="form-label text-body">
                                              <h6 class="pt-4">
                                              <?php
                                                echo (isset($que->question) && !empty($que->question)) ? $que->question : '';
                                               ?>
                                             </h4>
                                            </label>
                                            <?php
                                            if($answers){
                                              ?>
                                              <div class="row pt-1">
                                            <?php
                                                foreach ($answers as $index => $ans) {
                                            ?>

                                            <div class="col-md-2">
                                                <div class="options">
                                                    <label class="option">
                                                      <?php echo (isset($ans->answer) && !empty($ans->answer)) ? $ans->answer : ''; ?>
                                                        <input class="review_radio" type="radio" name="answer<?php echo $key; ?>" value="<?php echo $ans->id; ?>">
                                                        <span class="checkmark"></span>
                                                    </label>
                                                </div>
                                            </div>
                                                  <!-- <label class="radio-inline">
                                                    <input class="review_radio" type="radio" name="answer<?php //echo $key; ?>" value="<?php //echo $ans->id; ?>">
                                                    <?php //echo (isset($ans->answer) && !empty($ans->answer)) ? $ans->answer : ''; ?>
                                                  </label> -->
                                            <?php
                                                }
                                            ?>
                                              </div>
                                            <?php
                                              }
                                            ?>



                                          </div>
                                    <?php
                                        }
                                      }
                                     ?>

                                     <div class="col-12 pt-4 form-group">
                                        <label  class="form-label text-body">Leave a Comments</label>
                                        <textarea name="comments" class="form-control bg-light border-light" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your comment..."></textarea>
                                    </div>

                                    <div class="col-md-2 mt-md-0 mt-3 ">
                                      <input class="star_value" name="star_value" type="hidden" value="0">
                                      <div class="rating form-group">
                                        <input class="form-control star_rate" type="radio" name="rating" value="5" id="5"><label for="5">?</label>
                                        <input class="form-control star_rate" type="radio" name="rating" value="4" id="4"><label for="4">?</label>
                                        <input class="form-control star_rate" type="radio" name="rating" value="3" id="3"><label for="3">?</label>
                                        <input class="form-control star_rate" type="radio" name="rating" value="2" id="2"><label for="2">?</label>
                                        <input class="form-control star_rate" type="radio" name="rating" value="1" id="1"><label for="1">?</label>
                                      </div>
                                    </div>


                                    <div class="col-12 text-end">
                                      <!-- <button type="button" class="btn btn-ghost-secondary btn-icon waves-effect me-1">
                                        <i class="ri-attachment-line fs-16"></i>
                                      </button> -->
                                      <button class="btn btn-success" id="send_review">Post Review</button>
                                    </div>
                                  </div>
                                </form>


                              </div>
                            </div>
                            <?php
                              }
                            ?>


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

    <!-- Shopify Loader -->
<div id="shopifyFormLoader">
    <div class="shopify-loader-overlay">
        <div class="shopify-loader-box">
            <div class="spinner-border text-primary" role="status">
                <span class="sr-only">Loading...</span>
            </div>

            <div class="mt-2">
                Creating product in Shopify...
            </div>

            <small>
                Please wait, do not close this window.
            </small>
        </div>
    </div>
</div>

    <div class="modal fade" id="shopifyProductModal" tabindex="-1" role="dialog"
     aria-labelledby="shopifyProductModalLabel" aria-hidden="true" data-backdrop="static" data-keyboard="false">

    <div class="modal-dialog modal-lg" role="document">

        <div class="modal-content">

          <!-- <div id="shopifyFormLoader" style="display:none;">
              <div class="shopify-loader-overlay">
                  <div class="shopify-loader-box">
                      <div class="spinner-border text-primary" role="status">
                          <span class="sr-only">Loading...</span>
                      </div>
                      <div class="mt-2">
                          Creating product in Shopify...
                      </div>
                      <small>Please wait, do not close this window.</small>
                  </div>
              </div>
          </div> -->

            <div class="modal-header">

                <h5 class="modal-title" id="shopifyProductModalLabel">
                    Create Product in Shopify
                </h5>

                <button type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>

            </div>

            <form method="post"
                  action="<?php echo base_url('shopify/create-product'); ?>"
                  id="shopifyProductForm"
                  novalidate>

                <div class="modal-body">


                  

                    <!-- Existing hidden fields -->

                    <input type="hidden"
                           name="design_id"
                           id="shopify_design_id">

                    <input type="hidden"
                           name="entity_type"
                           id="shopify_entity_type">

                    <input type="hidden"
                           name="product_url"
                           id="shopify_product_url">

                    <input type="hidden"
                           name="redirect_url"
                           value="<?php echo $redirect_url; ?>">

                    <input type="hidden"
                           name="image_urls"
                           id="image_urls">


                    <!-- Product Name -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">
                            Product Name
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="design_name"
                               id="shopify_product_title"
                               class="form-control"
                               required>

                        <div class="invalid-feedback">
                            Please enter a product name.
                        </div>

                    </div>


                    <!-- Product Description -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">
                            Product Description
                        </label>

                        <textarea name="description"
                                  id="shopify_product_description"
                                  class="form-control"
                                  rows="5"></textarea>

                    </div>

                    <!-- PRICE -->

                    <div class="form-group">

                        <label>
                            Price
                            <span class="text-danger">*</span>
                        </label>

                        <input type="number"
                               name="price"
                               id="shopify_product_price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               placeholder="Example: 100.00"
                               required>

                        <div class="invalid-feedback">
                            Please enter a price.
                        </div>

                    </div>


                    <!-- COMPARE AT PRICE -->

                    <div class="form-group">

                        <label>
                            Compare-at Price
                        </label>

                        <input type="number"
                               name="compare_at_price"
                               id="shopify_compare_at_price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               placeholder="Example: 150.00">

                        <small class="form-text text-muted">
                            Original price shown before the discounted price.
                        </small>

                    </div>

                    <div class="form-group">
                        <label for="shopify_quantity">Quantity</label>
                        <input
                            type="number"
                            class="form-control"
                            name="quantity"
                            id="shopify_quantity"
                            min="1"
                            value="1"
                            required
                        >
                    </div>


                    <!-- PRODUCT OPTIONS -->

                    <hr>

                    <h5 class="mt-3">
                        Product Options
                    </h5>


                    <!-- SIZE -->

                    <div class="form-group">

                        <label>
                            Sizes
                        </label>

                        <input type="text"
                               id="shopify_sizes"
                               class="form-control"
                               placeholder="Example: S, M, L, XL">

                        <small class="form-text text-muted">
                            Enter sizes separated by commas.
                        </small>

                    </div>


                    <!-- COLOR -->

                    <div class="form-group">

                        <label>
                            Colors
                        </label>

                        <input type="text"
                               id="shopify_colors"
                               class="form-control"
                               placeholder="Example: Red, Blue, Black">

                        <small class="form-text text-muted">
                            Enter colors separated by commas.
                        </small>

                    </div>


                    <button type="button"
                            class="btn btn-sm btn-primary mb-3"
                            id="generateShopifyVariants">

                        Generate Variants

                    </button>


                    <!-- VARIANT TABLE -->

                    <div id="shopifyVariantSection"
                         style="display:none;">

                        <h5>
                            Variants
                        </h5>

                        <div class="table-responsive">

                            <table class="table table-bordered table-sm">

                                <thead>

                                    <tr>

                                        <th>
                                            Size
                                        </th>

                                        <th>
                                            Color
                                        </th>

                                        <th>
                                            Price
                                        </th>

                                        <th>Compare-at Price</th>
                                        <th>Quantity</th>

                                        <th>
                                            Discount (%)
                                        </th>

                                        <th>
                                            Final Price
                                        </th>

                                    </tr>

                                </thead>

                                <tbody id="shopifyVariantTableBody">
                                </tbody>

                            </table>

                        </div>

                    </div>


                    <!-- Hidden JSON containing variants -->

                    <input type="hidden"
                           name="variants"
                           id="shopify_variants">


                    <!-- SHIPPING -->

                    <!-- <hr>

                    <h5 class="mt-3">
                        Shipping
                    </h5>

                    <div class="form-group">

                        <label>
                            Shipping Price
                        </label>

                        <input type="number"
                               name="shipping_price"
                               id="shopify_shipping_price"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="0">

                        <small class="form-text text-muted">
                            Enter the shipping amount for this product.
                        </small>

                    </div> -->


                    <!-- Product Type -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">
                            Product Type
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="product_type"
                               id="shopify_product_type"
                               class="form-control"
                               required>

                        <div class="invalid-feedback">
                            Please enter a product type.
                        </div>

                    </div>


                    <!-- Vendor -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">
                            Vendor
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="vendor"
                               id="shopify_vendor"
                               class="form-control"
                               required>

                        <div class="invalid-feedback">
                            Please enter a vendor name.
                        </div>

                    </div>


                    <!-- STATUS -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">
                            Status
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status"
                                id="shopify_status"
                                class="form-control"
                                required>

                            <option value="">
                                Select Status
                            </option>

                            <option value="DRAFT">
                                Draft
                            </option>

                            <option value="ACTIVE">
                                Active
                            </option>

                        </select>

                        <div class="invalid-feedback">
                            Please select a product status.
                        </div>

                    </div>


                    <!-- PUBLISH -->

                    <div class="form-group">

                        <label style="margin-top: 1rem;">

                            <input type="checkbox"
                                   name="publish"
                                   value="1">

                            Publish product after creation

                        </label>

                    </div>

                </div>


                <div class="modal-footer">

                    <button type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                        Cancel

                    </button>

                    <button type="submit"
                            class="btn btn-success">

                        Create Product

                    </button>

                </div>

            </form>

        </div>

    </div>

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

    <div class="modal fade" id="request_additional_file_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form class="validate_request_additional_file_fields" method="post" id="brand_validate" action="<?php echo base_url(); ?>customer/request_additional_file" enctype="multipart/form-data">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Request for an Additional Final File</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>" class="form-control">
                        <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>" class="form-control">
                        
                        <div class="mb-3 form-group">
                            <label for="message-text" class="col-form-label">Message:</label>
                            <textarea class="form-control" id="message-text" name="message"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div  id="my-modal" class=" modal fade" aria-labelledby="my-modalLabel" aria-hidden="true" tabindex="-1" role="dialog">
       <div class="modal-dialog" data-dismiss="modal">
          <div class="modal-content"  >              
              <div class="modal-body" id="aapendimg">
                  
                  
              </div> 
          </div>
       </div>
    </div>
    <?php
        $this->load->view('customernew/includes/foot');
        $is_comments_view_enabled = $this->input->get('comments');
        $is_review_view_enabled = $this->input->get('reviews');
    ?>
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

    <script type="text/javascript">
      $(document).on('click', '#shopifyProductModal .close, #shopifyProductModal .btn-secondary', function () {

          $('#shopifyProductModal').modal('hide');

      });

      $(document).on('click', '#generateShopifyVariants', function () {

    var sizeValue = $('#shopify_sizes').val().trim();
    var colorValue = $('#shopify_colors').val().trim();

    var price = parseFloat($('#shopify_product_price').val()) || 0;
    var compareAtPrice = parseFloat(
        $('#shopify_compare_at_price').val()
    ) || 0;
    var quantity = parseInt($('#shopify_quantity').val(), 10) || 1;

    var sizes = [];
    var colors = [];

    if (sizeValue !== '') {

        // sizes = sizeValue.split(',').map(function (value) {
        //     return value.trim();
        // }).filter(function (value) {
        //     return value !== '';
        // });

      sizes = [...new Set(
          sizeValue.split(',').map(function (value) {
              return value.trim();
          }).filter(function (value) {
              return value !== '';
          })
      )];

    }

    if (colorValue !== '') {

        // colors = colorValue.split(',').map(function (value) {
        //     return value.trim();
        // }).filter(function (value) {
        //     return value !== '';
        // });

      colors = [...new Set(
          colorValue.split(',').map(function (value) {
              return value.trim();
          }).filter(function (value) {
              return value !== '';
          })
      )];

    }


    /*
     * If no size is entered,
     * create one empty size.
     */
    if (sizes.length === 0) {
        sizes = [''];
    }


    /*
     * If no color is entered,
     * create one empty color.
     */
    if (colors.length === 0) {
        colors = [''];
    }


    var html = '';

    var variantIndex = 0;


    sizes.forEach(function (size) {

        colors.forEach(function (color) {

            html += '<tr>';

            html += '<td>' +
                $('<div>').text(size).html() +
                '</td>';

            html += '<td>' +
                $('<div>').text(color).html() +
                '</td>';

            html += '<td>';

            html += '<input type="number" ' +
                'class="form-control variant-price" ' +
                'data-index="' + variantIndex + '" ' +
                'value="' + price.toFixed(2) + '" ' +
                'step="0.01" ' +
                'min="0" ' +
                'placeholder="Price">';

            html += '</td>';

            html += '<td>';

            html += '<input type="number" ' +
                'class="form-control variant-compare-at-price" ' +
                'data-index="' + variantIndex + '" ' +
                'value="' + (
                    compareAtPrice > 0
                        ? compareAtPrice.toFixed(2)
                        : ''
                ) + '" ' +
                'step="0.01" ' +
                'min="0" ' +
                'placeholder="Compare-at Price">';

            html += '</td>';

            html += '<td>';

            html += '<input type="number" ' +
                'class="form-control quantity" ' +
                'data-index="' + variantIndex + '" ' +
                'value="' + quantity + '" ' +
                'step="0.01" ' +
                'min="0" ' +
                'placeholder="quantity">';

            html += '</td>';

            html += '<td>';



            html += '<input type="number" ' +
                'class="form-control variant-discount" ' +
                'data-index="' + variantIndex + '" ' +
                'step="0.01" ' +
                'min="0" ' +
                'max="100" ' +
                'value="0" ' +
                'placeholder="%">';

            html += '</td>';

            html += '<td>';

            html += '<input type="text" ' +
                'class="form-control variant-final-price" ' +
                'data-index="' + variantIndex + '" ' +
                'value="' + price.toFixed(2) + '" ' +
                'readonly>';

            html += '</td>';

            html += '</tr>';

            variantIndex++;

        });

    });


    $('#shopifyVariantTableBody').html(html);

    $('#shopifyVariantSection').show();

});

      $(document).on(
    'input',
    '.variant-price, .variant-discount',
    function () {

        var index = $(this).data('index');

        var price = parseFloat(
            $('.variant-price[data-index="' + index + '"]').val()
        ) || 0;

        var discount = parseFloat(
            $('.variant-discount[data-index="' + index + '"]').val()
        ) || 0;


        var finalPrice =
            price - ((price * discount) / 100);


        $('.variant-final-price[data-index="' + index + '"]')
            .val(finalPrice.toFixed(2));

});

      $(document).on('click', '.create-shopify-product2', function () {

          var designId = $(this).data('design-id');
          var designName = $(this).data('design-name');
          var productUrl = $(this).data('product-url');

          $('#shopify_design_id').val(designId);

          $('#shopify_product_title').val(designName);

          $('#shopify_product_url').val(productUrl);

          $('#shopify_product_description').val('');

          $('#shopifyProductModal').modal('show');

      });


      $(document).on('click', '.create-shopify-productold', function () {

          var designId = $(this).data('design-id');
          var entity_type = 'design';
          var designName = $(this).data('design-name');
          var productUrl = $(this).data('product-url');

          // Reset validation
          $('#shopifyProductForm').removeClass('was-validated');

          // Set hidden/design values
          $('#shopify_design_id').val(designId);

          $('#shopify_entity_type').val(entity_type);

          $('#shopify_product_title').val(designName);

          $('#shopify_product_url').val(productUrl);

          $('#shopify_product_description').val('');

          // Optional defaults
          $('#shopify_product_price').val('');
          $('#shopify_compare_at_price').val('');
          $('#shopify_product_type').val('');
          $('#shopify_vendor').val('');
          $('#shopify_status').val('DRAFT');

          $('#shopifyProductModal').modal({
              backdrop: 'static',
              keyboard: false
          });

          $('#shopifyProductModal').modal('show');

      });


      $(document).on('click', '.create-shopify-product-using-orderold', function () {

          var designId = $(this).data('order-id');
          var entity_type = 'order';
          var designName = $(this).data('design-name');
          // var productUrl = $(this).data('product-url');
          var imageUrls = <?php echo json_encode($image_urls); ?>;

          $('#image_urls').val(JSON.stringify(imageUrls));

          // Reset validation
          $('#shopifyProductForm').removeClass('was-validated');

          // Set hidden/design values
          $('#shopify_design_id').val(designId);

          $('#shopify_entity_type').val(entity_type);

          $('#shopify_product_title').val(designName);

          // $('#shopify_product_url').val(productUrl);

          $('#shopify_product_description').val('');

          // Optional defaults
          $('#shopify_product_price').val('');
          $('#shopify_compare_at_price').val('');
          $('#shopify_product_type').val('');
          $('#shopify_vendor').val('');
          $('#shopify_status').val('DRAFT');


          $('#shopifyProductModal').modal({
              backdrop: 'static',
              keyboard: false
          });

          $('#shopifyProductModal').modal('show');

      });

      $(document).on('click', '.create-shopify-product', function (e) {

          e.preventDefault();

          var designId   = $(this).data('design-id');
          var entityType = 'design';
          var designName = $(this).data('design-name');
          var productUrl = $(this).data('product-url');
          var oId = "<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>";

          var url = "<?php echo base_url('customer/create_product_page'); ?>";

          url += '?design_id=' + encodeURIComponent(designId);
          url += '&entity_type=' + encodeURIComponent(entityType);
          url += '&design_name=' + encodeURIComponent(designName);
          url += '&product_url=' + encodeURIComponent(productUrl);
          url += '&oid=' + encodeURIComponent(oId);

          window.location.href = url;
      });

      $(document).on('click', '.create-shopify-product-using-order', function (e) {

          e.preventDefault();

          var orderId    = $(this).data('order-id');
          var entityType = 'order';
          var designName = $(this).data('design-name');

          var imageUrls = <?php echo json_encode($image_urls); ?>;

          var oId = "<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : ''); ?>";

          var url = "<?php echo base_url('customer/create_product_page'); ?>";

          url += '?design_id=' + encodeURIComponent(orderId);
          url += '&entity_type=' + encodeURIComponent(entityType);
          url += '&design_name=' + encodeURIComponent(designName);

          // Pass images
          url += '&image_urls=' + encodeURIComponent(JSON.stringify(imageUrls));
          url += '&oid=' + encodeURIComponent(oId);

          window.location.href = url;
      });

      $('#shopifyProductForm').on('submit', function (event) {

        var form = this;

        if (form.checkValidity() === false) {

            event.preventDefault();
            event.stopPropagation();

            $(form).addClass('was-validated');

            return false;

        }

        $(form).addClass('was-validated');

        // Collect variants

        var variants = [];

        $('#shopifyVariantTableBody tr').each(function (index) {

            var size = $(this).find('td:eq(0)').text().trim();

            var color = $(this).find('td:eq(1)').text().trim();

            var price = $(this)
                .find('.variant-price')
                .val();

            var compareAtPrice = $(this)
                .find('.variant-compare-at-price')
                .val();

            var discount = $(this)
                .find('.variant-discount')
                .val();

            var finalPrice = $(this)
                .find('.variant-final-price')
                .val();

             var quantity = $(this)
                .find('.quantity')
                .val();


            variants.push({

                size: size,

                color: color,

                price: price,

                compare_at_price: compareAtPrice,
                quantity: quantity,

                discount: discount,

                final_price: finalPrice

            });

        });


        // Make sure at least one variant exists
        if (variants.length === 0) {

            event.preventDefault();

            alert('Please generate at least one product variant.');

            return false;
        }


        // Put variants JSON into hidden field

        $('#shopify_variants').val(
          JSON.stringify(variants)
        );


        


        $('#shopifyFormLoader').show();
        // $('#shopifyFormLoader').css("display", "block");

        $('#createShopifyProductBtn')
            .prop('disabled', true)
            .html('<span class="spinner-border spinner-border-sm"></span> Creating...');

            // Form submits normally


          });


      // $('#shopifyProductForm').on('submit', function () {

      //     $('#shopifyFormLoader').show();
      //     $('#shopifyFormLoader').css("display", "block");

      //     $('#createShopifyProductBtn')
      //         .prop('disabled', true)
      //         .html('<span class="spinner-border spinner-border-sm"></span> Creating...');

      // });


      // $(document).on('submit', '#shopifyProductForm', function (event) {

      //     var form = this;

      //     if (form.checkValidity() === false) {

      //         event.preventDefault();
      //         event.stopPropagation();

      //     }

      //     $(form).addClass('was-validated');

      // });
      
      $(document).on('click', '.create-shopify-product1', function () {

    var button = $(this);
    var designId = button.data('design-id');
    var designName = button.data('design-name');
    var productUrl = button.data('product-url');

    swal({
        title: "Are you sure?",
        text: "You want to create this product in Shopify?",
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
            button.prop('disabled', true);
            button.text('Creating...');

            $.ajax({
                url: "<?php echo site_url('shopify/create-product'); ?>",
                type: "POST",
                dataType: "json",
                data: {
                    design_id: designId,
                    design_name: designName,
                    product_url: productUrl
                },
                success: function (response) {

                    if (response.status) {

                        // alert(response.message);
                       swal({
                           title: "Success!",
                           text: response.message,
                           icon: "success",
                           button: "Ok!",
                        });

                        if (response.product_url) {
                            window.open(
                                response.product_url,
                                '_blank'
                            );
                        }

                    } else {
                        // alert(response.message);
                      swal({
                         title: "Success!",
                         text: response.message,
                         icon: "success",
                         button: "Ok!",
                      });
                    }
                },
                error: function () {
                    // alert('Unable to create Shopify product.');
                  swal({
                     title: "Warning!",
                     text: "Unable to create Shopify product",
                     icon: "warning",
                     button: "Ok!",
                  });
                },
                complete: function () {
                    button.prop('disabled', false);
                    button.text('Create Product in Shopify');
                }
            });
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

    // if (!confirm('Create this product in Shopify?')) {
    //     return;
    // }

    // button.prop('disabled', true);
    // button.text('Creating...');

    // $.ajax({
    //     url: "<?php echo site_url('shopify/create-product'); ?>",
    //     type: "POST",
    //     dataType: "json",
    //     data: {
    //         design_id: designId,
    //         design_name: designName
    //     },
    //     success: function (response) {

    //         if (response.status) {

    //             // alert(response.message);
    //            swal({
    //                title: "Success!",
    //                text: response.message,
    //                icon: "success",
    //                button: "Ok!",
    //             });

    //             if (response.product_url) {
    //                 window.open(
    //                     response.product_url,
    //                     '_blank'
    //                 );
    //             }

    //         } else {
    //             // alert(response.message);
    //           swal({
    //              title: "Success!",
    //              text: response.message,
    //              icon: "success",
    //              button: "Ok!",
    //           });
    //         }
    //     },
    //     error: function () {
    //         // alert('Unable to create Shopify product.');
    //       swal({
    //          title: "Warning!",
    //          text: "Unable to create Shopify product",
    //          icon: "warning",
    //          button: "Ok!",
    //       });
    //     },
    //     complete: function () {
    //         button.prop('disabled', false);
    //         button.text('Create Product in Shopify');
    //     }
    // });

});
    </script>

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

    $(document).ready(function () {
      var is_comments_view_enabled = "<?php echo $is_comments_view_enabled; ?>";
      var is_review_view_enabled = "<?php echo $is_review_view_enabled; ?>";
      if(is_comments_view_enabled == 1){
        // Handler for .ready() called.
        $('html, body').animate({
            scrollTop: $('#comments').offset().top
        }, 200);
      }

      if(is_review_view_enabled == 1){
        // Handler for .ready() called.
        $('html, body').animate({
            scrollTop: $('#review_overview').offset().top
        }, 200);
      }

    });


    $(document).on('click','.review_radio',function(){
      var element = $(this);
      var count_val = element.parent().parent().parent().parent().parent().find('.review_count').val();
      if($(this).prop("checked") == true){
        element.parent().parent().parent().parent().parent().find('.review_count').val(parseInt(count_val) + 1);
      }else{
        element.parent().parent().parent().parent().parent().find('.review_count').val(parseInt(count_val) - 1);
      }
    });

    $(document).on('click','.star_rate',function(){
      var element = $(this);
      var element_val = $(this).val();
      // alert(element_val);
      // if($(this).prop("checked") == true){
        $('.star_value').val(element_val);
      // }
    });

    function getAllIndexes(arr, val) {
        var indexes = [], i = -1;
        while ((i = arr.indexOf(val, i+1)) != -1){
            // indexes.push(i);
            indexes.push(i+1);
        }
        return indexes;
    }

    $(document).on('click','#send_review',function(e){
      // e.preventDefault();
      var bootstrapValidator = $('.review_form_validate').data('bootstrapValidator');
      var star_value = $('.star_value').val();
      if(bootstrapValidator.isValid()){
        var no_select_answer = new Array();
        $(".review_count").each(function() {
            // alert($(this).val());
            var arrval = $(this).val();
            var finalvalue = 'nope';
            if(arrval > 0){
              finalvalue = arrval;
            }
            no_select_answer.push(finalvalue);
        });

        if(jQuery.inArray("nope", no_select_answer) != -1) {
          var indexes = getAllIndexes(no_select_answer, "nope");
            swal({
                   title: "Warning!",
                   text: "You missed to select answer in Review Question "+indexes+". Please select and try again",
                   icon: "warning",
                   button: "Ok!",
                });
        }else if (typeof(star_value) != "undefined" && star_value !== null && (star_value < 1)) {
          swal({
                 title: "Warning!",
                 text: "You missed to give us star. Please select and try again",
                 icon: "warning",
                 button: "Ok!",
              });
        } else {
          $('.review_form_validate')[0].submit();
          $('#cover-spin').css("display", "block");
        }

      }

    });


    $('.review_form_validate').bootstrapValidator({
        message: 'This value is not valid',
        feedbackIcons: {
            valid: 'glyphicon glyphicon-ok',
            invalid: 'glyphicon glyphicon-remove',
            validating: 'glyphicon glyphicon-refresh'
        },
        fields: {
            comments: {
                validators: {
                    notEmpty: {
                        message: 'This field is required'
                    }
                }
            },
            rating: {
                validators: {
                    notEmpty: {
                        message: 'This field is required'
                    }
                }
            }
        }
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
      $(document).on('click',".request_additional_file", function () {
          var path = $(this).attr("data-path");
          swal({
              title: "Are you sure?",
              text: "You want to request an Additional Final File!",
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
                  $("#request_additional_file_modal").modal('show');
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

      $('.validate_request_additional_file_fields').bootstrapValidator({
          message: 'This value is not valid',

          fields: {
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
