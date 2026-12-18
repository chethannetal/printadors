<!doctype html>
<html lang="en">


    <head>

        <?php
            $data['title'] = 'Contractor :: Referral List | Printadors';
            $this->load->view('contractor/includes/head',$data);
        ?>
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
                $data['page'] = 'payment';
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
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Payment List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Payment List</li>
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
                                         <!-- Tab content -->
                                         <div class="tab-content p-4">
                                            <div class="tab-pane active" id="pending" role="tabpanel">
                                               <div class="row mt-4">
                                                 <h4 class="card-title mb-4">
                                                    Payment List
                                                 </h4>
                                                 <div class="table-responsive">
                                                    <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                       <thead class="table-light">
                                                          <tr>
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
                                                          $payments_list = $this->ContractorModel->get_payment_list();
                                                          if($payments_list){
                                                             $row = 1;
                                                             foreach($payments_list as $list){
                                                       ?>
                                                                <tr>
                                                                   <td><?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?></td>
                                                                   <?php
                                                                     $customer_details = $this->ContractorModel->get_customer_details_by_id($list->customer_id);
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
                                                                   <td><a href="javascript:void(0);" class="btn btn-info btn-xs payment_details" data-id="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" >
                                                  <i class="glyph-icon icon-money"></i> Payment Details</a></td>
                                                                </tr>
                                                       <?php
                                                             }
                                                          }else{
                                                            echo '<tr><td colspan="8" style="text-align: center">No Data Found</td></tr>';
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
        <div id="myModal1" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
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
    </body>
    <script type="text/javascript">
        $(document).ready(function() {
            var BASE_URL = "<?php echo base_url(); ?>";
            $(document).on('click',".payment_details", function () {
                //alert($("#upload_design_modal").modal());
                var data_id = $(this).attr("data-id");
                //$('input[name="order_id"]').val(data_id);
                $.post(BASE_URL + "contractor/contractor_payment_details", {
                    contractor_invoice_id: data_id,
                    ajax: '1'
                },
                function (data) {
                    $("#paydetails").html(data);

                });

                $("#myModal1").modal('show');
            });
        });
    </script>

</html>
