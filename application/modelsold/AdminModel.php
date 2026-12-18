<?php

class AdminModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function service_list(){
    $this->db->select('*');
    $this->db->from('services');
    $query = $this->db->get();
    return $query->result();
  }

  public function list_package(){
    $this->db->select('*');
    $this->db->from('package');
    $list_package = $this->db->get();
    return $list_package->result();
  }

  public function get_package_details($id){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_customer_subscription_payments($user_id){
    $this->db->select('*');
    $this->db->from('subscription_payment');
    $this->db->where('user_id', $user_id);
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

  public function customer_details($customer_id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('id',$customer_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_customer_subscription($user_id){
    // $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 'active');
    $query = $this->db->get();
    return $query->row();
  }

  public function designers_list(){
    $this->db->select('*');
    $this->db->from('designers');
    $query = $this->db->get();
    return $query->result();
  }

  public function designer_details($designer_id){
    $this->db->select('*');
    $this->db->from('designers');
    $this->db->where('id',$designer_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function designer_managers_list(){
    $this->db->select('*');
    $this->db->from('designer_managers');
    $query = $this->db->get();
    return $query->result();
  }

  public function designer_manager_details($designer_manager_id){
    $this->db->select('*');
    $this->db->from('designer_managers');
    $this->db->where('id',$designer_manager_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_data_list($type){
    $this->db->select('*');
    $this->db->from('data_list');
    $this->db->where('type', $type);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_data_type_by_name_id($name,$type,$id){
    $this->db->select('id');
    $this->db->where('name',$name);
    $this->db->where('type=',$type);
    $this->db->where('id !=',$id);
    $this->db->from('data_list');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }

  public function get_data_type_by_name($name,$type){
    $this->db->select('id');
    $this->db->where('name',$name);
    $this->db->where('type',$type);
    $this->db->from('data_list');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }

  public function category_list(){
    $this->db->select('*');
    $this->db->from('pcategory');
    $query = $this->db->get();
    return $query->result();
  }

  public function get_product_category_by_name_id($name,$id=FALSE){
    $this->db->select('id');
    $this->db->where('name',$name);
    if($id){
      $this->db->where('id !=',$id);
    }
    $this->db->from('pcategory');
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }

  public function get_product_category_by_name($name){
    $this->db->select('id');
    $this->db->where('name',$name);
    $this->db->from('pcategory');
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }

  public function sub_category_list(){
    $this->db->select('*');
    $this->db->from('psub_category');
    $query = $this->db->get();
    return $query->result();
  }

  public function get_category_details($id){
    $this->db->select('*');
    $this->db->from('pcategory');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_product_sub_category_by_name_id($name,$id=FALSE){
    $this->db->select('id');
    $this->db->where('name',$name);
    if($id){
      $this->db->where('id !=',$id);
    }
    $this->db->from('psub_category');
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }
  public function get_product_sub_category_by_name($name){
    $this->db->select('id');
    $this->db->where('name',$name);
    $this->db->from('psub_category');
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }
}