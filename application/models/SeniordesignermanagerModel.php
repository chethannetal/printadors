<?php

class SeniordesignermanagerModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function get_senior_designermanager_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('senior_designer_managers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_designer_managers($status=false){
    $this->db->select('*');
    $this->db->from('designer_managers');
    if($status){
      $this->db->where('status', $status);
    }
    // $this->db->where('status',1);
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

  public function designer_manager_details_by_user_id($designer_manager_user_id){
    $this->db->select('*');
    $this->db->from('designer_managers');
    $this->db->where('user_id',$designer_manager_user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_designers($status=false){
    $this->db->select('*');
    $this->db->from('designers');
    // $this->db->where('status',1);
    if($status){
      $this->db->where('status', $status);
    }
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

  public function get_designer_latest_order($designer_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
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

  public function get_designer_total_order_count($designer_id){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_pending_order_count($designer_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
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
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('designer_id',$designer_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_order_count($designer_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->where('designer_id',$designer_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_manager_total_order_count($dm_user_id){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$dm_user_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_manager_pending_order_count($dm_user_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$dm_user_id);
    $this->db->where('stage_status !=',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_manager_completed_order_count($dm_user_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$dm_user_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_manager_order_count($dm_user_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('assigned_by',$dm_user_id);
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
    // $this->db->group_start();
    // $this->db->where('assigned_by',$user_id);
    // $this->db->or_where('assigned_by',NULL);
    // $this->db->group_end();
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
    $this->db->where('is_deleted',NULL);
    // $this->db->where('assigned_by',$user_id);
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
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    $this->db->group_start();
    $this->db->where('assigned_by',$user_id);
    $this->db->or_where('assigned_by',NULL);
    $this->db->group_end();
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

  public function get_count_of_rush_order($id=false){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    // $this->db->group_start();
    // $this->db->where('assigned_by',$user_id);
    // $this->db->or_where('assigned_by','');
    // $this->db->or_where('assigned_by',NULL);
    // $this->db->group_end();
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

  public function get_request_for_cancel_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('drfc.*,des.first_name as des_fname,des.last_name as des_lname,dm.first_name as dm_fname,dm.last_name as dm_lname');
    $this->db->from('designer_request_for_cancel as drfc');
    $this->db->join('designers as des', 'des.user_id = drfc.added_by', 'left');
    $this->db->join('designer_managers as dm', 'dm.user_id = drfc.request_to', 'left');
    // $this->db->where('request_to',$user_id);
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
    $this->db->select('drfc.*,des.first_name as des_fname,des.last_name as des_lname,dm.first_name as dm_fname,dm.last_name as dm_lname');
    $this->db->from('designer_request_for_cancel as drfc');
    $this->db->join('designers as des', 'des.user_id = drfc.added_by', 'left');
    $this->db->join('designer_managers as dm', 'dm.user_id = drfc.request_to', 'left');
    $this->db->where('drfc.status','pending');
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
    $this->db->select('drfc.*,des.first_name as des_fname,des.last_name as des_lname,dm.first_name as dm_fname,dm.last_name as dm_lname');
    $this->db->from('designer_request_for_cancel as drfc');
    $this->db->join('designers as des', 'des.user_id = drfc.added_by', 'left');
    $this->db->join('designer_managers as dm', 'dm.user_id = drfc.request_to', 'left');
    $this->db->where('drfc.status!=','pending');
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();
      return $query->result();
    }else{
      return false;
    }
  }

  public function designer_manager_details_with_address($designer_manager_id){
    $this->db->select('dm.*,ad.address1,ad.address2,ad.city,ad.state,ad.country,l.location as city_name,ll.location as state_name,lll.location as country_name, ad.zipcode');
    $this->db->from('designer_managers as dm');
    $this->db->join('addresses as ad', 'ad.id = dm.address_id', 'left');
    $this->db->join('location as l', 'l.slug = ad.city', 'left');
    $this->db->join('location as ll', 'll.slug = ad.state', 'left');
    $this->db->join('location as lll', 'lll.slug = ad.country', 'left');
    $this->db->where('dm.id',$designer_manager_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_pending_order_for_designer_manager($designer_manager_user_id){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->where('assigned_by',$designer_manager_user_id);
    $this->db->where('stage_status !=','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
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

  public function get_category_details($id){
    $this->db->select('*');
    $this->db->from('pcategory');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function sub_category_list(){
    $this->db->select('*');
    $this->db->from('psub_category');
    $query = $this->db->get();
    return $query->result();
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

  public function get_request_for_cancel_data_by_order($order_id){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_request_for_cancel');
    // $this->db->where('request_to',$user_id);
    $this->db->where('order_id',$order_id);
    $query = $this->db->get();
    if($query->row()){
      // echo $this->db->last_query();die();
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_review_question_list(){
    $this->db->select('*');
    $this->db->from('review_questions');
    $query = $this->db->get();
    return $query->result();
  }

  public function get_answers_by_question_id($question_id){
    $this->db->select('*');
    $this->db->from('review_answers');
    $this->db->where('question_id',$question_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_question_name($question,$question_id=false){
    $this->db->select('id');
    $this->db->where('question',$question);
    if($question_id){
      $this->db->where('id !=',$question_id);
    }
    $this->db->from('review_questions');
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
    }else{
      return false;
    }
  }

  public function get_answer_name_with_question_id($answer,$question_id,$answer_id=false){
    $this->db->select('id');
    $this->db->from('review_answers');
    $this->db->where('answer',$answer);
    $this->db->where('question_id',$question_id);
    if($answer_id){
      $this->db->where('id !=',$answer_id);
    }
    $query = $this->db->get();
    if($query->row()){
      return $query->row()->id;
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
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    // $this->db->group_start();
    // $this->db->where('assigned_by',$user_id);
    // $this->db->or_where('assigned_by','');
    // $this->db->or_where('assigned_by',NULL);
    // $this->db->group_end();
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
    // $this->db->where('assigned_by',$user_id);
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
    // $this->db->group_start();
    // $this->db->where('assigned_by',$user_id);
    // $this->db->or_where('assigned_by','');
    // $this->db->or_where('assigned_by',NULL);
    // $this->db->group_end();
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
    // $this->db->where('assigned_by',$user_id);
    $this->db->where('stage_status','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_unpaid_orders(){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('is_order_submitted',1);
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_pending_quotes(){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('is_order_submitted',1);
    $this->db->where('quote_status','pending');
    $this->db->where('order_type','pay_as_you_go');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_updated_quotes(){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('is_order_submitted',1);
    $this->db->where('quote_status','updated');
    $this->db->where('order_type','pay_as_you_go');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_declined_quotes(){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('is_order_submitted',1);
    $this->db->where('quote_status','declined');
    $this->db->where('order_type','pay_as_you_go');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_requested_additional_pending_final_file_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    // $this->db->where('design_manager_user_id',$user_id);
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
    // $this->db->where('design_manager_user_id',$user_id);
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
    // $this->db->group_start();
    // $this->db->where('assigned_by',$user_id);
    // $this->db->or_where('assigned_by',NULL);
    // $this->db->group_end();
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }
}
