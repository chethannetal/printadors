<?php
    $user = $this->aauth->get_user();
    $user_id = (isset($user->id) && !empty($user->id)) ? $user->id : '';
    $customer_details = $this->CustomerModel->get_customer_details();
?>
<style type="text/css">
   .woocomerce__header-logo img {
    width: 220px;
   }

  @media screen and (max-width: 500px) {
    .woocomerce__header-logo img {
      max-width: 175px;
    }
  }
</style>
<div class="offcanvas__area">
      <div class="offcanvas__body">
        <div class="offcanvas__left">
          <div class="offcanvas__logo">
            <a href="<?php echo base_url(); ?>customer/dashboard">
              <img src="<?php echo base_url(); ?>assets/customernew/imgs/logo/logo-black.png" alt="Offcanvas Logo" style="180px !important">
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
                  <a href="<?php echo base_url(); ?>our_works">Our Work</a>
                </li>
                <?php 
                  if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
                  }else{
                ?>
                    <li>
                      <a href="<?php echo base_url(); ?>price">Pricing</a>
                    </li>
                <?php 
                  }
                ?>
                <li ><a href="<?php echo base_url(); ?>other_products">Other Products</a></li>
                <li>
                  <a href="<?php echo base_url(); ?>contact">Contact</a>
                </li>
                <li>
                  <a class="btn-started btn-hover" href="<?php echo base_url(); ?>customer/profile_settings" style="padding: 18px; ">My Account</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
        <div class="offcanvas__right">
          <div class="offcanvas__search">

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
          <img src="<?php echo base_url(); ?>assets/customernew/imgs/logo/logo-black.png" alt="logo" width="180px;">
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
            <a href="<?php echo base_url(); ?>our_works">Our Work</a>
          </li>
          <?php 
            if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
            }else{
          ?>
              <li>
                <a href="<?php echo base_url(); ?>price">Pricing</a>
              </li>
          <?php 
            }
          ?>
          <li ><a href="<?php echo base_url(); ?>other_products">Other Products</a></li>
          <li>
            <a href="<?php echo base_url(); ?>contact">Contact</a>
          </li>
        </ul>
      </div>
    </div>
    <div class="woocomerce__header-right">
      <div class="woocomerce__header-cart">
        <!-- <div class="woocomerce__header-cartwrapper">
          <a href="#">
            <i class="fa-solid fa-bell"></i>
          </a>
        </div> -->
        <div class="woocomerce__header-cartwrapper">
          <a href="<?php echo base_url(); ?>customer/profile_settings">
            <i class="fa-regular fa-user"></i>
            <p><?php echo (isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '' ; ?> <?php echo (isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : '' ; ?></p>
          </a>
        </div>
        <div class="woocomerce__header-search menumobileshow">
          <img class="woocomerce__offcanvas" id="open_offcanvas" src="<?php echo base_url(); ?>assets/customernew/imgs/woocomerce/bar-b.png" alt="search">
        </div>
        <div class="woocomerce__header-cartwrapper">
          <a href="javascript:void(0);" class="logout">
            <i class="fa-solid fa fa-power-off" style="font-size: 18pt;"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</header>

