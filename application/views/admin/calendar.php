<!doctype html>
<html lang="en">

    
    <head>

        <meta charset="utf-8" />
        <title>Calendar | Printadors</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="Premium Multipurpose Admin & Dashboard Template" name="description" />
        <meta content="Themesbrand" name="author" />
        <!-- App favicon -->
        <link rel="shortcut icon" href="<?php echo base_url(); ?>assets/minible/images/favicon.ico">

        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/core/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/daygrid/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/bootstrap/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/timegrid/main.min.css" rel="stylesheet" type="text/css" />

        <!-- Bootstrap Css -->
        <link href="<?php echo base_url(); ?>assets/minible/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet" type="text/css" />
        <!-- Icons Css -->
        <link href="<?php echo base_url(); ?>assets/minible/css/icons.min.css" rel="stylesheet" type="text/css" />
        <!-- App Css-->
        <link href="<?php echo base_url(); ?>assets/minible/css/app.min.css" id="app-style" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <style>
            .fc-event{
                cursor: pointer;
            }
        </style>
        <!-- Google Tag Manager -->
        <script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
        new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
        j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
        'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
        })(window,document,'script','dataLayer','GTM-55X2NK75');</script>
        <!-- End Google Tag Manager -->

        <!-- Google tag (gtag.js) -->
        <script async src="https://www.googletagmanager.com/gtag/js?id=G-755KGTCMD1"></script>
        <script>
          window.dataLayer = window.dataLayer || [];
          function gtag(){dataLayer.push(arguments);}
          gtag('js', new Date());

          gtag('config', 'G-755KGTCMD1');
        </script>
    </head>

    
    <body>
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>
    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">
           <?php 
                $this->load->view('admin/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
           <?php 
                $data['page'] = 'calendar';
                $this->load->view('admin/includes/sidebar',$data); 
            ?>
            

            <!-- ============================================================== -->
            <!-- Start right Content here -->
            <!-- ============================================================== -->
            <div class="main-content">

                <div class="page-content">
                    <div class="container-fluid">
                        <!-- start page title -->
                        <div class="row">
                            <div class="col-12">
                                <div class="page-title-box d-flex align-items-center justify-content-between">
                                    <h4 class="mb-0">Calendar</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Calendar</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->

                        <div class="row">
                            <div class="col-12">
                               
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class="card">
                                            <div class="card-body">
                                            
                                                <div class="row justify-content-center mt-5">
                                                    <img src="<?php echo base_url(); ?>assets/minible/images/coming-soon-img.png" alt="" class="img-fluid d-block">
                                                </div>
                                                
                                                <div id="external-events" class="mt-2">
                                                    <br>
                                                    <p class="text-muted">Colour bars shows order stage status</p>
                                                    <div class="external-event fc-event bg-success" data-class="bg-success">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Completed
                                                    </div>
                                                    <div class="external-event fc-event bg-info" data-class="bg-info">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Pending for Final File
                                                    </div>
                                                    <div class="external-event fc-event bg-warning" data-class="bg-warning">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Pending for Approval
                                                    </div>
                                                    <div class="external-event fc-event bg-primary" data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Work in Progress
                                                    </div>
                                                    <div class="external-event fc-event bg-danger" data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Pending for Design
                                                    </div>
                                                    <div class="external-event fc-event bg-secondary " data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Pending (To Be Assigned)
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div> <!-- end col-->

                                    <div class="col-lg-9">
                                        <div class="card">
                                            <div class="card-body">
                                                <div id="calendar"></div>
                                            </div>
                                        </div>
                                    </div> <!-- end col -->

                                </div> 

                                <div style='clear:both'></div>


                                <!-- Add New Event MODAL -->
                                <div class="modal fade" id="event-modal" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <div class="modal-content">
                                            <div class="modal-header py-3 px-4 border-bottom-0">
                                                <h5 class="modal-title" id="modal-title">Event</h5>

                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>

                                            </div>
                                            <div class="modal-body p-4">
                                                <form class="needs-validation" name="event-form" id="form-event" novalidate>
                                                    <div class="row">
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Event Name</label>
                                                                <input class="form-control" placeholder="Insert Event Name"
                                                                    type="text" name="title" id="event-title" required value="" />
                                                                <div class="invalid-feedback">Please provide a valid event name</div>
                                                            </div>
                                                        </div>
                                                        <div class="col-12">
                                                            <div class="mb-3">
                                                                <label class="form-label">Category</label>
                                                                <select class="form-control form-select" name="category" id="event-category">
                                                                    <option  selected> --Select-- </option>
                                                                    <option value="bg-danger">Danger</option>
                                                                    <option value="bg-success">Success</option>
                                                                    <option value="bg-primary">Primary</option>
                                                                    <option value="bg-info">Info</option>
                                                                    <option value="bg-dark">Dark</option>
                                                                    <option value="bg-warning">Warning</option>
                                                                </select>
                                                                <div class="invalid-feedback">Please select a valid event category</div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="row mt-2">
                                                        <div class="col-6">
                                                            <button type="button" class="btn btn-danger" id="btn-delete-event">Delete</button>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <button type="button" class="btn btn-light me-1" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-success" id="btn-save-event">Save</button>
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>
                                        </div> <!-- end modal-content-->
                                    </div> <!-- end modal dialog-->
                                </div>
                                <!-- end modal-->

                            </div>
                        </div>
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                 <?php 
                    $this->load->view('admin/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <?php 
            $order_list = $this->AdminModel->order_list();
            
        ?>

        <!-- Right Sidebar -->
        <?php 
            $this->load->view('admin/includes/rightsidebar'); 
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <!-- JAVASCRIPT -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/jquery/jquery.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/metismenu/metisMenu.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/simplebar/simplebar.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/node-waves/waves.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/waypoints/lib/jquery.waypoints.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/jquery.counterup/jquery.counterup.min.js"></script>

        <!-- plugin js -->
        <script src="<?php echo base_url(); ?>assets/minible/libs/moment/min/moment.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/jquery-ui-dist/jquery-ui.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/core/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/bootstrap/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/daygrid/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/timegrid/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/interaction/main.min.js"></script>

        <!-- Calendar init -->
        <!-- <script src="<?php //echo base_url(); ?>assets/minible/js/pages/calendar.init.js"></script> -->
        <script type="text/javascript">
            ! function(g) {
    // "use strict";

                var order_data = [];
                var data = <?php echo json_encode($order_list); ?>;
                // alert(data);
                var array = [];
                $.each( data, function( key, value ) {
                    // alert(value);
                    var bg_color;
                    if(value.stage_status == 'pending_for_assign'){
                        bg_color = 'bg-secondary'
                    }
                    if(value.stage_status == 'pending_for_design'){
                        bg_color = 'bg-danger'
                    }
                    if(value.stage_status == 'work_in_progress'){
                        bg_color = 'bg-primary'
                    }
                    if(value.stage_status == 'pending_for_approval'){
                        bg_color = 'bg-warning'
                    }
                    if(value.stage_status == 'pending_for_printable_file'){
                        bg_color = 'bg-info'
                    }
                    if(value.stage_status == 'completed'){
                        bg_color = 'bg-success'
                    }
                    // console.log(new Date(value.due_date));
                    res = {id: value.id,'title': '#'+value.id+' '+value.order_name,'start': new Date(value.due_date), 'className': bg_color,};
                    order_data.push(res);
                });
                // res += ']';
                // alert(new Date(o, d, n));
                // console.log(order_data);

                function e() {}
                e.prototype.init = function() {
                    var l = g("#event-modal"),
                        t = g("#modal-title"),
                        a = g("#form-event"),
                        i = null,
                        r = null,
                        s = document.getElementsByClassName("needs-validation"),
                        i = null,
                        r = null,
                        e = new Date,
                        n = e.getDate(),
                        d = e.getMonth(),
                        o = e.getFullYear();
                    // new FullCalendarInteraction.Draggable(document.getElementById("external-events"), {
                    //     itemSelector: ".external-event",
                    //     eventData: function(e) {
                    //         return {
                    //             title: e.innerText,
                    //             className: g(e).data("class")
                    //         }
                    //     }
                    // });
                    
                    var c = order_data,
                        v = (document.getElementById("external-events"), document.getElementById("calendar"));

                    function u(e) {
                        l.modal("show"), a.removeClass("was-validated"), a[0].reset(), g("#event-title").val(), g("#event-category").val(), t.text("Add Event"), r = e
                    }

                    
                    var m = new FullCalendar.Calendar(v, {
                        plugins: ["bootstrap", "interaction", "dayGrid", "timeGrid"],
                        editable: 0,
                        droppable: !0,
                        selectable: !0,
                        defaultView: "dayGridMonth",
                        themeSystem: "bootstrap",
                        header: {
                            left: "prev,next today",
                            center: "title",
                            right: "dayGridMonth,timeGridWeek,timeGridDay,listMonth"
                        },
                        // eventClick: function(e) {
                        //     l.modal("show"), a[0].reset(), i = e.event, g("#event-title").val(i.title), g("#event-category").val(i.classNames[0]), r = null, t.text("Edit Event"), r = null
                        // },
                        // eventMouseEnter:
                        // eventMouseLeave:
                        eventClick: function(e) {
                            i = e.event;
                            var order_id = i.id;
                            // alert(order_id);
                            // window.location.href = "<?php echo base_url(); ?>admin/order_details?id="+order_id;

                            swal({
                                title: "Are you sure?",
                                text: "You want to view this order details!",
                                // title: "Do you want?",
                                // text: "to change status of this order!",
                                type: "warning",
                                showCancelButton: true,
                                confirmButtonColor: '#DD6B55',
                                confirmButtonText: 'Yes, I am sure!',
                                cancelButtonText: "No, cancel it!",
                                closeOnConfirm: true,
                                closeOnCancel: false
                            },
                            function(isConfirm) {
                                if (isConfirm) {
                                  window.location.href = "<?php echo base_url(); ?>admin/order_details?id="+order_id;
                                        
                                } else {
                                    // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                                    swal({
                                        title: 'Cancelled!',
                                        timer: 2000,
                                        // text: 'This User has got ' + new_status + ' !',
                                        text:  "Cancelled",
                                        type: 'error'
                                    });
                                    // setTimeout(function(){
                                    //   location.reload();
                                    // }, 500);
                                }
                            });
                        },
                        // dateClick: function(e) {
                        //     u(e)
                        // },
                        eventDrop: false,
                        displayEventTime: false,
                        disableDragging: true,
                        // eventStartEditable: false,
                        events: c
                    });
                    m.render(), g(a).on("submit", function(e) {
                        e.preventDefault();
                        g("#form-event :input");
                        var t, a = g("#event-title").val(),
                            n = g("#event-category").val();
                        !1 === s[0].checkValidity() ? (event.preventDefault(), event.stopPropagation(), s[0].classList.add("was-validated")) : (i ? (i.setProp("title", a), i.setProp("classNames", [n])) : (t = {
                            title: a,
                            start: r.date,
                            allDay: r.allDay,
                            className: n
                        }, m.addEvent(t)), l.modal("hide"))
                    }), g("#btn-delete-event").on("click", function(e) {
                        i && (i.remove(), i = null, l.modal("hide"))
                    }), g("#btn-new-event").on("click", function(e) {
                        u({
                            date: new Date,
                            allDay: !0
                        })
                    })
                }, g.CalendarPage = new e, g.CalendarPage.Constructor = e
            }(window.jQuery),
            function() {
                "use strict";
                window.jQuery.CalendarPage.init()
            }();
        </script>

        <!-- App js -->
        <script src="<?php echo base_url(); ?>assets/minible/js/app.js"></script>

    </body>

</html>
