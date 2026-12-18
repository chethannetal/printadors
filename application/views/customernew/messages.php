<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Messages | Printadors';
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
                  $data['page'] = 'message';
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
                        <span class="woocomerce__account-rtitle">Notes </span>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <div class="woocomerce__single-productMore fade_bottom">
                          <ul class="nav nav-tabs" id="myTab" role="tablist">

                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="password-tab" data-bs-toggle="tab" data-bs-target="#unread" type="button" role="tab" aria-controls="Password" aria-selected="true" style="background: none;">Unread </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="home-tab" data-bs-toggle="tab" data-bs-target="#read" type="button" role="tab" aria-controls="home" aria-selected="true" style="background: none;">Read </button>
                            </li>

                          </ul>
                          <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="unread" role="tabpanel" aria-labelledby="home-tab">

                              <div class="table-responsive">
                                  <table id="example" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>
                                              <th scope="col" >Sl No</th>
                                              <th scope="col" >Order Details</th>
                                              <th scope="col" >From</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                          if($unread_notes) {
                                             $row=1;
                                             foreach($unread_notes as $list) {
                                               $order_data = (!empty($list->entity_id)) ? $this->CommonModel->get_order_details($list->entity_id) : '';
                                      ?>
                                                  <tr>
                                                      <td>
                                                          <?php echo $row; ?>
                                                      </td>
                                                      <td><?php echo ((!empty($order_data->id)) ? '#'.$order_data->id : '').' - '.((!empty($order_data->order_name)) ? $order_data->order_name : ''); ?></td>

                                                      <td>
                                                        <?php
                                                          $user = (isset($list->added_by) && !empty($list->added_by)) ? $this->aauth->get_user($list->added_by) : '';
                                                          $name = ((isset($user->fname) && !empty($user->fname)) ? $user->fname : '').((isset($user->lname) && !empty($user->lname)) ? ' '.$user->lname : '');
                                                          echo ((isset($name) && !empty($name)) ? $name : '');
                                                        ?>

                                                      </td>
                                                      <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>

                                                      <td>
                                                          <a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo $list->entity_id; ?>&comments=1" class="" title="View Order"><i class="fa fa-eye"></i></a>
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



                            <div class="tab-pane fade" id="read" role="tabpanel" aria-labelledby="additional-tab">

                              <div class="table-responsive">
                                  <table id="example1" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>
                                              <th scope="col" >Sl No</th>
                                              <th scope="col" >Order Details</th>
                                              <th scope="col" >From</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                          if($read_notes) {
                                             $row=1;
                                             foreach($read_notes as $list) {
                                               $order_data = (!empty($list->entity_id)) ? $this->CommonModel->get_order_details($list->entity_id) : '';
                                      ?>
                                                  <tr>
                                                      <td>
                                                          <?php echo $row; ?>
                                                      </td>
                                                      <td><?php echo ((!empty($order_data->id)) ? '#'.$order_data->id : '').' - '.((!empty($order_data->order_name)) ? $order_data->order_name : ''); ?></td>

                                                      <td>
                                                        <?php
                                                          $user = (isset($list->added_by) && !empty($list->added_by)) ? $this->aauth->get_user($list->added_by) : '';
                                                          $name = ((isset($user->fname) && !empty($user->fname)) ? $user->fname : '').((isset($user->lname) && !empty($user->lname)) ? ' '.$user->lname : '');
                                                          echo ((isset($name) && !empty($name)) ? $name : '');
                                                        ?>

                                                      </td>
                                                      <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>

                                                      <td>
                                                          <a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo $list->entity_id; ?>&comments=1" class="" title="View Order"><i class="fa fa-eye"></i></a>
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
      new DataTable('#example1', {
          responsive: true,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });
    </script>
  </body>
</html>
