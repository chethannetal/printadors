<div class="vertical-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="<?php echo base_url(); ?>admin/dashboard" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60">
            </span>
        </a>

        <a href="<?php echo base_url(); ?>admin/dashboard" class="logo logo-light">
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
                    <a href="<?php echo base_url(); ?>admin/dashboard">
                        <i class="uil-home-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'calendar')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/calendar" class="waves-effect">
                        <i class="uil-calender"></i>
                        <span>Calendar</span>
                    </a>
                </li>
                <li class="menu-title">User Management</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'customer')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/customers" class="waves-effect">
                        <i class="uil-user-circle "></i>
                        <span>Customers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'designer_manager')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/designer_managers" class="waves-effect">
                        <i class="uil-user-circle "></i>
                        <span>Design Managers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'designer')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/designers" class="waves-effect">
                        <i class="uil-user-circle "></i>
                        <span>Designers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'senior_designer_manager')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/senior_designer_managers" class="waves-effect">
                        <i class="uil-user-circle "></i>
                        <span>Senior Design Managers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'contractor')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/contractors" class="waves-effect">
                        <i class="uil-user-circle "></i>
                        <span>Contractors</span>
                    </a>
                </li>

                <li class="menu-title">Order Management</li>
                <!-- <li class="<?php echo (isset($page) && !empty($page) && ($page == 'manage_order')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/manage_order" class="waves-effect">
                        <i class="uil-plus-circle "></i>
                        <span>New Order</span>
                    </a>
                </li> -->
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'pending_for_assign')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/pending_for_assign" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pending for Assign</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pending Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'completed_orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/completed_order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Completed Orders List</span>
                    </a>
                </li>
                <?php
                $get_pending_quotes = $this->AdminModel->get_pending_quotes();
                ?>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'pending_quotes')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/pending_quotes" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span class="float-end"><?php echo (isset($get_pending_quotes) && !empty($get_pending_quotes) && (count($get_pending_quotes) > 0)) ? '<i class="uil-bell bell" style="font-size: 30px !important;margin-top: 0px !important;color: #f46a6a !important;"></i>' : ''; ?></span> <span class="badge rounded-pill bg-danger float-end"><?php echo (isset($get_pending_quotes) && !empty($get_pending_quotes)) ? count($get_pending_quotes) : 0; ?></span>
                        <span>Quotation</span>
                    </a>
                </li>

                <li class="menu-title">Financial Management</li>

                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'coupons')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/coupons" class="waves-effect">
                        <i class="uil-gift"></i>
                        <span>Coupons</span>
                    </a>
                </li>
                
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'invoices')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/invoices" class="waves-effect">
                        <i class="uil-invoice "></i>
                        <span>Invoices</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'subscription')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/subscription_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Subscription List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'pay_as_go')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/pay_as_go_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pay as You Go List</span>
                    </a>
                </li>
                <li class="menu-title">Reviews</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'reviews')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/reviews" class="waves-effect">
                        <i class="uil-star "></i>
                        <span>Reviews</span>
                    </a>
                </li>
                <li class="menu-title">Settings</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'settings')) ? 'mm-active' :'' ?>">
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="uil-cog"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'profile_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/profile_settings">Profile settings</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'password_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/password_settings">Password settings</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'stripe_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/stripe_settings">Payment Gateway</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'sms_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/sms_settings">SMS Gateway</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'mail_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/mail_settings">Mail Settings</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'package_settings')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/package_settings">Package Settings</a></li>
                        <li class="<?php echo (isset($page) && !empty($page) && ($page == 'master_data')) ? 'mm-active' :'' ?>"><a href="<?php echo base_url(); ?>admin/master_data">Master Data</a></li>
                        <!-- <li class="<?php //echo (isset($page) && !empty($page) && ($page == 'other_settings')) ? 'mm-active' :'' ?>"><a href="<?php //echo base_url(); ?>admin/other_settings">Other Settings</a></li> -->
                        <!-- <li><a href="notification-settings.html">Notification Settings</a></li> -->
                    </ul>
                </li>

                <li class="menu-title">Reports</li>

                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'customers_report')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/customers_report" >
                        <i class="uil-file-download-alt"></i>
                        <span>Customers</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'designers_report')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/designers_report" >
                        <i class="uil-file-download-alt"></i>
                        <span>Designers</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="javascript: void(0);" >
                        <i class="uil-file-download-alt"></i>
                        <span>Design Managers</span>
                    </a>
                </li> -->
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'orders_report')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/orders_report" >
                        <i class="uil-file-download-alt"></i>
                        <span>Orders</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'payments_report')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>admin/payments_report" >
                        <i class="uil-file-download-alt"></i>
                        <span>Payments</span>
                    </a>
                </li>
            </ul>
        </div>
        <!-- Sidebar -->
    </div>
</div>
