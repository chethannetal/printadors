<?php
class Seniordesignermanager extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->load->model('CommonModel');
    $this->load->model('SeniordesignermanagerModel');
  }

  public function check_login(){
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_senior_designer_manager()) {
      redirect('login');
    }
  }

  public function check_reset_password(){
		$user_id = $this->aauth->get_user_id();
		$user = (isset($user_id) && !empty($user_id)) ? $this->aauth->get_user($user_id) : '';
		//array($user);
		$check_admin_set_password = ($user) ? $user->is_admin_set_password : '';
		return $check_admin_set_password;
	}

  public function dashboard(){
  	$this->check_login();
    $is_admin_set_password = $this->check_reset_password();
		//echo $email = ($user) ? $user->is_admin_set_password;
		if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
      $data['is_admin_set_password'] = 1;
      $data['user_id'] = base64_encode($this->aauth->get_user_id());
			$this->load->view('reset_password',$data);
		}else{
      $data['pending_for_assign_order'] = $this->SeniordesignermanagerModel->get_pending_for_assign_for_dashboard();
      $data['completed_order'] = $this->SeniordesignermanagerModel->get_completed_order_dashboard();
      $data['latest_order'] = $this->SeniordesignermanagerModel->get_latest_order_dashboard();

      $data['total_orders'] = $this->SeniordesignermanagerModel->get_total_order_dashboard();
      $data['pending_orders'] = $this->SeniordesignermanagerModel->get_pending_order_dashboard();
      $data['pending_assign'] = $this->SeniordesignermanagerModel->get_pending_for_assign_dashboard();
      $data['completed_count_orders'] = $this->SeniordesignermanagerModel->get_completed_count_order_dashboard();
      
      $this->load->view('senior_designermanager/dashboard',$data);
    }
  }

  public function settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $designermanager_id = $this->input->post('seniordesignermanager_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $email = $this->input->post('email');
      $user_phone = $this->input->post('user_phone');
      $password = $this->input->post('password');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');

      $update_designer_data = array(
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $user_phone,
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
      );
      $update = $this->CommonModel->update_data($designermanager_id, 'senior_designer_managers', $update_designer_data);

      $update_address_data = array(
        'address1' => $address1,
        'address2' => $address2,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'entity_id' => $designermanager_id,
        'entity_type' => 'senior_designer_manager',
        'zipcode' => $zipcode,
      );
      $this->CommonModel->update_data($address_id, 'addresses', $update_address_data);
      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Account settings Updated Successfully!');
        redirect('seniordesignermanager/settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Settings!');
        redirect('seniordesignermanager/settings');
      }

    }
    $data['senior_designermanager_details'] = $this->SeniordesignermanagerModel->get_senior_designermanager_details();
    $this->load->view('senior_designermanager/settings',$data);
  }
  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $user_id = $this->input->post('user_id');
      $senior_designer_manager_id = $this->input->post('senior_designer_manager_id');
      if($user_id && $password){
        $user_data = $this->aauth->get_user($user_id);
        $update = $this->aauth->update_user($user_id, 0, $password);
        $datau['password'] = $password;
        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);
        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Updated Successfully!');
          redirect('seniordesignermanager/settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Updated Password!');
          redirect('seniordesignermanager/settings');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Password!');
        redirect('seniordesignermanager/settings');
      }
    }
  }

  public function master_data(){
    $this->check_login();
    $this->load->view('senior_designermanager/master_data');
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name_id($medium_name,$data_type,$medium_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name($medium_name,$data_type);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$medium_name' Already exist!");
          redirect('seniordesignermanager/master_data');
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name_id($output_file_name,$data_type,$output_file_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name($output_file_name,$data_type);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$output_file_name' Already exist!");
          redirect('seniordesignermanager/master_data');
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name_id($priority_name,$data_type,$priority_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type 'data_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name($priority_name,$data_type);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$priority_name' Already exist!");
          redirect('seniordesignermanager/master_data');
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_product_category_by_name_id($category_name,$category_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Cateory '$category_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_product_category_by_name($category_name);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Cateory '$category_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }
      }

    }
  }

  public function manage_sub_category(){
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_product_sub_category_by_name_id($sub_category_name,$sub_category_id);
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

              redirect('seniordesignermanager/master_data');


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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Sub Cateory '$category_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }
      $is_duplicate = $this->SeniordesignermanagerModel->get_product_sub_category_by_name($category_name);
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

              redirect('seniordesignermanager/master_data');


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
          redirect('seniordesignermanager/master_data');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Add!');
          redirect('seniordesignermanager/master_data');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  "SubCateory '$category_name' Already exist!");
        redirect('seniordesignermanager/master_data');
      }
    }
  }

  public function other_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $this->aauth->set_system_var('rush_order_amount', $this->input->post('rush_order_amount'));
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Other Settings Successfully Updated!');
      redirect('seniordesignermanager/master_data');
    }
  }

  public function notification(){
    $this->check_login();
    $this->load->view('senior_designermanager/notifications');
  }
  public function delete_notification()
  {
    $this->check_login();
    $data_id = $this->input->post('data_id');
    $delete = $this->CommonModel->delete_data($data_id,'notification');
    echo json_encode(array('data_id'=>$data_id,'status'=>($delete)?'1':'0'));
  }
  public function do_notification_action(){
    $this->check_login();
    $action = $this->input->post('action');
    $notification_ids = $this->input->post('notification_id[]');
    // echo "<pre>";
    // echo "action : $action";
    // print_r($notification_ids);
    // echo "</pre>";
    // die();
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
    redirect('seniordesignermanager/notification');
  }

  public function order_list(){
    $this->check_login();
    $data['designers'] = $this->SeniordesignermanagerModel->get_designers(1);
    $data['designer_managers'] = $this->SeniordesignermanagerModel->get_designer_managers(1);
    $this->load->view('senior_designermanager/order/order_list',$data);
  }

  public function completed_order_list(){
    $this->check_login();
    $data['designers'] = $this->SeniordesignermanagerModel->get_designers();
    $data['designer_managers'] = $this->SeniordesignermanagerModel->get_designer_managers();
    $this->load->view('senior_designermanager/order/completed_order_list',$data);
  }

  public function pending_for_assign(){
    $this->check_login();
    $this->load->view('senior_designermanager/order/pending_for_assign');
  }

  public function rush_order(){
    $this->check_login();
    $data['designers'] = $this->SeniordesignermanagerModel->get_designers(1);
    $data['designer_managers'] = $this->SeniordesignermanagerModel->get_designer_managers(1);
    $this->load->view('senior_designermanager/order/rush_order',$data);
  }

  public function order_details(){
    $this->check_login();
    $order_id = $this->input->get('id');
    $data['order_details'] = $this->CommonModel->get_order_details($order_id);
    $data['designers'] = $this->SeniordesignermanagerModel->get_designers(1);
    $data['designer_managers'] = $this->SeniordesignermanagerModel->get_designer_managers(1);
    $data['designer_design_data'] = $this->CommonModel->get_designer_design_file($order_id);
    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
    $data['temp_printable_file'] =  ($order_id) ? $this->CommonModel->get_temp_printable_file($order_id) : '';
    $data['additional_printable_file'] =  ($order_id) ? $this->CommonModel->get_additional_printable_file($order_id) : '';
    $data['designer_work_file_data'] = $this->CommonModel->get_designer_work_file($order_id);
    $this->load->view('senior_designermanager/order/order_details',$data);
  }

  public function manage_assign_designer(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $assign_comments = $this->input->post('assign_comments');
      $designer_id = $this->input->post('designer_id');
      $design_manager_user_id = $this->input->post('design_manager_id');

      $designer_details = $this->CommonModel->get_designer_details($designer_id);

      $update_assign_designer_data = array(
        'designer_id' => $designer_id,
        'designer_user_id' => ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''),
        'designer_name' => ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : '').' '.((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''),
        'assign_comments' => $assign_comments,
        'assigned_by' => $design_manager_user_id,
        'is_assigned_by_senior_design_manager' => 1,
        'senior_design_manager_user_id' => $this->aauth->get_user_id(),
        'assign_date' => date('Y-m-d H:i:s'),
        'stage_status' => 'pending_for_design',
        'is_archived' => NULL
      );
      $updated = $this->CommonModel->update_data($order_id,'orders',$update_assign_designer_data);

      if($updated){

        $assign_to_notes_data = array(
          'assign_to' => $design_manager_user_id //$this->aauth->get_user_id()
        );
        $this->CommonModel->update_assign_to_notes($order_id,$assign_to_notes_data);

        $assign_designer_order_history = array(
          'order_id' => $order_id,
          'designer_id' => $designer_id,
          'comments' => $assign_comments,
          'assigned_by' => $this->aauth->get_user_id(),
          'date_added' => date('Y-m-d H:i:s')
        );
        $this->CommonModel->add_data($assign_designer_order_history,'assign_designer_to_order_history');

        $order_history_data = array(
          'order_id'=> $order_id,
          'description' => "Designer has been assign to Order and status is pending for design",
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1,
          'order_status' => "pending_for_design",
        );
        $this->CommonModel->add_data($order_history_data, 'order_history');

        $to = $designer_details->email;
        $template_id = $this->aauth->get_system_var('assign_designer_mail');
        $attr = array(
          "DNAME"=>$designer_details->first_name,
          "ORDERID"=> $order_id,
        );

        $this->aauth->send_transactional_mail($template_id, $to, $attr);

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata("message",  "Designer Assigned to order $order_id!");
        redirect('seniordesignermanager/order_list');
      }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Assign Designer!');
        redirect('seniordesignermanager/order_list');
      }
    }
  }

  public function designers(){
    $this->check_login();
    $data['designers'] = $this->SeniordesignermanagerModel->get_designers();
    $this->load->view('senior_designermanager/designer/designer_list',$data);
  }

  public function designer_details(){
    $this->check_login();
    $designer_id = $this->input->get('id');
    $data['designer_details'] = $this->SeniordesignermanagerModel->designer_details($designer_id);
    $data['latest_orders'] = $this->SeniordesignermanagerModel->get_designer_latest_order($designer_id);
    $this->load->view('senior_designermanager/designer/designer_details',$data);
  }

  public function designer_managers(){
    $this->check_login();
    $data['designer_managers'] = $this->SeniordesignermanagerModel->get_designer_managers(1);
    $this->load->view('senior_designermanager/designer_managers/list',$data);
  }

  public function designer_manager_details(){
    $this->check_login();
    $designer_manager_id = $this->input->get('id');
    $data['designer_manager_details'] = $this->SeniordesignermanagerModel->designer_manager_details($designer_manager_id);
    $this->load->view('senior_designermanager/designer_managers/details',$data);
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
          redirect("seniordesignermanager/designer_manager_details?id=$designer_manager_id");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'Failed to Update Profile');
          redirect("seniordesignermanager/designer_manager_details?id=$designer_manager_id");
        }
      }
      // }else{
        // if($username){
        //
        //   $query = $this->db->select('*');
        //   $query = $this->db->where('username', $username);
        //   $query = $this->db->from('aauth_users');
        //   $query = $this->db->get();
        //   if($query->num_rows() > 0){
        //     $this->session->set_flashdata('error', 1);
        //     $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
        //     redirect('admin/manage_designer_manager');
        //   // }elseif (!empty($get_store_customer_by_email)) {
        //   //   $this->session->set_flashdata('error', 1);
        //   //   $this->session->set_flashdata('message',  "Failed to add!. Already there is a customer in this email $email_id at this store");
        //   //   if($redirect_url){
        //   //     redirect("$redirect_url");
        //   //   }else{
        //   //     redirect('store/manage_customer');
        //   //   }
        //   }else{
        //     $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
        //     $this->aauth->add_member($user_id, $group=9);
        //   }
        //
        //   if($user_id){
        //     $auth_user_data['password'] = $password;
        //     $auth_user_data['fname'] = $first_name;
        //     $auth_user_data['lname'] = $last_name;
        //     $auth_user_data['is_admin_set_password'] = 1;
        //     $auth_user_data['group_id'] = 9;
        //     $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);
        //
        //     $this->aauth->set_user_var('name',$first_name,$user_id);
        //
        //     $designer_manager_data = array(
        //       'user_id' => $user_id,
        //       'first_name' => $first_name,
        //       'last_name' => $last_name,
        //       'email' => $email,
        //       'phone' => $user_phone,
        //       'date_added' => date('Y-m-d H:i:s'),
        //       'added_by' => $this->aauth->get_user_id(),
        //       'status' => 1,
        //     );
        //     $designer_manager_id = $this->CommonModel->add_data($designer_manager_data,'designer_managers');
        //
        //     if($designer_manager_id){
        //       $add_address_data = array(
        //         'address1' => $address1,
        //         'address2' => $address2,
        //         'country' => $country,
        //         'state' => $state,
        //         'city' => $city,
        //         'entity_id' => $designer_manager_id,
        //         'entity_type' => 'designer_manager',
        //         'zipcode' => $zipcode,
        //       );
        //       $address_id = $this->CommonModel->add_data($add_address_data,'addresses');
        //
        //       $update_designer_data['address_id'] = $address_id;
        //       $this->CommonModel->update_data($designer_manager_id, 'designer_managers', $update_designer_data);
        //
        //       $notification_data = array(
        //         // 'entity_id' => $this->aauth->get_user_id(),
        //         'entity_id' => 1,
        //         'entity_type' => 'admin',
        //         // 'description' => "Employee $fname and designation $user_group has been created ",
        //         'description' => "New Designer Manager $first_name has been added",
        //         'date_added' => date('Y-m-d H:i:s'),
        //         'status' => 1,
        //       );
        //       $this->CommonModel->add_data($notification_data, 'notification');
        //
        //       $this->session->set_flashdata('info', 1);
        //       $this->session->set_flashdata('message',  'Designer Manager Added Successfully!');
        //       redirect('admin/designer_managers');
        //     }
        //   }else{
        //     $this->session->set_flashdata('error', 1);
        //     $this->session->set_flashdata('message', 'Failed to add Designer');
        //     redirect('admin/manage_designer_manager');
        //   }
        // }else{
        //   $this->session->set_flashdata('error', 1);
        //   $this->session->set_flashdata('message', 'Username Required');
        //   redirect('admin/manage_designer_manager');
        // }
      // }
    }
    // $this->load->view('admin/designer_manager/manage_designer_manager');
  }

  public function calendar(){
    $this->check_login();
    $this->load->view('senior_designermanager/calendar-new');
  }

  public function request_for_cancel(){
    $this->check_login();
    $data['pending_request_list'] = $this->SeniordesignermanagerModel->get_pending_request_for_cancel_list();
    $data['completed_request_list'] = $this->SeniordesignermanagerModel->get_completed_request_for_cancel_list();
    $this->load->view('senior_designermanager/order/request_for_cancel',$data);
  }

  public function update_request_status(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // $input = $this->input->post();
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';
      // die;
      $request_id = $this->input->post('request_id');
      $order_id = $this->input->post('order_id');
      $status = $this->input->post('status');

      $assign_comments = $this->input->post('assign_comments');
      $designer_id = $this->input->post('designer_id');
      $design_manager_user_id = $this->input->post('design_manager_id');

      $order_details = $this->CommonModel->get_order_details($order_id);

      $request_for_cancel_data = array(
        'approved_date' => date('Y-m-d H:i:s'),
        'approved_by' => $this->aauth->get_user_id(),
        'status' => $status,
      );
      $updated_request = $this->CommonModel->update_data($request_id,'designer_request_for_cancel',$request_for_cancel_data);

      if($updated_request){

        if($status == 'approved'){

          $designer_details = $this->CommonModel->get_designer_details($designer_id);

          $update_assign_designer_data = array(
            'designer_id' => $designer_id,
            'designer_user_id' => ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''),
            'designer_name' => ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : '').' '.((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''),
            'assign_comments' => $assign_comments,
            'assigned_by' => $design_manager_user_id,
            // 'assigned_by' => $this->aauth->get_user_id(),
            'assign_date' => date('Y-m-d H:i:s'),
            // 'stage_status' => 'pending_for_design'
          );
          $updated = $this->CommonModel->update_data($order_id,'orders',$update_assign_designer_data);

          if($updated){

            // $assign_to_notes_data = array(
            //   'assign_to' => $this->aauth->get_user_id()
            // );
            // $this->CommonModel->update_assign_to_notes($order_id,$assign_to_notes_data);

            $assign_designer_order_history = array(
              'order_id' => $order_id,
              'designer_id' => $designer_id,
              'comments' => $assign_comments,
              'assigned_by' => $this->aauth->get_user_id(),
              'date_added' => date('Y-m-d H:i:s')
            );
            $this->CommonModel->add_data($assign_designer_order_history,'assign_designer_to_order_history');

            $order_history_data = array(
              'order_id'=> $order_id,
              'description' => "Designer has been assign to Order",
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
              'order_status' => $order_details->stage_status,//"pending_for_design",
            );
            $this->CommonModel->add_data($order_history_data, 'order_history');

            $to = $designer_details->email;
            $template_id = $this->aauth->get_system_var('assign_designer_mail');
            $attr = array(
              "DNAME"=>$designer_details->first_name,
              "ORDERID"=> $order_id,
            );

            $this->aauth->send_transactional_mail($template_id, $to, $attr);

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata("message",  "Request for cancellation status  has been Successfully updated and Designer Assigned to order $order_id!");
            redirect('seniordesignermanager/request_for_cancel');
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to update status request for cancellation.');
            redirect("seniordesignermanager/request_for_cancel");
          }
        }
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata("message",  "Request for cancellation status  has been Successfully updated!");
        redirect('seniordesignermanager/request_for_cancel');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to update status request for cancellation.');
        redirect("seniordesignermanager/request_for_cancel");
      }
    }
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

  public function reviews(){
    $this->check_login();
    $this->load->view('senior_designermanager/reviews/reviews');
  }

  public function manage_style(){
    $this->check_login();
    $this->load->library('seo');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $style_id = $this->input->post('style_id');
      $style_name = $this->input->post('style_name');
      $data_type = $this->input->post('data_type');
      if($style_id){
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name_id($style_name,$data_type,$style_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$style_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name($style_name,$data_type);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$style_name' Already exist!");
          redirect('seniordesignermanager/master_data');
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
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name_id($orientation_name,$data_type,$orientation_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$orientation_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_data_type_by_name($orientation_name,$data_type);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "$data_type '$orientation_name' Already exist!");
          redirect('seniordesignermanager/master_data');
        }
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
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';
      // die;
      if($question_id){
        $is_duplicate = $this->SeniordesignermanagerModel->get_question_name($question,$question_id);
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
                $is_answer_duplicate = $this->SeniordesignermanagerModel->get_answer_name_with_question_id($value,$question_id,$answer_ids[$key]);
                if(!$is_answer_duplicate){
                  if(!empty($value)){
                    $update_answer_data = array(
                      'question_id' => $question_id,
                      'answer' => $value,
                      'date_added' => date('Y-m-d H:i:s'),
                      'added_by' => $this->aauth->get_user_id(),
                      'status' => 1
                    );
                    $answer_id = $this->CommonModel->update_data($answer_ids[$key],'review_answers',$update_answer_data);
                  }
                }
              }else{
                $is_answer_duplicate = $this->SeniordesignermanagerModel->get_answer_name_with_question_id($value,$question_id);
                if(!$is_answer_duplicate){
                  if(!empty($value)){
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

            }
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Review Question & Answers Updated Successfully!');
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "'$question' Question Already exist!");
          redirect('seniordesignermanager/master_data');
        }

      }else{
        $is_duplicate = $this->SeniordesignermanagerModel->get_question_name($question);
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
              $is_answer_duplicate = $this->SeniordesignermanagerModel->get_answer_name_with_question_id($value,$question_id);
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
            redirect('seniordesignermanager/master_data');
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Add!');
            redirect('seniordesignermanager/master_data');
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "'$question' Question Already exist!");
          redirect('seniordesignermanager/master_data');
        }
      }
    }
  }
  
  public function pending_quotes(){
    $this->check_login();
    $data['pending_quotes'] = $this->SeniordesignermanagerModel->get_pending_quotes();
    $data['updated_quotes'] = $this->SeniordesignermanagerModel->get_updated_quotes();
    $data['declined_quotes'] = $this->SeniordesignermanagerModel->get_declined_quotes();
    $this->load->view('senior_designermanager/order/pending_quotes',$data);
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
        $this->session->set_flashdata('message',  'Price already updated by Admin');
        redirect('seniordesignermanager/pending_quotes');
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
            'comments' => 'Amount has been updated to Quotation and updated by Senior Design manager',
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1
          );
          $this->CommonModel->add_data($pay_as_you_go_order_history_data,'pay_as_you_go_order_history');
          
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Price updated Successfully!');
          redirect('seniordesignermanager/pending_quotes');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Update price!');
          redirect('seniordesignermanager/pending_quotes');
        }
      }
    }
    $order_temporary_id = $this->input->get('id');
    $data['temporary_order_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
    $data['temporary_order_details_data'] = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
    $data['order_temporary_id'] = $order_temporary_id;
    $this->load->view('senior_designermanager/order/manage_quotes',$data);
  }

  public function requested_additional_file(){
    $this->check_login();
    $data['requested_final_file_list'] = $this->SeniordesignermanagerModel->get_requested_additional_final_file_list();
    $this->load->view('senior_designermanager/order/requested_additional_final_file',$data);
  }
  public function archived_order_list()
  {
    $this->check_login();
    $data['archived_orders'] = $this->SeniordesignermanagerModel->archived_order_list();
    $this->load->view('senior_designermanager/order/archived_order_list', $data);  
  }
}
