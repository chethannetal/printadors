<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Designer Manager :: Pending Order List | Printadors';
            $this->load->view('designermanager/includes/head',$data); 
        ?>
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
        <style type="text/css">
            .order_pagination_filter{
                line-height: 1.42857143;
                position: relative;
                float: left;
                margin-left: -1px;
                padding: 6px 12px;
                text-decoration: none;
                border-width: 1px;
                border-style: solid;

                color: #5d696f;

                background-color: #fff;
                border: 1px solid #ddd;
            }

            .order_pagination_filter.active{
                color: #fff;
                /*border-color: #00b19b;*/
                /*background-color: #00ceb4*/
                border-color: #bf1e2e;
                background-color: #bf1e2e;
            }
        </style>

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
                $data['page'] = 'orders';
                $this->load->view('designermanager/includes/sidebar',$data); 
            ?>
            <!-- Left Sidebar End -->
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
                                    <h4 class="mb-0">Pending Orders List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Pending Orders List</li>
                                        </ol>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <!-- end page title -->
                        
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div>
                                            <div class="row">
                                                <?php 
                                                    $info = $this->session->flashdata('info');
                                                    $error = $this->session->flashdata('error');
                                                    $message = $this->session->flashdata('message');
                                                ?>
                                                <?php 
                                                    if(isset($info) && !empty($info)){
                                                ?>
                                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                            <i class="uil uil-check me-2"></i>
                                                            <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                                            
                                                            </button>
                                                        </div>
                                                    
                                                <?php
                                                    }
                                                ?>

                                                <?php 
                                                    if(isset($error) && !empty($error)){
                                                ?>
                                                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                                            <i class="uil uil-exclamation-octagon me-2"></i>
                                                            <?php echo (isset($message) && !empty($message)) ? $message : $info; ?>
                                                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                                                            
                                                            </button>
                                                        </div>
                                                <?php
                                                    }
                                                ?>
                                                <div class="col-lg-1">
                                                    <label class="control-label">
                                                        <select name="page_limit" class="form-select search_filter">
                                                            <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit'])))? '<option value="'.$_GET['page_limit'].'">'.$_GET['page_limit'].'</option>' : '');?>
                                                            <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '10'))? '' : '<option value="10">10</option>');?>
                                                            <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '25'))? ''  : '<option value="25">25</option>') ;?>
                                                            <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '50'))? '' : '<option value="50">50</option>')  ;?>
                                                          
                                                            <!-- </optgroup> -->
                                                        </select>
                                                    </label>
                                                    <!-- <label>Per Page</label> -->
                                                </div>
                                                <div class="col-lg-2">
                                                    <label class="control-label" >
                                                        <select name="order_direction" class="form-select search_filter">
                                                            <option value="">Sort By </option>
                                                            <?php echo ((isset($_GET['order_direction']) && (!empty($_GET['order_direction']) && $_GET['order_direction'] == 'asc'))? '' : '<option value="asc">Ascending</option>');?>
                                                            <?php echo ((isset($_GET['order_direction']) && (!empty($_GET['order_direction']) && $_GET['order_direction'] == 'desc'))? ''  : '<option value="desc">Descending</option>') ;?>
                                                          
                                                            <!-- </optgroup> -->
                                                        </select>
                                                    </label>
                                                </div>
                                                <?php
                                                    $stage_status_value = (isset($_GET['stage_status']) && !empty($_GET['stage_status'])) ? $_GET['stage_status'] : '';
                                                ?>
                                                <div class="col-lg-2">
                                                    <label class="control-label">
                                                        <select name="stage_status" class="form-select search_filter">
                                                           
                                                            <option value="">Select Stage Status</option>
                                                            <option value="pending_for_design" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_design')) ? 'selected="selected"' : ''); ?>>Pending for Design</option>
                                                            <option value="work_in_progress" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'work_in_progress')) ? 'selected="selected"' : ''); ?>>Work in Progress</option>
                                                            <option value="pending_for_approval" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_approval')) ? 'selected="selected"' : ''); ?>>Pending for Approval</option>
                                                            <option value="pending_for_printable_file" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_printable_file')) ? 'selected="selected"' : ''); ?>>Pending for Final File</option>
                                                        </select>
                                                    </label>
                                                </div>
                                                <?php
                                                    $approval_status_value = (isset($_GET['approval_status']) && !empty($_GET['approval_status'])) ? $_GET['approval_status'] : '';
                                                ?>
                                                <div class="col-lg-2">
                                                    <label class="control-label">
                                                        <select name="approval_status" class="form-select search_filter">
                                                           
                                                            <option value="">Select Approval Status</option>
                                                            <option value="pending" <?php echo ((isset($approval_status_value) && !empty($approval_status_value) &&  ($approval_status_value == 'pending')) ? 'selected="selected"' : ''); ?>>Pending</option>
                                                            <option value="approved" <?php echo ((isset($approval_status_value) && !empty($approval_status_value) &&  ($approval_status_value == 'approved')) ? 'selected="selected"' : ''); ?>>Approved</option>
                                                            <option value="declined" <?php echo ((isset($approval_status_value) && !empty($approval_status_value) &&  ($approval_status_value == 'declined')) ? 'selected="selected"' : ''); ?>>Declined</option>
                                                            <option value="withdraw" <?php echo ((isset($approval_status_value) && !empty($approval_status_value) &&  ($approval_status_value == 'withdraw')) ? 'selected="selected"' : ''); ?>>Withdrawn</option>
                                                        </select>
                                                    </label>
                                                </div>
                                                <?php
                                                    $designer_value = (isset($_GET['designer']) && !empty($_GET['designer'])) ? $_GET['designer'] : '';
                                                ?>
                                                <div class="col-lg-2">
                                                    <label class="control-label">
                                                        <select name="designer" class="form-select search_filter">
                                                           
                                                            <option value="">Select Designer</option>
                                                            <?php 
                                                                if($designers){
                                                                    foreach ($designers as $des) {
                                                            ?> 
                                                                        <option value="<?php echo ((isset($des->id) && !empty($des->id)) ? $des->id : ''); ?>" <?php echo ((isset($des->id) && !empty($des->id) &&  ($des->id == $designer_value)) ? 'selected="selected"' : ''); ?>><?php echo ((isset($des->first_name) && !empty($des->first_name)) ? $des->first_name : ''); ?> <?php echo ((isset($des->last_name) && !empty($des->last_name)) ? $des->last_name : ''); ?></option>
                                                            <?php 
                                                                    }
                                                                }
                                                            ?>
                                                        </select>
                                                    </label>
                                                </div>
                                                <div class="col-lg-2">
                                                    <div class="text-right">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control search_filter" name="keywords" placeholder="Search here ...">
                                                            <span class="input-group-btn">
                                                                <a class="btn btn-primary" href="javascript:void();">Search</a>
                                                            </span>
                                                        </div>
                                                     
                                                    </div>
                                                </div>
                                                <div class="col-lg-1">
                                                    <a href="<?php echo base_url(); ?>designermanager/order_list" class="btn btn-danger"><i class="fas fa-ban"></i> Clear</a>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-12 text-center">
                                                    <div id="loading_image" style="display:none;">
                                                        <img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>"style="margin-top: 50px;"  alt="Loader" />
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-lg-12 col-md-12 col-sm-12" id="keyword_list_widget" style="display: none;padding-left: 20px;padding-right: 20px;">
                                                    <hr>
                                                    <h4 class="title" style="margin-bottom: 10px;"><b>Searched Keywords</b></h4>
                                                    <ul style="list-style:none;color: #0098ca;font-size: 13px;line-height: 24px;padding-left: 0px;">
                                                        <li style="word-wrap: break-word;max-width: inherit;" id="keyword_list_array" ></li>
                                                    </ul>
                                                </div>
                                            </div>
                                            <div class="row mt-4">
                                                <div class="table-responsive mb-4">
                                                    <table class="table table-centered " style="border-collapse: collapse; width: 100%;">
                                                        <thead>
                                                            <tr>
                                                                <th>Order ID</th>
                                                                <th>Order Name</th>
                                                                <th>Customer</th>
                                                                <th>Date</th>
                                                                <th>Assigned To</th>
                                                                <th>Due Date</th>
                                                                <th>Order Status</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="order_data_list">
                                                           
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="text-disaply"  id="order_showing_entries" style="margin-top: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="pagination float-end" id="order_pagination" style="border:none;margin-top: 10px;">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- end row -->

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

      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <div class="modal fade" id="move_to_pending_for_design" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form class="validate_fields" method="post" id="brand_validate" action="<?php echo base_url(); ?>designermanager/move_to_pending_for_design" enctype="multipart/form-data">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Move to Pending for Design</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="order_id" value="" class="form-control">
                            
                            <div class="mb-3 form-group">
                                <label for="message-text" class="col-form-label">Message:</label>
                                <textarea class="form-control" id="message-text" name="comments"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="send_printablefile">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php 
            $this->load->view('designermanager/includes/foot'); 
        ?>
        <script src="<?php echo base_url()."assets/global";?>/js/bootstrapValidator.min.js"></script>

        <script type="text/javascript">
            $(document).ready(function() {

                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        comments: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                            }
                        }
                    }
                });

                $(document).on('click',".move_to_pending_design", function () {
                     var data_id = $(this).attr('data-id');
                     var url="<?php echo base_url(); ?>welcome/check_current_password";
                     swal({
                        title: "Are you sure?",
                        text: 'You want to change the order status? \n This will update the status to "Pending for Design."',
                        type: "warning",
                        showCancelButton: true,
                        // confirmButtonColor: '#DD6B55',
                        confirmButtonText: 'Yes, I am sure!',
                        cancelButtonText: "No, cancel it!",
                        confirmButtonClass: 'btn btn-success',
                        cancelButtonClass: 'btn btn-danger',
                        // closeOnConfirm: false,
                        // closeOnCancel: false
                     },
                     function(isConfirm) {
                        if (isConfirm) {
                            $('input[name="order_id"]').val(data_id);
                            $("#move_to_pending_for_design").modal('show');
                        } else {
                           // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                           swal({
                              title: 'Cancelled!',
                              timer: 1000,
                              // text: 'This User has got ' + new_status + ' !',
                              text: "Cancelled",
                              type: 'error'
                           });
                        }
                     });

                });
                // jQuery(window).load(function () {
                // $(window).on("load", function (evt) {
                // $(window).on('load', function () {
                $(window).ready(function () {
                    // alert('welocme loading');
                    if(getSearchParams('keywords')){
                        $('#keyword_list_widget').css("display", "");
                        $('#keyword_list_array').append('<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>' +' '+ '<a href="javascript:void(0);" class="close" id="cancel_keyword"> X </a>');
                    }

                

                    // if(getSearchParams('country')){
                    //   var country = getSearchParams('country');
                    //   $('[name="country"][value="' + country + '"]').attr('checked', 'checked');
                    //   getState(country);
                    // }

                    var new_url = '';
                    // alert('1');
                    $('#loading_image').css("display", "");
                    if(window.location.href.indexOf('?') != -1){
                        var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                    }
                    orderdataList(new_url);
                });
                    //   var new_url = '';
                    // alert('1');
                    //   $('#loading_image').css("display", "");
                    //   if(window.location.href.indexOf('?') != -1){
                    //     var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                    //   }
                    //   orderdataList(new_url);
                    // alert(1);
                function orderdataList(new_url, view_type = false){
                    // alert('coming here');
                    // $(".order_table_data").html();
                    $("#order_data_list").empty();
                    $.ajax({
                        type: 'GET',
                        url: '<?php echo base_url(); ?>api/designermanager/orders',
                        data: new_url,
                        datatype : "application/json",
                        contentType: "text/plain",
                        success: function (result) {
                            console.log(result.status);
                            // $('.order_table_data').empty();
                            if(result.status == 'success'){
                                if(result.orders){
                                    $("#order_data_list").empty();
                                    var order_data_list = '';
                                    $.each(result.orders, function (key,value) {
                                        var path = '';
                                        var status = '';
                                        var move_to_pending_design_btn = '';
                                        if(value.stage_status == 'pending_for_assign'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending (To Be Assigned)</div>';
                                        }else if(value.stage_status == 'pending_for_design'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
                                        }else if(value.stage_status == 'work_in_progress'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Work in Progress</div>';
                                        }else if(value.stage_status == 'pending_for_approval'){
                                            status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Approval</div>';
                                        }else if(value.stage_status == 'pending_for_printable_file'){
                                            status = '<div class="badge bg-pill bg-warning-subtle text-warning font-size-12">Pending for Final File</div>';
                                            move_to_pending_design_btn = '<a class="btn btn-warning btn-sm move_to_pending_design" data-id="'+value.id+'">Move to pending for design</a>';
                                        }else if(value.stage_status == 'completed'){
                                            status = '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>';
                                        }

                                        var decline_text = '';
                                        if(value.approval_status == 'declined'){
                                            decline_text = '<span style="color: #bf1e2e; font-weight: bold">( D )</span>';
                                        }

                                        var action = '<a href="<?php echo base_url();?>designermanager/order_details?id=' +value.id +  '" class="btn btn-primary btn-sm">View</a> <a href="<?php echo base_url();?>designermanager/order_details?id=' +value.id +  '#comments" class="btn btn-success btn-sm">Add Notes</a>'
                                      
                                        order_data_list += '<tr><td>#' +value.id +  '</td><td>' + value.order_name +  ' ' + decline_text + '</td><td>'+((value.first_name) ? value.first_name : '') +' '+ ((value.last_name) ? value.last_name : '')+'<p>'+((value.email_id) ? value.email_id : '')+'</p></td><td>' +value.added_date +  '</td><td>' + ((value.designer_name) ? value.designer_name : 'N / A') +  '</td><td>' +value.due_date +  '</td><td>' + status +  '</td><td>' +action + move_to_pending_design_btn + '</td></tr>';
                                    });
                                    order_data_list += '</div>';
                                    $("#order_data_list").append(order_data_list);
                                    $('#loading_image').css("display", "none");
                                    var  current_page = result.filters.page_number;
                                    var  page_limit = result.filters.page_limit;
                                    var  total_records = result.total_count;
                                    var total_pages = Math.ceil(total_records / page_limit);
                                    var item_per_page = page_limit;
                                    var count = result.length;
                                    // (parseInt(current_page) * parseInt(page_limit))
                                    document.getElementById('order_showing_entries').innerHTML = '<p>Showing ' + ((parseInt(current_page)-1) * parseInt(page_limit) + 1) + ' to '
                                    + (((parseInt(current_page) * parseInt(page_limit)) < parseInt(total_records))? (parseInt(current_page) * parseInt(page_limit)) :  parseInt(total_records))+ '  of  ' + total_records+' entries </p>';
                                    var result = (paginate_function(item_per_page, current_page, total_records, total_pages));
                                    document.getElementById('order_pagination').innerHTML = result;
                                }
                            }else{
                                $("#order_data_list").empty();
                                $("#order_data_list").append('<tr ><td colspan="7" style="text-align: center;">' + result.message + '</td></tr>');
                                $('#loading_image').css("display", "none");
                                document.getElementById('order_showing_entries').innerHTML = '';
                                document.getElementById('order_pagination').innerHTML = '';
                            }
                        }
                    });
                }

                function paginate_function(item_per_page, current_page, total_records, total_pages){
                    var pagination = '';
                    if(parseFloat(total_pages) > 0 && parseFloat(total_pages) != 1 && parseFloat(current_page) <= parseFloat(total_pages)){
                        var right_links    =  parseFloat(current_page) + 3;
                        var previous       =  parseFloat(current_page) - 3; //previous link
                        var next           = parseFloat(current_page) + 1; //next link
                        var first_link     = true; //boolean var to decide our first link
                        if(parseFloat(parseFloat(current_page)) > 1){
                            previous_link = (parseFloat(previous)==0)?1: parseFloat(previous);
                            pagination = pagination + '<a href="javascript:void(0);" data-page="1" class="order_pagination_filter" title="First">&laquo;</a>'; //first link
                            if(parseFloat(previous_link) > 0 ){
                                pagination = pagination +  '<a href="javascript:void(0);" data-page="'+ previous_link +'"  class="order_pagination_filter" title="Previous">&lt;</a>'; //previous link
                            }
                            for(var i = (parseFloat(current_page)-2); i < parseFloat(current_page); i++){ //Create left-hand side links
                                if(i > 0){
                                    pagination = pagination + '<a href="javascript:void(0);" data-page="' + i +'" class="order_pagination_filter"  title="Page'+ i +'">'+ i +'</a>';
                                }
                            }
                            first_link = false; //set first link to false
                        }

                        if (parseFloat(first_link)){ //if current active page is first link
                            pagination = pagination +  '<a href="javascript:void(0);" class="first active order_pagination_filter">'+ current_page +'</a>';
                        } else if(parseFloat(current_page) == parseFloat(total_pages)){
                            pagination = pagination + '<a href="javascript:void(0);" class="last active order_pagination_filter">'+ current_page +'</a>';
                        }else{ //regular current link
                            pagination = pagination + '<a href="javascript:void(0);" class="active order_pagination_filter ">'+ current_page +'</a>';
                        }
                        for(var i =  (parseFloat(current_page)+1); i < right_links ; i++){ //create right-hand side links
                            // console.log("i="+ i);
                            if(i <= parseFloat(total_pages)){
                                pagination = pagination + '<a href="javascript:void(0);" data-page="' + i + '" class="order_pagination_filter" title="Page '+ parseFloat(i) +'">'+ parseFloat(i) +'</a>';
                            }
                        }
                        if( parseFloat(current_page) < parseFloat(total_pages)){
                            var  next_link = (  i > parseFloat(total_pages))? parseFloat(total_pages) : i;
                            pagination = pagination + '<a href="javascript:void(0);" data-page="' + next_link +'" class="order_pagination_filter" title="Next">&gt;</a>'; //next link
                            pagination = pagination + '<a href="javascript:void(0);" data-page="' +  next_link + '" class="order_pagination_filter" title="Last">&raquo;</a>'; //last link
                        }
                    }
                    return pagination;
                }

                //Function to get url's
                function getUrlVars() {
                    var vars = [], hash;
                    //alert(window.location.href.indexOf('?'));
                    if(window.location.href.indexOf('?') != -1){
                        var hashes = window.location.href.slice(window.location.href.indexOf('?') + 1).split('&');
                        for(var i = 0; i < hashes.length; i++)
                        {
                            hash = hashes[i].split('=');
                            vars.push(hash[0]);
                            vars[hash[0]] = hash[1];
                        }
                    }
                    return vars;
                }

                function ajaxSearch(filter_name,filter_value){

                    var new_url = '';
                    var filters = getUrlVars();
                    if(filter_name == "keywords"){
                        filter_value=  filter_value.replace(/[^a-z0-9]+/gi, ',');
                    }
                    if(filters.hasOwnProperty(filter_name)){
                        var selected_filters = filters[filter_name].toString().split(',');
                        // alert(selected_filters);
                        if(filter_name == "state"){
                            selected_filters = [];
                            selected_filters.push([filter_value]);
                            filters.splice($.inArray(filter_name, filters),1);
                            if(selected_filters.length > 0){
                                filters.push([filter_name]);
                                filters[filter_name] = selected_filters;
                            }
                        }
                        else if(filter_name == "designer"){
                          selected_filters = [];
                          selected_filters.push([filter_value]);
                          filters.splice($.inArray(filter_name, filters),1);
                          if(selected_filters.length > 0){
                            filters.push([filter_name]);
                            filters[filter_name] = selected_filters;
                          }
                        }
                        else if(filter_name == "stage_status"){
                          selected_filters = [];
                          selected_filters.push([filter_value]);
                          filters.splice($.inArray(filter_name, filters),1);
                          if(selected_filters.length > 0){
                            filters.push([filter_name]);
                            filters[filter_name] = selected_filters;
                          }
                        }
                        else if(filter_name == "approval_status"){
                          selected_filters = [];
                          selected_filters.push([filter_value]);
                          filters.splice($.inArray(filter_name, filters),1);
                          if(selected_filters.length > 0){
                            filters.push([filter_name]);
                            filters[filter_name] = selected_filters;
                          }
                        }
                        else if(filter_name == "page_limit"){
                            selected_filters = [];
                            selected_filters.push([filter_value]);
                            filters.splice($.inArray(filter_name, filters),1);
                            if(selected_filters.length > 0){
                                filters.push([filter_name]);
                                filters[filter_name] = selected_filters;
                            }
                        }
                        else if(filter_name == "page_number"){
                            selected_filters = [];
                            selected_filters.push([filter_value]);
                            filters.splice($.inArray(filter_name, filters),1);
                            if(selected_filters.length > 0){
                                filters.push([filter_name]);
                                filters[filter_name] = selected_filters;
                            }
                        }
                        else if(filter_name == "order_direction"){
                            selected_filters = [];
                            selected_filters.push([filter_value]);
                            filters.splice($.inArray(filter_name, filters),1);
                            if(selected_filters.length > 0){
                                filters.push([filter_name]);
                                filters[filter_name] = selected_filters;
                            }
                        }
                        else if($.inArray(encodeURI(filter_value), selected_filters) != -1){
                            // var val = $.inArray(filter_value, selected_filters);
                            //alert($.inArray(filter_name, filters));
                            selected_filters.splice($.inArray(encodeURI(filter_value), selected_filters),1);
                            filters.splice($.inArray(filter_name, filters),1);
                            if(selected_filters.length > 0){
                                filters.push([filter_name]);
                                filters[filter_name] = selected_filters;
                            }

                        }else{
                            // alert(filter_name);alert(filters);
                            // alert($.inArray(filter_name, filters));
                            selected_filters.push(filter_value);
                            filters.splice($.inArray(filter_name, filters),1);
                            filters.push([filter_name]);
                            filters[filter_name] = selected_filters;
                        }
                    }else{

                        filters.push([filter_name]);
                        // filters[filter_name] = selected_filters;
                        filters[filter_name] = filter_value;
                    }
                        //alert(filters[filter_name]);
                    $.each(filters,function(index, value) {
                        // alert(index);alert(value);alert(filters[value]);
                        var current_filter_name = value;

                        var current_filters = filters[value];
                          // var current_filters = filters[value].trim("").trim("^,").trim(",$");
                        // alert(current_filter_name);alert(current_filters);
                        // alert(new_url.trim());
                        if (!new_url.trim()) {

                            new_url = new_url + '?' + current_filter_name + '=' + current_filters;
                            new_url=new_url.replace(/&?[^&?]+=(?=(?:&|$))/g, '');

                        }else{
                            new_url =  new_url + '&' + current_filter_name + '=' + current_filters;
                            new_url=new_url.replace(/&?[^&?]+=(?=(?:&|$))/g, '');
                              // new_url=new_url.replace(/?=(?=(?:&|$))/g, '');
                          // alert(new_url);
                        }
                      //  alert(current_filters);alert(current_filter_name);
                    });


                    base_url = <?php echo json_encode(base_url()); ?>;

                    new_url = new_url.substring(1);
                    return new_url;

                }

                //Pagination next links
                $(document).on('click','.order_pagination_filter',function(){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    // alert(view_type);
                    var filter_name = 'page_number';
                    var filter_value = $(this).attr('data-page');
                    var new_url = ajaxSearch(filter_name,filter_value);
                    appendGeturl(new_url);
                });

                //append a Get url parameters in url
                function appendGeturl(new_url,view_type = false){
                    // alert(view_type);
                    if(history.pushState){
                        window.history.pushState("object or string", "Title", ((new_url)? '<?php echo base_url(); ?>designermanager/order_list?'+ new_url : '<?php echo base_url(); ?>designermanager/order_list'));
                        if(getSearchParams('keywords')){
                            $('#keyword_list_widget').css("display", "");
                            $('#keyword_list_array small').remove();
                            $('#keyword_list_array').append( '<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>');
                            $('#keyword_list_array').append(((document.getElementById("cancel_keyword") !== null )? '' :'<a class="close" id="cancel_keyword">×</a>'));
                        }
                        else{
                            $('#keyword_list_widget').css("display", "none");
                        }
                        // alert(view_type);
                        orderdataList(new_url);
                        // }
                    }
                    else{
                        // alert('hi');
                        window.location.href = base_url+'designermanager/order_list'+ new_url;
                    }
                }

                $( document ).on( "change ", ".search_filter", function(e){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    var filter_name = $(this).attr('name').replace('[]','');
                    var filter_value = $(this).val();
                    $('#loading_image').css("display", "");
                    var new_url = ajaxSearch(filter_name,filter_value);
                    $('[name="keywords"]').val('');
                    $('#loading_image').show();
                    appendGeturl(new_url);
                });

                $(document).on('click','.clear_filter',function(){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    new_url = '';
                    appendGeturl(new_url);
                });

                $(document).on('click','.order_direction_filter',function(){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    // alert(view_type);
                    var filter_name = 'order_direction';
                    var filter_value = $(this).attr('data-value');
                    $('.order_direction_filter').css('color','');
                    $(this).css('color','#69255d');
                    $('#loading_image').css("display", "");
                    var new_url = ajaxSearch(filter_name,filter_value);
                    appendGeturl(new_url);
                });

                // surplus direction filter
                $(document).on('change','.order_page_limit_filter',function(){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    // alert(view_type);
                    var filter_name = 'page_limit';
                    var filter_value = $(this).val();
                    var new_url = ajaxSearch(filter_name,filter_value);
                    appendGeturl(new_url);
                });

                $(document).on('click', "#cancel_keyword", function () {
                    hashes =  location.href.replace(/&?keywords=([^&]$|[^&]*)/i, "").replace(/\?$/i, "");
                    if (hashes.substring(hashes.length-1) == "?"){
                        hashes = hashes.substring(1, hashes.length-1);
                    }

                    var new_url = hashes.replace(/#/, "" );
                    window.location.href = new_url;

                });

                $(window).on("popstate", function (evt) {
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    if(getSearchParams('keywords')){
                        $('#keyword_list_widget').css("display", "");
                        $('#keyword_list_array').append('<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>' +' '+ '<a href="javascript:void(0);" class="close" id="cancel_keyword"> X </a>');
                    }

                    var new_url = '';
                    $('#loading_image').css("display", "");
                    if(window.location.href.indexOf('?') != -1){
                        var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                    }
                    appendGeturl(new_url);

                    var currentLocation = window.location;
                    // window.location.href = currentLocation;
                });

                function getSearchParams(k){
                    var p={};
                    location.search.replace(/[?&]+([^=&]+)=([^&]*)/gi,function(s,k,v){p[k]=v})
                    return k?p[k]:p;
                }
            });
        </script>

    </body>
</html>
