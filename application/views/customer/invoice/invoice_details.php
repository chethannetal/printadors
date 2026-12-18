<!doctype html>
<html lang="en">

    
    <head>
        
        <?php 
            $data['title'] = 'Customer :: Invoice Details | Printadors';
            $this->load->view('customer/includes/head',$data); 
        ?>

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
                $data['page'] = 'invoices';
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
                                    <h4 class="mb-0">Invoice Detail</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Invoices</a></li>
                                            <li class="breadcrumb-item active">Invoice Detail</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="row">
                            
                            <?php 
                                $payment_intent_id = $this->input->get('payment_intent');
                                if(isset($payment_intent_id) && !empty($payment_intent_id)){
                                
                                    // $stripe_secret_key = $store_payment_info->stripe_secret_key;
                                    \Stripe\Stripe::setApiKey("$stripe_secret_key");
                                    try{
                                        $intent = (isset($payment_intent_id) && !empty($payment_intent_id)) ? \Stripe\PaymentIntent::retrieve($payment_intent_id) : '';
                                        $charges = $intent->charges->data;
                                        // $status = $intent->status;
                                        // echo "<pre>";
                                        //  print_r($intent);
                                        //  echo "</pre>";
                                        //  die();
                                        $status = '';
                                        $failure_message = '';
                                        foreach($charges as $value){
                                            $order_id = $value->description;
                                            $status = $value->status;
                                            $failure_message = $value->failure_message;;
                                        }
                                    }catch (Exception $e){
                                    }

                                }
                            ?>
                            <?php 
                                if(isset($status) && !empty($status) && ($status == 'succeeded')){
                            ?>
                                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                                        <i class="uil uil-check me-2"></i>
                                        Payment succeeded!
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                            <?php
                                }
                            ?>
                            <?php 
                                if(isset($status) && !empty($status) && ($status == 'failed')){
                            ?>
                                    
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="uil uil-exclamation-octagon me-2"></i>
                                        <?php echo (isset($status) && !empty($status)) ? 'Failed!. '.$failure_message : 'Something went wrong. Your payment was not successful, please try again.'; ?>
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                            <?php
                                }
                            ?>
                            <?php 
                                if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending') )){
                            ?>
                                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                        <i class="uil uil-check me-2"></i>
                                        Your payment is under processing. Once it is completed we will update you.
                                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                    </div>
                            <?php
                                }
                            ?>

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
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="invoice-title">
                                            <h4 class="float-end font-size-16">
                                                <a class="btn btn-sm btn-info float-end ms-2" href="<?php echo base_url(); ?>customer/invoices"> <i class="fa fa-arrow-left"> </i> Back to Invoices</a>  Invoice #INV<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?> <span class="badge bg-success font-size-12 ms-2">Paid</span></h4>
                                            <div class="mb-4">
                                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="logo" height="60" class="logo-dark"/>
                                                <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="logo" height="60" class="logo-light"/>
                                            </div>
                                            <div class="text-muted">
                                                <p class="mb-1">641 Counts Lane Wilmore, KY 40390</p>
                                                <p class="mb-1"><i class="uil uil-envelope-alt me-1"></i> abc@123.com</p>
                                                <p><i class="uil uil-phone me-1"></i> 012-345-6789</p>
                                            </div>
                                        </div>

                                        <hr class="my-4">

                                        <div class="row">
                                            <div class="col-sm-6">
                                                <div class="text-muted">
                                                    <h5 class="font-size-16 mb-3">Billed To:</h5>
                                                    <h5 class="font-size-15 mb-2"><?php echo ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''); ?> <?php echo ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''); ?></h5>
                                                    <?php  $get_customer_address = ($customer_details->id) ? $this->CommonModel->get_address($customer_details->id, 'customer') : ''; ?>
                                                    <p class="mb-1"><?php echo ((isset($get_customer_address->address1) && !empty($get_customer_address->address1)) ? $get_customer_address->address1 : ''); ?> <?php echo ((isset($get_customer_address->address2) && !empty($get_customer_address->address2)) ? ', '.$get_customer_address->address2 : ''); ?> <?php echo ((isset($get_customer_address->city) && !empty($get_customer_address->city)) ? ', '. $this->CommonModel->get_location_name($get_customer_address->city) :''); ?> <?php echo ((isset($get_customer_address->state) && !empty($get_customer_address->state)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->state) :''); ?> <?php echo ((isset($get_customer_address->country) && !empty($get_customer_address->country)) ? ', '.$this->CommonModel->get_location_name($get_customer_address->country) :''); ?> <?php echo ((isset($get_customer_address->zipcode) && !empty($get_customer_address->zipcode)) ? ' - '.$get_customer_address->zipcode : '');?></p>
                                                    <p class="mb-1"><?php echo ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''); ?></p>
                                                    <p><?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?></p>
                                                </div>
                                            </div>
                                            <div class="col-sm-6">
                                                <div class="text-muted text-sm-end">
                                                    <div>
                                                        <h5 class="font-size-16 mb-1">Invoice No:</h5>
                                                        <p>#INV<?php echo (isset($invoice_details->id) && !empty($invoice_details->id)) ? $invoice_details->id : ''; ?></p>
                                                    </div>
                                                    <div class="mt-4">
                                                        <h5 class="font-size-16 mb-1">Invoice Date:</h5>
                                                        <p><?php echo (isset($invoice_details->date_added) && !empty($invoice_details->date_added)) ? date("m-d-Y", strtotime($invoice_details->date_added)) : ''; ?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        
                                        <div class="py-2">
                                            <h5 class="font-size-15">Order summary</h5>

                                            <div class="table-responsive">
                                                <table class="table table-nowrap table-centered mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th style="width: 70px;">Order Id</th>
                                                            <th>Order Details</th>
                                                            <th>Price</th>
                                                            <th>Priority Charge</th>
                                                            <!-- <th>Tax Amount</th> -->
                                                            <th class="text-end" style="width: 120px;">Total</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        $order_details = (isset($invoice_details->id) && !empty($invoice_details->id)) ? $this->CommonModel->get_order_details_by_invoice($invoice_details->id) : '';
                                                        if($order_details){
                                                            foreach($order_details as $od){
                                                    ?>
                                                                <tr>
                                                                    <th scope="row"><?php echo (isset($od->id) && !empty($od->id)) ? 'ORD'.$od->id : ''; ?></th>
                                                                    <td>
                                                                        <?php 
                                                                            $sub_category_details = $this->CommonModel->get_sub_category_details($od->sub_category);
                                                                        ?>
                                                                        <h5 class="font-size-15 mb-1"><?php echo (isset($od->order_name) && !empty($od->order_name)) ? $od->order_name : ''; ?></h5>
                                                                        <ul class="list-inline mb-0">
                                                                            <li class="list-inline-item"> <span class="fw-medium"><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></span></li>
                                                                        </ul>
                                                                    </td>
                                                                    <td>$<?php echo (isset($od->price) && !empty($od->price)) ? $od->price : '0.00'; ?></td>
                                                                    <td>$<?php echo (isset($od->priority_charge) && !empty($od->priority_charge)) ? $od->priority_charge : '0.00'; ?></td>
                                                                    <!-- <td>$<?php //echo (isset($od->tax_total) && !empty($od->tax_total)) ? $od->tax_total : '0.00'; ?></td> -->
                                                                    <td class="text-end">$<?php echo (isset($od->total) && !empty($od->total)) ? $od->total : '0.00'; ?></td>
                                                                </tr>
                                                    <?php 
                                                            }
                                                        }
                                                    ?>    
                                                      


                                                        <tr>
                                                            <th scope="row" colspan="4" class="text-end">Sub Total :</th>
                                                            <td class="text-end">$<?php echo (isset($invoice_details->sub_total) && !empty($invoice_details->sub_total)) ? $invoice_details->sub_total : '0.00'; ?></td>
                                                        </tr>
                                                        <tr>
                                                            <th scope="row" colspan="4" class="border-0 text-end">
                                                                Priority Charge :</th>
                                                            <td class="border-0 text-end">$<?php echo (isset($invoice_details->priority_total) && !empty($invoice_details->priority_total)) ? $invoice_details->priority_total : '0.00'; ?></td>
                                                        </tr>
                                                        <!-- <tr>
                                                            <th scope="row" colspan="5" class="border-0 text-end">
                                                                Tax Total :</th>
                                                            <td class="border-0 text-end">$<?php //echo (isset($invoice_details->tax_total) && !empty($invoice_details->tax_total)) ? $invoice_details->tax_total : '0.00'; ?></td>
                                                        </tr> -->
                                                        <tr>
                                                            <th scope="row" colspan="4" class="border-0 text-end">Total :</th>
                                                            <td class="border-0 text-end"><h4 class="m-0">$<?php echo (isset($invoice_details->grand_total) && !empty($invoice_details->grand_total)) ? $invoice_details->grand_total : '0.00'; ?></h4></td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                <?php 
                    $this->load->view('customer/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('customer/includes/foot'); 
        ?>

    </body>

</html>
