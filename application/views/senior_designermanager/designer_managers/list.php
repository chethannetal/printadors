<!doctype html>
<html lang="en">

    <head>

        <?php
            $data['title'] = 'Senior Designer Manager :: Designer Manager List | Printadors';
            $this->load->view('senior_designermanager/includes/head',$data);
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
                $this->load->view('senior_designermanager/includes/header');
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php
                $data['page'] = 'designer_managers';
                $this->load->view('senior_designermanager/includes/sidebar',$data);
            ?>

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
                                    <h4 class="mb-0">Design Managers List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Users</a></li>
                                            <li class="breadcrumb-item active">Design Managers List</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                        <?php
                            if($designer_managers){
                                foreach ($designer_managers as $des) {
                        ?>
                                    <div class="col-xl-3 col-sm-6">
                                        <div class="card text-center">
                                            <div class="card-body">

                                                <div class="clearfix"></div>
                                                <div class="mb-4">
                                                    <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-lg rounded-circle img-thumbnail">
                                                </div>
                                                <h5 class="font-size-16 mb-1"><a href="<?php echo base_url(); ?>seniordesignermanager/designer_manager_details?id=<?php echo $des->id; ?>" class="text-reset "><?php echo ((isset($des->first_name) && !empty($des->first_name)) ? $des->first_name : ''); ?> <?php echo ((isset($des->last_name) && !empty($des->last_name)) ? $des->last_name : ''); ?><?php echo ((isset($des->status) && !empty($des->status)) ? '<i class="fa fa-circle text-success align-middle font-size-10 ms-1"></i>' : '<i class="fa fa-circle text-danger align-middle font-size-10 ms-1"></i>'); ?></a></h5>

                                            </div>

                                             <div class="btn-group" role="group">
                                                <a href="<?php echo base_url(); ?>seniordesignermanager/designer_manager_details?id=<?php echo $des->id; ?>" class="btn btn-outline-light text-truncate"><i class="uil uil-user me-1"></i> View Profile</a>
                                            </div>
                                        </div>
                                    </div>
                        <?php
                                }
                            }
                        ?>

                        </div>
                        <!-- end row -->

                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->


                <?php
                    $this->load->view('senior_designermanager/includes/footer');
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->



        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php
            $this->load->view('senior_designermanager/includes/foot');
        ?>

    </body>

</html>
