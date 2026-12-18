<!-- JAVASCRIPT -->
<script src="<?php echo base_url(); ?>assets/minible/libs/jquery/jquery.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/metismenu/metisMenu.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/simplebar/simplebar.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/node-waves/waves.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/waypoints/lib/jquery.waypoints.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/jquery.counterup/jquery.counterup.min.js"></script>

<!-- Required datatable js -->
<script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-bs4/js/dataTables.bootstrap4.min.js"></script>

<!-- Responsive examples -->
<script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive/js/dataTables.responsive.min.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/datatables.net-responsive-bs4/js/responsive.bootstrap4.min.js"></script>

<!-- init js -->
<script src="<?php echo base_url(); ?>assets/minible/js/pages/ecommerce-datatables.init.js"></script>

<!-- apexcharts -->
<script src="<?php echo base_url(); ?>assets/minible/libs/apexcharts/apexcharts.min.js"></script>

<script src="<?php echo base_url(); ?>assets/minible/js/pages/dashboard.init.js"></script>
<script src="<?php echo base_url(); ?>assets/minible/libs/toastr/build/toastr.min.js"></script>

<!-- App js -->
<script src="<?php echo base_url(); ?>assets/minible/js/app.js"></script>
<?php
	$request_for_cancel = $this->DesignermanagerModel->get_pending_request_for_cancel_list();
	$request_for_cancel_count = ((isset($request_for_cancel) && !empty($request_for_cancel)) ? count($request_for_cancel) : 0 );
	// echo "declined_orders : $declined_order_count";
?>
<script type="text/javascript">
    var request_for_cancel_count = "<?php echo $request_for_cancel_count ?>";
    var request_for_cancel_url = "<?php echo base_url(); ?>designermanager/request_for_cancel";

    if(request_for_cancel_count > 0){
        $(function() {
            var m, g = -1,
                b = 0;
            
            var t, o, e = 'info',
                a = 'Please review, designer has been requested for cancel order by clicking the button below labeled "Request for Cancel". <br><a class="btn btn-warning btn-sm mt-2" href="'+request_for_cancel_url+'"> Request for Cancel </a>',//$("#message").val(),
                n = $("#title").val() || "",
                s = $("#showDuration"),
                i = $("#hideDuration"),
                r = $("#timeOut"),
                l = $("#extendedTimeOut"),
                c = $("#showEasing"),
                p = $("#hideEasing"),
                d = $("#showMethod"),
                h = $("#hideMethod"),
                u = b++,
                v = $("#addClear").prop("checked");
            toastr.options = {
                "closeButton": true,
                "debug": false,
                "newestOnTop": false,
                "progressBar": false,
                "positionClass": "toast-top-center",
                "preventDuplicates": false,
                "onclick": null,
                "showDuration": 100,
                "hideDuration": 300,
                "timeOut": 15000,
                "extendedTimeOut": 5000,
                "showEasing": "swing",
                "hideEasing": "linear",
                "showMethod": "fadeIn",
                "hideMethod": "fadeOut"
            }, $("#toastrOptions").text('Command: toastr["' + e + '"]("' + a + (n ? '", "' + n : "") + '")\n\ntoastr.options = ' + JSON.stringify(toastr.options, null, 2));
            var k = toastr[e](a, n);
            void 0 !== (m = k) && (k.find("#okBtn").length && k.delegate("#okBtn", "click", function() {
                alert("you clicked me. i was toast #" + u + ". goodbye!"), k.remove()
            }))
            
        });
    }
    

</script>