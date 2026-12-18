<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

	public $config_vars;
	public function __construct()
	{
	  	parent::__construct();
    	$this->lang->load('aauth_lang', 'english');
	    $this->load->model('CommonModel');

	}

	public function index()
	{
		$this->load->view('welcome_message');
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
}
