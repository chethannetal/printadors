<?php

class CommonModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }
  
  public function add_data($data, $table){
  	if ($this->db->insert($table, $data)) {
      	return $this->db->insert_id();
  	}
  	return false;
  }

  public function update_data($data_id,$table,$data){
  	$update = $this->db->where('id', $data_id);
  	$update = $this->db->update($table, $data);
  	if ($update) {
      	return true;
  	}
  	return false;
  }

  public function update_data_by_column_and_id($column,$column_value,$table,$data){
    $update = $this->db->where($column, $column_value);
    $update = $this->db->update($table, $data);
    if ($update) {
      return true;
    }
    return false;
  }

  public function delete_data($id,$table){
    $delete = $this->db->where('id', $id);
    $delete = $this->db->delete($table);
    if($delete){
      return true;
    }
    return false;
  }

  public function delete_data_by_column($column,$id,$table){
    $delete = $this->db->where($column, $id);
    $delete = $this->db->delete($table);
    if($delete){
      return true;
    }
    return false;
  }

  public function get_aauth_user_data_by_mail($email){
    $this->db->select('*');
    $this->db->from('aauth_users');
    $this->db->where('email', $email);
    $query = $this->db->get();
    $get_user = $query->row();
    return $get_user;
  }

  public function get_data_list($type){
    $this->db->select('*');
    $this->db->from('data_list');
    $this->db->where('type', $type);
    $this->db->where('status', 1);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_data_name($slug){
    $this->db->select('name');
    $this->db->from('data_list');
    $this->db->where('slug', $slug);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row()->name;
    }else{
      return false;
    }
  }

  public function fetch_country(){
    $this->db->select('*');
    // if(!empty($filters['search_param'])){
    //   $this->db->like('location',$filters['search_param'],'both');
    // }
    $this->db->from('location');
    $this->db->where('type','country');
    $this->db->where('parent','0');
    $query = $this->db->get();
    return $query->result();
	}
	public function fetch_state($filters = false){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
    	$this->db->group_start();
    	$this->db->like('location',$filters['search_param'],'both');
    	$this->db->or_like('location_code',$filters['search_param'],'both');
    	$this->db->group_end();
    }
    $this->db->from('location');
    $this->db->where('type','State');
    if(!empty($filters['parent_id'])){
    	$this->db->where('parent',$filters['parent_id']);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
	}

	public function fetch_city($filters = false){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
      	$this->db->like('location',$filters['search_param'],'both');
    }
    if(!empty($filters['parent_id'])){
      	$this->db->where('parent',$filters['parent_id']);
    }
    $this->db->from('location');
    $this->db->where('type','city');
    $query = $this->db->get();
    return $query->result();
	}

  public function ban($data_id,$table,$data){
    $update = $this->db->where('id', $data_id);
    $update = $this->db->update($table, $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function unban($data_id,$table,$data){
    $update = $this->db->where('id', $data_id);
    $update = $this->db->update($table, $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function get_location_name($slug_name) {
    $this->db->select('location');
    $this->db->from('location');
    $this->db->where('slug', $slug_name);
    $location = $this->db->get();
    $location_name = $location->row();
    if (!empty($location_name)) {
        $name = $location_name->location;
        return $name;
    } else {
        return false;
    }
  }

  public function get_subscription($stripe_sub_id){
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('stripe_subscription_id',$stripe_sub_id);
    $this->db->where('status','active');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_package_details($id){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_address($entity_id, $entity_type){
    $this->db->select('*');
    $this->db->from('addresses');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_credit_card_details($entity_id,$entity_type){
    $this->db->select('*');
    $this->db->from('credit_card');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->result();
  }

  public function list_package_by_time_priod($time_period){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period', $time_period);
    $query = $this->db->get();
    return $query->result();
  }

  public function list_services(){
    $this->db->select('*');
    $this->db->from('services');
    $query = $this->db->get();
    return $query->result();
  }

  public function check_package_service($pack_id, $service_id){
    $this->db->select('id');
    $this->db->from('package_services');
    $this->db->where('package_id', $pack_id);
    $this->db->where('service_id', $service_id);
    $query = $this->db->get();
    return $query->row();
  }
}