<div class="vertical-menu">

    <!-- LOGO -->
    <div class="navbar-brand-box">
        <a href="<?php echo base_url(); ?>customer/dashboard" class="logo logo-dark">
            <span class="logo-sm">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-sm.png" alt="" height="60">
            </span>
            <span class="logo-lg">
                <img src="<?php echo base_url(); ?>assets/minible/images/logo-dark.png" alt="" height="60">
            </span>
        </a>

        <a href="<?php echo base_url(); ?>customer/dashboard" class="logo logo-light">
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
                    <a href="<?php echo base_url(); ?>customer/dashboard">
                        <i class="uil-home-alt"></i>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li class="menu-title">Order Management</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'manage_order')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/manage_order" class="waves-effect">
                        <i class="uil-plus-circle "></i>
                        <span>New Order</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Pending Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'completed_orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/completed_order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Completed Orders List</span>
                    </a>
                </li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'unpaid_orders')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/unpaid_order_list" class="waves-effect">
                        <i class="uil-list-ul "></i>
                        <span>Unpaid Orders List</span>
                    </a>
                </li>
                <li class="menu-title">Financial Management</li>
                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'invoices')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/invoices" class="waves-effect">
                        <i class="uil-invoice "></i>
                        <span>Invoices</span>
                    </a>
                </li>

                <li class="menu-title">Settings</li>

                <li class="<?php echo (isset($page) && !empty($page) && ($page == 'settings')) ? 'mm-active' :'' ?>">
                    <a href="<?php echo base_url(); ?>customer/profile_settings">
                        <i class="uil-cog"></i>
                        <span>Profile Settings</span>
                    </a>
                </li>
                <!-- <li>
                    <a href="javascript: void(0);" class="has-arrow waves-effect">
                        <i class="uil-cog"></i>
                        <span>Settings</span>
                    </a>
                    <ul class="sub-menu" aria-expanded="false">
                        <li><a href="general-settings.html">General settings</a></li>
                        <li><a href="profile-settings.html">View Profile</a></li>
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
