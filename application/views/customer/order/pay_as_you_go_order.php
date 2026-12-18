<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Customers | Printadors</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="Printadors - One Stop solutions for all your Needs!" name="description" />
      <meta content="Printadors" name="author" />
      <!-- App favicon -->
      <!-- Custom CSS -->
      <link href="<?php echo base_url(); ?>assets/global/style.css" rel="stylesheet" type="text/css" />
      <!-- DataTables -->
      <link href="<?php echo base_url(); ?>assets/minible/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
      <!-- Responsive datatable examples -->
      <link href="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
      <link href="<?php echo base_url(); ?>assets/minible/libs/spectrum-colorpicker2/spectrum.min.css" rel="stylesheet" type="text/css">
      <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/css/bootstrap-datepicker.min.css" rel="stylesheet">
      <link href="<?php echo base_url(); ?>assets/minible/libs/bootstrap-touchspin/jquery.bootstrap-touchspin.min.css" rel="stylesheet" />
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.css">
      <!-- select 2 plugin -->
      
      <!-- datepicker css -->
      <link rel="stylesheet" href="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.css">
      <!-- Bootstrap Css -->
      <link href="<?php echo base_url(); ?>assets/minible/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
      <!-- Icons Css -->
      <link href="<?php echo base_url(); ?>assets/minible/css/icons.min.css" rel="stylesheet" type="text/css" />
      <!-- App Css-->
      <link href="<?php echo base_url(); ?>assets/minible/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
      <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
      <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">

      <style>
        #cover-spin {
            position:fixed;
            width:100%;
            left:0;right:0;top:0;bottom:0;
            background-color: rgba(255,255,255,0.7);
            z-index:9999;
            display:none;
        }

        @-webkit-keyframes spin {
            from {-webkit-transform:rotate(0deg);}
            to {-webkit-transform:rotate(360deg);}
        }

        @keyframes spin {
            from {transform:rotate(0deg);}
            to {transform:rotate(360deg);}
        }

        #cover-spin::after {
            content:'';
            display:block;
            position:absolute;
            left:48%;top:35%;
            width:40px;height:40px;
            border-style:solid;
            /*border-color:black;*/
            border-color: #bf1e2e;
            border-top-color:transparent;
            border-width: 4px;
            border-radius:50%;
            -webkit-animation: spin .8s linear infinite;
            animation: spin .8s linear infinite;
        }
        .loader_content{
            text-align: center;
            position: absolute;
            top: 45% !important;
            left: 37% !important;
            font-weight: bold;
            font-size: 20px;
        }
    </style>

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
             $data['page'] = 'manage_order';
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
                           <h4 class="mb-0">New Order Form</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Order</a></li>
                                 <li class="breadcrumb-item active">New Order Form</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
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

                        <div id="cover-spin">
                           <div class="loader_content">
                              <p>Please wait we are processing!...</p>
                           </div>
                        </div>

                        <div class="card">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-12">
                                    <div class="card">
                                       <div class="card-body">
                                          <h4 class="card-title mb-4">New Order</h4>
                                          <form class="repeater validate_fields" action="<?php echo base_url(); ?>customer/manage_pay_as_go_order" method="post" enctype="multipart/form-data" autocomplete="off">

                                             <div class="row g-3">
                                                <!-- <div class="col-lg-12">
                                                   <div class="mb-3">
                                                      <label class="form-label" class="control-label">Select Customer</label>
                                                      <select class="form-control select2">
                                                         <option>Select Customer</option>
                                                         <option value="EL">#142- John doe | john@gmail.com</option>
                                                         <option value="FA">#143- Peter doe | peter@gmail.com</option>
                                                      </select>
                                                   </div>
                                                </div> -->
                                                <div class="col-lg-6 form-group">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Order Name</label>
                                                      <input type="text" id="star_value-field" class="form-control" placeholder="Enter Project Title" name="order_name">
                                                   </div>
                                                </div>
                                                <!-- <div class="col-lg-6 form-group">
                                                   <label for="star_value-field" class="form-label">Select Due Date</label>
                                                   <div class="input-group" id="datepicker1">
                                                      <input type="text" class="form-control due_date" placeholder="mm/dd/yyyy"
                                                         data-date-format="mm/dd/yyyy" data-date-container='#datepicker1' data-provide="datepicker" name="due_date">
                                                      <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                   </div>
                                                </div> -->
                                             </div>
                                             <div data-repeater-list="group-a" class="row line_item">
                                                <div data-repeater-item class="row line_item_details">
                                                   <hr class="mt-3" style="border: 1px solid gray">
                                                   <div class="row g-3">
                                                      <div class="row">
                                                         <div class="col-lg-3">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" class="control-label">Category</label>
                                                               <select name="category[]" class="form-control category">
                                                               </select>
                                                            </div>
                                                         </div>
                                                         
                                                         <div class="col-lg-3">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" class="control-label">Sub Category</label>
                                                               <select name="sub_category[]" class="form-control sub_category">
                                                               </select>
                                                            </div>
                                                            <input type="hidden" class="form-control due_date" placeholder="Enter Due Date" name="due_date[]" readonly="readonly">
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" class="control-label">Medium</label>
                                                               <select name="medium[]" class="form-control medium">
                                                               </select>
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" class="control-label">Output File</label>
                                                               <select name="output_file0[]" class="select2 form-control select2-multiple" multiple="multiple">
                                                                  <option value="">Select Output File</option>
                                                               <?php 
                                                                  $output_file_list = $this->CommonModel->get_data_list('output_file');
                                                                  if($output_file_list){
                                                                     foreach($output_file_list as $list){
                                                               ?>
                                                                        <option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>
                                                               <?php
                                                                     }
                                                                  }

                                                               ?>
                                                               </select>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="row">
                                                         <div class="col-lg-3">
                                                            <div class="mb-3 form-group">
                                                               <label for="owner-field" class="form-label">Sizes In</label>
                                                               <select class="form-control form-select" name="sizes[]">
                                                                  <option value="">Select Sizes In</option>
                                                                  <option value="inches">inches</option>
                                                                  <option value="mm">mm</option>
                                                                  <option value="feet">feet</option>
                                                               </select>
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Width</label>
                                                               <input type="text" class="form-control" placeholder="Enter Width" name="width[]" onkeyup="this.value=removeSpaces(this.value);">
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Height</label>
                                                               <input type="text" class="form-control" placeholder="Enter Height" name="height[]" onkeyup="this.value=removeSpaces(this.value);">
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="form-group">
                                                               <label class="form-check-label" for="formCheck1">
                                                                  <input class="form-check-input make_rush_order" type="checkbox" id="formCheck1" name="rush_order0" value="1" style="width: 20px;height: 20px;">
                                                                  Make Rush Order
                                                               </label>
                                                            </div>
                                                         </div>
                                                         <!-- <div class="col-lg-3">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Priority</label>
                                                               <select class="form-control form-select row_priority" name="priority[]">
                                                                  <option value="">Select Priority</option>
                                                                  <option value="1" data-price="0">Low</option>
                                                                  <option value="2" data-price="0">Medium</option>
                                                                  <option value="3" data-price="0">High</option>
                                                                  <option value="4" data-price="10">Rush Order</option>
                                                               </select>
                                                            </div>
                                                         </div> -->
                                                      </div>
                                                      <div class="row">
                                                         <div class="col-lg-3" style="pointer-events: none;">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" class="control-label">Price</label>
                                                               <input type="text" class="form-control price" placeholder="Enter Price" name="price[]" readonly="readonly">
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3" style="pointer-events: none;">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Priority Amount</label>
                                                               <input type="text" class="form-control priority_amount" placeholder="Enter Priority Amount" name="priority_amount[]" readonly="readonly">
                                                            </div>
                                                         </div>
                                                         <!-- <div class="col-lg-3" style="pointer-events: none;">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Row Tax</label>
                                                               <input type="text" class="form-control row_tax" placeholder="Enter Row Tax" name="row_tax[]" readonly="readonly">
                                                            </div>
                                                         </div> -->
                                                         <div class="col-lg-3" style="pointer-events: none;">
                                                            <div class="form-group">
                                                               <label for="owner-field" class="form-label">Row Total</label>
                                                               <input type="text" class="form-control row_total" placeholder="Enter Row Total" name="row_total[]" readonly="readonly">
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <!-- <div class="row">
                                                         <div class="col-lg-3 ">
                                                            <label class="form-label d-block mb-3">Sizes in :</label>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="sizes[]" id="formRadios1" value="inches" checked >
                                                               <label class="form-check-label" for="formRadios1">
                                                               Inches
                                                               </label>
                                                            </div>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="sizes[]" id="formRadios2" vlaue="mm">
                                                               <label class="form-check-label" for="formRadios1">
                                                               mm
                                                               </label>
                                                            </div>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="sizes[]" id="formRadios2" value="feet">
                                                               <label class="form-check-label" for="formRadios1">
                                                               feet
                                                               </label>
                                                            </div>
                                                         </div>
                                                         
                                                      </div> -->
                                                      <div class="row pt-3">
                                                         <div class="col-lg-12">
                                                            <div class="card">
                                                               <div class="card-body">
                                                                  <h4 class="card-title">Enter Project Description</h4>
                                                                  <p class="card-title-desc">Please help our designer by providing any specific details such as design, colors, fonts and more</p>
                                                                  <textarea name="description[]" rows="10" class="form-control classic-editor"> </textarea>
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div data-repeater-list="outer-group" class="outer">
                                                         <h5 class="font-size-14 mb-4"><i class="fa fa-arrow-right text-primary me-1"></i> Upload Files </h5>
                                                         <div class="outer">
                                                            <div class="line_item_attachment mb-4">
                                                               <input type="hidden" name="row_count[]" value="0">
                                                               <input type="hidden" name="row_count_value" value="0">
                                                               <div class="inner form-group line_item_attachment_details">
                                                                  <label class="form-label">Enter Comments :</label>
                                                                  <div data-repeater-item class="inner mb-3 row">
                                                                     <div class="col-md-5 col-5">
                                                                        <input type="text" class="inner form-control row_attachment" placeholder="Enter Description / Comments" name="attach_description0[]">
                                                                     </div>
                                                                     <div class="col-5 col-md-5">
                                                                        <div class="form-group">
                                                                           <div class="input-group">  
                                                                              <input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file0[]">
                                                                              <span>it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum</span>
                                                                           </div>
                                                                        </div>
                                                                     </div>
                                                                     <div class="col-md-2 col-2 delete_first_row_button">
                                                                        <div class="d-grid">
                                                                           <a href="javascript:void(0);" class="btn btn-warning delete_file"  style="display: none;">Delete</a>
                                                                        </div>
                                                                     </div>
                                                                  </div>
                                                               </div>
                                                            </div>
                                                            <a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More file</a>
                                                         </div>
                                                      </div>
                                                      <div class="row pt-3">
                                                         <div class="col-lg-10">
                                                         </div>
                                                         <div class="col-lg-2">
                                                            <div class="d-grid">
                                                               <a href="javascript:void(0);" class="btn btn-danger delete_line_item">Delete Order</a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                
                                             </div>
                                             <div class="row pt-3">
                                                <div class="col-lg-10">
                                                   <a href="javascript:void(0);" class="btn btn-success add_new_line_item"><i class="fa fa-plus me-1"></i>Add More Orders</a> 
                                                </div>
                                             </div>
                                             
                                             <!-- <div class="card mt-3">
                                               <div class="card-header mt-3">
                                                  <h6 class="card-title fw-semibold mb-0">Please select required output file format</h6>
                                                </div>
                                                <div class="card-body">
                                                   <div class="row approval_data" style="display: block;">
                                                      <div class="col-lg-6">
                                                         <div class="vstack gap-2 form-group">
                                                            <div class="form-check">
                                                               <label class="form-check-label" for="formCheck1">
                                                                  <input class="form-check-input" type="checkbox" id="formCheck1" name="output_file[]" value="pdf">
                                                                  PDF
                                                               </label>
                                                            </div>
                                                            <div class="form-check">
                                                               <label class="form-check-label" for="formCheck2">
                                                                  <input class="form-check-input" type="checkbox" id="formCheck2" name="output_file[]" value="eps">
                                                                  EPS / AI 
                                                               </label>
                                                            </div>
                                                            <div class="form-check">
                                                               <label class="form-check-label" for="formCheck3">
                                                                  <input class="form-check-input" type="checkbox" id="formCheck3" name="output_file[]" value="png">
                                                                  PNG
                                                               </label>
                                                            </div>
                                                         </div> 
                                                      </div>
                                                   </div>
                                                </div>
                                             </div> -->
                                             <div class="card mt-3">
                                                <div class="card-header mt-3">
                                                   <h6 class="card-title fw-semibold mb-0">Does this order required design approval?</h6>
                                                </div>
                                                <div class="card-body">
                                                   <div class="row approval_data" style="display: block;">
                                                      <div class="form-check mb-2">
                                                         <input class="form-check-input customer_myself" type="radio" name="approval_type" id="flexRadioDefault1" value="myself" checked>
                                                         <label class="form-check-label" for="flexRadioDefault1">
                                                            Myself
                                                         </label>
                                                      </div>
                                                      <div class="form-check  mb-2" >
                                                         <input class="form-check-input customer_myself" type="radio" name="approval_type" id="flexRadioDefault2"  value="customer">
                                                         <label class="form-check-label" for="flexRadioDefault2">
                                                            Customer
                                                         </label>
                                                      </div>
                                                      <div class="row">
                                                         <div class="col-lg-6 customer_data">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" for="manufacturer-brand-input">Customer Email</label>
                                                               <input type="text" class="form-control" id="manufacturer-brand-input" placeholder="email" name="approval_email">
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-6 customer_data">
                                                            <div class="mb-3 form-group">
                                                               <label class="form-label" for="manufacturer-brand-input">Customer Phone</label>
                                                               <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                                               <input type="hidden"  class="form-control" name="user_phone" value="<?php echo ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''); ?>">
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="card">
                                                <div class="card-header mt-3">
                                                   <h6 class="card-title fw-semibold mb-0">Amount Details</h6>
                                                </div>
                                                <div class="card-body">
                                                   <div class="table-responsive">
                                                      <table class="table table-nowrap table-centered mb-0">
                                                         <tbody>
                                                            <tr>
                                                               <input type="hidden" class="form-control" name="sub_total">
                                                               <th scope="row" colspan="6" class="text-end">Sub Total</th>
                                                               <td class="text-end sub_total">$0.00</td>
                                                            </tr>
                                                            <tr>
                                                               <input type="hidden" class="form-control" name="priority_total">
                                                               <th scope="row" colspan="6" class="border-0 text-end">
                                                                   Priority Charge :</th>
                                                               <td class="border-0 text-end priority_total">$0.00</td>
                                                            </tr>
                                                            <!-- <tr>
                                                               <input type="hidden" class="form-control" name="tax_total">
                                                               <th scope="row" colspan="6" class="border-0 text-end">
                                                                   Tax</th>
                                                               <td class="border-0 text-end tax_total">$0.00</td>
                                                            </tr> -->
                                                            <tr>
                                                               <input type="hidden" class="form-control" name="grand_total">
                                                               <th scope="row" colspan="6" class="border-0 text-end">Total</th>
                                                               <td class="border-0 text-end"><h4 class="m-0 grand_total">$0.00</h4></td>
                                                            </tr>
                                                         </tbody>
                                                      </table>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="d-flex flex-wrap gap-3 mt-3 float-end" style="">
                                                <button type="submit" class="btn btn-primary waves-effect waves-light w-md">Submit</button>
                                             </div>
                                          </form>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
               <!-- end row -->
            </div>
            <!-- container-fluid -->
         </div>
         <!-- End Page-content -->
         <footer class="footer">
            <div class="container-fluid">
               <div class="row">
                  <div class="col-sm-6">
                     <script>document.write(new Date().getFullYear())</script> © Printadors.
                  </div>
                  <div class="col-sm-6">
                     <div class="text-sm-end d-none d-sm-block">
                        Developed by  <a href="https://technologies2go.com/" target="_blank" class="text-reset">Technologies2Go</a>
                     </div>
                  </div>
               </div>
            </div>
         </footer>
      </div>
      <!-- end main content-->
      </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <div class="rightbar-overlay"></div>
      <!-- JAVASCRIPT -->
      <script src="<?php echo base_url(); ?>assets/minible/libs/jquery/jquery.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/metismenu/metisMenu.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/simplebar/simplebar.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/node-waves/waves.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/waypoints/lib/jquery.waypoints.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/jquery.counterup/jquery.counterup.min.js"></script>
      <!-- Required datatable js -->
      <script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.js"></script>
      <!-- datepicker js -->
      <script src="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.js"></script>
      <!-- init js -->
      <script src="<?php echo base_url(); ?>assets/minible/js/pages/form-advanced.init.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>
      <!-- App js -->
      <script src="<?php echo base_url(); ?>assets/minible/js/app.js"></script>
      <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
      <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
      <script src="<?php echo base_url().'assets/countrycode/';?>js/intlTelInput.js"></script>
      <script type="text/javascript">

         function removeSpaces(string) {
            // return string.split(' ').join('');
            return string.replace(/[^0-9]/, '');
         }

         $('.validate_fields').on('submit', function(e) {
             var bootstrapValidator = $('.validate_fields').data('bootstrapValidator');
             if(bootstrapValidator.isValid()){
                 $('#cover-spin').css("display", "block");
             }
         });

        //  function createNewEditor(targetElement) {
        //    var element = document.createElement("textarea");
        //    $(element)
        //      .addClass(".classic-editor")
        //      .appendTo(targetElement);
        //    return ClassicEditor.replace(element);
        //  }

        //  $(document).ready(function() {
        //    $(".classic-editor").each(function(_, ckeditor) {
        //      ClassicEditor.replace(ckeditor);
        //    });
        // });

         ClassicEditor
         .create( document.querySelector( '.classic-editor' ), {
            removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed'],
          })
         .catch( error => {
             console.error( error );
         });

         // $(".classic-editor").each(function(_, ckeditor) {
         //     ClassicEditor
         //    .create( document.querySelector( '.classic-editor' ) )
         //    .catch( error => {
         //        console.error( error );
         //    });
         // });

         // $('.classic-editor').ckeditor();
         $(document).ready(function () {

            // $('.due_date').datepicker({
            //    format: "mm/dd/yyyy",
            //    autoclose: true
            // });

            // $('.due_date').datepicker({
            //    format: "mm/dd/yyyy",
            //    autoclose: true,
            //    todayHighlight: true,
            //    startDate: '-0m'
            // }).on('change', function(){
            //    $('.validate_fields').bootstrapValidator('revalidateField', 'due_date');
            //    // $('.due_date').hide();
            // });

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


            $('.validate_fields').bootstrapValidator({
               message: 'This value is not valid',

               fields: {

                  order_name: {
                     validators: {
                        notEmpty: {
                           message: 'This is a required field'
                        },
                     }
                  },

                  // due_date: {
                  //    validators: {
                  //       notEmpty: {
                  //          message: 'This is a required field'
                  //       },
                  //    }
                  // },

                  'category[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  'sub_category[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  'medium[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  // 'output_file[]': {
                  //    validators: {
                  //       notEmpty: {
                  //          // enabled: false,
                  //          message: 'This is a required field'
                  //       }
                  //    }
                  // },
                  'width[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  'height[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  'sizes[]': {
                     validators: {
                        notEmpty: {
                           // enabled: false,
                           message: 'This is a required field'
                        }
                     }
                  },
                  // 'output_file[]': {
                  //    validators: {
                  //       notEmpty: {
                  //          // enabled: false,
                  //          message: 'This is a required field'
                  //       }
                  //    }
                  // },
                  approval_email: {
                     validators: {
                        notEmpty: {
                           enabled: false,
                           message: 'The field is required '
                        },
                        emailAddress: {
                           message: 'The input is not a valid email address'
                        }
                     }
                  },
                  phone  : {
                     validators: {
                        notEmpty: {
                            enabled:false,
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
                   
               }
            });
            var selected_option = $(".customer_myself:checked").val();
            // alert(selected_option);
            if(selected_option == 'myself'){
               $('.customer_data').css('display','none');
            }else{
               $('.customer_data').css('display','block');
            }
            $( ".customer_myself" ).change(function() {
               // alert(1);
               var selected_option = $(this).val();
               if(selected_option == 'myself'){
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'approval_email', false);
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'phone', false);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'approval_email',false);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'phone',false);
                  $('.customer_data').css('display','none');
               }else{
                  $('.customer_data').css('display','block');
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'approval_email', true);
                  $('.validate_fields').bootstrapValidator('enableFieldValidators', 'phone', true);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'approval_email',true);
                  $('.validate_fields').bootstrapValidator('revalidateField', 'phone',true);
               }
            });


            $('.category').select2({
               placeholder: "Search Category",
               width: '100%',
               language: {
                  noResults: function (params) {
                     return "No Category were found";
                  }
               },
               allowClear: true,
               maximumSelectionSize: 1,
               minimumInputLength:0,
               ajax: {
                  url: "<?php echo base_url(); ?>" + '/welcome/fetch_category',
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
                              text : value.name,
                                 id : value.id,
                           }
                        })
                     };
                  },
                  cache: true
               },
               escapeMarkup: function (markup) { return markup; },
            });

            $('.sub_category').select2({
               placeholder: "Search Sub Category",
               width: '100%',
               language: {
                  noResults: function (params) {
                     return "No Sub Category were found";
                  }
               },
               allowClear: true,
               maximumSelectionSize: 1,
               minimumInputLength:0,
               ajax: {
                  url: "<?php echo base_url(); ?>" + '/welcome/fetch_sub_category',
                  dataType: 'json',
                  async: true,
                  data:{
                     pagination:false
                  },
                  data: function (keyword) {
                     return {
                        search_param : keyword.term,
                        category_id : $(this).parent().parent().parent().find('.category').val(),
                     };
                  },
                  processResults: function (data) {
                     return {
                        results: $.map(data.data, function(value) {
                           return {
                              text : value.name ,
                              id : value.id,
                           }
                        })
                     };
                  },
                  cache: true
               },
               escapeMarkup: function (markup) { return markup; },
            });

            $('.medium').select2({
               placeholder: "Search Medium",
               width: '100%',
               language: {
                  noResults: function (params) {
                     return "No Medium were found";
                  }
               },
               allowClear: true,
               maximumSelectionSize: 1,
               minimumInputLength:0,
               ajax: {
                  url: "<?php echo base_url(); ?>" + '/welcome/fetch_medium',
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
                              text : value.name,
                                 id : value.id,
                           }
                        })
                     };
                  },
                  cache: true
               },
               escapeMarkup: function (markup) { return markup; },
            });

            $(document).on('change','.sub_category',function(){
               var sub_cat_id = $(this).val();
               var element = $(this);
               var package_price = <?php echo $package_price; ?>;
               $.ajax({
                  type: "POST",
                  url: "<?php echo base_url(); ?>welcome/get_price_by_subcat_id",
                  data: {
                     sub_cat_id: sub_cat_id
                  },
                  dataType: "json",
                  success: function(data){
                     if(data){
                        if(data.due_days != '' && !isNaN(data.due_days) && data.due_days != null){
                           element.parent().parent().find('.due_date').val(data.due_days);
                        }else{
                           element.parent().parent().find('.due_date').val(1);
                        }
                        if(data.price != '' && !isNaN(data.price) && data.price != null){
                           element.parent().parent().parent().parent().find('.price').val(data.price);
                           
                           // $('.validate_fields').bootstrapValidator('revalidateField', 'amount[]');
                           if(data.price > package_price){
                              swal({
                                 title: 'Information!',
                                 // timer: 2000,
                                 text: "This category is more than package price, You can subscribe and make order",
                                 // text: 'Activated Successfully!',
                                 type: 'info'
                              });
                           }
                           var this_amount = data.price;
                           var amount = 0;
                           var tax = 0;
                           var priority_amount = 0;
                           var row_total_with_tax = 0;
                           var row_total_without_tax = 0;
                           var row_tax = 0;
                           var row_total = 0;
                           if(this_amount != '' && !isNaN(this_amount)){
                              amount = this_amount; 
                           }

                           var row_priority_amount = 0;
                           if (element.parent().parent().parent().parent().find('.make_rush_order').prop('checked')) {
                              row_priority_amount = <?php echo $this->aauth->get_system_var('rush_order_amount'); ?>;
                           }else{
                              row_priority_amount = 0;
                           }
                           // var row_priority_amount = element.parent().parent().parent().parent().find('.row_priority :selected').attr('data-price');
                           if(row_priority_amount != '' && !isNaN(row_priority_amount)){
                              priority_amount = row_priority_amount;
                           }

                           // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
                           // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
                           // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
                           // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
                           // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

                           row_total = parseFloat(amount) + parseFloat(priority_amount);
                           element.parent().parent().parent().parent().find('.row_total').val(row_total);

                           var sub_total = 0;
                           var tax_total = 0;
                           var priority_total = 0;
                           var grand_total = 0;

                           $('.price').each(function() {
                              var price = $(this).val();
                              if(price != '' && !isNaN(price)){
                                 sub_total += (parseFloat(price));
                                 // alert($(this).val());
                              }
                           });

                           $('.priority_amount').each(function() {
                              // var rprice = $(this).find(':selected').attr('data-price');
                              var rprice = $(this).val();
                              if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                                 priority_total += (parseFloat(rprice));
                              }
                           });

                           // $('.row_tax').each(function() {
                           //    var price = $(this).val();
                           //    if(price != '' && !isNaN(price)){
                           //       tax_total += (parseFloat(price));
                           //    }
                           // });

                           $('.row_total').each(function() {
                              var price = $(this).val();
                              if(price != '' && !isNaN(price)){
                                 grand_total += (parseFloat(price));
                              }
                           });

                           $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
                           // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
                           $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
                           $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

                           $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
                           // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
                           $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
                           $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));

                        }else{
                           element.parent().parent().parent().parent().find('.price').val(0);
                           // $('.validate_fields').bootstrapValidator('revalidateField', 'amount[]');

                           var this_amount = 0;
                           var amount = 0;
                           var tax = 0;
                           var priority_amount = 0;
                           var row_total_with_tax = 0;
                           var row_total_without_tax = 0;
                           var row_tax = 0;
                           var row_total = 0;
                           if(this_amount != '' && !isNaN(this_amount)){
                              amount = this_amount; 
                           }

                           var row_priority_amount = 0;
                           if (element.parent().parent().parent().parent().find('.make_rush_order').prop('checked')) {
                              row_priority_amount = <?php echo $this->aauth->get_system_var('rush_order_amount'); ?>;
                           }else{
                              row_priority_amount = 0;
                           }
                           // var row_priority_amount = element.parent().parent().parent().parent().find('.row_priority :selected').attr('data-price');
                           if(row_priority_amount != '' && !isNaN(row_priority_amount)){
                              priority_amount = row_priority_amount;
                           }

                           // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
                           // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
                           // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
                           // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
                           // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

                           row_total = parseFloat(amount) + parseFloat(priority_amount);
                           element.parent().parent().parent().parent().find('.row_total').val(row_total);

                           var sub_total = 0;
                           var tax_total = 0;
                           var priority_total = 0;
                           var grand_total = 0;

                           $('.price').each(function() {
                              var price = $(this).val();
                              if(price != '' && !isNaN(price)){
                                 sub_total += (parseFloat(price));
                                 // alert($(this).val());
                              }
                           });

                           $('.priority_amount').each(function() {
                              // var rprice = $(this).find(':selected').attr('data-price');
                              var rprice = $(this).val();
                              if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                                 priority_total += (parseFloat(rprice));
                              }
                           });

                           // $('.row_tax').each(function() {
                           //    var price = $(this).val();
                           //    if(price != '' && !isNaN(price)){
                           //       tax_total += (parseFloat(price));
                           //    }
                           // });

                           $('.row_total').each(function() {
                              var price = $(this).val();
                              if(price != '' && !isNaN(price)){
                                 grand_total += (parseFloat(price));
                              }
                           });

                           $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
                           // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
                           $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
                           $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

                           $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
                           // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
                           $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
                           $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));
                        } 
                     }
                  }
               });


            });

            $(document).on('click','.make_rush_order',function(){
               var element = $(this);
               var price = element.parent().parent().parent().parent().parent().find('.price').val();
               // var row_priority_amount = $(this).find(':selected').attr('data-price');
               var row_priority_amount = 0;
               if($(this).prop("checked") == true){
                  row_priority_amount = <?php echo $this->aauth->get_system_var('rush_order_amount'); ?>;
               }else{
                  row_priority_amount = 0;
               }
               var amount = 0;
               var tax = 0;
               var priority_amount = 0;
               var row_total_with_tax = 0;
               var row_total_without_tax = 0;
               var row_tax = 0;
               var row_total = 0;
               if(price != '' && !isNaN(price)){
                  amount = price; 
               }
               if(row_priority_amount != '' && !isNaN(row_priority_amount)){
                  priority_amount = row_priority_amount;
               }
               element.parent().parent().parent().parent().parent().find('.priority_amount').val(priority_amount);

               // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
               // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
               // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
               // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
               // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

               row_total = parseFloat(amount) + parseFloat(priority_amount);
               element.parent().parent().parent().parent().parent().find('.row_total').val(row_total);

               var sub_total = 0;
               var tax_total = 0;
               var priority_total = 0;
               var grand_total = 0;

               $('.price').each(function() {
                  var price = $(this).val();
                  if(price != '' && !isNaN(price)){
                     sub_total += (parseFloat(price));
                     // alert($(this).val());
                  }
               });

               $('.priority_amount').each(function() {
                  // var rprice = $(this).find(':selected').attr('data-price');
                  var rprice = $(this).val();
                  if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                     priority_total += (parseFloat(rprice));
                  }
               });

               // $('.row_tax').each(function() {
               //    var price = $(this).val();
               //    if(price != '' && !isNaN(price)){
               //       tax_total += (parseFloat(price));
               //    }
               // });

               $('.row_total').each(function() {
                  var price = $(this).val();
                  if(price != '' && !isNaN(price)){
                     grand_total += (parseFloat(price));
                  }
               });

               $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
               // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
               $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
               $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

               $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
               // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
               $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
               $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));
            });

            $(document).on('change','.row_priority',function(){
               var element = $(this);
               var price = element.parent().parent().parent().parent().find('.price').val();
               // var row_priority_amount = $(this).find(':selected').attr('data-price');
               var row_priority_amount = 10;
               var amount = 0;
               var tax = 0;
               var priority_amount = 0;
               var row_total_with_tax = 0;
               var row_total_without_tax = 0;
               var row_tax = 0;
               var row_total = 0;
               if(price != '' && !isNaN(price)){
                  amount = price; 
               }
               if(row_priority_amount != '' && !isNaN(row_priority_amount)){
                  priority_amount = row_priority_amount;
               }
               element.parent().parent().parent().parent().find('.priority_amount').val(priority_amount);

               // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
               // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
               // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
               // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
               // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

               row_total = parseFloat(amount) + parseFloat(priority_amount);
               element.parent().parent().parent().parent().find('.row_total').val(row_total);

               var sub_total = 0;
               var tax_total = 0;
               var priority_total = 0;
               var grand_total = 0;

               $('.price').each(function() {
                  var price = $(this).val();
                  if(price != '' && !isNaN(price)){
                     sub_total += (parseFloat(price));
                     // alert($(this).val());
                  }
               });

               $('.row_priority').each(function() {
                  var rprice = $(this).find(':selected').attr('data-price');
                  if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                     priority_total += (parseFloat(rprice));
                  }
               });

               // $('.row_tax').each(function() {
               //    var price = $(this).val();
               //    if(price != '' && !isNaN(price)){
               //       tax_total += (parseFloat(price));
               //    }
               // });

               $('.row_total').each(function() {
                  var price = $(this).val();
                  if(price != '' && !isNaN(price)){
                     grand_total += (parseFloat(price));
                  }
               });

               $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
               // $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
               $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
               $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

               $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
               // $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
               $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
               $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));
            });

            $(".add_new_line_item").on('click', function () {
               // var desclength = $(':visible[name="row_count[]"]').length + 1;
               var desclength = $('[name="row_count_value"]').val();
               // alert(desclength);
               var total_row = parseInt(desclength) + parseInt(1);
               $('[name="row_count_value"]').val(total_row);
               // alert(total_row);
               
               var line_item_content = '<div data-repeater-item class="row line_item_details">'+
                                          '<hr class="mt-3" style="border: 1px solid gray">'+
                                          '<div class="row g-3">'+
                                             '<div class="row">'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label class="form-label" class="control-label">Category</label>'+
                                                      '<select name="category[]" class="form-control category">'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label class="form-label" class="control-label">Sub Category</label>'+
                                                      '<select name="sub_category[]" class="form-control sub_category">'+
                                                      '</select>'+
                                                   '</div>'+
                                                   '<input type="hidden" class="form-control due_date" placeholder="Enter Due Date" name="due_date[]" readonly="readonly">'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label class="form-label" class="control-label">Medium</label>'+
                                                      '<select name="medium[]" class="form-control medium">'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label class="form-label" class="control-label">Output File</label>'+
                                                      '<select name="output_file'+total_row+'[]" class="select2 form-control select2-multiple" multiple="multiple">'+
                                                         '<option value="">Select Output File</option>'+
                                                      <?php 
                                                         $output_file_list = $this->CommonModel->get_data_list('output_file');
                                                         if($output_file_list){
                                                            foreach($output_file_list as $list){
                                                      ?>
                                                               '<option value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>"><?php echo ((isset($list->name) && !empty($list->name)) ? $list->name : ''); ?></option>'+
                                                      <?php
                                                            }
                                                         }

                                                      ?>
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                             '</div>'+
                                             '<div class="row">'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label for="owner-field" class="form-label">Sizes In</label>'+
                                                      '<select class="form-control form-select" name="sizes[]">'+
                                                         '<option value="">Select Sizes In</option>'+
                                                         '<option value="inches">inches</option>'+
                                                         '<option value="mm">mm</option>'+
                                                         '<option value="feet">feet</option>'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="form-group">'+
                                                      '<label for="owner-field" class="form-label">Width</label>'+
                                                      '<input type="text" class="form-control" placeholder="Enter Width" name="width[]" onkeyup="this.value=removeSpaces(this.value);">'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="form-group">'+
                                                      '<label for="owner-field" class="form-label">Height</label>'+
                                                      '<input type="text" class="form-control" placeholder="Enter Height" name="height[]" onkeyup="this.value=removeSpaces(this.value);">'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="form-group">'+
                                                      '<label class="form-check-label" for="formCheck2">'+
                                                         '<input class="form-check-input make_rush_order" type="checkbox" id="formCheck2" name="rush_order'+total_row+'" value="1" style="width: 20px;height: 20px;"> Make Rush Order'+
                                                      '</label>'+
                                                   '</div>'+
                                                '</div>'+
                                                // '<div class="col-lg-3">'+
                                                //    '<div class="form-group">'+
                                                //       '<label for="owner-field" class="form-label">Priority</label>'+
                                                //       '<select class="form-control form-select row_priority" name="priority[]">'+
                                                //          '<option value="">Select Priority</option>'+
                                                //          '<option value="1" data-price="0">Low</option>'+
                                                //          '<option value="2" data-price="0">Medium</option>'+
                                                //          '<option value="3" data-price="0">High</option>'+
                                                //          '<option value="4" data-price="10">Rush Order</option>'+
                                                //       '</select>'+
                                                //    '</div>'+
                                                // '</div>'+
                                             '</div>'+
                                             '<div class="row">'+
                                                '<div class="col-lg-3" style="pointer-events: none;">'+
                                                   '<div class="mb-3 form-group">'+
                                                      '<label class="form-label" class="control-label">Price</label>'+
                                                      '<input type="text" class="form-control price" placeholder="Enter Price" name="price[]" readonly="readonly">'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3" style="pointer-events: none;">'+
                                                   '<div class="form-group">'+
                                                      '<label for="owner-field" class="form-label">Priority Amount</label>'+
                                                      '<input type="text" class="form-control priority_amount" placeholder="Enter Priority Amount" name="priority_amount[]" readonly="readonly">'+
                                                   '</div>'+
                                                '</div>'+
                                                // '<div class="col-lg-3" style="pointer-events: none;">'+
                                                //    '<div class="form-group">'+
                                                //       '<label for="owner-field" class="form-label">Row Tax</label>'+
                                                //       '<input type="text" class="form-control row_tax" placeholder="Enter Row Tax" name="row_tax[]" readonly="readonly">'+
                                                //    '</div>'+
                                                // '</div>'+
                                                '<div class="col-lg-3" style="pointer-events: none;">'+
                                                   '<div class="form-group">'+
                                                      '<label for="owner-field" class="form-label">Row Total</label>'+
                                                      '<input type="text" class="form-control row_total" placeholder="Enter Row Total" name="row_total[]" readonly="readonly">'+
                                                   '</div>'+
                                                '</div>'+
                                             '</div>'+
                                             // '<div class="row">'+
                                             //    '<div class="col-lg-3 ">'+
                                             //       '<label class="form-label d-block mb-3">Sizes in :</label>'+
                                             //       '<div class="custom-radio form-check form-check-inline">'+
                                             //          '<input class="form-check-input" type="radio" name="sizes[]" id="formRadios1" checked>'+
                                             //          '<label class="form-check-label" for="formRadios1">'+
                                             //          'Inches'+
                                             //          '</label>'+
                                             //       '</div>'+
                                             //       '<div class="custom-radio form-check form-check-inline">'+
                                             //          '<input class="form-check-input" type="radio" name="sizes[]" id="formRadios2">'+
                                             //          '<label class="form-check-label" for="formRadios1">'+
                                             //          'mm'+
                                             //          '</label>'+
                                             //       '</div>'+
                                             //       '<div class="custom-radio form-check form-check-inline">'+
                                             //          '<input class="form-check-input" type="radio" name="sizes[]" id="formRadios2">'+
                                             //          '<label class="form-check-label" for="formRadios1">'+
                                             //          'feet'+
                                             //          '</label>'+
                                             //       '</div>'+
                                             //    '</div>'+
                                             // '</div>'+
                                             '<div class="row pt-3">'+
                                                '<div class="col-lg-12">'+
                                                   '<div class="card">'+
                                                      '<div class="card-body">'+
                                                         '<h4 class="card-title">Enter Project Description</h4>'+
                                                         '<p class="card-title-desc">Please help our designer by providing any specific details such as design, colors, fonts and more</p>'+
                                                         '<textarea name="description[]" rows="10" class="form-control classic-editor'+desclength+'"> </textarea>'+
                                                      '</div>'+
                                                   '</div>'+
                                                '</div>'+
                                             '</div>'+
                                             '<div data-repeater-list="outer-group" class="outer">'+
                                                '<h5 class="font-size-14 mb-4"><i class="fa fa-arrow-right text-primary me-1"></i> Upload Files </h5>'+
                                                '<div class="outer">'+
                                                   '<div class="line_item_attachment mb-4">'+
                                                      '<div class="inner form-group line_item_attachment_details">'+
                                                         '<label class="form-label">Enter Comments :</label>'+
                                                         '<input type="hidden" name="row_count[]" value="'+total_row+'">'+
                                                         '<div data-repeater-item class="inner mb-3 row">'+
                                                            '<div class="col-md-5 col-5">'+
                                                               '<input type="text" class="inner form-control row_attachment" placeholder="Enter Description / Comments"/ name="attach_description'+total_row+'[]">'+
                                                            '</div>'+
                                                            '<div class="col-5 col-md-5">'+
                                                               '<div class="form-group">'+
                                                                  '<div class="input-group">'+
                                                                     '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file'+total_row+'[]">'+
                                                                     '<span>it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum</span>'+
                                                                  '</div>'+
                                                               '</div>'+
                                                            '</div>'+
                                                            '<div class="col-md-2 col-2">'+
                                                               '<div class="d-grid">'+
                                                                  '<a href="javascript:void(0);" class="btn btn-warning delete_file" style="display: none">Delete</a>'+
                                                               '</div>'+
                                                            '</div>'+
                                                         '</div>'+
                                                      '</div>'+
                                                   '</div>'+
                                                   '<a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More file</a>'+
                                                '</div>'+
                                             '</div>'+
                                             '<div class="row pt-3">'+
                                                '<div class="col-lg-10">'+
                                                '</div>'+
                                                '<div class="col-lg-2">'+
                                                   '<div class="d-grid">'+
                                                      '<a href="javascript:void(0);" class="btn btn-danger delete_line_item">Delete Line Item</a>'+
                                                   '</div>'+
                                                '</div>'+
                                             '</div>'+
                                          '</div>'+
                                       '</div>';
               
               $(".line_item").append(line_item_content);
               var validator = $('.validate_fields').data('bootstrapValidator');
               validator.addField('category[]');
               validator.addField('sub_category[]');
               validator.addField('medium[]');
               // validator.addField('output_file[]');
               validator.addField('width[]');
               validator.addField('height[]');
               validator.addField('sizes[]');

               $('.validate_fields').bootstrapValidator('revalidateField', 'category[]');
               $('.validate_fields').bootstrapValidator('revalidateField', 'sub_category[]');
               $('.validate_fields').bootstrapValidator('revalidateField', 'medium[]');
               // $('.validate_fields').bootstrapValidator('revalidateField', 'output_file[]');
               $('.validate_fields').bootstrapValidator('revalidateField', 'width[]');
               $('.validate_fields').bootstrapValidator('revalidateField', 'height[]');
               $('.validate_fields').bootstrapValidator('revalidateField', 'sizes[]');

               ClassicEditor
               .create( document.querySelector( '.classic-editor'+desclength ), {
                  removePlugins: ['CKFinderUploadAdapter', 'CKFinder', 'EasyImage', 'Image', 'ImageCaption', 'ImageStyle', 'ImageToolbar', 'ImageUpload', 'MediaEmbed'],
               })
               .catch( error => {
                   console.error( error );
               });

               $('.category').select2({
                  placeholder: "Search Category",
                  width: '100%',
                  language: {
                     noResults: function (params) {
                        return "No Category were found";
                     }
                  },
                  allowClear: true,
                  maximumSelectionSize: 1,
                  minimumInputLength:0,
                  ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_category',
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
                                 text : value.name,
                                    id : value.id,
                              }
                           })
                        };
                     },
                     cache: true
                  },
                  escapeMarkup: function (markup) { return markup; },
               });

               $('.sub_category').select2({
                  placeholder: "Search Sub Category",
                  width: '100%',
                  language: {
                     noResults: function (params) {
                        return "No Sub Category were found";
                     }
                  },
                  allowClear: true,
                  maximumSelectionSize: 1,
                  minimumInputLength:0,
                  ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_sub_category',
                     dataType: 'json',
                     async: true,
                     data:{
                        pagination:false
                     },
                     data: function (keyword) {
                        return {
                           search_param : keyword.term,
                           category_id : $(this).parent().parent().parent().find('.category').val(),
                        };
                     },
                     processResults: function (data) {
                        return {
                           results: $.map(data.data, function(value) {
                              return {
                                 text : value.name ,
                                 id : value.id,
                              }
                           })
                        };
                     },
                     cache: true
                  },
                  escapeMarkup: function (markup) { return markup; },
               });

               $('.medium').select2({
                  placeholder: "Search Medium",
                  width: '100%',
                  language: {
                     noResults: function (params) {
                        return "No Medium were found";
                     }
                  },
                  allowClear: true,
                  maximumSelectionSize: 1,
                  minimumInputLength:0,
                  ajax: {
                     url: "<?php echo base_url(); ?>" + '/welcome/fetch_medium',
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
                                 text : value.name,
                                    id : value.id,
                              }
                           })
                        };
                     },
                     cache: true
                  },
                  escapeMarkup: function (markup) { return markup; },
               });
               
               return false;
            });
            
            $(document).on('click','.delete_line_item',function(){
               var desclength = $(':visible[name="category[]"]').length;
               // alert(setupfee_desclength);
               var this_element = $(this);
               swal({
                  title: "Are you sure?",
                  text: "You want to delete this file!",
                  type: "warning",
                  showCancelButton: true,
                  // confirmButtonColor: '#DD6B55',
                  confirmButtonText: 'Yes, I am sure!',
                  cancelButtonText: "No, cancel it!",
                  confirmButtonClass: 'btn btn-success',
                  cancelButtonClass: 'btn btn-danger',
                  closeOnConfirm: true,
                  closeOnCancel: false
               },
               function(isConfirm) {
                  if (isConfirm) {
                     if(desclength <= 1){
                        swal({
                           title: 'Warning!',
                           timer: 5000,
                           html: true,
                           text: 'You cannot delete all the order line items, Atleast one line item should be available.',
                           type: 'warning'
                        });
                     }else{
                        this_element.parent().parent().parent().parent().parent().remove();

                        // var element = $(this);
                        // var price = element.parent().parent().parent().parent().find('.price').val();
                        // var row_priority_amount = $(this).find(':selected').attr('data-price');
                        // var amount = 0;
                        // var tax = 5
                        // var priority_amount = 0;
                        // var row_total_with_tax = 0;
                        // var row_total_without_tax = 0;
                        // var row_tax = 0;
                        // if(price != '' && !isNaN(price)){
                        //    amount = price; 
                        // }
                        // if(row_priority_amount != '' && !isNaN(row_priority_amount)){
                        //    priority_amount = row_priority_amount;
                        // }

                        // row_total_without_tax = parseFloat(amount) + parseFloat(priority_amount);
                        // row_tax = ((parseFloat(tax) * parseFloat(row_total_without_tax))/100);
                        // row_total_with_tax = (parseFloat(row_tax) + parseFloat(row_total_without_tax))
                        // element.parent().parent().parent().parent().find('.row_total').val(row_total_with_tax);
                        // element.parent().parent().parent().parent().find('.row_tax').val(row_tax);

                        var sub_total = 0;
                        var tax_total = 0;
                        var priority_total = 0;
                        var grand_total = 0;

                        $('.price').each(function() {
                           var price = $(this).val();
                           if(price != '' && !isNaN(price)){
                              sub_total += (parseFloat(price));
                              // alert($(this).val());
                           }
                        });

                        $('.priority_amount').each(function() {
                           // var rprice = $(this).find(':selected').attr('data-price');
                           var rprice = $(this).val();
                           if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                              priority_total += (parseFloat(rprice));
                           }
                        });

                        // $('.row_tax').each(function() {
                        //    var price = $(this).val();
                        //    if(price != '' && !isNaN(price)){
                        //       tax_total += (parseFloat(price));
                        //    }
                        // });

                        $('.row_total').each(function() {
                           var price = $(this).val();
                           if(price != '' && !isNaN(price)){
                              grand_total += (parseFloat(price));
                           }
                        });

                        $("input[name=sub_total]").val(parseFloat(sub_total).toFixed(2));
                        $("input[name=tax_total]").val(parseFloat(tax_total).toFixed(2));
                        $("input[name=priority_total]").val(parseFloat(priority_total).toFixed(2));
                        $("input[name=grand_total]").val(parseFloat(grand_total).toFixed(2));

                        $(".sub_total").html('$'+parseFloat(sub_total).toFixed(2));
                        $(".tax_total").html('$'+parseFloat(tax_total).toFixed(2));
                        $(".priority_total").html('$'+parseFloat(priority_total).toFixed(2));
                        $(".grand_total").html('$'+parseFloat(grand_total).toFixed(2));
                     }
                  } else {
                     // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                     swal({
                         title: 'Cancelled!',
                         timer: 1000,
                         // text: 'This User has got ' + new_status + ' !',
                         text:"Cancelled",
                         type: 'error'
                     });
                  }
               });
            });

            // $(".add_more_file").on('click', function () {
            $(document).on('click','.add_more_file',function(){
               var row_value = $(this).parent().parent().find('[name="row_count[]"]').val();
               var desclength = $(this).parent().parent().parent().parent().parent().find('.row_attachment').length;
               // alert(desclength);
               if(desclength >= 1){
                  $(this).parent().parent().parent().parent().find('.delete_file').css('display','block');
                  // $('.delete_first_row_button').css('display','block');
               }
               var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                    '<label class="form-label">Enter Comments :</label>'+
                                    '<div data-repeater-item class="inner mb-3 row">'+
                                       '<div class="col-md-5 col-5">'+
                                          '<input type="text" class="inner form-control row_attachment" placeholder="Enter Description / Comments" name="attach_description'+row_value+'[]">'+
                                       '</div>'+
                                       '<div class="col-5 col-md-5">'+
                                          '<div class="form-group">'+
                                             '<div class="input-group">'+  
                                                '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload" name="attach_file'+row_value+'[]">'+
                                                '<span>it should be (pdf,doc,docx,zip,xls,xlsx,jpg,jpeg,png) and 2048 MB at maximum</span>'+
                                             '</div>'+
                                          '</div>'+
                                       '</div>'+
                                       '<div class="col-md-2 col-2">'+
                                          '<div class="d-grid">'+
                                             '<a href="javascript:void(0);" class="btn btn-warning delete_file">Delete</a>'+
                                          '</div>'+
                                       '</div>'+
                                    '</div>'+
                                 '</div>';
               $(this).parent().find(".line_item_attachment").append(file_content);
            });

            $(document).on('click','.delete_file',function(){
               var desclength = $(this).parent().parent().parent().parent().parent().find('.row_attachment').length;
               var this_element = $(this);
               // alert(desclength);
               swal({
                    title: "Are you sure?",
                    text: "You want to delete this file!",
                    type: "warning",
                    showCancelButton: true,
                    // confirmButtonColor: '#DD6B55',
                    confirmButtonText: 'Yes, I am sure!',
                    cancelButtonText: "No, cancel it!",
                    confirmButtonClass: 'btn btn-success',
                    cancelButtonClass: 'btn btn-danger',
                    closeOnConfirm: true,
                    closeOnCancel: false
                },
                function(isConfirm) {
                  if (isConfirm) {
                     if(desclength <= 1){
                        
                        swal({
                           title: 'Warning!',
                           timer: 5000,
                           html: true,
                           text: 'You cannot delete all the attchment line items, Atleast one line item should be available.',
                           type: 'warning'
                        });
                     }else{
                        var after_remove_desclength = this_element.parent().parent().parent().parent().parent().find('.row_attachment').length - 1;
                        // alert(after_remove_desclength);
                        if(after_remove_desclength <= 1){
                           this_element.parent().parent().parent().parent().parent().find('.delete_file').css('display','none');
                        }
                        this_element.parent().parent().parent().parent().remove();
                        // if(after_remove_desclength <= 2){
                        // }
                     }
                  } else {
                     // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                     swal({
                         title: 'Cancelled!',
                         timer: 1000,
                         // text: 'This User has got ' + new_status + ' !',
                         text:"Cancelled",
                         type: 'error'
                     });
                  }
               });
            });
         });
      </script>
      
   </body>
</html>