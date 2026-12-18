<?php
class Designermanager extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->load->model('CommonModel');
    $this->load->model('DesignermanagerModel');
  }

  public function check_login(){
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_designermanager()) {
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
      $data['pending_for_assign_order'] = $this->DesignermanagerModel->get_pending_for_assign_for_dashboard();
      $data['completed_order'] = $this->DesignermanagerModel->get_completed_order_dashboard();
      $data['latest_order'] = $this->DesignermanagerModel->get_latest_order_dashboard();

      $data['total_orders'] = $this->DesignermanagerModel->get_total_order_dashboard();
      $data['pending_orders'] = $this->DesignermanagerModel->get_pending_order_dashboard();
      $data['pending_assign'] = $this->DesignermanagerModel->get_pending_for_assign_dashboard();
      $data['completed_count_orders'] = $this->DesignermanagerModel->get_completed_count_order_dashboard();

      $this->load->view('designermanager/dashboard',$data);
    }
  }

  public function settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $designermanager_id = $this->input->post('designermanager_id');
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
      $update = $this->CommonModel->update_data($designermanager_id, 'designer_managers', $update_designer_data);

      $update_address_data = array(
        'address1' => $address1,
        'address2' => $address2,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'entity_id' => $designermanager_id,
        'entity_type' => 'designer_manager',
        'zipcode' => $zipcode,
      );
      $this->CommonModel->update_data($address_id, 'addresses', $update_address_data);
      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Account settings Updated Successfully!');
        redirect('designermanager/settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Settings!');
        redirect('designermanager/settings');
      }

    }
    $data['designermanager_details'] = $this->DesignermanagerModel->get_designermanager_details();
    $this->load->view('designermanager/settings',$data);
  }
  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $user_id = $this->input->post('user_id');
      $designer_manager_id = $this->input->post('designer_manager_id');
      if($user_id && $password){
        $user_data = $this->aauth->get_user($user_id);
        $update = $this->aauth->update_user($user_id, 0, $password);
        $datau['password'] = $password;
        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);
        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Updated Successfully!');
          redirect('designermanager/settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Updated Password!');
          redirect('designermanager/settings');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Password!');
        redirect('designermanager/settings');
      }
    }
  }

  public function notification(){
    $this->check_login();
    $this->load->view('designermanager/notifications');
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
    redirect('designermanager/notification');
  }

  public function order_list(){
    $this->check_login();
    $data['designers'] = $this->DesignermanagerModel->get_designers();
    $this->load->view('designermanager/order/order_list',$data);
  }

  public function completed_order_list(){
    $this->check_login();
    $data['designers'] = $this->DesignermanagerModel->get_designers();
    $this->load->view('designermanager/order/completed_order_list',$data);
  }

  public function pending_for_assign(){
    $this->check_login();
    $this->load->view('designermanager/order/pending_for_assign');
  }

  public function rush_order(){
    $this->check_login();
    $data['designers'] = $this->DesignermanagerModel->get_designers();
    $this->load->view('designermanager/order/rush_order',$data);
  }

  public function order_details(){
    $this->check_login();
    $order_id = $this->input->get('id');
    $data['is_read'] = 1;
    $this->CommonModel->update_comments_read($order_id,$data);
    $data['order_details'] = $this->CommonModel->get_order_details($order_id);
    $data['designers'] = $this->DesignermanagerModel->get_designers();
    $data['designer_design_data'] = $this->CommonModel->get_designer_design_file($order_id);
    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
    $data['temp_printable_file'] =  ($order_id) ? $this->CommonModel->get_temp_printable_file($order_id) : '';
    $data['additional_printable_file'] =  ($order_id) ? $this->CommonModel->get_additional_printable_file($order_id) : '';
    $data['designer_work_file_data'] = $this->CommonModel->get_designer_work_file($order_id);
    $this->load->view('designermanager/order/order_details',$data);
  }

  public function manage_assign_designer(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $assign_comments = $this->input->post('assign_comments');
      $designer_id = $this->input->post('designer_id');
      $redirect_url = $this->input->post('redirect_url');

      $designer_details = $this->CommonModel->get_designer_details($designer_id);

      $order_details = $this->CommonModel->get_order_details($order_id);
      $dm_details = $this->DesignermanagerModel->get_designermanager_details();
      $user_id = $this->aauth->get_user_id();
      if(isset($order_details->assigned_by) && !empty($order_details->assigned_by)){
        if($order_details->assigned_by == $user_id){
          $update_assign_designer_data = array(
            'designer_id' => $designer_id,
            'designer_user_id' => ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''),
            'designer_name' => ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : '').' '.((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''),
            'assign_comments' => $assign_comments,
            'assigned_by' => $this->aauth->get_user_id(),
            'assign_date' => date('Y-m-d H:i:s'),
            'stage_status' => 'pending_for_design',
            'is_archived' => NULL
          );
          $updated = $this->CommonModel->update_data($order_id,'orders',$update_assign_designer_data);

          if($updated){

            $assign_to_notes_data = array(
              'assign_to' => $this->aauth->get_user_id()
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
              "CNAME" => $order_details->first_name,
              "ORDERNAME" => $order_details->order_name,
              "DUEDATE" => ((isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y", strtotime($order_details->due_date)) : ''),
              "DMNAME" => $dm_details->first_name
            );
            $this->aauth->send_transactional_mail($template_id, $to, $attr);

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata("message",  "Designer Assigned to order $order_id!");
            if($redirect_url){
              redirect("$redirect_url");
            }else{
              redirect('designermanager/pending_for_assign');
            }
            
          }else {
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Assign Designer!');
            if($redirect_url){
              redirect("$redirect_url");
            }else{
              redirect('designermanager/pending_for_assign');
            }
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  "Order $order_id is already assigned to designer by another manager!");
          if($redirect_url){
            redirect("$redirect_url");
          }else{
            redirect('designermanager/pending_for_assign');
          }
        }

      }else{

        $update_assign_designer_data = array(
          'designer_id' => $designer_id,
          'designer_user_id' => ((isset($designer_details->user_id) && !empty($designer_details->user_id)) ? $designer_details->user_id : ''),
          'designer_name' => ((isset($designer_details->first_name) && !empty($designer_details->first_name)) ? $designer_details->first_name : '').' '.((isset($designer_details->last_name) && !empty($designer_details->last_name)) ? $designer_details->last_name : ''),
          'assign_comments' => $assign_comments,
          'assigned_by' => $this->aauth->get_user_id(),
          'assign_date' => date('Y-m-d H:i:s'),
          'stage_status' => 'pending_for_design',
          'is_archived' => NULL
        );
        $updated = $this->CommonModel->update_data($order_id,'orders',$update_assign_designer_data);

        if($updated){

          $assign_to_notes_data = array(
            'assign_to' => $this->aauth->get_user_id()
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
            "CNAME" => $order_details->first_name,
            "ORDERNAME" => $order_details->order_name,
            "DUEDATE" => ((isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y", strtotime($order_details->due_date)) : ''),
            "DMNAME" => $dm_details->first_name
          );

          $this->aauth->send_transactional_mail($template_id, $to, $attr);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata("message",  "Designer Assigned to order $order_id!");
          redirect('designermanager/pending_for_assign');
        }else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Assign Designer!');
          redirect('designermanager/pending_for_assign');
        }

      }

      
    }
  }

  public function designers(){
    $this->check_login();
    $data['designers'] = $this->DesignermanagerModel->get_designers();
    $this->load->view('designermanager/designer/designer_list',$data);
  }

  public function designer_details(){
    $this->check_login();
    $designer_id = $this->input->get('id');
    $data['designer_details'] = $this->DesignermanagerModel->designer_details($designer_id);
    $data['latest_orders'] = $this->DesignermanagerModel->get_designer_latest_order($designer_id);
    $this->load->view('designermanager/designer/designer_details',$data);
  }

  public function calendar(){
    $this->check_login();
    $this->load->view('designermanager/calendar-new');
  }

  public function request_for_cancel(){
    $this->check_login();
    $data['pending_request_list'] = $this->DesignermanagerModel->get_pending_request_for_cancel_list();
    $data['completed_request_list'] = $this->DesignermanagerModel->get_completed_request_for_cancel_list();
    $this->load->view('designermanager/order/request_for_cancel',$data);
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

      $order_details = $this->CommonModel->get_order_details($order_id);
      $dm_details = $this->DesignermanagerModel->get_designermanager_details();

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
            'assigned_by' => $this->aauth->get_user_id(),
            'assign_date' => date('Y-m-d H:i:s'),
            // 'stage_status' => 'pending_for_design'
          );
          $updated = $this->CommonModel->update_data($order_id,'orders',$update_assign_designer_data);

          if($updated){

            $assign_to_notes_data = array(
              'assign_to' => $this->aauth->get_user_id()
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
              "CNAME" => $order_details->first_name,
              "ORDERNAME" => $order_details->order_name,
              "DUEDATE" => ((isset($order_details->due_date) && !empty($order_details->due_date)) ? date("m-d-Y", strtotime($order_details->due_date)) : ''),
              "DMNAME" => $dm_details->first_name
            );

            $this->aauth->send_transactional_mail($template_id, $to, $attr);

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata("message",  "Request for cancellation status  has been Successfully updated and Designer Assigned to order $order_id!");
            redirect('designermanager/request_for_cancel');
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to update status request for cancellation.');
            redirect("designermanager/request_for_cancel");
          }
        }
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata("message",  "Request for cancellation status  has been Successfully updated!");
        redirect('designermanager/request_for_cancel');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to update status request for cancellation.');
        redirect("designermanager/request_for_cancel");
      }
    }
  }

  public function messages(){
    $this->check_login();
    $user_id = $this->aauth->get_user_id();
    $data['read_notes'] = $this->CommonModel->get_user_order_notes('order',$user_id,1);
    $data['unread_notes'] = $this->CommonModel->get_user_order_notes('order',$user_id);
    $this->load->view('designermanager/messages',$data);
  }

  public function reviews(){
    $this->check_login();
    $this->load->view('designermanager/reviews/reviews');
  }

  public function move_to_pending_for_design(){
    $order_id = $this->input->post('order_id');
    $comments = $this->input->post('comments');
    $order_details = $this->CommonModel->get_order_details($order_id);
    $previous_stage = (isset($order_details->stage_status) && !empty($order_details->stage_status)) ? $order_details->stage_status : '';
    if(isset($order_details) && isset($order_details->stage_status) && !empty($order_details->stage_status) && ($order_details->stage_status == 'pending_for_printable_file')){
      $update_order_data = array(
        'stage_status' => 'pending_for_design',
        'is_archived' => NULL
        // 'moved_to_pending_for_design_date' => date('Y-m-d H:i:s'),
        // 'moved_to_pending_for_design_by' => $this->aauth->get_user_id(),
      );
      $updated = $this->CommonModel->update_data($order_id,'orders',$update_order_data);
      if($updated){

        $moved_to_pending_for_design_data = array(
          'order_id'=> $order_id,
          'customer_id' => (isset($order_details->customer_id) && !empty($order_details->customer_id)) ? $order_details->customer_id : '',
          'customer_user_id' => (isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $order_details->customer_user_id : '',
          'previous_stage' => $previous_stage,
          'comments' => $comments,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id()
        );
        $this->CommonModel->add_data($moved_to_pending_for_design_data, 'moved_to_pending_for_design_order_data');

        $order_history_data = array(
          'order_id'=> $order_id,
          'description' => "Design manager has moved the Order $order_id from pending from final file to pending for design",
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'status' => 1,
          'order_status' => "pending_for_design",
        );
        $this->CommonModel->add_data($order_history_data, 'order_history');
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata("message",  "Order $order_id has moved from pending from final file to pending for design");
        redirect('designermanager/order_list');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  "Failed to moved the Order $order_id from pending from final file to pending for design");
        redirect('designermanager/order_list');
      }
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  "Failed to moved the Order $order_id from pending from final file to pending for design");
      redirect('designermanager/order_list');
    }
  }
  public function requested_additional_file(){
    $this->check_login();
    $data['requested_final_file_list'] = $this->DesignermanagerModel->get_requested_additional_final_file_list();
    $this->load->view('designermanager/order/requested_additional_final_file',$data);
  }
  public function archived_order_list()
  {
    $this->check_login();
    $data['archived_orders'] = $this->DesignermanagerModel->archived_order_list();
    $this->load->view('designermanager/order/archived_order_list', $data);  
  }
}
