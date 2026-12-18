<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Cancelled Orders | Printadors';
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
                  $data['page'] = 'cancelled_orders';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">

                  <div class="tab-pane fade show active" id="completed_orders" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Cancelled Orders List: </span>
                      </div>
                      <div class="table-responsive">
                          <table id="example" class="display nowrap" style="width:100%">
                              <thead>
                                  <tr>

                                      <th scope="col" >Order Name</th>
                                      <th scope="col" >Cancel Date</th>
                                      <th scope="col" >Action</th>
                                  </tr>
                              </thead>
                              <tbody>
                              <?php
                                if(isset($cancelled_orders) && !empty($cancelled_orders)) {
                                  $row=1;
                                  foreach($cancelled_orders as $list) {
                              ?>
                                    <tr>
                                        <td class="comments">
                                           <div class="woocomerce__cart-rcontent">
                                              <span class="woocomerce__cart-rtitle">
                                                <a><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></a>
                                              </span>
                                           </div>
                                        </td>
                                        <td data-title="Date Added"><p><?php echo (isset($list->cancel_date) && !empty($list->cancel_date)) ? date("m-d-Y", strtotime($list->cancel_date)) : ''; ?></p></td>
                                        <td data-title="Action">
                                            <a href="<?php echo base_url(); ?>customer/order_details?id=<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" class="woocomerce__cart-close btn btn-warning btn-sm">
                                              <i class="fa fa-eye"></i> View
                                            </a>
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
    </script>
  </body>
</html>
