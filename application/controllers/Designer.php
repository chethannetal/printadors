<?php
class Designer extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->load->model('DesignerModel');
    $this->load->model('CommonModel');
  }

  public function check_login(){
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_designer()) {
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
      $data['designer_details'] = $this->DesignerModel->get_designer_details();
      $data['pending_for_design_order'] = $this->DesignerModel->get_pending_for_design_dashboard();
      $data['pending_for_printable_file_order'] = $this->DesignerModel->get_pending_for_printable_file_order_dashboard();
      $data['work_in_progress_order'] = $this->DesignerModel->get_work_in_progress_order_dashboard();
      $data['rush_order'] = $this->DesignerModel->get_rush_order_dashboard();
      $data['latest_order'] = $this->DesignerModel->get_latest_order_dashboard();

      $data['total_orders'] = $this->DesignerModel->get_total_order_dashboard();
      $data['pending_orders'] = $this->DesignerModel->get_pending_order_dashboard();
      $data['declined_orders'] = $this->DesignerModel->get_declined_order_dashboard();
      $data['completed_orders'] = $this->DesignerModel->get_completed_order_dashboard();

      $data['declined_order'] = $this->DesignerModel->get_declined_orders();
      $this->load->view('designer/dashboard',$data);
    }
  }

  public function settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $designer_id = $this->input->post('designer_id');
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
      $update = $this->CommonModel->update_data($designer_id, 'designers', $update_designer_data);

      $update_address_data = array(
        'address1' => $address1,
        'address2' => $address2,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'entity_id' => $designer_id,
        'entity_type' => 'designer',
        'zipcode' => $zipcode,
      );
      $this->CommonModel->update_data($address_id, 'addresses', $update_address_data);
      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Account settings Updated Successfully!');
        redirect('designer/settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Settings!');
        redirect('designer/settings');
      }

    }
    $data['designer_details'] = $this->DesignerModel->get_designer_details();
    $this->load->view('designer/settings',$data);
  }

  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $user_id = $this->input->post('user_id');
      $designer_id = $this->input->post('designer_id');
      if($user_id && $password){
        $user_data = $this->aauth->get_user($user_id);
        $update = $this->aauth->update_user($user_id, 0, $password);
        $datau['password'] = $password;
        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);
        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Updated Successfully!');
          redirect('designer/settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Updated Password!');
          redirect('designer/settings');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Password!');
        redirect('designer/settings');
      }
    }
  }

  public function notification(){
    $this->check_login();
    $this->load->view('designer/notification');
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
    redirect('designer/notification');
  }

  public function order_list(){
    $this->check_login();
    $this->load->view('designer/order/order_list');
  }

  public function rush_order(){
    $this->check_login();
    $this->load->view('designer/order/rush_order');
  }

  public function completed_order_list(){
    $this->check_login();
    $this->load->view('designer/order/completed_order_list');
  }

  public function order_details(){
    $this->check_login();
    $order_id = $this->input->get('id');
    $data['is_read'] = 1;
    $this->CommonModel->update_comments_read($order_id,$data);
    $data['order_details'] = $this->CommonModel->get_order_details($order_id);
    $data['designer_design_data'] = $this->CommonModel->get_designer_design_file($order_id);
    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
    $data['temp_printable_file'] =  ($order_id) ? $this->CommonModel->get_temp_printable_file($order_id) : '';
    $data['additional_printable_file'] =  ($order_id) ? $this->CommonModel->get_additional_printable_file($order_id) : '';
    $data['designer_work_file_data'] = $this->CommonModel->get_designer_work_file($order_id);
    $this->load->view('designer/order/order_details',$data);
  }

  public function upload_and_send_for_approval(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $redirect_url = $this->input->post('redirect_url');
      $data_to_designer_id = $this->input->post('data_to_designer_id');
      $customer_user_id = $this->input->post('user_id');

      $description = $this->input->post('design_attachment_description');
      $attachment = $this->input->post('design_attachment');

      $attachment_link = $this->input->post('design_attachment_link');

      $order_details = $this->CommonModel->get_order_details($order_id);

      $order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order') : '';
      $ver_code = random_string('alnum', 16);

      $approval_method = ($order_details->approval_type) ? $order_details->approval_type : '' ;
      $customer_details = ($customer_user_id) ? $this->CommonModel->get_customer_details_by_user_id($customer_user_id) : '' ;
      $myself_email = ($customer_details->email_id) ? $customer_details->email_id : '' ;
      $myself_phone = ($customer_details->phone_no) ? $customer_details->phone_no : '' ;
      $customer_phone = ($order_details->approval_phone_no) ? $order_details->approval_phone_no : '' ;
      $customer_email = ($order_details->approval_email) ? $order_details->approval_email : '' ;
      $name  = ($customer_details->first_name) ? $customer_details->first_name : '' ;


      if($approval_method == "customer"){
        $email = $customer_email;
        $phone = $customer_phone;
      }
      if($approval_method == "myself"){
        $email = $myself_email;
        $phone = $myself_phone;
      }

      $verify_link = substr(base_url(), 7).'approveDesign/' . $order_id . '/' . $ver_code .'/' . 10;
      $body ="Dear $name,<br> Please <a href='$verify_link'>Click Here</a> to view and approve your order design.";
      // echo "<pre>";
      // print_r($order_design_data);
      // echo "</pre>";
      // die();


      $need_approval = 'yes';

      $order_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order') : '';
      $order_design_count= '';
      if($order_design_count_data){
        $order_design_count = (isset($order_design_count_data->design_count) && !empty($order_design_count_data->design_count)) ? ($order_design_count_data->design_count + 1) : 0;
      }

      if($order_design_data){
        foreach ($order_design_data as $key => $order_design) {
          $order_design_id = $order_design->id;
          $order_design_update_data = array(
            'type' => "old"
          );
          $this->CommonModel->update_data($order_design_id,'order_designs',$order_design_update_data);
        }
      }

      if (!empty($_FILES['design_attachment']['name'])) {
        $this->load->library('upload');
        $files = $_FILES;
        $cpt = count($_FILES['design_attachment']['name']);

        for ($i = 0; $i < $cpt; ++$i) {
          $j = 0;
          $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
          if (!empty($filename)) {
            $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
            $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
            $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
            $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

            $file_size = '';
            $file_size = $files['design_attachment']['size'][$i];
            $file_size_in_bytes = number_format($file_size / 1048576, 2);
            $extrachar = random_string('alnum', 5);

            $config = array(
              'upload_path' => './uploads/orders/designs',
              'upload_url' => base_url().'uploads/orders/designs',
              'allowed_types' => '*',
              'overwrite' => false,
                'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                // 'max_height' => '1024',
                // 'max_width' => '1024',
              );
            if (!is_dir('./uploads/orders/designs')) {
              mkdir('./uploads/orders/designs', 0777, true);
            }
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('design_attachment')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());
              redirect('designer/order_details?id='.$order_id);
            }
            $upload_name = $this->upload->data();
            // $design_attachment_name[] = $upload_name['file_name'];
            $design_attachment_name = $upload_name['file_name'];

            if (!empty($design_attachment_name)) {

              // $path = 'uploads/orders/designs/'.$value;
              $dropbox_path = 'printadors/uploads/orders/designs/'.$extrachar.$design_attachment_name;
              $original_path = 'uploads/orders/designs/'.$design_attachment_name;

              $design_attachment_details = array(
                'title' => 'order-'.$order_id,
                'entity_type' => 'order',
                'entity_id ' => $order_id,
                'path' => $original_path,
                'description' => $description[$i],
                'type' => 'new',
                // 'reason' => 'No Comments',
                'approval_status' => 'Pending',
                'date' => date('Y-m-d H:i:s'),
                'design_count' => ($order_design_count) ? $order_design_count : 0
              );
              $add_order_design_id = $this->CommonModel->add_data($design_attachment_details,'order_designs');

              if($file_size_in_bytes <= 150){
                try {
                    $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                    if($upload_to_dropbox){
                      $dropbox_data['is_dropbox_uploaded'] = 1;
                      $dropbox_data['path'] = $dropbox_path;
                      $this->CommonModel->update_data($add_order_design_id,'order_designs',$dropbox_data);
                    }
                } catch (FilestackException $e) {
                  $path_data['path'] = $original_path;
                  $this->CommonModel->update_data($add_order_design_id,'order_designs',$path_data);
                   $this->session->set_flashdata('error', 1);
                   $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                }
                
              }else{
                $path_data['path'] = $original_path;
                $this->CommonModel->update_data($add_order_design_id,'order_designs',$path_data);
              }

            }
            
          }else{
            $design_attachment_details = array(
              'title' => 'order-'.$order_id,
              'entity_type' => 'order',
              'entity_id ' => $order_id,
              // 'path' => $original_path,
              'description' => $description[$i],
              'attachment_link' => $attachment_link[$i],
              'type' => 'new',
              'reason' => 'No Comments',
              'approval_status' => 'Pending',
              'date' => date('Y-m-d H:i:s'),
              'design_count' => ($order_design_count) ? $order_design_count : 0
            );
            $add_order_design_id = $this->CommonModel->add_data($design_attachment_details,'order_designs');
          }
        }

        // $order_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order') : '';
        // $order_design_count= '';
        // if($order_design_count_data){
        //   $order_design_count = (isset($order_design_count_data->design_count) && !empty($order_design_count_data->design_count)) ? ($order_design_count_data->design_count + 1) : 0;
        // }

        // if($order_design_data){
        //   foreach ($order_design_data as $key => $order_design) {
        //     $order_design_id = $order_design->id;
        //     $order_design_update_data = array(
        //       'type' => "old"
        //     );
        //     $this->CommonModel->update_data($order_design_id,'order_designs',$order_design_update_data);
        //   }
        // }
        // if (!empty($design_attachment_name)) {
        //   foreach ($design_attachment_name as $index => $value) {
        //     $path = 'uploads/orders/designs/'.$value;
        //     if (!empty($path)) {
        //       $design_attachment_details = array(
        //         'title' => 'order-'.$order_id,
        //         'entity_type' => 'order',
        //         'entity_id ' => $order_id,
        //         'path' => $path,
        //         'description' => $description[$index],
        //         'type' => 'new',
        //         'reason' => 'No Comments',
        //         'approval_status' => 'Pending',
        //         'date' => date('Y-m-d H:i:s'),
        //         'design_count' => ($order_design_count) ? $order_design_count : 0
        //       );
        //       $this->CommonModel->add_data($design_attachment_details,'order_designs');
        //     }
        //   }
        // }


        $order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order','new') : '';
        if($order_design_data){
          foreach ($order_design_data as $key => $attachment) {
            $order_design_ids[] = $attachment->id;
          }
        }
          // echo "<pre>";
          // print_r($project_design_ids);
          // echo "</pre>";

        $approval_design_data = array(
          'order_id' => $order_id,
          'user_id' => $customer_user_id,
          'send_method  ' => $approval_method,
          'verification_code  ' => $ver_code,
          'email' => $email,
          'phone' => $phone,
          'sendby ' => $this->aauth->get_user_id(),
          'approval_status' => ($need_approval && ($need_approval == 'yes')) ? "pending" : "approved",
          'date_added' => date('Y-m-d H:i:s')
        );
        $approval_design_id = $this->CommonModel->add_data($approval_design_data,'approval_design');
          // echo "<pre>";
          // print_r($approval_design_data);
          // echo "approval_design_id = $approval_design_id";
          // echo "</pre>";
        $data_notification = array(
          'entity_id' => $this->aauth->get_user_id(),
          'entity_type' => 'designer',
          'description' => "Order $order_id design has been uploaded for approval",
          'date_added' => date('Y-m-d H:i:s'),
          'status' => 1
        );
        $this->CommonModel->add_data($data_notification,'notification');

        if($approval_design_id){
          if($order_design_ids){
            foreach ($order_design_ids as $key => $value) {
              $order_design_update_data['approval_design_id'] = $approval_design_id;
              $this->CommonModel->update_data($value,'order_designs',$order_design_update_data);
            }
          }

          // $data_to_design_update_data['status'] = 1;
          // $data_to_design_update_data['design_sent'] = 1;
          // $data_to_design_update_data['design_sent_date'] = date('Y-m-d H:i:s');
          // $data_to_design_update_data['approval_design_id'] = $approval_design_id;
          // $this->UserModel->update_data($data_to_design_id,'data_to_design',$data_to_design_update_data);

        }

        $order_update_data = array(
          'approval_design_sent' => 1,
          'approval_design_sent_date' => date('Y-m-d H:i:s'),
          'approval_design_sendby' => $this->aauth->get_user_id(),
          'approval_status' => ($need_approval && ($need_approval == 'yes')) ? "pending" : "approved",
          'stage_status' => ($need_approval && ($need_approval == 'yes')) ? "pending_for_approval" : "pending_for_printable_file",
          'approval_mail_sent_date' => date('Y-m-d H:i:s'),
        );
        $this->CommonModel->update_data($order_id,'orders',$order_update_data);
        // die();

        $this->config->load('aauth');
        $approve_config = $this->config->item('aauth');
        $approve_design_config = $approve_config['approve_link'];

        // $verify_link = base_url().'approveDesign/' . $project . '/' . $ver_code .'/' . $approval_design_id;
        // $verify_link1 = preg_replace('#^https?://#', '', rtrim(base_url().'approveDesign/' . $project . '/' . $ver_code .'/' . $approval_design_id,'/'));

        // start of commented old working files
        $verify_link = substr(base_url(), 8).'approveDesign/' . $order_id . '/' . $ver_code .'/' . $approval_design_id;
        $mobile_verify_link = base_url().'approveDesign/'.$order_id.'/'.$ver_code.'/'.$approval_design_id;
        $mobile_verify_link1 ='approveDesign/'.$order_id.'/'.$ver_code.'/'.$approval_design_id;
        //end of commented old working files

        // $verify_link = substr(base_url(), 7).'approve_project_design/' . $project . '/' . $ver_code .'/' . $approval_design_id;
        // $mobile_verify_link = base_url().'approve_project_design/'.$project.'/'.$ver_code.'/'.$approval_design_id;
        // $mobile_verify_link1 ='approve_project_design/'.$project.'/'.$ver_code.'/'.$approval_design_id;


        $update_approval_link = array(
          'approval_link' => $mobile_verify_link1,
        );
        $this->CommonModel->update_data($order_id,'orders',$update_approval_link);

        $order_history_data = array(
          'order_id'=> $order_id,
          'description' => "Order Design has been Uploaded",
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1,
          'order_status' => ($need_approval && ($need_approval == 'yes')) ? "pending_for_approval" : "pending_for_printable_file",
        );
        // echo '<pre>';
        // print_r($payment_data);
        // echo '</pre>';
        $this->CommonModel->add_data($order_history_data, 'order_history');

        // $name  = $this->aauth->get_user_var('name',$user_id);
        // $name = ($name) ? $name : $project_data->name;

        $to = $email;
        $template_id = $this->aauth->get_system_var('design_approval_mail');
        $admin_mail_id = $this->aauth->get_system_var('admin_email_id');

        // if($need_approval && ($need_approval == 'yes')){
          // if($send_method == "phone" || $send_method == "email_phone"){
            // $body = "Dear $name, \n Please Click $mobile_verify_link to view and approve your order design.";
            $body = "Hi $name, Exciting news From Printadors! 🎉 Your design for Order #$order_id is ready. Click on the Link to view: $mobile_verify_link. Please Press 'Approve' Button if it looks great or 'Decline' Button if any Changes / adjustments are needed. Your feedback matters! Thank you!";
            try{
              $send = $this->aauth->send_twilio_sms($phone, $body);
            }
            catch (Exception $e){
              echo $e->getCode();

              if($e->getCode() == '21211'){
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.The number $phone is not a valid phone number.");
              }
              else{
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.");
              }
            }
          // }

          // if($send_method == "email" || $send_method == "email_phone"){

            // $store_data = $this->UserModel->get_store_details_by_userid($project_data->stores_id);
            $dm_details = ($order_details->assigned_by) ? $this->CommonModel->get_designermanager_details_by_user_id($order_details->assigned_by) : '';
            $attr = array(
              "CNAME"=>$order_details->first_name,
              "VERIFYLINK"=> $verify_link,
              "ORDERID"=> $order_id,
              "ORDERNAME" => $order_details->order_name,
              "EMAIL"=> $to,
              "DMNAME" => $dm_details->first_name,
              "YEAR" => date('Y')
            );

            $this->aauth->send_transactional_mail($template_id, $to, $attr);
            // $data = array( "id" => $template_id,
            //   "to" => $to,
            //   "bcc" => $admin_mail_id,
            //   "replyto" => "",
            //   "attr" => $attr,
            //   "headers" => array("Content-Type"=> "text/html;charset=iso-8859-1")
            // );

            // $send_mail = $this->mailin->send_transactional_template($data);
          // }
        // }

        // $this->session->set_flashdata('info', 1);
        // $this->session->set_flashdata('message',  'Successfully uploaded designs.');
        // redirect("$redirect_url");

        $print_file_design_attachment_description = $this->input->post('print_file_design_attachment_description');
        $print_file_design_attachment = $this->input->post('print_file_design_attachment');
        $print_file_design_attachment_link = $this->input->post('print_file_design_attachment_link');
        // $approval_design_id = $this->input->post('approval_design_id');
        $user_id = $this->input->post('user_id');

        if (!empty($_FILES['print_file_design_attachment']['name'])) {
          $this->load->library('upload');
          $files = $_FILES;
          $cpt = count($_FILES['print_file_design_attachment']['name']);

          for ($i = 0; $i < $cpt; ++$i) {
            $j = 0;
            $filename = $_FILES['print_file_design_attachment']['name'] = $files['print_file_design_attachment']['name'][$i];
            if (!empty($filename)) {
              $_FILES['print_file_design_attachment']['type'] = $files['print_file_design_attachment']['type'][$i];
              $_FILES['print_file_design_attachment']['tmp_name'] = $files['print_file_design_attachment']['tmp_name'][$i];
              $_FILES['print_file_design_attachment']['error'] = $files['print_file_design_attachment']['error'][$i];
              $_FILES['print_file_design_attachment']['size'] = $files['print_file_design_attachment']['size'][$i];

              $file_size = '';
              $file_size = $files['print_file_design_attachment']['size'][$i];
              $file_size_in_bytes = number_format($file_size / 1048576, 2);
              $extrachar = random_string('alnum', 5);

              $config = array(
                'upload_path' => './uploads/orders/print',
                'upload_url' => base_url().'uploads/orders/print',
                'allowed_types' => '*',
                'overwrite' => false,
                  'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                  // 'max_height' => '1024',
                  // 'max_width' => '1024',
                );
              if (!is_dir('./uploads/orders/print')) {
                mkdir('./uploads/orders/print', 0777, true);
              }
              $this->upload->initialize($config);
              if (!$this->upload->do_upload('print_file_design_attachment')) {
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message', $this->upload->display_errors());
                redirect('$redirect_url');
              }
              $upload_name = $this->upload->data();
              // $print_file_design_attachment_name[] = $upload_name['file_name'];
              $print_file_design_attachment_name = $upload_name['file_name'];

              $dropbox_path = 'printadors/uploads/orders/print/'.$extrachar.$print_file_design_attachment_name;
              $original_path = 'uploads/orders/print/'.$print_file_design_attachment_name;
              $title = ($this->input->post('title'))? $this->input->post('title') : '';
              if (!empty($original_path)) {
                $print_attachment_details = array(
                  'order_id' => $order_id,
                  'approval_design_id' => $approval_design_id,
                  'path' => $original_path,
                  'description' => $print_file_design_attachment_description[$i],
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $this->aauth->get_user_id()
                );
                $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'temp_print_design_file');

                if($file_size_in_bytes <= 150){
                  try {
                      $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                      if($upload_to_dropbox){
                        $dropbox_data['is_dropbox_uploaded'] = 1;
                        $dropbox_data['path'] = $dropbox_path;
                        $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$dropbox_data);
                      }
                  } catch (FilestackException $e) {
                    $path_data['path'] = $original_path;
                    $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$path_data);

                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                  }
                  
                }else{
                  $path_data['path'] = $original_path;
                  $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$path_data);
                }

              }

            }else{
              $print_attachment_details = array(
                'order_id' => $order_id,
                'approval_design_id' => $approval_design_id,
                // 'path' => $original_path,
                'attachment_link' => $print_file_design_attachment_link[$i],
                'description' => $print_file_design_attachment_description[$i],
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id()
              );
              $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'temp_print_design_file');
            }
          }


          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully uploaded designs and Temporary Printable Designs.');
          redirect("$redirect_url");
        }

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Successfully uploaded designs.');
        redirect("$redirect_url");


      }

      

      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to upload designs.');
      redirect("$redirect_url");

    }
  }

  public function send_test_approval(){
    $order_id = 10;
    $template_id = $this->aauth->get_system_var('design_approval_mail');
    $to = 'sunil.geechoo@gmail.com';
    $ver_code = '9yFscSJ5zbhv3tE8';
    $approval_design_id = 27;
    $verify_link = substr(base_url(), 8).'approveDesign/' . $order_id . '/' . $ver_code .'/' . $approval_design_id;
    $attr = array(
              "NAME"=> "Test Order",
              "VERIFYLINK"=> $verify_link,
              "ORDERID"=> $order_id,
              "EMAIL"=> $to
            );

    $this->aauth->send_transactional_mail($template_id, $to, $attr);
  }

  public function upload_print_file(){
    $order_id = $this->input->post('order_id');
    $redirect_url = $this->input->post('redirect_url');
    $description = $this->input->post('design_attachment_description');
    $attachment = $this->input->post('design_attachment');
    $data_to_design_id = $this->input->post('data_to_design_id');
    $reupload = $this->input->post('reupload');
    $user_id = $this->input->post('user_id');

    $attachment_link = $this->input->post('design_attachment_link');

    $order_details = $this->CommonModel->get_order_details($order_id);
    $customer_datails = $this->CommonModel->get_customer_details_by_user_id($user_id);
      //echo "project = $project";
      //echo "need_approval = $need_approval";die();

    if(isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'completed')){
      $reupload = 1;
    }
    if (!empty($_FILES['design_attachment']['name'])) {
      $this->load->library('upload');
      $files = $_FILES;
      $cpt = count($_FILES['design_attachment']['name']);

      for ($i = 0; $i < $cpt; ++$i) {
        $j = 0;
        $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
        if (!empty($filename)) {
          $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
          $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
          $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
          $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

          $file_size = '';
          $file_size = $files['design_attachment']['size'][$i];
          $file_size_in_bytes = number_format($file_size / 1048576, 2);
          $extrachar = random_string('alnum', 5);

          $config = array(
            'upload_path' => './uploads/orders/print',
            'upload_url' => base_url().'uploads/orders/print',
            'allowed_types' => '*',
            'overwrite' => false,
              'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
              // 'max_height' => '1024',
              // 'max_width' => '1024',
            );
          if (!is_dir('./uploads/orders/print')) {
            mkdir('./uploads/orders/print', 0777, true);
          }
          $this->upload->initialize($config);
          if (!$this->upload->do_upload('design_attachment')) {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', $this->upload->display_errors());
            redirect('$redirect_url');
          }
          $upload_name = $this->upload->data();
          // $design_attachment_name[] = $upload_name['file_name'];
          $design_attachment_name = $upload_name['file_name'];

          $dropbox_path = str_replace(' ', '', 'printadors/uploads/orders/print/'.$extrachar.$design_attachment_name);
          $original_path = 'uploads/orders/print/'.$design_attachment_name;
          $title = ($this->input->post('title'))? $this->input->post('title') : '';
          if (!empty($original_path)) {
            $print_attachment_details = array(
              'order_id' => $order_id,
              'path' => $original_path,
              'description' => $description[$i],
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id()
            );
            $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'print_design_file');

            $shopify_token = bin2hex(random_bytes(32));

            $shopify_expires = date(
                'Y-m-d H:i:s',
                time() + (24 * 60 * 60)
            );

            $this->CommonModel->update_data(
                $add_print_design_file_id,
                'print_design_file',
                [
                    'shopify_file_token' =>
                        hash('sha256', $shopify_token),

                    'shopify_token_expires_at' =>
                        $shopify_expires,

                    'shopify_file_url' =>
                        base_url(
                            'api/shopify/download/' .
                            $add_print_design_file_id .
                            '?token=' .
                            urlencode($shopify_token)
                        )
                ]
            );

            if($file_size_in_bytes <= 150){
              try {
                  $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                  if($upload_to_dropbox){
                    $dropbox_data['is_dropbox_uploaded'] = 1;
                    $dropbox_data['path'] = $dropbox_path;
                    $this->CommonModel->update_data($add_print_design_file_id,'print_design_file',$dropbox_data);
                  }
              } catch (FilestackException $e) {
                $path_data['path'] = $original_path;
                $this->CommonModel->update_data($add_print_design_file_id,'print_design_file',$path_data);

                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
              }
              
            }else{
              $path_data['path'] = $original_path;
              $this->CommonModel->update_data($add_print_design_file_id,'print_design_file',$path_data);
            }

          }

        }else{
          $print_attachment_details = array(
            'order_id' => $order_id,
            // 'path' => $original_path,
            'attachment_link' => $attachment_link[$i],
            'description' => $description[$i],
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id()
          );
          $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'print_design_file');
        }
      }


      // if (!empty($design_attachment_name)) {
      //   foreach ($design_attachment_name as $index => $value) {
      //     $path = 'uploads/orders/print/'.$value;
      //     $title = ($this->input->post('title'))? $this->input->post('title') : '';
      //     if (!empty($path)) {
      //       $print_attachment_details = array(
      //         'order_id' => $order_id,
      //         'path' => $path,
      //         'description' => $description[$index],
      //         'date_added' => date('Y-m-d H:i:s'),
      //         'added_by' => $this->aauth->get_user_id()
      //       );
      //       $this->CommonModel->add_data($print_attachment_details,'print_design_file');
      //     }
      //   }
      // }


      $order_update_data = array(
        'stage_status' => "completed",
        'completed_date' => date('Y-m-d')
      );
      // $this->UserModel->update_data($project,'projects',$project_update_data);
      if(!$reupload){
        $this->CommonModel->update_data($order_id,'orders',$order_update_data);
      }

        // $this->UserModel->add_data($notification_data2, 'notification');
      $order_history_data = array(
        'order_id'=> $order_id,
        'description' => (!$reupload) ? 'Printable file has been Uploaded' : 'Printable file has been uploaded additionally by Designer',
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
        'status' => 1,
        'order_status' => "completed",
      );
      $this->CommonModel->add_data($order_history_data, 'order_history');
      // echo '<pre>';
      // print_r($payment_data);
      // echo '</pre>';
      $to = $customer_datails->email_id;
      $template_id = $this->aauth->get_system_var('order_status_mail');
      $admin_mail_id = $this->aauth->get_system_var('admin_email_id');

      $attr = array(
        "CNAME"=> $customer_datails->first_name,
        "ORDERID"=> $order_id,
        "ORDERNAME" => $order_details->order_name,
        "DATEADDED" => $order_details->date_added,
        "STATUS"=> 'Completed',
        "YEAR" => date('Y')
      );

      if(!$reupload){
        $this->aauth->send_transactional_mail($template_id, $to, $attr);
      }


      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Successfully uploaded printable Designs.');
      redirect("$redirect_url");
    }
    $this->session->set_flashdata('error', 1);
    $this->session->set_flashdata('message',  'Failed to upload printable Designs.');
    redirect("$redirect_url");


  }

  public function calendar(){
    $this->check_login();
    $this->load->view('designer/calendar');
  }

  public function update_work_status(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $redirect_url = $this->input->post('redirect_url');
      $stage_status = $this->input->post('stage_status');
      $work_comment = $this->input->post('work_comment');
      $order_details = $this->CommonModel->get_order_details($order_id);
      $status = '';
      if($order_details->stage_status == 'pending_for_design'){
        $status = 'Pending for Design';
      }elseif($order_details->stage_status == 'work_in_progress'){
        $status = 'Work in Progress';
      }elseif($order_details->stage_status == 'pending_for_approval'){
        $status = 'Pending for Approval';
      }elseif($order_details->stage_status == 'pending_for_printable_file'){
        $status = 'Pending for Final File';
      }elseif($order_details->stage_status == 'completed'){
        $status = 'Completed';
      }
      if($order_details->stage_status == 'pending_for_design'){
        $update_work_status_data = array(
          'stage_status' => "work_in_progress",
          'update_work_comment_by_designer' => $work_comment
        );
        $update = $this->CommonModel->update_data($order_id,'orders',$update_work_status_data);
        if($update){
          $order_history_data = array(
            'order_id'=> $order_id,
            'description' => "Designer Started the work",
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1,
            'order_status' => "work_in_progress",
          );
          $this->CommonModel->add_data($order_history_data, 'order_history');
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully updated work status.');
          redirect("$redirect_url");
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to update work status.');
          redirect("$redirect_url");
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  "The work status for this order has already been updated, and it is currently in the $status status.");
        redirect("$redirect_url");
      }
      
    }
  }

  public function upload_working_file(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $redirect_url = $this->input->post('redirect_url');
      $data_to_designer_id = $this->input->post('data_to_designer_id');
      $customer_user_id = $this->input->post('user_id');

      $description = $this->input->post('design_attachment_description');
      $attachment = $this->input->post('design_attachment');

      $order_details = $this->CommonModel->get_order_details($order_id);

      if (!empty($_FILES['design_attachment']['name'])) {
        $this->load->library('upload');
        $files = $_FILES;
        $cpt = count($_FILES['design_attachment']['name']);

        for ($i = 0; $i < $cpt; ++$i) {
          $j = 0;
          $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
          if (!empty($filename)) {
            $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
            $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
            $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
            $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

            $file_size = '';
            $file_size = $files['design_attachment']['size'][$i];
            $file_size_in_bytes = number_format($file_size / 1048576, 2);
            $extrachar = random_string('alnum', 5);

            $config = array(
              'upload_path' => './uploads/orders/designer_working_file',
              'upload_url' => base_url().'uploads/orders/designer_working_file',
              'allowed_types' => '*',
              'overwrite' => false,
                'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                // 'max_height' => '1024',
                // 'max_width' => '1024',
              );
            if (!is_dir('./uploads/orders/designer_working_file')) {
              mkdir('./uploads/orders/designer_working_file', 0777, true);
            }
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('design_attachment')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());
              redirect('designer/order_details?id='.$order_id);
            }
            $upload_name = $this->upload->data();
            // $design_attachment_name[] = $upload_name['file_name'];
            $design_attachment_name = $upload_name['file_name'];

            $dropbox_path = 'printadors/uploads/orders/designer_working_file/'.$extrachar.$design_attachment_name;
            $original_path = 'uploads/orders/designer_working_file/'.$design_attachment_name;

            // $path = 'uploads/orders/designer_working_file/'.$value;
            if (!empty($original_path)) {
              $design_attachment_details = array(
                'title' => 'order-'.$order_id,
                'entity_type' => 'order',
                'entity_id ' => $order_id,
                'path' => $original_path,
                'description' => $description[$i],
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
              );
              
              $add_designer_work_file_id = $this->CommonModel->add_data($design_attachment_details,'designer_work_file');

              if($file_size_in_bytes <= 150){
                try {
                    $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                    if($upload_to_dropbox){
                      $dropbox_data['is_dropbox_uploaded'] = 1;
                      $dropbox_data['path'] = $dropbox_path;
                      $this->CommonModel->update_data($add_designer_work_file_id,'designer_work_file',$dropbox_data);
                    }
                } catch (FilestackException $e) {
                  $path_data['path'] = $original_path;
                  $this->CommonModel->update_data($add_designer_work_file_id,'designer_work_file',$path_data);

                  $this->session->set_flashdata('error', 1);
                  $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                }
                
              }else{
                $path_data['path'] = $original_path;
                $this->CommonModel->update_data($add_designer_work_file_id,'designer_work_file',$path_data);
              }

            }

          }
        }

        // if (!empty($design_attachment_name)) {
        //   foreach ($design_attachment_name as $index => $value) {
        //     $path = 'uploads/orders/designer_working_file/'.$value;
        //     if (!empty($path)) {
        //       $design_attachment_details = array(
        //         'title' => 'order-'.$order_id,
        //         'entity_type' => 'order',
        //         'entity_id ' => $order_id,
        //         'path' => $path,
        //         'description' => $description[$index],
        //         'date_added' => date('Y-m-d H:i:s'),
        //         'added_by' => $this->aauth->get_user_id(),
        //       );
        //       $this->CommonModel->add_data($design_attachment_details,'designer_work_file');
        //     }
        //   }
        // }

        $data_notification = array(
          'entity_id' => $this->aauth->get_user_id(),
          'entity_type' => 'designer',
          'description' => "Designer has been uploaded the work file of Order $order_id",
          'date_added' => date('Y-m-d H:i:s'),
          'status' => 1
        );
        $this->CommonModel->add_data($data_notification,'notification');

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Successfully uploaded working files.');
        redirect('designer/order_details?id='.$order_id);
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to upload working files.');
        redirect('designer/order_details?id='.$order_id);
      }


    }
  }

  public function request_for_cancel(){
    $this->check_login();
    $data['request_list'] = $this->DesignerModel->get_request_for_cancel_list();
    $this->load->view('designer/order/request_for_cancel',$data);
  }

  public function manage_request_for_cancel(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // $order_id = $this->input->post('order_id');
      // $redirect_url = $this->input->post('redirect_url');
      // $reason = $this->input->post('reason');
      // $order_details = $this->CommonModel->get_order_details($order_id);
      // $request_for_cancel_data = array(
      //   'order_id'=> $order_id,
      //   'reason' => $reason,
      //   'date_added' => date('Y-m-d H:i:s'),
      //   'added_by' => $this->aauth->get_user_id(),
      //   'status' => 'pending',
      //   'request_to' => $order_details->assigned_by
      // );
      // $added = $this->CommonModel->add_data($request_for_cancel_data, 'designer_request_for_cancel');
      // if($added){
      //   $this->session->set_flashdata('info', 1);
      //   $this->session->set_flashdata('message',  'Request for cancellation  has been Successfully updated.');
      //   redirect("$redirect_url");
      // }else{
      //   $this->session->set_flashdata('error', 1);
      //   $this->session->set_flashdata('message',  'Failed to update request for cancellation.');
      //   redirect("$redirect_url");
      // }
      $designer_details = $this->DesignerModel->get_designer_details();
      $designer_id = (isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : '';
      $order_id = $this->input->post('order_id');
      $redirect_url = $this->input->post('redirect_url');
      $data_to_designer_id = $this->input->post('data_to_designer_id');
      $customer_user_id = $this->input->post('user_id');

      $description = $this->input->post('design_attachment_description');
      $attachment = $this->input->post('design_attachment');

      $reason = $this->input->post('reason');
      $order_details = $this->CommonModel->get_order_details($order_id);

      $request_for_cancel_data = array(
        'order_id'=> $order_id,
        'designer_id'=> $designer_id,
        'reason' => $reason,
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
        'status' => 'pending',
        'request_to' => $order_details->assigned_by
      );
      $added = $this->CommonModel->add_data($request_for_cancel_data, 'designer_request_for_cancel');

      if (!empty($_FILES['design_attachment']['name'])) {
        $this->load->library('upload');
        $files = $_FILES;
        $cpt = count($_FILES['design_attachment']['name']);

        for ($i = 0; $i < $cpt; ++$i) {
          $j = 0;
          $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
          if (!empty($filename)) {
            $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
            $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
            $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
            $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];
            $config = array(
              'upload_path' => './uploads/orders/designer_working_file',
              'upload_url' => base_url().'uploads/orders/designer_working_file',
              'allowed_types' => '*',
              'overwrite' => false,
                'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                // 'max_height' => '1024',
                // 'max_width' => '1024',
              );
            if (!is_dir('./uploads/orders/designer_working_file')) {
              mkdir('./uploads/orders/designer_working_file', 0777, true);
            }
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('design_attachment')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());
              redirect('designer/order_details?id='.$order_id);
            }
            $upload_name = $this->upload->data();
            $design_attachment_name[] = $upload_name['file_name'];
          }
        }

        if (!empty($design_attachment_name)) {
          foreach ($design_attachment_name as $index => $value) {
            $path = 'uploads/orders/designer_working_file/'.$value;
            if (!empty($path)) {
              $design_attachment_details = array(
                'title' => 'order-'.$order_id,
                'entity_type' => 'order',
                'entity_id ' => $order_id,
                'path' => $path,
                'description' => $description[$index],
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
              );
              $this->CommonModel->add_data($design_attachment_details,'designer_work_file');
            }
          }
        }

        
      }
      if($added){


        // $data_notification = array(
        //   'entity_id' => $this->aauth->get_user_id(),
        //   'entity_type' => 'designer',
        //   'description' => "Designer has been uploaded the work file of Order $order_id",
        //   'date_added' => date('Y-m-d H:i:s'),
        //   'status' => 1
        // );
        // $this->CommonModel->add_data($data_notification,'notification');

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Your cancellation request has been successfully sent.');
        redirect("$redirect_url");
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to send your request for cancellation.');
        redirect("$redirect_url");
      }

    }
  }

  public function messages(){
    $this->check_login();
    $user_id = $this->aauth->get_user_id();
    $data['read_notes'] = $this->CommonModel->get_user_order_notes('order',$user_id,1);
    $data['unread_notes'] = $this->CommonModel->get_user_order_notes('order',$user_id);
    $this->load->view('designer/messages',$data);
  }

  public function declined_order_list(){
    $this->check_login();
    $designer_details = $this->DesignerModel->get_designer_details();
    $designer_id = (isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : '';
    $update_designer_data = array(
      'show_declined_alert' => 0
    );
    $update = $this->CommonModel->update_data($designer_id, 'designers', $update_designer_data);
    $this->load->view('designer/order/declined_order_list');
  }

  public function update_designer_decline_alert(){
    $designer_details = $this->DesignerModel->get_designer_details();
    $designer_id = (isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : '';
    $data = array(
      'show_declined_alert' => 0,
    );
    if($designer_id){
      $update = $this->CommonModel->update_data($designer_id, 'designers', $data);
      echo json_encode(array('status'=>($update)?'1':'0'));
    }else{
      echo json_encode(array('status'=>'0'));
    }
  }

  public function withdraw_approval_designs(){
    $order_id = $this->input->post('order_id');
    $approval_design_id = $this->input->post('approval_design_id');
    $withdraw_reason = $this->input->post('withdraw_reason');
    $order_details = ($order_id) ? $this->CommonModel->get_order_details($order_id) : '';
    if(isset($order_details) && isset($order_details->stage_status) && (($order_details->stage_status == 'pending_for_printable_file') || ($order_details->stage_status == 'pending_for_design'))){
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message', "Failed to withdraw order approval design, all designs are Approved / Declined");
      redirect('designer/order_details?id='.$order_id);
    }else{
      if($order_id && $approval_design_id){
        $order_update_data = array(
          'approval_status' => "withdraw",
          'stage_status' => "pending_for_design",
          'date_withdraw' => date('Y-m-d H:i:s'),
          'withdraw_by' => $this->aauth->get_user_id()
        );
        $this->CommonModel->update_data($order_id,'orders',$order_update_data);

        $approval_design_data = array(
          'approval_status' => "withdraw",
          'verification_code' => "",
          'withdraw_reason' => $withdraw_reason,
          'date_withdraw' => date('Y-m-d H:i:s'),
          'withdraw_by' => $this->aauth->get_user_id()
        );
        $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

        $order_design_data = array(
          // 'reason' => $withdraw_reason,
          'withdraw_reason' => $withdraw_reason,
          'date' => date('Y-m-d H:i:s'),
          'approval_status' => 'withdraw',
        );
        $this->CommonModel->update_data_by_column_and_id('approval_design_id',$approval_design_id,'order_designs',$order_design_data);

        $order_history_data = array(
          'order_id'=> $order_id,
          'description' => "Order Design has been withdraw and moved to pending for design",
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1,
          'order_status' => "pending_for_design",
        );
        $this->CommonModel->add_data($order_history_data, 'order_history');
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message', "Order Designs has been withdraw successfully.");
        redirect('designer/order_details?id='.$order_id);
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', "Failed to withdraw order approval design.");
        redirect('designer/order_details?id='.$order_id);
      }
    }
    
  }

  public function requested_additional_file(){
    $this->check_login();
    $designer_details = $this->DesignerModel->get_designer_details();
    $designer_id = (isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : '';
    $data = array(
      'show_additional_final_file_alert' => 0,
    );
    if($designer_id){
      $update = $this->CommonModel->update_data($designer_id, 'designers', $data);
    }
    $data['requested_final_file_list'] = $this->DesignerModel->get_requested_additional_final_file_list();
    $this->load->view('designer/order/requested_additional_final_file',$data);
  }

  public function upload_additional_print_file(){
    $order_id = $this->input->post('order_id');
    $redirect_url = $this->input->post('redirect_url');
    $description = $this->input->post('design_attachment_description');
    $attachment = $this->input->post('design_attachment');
    $data_to_design_id = $this->input->post('data_to_design_id');
    $reupload = $this->input->post('reupload');
    $user_id = $this->input->post('user_id');

    $attachment_link = $this->input->post('design_attachment_link');

    $order_details = $this->CommonModel->get_order_details($order_id);
    $customer_datails = $this->CommonModel->get_customer_details_by_user_id($user_id);
      //echo "project = $project";
      //echo "need_approval = $need_approval";die();

    if (!empty($_FILES['design_attachment']['name'])) {
      $this->load->library('upload');
      $files = $_FILES;
      $cpt = count($_FILES['design_attachment']['name']);

      for ($i = 0; $i < $cpt; ++$i) {
        $j = 0;
        $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
        if (!empty($filename)) {
          $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
          $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
          $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
          $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

          $file_size = '';
          $file_size = $files['design_attachment']['size'][$i];
          $file_size_in_bytes = number_format($file_size / 1048576, 2);
          $extrachar = random_string('alnum', 5);

          $config = array(
            'upload_path' => './uploads/orders/additional_print',
            'upload_url' => base_url().'uploads/orders/additional_print',
            'allowed_types' => '*',
            'overwrite' => false,
              'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
              // 'max_height' => '1024',
              // 'max_width' => '1024',
            );
          if (!is_dir('./uploads/orders/additional_print')) {
            mkdir('./uploads/orders/additional_print', 0777, true);
          }
          $this->upload->initialize($config);
          if (!$this->upload->do_upload('design_attachment')) {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', $this->upload->display_errors());
            redirect('$redirect_url');
          }
          $upload_name = $this->upload->data();
          // $design_attachment_name[] = $upload_name['file_name'];
          $design_attachment_name = $upload_name['file_name'];

          $dropbox_path = 'printadors/uploads/orders/additional_print/'.$extrachar.$design_attachment_name;
          $original_path = 'uploads/orders/additional_print/'.$design_attachment_name;
          $title = ($this->input->post('title'))? $this->input->post('title') : '';
          if (!empty($original_path)) {
            $print_attachment_details = array(
              'order_id' => $order_id,
              'path' => $original_path,
              'description' => $description[$i],
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id()
            );
            $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'additional_final_file');

            if($file_size_in_bytes <= 150){
              try {
                  $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                  if($upload_to_dropbox){
                    $dropbox_data['is_dropbox_uploaded'] = 1;
                    $dropbox_data['path'] = $dropbox_path;
                    $this->CommonModel->update_data($add_print_design_file_id,'additional_final_file',$dropbox_data);
                  }
              } catch (FilestackException $e) {
                $path_data['path'] = $original_path;
                $this->CommonModel->update_data($add_print_design_file_id,'additional_final_file',$path_data);

                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
              }
              
            }else{
              $path_data['path'] = $original_path;
              $this->CommonModel->update_data($add_print_design_file_id,'additional_final_file',$path_data);
            }

          }

        }else{
          $print_attachment_details = array(
            'order_id' => $order_id,
            // 'path' => $original_path,
            'attachment_link' => $attachment_link[$i],
            'description' => $description[$i],
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id()
          );
          $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'additional_final_file');
        }
      }

      $additional_file_data = array(
        'status' => 1
      );
      $this->CommonModel->update_data_by_column_and_id('order_id',$order_id,'additional_file_request_data',$additional_file_data);
      $order_history_data = array(
        'order_id'=> $order_id,
        'description' => "Additional Printable(Final) file has been Uploaded",
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
        'status' => 1,
        'order_status' => "completed",
      );
      $this->CommonModel->add_data($order_history_data, 'order_history');
      
      $to = $customer_datails->email_id;
      $template_id = $this->aauth->get_system_var('additional_final_file_uploaded_intimation_mail');
      $admin_mail_id = $this->aauth->get_system_var('admin_email_id');

      $attr = array(
        "CNAME"=> $customer_datails->first_name,
        "ORDERID"=> $order_id,
        "ORDERNAME" => $order_details->order_name,
        "DATEADDED" => $order_details->date_added,
        "STATUS"=> 'Uploaded additional final file',
        "YEAR" => date('Y')
      );

      $this->aauth->send_transactional_mail($template_id, $to, $attr);


      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Additional printable(final) file has been uploaded successfully.');
      redirect("$redirect_url");
    }
    $this->session->set_flashdata('error', 1);
    $this->session->set_flashdata('message',  'Failed to upload addtional printable(final) file.');
    redirect("$redirect_url");

  }

  public function update_designer_additional_final_file_alert(){
    $designer_details = $this->DesignerModel->get_designer_details();
    $designer_id = (isset($designer_details->id) && !empty($designer_details->id)) ? $designer_details->id : '';
    $data = array(
      'show_additional_final_file_alert' => 0,
    );
    if($designer_id){
      $update = $this->CommonModel->update_data($designer_id, 'designers', $data);
      echo json_encode(array('status'=>($update)?'1':'0'));
    }else{
      echo json_encode(array('status'=>'0'));
    }
  }

  public function upload_temporary_print_file(){
    $order_id = $this->input->post('order_id');
    $redirect_url = $this->input->post('redirect_url');
    $description = $this->input->post('design_attachment_description');
    $attachment = $this->input->post('design_attachment');
    $approval_design_id = $this->input->post('approval_design_id');
    $user_id = $this->input->post('user_id');

    $attachment_link = $this->input->post('design_attachment_link');
    
    $order_details = $this->CommonModel->get_order_details($order_id);
    $customer_datails = $this->CommonModel->get_customer_details_by_user_id($user_id);
      //echo "project = $project";
      //echo "need_approval = $need_approval";die();

    if (!empty($_FILES['design_attachment']['name'])) {
      $this->load->library('upload');
      $files = $_FILES;
      $cpt = count($_FILES['design_attachment']['name']);

      for ($i = 0; $i < $cpt; ++$i) {
        $j = 0;
        $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
        if (!empty($filename)) {
          $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
          $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
          $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
          $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

          $file_size = '';
          $file_size = $files['design_attachment']['size'][$i];
          $file_size_in_bytes = number_format($file_size / 1048576, 2);
          $extrachar = random_string('alnum', 5);

          $config = array(
            'upload_path' => './uploads/orders/print',
            'upload_url' => base_url().'uploads/orders/print',
            'allowed_types' => '*',
            'overwrite' => false,
              'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
              // 'max_height' => '1024',
              // 'max_width' => '1024',
            );
          if (!is_dir('./uploads/orders/print')) {
            mkdir('./uploads/orders/print', 0777, true);
          }
          $this->upload->initialize($config);
          if (!$this->upload->do_upload('design_attachment')) {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', $this->upload->display_errors());
            redirect('$redirect_url');
          }
          $upload_name = $this->upload->data();
          // $design_attachment_name[] = $upload_name['file_name'];
          $design_attachment_name = $upload_name['file_name'];

          $dropbox_path = 'printadors/uploads/orders/print/'.$extrachar.$design_attachment_name;
          $original_path = 'uploads/orders/print/'.$design_attachment_name;
          $title = ($this->input->post('title'))? $this->input->post('title') : '';
          if (!empty($original_path)) {
            $print_attachment_details = array(
              'order_id' => $order_id,
              'approval_design_id' => $approval_design_id,
              'path' => $original_path,
              'description' => $description[$i],
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id()
            );
            $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'temp_print_design_file');

            if($file_size_in_bytes <= 150){
              try {
                  $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                  if($upload_to_dropbox){
                    $dropbox_data['is_dropbox_uploaded'] = 1;
                    $dropbox_data['path'] = $dropbox_path;
                    $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$dropbox_data);
                  }
              } catch (FilestackException $e) {
                $path_data['path'] = $original_path;
                $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$path_data);

                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
              }
              
            }else{
              $path_data['path'] = $original_path;
              $this->CommonModel->update_data($add_print_design_file_id,'temp_print_design_file',$path_data);
            }

          }

        }else{
          $print_attachment_details = array(
            'order_id' => $order_id,
            'approval_design_id' => $approval_design_id,
            // 'path' => $original_path,
            'attachment_link' => $attachment_link[$i],
            'description' => $description[$i],
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id()
          );
          $add_print_design_file_id = $this->CommonModel->add_data($print_attachment_details,'temp_print_design_file');
        }
      }


      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Successfully Uploaded Temporary Printable Designs.');
      redirect("$redirect_url");
    }
    $this->session->set_flashdata('error', 1);
    $this->session->set_flashdata('message',  'Failed to upload Temporary Printable Designs.');
    redirect("$redirect_url");


  }

  public function update_archived(){
      $order_id = $this->input->post('order_id');
      $message = 'The order became Archived';
      $data = array(
        'is_archived' => 1,
        'archived_date' => date('Y-m-d H:i:s'),
        'archived_by' => $this->aauth->get_user_id()
      );
      
      if($order_id){
        $updated = $this->CommonModel->update_data($order_id,'orders',$data);
        echo json_encode(array('data_id'=>$order_id,'message'=>($updated)?$message:'','status'=>($updated) ? '1':'0'));
      }else{
        echo json_encode(array('data_id'=>$order_id,'status'=>'0'));
      }
  }

  public function do_unarchived(){
      $order_id = $this->input->post('order_id');
      $message = 'The order will be moved back to the active orders list!';
      $data = array(
        'is_archived' => NUll,
      );
      
      if($order_id){
        $updated = $this->CommonModel->update_data($order_id,'orders',$data);
        echo json_encode(array('data_id'=>$order_id,'message'=>($updated)?$message:'','status'=>($updated) ? '1':'0'));
      }else{
        echo json_encode(array('data_id'=>$order_id,'status'=>'0'));
      }
  }

  public function archived_order_list()
  {
    $this->check_login();
    $data['archived_orders'] = $this->DesignerModel->archived_order_list();
    $this->load->view('designer/order/archived_order_list', $data);  
  }

}
