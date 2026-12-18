<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Customer | Unpaid Orders';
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
                $data['page'] = 'unpaid_orders';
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
                                    <h4 class="mb-0">Unpaid Orders</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Orders</a></li>
                                            <li class="breadcrumb-item active">Unpaid Orders</li>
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
                                            <div>
                                                <a href="<?php echo base_url(); ?>admin/manage_designer" class="btn btn-success waves-effect waves-light mb-3"><i class="fa fa-plus me-1"></i> Add Designer</a>
                                            </div>

                                            <div class="table-responsive mb-4">
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Sl No</th>
                                                            <th>Order Name</th>
                                                            <!-- <th>Added Date</th> -->
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php
                                                        if(isset($unpaid_orders) && !empty($unpaid_orders)) {
                                                           $row=1;
                                                           foreach($unpaid_orders as $list) {
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <?php echo $row; ?>
                                                                    </td>
                                                                    <td><?php echo ((isset($list->order_name) && !empty($list->order_name)) ? $list->order_name : ''); ?></td>
                                                                    <!-- <td><?php //echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td> -->
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>customer/edit_unpaid_order?id=<?php echo $list->id; ?>" class="px-3 text-primary" title="Edit"><i class="uil uil-edit font-size-18"></i></a>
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
