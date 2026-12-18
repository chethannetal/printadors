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
    $this->db->where('status','active');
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

  public function designers_list($status=false){
    $this->db->select('*');
    $this->db->from('designers');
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

  public function designer_managers_list($status=false){
    $this->db->select('*');
    $this->db->from('designer_managers');
    if($status){
      $this->db->where('status', $status);
    }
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

  public function get_product_sub_category_by_name_id_new($cat_id,$name,$id=FALSE){
    $this->db->select('id');
    $this->db->where('name',$name);
    if($cat_id){
      $this->db->where('category_id ',$cat_id);
    }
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
  public function get_customer_latest_order($customer_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_id',$customer_id);
    $this->db->where('is_deleted',NULL);
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_customer_total_order_count($customer_id){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('customer_id',$customer_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_total_revenue_by_customer($customer_user_id){
    $this->db->select('sum(package_price) as total_revenue');
    $this->db->from('subscription');
    $this->db->where('status','active');
    $this->db->where('user_id',$customer_user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_total_order_by_customer($customer_id){
    $this->db->select('count(*) as total_order');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('customer_id',$customer_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_total_invoice_amount_customer($customer_id){
    $this->db->select('sum(grand_total) as invoice_amount');
    $this->db->from('invoices');
    $this->db->where('customer_id',$customer_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_customer_pending_order_count($customer_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('customer_id',$customer_id);
    $this->db->where('stage_status !=',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_customer_completed_order_count($customer_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('customer_id',$customer_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_customer_order_count($customer_id,$stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('customer_id',$customer_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_latest_order($designer_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('designer_id',$designer_id);
    $this->db->where('is_deleted',NULL);
    $this->db->limit(10);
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

  public function get_senior_designer_manager_total_order_count(){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('is_deleted',NULL);
    // $this->db->where('assigned_by',$dm_user_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_senior_designer_manager_pending_order_count($stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    // $this->db->where('assigned_by',$dm_user_id);
    $this->db->where('stage_status !=',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_senior_designer_manager_completed_order_count($stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    // $this->db->where('assigned_by',$dm_user_id);
    $this->db->where('stage_status',$stage_status);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_senior_designer_manager_order_count($stage_status){
    $this->db->select('count(id) as total');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    // $this->db->where('assigned_by',$dm_user_id);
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
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_latest_order_dashboard(){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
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

  public function get_invoices_dashboard(){
    $this->db->select('*');
    $this->db->from('invoices');
    $this->db->order_by('id','DESC');
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_total_revenue_dashboard(){
    $this->db->select('sum(package_price) as total_revenue');
    $this->db->from('subscription');
    $this->db->where('status','active');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_total_customer_dashboard(){
    $this->db->select('count(*) as customer');
    $this->db->from('customers');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_total_order_dashboard(){
    $this->db->select('count(*) as total_order');
    $this->db->from('orders');
    $this->db->group_start();
    $this->db->where('is_archived !=',1);
    $this->db->or_where('is_archived IS NULL');
    $this->db->group_end();
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_total_invoice_amount_dashboard(){
    $this->db->select('sum(grand_total) as invoice_amount');
    $this->db->from('invoices');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_notes($entity_id,$entity_type=FALSE){
    // $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notes');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    // $this->db->group_start();
    // if($user_id){
    //   $this->db->where('assign_to',$assign_to);
    // }
    // $this->db->or_where('added_by',$user_id);
    // $this->db->group_end();
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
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

  public function senior_designer_manager_details_with_address($designer_manager_id){
    $this->db->select('sdm.*,ad.address1,ad.address2,ad.city,ad.state,ad.country,l.location as city_name,ll.location as state_name,lll.location as country_name, ad.zipcode');
    $this->db->from('senior_designer_managers as sdm');
    $this->db->join('addresses as ad', 'ad.id = sdm.address_id', 'left');
    $this->db->join('location as l', 'l.slug = ad.city', 'left');
    $this->db->join('location as ll', 'll.slug = ad.state', 'left');
    $this->db->join('location as lll', 'lll.slug = ad.country', 'left');
    $this->db->where('sdm.id',$designer_manager_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function subscription_list(){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('subscribed',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function pay_as_go_list(){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('is_pay_as_you_go_selected',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_subscriber_details($str_sub_id){
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('stripe_subscription_id',$str_sub_id);
    $this->db->where('status','active');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_admin_unread_notification($limit=FALSE){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','admin');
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

  public function get_admin_notification($limit=FALSE,$starred=FALSE){
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','admin');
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

  public function get_customers(){
    $this->db->select('*');
    $this->db->from('customers');
    $query = $this->db->get();
    return $query->result();
  }

  public function customers_report($from_date = false, $to_date = false, $status = false, $subscription = false){
    $this->db->select('*');
    $this->db->from('customers');
    if($from_date){
      $from_date = date('Y-m-d', strtotime($from_date));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') >= ",$from_date);
    }
    if($to_date){
      $to_date = date('Y-m-d', strtotime($to_date));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') <= ",$to_date);
    }
    if($subscription==1){
      $this->db->where('subscribed',$subscription);
    }
    if($subscription==2){
      $this->db->where('is_pay_as_you_go_selected',1);
    }
    if($subscription==3){
      $this->db->group_start();
      $this->db->where("subscribed !=", 1);
      $this->db->or_where('subscribed',0);
      $this->db->or_where('subscribed','');
      $this->db->or_where('subscribed',NULL);
      $this->db->group_end();

      $this->db->group_start();
      $this->db->or_where("is_pay_as_you_go_selected !=", 1);
      $this->db->where('is_pay_as_you_go_selected',0);
      $this->db->or_where('is_pay_as_you_go_selected','');
      $this->db->or_where('is_pay_as_you_go_selected',NULL);
      $this->db->group_end();
    }
    if($status==1){
      $this->db->where('status',$status);
    }
    if($status==2){
      $this->db->where('status',0);
    }
    $this->db->order_by("id", "ASC");
    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }
  public function orders_report($filter_data=FALSE){
    $this->db->select('*');
    $this->db->from('orders');
    if(isset($filter_data['from_date']) && !empty($filter_data['from_date'])){
      $from_date = date('Y-m-d', strtotime($filter_data['from_date']));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') >= ",$from_date);
    }
    if(isset($filter_data['to_date']) && !empty($filter_data['to_date'])){
      $to_date = date('Y-m-d', strtotime($filter_data['to_date']));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') <= ",$to_date);
    }
    if(isset($filter_data['due_from_date']) && !empty($filter_data['due_from_date'])){
      $due_from_date = date('Y-m-d', strtotime($filter_data['due_from_date']));
      $this->db->where("DATE_FORMAT(due_date, '%Y-%m-%d') >= ",$due_from_date);
    }
    if(isset($filter_data['due_to_date']) && !empty($filter_data['due_to_date'])){
      $due_to_date = date('Y-m-d', strtotime($filter_data['due_to_date']));
      $this->db->where("DATE_FORMAT(due_date, '%Y-%m-%d') <= ",$due_to_date);
    }
    if(isset($filter_data['status']) && !empty($filter_data['status']) && ($filter_data['status']==1)){
      $this->db->where('status',$filter_data['status']);
    }
    if(isset($filter_data['status']) && !empty($filter_data['status']) && ($filter_data['status']==2)){
      $this->db->where('status',0);
    }
    if(isset($filter_data['stage_status']) && !empty($filter_data['stage_status'])){
      $this->db->where('stage_status',$filter_data['stage_status']);
    }

    if(isset($filter_data['customer']) && !empty($filter_data['customer'])){
      $this->db->where('customer_id',$filter_data['customer']);
    }
    if(isset($filter_data['designer']) && !empty($filter_data['designer'])){
      $this->db->where('designer_id',$filter_data['designer']);
    }
    if(isset($filter_data['design_approval_status']) && !empty($filter_data['design_approval_status'])){
      $this->db->where('approval_status',$filter_data['design_approval_status']);
    }
    $this->db->where('is_deleted',NULL);

    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }

  public function payments_report($filter_data = FALSE){
    $this->db->select('*');
    $this->db->from('invoices');
    if(isset($filter_data['from_date']) && !empty($filter_data['from_date'])){
      $from_date = date('Y-m-d', strtotime($filter_data['from_date']));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') >= ",$from_date);
    }
    if(isset($filter_data['to_date']) && !empty($filter_data['to_date'])){
      $to_date = date('Y-m-d', strtotime($filter_data['to_date']));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') <= ",$to_date);
    }
    if(isset($filter_data['customer']) && !empty($filter_data['customer'])){
      $this->db->where('customer_id',$filter_data['customer']);
    }

    if(isset($filter_data['payment_method']) && !empty($filter_data['payment_method'])){
      $this->db->where('payment_method',$filter_data['payment_method']);
    }

    $query = $this->db->get();
    // echo $this->db->last_query();
    return $query->result();
  }

  public function designers_report($from_date = false, $to_date = false, $status = false){
    $this->db->select('*');
    $this->db->from('designers');
    if($from_date){
      $from_date = date('Y-m-d', strtotime($from_date));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') >= ",$from_date);
    }
    if($to_date){
      $to_date = date('Y-m-d', strtotime($to_date));
      $this->db->where("DATE_FORMAT(date_added, '%Y-%m-%d') <= ",$to_date);
    }
    if($status==1){
      $this->db->where('status',$status);
    }
    if($status==2){
      $this->db->where('status',0);
    }
    $this->db->order_by("id", "ASC");
    $query = $this->db->get();
    return $query->result();
  }

  public function get_invoices_by_customer_id($customer_id){
    $this->db->select('*');
    $this->db->from('invoices');
    $this->db->where('customer_id',$customer_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function senior_designer_managers_list($status=false){
    $this->db->select('*');
    $this->db->from('senior_designer_managers');
    if($status){
      $this->db->where('status', $status);
    }
    $query = $this->db->get();
    return $query->result();
  }

  public function senior_designer_manager_details($senior_designer_manager_id){
    $this->db->select('*');
    $this->db->from('senior_designer_managers');
    $this->db->where('id',$senior_designer_manager_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function contractors_list(){
    $this->db->select('*');
    $this->db->from('contractors');
    $query = $this->db->get();
    return $query->result();
  }
  public function get_contractor_details($id){
    $this->db->select('*');
    $this->db->from('contractors');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function refferal_list($contractor_id,$status)
  {
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('contractors_id',$contractor_id);
    $this->db->where('status',$status);
    $query = $this->db->get();
    return $query->result();
  }
  public function refferal_signup_list($contractor_id,$status)
  {
    $this->db->select('customers.*');
    $this->db->from('referrals');
    $this->db->join('customers','customers.user_id = referrals.users_id');
    $this->db->where('referrals.contractors_id',$contractor_id);
    $this->db->where('referrals.status',$status);
    $query = $this->db->get();
    return $query->result();
  }
  public function refferal_subscribed_list($contractor_id,$status)
  {
    $this->db->select('subscription.*');
    $this->db->from('referrals');
    $this->db->join('subscription','subscription.user_id = referrals.users_id');
    $this->db->where('referrals.contractors_id',$contractor_id);
    $this->db->where('referrals.status',$status);
    $this->db->where('subscription.status','active');
    $query = $this->db->get();
    return $query->result();
  }
  public function refferal_renewed_list($contractor_id,$status)
  {
    $this->db->select('customers.*');
    $this->db->from('referrals');
    $this->db->join('customers','customers.user_id = referrals.users_id');
    $this->db->where('referrals.contractors_id',$contractor_id);
    $this->db->where('referrals.status',$status);
    $query = $this->db->get();
    return $query->result();
  }
  public function refferal_cancelled_list($contractor_id,$status)
  {
    $this->db->select('customers.*');
    $this->db->from('referrals');
    $this->db->join('customers','customers.user_id = referrals.users_id');
    $this->db->where('referrals.contractors_id',$contractor_id);
    $this->db->where('referrals.status',$status);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_customer_details_by_user_id($user_id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function contractor_invoice_list($contractor_id,$payment_status)
  {
    $this->db->select('*');
    $this->db->from('contractor_invoice');
    $this->db->where('contractors_id',$contractor_id);
    $this->db->where('payment_status',$payment_status);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_review_question_list(){
    $this->db->select('*');
    $this->db->from('review_questions');
    $query = $this->db->get();
    return $query->result();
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

  public function get_payments_list($contractor_invoice_id)
  {
    $this->db->select('*');
    $this->db->from('contractor_payment');
    $this->db->where('contractor_invoice_id',$contractor_invoice_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_invoice_det($inv_id)
  {
    $this->db->select('*');
    $this->db->from('contractor_invoice');
    $this->db->where('id',$inv_id);
    $query = $this->db->get();
    return $query->row();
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

  public function get_draft_orders_list($user_id){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    // $this->db->where('is_order_submitted', 1);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_quotation_by_customer_user_id($user_id){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->where('is_order_submitted', 1);
    // $this->db->where('quote_status', 'pending');
    // $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function list_coupons(){
    $this->db->select('*');
    $this->db->from('coupon');
    // $this->db->where('status','active');
    $list_coupon = $this->db->get();
    return $list_coupon->result();
  }

  public function get_coupon_details($id){
    $this->db->select('*');
    $this->db->from('coupon');
    $this->db->where('id',$id);
    $coupon = $this->db->get();
    return $coupon->row();
  }

  public function list_coupon_used_users($coupon_id){
    $this->db->select('*');
    $this->db->from('coupon_subscription_details');
    $this->db->where('coupon_id',$coupon_id);
    $list_coupon = $this->db->get();
    return $list_coupon->result();
  }
}
