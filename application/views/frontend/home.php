<!DOCTYPE html>
<html lang="en">


  <head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
      <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
      <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style>
      .feature__content-btm { 
    gap: 80px;
}
.service__item-title {
    font-size: 50px;
   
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


    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <div class="home-wrapper-4">
            <!-- Hero area start -->
            <section class="hero__area-6">
              <div class="container g-0">
                <div class="row">
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                    <div class="hero__content-6 hero__six_anim">
                      <img class="hero__arrow-icon" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/arrow-icon.png" alt="Arrow Icon"> 
                      <h1 class="hero__title-6 ">We Work <br> Your Ideas </h1>
                      <p>Welcome to Printadors, your ultimate destination for unlimited graphic design solutions! At Printadors, we specialize in a wide array of design services including caricatures, color separation for screen printing, logo design, flyers, brochures, business decks, social media posts, UI/UX designs, and much more. Our talented team is dedicated to bringing your vision to life with creativity, precision, and a commitment to excellence. Let Printadors transform your ideas into stunning visuals that captivate and inspire.</p>
                      <a class="btn-started btn-hover" href="<?php echo base_url(); ?>register">Register</a>
                    </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                    <div class="hero__right-6">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/main-img2.png" alt="Hero Image" width="650px;">
                    </div>
                  </div>
                </div>
              </div>
              <img class="hero__shape" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/hero-shape.png" alt="Shape Image">
              <img class="hero__shape-2" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/hero-shape-2.png" alt="Layout">
              <img class="hero__shape-3" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/hero-shape-3.png" alt="Star Icon">
              <img class="shape-4" src="<?php echo base_url(); ?>assets/frontend/imgs/shape/20.png" alt="Star Icon">
            </section>
            <!-- Hero area end -->


            <!-- Workflow area start -->
            <!-- <section class="workflow__area-4">
              <div class="container line_4 pt-100 pb-130">
                <div class="line-col-4">
                  <div></div>
                  <div></div>
                  <div></div>
                  <div></div>
                </div>

                <div class="row animation_workflow_6">
                  <div class="col-xxl-12">
                    <div class="title-wrapper-6 text-anim">
                      <h2 class="sec-subtile-6">Processing</h2>
                      <h3 class="sec-title-6 title-anim">How we work</h3>
                      <p>Adjust your design through a wide range of theme options in the <br> development and instantly.
                      </p>
                    </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="workflow__item-4">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/1.png" alt="Work Image">
                      <h4 class="workflow__title-4">Teamwork</h4>
                      <p>Modern and unique design practically point of view, it risks not meeting the huge expectations
                      </p>
                    </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="workflow__item-4">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/2.png" alt="Work Image">
                      <h4 class="workflow__title-4">Networking</h4>
                      <p>Using year-over-year design and latest techs, we will ensure that your new website will be
                        visible
                      </p>
                    </div>
                  </div>
                  <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                    <div class="workflow__item-4">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/3.png" alt="Work Image">
                      <h4 class="workflow__title-4">Exposure</h4>
                      <p>Brand strategy tools are made size for marketing teams taken possession of global strategy</p>
                    </div>
                  </div>
                </div>
              </div>
            </section> -->
            <section class="woocomerce__feature category-feature woocomerce-padding wc_category_products">
              <div class="woocomerce__feature-top">
                <p class="woocomerce__feature-title">Check out more of our work samples</p>
                <div class="woocomerce__feature-rightwrapper">
                  <div class="woocomerce__feature-arrowwrapper">
                    <div class="swiper-button-narrow"><img src="<?php echo base_url(); ?>assets/frontend/imgs/woocomerce/arrow-left.png" alt="prev"></div>
                    <div class="swiper-button-parrow"><img src="<?php echo base_url(); ?>assets/frontend/imgs/woocomerce/arrow-right.png" alt="prev"></div>
                  </div>
                  <a class="woocomerce__feature-viewall" href="<?php echo base_url(); ?>our_works">View all</a>
                </div>
              </div>

              <div class="woocomerce__category">
                <div class="swiper category-active">
                  <div class="swiper-wrapper">
                    <!-- Slides -->
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/1.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Logo Design</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Logo</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/2.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Banner</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Banner Design</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/3.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Infographics</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Infographics</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/4.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Social Media Post</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Social Media Post</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/5.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Apperal Design</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Apperal Design</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/6.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Flyers</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Flyers</a> </h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/7.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Standee Design</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Standee Design</a> </h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/8.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Book Cover Page</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Book Cover Page</a></h2> -->
                        </div>
                      </div>
                    </div>
                    <div class="swiper-slide">
                      <div class="woocomerce__category-item">
                        <div class="woocomerce__category-thumb">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/9.jpg" alt="product-img">
                          <!-- <a class="woocomerce__category-hover" href="#">Promotional</a> -->
                        </div>
                        <div class="woocomerce__category-content">
                          <!-- <h2 class="woocomerce__category-title"><a href="#">Promotional</a></h2> -->
                        </div>
                      </div>
                    </div>                
                  </div>
                </div>
              </div>
            </section>
            <!-- Workflow area end -->
            <!-- Feature area start -->
            <section class="feature__area-6">
              <div class="container ">
                <!-- <div class="line-col-4">
                  <div></div>
                  <div></div>
                  <div></div>
                  <div></div>
                </div> -->
                <div class="row">
                  <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-6">
                    <div class="feature__content mb-3" style="padding-top: 120px !important">
                      <!-- <h2 class="sec-subtile-6">Features</h2> -->
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/sidegraphic.png" alt="Features Image" width="500px;">
                    </div>
                  </div>
                  <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-6">
                    <div class="feature__content-right mb-5">
                      <h4 class="feature__title-6">Creativity</h4>
                      <p>At Printadors, we believe in the power of design to transform ideas into impactful visual experiences.</p>
                      <p> Our team of passionate and talented professionals is committed to delivering creative solutions that not only meet but exceed our clients' expectations.</p>
                      <img class="feature__img-1" src="<?php echo base_url(); ?>assets/frontend/imgs/feature/4/1.png" alt="Icon">
                      <img class="feature__img-2" src="<?php echo base_url(); ?>assets/frontend/imgs/feature/4/2.png" alt="Icon" height="80px;">
                      <img class="feature__img-3" src="<?php echo base_url(); ?>assets/frontend/imgs/feature/4/3.png" alt="Icon">
                    </div>
                    <div class="col-xxl-12 col-xl-12 col-lg-6 col-md-12 mb-3">
                      <div class="feature__content-btm">
                        <div class="feature__content-item fade_bottom_4">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/feature/4/icon-1.png" alt="Features Image">
                          <h5>Client-Centric Approach</h5>
                          <p>We prioritize understanding your unique needs and tailor our services to ensure your satisfaction.</p>
                        </div>
                        <div class="feature__content-item fade_bottom_4">
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/feature/4/icon-2.png" alt="Features Image">
                          <h5>Timely Delivery</h5>
                          <p>We understand the importance of deadlines and are committed to delivering high-quality results within agreed-upon timelines.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                    <div class="feature__content">
                      <!-- <img src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/sidegraphic.png" alt="Features Image" width="400px;"> -->
                    </div>
                  </div>
                  
                </div>
              </div>
            </section>
            <!-- Feature area end -->
            <section class="workflow__area">
              <div class="container g-0  pt-140 pb-140">
                <div class="line-3"></div>
                <div class="row">
                  <div class="col-xxl-12">
                    <div class="sec-title-wrapper">
                      <h2 class="sec-sub-title title-anim">Workflow</h2>
                      <h3 class="sec-title title-anim">How we work</h3>
                    </div>
                  </div>

                  <div class="col-xxl-12">
                    <div class="swiper workflow__slider ">
                      <div class="swiper-wrapper">
                          <div class="swiper-slide workflow__slide fade_left">
                          <h4 class="workflow__step">step 01</h4>
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/1a.png" alt="Work Image" style="padding-bottom: 20px;">
                          <h6 class="workflow__title">Register</h6>
                          <p>Registering is the first step towards unlocking a world of possibilities. Join our community and enjoy personalized experiences.</p>
                        </div>
                        <div class="swiper-slide workflow__slide fade_left">
                          <h4 class="workflow__step" >step 02</h4>
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/2a.png" alt="Work Image" style="padding-bottom: 20px;">
                          <h6 class="workflow__title">Select your plan</h6>
                          <p>Explore our subscription options tailored to meet your needs. Unlock premium features and elevate your experience.</p>
                        </div>
                        <div class="swiper-slide workflow__slide fade_left">
                          <h4 class="workflow__step">step 03</h4>
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/3a.png" alt="Work Image" style="padding-bottom: 20px;">
                          <h6 class="workflow__title">Describe your project</h6>
                          <p>Provide a brief overview of your project. Share your ideas, preferences, and goals. Let's bring your vision to life!</p>
                        </div>
                        <div class="swiper-slide workflow__slide fade_left">
                          <h4 class="workflow__step">step 04</h4>
                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/4a.png" alt="Work Image" style="padding-bottom: 20px;">
                          <h6 class="workflow__title">You've Got a Design</h6>
                          <p>Our designers are working on bringing your vision to reality. Stay tuned for updates. Your design journey is in progress.</p>
                        </div>                  
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>

            <!-- faq area start -->
            <section class="faq__area-4 pt-150 pb-150" style="background-image: url(<?php echo base_url(); ?>assets/frontend/imgs/bg/grey-block-bg.png);background-position: center;background-size:auto">
              <div class="container g-0">
                <div class="row">
                  <div class="col-xxl-8 col-xl-8 col-lg-7 col-md-6">
                    <div class="faq__sec-title text-anim">
                      <h2 class="sec-subtile-6">Expertise</h2>
                      <h3 class="sec-title-6 title-anim">"Where Creativity Meets Precision"</h3>
                      <p>Grow brands through bold, strategic creative</p>
                      <a class="btn-view" href="<?php echo base_url(); ?>why_printadors">Know More <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                  </div>

                  <div class="col-xxl-4 col-xl-4 col-lg-5 col-md-6">
                    <div class="faq__list-4">
                      <div class="accordion" id="accordionExample">
                        <div class="accordion-item fade_bottom_3">
                          <h2 class="accordion-header" id="headingOne">
                            <button class="accordion-button " type="button" data-bs-toggle="collapse"
                              data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                              Designs That Inspire
                            </button>
                          </h2>
                          <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              <p>At Printadors, we believe in the power of exceptional design. Whether you need a captivating logo, eye-catching flyers, or a comprehensive business deck, our team delivers top-notch solutions tailored to your needs. Our unlimited design service ensures you get the perfect design, every time.</p>
                            </div>
                          </div>
                        </div>

                        <div class="accordion-item fade_bottom_3">
                          <h2 class="accordion-header" id="headingTwo">
                            <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                              data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                              Bringing Your Vision to Life
                            </button>
                          </h2>
                          <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              <p>Elevate your brand with Printadors' expert graphic design services. From social media posts that engage your audience to UI/UX designs that enhance user experience, we provide creative solutions that make a lasting impression. Discover the difference with Printadors.</p>
                            </div>
                          </div>
                        </div>

                        <div class="accordion-item fade_bottom_3">
                          <h2 class="accordion-header" id="headingThree">
                            <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                              data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                              Unlimited Possibilities, Unmatched Quality
                            </button>
                          </h2>
                          <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              <p>Printadors is more than just a design company; we are your creative partners. Our commitment to quality and innovation means you receive designs that not only look great but also drive results. Let us help you stand out in a crowded market with designs that truly reflect your brand's identity.</p>
                            </div>
                          </div>
                        </div>

                        <!-- <div class="accordion-item fade_bottom_3">
                          <h2 class="accordion-header" id="headingFour">
                            <button class="accordion-button  collapsed" type="button" data-bs-toggle="collapse"
                              data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                              Design should enrich our day
                            </button>
                          </h2>
                          <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                            data-bs-parent="#accordionExample">
                            <div class="accordion-body">
                              <p>Our design services starts and ends with a best-in-class experience strategy that builds
                                brands. Through a process of iteration and prototyping design interfaces that bring joy to
                                people</p>
                            </div>
                          </div>
                        </div> -->
                      </div>
                    </div>
                  </div>
                </div>
                <img class="faq__img6-1" src="<?php echo base_url(); ?>assets/frontend/imgs/bg/4/1.png" alt="Shape">
                <img class="faq__img6-2" src="<?php echo base_url(); ?>assets/frontend/imgs/bg/4/2.png" alt="Shape">
              </div>
            </section>
            <!-- faq area end -->
          
            <!-- Service area end -->
            <section class="service__area-4">
              <div class="container g-0 pt-150 pb-140">
                <!-- <div class="line-col-4">
                  <div></div>
                  <div></div>
                  <div></div>
                  <div></div>
                </div> -->

                <div class="row">
                  <div class="col-xxl-5 col-xl-5 col-lg-6 col-md-6">
                    <div class="service__left-6">
                      <h2 class="sec-subtile-6">Category</h2>
                      <h3 class="sec-title-6 title-anim">Our full <br> creative services <br> for you</h3>
                    </div>
                  </div>
                  <div class="col-xxl-7 col-xl-7 col-lg-6 col-md-6">
                    <div class="service__right-4">
                      <p>At Printadors, we are continuously shaping the future by crafting the next generation of designs, brands, and services with a unique blend of creativity and innovation.</p>
                      <a class="btn-view" href="<?php echo base_url(); ?>why_printadors">View All Services <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                  </div>
                </div>
                <div class="service__inner-4">
                  <div class="row">
                    <div class="col-xxl-5 col-xl-5 col-lg-6 col-md-6">
                      <div class="service__img-left">
                        <img src="<?php echo base_url(); ?>assets/frontend/imgs/service/4/graphic1.png" alt="Service" width="500px">
                      </div>
                    </div>
                    <div class="col-xxl-7 col-xl-7 col-lg-6 col-md-6">
                      <div class="service__list-4">
                        <div class="service__item-4 fade_bottom_2">
                          <div class="service__item-number">
                            <span>01</span>
                          </div>
                          <div class="service__title-wrapper-4">
                            <h4><a class="service__item-title" href="javascript:void(0);">Social Media Graphics</a></h4>
                          </div>
                          <div class="service__item-icon">
                            <a href="javascript:void(0);"><i class="fa-solid fa-arrow-right"></i></a>
                          </div>
                        </div>
                        <div class="service__item-4 fade_bottom_2">
                          <div class="service__item-number">
                            <span>02</span>
                          </div>
                          <div class="service__title-wrapper-4">
                            <h4><a class="service__item-title" href="javascript:void(0);">Marketing Materials</a></h4>
                          </div>
                          <div class="service__item-icon">
                            <a href="javascript:void(0);"><i class="fa-solid fa-arrow-right"></i></a>
                          </div>
                        </div>
                        <div class="service__item-4 fade_bottom_2">
                          <div class="service__item-number">
                            <span>03</span>
                          </div>
                          <div class="service__title-wrapper-4">
                            <h4><a class="service__item-title" href="javascript:void(0);">UI/UX Design</a></h4>
                          </div>
                          <div class="service__item-icon">
                            <a href="javascript:void(0);"><i class="fa-solid fa-arrow-right"></i></a>
                          </div>
                        </div>
                        <div class="service__item-4 fade_bottom_2">
                          <div class="service__item-number">
                            <span>04</span>
                          </div>
                          <div class="service__title-wrapper-4">
                            <h4><a class="service__item-title" href="javascript:void(0);">Branding Elements</a></h4>
                          </div>
                          <div class="service__item-icon">
                            <a href="javascript:void(0);"><i class="fa-solid fa-arrow-right"></i></a>
                          </div>
                        </div>
                         <div class="service__item-4 fade_bottom_2">
                          <div class="service__item-number">
                            <span>05</span>
                          </div>
                          <div class="service__title-wrapper-4">
                            <h4><a class="service__item-title" href="javascript:void(0);">Website Graphics</a></h4>
                          </div>
                          <div class="service__item-icon">
                            <a href="javascript:void(0);"><i class="fa-solid fa-arrow-right"></i></a>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section>
            <!-- Service area end -->

            <!-- Testimonial area start -->
            <!-- <section class="testimonial__area-4 ">
              <div class="container g-0">

                <div class="row">
                  <div class="col-xxl-12">
                    <div class="testimonial__sec-title text-anim">
                      <h2 class="sec-subtile-6">Testimonials</h2>
                      <h3 class="sec-title-6 title-anim">Clients feedback</h3>
                      <p>Trusted by Leading Advertising, Printing, and Technology Companies for All Their Graphic Design Needs</p>
                    </div>
                  </div>
                  <div class="swiper testimonial__slider-4">
                    <div class="swiper-wrapper">
                      <div class="swiper-slide testimonial__slide-4">
                        <img class="testimonial__img-4" src="<?php echo base_url(); ?>assets/frontend/imgs/testimonial/4/1.jpg" alt="Testimonial Image">
                        <div class="testimonial__info-4">
                          <h4 class="testimonial__feedback-4">Design Quality</h4>
                          <p>Our philosophy is built on people who are addicted on creating, learning, and growing
                            together, which allows us to discover better others miss.</p>
                          <h5 class="testimonial__name-4">Jessica Sherlock</h5>
                          <h6 class="testimonial__role-4">Manager, Oitaka </h6>
                        </div>
                      </div>
                      <div class="swiper-slide testimonial__slide-4">
                        <img class="testimonial__img-4" src="<?php echo base_url(); ?>assets/frontend/imgs/testimonial/4/2.jpg" alt="Testimonial Image">
                        <div class="testimonial__info-4">
                          <h4 class="testimonial__feedback-4">Clean Code</h4>
                          <p>I am very glod happy with this theme, the website loads much faster than any other theme I
                            have used so far clean code and responsive layout.</p>
                          <h5 class="testimonial__name-4">Sharoon Kavin</h5>
                          <h6 class="testimonial__role-4">CEO, Sharoon</h6>
                        </div>
                      </div>
                      <div class="swiper-slide testimonial__slide-4">
                        <img class="testimonial__img-4" src="<?php echo base_url(); ?>assets/frontend/imgs/testimonial/4/3.jpg" alt="Testimonial Image">
                        <div class="testimonial__info-4">
                          <h4 class="testimonial__feedback-4">Instant Support</h4>
                          <p>In the next time I hire Axtra as they helping innovators and brands through cultural insight,
                            strategiccal vision, and innovation and look too beyond.</p>
                          <h5 class="testimonial__name-4">Sharly Mehroon</h5>
                          <h6 class="testimonial__role-4">Manager, Kavitan</h6>
                        </div>
                      </div>
                    </div>
                    <div class="testimonial__btn-4">
                      <div class="next-button swipper-btn"><i class="fa-solid fa-arrow-left"></i></div>
                      <div class="prev-button swipper-btn"><i class="fa-solid fa-arrow-right"></i></div>
                      <div class="pagination testimonial__pagination-4">
                        <div class="pag"></div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </section> -->
            <!-- Testimonial area end -->

            <section class="testimonial__area-4 ">
              <div class="container g-0">

                <div class="row">
                  <div class="col-xxl-12">
                    <div class="testimonial__sec-title text-anim" style="padding-bottom: 30px;">
                      <h2 class="sec-subtile-6">Our Other Amazing Products</h2>
                      <!-- <h3 class="sec-title-6 title-anim">Clients feedback</h3>
                      <p>Trusted by Leading Advertising, Printing, and Technology Companies for All Their Graphic Design Needs</p> -->
                    </div>
                  </div>
                  <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                  <div class="hero__content-6 hero__six_anim" style="padding-top: 60px !important;">
                    <img class="hero__arrow-icon" src="<?php echo base_url(); ?>assets/frontend/imgs/hero/4/arrow-icon.png" alt="Arrow Icon">
                     <img src="<?php echo base_url(); ?>assets/frontend/imgs/printafill.png" alt="Printafill">
                    <h1 class=" title-anim" style="font-size: 48pt;"> - An Intelligent Print  Store Management System! </h1>
                    <p class="text-anim">Printafill is an intelligent system that not only significantly saves time, but also makes money for you. The app helps Screen Printers, Digital Artists, Promotional Item Manufactures, Embroiderers, Advertising Agencies and many more to become more productive and efficient.</p>
                    <a class="btn-started btn-hover" href="<?php echo base_url(); ?>other_products" target="_blank">Read More</a>
                  </div>
                </div>
                <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                  <div class="hero__right-6" style="padding-top: 0px !important;">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/comp1.gif" alt="Hero Image" width="700">
                  </div>
                </div>
                </div>
              </div>
            </section>

            <!-- <section class="hero__area-6">
            <div class="container g-0 ">          
              <div class="row">

                <div class="col-xxl-12">
                    <div class="testimonial__sec-title text-anim">
                      <h2 class="sec-subtile-6">Testimonials</h2>
                      <h3 class="sec-title-6 title-anim">Clients feedback</h3>
                      <p>Trusted by Leading Advertising, Printing, and Technology Companies for All Their Graphic Design Needs</p>
                    </div>
                  </div>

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
        
          </section> -->


            <!-- CTA area start -->
            <div class="cta__area-4">
              <div class="container g-0 pb-110" style="padding-top: 60px;">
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
                        <a class="btn-started" href="<?php echo base_url(); ?>register">Sign Up<span><i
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
  <!-- <script type="text/javascript">
    $( document ).ready(function() {
      swal({
        title: 'Website in Testing Mode!',
        // timer: 5000,
        text: "Our website is currently in Testing Mode",
        // text: 'Activated Successfully!',
        type: 'info'
      });
    });
  </script> -->

</html>