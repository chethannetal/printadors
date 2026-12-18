<script src="<?php echo base_url(); ?>assets/customernew/js/jquery-3.6.0.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/swiper-bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/counter.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/gsap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/ScrollTrigger.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/ScrollToPlugin.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/ScrollSmoother.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/SplitText.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/chroma.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/mixitup.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/vanilla-tilt.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/jquery.meanmenu.min.js"></script>
<script src="<?php echo base_url(); ?>assets/customernew/js/jquery-ui.min.js"></script>
<?php if (!empty($GLOBALS['pt_app_shell'])) { ?>
<script>
  /* The portal shell uses a fixed sidebar/topbar. GSAP ScrollSmoother (created in main.js)
     transforms #smooth-content, which breaks position:fixed, so we skip it inside the portal. */
  if (window.ScrollSmoother) { ScrollSmoother.create = function () { return { kill: function () {}, scrollTo: function (t) { var el = typeof t === 'string' ? document.querySelector(t) : t; if (el && el.scrollIntoView) { el.scrollIntoView({ behavior: 'smooth' }); } }, paused: function () { return false; } }; }; }
</script>
<?php } ?>
<script src="<?php echo base_url(); ?>assets/customernew/js/main.js"></script>
<?php if (!empty($GLOBALS['pt_app_shell'])) { ?>
<script src="<?php echo base_url(); ?>assets/customernew/js/portal.js?v=20261218"></script>
<?php } ?>
<script type="text/javascript">
  $(document).on('click','.logout',function(){
    swal({
      title: "Are you sure?",
      text: "You want to Logout!",
      type: "warning",
      showCancelButton: true,
      // confirmButtonColor: '#DD6B55',
      confirmButtonText: 'Yes, I am sure!',
      cancelButtonText: "No, cancel it!",
      confirmButtonClass: 'btn btn-success',
      cancelButtonClass: 'btn btn-danger',
      closeOnConfirm: true,
      closeOnCancel: false
    },
    function(isConfirm) {
      if (isConfirm) {
        window.location.href="<?php echo base_url(); ?>logout";
      } else {
        // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
        swal({
          title: 'Cancelled!',
          timer: 1000,
          // text: 'This User has got ' + new_status + ' !',
          text:"Cancelled",
           type: 'error'
        });
      }
    });
  });
</script>
