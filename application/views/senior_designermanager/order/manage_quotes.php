<!doctype html>
<html lang="en">
   <head>
      <?php
        $data['title'] = 'Senior Designer Manager :: Pay as you go Quote Details | Printadors';
        $this->load->view('senior_designermanager/includes/head',$data);
      ?>
      <style type="text/css">
         .desc{
         background-color: #f0edeb;
         margin-top: 5%;
         margin-left:0;
         margin-right:50px;
         margin-bottom: 4%;
         }
         .card-header {   
        background-color: rgb(221 224 239 / 92%);
        }
      </style>
   </head>
   <body>
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
      <!-- <body data-layout="horizontal" data-topbar="colored"> -->
      <!-- Begin page -->
      <div id="layout-wrapper">
         <?php
            $this->load->view('senior_designermanager/includes/header');
         ?>
         <!-- ========== Left Sidebar Start ========== -->
         <?php
            $data['page'] = 'pending_quotes';
            $this->load->view('senior_designermanager/includes/sidebar',$data);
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
                           <h4 class="mb-0">Quotation Details</h4>
                           <div class="page-title-right">
                              <ol class="breadcrumb m-0">
                                 <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                 <li class="breadcrumb-item active">Quotation Details</li>
                              </ol>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- end page title -->
                  <div class="d-xl-flex">
                     <div class="w-100">
                        <!-- <div class="d-xl-flex"> -->
                           <?php
                              if(isset($temporary_order_data->quote_status) && !empty($temporary_order_data->quote_status) && ($temporary_order_data->quote_status == 'declined')){
                           
                                 echo '<p style="color: #fff;font-weight: 500;font-size: 18px;border-radius: 9px;padding: 15px 20px;background-color: #121212;">Declined Reason : '.$temporary_order_data->declined_reason.'</p>';
                           
                              }
                           ?>
                           <form  action="" method="get">
                              <div class="w-100">
                                 <div class="card">
                                 <?php 
                                    if(isset($temporary_order_details_data) && !empty($temporary_order_details_data)){
                                       $row = 1;
                                       foreach($temporary_order_details_data as $list){
                                 ?>
                                          <div class="col-12">
                                             <div class="card-header">
                                                <h6 class="card-title fw-semibold mb-0">Line Item <?php echo $row; ?> : Quote Details - <?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : '') ;?></h6>
                                             </div>
                                             <div class="card-body" style="font-size: 12pt;">
                                                <div class="row">
                                                   <div class="col-md-6">
                                                      <div class="table-responsive table-card">
                                                         <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                               <?php
                                                                  $category_details = ($list->category) ? $this->CommonModel->get_category_details($list->category) : '';
                                                              ?>
                                                               <tr>
                                                                  <td class="fw-medium">Category</td>
                                                                  <td id="t-client"><?php echo ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : ''); ?></td>
                                                               </tr>
                                                               <tr>
                                                                  <td class="fw-medium">Output File</td>
                                                                  <td id="t-client">
                                                                     <?php
                                                                        $selected_output_file  = (isset($list->output_file) && !empty($list->output_file)) ? (explode(', ', $list->output_file)) : '';
                                                                        if($selected_output_file){
                                                                           foreach ($selected_output_file as $key => $value) {
                                                                              echo ((isset($value) && !empty($value)) ? strtoupper($this->CommonModel->get_data_name_by_id($value)).', ' : '');
                                                                           }
                                                                        }
                                                                     ?> 
                                                                  </td>
                                                               </tr>
                                                               <tr>
                                                                  <td class="fw-medium">Rush Order</td>
                                                                  <td id="t-client"><?php echo ((isset($list->is_rush_order) && !empty($list->is_rush_order && ($list->is_rush_order == 1))) ? '<b style="color: red">Yes</b>' : '<b>No</b>'); ?></td>
                                                               </tr>
                                                               <tr>
                                                                  <td class="fw-medium">Create Date</td>
                                                                  <td id="t-client"><?php echo (isset($temporary_order_data->date_added) && !empty($temporary_order_data->date_added)) ? date("m-d-Y", strtotime($temporary_order_data->date_added)) : ''; ?></td>
                                                               </tr>
                                                            </tbody>
                                                         </table>
                                                      </div>
                                                   </div>
                                                   <div class="col-md-6">
                                                      <div class="table-responsive table-card">
                                                         <table class="table table-borderless align-middle mb-0">
                                                            <tbody>
                                                               <?php
                                                                  $sub_category_details = ($list->sub_category) ? $this->CommonModel->get_sub_category_details($list->sub_category) : '';
                                                               ?>
                                                               <tr>
                                                                  <td class="fw-medium">Sub Category</td>
                                                                  <td><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></td>
                                                               </tr>
                                                               <?php 
                                                                  if(isset($list->sizes) && !empty($list->sizes)){
                                                               ?>
                                                                     <tr>
                                                                        <td class="fw-medium">Dimensions(W X H) in <?php echo ((isset($list->sizes) && !empty($list->sizes)) ? $list->sizes : ''); ?></td>
                                                                        <td><span id="t-no"><?php echo ((isset($list->width) && !empty($list->width)) ? $list->width : ''); ?> X <?php echo ((isset($list->height) && !empty($list->height)) ? $list->height : ''); ?> in <?php echo ((isset($list->sizes) && !empty($list->sizes)) ? '<b>'.$list->sizes.'</b>' : ''); ?></span> </td>
                                                                     </tr>
                                                               <?php 
                                                                  }
                                                               ?>
                                                               <?php 
                                                                  if(isset($list->style) && !empty($list->style)){
                                                               ?>
                                                                     <tr>
                                                                        <td class="fw-medium">Style</td>
                                                                        <td id="t-client"><?php echo ((isset($list->style) && !empty($list->style)) ? $this->CommonModel->get_data_name_by_id($list->style) : ''); ?></td>
                                                                     </tr>
                                                               <?php 
                                                                  }
                                                               ?>
                                                               <?php 
                                                                  if(isset($list->medium) && !empty($list->medium)){
                                                               ?>
                                                                     <tr>
                                                                        <td class="fw-medium">Medium</td>
                                                                        <td id="t-client"><?php echo ((isset($list->medium) && !empty($list->medium)) ? $this->CommonModel->get_data_name_by_id($list->medium) : ''); ?></td>
                                                                     </tr>
                                                               <?php 
                                                                  }
                                                               ?>
                                                               <?php 
                                                                  if(isset($list->orientation) && !empty($list->orientation)){
                                                               ?>
                                                                     <tr>
                                                                        <td class="fw-medium">Orientation</td>
                                                                        <td id="t-client"><?php echo ((isset($list->orientation) && !empty($list->orientation)) ? $this->CommonModel->get_data_name_by_id($list->orientation) : ''); ?></td>
                                                                     </tr>
                                                               <?php 
                                                                  }
                                                               ?>
                                                            </tbody>
                                                         </table>
                                                      </div>
                                                   </div>
                                                </div>
                                                <h6 class="text-uppercase mb-3 mt-4">Quote Discripation</h6>
                                                <p class="text-muted" ><?php echo ((isset($list->description) && !empty($list->description)) ? $list->description : ''); ?> 
                                                </p>
                                             </div>
                                             <?php 
                                                $temp_order_attachment = ($list->id) ?$this->CommonModel->get_order_temporary_attachment($list->id) : '';
                                                if($temp_order_attachment){
                                             ?>
                                                   <div class="card-body" style="font-size: 12pt;">
                                                      <div class="table-responsive table-card">
                                                         <table class="table table-nowrap align-middle table-borderless mb-0">
                                                            <thead class="table-light text-muted">
                                                               <tr>
                                                                  <th scope="col">Sample Images</th>
                                                                  <th scope="col">Comments</th>
                                                               </tr>
                                                            </thead>
                                                            <tbody>
                                                            <?php 
                                                               foreach($temp_order_attachment as $att){
                                                            ?>
                                                                  <tr>
                                                                     <td>
                                                                        <?php
                                                                           if(!empty($att->path)){
                                                                              $file_name = $att->path;
                                                                              $extension = pathinfo($file_name, PATHINFO_EXTENSION);
                                                                              // echo $extension;
                                                                              $get_dropbox_data = $this->CommonModel->create_shared_link($att->path);
                                                                              if(isset($get_dropbox_data['view_url']) && !empty($get_dropbox_data['view_url'])){
                                                                                 if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                    <div class="card" style="max-width: 120px; ">
                                                                                       <img src="<?php echo $get_dropbox_data['view_url']; ?>" class="card-img-top show-img" alt="" style="display: block; max-width: 100%;" data-path="<?php echo $get_dropbox_data['view_url']; ?>"/>
                                                                                       <div class="card-body text-center" style="padding: 8px;" >
                                                                                  
                                                                                          <?php 
                                                                                             if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                                          ?>
                                                                                                <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                          <?php 
                                                                                             }
                                                                                          ?>
                                                                                       </div>
                                                                                    </div>
                                                                        <?php
                                                                                 }else{
                                                                        ?>
                                                                                    <div class="card" style="max-width: 120px; ">
                                                                                       <img src="<?php echo base_url(); ?>assets/file.png" class="card-img-top" alt="" style="display: block; max-width: 100%;" />
                                                                                       <div class="card-body text-center" style="padding: 8px;" >
                                                                                  
                                                                                       <?php 
                                                                                          if(isset($get_dropbox_data['download_url']) && !empty($get_dropbox_data['download_url'])){
                                                                                       ?>
                                                                                             <a href="<?php echo $get_dropbox_data['download_url'];?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                       <?php 
                                                                                          }
                                                                                       ?>
                                                                                       </div>
                                                                                    </div>
                                                                        <?php
                                                                                 }
                                                                              }else{
                                                                                 if($extension == 'png' || $extension == 'jpg' || $extension == 'jpeg' || $extension == 'jfif' || $extension == 'PNG' || $extension == 'JPG' || $extension == 'JPEG' || $extension == 'JFIF'){
                                                                        ?>
                                                                                    <div class="card" style="max-width: 120px; ">
                                                                                       <img src="<?php echo base_url().$att->path; ?>" class="card-img-top show-img" alt="" style="display: block; max-width: 100%;" data-path="<?php echo base_url().$att->path; ?>"/>
                                                                                       <div class="card-body text-center" style="padding: 8px;" >
                                                                                          <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($att->path);?>&file=<?php echo base64_encode($att->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                       </div>
                                                                                    </div>
                                                                        <?php
                                                                                 }else{
                                                                        ?>
                                                                                    <div class="card" style="max-width: 120px; ">
                                                                                       <img src="<?php echo base_url(); ?>assets/file.png" class="card-img-top" alt="" style="display: block; max-width: 100%;" />
                                                                                       <div class="card-body text-center" style="padding: 8px;" >
                                                                                          <a href="<?php echo base_url(); ?>welcome/download_imported_data?name=<?php echo basename($att->path);?>&file=<?php echo base64_encode($att->path) ;?>" class="btn btn-sm btn-light"> <i class="fa fa-download"> </i> Download</a>
                                                                                       </div>
                                                                                    </div>
                                                                        <?php
                                                                                 }
                                                                              }
                                                                           }else{
                                                                              echo "NO IMAGE / No ATTACHMENT";
                                                                           }
                                                                        ?>
                                                                     </td>
                                                                     <td><?php echo ((isset($att->description) && !empty($att->description)) ? $att->description : 'Not Added'); ?></td>
                                                                  </tr>
                                                            <?php 
                                                               }
                                                            ?>
                                                            </tbody>
                                                         </table>
                                                      </div>
                                                   </div>
                                             <?php 
                                                }
                                             ?>
                                          </div>
                                 <?php
                                          $row++;
                                       }
                                    }
                                 ?>
                                 </div>
                                 <!-- end card -->
                              </div>
                           </form>
                           <!-- end w-100 -->
                        <!-- </div> -->
                     </div>
                     <div class="card filemanager-sidebar ms-lg-3 ">
                        <div class="card-body ">
                           <div class="d-flex flex-column h-100 ">
                              <div class="mb-4 ">
                                 <h5 class="font-size-16 me-3 mb-0">Payment Details: </h5>
                                 <div class="text-center">
                                    <div id="overview" data-colors='["--bs-success", "--bs-danger","--bs-info","--bs-primary", "--bs-warning"]' class="apex-chart"></div>
                                 </div>
                                 <div class="mt-4">
                                    <div class="pb-2 mb-2">
                                       <div class="bg-light rounded d-flex flex-column">
                                          <div class="p-2">
                                             <form class="validate_fields" method="POST" action="<?php echo base_url(); ?>seniordesignermanager/manage_quotes">
                                                <input type="hidden" name="order_temporary_id" value="<?php echo ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : '') ;?>">
                                             <?php 
                                                $rush_ord_amt_total = 0;
                                                if(isset($temporary_order_details_data) && !empty($temporary_order_details_data)){
                                                   $row = 1;
                                                   foreach($temporary_order_details_data as $list){
                                             ?>
                                                   <div <?php echo ((isset($temporary_order_data->quote_status) && !empty($temporary_order_data->quote_status) && (($temporary_order_data->quote_status == 'updated') || ($temporary_order_data->quote_status == 'declined'))) ? 'style="pointer-events: none"': '') ?>>
                                                      <input type="hidden" name="order_details_temporary_id[]" value="<?php echo ((isset($list->id) && !empty($list->id)) ? $list->id : '') ;?>">
                                                      <div class="p-2 ml-3">
                                                         <h5><u>Line Item #<?php echo $row; ?></u></h5>
                                                      </div>
                                                      <?php
                                                         $sub_category_details = ($list->sub_category) ? $this->CommonModel->get_sub_category_details($list->sub_category) : '';
                                                      ?>
                                                      <div class="row mb-2">
                                                         <label for="horizontal-Fullname-input" class="col-sm-6 col-form-label"><?php echo ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : ''); ?></label>
                                                         <div class="col-sm-6">
                                                            <div class="input-group form-group">
                                                               <div class="input-group-text" style="background: #ebebeb;">$</div>
                                                               <input type="text" class="form-control row_price" name="price[]" value="<?php echo ((isset($list->price) && !empty($list->price) && ($list->price != '0.00')) ? $list->price : '') ;?>">
                                                            </div>
                                                         </div>
                                                      </div>
                                             
                                                      <div class="row mb-2">
                                                         <label for="horizontal-Fullname-input" class="col-sm-6 col-form-label">Rush Order</label>
                                                         <div class="col-sm-6">
                                                            <div class="input-group">
                                                               <div class="input-group-text" style="background: #ebebeb;">$</div>
                                                               <input type="text" class="form-control row_rush_amt" name="rush_order[]" value="<?php echo ((isset($list->is_rush_order) && !empty($list->is_rush_order && ($list->is_rush_order == 1))) ? $this->aauth->get_system_var('rush_order_amount') : 0); ?>" readonly>
                                                            </div>
                                                         </div>
                                                      </div>
                                                      <input type="hidden" name="row_total[]" class="row_total" value="<?php echo ((isset($list->total) && !empty($list->total)) ? $list->total : '') ;?>">
                                                   </div>
                                             <?php 
                                                      
                                                      $rush_ord_amt = ((isset($list->is_rush_order) && !empty($list->is_rush_order && ($list->is_rush_order == 1))) ? $this->aauth->get_system_var('rush_order_amount') : 0);
                                                      $rush_ord_amt_total += $rush_ord_amt;
                                                      $row++;
                                                   }
                                                }
                                             ?>
                                                <div class="border-top px-4 mx-3">
                                                </div>
                                                <div class="border-top px-4 mx-3"></div>
                                                <div class="p-2 d-flex pt-3">
                                                   <div class="col-8">Total Amt</div>
                                                   <div class="ml-auto"><b class="sub_total_html">$<?php echo ((isset($temporary_order_data->sub_total) && !empty($temporary_order_data->sub_total)) ? $temporary_order_data->sub_total : 0) ;?></b></div>
                                                   <input type="hidden" name="sub_total" class="sub_total" value="<?php echo ((isset($temporary_order_data->sub_total) && !empty($temporary_order_data->sub_total)) ? $temporary_order_data->sub_total :0) ;?>">
                                                </div>
                                                <div class="p-2 d-flex">
                                                   <div class="col-8">Total Rush Order Amt</div>
                                                   <div class="ml-auto"><b class="rush_ord_total_html">$<?php echo ((isset($temporary_order_data->priority_total) && !empty($temporary_order_data->priority_total)) ? $temporary_order_data->priority_total : $rush_ord_amt_total) ;?></b></div>
                                                   <input type="hidden" name="rush_order_total" class="rush_order_total" value="<?php echo ((isset($temporary_order_data->priority_total) && !empty($temporary_order_data->priority_total)) ? $temporary_order_data->priority_total : $rush_ord_amt_total) ;?>">
                                                </div>
                                                <div class="border-top px-4 mx-3"></div>
                                                <div class="p-2 d-flex pt-3 mb-4 mt-4">
                                                   <div class="col-8"><b>Grand Total</b></div>
                                                   <div class="ml-auto"><b class="green grand_total_html">$<?php echo ((isset($temporary_order_data->grand_total) && !empty($temporary_order_data->grand_total)) ? $temporary_order_data->grand_total : $rush_ord_amt_total) ;?></b></div>
                                                   <input type="hidden" name="grand_total" class="grand_total" value="<?php echo ((isset($temporary_order_data->grand_total) && !empty($temporary_order_data->grand_total)) ? $temporary_order_data->grand_total : $rush_ord_amt_total) ;?>">
                                                </div>
                                                <?php 
                                                   if(isset($temporary_order_data->quote_status) && !empty($temporary_order_data->quote_status) && (($temporary_order_data->quote_status == 'updated') || ($temporary_order_data->quote_status == 'declined'))){

                                                   }else{
                                                ?>
                                                      <button type="submit" class="card-footerr text-center" style="padding: var(--bs-card-cap-padding-y) var(--bs-card-cap-padding-x);color: var(--bs-card-cap-color);background-color: var(--bs-card-cap-bg);">
                                                         <!-- <div class=""> -->
                                                            Send Quotation &#8594;
                                                         <!-- </div> -->
                                                      </button>
                                                <?php 
                                                   }
                                                ?>
                                             </form>
                                          </div>
                                       </div>
                                    </div>
                                    <!-- <div class="py-2 mb-2">
                                       <a href="javascript: void(0);" class="text-body">
                                           <div class="d-flex align-items-center">
                                             
                                               <div class="overflow-hidden me-auto">
                                                   <h5 class="font-size-15 text-truncate mb-1">Others</h5>
                                                   <p class="text-muted text-truncate mb-0">20 Files</p>
                                               </div>
                                               <div class="ms-2">
                                                   <p class="text-muted font-size-14">1.4 GB</p>
                                               </div>
                                           </div>
                                       </a>
                                       </div> -->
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
            <?php
	            $this->load->view('senior_designermanager/includes/footer');
	        ?>
         </div>
         <!-- end main content-->
      </div>
      <div  id="my-modal" class=" modal fade" aria-labelledby="my-modalLabel" aria-hidden="true" tabindex="-1" role="dialog">
            <div class="modal-dialog" data-dismiss="modal">
                <div class="modal-content"  >              
                    <div class="modal-body" id="aapendimg">
                      
                      
                    </div> 
                </div>
            </div>
        </div>
      <!-- END layout-wrapper -->
      <!-- Right bar overlay-->
      <?php
        $this->load->view('senior_designermanager/includes/foot');
      ?>
      <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>
      <script type="text/javascript">
            $(".show-img").click(function() {
                var path = $(this).data('path');
                // alert(path.....     
                var image_model = '<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button><img src="'+path+'" class="img-responsive" style="width: 100%;">';
                // alert(image_model);
                $("#aapendimg").html(image_model);
                $('#my-modal').modal('show');
            });
        </script>
      <script type="text/javascript">
         $('.validate_fields').bootstrapValidator({
            message: 'This value is not valid',

            fields: {

               'price[]': {
                  validators: {
                     notEmpty: {
                        message: 'This is a required field'
                     },
                  }
               },
            }
         });
         $( document ).on( "focusout ", ".row_price", function(e){
            var element = $(this);
            var sub_total = 0;
            var rush_order_total = 0;
            var grand_total = 0;
            var amount = 0;
            var rush_order_amount = 0;
            var row_total = 0;
            var this_amount = $(this).val();
            if(this_amount != '' && !isNaN(this_amount)){
               amount = this_amount; 
            }
            var row_rush_amt = $(this).parent().parent().parent().parent().find('.row_rush_amt').val();
            if(row_rush_amt != '' && !isNaN(row_rush_amt)){
               rush_order_amount = row_rush_amt; 
            }
            row_total = parseFloat(amount) + parseFloat(rush_order_amount);
            $(this).parent().parent().parent().parent().find('.row_total').val(row_total);

            $('.row_price').each(function() {
               var price = $(this).val();
               if(price != '' && !isNaN(price)){
                  sub_total += (parseFloat(price));
                  // alert($(this).val());
               }
            });

            $('.row_rush_amt').each(function() {
               // var rprice = $(this).find(':selected').attr('data-price');
               var rprice = $(this).val();
               if(rprice != '' && !isNaN(rprice) && (rprice != 'undefined')){
                  rush_order_total += (parseFloat(rprice));
               }
            });

            $('.row_total').each(function() {
               var price = $(this).val();
               if(price != '' && !isNaN(price)){
                  grand_total += (parseFloat(price));
               }
            });

            $(".sub_total_html").html('$'+parseFloat(sub_total).toFixed(2));
            $(".rush_ord_total_html").html('$'+parseFloat(rush_order_total).toFixed(2));
            $(".grand_total_html").html('$'+parseFloat(grand_total).toFixed(2));

            $(".sub_total").val(parseFloat(sub_total).toFixed(2));
            $(".rush_order_total").val(parseFloat(rush_order_total).toFixed(2));
            $(".grand_total").val(parseFloat(grand_total).toFixed(2));
         });
      </script>
   </body>
</html>