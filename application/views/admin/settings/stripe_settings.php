<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Stripe Settings | Printadors';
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
            $data['sub_page'] = 'stripe_settings';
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
                           <h4 class="mb-0">Payment Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Payment Settings</li>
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
                              <h4 class="card-title">Payment Settings</h4>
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
                                 <div class="col-lg-12 ms-lg-auto">
                                    <div class="mt-5 mt-lg-4">
                                       <?php
                                          $stripe_test_secret_key = (!empty($this->aauth->get_system_var('stripe_test_secret_key')) ? $this->aauth->get_system_var('stripe_test_secret_key') : '');
                                          $stripe_test_publishable_key = (!empty($this->aauth->get_system_var('stripe_test_publishable_key')) ? $this->aauth->get_system_var('stripe_test_publishable_key') : '');
                                          $stripe_live_secret_key = (!empty($this->aauth->get_system_var('stripe_live_secret_key')) ? $this->aauth->get_system_var('stripe_live_secret_key') : '');
                                          $stripe_live_publishable_key = (!empty($this->aauth->get_system_var('stripe_live_publishable_key')) ? $this->aauth->get_system_var('stripe_live_publishable_key') : '');
                                          $stripe_sandbox_mode = (!empty($this->aauth->get_system_var('stripe_sandbox_mode')) ? $this->aauth->get_system_var('stripe_sandbox_mode') : '');
                                       ?>
                                       <form class="form-horizontal" action="<?php echo base_url(); ?>admin/stripe_settings" method="POST" autocomplete="off">
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Sandbox Mode:</label>
                                             <div class="col-md-10">
                                                <div class="form-check form-switch">
                                                   <input class="form-check-input" type="checkbox" role="switch" id="directMessage" name="stripe_sandbox_mode" <?php if ($stripe_sandbox_mode) { echo 'checked'; } ?> />
                                                </div>
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Stripe Test Secret Key:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="stripe_test_secret_key" value="<?php echo (isset($stripe_test_secret_key) && !empty($stripe_test_secret_key)) ? $stripe_test_secret_key : '' ?>">
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Stripe Test Publishable Key:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="stripe_test_publishable_key" value="<?php echo (isset($stripe_test_publishable_key) && !empty($stripe_test_publishable_key)) ? $stripe_test_publishable_key : '' ?>">
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Stripe Live Secret Key:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="stripe_live_secret_key" value="<?php echo (isset($stripe_live_secret_key) && !empty($stripe_live_secret_key)) ? $stripe_live_secret_key : '' ?>">
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Stripe Live Publishable Key:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="stripe_live_publishable_key" value="<?php echo (isset($stripe_live_publishable_key) && !empty($stripe_live_publishable_key)) ? $stripe_live_publishable_key : '' ?>">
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
      <!-- JAVASCRIPT -->
      <?php 
         $this->load->view('admin/includes/foot'); 
      ?>
   </body>
</html>