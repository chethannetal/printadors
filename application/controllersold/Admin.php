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
		$this->load->view('admin/dashboard');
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

      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Mail Settings Successfully Updated!');
      redirect('admin/mail_settings');
    }
    $this->load->view('admin/settings/mail_settings');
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
          'price_id'=>$stripe_price->id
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
            'status' => 1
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
            'status' => 1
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
            'status' => 1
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

      if($sub_category_id){
        $is_duplicate = $this->AdminModel->get_product_sub_category_by_name_id($sub_category_name,$sub_category_id);
        if(!$is_duplicate){
          $update_product_category_data = array(
            'category_id' => $category_id,
            'name' => $category_name,
            'price' => $price,
            'slug' => $this->seo->get_slug($category_name).'-'.$sub_category_id,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $update_product_category = $this->CommonModel->update_data($sub_category_id,'psub_category',$update_product_category_data);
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
      $is_duplicate = $this->AdminModel->get_product_sub_category_by_name($category_name);
      if(!$is_duplicate){
        $add_product_category_details = array(
          'category_id' => $category_id,
          'name' => $category_name,
          'price' => $price,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1
        );
        $add_product_category = $this->CommonModel->add_data($add_product_category_details,'psub_category');

        if($add_product_category){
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
        $this->session->set_flashdata('message',  "SubCateory '$category_name' Already exist!");
        redirect('admin/master_data');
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
              $this->CommonModel->update_data($customer_id, 'designers', $update_designer_data);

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
            'entity_id' => $designer_id,
            'entity_type' => 'designer',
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
              $this->CommonModel->update_data($designer_manager_iq2y, 'designer_managers', $update_designer_data);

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

              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'Designer Manager Added Successfully!');
              redirect('admin/designer_managers');
            }
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'Failed to add Designer');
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
    $this->load->view('admin/designer_manager/designer_manager_details');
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
}