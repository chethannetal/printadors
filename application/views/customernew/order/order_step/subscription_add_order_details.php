<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Dashboard | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/new_project.css">
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">

    <!-- Start of date picker style -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- End of date picker style -->


    <style>
      @media only screen and (max-width: 767px){
        .faq__area-6 .line {
            padding-top: 25px;
        }
      }
      #more {
        display: none;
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
          top: 39% !important;
          left: 41% !important;
          font-weight: bold;
          font-size: 20px;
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
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <!-- FAQ area start -->
          <section class="faq__area-6">
            <div class="container g-0 line pt-50 pb-50">
              <div class="line-3"></div>
              <div class="container-fluid">
                <div class="row justify-content-center">
                  <div class="col-md-12 text-center p-0 mt-3 mb-2">
                    <div class="card px-0 pt-4 pb-0 mt-3 mb-3">
                      <h2 id="heading">Post a new Project</h2>
                      <p>Please fill out all form fields to continue to the next step</p>
                      <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <h2 class="fs-title" style="padding-right: 30px;">
                          <?php
                          $customer_details = $this->CustomerModel->get_customer_details();
                          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                        ?>
                          <a href="<?php echo base_url(); ?>customer/pending_orders" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a>
                        <?php
                          }else{
                        ?>
                          <a href="<?php echo base_url(); ?>customer/quotation" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right"><i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Quotation List </a>
                        <?php
                          }
                        ?>
                        </h2>
                      </div>
                      <div id="cover-spin">
                          <div class="loader_content">
                              <p>Please wait we are processing!...</p>
                          </div>
                      </div>
                      <form id="msform" class="validate_fields" action="<?php echo base_url(); ?>customer/add_order_details" method="post" enctype="multipart/form-data">
                        <!-- progressbar -->
                        <?php
                          $order_temporary_id = $this->input->get('id');
                          $order_details = $this->CommonModel->get_order_temporary_data($order_temporary_id);
                        ?>
                        <input type="hidden" name="order_temporary_id" value="<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>">
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="width: 50%"></div>
                        </div>
                        <br>
                        <!-- fieldsets -->
                        <fieldset>
                          <div class="form-card">
                            <div class="row">
                              <div class="col-sm-12 col-lg-12">
                                <div class="row">
                                  <div class="col-sm-8 col-lg-8 col-xs-12">
                                    <h2 class="fs-title">Project Line Items:
                                      
                                    </h2>
                                  </div>
                                  <div class="col-sm-4 col-lg-4 col-xs-12">
                                    <a class=" btn btn-md btn-primary m-b-10 p-l-5 new_order_submit" style="float: right;margin-left:2px"> Next<i class="fa fa-angle-right t-plus-1 text-white fa-fw fa-lg"></i></a>  
                                    <a href="<?php echo base_url(); ?>customer/choose_category?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class=" btn btn-md btn-dark m-b-10 p-l-5 " style="float: right;margin-left:2px"><i class="fa fa-angle-left t-plus-1 text-white fa-fw fa-lg"></i> Previous</a>
                                  </div>
                                </div>
                              </div>
                              <div class="col-sm-12">
                                <a href="#" class="ml-auto">why do we need this? <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Provide a detailed order description to help us understand your vision and requirements for the project. Include information such as design preferences, color schemes, target audience, and any specific elements or details you'd like to incorporate. " ></span></a>
                                <p>Briefly describe the scope, objectives, and key details of the project. Include any specific requirements, preferences, or creative elements that should be considered.<span id="dots">...</span><span id="more"> Specify the desired format and type of the final output file (e.g., JPEG, PNG, PDF). Provide any additional details related to resolution, dimensions, or other technical specifications. Indicate whether this project is a rush order that requires expedited processing by checking on checkbox for the client or project manager to confirm the urgency of the order. Any additional information or special instructions that are pertinent to this specific project line item.If there are reference materials, inspiration, or branding guidelines, please attach them here.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a></p>
                              </div>
                            </div>
                            <div class="invoice">
                              <!-- begin invoice-company -->
                              <!-- end invoice-header -->
                              <div class="row">
                                <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                                <?php
                                  $sub_total = 0;
                                  $total = 0;
                                  $temporary_order_details = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
                                  if($temporary_order_details){
                                    $row = 1;
                                    foreach ($temporary_order_details as $details) {
                                      $sub_category_details = $this->CommonModel->get_sub_category_details($details->sub_category);
                                      $category_details = $this->CommonModel->get_category_details($details->category);
                                ?>
                                      <div class="lineitem mt-3">
                                        <h6 class="text-end about-sub-right">Line Item #<span class="lineitem_val"><?php echo $row; ?></h6>
                                        <div class="section_wrapper ">
                                          <h4 class="react_border">
                                            <span class="lineitem_val"><?php echo $row; ?></span>
                                          </h4>
                                        </div>
                                        <h6 class="text-end about-sub-right"><a href="javascript:void(0);" class="btn btn-sm btn-danger delete_line_item" data-id="<?php echo ((isset($details->id) && !empty($details->id)) ? $details->id : ''); ?>">Delete Line Item</a></h6>
                                        <div class="job__detail-wrapper">
                                          <h3>Line Item #<span class="lineitem_val"><?php echo $row; ?></span> - <?php echo ((isset($details->order_name) && !empty($details->order_name)) ? $details->order_name : ''); ?> - <?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?> </h3>
                                          <input type="hidden" name="order_details_id[]" value="<?php echo ((isset($details->id) && !empty($details->id)) ? $details->id : ''); ?>">
                                          <div class="row">
                                            <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-9">
                                              <div class="wrapper">
                                                <div class="bg-white" id="upper-section">
                                                  <div class="contact__form">
                                                    <div class="row ">
                                                      <div class="col-sm-6 col-lg-6 desired_output_file">
                                                        <p>Kindly choose the desired output file <span style="color:red"> * </span> <a href="#" class="ml-auto">
                                                            <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Your choice of output file format can significantly impact the usability and quality of your graphic design. Whether it's a high-resolution image for printing or a web-friendly format for online sharing, select the option that best suits your intended use. " ></span>
                                                            </a></p>
                                                        <select name="output_file<?php echo $row; ?>[]" class="bg-light desired_output_file_selection" multiple onchange="console.log(Array.from(this.selectedOptions).map(x=>x.value??x.text))" multiselect-hide-x="false">
                                                          <?php
                                                             $output_file_list = $this->CommonModel->get_data_list('output_file');
                                                             $selected_output_file  = (isset($details->output_file) && !empty($details->output_file)) ? (explode(', ', $details->output_file)) : '';
                                                             if($output_file_list){
                                                                foreach($output_file_list as $list){
                                                          ?>
                                                                <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($list->id) && !empty($list->id) && !empty($selected_output_file) && (in_array($list->id, $selected_output_file))) ? 'selected="selected"' : ''); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                                          <?php
                                                                }
                                                             }

                                                          ?>

                                                        </select>
                                                        <!-- <?php
                                                          $selected_output_file  = (isset($details->output_file) && !empty($details->output_file)) ? (explode(', ', $details->output_file)) : '';
                                                        ?>
                                                        <input class="desired_output_file_checkbox_count" type="hidden" value="<?php echo (isset($selected_output_file) && !empty($selected_output_file)) ? count($selected_output_file) : 0; ?>">
                                                        <div class="footer__chekbox" style="display: inline-block">

                                                        <?php
                                                           $output_file_list = $this->CommonModel->get_data_list('output_file');
                                                           $selected_output_file  = (isset($details->output_file) && !empty($details->output_file)) ? (explode(', ', $details->output_file)) : '';
                                                           if($output_file_list){
                                                              foreach($output_file_list as $list){
                                                        ?>
                                                                <input class="desired_output_file_checkbox" type="checkbox" id="check_box" name="output_file<?php echo $row; ?>[]" value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($list->id) && !empty($list->id) && !empty($selected_output_file) && (in_array($list->id, $selected_output_file))) ? 'checked="checked"' : ''); ?>>
                                                                <label><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></label>
                                                        <?php
                                                              }
                                                           }

                                                        ?>
                                                        </div> -->
                                                      </div>
                                                      <div class="col-sm-6 col-lg-6">
                                                        <div class="footer__chekbox">
                                                          <label>Is there a need for a quick turnaround on this order (Rush Order)? <a href="#" class="ml-auto">
                                                            <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Need your project completed urgently? Opt for our rush order service to expedite the process and meet tight deadlines. " ></span>
                                                            </a></label>
                                                          <input type="checkbox" class="make_rush_order" name="rush_order<?php echo $row; ?>" value="1" id="check_box" name="checkbox" <?php echo ((isset($details->is_rush_order) && !empty($details->is_rush_order)) ? 'checked="checked"' : '' ); ?>>
                                                        </div>
                                                      </div>
                                                      <div class="col-sm-12 col-lg-12">
                                                        <div class="row g-3">
                                                          <div class="col-xxl-3 col-xl-6 col-12 form-group" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                                            <input type="text" placeholder="Enter Width" name="width[]" onkeyup="this.value=removeheightwidthSpaces(this.value);" value="<?php echo ((isset($details->width) && !empty($details->width)) ? $details->width : ''); ?>">
                                                          </div>
                                                          <div class="col-xxl-3 col-xl-6 col-12 form-group" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                                            <input type="text" placeholder="Enter Height" name="height[]" onkeyup="this.value=removeheightwidthSpaces(this.value);" value="<?php echo ((isset($details->height) && !empty($details->height)) ? $details->height : ''); ?>">
                                                          </div>
                                                          <div class="col-sm-3" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                                            <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                                              <p>Size <span style="color:red"> * </span></p>
                                                              <select class="form-control form-select" name="sizes[]" title="Size">
                                                                 <option value="">Select Sizes In</option>
                                                                 <option value="inches" <?php echo ((isset($details->sizes) && !empty($details->sizes) && ($details->sizes == "inches")) ? "selected" : '' ); ?>>inches</option>
                                                                 <option value="mm" <?php echo ((isset($details->sizes) && !empty($details->sizes) && ($details->sizes == "mm")) ? "selected" : '' ); ?>>mm</option>
                                                                 <option value="feet" <?php echo ((isset($details->sizes) && !empty($details->sizes) && ($details->sizes == "feet")) ? "selected" : '' ); ?>>feet</option>
                                                              </select>
                                                            </div>
                                                          </div>
                                                          <div class="col-sm-3" <?php echo ((isset($sub_category_details->has_mediums) && !empty($sub_category_details->has_mediums)) ? '' : 'style="display: none"' ); ?>>
                                                            <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                                              <p>Medium <span style="color:red"> * </span></p>
                                                              <select class="form-control form-select" name="medium[]" title="Medium">
                                                                 <option value="">Select Medium</option>
                                                               <?php
                                                                  $medium_list = $this->CommonModel->get_data_list('medium');
                                                                  if($medium_list){
                                                                     foreach($medium_list as $list){
                                                               ?>
                                                                        <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($details->medium) && !empty($details->medium) && ($details->medium == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                                               <?php
                                                                     }
                                                                  }

                                                               ?>
                                                              </select>
                                                            </div>
                                                          </div>
                                                          <div class="col-sm-3" <?php echo ((isset($sub_category_details->has_style) && !empty($sub_category_details->has_style)) ? '' : 'style="display: none"' ); ?>>
                                                            <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                                              <p>Style <span style="color:red"> * </span></p>
                                                              <select class="form-control form-select" name="style[]" title="Style">
                                                                 <option value="">Select Style</option>
                                                               <?php
                                                                  $style_list = $this->CommonModel->get_data_list('style');
                                                                  if($style_list){
                                                                     foreach($style_list as $list){
                                                               ?>
                                                                        <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($details->style) && !empty($details->style) && ($details->style == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                                               <?php
                                                                     }
                                                                  }

                                                               ?>
                                                              </select>
                                                            </div>
                                                          </div>
                                                          <div class="col-sm-3" <?php echo ((isset($sub_category_details->has_orientation) && !empty($sub_category_details->has_orientation)) ? '' : 'style="display: none"' ); ?>>
                                                            <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                                              <p>Orientation <span style="color:red"> * </span></p>
                                                              <select class="form-control form-select" name="orientation[]" title="Orientation">
                                                                 <option value="">Select Orientation</option>
                                                               <?php
                                                                  $orientation_list = $this->CommonModel->get_data_list('orientation');
                                                                  if($orientation_list){
                                                                     foreach($orientation_list as $list){
                                                               ?>
                                                                        <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($details->orientation) && !empty($details->orientation) && ($details->orientation == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                                               <?php
                                                                     }
                                                                  }

                                                               ?>
                                                              </select>
                                                            </div>
                                                          </div>

                                                          <div class="col-sm-3 form-group">
                                                            <p>Due Date <span style="color:red"> * </span></p>
                                                            <input type="text" class="form-control datepicker" data-days="<?php echo ((isset($sub_category_details->due_days) && !empty($sub_category_details->due_days)) ? $sub_category_details->due_days : 0); ?>" placeholder="Enter Due Date" name="due_date_by_customer[]" data-custdate="<?php echo (isset($details->due_date_by_customer) && !empty($details->due_date_by_customer)) ? date('m/d/Y',strtotime($details->due_date_by_customer)) : ((isset($details->due_date) && !empty($details->due_date)) ? date('m/d/Y',strtotime($details->due_date)) : ''); ?>" value="<?php //echo (isset($details->due_date_by_customer) && !empty($details->due_date_by_customer)) ? date('m/d/Y',strtotime($details->due_date_by_customer)) : ((isset($details->due_date) && !empty($details->due_date)) ? date('m/d/Y',strtotime($details->due_date)) : ''); ?>">
                                                          </div>

                                                        </div>
                                                      </div>
                                                      <div class="col-sm-5 col-lg-6">
                                                        <div class="row g-3">
                                                          
                                                        </div>
                                                      </div>
                                                    </div>
                                                    <div class="woocomerce__checkout-rform mt-3">
                                                      <div class="woocomerce__checkout-frfieldwrapperc">
                                                        <div class="woocomerce__checkout-msg form-group">
                                                          <label for="msg">Order Description <span style="color:red"> * </span> <a href="#" class="ml-auto">
                                                            <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Provide a detailed order description to help us understand your vision and requirements for the project. Include information such as design preferences, color schemes, target audience, and any specific elements or details you'd like to incorporate." ></span>
                                                            </a></label>
                                                          <!-- <textarea id="msg" placeholder="Write a detailed description of the project to enhance the designer's understanding...." name="description[]" class="form-control"><?php //echo ((isset($details->description) && !empty($details->description)) ? $details->description : ''); ?></textarea> -->
                                                          <textarea name="description[]" class="form-control order_description" placeholder="Write a detailed description of the project to enhance the designer's understanding...."> <?php echo ((isset($details->description) && !empty($details->description)) ? $details->description : ''); ?></textarea>
                                                        </div>
                                                      </div>
                                                    </div>
                                                  <!-- </div> -->
                                                  <?php
                                                    $attachments =  $this->CommonModel->get_order_temporary_attachments('order',$details->id);

                                                  ?>
                                                  <!-- <div class="contact__form"> -->
                                                    <div class="col-sm-12 col-lg-12">
                                                      <div class="footer__chekbox">
                                                        <label>Are there any attachments? <a href="#" class="ml-auto">
                                                            <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Attach relevant files to provide our designers with additional context and inspiration for your project. Include any logos, images, sketches, or reference materials that will help convey your vision and preferences." ></span>
                                                            </a></label>
                                                        <input type="checkbox" id="check_box" name="has_attachment<?php echo $row; ?>" class="image_upload_option" <?php echo (isset($attachments) && !empty($attachments)) ? 'checked' : '' ;?>>
                                                      </div>
                                                    </div>
                                                    <div class="table-responsive image_upload" <?php echo (isset($attachments) && !empty($attachments)) ? '' : 'style="display: none;"' ;?>>
                                                      <input type="hidden" name="row_count[]" value="<?php echo $row; ?>">
                                                      <table class="invoice-table table table-borderless table-nowrap mb-0">
                                                        <thead class="align-middle">
                                                          <tr class="table-active">
                                                            <th scope="col" style="width: 40%;"> Image Description </th>
                                                            <th scope="col" class="" style="width: 40%;">attachments</th>
                                                            <th scope="col" class="text-end" style="width: 15%;"></th>
                                                          </tr>
                                                        </thead>
                                                        <tbody class="line_item_attachment">
                                                        <?php
                                                          $attachments =  $this->CommonModel->get_order_temporary_attachments('order',$details->id);
                                                          if(isset($attachments) && !empty($attachments)){
                                                            foreach ($attachments as $list) {
                                                        ?>
                                                              <tr id="1" class="product">
                                                                <td class="text-end">
                                                                  <div>
                                                                    <!-- <input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description<?php echo $row; ?>[]"/> -->
                                                                    <input type="text" class="form-control bg-light border-0 row_attachment row_attachment" placeholder="Enter Description" name="attached_description<?php echo ((isset($details->id) && !empty($details->id)) ? $details->id : ''); ?>[]" value="<?php echo ((isset($list->description) && !empty($list->description)) ? $list->description : ''); ?>">
                                                                  </div>
                                                                </td>
                                                                <td class="">
                                                                  <div>
                                                                    <input type="hidden" class="inner form-control" placeholder="Enter Description / Comments" name="attachment_ids<?php echo ((isset($details->id) && !empty($details->id)) ? $details->id : ''); ?>[]" value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>">
                                                                    <input type="hidden" class="inner form-control" placeholder="Enter Description / Comments" name="attached_path<?php echo ((isset($details->id) && !empty($details->id)) ? $details->id : ''); ?>[]" value="<?php echo ((isset($list->path) && !empty($list->path)) ? $list->path : ''); ?>">
                                                                    <?php
                                                                      if(!empty($list->path)){
                                                                        $file_name = $list->path;
                                                                        $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                        // echo $extension;
                                                                        $get_dropbox_data = $this->CommonModel->create_shared_link($list->path);
                                                                        if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                    ?>
                                                                            <img src="<?php echo $get_dropbox_data['view_url']; ?>" alt="" style="max-height: 120px;">
                                                                    <?php 
                                                                          }else{
                                                                    ?>
                                                                            <img src="<?php echo base_url(); ?>assets/file.png" alt="" style="max-height: 120px;">
                                                                    <?php
                                                                          }
                                                                        }else{
                                                                          if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                    ?>
                                                                            <img src="<?php echo ((isset($list->path) && !empty($list->path)) ? base_url().$list->path : ''); ?>" alt="" style="max-height: 120px;">
                                                                    <?php 
                                                                          }else{
                                                                    ?>
                                                                            <img src="<?php echo base_url(); ?>assets/file.png" alt="" style="max-height: 120px;">
                                                                    <?php
                                                                          }
                                                                        }
                                                                      }
                                                                    ?>
                                                                  </div>
                                                                </td>
                                                                <td class="product-removal pt-4">
                                                                  <a href="javascript:void(0)" class="btn btn-success delete_file">Delete</a>
                                                                </td>
                                                              </tr>
                                                        <?php
                                                            }
                                                          }else{
                                                        ?>
                                                              <tr id="1" class="product">
                                                                <td class="text-end">
                                                                  <div>
                                                                    <input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description<?php echo $row; ?>[]"/>
                                                                  </div>
                                                                </td>
                                                                <td class="">
                                                                  <div>
                                                                    <input type="file" name="attach_file<?php echo $row; ?>[]">
                                                                    <input type="hidden" name="attach_files_presence<?php echo $row; ?>[]" value="1">
                                                                  </div>
                                                                </td>
                                                                <td class="product-removal pt-4">
                                                                  <a href="javascript:void(0)" class="btn btn-success delete_file" style="display: none;">Delete</a>
                                                                </td>
                                                              </tr>
                                                        <?php
                                                          }
                                                        ?>
                                                        </tbody>
                                                        <tbody>
                                                          <tr>
                                                            <td colspan="2">
                                                              <a href="javascript:void(0);" class="btn btn-soft-secondary fw-medium add_more_file" data-id="<?php echo $row; ?>">
                                                                <i class="ri-add-fill me-1 align-bottom"></i> Add More Attachments </a>
                                                            </td>
                                                          </tr>
                                                        </tbody>
                                                      </table>
                                                      <!--end table-->
                                                    </div>
                                                  </div>

                                                </div>
                                              </div>
                                            </div>
                                            <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                                              <div class="pricing_details" style="padding: 20px 10px">
                                                <h4 class="mb-2">Line Item Total</h4>
                                                <div class="right_details">
                                                  <!-- <div class="order_deatils">
                                                    <h6><?php //echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?> : </h6>
                                                    <p>Unlimited</p>
                                                  </div> -->
                                                  <input type="hidden" class="price" name="price[]" value="<?php echo ((isset($details->price) && !empty($details->price)) ? $details->price : 0); ?>">
                                                  <div class="order_deatils">
                                                    <h6>Rush Order Charges <input type="hidden" class="priority_amount" name="priority_amount[]" value="<?php echo ((isset($details->priority_charge) && !empty($details->priority_charge)) ? $details->priority_charge : 0); ?>">: </h6>
                                                    <p class="priority_html">$<?php echo ((isset($details->priority_charge) && !empty($details->priority_charge)) ? $details->priority_charge : 0); ?></p>
                                                  </div>
                                                  <input type="hidden" class="row_total" name="row_total[]" value="<?php echo ((isset($details->total) && !empty($details->total)) ? $details->total : 0); ?>">
                                                  <!-- <div class="order_deatils total">
                                                    <h4>Total : </h4>
                                                    <p class="row_html">$<?php //echo ((isset($details->total) && !empty($details->total)) ? $details->total : ''); ?></p>
                                                  </div> -->
                                                </div>
                                              </div>
                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                <?php
                                      $sub_total += ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : 0);
                                      $total += ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : 0);
                                      $row++;
                                    }
                                  }
                                ?>


                                </div>
                                <div class="card">
                                  <div class="card-header mt-3">
                                    <div class="col-sm-12 col-lg-12">
                                        <div class="footer__chekbox">

                                          <label> is it ok to use AI tool? <a href="#" class="ml-auto">
                                              <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Attach relevant files to provide our designers with additional context and inspiration for your project. Include any logos, images, sketches, or reference materials that will help convey your vision and preferences." ></span>
                                              </a> </label>

                                            <input type="checkbox" id="check_box" name="ai_tool" class="image_upload_option" <?php echo (isset($order_details->ai_tool) && !empty($order_details->ai_tool)) ? 'checked' : '' ;?> value="1">
                                          
                                        </div>
                                      </div>
                                  </div>
                                </div>
                                <div class="card">
                                  <div class="card-header mt-3">
                                    <div class="footer__chekbox">
                                      <label>Does this order require design approval? <span style="color:red"> * </span>
                                        <a href="#" class="ml-auto">
                                          <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Lorem Ipsum is simply dummy text of the printing and typesetting industry. " ></span>
                                          </a>
                                      </label>
                                    </div>
                                  </div>
                                  <div class="card-body">
                                    <div class="row approval_data" style="display: block;">
                                      <div class="form-check mb-2">
                                        <input class="form-check-input customer_myself" type="radio" name="approval_type" id="flexRadioDefault1" value="myself" <?php echo ((isset($details->approval_type) && !empty($details->approval_type) && ($details->approval_type == 'myself')) ? "checked" : (($details->approval_type != 'customer') ? "checked" : "")); ?>>
                                        <label class="form-check-label" for="flexRadioDefault1"> Myself </label>
                                      </div>
                                      <div class="form-check  mb-2">
                                        <input class="form-check-input customer_myself" type="radio" name="approval_type" id="flexRadioDefault2" value="customer" <?php echo ((isset($details->approval_type) && !empty($details->approval_type) && ($details->approval_type == 'customer')) ? "checked" : ''); ?>>
                                        <label class="form-check-label" for="flexRadioDefault2"> Customer </label>
                                      </div>
                                      <div class="row customer_data" <?php echo ((isset($order_details->approval_type) && !empty($order_details->approval_type) && ($order_details->approval_type == 'customer')) ? 'style="display:flex;"' : ''); ?>>
                                        <div class="col-lg-6 ">
                                          <div class="mb-3 form-group">
                                            <label class="form-label" for="manufacturer-brand-input">Customer Email</label>
                                            <input type="text" class="form-control" id="manufacturer-brand-input" placeholder="email" name="approval_email" value="<?php echo ((isset($details->approval_email) && !empty($details->approval_email)) ? $details->approval_email : ''); ?>">
                                          </div>
                                        </div>
                                        <div class="col-lg-6 ">
                                          <div class="mb-3 form-group">
                                            <label class="form-label" for="manufacturer-brand-input">Customer Phone</label>
                                            <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number">
                                            <input type="hidden"  class="form-control" name="user_phone">
                                          </div>
                                        </div>
                                      </div>
                                    </div>
                                  </div>
                                </div>
                                <div class="card-body">
                                  <div class="row">
                                    <div class="col-md-8">

                                    </div>
                                    <div class="col-md-4">
                                      <div class="d-md-flex flex-md-wrap" style="float:right !important;">
                                        <div class="pt-2 mb-3 ml-auto" >
                                            <h4 class="mb-3 text-left">Total Payable Amount</h4>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                      <input type="hidden" class="form-control" name="sub_total" value="<?php echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?>">
                                                      <input type="hidden" class="form-control" name="grand_total" value="<?php echo ((isset($order_details->grand_total) && !empty($order_details->grand_total)) ? $order_details->grand_total : 0); ?>">
                                                        <!-- <tr>
                                                            <th class="text-left">Subtotal :</th>
                                                            <td class="text-right sub_total">$<?php //echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?></td>
                                                        </tr> -->
                                                        <tr>
                                                            <input type="hidden" class="form-control" name="priority_total" value="<?php echo ((isset($order_details->priority_total) && !empty($order_details->priority_total)) ? $order_details->priority_total : 0); ?>">
                                                            <th class="text-left">Rush Order Total :</th>
                                                            <td class="text-right priority_total">$<?php echo ((isset($order_details->priority_total) && !empty($order_details->priority_total)) ? $order_details->priority_total : 0); ?></td>
                                                        </tr>
                                                        <!-- <tr>
                                                            <th class="text-left">Total:</th>
                                                            <td class="text-right text-primary"><h5 class="font-weight-semibold grand_total">$<?php //echo ((isset($order_details->grand_total) && !empty($order_details->grand_total)) ? $order_details->grand_total : 0); ?></h5></td>
                                                        </tr> -->
                                                    </tbody>
                                                </table>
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
                          <!-- <button type="submit" class="next action-button">Next</button> -->
                          <!-- <a href="javascript:void(0);" class="next action-button" id="new_order_submit">Next</a> -->
                          <a href="javascript:void(0);" class="next action-button new_order_submit">Next</a>
                          <a href="<?php echo base_url(); ?>customer/choose_category?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="previous action-button-previous">Previous</a>
                          
                        </fieldset>
                        <div class="row">
                            <p>
                              <small>Order details will be automatically saved upon clicking the "Next" button.</small>
                            </p>
                          </div>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- FAQ area end -->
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
    <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
    <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
    <script src="<?php echo base_url().'assets/';?>multiselect-dropdown.js"></script>

    <!-- Datepicker script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/minible/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>

    <script type="text/javascript">
      // start of due date

      document.querySelectorAll('.order_description').forEach(e => {
        ClassicEditor
        .create(e,{
          removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed'],
        })
        .then(editor => {
          editor.model.document.on('change:data', () => {
            var this_element = $(this);
            e.value = editor.getData();
            // alert(e.value);
            // this_element.closest().find('.order_description_value').val(e.value);
          });
        })
        .catch(error => {
          console.error(error);
        });
      });
      var myDate = new Date();
      $('.datepicker').each(function(index) {
        var due_days = $(this).attr('data-days');
        var customer_date = $(this).attr('data-custdate');
        var cur_date = new Date(myDate.getTime() + due_days * 24 * 60 * 60 * 1000);


        var month = cur_date.getMonth()+1;
        var day = cur_date.getDate();

        var output = (month<10 ? '0' : '') + month + '/' + (day<10 ? '0' : '') + day + '/' + cur_date.getFullYear();

        var set_date = customer_date;
        if(output > customer_date){
          set_date = output;
        }
        $(this).datepicker({
          // uiLibrary: 'bootstrap5',
          dateFormat: 'mm/dd/yy',
          startDate: new Date(myDate.getTime() + due_days * 24 * 60 * 60 * 1000),
          autoclose: true,
        }).datepicker("setDate", set_date);
      });

      // end of due date


      // $(document).on('click','.make_rush_order',function(){
      $(window).on('load', function() {
        
        $('.make_rush_order').each(function() {
          // alert($(this).prop("checked"))
          var element = $(this);
          var amount = 0;
          var row_priority_amount = 0;
          var priority_amount = 0;
          var price = $('.make_rush_order').parent().parent().parent().parent().parent().parent().parent().parent().find('.price').val();
          if($(this).prop("checked") == true){
            row_priority_amount = <?php echo $this->aauth->get_system_var('rush_order_amount'); ?>;
          }else{
            row_priority_amount = 0;
          }
          if(row_priority_amount != '' && !isNaN(row_priority_amount)){
            priority_amount = row_priority_amount;
          }
          if(price != '' && !isNaN(price)){
            amount = price;
          }
          element.parent().parent().parent().parent().parent().parent().parent().parent().find('.priority_amount').val(priority_amount);
          element.parent().parent().parent().parent().parent().parent().parent().parent().find('.priority_html').html('$'+priority_amount);

          row_total = parseFloat(amount) + parseFloat(priority_amount);
          element.parent().parent().parent().parent().parent().parent().parent().parent().find('.row_total').val(row_total);
          element.parent().parent().parent().parent().parent().parent().parent().parent().find('.row_html').html('$'+row_total);
        });

        var sub_total = 0;
        var tax_total = 0;
        var priority_total = 0;
        var grand_total = 0;

        $('.price').each(function() {
          var price = $(this).val();
          if(price != '' && !isNaN(price)){
            sub_total += (parseFloat(price));
            // alert($(this).val());
          }
        });

        $('.priority_amount').each(function() {
          // var rprice = $(this).find(':selected').attr('data-price');
          var rprice = $(this).val();
          if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
            priority_total += (parseFloat(rprice));
          }
        });

         // $('.row_tax').each(function() {
         //    var price = $(this).val();
         //    if(price != '' && !isNaN(price)){
         //       tax_total += (parseFloat(price));
         //    }
         // });

        $('.row_total').each(function() {
          var price = $(this).val();
          if(price != '' && !isNaN(price)){
             grand_total += (parseFloat(price));
          }
        });

        $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
        // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
        $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
        $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

        $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
        // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
        $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
        $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));

      });
      $(document).on('click','.delete_line_item',function(){
        var data_id = $(this).attr('data-id');
        var desclength = $(this).parent().parent().parent().parent().find('.row_attachment').length;
        var this_element = $(this);
        var url="<?php echo base_url(); ?>welcome/check_current_password";
        var delete_url =  "<?php echo base_url(); ?>customer/delete_temporary_order_details_data";
        swal({
          title: "Are you sure?",
          text: "You want to delete this line item!",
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
            if(desclength <= 1){

              swal({
                 title: 'Warning!',
                 timer: 5000,
                 html: true,
                 text: 'You cannot delete all the line items, Atleast one line item should be available.',
                 type: 'warning'
              });
            }else{
              swal({
                  title: "Enter Your Password",
                  //text: "Write something interesting:",
                  type: "input",
                  inputType: "password",
                  animation: "slide-from-top",
                  inputPlaceholder: "Enter Your Password",
                  showCancelButton: true,
                  closeOnConfirm: false,
                  closeOnCancel: true,
              },
              function(inputValue){
                  if(isConfirm){
                      if (inputValue === false) return false;

                      if (inputValue === "") {
                          swal.showInputError("Please enter the Password!");
                          return false
                      }else{
                          $.ajax({
                              type: "POST",
                              data: {
                                  'password': inputValue
                              },
                              url: url,
                              dataType: 'json',
                              success: function (data) {
                                  if(data.status == 1){
                                      $.ajax({
                                        type: "POST",
                                        data: {
                                            'temporary_order_details_id': data_id,
                                        },
                                        url: delete_url,
                                        dataType: 'json',
                                        success: function (data) {
                                          if(data.status == 1){
                                            swal({
                                              title: 'Success!',
                                              timer: 1000,
                                              text: 'Deleted line item Successfully!',
                                              type: 'success'
                                            });
                                            this_element.parent().parent().remove();
                                            // setTimeout(function(){
                                            //   location.reload();
                                            // }, 1500);

                                            $('.lineitem').each(function (index) {
                                              var lineitem_row_val = index + 1;
                                                // alert(lineitem_row_val);
                                              $(this).find('.lineitem_val').html(lineitem_row_val);
                                            });

                                            var sub_total = 0;
                                            var tax_total = 0;
                                            var priority_total = 0;
                                            var grand_total = 0;

                                            $('.price').each(function() {
                                              var price = $(this).val();
                                              if(price != '' && !isNaN(price)){
                                                 sub_total += (parseFloat(price));
                                                 // alert($(this).val());
                                              }
                                            });

                                            $('.priority_amount').each(function() {
                                              // var rprice = $(this).find(':selected').attr('data-price');
                                              var rprice = $(this).val();
                                              if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                                                 priority_total += (parseFloat(rprice));
                                              }
                                            });

                                             // $('.row_tax').each(function() {
                                             //    var price = $(this).val();
                                             //    if(price != '' && !isNaN(price)){
                                             //       tax_total += (parseFloat(price));
                                             //    }
                                             // });

                                             $('.row_total').each(function() {
                                                var price = $(this).val();
                                                if(price != '' && !isNaN(price)){
                                                   grand_total += (parseFloat(price));
                                                }
                                             });

                                             $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
                                             // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
                                             $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
                                             $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

                                             $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
                                             // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
                                             $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
                                             $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));

                                          }else{
                                            swal({
                                              title: 'Failed!',
                                              timer: 2000,
                                              text: 'Failed to delete line item!',
                                              // text: data.message,
                                              type: 'error'
                                            });
                                          }
                                        }
                                      });
                                  }else{
                                      swal({
                                          title: 'Invalid!',
                                          timer: 4000,
                                          // text: 'This User has got ' + new_status + ' !',
                                          text: "The password you have entered is incorrect. Please enter correct password and try again.",
                                          type: 'error'
                                      });
                                  }
                                  // setTimeout(function(){
                                  //       location.reload();
                                  //     }, 1500);

                              }
                          });
                      }
                  }else{
                      swal({
                          title: 'Cancelled!',
                          timer: 1000,
                          // text: 'This User has got ' + new_status + ' !',
                          text: "You have cancelled the process of delete line item.",
                          type: 'error'
                      });
                      setTimeout(function(){
                          location.reload();
                      }, 1000);
                  }

              });
              die();
              
              
              // alert(data_id);
              // alert(delete_url);
              // window.location.href = delete_url;
              // setTimeout(function(){
              //   location.reload();
              // }, 1500);
            }
          } else {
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

      function myFunction() {
        var dots = document.getElementById("dots");
        var moreText = document.getElementById("more");
        var btnText = document.getElementById("myBtn");

        if (dots.style.display === "none") {
          dots.style.display = "inline";
          btnText.innerHTML = "Read more"; 
          moreText.style.display = "none";
        } else {
          dots.style.display = "none";
          btnText.innerHTML = "Read less"; 
          moreText.style.display = "inline";
        }
      }
    </script>
    <script type="text/javascript">
      function removeheightwidthSpaces(string) {
       return string.replace(/[^\d.]/g, '');;
      }
      $('.desired_output_file:checkbox:checked').each(function () {
          var sThisVal = (this.checked ? $(this).val() : "");
          // alert(sThisVal);
      });

      $(document).on('click','.desired_output_file_checkbox',function(){
        var element = $(this);
        var count_val = element.parent().parent().find('.desired_output_file_checkbox_count').val();
        if($(this).prop("checked") == true){
          element.parent().parent().find('.desired_output_file_checkbox_count').val(parseInt(count_val) + 1);
        }else{
          element.parent().parent().find('.desired_output_file_checkbox_count').val(parseInt(count_val) - 1);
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
      // $(document).on('click','#new_order_submit',function(){
      $(document).on('click','.new_order_submit',function(){

        var no_select_desired_output_file_Array = new Array();
        var no_select_desc_Array = new Array();
        // $(".desired_output_file_checkbox_count").each(function() {
        //     // alert($(this).val());
        //     var arrval = $(this).val();
        //     var finalvalue = 'nope';
        //     if(arrval > 0){
        //       finalvalue = arrval;
        //     }
        //     no_select_desired_output_file_Array.push(finalvalue);
        // });
        // alert(no_select_desired_output_file_Array);

        $(".desired_output_file_selection").each(function() {
            // alert($(this).val());
            var arrval = $(this).val();
            var finalvalue = 'nope';
            if(arrval != '' && arrval != null){
              finalvalue = arrval;
            }
            no_select_desired_output_file_Array.push(finalvalue);
        });

        $(".order_description").each(function() {
            // alert($(this).val());
            var arrval1 = $.trim($(this).val()); //myEditor.getData(); //$(this).html();
            var finalvalue1 = 'nope';
            if(arrval1 != '' && arrval1 != null){
              // alert(arrval);
              finalvalue1 = arrval1;
            }
            no_select_desc_Array.push(finalvalue1);
        });


        var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
        if(bootstrapValidator.isValid()){
          if(jQuery.inArray("nope", no_select_desired_output_file_Array) != -1) {
            var indexes = getAllIndexes(no_select_desired_output_file_Array, "nope");
              swal({
                     title: "Warning!",
                     text: "You missed to select Desired Output File in Line items "+indexes+". Please select and try again",
                     icon: "warning",
                     button: "Ok!",
                  });
          }else if(jQuery.inArray("nope", no_select_desc_Array) != -1) {
            var indexes1 = getAllIndexes(no_select_desc_Array, "nope");
            swal({
               title: "Warning!",
               text: "You missed to write description in Line items "+indexes1+". Please write and try again",
               icon: "warning",
               button: "Ok!",
            });
          } else {
            $('#cover-spin').css("display", "block");
            $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
            $('.validate_fields')[0].submit();
          }
        }else{
          $('.validate_fields').submit();
          $('html, body').animate({
            scrollTop: $('.has-error').offset().top
          }, 200);
        }

        // if (!localStorage.getItem("reclick")) {
        // /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
        //     localStorage.setItem("reclick", "true");
        //     // $("#new_order_submit").trigger("click");
        //     $(".new_order_submit").trigger("click");
        // }
        // /* after reclick remove "reclick" from localStorage */
        // else {
        //     localStorage.removeItem("reclick");
        //     // localStorage.clear(); // or clear it, instead
        // }

      });
      
      $('.validate_fields').bootstrapValidator({
         message: 'This value is not valid',

         fields: {

            'width[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'height[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'sizes[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'description[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'medium[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'style[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'orientation[]': {
               validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
            },
            'due_date_by_customer[]':{
              validators: {
                  notEmpty: {
                     message: 'This is a required field'
                  },
               }
             },
            approval_email: {
               validators: {
                  notEmpty: {
                     enabled: false,
                     message: 'The field is required '
                  },
                  emailAddress: {
                     message: 'The input is not a valid email address'
                  }
               }
            },
            phone  : {
               validators: {
                  notEmpty: {
                      enabled:false,
                      message: 'This field is required'
                  },
                  callback: {
                     message: 'The phone number is not valid',
                     callback: function(value, validator, $field) {
                     //  reset();
                        if ($.trim(value)) {
                           if ($("#phone").intlTelInput("isValidNumber")) {
                              //  validMsg.removeClass("hide");
                           } else {
                              //  $("input[name=phone]").val('');
                              return {
                                 valid: false,
                                 message: 'The input is not valid'
                              };
                           }
                        }
                        return true;
                     }
                  }

               }
            },
          }
      });
      function removeSpaces(string) {
         // return string.split(' ').join('');
         return string.replace(/[^0-9]/, '');
      }
      $(document).ready(function() {
        $("#phone").mask("999-999-9999");
        $("#phone").intlTelInput({
           // allowDropdown: false,
           autoHideDialCode: false,
           autoPlaceholder: "aggressive",
           dropdownContainer: "body",
           // excludeCountries: ["us"],
           formatOnDisplay: false,
           geoIpLookup: function(callback) {
               $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                   var countryCode = (resp && resp.country) ? resp.country : "us";
                   callback(countryCode);
               });
           },
           customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
               return "e.g. " + selectedCountryPlaceholder;
           },
           initialCountry: "auto",
           nationalMode: false,
           // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do','in'],
           placeholderNumberType: "MOBILE",
           preferredCountries: ['us', 'ca','in'],
           separateDialCode: true,
           utilsScript: "<?php echo base_url().'assets/countrycode/js/utils.js';?>"
        });
        var entered_phone_number = "<?php echo ((isset($details->approval_phone_no) && !empty($details->approval_phone_no)) ? $details->approval_phone_no : ''); ?>";
        if(entered_phone_number){
           $("#phone").intlTelInput("setNumber", entered_phone_number);
        }
        var value_count = 1;
        $("#phone").on("change" ,function() {
           if(value_count > 1){
               $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
           }
           value_count ++;
        });
        $("#phone").on("countrychange" ,function() {
           if(value_count > 1){
               $("input[name=phone]").val('');
               $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
           }
           value_count ++;
        });

        $('.validate_fields').on('submit', function(e) {
           // e.preventDefault();
           $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
           // $(this).submit();
        });

        $(document).on('click','.make_rush_order',function(){
           var element = $(this);
           var price = element.parent().parent().parent().parent().parent().parent().parent().parent().find('.price').val();
           // var row_priority_amount = $(this).find(':selected').attr('data-price');
           // alert('price:'+price);
           var row_priority_amount = 0;
           if($(this).prop("checked") == true){
              row_priority_amount = <?php echo $this->aauth->get_system_var('rush_order_amount'); ?>;
           }else{
              row_priority_amount = 0;
           }
           // alert('Rush Order:'+price);
           var amount = 0;
           var tax = 0;
           var priority_amount = 0;
           var row_total_with_tax = 0;
           var row_total_without_tax = 0;
           var row_tax = 0;
           var row_total = 0;
           if(price != '' && !isNaN(price)){
              amount = price;
           }
           if(row_priority_amount != '' && !isNaN(row_priority_amount)){
              priority_amount = row_priority_amount;
           }
           element.parent().parent().parent().parent().parent().parent().parent().parent().find('.priority_amount').val(priority_amount);
           element.parent().parent().parent().parent().parent().parent().parent().parent().find('.priority_html').html('$'+priority_amount);

           // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
           // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
           // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
           // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
           // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

           row_total = parseFloat(amount) + parseFloat(priority_amount);
           element.parent().parent().parent().parent().parent().parent().parent().parent().find('.row_total').val(row_total);
           element.parent().parent().parent().parent().parent().parent().parent().parent().find('.row_html').html('$'+row_total);

           var sub_total = 0;
           var tax_total = 0;
           var priority_total = 0;
           var grand_total = 0;

           $('.price').each(function() {
              var price = $(this).val();
              if(price != '' && !isNaN(price)){
                 sub_total += (parseFloat(price));
                 // alert($(this).val());
              }
           });

           $('.priority_amount').each(function() {
              // var rprice = $(this).find(':selected').attr('data-price');
              var rprice = $(this).val();
              if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                 priority_total += (parseFloat(rprice));
              }
           });

           // $('.row_tax').each(function() {
           //    var price = $(this).val();
           //    if(price != '' && !isNaN(price)){
           //       tax_total += (parseFloat(price));
           //    }
           // });

           $('.row_total').each(function() {
              var price = $(this).val();
              if(price != '' && !isNaN(price)){
                 grand_total += (parseFloat(price));
              }
           });

           $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
           // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
           $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
           $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

           $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
           // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
           $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
           $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));
        });

        $(document).on('click','.add_more_file',function(){
           var data_value = $(this).attr('data-id');
           var row_value = $(this).parent().parent().parent().parent().parent().find('[name="row_count[]').val();
           var desclength = $(this).parent().parent().parent().parent().parent().find('.row_attachment').length;
           // alert(row_value);
           if(desclength >= 1){
              $(this).parent().parent().parent().parent().find('.delete_file').css('display','');
              // $('.delete_first_row_button').css('display','block');
           }
           var file_content = '<tr id="1" class="product">'+
                                 '<td class="text-end">'+
                                   '<div>'+
                                     '<input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description'+row_value+'[]"/>'+
                                   '</div>'+
                                 '</td>'+
                                 '<td class="">'+
                                   '<div>'+
                                   '<input type="hidden" name="attach_files_presence'+data_value+'[]" value="1">'+
                                     '<input type="file" name="attach_file'+row_value+'[]">'+
                                   '</div>'+
                                 '</td>'+
                                 '<td class="product-removal pt-4">'+
                                   '<a href="javascript:void(0)" class="btn btn-success delete_file">Delete</a>'+
                                 '</td>'+
                               '</tr>';
           $(this).parent().parent().parent().parent().find(".line_item_attachment").append(file_content);
        });

        $(document).on('click','.delete_file',function(){
           var desclength = $(this).parent().parent().parent().parent().find('.row_attachment').length;
           var this_element = $(this);
           swal({
                title: "Are you sure?",
                text: "You want to delete this file!",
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
                 if(desclength <= 1){

                    swal({
                       title: 'Warning!',
                       timer: 5000,
                       html: true,
                       text: 'You cannot delete all the attchment line items, Atleast one line item should be available.',
                       type: 'warning'
                    });
                 }else{
                    var after_remove_desclength = this_element.parent().parent().parent().parent().parent().find('.row_attachment').length - 1;
                    // alert(after_remove_desclength);
                    if(after_remove_desclength <= 1){
                       this_element.parent().parent().parent().find('.delete_file').css('display','none');
                    }
                    this_element.parent().parent().remove();
                    // if(after_remove_desclength <= 2){
                    // }
                 }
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

        $(document).on('click','.sub_category',function(){
          $(".pricing_details").empty();
          var sub_total = 0;
          $('#total').html('$0.00');
          $("input:checkbox[class=sub_category]:checked").each(function() {
            $(".pricing_details").empty();
            var result = '';
            var sub_cat_id = $(this).val();
            var element = $(this);
            $.ajax({
               type: "POST",
               url: "<?php echo base_url(); ?>welcome/get_price_by_subcat_id",
               data: {
                  sub_cat_id: sub_cat_id
               },
               dataType: "json",
               success: function(data){
                  if(data){
                    result += '<div class="order_deatils"><h5>'+data.name+' : </h5><p>$'+data.price+'</p></div>';
                     // alert(data.price);
                     // alert(data.name);
                    sub_total += (parseFloat(data.price));
                    $('.pricing_details').append(result);
                    $('#total').html('$'+sub_total);
                  }


               }
            });
          });
        });

        // if ($('.image_upload_option').prop("checked") == true) {
        //   $('.image_upload_option').parent().parent().parent().find('.image_upload').css('display', 'block');
        // } else {
        //   $('.image_upload_option').parent().parent().parent().find('.image_upload').css('display', 'none');
        // }

        $(".image_upload_option").click(function() {
          var this_element = $(this);
          if ($(this).prop("checked") == true) {
            this_element.parent().parent().parent().find('.image_upload').css('display', 'block');
          } else {
            this_element.parent().parent().parent().find('.image_upload').css('display', 'none');
          }
        });
        $(".submit").click(function() {
          return false;
        })
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function() {
        var selected_option = $(".customer_myself:checked").val();
        // alert(selected_option);
        if (selected_option == 'myself') {
          $('.customer_data').css('display', 'none');
        } else {
          $('.customer_data').css('display', 'flex');
        }
        $(".customer_myself").change(function() {
          // alert(1);
          var selected_option = $(this).val();
          if (selected_option == 'myself') {
            $('.validate_fields').bootstrapValidator('enableFieldValidators', 'approval_email', false);
            $('.validate_fields').bootstrapValidator('enableFieldValidators', 'phone', false);
            $('.validate_fields').bootstrapValidator('revalidateField', 'approval_email',false);
            $('.validate_fields').bootstrapValidator('revalidateField', 'phone',false);
            $('.customer_data').css('display', 'none');
          } else {
            $('.customer_data').css('display', 'flex');
            $('.validate_fields').bootstrapValidator('enableFieldValidators', 'approval_email', true);
            $('.validate_fields').bootstrapValidator('enableFieldValidators', 'phone', true);
            $('.validate_fields').bootstrapValidator('revalidateField', 'approval_email',true);
            $('.validate_fields').bootstrapValidator('revalidateField', 'phone',true);
          }
        });
      });
    </script>
    <script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>
  </body>
</html>
