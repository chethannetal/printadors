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

         <section class="hero__about">
          <div class="container g-0">
            <!-- <span class="line-3"></span> -->
            <div class="row">
              <div class="col-xxl-12">
                <div class="hero__about-content">
                  <h1 class="hero-title animation__word_come">We’re a full service creative and Design agency, working
                    globally with awesome brands.</h1>
                </div>
              </div>
            </div>
            
          </div>
        </section>
        <!-- Hero area end -->
        <!-- Story area start -->
        <section class="story__area">
          <div class="container g-0">
            <!-- <span class="line-3"></span> -->
            <div class="sec-title-wrapper">

              <div class="row">
                <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                  <h2 class="sec-sub-title title-anim">Graphic Design</h2>
                  <h3 class="sec-title title-anim">About Us</h3>
                </div>
                <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                  <div class="story__text">
                    <p>Welcome to Printadors, Where creativity meets Innovation, Design meets Simplicity, Design meets Scalability and where Creativity knows no Bounds!  We are dynamic and forward thinking company which is dedicated to provide end to end solutions for Graphic designs. We're not just a company; we're your creative partner, dedicated to making your vision come to life through hassle-free and unlimited graphic design services. We are committed to making professional graphic design accessible and stress-free through our innovative subscription model. We understand that great design is crucial for the success of any business. That's why we've crafted a platform that connects you with talented designers, ready to bring your vision to life.
                    </p>
                    <p>At Printadors, we believe in the power of design to transform ideas into impactful visual experiences. Our team of passionate and talented professionals is committed to delivering creative solutions that not only meet but exceed our clients' expectations.</p>
                  </div>
                </div>
              </div>
            </div>
           
          </div>
        </section>
        <!-- Story area end -->
         <!-- Service area start -->
        <section class="service__area pt-110 pb-150">
          <div class="container">
            
            <div class="service__list-wrapper">
              <div class="row">
                <div class="col-xxl-4 col-xl-4 col-lg-0 col-md-0">
                  <div class="service__img-wrapper">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/why3.png" alt="Service Image" class="service__img img-1 active">
                    <img src="<?php echo base_url(); ?>assets/frontend/imgs/about/why4.png" alt="Service Image" class="service__img img-2">
                   
                    <span class="shape-box-1 current"></span>
                    <span class="shape-box-2"></span>
                    <span class="shape-box-3"></span>
                    <span class="shape-box-4"></span>
                  </div>
                </div>
                <div class="col-xxl-8 col-xl-8 col-lg-12 col-md-12">
                  <div class="service__list">
                   
                      <div class="service__item animation_home1_service" data-service="1" >
                        <div class="service__number"><span>01</span></div>
                        <div class="service__title-wrapper">
                          <h4 class="service__title">Our Story</h4>
                        </div>
                        <div class="service__text">
                          <p>At Printadors, our journey began with a simple yet powerful idea: to provide businesses of all sizes with easy access to high-quality graphic design services that are not only creative but also scalable. Inspired by the success of streamlining creative processes, we set out to create a platform that empowers entrepreneurs, startups, and established brands alike.</p>
                        </div>
                        
                      </div>

                    
                      <div class="service__item  animation_home1_service" data-service="2">
                        <div class="service__number"><span>02</span></div>
                        <div class="service__title-wrapper">
                          <h4 class="service__title">Our Mission</h4>
                        </div>
                        <div class="service__text">
                          <p>At Printadors, our mission is to empower businesses and individuals to make a lasting impact through exceptional visual communication. We believe that design is more than aesthetics; it's a powerful tool that can convey stories, evoke emotions, and drive meaningful connections.</p>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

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