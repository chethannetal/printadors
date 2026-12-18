<!DOCTYPE html>
<html lang="en">
  <head>
    <?php
        $data['title'] = 'Customer :: Pending Orders | Printadors';
        $this->load->view('customernew/includes/head',$data);
    ?>

    <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
    <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>
    <style type="text/css">
      .search_order {
        float: right;
        border: 1px solid #ccc;
        height: 40px;
        padding: 5px;
      }
    </style>
    <style type="text/css">
        .badge-primary{
          color: #fff;
          background-color: #007bff;
          font-size: 10pt;
          font-weight: 400;
        }

        .badge-danger{
          color: #fff;
          background-color: #dc3545;
          font-size: 10pt;
          font-weight: 400;
        }
       
        .badge-warning{
          color: #000;
          background-color: #ffc107;
          font-size: 10pt;
          font-weight: 400;
        }
        .badge-info{
          color: #fff;
          background-color: #17a2b8;
          font-size: 10pt;
          font-weight: 400;
        }
        .badge-success{
          color: #fff;
          background-color: #28a745;
          font-size: 10pt;
          font-weight: 400;
        }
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
    <!-- Preloader -->
    <div class="preloader">
      <div class="loading">
        <div class="bar bar1"></div>
        <div class="bar bar2"></div>
        <div class="bar bar3"></div>
        <div class="bar bar4"></div>
        <div class="bar bar5"></div>
        <div class="bar bar6"></div>
        <div class="bar bar7"></div>
        <div class="bar bar8"></div>
      </div>
    </div>
    <div id="smooth-wrapper">
      <div id="smooth-content">
        <main>
          <!-- Header area start -->
          <?php
              $this->load->view('customernew/includes/header');
          ?>
          <!-- Header area end -->
          <!-- account wrapper  -->
          <div class="woocomerce__account">
            <div class="container">
            <!-- <div class="container-fluid" style="padding: 0px 100px !important;"> -->
              <div class="woocomerce__account-wrapper">
                <?php
                  $data['page'] = 'pending_orders';
                  $this->load->view('customernew/includes/sidebar',$data);
                ?>
                <div class="woocomerce__account-right">
                  <div class="tab-content" id="myTabContent">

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
                    <div class="tab-pane fade show active" id="pending_orders" role="tabpanel" aria-labelledby="profile-tab">
                      <div class="woocomerce__account-rtitlewrap">
                        <span class="woocomerce__account-rtitle">Pending Orders List: </span>
                      </div>

                      <div class="row">

                        <div class="col-md-12" style="padding: 10px;">
                          <div class="filter">
                             <div class="row pt-3">
                                <div class="col-md-2 col-sm-4 col-xs-4 p-1">
                                    <div id="dropdown" class="rounded border">
                                        <select name="page_limit" class="form-select search_filter">
                                          <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit'])))? '<option value="'.$_GET['page_limit'].'">'.$_GET['page_limit'].'</option>' : '');?>
                                          <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '10'))? '' : '<option value="10">10</option>');?>
                                          <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '25'))? ''  : '<option value="25">25</option>') ;?>
                                          <?php echo ((isset($_GET['page_limit']) && (!empty($_GET['page_limit']) && $_GET['page_limit'] == '50'))? '' : '<option value="50">50</option>')  ;?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2 col-sm-4 col-xs-4 p-1">
                                    <div id="dropdown" class=" rounded border  ">
                                        <select name="order_direction" class="form-select search_filter">
                                          <option value="">Sort By </option>
                                          <option value="asc" <?php echo (isset($_GET['order_direction']) && !empty($_GET['order_direction']) && ($_GET['order_direction'] == 'asc')) ? "selected='selected'" : ''; ?>>Ascending</option>
                                          <option value="desc" <?php echo (isset($_GET['order_direction']) && !empty($_GET['order_direction']) && ($_GET['order_direction'] == 'desc')) ? "selected='selected'" : ''; ?>>Descending </option>
                                        </select>
                                    </div>
                                </div>

                                <?php
                                    $stage_status_value = (isset($_GET['stage_status']) && !empty($_GET['stage_status'])) ? $_GET['stage_status'] : '';
                                ?>

                                <div class="col-md-3 col-sm-4 col-xs-4 p-1">
                                    <div id="dropdown" class=" rounded border ">
                                        <select name="stage_status" class="form-select search_filter">
                                          <option value="">Stage Status</option>
                                          <option value="pending_for_assign" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_assign')) ? 'selected="selected"' : ''); ?>>Pending (To Be Assigned)</option>
                                          <option value="pending_for_design" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_design')) ? 'selected="selected"' : ''); ?>>Pending for Design</option>
                                          <option value="work_in_progress" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'work_in_progress')) ? 'selected="selected"' : ''); ?>>Work in Progress</option>
                                          <option value="pending_for_approval" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_approval')) ? 'selected="selected"' : ''); ?>>Pending for Approval</option>
                                          <option value="pending_for_printable_file" <?php echo ((isset($stage_status_value) && !empty($stage_status_value) &&  ($stage_status_value == 'pending_for_printable_file')) ? 'selected="selected"' : ''); ?>>Pending for Final File</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-sm-2 p-1 ">
                                    <input name="keywords" class="form-control search_filter" type="text" placeholder="Search..." style="background: #fff;">
                                </div>
                                <div class="col-sm-3 p-1">
                                    <div class="filter-button">
                                       <a class="btn btn-primary custom_button1 inner" href="javascript:void(0);" style=""> search </a>
                                       <a class="btn btn-danger custom_button2" href="<?php echo base_url(); ?>customer/pending_orders" style="">  clear </a>
                                   </div>
                                </div>
                          </div>
                        </div>
                      </div>
                        <div class="row">
                            <div class="col-md-12 text-center">
                                <div id="loading_image" style="display:none;">
                                    <img src="<?php echo base_url(). 'assets/loader-dark.gif'; ?>"style="margin-top: 50px;"  alt="Loader" />
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="table cart-table">
                                <thead>
                                    <tr>

                                        <th scope="col" style="width: auto;" >Order Name</th>
                                        <th scope="col"style="width: 14%;" >Posted On</th>
                                        <th scope="col" style="width: 14%;">Due Date</th>
                                        <th scope="col" >Status</th>
                                        <th scope="col" style="width: 24%;">Action</th>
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
          </div>
          <!-- /account wrapper  -->
        </main>
        <?php
            $this->load->view('customernew/includes/footer');
        ?>
        <!-- /footer  -->
      </div>
    </div>
    <!-- All JS files -->
    <?php
        $this->load->view('customernew/includes/foot');
    ?>
    <script type="text/javascript">
        // $(document).tooltip({selector: '[data-toggle="tooltip"]'});
        $(document).ready(function() {
            $('body').tooltip({selector: '[data-toggle="tooltip"]'});
            $(document).on('click',".cancel_order", function () {
                var order_id = $(this).attr('data-id');
                var url="<?php echo base_url(); ?>welcome/check_current_password";
                var curl="<?php echo base_url(); ?>customer/cancel_order/"+order_id;
                swal({
                    title: "Are you sure?",
                    text: "You want to cancel this order!",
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

                        swal({
                            title: "Enter Your Password",
                            //text: "Write something interesting:",
                            type: "input",
                            inputType: "password",
                            animation: "slide-from-top",
                            inputPlaceholder: "Enter Your Password",
                            showCancelButton: true,
                            closeOnConfirm: false,
                            closeOnCancel: true,
                        },
                        function(inputValue){
                            if(isConfirm){
                                if (inputValue === false) return false;

                                if (inputValue === "") {
                                    swal.showInputError("Please enter the Password!");
                                    return false
                                }else{
                                    // alert('coming here');
                                    $.ajax({
                                        type: "POST",
                                        data: {
                                            'password': inputValue
                                        },
                                        url: url,
                                        dataType: 'json',
                                        success: function (data) {
                                            if(data.status == 1){
                                                window.location.href = curl;
                                            }else{
                                                swal({
                                                    title: 'Invalid!',
                                                    timer: 4000,
                                                    // text: 'This User has got ' + new_status + ' !',
                                                    text: "The password you have entered is incorrect. Please enter correct password and try again.",
                                                    type: 'error'
                                                });
                                            }
                                            // setTimeout(function(){
                                            //       location.reload();
                                            //     }, 1500);

                                        }
                                    });
                                }
                            }else{
                                swal({
                                    title: 'Cancelled!',
                                    timer: 1000,
                                    // text: 'This User has got ' + new_status + ' !',
                                    text: "You have cancelled the process of cancel order.",
                                    type: 'error'
                                });
                                setTimeout(function(){
                                    location.reload();
                                }, 1000);
                            }

                        });

                        die();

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
                    url: '<?php echo base_url(); ?>api/customer/orders',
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
                                    var is_subscribed = "<?php echo $is_subscribed; ?>";
                                    var path = '';
                                    var status = '';
                                    if(value.stage_status == 'pending_for_assign'){
                                        status = '<span class="badge badge-pill badge-warning">Pending (To Be Assigned)</span>';
                                    }else if(value.stage_status == 'pending_for_design'){
                                        status = '<span class="badge badge-danger">Pending for Design</span>';
                                    }else if(value.stage_status == 'work_in_progress'){
                                        status = '<span class="badge badge-primary">Work in Progress</span>';
                                    }else if(value.stage_status == 'pending_for_approval'){
                                        status = '<span class="badge badge-info">Pending for Approval</span>';
                                    }else if(value.stage_status == 'pending_for_printable_file'){
                                        status = '<span class="badge badge-success">Pending for Final File</span>';
                                    }else if(value.stage_status == 'completed'){
                                        status = '<span class="badge badge-success">Completed</span>';
                                    }
                                    var action = '';

                                    var list_action = '<a href="<?php echo base_url();?>customer/order_details?id=' +value.id +  '" class="woocomerce__cart-close btn btn-primary btn-sm" style="margin: 0px 2px;" data-toggle="tooltip" data-placement="top" title="View">'+
                                      '<i class="fa fa-eye"></i> '+
                                    '</a>';
                                    if(value.stage_status == 'pending_for_assign'){
                                      list_action += '<a href="<?php echo base_url();?>customer/edit_order?id=' +value.id +  '" class="woocomerce__cart-close btn btn-info btn-sm" style="margin: 0px 2px;" data-toggle="tooltip" data-placement="top" title="Edit">'+
                                        '<i class="fa fa-edit"></i> '+
                                      '</a>';
                                        // list_action += '<a href="<?php echo base_url();?>customer/edit_order?id=' +value.id +  '" class="dropdown-item">Edit</a>';
                                    }
                                    if(value.stage_status == 'pending_for_approval'){
                                        // list_action += '<a href="<?php echo base_url();?>customer/' +value.approval_link +  '" class="dropdown-item">Approval</a>';
                                        list_action += '<a href="<?php echo base_url();?>customer/' +value.approval_link +  '" class="woocomerce__cart-close btn btn-warning btn-sm" style="margin: 0px 2px;" data-toggle="tooltip" data-placement="top" title="Approval">'+
                                          '<i class="fa fa-check-circle"></i> '+
                                        '</a>';
                                    }
                                    if(value.stage_status == 'pending_for_assign' && value.is_rush_order != 1){
                                        // list_action += '<a href="<?php echo base_url();?>customer/make_rush_order?id=' +value.id +  '" class="dropdown-item">Make Rush Order</a>';
                                        list_action += '<a href="<?php echo base_url();?>customer/make_rush_order?id=' +value.id +  '" class="woocomerce__cart-close btn btn-warning btn-sm" style="margin: 0px 2px;" data-toggle="tooltip" data-placement="top" title="Rush This Order">'+
                                          '<i class="fa fa-clock"></i> '+
                                        '</a>';
                                    }

                                    list_action += '<a href="<?php echo base_url();?>customer/order_details?id=' +value.id +  '&comments=1" class="woocomerce__cart-close btn btn-success btn-sm" style="margin: 0px 2px;" data-toggle="tooltip" data-placement="top" title="Add Notes">'+
                                      '<i class="fa fa-sticky-note "></i> '+
                                    '</a>';
                                    if(value.stage_status == 'pending_for_assign' && is_subscribed == 1){
                                        // list_action += '<a href="<?php echo base_url();?>customer/make_rush_order?id=' +value.id +  '" class="dropdown-item">Make Rush Order</a>';
                                        list_action += '<a href="javascript:void(0);" class="woocomerce__cart-close btn btn-danger btn-sm cancel_order" style="margin: 0px 2px;" data-id="' +value.id +  '" data-toggle="tooltip" data-placement="top" title="Cancel Order">'+
                                          '<i class="fa fa-trash"></i>'+
                                        '</a>';
                                    }

                                    action = '<div class="dropdown">'+
                                                '<a class="text-muted dropdown-toggle font-size-18 px-2" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true"><i class="uil uil-ellipsis-v"></i></a>'+
                                                    '<div class="dropdown-menu dropdown-menu-end">'+
                                                        list_action
                                                    '</div>'+
                                                '</div>';

                                    order_data_list += '<tr>'+
                                        '<td class="comments">'+
                                           '<div class="woocomerce__cart-rcontent">'+
                                              '<span class="woocomerce__cart-rtitle">'+
                                                '<a href="<?php echo base_url();?>customer/order_details?id=' +value.id +  '">#'+ value.id +' '+ value.order_name +  '</a>'+
                                              '</span>'+
                                            '</div>'+
                                        '</td>'+
                                        '<td data-title="Posted On"><p>' +value.added_date +  '</p></td>'+
                                        '<td data-title="Due date"><p>' +value.due_date +  '</p></td>'+
                                        '<td data-title="Status">'+status+'</td>'+
                                        '<td data-title="Action">'+
                                         list_action+
                                        '</td>'+
                                    '</tr>';
                                    // order_data_list += '<tr><td>#' +value.id +  '</td><td>' + value.order_name +  '</td><td>' +value.added_date +  '</td><td>' + ((value.designer_name) ? value.designer_name : 'N / A') +  '</td><td>' +value.due_date +  '</td><td>' + status +  '</td><td>' +action +  '</td></tr>';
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
                            $("#order_data_list").append('<tr ><td colspan="5" style="text-align: center;">' + result.message + '</td></tr>');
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
                    // else if(filter_name == "solicitation_status"){
                    //   selected_filters = [];
                    //   selected_filters.push([filter_value]);
                    //   filters.splice($.inArray(filter_name, filters),1);
                    //   if(selected_filters.length > 0){
                    //     filters.push([filter_name]);
                    //     filters[filter_name] = selected_filters;
                    //   }
                    // }
                    else if(filter_name == "stage_status"){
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
                    window.history.pushState("object or string", "Title", ((new_url)? '<?php echo base_url(); ?>customer/pending_orders?'+ new_url : '<?php echo base_url(); ?>customer/pending_orders'));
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
                    orderdataList(new_url);
                    // }
                }
                else{
                    // alert('hi');
                    window.location.href = base_url+'customer/pending_orders'+ new_url;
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
