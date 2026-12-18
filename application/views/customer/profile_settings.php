<!doctype html>
<html lang="en">
    <head>
        <?php 
            $data['title'] = 'Customer :: Profile Settings | Printadors';
            $this->load->view('customer/includes/head',$data); 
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
                $this->load->view('customer/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'settings';
                $this->load->view('customer/includes/sidebar',$data); 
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Customer Profile</li>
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
                            <?php
                                $ban = $this->aauth->is_banned($customer_details->user_id);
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
                                            <h5 class="font-size-16 mb-1"><a href="#" class="text-reset ">Welcome <?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>! <i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i></a></h5>
                                            <p class="text-muted mb-0"><?php echo (!empty($ban)) ? 'Inactive' : 'Active'; ?> - <?php echo (isset($subscribed->package_name) && !empty($subscribed->package_name)) ? $subscribed->package_name : 'Pay as Go'; ?></p>
                                        </div>
                                       <!--  <div class="flex-shrink-0">
                                            <div class="dropdown chat-noti-dropdown">
                                                <button class="btn dropdown-toggle py-0" type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="uil uil-ellipsis-h"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-end">
                                                    <a class="dropdown-item" href="#">Suspend Account</a>
                                                    <a class="dropdown-item" href="#">Edit</a>
                                                    <a class="dropdown-item" href="#">Add Contact</a>
                                                    <a class="dropdown-item" href="#">Setting</a>
                                                </div>
                                            </div>
                                        </div> -->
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
                                                    <form class="form-horizontal reset_password" action="<?php echo base_url(); ?>customer/password_settings" method="POST" autocomplete="off">
                                                        <input type="hidden" name="user_id" value="<?php echo (isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : '' ?>" id="demo-hor-inputemail" class="form-control">
                                                        <div class="mb-3 form-group">
                                                            <label class="form-label" for="username">Current Password</label>
                                                            <input type="password" id="oldpassword" class="form-control" placeholder="Enter Current Password" name="oldpassword">
                                                            <span id="add_result"><span id="result"></span></span>
                                                        </div>
                                                        <div class="mb-3 form-group">
                                                            <label class="form-label" for="username">New Password</label>
                                                            <input type="password" class="form-control" id="username" placeholder="Enter Password" name="password">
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
                                                <h5 class="font-size-16 mb-1 text-truncate"><a href="#" class="text-reset ">Dashboard</a></h5>
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="chat-conversation py-3">
                                            <div class="card mb-0">
                                                <!-- Nav tabs -->
                                                <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                                    <li class="nav-item">
                                                        <a class="nav-link active" data-bs-toggle="tab" href="#messages" role="tab">
                                                            <i class="uil uil-invoice font-size-20"></i>
                                                            <span class="d-none d-sm-block">Subscription</span>   
                                                        </a>
                                                    </li>
                                                    <li class="nav-item">
                                                        <a class="nav-link " data-bs-toggle="tab" href="#about" role="tab">
                                                            <i class="uil uil-card-atm font-size-20"></i>
                                                            <span class="d-none d-sm-block">Card Details</span> 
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
                                                    <div class="tab-pane " id="about" role="tabpanel">
                                                        
                                                        <form action="<?php echo base_url(); ?>customer/card_management" class="mb-3" method="POST">
                                                            <script src="https://checkout.stripe.com/checkout.js"
                                                              class="stripe-button"
                                                              data-key="<?php echo $this->stripe_publishable_key; ?>"
                                                              data-image="<?php echo base_url(); ?>assets/minible/images/logo-sm.png"
                                                              data-name="Printafill"
                                                              data-panel-label="Add Card"
                                                              data-label="Add New Card"
                                                              data-email="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>"
                                                              data-description="New Card"
                                                              data-zip-code="false" />
                                                            </script>      
                                                        </form>
                                                        <table class="table align-middle" id="customerTable">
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
                                                                            <!-- <td class="status">
                                                                                <span class="badge rounded-pill bg-success-subtle text-success font-size-12">Active</span>
                                                                            </td>
                                                                            <td>
                                                                                <ul class="list-inline hstack gap-2 mb-0">
                                                                                    <li class="list-inline-item edit" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Edit">
                                                                                        <a href="#showModal" data-bs-toggle="modal" class="text-primary d-inline-block edit-item-btn">
                                                                                            <i class="fa fa-edit fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                    <li class="list-inline-item" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-placement="top" title="Remove">
                                                                                        <a class="text-danger d-inline-block remove-item-btn" data-bs-toggle="modal" href="#deleteRecordModal">
                                                                                            <i class="fa fa-trash-alt fs-16"></i>
                                                                                        </a>
                                                                                    </li>
                                                                                </ul>
                                                                            </td> -->
                                                                        </tr>
                                                            <?php 
                                                                    }
                                                                }
                                                            ?>
                                                            </tbody>
                                                        </table>
                                                        <div>
                                                         
                                                        
                                                        </div>
                                                    </div>
                                                  
                                                    <div class="tab-pane active" id="messages" role="tabpanel">
                                                        <div>
                                                      
                                                            <h5 class="font-size-16 mb-3">Current Package</h5>

                                                            <div class="table-responsive">
                                                                <table class="table table-nowrap table-centered">
                                                                    <tbody>
                                                                        <?php 
                                                                            if(isset($subscribed) && !empty($subscribed)) {
                                                                                $package_details = ($subscribed->package_id) ? $this->CommonModel->get_package_details($subscribed->package_id) : '';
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
                                                                                        <?php echo ((isset($subscribed->renewal_type) && !empty($subscribed->renewal_type)) ? (($subscribed->renewal_type == 'paid') ? '<span class="badge bg-pill bg-success-subtle text-success font-size-12"> Active' : (($subscribed->renewal_type == 'trialing') ? '<span class="badge bg-pill bg-warning-subtle text-warning font-size-12"> On Trial' : '<span class="badge bg-pill bg-warning-subtle text-warning font-size-12" style="float: right;"> On Trial')) : ''); ?>
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="javascript:void(0);" data-packid="<?php echo $subscribed->package_id; ?>" class="btn btn-warning btn-sm waves-effect waves-light cancel_package">
                                                                                            <i class="fas fa-ban"> </i> Cancel
                                                                                        </a>
                                                                                        <a href="<?php echo base_url();?>customer/upgrade_package"  class="btn btn-primary btn-sm  waves-effect waves-light">
                                                                                            <i class="fa fa-arrow-circle-up"> </i>  Upgrade
                                                                                        </a>
                                                                                    </td>
                                                                                     
                                                                                </tr>
                                                                        <?php 
                                                                            }else{
                                                                        ?>
                                                                                <tr>
                                                                                    <td>
                                                                                       <a class="fw-bold text-reset ">Subscribed with Pay as Go</a>
                                                                                    </td>
                                                                                     
                                                                                    
                                                                                    <td>
                                                                                       <span class="badge bg-pill bg-success-subtle text-success font-size-12"> Active </span>
                                                                                    </td>
                                                                                    <td>
                                                                                        <a href="<?php echo base_url();?>customer/upgrade_package" class="btn btn-primary btn-sm  waves-effect waves-light">
                                                                                            <i class="fa fa-arrow-circle-up"> </i>  Upgrade
                                                                                        </a>
                                                                                    </td>
                                                                                 
                                                                                </tr>
                                                                        <?php 
                                                                            }
                                                                        ?>
                                                                        
                                                                    </tbody>
                                                                </table>
                                                            </div>
                                                            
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
                                                                        if($subscribed_payment){
                                                                            $row = 1;
                                                                            foreach($subscribed_payment as $sub_pay){ 
                                                                    ?>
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
                                                         <!-- end .border-->
                                                      </div>
                                                   </div>


                                                   <div class="tab-pane" id="contacts" role="tabpanel">
                                                        <div>
                                                            
                                                            <h4 class="card-title mb-4">
                                                                Contact List 
                                                                <a href="javascript:void(0);" class="btn btn-sm btn-primary float-end add_contact"><i class="fa fa-plus me-1"></i>Add Contact</a>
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
                                                                            <th>Default</th>
                                                                        </tr>
                                                                    </thead>
                                                                    <tbody>
                                                                    <?php 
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
                                                                                <td>
                                                                                <?php
                                                                                    if(isset($ls->is_default) && !empty($ls->is_default)){
                                                                                ?>
                                                                                        <a href="javascript:void(0);" class="btn btn-sm btn-primary waves-effect waves-light" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo (isset($customer_details) && isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''; ?>" title="">Primary Contact</a>
                                                                                <?php
                                                                                    }else{
                                                                                ?>
                                                                                        <a href="javascript:void(0);" class="btn btn-sm btn-info waves-effect waves-light make_default" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-user="<?php echo (isset($customer_details) && isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''; ?>" data-firstname="<?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>" data-lastname="<?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?>" data-email="<?php echo (isset($ls->email) && !empty($ls->email)) ? $ls->email : ''; ?>" data-phone="<?php echo (isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''; ?>" title="Make Primary" <?php echo (isset($ls->is_default) && !empty($ls->is_default)) ? 'disabled' : ''; ?>> <i class="fa fa-edit" ></i> Make Primary </a>
                                                                                <?php
                                                                                    }
                                                                                ?>


                                                                                    <a href="javascript:void(0);" class="btn btn-sm btn-info waves-effect waves-light edit_contact" data-id="<?php echo ((isset($ls->id) && !empty($ls->id)) ? $ls->id : ''); ?>" data-fname="<?php echo ((isset($ls->first_name) && !empty($ls->first_name)) ? $ls->first_name : ''); ?>" data-lname="<?php echo ((isset($ls->last_name) && !empty($ls->last_name)) ? $ls->last_name : ''); ?>" data-phone="<?php echo ((isset($ls->phone_no) && !empty($ls->phone_no)) ? $ls->phone_no : ''); ?>" data-email="<?php echo ((isset($ls->email) && !empty($ls->email)) ? $ls->email : ''); ?>" title=""> <i class="fa fa-edit" ></i> Edit </a>
                                                                                </td>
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
                                            <div class="col"> </div>
                                            <div class="col-auto"> </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- End d-lg-flex  -->
               

                    </div>

                <!-- container-fluid -->
                </div>
            <!-- End Page-content -->
            <?php 
                $this->load->view('customer/includes/footer'); 
            ?>
            </div>
         <!-- end main content-->
        </div>
        <!-- END layout-wrapper -->
        <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
             <div class="modal-dialog">
                <div class="modal-content">
                   <form class="form-horizontal validate_fields" method="post" action="<?php echo base_url(); ?>customer/profile_settings" autocomplete="off">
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
                                  <input type="email" class="form-control" id="formrow-email-input" value="<?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?>" name="email_id">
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
                                     <option value="<?php echo $get_customer_address->country;?>" 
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
                                     <option value="<?php echo $get_customer_address->state;?>" 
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
                                     <option value="<?php echo $get_customer_address->city;?>" 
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
        <div id="contact_modal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addAddressModalLabel">Add Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form class="additional_validate_fields" method="post" action="<?php echo base_url(); ?>customer/manage_additional_contact" enctype="multipart/form-data" autocomplete="off">
                        <div class="modal-body">
                            <div>
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label class="form-label">First Name</label>
                                        <input type="text" placeholder="John" name="additional_first_name" class="form-control">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" placeholder="Deo" name="additional_last_name" class="form-control">
                                    </div>
                                </div>
                                <div class="row gy-3">
                                    <div class="col-md-6">
                                        <label for="cc-name" class="form-label">Phone No</label>
                                        <input type="text" class="form-control" id="additional_phone" name="additional_contact_phone" placeholder="Enter Contact Phone">
                                        <input type="hidden"  class="form-control" name="additional_country_phone"/>
                                        <input type="hidden" class="form-control" name="users_id" value="<?php echo ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''); ?>">
                                        <input type="hidden" class="form-control" name="contact_id" value="">
                                    </div>

                                    <div class="col-md-6">
                                        <label for="cc-number" class="form-label">Email</label>
                                        <input type="text" placeholder="John@gmail.com" name="additional_email" class="form-control">
                                    </div>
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
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>
        <?php 
            $this->load->view('customer/includes/foot'); 
        ?>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <script type="text/javascript">
            $(document).ready( function () {

                var BASE_URL = "<?php echo base_url(); ?>";

                $(document).on('click',".make_default", function () {
                    var element = $(this);
                    var datavalue = $(this).attr('data-id');
                    var datauser = $(this).attr('data-user');
                    var dataemail = $(this).attr('data-email');
                    var dataphone = $(this).attr('data-phone');
                    var first_name = $(this).attr('data-firstname');
                    var last_name = $(this).attr('data-lastname');
                    var data_text = "Default Contact";
                    // alert(datavalue);
                    var url = "<?php echo base_url(); ?>customer/make_default";
                    if(typeof(datavalue) != "undefined" && datavalue !== null){
                        swal({
                            title: "Are you sure?",
                            text: "You want to Make the "+ data_text +"!",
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
                                $.ajax({
                                    type: "POST",
                                    data: {
                                        'data_id': datavalue,
                                        'data_type': 'customer',
                                        'data_user': datauser,
                                        'email': dataemail,
                                        'phone': dataphone,
                                        'first_name': first_name,
                                        'last_name': last_name
                                    },
                                    url: url,
                                    dataType: 'json',
                                    success: function (data) {
                                        if(data.status == 1){
                                            swal({
                                                title: 'Success!',
                                                timer: 1000,
                                                text: 'Made Default Contact Successfully!',
                                                type: 'success'
                                            });
                                            setTimeout(function(){
                                                location.reload();
                                            }, 1500); 
                                        }else{
                                            swal({
                                                title: 'Failed!',
                                                timer: 2000,
                                                text: 'Failed to Make Default Contact!',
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
                                    text:  "Cancelled",
                                    type: 'error'
                                });
                            }
                       });
                    }

                });

                $(document).on('click',".add_contact", function () {
                    $('#contact_modal').modal('show');
                });

                $(document).on('click',".edit_contact", function () {
                    var data_id = $(this).attr("data-id");
                    var data_fname = $(this).attr("data-fname");
                    var data_lname = $(this).attr("data-lname");
                    var data_phone = $(this).attr("data-phone");
                    var data_email = $(this).attr("data-email");

                    $("input[name=contact_id]").val(data_id);
                    $("input[name=additional_first_name]").val(data_fname);
                    $("input[name=additional_last_name]").val(data_lname);
                    $("#additional_phone").intlTelInput("setNumber", data_phone);
                    // $("input[name=additional_contact_phone]").val(data_phone);
                    $("input[name=additional_country_phone]").val(data_phone);
                    $("input[name=additional_email]").val(data_email);

                    swal({
                        title: "Are you sure?",
                        text: "You want to edit this contact!",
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
                            $('#contact_modal').modal('show');
                        } else {
                            // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                            swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text:  "This contact has got no changes",
                              type: 'error'
                            });
                        }
                    });
                  

                });

                $("#additional_phone").mask("999-999-9999");
                $("#additional_phone").intlTelInput({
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
                var entered_phone_number = "<?php echo ((isset($contact_details->phone_no) && !empty($contact_details->phone_no)) ? $contact_details->phone_no : '+1'); ?>";
                if(entered_phone_number){
                    $("#additional_phone").intlTelInput("setNumber", entered_phone_number);
                }
                // alert(entered_phone_number);
                var value_count = 1;
                $("#additional_phone").on("change" ,function() {
                    if(value_count > 1){
                        $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                    }
                    value_count ++;
                });
                $("#additional_phone").on("countrychange" ,function() {
                    if(value_count > 1){
                        $("input[name=additional_contact_phone]").val('');
                        $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                    }
                    value_count ++;
                });

                $('.additional_validate_fields').on('submit', function(e) {
                    $('.addition_validate_fields').bootstrapValidator('revalidateField', 'additional_contact_phone');
                    $("input[name=additional_country_phone]").val($("#additional_phone").intlTelInput("getNumber"));
                    // $(this).submit();
                });

                $('.additional_validate_fields').bootstrapValidator({
                    message: 'This value is not valid',
                    fields: {
                        additional_first_name: {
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
                                    message: 'Enter first name  like John  / Doe'
                                }
                            }
                        },
                        additional_last_name: {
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
                                    message: 'Enter last name  like John  / Doe'
                                }
                            }
                        },
                        additional_email: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                emailAddress: {
                                    message: 'The input is not a valid email address'
                                }
                            }
                        },
                        additional_contact_phone  : {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                callback: {
                                    message: 'The password is not valid',
                                    callback: function(value, validator, $field) {
                                        //  reset();
                                        if ($.trim(value)) {
                                            if ($("#additional_phone").intlTelInput("isValidNumber")) {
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

                    }
                });

                $(document).on('click',".cancel_package", function () {
                    var data_pid = $(this).attr('data-packid');
                    var url="<?php echo base_url(); ?>welcome/check_current_password";
                    var curl="<?php echo base_url(); ?>customer/cancel_package/"+data_pid;
                    swal({
                        title: "Are you sure?",
                        text: "You want to cancel subscription!",
                        type: "warning",
                        showCancelButton: true,
                        // confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, I am sure!',
                        cancelButtonText: "No, cancel it!",
                        confirmButtonClass: 'btn btn-success',
                        cancelButtonClass: 'btn btn-danger',
                        // closeOnConfirm: false,
                        // closeOnCancel: false
                    },
                    function(isConfirm) {
                        if (isConfirm) {

                            swal({
                                title: "Enter Your Password",
                                //text: "Write something interesting:",
                                type: "input",
                                inputType: "password",
                                animation: "slide-from-top",
                                inputPlaceholder: "Enter Your Password",
                                showCancelButton: true,
                                closeOnConfirm: false,
                                closeOnCancel: true,
                            },
                            function(inputValue){
                                if(isConfirm){
                                    if (inputValue === false) return false;

                                    if (inputValue === "") {
                                        swal.showInputError("Please enter the Password!");
                                        return false
                                    }else{
                                        // alert('coming here');
                                        $.ajax({
                                            type: "POST",
                                            data: {
                                                'password': inputValue
                                            },
                                            url: url,
                                            dataType: 'json',
                                            success: function (data) {
                                                if(data.status == 1){
                                                    window.location.href = curl;
                                                }else{
                                                    swal({
                                                        title: 'Invalid!',
                                                        timer: 4000,
                                                        // text: 'This User has got ' + new_status + ' !',
                                                        text: "The password you have entered is incorrect. Please enter correct password and try again.",
                                                        type: 'error'
                                                    });
                                                }
                                                // setTimeout(function(){
                                                //       location.reload();
                                                //     }, 1500);                      

                                            }
                                        });
                                    }
                                }else{
                                    swal({
                                        title: 'Cancelled!',
                                        timer: 1000,
                                        // text: 'This User has got ' + new_status + ' !',
                                        text: "You have cancelled the process of subscription cancel.",
                                        type: 'error'
                                    });
                                    setTimeout(function(){
                                        location.reload();
                                    }, 1000);
                                }
                                
                            });
                        
                            die();

                        } else {
                            // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                            swal({
                                title: 'Cancelled!',
                                timer: 1000,
                                // text: 'This User has got ' + new_status + ' !',
                                text: "Cancelled",
                                type: 'error'
                            });
                        }
                    });

                });

                $( document ).on( "focusout ", "#oldpassword", function(e){
                    // alert(1);
                    var url = BASE_URL + "welcome/check_current_password";
                    var password = $(this).val();
                    
                    if(typeof(password) != "undefined" && password != ''){
                        // alert(url);
                        $.ajax({
                            type: "POST",
                            data: {
                                'password': password
                            },
                            url: url,
                            dataType: 'json',
                            success: function (data) {
                                // alert(data.status);
                                if(data.status == 1){
                                    // alert('Valid Password');
                                    $('#result').html("<font color='green'>Valid Password</font>");
                                    // $('#add_result').html("<span id='result'></span>");
                                    $('#authe').removeClass( "disabled" );
                                }else{
                                    // $(this).val('0');
                                    // alert('Invalid Current Password');
                                    $('#result').html("<font color='red'>Invalid Password. You have entered '<b>" + password + "'</></font>");
                                    // $('#add_result').html("<span id='result'></span>");
                                    $('#authe').addClass( "disabled" );
                                    $("input[name=oldpassword]").val('');
                                    $('.reset_password').bootstrapValidator('revalidateField', 'oldpassword');
                                }
                            }
                        });
                    }else{

                    }
                });

                $('.reset_password').bootstrapValidator({
                    message: 'This value is not valid',
                    feedbackIcons: {
                        valid: 'glyphicon glyphicon-ok',
                        invalid: 'glyphicon glyphicon-remove',
                        validating: 'glyphicon glyphicon-refresh'
                    },
                    fields: {
                        oldpassword: {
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
                         email_id: {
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