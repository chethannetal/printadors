<?php

class DesignermanagerModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function get_designermanager_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_managers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_designers(){
    $this->db->select('*');
    $this->db->from('designers');
    $this->db->where('status',1);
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

  public function designer_details_user_id($designer_user_id){
    $this->db->select('*');
    $this->db->from('designers');
    $this->db->where('user_id',$designer_user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_designer_latest_order($designer_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('designer_id',$designer_id);
    $this->db->where('assigned_by',$user_id);
    $this->db->where('is_deleted',NULL);
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_designer_total_order_count($designer_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
    $this->db->where('assigned_by',$user_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_pending_order_count($designer_id,$stage_status){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
    $this->db->where('assigned_by',$user_id);
    $this->db->where('stage_status !=',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_completed_order_count($designer_id,$stage_status){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
    $this->db->where('assigned_by',$user_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function order_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('is_deleted',NULL);
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_for_assign_for_dashboard(){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('designer_id',NULL);
    $this->db->where('stage_status','pending_for_assign');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_completed_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('stage_status','completed');
    $this->db->where('assigned_by',$user_id);
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_latest_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->order_by('id','DESC');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_order_for_designer($designer_id){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->where('designer_id',$designer_id);
    $this->db->where('stage_status !=','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_count_of_rush_order(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by','');
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $this->db->where('is_rush_order',1);
    $this->db->where('stage_status !=','completed');
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_request_for_cancel_list($status=false){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('request_to',$user_id);
    if($status){
      $this->db->where('status',$status);
    }
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_request_for_cancel_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('request_to',$user_id);
    $this->db->where('status','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_completed_request_for_cancel_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('request_to',$user_id);
    $this->db->where('status!=','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_request_for_cancel_data_by_order($order_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('request_to',$user_id);
    $this->db->where('order_id',$order_id);
    $this->db->where('status','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();die();
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_total_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by','');
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_pending_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$user_id);
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('stage_status !=','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_pending_for_assign_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by','');
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $this->db->where('stage_status ','pending_for_assign');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_completed_count_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$user_id);
    $this->db->where('stage_status','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_requested_additional_pending_final_file_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    $this->db->where('design_manager_user_id',$user_id);
    $this->db->where('status !=',1);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_requested_additional_final_file_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    $this->db->where('design_manager_user_id',$user_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }
  public function archived_order_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('is_archived',1);
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }
}
