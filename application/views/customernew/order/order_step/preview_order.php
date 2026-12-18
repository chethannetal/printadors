<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Dashboard | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/new_project.css">
    <style>
      @media only screen and (max-width: 767px){
        .faq__area-6 .line {
            padding-top: 25px;
        }
      }
      #more {
        display: none;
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
                      <form id="msform">
                        <?php
                          $order_temporary_id = $this->input->get('id');
                          $order_details = $this->CommonModel->get_order_temporary_data($order_temporary_id);
                        ?>
                        <input type="hidden" name="order_temporary_id" value="<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>">
                        <!-- progressbar -->
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="Width: 75%"></div>
                        </div>
                        <br>
                        <!-- fieldsets -->
                        <fieldset>
                          <div class="form-card">
                            <div class="row">
                              <div class="col-12">
                                <h2 class="fs-title">Project Preview : <?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>
                                  <a href="<?php echo base_url(); ?>customer/add_order_details?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class=" btn btn-md btn-dark m-b-10 p-l-5 " style="float: right;margin-left:2px"><i class="fa fa-angle-left t-plus-1 text-white fa-fw fa-lg"></i> Previous</a>
                                </h2>
                                <a href="#" class="ml-auto">why do we need this? <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="you can review a snapshot of your graphic design project before finalizing your order. Take your time to inspect all elements, including layout, colors, fonts, and imagery, to ensure they align with your vision and requirements." ></span></a>
                                <p>Here, you can review a snapshot of your graphic design project before finalizing your order. Take your time to inspect all elements, including layout, colors, fonts, and imagery, to ensure they align with your vision and requirements.<span id="dots">...</span><span id="more">If everything looks perfect, proceed to the next step to complete your order. If you notice any discrepancies or would like to make changes, simply click on the 'Edit' button to return to the design editor and make adjustments. Your satisfaction is our priority, and we're here to assist you every step of the way.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a></p>
                              </div>
                            </div>
                            <div class="invoice">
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
                                        <h6 class="text-end about-sub-right">Line Item #<?php echo $row; ?></h6>
                                        <div class="section_wrapper ">
                                          <h4 class="react_border">
                                            <span><?php echo $row; ?></span>
                                          </h4>
                                        </div>
                                        <div class="job__detail-wrapper">
                                          <h3>Line Item #<?php echo $row; ?> - <?php echo ((isset($details->order_name) && !empty($details->order_name)) ? $details->order_name : ''); ?> </h3>
                                          <div class="row">


                                          <div class="col-md-9">
                                            <div class="wrapper">
                                              <div class="bg-white" id="upper-section">
                                                <div class="contact__form">
                                                  <div class="row ">
                                                    <h3>Category : <?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?> -> <?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></h3>
                                                    <div class="col-sm-6 col-lg-6 mt-6">
                                                      <p>Desired output file.</p>
                                                      <div class="footer__chekbox" style="display: inline-block; pointer-events: none">
                                                      <?php
                                                         $output_file_list = $this->CommonModel->get_data_list('output_file');
                                                         $selected_output_file  = (isset($details->output_file) && !empty($details->output_file)) ? (explode(', ', $details->output_file)) : '';
                                                         if($selected_output_file){
                                                            foreach($selected_output_file as $value){
                                                      ?>
                                                              <!-- <input type="checkbox" id="check_box" name="output_file<?php //echo $row; ?>[]"  checked="checked"> -->
                                                              <label><?php echo ((isset($value) && !empty($value)) ? $this->CommonModel->get_data_name_by_id($value).',' : ''); ?></label>
                                                      <?php
                                                            }
                                                         }

                                                      ?>
                                                      </div>
                                                    </div>
                                                    <div class="col-sm-6 col-lg-6" style="pointer-events: none">
                                                      <div class="footer__chekbox">
                                                        <label>Is there a need for a quick turnaround on this order ( Rush Order )? <?php echo ((isset($details->is_rush_order) && !empty($details->is_rush_order)) ? '<b>Yes</b>' : '<b>No</b>' ); ?></label>
                                                        <!-- <input type="checkbox" id="check_box" name="checkbox" <?php //echo ((isset($details->is_rush_order) && !empty($details->is_rush_order)) ? 'checked="checked"' : '' ); ?>> -->
                                                      </div>
                                                    </div>
                                                    <div class="col-sm-5 col-lg-6" <?php echo ((isset($details->sizes) && !empty($details->sizes)) ? '' : 'style="display:none"'); ?>>
                                                      <div class="row g-3">
                                                        <div class="col-xxl-12 col-xl-12 col-12">
                                                          <p>Width X Height in Sizes : <?php echo ((isset($details->width) && !empty($details->width)) ? $details->width : ''); ?> X <?php echo ((isset($details->height) && !empty($details->height)) ? $details->height : ''); ?> in <?php echo ((isset($details->sizes) && !empty($details->sizes)) ? '<b>'.$details->sizes.'</b>' : ''); ?></p>
                                                        </div>
                                                      </div>
                                                    </div>
                                                    <div class="col-sm-5 col-lg-6">
                                                      <div class="row g-3">
                                                        <div class="col-xxl-12 col-xl-12 col-12">
                                                          <?php echo ((isset($details->medium) && !empty($details->medium)) ? '<p>Medium : <b>'.$this->CommonModel->get_data_name_by_id($details->medium).'</b></p>' : ''); ?>
                                                          <?php echo ((isset($details->style) && !empty($details->style)) ? '<p>Style : <b>'.$this->CommonModel->get_data_name_by_id($details->style).'</b></p>' : ''); ?>
                                                          <?php echo ((isset($details->orientation) && !empty($details->orientation)) ? '<p>Orientation : <b>'.$this->CommonModel->get_data_name_by_id($details->orientation).'</b></p>' : ''); ?>

                                                          <?php 
                                                            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                                                          ?>
                                                              <p>Due Date : <b><?php echo (isset($details->due_date_by_customer) && !empty($details->due_date_by_customer)) ? date('m/d/Y',strtotime($details->due_date_by_customer)) : ((isset($details->due_date) && !empty($details->due_date)) ? date('m/d/Y',strtotime($details->due_date)) : ''); ?></b></p>
                                                          <?php 
                                                            }
                                                          ?>
                                                          
                                                        </div>
                                                      </div>
                                                    </div>
                                                  </div>
                                                  <div class="row g-3 mt-3 mb-3">
                                                    <div class="col-12">
                                                      <h3>Description</h3>
                                                      <p><?php echo ((isset($details->description) && !empty($details->description)) ? $details->description : ''); ?></p>
                                                    </div>
                                                  </div>
                                                </div> 
                                                <?php
                                                  $attachments =  $this->CommonModel->get_order_temporary_attachments('order',$details->id);
                                                  if(isset($attachments) && !empty($attachments)){
                                                ?>
                                                  <div class="table-responsive">
                                                    <table class="invoice-table table table-borderless  mb-0">
                                                      <thead class="align-middle">
                                                        <tr class="table-active">
                                                          <th scope="col" style="width: 5%;">#</th>
                                                          <th scope="col" style="width: auto;"> Image Description </th>
                                                          <th scope="col" class="" style="width: 40%;">attachments</th>
                                                          <th scope="col" class="text-end" style="width: 15%;"></th>
                                                        </tr>
                                                      </thead>
                                                      <tbody id="newlink">
                                                      <?php
                                                        
                                                          $row1 = 1;
                                                          foreach ($attachments as $cuf) {
                                                      ?>
                                                            <tr id="1" class="product">
                                                              <th scope="row" class="product-id"><?php echo $row1; ?></th>
                                                              <td style="word-wrap: break-word">
                                                                <div>
                                                                  <p> <?php echo ((isset($cuf->description) && !empty($cuf->description)) ? $cuf->description : 'No Description'); ?></p>
                                                                </div>
                                                              </td>
                                                              <td class="">
                                                                <div>
                                                                  <?php
                                                                    if(!empty($cuf->path)){
                                                                      $file_name = $cuf->path;
                                                                      $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                      // echo $extension;
                                                                      $get_dropbox_data = $this->CommonModel->create_shared_link($cuf->path);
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
                                                                          <img src="<?php echo ((isset($cuf->path) && !empty($cuf->path)) ? base_url().$cuf->path : ''); ?>" alt="" style="max-height: 120px;">
                                                                  <?php 
                                                                        }else{
                                                                  ?>
                                                                          <img src="<?php echo base_url(); ?>assets/file.png" alt="" style="max-height: 120px;">
                                                                  <?php
                                                                        }
                                                                      }
                                                                    }else{
                                                                  ?>
                                                                      <strong>No Images / Attachment</strong>
                                                                  <?php
                                                                    }
                                                                  ?>
                                                                </div>
                                                              </td>
                                                            </tr>
                                                      <?php
                                                            $row1++;
                                                          }
                                                        // }
                                                      ?>
                                                      </tbody>
                                                    </table>
                                                    <!--end table-->
                                                  </div>
                                                <?php 
                                                  }
                                                ?>
                                              </div>
                                            </div>
                                          </div>
                                          <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                                          <?php
                                            $customer_details = $this->CustomerModel->get_customer_details();
                                            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                                          ?>
                                              <div class="pricing_details">
                                                <h4 class="mb-2">Line Item Total</h4>
                                                <div class="right_details">
                                                  <!-- <div class="order_deatils">
                                                    <h5><?php //echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?> : </h5>
                                                    <p>Unlimited</p>
                                                  </div> -->
                                                  <div class="order_deatils">
                                                    <h5 style="font-size: 16px;">Rush Order Charges : </h5>
                                                    <p>$<?php echo ((isset($details->priority_charge) && !empty($details->priority_charge)) ? $details->priority_charge : 0); ?></p>
                                                  </div>
                                                </div>
                                              </div>
                                          <?php
                                            }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
                                          ?>
                                              <div class="pricing_details">
                                                <h4 class="mb-2">Line Item Total</h4>
                                                <div class="right_details">
                                                  <div class="order_deatils">
                                                    <h5><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?>  </h5>
                                                    <!-- <p>$<?php //echo ((isset($details->price) && !empty($details->price)) ? $details->price : 0); ?></p> -->
                                                  </div>
                                                  <div class="order_deatils">
                                                    <h5>Rush Order : <?php echo ((isset($details->is_rush_order) && !empty($details->is_rush_order)) ? '<b>Yes</b>' : '<b>No</b>' ); ?></h5>
                                                    <!-- <p>$<?php //echo ((isset($details->priority_charge) && !empty($details->priority_charge)) ? $details->priority_charge : 0); ?></p> -->
                                                  </div>
                                                  <!-- <div class="order_deatils total">
                                                    <h4>Total : </h4>
                                                    <p>$<?php //echo ((isset($details->total) && !empty($details->total)) ? $details->total : ''); ?></p>
                                                  </div> -->
                                                </div>
                                              </div>
                                          <?php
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
                                <div class="card">
                                  <div class="card-header mt-3">
                                    <div class="card-body">
                                      <div class="row">
                                        <div class="col-md-8">
                                          <h4 class="mb-3 text-left">Is it ok to use AI tool? : <?php echo ((isset($order_details->ai_tool) && !empty($order_details->ai_tool) && ($order_details->ai_tool == 1)) ? 'Yes' : 'No'); ?></h4>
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
                                          <?php
                                            $customer_details = $this->CustomerModel->get_customer_details();
                                            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                                          ?>
                                            <h4 class="mb-3 text-left">Total Payable Amount</h4>
                                          <?php 
                                            }
                                          ?>
                                            <div class="table-responsive">
                                                <table class="table">
                                                    <tbody>
                                                      <?php
                                                        $customer_details = $this->CustomerModel->get_customer_details();
                                                        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                                                      ?>
                                                        <tr>
                                                            <th class="text-left">Rush Order Total</th>
                                                            <td class="text-right">$<?php echo ((isset($order_details->priority_total) && !empty($order_details->priority_total)) ? $order_details->priority_total : 0); ?></td>
                                                        </tr>
                                                      <?php
                                                        }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
                                                      ?>
                                                       <!--  <tr>
                                                            <th class="text-left">Subtotal:</th>
                                                            <td class="text-right">$<?php //echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-left">Rush Order Total</th>
                                                            <td class="text-right">$<?php //echo ((isset($order_details->priority_total) && !empty($order_details->priority_total)) ? $order_details->priority_total : 0); ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-left">Total:</th>
                                                            <td class="text-right text-primary"><h5 class="font-weight-semibold">$<?php //echo ((isset($order_details->grand_total) && !empty($order_details->grand_total)) ? $order_details->grand_total : 0); ?></h5></td>
                                                        </tr> -->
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

                                </div>
                              </div>
                            </div>
                          </div>

                          <?php
                            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                              if(isset($order_details->priority_total) && !empty($order_details->priority_total) && ($order_details->priority_total > 0)){
                          ?>
                                <a href="<?php echo base_url(); ?>customer/save_order?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="next action-button">Pay</a>
                          <?php
                              }else{
                          ?>
                                <a href="<?php echo base_url(); ?>customer/save_order?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="next action-button">Submit Order</a>
                          <?php
                              }

                            }else{
                          ?>
                              <!-- <a href="<?php //echo base_url(); ?>customer/save_order?id=<?php //echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="next action-button">Pay</a> -->
                              <a href="<?php echo base_url(); ?>customer/save_pay_as_you_go_order?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="next action-button">Submit</a>
                          <?php
                              }
                          ?>


                          <a href="<?php echo base_url(); ?>customer/add_order_details?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="previous action-button-previous">Previous</a>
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
    <script>
    $(document).ready(function(){
      $('[data-toggle="tooltip"]').tooltip();   
    });
    </script>
    <script type="text/javascript">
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
      $(document).ready(function() {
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
        $(".image_upload_option").click(function() {
          if ($(this).prop("checked") == true) {
            $('.image_upload').css('display', 'block');
          } else {
            $('.image_upload').css('display', 'none');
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
      });
    </script>
  </body>
</html>
