<!doctype html>
<html lang="en">
   <head>
      <?php 
         $data['title'] = 'Designer Details | Printadors';
         $this->load->view('admin/includes/head',$data); 
      ?>
      <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
      <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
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
            $data['page'] = 'designer';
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
                           <h4 class="mb-0">Designer Profile</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                 <li class="breadcrumb-item active">Designer Profile</li>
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
                        $ban = $this->aauth->is_banned($designer_details->user_id);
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
                                 <h5 class="font-size-16 mb-1"><a href="#" class="text-reset ">Wecome <?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?> <?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?>! <i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i></a></h5>
                                 <p class="text-muted mb-0"><?php echo (!empty($ban)) ? 'Inactive' : 'Active'; ?>  - Designer</p>
                              </div>
                              <div class="flex-shrink-0">
                                 <div class="dropdown chat-noti-dropdown">
                                    <button class="btn dropdown-toggle py-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="uil uil-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item status changestatus" href="javascript:void(0);" data-user="<?php echo ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''); ?>" data-id="<?php echo ((isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : ''); ?>" data-status="<?php echo (!empty($ban)) ? 'suspended' : 'active'; ?>"><?php echo (!empty($ban)) ? 'Activate Account' : 'Deactivate Account'; ?></a>
                                       <!-- <a class="dropdown-item" href="#">Edit</a>
                                       <a class="dropdown-item" href="#">Add Contact</a>
                                       <a class="dropdown-item" href="#">Setting</a> -->
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="pb-3">
                           <div class="chat-message-list" data-simplebar>
                              <div class="p-4 border-top">
                                 <div>
                                    <div class="float-end">
                                        <button type="button" class="btn btn-primary waves-effect waves-light" data-bs-toggle="modal" data-bs-target="#myModal"><i class="fa fa-edit"></i> Edit Profile</button>

                                    </div>
                                    <h5 class="font-size-16 mb-3"><i class="fa fa-user me-1"></i> Profile Details</h5>
                                    <div class="table-responsive mt-4">
                                       <div>
                                          <p class="mb-1">Name :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?> <?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Mobile :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($designer_details->phone) && !empty($designer_details->phone)) ? $designer_details->phone : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Email :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($designer_details->email) && !empty($designer_details->email)) ? $designer_details->email : ''); ?></h5>
                                       </div>
                                       <?php  $get_designer_address = ($designer_details->id) ? $this->CommonModel->get_address($designer_details->id, 'designer') : ''; ?>
                                       <div class="mt-3">
                                          <p class="mb-1">Location :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($get_designer_address->address1) && !empty($get_designer_address->address1)) ? $get_designer_address->address1 : ''); ?> <?php echo ((isset($get_designer_address->address2) && !empty($get_designer_address->address2)) ? ', '.$get_designer_address->address2 : ''); ?> <?php echo ((isset($get_designer_address->city) && !empty($get_designer_address->city)) ? ', '. $this->CommonModel->get_location_name($get_designer_address->city) :''); ?> <?php echo ((isset($get_designer_address->state) && !empty($get_designer_address->state)) ? ', '.$this->CommonModel->get_location_name($get_designer_address->state) :''); ?> <?php echo ((isset($get_designer_address->country) && !empty($get_designer_address->country)) ? ', '.$this->CommonModel->get_location_name($get_designer_address->country) :''); ?> <?php echo ((isset($get_designer_address->zipcode) && !empty($get_designer_address->zipcode)) ? ' - '.$get_designer_address->zipcode : '');?></h5>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="p-4 border-top">
                                 <div>
                                    <h5 class="font-size-16 mb-3"><i class="uil uil-lock-alt me-1"></i> Password settings</h5>
                                    <div class="p-2 mt-4">
                                       <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>admin/change_password" method="POST" autocomplete="off">
                                          <input type="hidden" class="form-control"  name="redirect_url" value="<?php echo ((isset($redirect_url) && !empty($redirect_url)) ? $redirect_url : ''); ?>">
                                          <input type="hidden" class="form-control" id="username" placeholder="Enter User ID" name="user_id" value="<?php echo ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''); ?>">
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
                                 <div class="col-md-4 col-6">
                                    <h5 class="font-size-16 mb-1 text-truncate"><a href="#" class="text-reset ">Designer Dashboard</a></h5>
                                 </div>
                                 <div class="col-md-8 col-6">
                                    <ul class="list-inline user-chat-nav text-end mb-0">
                                       <li class="list-inline-item">
                                          <div class="dropdown">
                                             <button class="btn nav-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                             <i class="uil uil-search"></i>
                                             </button>
                                             <div class="dropdown-menu dropdown-menu-end dropdown-menu-md">
                                                <form class="p-2">
                                                   <div>
                                                      <input type="text" class="form-control rounded" placeholder="Search...">
                                                   </div>
                                                </form>
                                             </div>
                                          </div>
                                       </li>
                                    </ul>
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
                                       
                                    </ul>
                                    <!-- Tab content -->
                                    <div class="tab-content p-4">
                                       <div class="tab-pane active" id="about" role="tabpanel">
                                          <div class="row mt-4">
                                             <div class="col-xl-4 col-sm-6">
                                                <div class="card">
                                                   <div class="card-body p-3">
                                                      <div class="">
                                                         <div class="d-flex align-items-center overflow-hidden">
                                                            <div class="flex-shrink-0 me-3">
                                                               <div class="avatar align-self-center">
                                                                  <div class="avatar-title rounded bg-primary-subtle text-primary font-size-24">
                                                                     <i class="fa fa-list"></i>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                               <h5 class="font-size-15 mb-1 text-truncate">Total Orders</h5>
                                                               <a href="#" class="font-size-14 text-muted text-truncate"><u>View orders </u></a>
                                                            </div>
                                                         </div>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1">100</p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate">90 Completed</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: 90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="90">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-6">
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
                                                               <h5 class="font-size-15 mb-1 text-truncate">Pending Orders</h5>
                                                               <a href="#" class="font-size-14 text-muted text-truncate"><u>View pending orders</u></a>
                                                            </div>
                                                         </div>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1">100</p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate">10 pending</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: 10%" aria-valuenow="10" aria-valuemin="0" aria-valuemax="10">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                             <div class="col-xl-4 col-sm-6">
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
                                                               <a href="#" class="font-size-14 text-muted text-truncate"><u>View Folder</u></a>
                                                            </div>
                                                         </div>
                                                         <div class="mt-3 pt-1">
                                                            <div class="d-flex justify-content-between">
                                                               <p class="text-muted font-size-13 mb-1">100</p>
                                                               <p class="text-muted font-size-13 mb-1 text-truncate">90 Completed</p>
                                                            </div>
                                                            <div class="progress animated-progess custom-progress">
                                                               <div class="progress-bar bg-gradient bg-primary" role="progressbar" style="width: 70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="70">
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <!-- end col -->
                                          </div>
                                          <div>
                                             
                                             <div>
                                                <h5 class="font-size-16 mb-4">Latest Orders</h5>
                                                <div class="table-responsive">
                                                   <table class="table table-nowrap table-hover mb-0">
                                                      <thead>
                                                         <tr>
                                                            <th scope="col">#</th>
                                                            <th scope="col">Order Decription</th>
                                                            <th scope="col">Due Date</th>
                                                            <th scope="col">Status</th>
                                                            <th scope="col" style="width: 120px;">Action</th>
                                                         </tr>
                                                      </thead>
                                                      <tbody>
                                                         <tr>
                                                            <th scope="row">01</th>
                                                            <td><a href="#" class="text-reset ">Brand Logo Design</a>
                                                               <p>#CUST1001 - John Doe</p>
                                                            </td>
                                                            <td>
                                                               18 Jun, 2020
                                                            </td>
                                                           
                                                            <td>
                                                               <span class="badge bg-primary font-size-12">Ongoing</span>
                                                            </td>
                                                            <td>
                                                               <div class="dropdown">
                                                                  <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                  <i class="uil uil-ellipsis-v"></i>
                                                                  </a>
                                                                  <div class="dropdown-menu dropdown-menu-end">
                                                                     <a class="dropdown-item" href="#">View</a>
                                                                     <a class="dropdown-item" href="#">Edit</a>
                                                                     <a class="dropdown-item" href="#">Delete</a>
                                                                  </div>
                                                               </div>
                                                            </td>
                                                         </tr>
                                                         <tr>
                                                            <th scope="row">02</th>
                                                            <td><a href="#" class="text-reset ">T-shirt Design</a>
                                                            <p>#CUST1001 - John Doe</p></td>
                                                            <td>
                                                               06 Jun, 2020
                                                            </td>
                                                           
                                                            <td>
                                                               <span class="badge bg-primary font-size-12">Approved</span>
                                                            </td>
                                                            <td>
                                                               <div class="dropdown">
                                                                  <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                  <i class="uil uil-ellipsis-v"></i>
                                                                  </a>
                                                                  <div class="dropdown-menu dropdown-menu-end">
                                                                     <a class="dropdown-item" href="#">View</a>
                                                                     <a class="dropdown-item" href="#">Edit</a>
                                                                     <a class="dropdown-item" href="#">Delete</a>
                                                                  </div>
                                                               </div>
                                                            </td>
                                                         </tr>
                                                         <tr>
                                                            <th scope="row">03</th>
                                                            <td><a href="#" class="text-reset ">Flyer design</a>
                                                            <p>#CUST1001 - John Doe</p></td>
                                                            <td>
                                                               28 May, 2020
                                                            </td>
                                                           
                                                            <td>
                                                               <span class="badge bg-success font-size-12">Completed</span>
                                                            </td>
                                                            <td>
                                                               <div class="dropdown">
                                                                  <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                  <i class="uil uil-ellipsis-v"></i>
                                                                  </a>
                                                                  <div class="dropdown-menu dropdown-menu-end">
                                                                     <a class="dropdown-item" href="#">View</a>
                                                                     <a class="dropdown-item" href="#">Edit</a>
                                                                     <a class="dropdown-item" href="#">Delete</a>
                                                                  </div>
                                                               </div>
                                                            </td>
                                                         </tr>
                                                         <tr>
                                                            <th scope="row">04</th>
                                                            <td><a href="#" class="text-reset ">Minible Landing</a>
                                                            <p>#CUST1001 - John Doe</p></td>
                                                            <td>
                                                               13 May, 2020
                                                            </td>
                                                           
                                                            <td>
                                                               <span class="badge bg-danger font-size-12">Declined</span>
                                                            </td>
                                                            <td>
                                                               <div class="dropdown">
                                                                  <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                                  <i class="uil uil-ellipsis-v"></i>
                                                                  </a>
                                                                  <div class="dropdown-menu dropdown-menu-end">
                                                                     <a class="dropdown-item" href="#">View</a>
                                                                     <a class="dropdown-item" href="#">Edit</a>
                                                                     <a class="dropdown-item" href="#">Delete</a>
                                                                  </div>
                                                               </div>
                                                            </td>
                                                         </tr>
                                                         
                                                      </tbody>
                                                   </table>
                                                </div>
                                             </div>
                                          </div>
                                       </div>
                                       <div class="tab-pane" id="tasks" role="tabpanel">
                                          <div>
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Order ID</th>
                                                            <th>Order Name</th>
                                                            <th>Date</th>
                                                            <th>Customer</th>
                                                            <th>Due Date</th>
                                                            <th>Order Status</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
            
                                                        <tr>
                                                            <td><a href="javascript: void(0);" class="text-reset  fw-bold">#MN0132</a> </td>
                                                            <td>
                                                              Brand Logo Design
                                                            </td>
                                                            <td>
                                                                10 Jul, 2020
                                                            </td>
                                                            <td>Melvin Martin</td>
                                                            
                                                            <td>
                                                               07 Jul, 2020
                                                            </td>
                                                            <td>
                                                                <div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>
                                                            </td>
                                                            
                                                            <td>
                                                           <div class="dropdown">
                                                              <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                              <i class="uil uil-ellipsis-v"></i>
                                                              </a>
                                                              <div class="dropdown-menu dropdown-menu-end">
                                                                 <a class="dropdown-item" href="view-order.html">View</a>
                                                                 <a class="dropdown-item" href="#">Edit</a>
                                                                 <a class="dropdown-item" href="#">Delete</a>
                                                              </div>
                                                           </div>
                                                        </td>
                                                        </tr>
            
                                                        <tr>
                                                            <td><a href="javascript: void(0);" class="text-reset  fw-bold">#MN0131</a> </td>
                                                            <td>
                                                              Flyer Design
                                                            </td>
                                                            <td>
                                                                09 Jul, 2020
                                                            </td>
                                                            <td>Roy Michael</td>
                                                            
                                                            <td>
                                                               07 Jul, 2020
                                                            </td>
                                                            <td>
                                                                <div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>
                                                            </td>
                                                            
                                                            <td>
                                                           <div class="dropdown">
                                                              <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                              <i class="uil uil-ellipsis-v"></i>
                                                              </a>
                                                              <div class="dropdown-menu dropdown-menu-end">
                                                                 <a class="dropdown-item" href="view-order.html">View</a>
                                                                 <a class="dropdown-item" href="#">Edit</a>
                                                                 <a class="dropdown-item" href="#">Delete</a>
                                                              </div>
                                                           </div>
                                                        </td>
                                                        </tr>
            
                                                        <tr>
                                                            <td><a href="javascript: void(0);" class="text-reset  fw-bold">#MN0130</a> </td>
                                                            <td>
                                                             Logo Design
                                                            </td>
                                                            <td>
                                                                08 Jul, 2020
                                                            </td>
                                                            <td>Shelby Wolf</td>
                                                            
                                                            <td>
                                                               07 Jul, 2020
                                                            </td>
                                                            <td>
                                                                <div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Ongoing</div>
                                                            </td>
                                                            <td>
                                                           <div class="dropdown">
                                                              <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                              <i class="uil uil-ellipsis-v"></i>
                                                              </a>
                                                              <div class="dropdown-menu dropdown-menu-end">
                                                                 <a class="dropdown-item" href="view-order.html">View</a>
                                                                 <a class="dropdown-item" href="#">Edit</a>
                                                                 <a class="dropdown-item" href="#">Delete</a>
                                                              </div>
                                                           </div>
                                                        </td>
                                                        </tr>
                                                        <tr>                                                              
                                                            
                                                            <td><a href="javascript: void(0);" class="text-reset  fw-bold">#MN0129</a></td>
                                                            <td>
                                                              T-shirt Design
                                                            </td>
                                                            <td>
                                                                07 Jul, 2020
                                                            </td>
                                                            <td>James Riddick</td>
                                                            
                                                            <td>
                                                                07 Jul, 2020
                                                            </td>
                                                            <td>
                                                                <div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>
                                                            </td>
                                                            <td>
                                                           <div class="dropdown">
                                                              <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                              <i class="uil uil-ellipsis-v"></i>
                                                              </a>
                                                              <div class="dropdown-menu dropdown-menu-end">
                                                                 <a class="dropdown-item" href="view-order.html">View</a>
                                                                 <a class="dropdown-item" href="#">Edit</a>
                                                                 <a class="dropdown-item" href="#">Delete</a>
                                                              </div>
                                                           </div>
                                                        </td>
                                                        </tr>
                                                        <tr>
                                                          
                                                            <td><a href="javascript: void(0);" class="text-reset  fw-bold">#MN0128</a></td>
                                                            <td>
                                                              Banner Design
                                                            </td>
                                                            <td>
                                                                07 Jul, 2020
                                                            </td>
                                                            <td>George Kwan</td>
                                                            
                                                            <td>
                                                                07 Jul, 2020
                                                            </td>
                                                            <td>
                                                                <div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending</div>
                                                            </td>
                                                            <td>
                                                           <div class="dropdown">
                                                              <a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true">
                                                              <i class="uil uil-ellipsis-v"></i>
                                                              </a>
                                                              <div class="dropdown-menu dropdown-menu-end">
                                                                 <a class="dropdown-item" href="view-order.html">View</a>
                                                                 <a class="dropdown-item" href="#">Edit</a>
                                                                 <a class="dropdown-item" href="#">Delete</a>
                                                              </div>
                                                           </div>
                                                        </td>
                                                        </tr>
                                                       
                                                    </tbody>
                                                </table>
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
                           <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_designer" autocomplete="off">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="myModalLabel">Edit Profile - #DSGN<?php echo ((isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : ''); ?> <?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?> <?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?></h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">   
                                 <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : ''); ?>" name="designer_id">
                                 <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_designer_address->id) && !empty($get_designer_address->id)) ? $get_designer_address->id : ''); ?>" name="address_id">
                                 <div class="row">         
                                                                                       
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">First Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : ''); ?>" name="first_name">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Last Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''); ?>" name="last_name">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">                                                            
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Phone Number</label>
                                          <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($designer_details->phone_no) && !empty($designer_details->phone)) ? $designer_details->phone : ''); ?>">
                                          <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($designer_details->phone) && !empty($designer_details->phone)) ? $designer_details->phone : ''); ?>">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Email Id</label>
                                          <input type="email" class="form-control" id="formrow-email-input" value="<?php echo ((isset($designer_details->email) && !empty($designer_details->email)) ? $designer_details->email : ''); ?>" name="email">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row"> 
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address1</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_designer_address->address1) && !empty($get_designer_address->address1)) ? $get_designer_address->address1 : ''); ?>" name="address1">
                                       </div>
                                    </div> 
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address2</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($get_designer_address->address2) && !empty($get_designer_address->address2)) ? $get_designer_address->address2 : ''); ?>" name="address2">
                                       </div>
                                    </div> 
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Country</label>
                                          <select name="country" id="country" class="form-control select">
                                             <option value="<?php echo $get_designer_address->country;?>" 
                                                <?php
                                                   if(isset($get_designer_address->country) && !empty($get_designer_address->country)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_designer_address->country) && !empty($get_designer_address->country)) ? $this->CommonModel->get_location_name($get_designer_address->country) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">State</label>
                                          <select name="state" id="state" class="form-control">
                                             <option value="<?php echo $get_designer_address->state;?>" 
                                                <?php
                                                   if(isset($get_designer_address->state) && !empty($get_designer_address->state)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_designer_address->state) && !empty($get_designer_address->state)) ? $this->CommonModel->get_location_name($get_designer_address->state) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">City</label>
                                          <select name="city" id="city" class="form-control">
                                             <option value="<?php echo $get_designer_address->city;?>" 
                                                <?php
                                                   if(isset($get_designer_address->city) && !empty($get_designer_address->city)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($get_designer_address->city) && !empty($get_designer_address->city)) ? $this->CommonModel->get_location_name($get_designer_address->city) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Zip Code</label>
                                          <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode" value="<?php echo ((isset($get_designer_address->zipcode) && !empty($get_designer_address->zipcode)) ? $get_designer_address->zipcode : ''); ?>">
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
                  message = "The Designer will become Suspend!";
                  url = "<?php echo base_url(); ?>admin/ban";
                  title = 'Make Complete';
                  new_status = 'suspended';
                  new_class = 'btn-danger';
                  old_class = 'btn-success';
                  new_html = '<i class="fa fa-times"></i> Suspended ';

               } else {
                  message = "The Designer will become Active!";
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
                                    'data_table' : 'designers'
                                    },
                              url: url,
                              dataType: 'json',
                              success: function (data) {
                                if(data.status == 1){
                                 swal({
                                   title: 'Success!',
                                    timer: 5000,
                                    text: "The Designer status has got "+ new_status + ' !',
                                    // text: 'Activated Successfully!',
                                    type: 'success'
                                 });
                               }else{
                                 swal({
                                   title: 'Failed!',
                                   timer: 3000,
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
                                text: "The Designer Status is still " + user_status.substr(0,1).toUpperCase()+user_status.substr(1),
                                type: 'error'
                             });
                         }
                     });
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
             var entered_phone_number = "<?php echo ((isset($designer_details->phone) && !empty($designer_details->phone)) ? $designer_details->phone : ''); ?>";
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

   </body>
</html>