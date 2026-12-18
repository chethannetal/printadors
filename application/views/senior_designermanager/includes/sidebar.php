<div class="vertical-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="<?php echo base_url(); ?>seniordesignermanager/dashboard" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60">
            </span>
        </a>

        <a href="<?php echo base_url(); ?>seniordesignermanager/dashboard" class="logo logo-light">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-light.png" alt="" height="60">
            </span>
        </a>
    </div>

    <button type="button" class="btn btn-sm px-3 font-size-16 header-item waves-effect vertical-menu-btn">
        <i class="fa fa-fw fa-bars"></i>
    </button>

    <div data-simplebar class="sidebar-menu-scroll">

        <!--- Sidemenu -->
        <div id="sidebar-menu">
            <!-- Left Menu Start -->
            <ul class="metismenu list-unstyled" id="side-menu">
                <li class="menu-title">Menu</li>

                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'dashboard')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/dashboard">
                        <i class="uil-home-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'calendar')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/calendar" class="waves-effect">
                        <i class="uil-calender"></i>
                        <span>Calendar</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'designers')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/designers" class="waves-effect">
                        <i class="uil-user-circle"></i>
                        <span>Designers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'designer_managers')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/designer_managers" class="waves-effect">
                        <i class="uil-user-circle"></i>
                        <span>Design Managers</span>
                    </a>
                </li>

                <li class="menu-title">Order Management</li>
                <?php
                $rush_orders = $this->SeniordesignermanagerModel->get_count_of_rush_order();
                ?>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'rush_order')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/rush_order" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span class="float-end"><?php echo (isset($rush_orders->total) && !empty($rush_orders->total) &&($rush_orders->total > 0)) ? '<i class="uil-bell bell" style="font-size: 30px !important;margin-top: 0px !important;color: #f46a6a !important;"></i>' : ''; ?></span> <span class="badge rounded-pill bg-danger float-end"><?php echo (isset($rush_orders->total) && !empty($rush_orders->total)) ? $rush_orders->total : 0; ?></span>
                        <span>Rush Orders</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'pending_for_assign')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/pending_for_assign" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pending for Assign</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pending Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'completed_orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/completed_order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Completed Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'archived_orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/archived_order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Archived Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'request_for_cancel')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/request_for_cancel" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Request for Cancel</span>
                    </a>
                </li>
                <?php 
                    $requested_final_file = $this->SeniordesignermanagerModel->get_requested_additional_pending_final_file_list();
                ?>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'requested_final_file')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/requested_additional_file" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span class="float-end"><?php echo (isset($requested_final_file) && !empty($requested_final_file)) ? '<i class="uil-bell bell" style="font-size: 30px !important;margin-top: 0px !important;color: #f46a6a !important;"></i>' : ''; ?></span>
                        <span>Requested Final File</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'pending_quotes')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/pending_quotes" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Quotation</span>
                    </a>
                </li>

                <li class="menu-title">Reviews</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'reviews')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/reviews" class="waves-effect">
                        <i class="uil-star "></i>
                        <span>Reviews</span>
                    </a>
                </li>

                <li class="menu-title">Settings</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'profile_settings')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/settings" class="waves-effect">
                        <i class="uil-cog"></i>
                        <span>Profile settings</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'master_data')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>seniordesignermanager/master_data" class="waves-effect">
                        <i class="uil-cog"></i>
                        <span>Master Data</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="uil-cog"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="general-settings.html">General settings</a></li>
                    </ul>
                </li> -->
                <!-- <li class="menu-title">Reports</li>
                <li>
                    <a href="javascript: void(0);" >
                        <i class="uil-file-download-alt"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li>
                    <a href="javascript: void(0);" >
                        <i class="uil-file-download-alt"></i>
                        <span>Payments</span>
                    </a>
                </li> -->
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
