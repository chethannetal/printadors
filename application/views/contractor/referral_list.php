<!doctype html>
<html lang="en">


    <head>

        <?php
            $data['title'] = 'Contractor :: Referral List | Printadors';
            $this->load->view('contractor/includes/head',$data);
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    </head>
    <body>
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
    <!-- <body data-layout="horizontal" data-topbar="colored"> -->
        <!-- Begin page -->
        <div id="layout-wrapper">
            <?php
                $this->load->view('contractor/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'referral';
                $this->load->view('contractor/includes/sidebar',$data);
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

                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Referral List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Referral List</li>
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
                                                          $invited_list = $this->ContractorModel->referrals_list($contractor_details->id,1);
                                                          if($invited_list){
                                                             $row = 1;
                                                             foreach($invited_list as $ls){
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
                                                                   <td><?php echo ((isset($invite_status) && !empty($invite_status)) ?  $invite_status: ''); ?> <a class="btn btn-primary re_invite" data-email="<?php echo ((isset($ls->email) && !empty($ls->email)) ? base64_encode($ls->email) : ''); ?>">Re-Invite</a></td>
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
                                                          </tr>
                                                       </thead>
                                                       <tbody>
                                                       <?php
                                                          $signup_list =  $this->ContractorModel->referrals_list($contractor_details->id,2);
                                                          if($signup_list){
                                                             $row = 1;
                                                             foreach($signup_list as $ls){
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
                                                                      $customer_details = $this->CommonModel->get_customer_details_by_user_id($ls->users_id);
                                                                   ?>
                                                                   <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                                   <td><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> - <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></td>
                                                                   <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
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
                                                          </tr>
                                                       </thead>
                                                       <tbody>
                                                       <?php
                                                          $subscribed_list = $this->ContractorModel->referrals_list($contractor_details->id,3);
                                                          if($subscribed_list){
                                                             $row = 1;
                                                             foreach($subscribed_list as $ls){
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
                                                                      $customer_details = $this->CommonModel->get_customer_details_by_user_id($ls->users_id);
                                                                   ?>
                                                                   <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                                   <td><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> - <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></td>
                                                                   <?php
                                                                      $subscription = $this->ContractorModel->subscription_details($ls->users_id);
                                                                   ?>
                                                                   <?php
                                                                     $package_details = $this->CommonModel->get_package_details($subscription->package_id);
                                                                   ?>
                                                                   <td><?php echo ((isset($subscription->package_name) && !empty($subscription->package_name)) ? $subscription->package_name : ''); ?></td>
                                                                   <td><?php echo ((isset($subscription->package_price) && !empty($subscription->package_price)) ? $subscription->package_price : ''); ?></td>
                                                                   <td><?php echo ((isset($subscription->date_added) && !empty($subscription->date_added)) ? date("m-d-Y", strtotime($subscription->date_added)) : ''); ?></td>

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
                                                          </tr>
                                                       </thead>
                                                       <tbody>
                                                       <?php
                                                          $renewed = $this->ContractorModel->referrals_list($contractor_details->id,4);
                                                          if($renewed){
                                                             $row = 1;
                                                             foreach($renewed as $ls){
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
                                                                      $customer_details = $this->CommonModel->get_customer_details_by_user_id($ls->users_id);
                                                                   ?>
                                                                   <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                                   <td><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> - <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></td>
                                                                   <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>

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
                                                          </tr>
                                                       </thead>
                                                       <tbody>
                                                       <?php
                                                          $cancelled = $this->ContractorModel->referrals_list($contractor_details->id,5);
                                                          if($cancelled){
                                                             $row = 1;
                                                             foreach($cancelled as $ls){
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
                                                                      $customer_details = $this->CommonModel->get_customer_details_by_user_id($ls->users_id);
                                                                   ?>
                                                                   <td><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?>  <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></td>
                                                                   <td><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?> - <?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></td>
                                                                   <td><?php echo ((isset($ls->date_added) && !empty($ls->date_added)) ? date("m-d-Y", strtotime($ls->date_added)) : ''); ?></td>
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
                            </div>
                        </div>


                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


                <?php
                    $this->load->view('contractor/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->



        <!-- Right Sidebar -->
        <?php
            $this->load->view('contractor/includes/rightsidebar');
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('contractor/includes/foot');
        ?>

    </body>

    <script type="text/javascript">
      $(document).ready(function() {
        $('.re_invite').click(function() {
          var email = $(this).data('email');
          alert(email);
          var BASE_URL = "<?php echo base_url(); ?>";
          swal({
            title: "Are you sure?",
            text: "You want to Re-Invite.",
            type: "warning",
            showCancelButton: true,
            confirmButtonColor: '#DD6B55',
            cancelButtonColor: '#DD6B55',
            confirmButtonText: 'Yes, I am sure!',
            cancelButtonText: "No, cancel it!",
          },
          function(isConfirm) {
            if (isConfirm) {
               // alert('<?php echo base_url(); ?>contractor/re_invite/'+email);
               window.location.href= '<?php echo base_url(); ?>contractor/re_invite?email='+email;
            } else {
                  // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
              swal({
                 title: 'Cancelled!',
                 timer: 1000,
                 // text: 'This User has got ' + new_status + ' !',
                 text:  "Re-Invite Cancelled",
                 type: 'error'
              });
            }
          });

        });
      });
    </script>

</html>
