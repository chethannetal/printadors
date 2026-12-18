<?php
class Contractor extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->lang->load('aauth_lang', 'english');
	  $this->load->model('CommonModel');
	  $this->load->model('ContractorModel');

  }

  public function check_login()
  {
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_contractor()) {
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
    if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
      $data['is_admin_set_password'] = 1;
      $data['user_id'] = base64_encode($this->aauth->get_user_id());
			$this->load->view('reset_password',$data);
		}else{
      $data['contractor_details'] = $this->ContractorModel->get_contractor_by_user();
  		$this->load->view('contractor/dashboard',$data);
    }
	}

  public function settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $contractor_id = $this->input->post('contractor_id');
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

      $update_contractor_data = array(
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email' => $email,
        'phone' => $user_phone,
        'address1' => $address1,
        'address2' => $address2,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'zipcode' => $zipcode,
        'added_date' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
      );
      $update = $this->CommonModel->update_data($contractor_id, 'contractors', $update_contractor_data);

      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Account settings Updated Successfully!');
        redirect('contractor/settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Settings!');
        redirect('contractor/settings');
      }

    }
    $data['contractor_details'] = $this->ContractorModel->get_contractor_by_user();
    $this->load->view('contractor/settings',$data);
  }

  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $user_id = $this->input->post('user_id');
      if($user_id && $password){
        $user_data = $this->aauth->get_user($user_id);
        $update = $this->aauth->update_user($user_id, 0, $password);
        $datau['password'] = $password;
        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);
        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Updated Successfully!');
          redirect('contractor/settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Updated Password!');
          redirect('contractor/settings');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Password!');
        redirect('contractor/settings');
      }
    }
  }

  public function referral_list(){
		$this->check_login();
    $data['contractor_details'] = $this->ContractorModel->get_contractor_by_user();
		$this->load->view('contractor/referral_list',$data);
	}
	public function payment_list(){
		$this->check_login();
		$this->load->view('contractor/payment_list');
	}

  public function invite_friend()
	{
		$this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    	$phone_no =$this->input->post('country_phone');
    	$email = $this->input->post('email');

      $input = $this->input->post();
      // echo "<pre>";
      // print_r($input);
      // echo "</pre>";
      // die();

    	$contractor_details = $this->ContractorModel->get_contractor_by_user();
    	$invite_code = $this->generateRandomString(8);
    	$referrals_data = array(
        	'contractors_id' => $contractor_details->id,
        	'email' => $email,
        	'phone_no' => $phone_no,
        	'invite_code' => $contractor_details->referral_code,
        	// 'invite_code' => $invite_code,
        	'date_added' => date('Y-m-d H:i:s'),
        	'added_by' => $this->aauth->get_user_id(),
        	'status' => 1
      );

      // echo "<pre>";
      // print_r($referrals_data);
      // echo "</pre>";
      // die();
    	$invite_id = $this->ContractorModel->add_data($referrals_data,'referrals');
    	$data_notification = array(
      	'entity_id' => $this->aauth->get_user_id(),
      	'entity_type' => 'contractor',
      	'description' => "Contractor has invited the customer for register",
      	'date_added' => date('Y-m-d H:i:s'),
      	'status' => 1
	    );
	    $this->ContractorModel->add_data($data_notification,'notification');

	    $to = $email;
    	$template_id = $this->aauth->get_system_var('invite_mail');
      $end_date = date("m-d-Y", strtotime(" +2 months"));
    	$attr = array(
        // "CNAME"=> $contractor_details->first_name.' '.$contractor_details->last_name,
        "CNAME" => 'User',
        "CONTRACTORNAME"=> $contractor_details->first_name.' '.$contractor_details->last_name,
        "REFERRALCODE"=> $contractor_details->referral_code,
        "YEAR" => date('Y'),
        "EDATE" => $end_date,
        "RLINK" => base_url()."register?rcode=".$contractor_details->referral_code,
        // "EMAIL"=> $to,
        // "PASSWORD" => $password
    	);
    	$this->aauth->send_transactional_mail($template_id, $to, $attr);

    	if($invite_id){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Successfully Invited!');
        redirect('contractor/referral_list');
	    }else {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Invite!');
        redirect('contractor/referral_list');
	    }

    }
	}

  public function contractor_payment_details(){
    $contractor_invoice_id = $this->input->post('contractor_invoice_id');
    $payment_list = $this->ContractorModel->get_payments_list($contractor_invoice_id);
    $row=0;
    if ($payment_list) {
    	foreach($payment_list as $pl){
      	echo  "<tr><td>".  ++$row."</td>
            	<td>".$pl->total_amount."</td>
            	<td>".$pl->paid_amount."</td>
            	<td>".date("m-d-Y", strtotime($pl->date_added))."</td>
           	</tr>";
    	}
    }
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

  public function re_invite(){
    $contractor_details = $this->ContractorModel->get_contractor_by_user();
    $to = base64_decode($_GET['email']);
    $template_id = $this->aauth->get_system_var('invite_mail');
    $end_date = date("m-d-Y", strtotime(" +2 months"));
    $attr = array(
      // "CNAME"=> $contractor_details->first_name.' '.$contractor_details->last_name,
      "CNAME" => 'User',
      "CONTRACTORNAME"=> $contractor_details->first_name.' '.$contractor_details->last_name,
      "REFERRALCODE"=> $contractor_details->referral_code,
      "YEAR" => date('Y'),
      "EDATE" => $end_date,
      "RLINK" => base_url()."register?rcode=".$contractor_details->referral_code,
      // "EMAIL"=> $to,
      // "PASSWORD" => $password
    );
    $this->aauth->send_transactional_mail($template_id, $to, $attr);
    $this->session->set_flashdata('info', 1);
    $this->session->set_flashdata('message',  'Re-Invited Successfully!');
    redirect('contractor/referral_list');
  }
}
