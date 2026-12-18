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
    <style type="text/css">
      @media only screen and (max-width: 767px){
        .faq__area-6 .line {
            padding-top: 25px;
        }
      }
      .right_details{
         padding: 10px;
        background: #f5f6f8;
      }
      .right_details h5{
         padding: 5px;
        color: #37767e;
        padding-bottom: 10px;
      }

      .right_details .upgrade_pack{
        text-align: center;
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
                      <form id="msform" class="validate_fields" action="<?php echo base_url(); ?>customer/choose_category" method="post">
                        <!-- progressbar -->
                        <?php
                          $order_temporary_id = $this->input->get('id');
                          $order_details = $this->CommonModel->get_order_temporary_data($order_temporary_id);
                        ?>
                        <input type="hidden" name="order_temporary_id" value="<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>">
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="0" aria-valuemax="100" style="width: 25%"></div>
                        </div>
                        <br>
                        <!-- fieldsets -->
                        <fieldset>
                          <div class="form-card">
                            <div class="row">
                              <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-3">
                                <h2 class="fs-title">Please select the category: 
                                  <a class=" btn btn-md btn-primary m-b-10 p-l-5 new_order_submit" style="float: right;margin-left:2px"> Next<i class="fa fa-angle-right t-plus-1 text-white fa-fw fa-lg"></i></a>

                                  <a href="<?php echo base_url(); ?>customer/manage_order?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class=" btn btn-md btn-dark m-b-10 p-2l-5 " style="float: right;margin-left:2px"><i class="fa fa-angle-left t-plus-1 text-white fa-fw fa-lg"></i> Previous</a>


                                  
                                </h2>
                                <input type="hidden" name="sub_total" value="<?php echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?>" id="sub_total"  >
                                
                                <a href="#" class="ml-auto">why do we need this?
                            <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Choose a category to tailor your creative journey. From sleek branding to captivating illustrations, each option offers a unique canvas for your imagination." ></span>
                          </a>
                                <p>Different categories require specific skills and expertise. Choosing the right category ensures that the designer possesses the necessary knowledge and experience to create effective designs within that particular domain.<span id="dots">...</span><span id="more"> Each category caters to a specific audience with unique preferences and expectations. By selecting the right category, designers can tailor their work to resonate with the target audience, leading to more impactful and successful designs. Graphic design categories often have distinct styles and aesthetics. Aligning with the correct category helps designers adopt a style that complements the intended message or purpose of the design, ensuring coherence and visual appeal. Design categories are often associated with specific types of projects. Choosing the appropriate category ensures that the design meets the requirements and objectives of the project, whether it's a logo, website, packaging, or other design elements.In summary, selecting the appropriate category for graphic design is important because it aligns the designer with the right skills, audience, style, and projects, ultimately leading to more successful and impactful design outcomes.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a></p>
                              </div>
                              <div class=" col-lg-9 col-md-9 col-sm-12 col-xs-12 pb-3">
                                <div class="faq__list-6">
                                  <div class="accordion" id="accordionExample">
                                  <?php
                                  if(!empty($subscription_details['is_shopify_package'])){
                                    $category_list = $this->CommonModel->category_list('shopify');
                                  }else{
                                    $category_list = $this->CommonModel->category_list('subscription');
                                  }
                                    
                                    if($category_list){
                                      $row = 1;
                                      foreach ($category_list as $list) {
                                  ?>
                                    <div class="accordion-item">
                                      <h2 class="accordion-header" id="heading<?php echo $row; ?>">
                                        <button class="accordion-button <?php echo (!empty($subscription_details['is_shopify_package'])) ? '' : 'collapsed'; ?> " type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $row; ?>" aria-expanded="true" aria-controls="collapse<?php echo $row; ?>"> <?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?> </button>
                                      </h2>
                                      <div id="collapse<?php echo $row; ?>" class="accordion-collapse collapse <?php echo (!empty($subscription_details['is_shopify_package'])) ? 'show' : ''; ?>  <?php //echo ($row == 1) ? 'show' : ''; ?>" aria-labelledby="heading<?php echo $row; ?>" data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                          <div class="middle">
                                          <?php
                                            $sub_category_list = $this->CommonModel->get_sub_category_list_by_category($list->id);
                                            if($sub_category_list){
                                              foreach ($sub_category_list as $sub) {
                                                $check_sub_cat = $this->CommonModel->check_sub_category_temporary_data($order_temporary_id,$sub->id);
                                          ?>
                                                <label>
                                                  <input type="checkbox" name="sub_category[]"  class="sub_category" value="<?php echo $sub->id; ?>" <?php echo (isset($check_sub_cat->id)) ? 'checked="checked"' : "" ; ?> />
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
                              <div class="col-xxl-3 col-xl-3 col-lg-4 col-md-4">
                              <?php
                                $customer_details = $this->CustomerModel->get_customer_details();
                                if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                              ?>
                                  <div class="pricing_details">

                                    <h3 class="mb-2">Category Details
                                    </h3>
                                    <!-- <div class="right_details"><h5>Great News! Need content for subscription customer.</h5></div> -->
                                    <div class="right_details pay_as_go">
                                    <?php
                                      $total = 0;
                                      $temporary_order_details = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
                                      if($temporary_order_details){
                                        $row = 1;
                                        foreach ($temporary_order_details as $details) {
                                          $sub_category_details = $this->CommonModel->get_sub_category_details($details->sub_category);
                                          $total += ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : '');
                                    ?>
                                          <div class="order_deatils">
                                            <h5><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?> </h5>
                                            <!-- <p>$<?php //echo ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''); ?></p> -->
                                          </div>
                                    <?php
                                        }
                                      }
                                    ?>
                                    <!-- <input type="text" name="sub_total" value="<?php echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?>" id="sub_total"> -->
                                    </div>
                                  </div>
                              <?php
                                }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
                              ?>
                                  <div class="job__detail-sidebarr package_price_details">
                                    <?php 
                                      if((isset($order_details->sub_total) && !empty($order_details->sub_total) && ($order_details->sub_total >= $package_price))){
                                    ?>
                                        <div class="right_details"><h5>Great News! The total amount is higher than the package price. Opt for our subscription and enjoy the benefits of unlimited orders.</h5><h5 class="upgrade_pack"><a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-primary btn-sm">Click Here to Subscribe</a></h5></div>
                                    <?php
                                      }
                                    ?>
                                    
                                  </div>
                                  <div class="pricing_details">
                                    <h3 class="mb-2">Category Details</h3>
                                    <div class="right_details pay_as_go">
                                    <?php
                                      $total = 0;
                                      $temporary_order_details = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
                                      if($temporary_order_details){
                                        $row = 1;
                                        foreach ($temporary_order_details as $details) {
                                          $sub_category_details = $this->CommonModel->get_sub_category_details($details->sub_category);
                                          $total += ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : '');
                                    ?>
                                          <div class="order_deatils">
                                            <h5><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?>  </h5>
                                            <!-- <p>$<?php //echo ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''); ?></p> -->
                                          </div>
                                    <?php
                                        }
                                      }
                                    ?>
                                    </div>
                                    <!-- <div class="right_details">
                                      <div class="order_deatils total">
                                        <h4>Total : </h4>
                                        <p id="total">$<?php //echo ((isset($order_details->sub_total) && !empty($order_details->sub_total)) ? $order_details->sub_total : 0); ?></p>
                                      </div>
                                    </div> -->
                                  </div>
                              <?php
                                }
                              ?>
                              </div>
                            </div>
                          </div>
                          <!-- <a  class="next action-button" id="new_order_submit">Next</a> -->
                          <a  class="next action-button new_order_submit">Next</a>
                          <a href="<?php echo base_url(); ?>customer/manage_order?id=<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>" class="previous action-button-previous">Previous</a>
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
        // $(document).on('click','#new_order_submit',function(){
        $(document).on('click','.new_order_submit',function(){
          if($('.sub_category').is(":checked") == true){
            $('#cover-spin').css("display", "block");
            $('.validate_fields')[0].submit();
          }else{
            swal({
               title: "Warning!",
               text: "You have to choose atleast One Category",
               icon: "warning",
               button: "Ok!",
            });
          }
        });

        $('.validate_fields').bootstrapValidator({
           message: 'This value is not valid',

           fields: {

              'sub_category[]': {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
            }
        });

        $(document).on('click','.sub_category',function(){
          $(".pay_as_go").empty();
          var sub_total = 0;
          $('#total').html('$0.00');
          var package_price = <?php echo $package_price; ?>;
          var sub_customer = "<?php echo $customer_details->subscribed; ?>";
          var pay_as_go_customer = "<?php echo $customer_details->is_pay_as_you_go_selected; ?>";
          $("input:checkbox[class=sub_category]:checked").each(function() {
            $(".pay_as_go").empty();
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
                    if(sub_customer != '' && (sub_customer == 1)){
                      result += '<div class="order_deatils"><h5>'+data.name+'  </h5></div>';
                    }else if(pay_as_go_customer != '' && (pay_as_go_customer == 1)){
                      // result += '<div class="order_deatils"><h5>'+data.name+' : </h5><p>$'+data.price+'</p></div>';
                      result += '<div class="order_deatils"><h5>'+data.name+' </h5></div>';
                      // if(data.price > package_price){
                      //    swal({
                      //       title: 'Information!',
                      //       // timer: 2000,
                      //       text: "This category is more than package price, You can subscribe and make order",
                      //       // text: 'Activated Successfully!',
                      //       type: 'info'
                      //    });
                      // }
                    }
                     // alert(data.price);
                     // alert(data.name);
                    sub_total += (parseFloat(data.price));
                    if(pay_as_go_customer != '' && (pay_as_go_customer == 1)){
                      if(sub_total >= package_price){
                         // swal({
                         //    title: 'Information!',
                         //    // timer: 2000,
                         //    text: "Great News! The total amount is higher than the package price. Opt for our subscription and enjoy the benefits of unlimited orders.",
                         //    // text: 'Activated Successfully!',
                         //    type: 'info'
                         // });
                         $('.package_price_details').css('display','block');
                         // $('.package_price_details').html('<div class="right_details"><h5>Great News! The total amount is higher than the package price. Opt for our subscription and enjoy the benefits of unlimited orders.</h5><h5 class="upgrade_pack"><a href="<?php echo base_url(); ?>customer/upgrade_package" class="btn btn-primary btn-sm">Click Here to Subscribe</a></h5></div>');
                         }else{
                        $('.package_price_details').css('display','none');
                      }
                    }
                    // $('.pricing_details').append('<h3 class="mb-2">Pricing Details</h3><div class="right_details ">');
                    $('.pay_as_go').append(result);
                    // $('.pricing_details').append('</div></h3>');
                    $('#total').html('$'+sub_total);
                    $('#sub_total').val(sub_total);
                  }


               }
            });
          });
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
