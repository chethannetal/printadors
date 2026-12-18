<?php

class CronModel extends CI_Model
{
	public $curl_headers;
    public function __construct()
    {
        parent::__construct();
    }

    public function send_orders_review_mail(){
      $previous_day_date = date('Y-m-d', strtotime("-1 days"));
      // echo "date : $previous_day_date";
      $get_completed_orders_on_date = $this->get_completed_orders_on_date($previous_day_date);
      if($get_completed_orders_on_date){
        foreach ($get_completed_orders_on_date as $key => $value) {
          // $user_data = '';
          // $user_data = $this->aauth->get_user($value->customer_user_id);
          $order_id = base64_encode($value->id);
          $mobile_review_link = base_url().'review?id='.$order_id.'&reviews=1';
          // $mobile_review_link1 ='review/'.$order.'/'.$order_id;
          $body = '';
          // $body = "Dear $value->first_name, \n Please Click $mobile_review_link to review your order.";
          $body = "Hi $value->first_name, We value your feedback.  Please take a moment to share your thoughts by clicking on the link below: \n\n $mobile_review_link";
          if(isset($value->phone_no) && !empty($value->phone_no)){
            $this->aauth->send_twilio_sms($value->phone_no, $body);
          }

          $review_link = substr(base_url(), 8).'review?id='.$order_id.'&reviews=1';

          $template_id = $this->aauth->get_system_var('order_review_mail');
          $attr = array(
            "CNAME"=> $value->first_name,
            "ORDERNAME"=> $value->order_name,
            "ORDERID" => $order_id,
            "REVIEWLINK" => $review_link
          );
          $this->aauth->send_transactional_mail($template_id, $value->email_id, $attr);
          $update_data = array(
            'is_review_mail_sent' => 1
          );
          $updated = $this->update_data($value->id,'orders',$update_data);
          echo $updated;
        }
      }
    }

    public function get_completed_orders_on_date($previous_day_date){
      $this->db->select('*');
      $this->db->from('orders');
      $this->db->where('stage_status','completed');
      $this->db->where('completed_date',$previous_day_date);
      // $this->db->where('is_review_mail_sent != ',1);
      $this->db->group_start();
      $this->db->where('is_review_mail_sent !=',1);
      $this->db->or_where('is_review_mail_sent IS NULL');
      $this->db->group_end();
      $query = $this->db->get();
      if($query->row()){
        return $query->result();
      }else{
        return false;
      }
    }

    public function update_data($data_id,$table,$data){
      $update = $this->db->where('id', $data_id);
      $update = $this->db->update($table, $data);
      if ($update) {
          return true;
      }
      return false;
    }

    public function get_completed_order_for_the_day(){
      $previous_day_date = date('Y-m-d', strtotime("-1 days"));
      $this->db->select('id,order_name,first_name,last_name');
      $this->db->from('orders');
      $this->db->where('stage_status','completed');
      $this->db->where('completed_date',$previous_day_date);
      $query = $this->db->get();
      if($query->row()){
        return $query->result();
      }else{
        return false;
      }
    }

}
