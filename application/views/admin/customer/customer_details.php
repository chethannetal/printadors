<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Customer Details | Printadors';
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
            $data['page'] = 'customer';
            $this->load->view('admin/includes/sidebar',$data); 
         ?>
         <?php
            $redirect_url = base_url(uri_string());
            $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
            $subscribed = $this->AdminModel->get_customer_subscription($customer_details->user_id);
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
                           <h4 class="mb-0">Customer Profile</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                 <li class="breadcrumb-item active">Customer Profile</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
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
                        $ban = $this->aauth->is_banned($customer_details->user_id);
                     ?>
                  </div>
                  <!-- end page title -->
                  <div class="d-lg-flex mb-4">
                     <div class="chat-leftsidebar card">
                        <div class="p-3 px-4">
                           <div class="d-flex align-items-start">
                              <div class="flex-shrink-0 me-3 align-self-center">
                                 <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-4.jpg" class="avatar-xs rounded-circle" alt="">
                              </div>
                              <div class="flex-grow-1">
                                 <h5 class="font-size-16 mb-1"><a href="#" class="text-reset ">Wecome <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>! <i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i></a></h5>
                                 <p class="text-muted mb-0"><?php echo (!empty($ban)) ? 'Inactive' : 'Active'; ?> - <?php echo (isset($customer_details->subscribed) && !empty($customer_details->subscribed)) ? ((isset($subscribed->package_name) && !empty($subscribed->package_name)) ? $subscribed->package_name : '') : ((isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected)) ? 'Pay as Go' : 'Yet to Subscribe') ; ?></p>
                              </div>
                              
                              <div class="flex-shrink-0">
                                 <div class="dropdown chat-noti-dropdown">
                                    <button class="btn dropdown-toggle py-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="uil uil-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item status changestatus" href="javascript:void(0);" data-user="<?php echo ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''); ?>" data-id="<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>" data-status="<?php echo (!empty($ban)) ? 'suspended' : 'active'; ?>"><?php echo (!empty($ban)) ? 'Activate Account' : 'Deactivate Account'; ?></a>
                                       <!-- <a class="dropdown-item" href="#">Edit</a>
                                       <a class="dropdown-item" href="#">Add Contact</a>
                                       <a class="dropdown-item" href="#">Setting</a> -->
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="pb-3">
                           <div class="chat-message-list" style="height: auto !important">
                              <div class="p-4 border-top">
                                 <div>
                                    <div class="float-end">
                                        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal"><i class="fa fa-edit"></i> Edit Profile</button>

                                    </div>
                                    <h5 class="font-size-16 mb-3"><i class="fa fa-user me-1"></i> Profile Details</h5>
                                    <div class="table-responsive mt-4">
                                       <div>
                                          <p class="mb-1">Login UserName :</p>
                                          <h5 class="font-size-16">
                                          <?php 
                                             $user = (isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $this->aauth->get_user($customer_details->user_id) : '';
                                             echo ((isset($user->username) && !empty($user->username)) ? $user->username : ''); 
                                          ?>
                                             
                                          </h5>
                                       </div>
                                       <div>
                                          <p class="mb-1">Name :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Mobile :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Email :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?></h5>
                                       </div>
                                       <?php  $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : ''; ?>
                                       <div class="mt-3">
                                          <p class="mb-1">Location :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?> <?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? ', '.$get_customer_address->address2 : ''); ?> <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? ', '. $this->CommonModel->get_location_name($get_customer_address->city) :''); ?> <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->state) :''); ?> <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->country) :''); ?> <?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? ' - '.$get_customer_address->zipcode : '');?></h5>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="p-4 border-top" style="border-top: var(--bs-border-width) var(--bs-border-style) #ccc!important;">
                                 <div>
                                    <h5 class="font-size-16 mb-3"><i class="uil uil-lock-alt me-1"></i> Password settings</h5>
                                    <div class="p-2 mt-4">
                                       <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>admin/change_password" method="POST" autocomplete="off">
                                          <input type="hidden" class="form-control"  name="redirect_url" value="<?php echo ((isset($redirect_url) && !empty($redirect_url)) ? $redirect_url : ''); ?>">
                                          <input type="hidden" class="form-control" id="username" placeholder="Enter User ID" name="user_id" value="<?php echo ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''); ?>">
                                          <div class="mb-3 form-group">
                                             <label class="form-label" for="username">Enter New Password</label>
                                             <input type="password" class="form-control" id="username" placeholder="Enter password" name="password">
                                          </div>
                                          <div class="mb-3 form-group">
                                             <label class="form-label" for="userpassword">Confirm Password</label>
                                             <input type="password" class="form-control" id="userpassword" placeholder="Re-enter password" name="repassword">
                                          </div>
                                          <div class="mt-3 text-end">
                                             <button class="btn btn-primary w-sm waves-effect waves-light" type="submit">Submit</button>
                                          </div>
                                       </form>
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
                                    <h5 class="font-size-16 mb-1 text-truncate"><a href="#" class="text-reset ">Dashboard</a>
                                       <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url(); ?>admin/customers"> <i class="fa fa-arrow-left"> </i> Back to Customers</a> 
                                               </h5>
                                 </div>
                              </div>
                           </div>
                           <div>
                              <div class="chat-conversation py-3">
                                 <div class="card mb-0">
                                    <!-- Nav tabs -->
                                    <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                       <li class="nav-item">
                                          <a class="nav-link active" data-bs-toggle="tab" href="#about" role="tab">
                                          <i class="uil uil-home-alt font-size-20"></i>
                                          <span class="d-none d-sm-block">Dashboard</span> 
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#tasks" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Orders</span> 
                                          </a>
                                       </li>
                                       <?php
                                          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
                                       ?>
                                             <li class="nav-item">
                                                <a class="nav-link" data-bs-toggle="tab" href="#draft" role="tab">
                                                <i class="uil uil-list-ul font-size-20"></i>
                                                <span class="d-none d-sm-block">Draft Orders</span> 
                                                </a>
                                             </li>
                                       <?php 
                                          }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && ($customer_details->is_pay_as_you_go_selected == 1)){
                                       ?>
                                             <li class="nav-item">
                                                <a class="nav-link" data-bs-toggle="tab" href="#quotation" role="tab">
                                                <i class="uil uil-list-ul font-size-20"></i>
                                                <span class="d-none d-sm-block">Quotation</span> 
                                                </a>
                                             </li>
                                       <?php 
                                          }
                                       ?>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#invoices" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Invoices</span> 
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#messages" role="tab">
                                          <i class="uil uil-invoice font-size-20"></i>
                                          <span class="d-none d-sm-block">Subscription</span>   
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link " data-bs-toggle="tab" href="#contacts" role="tab">
                                             <i class="uil uil-card-atm font-size-20"></i>
                                             <span class="d-none d-sm-block">Contacts</span> 
                                          </a>
                                       </li>
                                    </ul>
                                    <!-- Tab content -->
                                    <div class="tab-content p-4">
                                       <div class="tab-pane active" id="about" role="tabpanel">
                                          <div class="row mt-4">
                                          <?php 
                                             $total_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_total_order_count($customer_details->id) : '';
                                             $pending_for_assign_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_order_count($customer_details->id,'pending_for_assign') : '';
                                             $pending_for_design_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_order_count($customer_details->id,'pending_for_design') : '';
                                             $work_in_progress_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_order_count($customer_details->id,'work_in_progress') : '';
                                             $pending_for_approval_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_order_count($customer_details->id,'pending_for_approval') : '';
                                             $pending_for_pritable_file_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_order_count($customer_details->id,'pending_for_printable_file') : '';
                                             $pending_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_pending_order_count($customer_details->id,'completed') : '';
                                             $completed_orders = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_customer_completed_order_count($customer_details->id,'completed') : '';
                                             $total_revenue = (isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $this->AdminModel->get_total_revenue_by_customer($customer_details->user_id) : '';
                                             $total_invoice_amount = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_total_invoice_amount_customer($customer_details->id) : '';
                                             $total_order = (isset($customer_details->id) && !empty($customer_details->id)) ? $this->AdminModel->get_total_order_by_customer($customer_details->id) : '';
                                          ?>
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-danger-subtle text-danger font-size-24">
                                                                     <i class="fa fa-list-alt"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Pending for Assign Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $pending_for_assign_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $pending_for_assign = ((isset($pending_for_assign_orders->total) && !empty($pending_for_assign_orders->total)) ? $pending_for_assign_orders->total : 0);
                                                            $pending_for_assign_progress = ((isset($pending_for_assign) && !empty($pending_for_assign) && isset($total) && !empty($total)) ? ($pending_for_assign * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($pending_for_assign_orders->total) && !empty($pending_for_assign_orders->total)) ? $pending_for_assign_orders->total : '0'); ?> pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $pending_for_assign_progress; ?>%" aria-valuenow="<?php echo ((isset($pending_for_assign->total) && !empty($pending_for_assign->total)) ? $pending_for_assign->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-danger-subtle text-danger font-size-24">
                                                                     <i class="fa fa-list-alt"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Pending for Design Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $pending_for_design_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $pending_for_design = ((isset($pending_for_design_orders->total) && !empty($pending_for_design_orders->total)) ? $pending_for_design_orders->total : 0);
                                                            $pending_for_design_progress = ((isset($pending_for_design) && !empty($pending_for_design) && isset($total) && !empty($total)) ? ($pending_for_design * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($pending_for_design_orders->total) && !empty($pending_for_design_orders->total)) ? $pending_for_design_orders->total : '0'); ?> pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $pending_for_design_progress; ?>%" aria-valuenow="<?php echo ((isset($pending_for_design_orders->total) && !empty($pending_for_design_orders->total)) ? $pending_for_design_orders->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-danger-subtle text-danger font-size-24">
                                                                     <i class="fa fa-list-alt"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Work in Progress Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $work_in_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $pending_work = ((isset($work_in_progress_orders->total) && !empty($work_in_progress_orders->total)) ? $work_in_progress_orders->total : 0);
                                                            $work_in_progress = ((isset($pending_work) && !empty($pending_work) && isset($total) && !empty($total)) ? ($pending_work * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($work_in_progress_orders->total) && !empty($work_in_progress_orders->total)) ? $work_in_progress_orders->total : '0'); ?> pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $work_in_progress; ?>%" aria-valuenow="<?php echo ((isset($work_in_progress_orders->total) && !empty($work_in_progress_orders->total)) ? $work_in_progress_orders->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-danger-subtle text-danger font-size-24">
                                                                     <i class="fa fa-list-alt"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Pending for Approval Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $pending_for_approval_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $pending_for_approval = ((isset($pending_for_approval_orders->total) && !empty($pending_for_approval_orders->total)) ? $pending_for_approval_orders->total : 0);
                                                            $pending_for_approval_progress = ((isset($pending_for_approval) && !empty($pending_for_approval) && isset($total) && !empty($total)) ? ($pending_for_approval * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($pending_for_approval_orders->total) && !empty($pending_for_approval_orders->total)) ? $pending_for_approval_orders->total : '0'); ?> pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $pending_for_approval_progress; ?>%" aria-valuenow="<?php echo ((isset($pending_for_approval_orders->total) && !empty($pending_for_approval_orders->total)) ? $pending_for_approval_orders->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-danger-subtle text-danger font-size-24">
                                                                     <i class="fa fa-list-alt"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Pending for Final file Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $pending_for_pritable_file_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $pending_for_pritable_file = ((isset($pending_for_pritable_file_orders->total) && !empty($pending_for_pritable_file_orders->total)) ? $pending_for_pritable_file_orders->total : 0);
                                                            $pending_for_pritable_file_progress = ((isset($pending_for_pritable_file) && !empty($pending_for_pritable_file) && isset($total) && !empty($total)) ? ($pending_for_pritable_file * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($pending_for_pritable_file_orders->total) && !empty($pending_for_pritable_file_orders->total)) ? $pending_for_pritable_file_orders->total : '0'); ?> pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $pending_for_pritable_file_progress; ?>%" aria-valuenow="<?php echo ((isset($pending_for_pritable_file_orders->total) && !empty($pending_for_pritable_file_orders->total)) ? $pending_for_pritable_file_orders->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-4">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center me-3">
                                                                  <div class="avatar-title rounded bg-primary-subtle text-primary font-size-24">
                                                                     <i class="fa fa-check-circle"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Completed Orders</h5>
                                                            </div>
                                                         </div>
                                                         <?php 
                                                            $complete_progress = 0;
                                                            $total = ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : 0);
                                                            $complete = ((isset($completed_orders->total) && !empty($completed_orders->total)) ? $completed_orders->total : 0);
                                                            $complete_progress = ((isset($complete) && !empty($complete) && isset($total) && !empty($total)) ? ($complete * 100)/$total : 0 );
                                                         ?>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1"><?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?></p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate"><?php echo ((isset($completed_orders->total) && !empty($completed_orders->total)) ? $completed_orders->total : '0'); ?> Completed</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: <?php echo $complete_progress; ?>%" aria-valuenow="<?php echo ((isset($completed_orders->total) && !empty($completed_orders->total)) ? $completed_orders->total : '0'); ?>" aria-valuemin="0" aria-valuemax="<?php echo ((isset($total_orders->total) && !empty($total_orders->total)) ? $total_orders->total : '0'); ?>">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                          </div>
                                          <div class="row">
                                             <div class="col-md-6 col-xl-4">
                                                <div class="card">
                                                   <div class="card-body">
                                                      <div>
                                                         <h4 class="mb-1 mt-1"><?php echo ((isset($total_revenue->total_revenue) && !empty($total_revenue->total_revenue)) ? '$'.$total_revenue->total_revenue : '$0.00'); ?></span></h4>
                                                         <p class="text-muted mb-0">Total Revenue by Subscription</p>
                                                      </div>
                                                   </div>
                                               </div>
                                             </div> <!-- end col-->
                                           
                                             <div class="col-md-6 col-xl-4">
                                                <div class="card">
                                                   <div class="card-body">
                                                      <div>
                                                         <h4 class="mb-1 mt-1"><?php echo ((isset($total_invoice_amount->invoice_amount) && !empty($total_invoice_amount->invoice_amount)) ? '$'.$total_invoice_amount->invoice_amount : '$0.00'); ?></span></h4>
                                                         <p class="text-muted mb-0">Total Revenue by Pay as Go</p>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div> <!-- end col-->

                                             <div class="col-md-6 col-xl-4">
                                                <div class="card">
                                                   <div class="card-body">
                                                      <div>
                                                         <h4 class="mb-1 mt-1"><span data-plugin="counterup"><?php echo ((isset($total_order->total_order) && !empty($total_order->total_order)) ? $total_order->total_order : '0'); ?></span></h4>
                                                         <p class="text-muted mb-0">Total Orders</p>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div> <!-- end col-->
                                          </div> <!-- end row-->
                                          <!-- <div>
                                             
                                             <div>
                                                <h5 class="font-size-16 mb-4">Latest Orders</h5>
                                                <div class="table-responsive">
                                                   <table class="table table-centered datatable dt-responsive nowrap table-card-list">
                                                      <thead>
                                                         <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Order Details</th>
                                                            <th scope="col">Due Date</th>
                                                            <th scope="col">Assigned To</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col" style="width: 120px;">Action</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                      <?php 
                                                         //if($latest_orders){
                                                            //$row_num = 1;
                                                            //foreach($latest_orders as $list){
                                                      ?>
                                                               <tr>
                                                                  <th scope="row"><?php //echo $row_num++; ?></th>
                                                                  <td><a href="javascript:void(0);" class="text-reset "><?php //echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a></td>
                                                                  <td>
                                                                     <?php //echo (isset($list->due_date) && !empty($list->due_date)) ? date("m-d-Y", strtotime($list->due_date)) : ''; ?>
                                                                  </td>
                                                                  <td>
                                                                     <?php //echo ((isset($list->designer_name) && !empty($list->designer_name)) ? $list->designer_name : 'N / A'); ?>
                                                                  </td>
                                                                  <td>
                                                                     <?php
                                                                        //if(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'pending_for_assign')){
                                                                           //echo '<span class="badge bg-danger font-size-12">Pending for Assign</span>';
                                                                        //}elseif(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'pending_for_design')){
                                                                           //echo '<span class="badge bg-danger font-size-12">Pending for Design</span>';
                                                                        //}elseif(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'work_in_progress')){
                                                                           //echo '<span class="badge bg-danger font-size-12">Work in Progress</span>';
                                                                        //}elseif(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'pending_for_approval')){
                                                                           //echo '<span class="badge bg-warning font-size-12">Pending for Approval</span>';
                                                                        //}elseif(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'pending_for_printable_file')){
                                                                           //echo '<span class="badge bg-warning font-size-12">Pending for Printable File</span>';
                                                                        //}elseif(isset($list->stage_status) && !empty($list->stage_status) && ($list->stage_status == 'completed')){
                                                                           //echo '<span class="badge bg-success font-size-12">Completed</span>';
                                                                        //}
                                                                     ?>
                                                                  </td>
                                                                  <td>
                                                                     <div class="dropdown">
                                                                        <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                        <i class="uil uil-ellipsis-v"></i>
                                                                        </a>
                                                                        <div class="dropdown-menu dropdown-menu-end">
                                                                           <a class="dropdown-item" href="<?php //echo base_url(); ?>admin/order_details?id=<?php //echo $list->id; ?>">View</a>
                                                                        </div>
                                                                     </div>
                                                                  </td>
                                                               </tr>
                                                      <?php 
                                                            //}
                                                         //}
                                                      ?>
                                                         
                                                      </tbody>
                                                   </table>
                                                </div>
                                             </div>
                                          </div> -->
                                       </div>
                                       <div class="tab-pane" id="tasks" role="tabpanel">
                                          <div>
                                             <div class="row pt-3">
                                                <!-- <div class="col-lg-2">
                                                    <a href="<?php echo base_url(); ?>customer/manage_order" class="btn btn-success waves-effect waves-light mb-3"><i class="fa fa-plus me-1"></i> Add New Order</a> 
                                                </div> -->
                                                <div class="col-md-2 col-sm-4 col-xs-4 p-1">
                                                   <div id="dropdown" class="rounded border">
                                                       <select name="page_limit" class="form-select search_filter">
                                                         <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit'])))? '<option value="'.$_GET['page_limit'].'">'.$_GET['page_limit'].'</option>' : '');?>
                                                         <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '10'))? '' : '<option value="10">10</option>');?>
                                                         <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '25'))? ''  : '<option value="25">25</option>') ;?>
                                                         <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '50'))? '' : '<option value="50">50</option>')  ;?>
                                                       </select>
                                                   </div>
                                                </div>
                                                <div class="col-md-2 col-sm-4 col-xs-4 p-1">
                                                   <div id="dropdown" class=" rounded border  ">
                                                       <select name="order_direction" class="form-select search_filter">
                                                         <option value="">Sort By </option>
                                                         <option value="asc" <?php echo (isset($_GET['order_direction']) && !empty($_GET['order_direction']) && ($_GET['order_direction'] == 'asc')) ? "selected='selected'" : ''; ?>>Ascending</option>
                                                         <option value="desc" <?php echo (isset($_GET['order_direction']) && !empty($_GET['order_direction']) && ($_GET['order_direction'] == 'desc')) ? "selected='selected'" : ''; ?>>Descending </option>
                                                       </select>
                                                   </div>
                                                </div>
                                                <?php
                                                   $stage_status_value = (isset($_GET['stage_status']) && !empty($_GET['stage_status'])) ? $_GET['stage_status'] : '';
                                               ?>

                                               <div class="col-md-3 col-sm-4 col-xs-4 p-1">
                                                   <div id="dropdown" class=" rounded border ">
                                                      <select name="stage_status" class="form-select search_filter">
                                                         <option value="emp1">Stage Status</option>
                                                         <option value="pending_for_assign" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_assign')) ? 'selected="selected"' : ''); ?>>Pending (To Be Assigned)</option>
                                                         <option value="pending_for_design" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_design')) ? 'selected="selected"' : ''); ?>>Pending for Design</option>
                                                         <option value="work_in_progress" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'work_in_progress')) ? 'selected="selected"' : ''); ?>>Work in Progress</option>
                                                         <option value="pending_for_approval" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_approval')) ? 'selected="selected"' : ''); ?>>Pending for Approval</option>
                                                         <option value="pending_for_printable_file" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_printable_file')) ? 'selected="selected"' : ''); ?>>Pending for Final File</option>
                                                         <option value="completed" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'completed')) ? 'selected="selected"' : ''); ?>>Completed</option>
                                                         <option value="cancelled" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'cancelled')) ? 'selected="selected"' : ''); ?>>Cancelled</option>
                                                      </select>
                                                   </div>
                                                </div>
                                                <div class="col-sm-2 p-1 ">
                                                   <input name="keywords" class="form-control search_filter" type="text" placeholder="Search..." style="background: #fff;">
                                                </div>
                                                <div class="col-sm-3 p-1">
                                                   <div class="filter-button">
                                                      <a class="btn btn-primary custom_button1 inner" href="javascript:void(0);" style=""> search </a>
                                                      <a class="btn btn-danger custom_button2" href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo $customer_details->id; ?>" style="">  Clear </a>
                                                   </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12" id="keyword_list_widget" style="display: none;padding-left: 20px;padding-right: 20px;">
                                                    <hr>
                                                    <h4 class="title" style="margin-bottom: 10px;"><b>Searched Keywords</b></h4>
                                                    <ul style="list-style:none;color: #0098ca;font-size: 13px;line-height: 24px;padding-left: 0px;">
                                                        <li style="word-wrap: break-word;max-width: inherit;" id="keyword_list_array" ></li>
                                                    </ul>
                                                </div>
                                            </div>

                                            <div class="row mt-4">
                                                <div class="table-responsive mb-4">
                                                    <table class="table table-centered " style="border-collapse: collapse; width: 100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>Order ID</th>
                                                                <th>Order Name</th>
                                                                <th>Date</th>
                                                                <th>Assigned To</th>
                                                                <th>Due Date</th>
                                                                <th>Order Status</th>
                                                                <th style="width: 120px;">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="order_data_list">
                                                           
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="text-disaply"  id="order_showing_entries" style="margin-top: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="pagination float-end" id="order_pagination" style="border:none;margin-top: 10px;">
                                                    </div>
                                                </div>
                                            </div>
                                          </div>
                                       </div>


                                       <div class="tab-pane" id="draft" role="tabpanel">
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <h4 class="card-title mb-4">
                                                   Draft / Unpaid Orders
                                                </h4>
                                                <div class="table-responsive">
                                                   <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                      <thead class="table-light">
                                                         <tr>
                                                            <th>Sl. No</th>
                                                            <th>Order Name</th>
                                                            <th>Created Date</th>
                                                            <!-- <th>Action</th> -->
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                      <?php 
                                                         $draft_orders = $this->AdminModel->get_draft_orders_list($customer_details->user_id);
                                                         if(isset($draft_orders) && !empty($draft_orders)){
                                                            $row = 1;
                                                            foreach($draft_orders as $ls){ 
                                                      ?>
                                                               <tr>
                                                                  <td><?php echo $row++; ?></td>
                                                                  <td><?php echo ((isset($ls->order_name) && !empty($ls->order_name)) ? $ls->order_name : 'N / A'); ?></td>
                                                                  <td><?php echo (isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''; ?></td>
                                                                  <!-- <td><a href="<?php //echo base_url(); ?>admin/invoice_details?id=<?php //echo $ls->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a></td> -->
                                                               </tr>
                                                      <?php 
                                                            }
                                                         }
                                                      ?>
                                                      </tbody>
                                                   </table>
                                                </div>
                                                <!-- end .border-->
                                             </div>
                                          </div>
                                       </div>

                                       <div class="tab-pane" id="quotation" role="tabpanel">
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <h4 class="card-title mb-4">
                                                   Quotation
                                                </h4>
                                                <div class="table-responsive">
                                                   <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                      <thead class="table-light">
                                                         <tr>
                                                            <th>SL No.</th>
                                                            <th>Quotation Name</th>
                                                            <th>Created Date</th>
                                                            <th>Amount</th>
                                                            <th>Status</th>
                                                            <th>Action</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                      <?php 
                                                         $quotations = $this->AdminModel->get_quotation_by_customer_user_id($customer_details->user_id);
                                                         if(isset($quotations) && !empty($quotations)){
                                                            $row = 1;
                                                            foreach($quotations as $ls){ 
                                                      ?>
                                                               <tr>
                                                                  <td><?php echo $row++; ?></td>
                                                                  <td><?php echo ((isset($ls->order_name) && !empty($ls->order_name)) ? $ls->order_name : 'N / A'); ?></td>
                                                                  <td><?php echo (isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''; ?></td>
                                                                  <td><?php echo ((isset($ls->grand_total) && !empty($ls->grand_total)) ? '$'.$ls->grand_total : 'N / A'); ?></td>
                                                                  <td>
                                                                  <?php 
                                                                     if(isset($ls->quote_status) && !empty($ls->quote_status) && ($ls->quote_status == 'pending')){
                                                                        echo '<b>Pending from Printadors</b>';
                                                                     }elseif(isset($ls->quote_status) && !empty($ls->quote_status) && ($ls->quote_status == 'updated')){
                                                                        echo '<b>Updated from Printadors</b>';
                                                                     }elseif(isset($ls->quote_status) && !empty($ls->quote_status) && ($ls->quote_status == 'declined')){
                                                                        echo '<b>Declined by Customer</b>';
                                                                     }else{
                                                                        echo '<b>N / A</b>';
                                                                     }
                                                                  ?>
                                                                  </td>
                                                                  <td><a href="<?php echo base_url(); ?>admin/manage_quotes?id=<?php echo $ls->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a></td>
                                                               </tr>
                                                      <?php 
                                                            }
                                                         }
                                                      ?>
                                                      </tbody>
                                                   </table>
                                                </div>
                                                <!-- end .border-->
                                             </div>
                                          </div>
                                       </div>

                                       <div class="tab-pane" id="invoices" role="tabpanel">
                                          <div class="row">
                                             <div class="col-lg-12">
                                                <h4 class="card-title mb-4">
                                                   Invoices
                                                </h4>
                                                <div class="table-responsive">
                                                   <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                      <thead class="table-light">
                                                         <tr>
                                                            <th>Invoice No.</th>
                                                            <!-- <th>Order Details</th> -->
                                                            <th>Invoice Date</th>
                                                            <th>Amount</th>
                                                            <!-- <th>Transaction</th> -->
                                                            <th>Payment Method</th>
                                                            <th>Action</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                      <?php 
                                                         $invoices = $this->AdminModel->get_invoices_by_customer_id($customer_details->id);
                                                         if(isset($invoices) && !empty($invoices)){
                                                            $row = 1;
                                                            foreach($invoices as $ls){ 
                                                      ?>
                                                               <tr>
                                                                  <td><?php echo ((isset($ls->id) && !empty($ls->id)) ? '#'.$ls->id : ''); ?></td>
                                                                  <!-- <td><?php //echo ((isset($ls->order_name) && !empty($ls->order_name)) ? $ls->order_name : 'N / A'); ?></td> -->
                                                                  <td><?php echo (isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''; ?></td>
                                                                  <td><?php echo ((isset($ls->grand_total) && !empty($ls->grand_total)) ? '$'.$ls->grand_total : ''); ?></td>
                                                                  <!-- <td><?php //echo (isset($ls->payment_intent_id) && !empty($ls->payment_intent_id)) ? $ls->payment_intent_id : 'N / A'; ?></td> -->
                                                                  <td><?php echo ((isset($ls->payment_method) && !empty($ls->payment_method)) ? $ls->payment_method : 'N / A'); ?></td>
                                                                  <td><a href="<?php echo base_url(); ?>admin/invoice_details?id=<?php echo $ls->id; ?>" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a></td>
                                                               </tr>
                                                      <?php 
                                                            }
                                                         }
                                                      ?>
                                                      </tbody>
                                                   </table>
                                                </div>
                                                <!-- end .border-->
                                             </div>
                                          </div>
                                       </div>
                                       <div class="tab-pane" id="messages" role="tabpanel">
                                          <div>
                                             
                                             <h5 class="font-size-16 mb-3">Current Package</h5>

                                             <div class="table-responsive">
                                                <table class="table table-nowrap table-centered">
                                                   <tbody>
                                                   <?php 
                                                      if(isset($subscribed) && !empty($subscribed)) {
                                                         $package_details = ($subscribed->package_id) ? $this->AdminModel->get_package_details($subscribed->package_id) : '';
                                                         $display_time_period = '';
                                                         if($package_details->time_period == 1){
                                                            $display_time_period = 'Month';
                                                         }
                                                         if($package_details->time_period == 12){
                                                            $display_time_period = 'Year';
                                                         }
                                                   ?>
                                                         <tr>
                                                            <td>
                                                               <a class="fw-bold text-reset "><?php echo ((isset($subscribed->package_name) && !empty($subscribed->package_name)) ? $subscribed->package_name : ''); ?> - <?php echo ((isset($subscribed->package_price) && !empty($subscribed->package_price)) ? '$'. $subscribed->package_price : ''); ?>/ <?php echo ((isset($display_time_period) && !empty($display_time_period)) ? $display_time_period : ''); ?></a>
                                                            </td>
                                                             
                                                            <td><span class="fw-bold text-reset ">Subscribed On </span> <p><?php echo (isset($subscribed->start_date) && !empty($subscribed->start_date)) ? date("m-d-Y", strtotime($subscribed->start_date)) : ''; ?></p></td>
                                                            <td><span class="fw-bold text-reset "> Subscription ends On </span> <p><?php echo (isset($subscribed->end_date) && !empty($subscribed->end_date)) ? date("m-d-Y", strtotime($subscribed->end_date)) : ''; ?></p></td>
                                                            <td>
                                                               <?php echo ((isset($subscribed->renewal_type) && !empty($subscribed->renewal_type)) ? (($subscribed->renewal_type == 'paid') ? '<span class="badge bg-pill bg-success-subtle text-success font-size-12"> Active' : (($sub->renewal_type == 'trialing') ? '<span class="badge bg-pill bg-warning-subtle text-warning font-size-12"> On Trial' : '<span class="badge bg-pill bg-warning-subtle text-warning font-size-12" style="float: right;"> On Trial')) : ''); ?>
                                                            </td>
                                                             
                                                         </tr>
                                                   <?php 
                                                      }else if($customer_details->is_pay_as_you_go_selected){
                                                   ?>
                                                         <tr>
                                                            <td>
                                                               <a class="fw-bold text-reset ">Subscribed with Pay as Go</a>
                                                            </td>
                                                             
                                                            
                                                            <td>
                                                               <span class="badge bg-pill bg-success-subtle text-success font-size-12"> Active </span>
                                                            </td>
                                                             
                                                         </tr>
                                                   <?php 
                                                      }else{
                                                   ?>
                                                         <tr>
                                                            <td colspan="3" class="text-center">
                                                               <a class="fw-bold text-danger">Yet to Subscribe</a>
                                                            </td>
                                                             
                                                         </tr>
                                                   <?php
                                                      }
                                                   ?>
                                                         
                                                   </tbody>
                                                </table>
                                             </div>
                                             
                                             <div class="row mb-3">
                                                <h4 class="card-title mb-4">Invoice List</h4>
                                                <div class="table-responsive">
                                                   <table class="table table-centered table-nowrap mb-0">
                                                      <thead class="table-light">
                                                         <tr>
                                                            <th>Sl.No</th>
                                                            <th>Description</th>
                                                            <th>Transaction Date</th>
                                                            <th>Amount</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                      <?php 
                                                         $subscribed_payment = $this->AdminModel->get_customer_subscription_payments($customer_details->user_id); 
                                                         if($subscribed_payment){
                                                            $row = 1;
                                                            foreach($subscribed_payment as $sub_pay){ ?>
                                                            <tr>
                                                               <td><?php echo $row++; ?></td>
                                                               <td><?php echo ((isset($sub_pay->package_name) && !empty($sub_pay->package_name)) ? $sub_pay->package_name : ''); ?></td>
                                                               <td><?php echo (isset($sub_pay->date_added) && !empty($sub_pay->date_added)) ? date("m-d-Y", strtotime($sub_pay->date_added)) : ''; ?></td>
                                                                <td><?php echo ((isset($sub_pay->amount) && !empty($sub_pay->amount)) ? '$'.$sub_pay->amount : ''); ?></td>
                                                            </tr>
                                                      <?php 
                                                            }
                                                         }
                                                      ?>
                                                            
                                                      </tbody>
                                                   </table>
                                                </div>
                                             </div>

                                             <div class="row">
                                                <h4 class="card-title mb-4">Card List</h4>
                                                <div class="table-responsive">
                                                   <table class="table table-centered table-nowrap mb-0">
                                                      <thead class="table-light text-muted">
                                                         <tr>
                                                            <th class="sort" data-sort="slno">Sl No</th>
                                                            <th class="sort" data-sort="email">Card Brand</th>
                                                            <th class="sort" data-sort="phone">Card Number</th>
                                                            <th class="sort" data-sort="date">Expiry Month / Year</th>
                                                            <th class="sort" data-sort="status">Card Country</th>
                                                            <!-- <th class="sort" data-sort="action">Action</th> -->
                                                         </tr>
                                                      </thead>
                                                      <tbody class="list form-check-all">
                                                      <?php 
                                                         $card_details = $this->CommonModel->get_credit_card_details($customer_details->user_id,'customer');
                                                         if($card_details){
                                                            $row_num = 0;
                                                            foreach ($card_details as $ls){
                                                               $row_num += 1;
                                                      ?>
                                                               <tr>
                                                                  <td class="slno"><?php echo $row_num; ?></td>
                                                                  <td class="customer_name"><?php echo ((isset($ls->brand) && !empty($ls->brand)) ? $ls->brand : ''); ?></td>
                                                                  <td class="email"><?php echo (isset($ls->number) && !empty($ls->number)) ? '**** **** **** '.$ls->number : ''; ?></td>
                                                                  <td class="date"><?php echo (isset($ls->expiry_month) && !empty($ls->expiry_month)) ? $ls->expiry_month : ''; ?> / <?php echo (isset($ls->expiry_year) && !empty($ls->expiry_year)) ? $ls->expiry_year : ''; ?></td>
                                                                  <td class="country"><?php echo (isset($ls->country) && !empty($ls->country)) ? $ls->country : ''; ?></td>
                                                               </tr>
                                                      <?php 
                                                            }
                                                         }
                                                      ?>
                                                      </tbody>
                                                   </table>
                                                </div>
                                             </div>
                                             <!-- end .border-->
                                          </div>
                                       </div>
                                       <div class="tab-pane" id="contacts" role="tabpanel">
                                          <div>
                                             
                                             <h4 class="card-title mb-4">
                                                Contact List 
                                             </h4>
                                             <div class="table-responsive">
                                                <table class="table table-centered table-nowrap mb-0">
                                                   <thead class="table-light">
                                                      <tr>
                                                         <th>Sl.No</th>
                                                         <th>First Name</th>
                                                         <th>Last Name</th>
                                                         <th>Email</th>
                                                         <th>Phone</th>
                                                      </tr>
                                                   </thead>
                                                   <tbody>
                                                   <?php 
                                                      $contact_details = $this->CommonModel->get_customer_contacts($customer_details->user_id,'customer');
                                                      if($contact_details){
                                                         $row = 1;
                                                         foreach($contact_details as $ls){ 
                                                   ?>
                                                            <tr>
                                                               <td><?php echo $row++; ?></td>
                                                               <td><?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?> 
                                                               </td>
                                                               <td><?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?>
                                                               </td>
                                                               <td><?php echo (isset($ls->email) && !empty($ls->email)) ? $ls->email : ''; ?></td>
                                                               <td><?php echo (isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''; ?></td>
                                                            </tr>
                                                   <?php 
                                                         }
                                                      }
                                                   ?>
                                                   </tbody>
                                                </table>
                                             </div>
                                          <!-- end .border-->
                                          </div>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                           <div class="p-3 chat-input-section">
                              <div class="row">
                                 <div class="col">
                                 </div>
                                 <div class="col-auto">
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- End d-lg-flex  -->
                  <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                     <div class="modal-dialog">
                        <div class="modal-content">
                           <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_customer" autocomplete="off">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="myModalLabel">Edit Profile - #CUST<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?> <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">   
                                 <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>" name="customer_id">
                                 <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->id) && !empty($get_customer_address->id)) ? $get_customer_address->id : ''); ?>" name="address_id">
                                 <div class="row">         
                                                                                       
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">First Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>" name="first_name">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Last Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>" name="last_name">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">                                                            
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Phone Number</label>
                                          <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                          <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Email Id</label>
                                          <input type="email" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>" name="email">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row"> 
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Company Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->company_name) && !empty($customer_details->company_name)) ? $customer_details->company_name : ''); ?>" name="company_name">
                                       </div>
                                    </div>   
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address1</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?>" name="address1">
                                       </div>
                                    </div> 
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address2</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? $get_customer_address->address2 : ''); ?>" name="address2">
                                       </div>
                                    </div> 
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Country</label>
                                          <select name="country" id="country" class="form-control select">
                                             <option value="<?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $get_customer_address->country : '');?>" 
                                                <?php
                                                   if(isset($get_customer_address->country) && !empty($get_customer_address->country)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? $this->CommonModel->get_location_name($get_customer_address->country) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">State</label>
                                          <select name="state" id="state" class="form-control">
                                             <option value="<?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? $get_customer_address->state : '');?>" 
                                                <?php
                                                   if(isset($get_customer_address->state) && !empty($get_customer_address->state)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? $this->CommonModel->get_location_name($get_customer_address->state) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">City</label>
                                          <select name="city" id="city" class="form-control">
                                             <option value="<?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $get_customer_address->city : '');?>" 
                                                <?php
                                                   if(isset($get_customer_address->city) && !empty($get_customer_address->city)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? $this->CommonModel->get_location_name($get_customer_address->city) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Zip Code</label>
                                          <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode" value="<?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? $get_customer_address->zipcode : ''); ?>">
                                       </div>
                                    </div>
                                 </div>
                                    
                              </div>
                              <div class="modal-footer">
                                 <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                 <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                              </div>

                           </form>
                        </div><!-- /.modal-content -->
                     </div><!-- /.modal-dialog -->
                  </div>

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

            $(document).on('click',".changestatus", function () {
               var element = $(this);
               var data_user = $(this).attr("data-user");
               var data_id = $(this).attr("data-id");
               var user_status = $(this).attr("data-status");
               var url, titlel;
               var new_status;
               var new_class;
               var old_class;
               var new_html;
               var message;
               if (user_status == 'active') {
                  message = "The Customer will become Suspend!";
                  url = "<?php echo base_url(); ?>admin/ban";
                  title = 'Make Complete';
                  new_status = 'suspended';
                  new_class = 'btn-danger';
                  old_class = 'btn-success';
                  new_html = '<i class="fa fa-times"></i> Suspended ';

               } else {
                  message = "The Customer will become Active!";
                  url = "<?php echo base_url(); ?>admin/unban";
                  title = 'Make Pending';
                  new_status = 'active';
                  new_class = 'btn-success';
                  old_class = 'btn-danger';
                  new_html = '<i class="fa fa-check"></i> Active ';

               }
               if(typeof(data_id) != "undefined" && data_id !== null){
                swal({
                         title: "Are you sure?",
                         text: message,
                         type: "warning",
                         showCancelButton: true,
                          confirmButtonClass: 'btn btn-success',
                          cancelButtonClass: 'btn btn-danger',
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
                                    'data_id': data_id,
                                    'data_user': data_user,
                                    'data_table' : 'customers'
                                    },
                              url: url,
                              dataType: 'json',
                              success: function (data) {
                                if(data.status == 1){
                                 swal({
                                   title: 'Success!',
                                    timer: 1000,
                                    text: "The Customer status has got "+ new_status + ' !',
                                    // text: 'Activated Successfully!',
                                    type: 'success'
                                 });
                               }else{
                                 swal({
                                   title: 'Failed!',
                                   timer: 2000,
                                   text: 'Failed to Update the Status!',
                                   // text: data.message,
                                   type: 'error'
                                 });
                               }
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
                                text: "The Customer Status is still " + user_status.substr(0,1).toUpperCase()+user_status.substr(1),
                                type: 'error'
                             });
                         }
                     });
              }else{
               element.parent().parent().remove();
              }

             });
            $('.reset_password').bootstrapValidator({
               message: 'This value is not valid',
               fields: {
                  password: {
                     validators: {
                        notEmpty: {
                           message: 'This field is required'
                        },
                        stringLength: {
                           min: 6,
                           //max: 15,
                           message: 'The password must be more than 5 characters long'
                        },
                     }
                  },
                  repassword: {
                     validators: {
                        notEmpty: {
                           message: 'This field is required'
                        },
                        identical: {
                           field: 'password',
                           message: 'The password does not match'
                        }
                     }
                  }
               }
            });

            $("#phone").mask("999-999-9999");
             $("#phone").intlTelInput({
                 // allowDropdown: false,
                 autoHideDialCode: false,
                 autoPlaceholder: "aggressive",
                 dropdownContainer: "body",
                 // excludeCountries: ["us"],
                 formatOnDisplay: false,
                 geoIpLookup: function(callback) {
                     $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                         var countryCode = (resp && resp.country) ? resp.country : "us";
                         callback(countryCode);
                     });
                 },
                 customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                     return "e.g. " + selectedCountryPlaceholder;
                 },
                 initialCountry: "auto",
                 nationalMode: false,
                 // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do','in'],
                 placeholderNumberType: "MOBILE",
                 preferredCountries: ['us', 'ca','in'],
                 separateDialCode: true,
                 utilsScript: "<?php echo base_url().'assets/countrycode/js/utils.js';?>"
             });
             var entered_phone_number = "<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>";
             if(entered_phone_number){
                 $("#phone").intlTelInput("setNumber", entered_phone_number);
             }
             var value_count = 1;
             $("#phone").on("change" ,function() {
                 if(value_count > 1){
                     $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                 }
                 value_count ++;
             });
             $("#phone").on("countrychange" ,function() {
                 if(value_count > 1){
                     $("input[name=phone]").val('');
                     $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                 }
                 value_count ++;
             });

             $('.validate_fields').on('submit', function(e) {
                 // e.preventDefault();
                 $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
                 // $(this).submit();
             });


             $('#country').select2({
                 placeholder: "Search Country",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No country were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_country',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,

                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
             });
             $('#state').select2({
                 placeholder: "Search State",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No State were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_state',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,
                             parent_id : $('#country').val(),
                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location_code + ' - ' + value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
             });

             $('#city').select2({
                 placeholder: "Search City",
                 dropdownParent: $('#myModal .modal-body'),
                 width: '100%',
                 language: {
                     noResults: function (params) {
                         return "No City were found";
                     }
                 },
                 allowClear: true,
                 maximumSelectionSize: 1,
                 minimumInputLength:0,
                 ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_city',
                     dataType: 'json',
                     async: true,
                     data:{
                         pagination:false
                     },
                     data: function (keyword) {
                         return {
                             search_param : keyword.term,
                             parent_id : $('#state').val(),
                         };
                     },
                     processResults: function (data) {
                         return {
                             results: $.map(data.data, function(value) {
                                 return {
                                     text : value.location,
                                     id : value.slug,
                                 }
                             })
                         };
                     },
                     cache: true
                 },
                 escapeMarkup: function (markup) { return markup; },
             });



             $('.validate_fields').bootstrapValidator({
                 message: 'This value is not valid',

                 fields: {
                     phone  : {
                         validators: {
                             notEmpty: {
                                 // enabled:false,
                                 message: 'This field is required'
                             },
                             callback: {
                                 message: 'The phone number is not valid',
                                 callback: function(value, validator, $field) {
                                 //  reset();
                                     if ($.trim(value)) {
                                         if ($("#phone").intlTelInput("isValidNumber")) {
                                             //  validMsg.removeClass("hide");
                                         } else {
                                             //  $("input[name=phone]").val('');
                                             return {
                                                 valid: false,
                                                 message: 'The input is not valid'
                                             };
                                         }
                                     }
                                     return true;
                                 }
                             }

                         }
                     },

                     first_name: {
                         validators: {
                             notEmpty: {
                                 message: 'This is a required field'
                             },
                             stringLength: {
                                 min: 2,
                                 max: 50,
                                 message: 'The first name can be between 2 to 50 characters long'
                             },
                             regexp: {
                                 regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                 message: 'Enter first name  like John / Doe'
                             }
                         }
                     },
                     last_name: {
                         validators: {
                             notEmpty: {
                                 message: 'This is a required field'
                             },
                             stringLength: {
                                 min: 2,
                                 max: 50,
                                 message: 'The last name can be between 2 to 50 characters long'
                             },
                             regexp: {
                                 regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                 message: 'Enter last name  like John / Doe'
                             }
                         }
                     },
                     email: {
                         validators: {
                             notEmpty: {
                                 message: 'The field is required '
                             },
                             emailAddress: {
                                 message: 'The input is not a valid email address'
                             }
                         }
                     },
                     username: {
                         validators: {
                             notEmpty: {
                                 message: 'This is a required field'
                             },
                             stringLength: {
                                 min: 6,
                                 // max: 50,
                                 message: 'The Username should be minimum 6 characters long'
                             },
                         }
                     },
                     password: {
                         validators: {
                             notEmpty: {
                                 message: 'This field is required'
                             },
                             stringLength: {
                                 min: 6,
                                 // max: 15,
                                 message: 'The password must be more than 5 characters long'
                             },
                         }
                     },
                     repassword: {
                         validators: {
                             notEmpty: {
                                 message: 'This field is required'
                             },
                             identical: {
                                 field: 'password',
                                 message: 'The password does not match'
                             }
                         }
                     }
                 }
             });
         });

      </script>

      <script type="text/javascript">
         $(document).ready(function() {
             // jQuery(window).load(function () {
             // $(window).on("load", function (evt) {
             // $(window).on('load', function () {
             $(window).ready(function () {
                 // alert('welocme loading');
                 if(getSearchParams('keywords')){
                     $('#keyword_list_widget').css("display", "");
                     $('#keyword_list_array').append('<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>' +' '+ '<a href="javascript:void(0);" class="close" id="cancel_keyword"> X </a>');
                 }

             

                 // if(getSearchParams('country')){
                 //   var country = getSearchParams('country');
                 //   $('[name="country"][value="' + country + '"]').attr('checked', 'checked');
                 //   getState(country);
                 // }

                 var new_url = '';
                 // alert('1');
                 $('#loading_image').css("display", "");
                 if(window.location.href.indexOf('?') != -1){
                     var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                 }
                 orderdataList(new_url);
             });
                 //   var new_url = '';
                 // alert('1');
                 //   $('#loading_image').css("display", "");
                 //   if(window.location.href.indexOf('?') != -1){
                 //     var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                 //   }
                 //   orderdataList(new_url);
                 // alert(1);
             function orderdataList(new_url, view_type = false){
                 // alert('coming here');
                 // $(".order_table_data").html();
                 $("#order_data_list").empty();
                 $.ajax({
                     type: 'GET',
                     url: '<?php echo base_url(); ?>api/admin/customer/order',
                     data: new_url,
                     datatype : "application/json",
                     contentType: "text/plain",
                     success: function (result) {
                         console.log(result.status);
                         // $('.order_table_data').empty();
                         if(result.status == 'success'){
                             if(result.orders){
                                 $("#order_data_list").empty();
                                 var order_data_list = '';
                                 $.each(result.orders, function (key,value) {
                                     var path = '';
                                     var status = '';
                                     if(value.stage_status == 'pending_for_assign'){
                                         status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending (To Be Assigned)</div>';
                                     }else if(value.stage_status == 'pending_for_design'){
                                         status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
                                     }else if(value.stage_status == 'work_in_progress'){
                                         status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Work in Progress</div>';
                                     }else if(value.stage_status == 'pending_for_approval'){
                                         status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Approval</div>';
                                     }else if(value.stage_status == 'pending_for_printable_file'){
                                         status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Final File</div>';
                                     }else if(value.stage_status == 'completed'){
                                         status = '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>';
                                     }else if(value.stage_status == 'cancelled'){
                                         status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Cancelled</div>';
                                     }
                                     var action = '';

                                     var list_action = '<a href="<?php echo base_url();?>admin/order_details?id=' +value.id +  '" ><i class="uil uil-eye font-size-18"></i></a>'; 
                                     

                                     // action = '<div class="dropdown">'+
                                     //             '<a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"><i class="uil uil-ellipsis-v"></i></a>'+
                                     //                 '<div class="dropdown-menu dropdown-menu-end">'+
                                     //                     list_action
                                     //                 '</div>'+
                                     //             '</div>';

                                    action = list_action;
                                   
                                     order_data_list += '<tr><td>#' +value.id +  '</td><td>' + value.order_name +  '</td><td>' +value.added_date +  '</td><td>' + ((value.designer_name) ? value.designer_name : 'N / A') +  '</td><td>' +value.due_date +  '</td><td>' + status +  '</td><td>' +action +  '</td></tr>';
                                 });
                                 order_data_list += '</div>';
                                 $("#order_data_list").append(order_data_list);
                                 $('#loading_image').css("display", "none");
                                 var  current_page = result.filters.page_number;
                                 var  page_limit = result.filters.page_limit;
                                 var  total_records = result.total_count;
                                 var total_pages = Math.ceil(total_records / page_limit);
                                 var item_per_page = page_limit;
                                 var count = result.length;
                                 // (parseInt(current_page) * parseInt(page_limit))
                                 document.getElementById('order_showing_entries').innerHTML = '<p>Showing ' + ((parseInt(current_page)-1) * parseInt(page_limit) + 1) + ' to '
                                 + (((parseInt(current_page) * parseInt(page_limit)) < parseInt(total_records))? (parseInt(current_page) * parseInt(page_limit)) :  parseInt(total_records))+ '  of  ' + total_records+' entries </p>';
                                 var result = (paginate_function(item_per_page, current_page, total_records, total_pages));
                                 document.getElementById('order_pagination').innerHTML = result;
                             }
                         }else{
                             $("#order_data_list").empty();
                             $("#order_data_list").append('<tr ><td colspan="7" style="text-align: center;">' + result.message + '</td></tr>');
                             $('#loading_image').css("display", "none");
                             document.getElementById('order_showing_entries').innerHTML = '';
                             document.getElementById('order_pagination').innerHTML = '';
                         }
                     }
                 });
             }

             function paginate_function(item_per_page, current_page, total_records, total_pages){
                 var pagination = '';
                 if(parseFloat(total_pages) > 0 && parseFloat(total_pages) != 1 && parseFloat(current_page) <= parseFloat(total_pages)){
                     var right_links    =  parseFloat(current_page) + 3;
                     var previous       =  parseFloat(current_page) - 3; //previous link
                     var next           = parseFloat(current_page) + 1; //next link
                     var first_link     = true; //boolean var to decide our first link
                     if(parseFloat(parseFloat(current_page)) > 1){
                         previous_link = (parseFloat(previous)==0)?1: parseFloat(previous);
                         pagination = pagination + '<a href="javascript:void(0);" data-page="1" class="order_pagination_filter" title="First">&laquo;</a>'; //first link
                         if(parseFloat(previous_link) > 0 ){
                             pagination = pagination +  '<a href="javascript:void(0);" data-page="'+ previous_link +'"  class="order_pagination_filter" title="Previous">&lt;</a>'; //previous link
                         }
                         for(var i = (parseFloat(current_page)-2); i < parseFloat(current_page); i++){ //Create left-hand side links
                             if(i > 0){
                                 pagination = pagination + '<a href="javascript:void(0);" data-page="' + i +'" class="order_pagination_filter"  title="Page'+ i +'">'+ i +'</a>';
                             }
                         }
                         first_link = false; //set first link to false
                     }

                     if (parseFloat(first_link)){ //if current active page is first link
                         pagination = pagination +  '<a href="javascript:void(0);" class="first active order_pagination_filter">'+ current_page +'</a>';
                     } else if(parseFloat(current_page) == parseFloat(total_pages)){
                         pagination = pagination + '<a href="javascript:void(0);" class="last active order_pagination_filter">'+ current_page +'</a>';
                     }else{ //regular current link
                         pagination = pagination + '<a href="javascript:void(0);" class="active order_pagination_filter ">'+ current_page +'</a>';
                     }
                     for(var i =  (parseFloat(current_page)+1); i < right_links ; i++){ //create right-hand side links
                         // console.log("i="+ i);
                         if(i <= parseFloat(total_pages)){
                             pagination = pagination + '<a href="javascript:void(0);" data-page="' + i + '" class="order_pagination_filter" title="Page '+ parseFloat(i) +'">'+ parseFloat(i) +'</a>';
                         }
                     }
                     if( parseFloat(current_page) < parseFloat(total_pages)){
                         var  next_link = (  i > parseFloat(total_pages))? parseFloat(total_pages) : i;
                         pagination = pagination + '<a href="javascript:void(0);" data-page="' + next_link +'" class="order_pagination_filter" title="Next">&gt;</a>'; //next link
                         pagination = pagination + '<a href="javascript:void(0);" data-page="' +  next_link + '" class="order_pagination_filter" title="Last">&raquo;</a>'; //last link
                     }
                 }
                 return pagination;
             }

             //Function to get url's
             function getUrlVars() {
                 var vars = [], hash;
                 //alert(window.location.href.indexOf('?'));
                 if(window.location.href.indexOf('?') != -1){
                     var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
                     for(var i = 0; i < hashes.length; i++)
                     {
                         hash = hashes[i].split('=');
                         vars.push(hash[0]);
                         vars[hash[0]] = hash[1];
                     }
                 }
                 return vars;
             }

             function ajaxSearch(filter_name,filter_value){

                 var new_url = '';
                 var filters = getUrlVars();
                 if(filter_name == "keywords"){
                     filter_value=  filter_value.replace(/[^a-z0-9]+/gi, ',');
                 }
                 if(filters.hasOwnProperty(filter_name)){
                     var selected_filters = filters[filter_name].toString().split(',');
                     // alert(selected_filters);
                     if(filter_name == "state"){
                         selected_filters = [];
                         selected_filters.push([filter_value]);
                         filters.splice($.inArray(filter_name, filters),1);
                         if(selected_filters.length > 0){
                             filters.push([filter_name]);
                             filters[filter_name] = selected_filters;
                         }
                     }
                     // else if(filter_name == "solicitation_status"){
                     //   selected_filters = [];
                     //   selected_filters.push([filter_value]);
                     //   filters.splice($.inArray(filter_name, filters),1);
                     //   if(selected_filters.length > 0){
                     //     filters.push([filter_name]);
                     //     filters[filter_name] = selected_filters;
                     //   }
                     // }
                     else if(filter_name == "stage_status"){
                       selected_filters = [];
                       selected_filters.push([filter_value]);
                       filters.splice($.inArray(filter_name, filters),1);
                       if(selected_filters.length > 0){
                         filters.push([filter_name]);
                         filters[filter_name] = selected_filters;
                       }
                     }
                     else if(filter_name == "page_limit"){
                         selected_filters = [];
                         selected_filters.push([filter_value]);
                         filters.splice($.inArray(filter_name, filters),1);
                         if(selected_filters.length > 0){
                             filters.push([filter_name]);
                             filters[filter_name] = selected_filters;
                         }
                     }
                     else if(filter_name == "page_number"){
                         selected_filters = [];
                         selected_filters.push([filter_value]);
                         filters.splice($.inArray(filter_name, filters),1);
                         if(selected_filters.length > 0){
                             filters.push([filter_name]);
                             filters[filter_name] = selected_filters;
                         }
                     }
                     else if(filter_name == "order_direction"){
                         selected_filters = [];
                         selected_filters.push([filter_value]);
                         filters.splice($.inArray(filter_name, filters),1);
                         if(selected_filters.length > 0){
                             filters.push([filter_name]);
                             filters[filter_name] = selected_filters;
                         }
                     }
                     else if($.inArray(encodeURI(filter_value), selected_filters) != -1){
                         // var val = $.inArray(filter_value, selected_filters);
                         //alert($.inArray(filter_name, filters));
                         selected_filters.splice($.inArray(encodeURI(filter_value), selected_filters),1);
                         filters.splice($.inArray(filter_name, filters),1);
                         if(selected_filters.length > 0){
                             filters.push([filter_name]);
                             filters[filter_name] = selected_filters;
                         }

                     }else{
                         // alert(filter_name);alert(filters);
                         // alert($.inArray(filter_name, filters));
                         selected_filters.push(filter_value);
                         filters.splice($.inArray(filter_name, filters),1);
                         filters.push([filter_name]);
                         filters[filter_name] = selected_filters;
                     }
                 }else{

                     filters.push([filter_name]);
                     // filters[filter_name] = selected_filters;
                     filters[filter_name] = filter_value;
                 }
                     //alert(filters[filter_name]);
                 $.each(filters,function(index, value) {
                     // alert(index);alert(value);alert(filters[value]);
                     var current_filter_name = value;

                     var current_filters = filters[value];
                       // var current_filters = filters[value].trim("").trim("^,").trim(",$");
                     // alert(current_filter_name);alert(current_filters);
                     // alert(new_url.trim());
                     if (!new_url.trim()) {

                         new_url = new_url + '?' + current_filter_name + '=' + current_filters;
                         new_url=new_url.replace(/&?[^&?]+=(?=(?:&|$))/g, '');

                     }else{
                         new_url =  new_url + '&' + current_filter_name + '=' + current_filters;
                         new_url=new_url.replace(/&?[^&?]+=(?=(?:&|$))/g, '');
                           // new_url=new_url.replace(/?=(?=(?:&|$))/g, '');
                       // alert(new_url);
                     }
                   //  alert(current_filters);alert(current_filter_name);
                 });


                 base_url = <?php echo json_encode(base_url()); ?>;

                 new_url = new_url.substring(1);
                 return new_url;

             }

             //Pagination next links
             $(document).on('click','.order_pagination_filter',function(){
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 // alert(view_type);
                 var filter_name = 'page_number';
                 var filter_value = $(this).attr('data-page');
                 var new_url = ajaxSearch(filter_name,filter_value);
                 appendGeturl(new_url);
             });

             //append a Get url parameters in url
             function appendGeturl(new_url,view_type = false){
                 // alert(view_type);
                 if(history.pushState){
                     window.history.pushState("object or string", "Title", ((new_url)? '<?php echo base_url(); ?>admin/customer_details?'+ new_url : '<?php echo base_url(); ?>admin/customer_details?'));
                     if(getSearchParams('keywords')){
                         $('#keyword_list_widget').css("display", "");
                         $('#keyword_list_array small').remove();
                         $('#keyword_list_array').append( '<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>');
                         $('#keyword_list_array').append(((document.getElementById("cancel_keyword") !== null )? '' :'<a class="close" id="cancel_keyword"> X </a>'));
                     }
                     else{
                         $('#keyword_list_widget').css("display", "none");
                     }
                     // alert(view_type);
                     orderdataList(new_url);
                     // }
                 }
                 else{
                     // alert('hi');
                     window.location.href = base_url+'admin/customer_details?'+ new_url;
                 }
             }

             $( document ).on( "change ", ".search_filter", function(e){
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 var filter_name = $(this).attr('name').replace('[]','');
                 var filter_value = $(this).val();
                 $('#loading_image').css("display", "");
                 var new_url = ajaxSearch(filter_name,filter_value);
                 $('[name="keywords"]').val('');
                 $('#loading_image').show();
                 appendGeturl(new_url);
             });

             $(document).on('click','.clear_filter',function(){
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 new_url = '';
                 appendGeturl(new_url);
             });

             $(document).on('click','.order_direction_filter',function(){
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 // alert(view_type);
                 var filter_name = 'order_direction';
                 var filter_value = $(this).attr('data-value');
                 $('.order_direction_filter').css('color','');
                 $(this).css('color','#69255d');
                 $('#loading_image').css("display", "");
                 var new_url = ajaxSearch(filter_name,filter_value);
                 appendGeturl(new_url);
             });

             // surplus direction filter
             $(document).on('change','.order_page_limit_filter',function(){
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 // alert(view_type);
                 var filter_name = 'page_limit';
                 var filter_value = $(this).val();
                 var new_url = ajaxSearch(filter_name,filter_value);
                 appendGeturl(new_url);
             });

             $(document).on('click', "#cancel_keyword", function () {
                 hashes =  location.href.replace(/&?keywords=([^&]$|[^&]*)/i, "").replace(/\?$/i, "");
                 if (hashes.substring(hashes.length-1) == "?"){
                     hashes = hashes.substring(1, hashes.length-1);
                 }

                 var new_url = hashes.replace(/#/, "" );
                 window.location.href = new_url;

             });

             $(window).on("popstate", function (evt) {
                 // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                 if(getSearchParams('keywords')){
                     $('#keyword_list_widget').css("display", "");
                     $('#keyword_list_array').append('<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>' +' '+ '<a href="javascript:void(0);" class="close" id="cancel_keyword"> X </a>');
                 }

                 var new_url = '';
                 $('#loading_image').css("display", "");
                 if(window.location.href.indexOf('?') != -1){
                     var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                 }
                 appendGeturl(new_url);

                 var currentLocation = window.location;
                 // window.location.href = currentLocation;
             });

             function getSearchParams(k){
                 var p={};
                 location.search.replace(/[?&]+([^=&]+)=([^&]*)/gi,function(s,k,v){p[k]=v})
                 return k?p[k]:p;
             }
         });
     </script>
   </body>
</html>