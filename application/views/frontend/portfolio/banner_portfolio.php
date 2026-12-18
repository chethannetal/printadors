<!DOCTYPE html>
<html lang="en">
	<head>
    	<?php 
      		$data['title'] = 'Printadors :: Retractable Banner Portfolio';
      		$this->load->view('frontend/includes/head',$data); 
    	?>
	</head>
	<style type="text/css">
    	.team__slide:nth-child(even) {
     		padding-top: 0px; 
		}
  	</style>
	<body>
  		<!-- Cursor Animation -->

	  	<?php 
	        $this->load->view('frontend/includes/header',$data); 
	    ?>
  		<!-- Header area end -->
  		<div id="smooth-wrapper">
    		<div id="smooth-content">
      			<main>
        			<section class="portfolio__detail">
			          <div class="portfolio__detail-top">
			            <div class="container g-0 pb-130">
			              <!-- <span class="line-3"></span>               -->
			            </div>
			          </div>

			          <div class="portfolio__detail-thumb">
			            <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/reac/banner1.jpg" alt="Portfolio Thumbnail" data-speed="auto">
			          </div>
			        </section>
			         <section class="portfolio__area-6">
			          <div class="container pt-100 pb-140">
			            <!-- <span class="line-3"></span> -->
			            <div class="zi-9">
			              <div class="row">
			                <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6">
			                  <div class="sec-title-wrapper portfolio__title-wrap-6">
			                    <div class="">
			                      <h2 class="sec-sub-title animation__char_come">Portfolio</h2>
			                      <h1 class="sec-title " style="font-size: 60px;">Retractable Banner</h1>
			                      <p>View the full case study of our recent featured and awesome works that we created for our
			                        clients.
			                      </p>

			                    </div>
			                    <div class="portfolio__pagination-6">
			                      <span class="portfolio__current">01</span> / 0<span class="portfolio__total"></span>
			                    </div>
			                  </div>
			                </div>

			                <div class="col-xxl-8 col-xl-7 col-lg-7 col-md-6">
			                	<div class="row">
			                		<div class="float-end" style=" padding-bottom: 30px">
				                    	<a class="btn-started float-end" href="<?php echo base_url(); ?>portfolio"> <span><i class="fa-solid fa-arrow-left"></i></span> Back to Portfolio</a>
				                    </div>
				                </div>
				                <div class="row">
				                	<div class="portfolio__wrapper-6">
					                    <div class="portfolio__list-6">
					                    	
					                      <div class="portfolio__item-6" data-portfitem="1">
					                        <!-- <a href="portfolio-details.html"> -->
					                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/reac/img1.jpg" alt="Portfolio Image" data-speed="0.4">
					                          <div class="portfolio__content-6">
					                            <h4 class="portfolio__title-6">Actual design </h4>
					                            <h5 class="portfolio__date">Concept provided by client</h5>
					                          </div>
					                        <!-- </a> -->
					                      </div>

					                      <div class="portfolio__item-6" data-portfitem="2">
					                        <!-- <a href="portfolio-details.html"> -->
					                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/reac/img2.jpg" alt="Portfolio Image" data-speed="0.4">
					                          <div class="portfolio__content-6">
					                            <h4 class="portfolio__title-6">Design process</h4>
					                          </div>
					                        <!-- </a> -->
					                      </div>

					                      <div class="portfolio__item-6" data-portfitem="3">
					                        <!-- <a href="portfolio-details.html"> -->
					                          <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/reac/img3.jpg" alt="Portfolio Image" data-speed="0.4">
					                          <div class="portfolio__content-6">
					                            <h4 class="portfolio__title-6">Output  </h4>
					                            <h5 class="portfolio__date">Mock-ups & Print Files</h5>
					                          </div>
					                        <!-- </a> -->
					                      </div>
					                    </div>
					                 </div>
				                </div>
			                  
			                </div>
			              </div>
			            </div>
			          </div>
			        </section>
			        <section class=" team__area pt-50 pb-100" style="background: #faede9;">
			          <div class="sec-title-wrapper">
			            <h2 class="sec-sub-title title-anim text-dark">Portfolio Gallery</h2>
			            <h3 class="sec-title title-anim text-dark">Check out our more amazing works</h3>
			            <!-- <div class="portfolio__item-inner" style="float: right; padding-right: 50px;">
			              <div class="portfolio__icon-link">
			                <span class="portfolio__icon-4"><i class="fa-solid fa-arrow-right"></i></span>
			              </div>
			            </div> -->
			          </div>
			          <div class="swiper team__slider">
			            <div class="swiper-wrapper">
			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal1.jpg" alt="Screen Print">
			              </div>

			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal2.jpg" alt="Screen Print">
			              </div>

			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal3.jpg" alt="Screen Print">
			              </div>
			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal4.jpg" alt="Screen Print">
			              </div>
			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal5.jpg" alt="Screen Print">
			              </div>

			              <div class="swiper-slide team__slide">
			                  <img src="<?php echo base_url(); ?>assets/frontend/imgs/portfolio/scr/gal6.jpg" alt="Screen Print">
			              </div>
			            </div>
			          </div>
			        </section>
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