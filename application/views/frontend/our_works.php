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

        
        <div class="home-wrapper-5">
          <!-- Hero area start -->
          <section class="hero__area-5 ">
            <div class="container-fluid">
              <div class="row">
                <div class="col-xxl-1 col-xl-1 col-lg-1 col-md-1">
                </div>
                <div class="col-xxl-7 col-xl-6 col-lg-5 col-md-5">
                  <div class="hero__content-5">
                    <h1 class="hero__title-5 ">We work with top brands  and industry &
                      We share  our best work.</h1>
                    <!-- <div class="hero__text-5 text-anim">
                      <p>Leading creative agency with over years driving growth, brining
                        digital arts and engaging growing brands through bold something with us that matters the how to
                        best works.</p>
                    </div> -->
                  </div>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-5 col-md-5">
                  <div class="hero__text-5">
                      <p>Leading creative agency with over years driving growth, brining
                        digital arts and engaging growing brands through bold something with us that matters the how to
                        best work.</p>
                    </div>
                </div>
                <div class="col-xxl-1 col-xl-1 col-lg-1 col-md-1">
                </div>
              </div>
              
            </div>

            <!-- <img src="<?php //echo base_url(); ?>assets/frontend/imgs/hero/5/hero-bg-5.png" alt="Shape Image"> -->
          </section>
          <!-- Hero area end -->

          <!-- Portfolio area start -->
          <div class="woocomerce__filtering woocomerce-padding" style="padding-top: 0px">
            <div class="row">
                <div class="col-sm-1">
                </div>
                <div class="col-sm-10 ">
                <a href="<?php echo base_url(); ?>portfolio">
                  <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/workflow-img.jpg" alt="Blog Thumbnail">
                </a>
                </div>
                <div class="col-sm-1">
                </div>
              </div>
            <!-- mobile filtering  -->
            <!-- shop inner  -->
            <div class="row">
              <div class="col-sm-1">
              </div>
              <div class="col-sm-10 ">
                <div class="woocomerce__shopinner wc_feature_products">
                  <div class="woocomerce__feature-wrapper filteringwrapper">
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/banner1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/banner1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/banner2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/banner2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                   <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc3.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc3.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc4.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc4.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc5.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc5.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/eventflyer1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/eventflyer1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer4.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/flyer4.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l3.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l3.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l4.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/l4.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/mlrb1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/mlrb1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/mylar1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/mylar1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/pc1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/pc1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/pc2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/pc2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/post1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/post1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/post2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/post2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/sk1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/sk1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/sk2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/sk2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/stepreb1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/stepreb1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee3.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee3.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee4.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/tee4.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/trib1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/trib1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/trib2.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/trib2.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc6.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/bc6.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                    <div class="woocomerce__feature-product">
                      <div class="woocomerce__feature-thumb">
                        <!-- <a href="logo_workflow.html"> -->
                          <div class="img-box">
                            <img class="image-box__item" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/card1.jpg" alt="Blog Thumbnail">
                            <img class="woocomerce__feature-mainImg" src="<?php echo base_url(); ?>assets/frontend/imgs/ourworks/card1.jpg"
                              alt="product-img">
                          </div>
                        <!-- </a> -->
                        <!-- <div class="woocomerce__feature-hover">
                          <div class="woocomerce__feature-carttext">
                            <a href="#">View</a>
                          </div>
                        </div> -->
                      </div>              
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-sm-1">
              </div>
            </div>

          </div>
          <!-- <section class="portfolio__area-5 ">
            <?php
              //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/11.jpg');
            ?>

            <div class="container-fluid">
              <div class="row">
                <div class="portfolio__inner-5">
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/11.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">Business card</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/12.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/12.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">Chromesticker</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/13.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/13.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">DTF</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/14.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/14.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">DYE CUT MYLAR</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/15.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/15.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">EMBROIDERY</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                       // $get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/16.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/16.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">fashion flyer</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/17.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/17.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">flyer</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/18.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/18.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">Logo</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/19.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/19.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">Logo</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/20.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/20.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">magazine</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/21.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/21.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">mylar</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/22.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/22.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">posters</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/23.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/23.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">product</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/24.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/24.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">retractbanner</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/25.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/25.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">schoollogo</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/26.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/26.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">screenprinting</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/27.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/27.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">STICKER</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/28.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/28.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">trifold</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/29.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/29.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">tshirt</h3>
                      </div>
                    </a>
                  </div>
                  <div class="portfolio__item-5">
                    <a href="javascript:void(0);">
                      <?php
                        //$get_dropbox_data = $this->CommonModel->create_shared_link('Printadors/work_images/30.jpg');
                      ?>
                      <img src="<?php echo base_url(); ?>assets/frontend/imgs/work/30.jpg" alt="Portfolio Image">
                      <div class="portfolio__content-5">
                        <h3 class="portfolio__title-5">WEDDINGSTICKERS</h3>
                      </div>
                    </a>
                  </div>

                </div>
              </div>
            </div>
          </section> -->
          <!-- Portfolio area end -->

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