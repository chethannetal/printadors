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
	$declined_orders = $this->DesignerModel->get_declined_orders();
	$declined_order_count = ((isset($declined_orders) && !empty($declined_orders)) ? count($declined_orders) : 0 );
	// echo "declined_orders : $declined_order_count";
    $get_designer_details = $this->DesignerModel->get_designer_details();
    $display_decline_alert = (isset($get_designer_details->show_declined_alert) && !empty($get_designer_details->show_declined_alert) ? 1 : 0);
?>
<?php
    $additional_final_file = $this->DesignerModel->get_requested_additional_pending_final_file_list();
    // print_r($additional_final_file);
    $additional_final_file_count = ((isset($additional_final_file) && !empty($additional_final_file)) ? count($additional_final_file) : 0 );
    $display_additional_final_file_alert = (isset($get_designer_details->show_additional_final_file_alert) && !empty($get_designer_details->show_additional_final_file_alert) ? 1 : 0);
?>
<script type="text/javascript">
    var declined_order_count = 1; <?php //echo $declined_order_count ?>;
    var declined_orders_url = "<?php echo base_url(); ?>designer/declined_order_list";
    var display_decline_alert = <?php echo $display_decline_alert; ?>;

    if((declined_order_count > 0) && (display_decline_alert)){
        $(function() {
            var m, g = -1,
                b = 0;
            
            var t, o, e = 'info',
                a = 'Please review your declined orders by clicking the button below labeled "Declined Orders". <br><a class="btn btn-warning btn-sm mt-2" href="'+declined_orders_url+'"> Declined Orders </a>',//$("#message").val(),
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
            toastr.options.onCloseClick = function() {
             // alert("You clicked close button!");
             $.ajax({
               type: "POST",
               url: "<?php echo base_url(); ?>designer/update_designer_decline_alert",
               data: {
                  'decline': 1
               },
               dataType: "json",
               success: function(data){
                  if(data){
                    
                  }


               }
            });
            };
            var k = toastr[e](a, n);
            void 0 !== (m = k) && (k.find("#okBtn").length && k.delegate("#okBtn", "click", function() {
                alert("you clicked me. i was toast #" + u + ". goodbye!"), k.remove()
            }))
            
        });
    }

   
    

</script>

<script type="text/javascript">
    var additional_final_file_count = <?php echo $additional_final_file_count; ?>;
    var requested_final_file_url = "<?php echo base_url(); ?>designer/requested_additional_file";
    var display_additional_final_file_alert = <?php echo $display_additional_final_file_alert; ?>;
    if((additional_final_file_count > 0) && (display_additional_final_file_alert)){
        $(function() {
            var m, g = -1,
                b = 0;
            
            var t, o, e = 'info',
                a = 'Please review your requested for additional final file by clicking the button below labeled "Requested Final File". <br><a class="btn btn-warning btn-sm mt-2" href="'+requested_final_file_url+'"> Requested Final File </a>',//$("#message").val(),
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
            toastr.options.onCloseClick = function() {
             // alert("You clicked close button!");
             $.ajax({
               type: "POST",
               url: "<?php echo base_url(); ?>designer/update_designer_additional_final_file_alert",
               data: {
                  'decline': 1
               },
               dataType: "json",
               success: function(data){
                  if(data){
                    
                  }


               }
            });
            };
            var k = toastr[e](a, n);
            void 0 !== (m = k) && (k.find("#okBtn").length && k.delegate("#okBtn", "click", function() {
                alert("you clicked me. i was toast #" + u + ". goodbye!"), k.remove()
            }))
            
        });
    }

   
    

</script>