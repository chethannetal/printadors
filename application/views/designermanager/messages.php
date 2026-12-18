<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Notes | Printadors';
            $this->load->view('designermanager/includes/head',$data);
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
                $this->load->view('designermanager/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'messsage';
                $this->load->view('designermanager/includes/sidebar',$data);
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
                                    <h4 class="mb-0">Notes</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Notes</li>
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


                                            <ul class="nav nav-tabs nav-tabs-custom nav-justified" role="tablist">
                                               <li class="nav-item">
                                                  <a class="nav-link active" data-bs-toggle="tab" href="#unread" role="tab">
                                                  <i class="uil uil-eye-slash font-size-18"></i>
                                                  <span class="d-none d-sm-block">Unread</span>
                                                  </a>
                                               </li>
                                               <li class="nav-item">
                                                  <a class="nav-link" data-bs-toggle="tab" href="#read" role="tab">
                                                  <i class="uil uil-eye font-size-18"></i>
                                                  <span class="d-none d-sm-block">Read</span>
                                                  </a>
                                               </li>

                                            </ul>

                                            <div class="tab-content p-4">
                                               <div class="tab-pane active" id="unread" role="tabpanel">

                                                 <div class="table-responsive mb-4">
                                                     <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sl No</th>
                                                                 <th>Order Details</th>
                                                                 <th>From</th>
                                                                 <th>Added Date</th>
                                                                 <th style="width: 120px;">Action</th>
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
                                                                             <a href="<?php echo base_url(); ?>designermanager/order_details?id=<?php echo $list->entity_id; ?>#comments" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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

                                               <div class="tab-pane" id="read" role="tabpanel">

                                                 <div class="table-responsive mb-4">
                                                     <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                         <thead>
                                                             <tr>
                                                                 <th>Sl No</th>
                                                                 <th>Order Details</th>
                                                                 <th>From</th>
                                                                 <th>Added Date</th>
                                                                 <th style="width: 120px;">Action</th>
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
                                                                             <a href="<?php echo base_url(); ?>designermanager/order_details?id=<?php echo $list->entity_id; ?>#comments" class="px-3 text-primary"><i class="uil uil-eye font-size-18"></i></a>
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
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                <?php
                    $this->load->view('designermanager/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->


        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('designermanager/includes/foot');
        ?>

    </body>
</html>
