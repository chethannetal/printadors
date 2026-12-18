<!doctype html>
<html lang="en">
   <head>
      <meta charset="utf-8" />
      <title>Customers | Printadors</title>
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta content="Printadors - One Stop solutions for all your Needs!" name="description" />
      <meta content="Printadors" name="author" />
      <!-- App favicon -->
      <!-- DataTables -->
      <link href="<?php echo base_url(); ?>assets/minible/libs/datatables.net-bs4/css/dataTables.bootstrap4.min.css" rel="stylesheet" type="text/css" />
      <link href="<?php echo base_url(); ?>assets/minible/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
      <!-- Responsive datatable examples -->
      <link href="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive-bs4/css/responsive.bootstrap4.min.css" rel="stylesheet" type="text/css" />
      <link href="<?php echo base_url(); ?>assets/minible/libs/select2/css/select2.min.css" rel="stylesheet" type="text/css" />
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
                  <!-- end page title -->
                  <div class="row">
                     <div class="col-lg-12">
                        <div class="card">
                           <div class="card-body">
                              <div class="row">
                                 <div class="col-12">
                                    <div class="card">
                                       <div class="card-body">
                                          <h4 class="card-title mb-4">Example</h4>
                                          <form class="repeater" action="<?php echo base_url(); ?>customer/manage_order" enctype="multipart/form-data">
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
                                                <div class="col-lg-6">
                                                   <div>
                                                      <label for="star_value-field" class="form-label">Project Title</label>
                                                      <input type="text" id="star_value-field" class="form-control" placeholder="Enter Project Title" required="">
                                                   </div>
                                                </div>
                                                <div class="col-lg-6">
                                                   <label for="star_value-field" class="form-label">Select Due Date</label>
                                                   <div class="input-group" id="datepicker1">
                                                      <input type="text" class="form-control" placeholder="M DD, yyyy"
                                                         data-date-format="M DD, yyyy" data-date-container='#datepicker1' data-provide="datepicker">
                                                      <span class="input-group-text"><i class="fa fa-calendar"></i></span>
                                                   </div>
                                                </div>
                                             </div>
                                             <div data-repeater-list="group-a" class="row line_item">
                                                <div data-repeater-item class="row line_item_details">
                                                   <hr>
                                                   <div class="row g-3">
                                                      <div class="row">
                                                         <div class="col-lg-3">
                                                            <div class="mb-3">
                                                               <label class="form-label" class="control-label">Category</label>
                                                               <select class="form-control select2">
                                                                  <option>Select Category</option>
                                                                  <option value="EL">Apparels</option>
                                                                  <option value="FA">Brand Promotion</option>
                                                               </select>
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="mb-3">
                                                               <label class="form-label" class="control-label">Sub Category</label>
                                                               <select class="form-control select2">
                                                                  <option>Select Sub Category</option>
                                                                  <option value="EL">T-shirt</option>
                                                                  <option value="FA">Caps</option>
                                                                  <option value="FI">Hoodies</option>
                                                               </select>
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-3">
                                                            <div class="mb-3">
                                                               <label class="form-label" class="control-label">Medium</label>
                                                               <select class="form-control select2">
                                                                  <option>Select Sub Category</option>
                                                                  <option value="EL">T-shirt</option>
                                                                  <option value="FA">Caps</option>
                                                                  <option value="FI">Hoodies</option>
                                                               </select>
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-1">
                                                            <div>
                                                               <label for="owner-field" class="form-label">Width</label>
                                                               <input type="text" id="owner-field" class="form-control" placeholder="Enter Width" required="">
                                                            </div>
                                                         </div>
                                                         <div class="col-lg-1">
                                                            <div>
                                                               <label for="owner-field" class="form-label">Height</label>
                                                               <input type="text" id="owner-field" class="form-control" placeholder="Enter Height" required="">
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div class="row">
                                                         <div class="col-lg-3 ">
                                                            <label class="form-label d-block mb-3">Sizes in :</label>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="formRadios" id="formRadios1" checked>
                                                               <label class="form-check-label" for="formRadios1">
                                                               Inches
                                                               </label>
                                                            </div>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="formRadios" id="formRadios2" checked>
                                                               <label class="form-check-label" for="formRadios1">
                                                               mm
                                                               </label>
                                                            </div>
                                                            <div class="custom-radio form-check form-check-inline">
                                                               <input class="form-check-input" type="radio" name="formRadios" id="formRadios2" checked>
                                                               <label class="form-check-label" for="formRadios1">
                                                               feet
                                                               </label>
                                                            </div>
                                                         </div>
                                                         
                                                      </div>
                                                      <div class="row pt-3">
                                                         <div class="col-lg-12">
                                                            <div class="card">
                                                               <div class="card-body">
                                                                  <h4 class="card-title">Enter Project Description</h4>
                                                                  <p class="card-title-desc">Please help our designer by providing any specific details such as design, colors, fonts and more</p>
                                                                  <div id="classic-editor"></div>
                                                               </div>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <div data-repeater-list="outer-group" class="outer">
                                                         <h5 class="font-size-14 mb-4"><i class="fa fa-arrow-right text-primary me-1"></i> Upload Files </h5>
                                                         <div class="outer">
                                                            <div class="line_item_attachment mb-4">
                                                               <div class="inner form-group line_item_attachment_details">
                                                                  <label class="form-label">Enter Comments :</label>
                                                                  <div data-repeater-item class="inner mb-3 row">
                                                                     <div class="col-md-5 col-5">
                                                                        <input type="text" class="inner form-control" placeholder="Enter Description / Comments"/>
                                                                     </div>
                                                                     <div class="col-3 col-md-3">
                                                                        <div class="form-group">
                                                                           <div class="input-group">  
                                                                              <input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload">
                                                                           </div>
                                                                        </div>
                                                                     </div>
                                                                     <div class="col-md-2 col-2">
                                                                        <div class="d-grid">
                                                                           <a href="javascript:void(0);" class="btn btn-warning ">Delete</a>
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
                                                               <a href="javascript:void(0);" class="btn btn-danger delete_line_item">Delete Line Item</a>
                                                            </div>
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
                                                
                                             </div>
                                             <div class="row pt-3">
                                                <div class="col-lg-10">
                                                   <a href="javascript:void(0);" class="btn btn-success add_new_line_item"><i class="fa fa-plus me-1"></i>Add More Line Items</a> 
                                                </div>
                                             </div>
                                             
                                             <div class="card mt-3">
                                               <div class="card-header mt-3">
                                                  <h6 class="card-title fw-semibold mb-0">Please select required output file format</h6>
                                                </div>
                                                <div class="card-body">
                                                   <div class="row approval_data" style="display: block;">
                                                      <div class="col-lg-6">
                                                         <div class="vstack gap-2">
                                                            <div class="form-check">
                                                               <input class="form-check-input" type="checkbox" id="formCheck1" checked>
                                                               <label class="form-check-label" for="formCheck1">
                                                                  PDF
                                                               </label>
                                                            </div>
                                                            <div class="form-check">
                                                               <input class="form-check-input" type="checkbox" id="formCheck2" checked>
                                                               <label class="form-check-label" for="formCheck2">
                                                                  EPS / AI 
                                                               </label>
                                                            </div>
                                                            <div class="form-check">
                                                                <input class="form-check-input" type="checkbox" id="formCheck2" >
                                                               <label class="form-check-label" for="formCheck2">
                                                                  PNG
                                                               </label>
                                                            </div>
                                                         </div> 
                                                      </div>
                                                   </div>
                                                </div>
                                             </div>
                                             <div class="card">
                                                <div class="card-header mt-3">
                                                   <h6 class="card-title fw-semibold mb-0">Does this order required design approval?</h6>
                                                </div>
                                                <div class="card-body">
                                                   <div class="row approval_data" style="display: block;">
                                                      <div class="form-check mb-2">
                                                         <input class="form-check-input customer_myself" type="radio" name="flexRadioDefault" id="flexRadioDefault1" value="myself" checked>
                                                         <label class="form-check-label" for="flexRadioDefault1">
                                                            Myself
                                                         </label>
                                                      </div>
                                                      <div class="form-check  mb-2" >
                                                         <input class="form-check-input customer_myself" type="radio" name="flexRadioDefault" id="flexRadioDefault2"  value="customer">
                                                         <label class="form-check-label" for="flexRadioDefault2">
                                                            Customer
                                                         </label>
                                                      </div>
                                                      <div class="col-lg-12 customer_data">
                                                         <div class="mb-3">
                                                            <label class="form-label" for="manufacturer-brand-input">Customer Email</label>
                                                            <input type="text" class="form-control" id="manufacturer-brand-input" placeholder="email">
                                                         </div>
                                                      </div>
                                                      <div class="col-lg-12 customer_data">
                                                         <div class="mb-3">
                                                            <label class="form-label" for="manufacturer-brand-input">Customer Phone</label>
                                                            <input type="text" class="form-control" id="manufacturer-brand-input" placeholder="phone">
                                                         </div>
                                                      </div>
                                                   </div>
                                                </div>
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
      <script src="<?php echo base_url(); ?>assets/minible/libs/select2/js/select2.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap-datepicker/js/bootstrap-datepicker.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/%40chenfengyuan/datepicker/datepicker.min.js"></script>
      <!-- datepicker js -->
      <script src="<?php echo base_url(); ?>assets/minible/libs/flatpickr/flatpickr.min.js"></script>
      <!-- init js -->
      <script src="<?php echo base_url(); ?>assets/minible/js/pages/form-advanced.init.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/%40ckeditor/ckeditor5-build-classic/build/ckeditor.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/libs/jquery.repeater/jquery.repeater.min.js"></script>
      <script src="<?php echo base_url(); ?>assets/minible/js/pages/form-repeater.int.js"></script> 
      <!-- init js -->
      <script src="<?php echo base_url(); ?>assets/minible/js/pages/form-editor.init.js"></script>
      <!-- App js -->
      <script src="<?php echo base_url(); ?>assets/minible/js/app.js"></script>
      <script type="text/javascript">
         ClassicEditor
         .create( document.querySelector( '#classic-editor' ) )
         .catch( error => {
             console.error( error );
         });
         $(document).ready(function () {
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
                  $('.customer_data').css('display','none');
               }else{
                  $('.customer_data').css('display','block');
               }
            });

            $(".add_new_line_item").on('click', function () {
               var line_item_content = '<div data-repeater-item class="row line_item_details">'+
                                          '<hr>'+
                                          '<div class="row g-3">'+
                                             '<div class="row">'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3">'+
                                                      '<label class="form-label" class="control-label">Category</label>'+
                                                      '<select class="form-control select2">'+
                                                         '<option>Select Category</option>'+
                                                         '<option value="EL">Apparels</option>'+
                                                         '<option value="FA">Brand Promotion</option>'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3">'+
                                                      '<label class="form-label" class="control-label">Sub Category</label>'+
                                                      '<select class="form-control select2">'+
                                                         '<option>Select Sub Category</option>'+
                                                         '<option value="EL">T-shirt</option>'+
                                                         '<option value="FA">Caps</option>'+
                                                         '<option value="FI">Hoodies</option>'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-3">'+
                                                   '<div class="mb-3">'+
                                                      '<label class="form-label" class="control-label">Medium</label>'+
                                                      '<select class="form-control select2">'+
                                                         '<option>Select Sub Category</option>'+
                                                         '<option value="EL">T-shirt</option>'+
                                                         '<option value="FA">Caps</option>'+
                                                         '<option value="FI">Hoodies</option>'+
                                                      '</select>'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-1">'+
                                                   '<div>'+
                                                      '<label for="owner-field" class="form-label">Width</label>'+
                                                      '<input type="text" id="owner-field" class="form-control" placeholder="Enter Width" required="">'+
                                                   '</div>'+
                                                '</div>'+
                                                '<div class="col-lg-1">'+
                                                   '<div>'+
                                                      '<label for="owner-field" class="form-label">Height</label>'+
                                                      '<input type="text" id="owner-field" class="form-control" placeholder="Enter Height" required="">'+
                                                   '</div>'+
                                                '</div>'+
                                             '</div>'+
                                             '<div class="row">'+
                                                '<div class="col-lg-3 ">'+
                                                   '<label class="form-label d-block mb-3">Sizes in :</label>'+
                                                   '<div class="custom-radio form-check form-check-inline">'+
                                                      '<input class="form-check-input" type="radio" name="formRadios" id="formRadios1" checked>'+
                                                      '<label class="form-check-label" for="formRadios1">'+
                                                         'Inches'+
                                                      '</label>'+
                                                   '</div>'+
                                                   '<div class="custom-radio form-check form-check-inline">'+
                                                      '<input class="form-check-input" type="radio" name="formRadios" id="formRadios2" checked>'+
                                                      '<label class="form-check-label" for="formRadios1">'+
                                                         'mm'+
                                                      '</label>'+
                                                   '</div>'+
                                                   '<div class="custom-radio form-check form-check-inline">'+
                                                      '<input class="form-check-input" type="radio" name="formRadios" id="formRadios2" checked>'+
                                                      '<label class="form-check-label" for="formRadios1">'+
                                                         'feet'+
                                                      '</label>'+
                                                   '</div>'+
                                                '</div>'+
                                                
                                             '</div>'+
                                             '<div class="row pt-3">'+
                                                '<div class="col-lg-12">'+
                                                   '<div class="card">'+
                                                      '<div class="card-body">'+
                                                         '<h4 class="card-title">Enter Project Description</h4>'+
                                                         '<p class="card-title-desc">Please help our designer by providing any specific details such as design, colors, fonts and more</p>'+
                                                         '<div id="classic-editor"></div>'+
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
                                                         '<div data-repeater-item class="inner mb-3 row">'+
                                                            '<div class="col-md-5 col-5">'+
                                                               '<input type="text" class="inner form-control" placeholder="Enter Description / Comments"/>'+
                                                            '</div>'+
                                                            '<div class="col-3 col-md-3">'+
                                                               '<div class="form-group">'+
                                                                  '<div class="input-group">'+  
                                                                     '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload">'+
                                                                  '</div>'+
                                                               '</div>'+
                                                            '</div>'+
                                                            '<div class="col-md-2 col-2">'+
                                                               '<div class="d-grid">'+
                                                                  '<a href="javascript:void(0);" class="btn btn-warning ">Delete</a>'+
                                                               '</div>'+
                                                            '</div>'+
                                                         '</div>'+
                                                      '</div>'+
                                                   '</div>'+
                                                   '<a href="javascript:void(0);" class="btn btn-primary add_more_file">Add More file</a>'+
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
                                          '</div>'+
                                       '</div>';
               $(".line_item").append(line_item_content);
               return false;
            });
            
            $(document).on('click','.delete_line_item',function(){
            // $(".delete_line_item").on('click', function () {
               $(this).parent().parent().parent().parent().parent().remove();
            });

            // $(".add_more_file").on('click', function () {
            $(document).on('click','.add_more_file',function(){
               var this_element = $(this);
               var file_content = '<div class="inner form-group line_item_attachment_details">'+
                                       '<label class="form-label">Enter Comments :</label>'+
                                       '<div data-repeater-item class="inner mb-3 row">'+
                                          '<div class="col-md-5 col-5">'+
                                             '<input type="text" class="inner form-control" placeholder="Enter Description / Comments"/>'+
                                          '</div>'+
                                          '<div class="col-3 col-md-3">'+
                                             '<div class="form-group">'+
                                                '<div class="input-group">'+  
                                                   '<input type="file" class="form-control" id="inputGroupFile03" aria-describedby="inputGroupFileAddon03" aria-label="Upload">'+
                                                '</div>'+
                                             '</div>'+
                                          '</div>'+
                                          '<div class="col-md-2 col-2">'+
                                             '<div class="d-grid">'+
                                                '<a href="javascript:void(0);" class="btn btn-warning ">Delete</a>'+
                                             '</div>'+
                                          '</div>'+
                                       '</div>'+
                                    '</div>';
               this_element.parent().find(".line_item_attachment").append(file_content);
            });
         });
      </script>
      
   </body>
</html>