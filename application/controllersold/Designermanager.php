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

  public function dashboard(){
  	$this->check_login();
    $this->load->view('designermanager/dashboard');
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
}