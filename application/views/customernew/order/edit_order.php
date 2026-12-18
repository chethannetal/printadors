<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Edit Order | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

    <!-- Start of date picker style -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    <!-- End of date picker style -->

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
                <div class="row ">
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
                  <div class="col-md-12  mt-3 mb-2">
                    <div class="card  pt-4 pb-0 mt-3 mb-3">
                    <div class="row" style="padding:25px;">
                     <div class=" col-lg-8 col-md-8 col-sm-8 col-xs-8 ">
                      <h4 >Edit Project: #<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : '' ); ?> - <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : '' ); ?></h4>
                      <!-- <div class="post_date">
                        <span>Posted On</span> 24, Nov 2023 |  <span>Due Date</span> 24, Dec 2023
                      </div> -->
                    </div>
                    <div class="col-md-4">
                      <a href="<?php echo base_url(); ?>customer/pending_orders" class="btn btn-sm btn-primary m-b-10 p-l-5" style="float: right">
                        <i class="fa fa-angle-left t-plus-1 fa-fw fa-lg"></i> Back to Orders List </a>
                    </div>
                    </div>
                      <form id="msform" class="validate_fields" action="<?php echo base_url(); ?>customer/edit_order" method="post" enctype="multipart/form-data" autocomplete="off">
                        <fieldset>
                          <div class="form-card">
                            <?php 
                              $sub_category_details = $this->CommonModel->get_sub_category_details($order_details->sub_category);
                            ?>
                            <div class="contact__form mt-3">
                              <div class="row g-3">
                                <div class="col-12 " >
                                  <label>Enter Order Name <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Project name involves providing a brief description or hint about the project's theme, concept, or purpose. and it cannot be editable." ></span></label>
                                  <input type="text"  name="order_name" value="<?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : '' ); ?>" style="pointer-events: none;">
                                  <input type="hidden"class="form-control" name="order_id" value="<?php echo ((isset($order_details->id) && !empty($order_details->id)) ? $order_details->id : '' ); ?>">
                                </div>
                              </div>
                            </div>
                            <div class="row">
                              <h4 class="mb-3">Please Select Category</h4>
                              <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-3">

                                <div class="faq__list-6">
                                  <div class="accordion" id="accordionExample">
                                    <?php
                                      $category_list = $this->CommonModel->category_list();
                                      if($category_list){
                                        $row = 1;
                                        foreach ($category_list as $list) {
                                          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){

                                          }else{
                                            if($order_details->category != $list->id){
                                              continue;
                                            }
                                          }
                                          
                                    ?>
                                      <div class="accordion-item">
                                        <h2 class="accordion-header" id="heading<?php echo $row; ?>">
                                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $row; ?>" aria-expanded="true" aria-controls="collapse<?php echo $row; ?>"> <?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?> </button>
                                        </h2>
                                        <div id="collapse<?php echo $row; ?>" class="accordion-collapse collapse <?php //echo ($row == 1) ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $row; ?>" data-bs-parent="#accordionExample">
                                          <div class="accordion-body" <?php echo ((isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1) ? '' : 'style="pointer-events: none"'); ?>>
                                            <div class="middle">
                                            <?php
                                              $sub_category_list = $this->CommonModel->get_sub_category_list_by_category($list->id);
                                              if($sub_category_list){
                                                foreach ($sub_category_list as $sub) {
                                                  $check_sub_cat = $this->CommonModel->check_sub_category_in_order_data($order_details->id,$sub->id);
                                            ?>
                                                  <label>
                                                    <input type="checkbox" name="sub_category"  class="sub_category" value="<?php echo $sub->id; ?>" <?php echo (isset($check_sub_cat->id)) ? 'checked="checked"' : "" ; ?> />
                                                    <div class="front-end box">
                                                      <?php echo ((isset($sub->icon) && !empty($sub->icon)) ? '<img src="'.base_url().$sub->icon.'" alt="Sub-Category" width="50px;" style="padding-top: 20px;">' : '<img src="'.base_url().'assets/customernew/imgs/1.png" alt="Sub-Category" width="50px;" style="padding-top: 20px;">'); ?>

                                                      <span> <?php echo ((isset($sub->name) && !empty($sub->name)) ? $sub->name : ''); ?> </span>
                                                    </div>
                                                  </label>
                                            <?php
                                                }
                                              }
                                            ?>

                                            </div>
                                          </div>
                                        </div>
                                      </div>
                                    <?php
                                          $row++;
                                        }
                                      }
                                    ?>

                                  </div>
                                </div>
                              </div>

                            </div>
                            <div class="contact__form mt-3">
                                <div class="row ">
                                  <div class="col-sm-6 col-lg-6 form-group">
                                    <p>Kindly choose the desired output file. <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Your choice of output file format can significantly impact the usability and quality of your graphic design. Whether it's a high-resolution image for printing or a web-friendly format for online sharing, select the option that best suits your intended use." ></span></p>
                                    <select name="output_file[]" class="bg-light desired_output_file_selection" multiple onchange="console.log(Array.from(this.selectedOptions).map(x=>x.value??x.text))" multiselect-hide-x="false">
                                      <?php
                                         $output_file_list = $this->CommonModel->get_data_list('output_file');
                                         $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                                         if($output_file_list){
                                            foreach($output_file_list as $list){
                                      ?>
                                            <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($list->id) && !empty($list->id) && !empty($selected_output_file) && (in_array($list->id, $selected_output_file))) ? 'selected="selected"' : ''); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                      <?php
                                            }
                                         }

                                      ?>

                                    </select>
                                    <!-- <div class="footer__chekbox" style="display: inline-block">
                                      <?php
                                         $output_file_list = $this->CommonModel->get_data_list('output_file');
                                         $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                                         if($output_file_list){
                                            foreach($output_file_list as $list){
                                      ?>
                                              <input class="desired_output_file_checkbox" type="checkbox" id="check_box" name="output_file[]" value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($list->id) && !empty($list->id) && !empty($selected_output_file) && (in_array($list->id, $selected_output_file))) ? 'checked="checked"' : ''); ?>>
                                              <label><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></label>
                                      <?php
                                            }
                                         }

                                      ?>
                                    </div> -->
                                  </div>
                                </div>
                                <div class="row mt-3 g-3">
                                  <div class="col-sm-12 col-lg-12">
                                    <div class="row g-3">
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 form-group has_size" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                        <input type="text" placeholder="Enter Width" name="width" onkeyup="this.value=removeheightwidthSpaces(this.value);" value="<?php echo ((isset($order_details->width) && !empty($order_details->width) && ($order_details->width > 0)) ? $order_details->width : ''); ?>">
                                      </div>
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 form-group has_size" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                        <input type="text" placeholder="Enter Height" name="height" onkeyup="this.value=removeheightwidthSpaces(this.value);" value="<?php echo ((isset($order_details->height) && !empty($order_details->height) && ($order_details->height > 0)) ? $order_details->height : ''); ?>">
                                      </div>
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 has_size" <?php echo ((isset($sub_category_details->has_sizes) && !empty($sub_category_details->has_sizes)) ? '' : 'style="display: none"' ); ?>>
                                        <div id="dropdown" class="bg-light rounded border" style=" padding-top: 10px;">
                                          <p>Select Size</p>
                                          <select class="form-control form-select form-group" name="sizes">
                                             <option value="">Select Sizes In</option>
                                             <option value="inches" <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes) && ($order_details->sizes == "inches")) ? "selected" : '' ); ?>>inches</option>
                                             <option value="mm" <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes) && ($order_details->sizes == "mm")) ? "selected" : '' ); ?>>mm</option>
                                             <option value="feet" <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes) && ($order_details->sizes == "feet")) ? "selected" : '' ); ?>>feet</option>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 has_medium" <?php echo ((isset($sub_category_details->has_mediums) && !empty($sub_category_details->has_mediums)) ? '' : 'style="display: none"' ); ?>>
                                        <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                          <p>Select Medium</p>
                                          <select class="form-control form-select" name="medium">
                                             <option value="">Select Medium</option>
                                           <?php
                                              $medium_list = $this->CommonModel->get_data_list('medium');
                                              if($medium_list){
                                                 foreach($medium_list as $list){
                                           ?>
                                                    <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($order_details->medium) && !empty($order_details->medium) && ($order_details->medium == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                           <?php
                                                 }
                                              }

                                           ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 has_style" <?php echo ((isset($sub_category_details->has_style) && !empty($sub_category_details->has_style)) ? '' : 'style="display: none"' ); ?>>
                                        <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                          <p>Select Style</p>
                                          <select class="form-control form-select" name="style">
                                             <option value="">Select Style</option>
                                           <?php
                                              $style_list = $this->CommonModel->get_data_list('style');
                                              if($style_list){
                                                 foreach($style_list as $list){
                                           ?>
                                                    <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($order_details->style) && !empty($order_details->style) && ($order_details->style == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                           <?php
                                                 }
                                              }

                                           ?>
                                          </select>
                                        </div>
                                      </div>
                                      <div class="col-xxl-3 col-xl-3 col-sm-3 col-lg-3 col-3 has_orientation" <?php echo ((isset($sub_category_details->has_orientation) && !empty($sub_category_details->has_orientation)) ? '' : 'style="display: none"' ); ?>>
                                        <div id="dropdown" class="bg-light rounded border form-group" style=" padding-top: 10px;">
                                          <p>Select Orientation</p>
                                          <select class="form-control form-select" name="orientation">
                                             <option value="">Select Orientation</option>
                                           <?php
                                              $orientation_list = $this->CommonModel->get_data_list('orientation');
                                              if($orientation_list){
                                                 foreach($orientation_list as $list){
                                           ?>
                                                    <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" <?php echo ((isset($order_details->orientation) && !empty($order_details->orientation) && ($order_details->orientation == $list->id)) ? "selected" : '' ); ?>><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                           <?php
                                                 }
                                              }

                                           ?>
                                          </select>
                                        </div>
                                      </div>
                                      <?php 
                                        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                                      ?>
                                          <div class="col-sm-3 form-group">
                                            <p>Due Date <span style="color:red"> * </span></p>
                                            <input type="text" class="form-control datepicker" data-days="<?php echo ((isset($sub_category_details->due_days) && !empty($sub_category_details->due_days)) ? $sub_category_details->due_days : 0); ?>" placeholder="Enter Due Date" name="due_date_by_customer" data-custdate="<?php echo ((isset($order_details->due_date) && !empty($order_details->due_date)) ? date('m/d/Y',strtotime($order_details->due_date)) : ''); ?>">
                                          </div>
                                      <?php 
                                        }
                                      ?>
                                    </div>
                                  </div>

                                </div>
                                
                                <div class="woocomerce__checkout-rform">
                                  <div class="woocomerce__checkout-frfieldwrapperc">
                                    <div class="woocomerce__checkout-msg form-group">
                                      <label for="msg">Order Description <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Provide a detailed order description to help us understand your vision and requirements for the project. Include information such as design preferences, color schemes, target audience, and any specific elements or details you'd like to incorporate." ></span></label>
                                      <textarea id="msg" placeholder="Write a detailed description of the project to enhance the designer's understanding...." name="description" class="form-control"><?php echo ((isset($order_details->description) && !empty($order_details->description)) ? $order_details->description : ''); ?></textarea>
                                    </div>
                                  </div>
                                </div>
                              </div>
                              <div class="contact__form" style="z-index: auto !important;">
                                <div class="col-sm-12 col-lg-12">
                                  <div class="footer__chekbox">
                                    <label>Are there any attachments? <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Attach relevant files to provide our designers with additional context and inspiration for your project. Include any logos, images, sketches, or reference materials that will help convey your vision and preferences." ></span></label>
                                    <input type="checkbox" id="check_box" name="has_attachment" class="image_upload_option" <?php echo (isset($attachments) && !empty($attachments)) ? 'checked' : '' ;?>>
                                  </div>
                                </div>
                                <div class="table-responsive image_upload" style="display: none;">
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
                                      if(isset($attachments) && !empty($attachments)){
                                        foreach ($attachments as $list) {
                                    ?>
                                          <tr id="1" class="product">
                                            <td class="text-end">
                                              <div>
                                                <!-- <input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description<?php echo $row; ?>[]"/> -->
                                                <input type="text" class="form-control bg-light border-0 row_attachment row_attachment" placeholder="Enter Description" name="attached_description[]" value="<?php echo ((isset($list->description) && !empty($list->description)) ? $list->description : ''); ?>">
                                              </div>
                                            </td>
                                            <td class="">
                                              <div>
                                                <input type="hidden" class="inner form-control" placeholder="Enter Description / Comments" name="attachment_ids[]" value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>">
                                                <input type="hidden" class="inner form-control" placeholder="Enter Description / Comments" name="attached_path[]" value="<?php echo ((isset($list->path) && !empty($list->path)) ? $list->path : ''); ?>">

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
                                            <td class="product-removal">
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
                                                <input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description[]"/>
                                              </div>
                                            </td>
                                            <td class="">
                                              <div>
                                                <input type="file" name="attach_file[]">
                                              </div>
                                            </td>
                                            <td class="product-removal">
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
                                          <a href="javascript:void(0);" class="btn btn-soft-secondary fw-medium add_more_file">
                                            <i class="ri-add-fill me-1 align-bottom"></i> Add More Attachments </a>
                                        </td>
                                      </tr>
                                    </tbody>
                                  </table>
                                  <!--end table-->
                                </div>
                              </div>
                          </div>
                          <a href="<?php echo base_url(); ?>customer/pending_orders" class="btn btn-danger" style="width: 100px;font-weight: bold;color: white;border: 0 none;border-radius: 0px;cursor: pointer;padding: 10px 5px;margin: 10px 0px 10px 5px;float: right;">Cancel</a>
                          <a  class="next action-button" id="new_order_submit">Save</a>
                          <!-- <button type="submit"  class="next action-button">Submit</button> -->
                        </fieldset>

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
    <script src="<?php echo base_url().'assets/';?>multiselect-dropdown.js"></script>

    <!-- Datepicker script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script type="text/javascript">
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

      function removeheightwidthSpaces(string) {
       return string.replace(/[^\d.]/g, '');;
      }
      $(document).ready(function() {
        // $(document).on('change','.sub_category',function(){

        // }
        function getAllIndexes(arr, val) {
            var indexes = [], i = -1;
            while ((i = arr.indexOf(val, i+1)) != -1){
                // indexes.push(i);
                indexes.push(i+1);
            }
            return indexes;
        }
        $(document).on('click','#new_order_submit',function(){
          var no_select_desired_output_file_Array = new Array();
          $(".desired_output_file_selection").each(function() {
              // alert($(this).val());
              var arrval = $(this).val();
              var finalvalue = 'nope';
              if(arrval != '' && arrval != null){
                finalvalue = arrval;
              }
              no_select_desired_output_file_Array.push(finalvalue);
          });

          var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
          if(bootstrapValidator.isValid()){
            if(jQuery.inArray("nope", no_select_desired_output_file_Array) != -1) {
              var indexes = getAllIndexes(no_select_desired_output_file_Array, "nope");
                swal({
                       title: "Warning!",
                       text: "Please select Desired output file",
                       icon: "warning",
                       button: "Ok!",
                    });
            } else {
              if($('.sub_category').is(":checked") == true){
                $('.validate_fields')[0].submit();
              }else{
                swal({
                   title: "Warning!",
                   text: "You have to choose atleast One Category",
                   icon: "warning",
                   button: "Ok!",
                });
              }
            }
          }else{
            $('.validate_fields').submit();
            $('html, body').animate({
                scrollTop: $('.has-error').offset().top
            }, 200);
          }

          if (!localStorage.getItem("reclick")) {
          /* set new order submit button (#new_order_form) reclick to true and then reclick the button */
              localStorage.setItem("reclick", "true");
              $("#new_order_submit").trigger("click");
          }
          /* after reclick remove "reclick" from localStorage */
          else {
              localStorage.removeItem("reclick");
              // localStorage.clear(); // or clear it, instead
          }

        });

        $('.validate_fields').bootstrapValidator({
           message: 'This value is not valid',

           fields: {

              width: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              height: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              sizes: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              description: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              medium: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              due_date_by_customer: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              style: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              orientation: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
              'output_file[]': {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
            }
        });

        $('.sub_category').on('change', function() {
           $('.sub_category').not(this).prop('checked', false);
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
                    // result += '<div class="order_deatils"><h5>'+data.name+' : </h5><p>$'+data.price+'</p></div>';
                     // alert(data.has_mediums);
                     if(data.has_mediums == 1){
                      $('.has_medium').css('display', 'block');
                     }else{
                      $('.has_medium').css('display', 'none');
                     }
                     if(data.has_sizes == 1){
                      $('.has_size').css('display', 'block');
                     }else{
                      $('.has_size').css('display', 'none');
                     }
                     if(data.has_style == 1){
                      $('.has_style').css('display', 'block');
                     }else{
                      $('.has_style').css('display', 'none');
                     }
                     if(data.has_orientation == 1){
                      $('.has_orientation').css('display', 'block');
                     }else{
                      $('.has_orientation').css('display', 'none');
                     }
                     // alert(data.has_sizes);
                     // alert(data.has_style);
                     // alert(data.has_orientation);
                     // alert(data.name);
                  }


               }
            });

        });

        if ($('.image_upload_option').prop("checked") == true) {
          $('.image_upload_option').parent().parent().parent().find('.image_upload').css('display', 'block');
        } else {
          $('.image_upload_option').parent().parent().parent().find('.image_upload').css('display', 'none');
        }
        $(".image_upload_option").click(function() {
          if ($(this).prop("checked") == true) {
            $('.image_upload').css('display', 'block');
          } else {
            $('.image_upload').css('display', 'none');
          }
        });
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function() {
        var selected_option = $(".customer_myself:checked").val();
        // alert(selected_option);
        if (selected_option == 'myself') {
          $('.customer_data').css('display', 'none');
        } else {
          $('.customer_data').css('display', 'block');
        }
        $(".customer_myself").change(function() {
          // alert(1);
          var selected_option = $(this).val();
          if (selected_option == 'myself') {
            $('.customer_data').css('display', 'none');
          } else {
            $('.customer_data').css('display', 'block');
          }
        });

        $(document).on('click','.add_more_file',function(){
           var row_value = $(this).parent().parent().parent().parent().parent().find('[name="row_count[]').val();
           var desclength = $(this).parent().parent().parent().parent().parent().find('.row_attachment').length;
           // alert(row_value);
           if(desclength >= 1){
              $(this).parent().parent().parent().parent().find('.delete_file').css('display','inline-block');
              // $('.delete_first_row_button').css('display','block');
           }
           var file_content = '<tr id="1" class="product">'+
                                 '<td class="text-end">'+
                                   '<div>'+
                                     '<input type="text" class="form-control bg-light border-0 row_attachment" placeholder="Enter Description" name="attach_description[]"/>'+
                                   '</div>'+
                                 '</td>'+
                                 '<td class="">'+
                                   '<div>'+
                                     '<input type="file" name="attach_file[]">'+
                                   '</div>'+
                                 '</td>'+
                                 '<td class="product-removal">'+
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
      });
    </script>
    <script type="text/javascript">
      $(document).ready(function(){
        $('[data-toggle="tooltip"]').tooltip();   
      });
    </script>
  </body>
</html>
