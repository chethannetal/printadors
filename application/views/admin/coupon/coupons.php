<!doctype html>
<html lang="en">
   <head>
      <?php
         $data['title'] = 'Coupons | Printadors';
         $this->load->view('admin/includes/head',$data);
      ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.css">
        <!-- datepicker css -->
        <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.css">
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
      <style type="text/css">
         .setting-item {
         padding: 20px;
         position: relative;
         }
         .form-control:active, .gridjs-input:active, .form-control:focus, .gridjs-input:focus {
         border-color: #ccd2da;
         box-shadow: 0 1px 1px rgb(226 229 236 / 25%), 0 2px 2px rgb(226 229 236 / 20%), 0 4px 4px rgb(226 229 236 / 15%), 0 8px 8px rgb(226 229 236 / 10%);
         }
      </style>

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
            $data['sub_page'] = 'list_coupons';
            $this->load->view('admin/includes/sidebar',$data);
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
                           <h4 class="mb-0">Coupons</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Coupons</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end page title -->
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="card">
                           <div class="card-body">
                              <h4 class="card-title">Coupons</h4>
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
                                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                                          </button>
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
                                          <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">

                                          </button>
                                       </div>
                                 <?php
                                    }
                                 ?>
                                 <div id="cover-spin">
                                    <div class="loader_content">
                                       <p>Please wait we are processing!...</p>
                                    </div>
                                 </div>
                                 <div class="col-xxl-12">
                                    <div class="card mt-xxl-n5">
                                       <div class="card-header">
                                          
                                       </div>
                                       <div class="card-body p-4">
                                          <div class="row">
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1">
                                                         <button type="button" class="btn btn-sm btn-success mb-3 add_coupon" data-bs-toggle="modal" data-bs-target="#coupon1Modal">
                                                            Add Coupon
                                                         </button>
                                                      </div>
                                                      <div class="row">
                                                         <p> If the duration value is: </p>
                                                         <ul>
                                                            <li><b>Forever</b>- Applies to all charges from a subscription with this coupon applied.</li>
                                                            <li><b>Once </b>- Applies to the first charge from a subscription with this coupon applied.</li>
                                                            <li><b>Repeating</b> - Applies to charges in the first specified  months in the brackets from a subscription with this coupon applied.</li>
                                                         </ul>
                                                         
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="Sl No" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="Name" scope="col">Coupon Code</th>
                                                               <th class="sort" data-sort="Type" scope="col">Coupon Type</th>
                                                               <th class="sort" data-sort="Show Frontend" scope="col">Duration</th>
                                                               <th class="sort" data-sort="Status" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                         $coupons_list = $this->AdminModel->list_coupons();
                                                            if(isset($coupons_list) && !empty($coupons_list)) {
                                                               $row=1;
                                                               foreach($coupons_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <th><?php echo $row; ?></th>
                                                                     <td >
                                                                        <?php echo ((isset($list->coupon_code) && !empty($list->coupon_code)) ? $list->coupon_code : ''); ?>
                                                                     </td>

                                                                     <td>
                                                                        <?php echo ((isset($list->coupon_percentage) && !empty($list->coupon_percentage)) ? 'Percentage - '.$list->coupon_percentage.'%' : ((isset($list->coupon_amount) && !empty($list->coupon_amount)) ? 'Amount - '.$list->coupon_amount : '')); ?>
                                                                           
                                                                     </td>

                                                                     <td>
                                                                        <?php echo ((isset($list->duration) && !empty($list->duration)) ? ucwords($list->duration) : '').((isset($list->duration_in_months ) && !empty($list->duration_in_months ) && ($list->duration == 'repeating')) ? ' (<b>'.$list->duration_in_months.'</b> Months)' : '');  ?>
                                                                        
                                                                     </td>

                                                                     <td>
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?>
                                                                           
                                                                     </td>
                                                                     
                                                                     <td>
                                                                        <a class="btn btn-sm btn-info" href="<?php echo base_url(); ?>admin/view_coupon?id=<?php echo $list->id; ?>">View</a>
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-warning changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->coupon_code.'"  data-label="Coupon Code" data-status="active" data-table="coupon">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->coupon_code.'" data-label="Coupon Code Type" data-status="suspended" data-table="coupon">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-danger delete_coupon" href="javascript:void(0);" data-name="<?php echo $list->coupon_code; ?>"  data-id="<?php echo $list->id; ?>">Delete</a>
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
                                 <!--end row-->

                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end row -->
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

      <!-- Modal -->
      <div id="couponModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="form-horizontal pad15L pad15R bordered-row validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_coupon" enctype="multipart/form-data" autocomplete="off">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Coupon</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Coupon</label>
                           <input type="text" class="form-control coupon_to_upper" id="check_valid_coupon" onkeyup="this.value=removeSpaces(this.value);" placeholder="Enter Coupon Code" name="coupon_code">
                           <span id="valid_coupon_result" style="font-size: 14px;/*margin-top: -20px;*/"></span>
                           <input type="hidden" class="form-control" placeholder="Enter coupon Id" name="coupon_id">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Coupon Description</label>
                           <input type="text" class="form-control" placeholder="Enter Coupon Description" name="coupon_description">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Select Coupon Discount Type</label>
                           <select class="form-select form-control discount_type" name="is_percent">
                              <option value="">Select Discount Type</option>
                              <option value="1">Percentage ( % )</option>
                              <option value="2">Amount</option>
                           </select>
                        </div>
                     </div>
                     <div class="coupon_percentage" style="display: none;">
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Coupon Percentage</label>
                           <input type="text" class="form-control" placeholder="Enter Coupon Percentage" name="coupon_percentage" onkeyup="this.value=onlyIntergerfloat(this.value);">
                        </div>
                     </div>
                     <div class="coupon_amount" style="display: none;">
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Coupon Amount</label>
                           <input type="text" class="form-control" placeholder="Enter Coupon Amount" name="coupon_amount"  onkeyup="this.value=onlyIntergerfloat(this.value);">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Select Duration</label>
                           <select class="form-select form-control duration" name="duration">
                              <option value="">Select Duration</option>
                              <option value="forever">Forever</option>
                              <option value="once">One Time</option>
                              <option value="repeating">Repeating</option>
                           </select>
                        </div>
                     </div>
                     <div class="duration_in_months" style="display: none;">
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Duration in Months</label>
                           <input type="text" class="form-control" placeholder="Enter Duration in Month" name="duration_in_months" onkeyup="this.value=onlyInterger(this.value);">
                        </div>
                     </div>
                     <!-- <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Select Packages</label>
                           <select class="form-select form-control" name="packages[]" multiple multiselect-hide-x="false">
                              <?php
                                 //if($packages){
                                    //foreach($packages as $pack){
                              ?>
                                       <option value="<?php //echo ((isset($pack->product_id) && !empty($pack->product_id)) ? $pack->product_id : ''); ?>"><?php //echo ((isset($pack->name) && !empty($pack->name)) ? $pack->name .' / '. ((isset($pack->time_period) && !empty($pack->time_period) && ($pack->time_period == 1)) ? 'Month' : ((isset($pack->time_period) && !empty($pack->time_period) && ($pack->time_period == 12)) ? 'Year' : '' )) .' ( '. $pack->no_of_designer .' designer )' : '' ); ?></option>
                              <?php
                                    //}
                                 //}
                              ?>
                           </select>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Max. time Coupon per User</label>
                           <input type="text" class="form-control" placeholder="Enter Max. time Coupon per User" name="max_time_coupon_per_user" onkeyup="this.value=onlyInterger(this.value);">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Valid from</label>
                           <input type="text" class="form-control from_date" placeholder="Enter valid from" name="valid_from">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Valid to</label>
                           <input type="text" class="form-control to_date" placeholder="Enter valid to" name="valid_till">
                        </div>
                     </div> -->
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-success">Save</button>
                  </div>
               </form>
            </div><!-- /.modal-content -->
         </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->

      <!-- Modal End -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php
         $this->load->view('admin/includes/foot');
      ?>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.js"></script>
        <!-- datepicker js -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.js"></script>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
    <script src="<?php echo base_url().'assets/';?>multiselect-dropdown.js"></script>
      <script type="text/javascript">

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

         $(document).on( "focusout ", "#check_valid_coupon", function(e){
              // alert(1);
              var url = BASE_URL + "welcome/check_valid_coupon";
              var coupon = $(this).val();
            // alert(referral_code);
              // alert(password);  
              if(typeof(coupon) != "undefined" && coupon != ''){
                $('#valid_coupon_result').html("");
                $('#valid_coupon_result').css('display','block');

                 $.ajax({
                    type: "POST",
                    data: {
                            'coupon': coupon
                          },
                    url: url,
                    dataType: 'json',
                    success: function (data) {
                      if(data.status == 1){
                        // alert('Valid Password');
                       $('#valid_coupon_result').html("<font color='red'>Coupon <b>'"+coupon +"'</b> is already exist. </font>");
                       $('#check_valid_coupon').val('');
                       $('#valid_coupon_result').delay(5000).fadeOut();
                       $('.validate_fields').bootstrapValidator('revalidateField', 'coupon_code');
                      }else{
                        $('#valid_coupon_result').html("<font color='green'>Valid Coupon</font>");

                       $('#valid_coupon_result').delay(2000).fadeOut();
                        // $("input[name=referral_code]").val('');
                        // $('.form-validate').bootstrapValidator('revalidateField', 'referral_code');
                      }
                    }
                 });
              }else{

              }
         });

         $(document).on('click',".add_coupon", function () {
            $('#couponModal').modal('show');
         });
         function onlyInterger(string) {
            return string.replace(/[^0-9]/, '');
         }

         function onlyIntergerfloat(string) {
            // return string.replace(/[^0-9]/, '');
            return string.replace(/[^0-9.]/g, '').replace(/(\..*?)\..*/g, '$1');
         }

         function removeSpaces(string) {
            return string.split(' ').join('');
         }
         $('.coupon_to_upper').keyup(function() {
            this.value = this.value.toLocaleUpperCase();
         });

         $('.from_date').datepicker({
            format: "mm/dd/yyyy",
            autoclose: true,
            todayHighlight: true,
            // startDate: '-0m'
         }).on('change', function(){
             $('.to_date').datepicker('setStartDate', new Date($(this).val()));
         });

         $('.to_date').datepicker({
            format: "mm/dd/yyyy",
            autoclose: true,
            todayHighlight: true,
            // startDate: '-0m'
         }).on('change', function(){
             $('.from_date').datepicker('setEndDate', new Date($(this).val()));
         });

         $(document).ready( function () {
            $(document).on('change',".discount_type", function () {
               var discount_type_value = $(this).val();
               if(discount_type_value == 1){
                  $('.coupon_percentage').css("display", "block");
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'coupon_percentage', true);
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'coupon_amount', false);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'coupon_percentage',true);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'coupon_amount',false);
                  $('.coupon_amount').css("display", "none");
               }else if(discount_type_value == 2){
                  $('.coupon_amount').css("display", "block");
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'coupon_percentage', false);
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'coupon_amount', true);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'coupon_percentage',false);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'coupon_amount',true);
                  $('.coupon_percentage').css("display", "none");
               }
            });
            $(document).on('change',".duration", function () {
               var duration_value = $(this).val();
               if(duration_value == 'repeating'){
                  $('.duration_in_months').css("display", "block");
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'duration_in_months', true);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'duration_in_months',true);
               }else{
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'duration_in_months', false);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'duration_in_months',false);
                  $('.duration_in_months').css("display", "none");
               }
            });

            $(document).on('click',".assign_to_package", function () {
               var service_id = $(this).attr("data-serid");
               var package_id = $(this).attr("data-packid");
               var pack_ser_id = $(this).attr("data-psid");
               var adding_service = 0;
               var removing_service = 0;
               if($(this).prop("checked") == true){
                  adding_service = 1;
                  var url="<?php echo base_url(); ?>admin/assign_service_to_package";
               }else{
                  removing_service = 1;
                  var url="<?php echo base_url(); ?>admin/remove_service_from_package";
               }


               $.ajax({
                  type: "POST",
                  data: {
                     'service_id': service_id,
                     'package_id': package_id,
                     'data_id': pack_ser_id
                  },
                  url: url,
                  dataType: 'json',
                  success: function (data) {
                     if(data.status == 1){
                        if(adding_service == 1){
                           swal({
                              title: 'Success!',
                              timer: 3000,
                              text: 'Successfully Assigned!',
                              type: 'success'
                           });
                           setTimeout(function(){
                                 location.reload();
                              }, 3000);
                        }
                        if(removing_service == 1){
                           swal({
                              title: 'Success!',
                              timer: 3000,
                              text: 'Successfully Removed!',
                              type: 'success'
                           });
                           setTimeout(function(){
                                 location.reload();
                              }, 3000);
                        }

                     }else{
                     }

                  }
               });

            });

            $('.validate_fields').on('submit', function(e) {
               var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
               if(bootstrapValidator.isValid()){
                  $('#cover-spin').css("display", "block");
               }
            });

            $('.validate_package_fields').on('submit', function(e) {
               var bootstrapValidator = $('.validate_package_fields').data('bootstrapValidator');
               if(bootstrapValidator.isValid()){
                  $('#cover-spin').css("display", "block");
               }
            });

            var BASE_URL = "<?php echo base_url(); ?>";

            $('.validate_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                   coupon_code: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
                   coupon_description: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
                   is_percent: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
                   coupon_percentage: {
                     validators: {
                        notEmpty: {
                           enabled: false,
                           message: 'The field is required '
                        },
                     }
                   },
                   coupon_amount: {
                     validators: {
                        notEmpty: {
                           enabled: false,
                           message: 'The field is required '
                        },
                        // regexp: {
                        //    // regexp: /^[0-9]+$/i,
                        //    // regexp: /^[0-9 .!?"]+$/,
                        //    // regexp: /^[0-9]+$/,
                        //    regexp: /^(?!\.)(?!.*\.$)(?!.*?\.\.)[0-9_.]+$/,
                        //    message: 'Please enter correct amount ex. 10, 10.00 tc.,'
                        // }
                     }
                   },

                   duration: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
                   duration_in_months: {
                       validators: {
                           notEmpty: {
                               enabled: false,
                               message: 'The field is required '
                           },
                       }
                   },
               }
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


            $('.validate_package_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  package_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  package_description: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  time_period: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  price: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                        regexp: {
                           // regexp: /^[0-9]+$/i,
                           // regexp: /^[0-9 .!?"]+$/,
                           // regexp: /^[0-9]+$/,
                           regexp: /^(?!\.)(?!.*\.$)(?!.*?\.\.)[0-9_.]+$/,
                           message: 'Please enter correct amount ex. 10, 10.00 tc.,'
                        }
                     }
                  },
               }
            });

            $('.validate_edit_package_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  package_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  package_description: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $(document).on('click',".edit_package", function () {
               var name = $(this).data('name');
               var description = $(this).data('description');
               var id = $(this).data('id');
               var product_id = $(this).data('product');
               var data_text = "Package";
               // url="<?php echo base_url(); ?>edit_qr_quote_request?id="+data_id;
               // var cat_name = $(this).attr("data-catname");
               if(typeof(id) != "undefined" && id !== null){
                  swal({
                     title: "Are you sure?",
                     text: "You want to edit this "+ data_text +" details!",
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
                        $('[name="package_name"]').val(name);
                        $('[name="package_description"]').val(description);
                        $('[name="package_id"]').val(id);
                        $('[name="product_id"]').val(product_id);
                        $('#editpackageModal').modal('show');
                     } else {
                        // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                        swal({
                           title: 'Cancelled!',
                           timer: 1000,
                           // text: 'This User has got ' + new_status + ' !',
                           text:  "This "+ data_text +" has got no changes",
                           type: 'error'
                        });
                     }
                  });
               }

            });

            $(document).on('click',".remove_package_data", function () {
               var element = $(this);
               var datavalue = $(this).attr('data-id');
               var data_text = "Package";
               // alert(datavalue);
               var url = BASE_URL + "admin/delete_package";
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
                                    text: 'Removed Successfully!',
                                    type: 'success'
                                 });
                                 setTimeout(function(){
                                       location.reload();
                                    }, 5000);
                              }else{
                                 swal({
                                    title: 'Failed!',
                                    timer: 2000,
                                    text: 'Failed to Remove!',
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
