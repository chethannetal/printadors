<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Mail Settings | Printadors';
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
            $data['sub_page'] = 'mail_settings';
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
                           <h4 class="mb-0">Mail Settings</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Mail Settings</li>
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
                              <h4 class="card-title">Mail Settings</h4>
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
                                          $sendinblue_base_url = (!empty($this->aauth->get_system_var('sendinblue_base_url')) ? $this->aauth->get_system_var('sendinblue_base_url')  : '');
                                          $sendinblue_api_key = (!empty($this->aauth->get_system_var('sendinblue_api_key')) ? $this->aauth->get_system_var('sendinblue_api_key') : '');

                                          $params = array('base_url'=>$sendinblue_base_url,'api_key'=>$sendinblue_api_key,'timeout'=>'');
                                          $transactional_templates = $this->CurlModel->get_transactional_mail_templates();
                                       ?>
                                       <form class="validate_mail_settings" action="<?php echo base_url(); ?>admin/mail_settings" method="POST" autocomplete="off">
                                          <div class="card-header">
                                             <h5 class="card-title text-decoration-underline ">Sendinblue Email API</h5>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Base URL:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="sendinblue_base_url" value="<?php echo (isset($sendinblue_base_url) && !empty($sendinblue_base_url)) ? $sendinblue_base_url : '' ?>">
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">API Key:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="sendinblue_api_key" value="<?php echo (isset($sendinblue_api_key) && !empty($sendinblue_api_key)) ? $sendinblue_api_key : '' ?>">
                                             </div>
                                          </div>

                                          <div class="card-header">
                                             <h5 class="card-title text-decoration-underline ">Transactional Mail Management</h5>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Manage Admin Mail ID:</label>
                                             <div class="col-md-10">
                                                <input class="form-control" type="text" name="admin_email_id" value="<?php echo !empty($this->aauth->get_system_var('admin_email_id'))? $this->aauth->get_system_var('admin_email_id') : ''?>">
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Verification Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="verification_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('verification_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Welcome Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="welcome_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('welcome_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>
                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Password Reset Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="password_reset_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('password_reset_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Username Recovery Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="username_recovery_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('username_recovery_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Order Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_order_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_order_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Design Approval Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="design_approval_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('design_approval_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Subscription Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_subscription_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_subscription_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Cancelled Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="subscription_cancelled_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('subscription_cancelled_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Updated Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="subscription_updated_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('subscription_updated_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <!-- <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Renewal Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="subscription_renewal">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   //$verification_mail_id = $this->aauth->get_system_var('subscription_renewal');
                                                   //if($transactional_templates){
                                                      //foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php //echo $tvalue['id'] ?>" <?php //echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php //echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      //}
                                                   //}
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div> -->

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Payment Success Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="payment_success_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('payment_success_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Payment Failure Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="payment_failure_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('payment_failure_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Cancel Mail for Admin:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="admin_package_cancel_mail_notification">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('admin_package_cancel_mail_notification');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Subscription Change Mail for Admin:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="admin_package_change_mail_notification">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('admin_package_change_mail_notification');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Design Status Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="design_status_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('design_status_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Order Status Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="order_status_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('order_status_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                            ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Assign  Designer Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="assign_designer_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('assign_designer_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Contact Us Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="contact_us_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('contact_us_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Contact Us Reply Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="contact_us_reply_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('contact_us_reply_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>
                                                            
                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Share Printable File Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="share_printable_file_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('share_printable_file_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Contractor Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_contractor_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_contractor_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Customer Invite Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="invite_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('invite_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Designer Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_designer_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_designer_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Designer Manager Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_designer_manager_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_designer_manager_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Order Review Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="order_review_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('order_review_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Customer Intimation Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_customer_intimation_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_customer_intimation_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">New Quote Intimation Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="new_quote_intimation_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('new_quote_intimation_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Completed Order Intimation Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="completed_order_intimation_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('completed_order_intimation_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
                                             </div>
                                          </div>

                                          <div class="mb-3 row">
                                             <label for="example-text-input" class="col-md-2 col-form-label">Additional Final File Uploaded Intimation Mail:</label>
                                             <div class="col-md-10">
                                                <select class="form-control" name="additional_final_file_uploaded_intimation_mail">
                                                   <option value="">Select Template</option>
                                                <?php
                                                   $verification_mail_id = $this->aauth->get_system_var('additional_final_file_uploaded_intimation_mail');
                                                   if($transactional_templates){
                                                      foreach ($transactional_templates as $key => $tvalue) {
                                                ?>
                                                      <option value="<?php echo $tvalue['id'] ?>" <?php echo ($verification_mail_id == $tvalue['id']) ? "selected='selected'" : ''; ?>>
                                                         <?php echo $tvalue['name']; ?>
                                                      </option>
                                                   <?php
                                                      }
                                                   }
                                                ?>

                                                </select>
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
      <script type="text/javascript">
         $(document).ready( function () {
            $('.validate_mail_settings').on('submit', function(e) {
               var bootstrapValidator = $('.validate_mail_settings').data('bootstrapValidator');
               if(bootstrapValidator.isValid()){
                  $('#cover-spin').css("display", "block");
               }
            });
            $('.validate_mail_settings').bootstrapValidator({
                message: 'This value is not valid',

                fields: {

                    sendinblue_base_url: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                    sendinblue_api_key: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                    admin_email_id: {
                        validators: {
                            notEmpty: {
                                message: 'The field is required '
                            },
                        }
                    },
                }
            });
         });
      </script>
   </body>
</html>