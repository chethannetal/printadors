<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Requested Additional Final File | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/customernew/css/dashboard-custom.css">
    <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
    <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <link rel="stylesheet" href=" https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <style type="text/css">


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
                  $data['page'] = 'requested_final_file';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">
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
                   <div class="tab-pane fade show active" id="messages" role="tabpanel" aria-labelledby="contact-tab">
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Requested Additional Final File </span>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <div class="woocomerce__single-productMore fade_bottom">

                          <ul class="nav nav-tabs" id="myTab" role="tablist">

                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="password-tab" data-bs-toggle="tab" data-bs-target="#unread" type="button" role="tab" aria-controls="Password" aria-selected="true" style="background: none;">Pending for Upload </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#read" type="button" role="tab" aria-controls="home" aria-selected="true" style="background: none;">Uploaded </button>
                            </li>

                          </ul>

                          <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="unread" role="tabpanel" aria-labelledby="home-tab">

                              <div class="table-responsive">
                                  <table id="example" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>
                                              <!-- <th scope="col" >Sl No</th> -->
                                              <th scope="col" >Order Details</th>
                                              <th scope="col" >Message</th>
                                              <th scope="col" >Request Date</th>
                                              <th scope="col" >Status</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                          if(isset($requested_final_file_pending_list) && !empty($requested_final_file_pending_list)) {
                                             $row=1;
                                             foreach($requested_final_file_pending_list as $list) {
                                               $order_details = (!empty($list->order_id)) ? $this->CommonModel->get_order_details($list->order_id) : '';
                                      ?>
                                                  <tr>
                                                      <!-- <td>
                                                          <?php //echo $row; ?>
                                                      </td> -->
                                                      <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo $order_details->id; ?>"><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></a></td>
                                                      <td><?php echo ((isset($list->message) && !empty($list->message)) ? $list->message : ''); ?></td>
                                                      <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>

                                                      <td><?php echo ((isset($list->status) && !empty($list->status)) ? "<span class='badge bg-success'>Uploaded</span>" : "<span class='badge bg-warning'>Yet to Upload</span>"); ?>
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

                            <div class="tab-pane fade" id="read" role="tabpanel" aria-labelledby="home-tab">

                              <div class="table-responsive">
                                  <table id="exampleone" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>
                                              <!-- <th scope="col" >Sl No</th> -->
                                              <th scope="col" >Order Details</th>
                                              <th scope="col" >Message</th>
                                              <th scope="col" >Request Date</th>
                                              <th scope="col" >Status</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                          if(isset($requested_final_file_list) && !empty($requested_final_file_list)) {
                                             $row=1;
                                             foreach($requested_final_file_list as $list) {
                                               $order_details = (!empty($list->order_id)) ? $this->CommonModel->get_order_details($list->order_id) : '';
                                      ?>
                                                  <tr>
                                                      <!-- <td>
                                                          <?php //echo $row; ?>
                                                      </td> -->
                                                      <td><a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo $order_details->id; ?>"><?php echo ((isset($order_details->order_name) && !empty($order_details->order_name)) ? '#'.$order_details->id .' - '.$order_details->order_name : ''); ?></a></td>
                                                      <td><?php echo ((isset($list->message) && !empty($list->message)) ? $list->message : ''); ?></td>
                                                      <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>

                                                      <td><?php echo ((isset($list->status) && !empty($list->status)) ? "<span class='badge bg-success'>Uploaded</span>" : "<span class='badge bg-warning'>Yet to Upload</span>"); ?>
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
    <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
    <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
    <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
    <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>
    <!-- responsive data table JS file -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript">
      new DataTable('#example', {
        responsive: true,
        rowReorder: {
            selector: 'td:nth-child(2)'
        }
      });

      new DataTable('#exampleone', {
        responsive: true,
        rowReorder: {
            selector: 'td:nth-child(2)'
        }
      });

    </script>
    <script type="text/javascript">
        $(document).ready( function () {

            var BASE_URL = "<?php echo base_url(); ?>";

        });

    </script>

  </body>
</html>
