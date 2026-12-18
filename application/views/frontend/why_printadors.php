<!DOCTYPE html>
<html lang="en">


<head>
    <?php 
      $data['title'] = 'Printadors - Unlimited Graphic Design Solution';
      $this->load->view('frontend/includes/head',$data); 
    ?>
    <style>
      .pt-40{
        padding-top: 40px;
      }
      .pb-40{
        padding-bottom: 40px;
      }
      .service__item-7 {
        padding-bottom: 50px;
        position: relative;
        z-index: 1;
      }
    </style>
    <style>
      #more {
        display: none;
      }
      #more1 {
        display: none;
      }
      #more2 {
        display: none;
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

        <!-- Development area start -->
        <section class="development__area">
          <div class="container g-0 pt-130 pb-150">
            <div class="line-3"></div>
            <div class="row">
              <div class="col-xxl-5 col-xl-5 col-lg-5 col-md-5">
                <div class="sec-title-wrapper pt-40 pb-40">
                  <h2 class="sec-title animation__char_come">Manage all your projects on one simple platform</h2>
                </div>
              </div>
              <div class="col-xxl-7 col-xl-7 col-lg-7 col-md-7">
                <div class="development__wrapper">
                  <div class="pt-40 ">
                    <p>Our team comprises skilled and creative individuals who bring fresh and innovative perspectives to every project and consistently deliver designs that resonate with your audience. Printadors graphic design subscription service depends on your specific needs and preferences. Here are some reasons why individuals and businesses might choose Printadors:</p>
                  </div>
                  
                </div>
              </div>
              <div class="col-xxl-12 col-xl-12 col-lg-12 col-md-12">
                <div class="development__img">
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/whyprintadorsbanner-01-01.jpg" alt="Printadors" data-speed="auto">
                </div>
              </div>
              <!-- <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                <div class="development__img">
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/main-img3.png" alt="Printadors">
                </div>
              </div> -->
            </div>
          </div>
        </section>
        <!-- Development area end -->


        <!-- Workflow area start -->
        <section class="workflow__area-6">
          <div class="container g-0  pb-40">
            <div class="line-3"></div>
            <div class="workflow__wrapper-6">
              <div class="row">
                <!-- <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Apparel Design and Print</h6>
                    <p>At Printador, we specialize in designing for apparel. We provide actual screen print files complete with color separation, ensuring a seamless process from design to print. All you have to do is burn the screen and print it on T-shirts, joggers, hoodies, and more. Additionally, our expertise extends to setting up files for both Direct-to-Film (DTF) and Direct-to-Garment (DTG) printing, catering to all your printing needs with precision and professionalism.
                    </p>
                  </div>
                </div> -->
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Consistent Design</h6>
                    <p>With a dedicated team at Printadors, you can maintain a consistent look and feel across all your design materials. The designers assigned to your account become familiar with your brand guidelines, ensuring coherence in your visual identity.
                    </p>
                  </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Variety of Design Services</h6>
                    <p>Printadors typically covers a broad range of graphic design services, from social media graphics and marketing materials to website graphics and more. This versatility can be beneficial for businesses with diverse design needs.
                    </p>
                  </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Affordable Excellence</h6>
                    <p>Quality design shouldn't come with a hefty price tag. At Printador, we offer competitive pricing without compromising the caliber of our work. Our subscription model, which provides unlimited graphic design services<span id="dots">...</span><span id="more"> for a fixed monthly fee, is the most preferred option among our clients. This cost-effective approach outshines the expense of hiring a full-time in-house designer. Additionally, we offer a Pay-as-You-Go option for those who prefer flexibility.</span> <a href="javascript:void(0);" onclick="myFunction()" id="myBtn" class="ml-auto">Read more</a>
                    </p>
                  </div>
                </div>

                

              </div>

            </div>
          </div>
        </section>
         <section class="workflow__area-6">
          <div class="container g-0  pb-40">
            <div class="line-3"></div>
            <div class="workflow__wrapper-6">
              <div class="row">
                  

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Client-Centric Approach</h6>
                    <p>We prioritize understanding your unique needs and tailor our services to ensure your satisfaction.
                    </p>
                  </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Timely Delivery</h6>
                    <p>We understand the importance of deadlines and are committed to delivering high-quality results within agreed-upon timelines.
                    </p>
                  </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Transparent Process</h6>
                    <p>Track the progress of your projects effortlessly through our user-friendly platform, ensuring a seamless experience from start to finish.
                    </p>
                  </div>
                </div>

                                              
              </div>              
            </div>
          </div>
        </section>
        <section class="workflow__area-6">
          <div class="container g-0 " style="padding-bottom:60px;">
            <div class="line-3"></div>
            <div class="workflow__wrapper-6">
              <div class="row">
                

                 <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Scalability</h6>
                    <p>Printador's subscription model allows for scalability. Whether you have occasional design needs or a continuous stream of projects, you can adjust your subscription to match your requirements.
                    </p>
                  </div>
                </div>
                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Saves Time</h6>
                    <p>Instead of spending time searching for and managing individual freelancers or in-house designers, Printadors handles the coordination and execution of design tasks, saving you time and effort.
                    </p>
                  </div>
                </div>

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">No Hiring Hassles</h6>
                    <p>Hiring and onboarding designers can be time-consuming and resource-intensive. Printador's subscription service eliminates the need for recruitment and HR processes.
                    </p>
                  </div>
                </div>
                
              </div>
            </div>
          </div>
        </section>

        <section class="workflow__area-6">
          <div class="container g-0 " style="padding-bottom:60px;">
            <div class="line-3"></div>
            <div class="workflow__wrapper-6">
              <div class="row">
                 
                

                <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-4">
                  <div class="workflow__slide-6">
                    <h6 class="workflow__title-6">Seamless Online Experience</h6>
                    <p>Our website is fully automated, offering a seamless experience for all your design needs. Share files, approve or decline artwork directly from your mobile device, and easily share the artwork with others for their input.<span id="dots1">...</span><span id="more1"> You can view, approve, or decline the artwork from anywhere in the world, at any time of the day. Once finalized, download the completed files at your convenience. Our platform is designed to make the process efficient and hassle-free, ensuring you have control and flexibility every step of the way.</span> <a href="javascript:void(0);" onclick="myFunction1()" id="myBtn1" class="ml-auto">Read more</a>
                    </p>
                  </div>
                </div>


              </div>
            </div>
          </div>
        </section>

        <!-- Workflow area end -->
        <!-- Service detail area start -->
         <section class="service__area-7 pt-40">
          <div class="container">
            <div class="row">
              <div class="col-xxl-12">
                <div class="cta__content pb-100">
                  <!-- <p class="cta__sub-title"></p> -->
                  <h2 class="cta__title title-anim pb-40" >Our Services </h2>
                  <p>Printadors is a graphic design subscription service that provides unlimited graphic design tasks for a fixed monthly fee. The specific services offered by Printadors can vary, but they generally cover a wide range of graphic design needs. Here are some common services that Printadors may offer:</p>
                </div>
              </div>
              <div class="col-xxl-12">
                <div class="service__items-7 animation_service_7">
                  <div class="service__item-7 ">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/socialmediagaphics.png" alt="Service Icon" width="100px;">
                    </div>                     
                    <a href="#">
                      <h3 class="service__title-7">Social Media Graphics</h3>
                    </a>
                    <p>Design of graphics for various social media platforms, including Facebook, Instagram, Twitter, LinkedIn, etc. This may include posts, covers, and advertisements.
                    </p>                   
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/marketingmaterials.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Marketing  Materials </h3>
                    </a>
                    <p>Creation of marketing collateral such as flyers, brochures, banners, posters, and other promotional materials.
                    </p>                    
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/wensitegraphics.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Website  Graphics</h3>
                    </a>
                    <p>Development of graphics for websites, including banners, icons, buttons, and other web elements.
                    </p>                   
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/presentation.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Presentations </h3>
                    </a>
                    <p>Designing slides for presentations, whether for business meetings, conferences, or educational purposes.
                    </p>
                    
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/printmaterials.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Print Materials</h3>
                    </a>
                    <p>Design for various print materials, including stationery, packaging, and merchandise.
                    </p>
                   
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/socialmediagaphics.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Infographics</h3>
                    </a>
                    <p>Creation of visually appealing infographics to convey information in a clear and engaging manner.
                    </p>
                  </div>
                   <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/email.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Email Marketing <br/>Graphics</h3>
                    </a>
                    <p>Designing graphics for email marketing campaigns, newsletters, and email templates.
                    </p>
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/customeillustration.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Custom Illustrations</h3>
                    </a>
                    <p>Providing custom illustrations to enhance visual appeal and convey specific messages.</p>
                  </div>
                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/uiux.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">UI/UX Design Elements</h3>
                    </a>
                    <p>Creating user interface (UI) and user experience (UX) design elements for websites and applications.</p>                   
                  </div>

                  <div class="service__item-7">
                    <div class=" ">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/why/apparel-print.png" alt="Service Icon" width="100px;">
                    </div> 
                    <a href="#">
                      <h3 class="service__title-7">Apparel Design and Print</h3>
                    </a>
                    
                    <p>At Printador, we specialize in designing for apparel. We provide actual screen print files complete with color separation<span id="dots2">...</span><span id="more2"> , ensuring a seamless process from design to print. All you have to do is burn the screen and print it on T-shirts, joggers, hoodies, and more. Additionally, our expertise extends to setting up files for both Direct-to-Film (DTF) and Direct-to-Garment (DTG) printing, catering to all your printing needs with precision and professionalism.</span> <a href="javascript:void(0);" onclick="myFunction2()" id="myBtn2" class="ml-auto">Read more</a>
                    </p>                        
                  </div>
                  <div class="service__item-7">
                                            
                  </div>
                  <div class="service__item-7">
                                        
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

    <script type="text/javascript">
      function myFunction() {
        var dots = document.getElementById("dots");
        var moreText = document.getElementById("more");
        var btnText = document.getElementById("myBtn");

        if (dots.style.display === "none") {
          dots.style.display = "inline";
          btnText.innerHTML = "Read more"; 
          moreText.style.display = "none";
        } else {
          dots.style.display = "none";
          btnText.innerHTML = "Read less"; 
          moreText.style.display = "inline";
        }
      }
      function myFunction1() {
        var dots = document.getElementById("dots1");
        var moreText = document.getElementById("more1");
        var btnText = document.getElementById("myBtn1");

        if (dots.style.display === "none") {
          dots.style.display = "inline";
          btnText.innerHTML = "Read more"; 
          moreText.style.display = "none";
        } else {
          dots.style.display = "none";
          btnText.innerHTML = "Read less"; 
          moreText.style.display = "inline";
        }
      }
      function myFunction2() {
        var dots = document.getElementById("dots2");
        var moreText = document.getElementById("more2");
        var btnText = document.getElementById("myBtn2");

        if (dots.style.display === "none") {
          dots.style.display = "inline";
          btnText.innerHTML = "Read more"; 
          moreText.style.display = "none";
        } else {
          dots.style.display = "none";
          btnText.innerHTML = "Read less"; 
          moreText.style.display = "inline";
        }
      }
    </script>
</body>


</html>