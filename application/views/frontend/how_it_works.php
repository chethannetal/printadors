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

        <!-- Service detail area start -->
        <section class="service__detail">
          <div class="container g-0 pb-140 pt-150">
            <div class="line-3"></div>
            <div class="row">
              <div class="col-xxl-12">
                <div class="sec-title-wrapper">
                  <h2 class="sec-title title-anim">Your ultimate destination for unlimited graphic design solutions! </h2>
                </div>
              </div>
              <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-3">
                <div class="service__detail-circle">
                  <span></span>
                </div>
              </div>
              <div class="col-xxl-9 col-xl-9 col-lg-9 col-md-9">
                <div class="service__detail-img">
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/howitworks.jpg" alt="Service detail image">
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/icon/shape-6.png" alt="Service shape image" class="sd-shape">
                </div>
                <div class="service__detail-content">
                  <p>Receive your design within one business day, depending on the complexity. Most projects are completed within a day. Stay updated on the process with regular updates. We provide everything you need for a digitally-driven brand: a clear proposition, conceptual realization, logo, typography, visual identity, tone, motion, and content. We've got it all covered.</p>
                  <p>Getting your brand message out there. We create dynamic campaign creative that engages audiences,
                    wherever they are most talented. Bring your brand to life, communicate your value proposition with
                    agile setup across creativity.</p>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Service detail area end -->
        <section class="workflow__area">
          <div class="container g-0 pt-40 pb-40">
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
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/1.png" alt="Work Image" style="padding-bottom: 20px;">
                      <h6 class="workflow__title">Register</h6>
                      <p>Registering is the first step towards unlocking a world of possibilities. Join our community and enjoy personalized experiences.</p>
                    </div>
                    <div class="swiper-slide workflow__slide fade_left">
                      <h4 class="workflow__step" >step 02</h4>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/2.png" alt="Work Image" style="padding-bottom: 20px;">
                      <h6 class="workflow__title">Select your plan</h6>
                      <p>Explore our subscription options tailored to meet your needs. Unlock premium features and elevate your experience.</p>
                    </div>
                    <div class="swiper-slide workflow__slide fade_left">
                      <h4 class="workflow__step">step 03</h4>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/3.png" alt="Work Image" style="padding-bottom: 20px;">
                      <h6 class="workflow__title">Describe your project</h6>
                      <p>Provide a brief overview of your project. Share your ideas, preferences, and goals. Let's bring your vision to life!</p>
                    </div>
                    <div class="swiper-slide workflow__slide fade_left">
                      <h4 class="workflow__step">step 04</h4>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/4.png" alt="Work Image" style="padding-bottom: 20px;">
                      <h6 class="workflow__title">You've Got a Design</h6>
                      <p>Our designers are working on bringing your vision to reality. Stay tuned for updates. Your design journey is in progress.</p>
                    </div>
                  
                  
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>

        <!-- FAQ area start -->
        <section class="faq__area">
          <div class="container g-0 pb-40">
            <div class="line-3"></div>
            <div class="row">
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
               
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/post.png" alt="FAQ Image" style="width: 100%;">
              </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                <div class="faq__content">
                  <h2 class="faq__title title-anim">Create your design projects</h2>

                  <div class="faq__list">
                    <div class="accordion" id="accordionExample">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                           1. Log In
                          </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Sign in to your account to access the project creation dashboard.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            2.  Start a New Project
                          </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Click on "Start New Project" to begin the project creation process.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            3.  Fill in Project Details
                          </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Provide a concise project name and description. Specify design requirements, preferences, and any unique aspects of your vision.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            4.  Choose Design Specifications
                          </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Select the desired design specifications, including file type, resolution, and dimensions.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            5.  Attach Reference Files (if any)
                          </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Upload any reference materials, branding guidelines, or inspiration files to guide our designers.</p>
                          </div>
                        </div>
                      </div>
                       <div class="accordion-item">
                        <h2 class="accordion-header" id="headingSix">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseSix" aria-expanded="false" aria-controls="collapseSix">
                           6. Confirm and Submit
                          </button>
                        </h2>
                        <div id="collapseSix" class="accordion-collapse collapse" aria-labelledby="headingSix"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Review the project details to ensure accuracy. Click "Submit" to initiate the design process.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
             <div class="row">
               <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                <div class="faq__content">
                  <h2 class="faq__title title-anim">Design Manager will assign the work </h2>

                  <div class="faq__list">
                    <div class="accordion" id="accordionExample">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                           Project Review
                          </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The Design Manager thoroughly reviews the project details, including the client's requirements, specifications, and any attached reference materials.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Skill Assessment
                          </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Assessing the unique skill sets of the design team, the Design Manager matches the project requirements with the expertise of individual designers.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Workload Distribution
                          </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Based on the project's complexity and requirements, the Design Manager strategically distributes tasks among the design team, ensuring a balanced workload.</p>
                            <p>Taking into account project deadlines, the Design Manager establishes realistic timelines for each assigned task to ensure timely completion.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Communication with Designers
                          </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The Design Manager communicates the project details, client expectations, and any specific instructions to the assigned designers, fostering clarity and understanding.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            Feedback and Collaboration
                          </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>Throughout the design process, the Design Manager provides feedback and collaborates with designers to refine and enhance the work, ensuring it aligns with the client's vision.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/designmanager.png" alt="FAQ Image" style="width: 100%;">
              </div>
             
            </div>
            <div class="row">
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
               
                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/thumb/get-your-designs.png" alt="FAQ Image" style="width: 100%;">
              </div>
              <div class="col-xxl-6 col-xl-6 col-lg-6 col-md-6">
                <div class="faq__content">
                  <h2 class="faq__title title-anim">Get Your Design</h2>

                  <div class="faq__list">
                    <div class="accordion" id="accordionExample">
                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingOne">
                          <button class="accordion-button" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                           Final Design Review
                          </button>
                        </h2>
                        <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The assigned designer conducts a final review of the completed design, ensuring it meets the project requirements and aligns with the client's expectations.</p>
                            <p>A thorough quality check is performed to assess the design's accuracy, visual appeal, and adherence to any specified guidelines.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingTwo">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            Revision Implementation (if required)
                          </button>
                        </h2>
                        <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>If there are client-requested revisions or feedback, the designer implements the necessary changes to refine the design.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingThree">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            Approval Request
                          </button>
                        </h2>
                        <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The designer seeks approval from the Customer or relevant stakeholders, ensuring that the final design is ready. The completed design is presented to the client for review.  Once the client is satisfied with the design, they provide final approval, by approving the Project. Else they can click on decline button for Revision.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFour">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            Preparation for Delivery
                          </button>
                        </h2>
                        <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The designer ensures that all necessary files, assets, and documentation are prepared for Final File to the client. The finalized design is delivered to the client through the printadors application.</p>
                          </div>
                        </div>
                      </div>

                      <div class="accordion-item">
                        <h2 class="accordion-header" id="headingFive">
                          <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                            data-bs-target="#collapseFive" aria-expanded="false" aria-controls="collapseFive">
                            Project Closure
                          </button>
                        </h2>
                        <div id="collapseFive" class="accordion-collapse collapse" aria-labelledby="headingFive"
                          data-bs-parent="#accordionExample">
                          <div class="accordion-body">
                            <p>The project is officially closed, and relevant documentation is updated to reflect the completion status. This may include archiving files, updating project status, and generating project reports.</p>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- FAQ area end -->

        <div class="cta__area-4">
          <div class="container g-0 line_4 pb-110">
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