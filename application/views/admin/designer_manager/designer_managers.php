<!doctype html>
<html lang="en">

    <head>
        
        <?php 
            $data['title'] = 'Design Managers | Printadors';
            $this->load->view('admin/includes/head',$data); 
        ?>
        <link rel="stylesheet" href="<?php echo base_url().'assets/countrycode/css/intlTelInput.css';?>">
        <link href="<?php echo base_url();?>assets/global/select2/select2.min.css" rel="stylesheet" />
        <link href="<?php echo base_url();?>assets/sweetalert/css/sweetalert.css" rel="stylesheet" type="text/css">
        <script type="text/javascript" src="<?php echo base_url().'assets/sweetalert/js/sweet_alert.min.js';?>"></script>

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
                $data['page'] = 'designer_manager';
                $this->load->view('admin/includes/sidebar',$data); 
            ?>
            <?php
                $redirect_url = base_url(uri_string());
                $redirect_url = $_SERVER['QUERY_STRING'] ? $redirect_url.'?'.$_SERVER['QUERY_STRING'] : $redirect_url;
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
                                    <h4 class="mb-0">Design Managers</h4>

                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);">Home</a></li>
                                            <li class="breadcrumb-item active">Design Managers</li>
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
                                            <div>
                                                <a href="<?php echo base_url(); ?>admin/manage_designer_manager" class="btn btn-success waves-effect waves-light mb-3"><i class="fa fa-plus me-1"></i> Add Design Manager</a> 
                                            </div>
        
                                            <div class="table-responsive mb-4">
                                                <table class="table table-centered datatable dt-responsive nowrap table-card-list" style="border-collapse: collapse; width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th>Name</th>
                                                            <th>Email</th>
                                                            <th>Phone</th>
                                                            <th>Join Date</th>
                                                            <th>Status</th>
                                                            <th style="width: 120px;">Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    <?php 
                                                        if(isset($designer_managers) && !empty($designer_managers)) { 
                                                           $row=1;
                                                           foreach($designer_managers as $list) { 
                                                    ?>
                                                                <tr>
                                                                    <td>
                                                                        <img src="<?php echo base_url(); ?>assets/minible/images/users/user.jpg" alt="" class="avatar-xs rounded-circle me-2">
                                                                        <span><?php echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?></span>
                                                                    </td>
                                                                    <td><?php echo ((isset($list->email) && !empty($list->email)) ? $list->email : ''); ?></td>
                                                                    
                                                                    <td><?php echo ((isset($list->phone) && !empty($list->phone)) ? $list->phone : ''); ?></td>
                                                                    <td><?php echo (isset($list->date_added) && !empty($list->date_added)) ? date("m-d-Y", strtotime($list->date_added)) : ''; ?></td>
                                                                    <?php
                                                                        $ban = $this->aauth->is_banned($list->user_id);
                                                                    ?>
                                                                    <td>
                                                                        <?php echo ((isset($ban) && !empty($ban)) ? '<div class="badge bg-pill bg-danger-subtle text-danger font-size-12">Inactive</div>' : '<div class="badge bg-pill bg-success-subtle text-success font-size-12">Active</div>'); ?>
                                                                        
                                                                    </td>
                                                                    <td>
                                                                        <a href="<?php echo base_url(); ?>admin/designer_manager_details?id=<?php echo $list->id; ?>" class="px-2 text-primary "><i class="uil uil-eye font-size-18"></i></a>
                                                                        <!-- <a href="javascript:void(0);" class="px-2 text-primary  editModal" data-dmid="<?php //echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" data-phone="<?php //echo ((isset($list->phone) && !empty($list->phone)) ? $list->phone : ''); ?>"><i class="uil uil-eye font-size-18"></i></a>
                                                                        <a href="javascript:void(0);" class="px-2 text-primary   change_password" data-user="<?php //echo $list->user_id; ?>" data-name="<?php //echo ((isset($list->first_name) && !empty($list->first_name)) ? $list->first_name : ''); ?> <?php //echo ((isset($list->last_name) && !empty($list->last_name)) ? $list->last_name : ''); ?>"><i class="uil uil-lock-alt font-size-18"></i></a>
                                                                        <a href="javascript:void(0);" class="px-2 text-primary changestatus" data-user="<?php //echo ((isset($list->user_id) && !empty($list->user_id)) ? $list->user_id : ''); ?>" data-id="<?php //echo ((isset($list->id) && !empty($list->id)) ? $list->id : ''); ?>" data-status="<?php //echo (!empty($ban)) ? 'suspended' : 'active'; ?>"><i class="uil uil-pen font-size-18"></i></a> -->
                                                                    </td>
                                                                </tr>
                                                    <?php 
                                                                $row++; 
                                                            } 
                                                        }
                                                    ?>
                                                    </tbody>
                                                </table>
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

        <div id="passwordModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form class=" reset_password" action="<?php echo base_url(); ?>admin/change_password" method="POST" autocomplete="off">
                        <input type="hidden" class="form-control" name="redirect_url" value="<?php echo ((isset($redirect_url) && !empty($redirect_url)) ? $redirect_url : ''); ?>">
                        <input type="hidden" class="form-control" name="user_id">
                        <div class="modal-header">
                            <h5 class="modal-title" id="myModalLabel">Reset Password - <span class="name">Johan Doe</span></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">         
                                                                               
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Enter Password</label>
                                        <input type="password" class="form-control" id="formrow-email-input" placeholder="Enter Password" name="password">
                                    </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Confirm Password</label>
                                        <input type="password" class="form-control" id="formrow-email-input" placeholder="Enter Confirm Password" name="repassword">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Update Password</button>
                        </div>
                    </form>
                </div><!-- /.modal-content -->

               
            </div><!-- /.modal-dialog -->
        </div>
        <div id="editModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel">View Profile - #DESIMAN1001 John Doe</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        </button>
                    </div>
                    <form class=" validate_fields" action="<?php echo base_url(); ?>admin/manage_designer_manager" method="POST" autocomplete="off">
                        <div class="modal-body">
                            
                            <input type="hidden" name="designer_manager_id" class="form-control">
                            <div class="row">         
                                                                               
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">First Name</label>
                                        <input type="text" name="first_name" class="form-control" id="designer-manager-fname" value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" id="designer-manager-lname" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">                                                            
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Phone Number</label>
                                        <input type="text" class="form-control"  name="phone"  id="phone" placeholder="Enter Phone Number">
                                        <input type="hidden"  class="form-control" name="user_phone">
                                        <input type="hidden" class="form-control" name="address_id" value="">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Email Id</label>
                                        <input type="text" name="email" class="form-control" id="designer-manager-email" value="">
                                    </div>
                                </div>
                            </div>
                            <div class="row">  
                                <div class="col-md-6">  
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-Fullname-input">Address1</label>
                                        <input type="text" name="address1" class="form-control" id="designer-manager-address1" value="">
                                    </div> 
                                </div> 
                                <div class="col-md-6">  
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-Fullname-input">Address2</label>
                                        <input type="text" name="address2" class="form-control" id="designer-manager-address2" value="">
                                    </div> 
                                </div> 
                            </div>  
                            <div class="row"> 
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Country</label>
                                        <select name="country" id="designer-manager-country" class="form-control select">
                                        </select>
                                    </div>
                                </div>                                                    
                                
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">State</label>
                                        <select name="state" id="designer-manager-state" class="form-control select">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="row"> 
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">City</label>
                                        <select name="city" id="designer-manager-city" class="form-control select">
                                        </select>
                                    </div>
                                </div> 
                                <div class="col-md-6">
                                    <div class="mb-3 form-group">
                                        <label class="form-label" for="formrow-email-input">Zip Code</label>
                                        <input type="text" class="form-control" id="designer-manager-zip" name="zipcode">
                                    </div>
                                </div>
                            </div>
                            
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save changes</button>
                        </div>
                    </form>
                </div><!-- /.modal-content -->
            </div><!-- /.modal-dialog -->
        </div>
      
        <!-- Right bar overlay-->
        <div class="rightbar-overlay"></div>

        <?php 
            $this->load->view('admin/includes/foot'); 
        ?>
        <script src="<?php echo base_url();?>assets/global/js/bootstrapValidator.min.js"></script>
        <script src="<?php echo base_url();?>assets/global/js/jquery.mask.js"></script>
        <script src="<?php echo base_url();?>assets/countrycode/js/intlTelInput.js"></script>
        <script src="<?php echo base_url();?>assets/global/select2/select2.min.js"></script>

        <script type="text/javascript">
            $(document).ready( function () {

                $(document).on('click',".editModal", function () {
                    var designer_manager_id = $(this).attr('data-dmid');
                    var data_phone = $(this).attr('data-phone');
                    var url = "<?php echo base_url(); ?>admin/get_designer_manager";
                    // alert(designer_manager_id);
                    $.ajax({
                        type: "POST",
                        data: {
                            'designer_manager_id': designer_manager_id
                            },
                        url: url,
                        dataType: 'json',
                        success: function (data) {
                            if(data.status == 1){
                                var address_url = "<?php echo base_url(); ?>admin/get_designer_manager_address";
                                var address_id = data.designer_manager_data.address_id;
                                $('#designer-manager-fname').val(data.designer_manager_data.first_name);
                                $('#designer-manager-lname').val(data.designer_manager_data.last_name);
                                $("#phone").intlTelInput("setNumber", data.designer_manager_data.phone);
                                $("#phone").intlTelInput("setNumber", data.designer_manager_data.phone);
                                $("input[name=user_phone]").val(data.designer_manager_data.phone);
                                $("input[name=address_id]").val(address_id);
                                $("input[name=designer_manager_id]").val(data.designer_manager_data.id);
                                $('#designer-manager-email').val(data.designer_manager_data.email);
                                $('#designer-manager-address1').val(data.designer_manager_data.address1);
                                $('#designer-manager-address2').val(data.designer_manager_data.address2);
                                $('#designer-manager-city').val(data.designer_manager_data.city_name);
                                $('#designer-manager-state').val(data.designer_manager_data.state_name);
                                $('#designer-manager-zip').val(data.designer_manager_data.zipcode);
                                // alert(data.designer_manager_data.id);

                                $('#designer-manager-country').select2({
                                    placeholder: "Search Country",
                                    dropdownParent: $('#editModal .modal-body'),
                                    width: '100%',
                                    language: {
                                        noResults: function (params) {
                                            return "No country were found";
                                        }
                                    },
                                    allowClear: true,
                                    maximumSelectionSize: 1,
                                    minimumInputLength:0,
                                    ajax: {
                                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_country',
                                        dataType: 'json',
                                        async: true,
                                        data:{
                                            pagination:false
                                        },
                                        data: function (keyword) {
                                            return {
                                                search_param : keyword.term,

                                            };
                                        },
                                        processResults: function (data) {
                                            return {
                                                results: $.map(data.data, function(value) {
                                                    return {
                                                        text : value.location,
                                                        id : value.slug,
                                                    }
                                                })
                                            };
                                        },
                                        cache: true
                                    },
                                    escapeMarkup: function (markup) { return markup; },
                                });
                                $('#designer-manager-country').val("").trigger('change');
                                $('#designer-manager-country').append(new Option(data.designer_manager_data.country_name,data.designer_manager_data.country, true, true)).trigger('change');

                                $('#designer-manager-state').select2({
                                    placeholder: "Search State",
                                    dropdownParent: $('#editModal .modal-body'),
                                    width: '100%',
                                    language: {
                                        noResults: function (params) {
                                            return "No State were found";
                                        }
                                    },
                                    allowClear: true,
                                    maximumSelectionSize: 1,
                                    minimumInputLength:0,
                                    ajax: {
                                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_state',
                                        dataType: 'json',
                                        async: true,
                                        data:{
                                            pagination:false
                                        },
                                        data: function (keyword) {
                                            return {
                                                search_param : keyword.term,
                                                parent_id : $('#designer-manager-country').val(),
                                            };
                                        },
                                        processResults: function (data) {
                                            return {
                                                results: $.map(data.data, function(value) {
                                                    return {
                                                        text : value.location_code + ' - ' + value.location,
                                                        id : value.slug,
                                                    }
                                                })
                                            };
                                        },
                                        cache: true
                                    },
                                    escapeMarkup: function (markup) { return markup; },
                                });
                                $('#designer-manager-state').val("").trigger('change');
                                $('#designer-manager-state').append(new Option(data.designer_manager_data.state_name,data.designer_manager_data.state, true, true)).trigger('change');

                                $('#designer-manager-city').select2({
                                    placeholder: "Search City",
                                    dropdownParent: $('#editModal .modal-body'),
                                    width: '100%',
                                    language: {
                                        noResults: function (params) {
                                            return "No City were found";
                                        }
                                    },
                                    allowClear: true,
                                    maximumSelectionSize: 1,
                                    minimumInputLength:0,
                                    ajax: {
                                        url: "<?php echo base_url(); ?>" + '/welcome/fetch_city',
                                        dataType: 'json',
                                        async: true,
                                        data:{
                                            pagination:false
                                        },
                                        data: function (keyword) {
                                            return {
                                                search_param : keyword.term,
                                                parent_id : $('#designer-manager-state').val(),
                                            };
                                        },
                                        processResults: function (data) {
                                            return {
                                                results: $.map(data.data, function(value) {
                                                    return {
                                                        text : value.location,
                                                        id : value.slug,
                                                    }
                                                })
                                            };
                                        },
                                        cache: true
                                    },
                                    escapeMarkup: function (markup) { return markup; },
                                });
                                $('#designer-manager-city').val("").trigger('change');
                                $('#designer-manager-city').append(new Option(data.designer_manager_data.city_name,data.designer_manager_data.city, true, true)).trigger('change');

                                $('#editModal').modal('show');

                            }else{
                                swal({
                                   title: 'Error!',
                                   timer: 5000,
                                   text: 'Something went wrong, Please try again!',
                                   // text: data.message,
                                   type: 'error'
                                });
                                setTimeout(function(){
                                   location.reload();
                                }, 2000);
                            }
                       
                        }
                    });
                    
                });

                $("#phone").mask("999-999-9999");
                $("#phone").intlTelInput({
                    // allowDropdown: false,
                    autoHideDialCode: false,
                    autoPlaceholder: "aggressive",
                    dropdownContainer: "body",
                    // excludeCountries: ["us"],
                    formatOnDisplay: false,
                    geoIpLookup: function(callback) {
                        $.get("https://ipinfo.io", function() {}, "jsonp").always(function(resp) {
                            var countryCode = (resp && resp.country) ? resp.country : "us";
                            callback(countryCode);
                        });
                    },
                    customPlaceholder: function(selectedCountryPlaceholder, selectedCountryData) {
                        return "e.g. " + selectedCountryPlaceholder;
                    },
                    initialCountry: "auto",
                    nationalMode: false,
                    // onlyCountries: ['us', 'gb', 'ch', 'ca', 'do','in'],
                    placeholderNumberType: "MOBILE",
                    preferredCountries: ['us', 'ca','in'],
                    separateDialCode: true,
                    utilsScript: "<?php echo base_url().'assets/countrycode/js/utils.js';?>"
                });
                // var entered_phone_number = "<?php echo ((isset($user->phone) && !empty($user->phone)) ? $user->phone : ''); ?>";
                // if(entered_phone_number){
                //     $("#phone").intlTelInput("setNumber", entered_phone_number);
                // }
                var value_count = 1;
                $("#phone").on("change" ,function() {
                    if(value_count > 1){
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });
                $("#phone").on("countrychange" ,function() {
                    if(value_count > 1){
                        $("input[name=phone]").val('');
                        $('.validate_fields').bootstrapValidator('revalidateField', 'phone');
                    }
                    value_count ++;
                });

                $('.validate_fields').on('submit', function(e) {
                    // e.preventDefault();
                    $("input[name=user_phone]").val($("#phone").intlTelInput("getNumber"));
                    // $(this).submit();
                });
                $(document).on('click',".changestatus", function () {
                    var element = $(this);
                    var data_user = $(this).attr("data-user");
                    var data_id = $(this).attr("data-id");
                    var user_status = $(this).attr("data-status");
                    var url, titlel;
                    var new_status;
                    var new_class;
                    var old_class;
                    var new_html;
                    var message;
                    if (user_status == 'active') {
                        message = "The Design Manager will become Suspend!";
                        url = "<?php echo base_url(); ?>admin/ban";
                        title = 'Make Complete';
                        new_status = 'suspended';
                        new_class = 'btn-danger';
                        old_class = 'btn-success';
                        new_html = '<i class="fa fa-times"></i> Suspended ';

                    } else {
                        message = "The Design Manager will become Active!";
                        url = "<?php echo base_url(); ?>admin/unban";
                        title = 'Make Pending';
                        new_status = 'active';
                        new_class = 'btn-success';
                        old_class = 'btn-danger';
                        new_html = '<i class="fa fa-check"></i> Active ';

                    }
                    if(typeof(data_id) != "undefined" && data_id !== null){
                        swal({
                            title: "Are you sure?",
                            text: message,
                            type: "warning",
                            showCancelButton: true,
                            confirmButtonClass: 'btn btn-success',
                            cancelButtonClass: 'btn btn-danger',
                            confirmButtonText: 'Yes, I am sure!',
                            cancelButtonText: "No, cancel it!",
                            closeOnConfirm: true,
                            closeOnCancel: false
                        },
                         function(isConfirm) {
                             if (isConfirm) {
                               // window.location.href = url;
                               // location.reload();
                              $.ajax({
                                  type: "POST",
                                  data: {
                                        'data_id': data_id,
                                        'data_user': data_user,
                                        'data_table' : 'designer_managers'
                                        },
                                  url: url,
                                  dataType: 'json',
                                  success: function (data) {
                                    if(data.status == 1){
                                     swal({
                                       title: 'Success!',
                                        timer: 5000,
                                        text: "The Design Manager status has got "+ new_status + ' !',
                                        // text: 'Activated Successfully!',
                                        type: 'success'
                                     });
                                   }else{
                                     swal({
                                       title: 'Failed!',
                                       timer: 5000,
                                       text: 'Failed to Update the Status!',
                                       // text: data.message,
                                       type: 'error'
                                     });
                                   }
                                   setTimeout(function(){
                                       location.reload();
                                    }, 3000);
                                 }
                             });
                             } else {
                                 // swal("Cancelled", "This "+ data_text +" has got no changes" , "error");
                                 swal({
                                    title: 'Cancelled!',
                                    timer: 5000,
                                    // text: 'This User has got ' + new_status + ' !',
                                    text: "The Design Manager Status is still " + user_status.substr(0,1).toUpperCase()+user_status.substr(1),
                                    type: 'error'
                                 });
                             }
                         });
                  }
                });

                $(document).on('click',".change_password", function () {
                    var data_user = $(this).attr("data-user");
                    var data_name = $(this).attr("data-name");
                    $('[name="user_id"]').val(data_user);
                    $('.name').html(data_name);
                    $('#passwordModal').modal('show');
                });

                $('.reset_password').bootstrapValidator({
                    message: 'This value is not valid',
                    fields: {
                        password: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                stringLength: {
                                    min: 6,
                                    //max: 15,
                                    message: 'The password must be more than 5 characters long'
                                },
                            }
                        },
                        repassword: {
                            validators: {
                                notEmpty: {
                                    message: 'This field is required'
                                },
                                identical: {
                                    field: 'password',
                                    message: 'The password does not match'
                                }
                            }
                        }
                    }
                });

                $('.validate_fields').bootstrapValidator({
                    message: 'This value is not valid',

                    fields: {
                        phone  : {
                            validators: {
                                notEmpty: {
                                    // enabled:false,
                                    message: 'This field is required'
                                },
                                callback: {
                                    message: 'The phone number is not valid',
                                    callback: function(value, validator, $field) {
                                    //  reset();
                                        if ($.trim(value)) {
                                            if ($("#phone").intlTelInput("isValidNumber")) {
                                                //  validMsg.removeClass("hide");
                                            } else {
                                                //  $("input[name=phone]").val('');
                                                return {
                                                    valid: false,
                                                    message: 'The input is not valid'
                                                };
                                            }
                                        }
                                        return true;
                                    }
                                }

                            }
                        },

                        first_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The first name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter first name  like John / Doe'
                                }
                            }
                        },
                        last_name: {
                            validators: {
                                notEmpty: {
                                    message: 'This is a required field'
                                },
                                stringLength: {
                                    min: 2,
                                    max: 50,
                                    message: 'The last name can be between 2 to 50 characters long'
                                },
                                regexp: {
                                    regexp: /^([a-zA-Z]+([. s]?[a-zA-Z])*)$/,
                                    message: 'Enter last name  like John / Doe'
                                }
                            }
                        },
                        email: {
                            validators: {
                                notEmpty: {
                                    message: 'The field is required '
                                },
                                emailAddress: {
                                    message: 'The input is not a valid email address'
                                }
                            }
                        },
                    }
                });
            });
        </script>

    </body>
</html>
