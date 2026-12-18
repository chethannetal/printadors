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

  public function get_latest_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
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

  public function get_pending_for_approval_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status','pending_for_approval');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    // $this->db->limit(10);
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
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status','completed');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    // $this->db->limit(10);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_order_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status !=','completed');
    $this->db->where('stage_status !=','cancelled');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    // $this->db->limit(10);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  /** All invoices of the logged-in customer, newest first (customer panel v2 invoices page). */
  public function get_invoices_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('id, order_id, order_name, grand_total, payment_method, payment_status, date_added');
    $this->db->from('invoices');
    $this->db->where('customer_user_id', $user_id);
    $this->db->order_by('id', 'DESC');
    return $this->db->get()->result();
  }

  public function get_invoices_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('invoices');
    $this->db->where('customer_user_id',$user_id);
    $this->db->order_by('id','DESC');
    $this->db->limit(5);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_customer_contacts($entity_id,$entity_type){
    $this->db->select('*');
    $this->db->from('contacts');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->result();
  }

  public function update_contact_by_type($entity_id,$entity_type,$data){
    $update = $this->db->where('entity_id', $entity_id);
    $update = $this->db->where('entity_type', $entity_type);
    $update = $this->db->update('contacts', $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function get_customer_notification($limit=FALSE,$starred=FALSE){
    $customer_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','customer');
    $this->db->where('entity_id',$customer_id);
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
    return $query->result();
  }

  public function get_customer_unread_notification($limit=FALSE){
    $customer_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notification');
    $this->db->where('entity_type','customer');
    $this->db->where('entity_id',$customer_id);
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

  public function get_total_orders_for_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_orders_for_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status !=','completed');
    $this->db->where('is_deleted',NULL);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function reviews_ratings_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('reviews_ratings');
    $this->db->where('customer_user_id',$user_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_cancelled_orders(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status','cancelled');
    $this->db->where('is_deleted',NULL);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function check_is_customer_as_contractor($customer_user_id){
    $this->db->select('*');
    $this->db->from('contractors');
    $this->db->where('customer_user_id',$customer_user_id);
    $query = $this->db->get();
    if($query->row()){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_pending_for_approval_orders_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status','pending_for_approval');
    $this->db->where('is_deleted',NULL);
    $this->db->limit(5);
    $this->db->order_by('id','ASC');
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_pending_for_printable_file_dashboard(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('stage_status','pending_for_printable_file');
    $this->db->where('is_deleted',NULL);
    $this->db->limit(5);
    $this->db->order_by('id','ASC');
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_draft_quotes(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->where('is_order_submitted', NULL);
    // $this->db->where('order_type', 'pay_as_you_go');
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_pending_quotes(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->where('is_order_submitted', 1);
    $this->db->where('quote_status', 'pending');
    // $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_updated_quotes(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->where('is_order_submitted', 1);
    $this->db->where('quote_status', 'updated');
    // $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_declined_quotes(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->where('is_order_submitted', 1);
    $this->db->where('quote_status', 'declined');
    // $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_requested_additional_pending_final_file_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    $this->db->where('customer_user_id',$user_id);
    $this->db->where('status !=',1);
    $query = $this->db->get();
    if($query->row()){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_requested_additional_final_file_list($status=FALSE){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('additional_file_request_data');
    if($status == 1){
      $this->db->where('status',$status);
    }else{
      $this->db->where('status',0);
    }
    $this->db->where('customer_user_id',$user_id);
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
    $this->db->where('customer_user_id',$user_id);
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

  public function get_connection_by_user($user_id)
  {
      return $this->db
          ->where('user_id', $user_id)
          ->where('status', 1)
          ->order_by('id', 'DESC')
          ->get("shopify_connections")
          ->row();
  }

  public function check_is_product_created($design_id)
  {
      return $this->db
          ->where('design_id', $design_id)
          ->where('entity_type', 'design')
          ->get("ready_design_shopify_products")
          ->row();
  }

  public function check_is_order_product_created($design_id)
  {
    // echo "design id = $design_id";
      return $this->db
          ->where('design_id', $design_id)
          ->where('entity_type', 'order')
          ->get("ready_design_shopify_products")
          ->row();
  }
  public function get_customer_subscription_package(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('pack.*');
    $this->db->from('subscription as sub');
    $this->db->join('package as pack', 'pack.id = sub.package_id');
    $this->db->where('sub.user_id', $user_id);
    $this->db->where('sub.status', 'active');
    $query = $this->db->get();
    return $query->row();
  }

  /**
   * Check Shopify order limit for current subscription month.
   *
   * Supports:
   *  - Monthly Shopify packages
   *  - Annual Shopify packages
   *
   * For annual packages:
   * no_of_orders is applied separately for every
   * subscription month.
   */
  public function check_shopify_order_limit($user_id)
  {
      $now = new DateTime();


      /*
       * ---------------------------------------------------------
       * 1. Get active Shopify subscription + package
       * ---------------------------------------------------------
       */

      $this->db->select('
          s.id AS subscription_id,
          s.user_id,
          s.package_id,
          s.start_date,
          s.end_date,
          s.status AS subscription_status,
          s.renewal_type,

          p.name AS package_name,
          p.package_type,
          p.no_of_orders
      ');

      $this->db->from('subscription s');

      $this->db->join(
          'package p',
          'p.id = s.package_id',
          'inner'
      );

      $this->db->where(
          's.user_id',
          $user_id
      );

      $this->db->where(
          's.status',
          'active'
      );

      $this->db->where(
          'p.package_type',
          'shopify'
      );

      $this->db->where(
          's.start_date <=',
          $now->format('Y-m-d H:i:s')
      );

      $this->db->where(
          's.end_date >=',
          $now->format('Y-m-d H:i:s')
      );

      $this->db->order_by(
          's.id',
          'DESC'
      );

      $this->db->limit(1);

      $subscription =
          $this->db->get()->row();


      /*
       * ---------------------------------------------------------
       * 2. No active Shopify subscription
       * ---------------------------------------------------------
       */

      if (!$subscription) {

          return [

              'allowed' => false,

              'message' =>
                  'No active Shopify subscription found.',

              'order_count' => 0,

              'limit' => 0,

              'remaining' => 0,

              'is_shopify_package' => false
          ];
      }


      /*
       * ---------------------------------------------------------
       * 3. Get package order limit
       * ---------------------------------------------------------
       */

      $monthly_limit =
          (int)$subscription->no_of_orders;


      /*
       * If package has no order limit
       */

      if ($monthly_limit <= 0) {

          return [

              'allowed' => false,

              'message' =>
                  'No Shopify order limit is configured for this package.',

              'order_count' => 0,

              'limit' => 0,

              'remaining' => 0,

              'subscription_id' =>
                  $subscription->subscription_id,

              'package_id' =>
                  $subscription->package_id,
              'is_shopify_package' => true
          ];
      }


      /*
       * ---------------------------------------------------------
       * 4. Subscription dates
       * ---------------------------------------------------------
       */

      $subscription_start =
          new DateTime(
              $subscription->start_date
          );

      $subscription_end =
          new DateTime(
              $subscription->end_date
          );


      /*
       * ---------------------------------------------------------
       * 5. Calculate current subscription month
       * ---------------------------------------------------------
       *
       * This works for BOTH monthly and annual packages.
       *
       * Example:
       *
       * Start = 15-Jan
       *
       * Month 1 = 15-Jan → 14-Feb
       * Month 2 = 15-Feb → 14-Mar
       * Month 3 = 15-Mar → 14-Apr
       *
       */


      $months_elapsed =
          (
              ((int)$now->format('Y') -
               (int)$subscription_start->format('Y'))
              * 12
          )
          +
          (
              (int)$now->format('n') -
              (int)$subscription_start->format('n')
          );


      /*
       * If today's day is before the subscription
       * start day, current anniversary month has
       * not started yet.
       */

      if (
          (int)$now->format('d') <
          (int)$subscription_start->format('d')
      ) {

          $months_elapsed--;
      }


      if ($months_elapsed < 0) {

          $months_elapsed = 0;
      }


      /*
       * ---------------------------------------------------------
       * 6. Current subscription period START
       * ---------------------------------------------------------
       */

      $period_start =
          clone $subscription_start;


      if ($months_elapsed > 0) {

          $period_start->modify(
              '+' . $months_elapsed . ' months'
          );
      }


      /*
       * ---------------------------------------------------------
       * 7. Current subscription period END
       * ---------------------------------------------------------
       */

      $period_end =
          clone $period_start;

      $period_end->modify('+1 month');
      $period_end->modify('-1 second');


      /*
       * Never go beyond subscription end date.
       */

      if (
          $period_end > $subscription_end
      ) {

          $period_end =
              clone $subscription_end;
      }


      /*
       * ---------------------------------------------------------
       * 8. Count Shopify orders
       * ---------------------------------------------------------
       */

      $this->db->from('orders');

      $this->db->where(
          'customer_user_id',
          $user_id
      );

      // $this->db->where(
      //     'order_source',
      //     'shopify'
      // );

      $this->db->where(
          'date_added >=',
          $period_start->format(
              'Y-m-d H:i:s'
          )
      );

      $this->db->where(
          'date_added <=',
          $period_end->format(
              'Y-m-d H:i:s'
          )
      );


      /*
       * Don't count deleted orders.
       */

      $this->db->group_start()
    ->where('is_deleted', 0)
    ->or_where('is_deleted IS NULL', null, false)
    ->group_end();


      $order_count =
          $this->db->count_all_results();


      /*
       * ---------------------------------------------------------
       * 9. Calculate remaining orders
       * ---------------------------------------------------------
       */

      $remaining =
          $monthly_limit - $order_count;


      if ($remaining < 0) {

          $remaining = 0;
      }


      /*
       * ---------------------------------------------------------
       * 10. Limit reached
       * ---------------------------------------------------------
       */

      if (
          $order_count >= $monthly_limit
      ) {

          return [

              'allowed' => false,

              'message' =>
                  'You have reached your Shopify order limit of '
                  . $monthly_limit
                  . ' orders for this subscription month.',

              'order_count' =>
                  $order_count,

              'limit' =>
                  $monthly_limit,

              'remaining' =>
                  0,

              'period_start' =>
                  $period_start->format(
                      'Y-m-d H:i:s'
                  ),

              'period_end' =>
                  $period_end->format(
                      'Y-m-d H:i:s'
                  ),

              'subscription_id' =>
                  $subscription->subscription_id,

              'package_id' =>
                  $subscription->package_id,

              'package_name' =>
                  $subscription->package_name,

              'is_shopify_package' => true
          ];
      }


      /*
       * ---------------------------------------------------------
       * 11. Order allowed
       * ---------------------------------------------------------
       */

      return [

          'allowed' => true,

          'message' =>
              'Shopify order is allowed.',

          'order_count' =>
              $order_count,

          'limit' =>
              $monthly_limit,

          'remaining' =>
              $remaining,

          'period_start' =>
              $period_start->format(
                  'Y-m-d H:i:s'
              ),

          'period_end' =>
              $period_end->format(
                  'Y-m-d H:i:s'
              ),

          'subscription_id' =>
              $subscription->subscription_id,

          'package_id' =>
              $subscription->package_id,

          'package_name' =>
              $subscription->package_name,

          'is_shopify_package' => true
      ];
  }
}
