<!DOCTYPE html>
<html lang="en">
<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <style >
      
   </style>
</head>
<body>
  <?php
    $this->load->view('google_analytics_body_tag'); 
  ?>
  <!-- Cursor Animation -->

  <?php 
        $this->load->view('frontend/includes/header',$data); 
      ?>
  <!-- Header area end -->
  <div id="smooth-wrapper">
    <div id="smooth-content">
      <main>
        <!-- Portfolio area start -->
        <section class="portfolio__area-6">
          <div class="container pt-100 pb-140">
            <span class="line-3"></span>
            <div class="zi-9">
              <div class="row">
                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6">
                  <div class="sec-title-wrapper portfolio__title-wrap-6">
                    <div class="">
                      <h2 class="sec-sub-title animation__char_come">Featured</h2>
                      <h3 class="sec-title animation__char_come_long">Work</h3>
                      <p>We combine strategy & technology to solve complex business challenges in the design industry.
                      </p>
                      <a class="btn-started" href="<?php echo base_url(); ?>our_works" style="margin-top: 50px"> <span><i class="fa-solid fa-arrow-left"></i></span> Back to Our Works</a>
                    </div>
                    <div class="portfolio__pagination-6">
                      <span class="portfolio__current">01</span> / 0<span class="portfolio__total"></span>
                    </div>
                  </div>
                </div>
                <div class="col-xxl-8 col-xl-7 col-lg-7 col-md-6">
                  <!-- <div class="row">
                    <div class="float-end" style=" padding-bottom: 30px; margin-top: 70px">
                        <a class="btn-started float-end" href="<?php //echo base_url(); ?>our_works"> <span><i class="fa-solid fa-arrow-left"></i></span> Back to Our Works</a>
                      </div>
                  </div>
                  <div class="row"> -->
                    <div class="portfolio__wrapper-6">
                      <div class="portfolio__list-6">
                        <div class="portfolio__item-6" data-portfitem="1">
                          <a href="<?php echo base_url(); ?>dtg_dtf_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/dtg.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">DTG/DTF</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>
                        <div class="portfolio__item-6" data-portfitem="2">
                          <a href="<?php echo base_url(); ?>logo_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/logo.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Logo Design</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>

                        <div class="portfolio__item-6" data-portfitem="3">
                          <a href="<?php echo base_url(); ?>business_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/vist.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Business Cards</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>

                        <div class="portfolio__item-6" data-portfitem="4">
                          <a href="<?php echo base_url(); ?>screen_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/screen.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Screen Print</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>

                        <div class="portfolio__item-6" data-portfitem="5">
                          <a href="<?php echo base_url(); ?>embroidery_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/emb.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Embroidery</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>

                        <div class="portfolio__item-6" data-portfitem="6">
                          <a href="<?php echo base_url(); ?>caricature_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/cari.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Custom Caricature</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>

                        <div class="portfolio__item-6" data-portfitem="7">
                          <a href="<?php echo base_url(); ?>banner_portfolio">
                            <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/ban.jpg" alt="Portfolio Image" data-speed="0.4">
                            <div class="portfolio__content-6">
                              <h4 class="portfolio__title-6">Retractable Banner</h4>
                              <h5 class="portfolio__date">Click here for more</h5>
                            </div>
                          </a>
                        </div>
                         
                      </div>
                    </div>
                  <!-- </div> -->
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- CTA area start -->
            <div class="cta__area-4">
              <div class="container g-0 pb-110">
                <!-- <div class="line-col-4">
                  <div></div>
                  <div></div>
                  <div></div>
                  <div></div>
                </div> -->

                <div class="cta__inner-4">
                  <div class="row">
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                      <div class="cta__content-4">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/4/bottomtop.png" alt="Cta Image">
                      </div>
                    </div>
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                      <div class="cta__content-4">
                        <h2 class="cta__title-4 title-anim">Let’s make something great together</h2>
                      </div>
                    </div>
                    <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                      <div class="cta__content-4 text-anim">
                        <p>Unlock Unlimited Design Possibilities with Printadors. Join Us Today and Bring Your Vision to Life!</p>
                        <a class="btn-started" href="<?php echo base_url(); ?>register">Sign Up <span><i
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
      </main>

      	<?php
            $this->load->view('frontend/includes/footer'); 
      	?>
    </div>
  </div>
  <!-- All JS files -->
  	<?php
      	$this->load->view('frontend/includes/foot'); 
    ?>

</body>

</html>