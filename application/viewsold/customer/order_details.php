<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Customer :: Order Details | Printadors';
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
                $data['page'] = 'orders';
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
                                    <h4 class="mb-0">Orders List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Orders List</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        
                        <div class="row">
                     <div class="col-lg-9">
                        <div class="card">
                           <div class="card-body p-4">
                              <div class="card-header">
                                 <h5 class="card-title mb-0">Order Details - Brand Logo design- Star Logo   </h5>

                              </div>
                              <div class="card-body">
                                 <div class="table-responsive table-card">
                                    <table class="table table-borderless align-middle mb-0">
                                       <tbody>
                                          <tr>
                                             <td class="fw-medium">Order ID</td>
                                             <td>#PRT<span id="t-no">1001</span> </td>
                                          </tr>
                                           <tr>
                                             <td class="fw-medium">Order Name</td>
                                             <td><span id="t-no">Brand Logo design- Star Logo</span> </td>
                                          </tr>
                                          <tr>
                                             <td class="fw-medium">Category</td>
                                             <td id="t-client">Logo Design</td>
                                          </tr>
                                          <tr>
                                             <td class="fw-medium">Dimensions(WXH)</td>
                                             <td id="t-client">4.5" X 6.5"</td>
                                          </tr>
                                          <tr>
                                             <td class="fw-medium">Priority</td>
                                             <td>
                                                <span class="badge bg-danger" id="t-priority">High</span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td class="fw-medium">Create Date</td>
                                             <td id="c-date">20 Dec, 2021</td>
                                          </tr>
                                          <tr>
                                             <td class="fw-medium">Due Date</td>
                                             <td id="d-date">29 Dec, 2021</td>
                                          </tr>
                                       </tbody>
                                    </table>

                                 </div>
                              </div>
                              <h6 class="text-uppercase mb-3">Order Discripation</h6>
                              <p class="text-muted">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.  </p>
                              <div class="card-header">
                                 <h6 class="card-title fw-semibold mb-0">Customer Uploaded Files</h6>
                              </div>
                              <div class="card-body">
                                 <div class="table-responsive table-card">
                                    <table class="table table-nowrap align-middle table-borderless mb-0">
                                       <thead class="table-light text-muted">
                                          <tr>
                                             <th scope="col">Sample Images</th>
                                             <th scope="col">Comments</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>
                                                <div class="d-flex">
                                                   <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                      <img src="<?php echo base_url(); ?>assets/minible/images/sample-logo.jpeg" alt="" class="img-fluid d-block">
                                                   </div>
                                                   <div class="flex-grow-1 ms-3">
                                                      <h5 class="fs-14"><a href="#" class="text-body">Mockup Design1</a></h5>
                                                      <a href="javascript:void(0);" class="text-muted"><i class="fa fa-download"></i> Download</a>
                                                     
                                                   </div>
                                                </div>
                                             </td>                                             
                                             <td>Use this logo as a reference and create new logo  </td>                                             
                                          </tr>
                                         
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="card">
                              <div class="card-header">
                                 <h6 class="card-title fw-semibold mb-0">Mockups / Design images</h6>
                              </div>
                              <div class="card-body">
                                 <div class="table-responsive table-card">
                                    <table class="table table-nowrap align-middle table-borderless mb-0">
                                       <thead class="table-light text-muted">
                                          <tr>
                                             <th scope="col">Mockup</th>
                                             <th scope="col">Updated On</th>
                                             <th scope="col">Comments</th>
                                             <th scope="col">Status</th>
                                          </tr>
                                       </thead>
                                       <tbody>
                                          <tr>
                                             <td>
                                                <div class="d-flex">
                                                   <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                      <img src="<?php echo base_url(); ?>assets/minible/images/sample-logo.jpeg" alt="" class="img-fluid d-block">
                                                   </div>
                                                   <div class="flex-grow-1 ms-3">
                                                      <h5 class="fs-14"><a href="#" class="text-body">Mockup Design1</a></h5>
                                                      <p class="text-muted mb-0">Status: <span class="fw-medium">Declined</span></p>
                                                      <!--   <p class="text-muted mb-0">Size: <span class="fw-medium">M</span></p> -->
                                                   </div>
                                                </div>
                                             </td>
                                             <td>12-12-2022</td>
                                             <td>Change the color </td>
                                             <td class="fw-medium ">
                                                <span class="badge bg-danger">Declined</span>
                                             </td>
                                          </tr>
                                          <tr>
                                             <td>
                                                <div class="d-flex">
                                                   <div class="flex-shrink-0 avatar-md bg-light rounded p-1">
                                                      <img src="<?php echo base_url(); ?>assets/minible/images/sample-logo.jpeg" alt="" class="img-fluid d-block">
                                                   </div>
                                                   <div class="flex-grow-1 ms-3">
                                                      <h5 class="fs-14"><a href="#" class="text-body">Mockup design1</a></h5>
                                                      <p class="text-muted mb-0">Status: <span class="fw-medium">Pending for Approval</span></p>
                                                      <!--  <p class="text-muted mb-0">Size: <span class="fw-medium">32.5mm</span></p> -->
                                                   </div>
                                                </div>
                                             </td>
                                             <td>12-12-2022</td>
                                             <td> </td>
                                             <td class="fw-medium ">
                                                <div class="hstack gap-2 justify-content-center">
                                                   <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#addAddressModal1"><i class="ri-check align-bottom me-1" ></i> Decline</button>
                                                   <button class="btn btn-success btn-sm"  data-bs-toggle="modal" data-bs-target="#addAddressModal1"><i class="ri-checkbox-circle-line align-bottom me-1"></i> Approve </button>
                                                </div>
                                             </td>
                                          </tr>
                                       </tbody>
                                    </table>
                                 </div>
                              </div>
                           </div>
                           <div class="card">
                              <div class="card-header">
                                 <h6 class="card-title fw-semibold mb-0">Printable file</h6>
                              </div>
                              <div class="card-body">
                                 <div class="d-flex align-items-center border border-dashed rounded">
                                    <div class="d-flex flex-grow-1  mb-3">
                                       <a href="#">
                                       <img src="<?php echo base_url(); ?>assets/minible/images/sample-logo.jpeg" alt="" class="avatar-sm rounded object-cover" width="100%">
                                       </a>
                                    </div>
                                    <div class="flex-shrink-0 avatar-sm">
                                       <div class="avatar-title bg-light rounded">
                                          <i class="uil-file-download-alt fs-20 text-primary"></i>
                                       </div>
                                    </div>
                                    <div class="flex-grow-1 ms-3">
                                       <h6 class="mb-1"><a href="javascript:void(0);" class="text-body"> <i class="uil uil-file"></i> Logo Final design</a></h6>
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                            <button type="button" class="btn btn-secondary  waves-effect waves-light">
                                               <i class="uil uil-file-download ms-2"></i>   Download 
                                            </button>
                                             <button type="button" class="btn btn-primary waves-effect waves-light " data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@getbootstrap"><i class="uil uil-share me-2"></i> Share</button>

                                           
                                        </div>
                                 </div>
                              </div>
                           </div>
                           <div class="card">
                              <div class="card-header align-items-center d-flex">
                                 <h4 class="card-title mb-0 flex-grow-1">Comments</h4>
                              </div>
                              <!-- end card header -->
                              <div class="card-body">
                                 <div data-simplebar style="height: 300px;" class="px-3 mx-n3 mb-2">
                                    <div class="d-flex mb-4">
                                       <div class="flex-shrink-0">
                                          <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-8.jpg" alt="" class="avatar-xs rounded-circle" />
                                       </div>
                                       <div class="flex-grow-1 ms-3">
                                          <h5 class="fs-13">Joseph Parker <small class="text-muted ms-2">20 Dec 2021 - 05:47AM</small></h5>
                                          <p class="text-muted">I am getting message from customers that when they place order always get error message .</p>
                                         
                                          <div class="d-flex mt-4">
                                             <div class="flex-shrink-0">
                                                <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-6.jpg" alt="" class="avatar-xs rounded-circle" />
                                             </div>
                                             <div class="flex-grow-1 ms-3">
                                                <h5 class="fs-13">Alexis Clarke <small class="text-muted ms-2">22 Dec 2021 - 02:32PM</small></h5>
                                                <p class="text-muted">Please be sure to check your Spam mailbox to see if your email filters have identified the email from Dell as spam.</p>
                                              
                                             </div>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="d-flex mb-4">
                                       <div class="flex-shrink-0">
                                          <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-6.jpg" alt="" class="avatar-xs rounded-circle" />
                                       </div>
                                       <div class="flex-grow-1 ms-3">
                                          <h5 class="fs-13">Donald Palmer <small class="text-muted ms-2">24 Dec 2021 - 05:20PM</small></h5>
                                          <p class="text-muted">If you have further questions, please contact Customer Support from the “Action Menu” on your <a href="javascript:void(0);" class="text-decoration-underline">Online Order Support</a>.</p>
                                         
                                       </div>
                                    </div>
                                 </div>
                                 <form class="mt-4">
                                    <div class="row g-3">
                                       <div class="col-12">
                                          <label for="exampleFormControlTextarea1" class="form-label text-body">Leave a Comments</label>
                                          <textarea class="form-control bg-light border-light" id="exampleFormControlTextarea1" rows="3" placeholder="Enter your comment..."></textarea>
                                       </div>
                                       <div class="col-12 text-end">
                                          <button type="button" class="btn btn-ghost-secondary btn-icon waves-effect me-1"><i class="ri-attachment-line fs-16"></i></button>
                                          <a href="javascript:void(0);" class="btn btn-success">Post Comments</a>
                                       </div>
                                    </div>
                                 </form>
                              </div>
                              <!-- end card body -->
                           </div>
                        </div>
                        <!--end card-->
                     </div>
                     <div class="col-xl-3">
                        <!--end card-->
                        <div class="card">
                           <div class="card-header">
                              <div class="d-flex">
                                 <h5 class="card-title flex-grow-1 mb-0">Customer Details</h5>
                                 <div class="flex-shrink-0">
                                    <a href="javascript:void(0);" class="link-secondary">View Profile</a>
                                 </div>
                              </div>
                           </div>
                           <div class="card-body">
                              <ul class="list-unstyled mb-0 vstack gap-3">
                                 <li>
                                    <div class="d-flex align-items-center">
                                       <div class="flex-shrink-0">
                                          <img src="<?php echo base_url(); ?>assets/minible/images/users/avatar-3.jpg" alt="" class="avatar-sm rounded">
                                       </div>
                                       <div class="flex-grow-1 ms-3">
                                          <h6 class="fs-14 mb-1">Joseph Parkers</h6>
                                          <p class="text-muted mb-0">Customer</p>
                                       </div>
                                    </div>
                                 </li>
                                 <li><i class="ri-mail-line me-2 align-middle text-muted fs-16"></i>josephparker@gmail.com</li>
                                 <li><i class="ri-phone-line me-2 align-middle text-muted fs-16"></i>+(256) 245451 441</li>
                              </ul>
                           </div>
                        </div>
                        <!--end card-->
                        <div class="card">
                           <div class="card-header">
                              <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Billing Address</h5>
                           </div>
                           <div class="card-body">
                              <ul class="list-unstyled vstack gap-2 fs-13 mb-0">
                                 <li class="fw-medium fs-14">Joseph Parker</li>
                                 <li>+(256) 245451 451</li>
                                 <li>2186 Joyce Street Rocky Mount</li>
                                 <li>New York - 25645</li>
                                 <li>United States</li>
                              </ul>
                           </div>
                        </div>
                        <!--end card-->
                        <div class="card">
                           <div class="card-header">
                              <h5 class="card-title mb-0"><i class="ri-map-pin-line align-middle me-1 text-muted"></i> Approval Details</h5>
                           </div>
                           <div class="card-body">
                              <ul class="list-unstyled vstack gap-2 fs-13 mb-0">
                                 <li class="fw-medium fs-14">Company- Tech2go</li>
                                 <li>+(256) 245451 451</li>
                                 <li>sales@company.com</li>
                              </ul>
                           </div>
                        </div>
                        <div class="card">
                           <div class="card-header">
                              <div class="d-sm-flex align-items-center">
                                 <h5 class="card-title flex-grow-1 mb-0">Order Status</h5>
                              </div>
                           </div>
                           <div class="card-body">
                                <div class="">
                                    <ul class="verti-timeline list-unstyled">
                                        <li class="event-list">
                                            <div class="event-date text-primar">03 May</div>
                                            <h5>Timeline event One</h5>
                                            <p class="text-muted">If several languages coalesce, the grammar of the resulting the individual</p>       
                                        </li>
                                        <li class="event-list">
                                            <div class="event-date text-primar">08 May</div>
                                            <h5>Timeline event Two</h5>
                                            <p class="text-muted">Sed ut perspiciatis unde omnis iste natus error sit illo inventore veritatis</p>       
                                        </li>
                                        <li class="event-list">
                                            <div class="event-date text-primar">11 May</div>
                                            <h5>Timeline event Three</h5>
                                            <p class="text-muted">Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit</p>       
                                        </li>
                                        <li class="event-list">
                                            <div class="event-date text-primar">16 May</div>
                                            <h5>Timeline event Four</h5>
                                            <p class="text-muted">Quis autem vel eum iure reprehenderit qui in ea voluptate velit esse quam</p>       
                                        </li>
                                        <li class="event-list">
                                            <div class="event-date text-primar">27 May</div>
                                            <h5>Timeline event Five</h5>
                                            <p class="text-muted">Itaque earum rerum hic tenetur a sapiente delectus maiores alias consequatur aut</p>       
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <!--end card-->
                        <!--end card-->
                     </div>
                  </div>
                   <div id="addAddressModal" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Upload Design</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="mb-3">
                           <label for="addaddress-textarea" class="form-label">Comments</label>
                           <textarea class="form-control" id="addaddress-textarea" placeholder="Enter comments" rows="2"></textarea>
                        </div>
                        <div>
                           <h5 class="fs-13 mb-1">Upload Files</h5>
                           <p class="text-muted">Add Sample Images.</p>
                           <div class="dropzone">
                              <div class="fallback">
                                 <input name="file" type="file" multiple="multiple">
                              </div>
                              <div class="dz-message needsclick">
                                 <div class="mb-3">
                                    <i class="display-4 text-muted ri-upload-cloud-2-fill"></i>
                                 </div>
                                 <h5>Drop files here or click to upload.</h5>
                              </div>
                           </div>
                           
                           <!-- end dropzon-preview -->
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="button" class="btn btn-success">Save</button>
                  </div>
               </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
         </div>
                  <div id="addAddressModal1" class="modal fade zoomIn" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
               <div class="modal-content">
                  <div class="modal-header">
                     <h5 class="modal-title" id="addAddressModalLabel">Approve/Decline Design</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                     <div>
                        <div class="form-check mb-2">
                           <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault1">
                           <label class="form-check-label" for="flexRadioDefault1">
                           Approve
                           </label>
                        </div>
                        <div class="form-check  mb-2" >
                           <input class="form-check-input" type="radio" name="flexRadioDefault" id="flexRadioDefault2" checked>
                           <label class="form-check-label" for="flexRadioDefault2">
                           Decline
                           </label>
                        </div>
                        <div class="mb-3">
                           <label for="addaddress-textarea" class="form-label">Comments</label>
                           <textarea class="form-control" id="addaddress-textarea" placeholder="Enter comments" rows="2"></textarea>
                        </div>
                     </div>
                  </div>
                  <div class="modal-footer">
                     <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                     <button type="button" class="btn btn-success">Save</button>
                  </div>
               </div>
               <!-- /.modal-content -->
            </div>
            <!-- /.modal-dialog -->
         </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <?php 
                    $this->load->view('customer/includes/footer'); 
                ?>
            </div>
            <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Share Printable file : Logo Design</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form>
                                <div class="mb-3">
                                    <label for="recipient-name" class="col-form-label">Recipient:</label>
                                    <input type="text" class="form-control" id="recipient-name">
                                </div>
                                <div class="mb-3">
                                    <label for="message-text" class="col-form-label">Message:</label>
                                    <textarea class="form-control" id="message-text"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary">Share File</button>
                        </div>
                    </div>
                </div>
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
