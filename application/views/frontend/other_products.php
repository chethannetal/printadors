<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <style>
      .faq__list .accordion-body, .faq__list-6 .accordion-body, .faq__list-3 .accordion-body {
    padding-left: 0;
    min-height: 10px;
}

    </style>
</head>


<body>
  <?php
    $this->load->view('google_analytics_body_tag'); 
  ?>
  <!-- Header area start -->
      <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  
  <!-- Header area end -->


  <!-- Offcanvas area start -->
  
  <!-- Offcanvas area end -->


  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>

          <div class="home-wrapper-4">

          <!-- Hero area start -->
          <section class="hero__area-6">
            <div class="container g-0 ">          
              <div class="row">
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                  <div class="hero__content-6 hero__six_anim">
                    <img class="hero__arrow-icon" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/arrow-icon.png" alt="Arrow Icon">
                     <img src="<?php echo base_url(); ?>assets/frontend/imgs/printafill.png" alt="Printafill">
                    <h1 class=" " style="font-size: 48pt;"> - An Intelligent Print  Store Management System! </h1>
                    <p>Printafill is an intelligent system that not only significantly saves time, but also makes money for you. The app helps Screen Printers, Digital Artists, Promotional Item Manufactures, Embroiderers, Advertising Agencies and many more to become more productive and efficient.</p>
                    <a class="btn-started btn-hover" href="https://printafill.com/" target="_blank">Get Started</a>
                  </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                  <div class="hero__right-6">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/comp1.gif" alt="Hero Image" width="700">
                  </div>
                </div>
              </div>
            </div>
        
          </section>
          <!-- Hero area end -->


          <!-- Workflow area start -->
          <section class="workflow__area-4">
            <div class="container  pt-100 pb-130">
          

              <div class="row animation_workflow_6">
                <div class="col-xxl-12">
                  <div class="title-wrapper-6 text-anim">
                    <h3 class="sec-title-6 title-anim">Perfect for printers!</h3>
                    <p>more possibility with order form

                    </p>
                  </div>
                </div>  
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/09.png" alt="Work Image">
                    <h4 class="workflow__title-4">Unlimited Users</h4>
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/10.png" alt="Work Image">
                    <h4 class="workflow__title-4">Unlimited File Upload</h4>                   
                  </div>
                </div>
               
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/13.png" alt="Work Image">
                    <h4 class="workflow__title-4">Artwork Approval</h4>
                  </div>
                </div>
                 <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/15.png" alt="Work Image">
                    <h4 class="workflow__title-4">Gift Card Generator</h4>                   
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/16.png" alt="Work Image">
                    <h4 class="workflow__title-4">Coupon Generator</h4>                   
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/14.png" alt="Work Image">
                    <h4 class="workflow__title-4">Customized Pricing Tool</h4>                   
                  </div>
                </div>
                 <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/11.png" alt="Work Image">
                    <h4 class="workflow__title-4">Mobile Responsive Design</h4>                   
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="workflow__item-4">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/12.png" alt="Work Image">
                    <h4 class="workflow__title-4">Outsource Dedicated Designers</h4>                   
                  </div>
                </div>
               
              </div>
            </div>
          </section>
          <!-- Workflow area end -->
          <!-- Solution area start -->
          <section class="solution__area-4">
            <div class="container">
              <div class="row">
                <div class="col-xxl-6 offset-xxl-6 col-xl-6 offset-xl-6 col-lg-6 offset-lg-6 col-md-6 offset-md-6">
                  <div class="solution__content">
                    <h3 class="sec-title-6 title-anim">More Features</h3>
                    <p style="color: #fff;">
                      Our “Key Features” will allow you to Save Time, Minimize Errors, Store All Data in Single Location, Achieve a seamless flow from Start to Finish, Your Designers / Printers will not see Customer Details.
                    </p>
                    <ul class="solution__list title-anim">
                      <li> Automated Workflow</li>
                      <li>Chat Module</li>
                      <li>Order / Quotation Notes</li>
                     
                      <li>Loyalty Program</li>
                      <li>Receive Payments Online</li>
                      <li>Inventory Management</li>
                      <li>Advanced Reporting Tools</li>
                      <li>In-App Notification Alerts</li>
                      <li> Messaging Tools</li>
                      <li> Dedicated Portals</li>
                      <li> Interactive Calendar</li>
                      <li> Custom Store URL</li>
                      <li> Advertising Revenue Generator*</li>
                      <li>Sales Tax Manager</li>
                      <li>Shipping Integration</li>
                       <li>Confidential Designer / Printer Portals*</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </section>
          <!-- Solution area end -->


          <!-- Blog area start -->
          <section class="blog__area-4 blog__animation">
            <div class="container g-0  pt-150 pb-150">
            

              <div class="row">
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <div class="sec-title-wrapper text-anim">
                    <h2 class="sec-subtile-6">Premium Features</h2>
                    <h3 class="sec-title-6 title-anim">Printafill</h3>
                    <p>Made by The Printers for The Printers!</p>
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <article class="blog__item-4">
                    <div class="blog__img-4">
                      <a href="#">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/03.png" alt="Blog Image">
                      </a>
                    </div>
                    <h5><a href="#" class="blog__title-4">Notifications</a></h5>
                    <p> Advanced Notification Alert system that will help Store Owner, Employees, Customers and Designers stay in the loop.</p>
                  </article>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <article class="blog__item-4">
                    <div class="blog__img-4">
                      <a href="#">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/04.png" alt="Blog Image">
                      </a>
                    </div>
                    <h5><a href="#" class="blog__title-4">Smart Notes</a></h5>
                    <p> Communicate with your staff and minimize errors by using customized Notes Module.</p>
                  </article>
                </div>
                <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                  <article class="blog__item-4">
                    <div class="blog__img-4">
                      <a href="#">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/04.svg" alt="Blog Image">
                      </a>
                    </div>
                    <h5><a href="#" class="blog__title-4">Chat Module</a></h5>
                    <p> Answer your Customers, Designers, Printers and Offsite Contractors instantly by using our robust easy-to-use Chat Module.</p>
                  </article>
                </div>

               
              </div>
            </div>
          </section>
          <!-- Blog area end -->

          <!-- CTA area start -->
          <div class="cta__area-4">
            <div class="container g-0  pb-150">             

              <div class="cta__inner-4">
                <div class="row">
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="cta__content-4">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/4/bottomtop.png" alt="Cta Image">
                    </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="cta__content-4">
                      <h2 class="cta__title-4 title-anim">Request a personalized demo of Printafill</h2>
                    </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="cta__content-4 text-anim">
                      <p>We look forward to showing you how our intelligent system significantly saves time and makes money for you.</p>
                      <a class="btn-started" href="https://printafill.com/" target="_blank">Contact Us<span><i
                            class="fa-solid fa-arrow-right"></i></span></a>
                    </div>
                  </div>
                </div>

                <img src="<?php echo base_url(); ?>assets/frontend/imgs/shape/21.png" alt="shape Image" class="cta-shape">
                <img src="<?php echo base_url(); ?>assets/frontend/imgs/shape/22.png" alt="shape Image" class="cta-shape-2">
              </div>
            </div>
          </div>
          <!-- CTA area end -->

        </div>

      </main>


      <!-- Footer area start -->
      	<?php
            $this->load->view('frontend/includes/footer'); 
      	?>
      <!-- Footer area end -->

    </div>
  </div>



  <!-- All JS files -->
  	<?php
      $this->load->view('frontend/includes/foot'); 
    ?>


</body>


</html>