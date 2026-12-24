<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Stripe_payment extends CI_Controller
{
    public $admin_theme;
    public $site_theme;
    public $trial_period_days;
    public $stripe_secret_key;
    public $stripe_publishable_key;
    public $sendinblue_base_url;
    public $sendinblue_api_key;
    public function __construct()
    {
        parent::__construct();
        $this->site_theme = $this->aauth->get_system_var('site_theme');
        $this->admin_theme = $this->aauth->get_system_var('admin_theme');
        $this->trial_period_days = $this->aauth->get_system_var('trial_period_in_days');
        $this->lang->load('aauth_lang', 'english');
        $this->load->model('CommonModel');

        $this->sendinblue_base_url = $this->aauth->get_system_var('sendinblue_base_url');
        $this->sendinblue_api_key = $this->aauth->get_system_var('sendinblue_api_key');

        $params = array('base_url'=>$this->sendinblue_base_url,'api_key'=>$this->sendinblue_api_key,'timeout'=>'');

        // $params = array('base_url'=>'https://api.sendinblue.com/v2.0','api_key'=>'JNyb9nV203mxwEPq','timeout'=>'');
        $this->load->library('Mailin', $params);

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
            \Stripe\Stripe::setApiKey($this->stripe_secret_key);
        }
    }
    public function check_login()
    {
        if (!$this->aauth->is_loggedin()) {
            redirect('login');
        }
    }
    public function stripe_hook()
    {
        $postdata = @file_get_contents('php://input');
        $event_json = json_decode($postdata);

        $event_id = $event_json->id;

        //$event = Stripe_Event::retrieve($event_id);
        $event = \Stripe\Event::retrieve($event_id);


        if ($event->type == 'invoice.payment_succeeded') {
            $e_data = $event->data->object;
            foreach ($e_data->lines->data as $invoicedata) {
                $price_id = $invoicedata->plan->id;
            }
            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_invoice_payment($event->data->object);
            }

        }

        if ($event->type == 'customer.subscription.created') {
            $e_data = $event->data->object;
            foreach ($e_data->items->data as $invoicedata) {
                $price_id = $invoicedata->plan->id;
            }
            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_customer_subscription_created($event->data->object);
            }
        }


        if ($event->type == 'customer.subscription.updated') {
            $e_data = $event->data->object;
            foreach ($e_data->items->data as $invoicedata) {
                $price_id = $invoicedata->plan->id;
            }
            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_customer_subscription_updated($event->data);
            }
        }

        if ($event->type == 'charge.succeeded') {
            sleep(10);
            $stripe_customer_id = $event->data->object->customer;
            $charge_id = $event->data->object->id;

            $invoice_id = $event->data->object->invoice;
            // Order payments and other one-off charges have no invoice: nothing to record here.
            if (empty($invoice_id)) { return; }
            $invoice = \Stripe\Invoice::retrieve($invoice_id);
            foreach ($invoice->lines->data as $key => $value) {
                $price_id = $value->price->id;
                $subscription_id = $value->subscription;
            }


            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_charge_succeeded($event->data->object);
            }
        }
        if ($event->type == 'charge.failed') {
            $invoice_id = $event->data->object->invoice;
            $invoice = \Stripe\Invoice::retrieve($invoice_id);
            foreach ($invoice->lines->data as $key => $value) {
                $price_id = $value->price->id;
            }

            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_charge_failed($event->data->object,$price_id);
            }
        }
        if ($event->type == 'customer.subscription.deleted') {
            $e_data = $event->data->object;
            foreach ($e_data->items->data as $invoicedata) {
                $price_id = $invoicedata->plan->id;
            }
            $package = $this->CommonModel->get_package_by_price_id($price_id);
            if($package){
                $this->email_customer_subscription_canceled($event->data->object);
            }
        }



        // if ($event->type == 'payment_intent.succeeded') {
        //     $intent = $event->data->object;
        //     $this->customer_order_payment_succeeded($event->data->object, $event->data->object->id);
        //     // printf("Succeeded: %s", $intent->id);
        //     // http_response_code(200);
        //     // exit();
        // }

        // if ($event->type == 'payment_intent.processing') {

        // }

        // if ($event->type == 'payment_intent.payment_failed') {
        //     $intent = $event->data->object;
        //     $this->customer_order_payment_failed($event->data->object, $event->data->object->id);
        //     // $error_message = $intent->last_payment_error ? $intent->last_payment_error->message : "";
        //     // printf("Failed: %s, %s", $intent->id, $error_message);
        //     // http_response_code(200);
        //     // exit();
        // }



        // if ($event->type == 'invoice.payment_failed') {
        //     $this->email_invoice_payment_failed($event->data->object);
        // }

        // if ($event->type == 'source.canceled') {
        //     $this->email_source_canceled($event->data->object);
        // }

        // if ($event->type == 'account.application.deauthorized') {
        //     $this->email_account_application_deauthorized($event->data->object);
        // }
    }
    public function email_invoice_payment($invoice)
    {
        // $customer = Stripe_Customer::retrieve($invoice->customer);
        foreach ($invoice->lines->data as $invoicedata) {
            $price_id = $invoicedata->plan->id;
        }
        $charge_id = $invoice->charge;

        $customer = \Stripe\Customer::retrieve($invoice->customer);

        $subid = $invoice->subscription;
        $stripe_subscription_id = $subid;

        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);

        $user_id = $customer_details->user_id;

        $stripe_customer_id =  $customer_details->stripe_customer_id;
        $package = $this->CommonModel->get_package_by_price_id($price_id);

        $subscriptiondata = \Stripe\Subscription::retrieve($subid);
        $start_date = date("Y-m-d", $subscriptiondata->current_period_start);
        $end_date = date("Y-m-d", $subscriptiondata->current_period_end);

        // Each billing period is recorded once, however many times Stripe delivers invoice.payment_succeeded.
        $lock_key = 'invoice_' . $invoice->id;
        $this->_webhook_lock($lock_key);
        $already = $this->db->where('stripe_subscription_id', $stripe_subscription_id)
                            ->where('start_date', $start_date)
                            ->where('price_id', $price_id)   // a package change in the same period is still recorded
                            ->count_all_results('subscription');
        if ($already > 0) {
            $this->_webhook_unlock($lock_key);
            return;
        }

        $status = $subscriptiondata->status;
        if ($status =='trialing') {
            $renewal_type = 'trialing';
        }
        if ($status =='active') {
            $renewal_type = 'paid';
        }
        $date_added = date('Y-m-d H:i:s');

        $coupon_code = '';
        $is_coupon_applied = '';
        $discount_id = '';
        $times_redeemed = '';
        if(isset($invoice->discount->id) && !empty($invoice->discount->id)){
            $is_coupon_applied = 1;
            $discount_id = $invoice->discount->id;
            $coupon_code = $invoice->discount->coupon->id;
            $times_redeemed = $invoice->discount->coupon->times_redeemed;
        }
        $coupon_code_data = ($coupon_code) ? $this->CommonModel->get_coupon_by_coupon_code($coupon_code) : '';

        $data_subscription = array(
            'user_id' => $user_id,
            'stripe_subscription_id' => $stripe_subscription_id,
            'date_added' => $date_added,
            'package_name' => $package->name,
            'package_id' => $package->id,
            'package_price' => $package->price,
            'start_date' => $start_date,//date('Y-m-d', $start_date),
            'end_date' => $end_date,//date('Y-m-d', $end_date),
            'status' => "active",
            'renewal_type' => $renewal_type,
            'price_id' => $price_id,
            'stripe_card_id' => $customer->sources->data[0]->id,
            'is_coupon_applied' => $is_coupon_applied, // newly added lines for coupon entries
            'coupon_id' => (isset($coupon_code_data->id) && !empty($coupon_code_data->id)) ? $coupon_code_data->id : '', // newly added lines for coupon entries
            'coupon_code' => $coupon_code, // newly added lines for coupon entries
            'paid_price' => ((isset($invoice->amount_paid) && !empty($invoice->amount_paid)) ? ($invoice->amount_paid/100) : ''), // newly added lines for coupon entries
        );
        //$this->UserModel->add_data($data_subscription,'subscription');

        $data_subscription_payment = array(
            'user_id' => $user_id,
            'date_added' => $date_added,
            'package_name' => $package->name,
            'package_id' => $package->id,
            'amount' => $package->price,
            'payment_method' => "Stripe",
            'current_period_end' => $end_date,//date('Y-m-d', $end_date),
            'transaction_id' => $charge_id,
            'price_id' => $price_id,
            'stripe_card_id' => $customer->sources->data[0]->id
        );
        // $this->CommonModel->add_data($data_subscription_payment,'subscription_payment');


        if ($stripe_customer_id) {
            $subscriptions = $this->CommonModel->get_subscription_by_user_id($user_id);
            if (!empty($subscriptions)) {
                $subscription_data = array('status' => 'expired');
                $this->CommonModel->update_subscription($subscription_data, $user_id, $subscriptions->id);
                // $this->SubscriptionModel->update_subscription($subscription_data, $user_id);
             }

             $result = $this->CommonModel->add_data($data_subscription,'subscription');
             $this->_webhook_unlock($lock_key);

            $customer_data = array(
                'stripe_subscription_id' => $stripe_subscription_id,
                'stripe_customer_id' => $customer->id,
                'stripe_customer_email' => $customer->email,
                'stripe_card_id' => $customer->sources->data[0]->id,
                'subscribed' => 1,
                'is_pay_as_you_go_selected' => 0
                // 'is_trial_period_used' => 1
            );
            $this->CommonModel->update_data($customer_details->id,'customers',$customer_data);

            $current_package = $this->CommonModel->list_package_details_user($user_id);
            if (!empty($current_package)) {
                 $current_package_id= $this->CommonModel->get_package_details_by_package_name($current_package->package_id);
                 $change_package_request_status_zero = $this->CommonModel->get_all_package_requested_to_status_zero($user_id);

                 if (!empty($change_package_request_status_zero)) {
                     $change_package_request_status_update = array('status' => 1);
                     $this->CommonModel->update_change_package_request($change_package_request_status_update, $user_id);
                 }
                //  $this->SubscriptionModel->add_change_package_request($package_change_request);
             }
         }
    }
    public function email_customer_subscription_created($subscription)
    {
        //$customer = Stripe_Customer::retrieve($subscription->customer);
        $customer = \Stripe\Customer::retrieve($subscription->customer);
        $to = $customer->email;
        $renewal_date = date("m/d/Y", $subscription->current_period_end);
        // $template_id = $this->aauth->get_system_var('subscription_created');
        $template_id = $this->aauth->get_system_var('new_subscription_mail');

        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
        $bid_search = preg_replace('#^https?://#', '', rtrim(base_url().'search','/'));
        $quote_request =  preg_replace('#^https?://#', '', rtrim(base_url().'user/quote_request','/'));
        $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);

        $package = $this->CommonModel->get_package_by_price_id($subscription->plan->id);

        $attr = array(
            "SNAME"=> $customer_details->first_name,
            "PACKNAME"=> $package->name,
            "PTYPE"=> "Printador application Usage",
            "EMAIL"=> $to,
            "RDATE"=> $renewal_date,
            "YEAR" => date('Y'),
            "PERIOD" => $package->time_period."month",
            "AMOUNT" => $package->price,
            // "DATEADDED" => date('Y-m-d H:i:s'),
            "DATEADDED" => date('m/d/y'),
            "RDATE" => $renewal_date
        );
        $this->aauth->send_transactional_mail($template_id, $to, $attr);

    }
    public function email_customer_subscription_updated($subscription_update){
        $subscription = $subscription_update->object;
        $customer = \Stripe\Customer::retrieve($subscription->customer);
        $to = $customer->email;
        $renewal_date = gmdate("m/d/Y", $subscription->current_period_end);

        $template_id = $this->aauth->get_system_var('subscription_updated_mail');

        $customer_details = $this->CommonModel->get_userid_through_subscription($subscription->id);
        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
        $bid_search = preg_replace('#^https?://#', '', rtrim(base_url().'search','/'));
        $quote_request =  preg_replace('#^https?://#', '', rtrim(base_url().'user/quote_request','/'));
        $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));

        $old_pname  = $this->CommonModel->get_user_old_package_details($customer_details->user_id);
        // $old_package_name =  $old_pname->name;
        $old_package_name =  (isset($old_pname->name) && !empty($old_pname->name)) ? $old_pname->name : '';

        $previous_attributes = $subscription_update->previous_attributes;
        $previous_plan_id = '';
        $previous_plan_name = '';
        if(isset($previous_attributes->plan->id)){
            $previous_plan_id =   $previous_attributes->plan->id;
            //$previous_plan_name = $previous_attributes->plan->name;
        }

        $newpackage = $this->CommonModel->get_package_by_price_id($subscription->plan->id);

        $subscriptiondata = \Stripe\Subscription::retrieve($subscription->id);

        $package = $this->CommonModel->get_package_by_price_id($previous_plan_id);
        $previous_plan_name = $package->name;
        if(!empty($previous_plan_id)){
            if($previous_plan_id != $subscription->plan->id){
                $attr = array(
                    "NAME"=> $customer_details->first_name,
                    "NEWPACKAGE"=> $newpackage->name,
                    "CURRENTPACKAGE"=> $old_package_name,
                    "PTYPE"=> "Printador application Usage",
                    "EMAIL"=> $to,
                    "RDATE"=> date('m-d-Y', $subscription->current_period_end),
                    "DATEADDED"=> date('m-d-Y', $subscriptiondata->current_period_start),
                    "YEAR" => date('Y'),
                    "PERIOD" => $newpackage->time_period."month",
                );

                $this->aauth->send_transactional_mail($template_id, $to, $attr);

                $to_admin = ($this->aauth->get_system_var('admin_email_id'))? $this->aauth->get_system_var('admin_email_id') : 'manju@geechoo.com';
                $admin_attr = array(
                    "CNAME"=> $customer_details->first_name,
                    "NEWPACKAGENAME"=> $newpackage->name,
                    "CURRENTPACKAGENAME"=> $old_package_name,
                    "PTYPE"=> "Printador application Usage",
                    "CEMAIL"=> $to,
                    "RDATE"=> date('m-d-Y', $subscription->current_period_end),
                    "YEAR" => date('Y'),
                    "PERIOD" => $newpackage->time_period."month",
                    "SUBSCRIPTIONID" => $subscription->id
                );
                $template_id_mail = $this->aauth->get_system_var('admin_package_change_mail_notification');
                // $this->send_sendinblue_mail($template_id_mail, $to_admin, $attr);
                $this->aauth->send_transactional_mail($template_id_mail, $to_admin, $admin_attr);

            }
            // }
            $user_id = $customer_details->user_id;
            $stripe_customer_id =  $customer_details->stripe_customer_id;
            //$stripe_customer_id =  $this->aauth->get_user_var('stripe_customer_id', $user_id->user_id);
           // echo $stripe_customer_id;die();
            $price_id = $subscription->plan->id;
            $package = $this->CommonModel->get_package_by_price_id($price_id);

            $subscriptiondata = \Stripe\Subscription::retrieve($subscription->id);
            $start_date = date("Y-m-d", $subscriptiondata->current_period_start);
            $end_date = date("Y-m-d", $subscriptiondata->current_period_end);
            $status = $subscriptiondata->status;
            if ($status =='trialing') {
                $renewal_type = 'trialing';
            }
            if ($status =='active') {
                $renewal_type = 'paid';
            }
            $date_added = date('Y-m-d H:i:s');

            $coupon_code = '';
            $is_coupon_applied = '';
            $discount_id = '';
            $times_redeemed = '';
            if(isset($subscription_update->discount->id) && !empty($subscription_update->discount->id)){
                $is_coupon_applied = 1;
                $discount_id = $subscription_update->discount->id;
                $coupon_code = $subscription_update->discount->coupon->id;
                $times_redeemed = $subscription_update->discount->coupon->times_redeemed;
            }
            $coupon_code_data = ($coupon_code) ? $this->CommonModel->get_coupon_by_coupon_code($coupon_code) : '';
            $invoice_id = (isset($subscription_update->latest_invoice) && !empty($subscription_update->latest_invoice)) ? $subscription_update->latest_invoice : '';
            if($invoice_id){
                $invoice_data = \Stripe\Invoice::retrieve($invoice_id);
            }

            $subscription_data_to_table = array(
              'user_id' => $user_id,
              'stripe_subscription_id' => $subscription->id,
              'date_added' => $date_added,
              'package_name' => $newpackage->name,
              'package_id' => $newpackage->id,
              'package_price' => $newpackage->price,
              'start_date' => $start_date,
              'end_date' => $end_date,
              'status' => "active",
              'renewal_type' => $renewal_type,
              'price_id' => $price_id,
              'stripe_card_id' => $customer->sources->data[0]->id,
              'is_coupon_applied' => $is_coupon_applied, // newly added lines for coupon entries
              'coupon_id' => (isset($coupon_code_data->id) && !empty($coupon_code_data->id)) ? $coupon_code_data->id : '', // newly added lines for coupon entries
              'coupon_code' => $coupon_code, // newly added lines for coupon entries
              'paid_price' => ((isset($invoice_data->amount_paid) && !empty($invoice_data->amount_paid)) ? ($invoice_data->amount_paid/100) : ''), // newly added lines for coupon entries
            );
            if ($stripe_customer_id) {

                $subscriptions = $this->CommonModel->get_subscription_by_user_id($user_id);

                if (!empty($subscriptions)) {
                    $subscription_data = array('status' => 'expired');
                    $this->CommonModel->update_subscription($subscription_data, $user_id, $subscriptions->id);
                    // log_message('debug', 'Expired the current subscription($subscription->id).');
                }
                $result = $this->CommonModel->add_data($subscription_data_to_table,'subscription');

            }
            $change_request = array(
                'status' => 1
            );
            $this->CommonModel->update_change_package_request($change_request, $user_id->user_id);
        }
    }

    public function send_test_mail(){
        $to = 'sunil.geechoo@gmail.com';
        echo $template_id = $this->aauth->get_system_var('subscription_renewal');

        $user_first_name = 'sunil';
        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));

        $attr = array(
            "NAME"=> $user_first_name,
            "PTYPE"=> "Printador application Usage",
            "PACKNAME"=>'Test',
            "PAMOUNT"=> 15,
            "EMAIL"=> $to,
            "TRANSACTIONID"=> '111111111111111',
            "READMOREHOME" => $home_page,
            "YEAR" => date('Y')
        );
        // $this->send_sendinblue_mail($template_id, $to, $attr);
        $this->aauth->send_transactional_mail($template_id, $to, $attr);
    }
    public function test_event(){
        $invoice = \Stripe\Invoice::retrieve('in_1SRxvnRobrT9CdBqJX5du2qh');
        $charge = \Stripe\Charge::retrieve('ch_3SRysbRobrT9CdBq0nsPfmTk');
        echo "<pre>";
        print_r($invoice);
         print_r($charge);
         echo "</pre>";
         die();
        //\Stripe\Subscription::retrieve
        $subscriptiondata = \Stripe\Subscription::retrieve('sub_1PYQUBRobrT9CdBqwohUDc9A');
        echo "<pre>";
         print_r($subscriptiondata);
         echo "</pre>";
         die();

        // $start_date = date("Y-m-d H:i:s", $subscriptiondata->current_period_start);
        // $end_date = date("Y-m-d H:i:s", $subscriptiondata->current_period_end);
        // $event = \Stripe\Event::retrieve('evt_1JXO2gHdO6XFpGu6Heq5lw45'); //  invoice pyment succeeded
        // $subscription_data = \Stripe\Subscription::retrieve('sub_KBlZX3Gag3xmPP');
        // $event = \Stripe\Event::retrieve('evt_3JYpvBHdO6XFpGu61AD40EyX'); // charge successded
        // $invoice_succeeded_event = \Stripe\Event::retrieve('evt_1JYTRrHdO6XFpGu6OAWHKI95');
        $event_charge_failed = \Stripe\Event::retrieve('evt_3OI6wJJgJnTCQtgX1bFCSwqC'); // charge failed
        // // $customer = \Stripe\Customer::retrieve('cus_JHrn5chQy29ACH');
        // $e_data = $event->data->object;
        // $customer = \Stripe\Customer::retrieve('cus_KBkY3pUpQPuFye');
        // $invoice = \Stripe\Invoice::retrieve('in_1JXjdoHdO6XFpGu6dpbiPBHe');
        // $charge = \Stripe\Charge::retrieve('cus_KBkY3pUpQPuFye');
        // foreach ($customer->subscriptions->data as $package) {
        //       //$plan_name = $package->plan->name;
        //       $price_id = $package->plan->id;
        //       //$subscription_end_date = $package->current_period_end;
        //   };
        // foreach ($e_data->items->data as $invoicedata) {
        //     $price_id = $invoicedata->plan->id;
        // }
        // echo $invoice_succeeded_event->data->object->subscription;
        echo "<pre>";
         print_r($event_charge_failed->data->object);
         $stripe_customer_id = $event_charge_failed->data->object->customer;
            $charge_id = $event_charge_failed->data->object->id;

            $invoice_id = $event_charge_failed->data->object->invoice;
            $invoice = \Stripe\Invoice::retrieve($invoice_id);
            foreach ($invoice->lines->data as $key => $value) {
              $price_id = $value->price->id;
              $subscription_id = $value->subscription;
            }
            echo $price_id;
         // echo $start_date.'<br>';
         // echo  $price_id.'<br>';
       // foreach ($subscription_data->items->data as $key => $value) {
       //   echo $value->price->id;
       // }
        // $res = $event_charge_failed->data->object;


       // print_r($event_charge_failed->data->object);
        //print_r($customer->subscriptions->data);
        // foreach ($res->outcome as $key => $value) {
        //   echo $value->seller_message. '<br>';
        // }
        // echo "Failure COde: $res->failure_code <br>";
        // echo "Failure Message: $res->failure_message <br>";
        // echo $event_charge_failed->data->object->outcome->seller_message;
        echo "</pre>";
        // echo "Seller Message: $res->outcome->seller_message <br>";
        // foreach ($customer->subscriptions->data as $package) {
        //     $plan_name = $package->plan->name;
        //     $plan_id = $package->plan->id;
        //   $subscription_end_date = $package->current_period_end;
        // };
        // echo "end date : $subscription_end_date";
    }

    /**
     * Stripe can deliver the same event more than once: it retries when a delivery fails or times out,
     * and every enabled webhook endpoint (e.g. two sites on one database) gets its own copy.
     * A MySQL named lock makes simultaneous copies wait for each other; the handler then checks
     * whether the payment is already saved. The lock is released by _webhook_unlock() or when the request ends.
     */
    private function _webhook_lock($key)
    {
        $this->db->query('SELECT GET_LOCK(?, 60) AS got', array('stripe_hook_' . $key));
    }
    private function _webhook_unlock($key)
    {
        $this->db->query('SELECT RELEASE_LOCK(?) AS released', array('stripe_hook_' . $key));
    }

    public function email_charge_succeeded($charge)
    {
        // Each charge is recorded (and mailed) once, however many times Stripe delivers charge.succeeded.
        $lock_key = 'charge_' . $charge->id;
        $this->_webhook_lock($lock_key);
        if ($this->db->where('transaction_id', $charge->id)->count_all_results('subscription_payment') > 0) {
            $this->_webhook_unlock($lock_key);
            return;
        }
        //$customer = Stripe_Customer::retrieve($charge->customer);
        $customer = \Stripe\Customer::retrieve($charge->customer);
        $charge_id = $charge->id;

        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);
        $user_id = $customer_details->user_id;

        $subscription_id = $customer_details->stripe_subscription_id;
        $subscription_data = \Stripe\Subscription::retrieve($subscription_id);
        $subscription_end_date = date('Y-m-d', $subscription_data->current_period_end);
        foreach ($subscription_data->items->data as $key => $value) {
          $price_id = $value->price->id;
        }

        $to = $customer->email;
        $template_id = $this->aauth->get_system_var('payment_success_mail');

        $user_first_name = $customer_details->first_name;
        $package = $this->CommonModel->get_package_by_price_id($price_id);

        //start of newly added lines for coupon entries

        $invoice_id = $charge->invoice;
        $invoice = \Stripe\Invoice::retrieve($invoice_id);
        $coupon_code = '';
        $is_coupon_applied = '';
        $discount_id = '';
        $times_redeemed = '';
        if(isset($invoice->discount->id) && !empty($invoice->discount->id)){
            $is_coupon_applied = 1;
            $discount_id = $invoice->discount->id;
            $coupon_code = $invoice->discount->coupon->id;
            $times_redeemed = $invoice->discount->coupon->times_redeemed;
        }
        $coupon_code_data = ($coupon_code) ? $this->CommonModel->get_coupon_by_coupon_code($coupon_code) : '';

        //end of newly added lines for coupon entries

        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));

        $attr = array(
            "CNAME"=> $customer_details->first_name,
            "PTYPE"=> "Printador application Usage",
            "PACKAGENAME"=> $package->name,
            "AMOUNT"=> $charge->amount/100,
            "EMAIL"=> $customer->email,
            "TRANSACTIONID"=> $charge->id,
            "READMOREHOME" => $home_page,
            "YEAR" => date('Y'),
            "PAYMENTDATE" => date('Y-m-d H:i:s')
        );
        // $this->send_sendinblue_mail($template_id, $to, $attr);
        $this->aauth->send_transactional_mail($template_id, $to, $attr);
        $date_added = date('Y-m-d H:i:s');
          $amount = $charge->amount;

        $data_subscription_payment = array(
            'user_id' => $user_id,
            'date_added' => $date_added,
            'package_name' => $package->name,
            'package_id' => $package->id,
            // 'amount' => $package->price,
            'amount' => $charge->amount/100,
            'payment_method' => "Stripe",
            'current_period_end' => $subscription_end_date,//gmdate("m/d/Y", $subscription_end_date),
            'transaction_id' => $charge->id,
            'price_id' => $price_id,
            'stripe_card_id' => $customer->sources->data[0]->id,
            'package_amount' => $package->price, // newly added lines for coupon entries
            'is_coupon_applied' => $is_coupon_applied, // newly added lines for coupon entries
            'coupon_id' => (isset($coupon_code_data->id) && !empty($coupon_code_data->id)) ? $coupon_code_data->id : '', // newly added lines for coupon entries
            'coupon_code' => $coupon_code, // newly added lines for coupon entries
        );
        $this->CommonModel->add_data($data_subscription_payment,'subscription_payment');
        $this->_webhook_unlock($lock_key);

        // Start of newly added lines for coupon entries
        if(isset($coupon_code_data->id) && !empty($coupon_code_data->id)){
            $applied_coupon_data = array(
                'coupon_id' => (isset($coupon_code_data->id) && !empty($coupon_code_data->id)) ? $coupon_code_data->id : '',
                'coupon_code' => $coupon_code,
                'customer_id' => $customer_details->id,
                'customer_user_id' => $customer_details->user_id,
                'discount_id' => $discount_id,
                'subscription_id' => $subscription_id,
                'package_id' => $package->id,
                'price_id' => $price_id,
                'invoice_id' => $invoice_id,
                'transaction_id' => $charge->id,
                'package_price' => $package->price,
                'charged_amount' => $charge->amount/100,
                'times_redeemed_by_stripe' => $times_redeemed,
                'date_added' => date('Y-m-d H:i:s'),
            );
            $this->CommonModel->add_data($applied_coupon_data,'coupon_subscription_details');
        }
        

        //end of newly added lines for coupon entries

        /* Sending Subscription renewal email */
        $renewal_template_id = $this->aauth->get_system_var('subscription_renewal');
        // $renewal_date = gmdate("m/d/Y", $subscription_end_date);
        $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));

        $renew_attr = array(
            "NAME"=>$user_first_name,
            "PNAME"=> $package->name,
            // "PTYPE"=> "Printador application Usage",
            "RDATE"=> date('m-d-Y', $subscription_data->current_period_end),//$subscription_end_date,//$renewal_date,
            "EMAIL"=> $customer->email,
            "READMOREHOME" => $home_page,
            "LOGIN" => $login,
            "YEAR" => date('Y')
        );
        // $this->send_sendinblue_mail($renewal_template_id, $to, $renew_attr);
        $this->aauth->send_transactional_mail($renewal_template_id, $to, $renew_attr);

        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);
        if(isset($customer_details->referral_code) && !empty($customer_details->referral_code)){
            $referral_contractor_data = $this->CommonModel->get_contractor_by_referral_code($customer_details->referral_code);
            $referral_data = (isset($customer_details->referral_id) && !empty($customer_details->referral_id)) ? $this->CommonModel->get_referrals_by_id($customer_details->referral_id): '';
            if(isset($referral_data->id) && !empty($referral_data->id)){
                $referral_code_update_data['status'] = (($referral_data->status == 3) || ($referral_data->status == 4)) ? 4 : 3;
                $this->CommonModel->update_data($referral_data->id,'referrals',$referral_code_update_data);
            }

            $contractor_percentage = (isset($referral_contractor_data->contractor_percentage) && !empty($referral_contractor_data->contractor_percentage)) ? $referral_contractor_data->contractor_percentage : 0;

            $samount = $charge->amount/100;
            // if($contractor_percentage > 0){
                if(isset($referral_contractor_data->id) && !empty($referral_contractor_data->id)){
                    $data = array(
                    'contractors_id' => $referral_contractor_data->id,
                    'customer_id' => $customer_details->id,// $customer_details->user_id,
                    'total_amount' => (($samount * $contractor_percentage)/100),
                    'paid_amount' => 0,
                    'pending_amount' => (($samount * $contractor_percentage)/100),
                    'invoice_date' => date('Y-m-d H:i:s'),
                    'description' => "Payment of customer ($customer_details->first_name) subscription (Subscription Amount : $samount)",
                    'payment_status' => 'pending',
                    'status' => 0
                  );
                  $contractor_invoice = $this->CommonModel->add_data($data,'contractor_invoice');
                }
            // }

        }

    }
    public function email_charge_failed($charge)
    {
        //$customer = Stripe_Customer::retrieve($charge->customer);
        $customer = \Stripe\Customer::retrieve($charge->customer);
        $charge_id = $charge->id;


        foreach ($customer->subscriptions->data as $package) {
            $price_id = $package->plan->id;
            //$plan_name = $package->plan->name;
        }
        $package = $this->CommonModel->get_package_by_price_id($price_id);

        $to = $customer->email;
        $template_id = $this->aauth->get_system_var('payment_failure_mail');
        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);
        $user_id = $customer_details->user_id;
        if(empty($to)){
            $to = $customer_details->email_id;
        }
        //$user_id = $this->SubscriptionModel->get_userid_through_stripe_customer_id($customer->id);
        $user_first_name = $customer_details->first_name;
        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));

        $failure_code = $charge->failure_code;
        $failure_code = $charge->failure_message;
        $seller_message = $charge->outcome->seller_message;
        $final_failure_msg = $charge->failure_message.' '.$charge->outcome->seller_message;

        $attr = array(
            "CNAME"=>$user_first_name,
            "PACKAGENAME"=> $package->name,
            "AMOUNT"=> $charge->amount/100,
            "PTYPE"=> "Printadors application Usage",
            "REASON"=> ($final_failure_msg) ? $final_failure_msg : 'The issuing Bank have declined your card',
            "EMAIL"=> $customer->email,
            "READMOREHOME" => $home_page,
            "YEAR" => date('Y'),
            "PAYMENTDATE" => date('Y-m-d H:i:s')
        );
        $this->aauth->send_transactional_mail($template_id, $to, $attr);

    }

    public function email_customer_subscription_canceled($subscription)
    {
        $sub_items_data = $subscription->items->data;
        foreach ($sub_items_data as $key => $value) {
            //$planname =  $value->plan->name;
            $price_id =  $value->plan->id;
            $interval =   $value->plan->interval;
            $interval_count =   $value->plan->interval_count;
        }
        $package = $this->CommonModel->get_package_by_price_id($price_id);
        $old_packagedu_name = $package->name;
        $package_interval_count = $interval_count;
        $package_interval = $interval;

        $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));

        $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));

        $customer = \Stripe\Customer::retrieve($subscription->customer);
        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);
        $user_id = $customer_details->user_id;
        $check_package_change_request = $this->CommonModel->get_package_requested_to($user_id);
        $subscriptions_status = $this->CommonModel->get_subscription_by_user_id($user_id);
        if (!empty($subscriptions_status)) {
            $subscription_status_data = array('status' => 'expired');
            $this->CommonModel->update_subscription($subscription_status_data, $user_id, $subscriptions_status->id);

            $customer_data = array(
                'stripe_subscription_id' => "",
                'subscribed' => ""
            );
            $this->CommonModel->update_data($customer_details->id,'customers',$customer_data);
        }
        $user_first_name = $customer_details->first_name;
        $user_last_name = $customer_details->last_name;

        $cancel_date = date("m/d/Y", $subscription->current_period_end);

        //$free_package_detail = $this->SubscriptionModel->get_free_package_detail();
        $attr = array(
            "NAME"=> $customer_details->first_name,
            "PACKAGENAME"=> $old_packagedu_name,
            "EMAIL"=> $customer->email,
            "PTYPE"=> "Printadors application Usage",
            "READMOREHOME" => $home_page,
            "LOGIN" => $login,
            "YEAR" => date('Y'),
            "CANCELDATE" => $cancel_date
        );

        $package_template_id = $this->aauth->get_system_var('subscription_cancelled_mail');
        $to_mail = $customer->email;

        $this->aauth->send_transactional_mail($package_template_id, $to_mail, $attr);

        $admin_attr = array(
            "CNAME" => $user_first_name .' '.$user_last_name,
            "CEMAIL" => $customer->email,
            "PTYPE"=> "Printadors application Usage",
            "PACKAGENAME" => $old_packagedu_name,
            "CANCELDATE" => $cancel_date,
            "YEAR" => date('Y')
        );
        //For admin
        $to_admin = ($this->aauth->get_system_var('admin_email_id'))? $this->aauth->get_system_var('admin_email_id') : 'manju@geechoo.com';
        $template_id = $this->aauth->get_system_var('admin_package_cancel_mail_notification');
        // $this->send_sendinblue_mail($template_id, $to_admin, $admin_attr);
        $this->aauth->send_transactional_mail($template_id, $to_admin, $admin_attr);

        $customer_details = $this->CommonModel->get_userid_through_subscription_email($customer->email);
        if(isset($customer_details->referral_code) && !empty($customer_details->referral_code)){
            $referral_contractor_data = $this->CommonModel->get_contractor_by_referral_code($customer_details->referral_code);
            $referral_data = (isset($customer_details->referral_id) && !empty($customer_details->referral_id)) ? $this->CommonModel->get_referrals_by_id($customer_details->referral_id): '';
            if(isset($referral_data->id) && !empty($referral_data->id)){
                $referral_code_update_data['status'] = 5;
                $this->CommonModel->update_data($referral_data->id,'referrals',$referral_code_update_data);
            }
        }

    }

    public function email_source_canceled($source)
    {
        //$customer = Stripe_Customer::retrieve($invoice->customer);
        $customer = \Stripe\Customer::retrieve($source->customer);
        $subject = 'Your isource canceled';
        $headers = 'From: "Manjunath K" <manju@geechoo.com>';
        mail($customer->email, $subject, message_body(), $headers);
    }
    public function email_account_application_deauthorized($account)
    {
        //$customer = Stripe_Customer::retrieve($subscription->customer);
        $customer = \Stripe\Customer::retrieve($account->customer);

        $subject = 'customer message';
        $headers = 'From: "Manjunath K" <manju@geechoo.com>';
        $body = 'Your account application deauthorized';
        mail($customer->email, $subject, $body, $headers);
    }
    public function send_sendinblue_mail($template_id, $to, $attr)
    {
        // echo "string";die();
         $data = array( "id" => $template_id,
          "to" => $to,
          // "from" => "Sunil.kumar@geechoo.com",
          // "cc" => "cc-example@example.net'",
          // "bcc" => "bcc-example@example.net",
          "replyto" => "",
          "attr" => $attr,
          // "attachment_url" => "",
          // "attachment" => array("myfilename.pdf" => "your_pdf_files_base64_encoded_chunk_data"),
          "headers" => array("Content-Type"=> "text/html;charset=iso-8859-1")
        );

        $this->mailin->send_transactional_template($data);
        //var_dump($this->mailin->send_transactional_template($data));
    }
}
