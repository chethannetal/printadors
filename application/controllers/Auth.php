<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public $admin_theme;
    public function __construct()
    {
        parent::__construct();
        $this->admin_theme = $this->aauth->get_system_var('admin_theme');
        $this->lang->load('aauth_lang', 'english');
        $this->load->model('CommonModel');
        $this->load->model('ContractorModel');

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
    public function check_login()
    {
        if (!$this->aauth->is_loggedin()) {
            redirect('login');
        }
    }
    /** An active package that can be bought at signup (it needs a Stripe price). */
    private function _signup_package($package_id){
      $package_id = (int) $package_id;
      if (!$package_id) { return null; }
      $package = $this->db->where('id', $package_id)->where('status', 'active')->get('package')->row();
      return ($package && !empty($package->price_id)) ? $package : null;
    }

    /** One-time "Shopify store setup" add-on offered with Shopify plans at signup (USD, config/shopify_addon.php). */
    private function _store_setup_fee(){
      $this->config->load('shopify_addon', FALSE, TRUE);
      $fee = $this->config->item('shopify_store_setup_fee');
      return (is_numeric($fee) && $fee > 0) ? (float) $fee : 0.0;
    }

    /** First payment of a monthly plan (system variable monthly_first_payment, $50 when not set). */
    private function _monthly_first_payment(){
      $value = $this->aauth->get_system_var('monthly_first_payment');
      return (is_numeric($value) && $value > 0) ? (float) $value : 50.0;
    }

    /**
     * Creates the signup subscription on the package's own Stripe price.
     * Monthly: a one-time coupon (duration "once") brings the first invoice down to the
     * introductory amount; renewals are charged the regular price. The invoice line stays on
     * the package's price, so the webhook still finds the package by price id.
     * Annual: full price from the first payment, as before.
     * A coupon the customer entered is applied as before (after the introductory discount).
     * Monthly plans cheaper than the introductory amount: the plan price plus a one-time charge
     * for the difference, so the first payment is still the introductory amount.
     */
    private function _start_signup_subscription($stripe_customer_id, $package, $coupon_code){
      $coupon_code = trim((string) $coupon_code);
      $unit_amount = (int) round(((float) $package->price) * 100);
      $currency = 'usd';
      $monthly = ((int) $package->time_period === 1);
      try {
        // The Stripe price is what is actually charged; prefer it over the database copy.
        $price = \Stripe\Price::retrieve($package->price_id);
        if (isset($price->unit_amount)) { $unit_amount = (int) $price->unit_amount; }
        if (!empty($price->currency)) { $currency = strtolower($price->currency); }
        // Monthly vs annual comes from the package the customer picked (time_period), not from the
        // Stripe price's interval: test prices may renew daily, which skipped the first-month price.
      } catch (\Exception $e) {
        // Fall back to the package row.
      }

      $discounts = array();
      $setup_fee = 0;
      $intro = (int) round($this->_monthly_first_payment() * 100);
      $amount_off = $unit_amount - $intro;
      if ($monthly && $amount_off < 0) {
        // Plans cheaper than the introductory amount: the difference is charged once, on its own,
        // so the subscription invoice keeps a single line on the package's price (the webhook reads it).
        $setup_fee = -$amount_off;
      }
      if ($monthly && $amount_off > 0) {
        $intro_coupon = 'first_payment_' . $currency . '_' . $amount_off;
        try {
          \Stripe\Coupon::retrieve($intro_coupon);
        } catch (\Stripe\Exception\InvalidRequestException $e) {
          \Stripe\Coupon::create(array(
            'id'         => $intro_coupon,
            'amount_off' => $amount_off,
            'currency'   => $currency,
            'duration'   => 'once',
            'name'       => 'First month at $' . number_format($intro / 100, 2),
          ));
        }
        $discounts[] = array('coupon' => $intro_coupon);
      }
      if ($coupon_code !== '') {
        $discounts[] = array('coupon' => $coupon_code);
      }

      $params = array(
        'customer' => $stripe_customer_id,
        'items'    => array(array('price' => $package->price_id)),
        'metadata' => array('package_id' => (string) $package->id, 'signup_plan' => $monthly ? 'monthly' : 'annual'),
      );
      // One discount: the classic "coupon" parameter (native to the pinned API version 2020-03-02).
      if (count($discounts) === 1) {
        $params['coupon'] = $discounts[0]['coupon'];
      } elseif ($discounts) {
        $params['discounts'] = $discounts;
      }

      $setup_charge = null;
      if ($setup_fee > 0) {
        $setup_charge = \Stripe\Charge::create(array(
          'amount'      => $setup_fee,
          'currency'    => $currency,
          'customer'    => $stripe_customer_id,
          'description' => 'First month of ' . $package->name . ' (first payment ' . strtoupper($currency) . ' ' . number_format($intro / 100, 2) . ' in total)',
          'metadata'    => array('package_id' => (string) $package->id, 'signup_plan' => 'monthly_first_payment'),
        ));
      }
      try {
        return \Stripe\Subscription::create($params);
      } catch (\Exception $e) {
        // Don't keep the one-time part when the subscription could not start.
        if ($setup_charge) {
          try { \Stripe\Refund::create(array('charge' => $setup_charge->id)); } catch (\Exception $ignore) { }
        }
        throw $e;
      }
    }

    public function register(){
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $input = $this->input->post();
        $error = false;

        $hide_value = $this->input->post('hide_value');

        $first_name = $this->input->post('first_name');
        $last_name = $this->input->post('last_name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $user_phone = $this->input->post('user_phone');

        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $register_type = $this->input->post('register_type');
        $coupon_code = $this->input->post('coupon_code');

        $package_name = $this->input->post('package_name');
        $package_id = $this->input->post('package_id');
        $price_id = $this->input->post('price_id');
        $amount = $this->input->post('amount');
        $amount = trim(round($amount, 0));

        $referral_code = $this->input->post('referral_code');
        $referral_code_data = ($referral_code) ? $this->ContractorModel->get_contractor_by_referral_code($referral_code): '';
        $referral_data_by_email = (isset($referral_code_data->id) && !empty($referral_code_data->id)) ? $this->ContractorModel->get_referrals_by_email($referral_code_data->id,$email): '';


        $business_name = '';
        $ein_number = '';

        $user_id = '';
        if(empty($hide_value)){

          // Every signup chooses a plan (pay-as-you-go is no longer offered). The package, its
          // Stripe price and amount come from the database, not from the posted form, and are
          // checked before the account is created.
          $signup_package = ($register_type === 'subscription') ? $this->_signup_package($package_id) : null;
          if(!$signup_package){
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', ($register_type === 'pay_as_go') ? 'Pay as you go is no longer available. Please choose a subscription plan.' : 'Please choose an available subscription plan.');
            redirect('register');
          }
          $package_name = $signup_package->name;
          $package_id = $signup_package->id;
          $price_id = $signup_package->price_id;
          $amount = $signup_package->price;

          if($username){
            $query = $this->db->select('*');
            $query = $this->db->where('username', $username);
            $query = $this->db->from('aauth_users');
            $query = $this->db->get();
            if($query->num_rows() > 0){
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message',  "Failed to add!. Already there is a user in this username $username");
              redirect('register');
            }else{
              if(($register_type == 'pay_as_go') || ($register_type == 'subscription')){
                $user_id = $this->aauth->create_user($email, $password, $user_phone,$business_name,$ein_number,$username);
                $this->aauth->add_member($user_id, $group=3);
              }
            }

            if($user_id){
              $auth_user_data['password'] = $password;
              $auth_user_data['fname'] = $first_name;
              $auth_user_data['lname'] = $last_name;
              // $auth_user_data['is_admin_set_password'] = 1;
              $auth_user_data['group_id'] = 3;
              $this->CommonModel->update_data($user_id, 'aauth_users', $auth_user_data);

              $this->aauth->set_user_var('name',$first_name,$user_id);

              if($register_type == 'pay_as_go'){

                $customer_data = array(
                  'user_id' => $user_id,
                  'first_name' => $first_name,
                  'last_name' => $last_name,
                  'email_id' => $email,
                  'phone_no' => $user_phone,
                  'is_pay_as_you_go_selected' => 1,'referral_by' => (isset($referral_code_data->id) && !empty($referral_code_data->id)) ? $referral_code_data->id : '',
                  'referral_code' => $referral_code,
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $user_id,
                  'status' => 1,
                );
                $customer_id = $this->CommonModel->add_data($customer_data,'customers');

                if($customer_id){

                  if(isset($referral_data_by_email->id) && !empty($referral_data_by_email->id)){
                    $referral_code_update_data['status'] = 2;
                    $referral_code_update_data['users_id'] = $user_id;
                    $this->CommonModel->update_data($referral_data_by_email->id,'referrals',$referral_code_update_data);

                    $customer_referral_update_data['referral_id'] = $referral_data_by_email->id;
                    $this->CommonModel->update_data($customer_id,'customers',$customer_referral_update_data);
                    $rdata_notification = array(
                        'entity_id' => $referral_code_data->users_id,
                        'entity_type' => 'contractor',
                        'description' => "Referred customer got registered",
                        'date_added' => date('Y-m-d H:i:s'),
                        'status' => 1
                    );
                    $this->CommonModel->add_data($rdata_notification,'notification');
                  }else{
                    if($referral_code){
                        $referrals_data = array(
                          'contractors_id' => $referral_code_data->id,
                          'email' => $email,
                          'users_id' => $user_id,
                          'phone_no' => $user_phone,
                          'invite_code' => $referral_code,
                          // 'invite_code' => $invite_code,
                          'date_added' => date('Y-m-d H:i:s'),
                          'added_by' => $user_id,
                          'status' => 2
                        );

                        // echo "<pre>";
                        // print_r($referrals_data);
                        // echo "</pre>";
                        // die();
                        $invite_id = $this->ContractorModel->add_data($referrals_data,'referrals');

                        $customer_referral_update_data['referral_id'] = $invite_id;
                        $this->CommonModel->update_data($customer_id,'customers',$customer_referral_update_data);

                        $rdata_notification = array(
                            'entity_id' => $referral_code_data->users_id,
                            'entity_type' => 'contractor',
                            'description' => "Contractor has invited the customer for register and customer got registered",
                            'date_added' => date('Y-m-d H:i:s'),
                            'status' => 1
                        );
                        $this->CommonModel->add_data($rdata_notification,'notification');
                    }

                  }

                  $customer_contact_data = array(
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email,
                    'phone_no' => $user_phone,
                    'entity_type' => 'customer',
                    'entity_id' => $user_id,
                    'is_default' => 1,
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $user_id,
                  );
                  $contact = $this->CommonModel->add_data($customer_contact_data,'contacts');

                  $data_notification = array(
                    'entity_id' => 1,   //$this->aauth->get_user_id(),
                    'entity_type' => 'admin',
                    'description' => "Customer $first_name has been Registed",
                    'date_added' => date('Y-m-d H:i:s'),
                    'status' => 1
                  );
                  $this->CommonModel->add_data($data_notification,'notification');

                  // $this->aauth->send_verification($user_id_value,false,$first_name);
                  // $this->session->set_userdata('user_id', $user_id_value);
                  $template_id = $this->aauth->get_system_var('welcome_mail');
                  $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
                  $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
                  $to = $email;

                  $attr = array(
                    "NAME"=>$first_name,
                    "USERNAME" => $username,
                    "PASSWORD" => $password,
                    "EMAIL"=> $email,
                    "READMOREHOME" => $home_page,
                    "LOGIN" => $login,
                    "PRINTADORSPHONE" => '+198098098',
                    "PRINTADORSEMAIL" => "admin@printadors.com",
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $to, $attr);

                  $admin_template_id = $this->aauth->get_system_var('new_customer_intimation_mail');
                  $admin_attr = array(
                    "CUSTOMERNAME"=>$first_name .' '. $last_name,
                    "CUSTOMEREMAIL"=> $email,
                    "CUSTOMERPHONE" => $user_phone,
                    "ACCOUNTTYPE" => 'Pay As You Go',
                    "DATEADDED" => date('Y-m-d H:i:s'),
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($admin_template_id, 'santosh@a2zapp.com', $admin_attr);

                  $this->session->set_flashdata('info', 1);
                  $this->session->set_flashdata('message',  'Successfully Added!.');
                  redirect('login');
                }else{
                  $this->session->set_flashdata('error', 1);
                  $this->session->set_flashdata('message',  'Failed to Add!');
                  redirect('register');
                }

              }elseif($register_type == 'subscription'){
                $token = $_POST['stripeToken'];
                $stripeTokenType = $_POST['stripeTokenType'];

                $customer_data = array(
                  'user_id' => $user_id,
                  'first_name' => $first_name,
                  'last_name' => $last_name,
                  'email_id' => $email,
                  'phone_no' => $user_phone,
                  'referral_by' => (isset($referral_code_data->id) && !empty($referral_code_data->id)) ? $referral_code_data->id : '',
                  'referral_code' => $referral_code,
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $user_id,
                  'status' => 1,
                );
                $customer_id = $this->CommonModel->add_data($customer_data,'customers');

                if($customer_id){

                  if(isset($referral_data_by_email->id) && !empty($referral_data_by_email->id)){
                    $referral_code_update_data['status'] = 2;
                    $referral_code_update_data['users_id'] = $user_id;
                    $this->CommonModel->update_data($referral_data_by_email->id,'referrals',$referral_code_update_data);

                    $customer_referral_update_data['referral_id'] = $referral_data_by_email->id;
                    $this->CommonModel->update_data($customer_id,'customers',$customer_referral_update_data);
                    $rdata_notification = array(
                        'entity_id' => $referral_code_data->users_id,
                        'entity_type' => 'contractor',
                        'description' => "Referred customer got registered",
                        'date_added' => date('Y-m-d H:i:s'),
                        'status' => 1
                    );
                    $this->CommonModel->add_data($rdata_notification,'notification');
                  }else{
                    if($referral_code){
                        $referrals_data = array(
                          'contractors_id' => $referral_code_data->id,
                          'email' => $email,
                          'users_id' => $user_id,
                          'phone_no' => $user_phone,
                          'invite_code' => $referral_code,
                          // 'invite_code' => $invite_code,
                          'date_added' => date('Y-m-d H:i:s'),
                          'added_by' => $user_id,
                          'status' => 2
                        );

                        // echo "<pre>";
                        // print_r($referrals_data);
                        // echo "</pre>";
                        // die();
                        $invite_id = $this->ContractorModel->add_data($referrals_data,'referrals');

                        $customer_referral_update_data['referral_id'] = $invite_id;
                        $this->CommonModel->update_data($customer_id,'customers',$customer_referral_update_data);

                        $rdata_notification = array(
                            'entity_id' => $referral_code_data->users_id,
                            'entity_type' => 'contractor',
                            'description' => "Contractor has invited the customer for register and customer got registered",
                            'date_added' => date('Y-m-d H:i:s'),
                            'status' => 1
                        );
                        $this->CommonModel->add_data($rdata_notification,'notification');
                    }

                  }

                  $customer_contact_data = array(
                    'first_name' => $first_name,
                    'last_name' => $last_name,
                    'email' => $email,
                    'phone_no' => $user_phone,
                    'entity_type' => 'customer',
                    'entity_id' => $user_id,
                    'is_default' => 1,
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $user_id,
                  );
                  $contact = $this->CommonModel->add_data($customer_contact_data,'contacts');

                  $data_notification = array(
                    'entity_id' => 1,   //$this->aauth->get_user_id(),
                    'entity_type' => 'admin',
                    'description' => "Customer $first_name has been Registed",
                    'date_added' => date('Y-m-d H:i:s'),
                    'status' => 1
                  );
                  $this->CommonModel->add_data($data_notification,'notification');

                  $customer = \Stripe\Customer::create(array(
                    'source' => $token,
                    'email' => $email,
                     )
                  );
                  $scustomer_id = $customer->id;

                  $card_data = array(
                    'stripe_card_id' => $customer->sources->data[0]->id,
                    'entity_type' => 'customer',
                    'entity_id' => $user_id,
                    'brand' => $customer->sources->data[0]->brand,
                    'country' => $customer->sources->data[0]->country,
                    'expiry_month' => $customer->sources->data[0]->exp_month,
                    'expiry_year' => $customer->sources->data[0]->exp_year,
                    'number' => $customer->sources->data[0]->last4,
                    'status' => 'active',
                    'is_default' => 1
                  );
                  $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');

                  // $charge = \Stripe\Charge::create(array(
                  //     "amount" => $amount*100,
                  //     "currency" => "usd",
                  //     "description" => "",
                  //     "customer" => $customer->id,
                  // ));
                  // if($charge->id){
                  //   $is_charge_sucess = 'true';
                  // }

                  // Optional one-time "Shopify store setup" add-on (Shopify plans only). Charged on its own,
                  // so the subscription invoice the webhook reads is unchanged; refunded if the plan fails to start.
                  $store_setup_fee = $this->_store_setup_fee();
                  $store_setup_charge = null;
                  if ($store_setup_fee > 0 && $this->input->post('store_setup') === '1' && $signup_package->package_type === 'shopify') {
                    try {
                      $store_setup_charge = \Stripe\Charge::create(array(
                        'amount'      => (int) round($store_setup_fee * 100),
                        'currency'    => 'usd',
                        'customer'    => $customer->id,
                        'description' => 'Shopify store setup (with ' . $package_name . ')',
                        'metadata'    => array('package_id' => (string) $signup_package->id, 'user_id' => (string) $user_id, 'plan' => 'shopify_store_setup'),
                      ));
                    } catch (Exception $e) {
                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message', 'The Shopify store setup payment did not go through, so no plan was started: ' . $e->getMessage() . ' Your account was created. Log in to choose your plan again.');
                      redirect('register');
                    }
                  }

                  try{
                    // Monthly plans: first payment is the introductory amount, then the plan price.
                    // Annual plans: full price from the first payment. See _start_signup_subscription().
                    $stripe_subscription = $this->_start_signup_subscription($customer->id, $signup_package, $coupon_code);
                    // $stripe_subscription = \Stripe\Subscription::create([
                    //     'customer' => $customer->id,
                    //     'items' => [[
                    //       'price' => $price_id,
                    //     ]],

                    // ]);
                  }catch (Exception $e){
                    // No plan was started, so the store setup is not kept either.
                    if ($store_setup_charge) {
                      try { \Stripe\Refund::create(array('charge' => $store_setup_charge->id)); } catch (Exception $ignore) { }
                    }
                    $error = $e->getMessage();
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "$error");
                    redirect('register');
                  }

                  $subscriptions = \Stripe\Subscription::retrieve($stripe_subscription->id);

                  // try {

                  //     if (!empty($coupon_code)) {

                  //         // Get the normal Stripe package price
                  //         $normalPrice = \Stripe\Price::retrieve($price_id);

                  //         // Create the introductory recurring price
                  //         $introPrice = \Stripe\Price::create([
                  //             'product' => $normalPrice->product,
                  //             'currency' => $normalPrice->currency,
                  //             'unit_amount' => 5000, // $50.00
                  //             'recurring' => [
                  //                 'interval' => $normalPrice->recurring->interval,
                  //                 'interval_count' => $normalPrice->recurring->interval_count
                  //             ]
                  //         ]);

                  //         // First billing period: $50
                  //         // Following billing periods: original package price
                  //         $schedule = \Stripe\SubscriptionSchedule::create([
                  //             'customer' => $customer->id,
                  //             'start_date' => 'now',
                  //             'end_behavior' => 'release',
                  //             'phases' => [
                  //                 [
                  //                     'items' => [[
                  //                         'price' => $introPrice->id,
                  //                         'quantity' => 1
                  //                     ]],
                  //                     'iterations' => 1
                  //                 ],
                  //                 [
                  //                     'items' => [[
                  //                         'price' => $price_id,
                  //                         'quantity' => 1
                  //                     ]]
                  //                 ]
                  //             ]
                  //         ]);

                  //         // Retrieve the subscription created by the schedule
                  //         $stripe_subscription = \Stripe\Subscription::retrieve(
                  //             $schedule->subscription
                  //         );

                  //     } else {

                  //         // No coupon: normal package subscription
                  //         $stripe_subscription = \Stripe\Subscription::create([
                  //             'customer' => $customer->id,
                  //             'items' => [[
                  //                 'price' => $price_id
                  //             ]]
                  //         ]);
                  //     }

                  // } catch (\Exception $e) {

                  //     $error = $e->getMessage();

                  //     $this->session->set_flashdata('error', 1);
                  //     $this->session->set_flashdata('message', $error);

                  //     redirect('register');
                  //     return;
                  // }

                  // // Retrieve the subscription as in your existing code
                  // $subscriptions = \Stripe\Subscription::retrieve(
                  //     $stripe_subscription->id
                  // );

                  // $contractor_percentage = (isset($referral_code_data->contractor_percentage) && !empty($referral_code_data->contractor_percentage)) ? $referral_code_data->contractor_percentage : 0;
                  // $samount = $charge->amount/100;
                  // if(isset($referral_code_data->id) && !empty($referral_code_data->id)){
                  //   $data = array(
                  //     'contractors_id' => $referral_code_data->id,
                  //     'customer_id' => $customer_id,
                  //     'total_amount' => (($samount * $contractor_percentage)/100),
                  //     'paid_amount' => 0,
                  //     'pending_amount' => (($samount * $contractor_percentage)/100),
                  //     'invoice_date' => date('Y-m-d H:i:s'),
                  //     'description' => "Payment of customer ($first_name) subscription (Subscription Amount : $samount)",
                  //     'payment_status' => 'pending',
                  //     'status' => 0
                  //   );
                  //   $contractor_invoice = $this->CommonModel->add_data($data,'contractor_invoice');
                  // }

                  // $data_subscription = array(
                  //   'user_id' => $user_id,
                  //   'stripe_subscription_id' => $stripe_subscription->id,
                  //   'date_added' => date('Y/m/d'),
                  //   'package_name' => $package_name,
                  //   'package_id' => $package_id,
                  //   'package_price' => $amount,
                  //   'start_date' => date('Y-m-d', $subscriptions->current_period_start),
                  //   'end_date' => date('Y-m-d', $subscriptions->current_period_end),
                  //   'status' => "active",
                  //   'renewal_type' => "paid",
                  //   'price_id' => $price_id,
                  //   'stripe_card_id' => $customer->sources->data[0]->id
                  // );
                  // $this->CommonModel->add_data($data_subscription,'subscription');

                  // $data_subscription_payment = array(
                  //   'user_id' => $user_id,
                  //   'date_added' => date('Y/m/d'),
                  //   'package_name' => $package_name,
                  //   'package_id' => $package_id,
                  //   'amount' => $amount,
                  //   'payment_method' => "Stripe",
                  //   'current_period_end' => date('Y-m-d', $subscriptions->current_period_end),
                  //   'transaction_id' => $charge->id,
                  //   'price_id' => $price_id,
                  //   'stripe_card_id' => $customer->sources->data[0]->id
                  // );
                  // $this->CommonModel->add_data($data_subscription_payment,'subscription_payment');

                  $customer_data = array(
                    'stripe_subscription_id' => $stripe_subscription->id,
                    'stripe_customer_id' => $customer->id,
                    'stripe_customer_email' => $customer->email,
                    'stripe_card_id' => $customer->sources->data[0]->id,
                    // 'subscribed' => 1
                  );
                  $this->CommonModel->update_data($customer_id,'customers',$customer_data);

                  $admin_notification = array(
                    'entity_id' => 1,   //$this->aauth->get_user_id(),
                    'entity_type' => 'admin',
                    'description' => "Customer $first_name has been Registed",
                    'date_added' => date('Y-m-d H:i:s'),
                    'status' => 1
                  );
                  $this->CommonModel->add_data($admin_notification,'notification');

                  $customer_notification = array(
                    'entity_id' => $user_id,
                    'entity_type' => 'customer',
                    'description' => "Customer $first_name has been Registed",
                    'date_added' => date('Y-m-d H:i:s'),
                    'status' => 1
                  );
                  $this->CommonModel->add_data($customer_notification,'notification');

                  if ($store_setup_charge) {
                    $fee = '$' . number_format($store_setup_fee, 2);
                    $this->CommonModel->add_data(array(
                      'entity_id' => 1, 'entity_type' => 'admin', 'status' => 1, 'date_added' => date('Y-m-d H:i:s'),
                      'description' => "Customer $first_name paid $fee for Shopify store setup with the $package_name plan at signup (Stripe charge $store_setup_charge->id). Please contact them to set up their store.",
                    ), 'notification');
                    $this->CommonModel->add_data(array(
                      'entity_id' => $user_id, 'entity_type' => 'customer', 'status' => 1, 'date_added' => date('Y-m-d H:i:s'),
                      'description' => "You paid $fee for Shopify store setup. Our team will contact you to set up your store.",
                    ), 'notification');
                    // Saved as a payment so the customer sees it in Subscription payments (the webhook skips charges with no invoice).
                    if ($this->db->where('transaction_id', $store_setup_charge->id)->count_all_results('subscription_payment') == 0) {
                      $this->CommonModel->add_data(array(
                        'user_id'        => $user_id,
                        'date_added'     => date('Y-m-d H:i:s'),
                        'package_name'   => 'Shopify store setup',
                        'package_id'     => $signup_package->id,
                        'amount'         => $store_setup_charge->amount / 100,
                        'package_amount' => $store_setup_fee,
                        'payment_method' => 'Stripe',
                        'transaction_id' => $store_setup_charge->id,
                      ), 'subscription_payment');
                    }
                  }

                  // $histoty_data = array(
                  //   'entity_id' => $user_id,
                  //   'entity_type' => 'customer',
                  //   'description' => "Customer $first_name has been Registed and Subscribed",
                  //   'status' => 1,
                  //   'date_added' => date('Y-m-d H:i:s'),
                  //   'added_by' => $user_id,
                  // );
                  // $this->CommonModel->add_data($histoty_data,'history');

                  $template_id = $this->aauth->get_system_var('welcome_mail');
                  $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
                  $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
                  $to = $email;
                  $attr = array(
                    "NAME"=>$first_name,
                    "USERNAME" => $username,
                    "PASSWORD" => $password,
                    "EMAIL"=> $email,
                    "READMOREHOME" => $home_page,
                    "LOGIN" => $login,
                    "PRINTADORSPHONE" => '+198098098',
                    "PRINTADORSEMAIL" => "admin@printadors.com",
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $to, $attr);

                  $admin_template_id = $this->aauth->get_system_var('new_customer_intimation_mail');
                  $admin_attr = array(
                    "CUSTOMERNAME"=>$first_name .' '. $last_name,
                    "CUSTOMEREMAIL"=> $email,
                    "CUSTOMERPHONE" => $user_phone,
                    "ACCOUNTTYPE" => 'Subscription',
                    "DATEADDED" => date('Y-m-d H:i:s'),
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($admin_template_id, 'santosh@a2zapp.com', $admin_attr);

                  sleep(5);
                  $this->session->set_flashdata('info', 1);
                  $this->session->set_flashdata('message', $store_setup_charge ? 'Successfully Added!. We\'ll contact you to set up your Shopify store.' : 'Successfully Added!.');
                  redirect('login');
                }else{
                  $this->session->set_flashdata('error', 1);
                  $this->session->set_flashdata('message',  'Failed to Add!');
                  redirect('register');
                }

              }
            }
          }
        }


      }
      if ($this->aauth->is_loggedin()) {
        $admin = $this->aauth->is_admin();
        $designermanager = $this->aauth->is_designermanager();
        $designer = $this->aauth->is_designer();
        $customer = $this->aauth->is_customer();
        $seniordesignermanager = $this->aauth->is_senior_designer_manager();
        $contractor = $this->aauth->is_contractor();
        if($admin){
           redirect('admin/dashboard');
        }elseif ($designermanager) {
           redirect('designermanager/dashboard');
        }elseif ($designer) {
           redirect('designer/dashboard');
        }elseif ($customer) {
           redirect('customer/dashboard');
        }elseif ($seniordesignermanager) {
          redirect('seniordesignermanager/dashboard');
        }elseif ($contractor) {
          redirect('contractor/dashboard');
        }else{
          $this->logout();
          redirect('login');

        }
      }
      $data['stripe_publishable_key'] = $this->stripe_publishable_key;
      $this->load->view('register',$data);
    }
    public function index()
    {
      if ($this->aauth->is_loggedin()) {
        $admin = $this->aauth->is_admin();
        $designermanager = $this->aauth->is_designermanager();
        $designer = $this->aauth->is_designer();
        $customer = $this->aauth->is_customer();
        $seniordesignermanager = $this->aauth->is_senior_designer_manager();
        $contractor = $this->aauth->is_contractor();
        if($admin){
           redirect('admin/dashboard');
        }elseif ($designermanager) {
           redirect('designermanager/dashboard');
        }elseif ($designer) {
           redirect('designer/dashboard');
        }elseif ($customer) {
           redirect('customer/dashboard');
        }elseif ($seniordesignermanager) {
          redirect('seniordesignermanager/dashboard');
        }elseif ($contractor) {
          redirect('contractor/dashboard');
        }else{
          $this->logout();
          redirect('login');

        }
      }
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('login', $data);
    }
    public function login()
    {
        if ($this->aauth->is_loggedin()) {
            $admin = $this->aauth->is_admin();
            $designermanager = $this->aauth->is_designermanager();
            $designer = $this->aauth->is_designer();
            $customer = $this->aauth->is_customer();
            $seniordesignermanager = $this->aauth->is_senior_designer_manager();
            $contractor = $this->aauth->is_contractor();
            if($redirect_url){
              redirect($redirect_url);
            }
            if($admin){
              redirect('admin/dashboard');
            }elseif ($designer) {
              redirect('designer/dashboard');
            }elseif ($designermanager) {
              redirect('designermanager/dashboard');
            }elseif ($seniordesignermanager) {
              redirect('seniordesignermanager/dashboard');
            }elseif ($customer) {
              redirect('customer/dashboard');
            }elseif ($contractor) {
              redirect('contractor/dashboard');
            }else{
              $this->logout();
              redirect('login');

            }
        }
        // Login code
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $error = false;
            $redirect_url = $this->input->post('redirect_url');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

             $remember = false;
             if ($this->input->post('remember')) {
                 $remember = true;
             }
             if (empty($username)) {
                 $this->session->set_flashdata('error', 1);
                 $this->session->set_flashdata('message', $this->lang->line('aauth_error_username_invalid'));
                 redirect('login');
             }
             if (empty($password)) {
                 $this->session->set_flashdata('error', 1);
                 $this->session->set_flashdata('message', $this->lang->line('aauth_error_password_invalid'));
                 redirect('login');
             }
             // $uuser = $this->session->userdata('uuser_id');
             if ($this->aauth->login($username, $password, $remember)) {
               $admin = $this->aauth->is_admin();
               $designer = $this->aauth->is_designer();
               $designermanager = $this->aauth->is_designermanager();
               $customer = $this->aauth->is_customer();
               $seniordesignermanager = $this->aauth->is_senior_designer_manager();
               $contractor = $this->aauth->is_contractor();
               $login_user_id = $this->aauth->get_user_id();
               if($redirect_url){
                redirect($redirect_url);
              }
               if($admin){
                 redirect('admin/dashboard');
               }elseif ($designer) {
                 redirect('designer/dashboard');
               }elseif ($designermanager) {
                 redirect('designermanager/dashboard');
               }elseif ($seniordesignermanager) {
                 // echo "cominh here";die();
                 redirect('seniordesignermanager/dashboard');
               }elseif ($customer) {

                  redirect("customer/dashboard");
                }elseif ($contractor) {
                  redirect('contractor/dashboard');
                }else{
                $this->logout();
                redirect('login');

               }
             }
             $this->session->set_flashdata('error', 1);
             $this->session->set_flashdata('message', implode(' ', $this->aauth->get_errors_array()));
             redirect('login');
         }

        $this->load->view('login');
    }

    public function check_valid_email_old()
    {
      $email = $_POST['email'];

      $query = $this->db->select('*');
      $query = $this->db->where('email', $email);
      $query = $this->db->from('aauth_users');

      $query = $this->db->get();

      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }

    public function check_valid_email()
    {
      $email = $_POST['email'];
      // $store_id = $_POST['store_id'];
      $usergroup = $_POST['usergroup'];
      // $store_id = $this->UserModel->check_store_id();

      $query = $this->db->select('aauth_users.*');
      $query = $this->db->where('aauth_users.email', $email);
      // $query = $this->db->where('aauth_users.stores_id', $store_id);
      $query = $this->db->where('aauth_groups.definition', $usergroup);
      $query = $this->db->from('aauth_users');
      $query = $this->db->join('aauth_user_to_group', 'aauth_users.id = aauth_user_to_group.user_id');
      $query = $this->db->join('aauth_groups', 'aauth_groups.id = aauth_user_to_group.group_id');

      $query = $this->db->get();
      // echo $this->db->last_query();
      // echo $quer
      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }

    public function generate_user_username_from_email(){
      $email = $this->input->post('email');
      if($email){
        $username = strstr($email, '@', true);
        $get_user = $this->aauth->user_exist_by_username($username);
        $update_username = '';
        $extrachar = random_string('alnum', 5);
        if($get_user){
          $update_username = $username.$extrachar;
        }else{
          $update_username = $username;
        }

        if($update_username){
          $username_length = strlen($update_username);
          if($username_length < 6){
            $extrachar = random_string('alnum', 5);
            $update_username = $update_username.$extrachar;
          }
        }

        if($update_username){
            echo json_encode(array('username'=>$update_username));
        } else {
            echo json_encode(array('username'=>'none'));
        }

      }else{
        echo json_encode(array('username'=>'none'));
      }

    }

    public function users_list(){
      $this->check_login();
      $type = (isset($_GET['type'])) ? $_GET['type'] : '';
      $title = (isset($_GET['title'])) ? $_GET['title'] : '';
      $data['admin_theme'] = $this->admin_theme;
      $data['type'] = $type;
      $data['title'] = $title;
      // $this->load->view('admin/'.$this->admin_theme.'/'.$type.'_list', $data);
      $this->load->view('admin/'.$this->admin_theme.'/application_users', $data);
    }

    public function manage_user(){
      // echo "string";die();
      $this->check_login();
      $data_type = $this->input->get('type');
      $data_id = $this->input->get('id');
      if($data_id){
        $data['data_id'] = base64_decode($data_id);
        $data['data_type'] = $data_type;
        $data_details = $this->aauth->get_user(base64_decode($data_id));
        $data['data_details'] = $data_details;
      }
      $data['type'] = $data_type;
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $this->input->post('email');
        $username = $this->input->post('name');
        $user_phone = $this->input->post('user_phone');
        $password = $this->input->post('password');
        $user_group = $this->input->post('usergroup');
        $edit_data_id = $this->input->post('data_id');
        if($edit_data_id){
          if (!empty($email && $password)) {
            $update = $this->aauth->update_user($edit_data_id, $email, $password, $username,$user_phone);
            $updatepassword_data['password'] = $password;
            // echo $edit_data_id;
            // echo "<br>";
            // print_r($updatepassword_data);
            // echo "<br> update: $update <br> usergroup: $user_group";
            // die();
            $this->CommonModel->update_data($edit_data_id, 'aauth_users', $updatepassword_data);
            if($update && $user_group){
              $this->aauth->remove_member($edit_data_id,$user_group);
              $add_member = $this->aauth->add_member($edit_data_id,$user_group);
              $this->aauth->set_user_var('name',$username,$edit_data_id);
              if($user_group == 'designer'){
                $this->aauth->set_user_var('designer_type','in_house',$edit_data_id);
              }
              $this->session->set_flashdata('info', 1);
              $this->session->set_flashdata('message',  'User Updated Successfully!');
              redirect('admin/app_users_list?type='.$user_group);
            }else{
              // echo "coming here";die();
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', 'Failed to Update.');
              redirect('admin/app_users_list?type='.$user_group);
            }
          }else{
             // echo "coming here2";die();
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  'Failed to Update!');
            redirect('admin/app_users_list?type='.$user_group);
          }
        }
        if (!empty($email && $password)) {
          $user_id = $this->aauth->create_user($email, $password, $user_phone, 0,0,$username);
          // echo "<pre>";
          // $err = $this->aauth->print_errors();
          // print_r($err);
          // echo "</pre>";
          // die();
          $password_data['password'] = $password;
          $this->CommonModel->update_data($user_id, 'aauth_users', $password_data);
          if($user_id && $user_group){
            $add_member = $this->aauth->add_member($user_id,$user_group);
            $this->aauth->set_user_var('name',$username,$user_id);
            if($user_group == 'designer'){
              $this->aauth->set_user_var('designer_type','in_house',$user_id);
            }
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'User Added Successfully!');
            redirect('admin/app_users_list?type='.$user_group);
          }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message', 'User Already exsist');
            redirect('admin/app_users_list?type='.$user_group);
          }
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Add!');
          redirect('admin/app_users_list?type='.$user_group);
        }
      }
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('admin/'.$this->admin_theme.'/manage_user', $data);
    }

    public function ajax_ban() {
      $user_id = $this->input->post('data_id');
      $status = $this->aauth->ban_user($user_id);
      echo json_encode(array('data_id'=>$user_id,'status'=>($status)?'1':'0'));
    }

    public function ajax_unban() {
      $user_id = $this->input->post('data_id');
      $status = $this->aauth->unban_user($user_id);
      echo json_encode(array('data_id'=>$user_id,'status'=>($status)?'1':'0'));
    }

    public function adduser(){
      $data['site_theme'] = $this->site_theme;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            if (!empty($email && $password)) {
                $user_id = $this->aauth->create_user($email, $password);
                $this->db->insert('user', array('id' => $user_id));
                $this->aauth->info('Registration successful. Please check inbox for verification email.');
            } else {
                $this->aauth->error('Registartion Unsuccessfull', 'TRUE');
            }
            $data['admin_theme'] = $this->admin_theme;
            $this->load->view('admin/'.$this->admin_theme.'/login', $data);
        } else {
            redirect('');
        }
    }
    public function addsubscriber()
    {
        $data['site_theme'] = $this->site_theme;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $username = $this->input->post('username');
            $password = $this->input->post('password');

            if (!empty($email && $password)) {
                $user_id = $this->aauth->create_user($email, $password);
                $this->db->insert('user', array('id' => $user_id));
                $this->aauth->info('Registration successful. Please check inbox for verification email.');
            } else {
                $this->aauth->error('Registartion Unsuccessfull', 'TRUE');
            }
            $data['admin_theme'] = $this->admin_theme;
            $this->load->view('admin/'.$this->admin_theme.'/login', $data);
        } else {
            redirect('');
        }
    }

    public function forgotPasswordold()
    {
        // $data['site_theme'] = $this->site_theme;
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
           $email = $this->input->post('email');
           $user_id = $this->aauth->get_user_id($email);
           if($user_id){
            $this->aauth->remind_password($email,$user_id,$subdomain);
            // echo "sent = $sent";
            // die();
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message','A link to reset your password was sent to your email.');
            redirect('forgotPassword');
           }else{
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message','The email you have entered is not registered with us.');
            redirect('forgotPassword');
           }
           // $this->aauth->remind_password($email);
           // $this->aauth->info('If your email is registered. A link to reset will be sent to your email.', 'TRUE');
           redirect('admin/forgotPassword');
        }
        $data['admin_theme'] = $this->admin_theme;

        $this->load->view('forgot_password', $data);
    }

    public function forgotPassword(){
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // $email = $this->input->post('email');
        $username = $this->input->post('username');
        if($username){
          // $user_id = $this->aauth->get_user_id($email);
          $user_id = $this->aauth->get_user_id_by_username($username);
          if($user_id){
            $this->aauth->remind_password($username,$user_id);
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message','A link to reset your password was sent to your email.');
            redirect('forgotPassword');
          }else{
            // $this->aauth->remind_password($username);
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message','The username you have entered is not registered with us.');
            redirect('forgotPassword');
          }
        }
      }
      $this->load->view('forgot_password');
    }

    public function verifyEmail($user_id, $verification_code)
    {
        if ($this->aauth->verify_user($user_id, $verification_code)) {
            // echo "Email ID verified. Continue to login. continue to <a href='".base_url()."login'>login</a>";
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'You have activated your account successfully.');
            redirect('login');
        } else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to activate your account.');
          redirect('login');
            // echo 'Failed to verify Email ID. Verification code not valid. ';
        }
    }

    public function resetPasswordold($user_id, $verification_code)
    {
      $query = $this->db->select('*');
      $query = $this->db->where('verification_code', $verification_code);
      $query = $this->db->where('id', $user_id);
      $query = $this->db->from('aauth_users');

      $query = $this->db->get();
      $data['user_id'] = $user_id;
      if($query->num_rows() > 0){
          $this->load->view('admin/reset_password', $data);
      } else {
        $data['verify_error'] = 1;
        $this->load->view('admin/reset_password', $data);
      }
      // echo "coming here";die();
        // if ($this->aauth->reset_password($verification_code)) {
        //     echo 'Your password has been successfully reset and sent to your email ID. Please check your inbox.';
        // } else {
        //     echo 'Failed to reset password. Verification code not valid. ';
        // }
    }

    public function resetPassword($verification_code=FALSE)
    {
      $data['user_id'] = $this->input->get('user');
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $password = $this->input->post('password');
        $repassword = $this->input->post('repassword');
        $user_id = $this->input->post('user_id');

        // echo "string";
        $changed = $this->aauth->update_user($user_id, false, $password, false);
        if($changed){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Successfully Updated!');
          redirect('login');
        } else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Password Failed to Update!');
          redirect('login');
        }
      }
      $this->load->view('reset_password', $data);
    }

    public function updatePassword()
    {
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $password = $this->input->post('password');
        $repassword = $this->input->post('confirm_password');
        $user_id = $this->input->post('user_id');

        // echo "string";
        $changed = $this->aauth->update_user($user_id, false, $password);
        if($changed){
          $user_data = $this->aauth->get_user($user_id);
          $to = $user_data->email;
          $user_first_name = $user_data->fname;
          $template_id = $this->aauth->get_system_var('successfull_password_reset_mail');
          $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
          $login =  preg_replace('#^https?://#', '', rtrim(base_url().'login','/'));
          $attr = array(
                        "NAME"=>$user_first_name,
                        "EMAIL"=> $to,
                        "READMOREHOME" => $home_page,
                        "LOGIN" => $login
            );
          $this->aauth->send_sendinblue_mail($template_id, $to, $attr);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Successfully Updated!');
          redirect('login');
        } else {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Password Failed to Update!');
          redirect('login');
        }
      }
      // $this->load->view('user_sreset_password', $data);
    }

    public function home()
    {

        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/dashboard', $data);
    }
    public function password_recover()
    {
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/login_password_recover', $data);
    }
    public function user_list()
    {
        $this->check_login();
        $data['h'] = $this->aauth->list_users();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/user_list', $data);
    }

    public function user_groups()
    {
        $this->check_login();
        $name = $this->input->post('groupname');
        $id = $this->input->post('user_hidden_id');
        $definition = $this->input->post('description');

          if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $query = $this->db->query("select * from aauth_groups where name='".$name."'");
              if($query->num_rows() >0)
                 {
                    $this->session->set_flashdata('error','1');
                    $this->session->set_flashdata('message', 'Duplicate Group name.');
                 }
               else{
                   $name = $this->input->post('groupname');
                   $definition = $this->input->post('description');
                   if (!empty($name && $definition)) {
                       $this->aauth->create_group($name,  $definition);
                       $this->session->set_flashdata('info','1');
                       $this->session->set_flashdata('message', 'User group added successfully');
                   }
                   redirect('admin/user_groups');
                }
             }
         $data['u'] = $this->db->get('aauth_groups');
         $data['admin_theme'] = $this->admin_theme;
         $this->load->view('admin/'.$this->admin_theme.'/user_groups', $data);
    }

    public function get_user_group()
    {
          if($_SERVER['REQUEST_METHOD'] == 'POST'){
              $name = $this->input->post('groupname');
              $id = $this->input->post('user_hidden_id');
              $definition = $this->input->post('description');
                $this->aauth->update_group($id,$name,$definition);
                $this->session->set_flashdata('info','1');
                $this->session->set_flashdata('message', 'User group updated successfully');
                redirect('admin/user_groups');
                 }
                  $data['u'] = $this->db->get('aauth_groups');
                  $id =$_GET['id'];
                  $this->db->select('*');
                  $this->db->where('id',$id);
                  $this->db->from('aauth_groups');
                  $data['get_users'] = $this->db->get();
                  $data['get_users']->result();
      $data['admin_theme'] = $this->admin_theme;
      $this->load->view('admin/'.$this->admin_theme.'/user_groups', $data);
  }

    public function delete_user_group()
    {
        $id = $_GET['id'];
      if($this->aauth->delete_group($id))
      {
        $this->session->set_flashdata('info','1');
        $this->session->set_flashdata('message', 'User group deleted successfully');
      }
      else {
        return false;
      }
      redirect('admin/user_groups');
    }

    public function permission()
    {
        $this->check_login();
        $name = $this->input->post('groupname');
        $id = $this->input->post('permission_hidden_id');
        $definition = $this->input->post('description');
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
          $query = $this->db->query("select * from aauth_perms where name='".$name."'");
            if($query->num_rows() >0)
               {
                  $this->session->set_flashdata('error','1');
                  $this->session->set_flashdata('message', 'Duplicate Permission.');
               }
               else {
            $name = $this->input->post('groupname');
            $definition = $this->input->post('description');
            if (!empty($name && $definition)) {
                $this->aauth->create_perm($name, $definition);
                $this->session->set_flashdata('info','1');
                $this->session->set_flashdata('message', 'Permission added successfully');
            }
            redirect('admin/permission');
        }
      }
        $data['h'] = $this->aauth->list_perms();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/permission', $data);
    }


    public function get_permission()
    {
        if($_SERVER['REQUEST_METHOD'] == 'POST'){
            $name = $this->input->post('groupname');
            $id = $this->input->post('permission_hidden_id');
            $definition = $this->input->post('description');
            $this->aauth->update_perm($id,$name,$definition);
            $this->session->set_flashdata('info','1');
            $this->session->set_flashdata('message', 'Permission updated successfully');
            redirect('admin/permission');
        }
        $data['h'] = $this->aauth->list_perms();
        $id =$_GET['id'];
        $this->db->select('*');
        $this->db->where('id',$id);
        $this->db->from('aauth_perms');
        $data['get_perm'] = $this->db->get();
        $data['get_perm']->result();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/permission', $data);
    }

    public function delete_permission()
    {
        $id = $_GET['id'];
      if($this->aauth->delete_perm($id))
      {
        $this->session->set_flashdata('info','1');
        $this->session->set_flashdata('message', 'Permission deleted successfully');
      }
      else {
        return false;
      }
      redirect('admin/permission');
    }

    public function assign_permission()
    {
        $this->check_login();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $perm_par = $this->input->post('permission[]');
            $group_id = $this->input->post('id');
            $query = $this->db->query("select perm_id from aauth_perm_to_group where group_id='".$group_id."'");
            $permission=$query->result();
              if($query->num_rows() >0)
              {
                  foreach ($permission as $item) {
                    $this->aauth->deny_group($group_id, $item->perm_id);
               }
              }
            foreach ($perm_par as $item) {
                $this->aauth->allow_group($group_id, $item);
               }
               $this->session->set_flashdata('info','1');
               $this->session->set_flashdata('message', 'Permission assigned successfully');
            redirect('admin/user_groups');
        }
        $id = $_GET['id'];
        $data['group_name'] = $this->aauth->get_group_name($id);
        $this->db->select('perm_id');
        $this->db->from('aauth_perm_to_group');
        $this->db->where('group_id', $id);
        $query = $this->db->get();
        $data['permission_to_group'] = $query->result();
        $data['permission_list'] = $this->aauth->list_perms();
        $data['admin_theme'] = $this->admin_theme;
        $this->load->view('admin/'.$this->admin_theme.'/assign_user_permission', $data);
    }
    public function reset()
    {
        $this->check_login();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $repassword = $this->input->post('repassword');
            if (!empty($password && $repassword)) {
                $id = $this->aauth->get_user_id();
                $this->aauth->update_user($id, false, $password, false);
            }
            redirect('admin/home/user_profile');
        }
        $this->user_profile();
    }
    //This fun
    public function assigned_permission()
    {
        $this->check_login();
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $permission = $this->input->post('permission[]');
            $arr = $permission;
            foreach ($permission as $item) {
            $this->aauth->allow_group();
        }
            if (!empty($password && $repassword)) {
                $id = $this->aauth->get_user_id();
                $this->aauth->update_user($id, false, $password, false);
            }
            redirect('admin/home/user_profile');
        }
        $this->user_profile();
    }
    public function logout()
    {
        $this->aauth->logout();
        redirect('login');
    }

    public function check_valid_username(){
      $username = $_POST['username'];

      $query = $this->db->select('*');
      $query = $this->db->where('username', $username);
      $query = $this->db->from('aauth_users');

      $query = $this->db->get();

      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }

    public function forgot_username(){
      if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $email = $this->input->post('email');
        if($email){

          $query = $this->db->select('aauth_users.*,aauth_groups.name as groupname');
          $query = $this->db->where('aauth_users.email', $email);
          $query = $this->db->from('aauth_users');
          $query = $this->db->join('aauth_user_to_group', 'aauth_users.id = aauth_user_to_group.user_id');
          $query = $this->db->join('aauth_groups', 'aauth_groups.id = aauth_user_to_group.group_id');
          $query = $this->db->get();
          $res = $query->result();
          $username_data = '';
          if($res){
            $len = count($res);
            $i = 0;
            foreach ($res as $key => $value) {
              $username_data .= '<p style="margin-bottom: 5px !important;"><u>'.$value->groupname.':</u></p><p>Username: '.$value->username.'</p>'.(($i == $len - 1) ? '' : '<p>------------------------------------------------</p>');
              $i++;
            }
          }
          $template_id = $this->aauth->get_system_var('username_recovery_mail');
          $home_page = preg_replace('#^https?://#', '', rtrim(base_url(),'/'));
          $contact_page = preg_replace('#^https?://#', '', rtrim(base_url().'contact','/'));
          $attr = array(
            "NAME" => ($res->fname) ? $res->fname : 'User',
            "USERNAME"=> $username_data,//$username,
            "USERNAMES" => $res,
            "YEAR" => date('Y')

          );
          // echo '<pre>';
          // print_r($attr);
          // echo '</pre>';
          // die;
          $this->aauth->send_transactional_mail($template_id, $email, $attr);

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'We have sent your username to your email.');
          redirect('login');
        }
      }
      $this->load->view('forgot_username');
    }

    public function check_valid_referral_code()
    {
      $referral_code = $_POST['referral_code'];

      $query = $this->db->select('*');
      $query = $this->db->where('referral_code', $referral_code);
      $query = $this->db->from('contractors');

      $query = $this->db->get();

      if($query->num_rows() > 0){
          echo json_encode(array('status'=>'1'));
      } else {
          echo json_encode(array('status'=>'0'));
      }
    }
}
