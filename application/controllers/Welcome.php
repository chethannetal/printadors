<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public $config_vars;
	public function __construct()
	{
	  	parent::__construct();
    	$this->lang->load('aauth_lang', 'english');
	    $this->load->model('CommonModel');
	    $this->load->model('CustomerModel');

	    require_once('application/libraries/stripe-php/init.php');
	    if ($this->aauth->get_system_var('stripe_sandbox_mode')) {
	      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_test_secret_key');
	      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_test_publishable_key');
	    } else {
	      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_live_secret_key');
	      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_live_publishable_key');
	    }

	    if ($this->stripe_secret_key) {
	    	\Stripe\Stripe::setApiVersion('2020-03-02');
	        \Stripe\Stripe::setApiKey("$this->stripe_secret_key");
	    }

	}

	public function index()
	{
		$this->load->view('welcome_message');
	}

	public function testsendtwilio()
	{
		// if($can_send_sms){
		$phone = '+919535250352';
		$body_message = "Test Message";
          try{
              if($body_message){
                //comment send email for testing by chethan
                $send = $this->aauth->send_twilio_sms($phone, $body_message);
              }
            }

            catch (Exception $e){
              echo $e->getCode();

              if($e->getCode() == '21211'){
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
              }
              else{
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.");
              }
            }
        // }
	}
	public function fetch_country()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	    	$filters['search_param'] = $this->input->get('search_param');
	    }
	    $result = $this->CommonModel->fetch_country($filters);
	    echo json_encode(['data' => $result]);
  	}
  	public function fetch_state()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	      	$filters['search_param'] = $this->input->get('search_param');
	    }

	    if(!empty($this->input->get('parent_id'))){
	      	$parent_data = $this->db->select('id')->get_where('location', array('slug' => $this->input->get('parent_id')))->row();
	      	if(!empty($parent_data)){
	        	$filters['parent_id'] = $parent_data->id;
	      	}
	    }
	    if(!empty($this->input->get('parent_id'))){
	      	$result = $this->CommonModel->fetch_state($filters);
	      	echo json_encode(['data' => $result]);
	    }else{
	      	echo json_encode(['data' => $result]);
	    }
  	}

  	public function fetch_city()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	      	$filters['search_param'] = $this->input->get('search_param');
	    }

	    if(!empty($this->input->get('parent_id'))){
	      	$parent_data = $this->db->select('id')->get_where('location', array('slug' => $this->input->get('parent_id')))->row();
	      	if(!empty($parent_data)){
	       		$filters['parent_id'] = $parent_data  ->id;
	      	}
	    }

	    if(!empty($this->input->get('parent_id'))){
	      	$result = $this->CommonModel->fetch_city($filters);
	      	echo json_encode(['data' => $result]);
	    }else{
	      	echo json_encode(['data' => $result]);
	    }
  	}
  	public function check_current_password()
  	{
	    $pass = $_POST['password'];
	    $value = $this->session->userdata();
	    $user_id = $value['id'];
	    $query = $this->db->select('pass');
	    $query = $this->db->where('id', $user_id);
	    $query = $this->db->where('banned', 0);
	    $query = $this->db->from('aauth_users');

	    $query = $this->db->get();
	    $row = $query->row();

	    $password = ($this->aauth->config_vars['use_password_hash'] ? $pass : $this->aauth->hash_password($pass, $user_id));
	    if ($query->num_rows() != 0 && $this->aauth->verify_password($password, $row->pass)) {
	        echo json_encode(array('status'=>'1'));
	    } else {
	        echo json_encode(array('status'=>'0'));
	    }
  	}
  	public function download_imported_data() {
	  	//load the download helper
		$this->load->helper('download');
	  	// $user_id=$value['id'];
		$file_name =$_GET['name'];
		$file_path = base64_decode($_GET['file']);
	  	//  $_GET['name'];
	  	// $file_download = base_url().'uploads/orders/'.$file_name;
		$file_download = base_url().$file_path;
		$data = file_get_contents($file_download);
		$name = $file_name;

		force_download($name, $data);
	}

	public function do_notification_action(){
	    $action = $this->input->post('action');

	    $notification_id = $this->input->post('notification_id');
	    if($notification_id){
	      	if($action == 'read'){
		        $data['is_read'] =1;
		        $this->CommonModel->update_data($notification_id,'notification',$data);
	      	}
	      	if($action == 'unread'){
		        $data['is_read'] =0;
		        $this->CommonModel->update_data($notification_id,'notification',$data);
	      	}
	      	if($action == 'starred'){
		        $data['is_starred'] =1;
		        $this->CommonModel->update_data($notification_id,'notification',$data);
	      	}
	      	if($action == 'unstarred'){
		        $data['is_starred'] =0;
		        $this->CommonModel->update_data($notification_id,'notification',$data);
	      	}
	      	if($action == 'delete'){
		        // $data['is_read'] =1;
		        $this->CommonModel->delete_data($notification_id,'notification');
	      	}
	    }

	    if($notification_id && $action){
	      echo json_encode(array('status'=>'1'));
	    }else{
	      echo json_encode(array('status'=>'0'));
	    }
  	}

  	public function fetch_category()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	    	$filters['search_param'] = $this->input->get('search_param');
	    }
	    $result = $this->CommonModel->fetch_category($filters);
	    echo json_encode(['data' => $result]);
  	}
  	public function fetch_sub_category()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	      	$filters['search_param'] = $this->input->get('search_param');
	    }

	    if($this->input->get('category_id')){
	      	$filters['category_id'] = $this->input->get('category_id');
	    }

	    // if(!empty($this->input->get('category_id'))){
	    //   	$parent_data = $this->db->select('id')->get_where('psub_category', array('category_id' => $this->input->get('category_id')))->row();
	    //   	if(!empty($parent_data)){
	    //     	$filters['category_id'] = $parent_data->id;
	    //   	}
	    // }
	    if(!empty($this->input->get('category_id'))){
	      	$result = $this->CommonModel->fetch_sub_category($filters);
	      	echo json_encode(['data' => $result]);
	    }else{
	      	echo json_encode(['data' => $result]);
	    }
  	}

  	public function fetch_medium()
  	{
	    $filters = [];
	    if($this->input->get('search_param')){
	    	$filters['search_param'] = $this->input->get('search_param');
	    }
	    $result = $this->CommonModel->fetch_medium($filters);
	    echo json_encode(['data' => $result]);
  	}

  	public function share_printable_file(){
	  	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	  		$path = $this->input->post('download_path');
	  		$email= $this->input->post('email');
	  		$redirect_url = $this->input->post('redirect_url');
	  		$order_id = $this->input->post('order_id');
	  		$message = $this->input->post('message');
	  		if($path && $email){
	  			$template_id = $this->aauth->get_system_var('share_printable_file_mail');
	  			$customer_data = $this->CommonModel->get_customer_details();
	  			$user_data = $this->aauth->get_user();
	  			$order_data = $this->CommonModel->get_order_details($order_id);
	  			$attr = array(
	  				'NAME' => "User",
				  	// 'CNAME' => $customer_data->first_name,
				  	// 'CEMAIL' => $customer_data->email_id,
				  	'CNAME' => $user_data->fname,
				  	'CEMAIL' => $user_data->email,
				  	'ORDERNAME' => $order_data->order_name,
				  	// "STORELOGOONE"=> (isset($store_data->logo) && !empty($store_data->logo)) ? "<img src='".base_url().$store_data->logo."' width='100'>"  : "<img src='".base_url().'assets/frontend/images/logo.png'.">",
				  	'SHARELINK' => $path,
				  	"EMAIL"=> $email,
				  	'MESSAGE' => $message,
				  	'YEAR' => date('Y')
					);

					$send_mail = $this->aauth->send_transactional_mail($template_id, $email, $attr);
					$this->session->set_flashdata('info', 1);
	        $this->session->set_flashdata('message',  'Successfully shared the Printable File!');
	  		}else{
	  			$this->session->set_flashdata('error', 1);
	        $this->session->set_flashdata('message',  'Failed to share the Printable File!');
	  		}
	  		redirect("$redirect_url");
	  	}
		}

	public function get_price_by_subcat_id(){
		$sub_cat_id = $this->input->post('sub_cat_id');
	    $category_details = $this->CommonModel->get_sub_category_details($sub_cat_id);
	    if($category_details){
	    	echo json_encode($category_details);
	    }else{
	    	$data['price'] = 0;
	    	echo json_encode($data);
	    }
	}

	public function get_order_details_for_invoices(){
		$order_id = $this->input->post('order_id');
    	$order_details = '';
    	if($order_id){
    		$selected_order_id = (isset($order_id) && !empty($order_id)) ? (explode(', ', $order_id)) : '';
        	foreach ($selected_order_id as $key => $value) {
          		if(isset($value) && !empty($value)){

		          		// $medium_name_list .= $this->UserModel->get_data_by_slug($value).(($i == $len - 1) ? '' : ', ');
		          		$order_data = $this->CommonModel->get_order_id_name($value);
					    // $order_details .= '<ul class="list-inline mb-0">';
              //              $order_details .= '<li class="list-inline-item"> <span class="fw-medium">'.$order_data->id.' - '.$order_data->order_name.'</span></li>';
              //           $order_details .='</ul>';
							$order_details .= '<li>'.$order_data->id.' - '.$order_data->order_name.'</li>';

          		}
        	}
    		$orders = ($order_details) ? $order_details : 'No Order';
    	}
      	echo $order_details;
	}

	public function get_view_ajax(){
		$data['stripe_secret_key'] = $this->stripe_secret_key;
		$data['stripe_publishable_key'] = $_POST['stripe_publishable_key'];
  	$data['email'] = $_POST['email'];
  	$data['no_of_designer'] = $_POST['no_of_designer'];
  	$data['coupon_code'] = $_POST['coupon_code'];
  	// Signup plan choice, kept when the step reloads (designers / coupon).
  	$data['plan_type'] = ($this->input->post('plan_type') === 'shopify') ? 'shopify' : 'application';
  	$data['billing'] = ($this->input->post('billing') === 'annual') ? 'annual' : 'monthly';
    $response = $this->load->view('stripe_payment_data_new',$data,TRUE);
    echo $response;
	}

	public function get_price_ajax(){
		// $data['stripe_publishable_key'] = $_POST['stripe_publishable_key'];
	 //  	$data['email'] = $_POST['email'];
		$customer_details = $this->CustomerModel->get_customer_details();
        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed)){ 
            $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
            $data['subscription'] = $subscription;
        }
        $data['customer_details'] = $customer_details;
        
	  	$data['no_of_designer'] = $_POST['no_of_designer'];
	    $response = $this->load->view('frontend/get_price_ajax',$data,TRUE);
	    echo $response;
	}

	public function send_mail_verification_code(){
	    // $string = 'abcdefghijkmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
	    $string = '0123456789';
	    $string_shuffled = str_shuffle($string);
	    $verification_code = substr($string_shuffled, 1, 8);

	    $email = $this->input->post('email');
	    $first_name = $this->input->post('first_name');
	    $this->load->library('email');
	    if($email){
	    	$data['email'] = $email;
	    	$data['otp_code'] = $verification_code;
		    $data['date_sent'] = date('Y-m-d H:i:s');
		    $data['verified_status'] = 0;
	    	// $config = array();
	    	// $config['protocol'] = 'smtp';
	    	// $config['smtp_host'] = 'ssl://smtp.zoho.in';
	    	// $config['smtp_user'] = 'noreply@printafill.com';
	    	// $config['smtp_pass'] = 'Printafillpass@123#';
	    	// $config['smtp_port'] = 465;
	    	// $this->email->initialize($config);
	    	// $this->email->set_newline("\r\n");

	    	// $message = "Dear User,\r\n";
		    // $message .= "\r\nPlease find below a verification code to verify your email id.\r\n";
		    // $message .= "\r\n$verification_code";

		    // $this->email->from('noreply@printafill.com', 'Printador');
		    // $this->email->to($email);
		    // $this->email->subject('Printador - Email Verification Email!');
		    // $this->email->message($message);

		    $template_id = $this->aauth->get_system_var('verification_mail');
		    $attr = array(
          "NAME"=>$first_name,
          "OTP"=> $verification_code,
          "YEAR" => date('Y')
        );
        $mail_sent = $this->aauth->send_transactional_mail($template_id, $email, $attr);

        $add_otp = $this->CommonModel->add_data($data,'otp');
		    echo json_encode([
					'type' => 'success',
					'otp' => $verification_code,
					'message' => 'Verification code has been Sent to your email id.',
					'otp_id'=>$add_otp,
				]);

		    // if($this->email->send()){
        // if($mail_sent){
		    // 	$add_otp = $this->CommonModel->add_data($data,'otp');
	      // 	echo json_encode([
				// 		'type' => 'success',
				// 		'otp' => $verification_code,
				// 		'message' => 'Verification code has been Sent to your email id.',
				// 		'otp_id'=>$add_otp,
				// 	]);
		    // }else{
		    // 	echo json_encode([
				// 	 	'type' => 'failure',
				// 	 	'otp' => '',
				// 	 	'message' => 'Failed to send verification code.'
				// 	]);
		    // }
	    }else{
	    	echo json_encode([
			 	'type' => 'failure',
			 	'otp' => '',
			 	'message' => 'Failed to send verification code.'
			]);
	    }
	}

	public function manage_notes(){
	    // $assign_person_list = $this->input->post('assign_person');
	    // $assign_person = implode(', ', $assign_person_list);
	    $edit_note_id = $this->input->post('edit_note_id');
	    $order_id = $this->input->post('order_id');
	    $notes = $this->input->post('notes');
	    $redirect_url = $this->input->post('redirect_url');
	    $order_user_id = $this->input->post('order_user_id');
	    $assign_person = $this->input->post('assign_person');
	    $added_by_type = $this->input->post('added_by_type');
	    $add_attchment = $this->input->post('add_attchment');

	    if($edit_note_id){
	      if($order_id){
	        $order_notes = array(
	          // 'store_id' => $this->aauth->get_user_id(),
	          'user_id' => $order_user_id,
	          'entity_id' => $order_id,
	          'entity_type' => 'order',
	          'assign_to' => $assign_person,
	          'notes' => $notes,
	          'date_added' => date('Y-m-d H:i:s'),
	          'added_by' => $this->aauth->get_user_id(),
	          'added_by_entity_type' => $added_by_type
	      );
	      $update_note = $this->CommonModel->update_data($edit_note_id,'notes',$order_notes);
	        if($update_note){
	          $this->session->set_flashdata('info', 1);
	          $this->session->set_flashdata('message', 'Notes Succesffully Updated.');
	          if($redirect_url){
	            redirect("$redirect_url");
	          }

	        }else{
	          $this->session->set_flashdata('error', 1);
	          $this->session->set_flashdata('message', 'Failed to Update Notes.');
	          if($redirect_url){
	            redirect("$redirect_url");
	          }
	        }

	      }else{
	        $this->session->set_flashdata('error', 1);
	        $this->session->set_flashdata('message', 'Failed to Update Notes.');
	        if($redirect_url){
	          redirect("$redirect_url");
	        }
	      }
	    }else{
	      if($order_id){
	        $order_notes = array(
	              'user_id' => $order_user_id,
	              'entity_id' => $order_id,
	              'entity_type' => 'order',
	              'assign_to' => $assign_person,
	              'notes' => $notes,
	              'date_added' => date('Y-m-d H:i:s'),
	              'added_by' => $this->aauth->get_user_id(),
	              'added_by_entity_type' => $added_by_type
	            );
	        $add_note = $this->CommonModel->add_data($order_notes, 'notes');
	        if($add_note){

	        	if($add_attchment){

	        		$this->load->library('upload');
            	$files = $_FILES;
            	$cpt = count($_FILES['attach_file']['name']);

		        	for ($i = 0; $i < $cpt; ++$i) {
	              $j = 0;
	              $filename = $_FILES['attach_file']['name'] = $files['attach_file']['name'][$i];
	              if (!empty($filename)) {
	                $_FILES['attach_file']['type'] = $files['attach_file']['type'][$i];
	                $_FILES['attach_file']['tmp_name'] = $files['attach_file']['tmp_name'][$i];
	                $_FILES['attach_file']['error'] = $files['attach_file']['error'][$i];
	                $_FILES['attach_file']['size'] = $files['attach_file']['size'][$i];
	                $config = array(
	                  'upload_path' => './uploads/orders/notes_attachments',
	                  'upload_url' => base_url().'uploads/orders/notes_attachments',
	                  'allowed_types' => '*',
	                  'overwrite' => false,
	                    'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
	                    // 'max_height' => '1024',
	                    // 'max_width' => '1024',
	                  );
	                if (!is_dir('./uploads/orders/notes_attachments')) {
	                  mkdir('./uploads/orders/notes_attachments', 0777, true);
	                }
	                $this->upload->initialize($config);
	                if (!$this->upload->do_upload('attach_file')) {
	                  $this->session->set_flashdata('error', 1);
	                  $this->session->set_flashdata('message', $this->upload->display_errors());
	                  redirect("$redirect_url");
	                }
	                $upload_name = $this->upload->data();
	                $design_attachment_name[] = $upload_name['file_name'];
	                $path = 'uploads/orders/notes_attachments/'.$upload_name['file_name'];
	                $title = ($this->input->post('title'))? $this->input->post('title') : '';
	                if (!empty($path)) {
	                  $notes_attachment_details = array(
	                    'entity_type' => 'notes',
	                    'entity_id ' => $add_note,
	                    'path' => $path,
	                    'date_added' => date('Y-m-d H:i:s'),
	                  );
	                  $this->CommonModel->add_data($notes_attachment_details,'attachments');
	                }
	              }
	            }
	          }

	          if($added_by_type == 'customer'){
	          	$customer_details = $this->CommonModel->get_customer_details_by_user_id($order_user_id);
	          	$customer_name = ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '');
				      $body_message = "Customer $customer_name has added notes to order (#$order_id).";
				      $manju_phone = '+918884023456';
				      try{
				        if($body_message){
				          //comment send email for testing by chethan
				          $send = $this->aauth->send_twilio_sms($manju_phone, $body_message);
				        }
				      }

				      catch (Exception $e){
				        echo $e->getCode();

				        if($e->getCode() == '21211'){
				          $this->session->set_flashdata('error', 1);
				          $this->session->set_flashdata('message',  "Failed to send a message.The number $manju_phone is not a valid phone number.");
				        }
				        else{
				          $this->session->set_flashdata('error', 1);
				          $this->session->set_flashdata('message',  "Failed to send a message.");
				        }
				      }
	          }

	          $this->session->set_flashdata('info', 1);
	          $this->session->set_flashdata('message', 'Notes Added Successfully.');
	          if($redirect_url){
	            redirect("$redirect_url");
	          }

	        }else{
	          $this->session->set_flashdata('error', 1);
	          $this->session->set_flashdata('message', 'Failed to Add Notes.');
	          if($redirect_url){
	            redirect("$redirect_url");
	          }
	        }

	      }else{
	        $this->session->set_flashdata('error', 1);
	        $this->session->set_flashdata('message', 'Failed to Add Notes.');
	        if($redirect_url){
	          redirect("$redirect_url");
	        }
	      }
	    }

  	}

  	public function get_user_entity_types($email=FALSE){
	  	$email = $this->input->post('email');
      	$this->db->select('ag.id as group_id,ag.name as group_name,ag.definition as group_definition,ag.abbrevation as group_abbrevation,au.*');
      	$this->db->from('aauth_users as au');
      	$this->db->join('aauth_user_to_group as autg','au.id = autg.user_id');
      	$this->db->join('aauth_groups as ag','autg.group_id = ag.id');
      	$this->db->where('au.email',$email);
      	$query = $this->db->get();
      	$res = $query->result();
      	$output = '<option value="">Select Entity Type</option>';
      	foreach($res as $row){
  	   		$store_data = '';
  	   		$store_data = ($row->stores_id) ? $this->UserModel->get_store_details_by_userid($row->stores_id) : '';
       		$output .= '<option value="'.$row->username.'">'.$row->group_name.(($row->group_definition == 'customer') ? ((isset($store_data->store_name) && !empty($store_data->store_name)) ? ' ('.$store_data->store_name. '-'.$store_data->subdomain.')' : '') : '').'</option>';
      	}
      	if($res && $output){
        	echo $output;
      	} else{
        	// $output1 = '<option value="">No Data Found. Please check your email.</option>';
        	$output1 = 'none';
        	echo $output1;
      	}
    }

    public function reset_password(){
    	if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    		$password = $this->input->post('password');
      		$repassword = $this->input->post('repassword');
      		$users_id = $this->input->post('user_id');
      		$changed = $this->aauth->update_user($users_id, false, $password, false);
      		if($changed){
        		$this->session->set_flashdata('info', 1);
        		$this->session->set_flashdata('message',  'Password Successfully Updated!');
        		redirect('login');
      		} else {
        		$this->session->set_flashdata('error', 1);
        		$this->session->set_flashdata('message',  'Password Failed to Update!');
        		redirect('login');
      		}
    	}
	}

	public function approveDesign($order_id, $verification_code=FALSE,$approval_design_id=FALSE){
	    $query = $this->db->where('id', $approval_design_id);
	    $query = $this->db->where('order_id', $order_id);
	    if($verification_code){
	      	$query = $this->db->where('verification_code', $verification_code);
	    }
	    $query = $this->db->get('approval_design');

	    $data['order_id'] = $order_id;
	    $order_data = $this->CommonModel->get_order_details($order_id);
	    $data['order_details'] = $order_data;
	    $data['customer_details'] = $this->CommonModel->get_customer_details_by_user_id($order_data->customer_user_id);
	    $data['designer_design_data'] = $this->CommonModel->get_designer_design_file($order_id);
	    $data['order_design_data'] = ($order_id) ? $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order') : '';
	    $data['approval_design_id'] = $approval_design_id;

	    if ($this->aauth->is_loggedin()) {
            $customer = $this->aauth->is_customer();
            if($customer){
            	redirect("customer/approveDesign/$order_id/$verification_code/$approval_design_id");
            }else{
            	$this->load->view('approval_design', $data);
            }
        }else{
	    	$this->load->view('approval_design', $data);
        }
  	}

  	public function approve_decline_order_design(){
	    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	      	$action = $this->input->post('action');

	      	$order_id = $this->input->post('order_id');
	      	$orderdesignid = $this->input->post('orderdesignid');
	      	$approval_design_id = $this->input->post('approval_design_id');
	      	$decline_design_description = $this->input->post('decline_design_description');

	      	$order_design_id = $this->input->post('order_design_id');
	      	$customer_signature = $this->input->post('customer_signature');


	      	$description = $this->input->post('design_attachment_description');
	      	$attachment = $this->input->post('design_attachment');

	      	$approve_design_description = $this->input->post('approve_design_description');

	      	$order_data = $this->CommonModel->get_order_details($order_id);
	      	$approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
		      if(isset($approval_design_details) && isset($approval_design_details->approval_status) && !empty($approval_design_details->approval_status) && ($approval_design_details->approval_status == 'withdraw')){
		        $this->session->set_flashdata('error', 1);
		        $this->session->set_flashdata('message', "Failed to Approve / Decline the order design. The order has already been withdrawn.");
		        if($this->aauth->is_loggedin()){
		          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		        }else{
		          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
		        }
		      }else{

		      	if($action == 'decline'){
		        	// echo "decline";die();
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
		              			$file_size_in_bytes[] = number_format($file_size / 1048576, 2);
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
					                redirect("approveDesign/$order_id/0/$approval_design_id");
		              			}
		              			$upload_name = $this->upload->data();
		              			$design_attachment_name[] = $upload_name['file_name'];
		            		}
		          		} // for loop end

		          		$order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order') : '';

		          		$order_design_update_data = array(
		                	'type' => "old"
		              	);
		          		$this->CommonModel->update_data($orderdesignid,'order_designs',$order_design_update_data);

		          		$order_customer_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order_designs') : '';
		          		$order_customer_design_count= '';
		          		if($order_customer_design_count_data){
		            		$order_customer_design_count = (isset($order_customer_design_count_data->design_count) && !empty($order_customer_design_count_data->design_count)) ? ($order_customer_design_count_data->design_count + 1) : 0;
		          		}

		          		$order_customer_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order_customer_design') : '';
		          		if($order_customer_design_data){
		            		foreach ($order_customer_design_data as $key => $order_customer_design) {
		              			$order_customer_design_id = $order_customer_design->id;
		              			$order_customer_design_update_data = array(
		                			'type' => "old",
					                'approval_status' =>"Declined",
					                'date' => date('Y-m-d H:i:s')
		              			);
		              			$this->CommonModel->update_data($orderdesignid,'order_designs',$order_customer_design_update_data);
		            		}
		          		}

		          		if (!empty($design_attachment_name)) {
		            		foreach ($design_attachment_name as $index => $value) {
		              			// $path = 'uploads/orders/designs/'.$value;
				              	$dropbox_path = 'uploads/orders/designs/'.$extrachar.$value;
				              	$original_path = 'uploads/orders/designs/'.$value;
				              	$title = ($this->input->post('title'))? $this->input->post('title') : '';
				              	if (!empty($original_path)) {
		                			$design_attachment_details = array(
		                  				'title' => 'order-'.$order_id,
					                  	// 'entity_type' => 'order_customer_design',
					                  	'entity_id ' => $order_id,
					                  	'declined_path' => $original_path,//$path,
					                  	// 'declined_description' => $description[$index],
					                  	'reason' => $decline_design_description,
					                  	'date' => date('Y-m-d H:i:s'),
					                  	'approval_status' => 'Declined',
					                  	'type' => 'new',
					                  	'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
					                  	'approval_design_id' => $approval_design_id,
					                  	'customer_signature' => $customer_signature
					                );
		                			// $this->UserModel->add_data($design_attachment_details,'order_designs');
					                // $this->UserModel->update_order_design($orderdesignid,$design_attachment_details);
					                $this->CommonModel->update_data($orderdesignid,'order_designs',$design_attachment_details);

		                			if($file_size_in_bytes[$index] <= 150){
		                  				try {
		                  					    $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
		                  					    if($upload_to_dropbox){
		                  						      $dropbox_data['is_dropbox_uploaded'] = 1;
		                  						      $dropbox_data['declined_path'] = $dropbox_path;
		                  						      $this->CommonModel->update_data($orderdesignid,'order_designs',$dropbox_data);
		                  					    }
		                  				} catch (FilestackException $e) {
		                  					  $path_data['declined_path'] = $original_path;
		                  					  $this->CommonModel->update_data($orderdesignid,'order_designs',$path_data);

		                  					  $this->session->set_flashdata('error', 1);
		                  					  $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
		                  				}

		                			}
		              			}
		            		}
		          		}else{
				            $design_attachment_details = array(
				              	'title' => 'order-'.$order_id,
				              	// 'entity_type' => 'order_customer_design',
				              	'entity_id ' => $order_id,
				             	'reason' => $decline_design_description,
				              	'date' => date('Y-m-d H:i:s'),
				              	'approval_status' => 'Declined',
				              	'type' => 'new',
				              	'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
				              	'approval_design_id' => $approval_design_id,
				              	'customer_signature' => $customer_signature
				            );
				            $this->CommonModel->update_data($orderdesignid,'order_designs',$design_attachment_details);
		          		}

		        	} // end of if files !empty($_FILES['design_attachment']['name'])

		        	if($order_id && $approval_design_id){
			          	$order_customer_description_data = array(
				            'title' => 'order-'.$order_id,
				            'entity_type' => 'order_customer_description',
				            'entity_id ' => $order_id,
				            'description' => $decline_design_description,
				            'approval_design_id' => $approval_design_id,
				            'order_design_id' => ($order_design_id) ? $order_design_id : $orderdesignid
			          	);
			          	$order_customer_description_id = $this->CommonModel->add_data($order_customer_description_data, 'order_customer_description');


			          	$approved_order_data = array(
				            'approval_status' =>"declined",
				            'date' => date('Y-m-d H:i:s'),
				            'reason' => $decline_design_description,
				            'customer_signature' => $customer_signature
			          	);
		          		$this->CommonModel->update_data($orderdesignid,'order_designs',$approved_order_data);

		          		//start of check and update orders and approval_design tables approval status based on all designs status

		          		$order_designs_by_approval_design_id = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order'); //get order designs by approval design id
		          		if($order_designs_by_approval_design_id){
		            		foreach ($order_designs_by_approval_design_id as $key => $value) {
		              			if($value->id == $orderdesignid){
		                			continue;
		              			}
		              			// echo "order design id = $value->id <br>";
		              			$order_designs_status[] = $value->approval_status; //get designs except current one
		            		}
		          		}
		          		if(isset($order_designs_status) && !empty($order_designs_status)){ // if more than one designs of order
		            		if(in_array('Pending', $order_designs_status) || in_array('pending', $order_designs_status)){
		            		}elseif (in_array('Approved', $order_designs_status) || in_array('approved', $order_designs_status)) {
		              			$get_order_pending_designs = $this->CommonModel->get_order_designs_by_status($approval_design_id,'order');
		              			if(empty($get_order_pending_designs)){
					                $order_update_data = array(
					                  	'approval_status' => "declined",
					                  	'stage_status' => "pending_for_design",
					                                      // 'customer_description' => $decline_design_description,
					                  	'date_declined' => date('Y-m-d H:i:s'),
					                  	'is_archived' => NULL
					                );
					                $this->CommonModel->update_data($order_id,'orders',$order_update_data);

					                $approval_design_data = array(
					                  	'approval_status' => "declined",
					                  	'verification_code' => "",
					                  	'date_declined' => date('Y-m-d H:i:s')
					                );
		                			$this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

		                			$declined_alert_data = array(
											      'show_declined_alert' => 1,
											    );
											    $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);

					                $order_history_data = array(
					                  	'order_id'=> $order_id,
					                  	'description' => "Order Design has been Declined and moved to pending for design",
					                  	'date_added' => date('Y-m-d H:i:s'),
					                  	'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
					                  	'status' => 1,
					                  	'order_status' => "pending_for_design",
					                );
					                $this->CommonModel->add_data($order_history_data, 'order_history');

					                $order_data = $this->CommonModel->get_order_details($order_id);

					                //Comment start 8-9-2023

					                $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
						            $template_id = $this->aauth->get_system_var('design_status_mail');
						            $attr = array(
						              "DNAME"=> $designer_data->first_name,
				                  "CNAME" => $order_data->first_name,
				                  "ORDERNAME" => $order_data->order_name,
				                  "DSTATUS"=> 'Declined',
				                  "ORDERID" => $order_id,
				                  "YEAR" => date('Y')
						            );
						            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

						            $to_mail = $this->aauth->get_system_var('admin_email_id');
						            $template_id = $this->aauth->get_system_var('design_status_mail');
						            $attr = array(
						              "DNAME"=> 'Admin',
				                  "CNAME" => $order_data->first_name,
				                  "ORDERNAME" => $order_data->order_name,
				                  "DSTATUS"=> 'Declined',
				                  "ORDERID" => $order_id,
				                  "YEAR" => date('Y')
						            );
						            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

					                // $get_notification_settings_data = $this->CommonModel->get_notification_settings_data('design_approve_decline');
					                // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->CommonModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
					                // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
					                $body_message = "Order ($order_id) designs has got Declined.";
					                if($can_send_sms){
					                  try{
					                      if($body_message){
					                        //comment send email for testing by chethan
					                        $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
					                      }
					                    }

					                    catch (Exception $e){
					                      echo $e->getCode();

					                      if($e->getCode() == '21211'){
					                        $this->session->set_flashdata('error', 1);
					                        $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
					                      }
					                      else{
					                        $this->session->set_flashdata('error', 1);
					                        $this->session->set_flashdata('message',  "Failed to send a message.");
					                      }
					                    }
					                }

					                //Comment end 8-9-2023
		              			}
		            		}else{
		              			$order_update_data = array(
					                'approval_status' => "declined",
					                'stage_status' => "pending_for_design",
					                                    // 'customer_description' => $decline_design_description,
					                'date_declined' => date('Y-m-d H:i:s'),
					                'is_archived' => NULL
					            );
		              			$this->CommonModel->update_data($order_id,'orders',$order_update_data);

				              	$approval_design_data = array(
					                'approval_status' => "declined",
					                'verification_code' => "",
					                'date_declined' => date('Y-m-d H:i:s')
				              	);
				              	$this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

				              	$declined_alert_data = array(
										      'show_declined_alert' => 1,
										    );
										    $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);

				              	$order_history_data = array(
					                'order_id'=> $order_id,
					                'description' => "Order Design has been Declined and moved to pending for design",
					                'date_added' => date('Y-m-d H:i:s'),
					                'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
					                'status' => 1,
					                'order_status' => "pending_for_design",
				              	);
		              			$this->CommonModel->add_data($order_history_data, 'order_history');

		              			$order_data = $this->CommonModel->get_order_details($order_id);

					             //Comment Start 8-9-2023
					            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
					            $template_id = $this->aauth->get_system_var('design_status_mail');
					            $attr = array(
					              "DNAME"=> $designer_data->first_name,
				                "CNAME" => $order_data->first_name,
				                "ORDERNAME" => $order_data->order_name,
				                "DSTATUS"=> 'Declined',
				                "ORDERID" => $order_id,
				                "YEAR" => date('Y')
					            );
					            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

					            $to_mail = $this->aauth->get_system_var('admin_email_id');
					            $template_id = $this->aauth->get_system_var('design_status_mail');
					            $attr = array(
					              "DNAME"=> 'Admin',
				                "CNAME" => $order_data->first_name,
				                "ORDERNAME" => $order_data->order_name,
				                "DSTATUS"=> 'Declined',
				                "ORDERID" => $order_id,
				                "YEAR" => date('Y')
					            );
					            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

					              // $get_notification_settings_data = $this->CommonModel->get_notification_settings_data('design_approve_decline');
					              // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->CommonModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
					              // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
					              $body_message = "Order ($order_id) designs has got Declined.";
					              if($can_send_sms){
					                try{
					                    if($body_message){
					                      //comment send email for testing by chethan
					                      $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
					                    }
					                  }

					                  catch (Exception $e){
					                    echo $e->getCode();

					                    if($e->getCode() == '21211'){
					                      $this->session->set_flashdata('error', 1);
					                      $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
					                    }
					                    else{
					                      $this->session->set_flashdata('error', 1);
					                      $this->session->set_flashdata('message',  "Failed to send a message.");
					                    }
					                  }
					              }

					              //Comment End 8-9-2023
		            			}
		          			}else{ // if only one design of order
					            $order_update_data = array(
					             	'approval_status' => "declined",
					              	'stage_status' => "pending_for_design",
					                                  // 'customer_description' => $decline_design_description,
					              	'date_declined' => date('Y-m-d H:i:s'),
					              	'is_archived' => NULL
					            );
					            $this->CommonModel->update_data($order_id,'orders',$order_update_data);

					            $approval_design_data = array(
					              	'approval_status' => "declined",
					              	'verification_code' => "",
					              	'date_declined' => date('Y-m-d H:i:s')
					            );
					            $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

					            $declined_alert_data = array(
									      'show_declined_alert' => 1,
									    );
									    $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);
											    
					            $order_history_data = array(
					              	'order_id'=> $order_id,
					              	'description' => "Order Design has been Declined and moved to pending for design",
					              	'date_added' => date('Y-m-d H:i:s'),
					              	'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
					              	'status' => 1,
					              	'order_status' => "pending_for_design",
					            );
		            			$this->CommonModel->add_data($order_history_data, 'order_history');

		            			$order_data = $this->CommonModel->get_order_details($order_id);

					            //Comment start 8-9-2023

					            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
					            $template_id = $this->aauth->get_system_var('design_status_mail');
					            $attr = array(
					              "DNAME"=> $designer_data->first_name,
					              "CNAME" => $order_data->first_name,
					              "ORDERNAME" => $order_data->order_name,
					              "DSTATUS"=> 'Declined',
					              "ORDERID" => $order_id,
					              "YEAR" => date('Y')
					            );
					            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

					            $to_mail = $this->aauth->get_system_var('admin_email_id');
					            $template_id = $this->aauth->get_system_var('design_status_mail');
					            $attr = array(
					              "DNAME"=> 'Admin',
					              "CNAME" => $order_data->first_name,
					              "ORDERNAME" => $order_data->order_name,
					              "DSTATUS"=> 'Declined',
					              "ORDERID" => $order_id,
					              "YEAR" => date('Y')
					            );
					            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

					            // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
					            // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
					            // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
					            $body_message = "Order ($order_id) designs has got Declined.";
					            if($can_send_sms){
					              try{
					                  if($body_message){
					                    //comment send email for testing by chethan
					                    $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
					                  }
					                }

					                catch (Exception $e){
					                  echo $e->getCode();

					                  if($e->getCode() == '21211'){
					                    $this->session->set_flashdata('error', 1);
					                    $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
					                  }
					                  else{
					                    $this->session->set_flashdata('error', 1);
					                    $this->session->set_flashdata('message',  "Failed to send a message.");
					                  }
					                }
					            }

					            //Comment end 8-9-2023
		          			}

		          			//end of check and update orders and approval_design tables approval status based on all designs status

		            		// echo "string";die();
		          			$this->session->set_flashdata('info', 1);
		          			$this->session->set_flashdata('message',  'Successfully Declined order design. Your order will not process until you approve all designs.');
		          			if($this->aauth->is_loggedin()){
					            // $user_id = $this->aauth->get_user_id();
					            // $user = $this->aauth->get_user($user_id);
					            // if($this->aauth->is_admin()){
					            //  redirect('admin/inventory?tab=pending_for_approval');
					            // }
					            redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		          			}else{
					            //redirect('admin/user/approve_decline_design/'.$order_id.'/'.$approval_design_id);
					            redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
		          			}

		        		} // end of if order id and approval design id if($order_id && $approval_design_id)


		      		} // end of if action is decline  if($action == 'decline')


		      	if($action == 'approve'){
			        // echo "coming here for approve";
			        // echo "<br>";
			        // die();

			        $approved_order_data = array(
			          	'approval_status' =>"Approved",
			          	'date' => date('Y-m-d H:i:s'),
			          	'reason' => $approve_design_description,
			          	'customer_signature' => $customer_signature
			        );
		        	// $this->UserModel->update_order_design($orderdesignid,$approved_order_data);
		        	$this->CommonModel->update_data($orderdesignid,'order_designs',$approved_order_data);

		        	//start of check and update orders and approval_design tables approval status based on all designs status
		        	if($order_id && $approval_design_id){
		          		$order_designs_by_approval_design_id = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order');  // get order designs by approval design id
		          		if($order_designs_by_approval_design_id){
		            		foreach ($order_designs_by_approval_design_id as $key => $value) {
		              			if($value->id == $orderdesignid){
		                			continue;
		              			}
		              			// echo "order design id = $value->id <br>";
		              			$order_designs_status[] = $value->approval_status; //order designs except current one
		            		}
		          		}
		          		if(isset($order_designs_status) && !empty($order_designs_status)){ //if more than one order designs
		            		if(in_array('Pending', $order_designs_status) || in_array('pending', $order_designs_status)){
		            		}elseif (in_array('Declined', $order_designs_status) || in_array('declined', $order_designs_status)) {
		              			$get_order_pending_designs = $this->CommonModel->get_order_designs_by_status($approval_design_id,'order');
		              			if(empty($get_order_pending_designs)){
		                			$order_update_data = array(
					                  	'approval_status' => "declined",
					                  	'stage_status' => "pending_for_design",
					                                      // 'customer_description' => $decline_design_description,
					                  	'date_declined' => date('Y-m-d H:i:s'),
					                  	'is_archived' => NULL
					                );
					                $this->CommonModel->update_data($order_id,'orders',$order_update_data);

					                $approval_design_data = array(
					                  	'approval_status' => "declined",
					                  	'verification_code' => "",
					                  	'date_declined' => date('Y-m-d H:i:s')
					                );
					                $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
					                $order_history_data = array(
					                  	'order_id'=> $order_id,
					                  	'description' => "Order Design has been Declined and moved to pending for design",
					                  	'date_added' => date('Y-m-d H:i:s'),
					                  	'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
					                  	'status' => 1,
					                  	'order_status' => "pending_for_design",
					                );
					                $this->CommonModel->add_data($order_history_data, 'order_history');

					                $order_data = $this->CommonModel->get_order_details($order_id);

					                //Comment Start 8-9-2023

					                $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
					              	$template_id = $this->aauth->get_system_var('design_status_mail');
					              	$attr = array(
						                "DNAME"=> $designer_data->first_name,
					                  "CNAME" => $order_data->first_name,
					                  "ORDERNAME" => $order_data->order_name,
					                  "DSTATUS"=> 'Declined',
					                  "ORDERID" => $order_id,
					                  "YEAR" => date('Y')
					              	);
					              	$this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

					              	$to_mail = $this->aauth->get_system_var('admin_email_id');
					              	$template_id = $this->aauth->get_system_var('design_status_mail');
					              	$attr = array(
						                "DNAME"=> 'Admin',
					                  "CNAME" => $order_data->first_name,
					                  "ORDERNAME" => $order_data->order_name,
					                  "DSTATUS"=> 'Declined',
					                  "ORDERID" => $order_id,
					                  "YEAR" => date('Y')
					              	);
					              	$this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

					                // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
					                // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
					                // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
					                $body_message = "Order ($order_id) designs has got Declined.";
					                if($can_send_sms){
					                  try{
					                      if($body_message){
					                        //comment send email for testing by chethan
					                        $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
					                      }
					                    }

					                    catch (Exception $e){
					                      echo $e->getCode();

					                      if($e->getCode() == '21211'){
					                        $this->session->set_flashdata('error', 1);
					                        $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
					                      }
					                      else{
					                        $this->session->set_flashdata('error', 1);
					                        $this->session->set_flashdata('message',  "Failed to send a message.");
					                      }
					                    }
					                }

					                //Comment End 8-9-2023
		              			}
		            		}else{
				              	$order_update_data = array(
					                'approval_status' => "approved",
					                'stage_status' => "pending_for_printable_file",
					                'date_approved' => date('Y-m-d H:i:s'),
					                'is_archived' => NULL
				              	);
				              	$this->CommonModel->update_data($order_id,'orders',$order_update_data);

				              	$approval_design_data = array(
					                'approval_status' => "approved",
					                'verification_code' => "",
					                'date_approved' => date('Y-m-d H:i:s')
				              	);
				              	$this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
				              	$order_history_data = array(
					                'order_id'=> $order_id,
					                'description' => "Order Design has been Approved and moved to pending for printable file",
					                'date_added' => date('Y-m-d H:i:s'),
					                'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
					                'status' => 1,
					                'order_status' => "pending_for_printable_file",
				              	);
				              	$this->CommonModel->add_data($order_history_data, 'order_history');

				              	$order_data = $this->CommonModel->get_order_details($order_id);

					              //Comment Start 8-9-2023

					            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
				              	$template_id = $this->aauth->get_system_var('design_status_mail');
				              	$attr = array(
					                "DNAME"=> $designer_data->first_name,
					                "CNAME" => $order_data->first_name,
					                "ORDERNAME" => $order_data->order_name,
					                "DSTATUS"=> 'Approved',
					                "ORDERID" => $order_id,
					                "YEAR" => date('Y')
				              	);
				              	$this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

				              	$to_mail = $this->aauth->get_system_var('admin_email_id');
				              	$template_id = $this->aauth->get_system_var('design_status_mail');
				              	$attr = array(
					                "DNAME"=> 'Admin',
					                "CNAME" => $order_data->first_name,
					                "ORDERNAME" => $order_data->order_name,
					                "DSTATUS"=> 'Approved',
					                "ORDERID" => $order_id,
					                "YEAR" => date('Y')
				              	);
				              	$this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

					              // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
					              // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
					              // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
					              $body_message = "Order ($order_id) designs has got Approved.";
					              if($can_send_sms){
					                try{
					                    if($body_message){
					                      //comment send email for testing by chethan
					                      $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
					                    }
					                  }

					                  catch (Exception $e){
					                    echo $e->getCode();

					                    if($e->getCode() == '21211'){
					                      $this->session->set_flashdata('error', 1);
					                      $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
					                    }
					                    else{
					                      $this->session->set_flashdata('error', 1);
					                      $this->session->set_flashdata('message',  "Failed to send a message.");
					                    }
					                  }
					              }
					              $this->update_printable_file($order_id,$approval_design_id);

					              //Comment End 8-9-2023
		            		}
		          		}else{ // if only one design of order
				            $order_update_data = array(
				              	'approval_status' => "approved",
				              	'stage_status' => "pending_for_printable_file",
				              	'date_approved' => date('Y-m-d H:i:s'),
				              	'is_archived' => NULL
				            );
				            $this->CommonModel->update_data($order_id,'orders',$order_update_data);

				            $approval_design_data = array(
				              	'approval_status' => "approved",
				              	'verification_code' => "",
				              	'date_approved' => date('Y-m-d H:i:s')
				            );
				            $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
				            $order_history_data = array(
				              	'order_id'=> $order_id,
				              	'description' => "Order Design has been Approved and moved to pending for printable file",
				              	'date_added' => date('Y-m-d H:i:s'),
				              	'added_by' => (isset($order_data->customer_user_id)) ? $order_data->customer_user_id : '',
				              	'status' => 1,
				              	'order_status' => "pending_for_printable_file",
				            );
				            $this->CommonModel->add_data($order_history_data, 'order_history');

				            $order_data = $this->CommonModel->get_order_details($order_id);

				            //Comment Start 8-9-2023

				            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
				            $template_id = $this->aauth->get_system_var('design_status_mail');
				            $attr = array(
				              "DNAME"=> $designer_data->first_name,
				              "CNAME" => $order_data->first_name,
				              "ORDERNAME" => $order_data->order_name,
				              "DSTATUS"=> 'Approved',
				              "ORDERID" => $order_id,
				              "YEAR" => date('Y')
				            );
				            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

				            $to_mail = $this->aauth->get_system_var('admin_email_id');
				            $template_id = $this->aauth->get_system_var('design_status_mail');
				            $attr = array(
				              "DNAME"=> 'Admin',
				              "CNAME" => $order_data->first_name,
				              "ORDERNAME" => $order_data->order_name,
				              "DSTATUS"=> 'Approved',
				              "ORDERID" => $order_id,
				              "YEAR" => date('Y')
				            );
				            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

				            // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
				            // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
				            // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
				            $body_message = "Order ($order_id) designs has got Approved.";
				            if($can_send_sms){
				              try{
				                  if($body_message){
				                    //comment send email for testing by chethan
				                    $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
				                  }
				                }

				                catch (Exception $e){
				                  echo $e->getCode();

				                  if($e->getCode() == '21211'){
				                    $this->session->set_flashdata('error', 1);
				                    $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
				                  }
				                  else{
				                    $this->session->set_flashdata('error', 1);
				                    $this->session->set_flashdata('message',  "Failed to send a message.");
				                  }
				                }
				            }

				            $this->update_printable_file($order_id,$approval_design_id);

				            //Comment End 8-9-2023
		          		}
				          // die();


				          //end of check and update orders and approval_design tables approval status based on all designs status


				          // $approved_order_data = array(
				          //    'approval_status' =>"Approved",
				          //    'date' => date('Y-m-d H:i:s'),
				          //    'reason' => $approve_design_description
				          // );
				          // $this->UserModel->update_order_design($orderdesignid,$approved_order_data);


				          // $data['design_order_id'] = $order_id;
				          // $data['approval_design_id'] = $approval_design_id;

				          // $update_approval_design_data['verification_code'] = '';
				          // $this->UserModel->update_data($approval_design_id,'approval_design',$update_approval_design_data);

		          		$this->session->set_flashdata('info', 1);
		          		$this->session->set_flashdata('message',  'Successfully approved order design. We will start to process your order after you have approved all of the designs.');

		          		if($this->aauth->is_loggedin()){
		            		// $user_id = $this->aauth->get_user_id();
		            		// $user = $this->aauth->get_user($user_id);
		            		// if($this->aauth->is_admin()){
		            		//  redirect('admin/inventory?tab=pending_for_approval');
		            		// }
		            		redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		          		}else{
		            		//redirect('admin/user/approve_decline_design/'.$order_id.'/'.$approval_design_id);
		            		redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
		          		}

		        	} // end of if order id and approval design id if($order_id && $approval_design_id)

		     		} // end of if action is approve if($action == 'approve')
		     	}

	    } // check method post
  	}


		public function password_settings(){
	    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	      $password = $this->input->post('password');
	      $user_id = $this->input->post('user_id');
	      if($user_id && $password){
	        $user_data = $this->aauth->get_user($user_id);
	        $update = $this->aauth->update_user($user_id, 0, $password);

	        if($update){

						$datau['password'] = $password;
						$datau['is_admin_set_password'] = 0;
		        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);

						$this->aauth->logout();
						$this->session->set_flashdata('info', 1);
	          $this->session->set_flashdata('message',  'Your password has been changed successfully! Thank you.');
	          redirect('login?changed=1');
	        }else{
	          // redirect('customer/profile_settings');
						$this->aauth->logout();
						$this->session->set_flashdata('error', 1);
	          $this->session->set_flashdata('message',  'Failed to Updated Password!');
	          redirect('login?changed=2');
	        }
	      }else{
	        // redirect('customer/profile_settings');
					$this->aauth->logout();
					$this->session->set_flashdata('error', 1);
	        $this->session->set_flashdata('message',  'Failed to Updated Password!');
					redirect('login?changed=2');
	      }
	    }
	  }

		public function review(){
			$order_encrypted_id = $this->input->get('id');
			$order_id = base64_decode($order_encrypted_id);
	    $data['is_read'] = 1;
	    $this->CommonModel->update_comments_read($order_id,$data);
			$order_details = ($order_id) ?  $this->CommonModel->get_order_details($order_id) : '';
	    $data['order_details'] = ($order_id) ?  $this->CommonModel->get_order_details($order_id) : '';
	    $data['customer_details'] = (isset($order_details->customer_user_id) && !empty($order_details->customer_user_id)) ? $this->CommonModel->get_customer_details_by_user_id($order_details->customer_user_id) : '';
	    $data['designer_design_data'] = ($order_id) ? $this->CommonModel->get_designer_design_file($order_id) : '';
	    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
	    $this->load->view('review_order_details', $data);
		}

		public function payment_notification(){
    	$data['stripe_secret_key'] = $this->stripe_secret_key;
			$this->load->view('payment_notification',$data);
		}

		public function check_valid_coupon(){
      $coupon = $_POST['coupon'];

      $query = $this->db->select('*');
      $query = $this->db->where('coupon_code ', $coupon);
      $query = $this->db->from('coupon');

      $query = $this->db->get();

      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }

    public function validate_coupon(){
      $coupon_code = $_POST['coupon_code'];
      // $package_id = $_POST['package_id'];
      $is_valid = '';
      $amount = '';
      try {
        $is_valid_coupon = $this->CommonModel->check_coupon($coupon_code);
        if($is_valid_coupon){
          $coupon = \Stripe\Coupon::retrieve($coupon_code);
          if($coupon->valid == 'true'){
            $is_valid = 1;
          }else{
            $is_valid = 2;
          }
        }else{
          $is_valid = 2;
        }
        

      } catch (\Stripe\Error\InvalidRequest  $e) {
        $is_valid = 2;
      }
        $result = array(
          // 'amount' => $amount,
          'is_valid'  => $is_valid
        );
        echo json_encode($result);

    }

    public function approve_decline_all_order_design(){
	    // $this->check_login();
	    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
	      $action = $this->input->post('action');

	      $order_id = $this->input->post('order_id');
	      $orderdesignid = $this->input->post('orderdesignid');
	      $order_design_ids = (explode(", ",$orderdesignid));
	      $approval_design_id = $this->input->post('approval_design_id');
	      $decline_design_description = $this->input->post('decline_design_description');

	      $order_design_id = $this->input->post('order_design_id');
	      $customer_signature = $this->input->post('customer_signature');

	      // $input = $this->input->post();
	      // echo '<pre>';
	      // print_r($input);
	      // echo '</pre>';

	      $description = $this->input->post('design_attachment_description');
	      $attachment = $this->input->post('design_attachment');

	      $approve_design_description = $this->input->post('approve_design_description');

	      $order_data = $this->CommonModel->get_order_details($order_id);
	      $approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
	      if(isset($approval_design_details) && isset($approval_design_details->approval_status) && !empty($approval_design_details->approval_status) && ($approval_design_details->approval_status == 'withdraw')){
	        $this->session->set_flashdata('error', 1);
	        $this->session->set_flashdata('message', "Failed to Approve / Decline the order design. The order has already been withdrawn.");
	        if($this->aauth->is_loggedin()){
	          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
	        }else{
	          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
	        }
	      }else{

		      if($action == 'approve'){
		        // echo "coming here for approve";
		        // echo "<br>";
		        
		        // echo '<pre>';
		        // print_r($order_design_ids);
		        // echo '</pre>';
		        // die();

		        foreach ($order_design_ids as $key => $value) {
		          $approved_order_data = array(
		            'approval_status' =>"Approved",
		            'date' => date('Y-m-d H:i:s'),
		            'reason' => $approve_design_description,
		            'customer_signature' => $customer_signature
		          );
		          $this->CommonModel->update_data($value,'order_designs',$approved_order_data);
		        }

		        if($order_id && $approval_design_id){
		          $order_update_data = array(
		            'approval_status' => "approved",
		            'stage_status' => "pending_for_printable_file",
		            'date_approved' => date('Y-m-d H:i:s'),
		            'is_archived' => NULL
		          );
		          $this->CommonModel->update_data($order_id,'orders',$order_update_data);

		          $approval_design_data = array(
		            'approval_status' => "approved",
		            'verification_code' => "",
		            'date_approved' => date('Y-m-d H:i:s')
		          );
		          $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
		          $order_history_data = array(
		            'order_id'=> $order_id,
		            'description' => "Order Design has been Approved and moved to pending for printable file",
		            'date_added' => date('Y-m-d H:i:s'),
		            'added_by' => $this->aauth->get_user_id(),
		            'status' => 1,
		            'order_status' => "pending_for_printable_file",
		          );
		          $this->CommonModel->add_data($order_history_data, 'order_history');

		          $order_data = $this->CommonModel->get_order_details($order_id);

		          //Comment Start 8-9-2023

		          $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
		          $template_id = $this->aauth->get_system_var('design_status_mail');
		          $attr = array(
		            "DNAME"=> $designer_data->first_name,
		            "CNAME" => $order_data->first_name,
		            "ORDERNAME" => $order_data->order_name,
		            "DSTATUS"=> 'Approved',
		            "ORDERID" => $order_id,
		            "YEAR" => date('Y')
		          );
		          $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

		          $to_mail = $this->aauth->get_system_var('admin_email_id');
		          $template_id = $this->aauth->get_system_var('design_status_mail');
		          $attr = array(
		            "DNAME"=> 'Admin',
		            "CNAME" => $order_data->first_name,
		            "ORDERNAME" => $order_data->order_name,
		            "DSTATUS"=> 'Approved',
		            "ORDERID" => $order_id,
		            "YEAR" => date('Y')
		          );
		          $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

		          $body_message = "Order ($order_id) designs has got Approved.";
		          try{
		            if($body_message){
		              //comment send email for testing by chethan
		              $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
		            }
		          }

		          catch (Exception $e){
		            echo $e->getCode();

		            if($e->getCode() == '21211'){
		              $this->session->set_flashdata('error', 1);
		              $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
		            }
		            else{
		              $this->session->set_flashdata('error', 1);
		              $this->session->set_flashdata('message',  "Failed to send a message.");
		            }
		          }
		          $this->update_printable_file($order_id,$approval_design_id);
		        }

		        $this->session->set_flashdata('info', 1);
		        $this->session->set_flashdata('message',  'Successfully approved all order design. We will start to process your order.');

		        if($this->aauth->is_loggedin()){
		          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		        }else{
		          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
		        }
		        
		      }

		      if($action == 'decline'){
		        // echo "coming here for decline";
		        // echo "<br>";
		        
		        // echo '<pre>';
		        // print_r($order_design_ids);
		        // echo '</pre>';
		        // die();

		        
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
		              $file_size_in_bytes[] = number_format($file_size / 1048576, 2);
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
		                redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		              }
		              $upload_name = $this->upload->data();
		              $design_attachment_name[] = $upload_name['file_name'];
		            }
		          } // for loop end

		          $order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order') : '';

		          foreach ($order_design_ids as $key => $odid) {

		            $order_design_update_data = array(
		              'type' => "old"
		            );
		            $this->CommonModel->update_data($odid,'order_designs',$order_design_update_data);

		            $order_customer_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order_designs') : '';
		            $order_customer_design_count= '';
		            if($order_customer_design_count_data){
		              $order_customer_design_count = (isset($order_customer_design_count_data->design_count) && !empty($order_customer_design_count_data->design_count)) ? ($order_customer_design_count_data->design_count + 1) : 0;
		            }

		            $order_customer_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order_customer_design') : '';
		            if($order_customer_design_data){
		              foreach ($order_customer_design_data as $key => $order_customer_design) {
		                $order_customer_design_id = $order_customer_design->id;
		                $order_customer_design_update_data = array(
		                  'type' => "old",
		                  'approval_status' =>"Declined",
		                  'date' => date('Y-m-d H:i:s')
		                );
		                $this->CommonModel->update_data($odid,'order_designs',$order_customer_design_update_data);
		              }
		            }

		            if (!empty($design_attachment_name)) {
		              foreach ($design_attachment_name as $index => $value) {
		                // $path = 'uploads/orders/designs/'.$value;
		                $dropbox_path = 'printadors/uploads/orders/designs/'.$extrachar.$value;
		                $original_path = 'uploads/orders/designs/'.$value;
		                $title = ($this->input->post('title'))? $this->input->post('title') : '';
		                if (!empty($original_path)) {
		                  $design_attachment_details = array(
		                    'title' => 'order-'.$order_id,
		                    // 'entity_type' => 'order_customer_design',
		                    'entity_id ' => $order_id,
		                    'declined_path' => $original_path,//$path,
		                    // 'declined_description' => $description[$index],
		                    'reason' => $decline_design_description,
		                    'date' => date('Y-m-d H:i:s'),
		                    'approval_status' => 'Declined',
		                    'type' => 'new',
		                    'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
		                    'approval_design_id' => $approval_design_id,
		                    'customer_signature' => $customer_signature
		                  );
		                  $this->CommonModel->update_data($odid,'order_designs',$design_attachment_details);

		                  if($file_size_in_bytes[$index] <= 150){
		                    try {
		                        $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
		                        if($upload_to_dropbox){
		                          $dropbox_data['is_dropbox_uploaded'] = 1;
		                          $dropbox_data['declined_path'] = $dropbox_path;
		                          $this->CommonModel->update_data($odid,'order_designs',$dropbox_data);
		                        }
		                    } catch (FilestackException $e) {
		                      $path_data['declined_path'] = $original_path;
		                      $this->CommonModel->update_data($odid,'order_designs',$path_data);

		                      $this->session->set_flashdata('error', 1);
		                      $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
		                    }

		                  }

		                }
		              }
		            }else{
		              $design_attachment_details = array(
		                'title' => 'order-'.$order_id,
		                'entity_id ' => $order_id,
		                'reason' => $decline_design_description,
		                'date' => date('Y-m-d H:i:s'),
		                'approval_status' => 'Declined',
		                'type' => 'new',
		                'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
		                'approval_design_id' => $approval_design_id,
		                'customer_signature' => $customer_signature
		              );
		              $this->CommonModel->update_data($odid,'order_designs',$design_attachment_details);
		            }

		          }
		        }

		        if($order_id && $approval_design_id){
		          foreach ($order_design_ids as $key => $odid) {
		            $order_customer_description_data = array(
		              'title' => 'order-'.$order_id,
		              'entity_type' => 'order_customer_description',
		              'entity_id ' => $order_id,
		              'description' => $decline_design_description,
		              'approval_design_id' => $approval_design_id,
		              'order_design_id' => $odid
		            );
		            $order_customer_description_id = $this->CommonModel->add_data($order_customer_description_data, 'order_customer_description');


		            $approved_order_data = array(
		              'approval_status' =>"declined",
		              'date' => date('Y-m-d H:i:s'),
		              'reason' => $decline_design_description,
		              'customer_signature' => $customer_signature
		            );
		            $this->CommonModel->update_data($odid,'order_designs',$approved_order_data);
		          }

		          $order_update_data = array(
		            'approval_status' => "declined",
		            'stage_status' => "pending_for_design",
		                                // 'customer_description' => $decline_design_description,
		            'date_declined' => date('Y-m-d H:i:s'),
		            'is_archived' => NULL
		          );
		          $this->CommonModel->update_data($order_id,'orders',$order_update_data);

		          $approval_design_data = array(
		            'approval_status' => "declined",
		            'verification_code' => "",
		            'date_declined' => date('Y-m-d H:i:s')
		          );
		          $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

		          $declined_alert_data = array(
		            'show_declined_alert' => 1,
		          );
		          $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);
		              
		          $order_history_data = array(
		            'order_id'=> $order_id,
		            'description' => "Order Design has been Declined and moved to pending for design",
		            'date_added' => date('Y-m-d H:i:s'),
		            'added_by' => $this->aauth->get_user_id(),
		            'status' => 1,
		            'order_status' => "pending_for_design",
		          );
		          // echo '<pre>';
		          // print_r($payment_data);
		          // echo '</pre>';
		          $this->CommonModel->add_data($order_history_data, 'order_history');

		          $order_data = $this->CommonModel->get_order_details($order_id);

		          //Comment start 8-9-2023

		          $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
		          $template_id = $this->aauth->get_system_var('design_status_mail');
		          $attr = array(
		            "DNAME"=> $designer_data->first_name,
		            "CNAME" => $order_data->first_name,
		            "ORDERNAME" => $order_data->order_name,
		            "DSTATUS"=> 'Declined',
		            "ORDERID" => $order_id,
		            "YEAR" => date('Y')
		          );
		          $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

		          $to_mail = $this->aauth->get_system_var('admin_email_id');
		          $template_id = $this->aauth->get_system_var('design_status_mail');
		          $attr = array(
		            "DNAME"=> 'Admin',
		            "CNAME" => $order_data->first_name,
		            "ORDERNAME" => $order_data->order_name,
		            "DSTATUS"=> 'Declined',
		            "ORDERID" => $order_id,
		            "YEAR" => date('Y')
		          );
		          $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);
		          $body_message = "Order ($order_id) designs has got Declined.";
		          try{
		            if($body_message){
		              //comment send email for testing by chethan
		              $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
		            }
		          }

		          catch (Exception $e){
		            echo $e->getCode();

		            if($e->getCode() == '21211'){
		              $this->session->set_flashdata('error', 1);
		              $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
		            }
		            else{
		              $this->session->set_flashdata('error', 1);
		              $this->session->set_flashdata('message',  "Failed to send a message.");
		            }
		          }
		        }

		        $this->session->set_flashdata('info', 1);
		        $this->session->set_flashdata('message',  'Successfully Declined all order design.');
		        if($this->aauth->is_loggedin()){
		          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
		        }else{
		          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
		        }
		      }
		    }
	    }
	  }


	  public function update_printable_file($order_id, $approval_design_id){
	    $order_details = ($order_id) ?  $this->CommonModel->get_order_details($order_id) : '';
	    $customer_details = $this->CommonModel->get_customer_details_by_user_id($order_details->customer_user_id);
	    $approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
	    if(isset($approval_design_details) && !empty($approval_design_details) && (($approval_design_details->approval_status == 'approved') || ($approval_design_details->approval_status == 'Approved'))){
	      $temp_printable_file = $this->CommonModel->get_temp_printable_final_file($order_id,$approval_design_id);
	      if(!empty($temp_printable_file)){
	        foreach($temp_printable_file as $tpf){
	          $final_file_data = array(
	            'order_id' => ((isset($tpf->order_id) && !empty($tpf->order_id)) ? $tpf->order_id : ''),
	            'path' => ((isset($tpf->path) && !empty($tpf->path)) ? $tpf->path : ''),
	            'description' => ((isset($tpf->description) && !empty($tpf->description)) ? $tpf->description : ''),
	            'date_added' => date('Y-m-d H:i:s'),
	            'added_by' => ((isset($tpf->added_by) && !empty($tpf->added_by)) ? $tpf->added_by : ''),
	            'attachment_link' => ((isset($tpf->attachment_link) && !empty($tpf->attachment_link)) ? $tpf->attachment_link : ''),
	            'is_dropbox_uploaded' => ((isset($tpf->is_dropbox_uploaded) && !empty($tpf->is_dropbox_uploaded)) ? $tpf->is_dropbox_uploaded : ''),
	          );
	          $add_print_design_file_id = $this->CommonModel->add_data($final_file_data,'print_design_file');
	        }

	        $order_update_data = array(
	          'stage_status' => "completed",
	          'completed_date' => date('Y-m-d'),
	          'is_archived' => NULL
	        );
	        $this->CommonModel->update_data($order_id,'orders',$order_update_data);

	        $order_history_data = array(
	          'order_id'=> $order_id,
	          'description' => "Printable file has been Uploaded",
	          'date_added' => date('Y-m-d H:i:s'),
	          'added_by' => ($order_details->designer_user_id) ? $order_details->designer_user_id : '',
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
	          "ORDERNAME" => ($order_details->order_name) ? $order_details->order_name : '',
	          "DATEADDED" => ($order_details->date_added) ? $order_details->date_added : '',
	          "STATUS"=> 'Completed',
	          "YEAR" => date('Y')
	        );

	        $this->aauth->send_transactional_mail($template_id, $to, $attr);
	        $this->CommonModel->delete_data_by_column('approval_design_id', $approval_design_id, 'temp_print_design_file');
	      }
	    }
	  }



}
