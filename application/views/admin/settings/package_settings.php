<!doctype html>
<html lang="en">
   <head>
      <?php
         $data['title'] = 'Package Settings | Printadors';
         $this->load->view('admin/includes/head',$data);
      ?>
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
            $data['page'] = 'settings';
            $data['sub_page'] = 'package_settings';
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
                           <h4 class="mb-0">Package Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Package Settings</li>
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
                              <h4 class="card-title">Package Settings</h4>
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
                                          <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                             <li class="nav-item">
                                                <a class="nav-link text-body active" data-bs-toggle="tab" href="#personalDetails" role="tab">
                                                   <i class="fas fa-home"></i>
                                                   Services
                                                </a>
                                             </li>
                                             <li class="nav-item">
                                                <a class="nav-link text-body" data-bs-toggle="tab" href="#changePassword" role="tab">
                                                   <i class="far fa-user"></i>
                                                   Packages
                                                </a>
                                             </li>
                                          </ul>
                                       </div>
                                       <div class="card-body p-4">
                                          <div class="tab-content">
                                             <div class="tab-pane active" id="personalDetails" role="tabpanel">

                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1">
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#serviceModal">
                                                            Add Service
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="Sl No" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="Name" scope="col">Services</th>
                                                               <th class="sort" data-sort="Description" scope="col">Description</th>
                                                               <th class="sort" data-sort="Show Frontend" scope="col">Show Frontend</th>
                                                               <!-- <th class="sort" data-sort="Package" scope="col">Package</th> -->
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            if($service_list) {
                                                               $row=1;
                                                               foreach($service_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <th scope="row"><?php echo $row; ?></th>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?>
                                                                           </div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="description"><?php echo ((isset($list->description) && !empty($list->description)) ? $list->description : ''); ?></td>
                                                                     <td class="show_frontend"><?php echo ((isset($list->show_frontend) && !empty($list->show_frontend)) ? "Yes" : 'No'); ?></td>
                                                                     <!-- <td class="package">
                                                                     <?php
                                                                        //$list_package = $this->CommonModel->list_package_by_time_priod(1);
                                                                        //if($list_package){
                                                                           //foreach($list_package as $pack){
                                                                              //$check_pack = $this->AdminModel->check_package_service($pack->id,$list->id);
                                                                     ?>
                                                                              <div class="form-check">
                                                                                 <label class="form-check-label" for="formCheck1">
                                                                                    <input class="form-check-input assign_to_package" type="checkbox" id="formCheck1" name="output_file[]" data-packid="<?php //echo ((isset($pack->id) && !empty($pack->id)) ? $pack->id : ''); ?>" data-serid="<?php //echo $list->id; ?>" data-psid="<?php //echo ((isset($check_pack->id) && !empty($check_pack->id)) ? $check_pack->id : ''); ?>" <?php //echo (isset($check_pack->id) && !empty($check_pack->id)) ? 'checked="checked"': ''; ?>>
                                                                                    <?php //echo ((isset($pack->name) && !empty($pack->name)) ? $pack->name : ''); ?>
                                                                                 </label>
                                                                              </div>
                                                                     <?php
                                                                           //}
                                                                        //}
                                                                     ?>
                                                                     </td> -->
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <a class="dropdown-item edit_service" href="javascript:void(0);" data-id="<?php echo $list->id; ?>" data-name="<?php  echo (isset($list->name) && !empty($list->name)) ? $list->name : ''; ?>" data-description="<?php  echo (isset($list->description) && !empty($list->description)) ? $list->description : ''; ?>" data-front="<?php  echo (isset($list->show_frontend) && !empty($list->show_frontend)) ? $list->show_frontend : ''; ?>">Edit</a>
                                                                              <a class="dropdown-item remove_service_data" href="javascript:void(0);" data-id="<?php echo $list->id; ?>">Delete</a>
                                                                           </div>
                                                                        </div>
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
                                             <!--end tab-pane-->
                                             <div class="tab-pane" id="changePassword" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1">
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#packageModal">
                                                            Add Package
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="Sl No" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Package Name</th>
                                                               <th class="sort" data-sort="Description" scope="col">Description</th>
                                                               <th class="sort" data-sort="Designer" scope="col">No of Designer</th>
                                                               <th class="sort" data-sort="duration" scope="col">Duration(in Month)</th>
                                                               <th class="sort" data-sort="price" scope="col">Price</th>
                                                               <th class="sort" data-sort="price" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            if($list_package) {
                                                               $row=1;
                                                               foreach($list_package as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td><?php echo $row; ?></td>
                                                                     <td><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></td>
                                                                     <td><?php echo ((isset($list->description) && !empty($list->description)) ? $list->description : ''); ?></td>
                                                                     <td><?php echo ((isset($list->no_of_designer) && !empty($list->no_of_designer)) ? $list->no_of_designer : ''); ?></td>
                                                                     <td><?php echo ((isset($list->time_period) && !empty($list->time_period)) ? $list->time_period : ''); ?></td>
                                                                     <td><?php echo ((isset($list->price) && !empty($list->price)) ? '$'.$list->price : ''); ?></td>
                                                                     <td><?php echo ((isset($list->status) && !empty($list->status)) ? ucfirst($list->status) : ''); ?></td>
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <a class="dropdown-item" href="<?php echo base_url(); ?>admin/assign_services/<?php echo $list->id;?>" data-id="<?php echo $list->id; ?>">Assign Service</a>
                                                                              <a class="dropdown-item edit_package" href="javascript:void(0);" data-name="<?php echo $list->name; ?>" data-description="<?php echo $list->description; ?>" data-product="<?php echo $list->product_id; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
                                                                              <a class="dropdown-item remove_package_data" href="javascript:void(0);" data-id="<?php echo $list->id; ?>">Delete</a>
                                                                           </div>
                                                                        </div>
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
                                             <!--end tab-pane-->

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
      <div id="serviceModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="form-horizontal pad15L pad15R bordered-row validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_package_service" enctype="multipart/form-data" autocomplete="off">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Service</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Service Name</label>
                           <input type="text" class="form-control" placeholder="Enter Service name" name="service_name">
                           <input type="hidden" class="form-control" placeholder="Enter Service Id" name="service_id">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Service Description</label>
                           <input type="text" class="form-control" placeholder="Enter Service Description" name="service_description">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3">

                           <label for="addaddress-Name" class="form-label"><input class="form-check-input" type="checkbox" role="switch"  name="show_frontend"  value="1" /> Show Frontend</label>
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-success">Save</button>
                  </div>
               </form>
            </div><!-- /.modal-content -->
         </div><!-- /.modal-dialog -->
      </div><!-- /.modal -->
      <div id="packageModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="form-horizontal pad15L pad15R bordered-row validate_package_fields" method="post" action="<?php echo base_url(); ?>admin/manage_package" enctype="multipart/form-data" autocomplete="off">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add Package</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Package Name</label>
                           <input type="text" class="form-control" placeholder="Enter Package Name" name="package_name">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Package Description</label>
                           <input type="text" class="form-control" placeholder="Enter Package Descripton" name="package_description">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">No Of Designer</label>
                           <select class="form-control form-select" name="no_of_designer">
                              <option value="">Select no of Designer</option>
                              <option value="1">1</option>
                              <option value="2">2</option>
                              <option value="3">3</option>
                              <option value="4">4</option>
                           </select>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Duration(in month)</label>
                           <select class="form-control form-select" name="time_period">
                              <option value="">Select time period</option>
                              <option value="1">1month</option>
                              <option value="12">12month</option>
                           </select>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Price</label>
                           <input type="text" class="form-control" placeholder="Enter price" name="price">
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-success">Save</button>
                  </div>
               </form>
            </div><!-- /.modal-content -->
         </div><!-- /.modal-dialog -->
      </div>

      <div id="editpackageModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="form-horizontal pad15L pad15R bordered-row validate_edit_package_fields" method="post" action="<?php echo base_url(); ?>admin/manage_package" enctype="multipart/form-data" autocomplete="off">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add Package</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Package Name</label>
                           <input type="text" class="form-control" placeholder="Enter Package Name" name="package_name">
                           <input type="hidden" class="form-control" name="package_id" placeholder="Enter package Name">
                           <input type="hidden" class="form-control" name="product_id" placeholder="Enter package Name">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Package Description</label>
                           <input type="text" class="form-control" placeholder="Enter Package Descripton" name="package_description">
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="submit" class="btn btn-success">Save</button>
                  </div>
               </form>
            </div><!-- /.modal-content -->
         </div><!-- /.modal-dialog -->
      </div>

      <!-- Modal End -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php
         $this->load->view('admin/includes/foot');
      ?>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
      <script type="text/javascript">
         $(document).ready( function () {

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

                   service_name: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
                   service_description: {
                       validators: {
                           notEmpty: {
                               message: 'The field is required '
                           },
                       }
                   },
               }
            });

            $(document).on('click',".edit_service", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_description = $(this).data('description');
               var data_front = $(this).data('front');
               var data_text = "Package Service";
               if(typeof(data_id) != "undefined" && data_id !== null){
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
                        $('[name="service_id"]').val(data_id);
                        $('[name="service_name"]').val(data_name);
                        $('[name="service_description"]').val(data_description);
                        //$('[name="edit_show_frontend"]').val(data_front);
                        if(data_front){
                           $('[name="show_frontend"]').prop( "checked", true );
                        }
                        $('#serviceModal').modal('show');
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

            $(document).on('click',".remove_service_data", function () {
               var element = $(this);
               var datavalue = $(this).attr('data-id');
               var data_text = "Package Services";
               // alert(datavalue);
               var url = BASE_URL + "admin/delete_service";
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
