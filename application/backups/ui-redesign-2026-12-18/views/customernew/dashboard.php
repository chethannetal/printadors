<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Dashboard | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>

    <style type="text/css">
      .search_order{
        float: right;
        border: 1px solid #ccc;
        height: 40px;

        padding: 5px;
      }
    </style>
  </head>
  <body>
    <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
    <!-- Preloader -->
    <div class="preloader">
      <div class="loading">
        <div class="bar bar1"></div>
        <div class="bar bar2"></div>
        <div class="bar bar3"></div>
        <div class="bar bar4"></div>
        <div class="bar bar5"></div>
        <div class="bar bar6"></div>
        <div class="bar bar7"></div>
        <div class="bar bar8"></div>
      </div>
    </div>
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <!-- Header area start -->
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <!-- Header area end -->
          <!-- account wrapper  -->
          <div class="woocomerce__account">
            <div class="container">
              <div class="woocomerce__account-wrapper">
                <?php
                  $data['page'] = 'dashboard';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">
                    <div class="tab-pane fade show active" id="user_profile" role="tabpanel" aria-labelledby="home-tab">
                      <!-- <div class="woocomerce__account-content pb-100">
                        <div class="woocomerce__account-rtitlewrap">
                          <span class="woocomerce__account-rtitle">Welcome, <?php //echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php //echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?>!</span>
                        </div>
                      </div> -->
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
                          <div class="col-md-4 col-sm-4 col-lg-4">
                            <div class="card card-animate">
                                  <div class="card-body" style="background: #f5f6f8;">
                                      <div class="d-flex align-items-center">
                                          <div class="flex-grow-1 overflow-hidden">
                                              <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> Pending Orders</p>
                                          </div>                                        
                                      </div>
                                      <div class="d-flex align-items-end justify-content-between mt-4">
                                          <div>
                                            <?php
                                              $pending_orders = $this->CustomerModel->get_pending_order_dashboard();
                                              $pending_orders_count = ($pending_orders) ? count($pending_orders) : '';
                                            ?>
                                             <h2 class=" fw-semibold ff-secondary mb-4">
                                             <?php echo ($pending_orders_count) ? sprintf("%02d", $pending_orders_count) : 0; ?>
                                           </span></h2>
                                              <a href="<?php echo base_url(); ?>customer/pending_orders" class="text-decoration-underline">View Pending Orders</a>
                                          </div>
                                          <div class="avatar-sm flex-shrink-0">
                                              <span class="avatar-title bg-success-subtle rounded fs-3">
                                                  <i class="bx bx-dollar-circle text-success"></i>
                                              </span>
                                          </div>
                                      </div>
                                  </div><!-- end card body -->
                              </div>
                          </div>
                          <div class="col-md-4 col-sm-4 col-lg-4">
                            <div class="card card-animate">
                                  <div class="card-body" style="background: #f5f6f8;">
                                      <div class="d-flex align-items-center">
                                          <div class="flex-grow-1 overflow-hidden">
                                              <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> Pending For Approval</p>
                                          </div>                                          
                                      </div>
                                      <div class="d-flex align-items-end justify-content-between mt-4">
                                          <div>
                                             <?php
                                              $pending_for_approval_orders = $this->CustomerModel->get_pending_for_approval_order_dashboard();
                                              $pending_for_approval_orders_count = ($pending_for_approval_orders) ? count($pending_for_approval_orders) : '';
                                            ?>
                                              <h2 class=" fw-semibold ff-secondary mb-4">
                                                <?php echo ($pending_for_approval_orders_count) ? sprintf("%02d", $pending_for_approval_orders_count) : 0; ?>
                                              </span></h2>
                                              <a href="<?php echo base_url(); ?>customer/pending_for_approval" class="text-decoration-underline">View Pending For Approval Orders</a>
                                          </div>
                                          <div class="avatar-sm flex-shrink-0">
                                              <span class="avatar-title bg-success-subtle rounded fs-3">
                                                  <i class="bx bx-dollar-circle text-success"></i>
                                              </span>
                                          </div>
                                      </div>
                                  </div><!-- end card body -->
                              </div>
                          </div>
                          <div class="col-md-4 col-sm-4 col-lg-4">
                            <div class="card card-animate">
                                  <div class="card-body" style="background: #f5f6f8;">
                                      <div class="d-flex align-items-center">
                                          <div class="flex-grow-1 overflow-hidden">
                                              <p class="text-uppercase fw-medium text-muted text-truncate mb-0"> Completed Orders</p>
                                          </div>
                                         
                                      </div>
                                      <div class="d-flex align-items-end justify-content-between mt-4">
                                          <div>
                                            <?php
                                              $completed_orders = $this->CustomerModel->get_completed_order_dashboard();
                                              $completed_orders_count = ($completed_orders) ? count($completed_orders) : '';

                                              // echo "<pre>";
                                              // print_r($completed_orders);
                                              // echo "</pre>";
                                            ?>
                                           <h2 class=" fw-semibold ff-secondary mb-4">
                                            <?php echo ($completed_orders_count) ? sprintf("%02d", $completed_orders_count) : 0; ?>
                                          </span></h2>
                                              <a href="<?php echo base_url(); ?>customer/completed_orders" class="text-decoration-underline">View Completed Orders</a>
                                          </div>
                                          <div class="avatar-sm flex-shrink-0">
                                              <span class="avatar-title bg-success-subtle rounded fs-3">
                                                  <i class="bx bx-dollar-circle text-success"></i>
                                              </span>
                                          </div>
                                      </div>
                                  </div><!-- end card body -->
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-lg-12">
                              <div class="card">
                                  <div class="card-body" style="background:#f5f6f8;">
                                      <h4 class="card-title mb-4">Pending for Approval Orders 
                                        <a  href="<?php echo base_url(); ?>customer/pending_for_approval" style="float:right">
                                          <span class="text-muted"><u>View All</u></span>
                                        </a> 
                                      </h4>
                                      <div class="table-responsive">
                                          <table class="table mb-0">
                                              <thead class="table-light">
                                                  <tr>
                                                      <th>Order ID</th>
                                                      <th>Order Name</th>
                                                  
                                                  </tr>
                                              </thead>
                                              <tbody>
                                              <?php
                                                $pending_for_approval_orders = $this->CustomerModel->get_pending_for_approval_orders_dashboard();
                                                if($pending_for_approval_orders){
                                                  foreach ($pending_for_approval_orders as $list) {
                                              ?>
                                                    <tr>                                                        
                                                        <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?>" class="text-body fw-bold">#<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?></a> </td>
                                                        <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?>" class="text-body fw-bold">#<?php echo (isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ""; ?></a> </td>
                                                    </tr>
                                              <?php 
                                                  }
                                                }else{
                                                  echo '<tr><td colspan="2"><b style="text-align:center">No Order Found</b></td></tr>';
                                                }
                                              ?>                                                  
                                              </tbody>
                                          </table>
                                      </div>
                                      <!-- end table-responsive -->
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="row">
                          <div class="col-lg-12">
                              <div class="card">
                                  <div class="card-body" style="background:#f5f6f8;">
                                      
                                      <h4 class="card-title mb-4">Pending for Final File <a  href="<?php echo base_url(); ?>customer/pending_orders?stage_status=pending_for_printable_file" style="float:right">
                                                  <span class="text-muted"><u>View All</u></span>
                                              </a>  </h4>
                                      <div class="table-responsive">
                                          <table class="table mb-0">
                                              <thead class="table-light">
                                                  <tr>
                                                      <th>Order ID</th>
                                                      <th>Order Name</th>
                                                  
                                                  </tr>
                                              </thead>
                                              <tbody>
                                              <?php
                                                $pending_for_approval_orders = $this->CustomerModel->get_pending_for_printable_file_dashboard();
                                                if($pending_for_approval_orders){
                                                  foreach ($pending_for_approval_orders as $list) {
                                              ?>
                                                    <tr>                                                        
                                                        <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?>" class="text-body fw-bold">#<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?></a> </td>
                                                        <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo (isset($list->id) && !empty($list->id)) ? $list->id : ""; ?>" class="text-body fw-bold">#<?php echo (isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ""; ?></a> </td>
                                                    </tr>
                                              <?php 
                                                  }
                                                }else{
                                                  echo '<tr><td colspan="2"><b style="text-align:center">No Order Found</b></td></tr>';
                                                }
                                              ?>                                                  
                                              </tbody>
                                          </table>
                                      </div>
                                      <!-- end table-responsive -->
                                  </div>
                              </div>
                          </div>
                      </div>
                     
                    </div>
                    
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- /account wrapper  -->
        </main>
        <?php
            $this->load->view('customernew/includes/footer');
        ?>
        <!-- /footer  -->
      </div>
    </div>
    <!-- All JS files -->
    <?php
        $this->load->view('customernew/includes/foot');
    ?>
    <script type="text/javascript">

      new DataTable('#example', {
          responsive: true,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });
    </script>


  </body>
</html>
