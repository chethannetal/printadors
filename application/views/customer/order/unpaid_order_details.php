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
        $page = 'unpaid_orders';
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
                      <h5 class="card-title mb-0">Order Details - <?php echo ((isset($unpaid_order_details->order_name) && !empty($unpaid_order_details->order_name)) ? $unpaid_order_details->order_name : ''); ?>
                        <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url(); ?>customer/unpaid_orders"> <i class="fa fa-arrow-left"> </i> Back to order</a>
                        <?php
                          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
                        ?>
                          <a class="btn btn-sm btn-success float-end ms-2" href="<?php echo base_url(); ?>customer/manage_complete_unpaid_orders?id=<?php echo ((isset($unpaid_order_details->id) && !empty($unpaid_order_details->id)) ? $unpaid_order_details->id : ''); ?>">Do Complete Order</a>
                        <?php
                          }else{
                        ?>
                          <a class="btn btn-sm btn-success float-end ms-2" href="<?php echo base_url(); ?>customer/pay_as_go_checkout?id=<?php echo ((isset($unpaid_order_details->id) && !empty($unpaid_order_details->id)) ? $unpaid_order_details->id : ''); ?>"> Complete Order</a>
                        <?php
                          }
                        ?>


                      </h5>

                    </div>
                  </div>
                </div>

                    <?php
                      $order_details_list = $this->CommonModel->get_unpaid_order_details($unpaid_order_details->id);
                    ?>
                    <?php
                      foreach($order_details_list as $order_details){
                    ?>
                    <div class="card border shadow-none">
                        <div class="card-body">

                            <div class="d-flex align-items-start border-bottom pb-3">
                                <div class="flex-grow-1 align-self-center overflow-hidden">
                                    <?php
                                        $category_details = $this->CommonModel->get_category_details($order_details->category);
                                        $sub_category_details = $this->CommonModel->get_sub_category_details($order_details->sub_category);
                                    ?>
                                    <h5 class="text-truncate font-size-16"><?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?> :: <?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></h5>
                                    <div class="col-lg-6">


                                        <p class="mb-1 mt-3">Medium : <span class="fw-medium"> <?php echo ((isset($order_details->medium) && !empty($order_details->medium)) ? $this->CommonModel->get_data_name_by_id($order_details->medium) : ''); ?></span></p>
                                        <p class="mb-1 mt-2">Output File : <span class="fw-medium"> <?php
                                          $selected_output_file  = (isset($order_details->output_file) && !empty($order_details->output_file)) ? (explode(', ', $order_details->output_file)) : '';
                                          if($selected_output_file){
                                            foreach ($selected_output_file as $key => $value) {
                                              echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                            }
                                          }
                                        ?></span></p>
                                        <p class="mb-1 mt-2">Dimensions(W X H) in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? $order_details->sizes : ''); ?> : <span class="fw-medium"> <?php echo ((isset($order_details->width) && !empty($order_details->width)) ? $order_details->width : ''); ?> X <?php echo ((isset($order_details->height) && !empty($order_details->height)) ? $order_details->height : ''); ?> in <?php echo ((isset($order_details->sizes) && !empty($order_details->sizes)) ? '<b>'.$order_details->sizes.'</b>' : ''); ?></span></p>
                                        <p class="mb-1 mt-2">Rush Order : <span class="fw-medium"> <?php echo ((isset($order_details->is_rush_order) && !empty($order_details->is_rush_order && ($order_details->is_rush_order == 1))) ? '<b style="color: red">Yes</b>' : '<b>No</b>'); ?></span></p>


                                    </div>
                                    <h6 class="text-uppercase mb-3 mt-3">Order Descripation</h6>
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
                                              $customer_uploaded_files = $this->CommonModel->get_order_temporary_attachments('order',$order_details->id);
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
                            </div>


                        </div>
                    </div>
                    <?php
                    }
                    ?>
                  <!-- </div> -->
                <!-- </div> -->
                <!--end card-->
              </div>
              <div class="col-xl-3">
                <!--end card-->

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
                <!--end card-->
                <div class="card">
                  <div class="card-header">
                    <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Amount Details</h5>
                  </div>
                  <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-nowrap table-centered mb-0">
                          <tbody>
                            <tr>
                                <th scope="row" colspan="4" class="text-end">Sub Total :</th>
                                <td class="text-end">$<?php echo (isset($unpaid_order_details->sub_total) && !empty($unpaid_order_details->sub_total)) ? $unpaid_order_details->sub_total : '0.00'; ?></td>
                            </tr>
                            <tr>
                                <th scope="row" colspan="4" class="border-0 text-end">
                                    Priority Charge :</th>
                                <td class="border-0 text-end">$<?php echo (isset($unpaid_order_details->priority_total) && !empty($unpaid_order_details->priority_total)) ? $unpaid_order_details->priority_total : '0.00'; ?></td>
                            </tr>
                            <!-- <tr>
                                <th scope="row" colspan="5" class="border-0 text-end">
                                    Tax Total :</th>
                                <td class="border-0 text-end">$<?php //echo (isset($invoice_details->tax_total) && !empty($invoice_details->tax_total)) ? $invoice_details->tax_total : '0.00'; ?></td>
                            </tr> -->
                            <tr>
                                <th scope="row" colspan="4" class="border-0 text-end">Total :</th>
                                <td class="border-0 text-end"><h4 class="m-0">$<?php echo (isset($unpaid_order_details->grand_total) && !empty($unpaid_order_details->grand_total)) ? $unpaid_order_details->grand_total : '0.00'; ?></h4></td>
                            </tr>
                          </tbody>
                        </table>
                      </div>
                  </div>
                </div>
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
