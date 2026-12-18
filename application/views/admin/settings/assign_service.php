<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Assign Service | Printadors';
         $this->load->view('admin/includes/head',$data); 
      ?>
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
                           <h4 class="mb-0">Assign Service to Package</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Assign Services</li>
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
                              <h4 class="card-title">Assigning services to <?php echo ((isset($packages->name) && !empty($packages->name)) ? $packages->name : ''); ?> Package <a href="<?php echo base_url(); ?>admin/package_settings" class="btn btn-sm btn-primary float-end " > <i class="fa fa-arrow-left"> </i> Back to Package</a></h4>
                              <div class="row">
                                 <div class="col-lg-12 ms-lg-auto">
                                    <div class="mt-5 mt-lg-4">
                                       <form class="form-horizontal bordered-row" action="<?php echo base_url(); ?>admin/manage_assign_services" method="post" autocomplete="off">
                                          <input type="hidden" name="pkg_id" value="<?php echo $packages->id; ?>">
                                          <div class="mb-3">
                                             
                                             <div class="setting-item">
                                                <table class="table align-middle table-nowrap mb-0" id="customerTable">
                                                   <thead class="table-light">
                                                      <tr>
                                                         <th class="sort" data-sort="Sl No" scope="col">Sl. No</th>
                                                         <th class="sort" data-sort="Name" scope="col">Services</th>
                                                         <th scope="col">Action</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody class="list form-check-all">
                                                   <?php 
                                                      if($list_services){
                                                         $row = 1;
                                                         foreach($list_services as $service){
                                                            $check_pack = $this->AdminModel->check_package_service($packages->id,$service->id); 
                                                   ?>

                                                            <tr>
                                                               <th scope="row"><?php echo $row; ?></th>
                                                               <td>
                                                                  <div class="d-flex align-items-center">
                                                                     <div class="flex-grow-1 ms-2 name"><?php echo ((isset($service->name) && !empty($service->name)) ? $service->name : ''); ?>
                                                                     </div>
                                                                  </div>
                                                               </td>
                                                               <td>
                                                                  <div class="checkbox">
                                                                     <input id="demo-form-checkbox-<?php echo $row; ?>" class="magic-checkbox" name="ser_id[]" type="checkbox" value="<?php echo ((isset($service->id) && !empty($service->id)) ? $service->id : ''); ?>" <?php echo (isset($check_pack->id) && !empty($check_pack->id)) ? 'checked="checked"': ''; ?>>
                                                                     <label for="demo-form-checkbox-<?php echo $row; ?>"></label>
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
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <?php 
         $this->load->view('admin/includes/foot'); 
      ?>
   </body>
</html>