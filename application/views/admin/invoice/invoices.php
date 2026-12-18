<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Admin Invoice List | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <style type="text/css">
            .invoice_pagination_filter{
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

            .invoice_pagination_filter.active{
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
                $this->load->view('admin/includes/header'); 
            ?>
            <!-- ========== Left Sidebar Start ========== -->
            <?php 
                $data['page'] = 'invoices';
                $this->load->view('admin/includes/sidebar',$data); 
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
                                    <h4 class="mb-0">Invoices List</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Invoices List</li>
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
                                                        <select name="invoice_direction" class="form-select search_filter">
                                                            <option value="">Sort By </option>
                                                            <?php echo ((isset($_GET['invoice_direction']) && (!empty($_GET['invoice_direction']) && $_GET['invoice_direction'] == 'asc'))? '' : '<option value="asc">Ascending</option>');?>
                                                            <?php echo ((isset($_GET['invoice_direction']) && (!empty($_GET['invoice_direction']) && $_GET['invoice_direction'] == 'desc'))? ''  : '<option value="desc">Descending</option>') ;?>
                                                          
                                                            <!-- </optgroup> -->
                                                        </select>
                                                    </label>
                                                </div>
                                                <div class="col-lg-3">
                                                    <div class="text-right">
                                                        <div class="input-group">
                                                            <input type="text" class="form-control search_filter" name="keywords" placeholder="Search here ...">
                                                            <span class="input-group-btn">
                                                                <a class="btn btn-primary" href="javascript:void();">Search</a>
                                                            </span>
                                                        </div>
                                                     
                                                    </div>
                                                </div>
                                                <div class="col-lg-2">
                                                    <a href="<?php echo base_url(); ?>admin/invoices" class="btn btn-danger"><i class="fas fa-ban"></i> Clear</a>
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
                                                                <th>Invoice No</th>
                                                                <th>Order Details</th>
                                                                <th>Customer Details</th>
                                                                <th>Invoice Date</th>
                                                                <th>Amount</th>
                                                                <th>Transaction</th>
                                                                <th>Payment Method</th>
                                                                <th style="width: 120px;">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="invoice_data_list">
                                                           
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="text-disaply"  id="invoice_showing_entries" style="margin-top: 10px;">
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="pagination float-end" id="invoice_pagination" style="border:none;margin-top: 10px;">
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
                    $this->load->view('admin/includes/footer'); 
                ?>
            </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->

      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('admin/includes/foot'); 
        ?>

        <script type="text/javascript">
            $(document).ready(function() {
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
                    invoicedataList(new_url);
                });
                    //   var new_url = '';
                    // alert('1');
                    //   $('#loading_image').css("display", "");
                    //   if(window.location.href.indexOf('?') != -1){
                    //     var new_url = window.location.href.slice(window.location.href.indexOf('?') + 1);
                    //   }
                    //   invoicedataList(new_url);
                    // alert(1);
                function invoicedataList(new_url, view_type = false){
                    // alert('coming here');
                    // $(".invoice_table_data").html();
                    $("#invoice_data_list").empty();
                    $.ajax({
                        type: 'GET',
                        url: '<?php echo base_url(); ?>api/admin/invoices',
                        data: new_url,
                        datatype : "application/json",
                        contentType: "text/plain",
                        success: function (result) {
                            console.log(result.status);
                            // $('.invoice_table_data').empty();
                            if(result.status == 'success'){
                                if(result.invoices){
                                    $("#invoice_data_list").empty();
                                    var invoice_data_list = '';
                                    $.each(result.invoices, function (key,value) {
                                        var path = '';
                                        var status = '';
                                        if(value.stage_status == 'pending_for_design'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Design</div>';
                                        }else if(value.stage_status == 'pending_for_approval'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Approval</div>';
                                        }else if(value.stage_status == 'pending_for_printable_file'){
                                            status = '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Pending for Final File</div>';
                                        }else if(value.stage_status == 'completed'){
                                            status = '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Completed</div>';
                                        }
                                        var action = '';

                                        var list_action = '<a href="<?php echo base_url();?>admin/invoice_details?id=' +value.id +  '"><i class="uil uil-eye font-size-18"></i></a>'; 

                                        var order_detials = '';
                                        // $.ajax({
                                        //     'async': false,
                                        //     type: 'POST',
                                        //     url: '<?php echo base_url(); ?>welcome/get_order_details_for_invoices',
                                        //     data: {
                                        //         'order_id' : value.order_id,
                                        //     },
                                        //     datatype : "html",
                                        //     cache: false,
                                        //     success: function (result) {
                                        //         // alert(result);
                                        //         order_detials = result;
                                        //     }
                                        // });

                                        // action = '<div class="dropdown">'+
                                        //             '<a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"><i class="uil uil-ellipsis-v"></i></a>'+
                                        //                 '<div class="dropdown-menu dropdown-menu-end">'+
                                        //                     list_action
                                        //                 '</div>'+
                                        //             '</div>';

                                        action = list_action
                                      
                                        invoice_data_list += '<tr><td>#' +value.id +  '</td><td>' + ((value.order_name) ? value.order_name : 'N / A') +  '</td><td>' + value.first_name + ' '+ value.last_name +  '<br>'+value.email_id+'<br>'+value.phone_no+'</td><td>' +value.added_date +  '</td><td>' + value.grand_total +  '</td><td>' +value.payment_intent_id +  '</td><td>' + ((value.payment_method) ? value.payment_method : 'N / A') +  '</td><td>' +action +  '</td></tr>';
                                    });
                                    invoice_data_list += '</div>';
                                    $("#invoice_data_list").append(invoice_data_list);
                                    $('#loading_image').css("display", "none");
                                    var  current_page = result.filters.page_number;
                                    var  page_limit = result.filters.page_limit;
                                    var  total_records = result.total_count;
                                    var total_pages = Math.ceil(total_records / page_limit);
                                    var item_per_page = page_limit;
                                    var count = result.length;
                                    // (parseInt(current_page) * parseInt(page_limit))
                                    document.getElementById('invoice_showing_entries').innerHTML = '<p>Showing ' + ((parseInt(current_page)-1) * parseInt(page_limit) + 1) + ' to '
                                    + (((parseInt(current_page) * parseInt(page_limit)) < parseInt(total_records))? (parseInt(current_page) * parseInt(page_limit)) :  parseInt(total_records))+ '  of  ' + total_records+' entries </p>';
                                    var result = (paginate_function(item_per_page, current_page, total_records, total_pages));
                                    document.getElementById('invoice_pagination').innerHTML = result;
                                }
                            }else{
                                $("#invoice_data_list").empty();
                                $("#invoice_data_list").append('<tr ><td colspan="7" style="text-align: center;">' + result.message + '</td></tr>');
                                $('#loading_image').css("display", "none");
                                document.getElementById('invoice_showing_entries').innerHTML = '';
                                document.getElementById('invoice_pagination').innerHTML = '';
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
                            pagination = pagination + '<a href="javascript:void(0);" data-page="1" class="invoice_pagination_filter" title="First">&laquo;</a>'; //first link
                            if(parseFloat(previous_link) > 0 ){
                                pagination = pagination +  '<a href="javascript:void(0);" data-page="'+ previous_link +'"  class="invoice_pagination_filter" title="Previous">&lt;</a>'; //previous link
                            }
                            for(var i = (parseFloat(current_page)-2); i < parseFloat(current_page); i++){ //Create left-hand side links
                                if(i > 0){
                                    pagination = pagination + '<a href="javascript:void(0);" data-page="' + i +'" class="invoice_pagination_filter"  title="Page'+ i +'">'+ i +'</a>';
                                }
                            }
                            first_link = false; //set first link to false
                        }

                        if (parseFloat(first_link)){ //if current active page is first link
                            pagination = pagination +  '<a href="javascript:void(0);" class="first active invoice_pagination_filter">'+ current_page +'</a>';
                        } else if(parseFloat(current_page) == parseFloat(total_pages)){
                            pagination = pagination + '<a href="javascript:void(0);" class="last active invoice_pagination_filter">'+ current_page +'</a>';
                        }else{ //regular current link
                            pagination = pagination + '<a href="javascript:void(0);" class="active invoice_pagination_filter ">'+ current_page +'</a>';
                        }
                        for(var i =  (parseFloat(current_page)+1); i < right_links ; i++){ //create right-hand side links
                            // console.log("i="+ i);
                            if(i <= parseFloat(total_pages)){
                                pagination = pagination + '<a href="javascript:void(0);" data-page="' + i + '" class="invoice_pagination_filter" title="Page '+ parseFloat(i) +'">'+ parseFloat(i) +'</a>';
                            }
                        }
                        if( parseFloat(current_page) < parseFloat(total_pages)){
                            var  next_link = (  i > parseFloat(total_pages))? parseFloat(total_pages) : i;
                            pagination = pagination + '<a href="javascript:void(0);" data-page="' + next_link +'" class="invoice_pagination_filter" title="Next">&gt;</a>'; //next link
                            pagination = pagination + '<a href="javascript:void(0);" data-page="' +  next_link + '" class="invoice_pagination_filter" title="Last">&raquo;</a>'; //last link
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
                        // else if(filter_name == "solicitation_status"){
                        //   selected_filters = [];
                        //   selected_filters.push([filter_value]);
                        //   filters.splice($.inArray(filter_name, filters),1);
                        //   if(selected_filters.length > 0){
                        //     filters.push([filter_name]);
                        //     filters[filter_name] = selected_filters;
                        //   }
                        // }
                        // else if(filter_name == "stage_status"){
                        //   selected_filters = [];
                        //   selected_filters.push([filter_value]);
                        //   filters.splice($.inArray(filter_name, filters),1);
                        //   if(selected_filters.length > 0){
                        //     filters.push([filter_name]);
                        //     filters[filter_name] = selected_filters;
                        //   }
                        // }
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
                        else if(filter_name == "invoice_direction"){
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
                $(document).on('click','.invoice_pagination_filter',function(){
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
                        window.history.pushState("object or string", "Title", ((new_url)? '<?php echo base_url(); ?>admin/invoices?'+ new_url : '<?php echo base_url(); ?>admin/invoices'));
                        if(getSearchParams('keywords')){
                            $('#keyword_list_widget').css("display", "");
                            $('#keyword_list_array small').remove();
                            $('#keyword_list_array').append( '<small style="font-size:14px;">' + getSearchParams('keywords') + '</small>');
                            $('#keyword_list_array').append(((document.getElementById("cancel_keyword") !== null )? '' :'<a class="close" id="cancel_keyword"> X </a>'));
                        }
                        else{
                            $('#keyword_list_widget').css("display", "none");
                        }
                        // alert(view_type);
                        invoicedataList(new_url);
                        // }
                    }
                    else{
                        // alert('hi');
                        window.location.href = base_url+'admin/invoices'+ new_url;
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

                $(document).on('click','.invoice_direction_filter',function(){
                    // var view_type = $('.viewTypeclass').find('a.active').attr("data-value");
                    // alert(view_type);
                    var filter_name = 'invoice_direction';
                    var filter_value = $(this).attr('data-value');
                    $('.invoice_direction_filter').css('color','');
                    $(this).css('color','#69255d');
                    $('#loading_image').css("display", "");
                    var new_url = ajaxSearch(filter_name,filter_value);
                    appendGeturl(new_url);
                });

                // surplus direction filter
                $(document).on('change','.invoice_page_limit_filter',function(){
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
