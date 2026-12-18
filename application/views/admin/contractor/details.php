<!doctype html>
<html lang="en">
   <head>
      <?php
         $data['title'] = 'Contractor Details | Printadors';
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
            $data['page'] = 'contractor';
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
                           <h4 class="mb-0">Contractor Profile</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                 <li class="breadcrumb-item active">Contractor Profile</li>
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
                        $ban = $this->aauth->is_banned($contractor_details->users_id);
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
                                 <h5 class="font-size-16 mb-1"><a href="#" class="text-reset ">Wecome <?php echo ((isset($contractor_details->first_name) && !empty($contractor_details->first_name)) ? $contractor_details->first_name : ''); ?> <?php echo ((isset($contractor_details->last_name) && !empty($contractor_details->last_name)) ? $contractor_details->last_name : ''); ?>! <i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i></a></h5>
                                 <p class="text-muted mb-0"><?php echo (!empty($ban)) ? 'Inactive' : 'Active'; ?>  - Contractor</p>
                              </div>
                              <div class="flex-shrink-0">
                                 <div class="dropdown chat-noti-dropdown">
                                    <button class="btn dropdown-toggle py-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="uil uil-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-end">
                                       <a class="dropdown-item status changestatus" href="javascript:void(0);" data-user="<?php echo ((isset($contractor_details->users_id) && !empty($contractor_details->users_id)) ? $contractor_details->users_id : ''); ?>" data-id="<?php echo ((isset($contractor_details->id) && !empty($contractor_details->id)) ? $contractor_details->id : ''); ?>" data-status="<?php echo (!empty($ban)) ? 'suspended' : 'active'; ?>"><?php echo (!empty($ban)) ? 'Activate Account' : 'Deactivate Account'; ?></a>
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
                                             $user = (isset($contractor_details->users_id) && !empty($contractor_details->users_id)) ? $this->aauth->get_user($contractor_details->users_id) : '';
                                             echo ((isset($user->username) && !empty($user->username)) ? $user->username : '');
                                          ?>

                                          </h5>
                                       </div>
                                       <div>
                                          <p class="mb-1">Name :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->first_name) && !empty($contractor_details->first_name)) ? $contractor_details->first_name : ''); ?> <?php echo ((isset($contractor_details->last_name) && !empty($contractor_details->last_name)) ? $contractor_details->last_name : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Mobile :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->phone) && !empty($contractor_details->phone)) ? $contractor_details->phone : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Email :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->email) && !empty($contractor_details->email)) ? $contractor_details->email : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Percentage to be Paid :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->contractor_percentage) && !empty($contractor_details->contractor_percentage)) ? $contractor_details->contractor_percentage.'%' : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Referral Code :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->referral_code) && !empty($contractor_details->referral_code)) ? $contractor_details->referral_code : ''); ?></h5>
                                       </div>
                                       <div class="mt-3">
                                          <p class="mb-1">Location :</p>
                                          <h5 class="font-size-16"><?php echo ((isset($contractor_details->address1) && !empty($contractor_details->address1)) ? $contractor_details->address1 : ''); ?> <?php echo ((isset($contractor_details->address2) && !empty($contractor_details->address2)) ? ', '.$contractor_details->address2 : ''); ?> <?php echo ((isset($contractor_details->city) && !empty($contractor_details->city)) ? ', '. $this->CommonModel->get_location_name($contractor_details->city) :''); ?> <?php echo ((isset($contractor_details->state) && !empty($contractor_details->state)) ? ', '.$this->CommonModel->get_location_name($contractor_details->state) :''); ?> <?php echo ((isset($contractor_details->country) && !empty($contractor_details->country)) ? ', '.$this->CommonModel->get_location_name($contractor_details->country) :''); ?> <?php echo ((isset($contractor_details->zipcode) && !empty($contractor_details->zipcode)) ? ' - '.$contractor_details->zipcode : '');?></h5>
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
                                          <input type="hidden" class="form-control" id="username" placeholder="Enter User ID" name="user_id" value="<?php echo ((isset($contractor_details->users_id) && !empty($contractor_details->users_id)) ? $contractor_details->users_id : ''); ?>">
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
                                    <h5 class="font-size-16 mb-1 text-truncate"><a href="#" class="text-reset ">Contractor Dashboard</a>
                                    <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url(); ?>admin/contractors"> <i class="fa fa-arrow-left"> </i> Back to Contractors</a>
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
                                          <a class="nav-link active" data-bs-toggle="tab" href="#invited" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Invited List</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#signedup" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Signedup List</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#subscribed" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Subscribed List</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#renewed" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Renewed List</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#cancelled" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Cancelled List</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#pending" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Pending Payment</span>
                                          </a>
                                       </li>
                                       <li class="nav-item">
                                          <a class="nav-link" data-bs-toggle="tab" href="#completed" role="tab">
                                          <i class="uil uil-list-ul font-size-20"></i>
                                          <span class="d-none d-sm-block">Completed Payment</span>
                                          </a>
                                       </li>

                                    </ul>
                                    <!-- Tab content -->
                                    <div class="tab-content p-4">
                                       <div class="tab-pane active" id="invited" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Invited List
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th>Sl.No</th>
                                                        <th>Invitee Details</th>
                                                        <th>Invited On</th>
                                                        <th>Status</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $referral = $this->AdminModel->refferal_list($contractor_details->id,1);
                                                     if($referral){
                                                        $row = 1;
                                                        foreach($referral as $ls){
                                                          if(isset($ls->status) && !empty($ls->status)){
                                                             if($ls->status == '1'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Invited</span>';
                                                             }
                                                             if($ls->status == '2'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-success">Signed Up</span>';
                                                             }
                                                             if($ls->status == '3'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-primary">Subscribed</span>';
                                                             }
                                                          }
                                                  ?>
                                                           <tr>
                                                              <td><?php echo $row++; ?></td>
                                                              <td><?php echo ((isset($ls->email) && !empty($ls->email)) ? $ls->email : ''); ?> - <?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?>
                                                              </td>
                                                              <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?>
                                                              </td>
                                                              <td><?php echo ((isset($invite_status) && !empty($invite_status)) ?  $invite_status: ''); ?></td>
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
                                       <div class="tab-pane" id="signedup" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Signedup List
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th>Sl.No</th>
                                                        <th>Customer Name</th>
                                                        <th>Contact Details</th>
                                                        <th>Signedup On</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $referral = $this->AdminModel->refferal_signup_list($contractor_details->id,2);
                                                     if($referral){
                                                        $row = 1;
                                                        foreach($referral as $ls){
                                                          if(isset($ls->status) && !empty($ls->status)){
                                                             if($ls->status == '1'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Invited</span>';
                                                             }
                                                             if($ls->status == '2'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-success">Signed Up</span>';
                                                             }
                                                             if($ls->status == '3'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-primary">Subscribed</span>';
                                                             }
                                                          }
                                                  ?>
                                                           <tr>
                                                              <td><?php echo $row++; ?></td>
                                                              <td><?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>  <?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($ls->email_id) && !empty($ls->email_id)) ? $ls->email_id : ''); ?> <br> <?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?></td>
                                                              <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
                                                              <td><?php echo ((isset($invite_status) && !empty($invite_status)) ?  $invite_status: ''); ?></td>
                                                              <td><a href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo $ls->id;?>" class="btn btn-xs btn-primary" title=""> <i class="glyph-icon icon-eye"></i> View</a></td>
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
                                       <div class="tab-pane" id="subscribed" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Subscribed List
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th>Sl.No</th>
                                                        <th>Customer Name</th>
                                                        <th>Contact Details</th>
                                                        <th>Package Name</th>
                                                        <th>Package Price</th>
                                                        <th>Subscription Date</th>
                                                        <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $referral = $this->AdminModel->refferal_subscribed_list($contractor_details->id,3);
                                                     if($referral){
                                                        $row = 1;
                                                        foreach($referral as $ls){
                                                          if(isset($ls->status) && !empty($ls->status)){
                                                             if($ls->status == '1'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Invited</span>';
                                                             }
                                                             if($ls->status == '2'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-success">Signed Up</span>';
                                                             }
                                                             if($ls->status == '3'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-primary">Subscribed</span>';
                                                             }
                                                          }
                                                  ?>
                                                           <tr>
                                                              <td><?php echo $row++; ?></td>
                                                              <?php
                                                                $customer_details = $this->AdminModel->get_customer_details_by_user_id($ls->user_id);
                                                              ?>
                                                              <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> <br> <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></td>
                                                              <?php
                                                                $package_details = $this->AdminModel->get_package_details($ls->package_id);
                                                              ?>
                                                              <td><?php echo ((isset($package_details->name) && !empty($package_details->name)) ? $package_details->name : ''); ?></td>
                                                              <td><?php echo ((isset($ls->package_price) && !empty($ls->package_price)) ? $ls->package_price : ''); ?></td>
                                                              <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
                                                              <td><a href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''); ?>" class="btn btn-xs btn-primary" title=""> <i class="glyph-icon icon-eye"></i> View</a></td>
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
                                       <div class="tab-pane" id="renewed" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Renewed List
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th>Sl.No</th>
                                                        <th>Customer Name</th>
                                                        <th>Contact Details</th>
                                                        <th>Renewed Date</th>
                                                        <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $referral = $this->AdminModel->refferal_renewed_list($contractor_details->id,4);
                                                     if($referral){
                                                        $row = 1;
                                                        foreach($referral as $ls){
                                                          if(isset($ls->status) && !empty($ls->status)){
                                                             if($ls->status == '1'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Invited</span>';
                                                             }
                                                             if($ls->status == '2'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-success">Signed Up</span>';
                                                             }
                                                             if($ls->status == '3'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-primary">Subscribed</span>';
                                                             }
                                                          }
                                                  ?>
                                                           <tr>
                                                              <td><?php echo $row++; ?></td>
                                                              <td><?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>  <?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($ls->email_id) && !empty($ls->email_id)) ? $ls->email_id : ''); ?> - <?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?></td>
                                                              <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
                                                              <td><a href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" class="btn btn-xs btn-primary" title=""> <i class="glyph-icon icon-eye"></i> View</a></td>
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
                                       <div class="tab-pane" id="cancelled" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Cancelled List
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th>Sl.No</th>
                                                        <th>Customer Name</th>
                                                        <th>Contact Details</th>
                                                        <th>Cancelled Date</th>
                                                        <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $referral = $this->AdminModel->refferal_cancelled_list($contractor_details->id,5);
                                                     if($referral){
                                                        $row = 1;
                                                        foreach($referral as $ls){
                                                          if(isset($ls->status) && !empty($ls->status)){
                                                             if($ls->status == '1'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Invited</span>';
                                                             }
                                                             if($ls->status == '2'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-success">Signed Up</span>';
                                                             }
                                                             if($ls->status == '3'){
                                                                $invite_status = '<span style="font-size: 100%;" class="btn btn-xs btn-primary">Subscribed</span>';
                                                             }
                                                          }
                                                  ?>
                                                           <tr>
                                                              <td><?php echo $row++; ?></td>
                                                              <td><?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>  <?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($ls->email_id) && !empty($ls->email_id)) ? $ls->email_id : ''); ?> - <?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?></td>
                                                              <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
                                                              <td><a href="<?php echo base_url(); ?>admin/customer_details?id=<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" class="btn btn-xs btn-primary" title=""> <i class="glyph-icon icon-eye"></i> View</a></td>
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
                                       <div class="tab-pane" id="pending" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Pending Payment
                                               <a href="javascript:void(0);" class="btn btn-primary  text-white total_pay" style="float:right">Pay Amount :   <span id="invoice_total_amount">0</span></a>
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                        <th></th>
                                                        <th>Invoice No#</th>
                                                        <th>Description</th>
                                                        <th>Invoice Date</th>
                                                        <th>Total Amount</th>
                                                        <th>Paid Amount</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $invoice = $this->AdminModel->contractor_invoice_list($contractor_details->id,'pending');
                                                     if($invoice){
                                                        $row = 1;
                                                        foreach($invoice as $list){
                                                  ?>
                                                           <tr>
                                                              <td><input type="checkbox" class="invoice_number" data-pending="<?php echo ($list->total_amount - $list->paid_amount); ?>" data-total="<?php echo $list->total_amount; ?>" value="<?php echo $list->id; ?>" style="width: 20px;height: 20px"></td>
                                                              <td><?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?></td>
                                                              <?php
                                                                $customer_details = $this->AdminModel->customer_details($list->customer_id);
                                                              ?>
                                                              <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($list->invoice_date) && !empty($list->invoice_date)) ? date("m-d-Y", strtotime($list->invoice_date)) : ''); ?></td>
                                                              <td>$<?php echo ((isset($list->total_amount) && !empty($list->total_amount)) ? $list->total_amount : ''); ?></td>
                                                              <td>$<?php echo ((isset($list->paid_amount) && !empty($list->paid_amount)) ? $list->paid_amount : ''); ?></td>
                                                              <td><?php if(isset($list->payment_status) && !empty($list->payment_status)){
                                                                  if($list->payment_status == 'pending'){
                                                                    echo '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Pending</span>';
                                                                  }
                                                                  if($list->payment_status == 'completed'){
                                                                    echo '<span style="font-size: 100%;" class="btn btn-xs btn-success">Completed</span>';
                                                                  }
                                                                } ?></td>
                                                              <td>
                                                                <!-- <a href="<?php //echo base_url(); ?>admin/contractor_invoice_details?id=<?php echo $list->id; ?>" class="btn btn-xs btn-primary " title=""> <i class="glyph-icon icon-edit"></i> View</a> -->
                                                                 <a href="javascript:void(0);" class="btn btn-info btn-xs payment_details" data-id="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" >
                                                                <i class="glyph-icon icon-money"></i> Payment Details</a></td>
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
                                       <div class="tab-pane" id="completed" role="tabpanel">
                                          <div class="row mt-4">
                                            <h4 class="card-title mb-4">
                                               Completed Payment
                                            </h4>
                                            <div class="table-responsive">
                                               <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                  <thead class="table-light">
                                                     <tr>
                                                       <!-- <th></th> -->
                                                       <th>Inv No#</th>
                                                       <th>Description</th>
                                                       <th>Inv Date</th>
                                                       <th>Total Amount</th>
                                                       <th>Paid Amount</th>
                                                       <th>Status</th>
                                                       <th>Action</th>
                                                     </tr>
                                                  </thead>
                                                  <tbody>
                                                  <?php
                                                     $invoice = $this->AdminModel->contractor_invoice_list($contractor_details->id,'completed');
                                                     if($invoice){
                                                        $row = 1;
                                                        foreach($invoice as $list){
                                                  ?>
                                                           <tr>
                                                              <!-- <td><input type="checkbox" class="invoice_number" data-pending="<?php //echo ($list->total_amount - $list->paid_amount); ?>" data-total="<?php //echo $list->total_amount; ?>" value="<?php //echo $list->id; ?>" style="width: 20px;height: 20px"></td> -->
                                                              <td><?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?></td>
                                                              <?php
                                                                $customer_details = $this->AdminModel->customer_details($list->customer_id);
                                                              ?>
                                                              <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                              <td><?php echo ((isset($list->invoice_date) && !empty($list->invoice_date)) ? date("m-d-Y", strtotime($list->invoice_date)) : ''); ?></td>
                                                              <td>$<?php echo ((isset($list->total_amount) && !empty($list->total_amount)) ? $list->total_amount : ''); ?></td>
                                                              <td>$<?php echo ((isset($list->paid_amount) && !empty($list->paid_amount)) ? $list->paid_amount : ''); ?></td>
                                                              <td><?php if(isset($list->payment_status) && !empty($list->payment_status)){
                                                                  if($list->payment_status == 'pending'){
                                                                    echo '<span style="font-size: 100%;" class="btn btn-xs btn-warning">Pending</span>';
                                                                  }
                                                                  if($list->payment_status == 'completed'){
                                                                    echo '<span style="font-size: 100%;" class="btn btn-xs btn-success">Completed</span>';
                                                                  }
                                                                } ?></td>
                                                              <td>
                                                               <!-- <a href="<?php //echo base_url(); ?>admin/contractor_invoice_details?id=<?php //echo $list->id; ?>" class="btn btn-xs btn-primary " title=""> <i class="glyph-icon icon-edit"></i> View</a> -->
                                                                 <a href="javascript:void(0);" class="btn btn-info btn-xs payment_details" data-id="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" >
                                                                <i class="glyph-icon icon-money"></i> Payment Details</a></td>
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
                           <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>admin/manage_contractor" autocomplete="off">
                              <div class="modal-header">
                                 <h5 class="modal-title" id="myModalLabel">Edit Profile - #DSGN<?php echo ((isset($contractor_details->id) && !empty($contractor_details->id)) ? $contractor_details->id : ''); ?> <?php echo ((isset($contractor_details->first_name) && !empty($contractor_details->first_name)) ? $contractor_details->first_name : ''); ?> <?php echo ((isset($contractor_details->last_name) && !empty($contractor_details->last_name)) ? $contractor_details->last_name : ''); ?></h5>
                                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                              </div>
                              <div class="modal-body">
                                 <input type="hidden" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->id) && !empty($contractor_details->id)) ? $contractor_details->id : ''); ?>" name="contractor_id">

                                 <div class="row">

                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">First Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->first_name) && !empty($contractor_details->first_name)) ? $contractor_details->first_name : ''); ?>" name="first_name">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Last Name</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->last_name) && !empty($contractor_details->last_name)) ? $contractor_details->last_name : ''); ?>" name="last_name">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Phone Number</label>
                                          <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($contractor_details->phone_no) && !empty($contractor_details->phone)) ? $contractor_details->phone : ''); ?>">
                                          <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($contractor_details->phone) && !empty($contractor_details->phone)) ? $contractor_details->phone : ''); ?>">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3 form-group">
                                          <label class="form-label" for="formrow-email-input">Email Id</label>
                                          <input type="email" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->email) && !empty($contractor_details->email)) ? $contractor_details->email : ''); ?>" name="email">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Percentage to be Paid</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->contractor_percentage) && !empty($contractor_details->contractor_percentage)) ? $contractor_details->contractor_percentage : ''); ?>" name="contractor_percentage">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                         <label for="owner-field" class="form-label">Contact Type</label>
                                         <select class="form-control" name="contractor_type">
                                           <option value="">Select Contact Type</option>
                                           <option value="Sales" <?php echo ((isset($contractor_details->contractor_type) && !empty($contractor_details->contractor_type) && ($contractor_details->contractor_type=='Sales')) ? 'selected="selected"' : ''); ?>>Sales</option>
                                           <option value="Marketing" <?php echo ((isset($contractor_details->contractor_type) && !empty($contractor_details->contractor_type) && ($contractor_details->contractor_type=='Marketing')) ? 'selected="selected"' : ''); ?>>Marketing</option>
                                         </select>
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address1</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->address1) && !empty($contractor_details->address1)) ? $contractor_details->address1 : ''); ?>" name="address1">
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Address2</label>
                                          <input type="text" class="form-control" id="formrow-email-input" value="<?php echo ((isset($contractor_details->address2) && !empty($contractor_details->address2)) ? $contractor_details->address2 : ''); ?>" name="address2">
                                       </div>
                                    </div>
                                 </div>
                                 <div class="row">
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Country</label>
                                          <select name="country" id="country" class="form-control select">
                                             <option value="<?php echo $contractor_details->country;?>"
                                                <?php
                                                   if(isset($contractor_details->country) && !empty($contractor_details->country)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($contractor_details->country) && !empty($contractor_details->country)) ? $this->CommonModel->get_location_name($contractor_details->country) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">State</label>
                                          <select name="state" id="state" class="form-control">
                                             <option value="<?php echo $contractor_details->state;?>"
                                                <?php
                                                   if(isset($contractor_details->state) && !empty($contractor_details->state)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($contractor_details->state) && !empty($contractor_details->state)) ? $this->CommonModel->get_location_name($contractor_details->state) :''); ?>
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
                                             <option value="<?php echo $contractor_details->city;?>"
                                                <?php
                                                   if(isset($contractor_details->city) && !empty($contractor_details->city)){
                                                      echo "selected";
                                                   }
                                                ?>
                                             >
                                                <?php echo ((isset($contractor_details->city) && !empty($contractor_details->city)) ? $this->CommonModel->get_location_name($contractor_details->city) :''); ?>
                                             </option>
                                          </select>
                                       </div>
                                    </div>
                                    <div class="col-md-6">
                                       <div class="mb-3">
                                          <label class="form-label" for="formrow-email-input">Zip Code</label>
                                          <input type="text" id="owner-field" class="form-control" placeholder="Enter Zip Code" name="zipcode" value="<?php echo ((isset($contractor_details->zipcode) && !empty($contractor_details->zipcode)) ? $contractor_details->zipcode : ''); ?>">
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
            <div id="myModal1" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
               <div class="modal-dialog">
                  <div class="modal-content">
                     <div class="modal-header">
                        <h4 class="modal-title">Payment Details </h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                     </div>
                     <div class="modal-body">
                        <div class="row invoice-payment">
                           <div class="col-sm-12">
                              <div class="m-b-20">
                                 <div class="table-responsive">
                                    <table class="table-bordered table mb-0" style="font-size: 16px;">
                                      <thead style="background: #ccc;">
                                        <tr>
                                          <th>Sl No</th>
                                          <th>Total Amount</th>
                                          <th>Paid Amount</th>
                                          <th>Payment Mode</th>
                                          <th>Payment Date</th>
                                        </tr>
                                      </thead>
                                      <tbody id="paydetails">

                                      </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div id="pay_total_modal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
              <div class="modal-dialog">
                <div class="modal-content">
                   <div class="modal-header">
                      <h4 class="modal-title">Payment details</h4>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                   </div>
                    <form class="form-horizontal pad15L pad15R bordered-row form-validates" method="post" action="<?php echo base_url(); ?>admin/manage_total_contractor_payment" enctype="multipart/form-data">
                      <div class="modal-body">
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="form-label" for="formrow-email-input">Total Amount:</label>
                               <?php
                                  $redirect_url = base_url(uri_string());
                                  $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
                               ?>
                               <input type="hidden" name="redirect_url" value="<?php echo $redirect_url; ?>">
                               <!-- <input type="text" name="data_name" placeholder="Enter Name"  class="form-control"> -->
                               <input type="hidden" name="invoice_id" placeholder="Contractor invoice Id"  class="form-control">
                               <input type="hidden" name="total_due_amount" placeholder="Due Amount"  class="form-control">
                               <input type="hidden" name="contractors_id" placeholder="Contractors Id" value="<?php echo ((isset($contractor_details->id) && !empty($contractor_details->id)) ? $contractor_details->id : ''); ?>" class="form-control">
                               <input type="text" name="total_amount" placeholder="Total Amount" readonly="" class="form-control">
                           </div>
                         </div>
                        </div>
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="col-sm-4 control-label"><b>Due Amount : <span class="total_due_amount"></span></b></label>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="form-label" for="formrow-email-input">Paying Amount:</label>
                              <input type="text" name="total_paying_amount" placeholder="Paying Amount"  class="form-control">
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="form-label" for="formrow-email-input">Description:</label>
                              <textarea class="form-control" rows="2" name="description" placeholder="Description"></textarea>
                            </div>
                          </div>
                        </div>
                        <div class="row">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="form-label" for="formrow-email-input">Mode Of Payments:</label>
                              <select data-placeholder="Select Mode Of Payment" name="mode_of_payment" id="payment" class="form-control" required="">
                                <option value=""> Select Mode Of Payment</option>
                                <option value="check">By Check</option>
                                <option value="online">By Online</option>
                                <option value="cash">By Cash</option>
                              </select>
                            </div>
                          </div>
                        </div>
                        <div class="row check" style="display: none">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="col-sm-3 control-label">Check Number:</label>
                              <div class="col-sm-9">
                                 <!-- <input type="text" name="data_name" placeholder="Enter Name"  class="form-control"> -->
                                <input class="form-control" type="text" name="check_no" placeholder="Check Number">
                              </div>
                            </div>
                          </div>
                        </div>
                        <div class="row online" style="display: none">
                          <div class="col-md-12">
                            <div class="form-group">
                              <label class="col-sm-3 control-label">Credit Card Number:</label>
                              <div class="col-sm-6">
                                 <!-- <input type="text" name="data_name" placeholder="Enter Name"  class="form-control"> -->
                                <input class="form-control" type="text" name="credit_card_no" placeholder="Credit Card Number">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="submit" class="btn btn-md btn-primary">Save</button>
                        <button type="button" class="btn btn-md btn-default" data-dismiss="modal">Close</button>
                      </div>
                 </form>
                </div>
             </div>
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
           var BASE_URL = "<?php echo base_url(); ?>";
           $('.pay').on('click',function(){
              var contractor_invoice_id = $(this).data('id');
              var total_amount = $(this).data('total');
              var paid_amount = $(this).data('paid');
              var due_amount = $(this).data('due');
              var store_id = $(this).data('store');
              var contractors_id = $(this).data('contractor');
              $('input[name="contractor_invoice_id"]').val(contractor_invoice_id);
              $('input[name="store_id"]').val(store_id);
              $('input[name="contractors_id"]').val(contractors_id);
              $('input[name="total_amount"]').val(total_amount);
              $('input[name="paid_amount"]').val(paid_amount);
              $('.due_amount').html(due_amount);
              $('input[name="due_amount"]').val(due_amount);
              $("#pay_modal").modal('show');
            });

            $('.total_pay').on('click',function(){
              var count_designs = $('.invoice_number:checked').length;
              if(count_designs < 1){
                swal({
                  title: 'Warning!',
                  timer: 3000,
                  text: 'Select atleast one invoice!',
                  // text: data.message,
                  type: 'warning'
                });
              }else{
                $("#pay_total_modal").modal('show');
              }
              // var contractor_invoice_id = $(this).data('id');
              // var total_amount = $(this).data('total');
              // var paid_amount = $(this).data('paid');
              // var due_amount = $(this).data('due');
              // var store_id = $(this).data('store');
              // var contractors_id = $(this).data('contractor');
              // $('input[name="contractor_invoice_id"]').val(contractor_invoice_id);
              // $('input[name="store_id"]').val(store_id);
              // $('input[name="contractors_id"]').val(contractors_id);
              // $('input[name="total_amount"]').val(total_amount);
              // $('input[name="paid_amount"]').val(paid_amount);
              // $('.due_amount').html(due_amount);
              // $('input[name="due_amount"]').val(due_amount);

            });
           $(document).on('change','.invoice_number',function(){
             // alert(1);
              var total_amount = 0;
              var pending_amount = 0;
              $(".invoice_number:checked").each(function () {
                pending_amount += parseFloat($(this).attr('data-pending'));
                total_amount += parseFloat($(this).attr('data-total'));
              });
              $('[name="pending_amount"]').val(pending_amount);
              $('[name="total_amount"]').val(total_amount);
              $('#invoice_total_amount').html(pending_amount);
              $('.total_due_amount').html(pending_amount);
              $('[name="total_due_amount"]').val(pending_amount);
              var areaofinterest = [];
                    $('.invoice_number:checked').each(function(i,e) {
                      areaofinterest.push(e.value);
                    });

              areaofinterest = areaofinterest.join(',');
              //alert(areaofinterest);
              $('[name="invoice_id"]').val(areaofinterest);
              //$('#remarks').show();
            });
            $('#payment').on('change', function() {
               var type = this.value;

               if(type == 'check'){
                 $('.check').css('display','block');
                 $('.online').css('display','none');

               }else if (type == 'online') {
                 $('.online').css('display','block');
                 $('.check').css('display','none');
               }else if (type == 'cash') {
                 $('.online').css('display','none');
                 $('.check').css('display','none');
               }
             });
             $('input[name=total_paying_amount]').on('focusout ', function(e) {
               // e.preventDefault();
               var due_amount = $("input[name=total_due_amount]").val();
               var paying_amount = $("input[name=total_paying_amount]").val();
               if(paying_amount != '' && !isNaN(paying_amount) && (due_amount != '') && !isNaN(due_amount)){
                 if( parseInt(due_amount) <  parseInt(paying_amount)){
                   alert('The Paid amount should be lesser than or equal to Due amount');
                   $("input[name=total_paying_amount]").val('');
                   $('.form-validates').bootstrapValidator('revalidateField', 'total_paying_amount');
                 }

               }else{
                 $("input[name=total_paying_amount]").val('');
                 $('.form-validates').bootstrapValidator('revalidateField', 'total_paying_amount');
               }
             });
           $(document).on('click',".payment_details", function () {
             //alert($("#upload_design_modal").modal());
             var data_id = $(this).attr("data-id");
             //$('input[name="order_id"]').val(data_id);
             $.post(BASE_URL + "admin/contractor_payment_details", {
                   contractor_invoice_id: data_id,
                   ajax: '1'
               },
               function (data) {
                   $("#paydetails").html(data);

               });

             $("#myModal1").modal('show');
           });
           $('.form-validates').bootstrapValidator({
             message: 'This value is not valid',

             fields: {
               total_paying_amount: {
                 validators: {
                   notEmpty: {
                     message: 'This field is required'
                   }
                   ,
                 }
               }
               ,
               description: {
                 validators: {
                   notEmpty: {
                     message: 'This field is required'
                   }
                   ,
                 }
               },
               mode_of_payment: {
                 validators: {
                   notEmpty: {
                     message: 'This field is required'
                   }
                   ,
                 }
               }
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
             var entered_phone_number = "<?php echo ((isset($contractor_details->phone) && !empty($contractor_details->phone)) ? $contractor_details->phone : ''); ?>";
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
                     },
                     contractor_percentage: {
                         validators: {
                             notEmpty: {
                                 message: 'The field is required '
                             },
                             regexp: {
                                 // regexp: /^[0-9]+$/i,
                                 // regexp: /^[0-9 .!?"]+$/,
                                 // regexp: /^[0-9]+$/,
                                 regexp: /^(?!\.)(?!.*\.$)(?!.*?\.\.)[0-9_.]+$/,
                                 message: 'Please enter in correct format ex. 10, 10.00 tc.,'
                             }
                         }
                     },
                 }
             });
         });

      </script>

   </body>
</html>
