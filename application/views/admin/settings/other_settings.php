<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Other Settings | Printadors';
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
            $data['sub_page'] = 'other_settings';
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
                           <h4 class="mb-0">Other Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Other Settings</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end page title -->
                  <div class="row">
                     <div class="col-lg-12">
                        <div id="cover-spin">
                           <div class="loader_content">
                              <p>Please wait we are processing!...</p>
                           </div>
                        </div>
                        <div class="card">
                           <div class="card-body">
                              <h4 class="card-title">Other Settings</h4>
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
                                          $rush_order_amount = (!empty($this->aauth->get_system_var('rush_order_amount')) ? $this->aauth->get_system_var('rush_order_amount')  : '');
                                       ?>
                                       <form action="<?php echo base_url(); ?>admin/other_settings" method="POST" autocomplete="off">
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
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
   </body>
</html>