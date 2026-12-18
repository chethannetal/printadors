<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Dashboard | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/new_project.css">
    <style>
      #more {
        display: none;
      }
    </style>
    <style>
            @media only screen and (max-width: 767px){
              .faq__area-6 .line {
                  padding-top: 25px;
              }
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
                      <h2 id="heading">Post a new Project 
                        
                        </h2>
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
                      <!-- <form id="msform"> -->
                        <div id="cover-spin">
                            <div class="loader_content">
                                <p>Please wait we are processing!...</p>
                            </div>
                        </div>
                      <form id="msform" class="validate_fields" action="<?php echo base_url(); ?>customer/manage_order" method="post" autocomplete="off">
                        <!-- progressbar -->
                        <?php
                          $order_temporary_id = $this->input->get('id');
                          $order_details = $this->CommonModel->get_order_temporary_data($order_temporary_id);
                        ?>
                        <input type="hidden" name="order_temporary_id" value="<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''); ?>">
                        <div class="progress">
                          <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" aria-valuemin="25" aria-valuemax="100" style="width: 0%"></div>
                        </div>
                        <br>
                        <!-- fieldsets -->
                        
                        <fieldset>
                          <div class="form-card">
                            <div class="row">
                              <div class=" col-lg-12 col-md-12 col-sm-12 col-xs-12 pb-3">
                                <h2 class="fs-title">Project Information:
                                  <!-- <a href="<?php //echo base_url(); ?>customer/pending_orders" class=" btn btn-sm btn-white m-b-10 p-l-5" style="float: right">
                                  <i class="fa fa-angle-left t-plus-1 text-danger fa-fw fa-lg"></i> Back to Orders List </a> -->
                                </h2>
                                <a href="#" class="ml-auto">why do we need this? 
                                  <span class="px-1 fa fa-question-circle" data-toggle="tooltip" data-placement="top" title="Project name involves providing a brief description or hint about the project's theme, concept, or purpose. " ></span>
                                </a>
                                <p>A project name provides a clear and distinct identifier for the graphic design work. It helps distinguish one project from another, making it easier for team members and stakeholders to refer to and discuss the specific project. Project names contribute to the overall organization of design projects. It allows for easy categorization, filing, and retrieval of project-related assets, files, and documents.<span id="dots">...</span><span id="more">
                                When team members or clients refer to a project by its name, it streamlines communication. When team members or clients refer to a project by its name, it streamlines communication. A well-chosen project name can act as a motivational tool for the design team. It instills a sense of purpose and excitement about the project.
                                In summary, assigning a project name in graphic design is not just a formality; it serves as a practical tool for effective communication, organization, branding, and overall project management. It contributes to the professionalism and success of the design process.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a>
                                </p>
                              </div>
                            </div>
                            <div class="contact__form mt-3">
                              <div class="row g-3 ">
                                <div class="col-12 form-group">
                                  <!-- <textarea class="form-control" name="order_name" placeholder="Enter Project Name *" ></textarea> -->
                                  <input type="text" name="order_name" value="<?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''); ?>" placeholder="Enter Project Name *">
                                </div>
                              </div>
                            </div>
                          </div>
                          <button type="submit"  class="next action-button" id="next">Next</button>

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
      // $(document).on('click','#next',function(){
      // $("#next").click(function() {
              // $('#cover-spin').css("display", "block");
          
          // var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
          // alert(bootstrapValidator.isValid());
          // if(bootstrapValidator.isValid()){
          //   alert(1);
          // }else{
          //   alert(2);
          // }
      // });
      $(document).ready(function() {

        $('.validate_fields').bootstrapValidator({
           message: 'This value is not valid',

           fields: {

              order_name: {
                 validators: {
                    notEmpty: {
                       message: 'This is a required field'
                    },
                 }
              },
            }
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
        $(".image_upload_option").click(function() {
          if ($(this).prop("checked") == true) {
            $('.image_upload').css('display', 'block');
          } else {
            $('.image_upload').css('display', 'none');
          }
        });
        // var current_fs, next_fs, previous_fs; //fieldsets
        // var opacity;
        // var current = 1;
        // var steps = $("fieldset").length;
        // setProgressBar(current);
        // $(".next").click(function() {
        //   current_fs = $(this).parent();
        //   next_fs = $(this).parent().next();
        //   //Add Class Active
        //   $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
        //   //show the next fieldset
        //   next_fs.show();
        //   //hide the current fieldset with style
        //   current_fs.animate({
        //     opacity: 0
        //   }, {
        //     step: function(now) {
        //       // for making fielset appear animation
        //       opacity = 1 - now;
        //       current_fs.css({
        //         'display': 'none',
        //         'position': 'relative'
        //       });
        //       next_fs.css({
        //         'opacity': opacity
        //       });
        //     },
        //     duration: 500
        //   });
        //   setProgressBar(++current);
        // });
        // $(".previous").click(function() {
        //   current_fs = $(this).parent();
        //   previous_fs = $(this).parent().prev();
        //   //Remove class active
        //   $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
        //   //show the previous fieldset
        //   previous_fs.show();
        //   //hide the current fieldset with style
        //   current_fs.animate({
        //     opacity: 0
        //   }, {
        //     step: function(now) {
        //       // for making fielset appear animation
        //       opacity = 1 - now;
        //       current_fs.css({
        //         'display': 'none',
        //         'position': 'relative'
        //       });
        //       previous_fs.css({
        //         'opacity': opacity
        //       });
        //     },
        //     duration: 500
        //   });
        //   setProgressBar(--current);
        // });
        //
        // function setProgressBar(curStep) {
        //   var percent = parseFloat(100 / steps) * curStep;
        //   percent = percent.toFixed();
        //   $(".progress-bar").css("width", percent + "%")
        // }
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
<script>
$(document).ready(function(){
  $('[data-toggle="tooltip"]').tooltip();   
});
</script>
  </body>
</html>
