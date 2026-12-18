<?php if (!empty($GLOBALS['pt_app_shell'])) { ?>
<footer class="pt-footer">
  <span>&copy; <?php echo date('Y'); ?> Printadors. All rights reserved.</span>
  <nav aria-label="Footer">
    <a href="<?php echo base_url(); ?>faq">FAQ</a>
    <a href="<?php echo base_url(); ?>contact">Contact</a>
    <a href="<?php echo base_url(); ?>policy">Privacy</a>
    <a href="<?php echo base_url(); ?>terms_conditions">Terms</a>
    <a href="mailto:info@printadors.com">info@printadors.com</a>
  </nav>
</footer>
<?php } else { /* Public pages (approval_design, review_order_details) keep the marketing footer. */ ?>
<footer class="footer__area-6">
  <div class="container g-0">
    <!-- <div class="line-col-4">
      <div></div>
      <div></div>
      <div></div>
      <div></div>
    </div> -->
    <div class="row">
      <div class="col-xxl-12">
        <div class="footer__top-6 pt-50 pb-50">
          <div class="footer__item-6">
            <img class="footer__logo logo-light" src="<?php echo base_url(); ?>assets/customernew/imgs/logo/site-logo-white-2.png" alt="Footer Logo" width="240px;">
            <img class="footer__logo logo-dark" src="<?php echo base_url(); ?>assets/customernew/imgs/logo/logo-black.png" alt="Footer Logo" width="240px;">
            <p>At Printadors, we believe in the power of design to transform ideas into impactful visual experiences. </p>
            <ul class="footer__social-6">
              <li>
                <a href="https://www.facebook.com/profile.php?id=61552153408209" target="_blank">
                  <span>
                    <i class="fa-brands fa-facebook-f"></i>
                  </span>
                </a>
              </li>
              <!-- <li>
                <a href="#">
                  <span>
                    <i class="fa-brands fa-twitter"></i>
                  </span>
                </a>
              </li> -->
              <li>
                <a href="https://www.instagram.com/printadors?utm_source=ig_web_button_share_sheet&igsh=ODdmZWVhMTFiMw==" target="_blank">
                  <span>
                    <i class="fa-brands fa-instagram"></i>
                  </span>
                </a>
              </li>
              <!-- <li>
                <a href="#">
                  <span>
                    <i class="fa-brands fa-linkedin"></i>
                  </span>
                </a>
              </li> -->
            </ul>
          </div>
          <div class="footer__item-6">
            <h2 class="footer__item-title">Information</h2>
            <ul class="footer__link-6">
              <li>
                <a href="<?php echo base_url(); ?>about">About the Company</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>why_printadors">Why Printadors?</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>how_it_works">How it works</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>price">Pricing</a>
              </li>
            </ul>
          </div>
          <div class="footer__item-6">
            <h2 class="footer__item-title">Information</h2>
            <ul class="footer__link-6">
              <li>
                <a href="<?php echo base_url(); ?>contact">Contact Us</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>faq">FAQ</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>policy">Privacy and Policy</a>
              </li>
              <li>
                <a href="<?php echo base_url(); ?>terms_conditions">Terms & Conditions</a>
              </li>
            </ul>
            
          </div>
          <div class="footer__item-6">
            <h2 class="footer__item-title">Contact Us</h2>
            <ul class="footer__info-6">
              <li>9400 Harwin Dr. Suite F Houston, TX 77036</li>
              <!-- <li>
                <a href="tel:02574328301" class="phone">(+02) 574 - 328 - 301 </a>
              </li> -->
              <li>
                <a href="mailto:info@printadors.com">info@printadors.com</a>
              </li>
            </ul>
          </div>
        </div>
        <div class="footer__btm-6">
          <div class="row">
            <div class="col-xxl-4 col-xl-4 col-lg-4 col-md-5">
              <div class="footer__copyright-6">
                <p>© <?php echo date('Y'); ?> | Alrights reserved by Printadors
                </p>
              </div>
            </div>
            <!-- <div class="col-xxl-8 col-xl-8 col-lg-8 col-md-7">
              <div class="footer__nav">
                <ul class="footer-menu menu-anim">
                  <li>
                    <a href="<?php //echo base_url(); ?>why_printadors">Why Printadors?</a>
                  </li>
                  <li>
                    <a href="<?php //echo base_url(); ?>how_it_works">How it works</a>
                  </li>
                  <li>
                    <a href="<?php //echo base_url(); ?>price">Pricing</a>
                  </li>
                  <li>
                    <a href="<?php //echo base_url(); ?>contact">Contacts</a>
                  </li>
                </ul>
              </div>
            </div> -->
          </div>
        </div>
      </div>
    </div>
  </div>
</footer>
<?php } ?>
