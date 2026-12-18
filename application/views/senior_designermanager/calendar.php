<!doctype html>
<html lang="en">

    
    <head>

        <?php 
            $data['title'] = 'Designer Manager :: Calendar | Printadors';
            $this->load->view('designermanager/includes/head',$data); 
        ?>
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/core/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/daygrid/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/bootstrap/main.min.css" rel="stylesheet" type="text/css" />
        <link href="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/timegrid/main.min.css" rel="stylesheet" type="text/css" />

    </head>

    
    <body>
        <?php
            $this->load->view('google_analytics_body_tag'); 
        ?>

    <!-- <body data-layout="horizontal" data-topbar="colored"> -->

        <!-- Begin page -->
        <div id="layout-wrapper">
            <?php 
                $this->load->view('designermanager/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'calendar';
                $this->load->view('designermanager/includes/sidebar',$data); 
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
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Apps</a></li>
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
                                                <!-- <div class="d-grid">
                                                    <button class="btn font-16 btn-primary" id="btn-new-event"><i class="mdi mdi-plus-circle-outline"></i> Create
                                                        New Event</button>
                                                </div> -->
                                            
                                                <div class="row justify-content-center mt-5">
                                                    <img src="<?php echo base_url(); ?>assets/minible/images/coming-soon-img.png" alt="" class="img-fluid d-block">
                                                </div>
                                                
                                                <div id="external-events" class="mt-2">
                                                    <br>
                                                    <p class="text-muted">Drag and drop your event or click in the calendar</p>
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
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Worn in Progress
                                                    </div>
                                                    <div class="external-event fc-event bg-danger" data-class="bg-danger">
                                                        <i class="mdi mdi-checkbox-blank-circle font-size-11 me-2"></i>Pending for Design
                                                    </div>
                                                    <div class="external-event fc-event bg-danger" data-class="bg-danger">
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

                            </div>
                        </div>
                        
                    </div> <!-- container-fluid -->
                </div>
                <!-- End Page-content -->

                
                <?php 
                    $this->load->view('designermanager/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

        <?php 
            $order_list = $this->DesignermanagerModel->order_list();
            $order_result = '[';
            foreach ($order_list as $list) {
                $delivery_date =  (isset($list->due_date) && !empty($list->due_date)) ? date("D M d Y H:i:s O", strtotime($list->due_date)) : '';
                // $d = new Date($delivery_date).toISOString();
                $order_result .= '{
                    title: "'.$list->order_name.'",
                            start: '.$delivery_date.',
                            className: "bg-warning"
                        },';
            }
            $order_result .= ']';

            echo "<pre>";
            print_r($order_result);
            echo "</pre>";
            // die();
            
        ?>

        <!-- Right Sidebar -->
        <?php 
            $this->load->view('designermanager/includes/rightsidebar'); 
        ?>
        <!-- /Right-bar -->

        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('designermanager/includes/foot'); 
        ?>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/core/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/bootstrap/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/daygrid/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/timegrid/main.min.js"></script>
        <script src="<?php echo base_url(); ?>assets/minible/libs/%40fullcalendar/interaction/main.min.js"></script>
        <!-- Calendar init -->
        <!-- <script src="<?php echo base_url(); ?>assets/minible/js/pages/calendar.init.js"></script> -->
        <script type="text/javascript">
            var e = new Date,
                n = e.getDate(),
                d = e.getMonth(),
                o = e.getFullYear();
            // alert(new Date(o, d, 29));
            // alert(new Date(o, d, n + 4, 16, 0));

            var data = <?php echo json_encode($order_list); ?>;
            // alert(data);
            var res = '[';
            $.each( data, function( key, value ) {
                res += '{'+
                    'title: "'+value.order_name+'",'+
                    'start: new Date(o, d, 1)'+
                '},';
            });
            res += ']';
            // alert(res);
            ! function(g) {
                "use strict";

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
                    new FullCalendarInteraction.Draggable(document.getElementById("external-events"), {
                        itemSelector: ".external-event",
                        eventData: function(e) {
                            return {
                                title: e.innerText,
                                className: g(e).data("class")
                            }
                        }
                    });
                    // var c = <?php //echo ((isset($order_result) && !empty($order_result)) ? $order_result : '[]'); ?>,
                    var c = res,
                    // var c = [{
                    //         title: "All Day Event",
                    //         start: new Date(o, d, 1)
                    //     }, {
                    //         title: "Long Event",
                    //         start: new Date(o, d, n - 5),
                    //         end: new Date(o, d, n - 2),
                    //         className: "bg-warning"
                    //     }, {
                    //         id: 999,
                    //         title: "Repeating Event",
                    //         start: new Date(o, d, n - 3, 16, 0),
                    //         allDay: !1,
                    //         className: "bg-info"
                    //     }, {
                    //         id: 999,
                    //         title: "Repeating Event",
                    //         start: new Date(o, d, n + 4, 16, 0),
                    //         allDay: !1,
                    //         className: "bg-primary"
                    //     }, {
                    //         title: "Meeting",
                    //         start: new Date(o, d, n, 10, 30),
                    //         allDay: !1,
                    //         className: "bg-success"
                    //     }, {
                    //         title: "Lunch",
                    //         start: new Date(o, d, n, 12, 0),
                    //         end: new Date(o, d, n, 14, 0),
                    //         allDay: !1,
                    //         className: "bg-danger"
                    //     }, {
                    //         title: "Birthday Party",
                    //         start: new Date(o, d, n + 1, 19, 0),
                    //         end: new Date(o, d, n + 1, 22, 30),
                    //         allDay: !1,
                    //         className: "bg-success"
                    //     }, {
                    //         title: "Click for Google",
                    //         start: new Date(o, d, 28),
                    //         end: new Date(o, d, 29),
                    //         url: "http://google.com/",
                    //         className: "bg-dark"
                    //     }],
                        v = (document.getElementById("external-events"), document.getElementById("calendar"));
                        // console.log(c);
                    function u(e) {
                        l.modal("show"), a.removeClass("was-validated"), a[0].reset(), g("#event-title").val(), g("#event-category").val(), t.text("Add Event"), r = e
                    }
                    var m = new FullCalendar.Calendar(v, {
                        plugins: ["bootstrap", "interaction", "dayGrid", "timeGrid"],
                        editable: !0,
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
                        // dateClick: function(e) {
                        //     u(e)
                        // },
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
    </body>

</html>
