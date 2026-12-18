<?php
class Admin extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->lang->load('aauth_lang', 'english');
	  $this->load->model('CommonModel');
	  $this->load->model('AdminModel');
    $this->load->model('CurlModel');

  	$this->sendinblue_base_url = $this->aauth->get_system_var('sendinblue_base_url');
    $this->sendinblue_api_key = $this->aauth->get_system_var('sendinblue_api_key');
    $params = array('base_url'=>$this->sendinblue_base_url,'api_key'=>$this->sendinblue_api_key,'timeout'=>'');
    $this->load->library('Mailin', $params);

    $this->config->load('aauth');
    $this->config_vars = $this->config->item('aauth');

    $this->aauth_db = $this->load->database($this->config_vars['db_profile'], true);

    require_once('application/libraries/stripe-php/init.php');
    if ($this->aauth->get_system_var('stripe_sandbox_mode')) {
      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_test_secret_key');
      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_test_publishable_key');
    } else {
      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_live_secret_key');
      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_live_publishable_key');
    }

    if ($this->stripe_secret_key) {
      \Stripe\Stripe::setApiKey("$this->stripe_secret_key");
    }

  }

  public function check_login()
  {
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_admin()) {
      redirect('login');
    }
  }

  public function dashboard(){
  	$this->check_login();
    $data['latest_order'] = $this->AdminModel->get_latest_order_dashboard();
    $data['invoices'] = $this->AdminModel->get_invoices_dashboard();
    $data['total_revenue'] = $this->AdminModel->get_total_revenue_dashboard();
    $data['total_customer'] = $this->AdminModel->get_total_customer_dashboard();
    $data['total_order'] = $this->AdminModel->get_total_order_dashboard();
    $data['total_invoice_amount'] = $this->AdminModel->get_total_invoice_amount_dashboard();
		$this->load->view('admin/dashboard',$data);
	}

  public function profile_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $user_id = $this->input->post('user_id');
      $first_name = $this->input->post('fname');
      $last_name = $this->input->post('lname');
      $user_phone = $this->input->post('user_phone');

      $update_data['phone'] = $user_phone;
      $update_data['fname'] = $first_name;
      $update_data['lname'] = $last_name;
      $this->CommonModel->update_data($user_id, 'aauth_users', $update_data);
      $this->load->library('upload');
        $files = $_FILES;
      if (!empty($_FILES['profile_icon']['name'])) {
        $video_config = array(
          'upload_path' => './uploads/profile_icon',
          'upload_url' => base_url().'uploads/profile_icon',
          'detect_mime' => true,
          'allowed_types' => '*',
          'overwrite' => false,
          'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
          );
        $this->load->library('upload', $video_config);
        // if directory is not created means we have to create the directory
        if (!is_dir('./uploads/profile_icon')) {
            mkdir('./uploads/profile_icon', 0777, true);
        }
        // we have to pass form file name to do_upload function
        $this->upload->initialize($video_config);
        if (!$this->upload->do_upload('profile_icon')) {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', $this->upload->display_errors());

          redirect('admin/profile_settings');


        } else {
          $file_path = '';
          $upload_data = $this->upload->data();
          foreach ($upload_data as $item => $value) {
            if ($item == 'file_name') {
                //following code specify where we have to insert the dat
                $file_path = 'uploads/profile_icon/'.$value;
            }
          }
          if (!empty($file_path)) {
            $update_logo_path = array(
                'profile_icon' => $file_path,
                );
            $this->CommonModel->update_data($user_id,'aauth_users',$update_logo_path);

          }
        }
      }
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Successfully updated your profile icon.');
      redirect('admin/profile_settings');
    }
    $this->load->view('admin/settings/profile_settings');
  }

  public function password_settings()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $repassword = $this->input->post('repassword');
      $value = $this->aauth->get_user();
      $user_id = $value->id;
      $changed = $this->aauth->update_user($user_id, false, $password, false);
      if($changed){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Password Successfully Updated!');
        redirect('admin/password_settings');
      }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Password Failed to Update!');
        redirect('admin/password_settings');
      }
    }
    $this->load->view('admin/settings/password_settings');
  }

	public function stripe_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      $this->aauth->set_system_var('stripe_sandbox_mode', $this->input->post('stripe_sandbox_mode'));
      $this->aauth->set_system_var('stripe_test_secret_key', $this->input->post('stripe_test_secret_key'));
      $this->aauth->set_system_var('stripe_test_publishable_key', $this->input->post('stripe_test_publishable_key'));
      $this->aauth->set_system_var('stripe_live_secret_key', $this->input->post('stripe_live_secret_key'));
      $this->aauth->set_system_var('stripe_live_publishable_key', $this->input->post('stripe_live_publishable_key'));
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Payment Gateway Settings Successfully Updated!');
      redirect('admin/stripe_settings');
    }
    $this->load->view('admin/settings/stripe_settings');
  }
  public function sms_settings()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      $this->aauth->set_system_var('twilio_test_sid', $this->input->post('twilio_test_sid'));
      $this->aauth->set_system_var('twilio_test_token', $this->input->post('twilio_test_token'));
      $this->aauth->set_system_var('twilio_live_sid', $this->input->post('twilio_live_sid'));
      $this->aauth->set_system_var('twilio_live_token', $this->input->post('twilio_live_token'));
      $this->aauth->set_system_var('twilio_sandbox_mode', $this->input->post('twilio_sandbox_mode'));
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'SMS Gateway Settings Successfully Updated!');
      redirect('admin/sms_settings');
    }
    $this->load->view('admin/settings/sms_settings');
  }

  public function mail_settings()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {

      $this->aauth->set_system_var('admin_email_id', $this->input->post('admin_email_id'));
      $this->aauth->set_system_var('sendinblue_base_url', $this->input->post('sendinblue_base_url'));
      $this->aauth->set_system_var('sendinblue_api_key', $this->input->post('sendinblue_api_key'));

      $this->aauth->set_system_var('verification_mail', $this->input->post('verification_mail'));
      $this->aauth->set_system_var('welcome_mail', $this->input->post('welcome_mail'));
      $this->aauth->set_system_var('password_reset_mail', $this->input->post('password_reset_mail'));
      $this->aauth->set_system_var('username_recovery_mail', $this->input->post('username_recovery_mail'));
      $this->aauth->set_system_var('design_approval_mail', $this->input->post('design_approval_mail'));
      $this->aauth->set_system_var('new_order_mail', $this->input->post('new_order_mail'));
      $this->aauth->set_system_var('design_status_mail', $this->input->post('design_status_mail'));
      $this->aauth->set_system_var('new_subscription_mail', $this->input->post('new_subscription_mail'));
      $this->aauth->set_system_var('subscription_cancelled_mail', $this->input->post('subscription_cancelled_mail'));
      $this->aauth->set_system_var('subscription_updated_mail', $this->input->post('subscription_updated_mail'));
      // $this->aauth->set_system_var('subscription_renewal', $this->input->post('subscription_renewal'));
      $this->aauth->set_system_var('payment_success_mail', $this->input->post('payment_success_mail'));
      $this->aauth->set_system_var('payment_failure_mail', $this->input->post('payment_failure_mail'));
      $this->aauth->set_system_var('admin_package_cancel_mail_notification', $this->input->post('admin_package_cancel_mail_notification'));
      $this->aauth->set_system_var('admin_package_change_mail_notification', $this->input->post('admin_package_change_mail_notification'));
      $this->aauth->set_system_var('order_status_mail', $this->input->post('order_status_mail'));
      $this->aauth->set_system_var('assign_designer_mail', $this->input->post('assign_designer_mail'));
      $this->aauth->set_system_var('contact_us_mail', $this->input->post('contact_us_mail'));
      $this->aauth->set_system_var('contact_us_reply_mail', $this->input->post('contact_us_reply_mail'));
      $this->aauth->set_system_var('share_printable_file_mail', $this->input->post('share_printable_file_mail'));
      $this->aauth->set_system_var('new_contractor_mail', $this->input->post('new_contractor_mail'));
      $this->aauth->set_system_var('invite_mail', $this->input->post('invite_mail'));
      $this->aauth->set_system_var('new_designer_mail', $this->input->post('new_designer_mail'));
      $this->aauth->set_system_var('new_designer_manager_mail', $this->input->post('new_designer_manager_mail'));
      $this->aauth->set_system_var('order_review_mail', $this->input->post('order_review_mail'));
      $this->aauth->set_system_var('new_customer_intimation_mail', $this->input->post('new_customer_intimation_mail'));
      $this->aauth->set_system_var('new_quote_intimation_mail', $this->input->post('new_quote_intimation_mail'));
      $this->aauth->set_system_var('completed_order_intimation_mail', $this->input->post('completed_order_intimation_mail'));
      $this->aauth->set_system_var('additional_final_file_uploaded_intimation_mail', $this->input->post('additional_final_file_uploaded_intimation_mail'));

      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Mail Settings Successfully Updated!');
      redirect('admin/mail_settings');
    }
    $this->load->view('admin/settings/mail_settings');
  }

  public function other_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $this->aauth->set_system_var('rush_order_amount', $this->input->post('rush_order_amount'));
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Other Settings Successfully Updated!');
      redirect('admin/master_data');
    }
    $this->load->view('admin/settings/other_settings');
  }

  public function package_settings() {
    $this->check_login();
    $data['service_list'] = $this->AdminModel->service_list();
    $data['list_package'] = $this->AdminModel->list_package();
    $this->load->view('admin/settings/package_settings',$data);
  }

  public function manage_package_service()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $service_name =$this->input->post('service_name');
      $service_description = $this->input->post('service_description');
      $service_id = $this->input->post('service_id');
      $show_frontend =  '';
      if ($this->input->post('show_frontend') == 1) {
          $show_frontend =  $this->input->post('show_frontend');
      }
      if($service_id){
        $service_details = array(
          'name' =>$service_name,
          'description' =>$service_description,
          'show_frontend' => $show_frontend
        );
        $package_service = $this->CommonModel->update_data($service_id,'services', $service_details);
        if($package_service){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Updated!');
          redirect('admin/package_settings');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to updated!');
          redirect('admin/package_settings');
        }
      }else{
        $data_service = array(
          'name' => $service_name,
          'description' => $service_description,
          'show_frontend' => $show_frontend
        );
        $package_service = $this->CommonModel->add_data($data_service,'services');
        if($package_service){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully added!');
          redirect('admin/package_settings');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Added!');
          redirect('admin/package_settings');
        }
      }
    }
  }
  public function delete_service(){
    $this->check_login();
    $service_id = $this->input->post('data_id');
    $delete = $this->CommonModel->delete_data($service_id,'services');

    echo json_encode(array('data_id'=>$service_id,'status'=>($delete)?'1':'0'));
  }

  public function manage_package()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $package_name =$this->input->post('package_name');
      $package_description = $this->input->post('package_description');
      $month = $this->input->post('time_period');
      $price = $this->input->post('price');
      $package_id = $this->input->post('package_id');
      $product_id = $this->input->post('product_id');
      $no_of_designer = $this->input->post('no_of_designer');
      // $trial_days = $this->input->post('trial_days');

      if($package_id){
        $plan = \Stripe\Product::retrieve($product_id);

        $plan->name = $package_name;
        // $plan->trial_period_days = (!empty($trial_days)? $trial_days : '');

        $edit_package = $plan->save();
        if ($edit_package) {
          $data_package = array(
            'name' => $package_name,
            'description' => $package_description
          );
          $pkg_id = $this->CommonModel->update_data($package_id,'package',  $data_package);
        }
        if($pkg_id){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Updated!');
          redirect('admin/package_settings');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to updated!');
          redirect('admin/package_settings');
        }
      }else{
        $status = 'active';

        $stripe_product  =  \Stripe\Product::create(array(
          "name" => $package_name,
          // "trial_period_days" => (!empty($trial_days)? $trial_days : '') )
        ));

        if ($stripe_product->id) {
          // echo "product : ".$stripe_product->id;
          $stripe_price = \Stripe\Price::create([
            'product' => $stripe_product->id,
            'unit_amount' => $price*100,
            'currency' => 'usd',
            'recurring' => [
              'interval' => 'month',
              'interval_count'  => $month,
            ],
          ]);
          if($stripe_price->id){
          }else{
          }
        }
        $data_package = array(
          'name' => $package_name,
          'description' =>$package_description,
          'price' =>$price,
          'time_period'=> $month,
          'trial_amount'=> $trial_price,
          // 'trial_days'=> $trial_days,
          'status'=>$status,
          'product_id'=>$stripe_product->id,
          'price_id'=>$stripe_price->id,
          'no_of_designer' => $no_of_designer
        );
        $pkg_id = $this->CommonModel->add_data($data_package,'package');
        if($pkg_id){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Added!');
          redirect('admin/package_settings');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Added!');
          redirect('admin/package_settings');
        }
      }

    }
  }
  public function delete_package()
  {
    $this->check_login();
    $package_id = $this->input->post('data_id');
    $delete = $this->CommonModel->delete_data($package_id,'package');
    echo json_encode(array('data_id'=>$package_id,'status'=>($delete)?'1':'0'));
  }
  public function assign_services($pack_id)
  {
    $this->check_login();
    $data['packages'] = $this->AdminModel->get_package_details($pack_id);
    $data['list_services'] = $this->AdminModel->service_list();
    $this->load->view('admin/settings/assign_service', $data);
  }
  public function manage_assign_services(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $pkg_id = $this->input->post('pkg_id');
      $services = $this->input->post('ser_id[]');
      $this->CommonModel->delete_data_by_column('package_id',$pkg_id,'package_services');
      foreach ($services as $service_id) {
        $package_service = array('package_id' =>$pkg_id, 'service_id' =>$service_id);
       $assign_service = $this->CommonModel->add_data($package_service, 'package_services');
      }
      if($assign_service){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Successfully Updated!');
        redirect('admin/package_settings');
      }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to updated!');
        redirect('admin/package_settings');
      }
    }
  }

  public function assign_service_to_package(){
    $this->check_login();
    $pkg_id = $this->input->post('package_id');
    $service_id = $this->input->post('service_id');
    $data_id = $this->input->post('data_id');

    $package_service = array(
      'package_id' =>$pkg_id,
      'service_id' =>$service_id
    );

    $assign_service = $this->CommonModel->add_data($package_service, 'package_services');

    if($assign_service){
      echo json_encode(array('status'=>'1'));
    }else {
      echo json_encode(array('status'=>'0'));
    }
  }

  public function remove_service_from_package(){
    $this->check_login();
    $pkg_id = $this->input->post('package_id');
    $services = $this->input->post('service_id');
    $data_id = $this->input->post('data_id');
    $remove_service = $this->CommonModel->delete_data($data_id,'package_services');
    if($remove_service){
      echo json_encode(array('status'=>'1'));
      // $this->session->set_flashdata('info', 1);
      // $this->session->set_flashdata('message',  'Successfully Updated!');
      // redirect('admin/package_settings');
    }else {
      echo json_encode(array('status'=>'0'));
      // $this->session->set_flashdata('error', 1);
      // $this->session->set_flashdata('message',  'Failed to updated!');
      // redirect('admin/package_settings');
    }
  }

  public function master_data(){
    $this->check_login();
    $this->load->view('admin/settings/master_data');
  }

  public function manage_medium(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $medium_id = $this->input->post('medium_id');
      $medium_name = $this->input->post('medium_name');
      $data_type = $this->input->post('data_type');
      if($medium_id){
        $edit_data_name = $this->input->post('edit_data_name');
        $edit_data_type = $this->input->post('edit_data_type');
        $is_duplicate = $this->AdminModel->get_data_type_by_name_id($medium_name,$data_type,$medium_id);
        if(!$is_duplicate){
          $update_type_data = array(
            'name' => $medium_name,
            'type' => $data_type,
            'slug' => $this->seo->get_slug($medium_name).'-'.$medium_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_data_type = $this->CommonModel->update_data($medium_id,'data_list',$update_type_data);
          if($update_data_type){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_data_type_by_name($medium_name,$data_type);
        if(!$is_duplicate){
          $add_data_type_details = array(
            'name' => $medium_name,
            'type' => $data_type,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_data_type = $this->CommonModel->add_data($add_data_type_details,'data_list');

          if($add_data_type){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($medium_name).'-'.$add_data_type
            );
            $update_data_type_slug = $this->CommonModel->update_data($add_data_type,'data_list',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$medium_name' Already exist!");
          redirect('admin/master_data');
        }
      }


    }
  }

  public function manage_output_file(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $output_file_id = $this->input->post('output_file_id');
      $output_file_name = $this->input->post('output_file_name');
      $data_type = $this->input->post('data_type');
      if($output_file_id){
        $edit_data_name = $this->input->post('edit_data_name');
        $edit_data_type = $this->input->post('edit_data_type');
        $is_duplicate = $this->AdminModel->get_data_type_by_name_id($output_file_name,$data_type,$output_file_id);
        if(!$is_duplicate){
          $update_type_data = array(
            'name' => $output_file_name,
            'type' => $data_type,
            'slug' => $this->seo->get_slug($output_file_name).'-'.$output_file_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_data_type = $this->CommonModel->update_data($output_file_id,'data_list',$update_type_data);
          if($update_data_type){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_data_type_by_name($output_file_name,$data_type);
        if(!$is_duplicate){
          $add_data_type_details = array(
            'name' => $output_file_name,
            'type' => $data_type,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_data_type = $this->CommonModel->add_data($add_data_type_details,'data_list');

          if($add_data_type){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($output_file_name).'-'.$add_data_type
            );
            $update_data_type_slug = $this->CommonModel->update_data($add_data_type,'data_list',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$output_file_name' Already exist!");
          redirect('admin/master_data');
        }
      }


    }
  }

  public function manage_style(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $style_id = $this->input->post('style_id');
      $style_name = $this->input->post('style_name');
      $data_type = $this->input->post('data_type');
      if($style_id){
        $is_duplicate = $this->AdminModel->get_data_type_by_name_id($style_name,$data_type,$style_id);
        if(!$is_duplicate){
          $update_type_data = array(
            'name' => $style_name,
            'type' => $data_type,
            'slug' => $this->seo->get_slug($style_name).'-'.$style_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_data_type = $this->CommonModel->update_data($style_id,'data_list',$update_type_data);
          if($update_data_type){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$style_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_data_type_by_name($style_name,$data_type);
        if(!$is_duplicate){
          $add_data_type_details = array(
            'name' => $style_name,
            'type' => $data_type,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_data_type = $this->CommonModel->add_data($add_data_type_details,'data_list');

          if($add_data_type){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($style_name).'-'.$add_data_type
            );
            $update_data_type_slug = $this->CommonModel->update_data($add_data_type,'data_list',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$style_name' Already exist!");
          redirect('admin/master_data');
        }
      }


    }
  }

  public function manage_orientation(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $orientation_id = $this->input->post('orientation_id');
      $orientation_name = $this->input->post('orientation_name');
      $data_type = $this->input->post('data_type');
      if($orientation_id){
        $edit_data_name = $this->input->post('edit_data_name');
        $edit_data_type = $this->input->post('edit_data_type');
        $is_duplicate = $this->AdminModel->get_data_type_by_name_id($orientation_name,$data_type,$orientation_id);
        if(!$is_duplicate){
          $update_type_data = array(
            'name' => $orientation_name,
            'type' => $data_type,
            'slug' => $this->seo->get_slug($orientation_name).'-'.$orientation_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_data_type = $this->CommonModel->update_data($orientation_id,'data_list',$update_type_data);
          if($update_data_type){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$orientation_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_data_type_by_name($orientation_name,$data_type);
        if(!$is_duplicate){
          $add_data_type_details = array(
            'name' => $orientation_name,
            'type' => $data_type,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_data_type = $this->CommonModel->add_data($add_data_type_details,'data_list');

          if($add_data_type){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($orientation_name).'-'.$add_data_type
            );
            $update_data_type_slug = $this->CommonModel->update_data($add_data_type,'data_list',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$orientation_name' Already exist!");
          redirect('admin/master_data');
        }
      }


    }
  }

  public function manage_priority(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $priority_id = $this->input->post('priority_id');
      $priority_name = $this->input->post('priority_name');
      $data_type = $this->input->post('data_type');
      if($priority_id){
        $edit_data_name = $this->input->post('edit_data_name');
        $edit_data_type = $this->input->post('edit_data_type');
        $is_duplicate = $this->AdminModel->get_data_type_by_name_id($priority_name,$data_type,$priority_id);
        if(!$is_duplicate){
          $update_type_data = array(
            'name' => $priority_name,
            'type' => $data_type,
            'slug' => $this->seo->get_slug($priority_name).'-'.$priority_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_data_type = $this->CommonModel->update_data($priority_id,'data_list',$update_type_data);
          if($update_data_type){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_data_type_by_name($priority_name,$data_type);
        if(!$is_duplicate){
          $add_data_type_details = array(
            'name' => $priority_name,
            'type' => $data_type,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_data_type = $this->CommonModel->add_data($add_data_type_details,'data_list');

          if($add_data_type){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($priority_name).'-'.$add_data_type
            );
            $update_data_type_slug = $this->CommonModel->update_data($add_data_type,'data_list',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$priority_name' Already exist!");
          redirect('admin/master_data');
        }
      }


    }
  }

  public function manage_category(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $category_name = $this->input->post('category_name');
      $category_id = $this->input->post('category_id');

      if($category_id){
        $is_duplicate = $this->AdminModel->get_product_category_by_name_id($category_name,$category_id);
        if(!$is_duplicate){
          $update_product_category_data = array(
            'name' => $category_name,
            'slug' => $this->seo->get_slug($category_name).'-'.$category_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            // 'status' => 1
          );
          $update_product_category = $this->CommonModel->update_data($category_id,'pcategory',$update_product_category_data);
          if($update_product_category){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Cateory '$category_name' Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_product_category_by_name($category_name);
        if(!$is_duplicate){
          $add_product_category_details = array(
            'name' => $category_name,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $add_product_category = $this->CommonModel->add_data($add_product_category_details,'pcategory');

          if($add_product_category){
            $update_slug_data = array(
              'slug' => $this->seo->get_slug($category_name).'-'.$add_product_category
            );
            $update_product_category_slug = $this->CommonModel->update_data($add_product_category,'pcategory',$update_slug_data);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Cateory '$category_name' Already exist!");
          redirect('admin/master_data');
        }
      }

    }
  }

  public function manage_sub_category()
  {
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $category_name = $this->input->post('sub_category_name');
      $category_id = $this->input->post('category_id');
      $sub_category_id = $this->input->post('sub_category_id');
      $price = $this->input->post('price');
      $due_days = $this->input->post('due_days');
      $has_mediums = $this->input->post('has_mediums');
      $has_sizes = $this->input->post('has_sizes');
      $has_style = $this->input->post('has_style');
      $has_orientation = $this->input->post('has_orientation');

      if($sub_category_id){
        $is_duplicate = $this->AdminModel->get_product_sub_category_by_name_id_new($category_id,$sub_category_name,$sub_category_id);
        if(!$is_duplicate){
          $update_product_category_data = array(
            'category_id' => $category_id,
            'name' => $category_name,
            'price' => $price,
            'slug' => $this->seo->get_slug($category_name).'-'.$sub_category_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'due_days' => $due_days,
            'has_mediums' => $has_mediums,
            'has_sizes' => $has_sizes,
            'has_style' => $has_style,
            'has_orientation' => $has_orientation
            // 'status' => 1
          );
          $update_product_category = $this->CommonModel->update_data($sub_category_id,'psub_category',$update_product_category_data);
          if (!empty($_FILES['icon']['name'])) {
            $video_config = array(
              'upload_path' => './uploads/category_icon',
              'upload_url' => base_url().'uploads/category_icon',
              'detect_mime' => true,
              'allowed_types' => '*',
              'overwrite' => false,
              'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
              );
            $this->load->library('upload', $video_config);
            // if directory is not created means we have to create the directory
            if (!is_dir('./uploads/category_icon')) {
                mkdir('./uploads/category_icon', 0777, true);
            }
            // we have to pass form file name to do_upload function
            $this->upload->initialize($video_config);
            if (!$this->upload->do_upload('icon')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());

              redirect('admin/master_data');


            } else {
              $file_path = '';
              $upload_data = $this->upload->data();
              foreach ($upload_data as $item => $value) {
                if ($item == 'file_name') {
                    //following code specify where we have to insert the dat
                    $file_path = 'uploads/category_icon/'.$value;
                }
              }
              if (!empty($file_path)) {
                $update_icon_path = array(
                    'icon' => $file_path,
                    );
                $this->CommonModel->update_data($sub_category_id,'psub_category',$update_icon_path);

              }
            }
          }
          if($update_product_category){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Updated!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Sub Cateory '$category_name' Already exist!");
          redirect('admin/master_data');
        }

      }
      $is_duplicate = $this->AdminModel->get_product_sub_category_by_name_id_new($category_id,$category_name);
      if(!$is_duplicate){
        $add_product_category_details = array(
          'category_id' => $category_id,
          'name' => $category_name,
          'price' => $price,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1,
          'due_days' => $due_days,
          'has_mediums' => $has_mediums,
          'has_sizes' => $has_sizes,
          'has_style' => $has_style,
          'has_orientation' => $has_orientation
        );
        $add_product_category = $this->CommonModel->add_data($add_product_category_details,'psub_category');

        if($add_product_category){
          if (!empty($_FILES['icon']['name'])) {
            $video_config = array(
              'upload_path' => './uploads/category_icon',
              'upload_url' => base_url().'uploads/category_icon',
              'detect_mime' => true,
              'allowed_types' => '*',
              'overwrite' => false,
              'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
              );
            $this->load->library('upload', $video_config);
            // if directory is not created means we have to create the directory
            if (!is_dir('./uploads/category_icon')) {
                mkdir('./uploads/category_icon', 0777, true);
            }
            // we have to pass form file name to do_upload function
            $this->upload->initialize($video_config);
            if (!$this->upload->do_upload('icon')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());

              redirect('admin/master_data');


            } else {
              $file_path = '';
              $upload_data = $this->upload->data();
              foreach ($upload_data as $item => $value) {
                if ($item == 'file_name') {
                    //following code specify where we have to insert the dat
                    $file_path = 'uploads/category_icon/'.$value;
                }
              }
              if (!empty($file_path)) {
                $update_icon_path = array(
                    'icon' => $file_path,
                    );
                $this->CommonModel->update_data($add_product_category,'psub_category',$update_icon_path);

              }
            }
          }
          $update_slug_data = array(
            'slug' => $this->seo->get_slug($category_name).'-'.$add_product_category
          );
          $update_product_category_slug = $this->CommonModel->update_data($add_product_category,'psub_category',$update_slug_data);
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Added!');
          redirect('admin/master_data');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Add!');
          redirect('admin/master_data');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  "Sub Category '$category_name' Already exist!");
        redirect('admin/master_data');
      }
    }
  }

  public function manage_question_answer(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $question_id = $this->input->post('question_id');
      $answer_ids = $this->input->post('answer_ids[]');
      $question = $this->input->post('question');
      $answers = $this->input->post('answer[]');

      $input = $this->input->post();
      echo '<pre>';
      print_r($input);
      echo '</pre>';
      // die;
      if($question_id){
        $is_duplicate = $this->AdminModel->get_question_name($question,$question_id);
        if(!$is_duplicate){
          $update_question_data = array(
            'question' => $question,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );

          $update_question = $this->CommonModel->update_data($question_id,'review_questions',$update_question_data);

          if($update_question && $question_id){
            // $this->CommonModel->delete_data_by_column('question_id',$question_id,'review_answers');
            foreach ($answers as $key => $value) {
              if(isset($answer_ids[$key]) && !empty($answer_ids[$key])){
                $is_answer_duplicate = $this->AdminModel->get_answer_name_with_question_id($value,$question_id,$answer_ids[$key]);
                if(!$is_answer_duplicate){
                  $update_answer_data = array(
                    'question_id' => $question_id,
                    'answer' => $value,
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $this->aauth->get_user_id(),
                    'status' => 1
                  );
                  $answer_id = $this->CommonModel->update_data($answer_ids[$key],'review_answers',$update_answer_data);
                }
              }else{
                $is_answer_duplicate = $this->AdminModel->get_answer_name_with_question_id($value,$question_id);
                if(!$is_answer_duplicate){
                  $add_answer_data = array(
                    'question_id' => $question_id,
                    'answer' => $value,
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $this->aauth->get_user_id(),
                    'status' => 1
                  );
                  $answer_id = $this->CommonModel->add_data($add_answer_data,'review_answers');
                }
              }

            }

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Review Question & Answers Updated Successfully!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "'$question' Question Already exist!");
          redirect('admin/master_data');
        }

      }else{
        $is_duplicate = $this->AdminModel->get_question_name($question);
        if(!$is_duplicate){
          $add_question_data = array(
            'question' => $question,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $question_id = $this->CommonModel->add_data($add_question_data,'review_questions');

          if($question_id){
            foreach ($answers as $key => $value) {
              $is_answer_duplicate = $this->AdminModel->get_answer_name_with_question_id($value,$question_id);
              if(!$is_answer_duplicate){
                $add_answer_data = array(
                  'question_id' => $question_id,
                  'answer' => $value,
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $this->aauth->get_user_id(),
                  'status' => 1
                );
                $answer_id = $this->CommonModel->add_data($add_answer_data,'review_answers');
              }
            }

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Review Question & Answer Successfully Added!');
            redirect('admin/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('admin/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "'$question' Question Already exist!");
          redirect('admin/master_data');
        }
      }
    }
  }

  public function customers(){
    $this->check_login();
    $this->load->view('admin/customer/customers');
  }

  public function manage_customer(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $customer_id = $this->input->post('customer_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $company_name = $this->input->post('company_name');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $business_name = '';
      $ein_number = '';

      if($customer_id){
        $customer_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email_id' => $email,
          'phone_no' => $user_phone,
          'company_name' => $company_name,
          // 'is_pay_as_you_go_selected' => 1
        );
        $updated = $this->CommonModel->update_data($customer_id, 'customers', $customer_data);

        if($updated){
          $address_data = array(
            'address1' => $address1,
            'address2' => $address2,
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'entity_id' => $customer_id,
            'entity_type' => 'customer',
            'zipcode' => $zipcode,
          );
          $this->CommonModel->update_data($address_id, 'addresses', $address_data);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Profile updated Successfully!');
          redirect("admin/customer_details?id=$customer_id");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Failed to Update Profile');
          redirect("admin/customer_details?id=$customer_id");
        }

      }else{
        if($username){

          $query = $this->db->select('*');
          $query = $this->db->where('username', $username);
          $query = $this->db->from('aauth_users');
          $query = $this->db->get();
          if($query->num_rows() > 0){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
            redirect('admin/manage_customer');
          // }elseif (!empty($get_store_customer_by_email)) {
          //   $this->session->set_flashdata('error', 1);
          //   $this->session->set_flashdata('message',  "Failed to add!. Already there is a customer in this email $email_id at this store");
          //   if($redirect_url){
          //     redirect("$redirect_url");
          //   }else{
          //     redirect('store/manage_customer');
          //   }
          }else{
            $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
            $this->aauth->add_member($user_id, $group=3);
          }
          if($user_id){
            $auth_user_data['password'] = $password;
            $auth_user_data['fname'] = $first_name;
            $auth_user_data['lname'] = $last_name;
            $auth_user_data['is_admin_set_password'] = 1;
            $auth_user_data['group_id'] = 3;
            $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

            $this->aauth->set_user_var('name',$first_name,$user_id);

            $customer_data = array(
              'user_id' => $user_id,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email_id' => $email,
              'phone_no' => $user_phone,
              'company_name' => $company_name,
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
            );
            $customer_id = $this->CommonModel->add_data($customer_data,'customers');

            if($customer_id){

              $customer_contact_data = array(
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'phone_no' => $user_phone,
                'entity_type' => 'customer',
                'entity_id' => $user_id,
                'is_default' => 1,
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
              );
              $contact = $this->CommonModel->add_data($customer_contact_data,'contacts');

              $add_address_data = array(
                'address1' => $address1,
                'address2' => $address2,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'entity_id' => $customer_id,
                'entity_type' => 'customer',
                'zipcode' => $zipcode,
              );
              $address_id = $this->CommonModel->add_data($add_address_data,'addresses');

              $update_customer_data['address_id'] = $address_id;
              $this->CommonModel->update_data($customer_id, 'customers', $update_customer_data);

              $notification_data = array(
                // 'entity_id' => $this->aauth->get_user_id(),
                'entity_id' => 1,
                'entity_type' => 'admin',
                // 'description' => "Employee $fname and designation $user_group has been created ",
                'description' => "New Customer $first_name has been added",
                'date_added' => date('Y-m-d H:i:s'),
                'status' => 1,
              );
              $this->CommonModel->add_data($notification_data, 'notification');

              $template_id = $this->aauth->get_system_var('welcome_mail');
              $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
              $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
              $to = $email;

              $attr = array(
                "NAME"=>$first_name,
                "USERNAME" => $username,
                "PASSWORD" => $password,
                "EMAIL"=> $email,
                "READMOREHOME" => $home_page,
                "LOGIN" => $login,
                "PRINTADORSPHONE" => '+198098098',
                "PRINTADORSEMAIL" => "admin@printadors.com",
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to, $attr);

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Customer Added Successfully!');
              redirect('admin/customers');
            }

          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'Failed to add Customer');
            redirect('admin/manage_customer');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Username Required');
          redirect('admin/manage_customer');
        }
      }
    }
    $this->load->view('admin/customer/manage_customer');
  }

  public function customer_details(){
    $this->check_login();
    $customer_id = $this->input->get('id');
    $data['customer_details'] = $this->AdminModel->customer_details($customer_id);
    $data['latest_orders'] = $this->AdminModel->get_customer_latest_order($customer_id);
    $this->load->view('admin/customer/customer_details', $data);
  }

  public function change_password(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $redirect_url = $this->input->post('redirect_url');
      $password = $this->input->post('password');
      $repassword = $this->input->post('repassword');
      $user_id = $this->input->post('user_id');
      $changed = $this->aauth->update_user($user_id, false, $password, false);
      if($changed){

        $auth_user_data['is_admin_set_password'] = 1;
        $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Password Successfully Updated!');
        redirect("$redirect_url");
      }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Password Failed to Update!');
        redirect("$redirect_url");
      }
    }
  }

  public function ban(){
    $data_id = $this->input->post('data_id');
    $data_user = $this->input->post('data_user');
    $data_table = $this->input->post('data_table');
    $status = $this->aauth->ban_user($data_user);
    $data = array(
      'status' => 0,
    );
    if($status){
      $this->CommonModel->update_data($data_id,$data_table,$data);
    }
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }
  public function unban(){
    $data_id = $this->input->post('data_id');
    $data_user = $this->input->post('data_user');
    $data_table = $this->input->post('data_table');
    $status = $this->aauth->unban_user($data_user);
    $data = array(
      'status' => 1,
    );
    if($status){
      $this->CommonModel->update_data($data_id,$data_table,$data);
    }
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }

  public function designers(){
    $this->check_login();
    $data['designers'] = $this->AdminModel->designers_list();
    $this->load->view('admin/designer/designers',$data);
  }

  public function manage_designer(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $designer_id = $this->input->post('designer_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $business_name = '';
      $ein_number = '';

      if($designer_id){

        $designer_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email' => $email,
          'phone' => $user_phone,
        );
        $updated = $this->CommonModel->update_data($designer_id, 'designers', $designer_data);

        if($updated){
          $address_data = array(
            'address1' => $address1,
            'address2' => $address2,
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'entity_id' => $designer_id,
            'entity_type' => 'designer',
            'zipcode' => $zipcode,
          );
          $this->CommonModel->update_data($address_id, 'addresses', $address_data);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Profile updated Successfully!');
          redirect("admin/designer_details?id=$designer_id");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Failed to Update Profile');
          redirect("admin/designer_details?id=$designer_id");
        }
      }else{
        if($username){

          $query = $this->db->select('*');
          $query = $this->db->where('username', $username);
          $query = $this->db->from('aauth_users');
          $query = $this->db->get();
          if($query->num_rows() > 0){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
            redirect('admin/manage_designer');
          // }elseif (!empty($get_store_customer_by_email)) {
          //   $this->session->set_flashdata('error', 1);
          //   $this->session->set_flashdata('message',  "Failed to add!. Already there is a customer in this email $email_id at this store");
          //   if($redirect_url){
          //     redirect("$redirect_url");
          //   }else{
          //     redirect('store/manage_customer');
          //   }
          }else{
            $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
            $this->aauth->add_member($user_id, $group=5);
          }

          if($user_id){
            $auth_user_data['password'] = $password;
            $auth_user_data['fname'] = $first_name;
            $auth_user_data['lname'] = $last_name;
            $auth_user_data['is_admin_set_password'] = 1;
            $auth_user_data['group_id'] = 5;
            $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

            $this->aauth->set_user_var('name',$first_name,$user_id);

            $designer_data = array(
              'user_id' => $user_id,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email' => $email,
              'phone' => $user_phone,
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
            );
            $designer_id = $this->CommonModel->add_data($designer_data,'designers');

            if($designer_id){
              $add_address_data = array(
                'address1' => $address1,
                'address2' => $address2,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'entity_id' => $designer_id,
                'entity_type' => 'designer',
                'zipcode' => $zipcode,
              );
              $address_id = $this->CommonModel->add_data($add_address_data,'addresses');

              $update_designer_data['address_id'] = $address_id;
              $this->CommonModel->update_data($designer_id, 'designers', $update_designer_data);

              $notification_data = array(
                // 'entity_id' => $this->aauth->get_user_id(),
                'entity_id' => 1,
                'entity_type' => 'admin',
                // 'description' => "Employee $fname and designation $user_group has been created ",
                'description' => "New Designer $first_name has been added",
                'date_added' => date('Y-m-d H:i:s'),
                'status' => 1,
              );
              $this->CommonModel->add_data($notification_data, 'notification');

              $to = $email;
              $template_id = $this->aauth->get_system_var('new_designer_mail');
              $attr = array(
                "DESIGNERNAME" => $first_name,
                "DATEADDED" => date('Y-m-d H:i:s'),
                "EMAIL" => $to,
                "PASSWORD" => $password,
                "USERNAME" => $username,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to, $attr);

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Designer Added Successfully!');
              redirect('admin/designers');
            }
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'Failed to add Designer');
            redirect('admin/manage_designer');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Username Required');
          redirect('admin/manage_designer');
        }
      }
    }
    $this->load->view('admin/designer/manage_designer');
  }

  public function designer_details(){
    $this->check_login();
    $designer_id = $this->input->get('id');
    $data['designer_details'] = $this->AdminModel->designer_details($designer_id);
    $data['latest_orders'] = $this->AdminModel->get_designer_latest_order($designer_id);
    $this->load->view('admin/designer/designer_details',$data);
  }

  public function designer_managers(){
    $this->check_login();
    $data['designer_managers'] = $this->AdminModel->designer_managers_list();
    $this->load->view('admin/designer_manager/designer_managers',$data);
  }

  public function manage_designer_manager(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $designer_manager_id = $this->input->post('designer_manager_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $business_name = '';
      $ein_number = '';

      if($designer_manager_id){

        $designer_manager_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email' => $email,
          'phone' => $user_phone,
        );
        $updated = $this->CommonModel->update_data($designer_manager_id, 'designer_managers', $designer_manager_data);

        if($updated){
          $address_data = array(
            'address1' => $address1,
            'address2' => $address2,
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'entity_id' => $designer_manager_id,
            'entity_type' => 'designer_manager',
            'zipcode' => $zipcode,
          );
          $this->CommonModel->update_data($address_id, 'addresses', $address_data);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Profile updated Successfully!');
          redirect("admin/designer_manager_details?id=$designer_manager_id");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Failed to Update Profile');
          redirect("admin/designer_manager_details?id=$designer_manager_id");
        }
      }else{
        if($username){

          $query = $this->db->select('*');
          $query = $this->db->where('username', $username);
          $query = $this->db->from('aauth_users');
          $query = $this->db->get();
          if($query->num_rows() > 0){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
            redirect('admin/manage_designer_manager');
          // }elseif (!empty($get_store_customer_by_email)) {
          //   $this->session->set_flashdata('error', 1);
          //   $this->session->set_flashdata('message',  "Failed to add!. Already there is a customer in this email $email_id at this store");
          //   if($redirect_url){
          //     redirect("$redirect_url");
          //   }else{
          //     redirect('store/manage_customer');
          //   }
          }else{
            $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
            $this->aauth->add_member($user_id, $group=9);
          }

          if($user_id){
            $auth_user_data['password'] = $password;
            $auth_user_data['fname'] = $first_name;
            $auth_user_data['lname'] = $last_name;
            $auth_user_data['is_admin_set_password'] = 1;
            $auth_user_data['group_id'] = 9;
            $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

            $this->aauth->set_user_var('name',$first_name,$user_id);

            $designer_manager_data = array(
              'user_id' => $user_id,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email' => $email,
              'phone' => $user_phone,
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
            );
            $designer_manager_id = $this->CommonModel->add_data($designer_manager_data,'designer_managers');

            if($designer_manager_id){
              $add_address_data = array(
                'address1' => $address1,
                'address2' => $address2,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'entity_id' => $designer_manager_id,
                'entity_type' => 'designer_manager',
                'zipcode' => $zipcode,
              );
              $address_id = $this->CommonModel->add_data($add_address_data,'addresses');

              $update_designer_data['address_id'] = $address_id;
              $this->CommonModel->update_data($designer_manager_id, 'designer_managers', $update_designer_data);

              $notification_data = array(
                // 'entity_id' => $this->aauth->get_user_id(),
                'entity_id' => 1,
                'entity_type' => 'admin',
                // 'description' => "Employee $fname and designation $user_group has been created ",
                'description' => "New Designer Manager $first_name has been added",
                'date_added' => date('Y-m-d H:i:s'),
                'status' => 1,
              );
              $this->CommonModel->add_data($notification_data, 'notification');

              $to = $email;
              $template_id = $this->aauth->get_system_var('new_designer_manager_mail');
              $attr = array(
                "DMNAME" => $first_name,
                "DATEADDED" => date('Y-m-d H:i:s'),
                "EMAIL" => $to,
                "PASSWORD" => $password,
                "USERNAME" => $username,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to, $attr);

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Designer Manager Added Successfully!');
              redirect('admin/designer_managers');
            }
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'Failed to add Design Manager');
            redirect('admin/manage_designer_manager');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Username Required');
          redirect('admin/manage_designer_manager');
        }
      }
    }
    $this->load->view('admin/designer_manager/manage_designer_manager');
  }

  public function designer_manager_details(){
    $this->check_login();
    $designer_manager_id = $this->input->get('id');
    $data['designer_manager_details'] = $this->AdminModel->designer_manager_details($designer_manager_id);
    $this->load->view('admin/designer_manager/designer_manager_details',$data);
  }

  public function senior_designer_managers(){
    $this->check_login();
    $data['senior_designer_managers'] = $this->AdminModel->senior_designer_managers_list();
    $this->load->view('admin/senior_designer_manager/senior_designer_managers',$data);
  }

  public function manage_senior_designer_manager(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $senior_designer_manager_id = $this->input->post('senior_designer_manager_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $business_name = '';
      $ein_number = '';

      if($senior_designer_manager_id){

        $senior_designer_manager_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email' => $email,
          'phone' => $user_phone,
        );
        $updated = $this->CommonModel->update_data($senior_designer_manager_id, 'senior_designer_managers', $senior_designer_manager_data);

        if($updated){
          $address_data = array(
            'address1' => $address1,
            'address2' => $address2,
            'country' => $country,
            'state' => $state,
            'city' => $city,
            'entity_id' => $senior_designer_manager_id,
            'entity_type' => 'senior_designer_manager',
            'zipcode' => $zipcode,
          );
          $this->CommonModel->update_data($address_id, 'addresses', $address_data);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Profile updated Successfully!');
          redirect("admin/senior_designer_manager_details?id=$senior_designer_manager_id");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Failed to Update Profile');
          redirect("admin/senior_designer_manager_details?id=$senior_designer_manager_id");
        }
      }else{
        if($username){

          $query = $this->db->select('*');
          $query = $this->db->where('username', $username);
          $query = $this->db->from('aauth_users');
          $query = $this->db->get();
          if($query->num_rows() > 0){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
            redirect('admin/manage_senior_designer_manager');
          // }elseif (!empty($get_store_customer_by_email)) {
          //   $this->session->set_flashdata('error', 1);
          //   $this->session->set_flashdata('message',  "Failed to add!. Already there is a customer in this email $email_id at this store");
          //   if($redirect_url){
          //     redirect("$redirect_url");
          //   }else{
          //     redirect('store/manage_customer');
          //   }
          }else{
            $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
            $this->aauth->add_member($user_id, $group=10);
          }

          if($user_id){
            $auth_user_data['password'] = $password;
            $auth_user_data['fname'] = $first_name;
            $auth_user_data['lname'] = $last_name;
            $auth_user_data['is_admin_set_password'] = 1;
            $auth_user_data['group_id'] = 10;
            $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

            $this->aauth->set_user_var('name',$first_name,$user_id);

            $designer_manager_data = array(
              'user_id' => $user_id,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email' => $email,
              'phone' => $user_phone,
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
            );
            $senior_designer_manager_id = $this->CommonModel->add_data($designer_manager_data,'senior_designer_managers');

            if($senior_designer_manager_id){
              $add_address_data = array(
                'address1' => $address1,
                'address2' => $address2,
                'country' => $country,
                'state' => $state,
                'city' => $city,
                'entity_id' => $senior_designer_manager_id,
                'entity_type' => 'senior_designer_manager',
                'zipcode' => $zipcode,
              );
              $address_id = $this->CommonModel->add_data($add_address_data,'addresses');

              $update_designer_data['address_id'] = $address_id;
              $this->CommonModel->update_data($senior_designer_manager_id, 'senior_designer_managers', $update_designer_data);

              $notification_data = array(
                // 'entity_id' => $this->aauth->get_user_id(),
                'entity_id' => 1,
                'entity_type' => 'admin',
                // 'description' => "Employee $fname and designation $user_group has been created ",
                'description' => "New Senior Designer Manager $first_name has been added",
                'date_added' => date('Y-m-d H:i:s'),
                'status' => 1,
              );
              $this->CommonModel->add_data($notification_data, 'notification');

              $to = $email;
              $template_id = $this->aauth->get_system_var('new_designer_manager_mail');
              $attr = array(
                "DMNAME" => $first_name,
                "DATEADDED" => date('Y-m-d H:i:s'),
                "EMAIL" => $to,
                "PASSWORD" => $password,
                "USERNAME" => $username,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to, $attr);

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Senior Designer Manager Added Successfully!');
              redirect('admin/senior_designer_managers');
            }
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'Failed to add Senior Designer Manager');
            redirect('admin/manage_senior_designer_manager');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Username Required');
          redirect('admin/manage_senior_designer_manager');
        }
      }
    }
    $this->load->view('admin/senior_designer_manager/manage_senior_designer_manager');
  }

  public function senior_designer_manager_details(){
    $this->check_login();
    $senior_designer_manager_id = $this->input->get('id');
    $data['senior_designer_manager_details'] = $this->AdminModel->senior_designer_manager_details($senior_designer_manager_id);
    $this->load->view('admin/senior_designer_manager/senior_designer_manager_details',$data);
  }

  public function ajax_ban() {
    $data_id = $this->input->post('data_id');
    $data_field = $this->input->post('data_field');
    $table = $this->input->post('table');
    $data =  array($data_field => 0 );
    $status = $this->CommonModel->update_data($data_id,$table,$data);
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }

  public function ajax_unban() {
    $data_id = $this->input->post('data_id');
    $data_field = $this->input->post('data_field');
    $table = $this->input->post('table');
    $data =  array($data_field => 1 );
    $status = $this->CommonModel->update_data($data_id,$table,$data);
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }

  public function invoices(){
    $this->check_login();
    $this->load->view('admin/invoice/invoices');
  }

  public function invoice_details(){
    $this->check_login();
    $invoice_id = $this->input->get('id');
    $data['invoice_details'] = $this->CommonModel->get_invoice_details($invoice_id);
    $this->load->view('admin/invoice/invoice_details',$data);
  }

  public function order_list(){
    $this->check_login();
    $data['designers'] = $this->AdminModel->designers_list(1);
    $data['designer_managers'] = $this->AdminModel->designer_managers_list(1);
    $this->load->view('admin/order/order_list',$data);
  }

  public function completed_order_list(){
    $this->check_login();
    $data['designers'] = $this->AdminModel->designers_list(1);
    $this->load->view('admin/order/completed_order_list',$data);
  }

  public function pending_for_assign(){
    $this->check_login();
    $this->load->view('admin/order/pending_for_assign');
  }

  public function order_details(){
    $this->check_login();
    $order_id = $this->input->get('id');
    $data['order_details'] = $this->CommonModel->get_order_details($order_id);
    $data['designers'] = $this->AdminModel->designers_list(1);
    $data['designer_design_data'] = $this->CommonModel->get_designer_design_file($order_id);
    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
    $data['temp_printable_file'] =  ($order_id) ? $this->CommonModel->get_temp_printable_file($order_id) : '';
    $data['additional_printable_file'] =  ($order_id) ? $this->CommonModel->get_additional_printable_file($order_id) : '';
    $this->load->view('admin/order/order_details',$data);
  }

  public function calendar(){
    $this->check_login();
    $this->load->view('admin/calendar');
  }

  public function get_designer_manager(){
    $designer_manager_id = $this->input->post('designer_manager_id');
    if($designer_manager_id){
      $designer_manager_data = $this->AdminModel->designer_manager_details_with_address($designer_manager_id);
      if($designer_manager_data){
        echo json_encode(array('designer_manager_data'=>$designer_manager_data,'status'=>'1'));
      }else{
        echo json_encode(array('status'=>'0'));
      }
    }else{
      echo json_encode(array('status'=>'0'));
    }
  }

  public function get_senior_designer_manager(){
    $senior_designer_manager_id = $this->input->post('senior_designer_manager_id');
    if($senior_designer_manager_id){
      $senior_designer_manager_data = $this->AdminModel->senior_designer_manager_details_with_address($senior_designer_manager_id);
      if($senior_designer_manager_data){
        echo json_encode(array('designer_manager_data'=>$senior_designer_manager_data,'status'=>'1'));
      }else{
        echo json_encode(array('status'=>'0'));
      }
    }else{
      echo json_encode(array('status'=>'0'));
    }
  }

  public function subscription_list(){
    $this->check_login();
    $data['subscription_list'] = $this->AdminModel->subscription_list();
    $this->load->view('admin/subscription_list',$data);
  }

  public function pay_as_go_list(){
    $this->check_login();
    $data['pay_as_go_list'] = $this->AdminModel->pay_as_go_list();
    $this->load->view('admin/pay_as_go_list',$data);
  }

  public function notification(){
    $this->check_login();
    $this->load->view('admin/notification');
  }

  public function delete_notification(){
    $this->check_login();
    $data_id = $this->input->post('data_id');
    $delete = $this->CommonModel->delete_data($data_id,'notification');
    echo json_encode(array('data_id'=>$data_id,'status'=>($delete)?'1':'0'));
  }

  public function do_notification_action(){
    $this->check_login();
    $action = $this->input->post('action');
    $notification_ids = $this->input->post('notification_id[]');
    if($notification_ids){
      foreach ($notification_ids as $key => $value) {
        if($action == 'read'){
          $data['is_read'] =1;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'unread'){
          $data['is_read'] =0;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'starred'){
          $data['is_starred'] =1;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'unstarred'){
          $data['is_starred'] =0;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'delete'){
          // $data['is_read'] =1;
          $this->CommonModel->delete_data($value,'notification');
        }
      }
    }

    if($notification_ids && $action){
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Successfully Updated!');
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to Update!');
    }
    redirect('admin/notification');
  }

  public function customers_report(){
    $this->check_login();
    $this->load->view('admin/reports/customers');
  }

  public function orders_report(){
    $this->check_login();
    $this->load->view('admin/reports/orders');
  }

  public function payments_report(){
    $this->check_login();
    $this->load->view('admin/reports/payments');
  }

  public function designers_report(){
    $this->check_login();
    $this->load->view('admin/reports/designers');
  }

  public function contractors(){
    $this->check_login();
    $data['contractors'] = $this->AdminModel->contractors_list();
    $this->load->view('admin/contractor/list',$data);
  }

  public function contractor_details(){
    $this->check_login();
    $contractor_id = $this->input->get('id');
    $data['contractor_details'] = $this->AdminModel->get_contractor_details($contractor_id);
    $this->load->view('admin/contractor/details',$data);
  }

  public function generateRandomString($length) {
      $characters = '0123456789abcdefghijklmnopqrs092u3tuvwxyzaskdhfhf9882323ABCDEFGHIJKLMNksadf9044OPQRSTUVWXYZ';
      $charactersLength = strlen($characters);
      $randomString = '';
      for ($i = 0; $i < $length; $i++) {
          $randomString .= $characters[rand(0, $charactersLength - 1)];
      }
      return $randomString;
  }

  public function manage_contractor(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $contractor_id = $this->input->post('contractor_id');
      $first_name =$this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $city = $this->input->post('city');
      $state = $this->input->post('state');
      $country = $this->input->post('country');
      $zipcode = $this->input->post('zipcode');
      $contractor_percentage = $this->input->post('contractor_percentage');
      $contractor_type = $this->input->post('contractor_type');
      $referral_code = $this->input->post('referral_code');
      $referral_code = ($referral_code) ? $referral_code : $this->generateRandomString(8);
      $username = $this->input->post('username');
      $password = $this->input->post('password');
      $business_name = '';
      $ein_number = '';

      $input = $this->input->post();
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';

      if($contractor_id){
        $data_contractor = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email' => $email,
          'phone' => $user_phone,
          'contractor_type' => $contractor_type,
          'contractor_percentage' => $contractor_percentage,
          'address1' => $address1,
          'address2' => $address2,
          'city' => $city,
          'state' => $state,
          'country' => $country,
          'zipcode' => $zipcode,
        );
        $update = $this->CommonModel->update_data($contractor_id, 'contractors', $data_contractor);

        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Contractor Successfully updated!');
          redirect("admin/contractor_details?id=$contractor_id");
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Update Contractor!');
          redirect("admin/contractor_details?id=$contractor_id");
        }

      }else{
        $user_id_value = '';
        if($username){
          $query = $this->db->select('*');
          $query = $this->db->where('username', $username);
          $query = $this->db->from('aauth_users');
          $query = $this->db->get();
          if($query->num_rows() > 0){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
            redirect('admin/manage_contractor');
          }else{
            $user_id_value = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
            $this->aauth->add_member($user_id_value, $group=11);
          }

          if($user_id_value){
            $auth_user_data['password'] = $password;
            $auth_user_data['fname'] = $first_name;
            $auth_user_data['lname'] = $last_name;
            $auth_user_data['is_admin_set_password'] = 1;
            $auth_user_data['group_id'] =11;
            $this->CommonModel->update_data($user_id_value, 'aauth_users', $auth_user_data);

            $this->aauth->set_user_var('name',$first_name,$user_id_value);
            $data_contractor = array(
              'users_id' => $user_id_value,
              'first_name' => $first_name,
              'last_name' => $last_name,
              'email' => $email,
              'phone' => $user_phone,
              'contractor_type' => $contractor_type,
              'referral_code' => $referral_code,
              'contractor_percentage' => $contractor_percentage,
              'address1' => $address1,
              'address2' => $address2,
              'city' => $city,
              'state' => $state,
              'country' => $country,
              'zipcode' => $zipcode,
              'added_date' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1
            );
            $contractor_id = $this->CommonModel->add_data($data_contractor,'contractors');

            if($contractor_id){
              $contacts_data = array(
                'first_name' => $first_name,
                'last_name' => $last_name,
                'email' => $email,
                'phone_no' => $user_phone,
                'entity_id' => $user_id_value,
                'entity_type' => 'contractor',
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
                'is_default' => 1
              );
              $this->CommonModel->add_data($contacts_data,'contacts');

              //base_url().'admin/reset_password';

              $data_notification = array(
                'entity_id' => $this->aauth->get_user_id(),
                'entity_type' => 'admin',
                'description' => "Contractor $first_name has been Created Account",
                'date_added' => date('Y-m-d H:i:s'),
                'status' => 1
              );
              $this->CommonModel->add_data($data_notification,'notification');
              // echo base_url().'welcome/reset_password?user_id='.$user_id_value;
              // die;
              $to = $email;
              $template_id = $this->aauth->get_system_var('new_contractor_mail');
              $attr = array(
                "CNAME"=> $first_name,
                "REFERRALCODE"=> $referral_code,
                "DATEADDED" => date('Y-m-d H:i:s'),
                "EMAIL"=> $to,
                "PASSWORD" => $password,
                "USERNAME" => $username,
                "LOGINLINK" => base_url()."login",
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to, $attr);

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Successfully added!');
              redirect("admin/contractors");
            }else {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  'Failed to Added!');
              redirect("admin/contractors");
            }
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Added!');
            redirect("admin/contractors");
          }
        }
      }
    }
    $this->load->view('admin/contractor/manage');
  }
  public function get_answer_by_question_id(){
    $question_id = $this->input->post('question_id');
    $question_answers = '';
    if($question_id){
      $review_answers = $this->AdminModel->get_answers_by_question_id($question_id);
      if($review_answers){
        $total_answer_count = count($review_answers);
        $question_answers .= '<input type="hidden" class="form-control" id="addaddress-Name" placeholder="Enter Id" value="'.$total_answer_count.'" name="answer_count">';
        foreach ($review_answers as $ls) {
          $question_answers  .= '<div class="mb-3 form-group">';
             $question_answers .= '<label for="addaddress-Name" class="form-label">Enter Answer</label>';
             $question_answers .= '<input type="text" class="form-control" id="addaddress-Name" placeholder="Enter Answer" value="'.((isset($ls->answer) && !empty($ls->answer)) ? $ls->answer : "" ).'" name="answer[]">';
             $question_answers .= '<input type="hidden" class="form-control" id="addaddress-Name" placeholder="Enter Id" value="'.((isset($ls->id) && !empty($ls->id)) ? $ls->id : "" ).'" name="answer_ids[]">';
          $question_answers .= '</div>';
        }
      }
    }
    echo $question_answers;
  }

  public function reviews(){
    $this->check_login();
    $this->load->view('admin/reviews/reviews');
  }

  public function contractor_payment_details()
  {
    $contractor_invoice_id = $this->input->post('contractor_invoice_id');
    $payment_list = $this->AdminModel->get_payments_list($contractor_invoice_id);
    $row=0;
    if ($payment_list) {
      foreach($payment_list as $pl){
        echo  "<tr><td>".  ++$row."</td>
              <td>".$pl->total_amount."</td>
              <td>".$pl->paid_amount."</td>
              <td>".$pl->mode_of_payment."</td>
              <td>".date("m-d-Y", strtotime($pl->date_added))."</td>
             </tr>";
      }

    }
  }
  public function manage_total_contractor_payment()
  {
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $redirect_url = $this->input->post('redirect_url');
      $invoice_id = $this->input->post('invoice_id');
      $contractors_id = $this->input->post('contractors_id');
      $amount = $this->input->post('total_paying_amount');
      $total_amount = $this->input->post('total_amount');
      $description = $this->input->post('description');
      $mode_of_payment = $this->input->post('mode_of_payment');
      $check_no = $this->input->post('check_no');
      $credit_card_no = $this->input->post('credit_card_no');
      $inv_no = explode(',', $invoice_id);
      foreach ($inv_no as $key => $value) {
        $total_paid = 0;
        $inv_details = $this->AdminModel->get_invoice_det($value);
        if(($amount - $inv_details->pending_amount) > 0){
          $amount = $amount - $inv_details->pending_amount;
          $paid_amount = $inv_details->pending_amount;

          $total_paid = $inv_details->paid_amount + $paid_amount;

        } else {
          $paid_amount =  $amount;
          $amount = 0;
          $total_paid = $inv_details->paid_amount + $paid_amount;
        }
        $pending_amount = $inv_details->total_amount - $total_paid;

        $payment_details = array(
          'contractor_invoice_id' => $value,
          'contractors_id' => $contractors_id,
          'customer_id' => $inv_details->customer_id,
          'total_amount' => $inv_details->total_amount,
          'paid_amount' => $paid_amount,
          'description' => $description,
          'date_added' => date('Y-m-d H:i:s'),
          'status' => 1,
          'mode_of_payment' => $mode_of_payment,
          'check_no' => $check_no,
          'credit_card_no' => $credit_card_no
        );
        $this->CommonModel->add_data($payment_details,'contractor_payment');
        if($pending_amount==0){
          $payment_status = 'completed';
        }else{
          $payment_status = 'pending';
        }
        $invoice_details = array(
          'paid_amount' => $total_paid,
          'pending_amount' => $pending_amount,
          'payment_date' => date('Y-m-d H:i:s'),
          'payment_status' => $payment_status,
        );
        $add_payment = $this->CommonModel->update_data($value,'contractor_invoice',$invoice_details);
      }
      if($add_payment){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Payment Successfully Updated!');
        redirect($redirect_url);
      }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Payment Failed to Update!');
        redirect($redirect_url);
      }
    }
  }

  public function pending_quotes(){
    $this->check_login();
    $data['pending_quotes'] = $this->AdminModel->get_pending_quotes();
    $data['updated_quotes'] = $this->AdminModel->get_updated_quotes();
    $data['declined_quotes'] = $this->AdminModel->get_declined_quotes();
    $this->load->view('admin/order/pending_quotes',$data);
  }
  public function manage_quotes(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_temporary_id = $this->input->post('order_temporary_id');
      $order_details_temporary_id = $this->input->post('order_details_temporary_id[]');
      $price = $this->input->post('price[]');
      $rush_order = $this->input->post('rush_order[]');
      $row_total = $this->input->post('row_total[]');
      $sub_total = $this->input->post('sub_total');
      $rush_order_total = $this->input->post('rush_order_total');
      $grand_total = $this->input->post('grand_total');
      $input = $this->input->post();
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';
      // die;
      $temporary_order_data = $this->CommonModel->get_order_temporary_data($order_temporary_id);
      $temporary_order_details_data = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);

      if($temporary_order_data->quote_status == 'updated'){
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Price already updated by senior design manager');
        redirect('admin/pending_quotes');
      }else{
        $update_temp_order_data = array(
          'sub_total' => $sub_total,
          'priority_total' => $rush_order_total,
          'grand_total' => $grand_total,
          'quote_status' => 'updated',
        );
        $updated = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$update_temp_order_data);

        if($updated){
          foreach ($order_details_temporary_id as $key => $value) {
            $update_temp_order_details_data = array(
              'price' => $price[$key],
              'priority_charge' => $rush_order[$key],
              'total' => $row_total[$key],
            );
            $this->CommonModel->update_data($value,'order_details_temporary_data',$update_temp_order_details_data);
          }
         
          $pay_as_you_go_order_history_data = array(
            'order_temporary_data_id' => ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''),
            'customer_user_id' => ((isset($temporary_order_data->customer_user_id) && !empty($temporary_order_data->customer_user_id)) ? $temporary_order_data->customer_user_id : ''),
            'comments' => 'Amount has been updated to Quotation  and updated by Admin',
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $this->CommonModel->add_data($pay_as_you_go_order_history_data,'pay_as_you_go_order_history');
          
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Price updated Successfully!');
          redirect('admin/pending_quotes');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Update price!');
          redirect('admin/pending_quotes');
        }
      }
      
    }
    $order_temporary_id = $this->input->get('id');
    $data['temporary_order_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
    $data['temporary_order_details_data'] = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
    $data['order_temporary_id'] = $order_temporary_id;
    $this->load->view('admin/order/manage_quotes',$data);
  }

  public function coupons(){
    $this->check_login();
    $data['packages'] = $this->AdminModel->list_package();
    $this->load->view('admin/coupon/coupons',$data);
  }

  public function view_coupon(){
    $this->check_login();
    $data['coupon_id'] = $this->input->get('id');
    $this->load->view('admin/coupon/view_coupon',$data);
  }

  public function manage_coupon(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $coupon_id = $this->input->post('coupon_id');
      $coupon_code = $this->input->post('coupon_code');
      $coupon_description = $this->input->post('coupon_description');
      $is_percent = $this->input->post('is_percent');
      $coupon_percentage = $this->input->post('coupon_percentage');
      $coupon_amount = $this->input->post('coupon_amount');
      $duration = $this->input->post('duration');
      $duration_in_months = $this->input->post('duration_in_months');
      // $max_time_coupon_per_user = $this->input->post('max_time_coupon_per_user');
      // $valid_from = $this->input->post('valid_from');
      // $valid_till = $this->input->post('valid_till');
      // $packages = $this->input->post('packages[]');
      // $input = $this->input->post();
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';
      // die;
      if($coupon_id){

      }else{

        

        $stripe_coupon  =  \Stripe\Coupon::create(array(
          'id' => ($coupon_code) ? $coupon_code : NULL,
          'duration' => $duration,
          'duration_in_months' => ($duration_in_months) ? $duration_in_months : NULL,
          'percent_off' => ($coupon_percentage) ? $coupon_percentage : NULL,
          'amount_off' => ($coupon_amount) ? $coupon_amount*100 : NULL,
          'currency' => 'usd',
          'name' => ($coupon_code) ? $coupon_code : NULL,
          'applies_to' => ["products" => $packages]
        ));

        // echo '<pre>';
        // print_r($stripe_coupon);
        // echo '</pre>';
        // die;

        if($stripe_coupon){
          $coupon_data = array(
            'coupon_code' => $coupon_code,
            'stripe_coupon_id' => $stripe_coupon->id,
            'coupon_desc' => $coupon_description,
            'is_percent' => $is_percent,
            'coupon_percentage' => $coupon_percentage,
            'coupon_amount' => $coupon_amount,
            'duration' => $duration,
            'duration_in_months' => $duration_in_months,
            // 'max_time_coupon_per_user' => $max_time_coupon_per_user,
            // 'valid_from' => $valid_from,
            // 'valid_till' => $valid_till,
            'status' => 1,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
          );
          $coupon = $this->CommonModel->add_data($coupon_data,'coupon');

          if($coupon){
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Coupon Created Successfully!');
            redirect('admin/coupons');
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Create Coupon!');
            redirect('admin/coupons');
          }
          
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Create Coupon!');
          redirect('admin/coupons');
        }
      }
    }
  }

  public function activate_coupon(){
    $data_id = $this->input->post('data_id');
    $data_field = $this->input->post('data_field');
    $table = $this->input->post('table');
    $data =  array($data_field => 1 );
    $status = $this->CommonModel->update_data($data_id,$table,$data);
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }

  public function deactivate_coupon(){
    $data_id = $this->input->post('data_id');
    $data_field = $this->input->post('data_field');
    $table = $this->input->post('table');
    $data =  array($data_field => 0 );
    $status = $this->CommonModel->update_data($data_id,$table,$data);
    echo json_encode(array('data_id'=>$data_id,'status'=>($status)?'1':'0'));
  }

  public function delete_coupon(){
    $this->check_login();
    $delete = 0;
    $coupon_id = $this->input->post('data_id');
    $coupon_details = $this->AdminModel->get_coupon_details($coupon_id);
    $coupons = \Stripe\Coupon::retrieve($coupon_details->stripe_coupon_id);
    $del_coupon = $coupons->delete();
    if($del_coupon){
      $delete = $this->CommonModel->delete_data($coupon_id,'coupon');
    }

    echo json_encode(array('data_id'=>$coupon_id,'status'=>($delete)?'1':'0'));
  }
}
