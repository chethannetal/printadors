<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Cronjob extends CI_Controller
{

  public function __construct()
  {
    parent::__construct();
    $this->load->model('CronModel');
    $this->load->model('CommonModel');

    require_once('application/libraries/stripe-php/init.php');
    if ($this->aauth->get_system_var('stripe_sandbox_mode')) {
      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_test_secret_key');
      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_test_publishable_key');
    } else {
      $this->stripe_secret_key = $this->aauth->get_system_var('stripe_live_secret_key');
      $this->stripe_publishable_key = $this->aauth->get_system_var('stripe_live_publishable_key');
    }

    if ($this->stripe_secret_key) {
      \Stripe\Stripe::setApiVersion('2020-03-02');
        \Stripe\Stripe::setApiKey("$this->stripe_secret_key");
    }
  }

  public function run_cron()
  {
    $this->CronModel->send_orders_review_mail();
  }

  public function update_payments(){
    $this->update_order_payment();
    $this->run_update_rush_order_payment();
  }

  public function update_order_payment(){
    $pending_temporary_order_payment_data = $this->CommonModel->get_pending_temporary_order_payment_data();
    echo "<pre>";
    print_r($pending_temporary_order_payment_data);
    echo "</pre>";
    foreach ($pending_temporary_order_payment_data as $list) {
      $payment_intent_id = $list->payment_intent_id;
      // $payment_intent_id = $this->input->get('payment_intent');
      if(isset($payment_intent_id) && !empty($payment_intent_id)){
        $stripe_secret_key = $this->stripe_secret_key;
        \Stripe\Stripe::setApiVersion('2020-03-02');
        \Stripe\Stripe::setApiKey("$stripe_secret_key");
        try{
          $intent = (isset($payment_intent_id) && !empty($payment_intent_id)) ? \Stripe\PaymentIntent::retrieve($payment_intent_id) : '';
          $charges = $intent->charges->data;
          // $status = $intent->status;
          $status = '';
          $failure_message = '';
          $payment_method = '';
          foreach($charges as $value){
            $payment_method = $value->payment_method_details->type;
            $order_id = $value->description;
            $status = $value->status;
            $failure_message = $value->failure_message;;
          }
        }catch (Exception $e){
        }

      }
      // $enc_order_temp_id = $this->input->get('order_temp_id');
      // $order_temp_id = (isset($order_id) && !empty($order_id)) ? $order_id : base64_decode($enc_order_temp_id);
      $order_temp_id = $list->id;

      if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending'))){
        $update_payment_status_data = array(
          'payment_intent_id' => $payment_intent_id,
          'payment_status' => $status
        );
        $this->CommonModel->update_data($order_temp_id,'order_temporary_data',$update_payment_status_data);
      }
      if(isset($status) && !empty($status) && ($status == 'succeeded')){

        $order_temporary_data = $this->CommonModel->get_order_temporary_data($order_temp_id);
        $order_details_temporary_data = $this->CommonModel->get_order_details_temporary_data($order_temp_id);
        $customer_details = $this->CommonModel->get_customer_details_by_user_id($order_temporary_data->customer_user_id);

        if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
          $invoice_data = array(
            'payment_intent_id' => $payment_intent_id,
            'payment_method' => $payment_method,
            'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
            'customer_user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
            // 'sub_total' => ((isset($order_temporary_data->sub_total) && !empty($order_temporary_data->sub_total)) ? $order_temporary_data->sub_total : ''),
            'priority_total' => ((isset($order_temporary_data->priority_total) && !empty($order_temporary_data->priority_total)) ? $order_temporary_data->priority_total : ''),
            // 'tax_total' => ((isset($order_temporary_data->tax_total) && !empty($order_temporary_data->tax_total)) ? $order_temporary_data->tax_total : ''),
            'grand_total' => ((isset($order_temporary_data->priority_total) && !empty($order_temporary_data->priority_total)) ? $order_temporary_data->priority_total : ''),
            'payment_status' => 1,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
          );
        }else{
          $invoice_data = array(
            'payment_intent_id' => $payment_intent_id,
            'payment_method' => $payment_method,
            'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
            'customer_user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
            'sub_total' => ((isset($order_temporary_data->sub_total) && !empty($order_temporary_data->sub_total)) ? $order_temporary_data->sub_total : ''),
            'priority_total' => ((isset($order_temporary_data->priority_total) && !empty($order_temporary_data->priority_total)) ? $order_temporary_data->priority_total : ''),
            'tax_total' => ((isset($order_temporary_data->tax_total) && !empty($order_temporary_data->tax_total)) ? $order_temporary_data->tax_total : ''),
            'grand_total' => ((isset($order_temporary_data->grand_total) && !empty($order_temporary_data->grand_total)) ? $order_temporary_data->grand_total : ''),
            'payment_status' => 1,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
          );
        }

        $invoice_id = $this->CommonModel->add_data($invoice_data,'invoices');
        $orders_ids = array();
        $orders_names = array();
        $order_display_data = array();
        foreach ($order_details_temporary_data as $odtd) {
          $order_name = ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : '');
          $sub_category_details = $this->CommonModel->get_sub_category_details($odtd->sub_category);
          $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));

          $order_data = array(
            'customer_user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
            'customer_id' => ((isset($odtd->customer_id) && !empty($odtd->customer_id)) ? $odtd->customer_id : ''),
            'first_name' => ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''),
            'last_name' => ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''),
            'email_id' => ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''),
            'phone_no' => ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''),
            'order_name' => ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : ''),
            // 'due_date' => $due_date,//((isset($odtd->due_date) && !empty($odtd->due_date)) ? $odtd->due_date : ''),
            'category' => ((isset($odtd->category) && !empty($odtd->category)) ? $odtd->category : ''),
            'sub_category' => ((isset($odtd->sub_category) && !empty($odtd->sub_category)) ? $odtd->sub_category : ''),
            'medium' => ((isset($odtd->medium) && !empty($odtd->medium)) ? $odtd->medium : ''),
            'width' => ((isset($odtd->width) && !empty($odtd->width)) ? $odtd->width : ''),
            'height' => ((isset($odtd->height) && !empty($odtd->height)) ? $odtd->height : ''),
            'sizes' => ((isset($odtd->sizes) && !empty($odtd->sizes)) ? $odtd->sizes : ''),
            'style' => ((isset($odtd->style) && !empty($odtd->style)) ? $odtd->style : ''),
            'orientation' => ((isset($odtd->orientation) && !empty($odtd->orientation)) ? $odtd->orientation : ''),

            'priority' => ((isset($odtd->priority) && !empty($odtd->priority)) ? $odtd->priority : ''),
            'is_rush_order' => ((isset($odtd->is_rush_order) && !empty($odtd->is_rush_order)) ? $odtd->is_rush_order : ''),
            // 'price' => ((isset($odtd->price) && !empty($odtd->price)) ? $odtd->price : ''),
            // 'tax' => ((isset($odtd->tax) && !empty($odtd->tax)) ? $odtd->tax : ''),
            // 'tax_amount' => ((isset($odtd->tax_amount) && !empty($odtd->tax_amount)) ? $odtd->tax_amount : ''),
            'priority_charge' => ((isset($odtd->priority_charge) && !empty($odtd->priority_charge)) ? $odtd->priority_charge : ''),
            // 'total' => ((isset($odtd->total) && !empty($odtd->total)) ? $odtd->total : ''),
            'payment_status' => 1,

            'description' => ((isset($odtd->description) && !empty($odtd->description)) ? $odtd->description : ''),
            'output_file' => ((isset($odtd->output_file) && !empty($odtd->output_file)) ? $odtd->output_file : ''),
            'approval_type' => ((isset($odtd->approval_type) && !empty($odtd->approval_type)) ? $odtd->approval_type : ''),
            'approval_email' => ((isset($odtd->approval_email) && !empty($odtd->approval_email)) ? $odtd->approval_email : ''),
            'approval_phone_no' => ((isset($odtd->approval_phone_no) && !empty($odtd->approval_phone_no)) ? $odtd->approval_phone_no : ''),
            'stage_status' => ((isset($odtd->stage_status) && !empty($odtd->stage_status)) ? $odtd->stage_status : ''),
            'approval_status' => 'pending',
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
            'invoice_id' => $invoice_id,
            // ai_tool and want_print are saved on the draft (order_temporary_data), not on its line items.
            'ai_tool' => (!empty($order_temporary_data->ai_tool) ? $order_temporary_data->ai_tool : ''),
            'want_print' => !empty($order_temporary_data->want_print) ? 1 : 0,
          );

          if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && ($customer_details->subscribed == 1)){
            $order_data['price'] = 0;
            $order_data['total'] = ((isset($odtd->priority_charge) && !empty($odtd->priority_charge)) ? $odtd->priority_charge : '');
            $order_data['due_date'] = ((isset($odtd->due_date_by_customer) && !empty($odtd->due_date_by_customer)) ? $odtd->due_date_by_customer : $due_date);
          }else{
            $order_data['price'] = ((isset($odtd->price) && !empty($odtd->price)) ? $odtd->price : '');
            $order_data['total'] = ((isset($odtd->total) && !empty($odtd->total)) ? $odtd->total : '');
            $order_data['due_date'] = $due_date;
          }

          $order_id = $this->CommonModel->add_data($order_data,'orders');

          if($order_id){
            if(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && ($customer_details->is_pay_as_you_go_selected == 1)){
              $pay_as_you_go_order_history_data = array(
                'order_temporary_data_id' => ((isset($order_temp_id) && !empty($order_temp_id)) ? $order_temp_id : ''),
                'customer_user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
                'order_id' => $order_id,
                'comments' => 'Payment has been done and order created',
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
                'status' => 1
              );
              $this->CommonModel->add_data($pay_as_you_go_order_history_data,'pay_as_you_go_order_history');
            }
            array_push($orders_ids,$order_id);
            $inv_order_name = ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : '');
            array_push($orders_names,$inv_order_name);
            $order_temporary_attachment = $this->CommonModel->get_order_temporary_attachment($odtd->id);

            foreach ($order_temporary_attachment as $ota) {
              $design_attachment_details = array(
                'user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
                'order_id' => $order_id,
                'order_name' => ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : ''),
                'entity_type' => 'order',
                'entity_id ' => $order_id,
                'path' =>((isset($ota->path) && !empty($ota->path)) ? $ota->path : ''),
                'description' => ((isset($ota->description) && !empty($ota->description)) ? $ota->description : ''),
                'date_added' => date('Y-m-d H:i:s'),
                'is_dropbox_uploaded' => ((isset($ota->is_dropbox_uploaded) && !empty($ota->is_dropbox_uploaded)) ? $ota->is_dropbox_uploaded : '')
              );
              $this->CommonModel->add_data($design_attachment_details,'attachments');
            }

            $this->CommonModel->delete_data_by_column('order_id', $order_id, 'order_temporary_attachment');

            $order_history_data = array(
              'order_id'=> $order_id,
              'description' => "Order has been Created",
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
              'status' => 1,
              'order_status' => "pending_for_assign",
            );
            $this->CommonModel->add_data($order_history_data, 'order_history');

            $notification_data = array(
              'entity_id' => 1,
              'entity_type' => 'admin',
              'description' => "Customer $customer_details->first_name has been Created Order name $order_name and Number $order_id",
              'date_added' => date('Y-m-d H:i:s'),
              'status' => 1,
            );
            $this->CommonModel->add_data($notification_data, 'notification');

            $notification_data2 = array(
              'entity_id' => $customer_details->id,
              'entity_type' => 'customer',
              'description' => "Customer $customer_details->first_name has been Created Order name $order_name and Number $order_id",
              'date_added' => date('Y-m-d H:i:s'),
              'status' => 1,
            );
            $this->CommonModel->add_data($notification_data2, 'notification');

            $order_display_data[] = array('order_id' => $order_id, 'order_name' => $odtd->order_name);

            // $template_id = $this->aauth->get_system_var('new_order_mail');
            // $to = $customer_details->email_id;

            // $attr = array(
            //   'CNAME' => ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : 'Customer'),
            //   'ORDERID' => ($order_id) ? $order_id : '',
            //   "MAIL"=> ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''),
            //   "DATEADDED" => date('Y-m-d H:i:s'),
            //   "DDATE" => $due_date,
            //   "YEAR" => date('Y'),
            // );

            // $this->aauth->send_transactional_mail($template_id, $to, $attr);
          }
        }
        $update_order_ids = (isset($orders_ids) && !empty($orders_ids)) ? (implode(', #', $orders_ids)) : '';
        $update_order_names = (isset($orders_names) && !empty($orders_names)) ? (implode(', ', $orders_names)) : '';
        $template_id = $this->aauth->get_system_var('new_order_mail');
        $to = $customer_details->email_id;

        $attr = array(
          'CNAME' => ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : 'Customer'),
          'ORDERID' => ($update_order_ids) ? $update_order_ids : '',
          "MAIL"=> ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''),
          "DATEADDED" => date('Y-m-d H:i:s'),
          // "DDATE" => $due_date,
          "YEAR" => date('Y'),
          'ORDERDATA' => ($order_display_data) ? $order_display_data : '',
        );

        $this->aauth->send_transactional_mail($template_id, $to, $attr);

        $this->aauth->send_transactional_mail($template_id, 'manju@a2zapp.com', $attr);

        $customer_name = ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '');
        $body_message = "Customer $customer_name has placed orders (#$update_order_ids).";
        $manju_phone = '+918884023456';
        // if($can_send_sms){
          try{
            if($body_message){
              //comment send email for testing by chethan
              $send = $this->aauth->send_twilio_sms($manju_phone, $body_message);
            }
          }

          catch (Exception $e){
            echo $e->getCode();

            if($e->getCode() == '21211'){
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  "Failed to send a message.The number $manju_phone is not a valid phone number.");
            }
            else{
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  "Failed to send a message.");
            }
          }

        $update_order_ids_to_invoice['order_id'] = $update_order_ids;
        $update_order_ids_to_invoice['order_name'] = $update_order_names;
        $this->CommonModel->update_data($invoice_id,'invoices',$update_order_ids_to_invoice);

        $this->CommonModel->delete_data_by_column('order_temporary_data_id', $order_temp_id, 'order_details_temporary_data');
        $this->CommonModel->delete_data($order_temp_id,'order_temporary_data');
      }

      if(isset($status) && !empty($status) && ($status == 'failed')){
        $update_payment_status_data = array(
          'payment_intent_id' => $payment_intent_id,
          'payment_status' => $status
        );
        $this->CommonModel->update_data($order_temp_id,'order_temporary_data',$update_payment_status_data);
      }
    }


  }

  public function run_update_rush_order_payment(){
    $pending_rush_order_list = $this->CommonModel->get_pending_rush_order_payment();
    foreach ($pending_rush_order_list as $list) {
      $payment_intent_id = $list->payment_intent_id;
      if(isset($payment_intent_id) && !empty($payment_intent_id)){
        $stripe_secret_key = $this->stripe_secret_key;
        \Stripe\Stripe::setApiVersion('2020-03-02');
        \Stripe\Stripe::setApiKey("$stripe_secret_key");
        try{
          $intent = (isset($payment_intent_id) && !empty($payment_intent_id)) ? \Stripe\PaymentIntent::retrieve($payment_intent_id) : '';
          $charges = $intent->charges->data;
          // $status = $intent->status;
          $status = '';
          $failure_message = '';
          $payment_method = '';
          foreach($charges as $value){
            $payment_method = $value->payment_method_details->type;
            $order_id = $value->description;
            $status = $value->status;
            $failure_message = $value->failure_message;;
          }
        }catch (Exception $e){
        }

      }
      // $enc_order_id = $this->input->get('order_id');
      // $order_id = (isset($order_id) && !empty($order_id)) ? $order_id : base64_decode($enc_order_id);

      $order_id = $list->id;

      if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending'))){
        $update_payment_status_data = array(
          'payment_intent_id' => $payment_intent_id,
          'rush_order_payment_status' => $status
        );
        $this->CommonModel->update_data($order_id,'orders',$update_payment_status_data);
      }
      if(isset($status) && !empty($status) && ($status == 'succeeded')){

        $order_data = $this->CommonModel->get_order_details($order_id);
        $customer_details = $this->CommonModel->get_customer_details_by_user_id($order_data->customer_user_id);
        if($order_data->stage_status == 'pending_for_assign'){
          $update_payment_status_data = array(
            'payment_intent_id' => $payment_intent_id,
            'rush_order_payment_status' => $status,
            'is_rush_order' => 1,
            // 'priority_charge' => $this->aauth->get_system_var('rush_order_amount')
          );
          $this->CommonModel->update_data($order_id,'orders',$update_payment_status_data);

          $rush_order_invoice_data = array(
            'order_id' => $order_id,
            'customer_user_id' => ($order_data->customer_user_id) ? $order_data->customer_user_id : '',
            'rush_order_amount' => $this->aauth->get_system_var('rush_order_amount'),
            'payment_intent_id' => $payment_intent_id,
            'rush_order_payment_status' => $status,
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => ($order_data->customer_user_id) ? $order_data->customer_user_id : '',
          );
          $this->CommonModel->add_data($rush_order_invoice_data,'rush_order_invoices');
        }

      }

      if(isset($status) && !empty($status) && ($status == 'failed')){
        $update_payment_status_data = array(
          'payment_intent_id' => $payment_intent_id,
          'rush_order_payment_status' => $status
        );
        $this->CommonModel->update_data($order_id,'orders',$update_payment_status_data);
        
      }
    }
  }

  public function send_completed_orders_mail(){
    $completed_date = date('Y-m-d', strtotime("-1 days"));
    $order_list = $this->CronModel->get_completed_order_for_the_day();
    $order_display_data = array();
    if($order_list){
      foreach ($order_list as $list) {
        $order_display_data[] = array('order_id' => $list->id, 'order_name' => $list->order_name, 'customer' => $list->first_name.' '.$list->last_name );
      }
      $template_id = $this->aauth->get_system_var('completed_order_intimation_mail');
      // $to = 'sunil.geechoo@gmail.com';
      $to = 'manju@a2zapp.com';

      $attr = array(
        "COMPLETEDDATE" => $completed_date,
        "YEAR" => date('Y'),
        'ORDERDATA' => ($order_display_data) ? $order_display_data : '',
      );

      $this->aauth->send_transactional_mail($template_id, $to, $attr);
    }
    
  }
}
