<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Unpaid Orders | Printadors';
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
                  $data['page'] = 'unpaid_orders';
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
                        <span class="woocomerce__account-rtitle">Draft / Unpaid Orders List: </span>
                      </div>
                      <div class="woocomerce__account-rtitlewrap">
                        <div class="woocomerce__single-productMore fade_bottom">
                          <!-- <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                              <button class="nav-link active" id="draft-tab" data-bs-toggle="tab" data-bs-target="#draft" type="button" role="tab" aria-controls="draft" aria-selected="true" style="background: none;">Draft Order </button>
                            </li>
                            <li class="nav-item" role="presentation">
                              <button class="nav-link" id="unpaid-tab" data-bs-toggle="tab" data-bs-target="#unpaid" type="button" role="tab" aria-controls="unpaid" aria-selected="true" style="background: none;">Unpaid Orders </button>
                            </li>
                          </ul> -->
                          <div class="tab-content" id="myTabContent">
                            <div class="tab-pane fade show active" id="draft" role="tabpanel" aria-labelledby="draft-tab">
                              <div class="table-responsive">
                                  <table id="example" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Order Name</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($draft_orders) && !empty($draft_orders)) {
                                          $row=1;
                                          foreach($draft_orders as $list) {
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
                                                  <?php
                                                    if(isset($list->payment_status) && (($list->payment_status == 'pending') || ($list->payment_status == 'processing'))){
                                                  ?>
                                                      <a href="javascript:void(0);" style="color: #fff;background: #745eff;cursor: default;padding: 2px 10px;">Your order is being processing
                                                      </a>
                                                  <?php
                                                    }else{
                                                  ?>
                                                      <a href="<?php echo base_url(); ?>customer/manage_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm">
                                                        <i class="fa fa-edit"></i> Complete Order
                                                      </a>
                                                  <?php
                                                    }
                                                  ?>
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

                            <div class="tab-pane fade" id="unpaid" role="tabpanel" aria-labelledby="unpaid-tab">
                              <div class="table-responsive">
                                  <table id="example1" class="display nowrap" style="width:100%">
                                      <thead>
                                          <tr>

                                              <th scope="col" >Order Name</th>
                                              <th scope="col" >Added Date</th>
                                              <th scope="col" >Payable Amount</th>
                                              <th scope="col" >Action</th>
                                          </tr>
                                      </thead>
                                      <tbody>
                                      <?php
                                        if(isset($unpaid_orders) && !empty($unpaid_orders)) {
                                          $row=1;
                                          foreach($unpaid_orders as $list) {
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
                                                  <?php
                                                    if(isset($list->grand_total) && !empty($list->grand_total) && ($list->grand_total > 0)){
                                                  ?>
                                                      <a href="<?php echo base_url(); ?>customer/pay_as_you_go_preview_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm">
                                                        <i class="fa fa-eye"></i> View and Pay
                                                      </a>
                                                  <?php
                                                    }else{
                                                  ?>
                                                      <a href="<?php echo base_url(); ?>customer/pay_as_you_go_preview_order?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm">
                                                        <i class="fa fa-eye"></i> View
                                                      </a>
                                                  <?php
                                                    }
                                                  ?>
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
    </script>
  </body>
</html>
