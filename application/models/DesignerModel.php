<?php

class DesignerModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function get_designer_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function order_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_for_design_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status','pending_for_design');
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

  public function get_pending_for_printable_file_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status','pending_for_printable_file');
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
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status !=','cancelled');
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

  public function get_designer_notification($limit=FALSE,$starred=FALSE){
    $designer_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','designer');
    $this->db->where('entity_id',$designer_id);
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
    $this->db->order_by("id", "DESC");
    if($limit){
      $this->db->limit($limit);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }

  public function get_designer_unread_notification($limit=FALSE){
    $designer_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','designer');
    $this->db->where('entity_id',$designer_id);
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

  public function get_count_of_rush_order(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('is_rush_order',1);
    $this->db->where('stage_status !=','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_request_for_cancel_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('added_by',$user_id);
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_work_in_progress_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status','work_in_progress');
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

  public function get_rush_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('is_rush_order',1);
    $this->db->where('stage_status !=','completed');
    $this->db->where('stage_status !=','cancelled');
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

  public function get_request_for_cancel_details($order_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    $this->db->where('added_by',$user_id);
    $this->db->where('order_id',$order_id);
    $this->db->where('status','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_declined_orders(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('approval_status','declined');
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

  public function get_total_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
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
    $this->db->where('designer_user_id',$user_id);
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

  public function get_declined_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('approval_status','declined');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_completed_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('stage_status','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_approval_design_by_orderid($order_id){
    $this->db->select('*');
    $this->db->from('approval_design');
    $this->db->where('order_id',$order_id);
    $this->db->where('approval_status','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_requested_additional_pending_final_file_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    $this->db->where('designer_user_id',$user_id);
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
    $this->db->where('designer_user_id',$user_id);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_requested_additional_final_file_details($order_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    $this->db->where('designer_user_id',$user_id);
    $this->db->where('order_id',$order_id);
    $this->db->where('status !=',1);
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->row();
    }else{
      return false;
    }
  }

  public function archived_order_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('is_archived',1);
    $this->db->where('designer_user_id',$user_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }
}
