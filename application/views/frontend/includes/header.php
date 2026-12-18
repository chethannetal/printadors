<!-- Preloader -->
  <div class="preloader">
    <div class="loading">
      <div class="bar bar1"></div>
      <div class="bar bar2"></div>
      <div class="bar bar3"></div>
      <div class="bar bar4"></div>
      <div class="bar bar5"></div>
      <div class="bar bar6"></div>
      <div class="bar bar7"></div>
      <div class="bar bar8"></div>
    </div>
  </div>


  <!-- Scroll Smoother -->
  <div class="has-smooth" id="has_smooth"></div>


  <!-- Go Top Button -->
  <button id="scroll_top" class="scroll-top"><i class="fa-solid fa-arrow-up"></i></button>

<!-- Header area start -->
<header class="header__area-3">

  <!-- <div class="text-center" style="padding: 10px 50px;text-align: center;background: #ed1c24;">
    <p style="color: white;font-size: 20px;"><marquee>Our office will be closed from December 30, 2024, to January 1, 2025. We will resume operations on January 2, 2025. Wishing you a joyous holiday season!</marquee></p>
  </div> -->
  
  <div class="header__inner-3">
    <div class="header__logo-2">
      <a href="<?php echo base_url(); ?>" class="logo-dark"><img src="<?php echo base_url(); ?>assets/frontend/imgs/logo/logo-black.png" alt="Site Logo" width="200px;"></a>
      <!-- <a href="<?php //echo base_url(); ?>" class="logo-light"><img src="<?php //echo base_url(); ?>assets/frontend/imgs/logo/site-logo-white-2.png" alt="Site Logo"></a> -->
    </div>
    <div class="header__nav-2">
      <ul class="main-menu-3 menu-anim">
        <li ><a href="<?php echo base_url(); ?>">Home</a>
        </li>
        <li><a href="<?php echo base_url(); ?>why_printadors">Why Printadors?</a>
        </li>
        <li ><a href="<?php echo base_url(); ?>how_it_works">How it works</a>
        </li>
        <?php
          if (!$this->aauth->is_loggedin()) {
        ?>
            <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                </li>
        <?php
          }else{
            $customer = $this->aauth->is_customer();
            if($customer){
              $customer_details = $this->CommonModel->get_customer_details();
              if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
              }else{
        ?>
                <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                </li>
        <?php
              }
            }else{
        ?>
              <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                </li>
        <?php
            }
          }
        ?>
        <li ><a href="<?php echo base_url(); ?>our_works">Our Work</a>
        </li>
        <li ><a href="<?php echo base_url(); ?>other_products">Other Products</a>
        </li>
        <li ><a href="<?php echo base_url(); ?>contact">Contact</a>
        </li>
        <?php
          if (!$this->aauth->is_loggedin()) {
        ?>
            <li><a class="btn-started btn-hover" href="<?php echo base_url(); ?>login" style="padding: 18px; color:white">Login / Signup</a> </li>
        <?php
          }else{
            $admin = $this->aauth->is_admin();
            $designermanager = $this->aauth->is_designermanager();
            $designer = $this->aauth->is_designer();
            $customer = $this->aauth->is_customer();
            $url = '';
            if($admin){
              $url = 'admin/dashboard';
            }elseif ($designermanager) {
              $url ='designermanager/dashboard';
            }elseif ($designer) {
              $url = 'designer/dashboard';
            }elseif ($customer) {
              $url = 'customer/dashboard';
            }else{
              // echo "string";
              // die();
              // redirect('admin/dashboard');
              $this->aauth->logout();
              redirect('login');

            }
        ?>
              <li><a class="btn-started btn-hover" href="<?php echo base_url().$url; ?>" style="padding: 18px; color:white">My Account</a> </li>
              <li ><a href="<?php echo base_url(); ?>logout" style="background: #e7990b;border: #e7990b;padding: 18px; border-radius: 5px;color:white">Log Out</a></li>
        <?php
          }
        ?>
      </ul>
    </div>
    <div class="header__nav-icon-3 menumobileshow">

      <button id="open_offcanvas"><img src="<?php echo base_url(); ?>assets/frontend/imgs/icon/menu-black.png" alt="Menubar Icon"></button>
    </div>
  </div>
