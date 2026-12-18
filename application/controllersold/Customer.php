<?php
class Customer extends CI_Controller{

  public $config_vars;
	public function __construct()
	{
  	parent::__construct();

  	$this->load->model('CustomerModel');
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
        \Stripe\Stripe::setApiKey("$this->stripe_secret_key");
    }
  }

  public function check_login(){
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
      redirect('login');
    }
  }

  public function check_subscription(){
    $customer = $this->CustomerModel->get_customer_details();
    if(isset($customer->subscribed) &&  !empty($customer->subscribed)){
      return true;
    }
    return false;
  }

  public function dashboard(){
  	$this->check_login();
  	$this->load->view('customer/dashboard');
  }

  public function profile_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $customer_id = $this->input->post('customer_id');
      $address_id = $this->input->post('address_id');
      $first_name = $this->input->post('first_name');
      $last_name = $this->input->post('last_name');
      $company_name = $this->input->post('company_name');
      $email_id = $this->input->post('email_id');
      $user_phone = $this->input->post('user_phone');
      $address1 = $this->input->post('address1');
      $address2 = $this->input->post('address2');
      $country = $this->input->post('country');
      $state = $this->input->post('state');
      $city = $this->input->post('city');
      $zipcode = $this->input->post('zipcode');

      $update_customer_data = array(
        'first_name' => $first_name,
        'last_name' => $last_name,
        'email_id' => $email_id,
        'phone_no' => $user_phone,
        'company_name' => $company_name,
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
      );
      $update = $this->CommonModel->update_data($customer_id, 'customers', $update_customer_data);

      $address_data = array(
        'address1' => $address1,
        'address2' => $address2,
        'country' => $country,
        'state' => $state,
        'city' => $city,
        'entity_id' => $customer_id,
        'entity_type' => 'customer',
        'zipcode' => $zipcode,
      );
      if($address_id){
        $this->CommonModel->update_data($address_id, 'addresses', $address_data);
      }else{
        $last_add_id = $this->CommonModel->add_data($address_data,'addresses');
        $update_address_data['address_id'] = $last_add_id;
        $this->CommonModel->update_data($customer_id, 'customers', $update_address_data);
      }
      
      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Settings Updated Successfully!');
        redirect('customer/profile_settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Settings!');
        redirect('customer/profile_settings');
      }
    }
    $data['subscribed'] = $this->CustomerModel->get_customer_subscription();
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['subscribed_payment'] = $this->CustomerModel->get_customer_subscription_payments(); 
    $this->load->view('customer/profile_settings',$data);
  }

  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      $user_id = $this->input->post('user_id');
      $customer_id = $this->input->post('customer_id');
      if($user_id && $password){
        $user_data = $this->aauth->get_user($user_id);
        $update = $this->aauth->update_user($user_id, 0, $password);
        $datau['password'] = $password;
        $this->CommonModel->update_data($user_id, 'aauth_users', $datau);
        if($update){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Password Updated Successfully!');
          redirect('customer/profile_settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Updated Password!');
          redirect('customer/profile_settings');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated Password!');
        redirect('customer/profile_settings');
      }
    }
  }

  public function subscription(){
    if($this->check_subscription()){
      $this->load->view('customer/subscription');
    }else{
      redirect('customer/upgrade_package');
    }
  }
  public function upgrade_package(){
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['packages'] = $this->CustomerModel->list_package();
    $data['publishable_key'] = $this->stripe_publishable_key;
    $this->load->view('customer/upgrade_package',$data);
  }

  public function checkout(){
    $amount = $this->input->post('amount');
    $package_name = $this->input->post('package_name');
    $package_id = $this->input->post('package_id');
    $price_id = $this->input->post('price_id');
    $user_id = $this->input->post('user_id');
    $amount = trim(round($amount, 0));
    $token = $_POST['stripeToken'];
    $user = $this->session->userdata();
    $email = $_POST['stripeEmail'];
    $customer_information = $this->CustomerModel->get_customer_details();

    $stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';

    if ($stripe_customer_id) {
      $scustomer_id = $stripe_customer_id;
      $customer = \Stripe\Customer::retrieve($scustomer_id);
    }else{
      $customer = \Stripe\Customer::create(array(
	        'source' => $token,
	        'email' => $email,
        )
      );
      $scustomer_id = $customer->id;

      $card_data = array(
             'stripe_card_id' => $customer->sources->data[0]->id,
             'entity_type' => 'customer',
             'entity_id' => $this->aauth->get_user_id(),
             'brand' => $customer->sources->data[0]->brand,
             'country' => $customer->sources->data[0]->country,
             'expiry_month' => $customer->sources->data[0]->exp_month,
             'expiry_year' => $customer->sources->data[0]->exp_year,
             'number' => $customer->sources->data[0]->last4,
             'status' => 'active',
             'is_default' => 1
            );
      $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');
    }

    $charge = \Stripe\Charge::create(array(
        "amount" => $amount*100,
        "currency" => "usd",
        "description" => "",
        "customer" => $customer->id,
    ));
    if($charge->id){
      $is_charge_sucess = 'true';
    }
    // echo $is_charge_sucess;

    if($is_charge_sucess == 'true'){  
      $stripe_subscription = \Stripe\Subscription::create([
            'customer' => $customer->id,
            'items' => [[
              'price' => $price_id,
            ]],
          
        ]);
    }
  // echo $stripe_subscription->id;
    $subscriptions = \Stripe\Subscription::retrieve($stripe_subscription->id);

    $data_subscription = array(
      'user_id' => $user_id,
      'stripe_subscription_id' => $stripe_subscription->id,
      'date_added' => date('Y/m/d'),
      'package_name' => $package_name,
      'package_id' => $package_id,
      'package_price' => $amount,
      'start_date' => date('Y-m-d', $subscriptions->current_period_start),
      'end_date' => date('Y-m-d', $subscriptions->current_period_end),
      'status' => "active",
      'renewal_type' => "paid",
      'price_id' => $price_id,
      'stripe_card_id' => $customer->sources->data[0]->id
    );
    $this->CommonModel->add_data($data_subscription,'subscription');
    $data_subscription_payment = array(
      'user_id' => $user_id,
      'date_added' => date('Y/m/d'),
      'package_name' => $package_name,
      'package_id' => $package_id,
      'amount' => $amount,
      'payment_method' => "Stripe",
      'current_period_end' => date('Y-m-d', $subscriptions->current_period_end),
      'transaction_id' => $charge->id,
      'price_id' => $price_id,
      'stripe_card_id' => $customer->sources->data[0]->id
    );
    $this->CommonModel->add_data($data_subscription_payment,'subscription_payment');
    // $store = $this->CommonModel->get_store();
    $customer_data = array(
      'stripe_subscription_id' => $stripe_subscription->id,
      'stripe_customer_id' => $customer->id,
      'stripe_customer_email' => $customer->email,
      'stripe_card_id' => $customer->sources->data[0]->id,
      'subscribed' => 1 
    );
    $this->CommonModel->update_data($customer_information->id,'customers',$customer_data);
    

    // $data_notification = array(
    //   'entity_id' => 1,
    //   'entity_type' => 'admin',
    //   'description' => "Store $store->store_name has been subscribed to Printafill designers usage package",
    //   'date_added' => date('Y-m-d H:i:s'),
    //   'status' => 1
    // );
    // $this->CommonModel->add_data($data_notification,'notification');
    // $data_notification1 = array(
    //   'entity_id' => $this->aauth->get_user_id(),
    //   'entity_type' => 'store',
    //   'description' => "Store $store->store_name has been subscribed to Printafill designers usage package",
    //   'date_added' => date('Y-m-d H:i:s'),
    //   'status' => 1
    // );
    // $this->CommonModel->add_data($data_notification1,'notification');
    if($stripe_subscription->id){
      // $store_data = $this->CommonModel->get_store();
      // $user_data = $this->aauth->get_user($user_id);
      // $to = $user_data->email;
      // $template_id = $this->aauth->get_system_var('new_subscription_mail');
      // $attr = array(
      //         "STORENAME"=> $store_data->store_name,
      //         "PACKNAME"=> $package_name,
      //         "PTYPE"=> "Designer Usage",
      //         "EMAIL"=> $to,
      //         "RDATE"=> date('Y-m-d', $subscriptions->current_period_end),
      //       );
      // $this->aauth->send_sendinblue_mail($template_id, $to, $attr);

      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Subscribed  Succesfully!');
      // $tproject_id = $this->session->userdata('tproject_id');
      // if($tproject_id){
      //   redirect("home/preview_project?id=$tproject_id");
      // }
      redirect('customer/profile_settings');
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to Subscribed!');
        redirect('customer/profile_settings');
    }
  }
  public function cancel_package($pack_id){
    $customer_information = $this->CustomerModel->get_customer_details();
    $user_id = $this->aauth->get_user_id();
    $package_details = $this->CommonModel->get_package_details($pack_id);
    $subscription = $this->CommonModel->get_subscription($customer_information->stripe_subscription_id);
    if ($customer_information->stripe_subscription_id) {  
      $subscriptions = \Stripe\Subscription::retrieve($customer_information->stripe_subscription_id);
      $cancel_sub = $subscriptions->cancel();
      // echo $cancel_sub;
      // die;
      if($cancel_sub){
        $update_data = array(
          'status' => "closed",
          'date_added' => date('Y/m/d'), 
        );
        $this->CommonModel->update_data($subscription->id,'subscription',$update_data);
        $customers_data = array(
          'stripe_subscription_id' => "",
          'subscribed' => "" 
        );
        $this->CommonModel->update_data($customer_information->id,'customers',$customers_data);

        // $attr = array("STORENAME"=> $store->store_name,
        //               "OLDPNAME"=> $package_details->name,
        //               "EMAIL"=> $store->stripe_customer_email,
        //               "PTYPE"=> "Designer Usage",
        //               //"READMOREHOME" => $home_page,
        //               //"LOGIN" => $login,
        //              "YEAR" => date('Y'));

        // $package_template_id = $this->aauth->get_system_var('subscription_cancelled_mail');
        // $to_mail = $store->stripe_customer_email;
        // // $package_attr = array("NAME"=>$user_first_name,
        // //                       "PNAME"=> $free_package_detail->name,
        // //                       "EMAIL"=> $customer->email);
        // $this->aauth->send_sendinblue_mail($package_template_id, $to_mail, $attr);
  
      
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Cancel Package  Succesfully!');
        redirect('customer/profile_settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Cancel Package!');
        redirect('customer/profile_settings');
      }
    }

  }
  public function change_package($pack_id){
    $customer_information = $this->CustomerModel->get_customer_details();
    $user_id = $this->aauth->get_user_id();
    $package_details = $this->CommonModel->get_package_details($pack_id);
    $subscription = $this->CommonModel->get_subscription($customer_information->stripe_subscription_id);
    if($customer_information->stripe_subscription_id) {
      $stripe_subscription = \Stripe\Subscription::retrieve($customer_information->stripe_subscription_id);
      $stripe_subscription->plan = $package_details->price_id;
      $res = $stripe_subscription->save();
      $package_change_request = array(
      	'user_id' => $user_id, 
      	'date' =>  date('Y-m-d H:i:s'), 
      	'from_package' => $subscription->package_id, 
      	'to_package' => $pack_id, 
      	'status' => 1
      );
      $this->CommonModel->add_data($package_change_request,'package_change_request');
      $update_data = array(
        'status' => "closed",
        'date_added' => date('Y/m/d'), 
      );
      $this->CommonModel->update_data($subscription->id,'subscription',$update_data);
      $data_subscription = array(
        'user_id' => $user_id,
        'stripe_subscription_id' => $customer_information->stripe_subscription_id,
        'date_added' => date('Y/m/d'),
        'package_name' => $package_details->name,
        'package_id' => $package_details->id,
        'package_price' => $package_details->price,
        'start_date' => date('Y-m-d', $res->current_period_start),
        'end_date' => date('Y-m-d', $res->current_period_end),
        'status' => "active",
        'renewal_type' => "paid",
        'price_id' => $package_details->price_id,
      );
      $this->CommonModel->add_data($data_subscription,'subscription');
      if($res->id){

        // $store_data = $this->CommonModel->get_store();
        // $user_data = $this->aauth->get_user($user_id);
        // $to = $user_data->email;
        // $template_id = $this->aauth->get_system_var('subscription_updated_mail');
        // $attr = array(
        //         "STORENAME"=> $store_data->store_name,
        //         "PACKNAME"=> $package_details->name,
        //         "OLDNAME"=> (isset($subscription->package_name) && !empty($subscription->package_name)) ? $subscription->package_name : '',
        //         "PTYPE"=> "Designer Usage",
        //         "EMAIL"=> $to,
        //         "RDATE"=> date('Y-m-d', $res->current_period_end),
        //       );
        // $this->aauth->send_sendinblue_mail($template_id, $to, $attr);

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Subscription Updated  Succesfully!');
          redirect('customer/profile_settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Update!');
          redirect('customer/profile_settings');
      }
    }
  }

  public function card_management()
  {
    $result = array();
    $result['status'] = 'failure';
    $user_id = $this->aauth->get_user_id();
    $user = $this->aauth->get_user($user_id);
    $token = $_POST['stripeToken'];
    $email = $user->email;
    if(!empty($user) && !empty($token) && !empty($email)){
      $customer_details = $this->StoreModel->get_customer_details();
      $customer_id = $customer_details->stripe_customer_id;
      $customer_email = $customer_details->stripe_customer_email;
      try{
        $customer = \Stripe\Customer::retrieve($customer_id);
      } catch (Exception $e) {
        $customer = '';
        // $body = $e->getJsonBody();
        // $result['card_creation_error'] = $body['error'];
      }
      if(!empty($customer)){
        $new_card_data =   $customer->sources->create(array("source" => $token));
        // echo '<pre>';
        // print_r($new_card_data);
        // echo '</pre>';
        // die;
        $card_data = array(
                'stripe_card_id' => $new_card_data->id,
                'entity_type' => 'customer',
                'entity_id' => $user->id,
                'brand' => $new_card_data->brand,
                'country' => $new_card_data->country,
                'expiry_month' => $new_card_data->exp_month,
                'expiry_year' => $new_card_data->exp_year,
                'number' => $new_card_data->last4,
                'status' => 'active'
              );
        $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');
        $result['created_card_id'] = $created_credit_card_id;
        $result['status'] = 'success';
      }
    }
    if($created_credit_card_id){
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Card has been Successfully Added!');
        redirect('customer/profile_settings');
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to Add Card!');
        redirect('customer/profile_settings');
    }
  }

  public function notification(){
    $this->check_login();
    $this->load->view('customer/notifications');
  }
  public function delete_notification()
  {
    $this->check_login();
    $data_id = $this->input->post('data_id');
    $delete = $this->CommonModel->delete_data($data_id,'notification');
    echo json_encode(array('data_id'=>$data_id,'status'=>($delete)?'1':'0'));
  }
  public function do_notification_action(){
    $this->check_login();
    $action = $this->input->post('action');
    $notification_ids = $this->input->post('notification_id[]');
    // echo "<pre>";
    // echo "action : $action";
    // print_r($notification_ids);
    // echo "</pre>";
    // die();
    if($notification_ids){
      foreach ($notification_ids as $key => $value) {
        if($action == 'read'){
          $data['is_read'] =1;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'unread'){
          $data['is_read'] =0;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'starred'){
          $data['is_starred'] =1;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'unstarred'){
          $data['is_starred'] =0;
          $this->CommonModel->update_data($value,'notification',$data);
        }
        if($action == 'delete'){
          // $data['is_read'] =1;
          $this->CommonModel->delete_data($value,'notification');
        }
      }
    }

    if($notification_ids && $action){
      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Successfully Updated!');
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to Update!');
    }
    redirect('customer/notification');
  }

  public function manage_order(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $tes = $this->input->post();
      echo "<pre>";
      print_r($tes);
      echo "</pre>";
      die();
    }
    $this->load->view('customer/manage_order');
  }

  public function order_list(){
    $this->check_login();
    $this->load->view('customer/order_list');
  }

  public function order_details(){
    $this->check_login();
    $this->load->view('customer/order_details');
  }

}