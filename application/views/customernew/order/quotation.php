<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Quotation | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>
    <link rel="stylesheet" href=" https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.4.1/css/rowReorder.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    <style type="text/css">
      .search_order {
        float: right;
        border: 1px solid #ccc;
        height: 40px;
        padding: 5px;
      }
      .woocomerce__single-productMore .nav-tabs {
    gap: 30px;
    padding-bottom: 10px;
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
                  $data['page'] = 'quotation';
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
                    <div class="tab-pane fade show active" id="completed_orders" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Quotation List: </span>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <div class="woocomerce__single-productMore fade_bottom">
                          <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="draft-tab" data-bs-toggle="tab" data-bs-target="#draft" type="button" role="tab" aria-controls="draft" aria-selected="true" style="background: none;">Draft Quotation </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending" type="button" role="tab" aria-controls="pending" aria-selected="true" style="background: none;">Pending from Printadors </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="updated-tab" data-bs-toggle="tab" data-bs-target="#updated" type="button" role="tab" aria-controls="updated" aria-selected="true" style="background: none;">Updated from Printadors </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="declined-tab" data-bs-toggle="tab" data-bs-target="#declined" type="button" role="tab" aria-controls="declined" aria-selected="true" style="background: none;">Declined Quotation </button>
                            </li>
                          </ul>
                          <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="draft" role="tabpanel" aria-labelledby="draft-tab">
                              <div class="table-responsive">
                                  <table id="example" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Quote Name</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($draft_quotes) && !empty($draft_quotes)) {
                                          $row=1;
                                          foreach($draft_quotes as $list) {
                                      ?>
                                            <tr>
                                                <td class="comments">
                                                   <div class="woocomerce__cart-rcontent">
                                                      <span class="woocomerce__cart-rtitle">
                                                        <a><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a>
                                                      </span>
                                                   </div>
                                                </td>
                                                <td data-title="Date Added"><p><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></p></td>
                                                <td data-title="Action">
                                                  <a href="<?php echo base_url(); ?>customer/manage_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm"><i class="fa fa-edit"></i> Complete quotation</a>
                                                </td>
                                            </tr>
                                      <?php
                                          }
                                        }
                                      ?>
                                      </tbody>
                                  </table>
                              </div>
                            </div>

                            <div class="tab-pane fade" id="pending" role="tabpanel" aria-labelledby="pending-tab">
                              <div class="table-responsive">
                                  <table id="example1" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Quote Name</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Payable Amount</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($pending_quotes) && !empty($pending_quotes)) {
                                          $row=1;
                                          foreach($pending_quotes as $list) {
                                      ?>
                                            <tr>
                                                <td class="comments">
                                                   <div class="woocomerce__cart-rcontent">
                                                      <span class="woocomerce__cart-rtitle">
                                                        <a><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a>
                                                      </span>
                                                   </div>
                                                </td>
                                                <td data-title="Date Added"><p><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></p></td>
                                                <td data-title="Payable Amount"><p>N / A</p></td>
                                                <td data-title="Action">
                                                  <a href="<?php echo base_url(); ?>customer/pay_as_you_go_preview_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm"><i class="fa fa-eye"></i> View</a>
                                                </td>
                                            </tr>
                                      <?php
                                          }
                                        }
                                      ?>
                                      </tbody>
                                  </table>
                              </div>
                            </div>

                            <div class="tab-pane fade" id="updated" role="tabpanel" aria-labelledby="updated-tab">
                              <div class="table-responsive">
                                  <table id="example2" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Quote Name</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Payable Amount</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($updated_quotes) && !empty($updated_quotes)) {
                                          $row=1;
                                          foreach($updated_quotes as $list) {
                                      ?>
                                            <tr>
                                                <td class="comments">
                                                   <div class="woocomerce__cart-rcontent">
                                                      <span class="woocomerce__cart-rtitle">
                                                        <a><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a>
                                                      </span>
                                                   </div>
                                                </td>
                                                <td data-title="Date Added"><p><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></p></td>
                                                <td data-title="Payable Amount"><p><?php echo (isset($list->grand_total) && !empty($list->grand_total)) ? '$'.$list->grand_total : 'N / A'; ?></p></td>
                                                <td data-title="Action">
                                                  <a href="<?php echo base_url(); ?>customer/pay_as_you_go_preview_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm"><i class="fa fa-eye"></i> View and Pay</a>
                                                </td>
                                            </tr>
                                      <?php
                                          }
                                        }
                                      ?>
                                      </tbody>
                                  </table>
                              </div>
                            </div>
                            <div class="tab-pane fade" id="declined" role="tabpanel" aria-labelledby="declined-tab">
                              <div class="table-responsive">
                                  <table id="example3" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Quote Name</th>
                                              <th scope="col" >Added Date</th>
                                              <!-- <th scope="col" >Declined Reason</th> -->
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($declined_quotes) && !empty($declined_quotes)) {
                                          $row=1;
                                          foreach($declined_quotes as $list) {
                                      ?>
                                            <tr>
                                                <td class="comments">
                                                   <div class="woocomerce__cart-rcontent">
                                                      <span class="woocomerce__cart-rtitle">
                                                        <a><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a>
                                                      </span>
                                                   </div>
                                                </td>
                                                <td data-title="Date Added"><p><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></p></td>
                                                <!-- <td data-title="Declined Reason"><p><?php //echo (isset($list->declined_reason) && !empty($list->declined_reason)) ? $list->declined_reason : 'N / A'; ?></p></td> -->
                                                <td data-title="Action">
                                                  <a href="<?php echo base_url(); ?>customer/pay_as_you_go_preview_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm"><i class="fa fa-eye"></i> View</a>
                                                </td>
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
    ?><!-- responsive data table JS file -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.4.1/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script type="text/javascript">
      new DataTable('#example', {
          responsive: true,
          ordering: false,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });

      new DataTable('#example1', {
          responsive: true,
          ordering: false,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });
      new DataTable('#example2', {
          responsive: true,
          ordering: false,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });
      new DataTable('#example3', {
          responsive: true,
          ordering: false,
          rowReorder: {
              selector: 'td:nth-child(2)'
          }
      });
    </script>
  </body>
</html>
