<?php

class ContractorModel extends CI_Model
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

  public function update_data($data_id,$table,$data)
  {
    $update = $this->db->where('id', $data_id);
    $update = $this->db->update($table, $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function delete_data($id,$table)
  {
    $delete = $this->db->where('id', $id);
    $delete = $this->db->delete($table);
    if($delete){
      return true;
    }
    return false;
  }
  public function get_contractor_by_user(){
    $users_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('contractors');
    $this->db->where('users_id',$users_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_contractor_by_referral_code($referral_code){
    $users_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('contractors');
    $this->db->where('referral_code',$referral_code);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_referrals_by_email($contractor_id,$email){
    $users_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('email',$email);
    $this->db->where('contractors_id',$contractor_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }
  public function referrals_list($contractor_id,$status){
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('contractors_id',$contractor_id);
    $this->db->where('status',$status);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }
  public function subscription_details($users_id)
  {
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('user_id',$users_id);
    $this->db->where('status','active');
    $query = $this->db->get();
      return $query->row();
  }
  public function subscription__payment_details($users_id)
  {
    $this->db->select('*');
    $this->db->from('subscription_payment');
    $this->db->where('user_id',$users_id);
    $query = $this->db->get();
    return $query->result();
  }
  public function referral_details($id)
  {
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('id',$id);
    $query = $this->db->get();
      return $query->row();
  }
  public function get_total_earned()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('sum(total_amount) as total');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->row();
  }
  public function get_total_paid()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('sum(paid_amount) as paid');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->row();
  }
  public function get_total_pending()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('sum(pending_amount) as pending');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->row();
  }
  public function get_payment_list()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('*');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->result();
  }
  public function get_payments_list($contractor_invoice_id)
  {
    $this->db->select('*');
    $this->db->from('contractor_payment');
    $this->db->where('contractor_invoice_id',$contractor_invoice_id);
    $query = $this->db->get();
    return $query->result();
  }
  public function get_total_referrals()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('count(*) as total_refer');
    $this->db->from('referrals');
    $this->db->where('contractors_id',$contractor->id);
    $this->db->where('users_id !=','');
    $query = $this->db->get();
    return $query->row();
  }
  public function get_total_revenue()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('sum(total_amount) as total_amount');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->row();
  }
  public function get_total_paid_amount()
  {
    $contractor = $this->get_contractor_by_user();
    $this->db->select('sum(paid_amount) as paid_amount');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor->id);
    $query = $this->db->get();
    return $query->row();
  }
  public function get_total_subscription()
  {
    // $users_id = $this->aauth->get_user_id();
    $contractor = $this->get_contractor_by_user();
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('contractors_id',$contractor->id);
    $this->db->where('status',3);
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }
  public function get_contractor_notification($limit=FALSE,$starred=FALSE)
  {
    $contractor_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','contractor');
    $this->db->where('entity_id',$contractor_id);
    if($starred){
      if($starred == 1){
        $this->db->where('is_starred',$starred);
      }else{
        $this->db->group_start();
        $this->db->where('is_starred',NULL);
        $this->db->or_where('is_starred',0);
        $this->db->group_end();
      }
    }
    // if($starred == 0){
    //     $this->db->where('is_starred !=', 1);
    // }
    $this->db->order_by("id", "DESC");
    if($limit){
      $this->db->limit($limit);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }

  public function get_contractor_read_notification($limit=FALSE)
  {
    $contractor_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','contractor');
    $this->db->where('entity_id',$contractor_id);
    $this->db->where('is_read',1);
    $this->db->order_by("id", "DESC");
    if($limit){
      $this->db->limit($limit);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }
  public function get_contractor_unread_notification($limit=FALSE)
  {
    $contractor_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','contractor');
    $this->db->where('entity_id',$contractor_id);
    // $this->db->where('is_read !=',1);
    $this->db->group_start();
    $this->db->where('is_read !=',1);
    $this->db->or_where('is_read IS NULL');
    $this->db->group_end();
    $this->db->order_by("id", "DESC");
    if($limit){
      $this->db->limit($limit);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }

  public function contact_details($entity_id,$entity_type)
  {
    $this->db->select('*');
    $this->db->from('contacts');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->result();
  }
  public function get_customer_details_by_id($id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }
}
