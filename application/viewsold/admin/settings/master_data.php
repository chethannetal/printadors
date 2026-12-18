<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Master Data | Printadors';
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
   </head>
   <body>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php 
            $this->load->view('admin/includes/header'); 
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php 
            $data['page'] = 'settings';
            $data['sub_page'] = 'master_data';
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
                           <h4 class="mb-0">Master Data Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Master Data Settings</li>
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
                              <h4 class="card-title">Master Data Settings</h4>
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
                                 <div class="col-xxl-12">
                                    <div class="card mt-xxl-n5">
                                       <div class="card-header">
                                          <ul class="nav nav-tabs-custom rounded card-header-tabs border-bottom-0" role="tablist">
                                             <li class="nav-item">
                                                <a class="nav-link text-body active" data-bs-toggle="tab" href="#category" role="tab">
                                                   <i class="fas fa-home"></i>
                                                   Category
                                                </a>
                                             </li>
                                             <li class="nav-item">
                                                <a class="nav-link text-body" data-bs-toggle="tab" href="#subcategory" role="tab">
                                                   <i class="fas fa-home"></i>
                                                   Sub Category
                                                </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#medium" role="tab">
                                                     <i class="far fa-user"></i>
                                                     Medium Type
                                                 </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#priority" role="tab">
                                                     <i class="far fa-user"></i>
                                                     Priority
                                                 </a>
                                             </li>
                                          </ul>
                                       </div>
                                       <div class="card-body p-4">
                                          <div class="tab-content">
                                             <div class="tab-pane active" id="category" role="tabpanel">

                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#categoryModal">
                                                            Add Category
                                                         </button>
                                                      </div>
                                                      <table class="table align-middle table-nowrap mb-0" id="customerTable">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php 
                                                            $category_list = $this->AdminModel->category_list();
                                                            if($category_list) { 
                                                            $row=1;
                                                               foreach($category_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->slug) && !empty($list->slug)) ? $list->slug : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="dropdown-item changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="category" data-label="Category Type" data-status="active" data-table="pcategory">De-activate</a>' : '<a class="dropdown-item changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="category" data-label="Category Type" data-status="suspended" data-table="pcategory">Activate</a>'); ?>
                                                                              <a class="dropdown-item edit_category" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
                                                                           </div>
                                                                        </div>
                                                                     </td>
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
                                             <!--end tab-pane-->

                                             <div class="tab-pane" id="subcategory" role="tabpanel">

                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#subcategoryModal">
                                                            Add Sub Category
                                                         </button>
                                                      </div>
                                                      <table class="table align-middle table-nowrap mb-0" id="customerTable">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Category Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Sub Category Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="name" scope="col">Price</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php 
                                                            $sub_category_list = $this->AdminModel->sub_category_list();
                                                            if($sub_category_list) { 
                                                            $row=1;
                                                               foreach($sub_category_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <?php 
                                                                        $category_details = ($list->category_id) ? $this->AdminModel->get_category_details($list->category_id) : ''; 
                                                                     ?>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->slug) && !empty($list->slug)) ? $list->slug : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->price) && !empty($list->price)) ? $list->price : '0.00'); ?></td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="dropdown-item changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="sub_category" data-label="Sub Category Type" data-status="active" data-table="psub_category">De-activate</a>' : '<a class="dropdown-item changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="sub_category" data-label="Sub Category Type" data-status="suspended" data-table="psub_category">Activate</a>'); ?>
                                                                              <a class="dropdown-item edit_sub_category" href="javascript:void(0);" data-name="<?php echo $list->name; ?>" data-category="<?php echo $list->category_id; ?>"  data-id="<?php echo $list->id; ?>" data-price="<?php echo ((isset($list->price) && !empty($list->price)) ? $list->price : ''); ?>">Edit</a>
                                                                           </div>
                                                                        </div>
                                                                     </td>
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
                                             <!--end tab-pane-->
                                             <div class="tab-pane" id="medium" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#mediumModal">
                                                         Add Medium
                                                         </button>
                                                      </div>
                                                      <table class="table align-middle table-nowrap mb-0" id="customerTable">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Medium Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php 
                                                            $medium_list = $this->AdminModel->get_data_list('medium');
                                                            if($medium_list) { 
                                                            $row=1;
                                                               foreach($medium_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->slug) && !empty($list->slug)) ? $list->slug : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="dropdown-item changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="medium" data-label="Medium Type" data-status="active" data-table="data_list">De-activate</a>' : '<a class="dropdown-item changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="medium" data-label="Medium Type" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                              <a class="dropdown-item edit_medium" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
                                                                           </div>
                                                                        </div>
                                                                     </td>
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
                                             <div class="tab-pane" id="priority" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#priorityModal">
                                                         Add Priority Type
                                                         </button>
                                                    
                                                      </div>
                                                      <table class="table align-middle table-nowrap mb-0" id="customerTable">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Priority Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php 
                                                            $priority_list = $this->AdminModel->get_data_list('priority');
                                                            if($priority_list) { 
                                                            $row=1;
                                                               foreach($priority_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->slug) && !empty($list->slug)) ? $list->slug : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <div class="dropdown">
                                                                           <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                              <i class="uil uil-ellipsis-v"></i>
                                                                           </a>
                                                                           <div class="dropdown-menu dropdown-menu-end">
                                                                              <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="dropdown-item changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="priority" data-label="Priority Type" data-status="active" data-table="data_list">De-activate</a>' : '<a class="dropdown-item changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="priority" data-label="Priority Type" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                              <a class="dropdown-item edit_priority" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
                                                                           </div>
                                                                        </div>
                                                                     </td>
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
                                             <!--end tab-pane-->
                                          
                                          </div>
                                       </div>
                                    </div>
                                    <!--end row-->
                        
                                 </div><!-- container-fluid -->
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
      <div id="categoryModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_category_fields" method="post" action="<?php echo base_url(); ?>admin/manage_category" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="category_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Category</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Category Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Category Name" name="category_name">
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
      <div id="subcategoryModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_sub_category_fields" method="post" action="<?php echo base_url(); ?>admin/manage_sub_category" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="sub_category_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Sub Category</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Select Category</label>
                           <select class="form-select form-control category" name="category_id">
                              <option value="">Select category</option>
                              <?php
                                 if($category_list) { 
                                    foreach($category_list as $list) {
                              ?>
                              <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                              <?php 
                                    }
                                 }
                              ?>       
                           </select>
                        </div>                      
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Sub Category Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Sub Category Name" name="sub_category_name">
                        </div>                      
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Price</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter price" name="price">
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
      <div id="mediumModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_medium_fields" method="post" action="<?php echo base_url(); ?>admin/manage_medium" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="data_type" value="medium">
               <input type="hidden" class="form-control" name="medium_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Medium</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Medium Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Medium Name" name="medium_name">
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
      <div id="priorityModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_priority_fields" method="post" action="<?php echo base_url(); ?>admin/manage_priority" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="data_type" value="priority">
               <input type="hidden" class="form-control" name="priority_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Priority</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Priority Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Priority Name" name="priority_name">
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
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php 
         $this->load->view('admin/includes/foot'); 
      ?>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

      <script type="text/javascript">
         $(document).ready( function () {

            var BASE_URL = "<?php echo base_url(); ?>";
            $('.validate_medium_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  medium_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $('.validate_priority_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  priority_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $('.validate_category_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  category_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $('.validate_sub_category_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  sub_category_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  category_id: {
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
                     }
                  },
               }
            });

            $(document).on('click',".edit_medium", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Medium";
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
                        $('[name="medium_id"]').val(data_id);
                        $('[name="medium_name"]').val(data_name);
                        $('#mediumModal').modal('show');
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

            $(document).on('click',".edit_priority", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Priority";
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
                        $('[name="priority_id"]').val(data_id);
                        $('[name="priority_name"]').val(data_name);
                        $('#priorityModal').modal('show');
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

            $(document).on('click',".edit_category", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Category";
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
                        $('[name="category_id"]').val(data_id);
                        $('[name="category_name"]').val(data_name);
                        $('#categoryModal').modal('show');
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

            $(document).on('click',".edit_sub_category", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_category = $(this).data('category');
               var data_price = $(this).data('price');
               var data_text = "Sub Category";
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
                        $('[name="sub_category_id"]').val(data_id);
                        $('[name="sub_category_name"]').val(data_name);
                        $('[name="price"]').val(data_price);
                        $(".category option[value="+data_category+"]").attr('selected', 'selected');
                        $('#subcategoryModal').modal('show');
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

            $(document).on('click',".changestatus", function () {
               var data_id = $(this).attr("data-id");
               var data_type = $(this).attr("data-type");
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
                  url = BASE_URL + "admin/ajax_ban";
                  title = 'Do Active';
                  new_status = 'deactive';
                  new_class = 'btn-danger';
                  old_class = 'btn-success';
                  new_html = '<i class="glyph-icon icon-edit"></i> Inactive ';

               } else {
                  message = "The "+data_label + " "+data_name+ " will become Active!";
                  url = BASE_URL + "admin/ajax_unban";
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
         });
      </script>
   </body>
</html>