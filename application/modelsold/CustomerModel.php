<?php

class CustomerModel extends CI_Model
{
  public function __construct()
  {
    parent::__construct();
  }
  
  
  public function get_customer_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function list_package(){
    $this->db->select('*');
    $this->db->from('package');
    $list_package = $this->db->get();
    return $list_package->result();
  }

  public function get_customer_subscription(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 'active');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_customer_subscription_payments(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('subscription_payment');
    $this->db->where('user_id', $user_id);
    $query = $this->db->get();
    return $query->result();
  }
}