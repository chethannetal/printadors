<!doctype html>
<html lang="en">
   <head>
      <?php
         $data['title'] = 'Master Data | Printadors';
         $this->load->view('senior_designermanager/includes/head',$data);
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
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php
            $this->load->view('senior_designermanager/includes/header');
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php
            $data['page'] = 'settings';
            $data['sub_page'] = 'master_data';
            $this->load->view('senior_designermanager/includes/sidebar',$data);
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
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#output_file" role="tab">
                                                     <i class="fas fa-home"></i>
                                                     Output File
                                                 </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#style" role="tab">
                                                     <i class="fas fa-home"></i>
                                                     Style
                                                 </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#orientation" role="tab">
                                                     <i class="fas fa-home"></i>
                                                     Orientation
                                                 </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#reviews_ratings" role="tab">
                                                     <i class="fas fa-star"></i>
                                                     Review questions & answers
                                                 </a>
                                             </li>
                                             <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#other_settings" role="tab">
                                                     <i class="fas fa-home"></i>
                                                     Other Settings
                                                 </a>
                                             </li>
                                             <!-- <li class="nav-item">
                                                 <a class="nav-link text-body" data-bs-toggle="tab" href="#priority" role="tab">
                                                     <i class="far fa-user"></i>
                                                     Priority
                                                 </a>
                                             </li> -->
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
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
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
                                                            $category_list = $this->SeniordesignermanagerModel->category_list();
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
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="category" data-label="Category Type" data-status="active" data-table="pcategory">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="category" data-label="Category Type" data-status="suspended" data-table="pcategory">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_category" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Category Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Sub Category Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Icon</th>
                                                               <th class="sort" data-sort="name" scope="col">Price</th>
                                                               <th class="sort" data-sort="name" scope="col">Options</th>
                                                               <th class="sort" data-sort="name" scope="col">No of days</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            $sub_category_list = $this->SeniordesignermanagerModel->sub_category_list();
                                                            if($sub_category_list) {
                                                            $row=1;
                                                               foreach($sub_category_list as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <?php
                                                                        $category_details = ($list->category_id) ? $this->SeniordesignermanagerModel->get_category_details($list->category_id) : '';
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
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->icon) && !empty($list->icon)) ? "<img src='".base_url().$list->icon."' alt='' style='width: 70px'>" : 'No Icon'); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->price) && !empty($list->price)) ? $list->price : '0.00'); ?></td>
                                                                     <td class="location">
                                                                        <p>Has Mediums : <?php echo ((isset($list->has_mediums) && !empty($list->has_mediums)) ? 'Yes' : 'No'); ?></p>
                                                                        <p>Has Sizes : <?php echo ((isset($list->has_sizes) && !empty($list->has_sizes)) ? 'Yes' : 'No'); ?></p>
                                                                        <p>Has Style : <?php echo ((isset($list->has_style) && !empty($list->has_style)) ? 'Yes' : 'No'); ?></p>
                                                                        <p>Has Orientation : <?php echo ((isset($list->has_orientation) && !empty($list->has_orientation)) ? 'Yes' : 'No'); ?></p>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->due_days) && !empty($list->due_days)) ? $list->due_days : 'N / A'); ?></td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="sub_category" data-label="Sub Category Type" data-status="active" data-table="psub_category">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="sub_category" data-label="Sub Category Type" data-status="suspended" data-table="psub_category">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_sub_category" href="javascript:void(0);" data-name="<?php echo $list->name; ?>" data-category="<?php echo $list->category_id; ?>"  data-id="<?php echo $list->id; ?>" data-price="<?php echo ((isset($list->price) && !empty($list->price)) ? $list->price : ''); ?>" data-due="<?php echo ((isset($list->due_days) && !empty($list->due_days)) ? $list->due_days : ''); ?>" data-icons="<?php echo ((isset($list->icon) && !empty($list->icon)) ? $list->icon : ''); ?>" data-mediums="<?php echo ((isset($list->has_mediums) && !empty($list->has_mediums)) ? $list->has_mediums : ''); ?>" data-sizes="<?php echo ((isset($list->has_sizes) && !empty($list->has_sizes)) ? $list->has_sizes : ''); ?>" data-style="<?php echo ((isset($list->has_style) && !empty($list->has_style)) ? $list->has_style : ''); ?>" data-orientation="<?php echo ((isset($list->has_orientation) && !empty($list->has_orientation)) ? $list->has_orientation : ''); ?>">Edit</a>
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
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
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
                                                            $medium_list = $this->SeniordesignermanagerModel->get_data_list('medium');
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
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="medium" data-label="Medium Type" data-status="active" data-table="data_list">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="medium" data-label="Medium Type" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_medium" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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
                                             <div class="tab-pane" id="output_file" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#outputfileModal">
                                                         Add Output File
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Output File Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            $output_file_list = $this->SeniordesignermanagerModel->get_data_list('output_file');
                                                            if($output_file_list) {
                                                            $row=1;
                                                               foreach($output_file_list as $list) {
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
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="output_file" data-label="Output File" data-status="active" data-table="data_list">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="output_file" data-label="Output File" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_output_file" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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
                                             <div class="tab-pane" id="style" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#styleModal">
                                                         Add Style
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Style Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            $style_list = $this->SeniordesignermanagerModel->get_data_list('style');
                                                            if($style_list) {
                                                            $row=1;
                                                               foreach($style_list as $list) {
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
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="style" data-label="Style" data-status="active" data-table="data_list">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="style" data-label="Style" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_style" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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

                                             <div class="tab-pane" id="orientation" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#orientationModal">
                                                         Add Orientation
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Orientation Name</th>
                                                               <th class="sort" data-sort="name" scope="col">Slug</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            $orientation_list = $this->SeniordesignermanagerModel->get_data_list('orientation');
                                                            if($orientation_list) {
                                                            $row=1;
                                                               foreach($orientation_list as $list) {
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
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="orientation" data-label="Orientation" data-status="active" data-table="data_list">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->name.'" data-type="orientation" data-label="Orientation" data-status="suspended" data-table="data_list">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_orientation" href="javascript:void(0);" data-name="<?php echo $list->name; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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

                                             <div class="tab-pane" id="reviews_ratings" role="tabpanel">
                                                <div>
                                                   <div class="table-responsive table-card mb-3">
                                                      <div class="flex-grow-1" >
                                                         <button type="button" class="btn btn-sm btn-success mb-3" data-bs-toggle="modal" data-bs-target="#reviewModal">
                                                         Add Review Question
                                                         </button>
                                                      </div>
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead class="table-light">
                                                            <tr>
                                                               <th class="sort" data-sort="name" scope="col">Sl. No</th>
                                                               <th class="sort" data-sort="name" scope="col">Question</th>
                                                               <th class="sort" data-sort="name" scope="col">Answers</th>
                                                               <th class="sort" data-sort="location" scope="col">Status</th>
                                                               <th scope="col">Action</th>
                                                            </tr>
                                                         </thead>
                                                         <tbody class="list form-check-all">
                                                         <?php
                                                            $review_questions = $this->SeniordesignermanagerModel->get_review_question_list();
                                                            if($review_questions) {
                                                            $row=1;
                                                               foreach($review_questions as $list) {
                                                         ?>
                                                                  <tr>
                                                                     <td class="location"><?php echo $row++; ?></td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name"><?php echo ((isset($list->question) && !empty($list->question)) ? $list->question : ''); ?></div>
                                                                        </div>
                                                                     </td>
                                                                     <td>
                                                                        <div class="d-flex align-items-center">
                                                                           <div class="flex-grow-1 ms-2 name">
                                                                             <ul>
                                                                            <?php
                                                                              $question_answers = $this->SeniordesignermanagerModel->get_answers_by_question_id($list->id);
                                                                              if($question_answers){
                                                                                foreach($question_answers as $que_ans){
                                                                                  // echo '<li>'.(isset($que_ans->answer) && !empty($que_ans->answer) ? $que_ans->answer : '').'<a href="javascript:void(0);" class="delete_answer_item" data-id="'.((isset($que_ans->id) && !empty($que_ans->id)) ? $que_ans->id : '' ).'" style="margin-left: 5px;"><i class="fas fa-trash"></i> </a></li>';
                                                                                  echo '<li>'.(isset($que_ans->answer) && !empty($que_ans->answer) ? $que_ans->answer : '').'</li>';
                                                                                }
                                                                              }
                                                                            ?>
                                                                            </ul>
                                                                           </div>
                                                                        </div>
                                                                     </td>
                                                                     <td class="location"><?php echo ((isset($list->status) && !empty($list->status)) ? '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>' : '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>'); ?></td>
                                                                     <td>
                                                                        <?php echo ((isset($list->status) && !empty($list->status)) ? '<a class="btn btn-sm btn-danger changestatus" href="javascript:void(0);"  data-id="'.$list->id.'" data-name="'.$list->question.'" data-type="review_question" data-label="Review Question" data-status="active" data-table="review_questions">De-activate</a>' : '<a class="btn btn-sm btn-success changestatus" href="javascript:void(0);" data-id="'.$list->id.'" data-name="'.$list->question.'" data-type="review_question" data-label="Review Question" data-status="suspended" data-table="review_questions">Activate</a>'); ?>
                                                                        <a class="btn btn-sm btn-primary edit_review_question" href="javascript:void(0);" data-name="<?php echo $list->question; ?>"  data-id="<?php echo $list->id; ?>">Edit</a>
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
                                             <div class="tab-pane" id="other_settings" role="tabpanel">
                                                <div class="row">
                                                   <div class="col-lg-12 ms-lg-auto">
                                                      <div class="mt-5 mt-lg-4">
                                                         <?php
                                                            $rush_order_amount = (!empty($this->aauth->get_system_var('rush_order_amount')) ? $this->aauth->get_system_var('rush_order_amount')  : '');
                                                         ?>
                                                         <form action="<?php echo base_url(); ?>seniordesignermanager/other_settings" method="POST" autocomplete="off">
                                                            <div class="mb-3 row">
                                                               <label for="example-text-input" class="col-md-2 col-form-label">Rush Order Amount:</label>
                                                               <div class="col-md-10">
                                                                  <input class="form-control" type="text" name="rush_order_amount" value="<?php echo (isset($rush_order_amount) && !empty($rush_order_amount)) ? $rush_order_amount : '' ?>">
                                                               </div>
                                                            </div>

                                                            <div class="row justify-content-end float-end" >
                                                               <div class="col-sm-12">
                                                                  <div class="d-flex flex-wrap gap-3">
                                                                     <button type="submit" class="btn btn-primary waves-effect waves-light w-md">Submit</button>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                         </form>
                                                      </div>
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
                                                      <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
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
                                                            $priority_list = $this->SeniordesignermanagerModel->get_data_list('priority');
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
               $this->load->view('senior_designermanager/includes/footer');
            ?>
         </div>
         <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <div id="categoryModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_category_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_category" enctype="multipart/form-data" autocomplete="off">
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
               <form class="validate_sub_category_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_sub_category" enctype="multipart/form-data" autocomplete="off">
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
                           <label for="addaddress-Name" class="form-label">Icon</label>
                           <span class="icon"> </span>
                           <input type="file" name="icon" class="form-control">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Price</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter price" name="price">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Due Days</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Due Days" name="due_days">
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label"><input class="form-check-input" type="checkbox" role="switch"  name="has_mediums"  value="1" /> Show Mediums</label>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="has_sizes" class="form-label"><input class="form-check-input" type="checkbox"  name="has_sizes"  value="1" /> Show Sizes</label>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="has_style" class="form-label"><input class="form-check-input" type="checkbox"  name="has_style"  value="1" /> Show Style</label>
                        </div>
                     </div>
                     <div>
                        <div class="mb-3 form-group">
                           <label for="has_orientation" class="form-label"><input class="form-check-input" type="checkbox"  name="has_orientation"  value="1" /> Show Orientation</label>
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
               <form class="validate_medium_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_medium" enctype="multipart/form-data" autocomplete="off">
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
      <div id="outputfileModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_output_file_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_output_file" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="data_type" value="output_file">
               <input type="hidden" class="form-control" name="output_file_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Output File</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Output File Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Output File Name" name="output_file_name">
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
      <div id="styleModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_style_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_style" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="data_type" value="style">
               <input type="hidden" class="form-control" name="style_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Style</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Style Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Style Name" name="style_name">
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

      <div id="orientationModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="validate_orientation_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_orientation" enctype="multipart/form-data" autocomplete="off">
               <input type="hidden" class="form-control" name="data_type" value="orientation">
               <input type="hidden" class="form-control" name="orientation_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Orientation File</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Orientation Name</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Orientation Name" name="orientation_name">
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
               <form class="validate_priority_fields" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_priority" enctype="multipart/form-data" autocomplete="off">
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
      <div id="reviewModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="form-validate" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_question_answer" enctype="multipart/form-data" autocomplete="off">

               <input type="hidden" class="form-control" name="question_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Review Question & Answer</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Question</label>
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Question" name="question">
                        </div>
                    </div>
                    <div>
                      <div class="line_item_attachment mb-4">
                          <div class="inner form-group line_item_attachment_details">
                              <div class="inner mb-3 row">
                                  <div class="col-md-8 col-8">
                                      <label class="form-label">Enter Answer :</label>
                                      <input class=" form-control " placeholder="Enter Answer " name="answer[]">
                                  </div>
                              </div>
                          </div>
                      </div>
                      <a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More Answer</a>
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

      <div id="editreviewModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <form class="edit-form-validate" method="post" action="<?php echo base_url(); ?>seniordesignermanager/manage_question_answer" enctype="multipart/form-data" autocomplete="off">

               <input type="hidden" class="form-control" name="question_id">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Add/Update Review Question & Answer</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3 form-group">
                           <label for="addaddress-Name" class="form-label">Enter Question</label>
                           <input type="hidden" class="form-control" id="addaddress-Name" placeholder="Enter Question" name="question_id">
                           <input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Question" name="question">
                        </div>
                    </div>
                    <div class="answer_data">

                   </div>
                    <div class="edit_more_data">
                      <div class="line_item_attachment mb-4">
                          <div class="inner form-group line_item_attachment_details">
                              <div class="inner mb-3 row">
                                  <div class="col-md-8 col-8">
                                      <label class="form-label">Enter Answer :</label>
                                      <input class=" form-control " placeholder="Enter Answer " name="answer[]">
                                  </div>
                              </div>
                          </div>
                      </div>
                      <a href="javascript:void(0);" class="btn btn-primary add_more_answer">Add More Answer</a>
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
         $this->load->view('senior_designermanager/includes/foot');
      ?>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

      <script type="text/javascript">
         $(document).ready( function () {

            var BASE_URL = "<?php echo base_url(); ?>";

            $(document).on('click','.add_more_file',function(){
                var row_value = $('.form-validate').find('[name="answer[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                  var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                          '<div class="inner mb-3 row">'+
                                              '<div class="col-md-8 col-8">'+
                                                  '<label class="form-label">Enter Answer :</label>'+
                                                  '<input class=" form-control " placeholder="Enter Answer" name="answer[]"></textarea>'+
                                              '</div>'+
                                              '<div class="col-md-2 col-2">'+
                                                  '<div class="d-grid mt-4">'+
                                                      '<a href="javascript:void(0);" class="btn btn-warning delete_file">Delete</a>'+
                                                  '</div>'+
                                              '</div>'+
                                          '</div>';
                  $(this).parent().find(".line_item_attachment").append(file_content);
                }else{
                   swal({
                      title: 'Warning!',
                      timer: 5000,
                      html: true,
                      text: 'You cannot add more than 5 Answers.',
                      type: 'warning'
                   });
                }
                var validator = $('.form-validate').data('bootstrapValidator');
                validator.addField('answer[]');

                $('.form-validate').bootstrapValidator('revalidateField', 'answer[]');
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
                  $(this).parent().parent().parent().remove();
               // }
                $('.form-validate').bootstrapValidator('revalidateField', 'answer[]');
            });

            $('.form-validate').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  question: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  'answer[]':{
                    validators: {
                       notEmpty: {
                          message: 'The field is required '
                       },
                    }
                  }
               }
            });

            $(document).on('click','.add_more_answer',function(){
                var row_value = $('.edit-form-validate').find('[name="answer[]"]').length;
                // alert(row_value);
                if(row_value < 5){
                  var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                          '<div class="inner mb-3 row">'+
                                              '<div class="col-md-8 col-8">'+
                                                  '<label class="form-label">Enter Answer :</label>'+
                                                  '<input class=" form-control " placeholder="Enter Answer" name="answer[]"></textarea>'+
                                              '</div>'+
                                              '<div class="col-md-2 col-2">'+
                                                  '<div class="d-grid mt-4">'+
                                                      '<a href="javascript:void(0);" class="btn btn-warning delete_answer">Delete</a>'+
                                                  '</div>'+
                                              '</div>'+
                                          '</div>';
                  $(this).parent().find(".line_item_attachment").append(file_content);
                }else{
                   swal({
                      title: 'Warning!',
                      timer: 5000,
                      html: true,
                      text: 'You cannot add more than 5 Answers.',
                      type: 'warning'
                   });
                }
                var validator = $('.edit-form-validate').data('bootstrapValidator');
                validator.addField('answer[]');

                $('.edit-form-validate').bootstrapValidator('revalidateField', 'answer[]');
            });

            $(document).on('click','.delete_answer',function(){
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
                  $(this).parent().parent().parent().remove();
               // }
                $('.edit-form-validate').bootstrapValidator('revalidateField', 'answer[]');
            });

            $('.edit-form-validate').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  question: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
                  'answer[]':{
                    validators: {
                       notEmpty: {
                          message: 'The field is required '
                       },
                    }
                  }
               }
            });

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

            $('.validate_output_file_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  output_file_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $('.validate_style_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  style_name: {
                     validators: {
                        notEmpty: {
                           message: 'The field is required '
                        },
                     }
                  },
               }
            });

            $('.validate_orientation_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  orientation_name: {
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
                  due_days: {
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

            $(document).on('click',".edit_review_question", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "review question & answer";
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
                        $('[name="question_id"]').val(data_id);
                        $('[name="question"]').val(data_name);
                        $.ajax({
                            'async': false,
                            type: 'POST',
                            url: '<?php echo base_url(); ?>admin/get_answer_by_question_id',
                            data: {
                                'question_id' : data_id,
                            },
                            datatype : "html",
                            cache: false,
                            success: function (result) {
                                // alert(result);
                                question_answers = result;
                            }
                        });
                        $('.answer_data').html(question_answers);
                        var answer_count = $('.edit-form-validate').find('[name="answer_count"]').val();
                        alert(answer_count);
                        if(typeof(answer_count) != "undefined" && answer_count !== null && (answer_count >= 5)){
                          $('.edit_more_data').css('display','none');
                        }
                        // alert(answer_count);
                        $('#editreviewModal').modal('show');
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

            $(document).on('click',".edit_output_file", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Output File";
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
                        $('[name="output_file_id"]').val(data_id);
                        $('[name="output_file_name"]').val(data_name);
                        $('#outputfileModal').modal('show');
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

            $(document).on('click',".edit_style", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Style";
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
                        $('[name="style_id"]').val(data_id);
                        $('[name="style_name"]').val(data_name);
                        $('#styleModal').modal('show');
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

            $(document).on('click',".edit_orientation", function () {
               var data_id = $(this).data('id');
               var data_name = $(this).data('name');
               var data_text = "Orientation";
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
                        $('[name="orientation_id"]').val(data_id);
                        $('[name="orientation_name"]').val(data_name);
                        $('#orientationModal').modal('show');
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
               var data_due = $(this).data('due');
               var data_mediums = $(this).data('mediums');
               var data_sizes = $(this).data('sizes');
               var data_style = $(this).data('style');
               var data_orientation = $(this).data('orientation');
               var icon = $(this).data('icons');
               icon_img ='<img class="card-img img-fluid" src="<?php echo base_url(); ?>'+icon+'" alt="" style="width:100px">';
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
                        $('[name="due_days"]').val(data_due);
                        $('.icon').html(icon_img);
                        if(data_mediums){
                           $('[name="has_mediums"]').prop( "checked", true );
                        }
                        if(data_sizes){
                           $('[name="has_sizes"]').prop( "checked", true );
                        }
                        if(data_style){
                           $('[name="has_style"]').prop( "checked", true );
                        }
                        if(data_orientation){
                           $('[name="has_orientation"]').prop( "checked", true );
                        }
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
                  url = BASE_URL + "seniordesignermanager/ajax_ban";
                  title = 'Do Active';
                  new_status = 'deactive';
                  new_class = 'btn-danger';
                  old_class = 'btn-success';
                  new_html = '<i class="glyph-icon icon-edit"></i> Inactive ';

               } else {
                  message = "The "+data_label + " "+data_name+ " will become Active!";
                  url = BASE_URL + "seniordesignermanager/ajax_unban";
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