</header>

<!-- Header area end -->


<!-- Offcanvas area start -->
<div class="offcanvas__area">
  <div class="offcanvas__body">
    <div class="offcanvas__left">
      <div class="offcanvas__logo">
        <a href="<?php echo base_url(); ?>"><img src="<?php echo base_url(); ?>assets/frontend/imgs/logo/logo-black.png" alt="Printadors"></a>
      </div>
    </div>
    <div class="offcanvas__mid">
      <div class="offcanvas__menu-wrapper">
        <nav class="offcanvas__menu">
          <ul class="menu-anim">
            <li ><a href="<?php echo base_url(); ?>">home</a>
            </li>
            <li><a href="<?php echo base_url(); ?>why_printadors">Why Printadors?</a>
            </li>
            <li ><a href="<?php echo base_url(); ?>how_it_works">How it works</a>
            </li>
            <?php
              if (!$this->aauth->is_loggedin()) {
            ?>
                <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                    </li>
            <?php
              }else{
                $customer = $this->aauth->is_customer();
                if($customer){
                  $customer_details = $this->CommonModel->get_customer_details();
                  if(isset($customer_details->subscribed) &&  !empty($customer_details->subscribed)){
                  }else{
            ?>
                    <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                    </li>
            <?php
                  }
                }else{
            ?>
                  <li ><a href="<?php echo base_url(); ?>price">Pricing</a>
                    </li>
            <?php
                }
              }
            ?>
            
            <li ><a href="<?php echo base_url(); ?>our_works">Our Work</a>
            </li>
            <li ><a href="<?php echo base_url(); ?>other_products">Other Products</a>
            </li>
            <li ><a href="<?php echo base_url(); ?>contact">Contact</a>
            </li>
            <?php
              if (!$this->aauth->is_loggedin()) {
            ?>
                <li><a class="btn-started btn-hover" href="<?php echo base_url(); ?>login" style="padding: 18px;color: #ffffff; ">Login / Signup</a> </li>
            <?php
              }else{
                $admin = $this->aauth->is_admin();
                $designermanager = $this->aauth->is_designermanager();
                $designer = $this->aauth->is_designer();
                $customer = $this->aauth->is_customer();
                $url = '';
                if($admin){
                  $url = 'admin/dashboard';
                }elseif ($designermanager) {
                  $url ='designermanager/dashboard';
                }elseif ($designer) {
                  $url = 'designer/dashboard';
                }elseif ($customer) {
                  $url = 'customer/dashboard';
                }else{
                  // echo "string";
                  // die();
                  // redirect('admin/dashboard');
                  $this->aauth->logout();
                  redirect('login');

                }
            ?>
                  <li><a class="btn-started btn-hover" href="<?php echo base_url().$url; ?>" style="padding: 18px;color: #ffffff; ">My Account</a> </li>
                  <li ><a href="<?php echo base_url(); ?>logout" style="background: #e7990b;border: #e7990b;padding: 18px; border-radius: 5px;">Log Out</a></li>
            <?php
              }
            ?>

          </ul>
        </nav>
      </div>
    </div>

    <div class="offcanvas__right">
      <div class="offcanvas__search">
        <form action="#">
          <input type="text" name="search" placeholder="Search keyword">
          <button><i class="fa-solid fa-magnifying-glass"></i></button>
        </form>
      </div>
      <div class="offcanvas__contact">
        <h3>Get in touch</h3>
        <ul>
          <li><a href="tel:02094980547">+(02) - 094 980 547</a></li>
          <li><a href="mailto:info@extradesign.com">info@extradesign.com</a></li>
          <li>230 Norman Street New York, QC (USA) H8R 1A1</li>
        </ul>
      </div>
      <img src="assets/imgs/shape/11.png" alt="shape" class="shape-1">
      <img src="assets/imgs/shape/12.png" alt="shape" class="shape-2">
    </div>

    <div class="offcanvas__close">
      <button type="button" id="close_offcanvas"><i class="fa-solid fa-xmark"></i></button>
    </div>
  </div>
</div>
<!-- Offcanvas area end -->
