<!doctype html>
<html lang="en">
   <head>
      <?php
         $data['title'] = 'Coupon Details | Printadors';
         $this->load->view('admin/includes/head',$data);
      ?>
      <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
      <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
      <style type="text/css">
         .order_pagination_filter{
             line-height: 1.42857143;
             position: relative;
             float: left;
             margin-left: -1px;
             padding: 6px 12px;
             text-decoration: none;
             border-width: 1px;
             border-style: solid;

             color: #5d696f;

             background-color: #fff;
             border: 1px solid #ddd;
         }

         .order_pagination_filter.active{
             color: #fff;
             /*border-color: #00b19b;*/
             /*background-color: #00ceb4*/
             border-color: #bf1e2e;
             background-color: #bf1e2e;
         }
      </style>
   </head>
   <body>
      <?php
         $this->load->view('google_analytics_body_tag'); 
      ?>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php
            $this->load->view('admin/includes/header');
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php
            $data['page'] = 'coupons';
            $this->load->view('admin/includes/sidebar',$data);
         ?>
         <?php
            $redirect_url = base_url(uri_string());
            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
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
                           <h4 class="mb-0">Coupon Details</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Coupon Details</li>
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
                     <?php
                        $coupon_details = (isset($coupon_id) && !empty($coupon_id)) ? $this->AdminModel->get_coupon_details($coupon_id) : '';
                     ?>
                  </div>
                  <div class="d-lg-flex mb-4">
                     <div class="chat-leftsidebar card">
                        <div class="p-3 px-4">
                           <div class="d-flex align-items-start">
                              <div class="flex-shrink-0 me-3 align-self-center">
                                 <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-4.jpg" class="avatar-xs rounded-circle" alt="">
                              </div>
                              <div class="flex-grow-1">
                                 <h5 class="font-size-16 mb-1"><a href="#" class="text-reset ">Coupon Details - <?php echo ((isset($coupon_details->coupon_code) && !empty($coupon_details->coupon_code)) ? $coupon_details->coupon_code : ''); ?> <i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i></a></h5>
                                 <p class="text-muted mb-0"><?php echo ((isset($coupon_details->status) && !empty($coupon_details->status)) ? 'Active' : 'Inctive' ); ?></p>
                              </div>
                              <div class="flex-shrink-0">
                                 <div class="dropdown chat-noti-dropdown">
                                    <button class="btn dropdown-toggle py-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="uil uil-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <?php echo ((isset($coupon_details->status) && !empty($coupon_details->status)) ? '<a class="dropdown-item changestatus" href="javascript:void(0);"  data-id="'.$coupon_details->id.'" data-name="'.$coupon_details->coupon_code.'"  data-label="Coupon Code" data-status="active" data-table="coupon">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$coupon_details->id.'" data-name="'.$coupon_details->coupon_code.'" data-label="Coupon Code Type" data-status="suspended" data-table="coupon">Activate</a>'); ?>
                                       <a class="dropdown-item delete_coupon" href="javascript:void(0);" data-name="<?php echo $coupon_details->coupon_code; ?>"  data-id="<?php echo $coupon_details->id; ?>">Delete</a>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="pb-3">
                           <div class="chat-message-list" style="height: auto !important">
                              <div class="p-4 border-top">
                                 <div>
                                    <!-- <div class="float-end">
                                        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal"><i class="fa fa-edit"></i> Edit Profile</button>

                                    </div> -->
                                    <h5 class="font-size-16 mb-3"><i class="fa fa-user me-1"></i> Coupon Details</h5>
                                    <div class="table-responsive mt-4">
                                       <div>
                                          <p class="mb-1">Coupon Code :</p>
                                          <h5 class="font-size-16">
                                          <?php echo ((isset($coupon_details->coupon_code) && !empty($coupon_details->coupon_code)) ? $coupon_details->coupon_code : ''); ?>

                                          </h5>
                                       </div>
                                       <div>
                                          <p class="mb-1">Coupon Type :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($coupon_details->coupon_percentage) && !empty($coupon_details->coupon_percentage)) ? 'Percentage - '.$coupon_details->coupon_percentage.'%' : ((isset($coupon_details->coupon_amount) && !empty($coupon_details->coupon_amount)) ? 'Amount - '.$coupon_details->coupon_amount : '')); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Duration :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($coupon_details->duration) && !empty($coupon_details->duration)) ? ucwords($coupon_details->duration) : '').((isset($coupon_details->duration_in_months ) && !empty($coupon_details->duration_in_months ) && ($coupon_details->duration == 'repeating')) ? ' (<b>'.$coupon_details->duration_in_months.'</b> Months)' : '');  ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Status :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($coupon_details->status) && !empty($coupon_details->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></h5>
                                       </div>
                                       
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                     <!-- end chat-leftsidebar -->
                     <div class="w-100 user-chat mt-4 mt-sm-0 ms-lg-1">
                        <div class="card">
                           <div class="p-3 px-lg-4 border-bottom">
                              <div class="row">
                                 <div class="col-md-12 col-12">
                                    <h5 class="font-size-16 mb-1 text-truncate"><a href="#" class="text-reset ">Coupon Used Users</a>
                                    <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url(); ?>admin/coupons"> <i class="fa fa-arrow-left"> </i> Back to Coupons</a>
                                 </h5>
                                 </div>
                              </div>
                           </div>
                           <div>
                              <div class="chat-conversation py-3">
                                 <div class="card-body p-4">
                                    <div>
                                       <div class="table-responsive table-card mb-3">
                                          <div class="row">
                                             <p> If the duration value is: </p>
                                             <ul>
                                                <li><b>Forever</b>- Applies to all charges from a subscription with this coupon applied.</li>
                                                <li><b>Once </b>- Applies to the first charge from a subscription with this coupon applied.</li>
                                                <li><b>Repeating</b> - Applies to charges in the first specified  months in the brackets from a subscription with this coupon applied.</li>
                                             </ul>
                                             
                                          </div>
                                          <table class="table table-centered " style="border-collapse: collapse; width: 100%;">
                                             <thead class="table-light">
                                                <tr>
                                                   <th class="sort" data-sort="Sl No" scope="col">Sl. No</th>
                                                   <th class="sort" data-sort="Name" scope="col">Customer Details</th>
                                                   <th class="sort" data-sort="Type" scope="col">Package Details</th>
                                                   <th class="sort" data-sort="Show Frontend" scope="col">Subscription Id</th>
                                                   <th class="sort" data-sort="Status" scope="col">Charged Amount</th>
                                                   <th scope="col">Redeemed Date</th>
                                                </tr>
                                             </thead>
                                             <tbody class="list form-check-all">
                                             <?php
                                             $coupon_user_users = (isset($coupon_id) && !empty($coupon_id)) ? $this->AdminModel->list_coupon_used_users($coupon_id) : '';
                                                if(isset($coupon_user_users) && !empty($coupon_user_users)) {
                                                   $row=1;
                                                   foreach($coupon_user_users as $list) {
                                                      $customer_details = (isset($list->customer_id) && !empty($list->customer_id)) ? $this->AdminModel->customer_details($list->customer_id) : '';
                                                      $package_details = (isset($list->package_id) && !empty($list->package_id)) ? $this->AdminModel->get_package_details($list->package_id) : '';
                                             ?>
                                                      <tr>
                                                         <th><?php echo $row; ?></th>
                                                         <td >
                                                            <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '') .' '.((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?><br>
                                                            <?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>
                                                         </td>

                                                         <td>
                                                            <?php echo ((isset($package_details->name) && !empty($package_details->name)) ? $package_details->name : ''); ?><?php echo ((isset($package_details->time_period) && !empty($package_details->time_period) && ($package_details->time_period == 1)) ? ' / Month' : ' / Year'); ?><br>
                                                            <?php echo ((isset($package_details->no_of_designer) && !empty($package_details->no_of_designer)) ? '( '.$package_details->no_of_designer.' designer )' : ''); ?><br>
                                                            <?php echo ((isset($package_details->price) && !empty($package_details->price)) ? 'Price : $'.$package_details->price : ''); ?> 
                                                         </td>

                                                         <td>
                                                            <?php echo ((isset($list->subscription_id) && !empty($list->subscription_id)) ? $list->subscription_id : ''); ?>
                                                            
                                                         </td>

                                                         <td>
                                                            <?php echo ((isset($list->charged_amount) && !empty($list->charged_amount)) ? '$'.$list->charged_amount : ''); ?>
                                                               
                                                         </td>
                                                         
                                                         <td>
                                                            <?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?>
                                                         </td>
                                                      </tr>
                                             <?php
                                                      $row++;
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
                     </div>
                  </div>
                  <!-- End d-lg-flex  -->

               </div>
               <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            <?php
               $this->load->view('admin/includes/footer');
            ?>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php
         $this->load->view('admin/includes/foot');
      ?>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
      <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
      <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
      <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

      <script type="text/javascript">
         $(document).ready( function () {
            var BASE_URL = "<?php echo base_url(); ?>";

            $(document).on('click',".changestatus", function () {
               var data_id = $(this).attr("data-id");
               var data_name = $(this).attr("data-name");
               var data_label = $(this).attr("data-label");
               var user_status = $(this).attr("data-status");
               var data_table = $(this).attr("data-table");
               var url, titlel;
               var new_status;
               var new_class;
               var old_class;
               var new_html;
               var message;

               if (user_status == 'active') {
                  message = "The "+data_label + " "+data_name+ " will become Deactive!";
                  url = BASE_URL + "admin/deactivate_coupon";
                  title = 'Do Active';
                  new_status = 'deactive';
                  new_class = 'btn-danger';
                  old_class = 'btn-success';
                  new_html = '<i class="glyph-icon icon-edit"></i> Inactive ';

               } else {
                  message = "The "+data_label + " "+data_name+ " will become Active!";
                  url = BASE_URL + "admin/activate_coupon";
                  title = 'Do Inactive';
                  new_status = 'active';
                  new_class = 'btn-success';
                  old_class = 'btn-danger';
                  new_html = '<i class="glyph-icon icon-edit"></i> Active ';

               }
               var status = $(this);

               swal({
                  title: "Are you sure?",
                  text: message,
                  type: "warning",
                  showCancelButton: true,
                  confirmButtonColor: '#DD6B55',
                  confirmButtonText: 'Yes, I am sure!',
                  cancelButtonText: "No, cancel it!",
                  closeOnConfirm: true,
                  closeOnCancel: false
               },
               function(isConfirm) {
                  if (isConfirm) {
                     // window.location.href = url;
                     $.ajax({
                        type: "POST",
                        data: {
                           'data_id': data_id,
                           'data_field': 'status',
                           'table': data_table
                        },
                        url: url,
                        dataType: 'json',
                        success: function (data) {
                           swal({
                              title: 'Success!',
                              timer: 2000,
                              text: "The "+data_label + " "+data_name+ " status has got "+ new_status + ' !',
                              // text: 'Activated Successfully!',
                              type: 'success'
                           }),
                           setTimeout(function(){
                              location.reload();
                           }, 3000);

                        }
                     });
                  } else {
                     // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                     swal({
                        title: 'Cancelled!',
                        timer: 1000,
                        // text: 'This User has got ' + new_status + ' !',
                        text:  "The "+data_label + " "+data_name+ " Status is still " + user_status.substr(0,1).toUpperCase()+user_status.substr(1),
                        type: 'error'
                     });
                     setTimeout(function(){
                        location.reload();
                     }, 500);
                  }
               });


            });
            $(document).on('click',".delete_coupon", function () {
               var element = $(this);
               var datavalue = $(this).attr('data-id');
               var data_text = "Coupon";
               // alert(datavalue);
               var url = BASE_URL + "admin/delete_coupon";
               if(typeof(datavalue) != "undefined" && datavalue !== null){
                  swal({
                     title: "Are you sure?",
                     text: "You want to delete the "+ data_text +"!",
                     type: "warning",
                     showCancelButton: true,
                     confirmButtonColor: '#DD6B55',
                     confirmButtonText: 'Yes, I am sure!',
                     cancelButtonText: "No, cancel it!",
                     closeOnConfirm: true,
                     closeOnCancel: false
                  },
                  function(isConfirm) {
                     if (isConfirm) {
                        // window.location.href = url;
                        // location.reload();
                        $.ajax({
                           type: "POST",
                           data: {
                              'data_id': datavalue,
                              // 'data_type': 'order',
                              //'table': 'tax_settings'
                            },
                           url: url,
                           dataType: 'json',
                           success: function (data) {
                              if(data.status == 1){
                                 swal({
                                    title: 'Success!',
                                    timer: 3000,
                                    text: 'Deleted Successfully!',
                                    type: 'success'
                                 });
                                 setTimeout(function(){
                                       location.reload();
                                    }, 5000);
                              }else{
                                 swal({
                                    title: 'Failed!',
                                    timer: 2000,
                                    text: 'Failed to Delete!',
                                    // text: data.message,
                                    type: 'error'
                                 });
                              }
                           }
                        });
                     } else {
                        // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                        swal({
                           title: 'Cancelled!',
                           timer: 1000,
                           // text: 'This User has got ' + new_status + ' !',
                           text:  "The "+ data_text +" has not Deleted",
                           type: 'error'
                        });
                     }
                  });
               }

            });
         });

      </script>

   </body>
</html>
