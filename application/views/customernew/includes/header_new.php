<?php
    $user = $this->aauth->get_user();
    $user_id = (isset($user->id) && !empty($user->id)) ? $user->id : '';
    $customer_details = $this->CustomerModel->get_customer_details();
?>
<div class="offcanvas__area">
      <div class="offcanvas__body">
        <div class="offcanvas__left">
          <div class="offcanvas__logo">
            <a href="<?php echo base_url(); ?>customer/dashboard">
              <img src="<?php echo base_url(); ?>assets/customernew/imgs/logo/logo-black.png" alt="Offcanvas Logo" style="240px !important">
            </a>
          </div>
        </div>
        <div class="offcanvas__mid">
          <div class="offcanvas__menu-wrapper">
            <nav class="offcanvas__menu">
              <ul class="menu-anim">
                <li>
                  <a href="<?php echo base_url(); ?>">Home</a>
                </li>
                <li>
                  <a href="<?php echo base_url(); ?>why_printadors">Why Printadors?</a>
                </li>
                <li>
                  <a href="<?php echo base_url(); ?>how_it_works">How it works</a>
                </li>
                <li>
                  <a href="<?php echo base_url(); ?>our_works">Our Works</a>
                </li>
                <li>
                  <a href="<?php echo base_url(); ?>contact">Contact</a>
                </li>
                <li>
                  <a class="btn-started btn-hover" href="<?php echo base_url(); ?>dashboard" style="padding: 18px; ">My Account</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        <div class="offcanvas__right">
          <div class="offcanvas__search">
            <form action="#">
              <input type="text" name="search" placeholder="Search keyword">
              <button>
                <i class="fa-solid fa-magnifying-glass"></i>
              </button>
            </form>
          </div>
          <div class="offcanvas__contact">
            <h3>Get in touch</h3>
            <ul>
              <li>
                <a href="tel:02094980547">+(02) - 094 980 547</a>
              </li>
              <li>
                <a href="mailto:info@extradesign.com">info@extradesign.com</a>
              </li>
              <li>230 Norman Street New York, QC (USA) H8R 1A1</li>
            </ul>
          </div>
          <img src="<?php echo base_url(); ?>assets/customernew/imgs/shape/11.png" alt="shape" class="shape-1">
          <img src="<?php echo base_url(); ?>assets/customernew/imgs/shape/12.png" alt="shape" class="shape-2">
        </div>
        <div class="offcanvas__close">
          <button type="button" id="close_offcanvas">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>
    </div>
<header class="woocomerce__header static-header">
  <div class="woocomerce__header-inner shopfull">
    <div class="woocomerce__header-center">
      <div class="woocomerce__header-logo">
        <a href="<?php echo base_url(); ?>customer/dashboard">
          <img src="<?php echo base_url(); ?>assets/customernew/imgs/logo/logo-black.png" alt="logo" width="240px;">
        </a>
      </div>
    </div>
    <div class="woocomerce__header-left">
      <div class="header__nav-2">
        <ul class="main-menu-3 menu-anim woocomerce-menu">
          <li>
            <a href="<?php echo base_url(); ?>">Home</a>
          </li>
          <li>
            <a href="<?php echo base_url(); ?>why_printadors">Why Printadors?</a>
          </li>
          <li>
            <a href="<?php echo base_url(); ?>how_it_works">How it works</a>
          </li>
          <li>
            <a href="<?php echo base_url(); ?>our_works">Our Works</a>
          </li>
          <li>
            <a href="<?php echo base_url(); ?>contact">Contact</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="woocomerce__header-right">
      <div class="woocomerce__header-cart">
        <div class="woocomerce__header-cartwrapper">
          <a href="#">
            <i class="fa-solid fa-bell"></i>
          </a>
        </div>
        <div class="woocomerce__header-cartwrapper">
          <a href="<?php echo base_url(); ?>customer/dashboard">
            <i class="fa-regular fa-user"></i>
            <p><?php echo (isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '' ; ?> <?php echo (isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : '' ; ?></p>
          </a>
        </div>
        <div class="woocomerce__header-search">
          <img class="woocomerce__offcanvas" id="open_offcanvas" src="<?php echo base_url(); ?>assets/customernew/imgs/woocomerce/bar-b.png" alt="search">
        </div>
      </div>
    </div>
  </div>
</header>
