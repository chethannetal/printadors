<?php
class Customer extends CI_Controller{

  public $config_vars;

  /** One-time "Shopify store setup" add-on offered with Shopify plans (USD, config/shopify_addon.php). */
  private function _store_setup_fee(){
    $this->config->load('shopify_addon', FALSE, TRUE);
    $fee = $this->config->item('shopify_store_setup_fee');
    return (is_numeric($fee) && $fee > 0) ? (float) $fee : 0.0;
  }
	public function __construct()
	{
  	parent::__construct();

  	$this->load->model('CustomerModel');
    $this->load->model('CommonModel');
    $this->load->model('Ready_design_model');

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

  public function check_login(){
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
      redirect('login');
    }else{
      $customer = $this->CustomerModel->get_customer_details();
      if((isset($customer->subscribed) &&  !empty($customer->subscribed)) || (isset($customer->is_pay_as_you_go_selected) &&  !empty($customer->is_pay_as_you_go_selected))){
        return true;
      }else{
        redirect('customer/register_type');
      }
    }
  }

  public function check_subscription(){
    $customer = $this->CustomerModel->get_customer_details();
    if((isset($customer->subscribed) &&  !empty($customer->subscribed)) || (isset($customer->subscribed) &&  !empty($customer->subscribed))){
      return true;
    }
    return false;
  }

  public function check_reset_password(){
		$user_id = $this->aauth->get_user_id();
		$user = (isset($user_id) && !empty($user_id)) ? $this->aauth->get_user($user_id) : '';
		//array($user);
		$check_admin_set_password = ($user) ? $user->is_admin_set_password : '';
		return $check_admin_set_password;
	}


  public function dashboard(){
    $this->check_login();
    $is_admin_set_password = $this->check_reset_password();
		//echo $email = ($user) ? $user->is_admin_set_password;
		if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
      $data['is_admin_set_password'] = 1;
      $data['user_id'] = base64_encode($this->aauth->get_user_id());
			$this->load->view('reset_password',$data);
		}else{
      $data['customer_details'] = $this->CustomerModel->get_customer_details();
      $data['latest_order'] = $this->CustomerModel->get_latest_order_dashboard();
      $data['pending_for_approval_order'] = $this->CustomerModel->get_pending_for_approval_order_dashboard();
      $data['complete_order'] = $this->CustomerModel->get_completed_order_dashboard();
      $data['invoices'] = $this->CustomerModel->get_invoices_dashboard();

      // Dashboard widgets (previously queried inside the view).
      $pending_orders = $this->CustomerModel->get_pending_order_dashboard();
      $awaiting_final_file = 0;
      if ($pending_orders) {
        foreach ($pending_orders as $order) {
          if (isset($order->stage_status) && $order->stage_status == 'pending_for_printable_file') {
            $awaiting_final_file++;
          }
        }
      }
      $data['stats'] = array(
        'pending'             => $pending_orders ? count($pending_orders) : 0,
        'pending_for_approval'=> $data['pending_for_approval_order'] ? count($data['pending_for_approval_order']) : 0,
        'awaiting_final_file' => $awaiting_final_file,
        'completed'           => $data['complete_order'] ? count($data['complete_order']) : 0,
      );
      $data['approval_queue'] = $this->CustomerModel->get_pending_for_approval_orders_dashboard();
      $data['final_file_queue'] = $this->CustomerModel->get_pending_for_printable_file_dashboard();

      $data['title'] = 'Dashboard | Printadors';
      $this->load->helper('portal');
      // New design (assets/customer-v2). Previous design: 'customernew/dashboard'.
      $this->load->view('customer_v2/dashboard',$data);
    }
  }

  /**
   * Ownership guards: an order / draft may only be viewed or changed by the customer who owns it.
   * Unknown ids and other customers' ids get a 404 (or a JSON error for AJAX endpoints).
   */
  private function _owned_order($order_id){
    $order_id = (int) $order_id;
    $order = $order_id ? $this->CommonModel->get_order_details($order_id) : null;
    if (!$order || (int) $order->customer_user_id !== (int) $this->aauth->get_user_id()) { return false; }
    return $order;
  }
  /** New orders need an active subscription: pay-as-you-go is no longer offered. */
  private function _has_plan(){
    $c = $this->CustomerModel->get_customer_details();
    return $c && !empty($c->subscribed) && $c->subscribed == 1;
  }
  /** Sends customers without a subscription to the plans page (pay-as-you-go customers keep their existing orders). */
  private function _require_plan(){
    if ($this->_has_plan()) { return; }
    $this->session->set_flashdata('error', 1);
    $this->session->set_flashdata('message', 'Pay as you go is no longer available. Choose a subscription plan to place new orders.');
    redirect('customer/upgrade_package');
  }
  /** What a draft costs at checkout; the same rule save_order() uses to pick the amount. */
  private function _draft_payable($temp, $customer){
    $subscribed = !empty($customer->subscribed) && $customer->subscribed == 1;
    return round((float) ($subscribed ? $temp->priority_total : $temp->grand_total), 2);
  }

  /** An existing order can be made a rush order while it waits for a designer and is not one already. */
  private function _can_rush($order){
    return $order && $order->stage_status === 'pending_for_assign' && (int) $order->is_rush_order !== 1;
  }

  /**
   * v2 payment page (customer_v2/payment) for both rush payments:
   *   'draft' – a new order with rush items, from save_order()  → create_payment / update_payment
   *   'rush'  – making an existing order a rush order            → create_rush_order_payment / update_rush_order_payment
   */
  private function _payment_v2($kind, $id){
    $this->load->helper('portal');
    $base = base_url();
    $customer = $this->CustomerModel->get_customer_details();
    $subscribed = !empty($customer->subscribed) && $customer->subscribed == 1;
    $lines = array();
    if ($kind === 'draft') {
      $temp = $this->CommonModel->get_order_temporary_data($id);
      $amount = $this->_draft_payable($temp, $customer);
      $rows = $this->CommonModel->get_order_details_temporary_data($id);
      if ($rows) {
        foreach ($rows as $d) {
          $fee = $subscribed ? (float) $d->priority_charge : (float) $d->total;
          if ($subscribed && $fee <= 0) { continue; }
          $lines[] = array('name' => (string) $d->order_name, 'note' => $subscribed ? 'Rush order charge' : (!empty($d->is_rush_order) ? 'Includes rush order' : ''), 'amount' => $fee);
        }
      }
      $data = array(
        'heading'  => $subscribed ? 'Pay the rush order charge' : 'Pay for your order',
        'lede'     => $subscribed ? 'Design work is included in your plan. You only pay for the faster turnaround. Your order is created as soon as the payment goes through.' : 'Your order is created as soon as the payment goes through.',
        'project'  => (string) $temp->order_name,
        'create'   => $base . 'customer/create_payment',
        'payload'  => array('temp_data_id' => (int) $id, 'order_id' => (int) $id),
        'return'   => $base . 'customer/update_payment?order_temp_id=' . rawurlencode(base64_encode((string) $id)),
        'back'     => $base . 'customer/preview_order?id=' . (int) $id,
        'back_label' => 'Back to review',
      );
    } else {
      $order = $this->CommonModel->get_order_details($id);
      $amount = (float) $this->aauth->get_system_var('rush_order_amount');
      $lines[] = array('name' => (string) $order->order_name, 'note' => 'Rush order fee · Order #' . (int) $id, 'amount' => $amount);
      $data = array(
        'heading'  => 'Make this a rush order',
        'lede'     => 'Pay the rush fee and your order moves to the front of the queue with a faster turnaround.',
        'project'  => (string) $order->order_name,
        'create'   => $base . 'customer/create_rush_order_payment',
        'payload'  => array('order_id' => (int) $id),
        'return'   => $base . 'customer/update_rush_order_payment?order_id=' . rawurlencode(base64_encode((string) $id)),
        'back'     => $base . 'customer/order_details?id=' . (int) $id,
        'back_label' => 'Back to order',
      );
    }
    $data['kind'] = $kind;
    $data['amount'] = $amount;
    $data['lines'] = $lines;
    $data['email'] = !empty($customer->email_id) ? (string) $customer->email_id : '';
    $data['stripe_key'] = $this->stripe_publishable_key;
    $this->load->view('customer_v2/payment', $data);
  }

  private function _owned_temp_order($order_temporary_id){
    $order_temporary_id = (int) $order_temporary_id;
    $temp = $order_temporary_id ? $this->CommonModel->get_order_temporary_data($order_temporary_id) : null;
    if (!$temp || (int) $temp->customer_user_id !== (int) $this->aauth->get_user_id()) { return false; }
    return $temp;
  }

  /** 'shopify' for customers on an active Shopify package, otherwise 'subscription'. */
  private function _category_package_type($limit){
    return !empty($limit['is_shopify_package']) ? 'shopify' : 'subscription';
  }

  public function manage_order(){
    $this->check_login();
    $this->_require_plan();
    $customer_details = $this->CustomerModel->get_customer_details();
    $package_details = $this->CustomerModel->check_shopify_order_limit($customer_details->user_id);
    // if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
    //   $this->load->view('customernew/order/subscription_order/step1');
    // }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
    //   $package_details = $this->CommonModel->get_min_price_from_package();
    //   $data['package_price'] = $package_details->price;
    //   $this->load->view('customernew/order/order_step/step1');
    // }
    if ($_SERVER['REQUEST_METHOD'] != 'POST') {
      // New single-page order form (assets/customer-v2). Previous design: 'customernew/order/order_step/step1'
      // followed by choose_category -> add_order_details. The Shopify order limit is enforced in the view data.
      $this->_new_project_v2($package_details);
      return;
    }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_name = $this->input->post('order_name');
      $order_temporary_id = $this->input->post('order_temporary_id');
      if ($order_temporary_id && !$this->_owned_temp_order($order_temporary_id)) { show_404(); }
      $customer_details = $this->CustomerModel->get_customer_details();
      // $input = $this->input->post();
      // echo "<pre>";
      // print_r($input);
      // echo "</pre>";
      // die();
      if($order_temporary_id){
        $order_temporary_data = array(
          'customer_user_id' => $this->aauth->get_user_id(),
          'order_name' => $order_name,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'order_type' => (isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && ($customer_details->is_pay_as_you_go_selected == 1)) ? 'pay_as_you_go' : 'subscription',
        );
        $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);
      }else{
        $order_temporary_data = array(
          'customer_user_id' => $this->aauth->get_user_id(),
          'order_name' => $order_name,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id(),
          'order_type' => (isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && ($customer_details->is_pay_as_you_go_selected == 1)) ? 'pay_as_you_go' : 'subscription',
        );
        $order_temporary_id = $this->CommonModel->add_data($order_temporary_data,'order_temporary_data');
      }
      redirect("customer/choose_category?id=$order_temporary_id");
    }
  }
  /**
   * Single-page "Start a project" form (v2 design). Not routable (leading underscore).
   * Submits line items to the existing add_order_details() handler, so pricing, uploads,
   * Dropbox, preview and checkout keep using the existing code.
   */
  private function _new_project_v2($limit){
    $this->load->helper('portal');
    $nav = pt_nav_data();
    $user_id = $this->aauth->get_user_id();

    $data['limit_reached'] = (!empty($limit['is_shopify_package']) && empty($limit['allowed']));
    $data['limit_message'] = !empty($limit['message']) ? $limit['message'] : '';

    // Shopify-package customers see Shopify categories; everyone else sees subscription categories.
    $package_type = $this->_category_package_type($limit);
    // Shopify customers only fill in a description and attachments per design type.
    $data['is_shopify'] = ($package_type === 'shopify');
    $categories = array();
    $category_list = $this->CommonModel->category_list($package_type);
    if ($category_list) {
      foreach ($category_list as $cat) {
        $subs = $this->CommonModel->get_sub_category_list_by_category($cat->id);
        if (!$subs) { continue; }
        $items = array();
        foreach ($subs as $sub) {
          $items[] = array(
            'id'          => (int) $sub->id,
            'name'        => (string) $sub->name,
            'icon'        => !empty($sub->icon) ? base_url() . $sub->icon : '',
            'price'       => (float) $sub->price,
            'due_days'    => (int) $sub->due_days,
            'sizes'       => !empty($sub->has_sizes),
            'medium'      => !empty($sub->has_mediums),
            'style'       => !empty($sub->has_style),
            'orientation' => !empty($sub->has_orientation),
          );
        }
        $categories[] = array('id' => (int) $cat->id, 'name' => (string) $cat->name, 'items' => $items);
      }
    }
    $data['categories'] = $categories;

    $lists = array();
    foreach (array('output_file', 'medium', 'style', 'orientation') as $type) {
      $lists[$type] = array();
      $rows = $this->CommonModel->get_data_list($type);
      if ($rows) {
        foreach ($rows as $r) { $lists[$type][] = array('id' => (string) $r->id, 'name' => (string) $r->name); }
      }
    }
    $data['lists'] = $lists;

    // Subscription customers pay the rush fee; pay-as-you-go rush is quoted later (same as before).
    $data['rush_amount'] = $nav['is_subscribed'] ? (float) $this->aauth->get_system_var('rush_order_amount') : 0;
    $package = $this->CommonModel->get_min_price_from_package();
    $data['package_price'] = ($package && $package->price) ? (float) $package->price : 0;

    // Resume a draft (customer/manage_order?id=...) — only the owner's drafts.
    $data['draft'] = null;
    $draft_id = (int) $this->input->get('id');
    if ($draft_id) {
      $temp = $this->CommonModel->get_order_temporary_data($draft_id);
      if ($temp && (int) $temp->customer_user_id === (int) $user_id) {
        $items = array();
        $details = $this->CommonModel->get_order_details_temporary_data($draft_id);
        if ($details) {
          foreach ($details as $d) {
            $attachments = array();
            $rows = $this->CommonModel->get_order_temporary_attachments('order', $d->id);
            if ($rows) {
              foreach ($rows as $a) {
                $attachments[] = array('id' => (string) $a->id, 'path' => (string) $a->path, 'description' => (string) $a->description,
                                       'name' => $a->path ? basename($a->path) : '');
              }
            }
            $items[] = array(
              'detail_id'   => (int) $d->id,
              'sub_category'=> (int) $d->sub_category,
              'output_file' => $d->output_file ? explode(', ', $d->output_file) : array(),
              'rush'        => !empty($d->is_rush_order),
              'width'       => (string) $d->width,
              'height'      => (string) $d->height,
              'sizes'       => (string) $d->sizes,
              'medium'      => (string) $d->medium,
              'style'       => (string) $d->style,
              'orientation' => (string) $d->orientation,
              'due_date'    => !empty($d->due_date_by_customer) ? date('Y-m-d', strtotime($d->due_date_by_customer)) : (!empty($d->due_date) ? date('Y-m-d', strtotime($d->due_date)) : ''),
              'description' => (string) $d->description,
              'price'       => (float) $d->price,
              'approval_type'  => (string) $d->approval_type,
              'approval_email' => (string) $d->approval_email,
              'approval_phone' => (string) $d->approval_phone_no,
              'attachments' => $attachments,
            );
          }
        }
        $data['draft'] = array('id' => (int) $temp->id, 'order_name' => (string) $temp->order_name, 'ai_tool' => !empty($temp->ai_tool), 'want_print' => !empty($temp->want_print), 'items' => $items);
      }
    }

    $data['title'] = ($nav['is_subscribed'] ? 'Start a project' : 'Request a quotation') . ' | Printadors';
    $this->load->view('customer_v2/new_project', $data);
  }

  /**
   * JSON endpoint for the single-page order form.
   * Does what manage_order (POST) + choose_category (POST) did: creates/updates the draft
   * (order_temporary_data) and its line items (order_details_temporary_data) for the chosen sub categories.
   * Returns the draft id and the line item ids the form then posts to add_order_details().
   */
  public function new_project_save(){
    $this->check_login();
    $respond = function ($status, $payload = array(), $code = 200) {
      $this->output->set_status_header($code)->set_content_type('application/json')
        ->set_output(json_encode(array_merge(array('status' => $status), $payload)));
    };
    if ($_SERVER['REQUEST_METHOD'] != 'POST') { return $respond('error', array('message' => 'Invalid request.'), 405); }
    if (!$this->_has_plan()) { return $respond('error', array('message' => 'Pay as you go is no longer available. Choose a subscription plan to place new orders.'), 403); }

    $user_id  = $this->aauth->get_user_id();
    $customer = $this->CustomerModel->get_customer_details();
    $or_name  = trim((string) $this->input->post('order_name'));
    $order_temporary_id = (int) $this->input->post('order_temporary_id');
    $sub_category = array_values(array_unique(array_filter(array_map('intval', (array) $this->input->post('sub_category')))));

    if ($or_name === '') { return $respond('error', array('message' => 'Give your project a name.'), 422); }
    if (!$sub_category)  { return $respond('error', array('message' => 'Choose at least one design type.'), 422); }

    $limit = $this->CustomerModel->check_shopify_order_limit($customer->user_id);
    if (!empty($limit['is_shopify_package']) && empty($limit['allowed'])) {
      return $respond('error', array('message' => 'Your order limit has been reached. Please upgrade to create more orders.'), 403);
    }

    $package_type = $this->_category_package_type($limit);
    $sub_details = array();
    foreach ($sub_category as $sid) {
      $sd  = $this->CommonModel->get_sub_category_details($sid);
      $cat = $sd ? $this->CommonModel->get_category_details($sd->category_id) : null;
      // Only design types from the customer's own category list (Shopify vs subscription) are accepted.
      if (!$sd || !$cat || (string) $cat->package_type !== $package_type) {
        return $respond('error', array('message' => 'One of the chosen design types is not available for your package.'), 422);
      }
      $sub_details[$sid] = $sd;
    }

    if ($order_temporary_id) {
      $temp = $this->CommonModel->get_order_temporary_data($order_temporary_id);
      if (!$temp || (int) $temp->customer_user_id !== (int) $user_id) {
        return $respond('error', array('message' => 'This draft could not be found.'), 404);
      }
    }

    // --- as manage_order() POST ---
    $is_payg = (isset($customer->is_pay_as_you_go_selected) && !empty($customer->is_pay_as_you_go_selected) && ($customer->is_pay_as_you_go_selected == 1));
    $order_temporary_data = array(
      'customer_user_id' => $user_id,
      'order_name' => $or_name,
      'date_added' => date('Y-m-d H:i:s'),
      'added_by' => $user_id,
      'order_type' => $is_payg ? 'pay_as_you_go' : 'subscription',
    );
    if ($order_temporary_id) {
      $this->CommonModel->update_data($order_temporary_id, 'order_temporary_data', $order_temporary_data);
    } else {
      $order_temporary_id = $this->CommonModel->add_data($order_temporary_data, 'order_temporary_data');
    }
    if (!$order_temporary_id) { return $respond('error', array('message' => 'Could not save your project. Please try again.'), 500); }

    // --- as choose_category() POST ---
    $already_added = array();
    $existing = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
    if ($existing) {
      foreach ($existing as $todd) {
        $already_added[] = (int) $todd->sub_category;
        $sd  = $this->CommonModel->get_sub_category_details($todd->sub_category);
        $cat = $sd ? $this->CommonModel->get_category_details($sd->category_id) : null;
        $name = $or_name . ' - ' . (($cat && !empty($cat->name)) ? $cat->name : '') . ' ' . (($sd && !empty($sd->name)) ? $sd->name : '');
        $this->CommonModel->update_data($todd->id, 'order_details_temporary_data', array('order_name' => $name));
      }
    }
    foreach ($already_added as $aasc) {
      if (!in_array($aasc, $sub_category)) {
        $this->CommonModel->delete_temporary_order_details_by_sub_category($order_temporary_id, $aasc);
      }
    }
    foreach ($sub_category as $value) {
      if (in_array($value, $already_added)) { continue; }
      $sd  = $sub_details[$value];
      $cat = $this->CommonModel->get_category_details($sd->category_id);
      $name = $or_name . ' - ' . (($cat && !empty($cat->name)) ? $cat->name : '') . ' ' . (!empty($sd->name) ? $sd->name : '');
      $this->CommonModel->add_data(array(
        'order_temporary_data_id' => $order_temporary_id,
        'customer_id' => ((isset($customer->id) && !empty($customer->id)) ? $customer->id : ''),
        'order_name' => $name,
        'due_date' => date('Y-m-d H:i:s', strtotime("+$sd->due_days days")),
        'category' => (!empty($sd->category_id) ? $sd->category_id : ''),
        'sub_category' => $value,
      ), 'order_details_temporary_data');
    }

    $items = array();
    $rows = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
    if ($rows) {
      foreach ($rows as $r) { $items[] = array('id' => (int) $r->id, 'sub_category' => (int) $r->sub_category); }
    }
    return $respond('success', array('order_temporary_id' => (int) $order_temporary_id, 'items' => $items));
  }

  public function choose_category(){
    $this->check_login();
    $this->_require_plan();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $sub_category = $this->input->post('sub_category');
      $order_temporary_id = $this->input->post('order_temporary_id');
      if (!$this->_owned_temp_order($order_temporary_id)) { show_404(); }
      $sub_total = $this->input->post('sub_total');
      $temporary_order_data = $this->CommonModel->get_order_temporary_data($order_temporary_id);
      $temporary_order_data_details = ($order_temporary_id) ? $this->CommonModel->get_order_details_temporary_data($order_temporary_id) : '';
      $or_name = $temporary_order_data->order_name;
      $input = $this->input->post();
      // echo "<pre>";
      // print_r($input);
      // print_r($temporary_order_data_details);
      // print_r($sub_category);
      // echo "</pre>";
      // die();
      $already_added_sub_categories = array();
      if($temporary_order_data_details){
        foreach ($temporary_order_data_details as $key => $todd) {
          // echo "<pre>";
          $already_added_sub_categories[] = $todd->sub_category;
          $sub_category_details = $this->CommonModel->get_sub_category_details($todd->sub_category);
            // $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));
          $order_name = '';
          $category_details = $this->CommonModel->get_category_details($sub_category_details->category_id);
          $order_name = ((isset($or_name) && !empty($or_name)) ? $or_name : '') . ' - ' . ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : '') . ' ' . ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : '');
          $order_data = array(
            'order_name' => ((isset($order_name) && !empty($order_name)) ? $order_name : ''),
          );
          $this->CommonModel->update_data($todd->id,'order_details_temporary_data',$order_data);
        }
      }

      // echo "<pre>";
      // print_r($already_added_sub_categories);
      // echo "</pre>";

      // foreach ($sub_category as $value) {
      //   if(in_array($value,$already_added_sub_categories)){
      //     echo "<br> ide <br>";
      //   }else{
      //     echo "<br>illa<br>";
      //   }
      // }
      // echo "<pre>";
      // print_r($already_added_sub_categories);
      // echo "</pre>";
      // die();

      $grand_total_value = $sub_total;
      if(isset($temporary_order_data->priority_total) && !empty($temporary_order_data->priority_total)){
        $grand_total_value = $sub_total + $temporary_order_data->priority_total;
      }
      
      $customer_details = $this->CustomerModel->get_customer_details();
      if($order_temporary_id){

      	// Comment start for pay as you go new concept

        // $order_temporary_data = array(
        //   'sub_total' => $sub_total,
        //   // 'priority_total' => 0,
        //   'grand_total' => $grand_total_value,
        // );
        // $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);

        // End for pay as you go new concept

        // if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
        //   $order_temporary_data = array(
        //     'sub_total' => $sub_total,
        //     // 'priority_total' => 0,
        //     'grand_total' => $sub_total,
        //   );
        //   $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);
        // }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
        //   $order_temporary_data = array(
        //     'sub_total' => $sub_total,
        //     // 'priority_total' => 0,
        //     'grand_total' => $sub_total,
        //   );
        //   $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);
        // }



        // $this->CommonModel->delete_data_by_column('order_temporary_data_id', $order_temporary_id, 'order_details_temporary_data');

        //deletion of already added sub category by cjecking current sub categories
        foreach ($already_added_sub_categories as $key => $aasc) {
          if(in_array($aasc,$sub_category)){
          }else{
            $this->CommonModel->delete_temporary_order_details_by_sub_category($order_temporary_id,$aasc);
          }
        }
        foreach ($sub_category as $value) {
          if(in_array($value,$already_added_sub_categories)){
            // $sub_category_details = $this->CommonModel->get_sub_category_details($value);
            // $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));
            // $order_name = '';
            // $category_details = $this->CommonModel->get_category_details($sub_category_details->category_id);
            // $order_name = ((isset($or_name) && !empty($or_name)) ? $or_name : '') . ' - ' . ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : '') . ' ' . ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : '');
            // $order_data = array(
            //   'order_name' => ((isset($order_name) && !empty($order_name)) ? $order_name : ''),
            // );
            // $this->CommonModel->update_data($value,'order_details_temporary_data',$order_data);
          }else{
            $sub_category_details = $this->CommonModel->get_sub_category_details($value);
            $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));

            $order_name = '';
            $category_details = $this->CommonModel->get_category_details($sub_category_details->category_id);
            $order_name = ((isset($or_name) && !empty($or_name)) ? $or_name : '') . ' - ' . ((isset($category_details->name) && !empty($category_details->name)) ? $category_details->name : '') . ' ' . ((isset($sub_category_details->name) && !empty($sub_category_details->name)) ? $sub_category_details->name : '');
            if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
              $order_data = array(
                'order_temporary_data_id' => $order_temporary_id,
                'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
                'order_name' => ((isset($order_name) && !empty($order_name)) ? $order_name : ''),
                'due_date' => $due_date, //((isset($due_date) && !empty($due_date)) ? date('Y-m-d H:i:s', strtotime($due_date)) : ''),
                'category' => ((isset($sub_category_details->category_id) && !empty($sub_category_details->category_id)) ? $sub_category_details->category_id : ''),
                'sub_category' => ((isset($value) && !empty($value)) ? $value : ''),

                // Comment for pay as you go new concept
                // 'price' => ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''),
                // 'total' => ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''),
              );
            }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
              $order_data = array(
                'order_temporary_data_id' => $order_temporary_id,
                'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
                'order_name' => ((isset($order_name) && !empty($order_name)) ? $order_name : ''),
                'due_date' => $due_date, //((isset($due_date) && !empty($due_date)) ? date('Y-m-d H:i:s', strtotime($due_date)) : ''),
                'category' => ((isset($sub_category_details->category_id) && !empty($sub_category_details->category_id)) ? $sub_category_details->category_id : ''),
                'sub_category' => ((isset($value) && !empty($value)) ? $value : ''),

                // Comment for pay as you go new concept
                // 'price' => ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''),
                // 'total' => ((isset($sub_category_details->price) && !empty($sub_category_details->price)) ? $sub_category_details->price : ''),
              );
            }

            $order_id = $this->CommonModel->add_data($order_data,'order_details_temporary_data');
          }

        }
      }

      redirect("customer/add_order_details?id=$order_temporary_id");
    }
    // The single-page form (manage_order) replaces this step's page; the POST handler above is unchanged.
    redirect('customer/manage_order' . ((int) $this->input->get('id') ? '?id=' . (int) $this->input->get('id') : ''));
    $package_details = $this->CommonModel->get_min_price_from_package();
    $user_id = $this->aauth->get_user_id();
    $subscription_details = $this->CustomerModel->check_shopify_order_limit($user_id);
    // echo '<pre>';
    // print_r($subscription_details);
    // echo '</pre>';
    // die;
    $data['package_price'] = $package_details->price;
    $data['subscription_details'] = $subscription_details;
    $this->load->view('customernew/order/order_step/choose_category',$data);
  }

  public function add_drop_data(){
    // $file_size = '';
    // $file_size = 'uploads/Chrysanthemum.jpg';
    // $file_size_in_bytes[] = number_format($file_size / 1048576, 2);
    $extrachar = random_string('alnum', 5);

    $path = 'uploads/orders/designer_designs/Chrysanthemum.jpg';
    $dropbox_path = 'printadors/uploads/orders/designer_designs/'.$extrachar.'Chrysanthemum.jpg';

    // if($file_size_in_bytes <= 150){
        try {
            $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$path);
            if($upload_to_dropbox){
              $dropbox_data['is_dropbox_uploaded'] = 1;
              $dropbox_data['path'] = $dropbox_path;
              $this->CommonModel->update_data($order_temporary_attachment_id,'order_temporary_attachment',$dropbox_data);
            }
        } catch (FilestackException $e) {
            $path_data['is_dropbox_uploaded'] = 0;
            $path_data['path'] = $path;
            $this->UserModel->update_data($order_temporary_attachment_id,'attachments',$path_data);
            $this->session->set_flashdata('error', 1);
            $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
        }
        
      // }

                    
  }
  public function add_order_details(){
    $this->check_login();
    $this->_require_plan();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $input = $this->input->post();
      $files = $_FILES;

      // $row_count = $this->input->post('row_count');
      // $order_details_id = $this->input->post('order_details_id');

      // foreach ($order_details_id as $key => $value) {
      //   if($value){
      //     $order_details = $this->CommonModel->get_unpaid_order_details_by_id($value);
      //     $row_count_val = $row_count[$key];

      //     $attach_files_presence = $this->input->post('attach_files_presence'.$row_count_val);
      //     // echo "attach_files_presence = $attach_files_presence";
      //     if(isset($attach_files_presence) && !empty($attach_files_presence)){
      //       echo "<br> $value is coming";
      //     }
      //   }
      // }

      // $ai_tool = $this->input->post('ai_tool');

      // echo '<pre>';
      // echo "ai_tool = $ai_tool <br>";
      // // print_r($row_count);
      // print_r($input);
      // // print_r($files);
      // echo '</pre>';
      // die;
      $order_temporary_id = $this->input->post('order_temporary_id');
      $order_details_id = $this->input->post('order_details_id');
      if (!$this->_owned_temp_order($order_temporary_id)) { show_404(); }
      foreach ((array) $order_details_id as $odid) {
        if (!$odid) { continue; }
        $odrow = $this->CommonModel->get_unpaid_order_details_by_id($odid);
        if (!$odrow || (int) $odrow->order_temporary_data_id !== (int) $order_temporary_id) { show_404(); }
      }
      $medium = $this->input->post('medium');
      $style = $this->input->post('style');
      $orientation = $this->input->post('orientation');
      // $rush_order = $this->input->post('rush_order[]');
      $width = $this->input->post('width');
      $height = $this->input->post('height');
      $row_count = $this->input->post('row_count');
      $sizes = $this->input->post('sizes');
      $priority = $this->input->post('priority');

      $price = $this->input->post('price');
      $priority_amount = $this->input->post('priority_amount');
      // $row_tax = $this->input->post('row_tax');
      $row_total = $this->input->post('row_total');

      $description = $this->input->post('description');

      $sub_total = $this->input->post('sub_total');
      $priority_total = $this->input->post('priority_total');
      // $tax_total = $this->input->post('tax_total');
      $grand_total = $this->input->post('grand_total');

      $approval_type = $this->input->post('approval_type');
      $approval_email = $this->input->post('approval_email');
      $approval_phone_no = $this->input->post('user_phone');
      $row_count = $this->input->post('row_count');

      $due_date_by_customer = $this->input->post('due_date_by_customer');

      $ai_tool = $this->input->post('ai_tool');
      // "Do you want us to print?" (New order, Order preferences).
      $want_print = $this->input->post('want_print') ? 1 : 0;

      if($order_temporary_id){
        $order_temporary_data = array(
          'sub_total' => $sub_total,
          'priority_total' => $priority_total,
          'grand_total' => $grand_total,
          'ai_tool' => $ai_tool,
          'want_print' => $want_print,
        );
        $this->CommonModel->update_data($order_temporary_id, 'order_temporary_data', $order_temporary_data);

        foreach ($order_details_id as $key => $value) {
          if($value){
            $order_details = $this->CommonModel->get_unpaid_order_details_by_id($value);
            $row_count_val = $row_count[$key];
            $output_file_list = $this->input->post("output_file$row_count_val");
            $output_file = (isset($output_file_list) && !empty($output_file_list)) ? (implode(', ', $output_file_list)) : '';
            $rush_order = '';
            $rush_order = $this->input->post("rush_order$row_count_val");

            $due_date_by_customer_converted = date('Y-m-d H:i:s', strtotime($due_date_by_customer[$key]));
            $sub_category_details = $this->CommonModel->get_sub_category_details($order_details->sub_category);
            $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));

            $order_data = array(
              'medium' => ((isset($medium[$key]) && !empty($medium[$key])) ? $medium[$key] : ''),
              'width' => ((isset($width[$key]) && !empty($width[$key])) ? $width[$key] : ''),
              'height' => ((isset($height[$key]) && !empty($height[$key])) ? $height[$key] : ''),
              'sizes' => ((isset($sizes[$key]) && !empty($sizes[$key])) ? $sizes[$key] : ''),
              'style' => ((isset($style[$key]) && !empty($style[$key])) ? $style[$key] : ''),
              'orientation' => ((isset($orientation[$key]) && !empty($orientation[$key])) ? $orientation[$key] : ''),
              'description' => ((isset($description[$key]) && !empty($description[$key])) ? $description[$key] : ''),
              'output_file' => ((isset($output_file) && !empty($output_file)) ? $output_file : ''),
              'approval_type' => ((isset($approval_type) && !empty($approval_type)) ? $approval_type : ''),
              'approval_email' => ((isset($approval_email) && !empty($approval_email)) ? $approval_email : ''),
              'approval_phone_no' => ((isset($approval_phone_no) && !empty($approval_phone_no)) ? $approval_phone_no : ''),
              'stage_status' => 'pending_for_assign',
              'priority' => ((isset($priority[$key]) && !empty($priority[$key])) ? $priority[$key] : ''),
              'is_rush_order' => ((isset($rush_order) && !empty($rush_order)) ? $rush_order : 0),
              'price' => ((isset($price[$key]) && !empty($price[$key])) ? $price[$key] : ''),
              // 'tax' => $tax,
              // 'tax_amount' => ((isset($row_tax[$key]) && !empty($row_tax[$key])) ? $row_tax[$key] : ''),
              'priority_charge' => ((isset($priority_amount[$key]) && !empty($priority_amount[$key])) ? $priority_amount[$key] : ''),
              'total' => ((isset($row_total[$key]) && !empty($row_total[$key])) ? $row_total[$key] : ''),
              'due_date_by_customer' => ((isset($due_date_by_customer[$key]) && !empty($due_date_by_customer[$key])) ? $due_date_by_customer_converted : $due_date),
            );

            $this->CommonModel->update_data($value, 'order_details_temporary_data', $order_data);

            $delete_attachments = $this->CommonModel->delete_temporary_order_attachments($value);

            $attachment_ids = $this->input->post('attachment_ids'.$order_details->id.'[]');
            $attached_description = $this->input->post('attached_description'.$order_details->id.'[]');
            $attached_path = $this->input->post('attached_path'.$order_details->id.'[]');

            if($attachment_ids){
              foreach ($attachment_ids as $key => $valueone) {
                $design_attachment_details = array(
                  'order_id' => $order_details->id,
                  'order_name' => ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''),
                  'entity_type' => 'order',
                  'entity_id ' => $order_details->id,
                  'path' => $attached_path[$key],
                  'description' => $attached_description[$key],
                );
                // echo "<pre>";
                // print_r($design_attachment_details);
                // echo "</pre>";
                $this->CommonModel->add_data($design_attachment_details,'order_temporary_attachment');

              }
            }

            $attachment_description = $this->input->post('attach_description'.$row_count_val);

            $this->load->library('upload');
            $files = $_FILES;

            // $has_attachments = $this->input->post("has_attachment$row_count_val");
            // $attach_files_presence = $this->input->post('attach_files_presence'.$row_count_val);
            // if(isset($attach_files_presence) && !empty($attach_files_presence)){

            // }

            $attach_files_presence = $this->input->post('attach_files_presence'.$row_count_val);
            if(isset($attach_files_presence) && !empty($attach_files_presence)){
              $cpt = count($_FILES['attach_file'.$row_count_val]['name']);

              for ($i = 0; $i < $cpt; ++$i) {
                $j = 0;
                $filename = $_FILES['attach_file'.$row_count_val]['name'] = $files['attach_file'.$row_count_val]['name'][$i];
                if (!empty($filename)) {
                  $_FILES['attach_file'.$row_count_val]['type'] = $files['attach_file'.$row_count_val]['type'][$i];
                  $_FILES['attach_file'.$row_count_val]['tmp_name'] = $files['attach_file'.$row_count_val]['tmp_name'][$i];
                  $_FILES['attach_file'.$row_count_val]['error'] = $files['attach_file'.$row_count_val]['error'][$i];
                  $_FILES['attach_file'.$row_count_val]['size'] = $files['attach_file'.$row_count_val]['size'][$i];
                  $config = array(
                    'upload_path' => './uploads/orders/designer_designs',
                    'upload_url' => base_url().'uploads/orders/designer_designs',
                    'allowed_types' => '*',
                    'overwrite' => false,
                      'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                      // 'max_height' => '1024',
                      // 'max_width' => '1024',
                    );
                  if (!is_dir('./uploads/orders/designer_designs')) {
                    mkdir('./uploads/orders/designer_designs', 0777, true);
                  }
                  $this->upload->initialize($config);
                  if (!$this->upload->do_upload('attach_file'.$row_count_val)) {
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message', $this->upload->display_errors());
                    redirect('customer/manage_order');
                  }
                  $upload_name = $this->upload->data();
                  $design_attachment_name[] = $upload_name['file_name'];
                  $path = 'uploads/orders/designer_designs/'.$upload_name['file_name'];
                  $title = ($this->input->post('title'))? $this->input->post('title') : '';


                  $file_size = '';
                  $file_size = $files['attach_file'.$row_count_val]['size'][$i];
                  $file_size_in_bytes = number_format($file_size / 1048576, 2);
                  $extrachar = random_string('alnum', 5);

                  $dropbox_path = 'printadors/uploads/orders/designer_designs/'.$extrachar.$upload_name['file_name'];

                  if (!empty($path)) {
                    $design_attachment_details = array(
                      'order_id' => $value,
                      'order_name' => ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''),
                      'entity_type' => 'order',
                      'entity_id ' => $value,
                      'path' => $path,
                      'description' => $attachment_description[$i],
                    );
                    // echo "<pre>";
                    // print_r($design_attachment_details);
                    // echo "</pre>";
                    $order_temporary_attachment_id = $this->CommonModel->add_data($design_attachment_details,'order_temporary_attachment');

                    if($file_size_in_bytes <= 150){
                      try {
                          $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$path);
                          if($upload_to_dropbox){
                            $dropbox_data['is_dropbox_uploaded'] = 1;
                            $dropbox_data['path'] = $dropbox_path;
                            $this->CommonModel->update_data($order_temporary_attachment_id,'order_temporary_attachment',$dropbox_data);
                          }
                      } catch (FilestackException $e) {
                          $path_data['is_dropbox_uploaded'] = 0;
                          $path_data['path'] = $path;
                          $this->UserModel->update_data($order_temporary_attachment_id,'order_temporary_attachment',$path_data);
                          $this->session->set_flashdata('error', 1);
                          $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                      }
                      
                    }
                  }
                }else{
                  if(isset($attachment_description[$i]) && !empty($attachment_description[$i])){
                    $design_attachment_details = array(
                      'order_id' => $value,
                      'order_name' => ((isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : ''),
                      'entity_type' => 'order',
                      'entity_id ' => $value,
                      // 'path' => $path,
                      'description' => $attachment_description[$i],
                    );
                    // echo "<pre>";
                    // print_r($design_attachment_details);
                    // echo "</pre>";
                    $this->CommonModel->add_data($design_attachment_details,'order_temporary_attachment');
                  }

                }
              }
            }

            
          }
        }
      }
      redirect("customer/preview_order?id=$order_temporary_id");
    }
    // The single-page form (manage_order) replaces this step's page; the POST handler above is unchanged
    // and is what the new form submits to.
    redirect('customer/manage_order' . ((int) $this->input->get('id') ? '?id=' . (int) $this->input->get('id') : ''));
    $customer_details = $this->CustomerModel->get_customer_details();
    if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
      $this->load->view('customernew/order/order_step/subscription_add_order_details');
      // $this->load->view('customer/order/pay_as_you_go_order');
    }elseif(isset($customer_details->is_pay_as_you_go_selected) && !empty($customer_details->is_pay_as_you_go_selected) && $customer_details->is_pay_as_you_go_selected == 1){
      $package_details = $this->CommonModel->get_min_price_from_package();
      $data['package_price'] = $package_details->price;
      $this->load->view('customernew/order/order_step/add_order_details');
      // $this->load->view('customer/order/pay_as_you_go_order',$data);
    }

  }

  public function preview_order(){
    $this->check_login();
    $this->_require_plan();
    if (!$this->_owned_temp_order($this->input->get('id'))) { show_404(); }
    // New design (assets/customer-v2). Previous design: 'customernew/order/order_step/preview_order'.
    $this->_preview_order_v2((int) $this->input->get('id'));
  }

  /** Builds the v2 order review page (customer_v2/preview_order) for a draft the customer owns. */
  private function _preview_order_v2($temp_id){
    $this->load->helper('portal');
    $order = $this->CommonModel->get_order_temporary_data($temp_id);
    $customer = $this->CustomerModel->get_customer_details();
    $subscribed = !empty($customer->subscribed) && $customer->subscribed == 1;
    $name_of = function ($id) { return $id ? (string) $this->CommonModel->get_data_name_by_id($id) : ''; };

    $items = array();
    $rows = $this->CommonModel->get_order_details_temporary_data($temp_id);
    if ($rows) {
      foreach ($rows as $d) {
        $cat = $d->category ? $this->CommonModel->get_category_details($d->category) : null;
        $sub = $d->sub_category ? $this->CommonModel->get_sub_category_details($d->sub_category) : null;
        $outputs = array();
        foreach (($d->output_file ? explode(', ', $d->output_file) : array()) as $v) {
          if ($v) { $outputs[] = strtoupper($name_of($v)); }
        }
        $files = array();
        $atts = $this->CommonModel->get_order_temporary_attachments('order', $d->id);
        if ($atts) {
          foreach ($atts as $a) {
            $f = pt_file_links($a->path);
            if ($f) { $files[] = array('file' => $f, 'description' => (string) $a->description); }
          }
        }
        $due = !empty($d->due_date_by_customer) ? $d->due_date_by_customer : (!empty($d->due_date) ? $d->due_date : '');
        $items[] = array(
          'name'        => (string) $d->order_name,
          'category'    => ($cat ? $cat->name : '') . (($cat && $sub) ? ' › ' : '') . ($sub ? $sub->name : ''),
          'outputs'     => array_values(array_filter($outputs)),
          'rush'        => !empty($d->is_rush_order),
          'rush_fee'    => (float) $d->priority_charge,
          'dimensions'  => !empty($d->sizes) ? trim($d->width . ' × ' . $d->height . ' ' . $d->sizes) : '',
          'medium'      => $name_of($d->medium),
          'style'       => $name_of($d->style),
          'orientation' => $name_of($d->orientation),
          // Same as before: the due date is shown to subscribers only.
          'due'         => $subscribed ? $due : '',
          'description' => pt_safe_html($d->description),
          'files'       => $files,
        );
      }
    }

    $rush_total = $order ? (float) $order->priority_total : 0.0;
    // Same three outcomes as the previous page's buttons.
    if ($subscribed && $rush_total > 0) {
      $submit = array('url' => 'customer/save_order', 'label' => 'Pay $' . number_format($rush_total, 2), 'note' => 'You pay the rush order charge on the next screen. Design work is included in your plan.');
    } elseif ($subscribed) {
      $submit = array('url' => 'customer/save_order', 'label' => 'Submit order', 'note' => 'Design work is included in your plan, so there is nothing to pay.');
    } else {
      $submit = array('url' => 'customer/save_pay_as_you_go_order', 'label' => 'Request a quote', 'note' => 'We review your project and send you a quotation. You pay only after you accept it.');
    }
    $submit['url'] = base_url() . $submit['url'] . '?id=' . $temp_id;

    $data['temp_id'] = $temp_id;
    $data['project'] = $order ? (string) $order->order_name : '';
    $data['ai_tool'] = $order && $order->ai_tool == 1;
    $data['want_print'] = $order && !empty($order->want_print);
    $data['items'] = $items;
    $data['subscribed'] = $subscribed;
    $data['rush_total'] = $rush_total;
    $data['submit'] = $submit;
    $data['edit_url'] = base_url() . 'customer/manage_order?id=' . $temp_id;
    $data['back_url'] = base_url() . 'customer/' . ($subscribed ? 'pending_orders' : 'quotation');
    $this->load->view('customer_v2/preview_order', $data);
  }

  public function save_order(){
    $this->check_login();
    $paying_temp = $this->_owned_temp_order($this->input->get('id'));
    if (!$paying_temp) { show_404(); }
    // Pay-as-you-go customers may still pay a quotation they already received ("View and Pay").
    if (!(isset($paying_temp->quote_status) && $paying_temp->quote_status === 'updated')) { $this->_require_plan(); }
    // if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // }

    // $input = $this->input->post();
    // $files = $_FILES;
    // echo '<pre>';
    // print_r($input);
    // print_r($files);
    // echo '</pre>';
    // die;

    $order_temporary_id = $this->input->get('id');
    $order_temp_id = $order_temporary_id;
    $order_temporary_data = $this->CommonModel->get_order_temporary_data($order_temporary_id);

    $customer_details = $this->CustomerModel->get_customer_details();
    if(isset($customer_details->subscribed) && !empty($customer_details->subscribed) && $customer_details->subscribed == 1){
      if($order_temporary_data->priority_total > 0){

        $data['order_temporary_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
        $data['order_details_temporary_data'] = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
        $data['customer_details'] = $this->CustomerModel->get_customer_details();
        $data['order_temporary_id'] = $order_temporary_id;
        $data['stripe_secret_key'] = $this->stripe_secret_key;
        $data['stripe_publishable_key'] = $this->stripe_publishable_key;
        $data['amount'] = $order_temporary_data->priority_total;
        // New design (assets/customer-v2). Previous design: 'customernew/order/order_step/pay_as_go_checkout'.
        $this->_payment_v2('draft', (int) $order_temporary_id);

      }else{
        $order_temporary_data = $this->CommonModel->get_order_temporary_data($order_temp_id);
        $order_details_temporary_data = $this->CommonModel->get_order_details_temporary_data($order_temp_id);
        $customer_details = $this->CustomerModel->get_customer_details();

        $orders_ids = array();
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
            'due_date' => ((isset($odtd->due_date_by_customer) && !empty($odtd->due_date_by_customer)) ? $odtd->due_date_by_customer : $due_date),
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
            'price' => ((isset($odtd->price) && !empty($odtd->price)) ? $odtd->price : ''),
            'tax' => ((isset($odtd->tax) && !empty($odtd->tax)) ? $odtd->tax : ''),
            'tax_amount' => ((isset($odtd->tax_amount) && !empty($odtd->tax_amount)) ? $odtd->tax_amount : ''),
            'priority_charge' => ((isset($odtd->priority_charge) && !empty($odtd->priority_charge)) ? $odtd->priority_charge : ''),
            'total' => ((isset($odtd->total) && !empty($odtd->total)) ? $odtd->total : ''),
            'payment_status' => 1,

            'description' => ((isset($odtd->description) && !empty($odtd->description)) ? $odtd->description : ''),
            'output_file' => ((isset($odtd->output_file) && !empty($odtd->output_file)) ? $odtd->output_file : ''),
            'approval_type' => ((isset($odtd->approval_type) && !empty($odtd->approval_type)) ? $odtd->approval_type : ''),
            'approval_email' => ((isset($odtd->approval_email) && !empty($odtd->approval_email)) ? $odtd->approval_email : ''),
            'approval_phone_no' => ((isset($odtd->approval_phone_no) && !empty($odtd->approval_phone_no)) ? $odtd->approval_phone_no : ''),
            'stage_status' => ((isset($odtd->stage_status) && !empty($odtd->stage_status)) ? $odtd->stage_status : ''),
            'approval_status' => 'pending',
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'ai_tool' => ((isset($order_temporary_data->ai_tool) && !empty($order_temporary_data->ai_tool)) ? $order_temporary_data->ai_tool : ''),
            'want_print' => !empty($order_temporary_data->want_print) ? 1 : 0,
            // 'invoice_id' => $invoice_id
          );

          $order_id = $this->CommonModel->add_data($order_data,'orders');

          if($order_id){
            array_push($orders_ids,$order_id);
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
              'added_by' => $this->aauth->get_user_id(),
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

        // echo "<pre>";
        // print_r($attr);
        // print_r($order_display_data);
        // echo "<pre>";
        // die;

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

        // $update_order_ids_to_invoice['order_id'] = $update_order_ids;
        // $this->CommonModel->update_data($invoice_id,'invoices',$update_order_ids_to_invoice);

        $this->CommonModel->delete_data_by_column('order_temporary_data_id', $order_temp_id, 'order_details_temporary_data');
        $this->CommonModel->delete_data($order_temp_id,'order_temporary_data');

        if($order_id){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Created Order!');
          redirect('customer/pending_orders');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to create order!');
          redirect('customer/manage_order');
        }
      }
    }else{
      $data['order_temporary_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
      $data['order_details_temporary_data'] = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
      $data['customer_details'] = $this->CustomerModel->get_customer_details();
      $data['order_temporary_id'] = $order_temporary_id;
      $data['stripe_secret_key'] = $this->stripe_secret_key;
      $data['stripe_publishable_key'] = $this->stripe_publishable_key;
      $data['amount'] = $order_temporary_data->grand_total;
      // New design (assets/customer-v2). Previous design: 'customernew/order/order_step/pay_as_go_checkout'.
      $this->_payment_v2('draft', (int) $order_temporary_id);
    }


    // if($order_temporary_data->grand_total > 0){
    //   $data['order_temporary_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
    //   $data['order_details_temporary_data'] = $this->CommonModel->get_order_details_temporary_data($order_temporary_id);
    //   $data['customer_details'] = $this->CustomerModel->get_customer_details();
    //   $data['order_temporary_id'] = $order_temporary_id;
    //   $data['stripe_secret_key'] = $this->stripe_secret_key;
    //   $data['stripe_publishable_key'] = $this->stripe_publishable_key;
    //   $this->load->view('customernew/order/order_step/pay_as_go_checkout',$data);
    // }else{
    //   $order_temporary_data = $this->CommonModel->get_order_temporary_data($order_temp_id);
    //   $order_details_temporary_data = $this->CommonModel->get_order_details_temporary_data($order_temp_id);
    //   $customer_details = $this->CustomerModel->get_customer_details();
    //
    //   $orders_ids = array();
    //   foreach ($order_details_temporary_data as $odtd) {
    //     $order_name = ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : '');
    //     $sub_category_details = $this->CommonModel->get_sub_category_details($odtd->sub_category);
    //     $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));
    //     $order_data = array(
    //       'customer_user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
    //       'customer_id' => ((isset($odtd->customer_id) && !empty($odtd->customer_id)) ? $odtd->customer_id : ''),
    //       'first_name' => ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : ''),
    //       'last_name' => ((isset($customer_details->last_name) && !empty($customer_details->last_name)) ? $customer_details->last_name : ''),
    //       'email_id' => ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''),
    //       'phone_no' => ((isset($customer_details->phone_no) && !empty($customer_details->phone_no)) ? $customer_details->phone_no : ''),
    //       'order_name' => ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : ''),
    //       'due_date' => $due_date,//((isset($odtd->due_date) && !empty($odtd->due_date)) ? $odtd->due_date : ''),
    //       'category' => ((isset($odtd->category) && !empty($odtd->category)) ? $odtd->category : ''),
    //       'sub_category' => ((isset($odtd->sub_category) && !empty($odtd->sub_category)) ? $odtd->sub_category : ''),
    //       'medium' => ((isset($odtd->medium) && !empty($odtd->medium)) ? $odtd->medium : ''),
    //       'width' => ((isset($odtd->width) && !empty($odtd->width)) ? $odtd->width : ''),
    //       'height' => ((isset($odtd->height) && !empty($odtd->height)) ? $odtd->height : ''),
    //       'sizes' => ((isset($odtd->sizes) && !empty($odtd->sizes)) ? $odtd->sizes : ''),
    //
    //       'priority' => ((isset($odtd->priority) && !empty($odtd->priority)) ? $odtd->priority : ''),
    //       'is_rush_order' => ((isset($odtd->is_rush_order) && !empty($odtd->is_rush_order)) ? $odtd->is_rush_order : ''),
    //       'price' => ((isset($odtd->price) && !empty($odtd->price)) ? $odtd->price : ''),
    //       'tax' => ((isset($odtd->tax) && !empty($odtd->tax)) ? $odtd->tax : ''),
    //       'tax_amount' => ((isset($odtd->tax_amount) && !empty($odtd->tax_amount)) ? $odtd->tax_amount : ''),
    //       'priority_charge' => ((isset($odtd->priority_charge) && !empty($odtd->priority_charge)) ? $odtd->priority_charge : ''),
    //       'total' => ((isset($odtd->total) && !empty($odtd->total)) ? $odtd->total : ''),
    //       'payment_status' => 1,
    //
    //       'description' => ((isset($odtd->description) && !empty($odtd->description)) ? $odtd->description : ''),
    //       'output_file' => ((isset($odtd->output_file) && !empty($odtd->output_file)) ? $odtd->output_file : ''),
    //       'approval_type' => ((isset($odtd->approval_type) && !empty($odtd->approval_type)) ? $odtd->approval_type : ''),
    //       'approval_email' => ((isset($odtd->approval_email) && !empty($odtd->approval_email)) ? $odtd->approval_email : ''),
    //       'approval_phone_no' => ((isset($odtd->approval_phone_no) && !empty($odtd->approval_phone_no)) ? $odtd->approval_phone_no : ''),
    //       'stage_status' => ((isset($odtd->stage_status) && !empty($odtd->stage_status)) ? $odtd->stage_status : ''),
    //       'approval_status' => 'pending',
    //       'date_added' => date('Y-m-d H:i:s'),
    //       'added_by' => $this->aauth->get_user_id(),
    //       // 'invoice_id' => $invoice_id
    //     );
    //
    //     $order_id = $this->CommonModel->add_data($order_data,'orders');
    //
    //     if($order_id){
    //       array_push($orders_ids,$order_id);
    //       $order_temporary_attachment = $this->CommonModel->get_order_temporary_attachment($odtd->id);
    //
    //       foreach ($order_temporary_attachment as $ota) {
    //         $design_attachment_details = array(
    //           'user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
    //           'order_id' => $order_id,
    //           'order_name' => ((isset($odtd->order_name) && !empty($odtd->order_name)) ? $odtd->order_name : ''),
    //           'entity_type' => 'order',
    //           'entity_id ' => $order_id,
    //           'path' =>((isset($ota->path) && !empty($ota->path)) ? $ota->path : ''),
    //           'description' => ((isset($ota->description) && !empty($ota->description)) ? $ota->description : ''),
    //           'date_added' => date('Y-m-d H:i:s'),
    //         );
    //         $this->CommonModel->add_data($design_attachment_details,'attachments');
    //       }
    //
    //       $this->CommonModel->delete_data_by_column('order_id', $order_id, 'order_temporary_attachment');
    //
    //       $order_history_data = array(
    //         'order_id'=> $order_id,
    //         'description' => "Order has been Created",
    //         'date_added' => date('Y-m-d H:i:s'),
    //         'added_by' => $this->aauth->get_user_id(),
    //         'status' => 1,
    //         'order_status' => "pending_for_assign",
    //       );
    //       $this->CommonModel->add_data($order_history_data, 'order_history');
    //
    //       $notification_data = array(
    //         'entity_id' => 1,
    //         'entity_type' => 'admin',
    //         'description' => "Customer $customer_details->first_name has been Created Order name $order_name and Number $order_id",
    //         'date_added' => date('Y-m-d H:i:s'),
    //         'status' => 1,
    //       );
    //       $this->CommonModel->add_data($notification_data, 'notification');
    //
    //       $notification_data2 = array(
    //         'entity_id' => $customer_details->id,
    //         'entity_type' => 'customer',
    //         'description' => "Customer $customer_details->first_name has been Created Order name $order_name and Number $order_id",
    //         'date_added' => date('Y-m-d H:i:s'),
    //         'status' => 1,
    //       );
    //       $this->CommonModel->add_data($notification_data2, 'notification');
    //
    //       $template_id = $this->aauth->get_system_var('new_order_mail');
    //       $to = $customer_details->email_id;
    //
    //       $attr = array(
    //         'CNAME' => ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : 'Customer'),
    //         'ORDERID' => ($order_id) ? $order_id : '',
    //         "MAIL"=> ((isset($customer_details->email_id) && !empty($customer_details->email_id)) ? $customer_details->email_id : ''),
    //         "DATEADDED" => date('Y-m-d H:i:s'),
    //         "DDATE" => $due_date,
    //         "YEAR" => date('Y'),
    //       );
    //
    //       $this->aauth->send_transactional_mail($template_id, $to, $attr);
    //     }
    //   }
    //   // $update_order_ids = (isset($orders_ids) && !empty($orders_ids)) ? (implode(', ', $orders_ids)) : '';
    //   // $update_order_ids_to_invoice['order_id'] = $update_order_ids;
    //   // $this->CommonModel->update_data($invoice_id,'invoices',$update_order_ids_to_invoice);
    //
    //   $this->CommonModel->delete_data_by_column('order_temporary_data_id', $order_temp_id, 'order_details_temporary_data');
    //   $this->CommonModel->delete_data($order_temp_id,'order_temporary_data');
    //
    //   if($order_id){
    //     $this->session->set_flashdata('info', 1);
    //     $this->session->set_flashdata('message',  'Successfully Created Order!');
    //     redirect('customer/pending_orders');
    //   }else{
    //     $this->session->set_flashdata('error', 1);
    //     $this->session->set_flashdata('message',  'Failed to create order!');
    //     redirect('customer/manage_order');
    //   }
    // }

  }

  public function create_payment(){
    $this->check_login();

    // $customer = $this->CustomerModel->get_customer_details();
    $stripe_secret_key = $this->stripe_secret_key;
    \Stripe\Stripe::setApiVersion('2020-03-02');
    \Stripe\Stripe::setApiKey("$stripe_secret_key");
    try {
      // retrieve JSON from POST body
      $jsonStr = file_get_contents('php://input');
      $jsonObj = json_decode($jsonStr);
      // echo "<pre>";
      // print_r($jsonObj->items);
      // echo $jsonObj->items[0]->invoice_id;
      // echo "</pre>";
      $item = (isset($jsonObj->items[0]) && is_object($jsonObj->items[0])) ? $jsonObj->items[0] : new stdClass();
      $temp_data_id = isset($item->temp_data_id) ? (int) $item->temp_data_id : 0;

      // Who pays, for which draft and how much are decided here, not by the browser
      // (these used to be taken from the request).
      $owned_temp = $this->_owned_temp_order($temp_data_id);
      $customer_information = $this->CustomerModel->get_customer_details();
      $amount = $owned_temp ? $this->_draft_payable($owned_temp, $customer_information) : 0;
      if (!$owned_temp || empty($customer_information->id) || $amount <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'This order has nothing to pay. Please go back and review it.']);
        return;
      }
      $customer_id = $customer_information->id;
      $customer_email = !empty($customer_information->email_id) ? $customer_information->email_id : (isset($item->email) ? $item->email : '');
      $order_id = $temp_data_id; // the intent description is read back as the draft id in update_payment()

      // $stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';

      $stripe_customer_id = (isset($customer_information->stripe_payment_intent_customer_id) && !empty($customer_information->stripe_payment_intent_customer_id)) ? $customer_information->stripe_payment_intent_customer_id : '';

      if ($stripe_customer_id) {
        $scustomer_id = $stripe_customer_id;
        $customer = \Stripe\Customer::retrieve($scustomer_id);
      }else{
        $customer = \Stripe\Customer::create(array(
          // 'source' => $token,
          'email' => $customer_email,
          )
        );
        $stripe_customer_id = (isset($customer->id) && !empty($customer->id)) ? $customer->id : '';

        // $card_data = array(
        //      'stripe_card_id' => $customer->sources->data[0]->id,
        //      'entity_type' => 'customer',
        //      'entity_id' => $this->aauth->get_user_id(),
        //      'brand' => $customer->sources->data[0]->brand,
        //      'country' => $customer->sources->data[0]->country,
        //      'expiry_month' => $customer->sources->data[0]->exp_month,
        //      'expiry_year' => $customer->sources->data[0]->exp_year,
        //      'number' => $customer->sources->data[0]->last4,
        //      'status' => 'active',
        //      'is_default' => 1
        //     );
        // $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');

        $update_customer_data['stripe_payment_intent_customer_id'] = $stripe_customer_id;
        $update_customer_data['stripe_payment_intent_customer_email'] = $customer_email;
        // $update_customer_data['stripe_payment_intent_card_id'] = $customer->sources->data[0]->id;
        $update_customer_stripe_id = $this->CommonModel->update_data($customer_id,'customers',$update_customer_data);
      }

      $temp_order_data = $this->CommonModel->get_order_temporary_data($temp_data_id);

      // $current_stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';

      // if(!$current_stripe_customer_id){
      //   $update_customer_data['stripe_customer_id'] = $stripe_customer_id;
      //   $update_customer_stripe_id = $this->CommonModel->update_data($customer_id,'customers',$update_customer_data);
      // }
      // Create a PaymentIntent with amount and currency

      if(isset($temp_order_data->payment_intent_id) && !empty($temp_order_data->payment_intent_id)){
        $paymentIntent = \Stripe\PaymentIntent::retrieve($temp_order_data->payment_intent_id);
        // The draft may have changed since this intent was made (e.g. a rush item added); keep the amount in step.
        $cents = (int) round($amount * 100);
        if ((int) $paymentIntent->amount !== $cents && in_array($paymentIntent->status, array('requires_payment_method', 'requires_confirmation', 'requires_action'), true)) {
          $paymentIntent = \Stripe\PaymentIntent::update($paymentIntent->id, array('amount' => $cents));
        }
      }else{
        $paymentIntent = \Stripe\PaymentIntent::create([
            'amount' => (int) round($amount * 100),
            'currency' => 'usd',
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
            'description' => $order_id,
            'customer' => $stripe_customer_id
        ]);
      }


      $update_temp_payment_data['payment_intent_id'] = $paymentIntent->id;
      $update_temp_data = $this->CommonModel->update_data($temp_data_id,'order_temporary_data',$update_temp_payment_data);


      $output = [
          'clientSecret' => $paymentIntent->client_secret,
          // 'IntentId' => $paymentIntent->id,
      ];

      // echo "<pre>";
      // print_r($paymentIntent);
      // print_r($output);
      // echo "</pre>";

      echo json_encode($output);
    } catch (Error $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } catch (\Exception $e) {
        // Stripe errors (declined set-up, bad key, network) as JSON so the page can show them.
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
  }

  public function update_payment(){
    $payment_intent_id = $this->input->get('payment_intent');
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
    $enc_order_temp_id = $this->input->get('order_temp_id');
    $order_temp_id = (isset($order_id) && !empty($order_id)) ? $order_id : base64_decode($enc_order_temp_id);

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
      // $customer_details = $this->CustomerModel->get_customer_details();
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
          'added_by' => $this->aauth->get_user_id(),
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
          'added_by' => $this->aauth->get_user_id(),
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
          'added_by' => $this->aauth->get_user_id(),
          'invoice_id' => $invoice_id,
          // Was "? $odtd->order_temporary_data", which saved the draft's id instead of the customer's answer.
          'ai_tool' => ((isset($order_temporary_data->ai_tool) && !empty($order_temporary_data->ai_tool)) ? $order_temporary_data->ai_tool : ''),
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
              'customer_user_id' => $this->aauth->get_user_id(),
              'order_id' => $order_id,
              'comments' => 'Payment has been done and order created',
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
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
            'added_by' => $this->aauth->get_user_id(),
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
      // $order_data = ($order_id) ? $this->UserModel->get_order_data($order_id) : '';
      // $order_payment_temporary_data = ($order_id) ? $this->UserModel->get_order_payment_temporary_data($order_id) : '';

      // $store_id = $order_payment_temporary_data->store_id;
      // $user_id = $order_payment_temporary_data->user_id;
      // $application_customer_id = $order_payment_temporary_data->customer_id;
      // $paying_amount = $order_payment_temporary_data->paying_amount;

      // $error_message = $intent_data->last_payment_error ? $intent_data->last_payment_error->message : "";

      // $store_data = $this->UserModel->get_store_details_by_userid($order_data->stores_id);
      // $customer_mail = $order_data->email;

      // $this->UserModel->delete_data_by_column('order_id', $order_id, 'order_payment_temporary_data');
      // $template_id = $this->aauth->get_system_var('order_payment_failure_customer_mail'); //48
      // $attr = array(
      //     "STORENAME"=> $store_data->store_name,
      //     "STORELOGO"=> (isset($store_data->logo) && !empty($store_data->logo)) ? base_url().$store_data->logo  : 'No Logo',
      //     "STORELOGOONEOLD"=> (isset($store_data->logo) && !empty($store_data->logo)) ? "<img src='".base_url().$store_data->logo."' width='100'>"  : "<img src='".base_url().'assets/frontend/images/logo.png'.">",
      //     "STORELOGOONE"=> (isset($store_data->logo) && !empty($store_data->logo)) ? base_url().$store_data->logo  : base_url().'assets/frontend/images/logo.png',
      //     "MESSAGE"=> $error_message,
      //     "CNAME"=> $order_data->name,
      //     "AMOUNT" => '$'.$paying_amount,
      //     "ORDERID" => $order_id,
      //     "YEAR" => date('Y'),
      // );
      // $this->aauth->send_transactional_mail($template_id, $customer_mail, $attr);
    }

    // redirect("customer/invoice_details?payment_intent=$payment_intent_id&id=$invoice_id");
    // Previous result page: welcome/payment_notification (public site design). Now the v2 customer page.
    redirect('customer/payment_result?payment_intent=' . rawurlencode((string) $payment_intent_id)
      . (!empty($invoice_id) ? '&id=' . (int) $invoice_id : '')
      . (!empty($order_temp_id) ? '&draft=' . (int) $order_temp_id : ''));
  }

  /**
   * Result page after paying for a new order (v2 design, customer_v2/payment_result).
   * update_payment() has already recorded the payment and created the orders; this page only reads.
   * Shows: succeeded (orders created + invoice), processing/pending, failed, or "could not confirm".
   */
  public function payment_result(){
    $this->check_login();
    $this->load->helper('portal');
    $base = base_url();
    $user_id = (int) $this->aauth->get_user_id();
    $customer = $this->CustomerModel->get_customer_details();
    $subscribed = !empty($customer->subscribed) && $customer->subscribed == 1;
    $pi = (string) $this->input->get('payment_intent');
    $invoice_id = (int) $this->input->get('id');
    $draft_id = (int) $this->input->get('draft');

    $state = 'unknown';
    $message = '';
    $invoice = $invoice_id ? $this->CommonModel->get_invoice_details($invoice_id) : null;
    if ($invoice && (int) $invoice->customer_user_id === $user_id && $pi !== '' && (string) $invoice->payment_intent_id === $pi) {
      $state = 'succeeded';
    } else {
      $invoice = null;
      if ($pi !== '') {
        try {
          \Stripe\Stripe::setApiVersion('2020-03-02');
          \Stripe\Stripe::setApiKey($this->stripe_secret_key);
          $intent = \Stripe\PaymentIntent::retrieve($pi);
          // Only the customer's own payments (same Stripe customer as create_payment uses).
          if (!empty($customer->stripe_payment_intent_customer_id) && (string) $intent->customer === (string) $customer->stripe_payment_intent_customer_id) {
            $status = (string) $intent->status;
            foreach ($intent->charges->data as $charge) { $status = (string) $charge->status; $message = (string) $charge->failure_message; }
            if (in_array($status, array('processing', 'pending'), true)) { $state = 'processing'; }
            elseif ($status === 'failed' || $status === 'requires_payment_method') { $state = 'failed'; }
            elseif ($status === 'succeeded') {
              // Paid; the invoice id was not passed (e.g. page reloaded) – find it by the payment.
              $row = $this->db->where('payment_intent_id', $pi)->where('customer_user_id', $user_id)->get('invoices')->row();
              if ($row) { $invoice = $row; $state = 'succeeded'; }
            }
            if (!$message && !empty($intent->last_payment_error->message)) { $message = (string) $intent->last_payment_error->message; }
          }
        } catch (Exception $e) {
          $state = 'unknown';
        }
      }
    }

    $orders = array();
    if ($invoice) {
      $rows = $this->CommonModel->get_order_details_by_invoice($invoice->id);
      foreach (($rows ? $rows : array()) as $od) {
        $sub = !empty($od->sub_category) ? $this->CommonModel->get_sub_category_details($od->sub_category) : null;
        $orders[] = array(
          'id'       => (int) $od->id,
          'name'     => !empty($od->order_name) ? (string) $od->order_name : 'Order #' . (int) $od->id,
          'type'     => !empty($sub->name) ? (string) $sub->name : '',
          'rush'     => (int) $od->is_rush_order === 1,
          'rush_fee' => (float) $od->priority_charge,
          'due'      => !empty($od->due_date) ? (string) $od->due_date : '',
          'waiting'  => ($od->stage_status === 'pending_for_assign' || $od->stage_status === ''),
        );
      }
    }
    // Draft that is still waiting (processing / failed): its name, and where to try again.
    $draft = null;
    if ($state !== 'succeeded' && $draft_id) {
      $temp = $this->CommonModel->get_order_temporary_data($draft_id);
      if ($temp && (int) $temp->customer_user_id === $user_id) { $draft = array('id' => (int) $temp->id, 'name' => (string) $temp->order_name); }
    }

    $this->load->view('customer_v2/payment_result', array(
      'state'      => $state,
      'message'    => $message,
      'invoice'    => $invoice,
      'orders'     => $orders,
      'draft'      => $draft,
      'subscribed' => $subscribed,
      'title'      => array('succeeded' => 'Payment successful', 'processing' => 'Payment processing', 'failed' => 'Payment failed', 'unknown' => 'Payment status')[$state] . ' | Printadors',
    ));
  }

  public function order_details(){
    $this->check_login();
    $order_id = $this->input->get('id');
    if (!$this->_owned_order($order_id)) { show_404(); }
    $data['is_read'] = 1;
    $this->CommonModel->update_comments_read($order_id,$data);
    $data['order_details'] = ($order_id) ?  $this->CommonModel->get_order_details($order_id) : '';
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['designer_design_data'] = ($order_id) ? $this->CommonModel->get_designer_design_file($order_id) : '';
    $data['printable_file'] =  ($order_id) ? $this->CommonModel->get_printable_file($order_id) : '';
    $data['additional_printable_file'] =  ($order_id) ? $this->CommonModel->get_additional_printable_file($order_id) : '';
    // New design (assets/customer-v2). Previous design: 'customernew/order/order_details'.
    $this->_order_details_v2($data);
  }

  /**
   * Builds everything the v2 order page shows, using the same model calls and rules
   * as the previous order_details view. Not routable (leading underscore).
   */
  private function _order_details_v2($data){
    $this->load->helper('portal');
    $o = $data['order_details'];
    $order_id = (int) $o->id;
    $user = $this->aauth->get_user();
    $name_of = function ($id) { return $id ? (string) $this->CommonModel->get_data_name_by_id($id) : ''; };

    // ---- specification ----
    $cat = $o->category ? $this->CommonModel->get_category_details($o->category) : null;
    $sub = $o->sub_category ? $this->CommonModel->get_sub_category_details($o->sub_category) : null;
    $outputs = array();
    foreach (($o->output_file ? explode(', ', $o->output_file) : array()) as $v) {
      if ($v) { $outputs[] = strtoupper($name_of($v)); }
    }
    $data['spec'] = array(
      'category'    => ($cat ? $cat->name : '') . (($cat && $sub) ? ' › ' : '') . ($sub ? $sub->name : ''),
      'outputs'     => array_values(array_filter($outputs)),
      'dimensions'  => !empty($o->sizes) ? trim($o->width . ' × ' . $o->height . ' ' . $o->sizes) : '',
      'medium'      => $name_of($o->medium),
      'style'       => $name_of($o->style),
      'orientation' => $name_of($o->orientation),
      'description' => pt_safe_html($o->description),
    );

    // ---- customer reference files ----
    $refs = array();
    $rows = $this->CommonModel->get_attachments('order', $order_id);
    if ($rows) { foreach ($rows as $r) { $refs[] = array('file' => pt_file_links($r->path), 'description' => (string) $r->description); } }
    $data['references'] = $refs;

    // ---- rush payment made later from the orders list (customer/make_rush_order) ----
    // That payment is stored in rush_order_invoices only (orders.priority_charge / total are not changed,
    // so the order's original invoice stays as paid), so the charge and total shown here include it.
    $rush_paid = $this->db->select('rush_order_amount, payment_intent_id, date_added')
      ->where('order_id', $order_id)->where('rush_order_payment_status', 'succeeded')
      ->order_by('id', 'DESC')->get('rush_order_invoices')->row();
    $data['rush_payment'] = $rush_paid ? array(
      'amount' => (float) $rush_paid->rush_order_amount,
      'date'   => (string) $rush_paid->date_added,
    ) : null;
    $data['rush_charge'] = (float) $o->priority_charge + ($rush_paid ? (float) $rush_paid->rush_order_amount : 0);
    $data['order_total'] = (float) $o->total + ($rush_paid ? (float) $rush_paid->rush_order_amount : 0);
    // Paid by card but not confirmed yet (bank payments can take a few days; Cronjob finishes them).
    $data['rush_pending'] = !$rush_paid && in_array((string) $o->rush_order_payment_status, array('processing', 'pending'), true);

    // ---- designs / mockups ----
    $designs = array();
    $image_urls = array();
    $any_design_used = false;
    if (!empty($data['designer_design_data'])) {
      foreach ($data['designer_design_data'] as $d) {
        $file = pt_file_links($d->path);
        $status = strtolower((string) $d->approval_status);
        if ($file && $file['is_image'] && $status === 'approved') { $image_urls[] = $file['view']; }
        $existing = $this->CustomerModel->check_is_product_created($d->id);
        if ($existing) { $any_design_used = true; }
        $designs[] = array(
          'id'          => (int) $d->id,
          'file'        => $file,
          'link'        => !empty($d->attachment_link) ? $this->CommonModel->fix_url($d->attachment_link) : '',
          'remarks'     => ($d->entity_type == 'order') ? (!empty($d->description) ? $d->description : (string) $d->reason) : '',
          'reason'      => (string) $d->reason,
          'withdraw'    => (string) $d->withdraw_reason,
          'declined'    => pt_file_links($d->declined_path),
          'status'      => $status,
          'date'        => (string) $d->date,
          'has_product' => (bool) $existing,
          'shopify_url' => ($existing && !empty($existing->shopify_product_url)) ? $existing->shopify_product_url : '',
          'product_url' => ($file && $file['is_image']) ? $file['view'] : '',
        );
      }
    }
    $order_used = !empty($designs) ? $this->CustomerModel->check_is_order_product_created($order_id) : false;
    // Products can only be created when the customer has a connected Shopify store (shopify_connections, status 1).
    $shop_connected = (bool) $this->CustomerModel->get_connection_by_user((int) $this->aauth->get_user_id());
    // Only approved mockups can become products. Same rule as before otherwise: neither the design nor the order is one already.
    $has_approved = false;
    foreach ($designs as $k => $d) {
      $approved = ($d['status'] === 'approved');
      if ($approved) { $has_approved = true; }
      $designs[$k]['can_create'] = $shop_connected && $approved && !$d['has_product'] && !$order_used;
    }
    $data['designs'] = $designs;
    $data['shopify'] = array(
      'connected'        => $shop_connected,
      // Shopify-package customer who could create a product here once the store is connected.
      'needs_connect'    => !$shop_connected && $has_approved && !$any_design_used && !$order_used
                            && $this->_category_package_type($this->CustomerModel->check_shopify_order_limit((int) $this->aauth->get_user_id())) === 'shopify',
      'can_create_order' => $shop_connected && $has_approved && !$any_design_used && !$order_used,
      'order_url'        => ($order_used && !empty($order_used->shopify_product_url)) ? $order_used->shopify_product_url : '',
      'image_urls'       => $image_urls,
    );

    // ---- final files ----
    $finals = array();
    foreach (array('printable_file' => 'Final file', 'additional_printable_file' => 'Additional final file') as $key => $label) {
      if (empty($data[$key])) { continue; }
      foreach ($data[$key] as $f) {
        $finals[] = array('label' => $label, 'file' => pt_file_links($f->path), 'description' => (string) $f->description,
                          'link' => !empty($f->attachment_link) ? $this->CommonModel->fix_url($f->attachment_link) : '');
      }
    }
    $data['finals'] = $finals;
    $data['final_request'] = ($o->stage_status == 'completed') ? $this->CustomerModel->get_requested_additional_final_file_details($order_id) : false;

    // ---- notes ----
    $data['has_display_notes'] = (bool) $this->CommonModel->get_display_notes($order_id, 'order', $user->id);
    $notes = array();
    if ($o->stage_status != 'cancelled') {
      $rows = $this->CommonModel->get_notes($order_id, 'order', $user->id);
      if ($rows) {
        foreach ($rows as $n) {
          $by = $n->added_by ? $this->aauth->get_user($n->added_by) : null;
          $to = $n->assign_to ? $this->aauth->get_user($n->assign_to) : null;
          $to_group = ($to && !empty($to->group_id)) ? $this->aauth->get_group_name($to->group_id) : '';
          $files = array();
          $atts = $this->CommonModel->get_attachments('notes', $n->id);
          if ($atts) { foreach ($atts as $a) { $files[] = pt_file_links($a->path, false); } }
          $notes[] = array(
            'by'      => $by ? trim($by->fname . ' ' . $by->lname) : '',
            'role'    => ($n->added_by_entity_type && $n->added_by_entity_type != 'customer') ? ucwords($n->added_by_entity_type) : '',
            'mine'    => ((int) $n->added_by === (int) $user->id),
            'date'    => (string) $n->date_added,
            'text'    => (string) $n->notes,
            'files'   => array_values(array_filter($files)),
            'to'      => $to ? trim($to->fname . ' ' . $to->lname) : '',
            'to_role' => ($to_group && $to_group != 'Customer') ? $to_group : '',
          );
        }
      }
    }
    $data['notes'] = $notes;

    // ---- review ----
    $review = $this->CommonModel->get_order_review_by_customer($o->customer_user_id, $order_id);
    $review_details = ($review && !empty($review->id)) ? $this->CommonModel->get_order_review_details_by_id($review->id) : '';
    $data['review'] = null;
    if ($review && $review_details) {
      $qa = array();
      foreach ($review_details as $rd) {
        $q = $rd->review_question_id ? $this->CommonModel->get_review_question_by_id($rd->review_question_id) : null;
        $a = $rd->review_answer_id ? $this->CommonModel->get_review_question_answer_by_id($rd->review_answer_id) : null;
        $qa[] = array('q' => $q ? $q->question : '', 'a' => $a ? $a->answer : '');
      }
      $data['review'] = array('ratings' => (int) $review->ratings, 'comments' => (string) $review->comments, 'date' => (string) $review->date_added, 'qa' => $qa);
    }
    $data['review_questions'] = array();
    if ($o->stage_status == 'completed' && !$review) {
      $qs = $this->CommonModel->get_review_questions();
      if ($qs) {
        foreach ($qs as $q) {
          $ans = $this->CommonModel->get_review_question_answers($q->id);
          $data['review_questions'][] = array('id' => (int) $q->id, 'question' => (string) $q->question,
            'answers' => $ans ? array_map(function ($x) { return array('id' => (int) $x->id, 'answer' => (string) $x->answer); }, $ans) : array());
        }
      }
    }

    $back = array('pending_for_approval' => 'pending_for_approval', 'completed' => 'completed_orders', 'cancelled' => 'cancelled_orders');
    $data['back_url'] = base_url() . 'customer/' . (isset($back[$o->stage_status]) ? $back[$o->stage_status] : 'pending_orders');
    $data['redirect_url'] = base_url() . 'customer/order_details?id=' . $order_id;
    $data['title'] = (!empty($o->order_name) ? $o->order_name : 'Order #' . $order_id) . ' | Printadors';
    $this->load->view('customer_v2/order_details', $data);
  }

  public function approveDesign($order_id, $verification_code=FALSE,$approval_design_id=FALSE){
    $this->check_login();
    // Customers may only open design reviews for their own orders (the review must belong to the order).
    $approval = $this->_owned_approval($order_id, $approval_design_id);
    if (!$approval) { show_404(); }
    $order_id = (int) $order_id;
    $approval_design_id = (int) $approval_design_id;
    $data['order_id'] = $order_id;
    $data['order_details'] = $this->CommonModel->get_order_details($order_id);
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['order_design_data'] = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order');
    $data['approval_design_id'] = $approval_design_id;
    $data['approval'] = $approval;
    // New design (assets/customer-v2). Previous design: 'customernew/order/approval_design'.
    $this->_approval_v2($data);
  }

  /** Approval-design row for one of the logged-in customer's orders, or false. */
  private function _owned_approval($order_id, $approval_design_id){
    $approval_design_id = (int) $approval_design_id;
    if (!$approval_design_id || !$this->_owned_order($order_id)) { return false; }
    $approval = $this->CommonModel->get_approval_design_details($approval_design_id);
    if (!$approval || (int) $approval->order_id !== (int) $order_id) { return false; }
    return $approval;
  }

  /**
   * Checks a POST to approve_decline_order_design / approve_decline_all_order_design:
   * the order, the review and every posted design must belong to the logged-in customer,
   * and the fields the form requires (comment, signature, terms) must be filled in.
   */
  private function _approval_post_guard($all){
    $order_id = (int) $this->input->post('order_id');
    $approval_design_id = (int) $this->input->post('approval_design_id');
    if (!$this->_owned_approval($order_id, $approval_design_id)) { show_404(); }

    $rows = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id, 'order');
    $allowed = array();
    if ($rows) { foreach ($rows as $r) { $allowed[] = (int) $r->id; } }
    $raw = (string) $this->input->post('orderdesignid');
    $ids = $all ? array_filter(array_map('intval', explode(',', $raw))) : array((int) $raw);
    if (!$ids) { show_404(); }
    foreach ($ids as $id) { if (!in_array($id, $allowed, true)) { show_404(); } }

    $action = $this->input->post('action');
    $comment = $action === 'approve' ? $this->input->post('approve_design_description') : $this->input->post('decline_design_description');
    $problem = '';
    if ($action !== 'approve' && $action !== 'decline') { $problem = 'Choose whether to approve or decline the design.'; }
    elseif (trim((string) $comment) === '') { $problem = 'Please add a comment.'; }
    elseif (trim((string) $this->input->post('customer_signature')) === '') { $problem = 'Please type your name as your signature.'; }
    elseif (!$this->input->post('agree_terms')) { $problem = 'Please agree to the Terms & Conditions.'; }
    if ($problem) {
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message', $problem);
      redirect("customer/approveDesign/$order_id/0/$approval_design_id");
    }
  }

  /** Builds the v2 design approval page (customer_v2/approval). */
  private function _approval_v2($data){
    $this->load->helper('portal');
    $a = $data['approval'];
    $o = $data['order_details'];
    $review = strtolower((string) $a->approval_status);
    $designs = array();
    $statuses = array();
    if (!empty($data['order_design_data'])) {
      foreach ($data['order_design_data'] as $d) {
        $status = strtolower((string) $d->approval_status);
        $statuses[] = $status;
        $designs[] = array(
          'id'       => (int) $d->id,
          'file'     => pt_file_links($d->path),
          'link'     => !empty($d->attachment_link) ? $this->CommonModel->fix_url($d->attachment_link) : '',
          'note'     => (string) $d->description,
          'status'   => $status,
          'reason'   => $status !== 'pending' ? (string) $d->reason : '',
          'declined' => pt_file_links($d->declined_path),
          'withdraw' => (string) $d->withdraw_reason,
          'date'     => (string) $d->date,
          // Same rule as before: a design can be answered while it is pending (a withdrawn review is refused by the handler).
          'can_act'  => $status === 'pending' && $review !== 'withdraw',
        );
      }
    }
    $has_pending = in_array('pending', $statuses, true);
    $has_approved = in_array('approved', $statuses, true);
    $has_declined = in_array('declined', $statuses, true);
    // Same rule as before for "Approve all" / "Decline all": only while the order awaits approval, and not after mixed answers.
    $bulk_open = $has_pending && $review !== 'withdraw' && strtolower((string) $o->approval_status) === 'pending' && !($has_approved && $has_declined);
    $data['bulk'] = array(
      'approve' => $bulk_open && !$has_declined,
      'decline' => $bulk_open && !$has_approved,
      'ids'     => implode(', ', array_map(function ($d) { return $d['id']; }, $designs)),
    );
    $data['designs'] = $designs;
    $data['counts'] = array_count_values($statuses);
    $data['review'] = array(
      'status'   => $review,
      'sent'     => (string) $a->date_added,
      'answered' => !empty($a->date_approved) ? (string) $a->date_approved : (!empty($a->date_declined) ? (string) $a->date_declined : ''),
      'withdraw' => (string) $a->withdraw_reason,
    );
    $data['signature'] = trim(((string) $o->first_name) . ' ' . ((string) $o->last_name));
    $data['title'] = 'Review designs · ' . (!empty($o->order_name) ? $o->order_name : 'Order #' . $o->id) . ' | Printadors';
    $this->load->view('customer_v2/approval', $data);
  }

  public function approve_decline_order_design(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $this->_approval_post_guard(false);
      $action = $this->input->post('action');

      $order_id = $this->input->post('order_id');
      $orderdesignid = $this->input->post('orderdesignid');
      $approval_design_id = $this->input->post('approval_design_id');
      $decline_design_description = $this->input->post('decline_design_description');

      $order_design_id = $this->input->post('order_design_id');
      $customer_signature = $this->input->post('customer_signature');

      $input = $this->input->post();

        // echo "<pre>";
        // print_r($input);
        // echo "</pre>";
        // die();

      $description = $this->input->post('design_attachment_description');
      $attachment = $this->input->post('design_attachment');

      $approve_design_description = $this->input->post('approve_design_description');

      $order_data = $this->CommonModel->get_order_details($order_id);
      $approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
      if(isset($approval_design_details) && isset($approval_design_details->approval_status) && !empty($approval_design_details->approval_status) && ($approval_design_details->approval_status == 'withdraw')){
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', "Failed to Approve / Decline the order design. The order has already been withdrawn.");
        if($this->aauth->is_loggedin()){
          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
        }else{
          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
        }
      }else{

        if($action == 'decline'){
          // echo "decline";die();
          if (!empty($_FILES['design_attachment']['name'])) {

            $this->load->library('upload');
            $files = $_FILES;
            $cpt = count($_FILES['design_attachment']['name']);

            for ($i = 0; $i < $cpt; ++$i) {
              $j = 0;
              $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
              if (!empty($filename)) {
                $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
                $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
                $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
                $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

                $file_size = '';
                $file_size = $files['design_attachment']['size'][$i];
                $file_size_in_bytes[] = number_format($file_size / 1048576, 2);
                $extrachar = random_string('alnum', 5);

                $config = array(
                  'upload_path' => './uploads/orders/designs',
                  'upload_url' => base_url().'uploads/orders/designs',
                  'allowed_types' => '*',
                  'overwrite' => false,
                    'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                    // 'max_height' => '1024',
                    // 'max_width' => '1024',
                  );
                if (!is_dir('./uploads/orders/designs')) {
                  mkdir('./uploads/orders/designs', 0777, true);
                }
                $this->upload->initialize($config);
                if (!$this->upload->do_upload('design_attachment')) {
                  $this->session->set_flashdata('error', 1);
                  $this->session->set_flashdata('message', $this->upload->display_errors());
                  redirect("customer/approveDesign/$order_id/0/$approval_design_id");
                }
                $upload_name = $this->upload->data();
                $design_attachment_name[] = $upload_name['file_name'];
              }
            } // for loop end

            $order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order') : '';
            // if($order_design_data){
            //   foreach ($order_design_data as $key => $order_design) {
            //     $order_design_id = $order_design->id;
            //     $order_design_update_data = array(
            //       'type' => "old"
            //     );
            //     $this->UserModel->update_data($order_design_id,'order_designs',$order_design_update_data);
            //   }
            // }

            $order_design_update_data = array(
                  'type' => "old"
                );
            $this->CommonModel->update_data($orderdesignid,'order_designs',$order_design_update_data);

            $order_customer_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order_designs') : '';
            $order_customer_design_count= '';
            if($order_customer_design_count_data){
              $order_customer_design_count = (isset($order_customer_design_count_data->design_count) && !empty($order_customer_design_count_data->design_count)) ? ($order_customer_design_count_data->design_count + 1) : 0;
            }

            $order_customer_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order_customer_design') : '';
            if($order_customer_design_data){
              foreach ($order_customer_design_data as $key => $order_customer_design) {
                $order_customer_design_id = $order_customer_design->id;
                $order_customer_design_update_data = array(
                  'type' => "old",
                  'approval_status' =>"Declined",
                  'date' => date('Y-m-d H:i:s')
                );
                $this->CommonModel->update_data($orderdesignid,'order_designs',$order_customer_design_update_data);
              }
            }

            if (!empty($design_attachment_name)) {
              foreach ($design_attachment_name as $index => $value) {
                // $path = 'uploads/orders/designs/'.$value;
                $dropbox_path = 'printadors/uploads/orders/designs/'.$extrachar.$value;
                $original_path = 'uploads/orders/designs/'.$value;
                $title = ($this->input->post('title'))? $this->input->post('title') : '';
                if (!empty($original_path)) {
                  $design_attachment_details = array(
                    'title' => 'order-'.$order_id,
                    // 'entity_type' => 'order_customer_design',
                    'entity_id ' => $order_id,
                    'declined_path' => $original_path,//$path,
                    // 'declined_description' => $description[$index],
                    'reason' => $decline_design_description,
                    'date' => date('Y-m-d H:i:s'),
                    'approval_status' => 'Declined',
                    'type' => 'new',
                    'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
                    'approval_design_id' => $approval_design_id,
                    'customer_signature' => $customer_signature
                  );
                  // $this->UserModel->add_data($design_attachment_details,'order_designs');
                  // $this->UserModel->update_order_design($orderdesignid,$design_attachment_details);
                  $this->CommonModel->update_data($orderdesignid,'order_designs',$design_attachment_details);

                  if($file_size_in_bytes[$index] <= 150){
                    try {
                        $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                        if($upload_to_dropbox){
                          $dropbox_data['is_dropbox_uploaded'] = 1;
                          $dropbox_data['declined_path'] = $dropbox_path;
                          $this->CommonModel->update_data($orderdesignid,'order_designs',$dropbox_data);
                        }
                    } catch (FilestackException $e) {
                      $path_data['declined_path'] = $original_path;
                      $this->CommonModel->update_data($orderdesignid,'order_designs',$path_data);

                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                    }

                  }

                }
              }
            }else{
              $design_attachment_details = array(
                'title' => 'order-'.$order_id,
                // 'entity_type' => 'order_customer_design',
                'entity_id ' => $order_id,

                'reason' => $decline_design_description,
                'date' => date('Y-m-d H:i:s'),
                'approval_status' => 'Declined',
                'type' => 'new',
                'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
                'approval_design_id' => $approval_design_id,
                'customer_signature' => $customer_signature
              );
              // $this->UserModel->add_data($design_attachment_details,'order_designs');
              // $this->UserModel->update_order_design($orderdesignid,$design_attachment_details);
              $this->CommonModel->update_data($orderdesignid,'order_designs',$design_attachment_details);
            }

          } // end of if files !empty($_FILES['design_attachment']['name'])

          if($order_id && $approval_design_id){
            $order_customer_description_data = array(
              'title' => 'order-'.$order_id,
              'entity_type' => 'order_customer_description',
              'entity_id ' => $order_id,
              'description' => $decline_design_description,
              'approval_design_id' => $approval_design_id,
              'order_design_id' => ($order_design_id) ? $order_design_id : $orderdesignid
            );
            $order_customer_description_id = $this->CommonModel->add_data($order_customer_description_data, 'order_customer_description');


            $approved_order_data = array(
              'approval_status' =>"declined",
              'date' => date('Y-m-d H:i:s'),
              'reason' => $decline_design_description,
              'customer_signature' => $customer_signature
            );
            // $this->UserModel->update_order_design_data($approval_design_id,$approved_order_data);
            // $this->UserModel->update_order_design($orderdesignid,$approved_order_data);
            $this->CommonModel->update_data($orderdesignid,'order_designs',$approved_order_data);

            //start of check and update orders and approval_design tables approval status based on all designs status

            $order_designs_by_approval_design_id = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order'); //get order designs by approval design id
            if($order_designs_by_approval_design_id){
              foreach ($order_designs_by_approval_design_id as $key => $value) {
                if($value->id == $orderdesignid){
                  continue;
                }
                // echo "order design id = $value->id <br>";
                $order_designs_status[] = $value->approval_status; //get designs except current one
              }
            }
            if(isset($order_designs_status) && !empty($order_designs_status)){ // if more than one designs of order
              if(in_array('Pending', $order_designs_status) || in_array('pending', $order_designs_status)){
              }elseif (in_array('Approved', $order_designs_status) || in_array('approved', $order_designs_status)) {
                $get_order_pending_designs = $this->CommonModel->get_order_designs_by_status($approval_design_id,'order');
                if(empty($get_order_pending_designs)){
                  $order_update_data = array(
                    'approval_status' => "declined",
                    'stage_status' => "pending_for_design",
                                        // 'customer_description' => $decline_design_description,
                    'date_declined' => date('Y-m-d H:i:s'),
                    'is_archived' => NULL
                  );
                  $this->CommonModel->update_data($order_id,'orders',$order_update_data);

                  $approval_design_data = array(
                    'approval_status' => "declined",
                    'verification_code' => "",
                    'date_declined' => date('Y-m-d H:i:s')
                  );
                  $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

                  $declined_alert_data = array(
                    'show_declined_alert' => 1,
                  );
                  $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);

                  $order_history_data = array(
                    'order_id'=> $order_id,
                    'description' => "Order Design has been Declined and moved to pending for design",
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $this->aauth->get_user_id(),
                    'status' => 1,
                    'order_status' => "pending_for_design",
                  );
                  // echo '<pre>';
                  // print_r($payment_data);
                  // echo '</pre>';
                  $this->CommonModel->add_data($order_history_data, 'order_history');

                  $order_data = $this->CommonModel->get_order_details($order_id);

                  //Comment start 8-9-2023

                  $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
                  $template_id = $this->aauth->get_system_var('design_status_mail');
                  $attr = array(
                    "DNAME"=> $designer_data->first_name,
                    "CNAME" => $order_data->first_name,
                    "ORDERNAME" => $order_data->order_name,
                    "DSTATUS"=> 'Declined',
                    "ORDERID" => $order_id,
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

                  $to_mail = $this->aauth->get_system_var('admin_email_id');
                  $template_id = $this->aauth->get_system_var('design_status_mail');
                  $attr = array(
                    "DNAME"=> 'Admin',
                    "CNAME" => $order_data->first_name,
                    "ORDERNAME" => $order_data->order_name,
                    "DSTATUS"=> 'Declined',
                    "ORDERID" => $order_id,
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

                  // $get_notification_settings_data = $this->CommonModel->get_notification_settings_data('design_approve_decline');
                  // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->CommonModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
                  // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
                  $body_message = "Order ($order_id) designs has got Declined.";
                  // if($can_send_sms){
                    try{
                      if($body_message){
                        //comment send email for testing by chethan
                        $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                      }
                    }

                    catch (Exception $e){
                      echo $e->getCode();

                      if($e->getCode() == '21211'){
                        $this->session->set_flashdata('error', 1);
                        $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                      }
                      else{
                        $this->session->set_flashdata('error', 1);
                        $this->session->set_flashdata('message',  "Failed to send a message.");
                      }
                    }
                  // }

                  //Comment end 8-9-2023
                }
              }else{
                $order_update_data = array(
                  'approval_status' => "declined",
                  'stage_status' => "pending_for_design",
                                      // 'customer_description' => $decline_design_description,
                  'date_declined' => date('Y-m-d H:i:s'),
                  'is_archived' => NULL
                );
                $this->CommonModel->update_data($order_id,'orders',$order_update_data);

                $approval_design_data = array(
                  'approval_status' => "declined",
                  'verification_code' => "",
                  'date_declined' => date('Y-m-d H:i:s')
                );
                $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

                $declined_alert_data = array(
                  'show_declined_alert' => 1,
                );
                $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);

                $order_history_data = array(
                  'order_id'=> $order_id,
                  'description' => "Order Design has been Declined and moved to pending for design",
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $this->aauth->get_user_id(),
                  'status' => 1,
                  'order_status' => "pending_for_design",
                );
                // echo '<pre>';
                // print_r($payment_data);
                // echo '</pre>';
                $this->CommonModel->add_data($order_history_data, 'order_history');

                $order_data = $this->CommonModel->get_order_details($order_id);

                //Comment Start 8-9-2023
                $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
                $template_id = $this->aauth->get_system_var('design_status_mail');
                $attr = array(
                  "DNAME"=> $designer_data->first_name,
                  "CNAME" => $order_data->first_name,
                  "ORDERNAME" => $order_data->order_name,
                  "DSTATUS"=> 'Declined',
                  "ORDERID" => $order_id,
                  "YEAR" => date('Y')
                );
                $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

                $to_mail = $this->aauth->get_system_var('admin_email_id');
                $template_id = $this->aauth->get_system_var('design_status_mail');
                $attr = array(
                  "DNAME"=> 'Admin',
                  "CNAME" => $order_data->first_name,
                  "ORDERNAME" => $order_data->order_name,
                  "DSTATUS"=> 'Declined',
                  "ORDERID" => $order_id,
                  "YEAR" => date('Y')
                );
                $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

                // $get_notification_settings_data = $this->CommonModel->get_notification_settings_data('design_approve_decline');
                // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->CommonModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
                // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
                $body_message = "Order ($order_id) designs has got Declined.";
                // if($can_send_sms){
                  try{
                    if($body_message){
                      //comment send email for testing by chethan
                      $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                    }
                  }

                  catch (Exception $e){
                    echo $e->getCode();

                    if($e->getCode() == '21211'){
                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                    }
                    else{
                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message',  "Failed to send a message.");
                    }
                  }
                // }

                //Comment End 8-9-2023
              }
            }else{ // if only one design of order
              $order_update_data = array(
                'approval_status' => "declined",
                'stage_status' => "pending_for_design",
                                    // 'customer_description' => $decline_design_description,
                'date_declined' => date('Y-m-d H:i:s'),
                'is_archived' => NULL
              );
              $this->CommonModel->update_data($order_id,'orders',$order_update_data);

              $approval_design_data = array(
                'approval_status' => "declined",
                'verification_code' => "",
                'date_declined' => date('Y-m-d H:i:s')
              );
              $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

              $declined_alert_data = array(
                'show_declined_alert' => 1,
              );
              $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);
                  
              $order_history_data = array(
                'order_id'=> $order_id,
                'description' => "Order Design has been Declined and moved to pending for design",
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
                'status' => 1,
                'order_status' => "pending_for_design",
              );
              // echo '<pre>';
              // print_r($payment_data);
              // echo '</pre>';
              $this->CommonModel->add_data($order_history_data, 'order_history');

              $order_data = $this->CommonModel->get_order_details($order_id);

              //Comment start 8-9-2023

              $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
              $template_id = $this->aauth->get_system_var('design_status_mail');
              $attr = array(
                "DNAME"=> $designer_data->first_name,
                "CNAME" => $order_data->first_name,
                "ORDERNAME" => $order_data->order_name,
                "DSTATUS"=> 'Declined',
                "ORDERID" => $order_id,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

              $to_mail = $this->aauth->get_system_var('admin_email_id');
              $template_id = $this->aauth->get_system_var('design_status_mail');
              $attr = array(
                "DNAME"=> 'Admin',
                "CNAME" => $order_data->first_name,
                "ORDERNAME" => $order_data->order_name,
                "DSTATUS"=> 'Declined',
                "ORDERID" => $order_id,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

              // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
              // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
              // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
              $body_message = "Order ($order_id) designs has got Declined.";
              // if($can_send_sms){
                try{
                  if($body_message){
                    //comment send email for testing by chethan
                    $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                  }
                }

                catch (Exception $e){
                  echo $e->getCode();

                  if($e->getCode() == '21211'){
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                  }
                  else{
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to send a message.");
                  }
                }
              // }

              //Comment end 8-9-2023
            }

            //end of check and update orders and approval_design tables approval status based on all designs status

              // echo "string";die();
            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully Declined order design. Your order will not process until you approve all designs.');
            if($this->aauth->is_loggedin()){
              // $user_id = $this->aauth->get_user_id();
              // $user = $this->aauth->get_user($user_id);
              // if($this->aauth->is_admin()){
              //  redirect('admin/inventory?tab=pending_for_approval');
              // }
              redirect("customer/approveDesign/$order_id/0/$approval_design_id");
            }else{
              //redirect('admin/user/approve_decline_design/'.$order_id.'/'.$approval_design_id);
              redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
            }

          } // end of if order id and approval design id if($order_id && $approval_design_id)


        } // end of if action is decline  if($action == 'decline')


        if($action == 'approve'){
          // echo "coming here for approve";
          // echo "<br>";
          // die();

          $approved_order_data = array(
            'approval_status' =>"Approved",
            'date' => date('Y-m-d H:i:s'),
            'reason' => $approve_design_description,
            'customer_signature' => $customer_signature
          );
          // $this->UserModel->update_order_design($orderdesignid,$approved_order_data);
          $this->CommonModel->update_data($orderdesignid,'order_designs',$approved_order_data);

          //start of check and update orders and approval_design tables approval status based on all designs status
          if($order_id && $approval_design_id){
            $order_designs_by_approval_design_id = $this->CommonModel->get_order_designs_by_approval_design_id($approval_design_id,'order');  // get order designs by approval design id
            if($order_designs_by_approval_design_id){
              foreach ($order_designs_by_approval_design_id as $key => $value) {
                if($value->id == $orderdesignid){
                  continue;
                }
                // echo "order design id = $value->id <br>";
                $order_designs_status[] = $value->approval_status; //order designs except current one
              }
            }
            if(isset($order_designs_status) && !empty($order_designs_status)){ //if more than one order designs
              if(in_array('Pending', $order_designs_status) || in_array('pending', $order_designs_status)){
              }elseif (in_array('Declined', $order_designs_status) || in_array('declined', $order_designs_status)) {
                $get_order_pending_designs = $this->CommonModel->get_order_designs_by_status($approval_design_id,'order');
                if(empty($get_order_pending_designs)){
                  $order_update_data = array(
                    'approval_status' => "declined",
                    'stage_status' => "pending_for_design",
                                        // 'customer_description' => $decline_design_description,
                    'date_declined' => date('Y-m-d H:i:s'),
                    'is_archived' => NULL
                  );
                  $this->CommonModel->update_data($order_id,'orders',$order_update_data);

                  $approval_design_data = array(
                    'approval_status' => "declined",
                    'verification_code' => "",
                    'date_declined' => date('Y-m-d H:i:s')
                  );
                  $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
                  $order_history_data = array(
                    'order_id'=> $order_id,
                    'description' => "Order Design has been Declined and moved to pending for design",
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $this->aauth->get_user_id(),
                    'status' => 1,
                    'order_status' => "pending_for_design",
                  );
                  // echo '<pre>';
                  // print_r($payment_data);
                  // echo '</pre>';
                  $this->CommonModel->add_data($order_history_data, 'order_history');

                  $order_data = $this->CommonModel->get_order_details($order_id);

                  //Comment Start 8-9-2023

                  $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
                  $template_id = $this->aauth->get_system_var('design_status_mail');
                  $attr = array(
                    "DNAME"=> $designer_data->first_name,
                    "CNAME" => $order_data->first_name,
                    "ORDERNAME" => $order_data->order_name,
                    "DSTATUS"=> 'Declined',
                    "ORDERID" => $order_id,
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

                  $to_mail = $this->aauth->get_system_var('admin_email_id');
                  $template_id = $this->aauth->get_system_var('design_status_mail');
                  $attr = array(
                    "DNAME"=> 'Admin',
                    "CNAME" => $order_data->first_name,
                    "ORDERNAME" => $order_data->order_name,
                    "DSTATUS"=> 'Declined',
                    "ORDERID" => $order_id,
                    "YEAR" => date('Y')
                  );
                  $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

                  // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
                  // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
                  // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
                  $body_message = "Order ($order_id) designs has got Declined.";
                  // if($can_send_sms){
                    try{
                      if($body_message){
                        //comment send email for testing by chethan
                        $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                      }
                    }

                    catch (Exception $e){
                      echo $e->getCode();

                      if($e->getCode() == '21211'){
                        $this->session->set_flashdata('error', 1);
                        $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                      }
                      else{
                        $this->session->set_flashdata('error', 1);
                        $this->session->set_flashdata('message',  "Failed to send a message.");
                      }
                    }
                  // }

                  //Comment End 8-9-2023
                }
              }else{
                $order_update_data = array(
                  'approval_status' => "approved",
                  'stage_status' => "pending_for_printable_file",
                  'date_approved' => date('Y-m-d H:i:s'),
                  'is_archived' => NULL
                );
                $this->CommonModel->update_data($order_id,'orders',$order_update_data);

                $approval_design_data = array(
                  'approval_status' => "approved",
                  'verification_code' => "",
                  'date_approved' => date('Y-m-d H:i:s')
                );
                $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
                $order_history_data = array(
                  'order_id'=> $order_id,
                  'description' => "Order Design has been Approved and moved to pending for printable file",
                  'date_added' => date('Y-m-d H:i:s'),
                  'added_by' => $this->aauth->get_user_id(),
                  'status' => 1,
                  'order_status' => "pending_for_printable_file",
                );
                $this->CommonModel->add_data($order_history_data, 'order_history');

                $order_data = $this->CommonModel->get_order_details($order_id);

                //Comment Start 8-9-2023

                $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
                $template_id = $this->aauth->get_system_var('design_status_mail');
                $attr = array(
                  "DNAME"=> $designer_data->first_name,
                  "CNAME" => $order_data->first_name,
                  "ORDERNAME" => $order_data->order_name,
                  "DSTATUS"=> 'Approved',
                  "ORDERID" => $order_id,
                  "YEAR" => date('Y')
                );
                $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

                $to_mail = $this->aauth->get_system_var('admin_email_id');
                $template_id = $this->aauth->get_system_var('design_status_mail');
                $attr = array(
                  "DNAME"=> 'Admin',
                  "CNAME" => $order_data->first_name,
                  "ORDERNAME" => $order_data->order_name,
                  "DSTATUS"=> 'Approved',
                  "ORDERID" => $order_id,
                  "YEAR" => date('Y')
                );
                $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

                // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
                // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
                // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
                $body_message = "Order ($order_id) designs has got Approved.";
                // if($can_send_sms){
                  try{
                    if($body_message){
                      //comment send email for testing by chethan
                      $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                    }
                  }

                  catch (Exception $e){
                    echo $e->getCode();

                    if($e->getCode() == '21211'){
                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                    }
                    else{
                      $this->session->set_flashdata('error', 1);
                      $this->session->set_flashdata('message',  "Failed to send a message.");
                    }
                  }
                // }
                  $this->update_printable_file($order_id,$approval_design_id);
                //Comment End 8-9-2023
              }
            }else{ // if only one design of order
              $order_update_data = array(
                'approval_status' => "approved",
                'stage_status' => "pending_for_printable_file",
                'date_approved' => date('Y-m-d H:i:s'),
                'is_archived' => NULL
              );
              $this->CommonModel->update_data($order_id,'orders',$order_update_data);

              $approval_design_data = array(
                'approval_status' => "approved",
                'verification_code' => "",
                'date_approved' => date('Y-m-d H:i:s')
              );
              $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
              $order_history_data = array(
                'order_id'=> $order_id,
                'description' => "Order Design has been Approved and moved to pending for printable file",
                'date_added' => date('Y-m-d H:i:s'),
                'added_by' => $this->aauth->get_user_id(),
                'status' => 1,
                'order_status' => "pending_for_printable_file",
              );
              // echo '<pre>';
              // print_r($payment_data);
              // echo '</pre>';
              $this->CommonModel->add_data($order_history_data, 'order_history');

              $order_data = $this->CommonModel->get_order_details($order_id);

              //Comment Start 8-9-2023

              $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
              $template_id = $this->aauth->get_system_var('design_status_mail');
              $attr = array(
                "DNAME"=> $designer_data->first_name,
                "CNAME" => $order_data->first_name,
                "ORDERNAME" => $order_data->order_name,
                "DSTATUS"=> 'Approved',
                "ORDERID" => $order_id,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

              $to_mail = $this->aauth->get_system_var('admin_email_id');
              $template_id = $this->aauth->get_system_var('design_status_mail');
              $attr = array(
                "DNAME"=> 'Admin',
                "CNAME" => $order_data->first_name,
                "ORDERNAME" => $order_data->order_name,
                "DSTATUS"=> 'Approved',
                "ORDERID" => $order_id,
                "YEAR" => date('Y')
              );
              $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

              // $get_notification_settings_data = $this->UserModel->get_notification_settings_data('design_approve_decline');
              // $get_notification_setup_data = (isset($get_notification_settings_data->id) && !empty($get_notification_settings_data->id)) ? $this->UserModel->get_notification_setup_data($get_notification_settings_data->id,$store_data->users_id) : '';
              // $can_send_sms = (isset($get_notification_setup_data->sms) && !empty($get_notification_setup_data->sms)) ? 1 : '';
              $body_message = "Order ($order_id) designs has got Approved.";
              // if($can_send_sms){
                try{
                  if($body_message){
                    //comment send email for testing by chethan
                    $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
                  }
                }

                catch (Exception $e){
                  echo $e->getCode();

                  if($e->getCode() == '21211'){
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
                  }
                  else{
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to send a message.");
                  }
                }
              // }
                $this->update_printable_file($order_id,$approval_design_id);
              //Comment End 8-9-2023
            }
            // die();


            //end of check and update orders and approval_design tables approval status based on all designs status


            // $approved_order_data = array(
            //    'approval_status' =>"Approved",
            //    'date' => date('Y-m-d H:i:s'),
            //    'reason' => $approve_design_description
            // );
            // $this->UserModel->update_order_design($orderdesignid,$approved_order_data);


            // $data['design_order_id'] = $order_id;
            // $data['approval_design_id'] = $approval_design_id;

            // $update_approval_design_data['verification_code'] = '';
            // $this->UserModel->update_data($approval_design_id,'approval_design',$update_approval_design_data);

            $this->session->set_flashdata('info', 1);
            $this->session->set_flashdata('message',  'Successfully approved order design. We will start to process your order after you have approved all of the designs.');

            if($this->aauth->is_loggedin()){
              // $user_id = $this->aauth->get_user_id();
              // $user = $this->aauth->get_user($user_id);
              // if($this->aauth->is_admin()){
              //  redirect('admin/inventory?tab=pending_for_approval');
              // }
              redirect("customer/approveDesign/$order_id/0/$approval_design_id");
            }else{
              //redirect('admin/user/approve_decline_design/'.$order_id.'/'.$approval_design_id);
              redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
            }

          } // end of if order id and approval design id if($order_id && $approval_design_id)

        } // end of if action is approve if($action == 'approve')
      }

    } // check method post
  }

  public function invoices(){
    $this->check_login();
    // New design (assets/customer-v2). Previous design: 'customernew/invoices/invoices'.
    $this->load->helper('portal');
    $rows = $this->CustomerModel->get_invoices_list();
    $list = array();
    $stats = array('count' => 0, 'paid' => 0.0, 'year' => 0.0, 'year_count' => 0, 'last' => '');
    $year = date('Y');
    foreach ($rows as $inv) {
      $paid = ((int) $inv->payment_status === 1);
      $amount = (float) $inv->grand_total;
      $issued = !empty($inv->date_added) ? date('Y-m-d', strtotime($inv->date_added)) : '';
      $list[] = array(
        'id'      => (int) $inv->id,
        'number'  => 'INV-' . (int) $inv->id,
        'project' => trim((string) $inv->order_name) !== '' ? trim((string) $inv->order_name) : 'Order payment',
        'orders'  => $this->_invoice_order_ids($inv->order_id),
        'issued'  => $issued,
        'method'  => !empty($inv->payment_method) ? ucfirst($inv->payment_method) : '',
        'amount'  => $amount,
        'status'  => $paid ? 'Paid' : 'Pending',
      );
      $stats['count']++;
      if ($paid) {
        $stats['paid'] += $amount;
        if (substr($issued, 0, 4) === $year) { $stats['year'] += $amount; $stats['year_count']++; }
        if ($issued > $stats['last']) { $stats['last'] = $issued; }
      }
    }
    // Rush payments made later from the orders list (customer/make_rush_order) are stored in
    // rush_order_invoices, not in invoices, so they are added here with their own invoice page.
    foreach ($this->_rush_invoices() as $r) {
      $issued = !empty($r->date_added) ? date('Y-m-d', strtotime($r->date_added)) : '';
      $amount = (float) $r->rush_order_amount;
      $list[] = array(
        'id'      => (int) $r->id,
        'number'  => 'RUSH-' . (int) $r->id,
        'project' => (trim((string) $r->order_name) !== '' ? trim((string) $r->order_name) : 'Order #' . (int) $r->order_id) . ' (rush order)',
        'orders'  => array((int) $r->order_id),
        'issued'  => $issued,
        'method'  => '',
        'amount'  => $amount,
        'status'  => 'Paid',
        'url'     => base_url() . 'customer/rush_invoice_details?id=' . (int) $r->id,
      );
      $stats['count']++;
      $stats['paid'] += $amount;
      if (substr($issued, 0, 4) === $year) { $stats['year'] += $amount; $stats['year_count']++; }
      if ($issued > $stats['last']) { $stats['last'] = $issued; }
    }
    $data['invoices'] = $list;
    $data['stats'] = $stats;
    $this->load->view('customer_v2/invoices', $data);
  }

  /** Paid rush-order payments of the logged-in customer (one row, or all when $id is false). */
  private function _rush_invoices($id = false){
    $this->db->select('r.*, o.order_name, o.sub_category')
      ->from('rush_order_invoices r')
      ->join('orders o', 'o.id = r.order_id', 'left')
      ->where('r.customer_user_id', (int) $this->aauth->get_user_id())
      ->where('r.rush_order_payment_status', 'succeeded');
    if ($id !== false) { $this->db->where('r.id', (int) $id); }
    return $this->db->order_by('r.id', 'DESC')->get()->result();
  }

  /** Invoice page for a rush payment (customer_v2/invoice_details with one rush-fee line). */
  public function rush_invoice_details(){
    $this->check_login();
    $rows = $this->_rush_invoices((int) $this->input->get('id'));
    $r = $rows ? $rows[0] : null;
    if (!$r) { show_404(); }
    $this->load->helper('portal');
    $customer = $this->CustomerModel->get_customer_details();
    $amount = (float) $r->rush_order_amount;

    // Card / bank etc. from Stripe, as on the order invoices (falls back to "Card").
    $method = '';
    if (!empty($r->payment_intent_id) && class_exists('Stripe\Stripe')) {
      try {
        \Stripe\Stripe::setApiKey($this->stripe_secret_key);
        $intent = \Stripe\PaymentIntent::retrieve($r->payment_intent_id);
        if (!empty($intent->charges->data[0]->payment_method_details->type)) {
          $method = str_replace('_', ' ', $intent->charges->data[0]->payment_method_details->type);
        }
      } catch (Exception $e) {
        $method = '';
      }
    }
    $invoice = (object) array(
      'id' => (int) $r->id, 'order_name' => (string) $r->order_name, 'payment_status' => 1,
      'grand_total' => $amount, 'sub_total' => 0, 'priority_total' => $amount, 'tax_total' => 0,
      'date_added' => $r->date_added, 'payment_method' => $method, 'payment_intent_id' => (string) $r->payment_intent_id,
    );
    $sub = !empty($r->sub_category) ? $this->CommonModel->get_sub_category_details($r->sub_category) : null;
    $lines = array(array(
      'order_id' => (int) $r->order_id,
      'name'     => trim((string) $r->order_name) !== '' ? $r->order_name : 'Order #' . (int) $r->order_id,
      'category' => 'Rush order fee' . (!empty($sub->name) ? ' · ' . $sub->name : ''),
      'rush'     => true, 'price' => 0, 'rush_fee' => $amount, 'total' => $amount, 'files' => array(),
    ));

    $bill_to = array();
    if (!empty($customer->id)) {
      $addr = $this->CommonModel->get_address($customer->id, 'customer');
      if ($addr) {
        $street = trim(implode(', ', array_filter(array(trim((string) $addr->address1), trim((string) $addr->address2)))));
        $city   = !empty($addr->city) ? $this->CommonModel->get_location_name($addr->city) : '';
        $state  = !empty($addr->state) ? $this->CommonModel->get_location_name($addr->state) : '';
        $country = !empty($addr->country) ? $this->CommonModel->get_location_name($addr->country) : '';
        $place  = implode(', ', array_filter(array($city, $state, $country)));
        if (!empty($addr->zipcode)) { $place .= ($place !== '' ? ' - ' : '') . $addr->zipcode; }
        $bill_to = array_values(array_filter(array($street, $place)));
      }
    }

    $this->load->view('customer_v2/invoice_details', array(
      'invoice' => $invoice, 'customer' => $customer, 'subscribed' => false, 'lines' => $lines, 'bill_to' => $bill_to,
      'payment_result' => '', 'payment_error' => '', 'from_checkout' => false,
      'number' => 'RUSH-' . (int) $r->id, 'is_rush' => true,
    ));
  }

  public function invoice_details(){
    $this->check_login();
    $invoice_id = (int) $this->input->get('id');
    $invoice = $invoice_id ? $this->CommonModel->get_invoice_details($invoice_id) : null;
    // Customers may only open their own invoices.
    if (!$invoice || (int) $invoice->customer_user_id !== (int) $this->aauth->get_user_id()) { show_404(); }
    $this->load->helper('portal');
    // New design (assets/customer-v2). Previous design: 'customernew/invoices/invoice_details'.
    $customer = $this->CustomerModel->get_customer_details();
    $subscribed = (isset($customer->subscribed) && (int) $customer->subscribed === 1);

    // Line items: the orders paid by this invoice, with their final files (as before).
    $lines = array();
    $orders = $this->CommonModel->get_order_details_by_invoice($invoice->id);
    foreach (($orders ? $orders : array()) as $od) {
      $sub = !empty($od->sub_category) ? $this->CommonModel->get_sub_category_details($od->sub_category) : null;
      $files = array();
      $printable = $this->CommonModel->get_printable_file($od->id);
      foreach (($printable ? $printable : array()) as $pf) {
        if (!empty($pf->path) && ($f = pt_file_links($pf->path))) { $files[] = $f; }
      }
      $lines[] = array(
        'order_id' => (int) $od->id,
        'name'     => !empty($od->order_name) ? $od->order_name : 'Order #' . (int) $od->id,
        'category' => !empty($sub->name) ? $sub->name : '',
        'rush'     => (string) $od->is_rush_order === '1',
        'price'    => (float) $od->price,
        'rush_fee' => (float) $od->priority_charge,
        'total'    => (float) $od->total,
        'files'    => $files,
      );
    }

    // Bill to (same fields as the previous invoice page)
    $bill_to = array();
    if (!empty($customer->id)) {
      $addr = $this->CommonModel->get_address($customer->id, 'customer');
      if ($addr) {
        $street = trim(implode(', ', array_filter(array(trim((string) $addr->address1), trim((string) $addr->address2)))));
        $city   = !empty($addr->city) ? $this->CommonModel->get_location_name($addr->city) : '';
        $state  = !empty($addr->state) ? $this->CommonModel->get_location_name($addr->state) : '';
        $country = !empty($addr->country) ? $this->CommonModel->get_location_name($addr->country) : '';
        $place  = implode(', ', array_filter(array($city, $state, $country)));
        if (!empty($addr->zipcode)) { $place .= ($place !== '' ? ' - ' : '') . $addr->zipcode; }
        $bill_to = array_values(array_filter(array($street, $place)));
      }
    }

    // Payment result banner when arriving from checkout (?payment_intent=...), as before.
    // Only checked for this invoice's own payment intent.
    $payment_result = '';
    $payment_error = '';
    $pi = (string) $this->input->get('payment_intent');
    if ($pi !== '' && $pi === (string) $invoice->payment_intent_id && class_exists('Stripe\Stripe')) {
      try {
        \Stripe\Stripe::setApiKey($this->stripe_secret_key);
        $intent = \Stripe\PaymentIntent::retrieve($pi);
        if (isset($intent->charges->data)) {
          foreach ($intent->charges->data as $charge) {
            $payment_result = $charge->status;
            $payment_error = $charge->failure_message;
          }
        }
      } catch (Exception $e) {
        $payment_result = '';
      }
    }

    $data = array(
      'invoice'        => $invoice,
      'customer'       => $customer,
      'subscribed'     => $subscribed,
      'lines'          => $lines,
      'bill_to'        => $bill_to,
      'payment_result' => $payment_result,
      'payment_error'  => $payment_error,
      'from_checkout'  => ($pi !== ''),
    );
    $this->load->view('customer_v2/invoice_details', $data);
  }

  /** Order ids stored on an invoice as text, e.g. "86, #87" → array(86, 87). */
  private function _invoice_order_ids($value){
    preg_match_all('/\d+/', (string) $value, $m);
    return array_values(array_unique(array_map('intval', $m[0])));
  }

  public function manage_additional_contact(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $contact_id = $this->input->post('contact_id');
      if ($contact_id && !$this->_owned_contact($contact_id)) { show_404(); }
      $users_id = $this->input->post('users_id');
      $additional_first_name = $this->input->post('additional_first_name');
      $additional_last_name = $this->input->post('additional_last_name');
      $additional_email = $this->input->post('additional_email');
      $additional_contact_phone = $this->input->post('additional_country_phone');
      $additional_contactt_phone = $this->input->post('additional_contact_phone');
      $contacts_data = array(
        'first_name' => $additional_first_name,
        'last_name' => $additional_last_name,
        'email' => $additional_email,
        'phone_no' => $additional_contact_phone,
        'entity_id' => $this->aauth->get_user_id(),
        'entity_type' => 'customer',
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
      );

      if($contact_id){
        $update_additional_contact = $this->CommonModel->update_data($contact_id,'contacts',$contacts_data);
        if($update_additional_contact){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Updated Successfully!');
          redirect('customer/profile_settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Update!');
          redirect('customer/profile_settings');
        }
      }else{
        $additional_contact = $this->CommonModel->add_data($contacts_data,'contacts');
        if($additional_contact){
          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Additional Contact Added Successfully!');
          redirect('customer/profile_settings');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to Add!');
          redirect('customer/profile_settings');
        }
      }
    }
  }

  /** A contacts row that belongs to the logged-in customer, or false. */
  private function _owned_contact($contact_id){
    $row = $this->db->where('id', (int) $contact_id)->get('contacts')->row();
    if (!$row || $row->entity_type !== 'customer' || (int) $row->entity_id !== (int) $this->aauth->get_user_id()) { return false; }
    return $row;
  }

  /** A credit_card row that belongs to the logged-in customer and matches the Stripe card id, or false. */
  private function _owned_card($card_id, $stripe_card_id){
    $row = $this->db->where('id', (int) $card_id)->get('credit_card')->row();
    if (!$row || $row->entity_type !== 'customer' || (int) $row->entity_id !== (int) $this->aauth->get_user_id()
        || (string) $row->stripe_card_id !== (string) $stripe_card_id) { return false; }
    return $row;
  }

  public function make_default(){
    $contacts_id= $this->input->post('data_id');
    // Only the logged-in customer's own contacts (user id was taken from the request before).
    $contact_row = $this->aauth->is_loggedin() ? $this->_owned_contact($contacts_id) : false;
    if (!$contact_row) {
      echo json_encode(array('data_id' => $contacts_id, 'status' => '0'));
      return;
    }
    $data_user= $this->aauth->get_user_id();
    $data_type= 'customer';
    // Use the saved contact's details (these were sent by the browser before).
    $email_id= $contact_row->email;
    $phone= $contact_row->phone_no;
    $first_name= $contact_row->first_name;
    $last_name= $contact_row->last_name;

    $customer_data['is_default'] = 0;
    $update_contact = $this->CustomerModel->update_contact_by_type($data_user,$data_type,$customer_data);
    $update_customer_data['is_default'] = 1;
    $status = $this->CommonModel->update_data($contacts_id,'contacts',$update_customer_data);
    if($data_type == 'customer'){
      $order_update_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email_id' => $email_id,
          'phone_no' => $phone,
      );
      $update_orders = $this->CommonModel->update_data_by_column_and_id('customer_user_id',$data_user,'orders',$order_update_data);
      $customer_update_data = array(
          'first_name' => $first_name,
          'last_name' => $last_name,
          'email_id' => $email_id,
          'phone_no' => $phone,
      );
      $update_customer = $this->CommonModel->update_data_by_column_and_id('user_id',$data_user,'customers',$customer_update_data);
    }
    if($status){
      echo json_encode(array('data_id'=>$contacts_id,'status'=>($status)?'1':'0'));
    }
  }

  public function make_rush_order(){
    $this->check_login();
    $order_id = $this->input->get('id');
    $order = $this->_owned_order($order_id);
    if (!$order) { show_404(); }
    if (!$this->_can_rush($order)) {
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message', (int) $order->is_rush_order === 1 ? 'This order is already a rush order.' : 'Only orders that are waiting for a designer can be made rush orders.');
      redirect('customer/order_details?id=' . (int) $order_id);
    }
    // New design (assets/customer-v2). Previous design: 'customernew/order/make_rush_order_checkout'.
    $this->_payment_v2('rush', (int) $order_id);
  }

  public function create_rush_order_payment(){
    $this->check_login();

    // $customer = $this->CustomerModel->get_customer_details();
    $stripe_secret_key = $this->stripe_secret_key;
    \Stripe\Stripe::setApiVersion('2020-03-02');
    \Stripe\Stripe::setApiKey("$stripe_secret_key");
    try {
      // retrieve JSON from POST body
      $jsonStr = file_get_contents('php://input');
      $jsonObj = json_decode($jsonStr);

      $item = (isset($jsonObj->items[0]) && is_object($jsonObj->items[0])) ? $jsonObj->items[0] : new stdClass();
      $order_id = isset($item->order_id) ? (int) $item->order_id : 0;

      // The order must be the customer's own and still eligible, and the fee comes from
      // the system setting (these used to be taken from the request).
      $owned_order = $this->_owned_order($order_id);
      $customer_information = $this->CustomerModel->get_customer_details();
      $amount = (float) $this->aauth->get_system_var('rush_order_amount');
      if (!$owned_order || !$this->_can_rush($owned_order) || empty($customer_information->id) || $amount <= 0) {
        http_response_code(400);
        echo json_encode(['error' => 'This order can no longer be made a rush order.']);
        return;
      }
      $customer_id = $customer_information->id;
      $customer_email = !empty($customer_information->email_id) ? $customer_information->email_id : (isset($item->email) ? $item->email : '');

      // $stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';
      $stripe_customer_id = (isset($customer_information->stripe_payment_intent_customer_id) && !empty($customer_information->stripe_payment_intent_customer_id)) ? $customer_information->stripe_payment_intent_customer_id : '';

      if ($stripe_customer_id) {
        $scustomer_id = $stripe_customer_id;
        $customer = \Stripe\Customer::retrieve($scustomer_id);
      }else{
        $customer = \Stripe\Customer::create(array(
          // 'source' => $token,
          'email' => $customer_email,
          )
        );
        $stripe_customer_id = (isset($customer->id) && !empty($customer->id)) ? $customer->id : '';

        // $card_data = array(
        //      'stripe_card_id' => $customer->sources->data[0]->id,
        //      'entity_type' => 'customer',
        //      'entity_id' => $this->aauth->get_user_id(),
        //      'brand' => $customer->sources->data[0]->brand,
        //      'country' => $customer->sources->data[0]->country,
        //      'expiry_month' => $customer->sources->data[0]->exp_month,
        //      'expiry_year' => $customer->sources->data[0]->exp_year,
        //      'number' => $customer->sources->data[0]->last4,
        //      'status' => 'active',
        //      'is_default' => 1
        //     );
        // $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');

        $update_customer_data['stripe_payment_intent_customer_id'] = $stripe_customer_id;
        $update_customer_data['stripe_payment_intent_customer_email'] = $customer_email;
        // $update_customer_data['stripe_payment_intent_card_id'] = $customer->sources->data[0]->id;
        $update_customer_stripe_id = $this->CommonModel->update_data($customer_id,'customers',$update_customer_data);

      }

      // $customer = \Stripe\Customer::create(array(
      //   // 'source' => $token,
      //   'email' => $customer_email,
      //    )
      // );

      // $stripe_customer_id = (isset($customer->id) && !empty($customer->id)) ? $customer->id : '';

      // $current_stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';

      // if(!$current_stripe_customer_id){
      //   $update_customer_data['stripe_customer_id'] = $stripe_customer_id;
      //   $update_customer_stripe_id = $this->CommonModel->update_data($customer_id,'customers',$update_customer_data);
      // }


      // Create a PaymentIntent with amount and currency
      $paymentIntent = \Stripe\PaymentIntent::create([
          'amount' => (int) round($amount * 100),
          'currency' => 'usd',
          'automatic_payment_methods' => [
              'enabled' => true,
          ],
          'description' => $order_id,
          'customer' => $stripe_customer_id
      ]);

      $update_payment_data['payment_intent_id'] = $paymentIntent->id;
      $update_data = $this->CommonModel->update_data($order_id,'orders',$update_payment_data);


      $output = [
          'clientSecret' => $paymentIntent->client_secret,
          // 'IntentId' => $paymentIntent->id,
      ];

      // echo "<pre>";
      // print_r($paymentIntent);
      // print_r($output);
      // echo "</pre>";

      echo json_encode($output);
    } catch (Error $e) {
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    } catch (\Exception $e) {
        // Stripe errors (declined set-up, bad key, network) as JSON so the page can show them.
        http_response_code(500);
        echo json_encode(['error' => $e->getMessage()]);
    }
  }

  public function update_rush_order_payment(){
    $payment_intent_id = $this->input->get('payment_intent');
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
    $enc_order_id = $this->input->get('order_id');
    $order_id = (isset($order_id) && !empty($order_id)) ? $order_id : base64_decode($enc_order_id);

    if(isset($status) && !empty($status) && (($status == 'processing') || ($status == 'pending'))){
      $update_payment_status_data = array(
        'payment_intent_id' => $payment_intent_id,
        'rush_order_payment_status' => $status
      );
      $this->CommonModel->update_data($order_id,'orders',$update_payment_status_data);
    }
    if(isset($status) && !empty($status) && ($status == 'succeeded')){

      $order_data = $this->CommonModel->get_order_details($order_id);
      $customer_details = $this->CustomerModel->get_customer_details();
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

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Order has been updated as Rush Order!');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Update as Rush Order!');

      }

    }

    if(isset($status) && !empty($status) && ($status == 'failed')){
      // $order_data = ($order_id) ? $this->UserModel->get_order_data($order_id) : '';
      // $order_payment_temporary_data = ($order_id) ? $this->UserModel->get_order_payment_temporary_data($order_id) : '';

      // $store_id = $order_payment_temporary_data->store_id;
      // $user_id = $order_payment_temporary_data->user_id;
      // $application_customer_id = $order_payment_temporary_data->customer_id;
      // $paying_amount = $order_payment_temporary_data->paying_amount;

      // $error_message = $intent_data->last_payment_error ? $intent_data->last_payment_error->message : "";

      // $store_data = $this->UserModel->get_store_details_by_userid($order_data->stores_id);
      // $customer_mail = $order_data->email;

      // $this->UserModel->delete_data_by_column('order_id', $order_id, 'order_payment_temporary_data');
      // $template_id = $this->aauth->get_system_var('order_payment_failure_customer_mail'); //48
      // $attr = array(
      //     "STORENAME"=> $store_data->store_name,
      //     "STORELOGO"=> (isset($store_data->logo) && !empty($store_data->logo)) ? base_url().$store_data->logo  : 'No Logo',
      //     "STORELOGOONEOLD"=> (isset($store_data->logo) && !empty($store_data->logo)) ? "<img src='".base_url().$store_data->logo."' width='100'>"  : "<img src='".base_url().'assets/frontend/images/logo.png'.">",
      //     "STORELOGOONE"=> (isset($store_data->logo) && !empty($store_data->logo)) ? base_url().$store_data->logo  : base_url().'assets/frontend/images/logo.png',
      //     "MESSAGE"=> $error_message,
      //     "CNAME"=> $order_data->name,
      //     "AMOUNT" => '$'.$paying_amount,
      //     "ORDERID" => $order_id,
      //     "YEAR" => date('Y'),
      // );
      // $this->aauth->send_transactional_mail($template_id, $customer_mail, $attr);
    }

    redirect("customer/order_details?payment_intent=$payment_intent_id&id=$order_id");
  }

  public function profile_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      // Only ever update the logged-in customer's own record and address
      // (previously taken from hidden form fields).
      $own_customer = $this->CustomerModel->get_customer_details();
      if (empty($own_customer->id)) { show_404(); }
      $customer_id = $own_customer->id;
      $own_address = $this->CommonModel->get_address($customer_id, 'customer');
      $address_id = !empty($own_address->id) ? $own_address->id : '';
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
    $user_id = $this->aauth->get_user_id();
    $data['contact_details'] = $this->CustomerModel->get_customer_contacts($user_id,'customer');
    $data['stripe_publishable_key'] = $this->stripe_publishable_key;
    // New design (assets/customer-v2). Previous design: 'customernew/profile_settings'
    // (its Subscription tab now lives on the Subscription page, customer/upgrade_package).
    $this->_profile_v2($data);
  }

  /** Builds the v2 profile settings page (customer_v2/profile). */
  private function _profile_v2($data){
    $this->load->helper('portal');
    $customer = $data['customer_details'];
    $user_id  = (int) $this->aauth->get_user_id();
    $address  = !empty($customer->id) ? $this->CommonModel->get_address($customer->id, 'customer') : null;
    $loc = function ($slug) { return $slug ? (string) $this->CommonModel->get_location_name($slug) : ''; };
    $data['address'] = array(
      'address1' => $address ? (string) $address->address1 : '',
      'address2' => $address ? (string) $address->address2 : '',
      'zipcode'  => $address ? (string) $address->zipcode : '',
      'country'  => array('slug' => $address ? (string) $address->country : '', 'name' => $address ? $loc($address->country) : ''),
      'state'    => array('slug' => $address ? (string) $address->state : '', 'name' => $address ? $loc($address->state) : ''),
      'city'     => array('slug' => $address ? (string) $address->city : '', 'name' => $address ? $loc($address->city) : ''),
    );
    $cards = $this->CommonModel->get_credit_card_details($user_id, 'customer');
    $data['cards'] = $cards ? $cards : array();
    $data['contact_details'] = $data['contact_details'] ? $data['contact_details'] : array();
    $data['can_add_card'] = !empty($customer->stripe_customer_id);
    $data['account_email'] = pt_account_email();
    $this->load->view('customer_v2/profile', $data);
  }

  /** Same check as welcome/check_current_password, for server-side use. */
  private function _current_password_ok($password){
    $user_id = (int) $this->aauth->get_user_id();
    if ($password === '' || $password === null || !$user_id) { return false; }
    $row = $this->db->select('pass')->where('id', $user_id)->where('banned', 0)->get('aauth_users')->row();
    if (!$row) { return false; }
    $check = ($this->aauth->config_vars['use_password_hash'] ? $password : $this->aauth->hash_password($password, $user_id));
    return (bool) $this->aauth->verify_password($check, $row->pass);
  }

  public function password_settings(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $password = $this->input->post('password');
      // Always the logged-in user (was a hidden form field), and the current password
      // is now verified here too, not only in the browser.
      $user_id = $this->aauth->get_user_id();
      $customer_id = $this->input->post('customer_id');
      if (!$this->_current_password_ok((string) $this->input->post('oldpassword'))) {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Your current password is incorrect. The password was not changed.');
        redirect('customer/profile_settings#security');
      }
      if (strlen((string) $password) < 6 || $password !== $this->input->post('repassword')) {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'The new passwords must match and be at least 6 characters.');
        redirect('customer/profile_settings#security');
      }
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
    $this->check_login();
    if($this->check_subscription()){
      $this->load->view('customer/subscription');
    }else{
      redirect('customer/upgrade_package');
    }
  }
  public function upgrade_package(){
    $this->check_login();
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['packages'] = $this->CustomerModel->list_package();
    $data['publishable_key'] = $this->stripe_publishable_key;
    $data['stripe_secret_key'] = $this->stripe_secret_key;
    // New design (assets/customer-v2). Previous design: 'customernew/upgrade_package'.
    $this->_subscription_v2($data);
  }

  /**
   * Builds the v2 Subscription page (customer_v2/subscription): current package, packages for
   * the chosen number of designers (monthly + yearly, as before), optional coupon, payments.
   * Actions post to the unchanged checkout / change_package / cancel_package handlers.
   */
  private function _subscription_v2($data){
    $this->load->helper('portal');
    $customer = $data['customer_details'];
    $subscribed = !empty($customer->subscribed);

    // Current package
    $current = $subscribed ? $this->CustomerModel->get_customer_subscription() : null;
    $current_pkg = ($current && $current->package_id) ? $this->CommonModel->get_package_details($current->package_id) : null;
    $cancel_at_period_end = false;
    $renews_on = $current && !empty($current->end_date) ? $current->end_date : '';
    if ($subscribed && !empty($customer->stripe_subscription_id) && class_exists('Stripe\Subscription')) {
      try {
        $sub = \Stripe\Subscription::retrieve($customer->stripe_subscription_id);
        $cancel_at_period_end = !empty($sub->cancel_at_period_end);
        if (!empty($sub->current_period_end)) { $renews_on = date('Y-m-d', $sub->current_period_end); }
      } catch (Exception $e) { /* show what we have locally */ }
    }

    // Shopify customers see Shopify packages; everyone else the regular subscription packages.
    $type = ($current_pkg && $current_pkg->package_type === 'shopify') ? 'shopify' : 'subscription';
    $type_ok = function ($p) use ($type) {
      return $type === 'shopify' ? $p->package_type === 'shopify' : $p->package_type !== 'shopify';
    };

    // Number of designers: 1–4 as before (Shopify: the sizes Shopify packages exist for),
    // plus the current package's size if it is different.
    $designer_options = array(1, 2, 3, 4);
    if ($type === 'shopify') {
      $designer_options = array();
      foreach ($this->db->select('DISTINCT no_of_designer', false)->where('status', 'active')->where('package_type', 'shopify')
                 ->order_by('no_of_designer')->get('package')->result() as $r) {
        $designer_options[] = (int) $r->no_of_designer;
      }
    }
    if ($current_pkg && !in_array((int) $current_pkg->no_of_designer, $designer_options, true)) {
      $designer_options[] = (int) $current_pkg->no_of_designer;
    }
    $designer = (int) $this->input->get('designer');
    if (!in_array($designer, $designer_options, true)) {
      $designer = $current_pkg ? (int) $current_pkg->no_of_designer : 1;
    }

    // Coupon (only before subscribing, as before). Validated once here.
    $coupon = null;
    $coupon_code = strtoupper(preg_replace('/\s+/', '', (string) $this->input->get('coupon')));
    if (!$subscribed && $coupon_code !== '') {
      $coupon = array('code' => $coupon_code, 'valid' => false, 'amount_off' => 0, 'percent_off' => 0);
      try {
        if ($this->CommonModel->check_coupon($coupon_code)) {
          $c = \Stripe\Coupon::retrieve($coupon_code);
          if (!empty($c->valid)) {
            $coupon['valid'] = true;
            $coupon['amount_off'] = !empty($c->amount_off) ? $c->amount_off / 100 : 0;
            $coupon['percent_off'] = !empty($c->percent_off) ? (float) $c->percent_off : 0;
          }
        }
      } catch (Exception $e) { /* invalid coupon */ }
    }

    $services = $this->CommonModel->list_services();
    $plans = array();
    foreach (array(1 => 'month', 12 => 'year') as $period => $unit) {
      foreach ($this->CommonModel->list_package_by_time_priod_and_designer($period, $designer) as $p) {
        if (!$type_ok($p)) { continue; }
        $price = (float) $p->price;
        $final = $price;
        if ($coupon && $coupon['valid']) {
          // Same order as the previous page: amount off, then percent off.
          if ($coupon['amount_off']) { $final -= $coupon['amount_off']; }
          if ($coupon['percent_off']) { $final -= ($coupon['percent_off'] / 100) * $final; }
          $final = max(0, round($final, 2));
        }
        $features = array();
        foreach ($services as $s) {
          if (isset($s->slug) && $s->slug === 'active_task_at_a_time') {
            $features[] = array('name' => $designer . ' Active ' . ($designer === 1 ? 'Task' : 'Tasks') . ' at a Time', 'on' => true);
          } else {
            $features[] = array('name' => $s->name, 'on' => (bool) $this->CommonModel->check_package_service($p->id, $s->id));
          }
        }
        $plans[] = array(
          'id'          => (int) $p->id,
          'name'        => $p->name,
          // Some packages repeat their name as the description; don't show it twice.
          'description' => (trim(strip_tags((string) $p->description)) === trim($p->name)) ? '' : trim(strip_tags((string) $p->description)),
          'period'      => $unit,
          'price'       => $price,
          'final'       => $final,
          'current'     => $current && (int) $current->package_id === (int) $p->id,
          'features'    => $features,
        );
      }
    }

    $payments = $this->CustomerModel->get_customer_subscription_payments();
    $user_id = $this->aauth->get_user_id();
    $user = $this->aauth->get_user($user_id);

    $data['subscribed'] = $subscribed;
    $data['current'] = $current;
    $data['current_pkg'] = $current_pkg;
    $data['cancel_at_period_end'] = $cancel_at_period_end;
    $data['renews_on'] = $renews_on;
    $data['designer'] = $designer;
    $data['designer_options'] = $designer_options;
    $data['coupon'] = $coupon;
    $data['plans'] = $plans;
    $data['payments'] = $payments ? $payments : array();
    $data['checkout_email'] = !empty($user->email) ? $user->email : '';
    $this->load->view('customer_v2/subscription', $data);
  }

  public function checkout(){
    // Customers without a plan buy one here too (from customer/register_type), so check_login(),
    // which sends them to register_type, is not used: only a signed-in customer is required.
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) { redirect('login'); }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('customer/upgrade_package'); }
    $customer_information = $this->CustomerModel->get_customer_details();
    if (!$customer_information) { redirect('login'); }
    // Messages go back to the page the customer bought from (upgrade_package sends planless customers on to register_type).
    $back = (!empty($customer_information->subscribed) || !empty($customer_information->is_pay_as_you_go_selected)) ? 'customer/upgrade_package' : 'customer/register_type';
    $refuse = function ($message) use ($back) {
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message', $message);
      redirect($back);
    };
    // One subscription at a time: customers with a plan change it with change_package.
    if (!empty($customer_information->subscribed)) {
      $refuse('You already have an active plan. To switch, choose "Change to this package" on the Subscription page.');
    }
    if ($this->_plan_is_starting($customer_information)) {
      $refuse('Your payment went through and your plan is being switched on. This page will update in a moment.');
    }
    if (empty($_POST['stripeToken'])) {
      $refuse('The card details did not come through. Please try again.');
    }
    // Package, price and user come from the server, not from the posted form:
    // only an active package can be bought, at its own Stripe price.
    $package_id = (int) $this->input->post('package_id');
    $checkout_package = $package_id ? $this->CommonModel->get_package_details($package_id) : null;
    if (!$checkout_package || $checkout_package->status !== 'active' || empty($checkout_package->price_id)) {
      $refuse('That package is not available. Please choose another one.');
    }
    // First plan for a new customer: monthly plans start at the signup price (see _start_plan_subscription).
    $first_month = $this->_gets_first_month_price($customer_information);
    $amount = $checkout_package->price;
    $package_name = $checkout_package->name;
    $price_id = $checkout_package->price_id;
    $user_id = $this->aauth->get_user_id();
    $amount = trim(round($amount, 0));
    $token = $_POST['stripeToken'];
    $user = $this->session->userdata();
    $email = $_POST['stripeEmail'];
    $coupon_code = $this->input->post('coupon');
    $customer_information = $this->CustomerModel->get_customer_details();

    $stripe_customer_id = (isset($customer_information->stripe_customer_id) && !empty($customer_information->stripe_customer_id)) ? $customer_information->stripe_customer_id : '';

    if ($stripe_customer_id) {
      $scustomer_id = $stripe_customer_id;
      $customer = \Stripe\Customer::retrieve($scustomer_id);

      // Start of newly added lines
      $new_card_data =   $customer->sources->create(array("source" => $token));

      $customer->default_source= $new_card_data->id;
      $customer->save();

      $credit_data['is_default'] = 0;
      $update_data = $this->CommonModel->update_credit_card($user_id,'customer',$credit_data);

      $user_id = $this->aauth->get_user_id();
      $card_data = array(
              'stripe_card_id' => $new_card_data->id,
              'entity_type' => 'customer',
              'entity_id' => $this->aauth->get_user_id(),
              'brand' => $new_card_data->brand,
              'country' => $new_card_data->country,
              'expiry_month' => $new_card_data->exp_month,
              'expiry_year' => $new_card_data->exp_year,
              'number' => $new_card_data->last4,
              'status' => 'active',
              'is_default' => 1
            );
      $created_credit_card_id =  $this->CommonModel->add_data($card_data,'credit_card');

      //End of newly added lines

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

    // $charge = \Stripe\Charge::create(array(
    //     "amount" => $amount*100,
    //     "currency" => "usd",
    //     "description" => "",
    //     "customer" => $customer->id,
    // ));
    // if($charge->id){
    //   $is_charge_sucess = 'true';
    // }
    // echo $is_charge_sucess;

    // if($is_charge_sucess == 'true'){
    //   $stripe_subscription = \Stripe\Subscription::create([
    //         'customer' => $customer->id,
    //         'items' => [[
    //           'price' => $price_id,
    //         ]],

    //     ]);
    // }

    // Optional one-time "Shopify store setup" add-on (Shopify plans only). Charged on its own, like the
    // first-month top-up in _start_plan_subscription, so the subscription invoice the webhook reads is unchanged.
    $store_setup_charge = null;
    $store_setup_fee = $this->_store_setup_fee();
    $store_setup = ($store_setup_fee > 0 && $this->input->post('store_setup') === '1' && $checkout_package->package_type === 'shopify');
    if ($store_setup) {
      try {
        $store_setup_charge = \Stripe\Charge::create(array(
          'amount'      => (int) round($store_setup_fee * 100),
          'currency'    => 'usd',
          'customer'    => $customer->id,
          'description' => 'Shopify store setup (with ' . $package_name . ')',
          'metadata'    => array('package_id' => (string) $checkout_package->id, 'user_id' => (string) $user_id, 'plan' => 'shopify_store_setup'),
        ));
      } catch (Exception $e) {
        $refuse('The Shopify store setup payment did not go through, so no plan was started: ' . $e->getMessage());
      }
    }

    try{
      // Previously: Subscription::create with the price (and the coupon in 'discounts').
      $stripe_subscription = $this->_start_plan_subscription($customer->id, $checkout_package, $coupon_code, $first_month);
    }catch (Exception $e){
      // No plan was started, so the store setup is not kept either.
      if ($store_setup_charge) {
        try { \Stripe\Refund::create(array('charge' => $store_setup_charge->id)); } catch (Exception $ignore) { }
      }
      $error = $e->getMessage();
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  "$error");
      redirect($back);
    }

    // echo $stripe_subscription->id;
    $subscriptions = \Stripe\Subscription::retrieve($stripe_subscription->id);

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
    // $store = $this->CommonModel->get_store();
    $customer_data = array(
      'stripe_subscription_id' => $stripe_subscription->id,
      'stripe_customer_id' => $customer->id,
      'stripe_customer_email' => $customer->email,
      'stripe_card_id' => $customer->sources->data[0]->id,
      // 'subscribed' => 1,
      // 'is_pay_as_you_go_selected' => 0
    );
    $this->CommonModel->update_data($customer_information->id,'customers',$customer_data);


    
    if($stripe_subscription->id){

      $data_notification = array(
      'entity_id' => 1,
      'entity_type' => 'admin',
      'description' => "Customer $customer_information->first_name has been subscribed to Printador Application usage package",
      'date_added' => date('Y-m-d H:i:s'),
      'status' => 1
    );
    $this->CommonModel->add_data($data_notification,'notification');
    $data_notification1 = array(
      'entity_id' => $this->aauth->get_user_id(),
      'entity_type' => 'customer',
      'description' => "Customer $customer_information->first_name has been subscribed to Printador Application usage package",
      'date_added' => date('Y-m-d H:i:s'),
      'status' => 1
    );
    $this->CommonModel->add_data($data_notification1,'notification');

    if ($store_setup_charge) {
      $fee = '$' . number_format($store_setup_fee, 2);
      $this->CommonModel->add_data(array(
        'entity_id' => 1, 'entity_type' => 'admin', 'status' => 1, 'date_added' => date('Y-m-d H:i:s'),
        'description' => "Customer $customer_information->first_name paid $fee for Shopify store setup with the $package_name plan (Stripe charge $store_setup_charge->id). Please contact them to set up their store.",
      ), 'notification');
      $this->CommonModel->add_data(array(
        'entity_id' => $this->aauth->get_user_id(), 'entity_type' => 'customer', 'status' => 1, 'date_added' => date('Y-m-d H:i:s'),
        'description' => "You paid $fee for Shopify store setup. Our team will contact you to set up your store.",
      ), 'notification');
      // Saved as a payment so the customer sees it in Subscription payments (the webhook skips charges with no invoice).
      if ($this->db->where('transaction_id', $store_setup_charge->id)->count_all_results('subscription_payment') == 0) {
        $this->CommonModel->add_data(array(
          'user_id'        => $user_id,
          'date_added'     => date('Y-m-d H:i:s'),
          'package_name'   => 'Shopify store setup',
          'package_id'     => $checkout_package->id,
          'amount'         => $store_setup_charge->amount / 100,
          'package_amount' => $store_setup_fee,
          'payment_method' => 'Stripe',
          'transaction_id' => $store_setup_charge->id,
        ), 'subscription_payment');
      }
    }

      $user_data = $this->aauth->get_user($user_id);
      $to = $customer_information->email_id;
      $template_id = $this->aauth->get_system_var('new_subscription_mail');
      $attr = array(
        "CNAME"=> $customer_information->first_name,
        "PACKNAME"=> $package_name,
        "PTYPE"=> "Printador Application Usage",
        "EMAIL"=> $to,
        "RDATE"=> date('Y-m-d', $subscriptions->current_period_end),
      );
      // $this->aauth->send_transactional_mail($template_id, $to, $attr);

      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message', $store_setup_charge ? 'Subscribed successfully! We\'ll contact you to set up your Shopify store.' : 'Subscribed  Succesfully!');
      redirect($back);
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to Subscribed!');
        redirect($back);
    }
  }

  public function cancel_package($pack_id){
    $this->check_login();
    $customer_information = $this->CustomerModel->get_customer_details();
    $user_id = $this->aauth->get_user_id();
    $package_details = $this->CommonModel->get_package_details($pack_id);
    $subscription = $this->CommonModel->get_subscription($customer_information->stripe_subscription_id);
    if ($customer_information->stripe_subscription_id) {
      $subscriptions = \Stripe\Subscription::retrieve($customer_information->stripe_subscription_id);
      // $cancel_sub = $subscriptions->cancel();

      $subscriptions->cancel_at_period_end = true;
      $cancel_sub = $subscriptions->save();
      // $cancel_sub = $subscriptions->cancel(array('at_period_end' => true));
      // echo $cancel_sub;
      // die;

      // echo "<pre>";
      // print_r($cancel_sub);
      // echo "</pre>";

      if($cancel_sub){

        $update_data = array(
          'status' => "closed",
          'date_added' => date('Y/m/d'),
        );
        // $this->CommonModel->update_data($subscription->id,'subscription',$update_data);
        $customers_data = array(
          'stripe_subscription_id' => "",
          'subscribed' => "",
          // 'stripe_card_id' => '',
          // 'stripe_customer_email' => '',
          // 'stripe_customer_id' => ''
          // 'is_pay_as_you_go_selected' => 1
        );
        // $this->CommonModel->update_data($customer_information->id,'customers',$customers_data);

        $attr = array(
          "CNAME"=> $customer_information->first_name,
          "OLDPNAME"=> $package_details->name,
          "EMAIL"=> $customer_information->stripe_customer_email,
          "PTYPE"=> "Application Usage",
          "YEAR" => date('Y'));

        $package_template_id = $this->aauth->get_system_var('subscription_cancelled_mail');
        $to_mail = $customer_information->stripe_customer_email;
        // $this->aauth->send_transactional_mail($package_template_id, $to_mail, $attr);
        // die();
        sleep(5);
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Cancel Package  Succesfully!');
        redirect('customer/upgrade_package');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Cancel Package!');
        redirect('customer/upgrade_package');
      }
    }

  }
  public function change_package($pack_id){
    $this->check_login();
    $customer_information = $this->CustomerModel->get_customer_details();
    $user_id = $this->aauth->get_user_id();
    $package_details = $this->CommonModel->get_package_details($pack_id);
    if (!$package_details || $package_details->status !== 'active' || empty($package_details->price_id)) {
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'That package is not available. Please choose another one.');
      redirect('customer/upgrade_package');
    }
    $subscription = $this->CommonModel->get_subscription($customer_information->stripe_subscription_id);
    if($customer_information->stripe_subscription_id) {
      $stripe_subscription = \Stripe\Subscription::retrieve($customer_information->stripe_subscription_id);
      $stripe_subscription->plan = $package_details->price_id;
      $stripe_subscription->proration_behavior  = 'always_invoice';
      $res = $stripe_subscription->save();
      $package_change_request = array(
      	'user_id' => $user_id,
      	'date' =>  date('Y-m-d H:i:s'),
      	'from_package' => $subscription->package_id,
      	'to_package' => $pack_id,
      	'status' => 1
      );
      $this->CommonModel->add_data($package_change_request,'package_change_request');
      // $update_data = array(
      //   'status' => "closed",
      //   'date_added' => date('Y/m/d'),
      // );
      // $this->CommonModel->update_data($subscription->id,'subscription',$update_data);
      // $data_subscription = array(
      //   'user_id' => $user_id,
      //   'stripe_subscription_id' => $customer_information->stripe_subscription_id,
      //   'date_added' => date('Y/m/d'),
      //   'package_name' => $package_details->name,
      //   'package_id' => $package_details->id,
      //   'package_price' => $package_details->price,
      //   'start_date' => date('Y-m-d', $res->current_period_start),
      //   'end_date' => date('Y-m-d', $res->current_period_end),
      //   'status' => "active",
      //   'renewal_type' => "paid",
      //   'price_id' => $package_details->price_id,
      // );
      // $this->CommonModel->add_data($data_subscription,'subscription');
      if($res->id){


        $user_data = $this->aauth->get_user($user_id);
        $to = $customer_information->email_id;
        $template_id = $this->aauth->get_system_var('subscription_updated_mail');
        $attr = array(
          "CNAME"=> $customer_information->first_name,
          "PACKNAME"=> $package_details->name,
          "OLDNAME"=> (isset($subscription->package_name) && !empty($subscription->package_name)) ? $subscription->package_name : '',
          "PTYPE"=> "Application Usage",
          "EMAIL"=> $to,
          "RDATE"=> date('Y-m-d', $res->current_period_end),
        );
        // $this->aauth->send_transactional_mail($template_id, $to, $attr);
        sleep(5);
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Subscription Updated  Succesfully!');
          redirect('customer/upgrade_package');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Update!');
          redirect('customer/upgrade_package');
      }
    }
  }

  public function card_management()
  {
    $this->check_login();
    $created_credit_card_id = '';
    $result = array();
    $result['status'] = 'failure';
    $user_id = $this->aauth->get_user_id();
    $user = $this->aauth->get_user($user_id);
    $token = $_POST['stripeToken'];
    $email = $user->email;
    if(!empty($user) && !empty($token) && !empty($email)){
      $customer_details = $this->CustomerModel->get_customer_details();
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
        try{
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
        } catch (Exception $e) {
          $created_credit_card_id = '';
          // $body = $e->getJsonBody();
          // $result['card_creation_error'] = $body['error'];
        }
        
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

   public function make_default_credit_card(){
    $card_id = $this->input->post('card_id');
    $stripe_card_id = $this->input->post('stripe_card_id');
    // Only the logged-in customer's own cards (user id was taken from the request before).
    $user_id = $this->aauth->is_loggedin() ? $this->aauth->get_user_id() : '';
    $result = array();
    $result['status'] = 'failure';
    if(!empty($card_id) && !empty($stripe_card_id) && !empty($user_id) && $this->_owned_card($card_id, $stripe_card_id)){
      $customer_details = $this->CustomerModel->get_customer_details();
      $customer_id = $customer_details->stripe_customer_id;
      $customer_email = $customer_details->stripe_customer_email;

      if(!empty($customer_id)){
        try{
            $customer = \Stripe\Customer::retrieve($customer_id);
        } catch (Exception $e) {
          $customer = '';
          $body = $e->getJsonBody();
        }
        if(!empty($customer->id)){
          try{
            $customer->default_source= $stripe_card_id;
            $customer->save();
            $credit_data['is_default'] = 0;
            // $update_date = $this->SettingsModel->update_credit_card($user_id,'store',$credit_data);
            $update = $this->CommonModel->update_customer_credit_card($user_id,$credit_data);
            
            $update_card_data = array(
              'is_default' => 1,
            );
            $this->CommonModel->update_data($card_id,'credit_card',$update_card_data);
            $result['card_id'] = $card_id;
            $result['status'] = 1;
          } catch (Exception $e) {
            $customer = '';
            $body = $e->getJsonBody();
          }
        }
      }
    }
   echo json_encode($result);
  }

  public function delete_credit_card(){
    $card_id = $this->input->post('card_id');
    $stripe_card_id = $this->input->post('stripe_card_id');
    // Only the logged-in customer's own cards (user id was taken from the request before).
    $user_id = $this->aauth->is_loggedin() ? $this->aauth->get_user_id() : '';
    $result = array();
    $result['status'] = 'failure';
    if(!empty($card_id) && !empty($stripe_card_id) && !empty($user_id) && $this->_owned_card($card_id, $stripe_card_id)){
      
      $customer_details = $this->CustomerModel->get_customer_details();
      $customer_id = $customer_details->stripe_customer_id;
      $customer_email = $customer_details->stripe_customer_email;

      if(!empty($customer_id)){
        try{
            $customer = \Stripe\Customer::retrieve($customer_id);
        } catch (Exception $e) {
          $customer = '';
          $body = $e->getJsonBody();
        }
        if(!empty($customer->id)){
          // echo "<br>stripe_customer_id = $customer->id";
          try{
            $nstripe_secret_key = $this->aauth->get_system_var('stripe_live_secret_key');
            if ($this->stripe_secret_key) {
                  \Stripe\Stripe::setApiVersion('2020-03-02');
                \Stripe\Stripe::setApiKey("$nstripe_secret_key");
            }
            $stripe = new \Stripe\StripeClient(
              "$nstripe_secret_key"
            );
            $stripe->customers->deleteSource(
              "$customer_id",
              "$stripe_card_id",
              []
            );
              // $customer->sources->retrieve($stripe_card_id)->delete();
              $this->CommonModel->delete_data($card_id,'credit_card');
              $result['card_id'] = $card_id;
              $result['status'] = 1;
          } catch (Exception $e) {
            $customer = '';
            $body = $e->getJsonBody();
          }
        }
      }
    }
   echo json_encode($result);
  }

  public function pending_orders(){
    $this->check_login();
    $customer = $this->CustomerModel->get_customer_details();
    if(isset($customer->subscribed) &&  !empty($customer->subscribed)){
      $data['is_subscribed'] = 1;
    }else{
      $data['is_subscribed'] = 0;
    }
    // New design (assets/customer-v2). Previous design: 'customernew/order/pending_orders'.
    $this->_orders_v2('pending', $data);
  }

  public function pending_for_approval(){
    $this->check_login();
    // Previous design: 'customernew/order/pending_for_approval'.
    $this->_orders_v2('approval');
  }

  public function completed_orders(){
    $this->check_login();
    // Previous design: 'customernew/order/completed_orders'.
    $this->_orders_v2('completed');
  }

  public function unpaid_orders(){
    $this->check_login();
    $data['unpaid_orders'] = $this->CommonModel->get_unpaid_temporary_orders_list();
    $data['draft_orders'] = $this->CommonModel->get_draft_temporary_orders_list();
    // Previous design: 'customernew/order/unpaid_orders'.
    $this->_orders_v2('drafts', $data);
  }

  public function register_type(){
    // $this->check_login();
    
    //echo $email = ($user) ? $user->is_admin_set_password;
    // if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
    //   $data['is_admin_set_password'] = 1;
    //   $data['user_id'] = base64_encode($this->aauth->get_user_id());
    //   $this->load->view('reset_password',$data);
    // }else{
    //   if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
    //     redirect('login');
    //   }else{
    //     $data['customer_details'] = $this->CustomerModel->get_customer_details();
    //     $data['packages'] = $this->CustomerModel->list_package();
    //     $data['publishable_key'] = $this->stripe_publishable_key;
    //     $this->load->view('customernew/register_type',$data);
    //   }
    // }
    if (!$this->aauth->is_loggedin() || !$this->aauth->is_customer()) {
      redirect('login');
    }else{
      $is_admin_set_password = $this->check_reset_password();
      if(isset($is_admin_set_password) && !empty($is_admin_set_password)){
        $data['is_admin_set_password'] = 1;
        $data['user_id'] = base64_encode($this->aauth->get_user_id());
        $this->load->view('reset_password',$data);
      }else{
        $customer = $this->CustomerModel->get_customer_details();
        // Customers with a plan manage it on the Subscription page.
        if ($customer && !empty($customer->subscribed)) { redirect('customer/upgrade_package'); }
        $data['customer_details'] = $customer;
        $data['publishable_key'] = $this->stripe_publishable_key;
        // New design (assets/customer-v2). Previous design: 'customernew/register_type'.
        $this->_register_type_v2($data);
      }
    }
  }

  /**
   * Builds the v2 "Choose your plan" page (customer_v2/register_type) for customers without a plan:
   * Application | Shopify × Monthly | Annual, same choices as the signup plan step.
   * Each plan posts to customer/checkout (Stripe Checkout token), which takes the price from the database.
   */
  private function _register_type_v2($data){
    $this->load->helper('portal');
    $customer = $data['customer_details'];
    $user_id = $this->aauth->get_user_id();
    $user = $this->aauth->get_user($user_id);

    // Paid a moment ago: the Stripe webhook marks the account subscribed shortly after payment.
    $data['activating'] = $this->_plan_is_starting($customer);

    $intro = $this->_monthly_first_payment();
    $gets_intro = $this->_gets_first_month_price($customer);
    $services = $this->CommonModel->list_services();
    $rows = $this->db->where('status', 'active')->where('price_id !=', '')->where_in('time_period', array(1, 12))
                     ->order_by('no_of_designer', 'asc')->order_by('price', 'asc')->get('package')->result();
    $plans = array();
    $designers = array('application' => array(), 'shopify' => array());
    $monthly_price = array();
    foreach ($rows as $p) {
      $type = ($p->package_type === 'shopify') ? 'shopify' : 'application';
      $cycle = ((int) $p->time_period === 12) ? 'annual' : 'monthly';
      $n = (int) $p->no_of_designer;
      $price = (float) $p->price;
      $designers[$type][$n] = $n;
      if ($cycle === 'monthly') { $monthly_price[$type . '|' . $n] = $price; }
      $features = array();
      foreach ($services as $s) {
        if (isset($s->slug) && $s->slug === 'active_task_at_a_time') {
          $features[] = array('name' => $n . ' active ' . ($n === 1 ? 'task' : 'tasks') . ' at a time', 'on' => true);
        } else {
          $features[] = array('name' => $s->name, 'on' => (bool) $this->CommonModel->check_package_service($p->id, $s->id));
        }
      }
      $has_intro = ($cycle === 'monthly' && $gets_intro && abs($price - $intro) > 0.001);
      $plans[] = array(
        'id'        => (int) $p->id,
        'name'      => $p->name,
        'type'      => $type,
        'cycle'     => $cycle,
        'designers' => $n,
        'price'     => $price,
        'intro'     => $has_intro,
        'first'     => $has_intro ? $intro : $price,
        'features'  => $features,
      );
    }
    // Yearly saving compared with twelve monthly payments of the same plan size.
    foreach ($plans as $i => $pl) {
      $key = $pl['type'] . '|' . $pl['designers'];
      $plans[$i]['save'] = ($pl['cycle'] === 'annual' && isset($monthly_price[$key])) ? max(0, $monthly_price[$key] * 12 - $pl['price']) : 0;
    }
    foreach ($designers as $t => $list) { $designers[$t] = array_values($list); }

    // Starting point: ?type= / ?billing= / ?designer= when they match a plan, else the first plan.
    $type = $this->input->get('type') === 'shopify' ? 'shopify' : 'application';
    if (!$designers[$type]) { $type = $designers['application'] ? 'application' : 'shopify'; }
    $billing = $this->input->get('billing') === 'annual' ? 'annual' : 'monthly';
    $designer = (int) $this->input->get('designer');
    if (!in_array($designer, $designers['application'], true)) { $designer = $designers['application'] ? $designers['application'][0] : 1; }

    $data['plans'] = $plans;
    $data['designers'] = $designers;
    $data['plan_type'] = $type;
    $data['billing'] = $billing;
    $data['designer'] = $designer;
    $data['intro'] = $intro;
    $data['gets_intro'] = $gets_intro;
    $data['store_setup_fee'] = $this->_store_setup_fee();
    $data['checkout_email'] = !empty($user->email) ? $user->email : '';
    $data['customer_name'] = $customer ? trim($customer->first_name) : '';
    $this->load->view('customer_v2/register_type', $data);
  }

  /** First payment of a monthly plan (system variable monthly_first_payment, $50 when not set). Same as Auth. */
  private function _monthly_first_payment(){
    $value = $this->aauth->get_system_var('monthly_first_payment');
    return (is_numeric($value) && $value > 0) ? (float) $value : 50.0;
  }

  /**
   * The signup offer (first month at the introductory price) is for customers starting their first plan:
   * no plan, not a pay-as-you-go account, and no subscription before.
   */
  private function _gets_first_month_price($customer){
    if (!$customer || !empty($customer->subscribed) || !empty($customer->is_pay_as_you_go_selected)) { return false; }
    return $this->db->where('user_id', (int) $customer->user_id)->count_all_results('subscription') === 0;
  }

  /** A subscription was just paid and Stripe has not confirmed it to us yet (the webhook sets subscribed). */
  private function _plan_is_starting($customer){
    if (!$customer || !empty($customer->subscribed) || empty($customer->stripe_subscription_id)) { return false; }
    try {
      $sub = \Stripe\Subscription::retrieve($customer->stripe_subscription_id);
      return in_array($sub->status, array('active', 'trialing'), true);
    } catch (Exception $e) {
      return false;
    }
  }

  /**
   * Starts a subscription on the package's own Stripe price (same rules as Auth::_start_signup_subscription).
   * $first_month: monthly plans are charged the introductory amount first, then the plan price —
   * more expensive plans through a one-time coupon, cheaper ones through a separate one-time charge
   * for the difference, so the invoice keeps a single line on the package price (the webhook reads it).
   */
  private function _start_plan_subscription($stripe_customer_id, $package, $coupon_code, $first_month){
    $coupon_code = trim((string) $coupon_code);
    $unit_amount = (int) round(((float) $package->price) * 100);
    $currency = 'usd';
    $monthly = ((int) $package->time_period === 1);
    try {
      $price = \Stripe\Price::retrieve($package->price_id);
      if (isset($price->unit_amount)) { $unit_amount = (int) $price->unit_amount; }
      if (!empty($price->currency)) { $currency = strtolower($price->currency); }
      // Monthly vs annual comes from the package (time_period), not the Stripe price's interval.
    } catch (\Exception $e) {
      // Fall back to the package row.
    }

    $discounts = array();
    $setup_fee = 0;
    $intro = (int) round($this->_monthly_first_payment() * 100);
    $amount_off = $unit_amount - $intro;
    if ($first_month && $monthly && $amount_off < 0) {
      $setup_fee = -$amount_off;
    }
    if ($first_month && $monthly && $amount_off > 0) {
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
      'metadata' => array('package_id' => (string) $package->id, 'plan' => $monthly ? 'monthly' : 'annual'),
    );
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
        'metadata'    => array('package_id' => (string) $package->id, 'plan' => 'monthly_first_payment'),
      ));
    }
    try {
      return \Stripe\Subscription::create($params);
    } catch (\Exception $e) {
      if ($setup_charge) {
        try { \Stripe\Refund::create(array('charge' => $setup_charge->id)); } catch (\Exception $ignore) { }
      }
      throw $e;
    }
  }

  public function get_register_type_ajax(){
    // $data['stripe_publishable_key'] = $_POST['stripe_publishable_key'];
   //   $data['email'] = $_POST['email'];
    $customer_details = $this->CustomerModel->get_customer_details();
    if(isset($customer_details->subscribed) && !empty($customer_details->subscribed)){ 
      $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
      $data['subscription'] = $subscription;
    }
    $data['customer_details'] = $customer_details;
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['packages'] = $this->CustomerModel->list_package();
    $data['publishable_key'] = $this->stripe_publishable_key;
    $user_id = $this->aauth->get_user_id();
    $data['user_id'] = $user_id;
    $data['user'] = $this->aauth->get_user($user_id);
    $data['no_of_designer'] = $_POST['no_of_designer'];
    $data['coupon_code'] = $_POST['coupon_code'];
    $data['stripe_secret_key'] = $this->stripe_secret_key;
    $response = $this->load->view('customernew/get_register_type_ajax',$data,TRUE);
    echo $response;
  }

  public function get_upgrade_package_ajax(){
    // $data['stripe_publishable_key'] = $_POST['stripe_publishable_key'];
   //   $data['email'] = $_POST['email'];
    $customer_details = $this->CustomerModel->get_customer_details();
    if(isset($customer_details->subscribed) && !empty($customer_details->subscribed)){ 
      $subscription = $this->CommonModel->get_subscription($customer_details->stripe_subscription_id);
      $data['subscription'] = $subscription;
    }
    $data['customer_details'] = $customer_details;
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['packages'] = $this->CustomerModel->list_package();
    $data['publishable_key'] = $this->stripe_publishable_key;
    $user_id = $this->aauth->get_user_id();
    $data['user_id'] = $user_id;
    $data['user'] = $this->aauth->get_user($user_id);
    $data['no_of_designer'] = $_POST['no_of_designer'];
    $data['coupon_code'] = $_POST['coupon_code'];
    $data['stripe_secret_key'] = $this->stripe_secret_key;
    $response = $this->load->view('customernew/get_upgrade_ajax',$data,TRUE);
    echo $response;
  }

  public function update_register_type(){
    // Pay-as-you-go is no longer offered; this used to switch the account to it.
    $this->session->set_flashdata('error', 1);
    $this->session->set_flashdata('message', 'Pay as you go is no longer available. Please choose a subscription plan.');
    redirect($this->aauth->is_loggedin() ? 'customer/upgrade_package' : 'login');
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $customer = $this->CustomerModel->get_customer_details();
      $customers_data = array(
        'stripe_subscription_id' => "",
        'subscribed' => "",
        'is_pay_as_you_go_selected' => 1
      );
      $update = $this->CommonModel->update_data($customer->id,'customers',$customers_data);
      if($update){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Customer Registered as Pay as You Go!');
        redirect('customer/profile_settings');
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Updated!');
        redirect('customer/profile_settings');
      }
    }
  }

  public function edit_order(){
    $this->check_login();
    // The order id comes from the URL; a posted order_id must be the same order (it used to be trusted on its own).
    $order_id = (int) $this->input->get('id');
    if (!$order_id && $_SERVER['REQUEST_METHOD'] == 'POST') { $order_id = (int) $this->input->post('order_id'); }
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && (int) $this->input->post('order_id') && (int) $this->input->post('order_id') !== $order_id) { show_404(); }
    $order = $this->_owned_order($order_id);
    if (!$order) { show_404(); }
    // Orders can be edited only until a designer is assigned (the same rule as the Edit button).
    if ($order->stage_status !== 'pending_for_assign') {
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message', 'This order can no longer be edited because a designer is already working on it. Add a note instead.');
      redirect('customer/order_details?id=' . $order_id);
    }
    $data['customer_details'] = $this->CustomerModel->get_customer_details();
    $data['order_details'] = $order;
    $data['attachments'] =  $this->CommonModel->get_attachments('order',$order_id);
    // Shopify-package customers only edit the description and attachments (as on the new-order page).
    $data['is_shopify'] = !empty($data['customer_details']->user_id)
      && $this->_category_package_type($this->CustomerModel->check_shopify_order_limit($data['customer_details']->user_id)) === 'shopify';
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $customer_details = $data['customer_details'];
      $is_shopify = $data['is_shopify'];
      $subscribed = !empty($customer_details->subscribed) && $customer_details->subscribed == 1;
      $order_name = (string) $order->order_name;   // the name is not editable
      $sub_category = (int) $this->input->post('sub_category');
      // Pay-as-you-go orders keep their design type (it was locked on the previous page too).
      // Subscribers may switch to another design type of their own package type.
      if (!$subscribed || !$sub_category) { $sub_category = (int) $order->sub_category; }
      if ($sub_category !== (int) $order->sub_category) {
        $sd = $this->CommonModel->get_sub_category_details($sub_category);
        $cat = $sd ? $this->CommonModel->get_category_details($sd->category_id) : null;
        $limit = $this->CustomerModel->check_shopify_order_limit($customer_details->user_id);
        if (!$sd || !$cat || (string) $cat->package_type !== $this->_category_package_type($limit)) {
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message', 'That design type is not available for your account.');
          redirect('customer/edit_order?id=' . $order_id);
        }
      }
      // Required fields (checked in the browser before; now also here).
      $problem = '';
      $chosen = $this->CommonModel->get_sub_category_details($sub_category);
      if ($is_shopify) {
        if (trim(strip_tags((string) $this->input->post('description'))) === '') { $problem = 'Please describe what you need.'; }
      }
      elseif (!array_filter((array) $this->input->post('output_file[]'))) { $problem = 'Choose at least one output file.'; }
      elseif (trim(strip_tags((string) $this->input->post('description'))) === '') { $problem = 'Please describe what you need.'; }
      elseif ($chosen && !empty($chosen->has_sizes) && (trim((string) $this->input->post('width')) === '' || trim((string) $this->input->post('height')) === '' || !in_array($this->input->post('sizes'), array('inches', 'mm', 'feet'), true))) { $problem = 'Enter the width, height and size unit.'; }
      elseif ($subscribed && $chosen && $this->input->post('due_date_by_customer')) {
        $min = date('Y-m-d', strtotime('+' . (int) $chosen->due_days . ' days'));
        if (date('Y-m-d', strtotime($this->input->post('due_date_by_customer'))) < $min) { $problem = 'Pick a due date on or after ' . date('M j, Y', strtotime($min)) . '.'; }
      }
      elseif ($subscribed && !$this->input->post('due_date_by_customer')) { $problem = 'Pick a due date.'; }
      if ($problem) {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', $problem);
        redirect('customer/edit_order?id=' . $order_id);
      }
      $medium = $this->input->post('medium');
      $width = $this->input->post('width');
      $height = $this->input->post('height');
      $sizes = $this->input->post('sizes');
      $style = $this->input->post('style');
      $orientation = $this->input->post('orientation');
      $description = $this->input->post('description');
      $due_date_by_customer = $this->input->post('due_date_by_customer');
      $due_date_by_customer_converted = ($due_date_by_customer) ? date('Y-m-d H:i:s', strtotime($due_date_by_customer)) : '';
      $output_file_list = $this->input->post('output_file[]');
      $output_file = (isset($output_file_list) && !empty($output_file_list)) ? (implode(', ', $output_file_list)) : '';
      $approval_type = $this->input->post('approval_type');
      $approval_email = $this->input->post('approval_email');
      $approval_phone_no = $this->input->post('user_phone');

      $sub_category_details = $this->CommonModel->get_sub_category_details($sub_category);
      $due_date = date('Y-m-d H:i:s', strtotime("+$sub_category_details->due_days days"));
      $category_details = $this->CommonModel->get_category_details($sub_category_details->category_id);

      $update_order_data = array(
        'category' => ((isset($sub_category_details->category_id) && !empty($sub_category_details->category_id)) ? $sub_category_details->category_id : ''),
        'sub_category' => ((isset($sub_category) && !empty($sub_category)) ? $sub_category : ''),
        'due_date' => ((isset($due_date_by_customer) && !empty($due_date_by_customer)) ? $due_date_by_customer_converted : $due_date),//$due_date,
        'medium' => ((isset($medium) && !empty($medium)) ? $medium : ''),
        'width' => ((isset($width) && !empty($width)) ? $width : ''),
        'height' => ((isset($height) && !empty($height)) ? $height : ''),
        'sizes' => ((isset($sizes) && !empty($sizes)) ? $sizes : ''),
        'style' => ((isset($style) && !empty($style)) ? $style : ''),
        'orientation' => ((isset($orientation) && !empty($orientation)) ? $orientation : ''),
        'description' => ((isset($description) && !empty($description)) ? $description : ''),
        'output_file' => ((isset($output_file) && !empty($output_file)) ? $output_file : ''),
        // 'approval_type' => ((isset($approval_type) && !empty($approval_type)) ? $approval_type : ''),
        // 'approval_email' => ((isset($approval_email) && !empty($approval_email)) ? $approval_email : ''),
        // 'approval_phone_no' => ((isset($approval_phone_no) && !empty($approval_phone_no)) ? $approval_phone_no : ''),
      );
      if ($is_shopify) {
        // These fields are not on the Shopify form: keep what the order already has.
        foreach (array('due_date', 'medium', 'width', 'height', 'sizes', 'style', 'orientation', 'output_file') as $keep) {
          $update_order_data[$keep] = (string) $order->$keep;
        }
      }
      $update = $this->CommonModel->update_data($order_id, 'orders', $update_order_data);
      if($update){

        // Saved files the customer kept: only this order's own attachments, with their stored path
        // (the path used to come from the form). Descriptions can be edited.
        $existing = array();
        foreach ((array) $data['attachments'] as $a) { $existing[(int) $a->id] = $a; }
        $delete_attachments = $this->CommonModel->delete_order_attachments($order_id);

        $attachment_ids = (array) $this->input->post('attachment_ids[]');
        $attached_description = (array) $this->input->post('attached_description[]');

        foreach ($attachment_ids as $key => $value) {
          $kept = isset($existing[(int) $value]) ? $existing[(int) $value] : null;
          if (!$kept) { continue; }
          $design_attachment_details = array(
            'user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
            'order_id' => $order_id,
            'order_name' => $order_name,
            'entity_type' => 'order',
            'entity_id ' => $order_id,
            'path' => $kept->path,
            'description' => isset($attached_description[$key]) ? $attached_description[$key] : $kept->description,
            'date_added' => date('Y-m-d H:i:s'),
          );
          if (isset($kept->is_dropbox_uploaded)) { $design_attachment_details['is_dropbox_uploaded'] = $kept->is_dropbox_uploaded; }
          $this->CommonModel->add_data($design_attachment_details,'attachments');
        }


        $attachment_description = (array) $this->input->post('attach_description');

        $this->load->library('upload');
        $files = $_FILES;
        $cpt = (isset($_FILES['attach_file']['name']) && is_array($_FILES['attach_file']['name'])) ? count($_FILES['attach_file']['name']) : 0;

        for ($i = 0; $i < $cpt; ++$i) {
          $j = 0;
          $filename = $_FILES['attach_file']['name'] = $files['attach_file']['name'][$i];
          if (!empty($filename)) {
            $_FILES['attach_file']['type'] = $files['attach_file']['type'][$i];
            $_FILES['attach_file']['tmp_name'] = $files['attach_file']['tmp_name'][$i];
            $_FILES['attach_file']['error'] = $files['attach_file']['error'][$i];
            $_FILES['attach_file']['size'] = $files['attach_file']['size'][$i];
            $config = array(
              'upload_path' => './uploads/orders/designer_designs',
              'upload_url' => base_url().'uploads/orders/designer_designs',
              'allowed_types' => '*',
              'overwrite' => false,
                'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                // 'max_height' => '1024',
                // 'max_width' => '1024',
              );
            if (!is_dir('./uploads/orders/designer_designs')) {
              mkdir('./uploads/orders/designer_designs', 0777, true);
            }
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('attach_file')) {
              $this->session->set_flashdata('error', 1);
              $this->session->set_flashdata('message', $this->upload->display_errors());
              redirect('customer/edit_order?id='.$order_id);
            }
            $upload_name = $this->upload->data();
            $design_attachment_name[] = $upload_name['file_name'];
            $path = 'uploads/orders/designer_designs/'.$upload_name['file_name'];
            $title = ($this->input->post('title'))? $this->input->post('title') : '';

            $file_size = '';
            $file_size = $files['attach_file']['size'][$i];
            $file_size_in_bytes = number_format($file_size / 1048576, 2);
            $extrachar = random_string('alnum', 5);

            $dropbox_path = 'printadors/uploads/orders/designer_designs/'.$extrachar.$upload_name['file_name'];

            if (!empty($path)) {
              $design_attachment_details = array(
                'user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
                'order_id' => $order_id,
                'order_name' => ((isset($order_name) && !empty($order_name)) ? $order_name : ''),
                'entity_type' => 'order',
                'entity_id ' => $order_id,
                'path' => $path,
                'description' => isset($attachment_description[$i]) ? $attachment_description[$i] : '',
                'date_added' => date('Y-m-d H:i:s'),
              );
              $attachment_id = $this->CommonModel->add_data($design_attachment_details,'attachments');

              if($file_size_in_bytes <= 150){
                try {
                    $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$path);
                    if($upload_to_dropbox){
                      $dropbox_data['is_dropbox_uploaded'] = 1;
                      $dropbox_data['path'] = $dropbox_path;
                      $this->CommonModel->update_data($attachment_id,'attachments',$dropbox_data);
                    }
                } catch (\Exception $e) {
                    // Keep the local copy (UserModel, used here before, is not loaded in this controller).
                    $path_data['is_dropbox_uploaded'] = 0;
                    $path_data['path'] = $path;
                    $this->CommonModel->update_data($attachment_id,'attachments',$path_data);
                    $this->session->set_flashdata('error', 1);
                    $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                }

              }

            }
          }elseif (isset($attachment_description[$i]) && trim($attachment_description[$i]) !== ''){
            // A description without a file (kept as before); completely empty rows are skipped.
            $design_attachment_details = array(
              'user_id' => ((isset($customer_details->user_id) && !empty($customer_details->user_id)) ? $customer_details->user_id : ''),
              'order_id' => $order_id,
              'order_name' => $order_name,
              'entity_type' => 'order',
              'entity_id ' => $order_id,
              'description' => $attachment_description[$i],
              'date_added' => date('Y-m-d H:i:s'),
            );
            $this->CommonModel->add_data($design_attachment_details,'attachments');
          }
        }

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Your changes have been saved.');
        redirect('customer/order_details?id=' . $order_id);
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'We could not save your changes. Please try again.');
        redirect('customer/edit_order?id=' . $order_id);
      }
    }
    // New design (assets/customer-v2). Previous design: 'customernew/order/edit_order'.
    $this->_edit_order_v2($data);
  }

  /** Builds the v2 edit-order page (customer_v2/edit_order). */
  private function _edit_order_v2($data){
    $this->load->helper('portal');
    $o = $data['order_details'];
    $customer = $data['customer_details'];
    $subscribed = !empty($customer->subscribed) && $customer->subscribed == 1;

    // Design types: subscribers choose from their package type (as on the new-order page);
    // pay-as-you-go orders keep their current design type.
    $current = $this->CommonModel->get_sub_category_details($o->sub_category);
    $subs = array();
    $groups = array();
    $add = function ($cat, $sub) use (&$subs) {
      $subs[(int) $sub->id] = array(
        'id' => (int) $sub->id, 'name' => (string) $sub->name, 'group' => (string) $cat->name,
        'icon' => !empty($sub->icon) ? base_url() . $sub->icon : '',
        'due_days' => (int) $sub->due_days, 'sizes' => !empty($sub->has_sizes), 'medium' => !empty($sub->has_mediums),
        'style' => !empty($sub->has_style), 'orientation' => !empty($sub->has_orientation),
      );
    };
    if ($subscribed) {
      $limit = $this->CustomerModel->check_shopify_order_limit($customer->user_id);
      $cats = $this->CommonModel->category_list($this->_category_package_type($limit));
      foreach (($cats ? $cats : array()) as $cat) {
        $list = $this->CommonModel->get_sub_category_list_by_category($cat->id);
        if (!$list) { continue; }
        $ids = array();
        foreach ($list as $sub) { $add($cat, $sub); $ids[] = (int) $sub->id; }
        $groups[] = array('name' => (string) $cat->name, 'ids' => $ids);
      }
    }
    if ($current && !isset($subs[(int) $current->id])) {
      $cat = $this->CommonModel->get_category_details($current->category_id);
      $add($cat ? $cat : (object) array('name' => ''), $current);
      array_unshift($groups, array('name' => $cat ? (string) $cat->name : 'Current', 'ids' => array((int) $current->id)));
    }
    $data['subs'] = $subs;
    $data['groups'] = $groups;
    $data['current_sub'] = (int) $o->sub_category;
    $data['subscribed'] = $subscribed;

    $lists = array();
    foreach (array('output_file', 'medium', 'style', 'orientation') as $type) {
      $lists[$type] = array();
      $rows = $this->CommonModel->get_data_list($type);
      foreach (($rows ? $rows : array()) as $r) { $lists[$type][] = array('id' => (string) $r->id, 'name' => (string) $r->name); }
    }
    $data['lists'] = $lists;
    $data['selected_outputs'] = $o->output_file ? array_map('strval', explode(', ', $o->output_file)) : array();

    $files = array();
    foreach ((array) $data['attachments'] as $a) {
      $files[] = array('id' => (int) $a->id, 'file' => pt_file_links($a->path), 'description' => (string) $a->description);
    }
    $data['files'] = $files;
    $data['due'] = !empty($o->due_date) ? date('Y-m-d', strtotime($o->due_date)) : '';
    $data['title'] = 'Edit ' . (!empty($o->order_name) ? $o->order_name : 'order #' . $o->id) . ' | Printadors';
    $this->load->view('customer_v2/edit_order', $data);
  }

  public function messages(){
    $this->check_login();
    $user_id = $this->aauth->get_user_id();
    $read_notes = $this->CommonModel->get_user_order_notes('order',$user_id,1);
    $unread_notes = $this->CommonModel->get_user_order_notes('order',$user_id);
    // New design (assets/customer-v2). Previous design: 'customernew/messages' (needs read_notes / unread_notes).
    $this->load->helper('portal');
    $rows = array();
    $orders = array();
    $people = array();
    foreach (array('Unread' => $unread_notes, 'Read' => $read_notes) as $status => $list) {
      if (!$list) { continue; }
      foreach ($list as $n) {
        $oid = (int) $n->entity_id;
        if ($oid && !array_key_exists($oid, $orders)) { $orders[$oid] = $this->CommonModel->get_order_details($oid); }
        $o = $oid ? $orders[$oid] : null;
        // Only list notes on the customer's own orders (the order page 404s otherwise).
        if (!$o || (int) $o->customer_user_id !== (int) $user_id) { continue; }
        $by = (int) $n->added_by;
        if ($by && !array_key_exists($by, $people)) {
          $u = $this->aauth->get_user($by);
          $people[$by] = $u ? trim($u->fname . ' ' . $u->lname) : '';
        }
        $role = ($n->added_by_entity_type && $n->added_by_entity_type != 'customer') ? $n->added_by_entity_type : '';
        $roles = array('designmanager' => 'Design manager', 'seniordesignmanager' => 'Senior design manager', 'designer' => 'Designer', 'admin' => 'Printadors team');
        $rows[] = array(
          'id'      => (int) $n->id,
          'order'   => $oid,
          'project' => trim((string) $o->order_name) !== '' ? trim((string) $o->order_name) : 'Order #' . $oid,
          'text'    => trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $n->notes, ENT_QUOTES, 'UTF-8')))),
          'from'    => $by ? $people[$by] : '',
          'role'    => $role === '' ? '' : (isset($roles[strtolower($role)]) ? $roles[strtolower($role)] : ucwords($role)),
          'date'    => !empty($n->date_added) ? date('Y-m-d', strtotime($n->date_added)) : '',
          'time'    => !empty($n->date_added) ? date('g:i A', strtotime($n->date_added)) : '',
          'sortkey' => !empty($n->date_added) ? date('Y-m-d H:i:s', strtotime($n->date_added)) : '',
          'status'  => $status,
        );
      }
    }
    $data['notes'] = $rows;
    $data['unread_count'] = count(array_filter($rows, function ($r) { return $r['status'] === 'Unread'; }));
    $data['order_count'] = count(array_unique(array_map(function ($r) { return $r['order']; }, $rows)));
    $this->load->view('customer_v2/notes', $data);
  }

  public function review(){
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $customer_details = $this->CustomerModel->get_customer_details();
      $input = $this->input->post();
      $redirect_url = $this->input->post('redirect_url');
      $order_id = $this->input->post('order_id');
      $question = $this->input->post('question[]');
      $ratings = $this->input->post('rating');
      $comments = $this->input->post('comments');


      // echo "<pre>";
      // print_r($question);
      // print_r($input);
      // echo "</pre>";
      // die();
      $review_data = array(
              'entity_id' => $order_id,
              'entity_type' => 'order',
              'customer_user_id' => $this->aauth->get_user_id(),
              'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
              'ratings' => $ratings,
              'comments' => $comments,
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
            );
      $review_id =  $this->CommonModel->add_data($review_data,' reviews_ratings');
      if($review_id){
        if($question){
          foreach ($question as $key => $value) {
            $answer = $this->input->post('answer'.$key);
            $review_details = array(
                    'review_id' => $review_id,
                    'review_question_id' => ((isset($question[$key]) && !empty($question[$key])) ? $question[$key] : ''),
                    'review_answer_id' => $answer,
                    'date_added' => date('Y-m-d H:i:s'),
                    'added_by' => $this->aauth->get_user_id(),
                  );
            $this->CommonModel->add_data($review_details,' reviews_ratings_details');
          }
        }

        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Review has been submitted Successfully!');
        redirect("customer/order_details?id=$order_id");
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to Review!');
        redirect("customer/order_details?id=$order_id");
      }


    }
  }

  public function reviews_list(){
    $this->check_login();
    $data['reviews'] = $this->CustomerModel->reviews_ratings_list();
    $this->load->view('customernew/reviews',$data);
  }

  public function cancelled_orders(){
    $this->check_login();
    $data['cancelled_orders'] = $this->CustomerModel->get_cancelled_orders();
    // Previous design: 'customernew/order/cancelled_orders'.
    $this->_orders_v2('cancelled', $data);
  }

  /**
   * Shared Orders page (v2 design) for the five order lists.
   * Not routable (leading underscore). $tab: pending|approval|completed|cancelled|drafts
   */
  private function _orders_v2($tab, $data = array()){
    $this->load->helper('portal');
    $nav = pt_nav_data();

    $pending   = $this->CustomerModel->get_pending_order_dashboard();
    $completed = $this->CustomerModel->get_completed_order_dashboard();
    $cancelled = isset($data['cancelled_orders']) ? $data['cancelled_orders'] : ($nav['show_cancelled'] ? $this->CustomerModel->get_cancelled_orders() : false);
    $drafts    = isset($data['draft_orders']) ? $data['draft_orders'] : ($nav['is_subscribed'] ? $this->CommonModel->get_draft_temporary_orders_list() : array());

    $data['tab'] = $tab;
    $data['is_subscribed'] = $nav['is_subscribed'] ? 1 : 0;
    $data['counts'] = array(
      'pending'   => $pending ? count($pending) : 0,
      'approval'  => (int) $nav['approval_count'],
      'completed' => $completed ? count($completed) : 0,
      'cancelled' => $cancelled ? count($cancelled) : 0,
      'drafts'    => $drafts ? count($drafts) : 0,
    );
    $this->load->view('customer_v2/orders', $data);
  }

  public function cancel_order($order_id){
    $this->check_login();
    if (!$this->_owned_order($order_id)) { show_404(); }
    $order_data = array(
      'stage_status' => 'cancelled',
      'cancel_date' => date('Y-m-d H:i:s'),
    );
    $update_order_data = $this->CommonModel->update_data($order_id,'orders',$order_data);

    if($update_order_data){
      $order_history_data = array(
        'order_id'=> $order_id,
        'description' => "Order has been Cancelled and Refunded amount to customer",
        'date_added' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
        'status' => 1,
        'order_status' => "cancelled"
      );
      $this->CommonModel->add_data($order_history_data, 'order_history');

      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Order has been cancelled Successfully!');
      redirect("customer/pending_orders");
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to cancel the order!');
      redirect("customer/pending_orders");
    }
  }

  public function delete_temporary_order_details_data(){
    $this->check_login();
    $temporary_order_details_id = $this->input->post('temporary_order_details_id');
    $owned_row = $temporary_order_details_id ? $this->CommonModel->get_unpaid_order_details_by_id($temporary_order_details_id) : null;
    if (!$owned_row || !$this->_owned_temp_order($owned_row->order_temporary_data_id)) {
      echo json_encode(array('data_id' => $temporary_order_details_id, 'status' => '0'));
      return;
    }
    // echo $temporary_order_details_id;
    $get_temporary_order_details_data = $this->CommonModel->get_order_details_temporary_data_by_id($temporary_order_details_id);

    $get_order_temporary_data = (isset($get_temporary_order_details_data->order_temporary_data_id) && !empty($get_temporary_order_details_data->order_temporary_data_id)) ? $this->CommonModel->get_order_temporary_data($get_temporary_order_details_data->order_temporary_data_id) : '';

    $updated_subtotal = $get_order_temporary_data->sub_total;
    $updated_priority = $get_order_temporary_data->priority_total;
    $updated_grandtotal = $get_order_temporary_data->grand_total;


    if($get_temporary_order_details_data && $get_order_temporary_data){
      $updated_subtotal = (isset($get_temporary_order_details_data->price) && ($get_temporary_order_details_data->price > 0)) ? ($get_order_temporary_data->sub_total - $get_temporary_order_details_data->price) :  $get_order_temporary_data->sub_total;

      $updated_priority = (isset($get_temporary_order_details_data->priority_charge) && ($get_temporary_order_details_data->priority_charge > 0)) ? ($get_order_temporary_data->priority_total - $get_temporary_order_details_data->priority_charge) :  $get_order_temporary_data->priority_total;

      $updated_grandtotal = (isset($get_temporary_order_details_data->total) && ($get_temporary_order_details_data->total > 0)) ? ($get_order_temporary_data->grand_total - $get_temporary_order_details_data->total) :  $get_order_temporary_data->grand_total;

      // $data['sub_total'] = $updated_subtotal;
      // $data['priority_total'] = $updated_priority;
      // $data['grand_total'] = $updated_grandtotal;
      // $this->CommonModel->update_data($get_temporary_order_details_data->order_temporary_data_id,'order_temporary_data',$data);

    }
    // echo '<pre>';
    // print_r($get_temporary_order_details_data);
    // echo '</pre>';
    // echo $get_temporary_order_details_data->order_temporary_data_id.'<br>';
    // echo $get_temporary_order_details_data->price.'<br>';
    // echo $get_temporary_order_details_data->priority_charge.'<br>';
    // echo $get_temporary_order_details_data->total.'<br>';
    // die();

    $deleted = $this->CommonModel->delete_data($temporary_order_details_id,'order_details_temporary_data');
    if($deleted){

      $data['sub_total'] = $updated_subtotal;
      $data['priority_total'] = $updated_priority;
      $data['grand_total'] = $updated_grandtotal;
      $this->CommonModel->update_data($get_temporary_order_details_data->order_temporary_data_id,'order_temporary_data',$data);

      echo json_encode(array('data_id'=>$temporary_order_details_id,'status'=>($deleted)?'1':'0'));
    }
  }

  public function generateRandomString($length) {
    $characters = '0123456789abcdefghijklmnopqrs092u3tuvwxyzaskdhfhf9882323ABCDEFGHIJKLMNksadf9044OPQRSTUVWXYZ';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
      $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
  }

  public function make_customer_as_contractor(){
    $customer_details = $this->CustomerModel->get_customer_details();
    $customer_user_id = $this->aauth->get_user_id();
    $check_customer_as_contractor = $this->Customer_model->check_is_customer_as_contractor($customer_user_id);
    if(isset($check_customer_as_contractor) && !empty($check_customer_as_contractor)){
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'This Customer is already registered as Contractor');
      redirect("customer/pending_orders");
    }else{
      $referral_code = $this->generateRandomString(8);
      $contractor_data = array(
        'customer_id' => ((isset($customer_details->id) && !empty($customer_details->id)) ? $customer_details->id : ''),
        'customer_user_id' => $this->aauth->get_user_id(),
        'referral_code' => $referral_code,
        'added_date' => date('Y-m-d H:i:s'),
        'added_by' => $this->aauth->get_user_id(),
        'status' => 1
      );
      $this->CommonModel->add_data($contractor_data,'contractors');
    }
  }

  public function save_pay_as_you_go_order(){
  	$this->check_login();
    $this->_require_plan();
    // Customers may only submit their own drafts (same guard as save_order).
    if (!$this->_owned_temp_order($this->input->get('id'))) { show_404(); }

    $order_temporary_id = $this->input->get('id');
    $order_temp_id = $order_temporary_id;
    $order_temporary_data = $this->CommonModel->get_order_temporary_data($order_temporary_id);
    $order_details_temporary_data = $this->CommonModel->get_order_details_temporary_data($order_temp_id);
    $customer_details = $this->CustomerModel->get_customer_details();

    $order_temporary_data = array(
      'is_order_submitted' => 1,
      'quote_status' => 'pending',
      'order_type' => 'pay_as_you_go',
    );
    $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);

    $quotation_data = array(
      'temporary_order_id' => $order_temporary_id,
      'date_added' => date('Y-m-d H:i:s'),
      'added_by' => $this->aauth->get_user_id(),
    );
    $quote_id = $this->CommonModel->add_data($quotation_data,'quotation');

  	$pay_as_you_go_order_history_data = array(
	    'order_temporary_data_id' => ((isset($order_temporary_id) && !empty($order_temporary_id)) ? $order_temporary_id : ''),
	    'customer_user_id' => $this->aauth->get_user_id(),
	    'comments' => 'Quotation has been created and admin need to add amount',
	    'date_added' => date('Y-m-d H:i:s'),
	    'added_by' => $this->aauth->get_user_id(),
	    'status' => 1
  	);
  	$this->CommonModel->add_data($pay_as_you_go_order_history_data,'pay_as_you_go_order_history');

    if($update_temp_data){
      $admin_template_id = $this->aauth->get_system_var('new_quote_intimation_mail');
      $admin_attr = array(
        "CUSTOMERNAME"=>$customer_details->first_name .' '. $customer_details->last_name,
        "CUSTOMEREMAIL"=> $email_id,
        "CUSTOMERPHONE" => $phone_no,
        "QUOTEID" => $quote_id,//$order_temporary_id,
        "QUOTENAME" => $order_temporary_data->order_name,
        "DATEADDED" => date('Y-m-d H:i:s'),
        "YEAR" => date('Y')
      );
      $this->aauth->send_transactional_mail($admin_template_id, 'manju@a2zapp.com', $admin_attr);

      $customer_name = ((isset($customer_details->first_name) && !empty($customer_details->first_name)) ? $customer_details->first_name : '');
      $body_message = "Customer $customer_name has placed quotation (#$order_temporary_id).";
      $manju_phone = '+918884023456';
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


      $this->session->set_flashdata('info', 1);
      $this->session->set_flashdata('message',  'Quotation has been created Successfully!');
      redirect("customer/quotation");
    }else{
      $this->session->set_flashdata('error', 1);
      $this->session->set_flashdata('message',  'Failed to cancel the Quotation!');
      redirect("customer/quotation");
    }
  }

  public function pay_as_you_go_preview_order(){
  	$this->check_login();
    // Existing quotations stay viewable and payable; only the customer's own (this page had no check).
    if (!$this->_owned_temp_order($this->input->get('id'))) { show_404(); }
    $order_temporary_id = $this->input->get('id');
    $data['temporary_order_data'] = $this->CommonModel->get_order_temporary_data($order_temporary_id);
  	$this->load->view('customernew/order/pay_as_you_go_preview_order',$data);
  }

  public function quotation(){
    $this->check_login();
    $data['draft_quotes'] = $this->CustomerModel->get_draft_quotes();
    $data['pending_quotes'] = $this->CustomerModel->get_pending_quotes();
    $data['updated_quotes'] = $this->CustomerModel->get_updated_quotes();
    $data['declined_quotes'] = $this->CustomerModel->get_declined_quotes();
    $this->load->view('customernew/order/quotation',$data);
  }

  public function manage_decline_quotation(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_temporary_id = $this->input->post('order_temp_id');
      $decline_reason = $this->input->post('decline_reason');
      $order_temporary_data = array(
        'quote_status' => 'declined',
        'declined_reason' => $decline_reason,
      );
      $update_temp_data = $this->CommonModel->update_data($order_temporary_id,'order_temporary_data',$order_temporary_data);
      if($update_temp_data){
        $this->session->set_flashdata('info', 1);
        $this->session->set_flashdata('message',  'Quotation has been Decline Successfully!');
        redirect("customer/quotation");
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to decline the Quotation!');
        redirect("customer/quotation");
      }
    }
  }

  public function payment_confirmation_order(){
    $data['payment_confirmation_order'] = $this->CommonModel->get_pending_temporary_order_payment_data();
    $this->load->view('customernew/order/payment_confirmation_order',$data);
  }

  public function approve_decline_all_order_design(){
    $this->check_login();
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $this->_approval_post_guard(true);
      $action = $this->input->post('action');

      $order_id = $this->input->post('order_id');
      $orderdesignid = $this->input->post('orderdesignid');
      $order_design_ids = (explode(", ",$orderdesignid));
      $approval_design_id = $this->input->post('approval_design_id');
      $decline_design_description = $this->input->post('decline_design_description');

      $order_design_id = $this->input->post('order_design_id');
      $customer_signature = $this->input->post('customer_signature');

      // $input = $this->input->post();
      // echo '<pre>';
      // print_r($input);
      // echo '</pre>';

      $description = $this->input->post('design_attachment_description');
      $attachment = $this->input->post('design_attachment');

      $approve_design_description = $this->input->post('approve_design_description');

      $order_data = $this->CommonModel->get_order_details($order_id);
      $approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
      // echo '<pre>';
      // print_r($approval_design_details);
      // echo '</pre>';
      // die;
      if(isset($approval_design_details) && isset($approval_design_details->approval_status) && !empty($approval_design_details->approval_status) && ($approval_design_details->approval_status == 'withdraw')){
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', "Failed to Approve / Decline the order design. The order has already been withdrawn.");
        if($this->aauth->is_loggedin()){
          redirect("customer/approveDesign/$order_id/0/$approval_design_id");
        }else{
          redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
        }
      }else{

        if($action == 'approve'){
          // echo "coming here for approve";
          // echo "<br>";
          
          // echo '<pre>';
          // print_r($order_design_ids);
          // echo '</pre>';
          // die();

          foreach ($order_design_ids as $key => $value) {
            $approved_order_data = array(
              'approval_status' =>"Approved",
              'date' => date('Y-m-d H:i:s'),
              'reason' => $approve_design_description,
              'customer_signature' => $customer_signature
            );
            $this->CommonModel->update_data($value,'order_designs',$approved_order_data);
          }

          if($order_id && $approval_design_id){
            $order_update_data = array(
              'approval_status' => "approved",
              'stage_status' => "pending_for_printable_file",
              'date_approved' => date('Y-m-d H:i:s'),
              'is_archived' => NULL
            );
            $this->CommonModel->update_data($order_id,'orders',$order_update_data);

            $approval_design_data = array(
              'approval_status' => "approved",
              'verification_code' => "",
              'date_approved' => date('Y-m-d H:i:s')
            );
            $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);
            $order_history_data = array(
              'order_id'=> $order_id,
              'description' => "Order Design has been Approved and moved to pending for printable file",
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
              'order_status' => "pending_for_printable_file",
            );
            $this->CommonModel->add_data($order_history_data, 'order_history');

            $order_data = $this->CommonModel->get_order_details($order_id);

            //Comment Start 8-9-2023

            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
            $template_id = $this->aauth->get_system_var('design_status_mail');
            $attr = array(
              "DNAME"=> $designer_data->first_name,
              "CNAME" => $order_data->first_name,
              "ORDERNAME" => $order_data->order_name,
              "DSTATUS"=> 'Approved',
              "ORDERID" => $order_id,
              "YEAR" => date('Y')
            );
            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

            $to_mail = $this->aauth->get_system_var('admin_email_id');
            $template_id = $this->aauth->get_system_var('design_status_mail');
            $attr = array(
              "DNAME"=> 'Admin',
              "CNAME" => $order_data->first_name,
              "ORDERNAME" => $order_data->order_name,
              "DSTATUS"=> 'Approved',
              "ORDERID" => $order_id,
              "YEAR" => date('Y')
            );
            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);

            $body_message = "Order ($order_id) designs has got Approved.";
            try{
              if($body_message){
                //comment send email for testing by chethan
                $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
              }
            }

            catch (Exception $e){
              echo $e->getCode();

              if($e->getCode() == '21211'){
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
              }
              else{
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.");
              }
            }
            $this->update_printable_file($order_id,$approval_design_id);
          }

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully approved all order design. We will start to process your order.');

          if($this->aauth->is_loggedin()){
            redirect("customer/approveDesign/$order_id/0/$approval_design_id");
          }else{
            redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
          }
          
        }

        if($action == 'decline'){
          // echo "coming here for decline";
          // echo "<br>";
          
          // echo '<pre>';
          // print_r($order_design_ids);
          // echo '</pre>';
          // die();

          
          if (!empty($_FILES['design_attachment']['name'])) {

            $this->load->library('upload');
            $files = $_FILES;
            $cpt = count($_FILES['design_attachment']['name']);

            for ($i = 0; $i < $cpt; ++$i) {
              $j = 0;
              $filename = $_FILES['design_attachment']['name'] = $files['design_attachment']['name'][$i];
              if (!empty($filename)) {
                $_FILES['design_attachment']['type'] = $files['design_attachment']['type'][$i];
                $_FILES['design_attachment']['tmp_name'] = $files['design_attachment']['tmp_name'][$i];
                $_FILES['design_attachment']['error'] = $files['design_attachment']['error'][$i];
                $_FILES['design_attachment']['size'] = $files['design_attachment']['size'][$i];

                $file_size = '';
                $file_size = $files['design_attachment']['size'][$i];
                $file_size_in_bytes[] = number_format($file_size / 1048576, 2);
                $extrachar = random_string('alnum', 5);

                $config = array(
                  'upload_path' => './uploads/orders/designs',
                  'upload_url' => base_url().'uploads/orders/designs',
                  'allowed_types' => '*',
                  'overwrite' => false,
                    'max_size' =>  $this->aauth->get_system_var('admin_file_size_limit') * 1024 * 1024, // Can be set to particular file size
                    // 'max_height' => '1024',
                    // 'max_width' => '1024',
                  );
                if (!is_dir('./uploads/orders/designs')) {
                  mkdir('./uploads/orders/designs', 0777, true);
                }
                $this->upload->initialize($config);
                if (!$this->upload->do_upload('design_attachment')) {
                  $this->session->set_flashdata('error', 1);
                  $this->session->set_flashdata('message', $this->upload->display_errors());
                  redirect("customer/approveDesign/$order_id/0/$approval_design_id");
                }
                $upload_name = $this->upload->data();
                $design_attachment_name[] = $upload_name['file_name'];
              }
            } // for loop end

            $order_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order') : '';

            foreach ($order_design_ids as $key => $odid) {

              $order_design_update_data = array(
                'type' => "old"
              );
              $this->CommonModel->update_data($odid,'order_designs',$order_design_update_data);

              $order_customer_design_count_data = ($order_id) ? $this->CommonModel->get_order_designs_by_count($order_id,'order_designs') : '';
              $order_customer_design_count= '';
              if($order_customer_design_count_data){
                $order_customer_design_count = (isset($order_customer_design_count_data->design_count) && !empty($order_customer_design_count_data->design_count)) ? ($order_customer_design_count_data->design_count + 1) : 0;
              }

              $order_customer_design_data = ($order_id) ? $this->CommonModel->get_order_designs($order_id,'order_customer_design') : '';
              if($order_customer_design_data){
                foreach ($order_customer_design_data as $key => $order_customer_design) {
                  $order_customer_design_id = $order_customer_design->id;
                  $order_customer_design_update_data = array(
                    'type' => "old",
                    'approval_status' =>"Declined",
                    'date' => date('Y-m-d H:i:s')
                  );
                  $this->CommonModel->update_data($odid,'order_designs',$order_customer_design_update_data);
                }
              }

              if (!empty($design_attachment_name)) {
                foreach ($design_attachment_name as $index => $value) {
                  // $path = 'uploads/orders/designs/'.$value;
                  $dropbox_path = 'printadors/uploads/orders/designs/'.$extrachar.$value;
                  $original_path = 'uploads/orders/designs/'.$value;
                  $title = ($this->input->post('title'))? $this->input->post('title') : '';
                  if (!empty($original_path)) {
                    $design_attachment_details = array(
                      'title' => 'order-'.$order_id,
                      // 'entity_type' => 'order_customer_design',
                      'entity_id ' => $order_id,
                      'declined_path' => $original_path,//$path,
                      // 'declined_description' => $description[$index],
                      'reason' => $decline_design_description,
                      'date' => date('Y-m-d H:i:s'),
                      'approval_status' => 'Declined',
                      'type' => 'new',
                      'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
                      'approval_design_id' => $approval_design_id,
                      'customer_signature' => $customer_signature
                    );
                    $this->CommonModel->update_data($odid,'order_designs',$design_attachment_details);

                    if($file_size_in_bytes[$index] <= 150){
                      try {
                          $upload_to_dropbox = $this->CommonModel->upload_file_to_dropbox($dropbox_path,$original_path);
                          if($upload_to_dropbox){
                            $dropbox_data['is_dropbox_uploaded'] = 1;
                            $dropbox_data['declined_path'] = $dropbox_path;
                            $this->CommonModel->update_data($odid,'order_designs',$dropbox_data);
                          }
                      } catch (FilestackException $e) {
                        $path_data['declined_path'] = $original_path;
                        $this->CommonModel->update_data($odid,'order_designs',$path_data);

                        $this->session->set_flashdata('error', 1);
                        $this->session->set_flashdata('message',  "Failed to upload to dropbox.");
                      }

                    }

                  }
                }
              }else{
                $design_attachment_details = array(
                  'title' => 'order-'.$order_id,
                  'entity_id ' => $order_id,
                  'reason' => $decline_design_description,
                  'date' => date('Y-m-d H:i:s'),
                  'approval_status' => 'Declined',
                  'type' => 'new',
                  'design_count' => ($order_customer_design_count) ? $order_customer_design_count : 0,
                  'approval_design_id' => $approval_design_id,
                  'customer_signature' => $customer_signature
                );
                $this->CommonModel->update_data($odid,'order_designs',$design_attachment_details);
              }

            }
          }

          if($order_id && $approval_design_id){
            foreach ($order_design_ids as $key => $odid) {
              $order_customer_description_data = array(
                'title' => 'order-'.$order_id,
                'entity_type' => 'order_customer_description',
                'entity_id ' => $order_id,
                'description' => $decline_design_description,
                'approval_design_id' => $approval_design_id,
                'order_design_id' => $odid
              );
              $order_customer_description_id = $this->CommonModel->add_data($order_customer_description_data, 'order_customer_description');


              $approved_order_data = array(
                'approval_status' =>"declined",
                'date' => date('Y-m-d H:i:s'),
                'reason' => $decline_design_description,
                'customer_signature' => $customer_signature
              );
              $this->CommonModel->update_data($odid,'order_designs',$approved_order_data);
            }

            $order_update_data = array(
              'approval_status' => "declined",
              'stage_status' => "pending_for_design",
                                  // 'customer_description' => $decline_design_description,
              'date_declined' => date('Y-m-d H:i:s'),
              'is_archived' => NULL
            );
            $this->CommonModel->update_data($order_id,'orders',$order_update_data);

            $approval_design_data = array(
              'approval_status' => "declined",
              'verification_code' => "",
              'date_declined' => date('Y-m-d H:i:s')
            );
            $this->CommonModel->update_data($approval_design_id,'approval_design',$approval_design_data);

            $declined_alert_data = array(
              'show_declined_alert' => 1,
            );
            $this->CommonModel->update_data($order_data->designer_id, 'designers', $declined_alert_data);
                
            $order_history_data = array(
              'order_id'=> $order_id,
              'description' => "Order Design has been Declined and moved to pending for design",
              'date_added' => date('Y-m-d H:i:s'),
              'added_by' => $this->aauth->get_user_id(),
              'status' => 1,
              'order_status' => "pending_for_design",
            );
            // echo '<pre>';
            // print_r($payment_data);
            // echo '</pre>';
            $this->CommonModel->add_data($order_history_data, 'order_history');

            $order_data = $this->CommonModel->get_order_details($order_id);

            //Comment start 8-9-2023

            $designer_data = $this->CommonModel->get_designer_details($order_data->designer_id);
            $template_id = $this->aauth->get_system_var('design_status_mail');
            $attr = array(
              "DNAME"=> $designer_data->first_name,
              "CNAME" => $order_data->first_name,
              "ORDERNAME" => $order_data->order_name,
              "DSTATUS"=> 'Declined',
              "ORDERID" => $order_id,
              "YEAR" => date('Y')
            );
            $this->aauth->send_transactional_mail($template_id, $designer_data->email, $attr);

            $to_mail = $this->aauth->get_system_var('admin_email_id');
            $template_id = $this->aauth->get_system_var('design_status_mail');
            $attr = array(
              "DNAME"=> 'Admin',
              "CNAME" => $order_data->first_name,
              "ORDERNAME" => $order_data->order_name,
              "DSTATUS"=> 'Declined',
              "ORDERID" => $order_id,
              "YEAR" => date('Y')
            );
            $this->aauth->send_transactional_mail($template_id, $to_mail, $attr);
            $body_message = "Order ($order_id) designs has got Declined.";
            try{
              if($body_message){
                //comment send email for testing by chethan
                $send = $this->aauth->send_twilio_sms($designer_data->phone, $body_message);
              }
            }

            catch (Exception $e){
              echo $e->getCode();

              if($e->getCode() == '21211'){
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.The number $phone_no is not a valid phone number.");
              }
              else{
                $this->session->set_flashdata('error', 1);
                $this->session->set_flashdata('message',  "Failed to send a message.");
              }
            }
          }

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'Successfully Declined all order design.');
          if($this->aauth->is_loggedin()){
            redirect("customer/approveDesign/$order_id/0/$approval_design_id");
          }else{
            redirect('approveDesign/'.$order_id.'/0/'.$approval_design_id);
          }
        }
      }
    }
  }

  public function request_additional_file(){
    $this->check_login();
    $customer_details = $this->CustomerModel->get_customer_details();
    if ($_SERVER['REQUEST_METHOD'] != 'POST') { redirect('customer/requested_additional_file'); }
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
      $order_id = $this->input->post('order_id');
      $order_details = $this->_owned_order($order_id);
      if (!$order_details) { show_404(); }
      $order_id = (int) $order_details->id;
      // Only go back to a page on this site (the old code redirected to any posted URL).
      $redirect_url = trim((string) $this->input->post('redirect_url'));
      if ($redirect_url === '' || strpos($redirect_url, base_url()) !== 0 || preg_match('/[\r\n]/', $redirect_url)) {
        $redirect_url = base_url() . 'customer/order_details?id=' . $order_id;
      }
      $message = trim((string) $this->input->post('message'));
      // Same rules the order page shows: completed orders only, a message, one open request at a time.
      $refuse = '';
      if ($order_details->stage_status != 'completed') {
        $refuse = 'You can request an additional final file once the order is completed.';
      } elseif ($message === '') {
        $refuse = 'Please describe the file you need.';
      } elseif ($this->CustomerModel->get_requested_additional_final_file_details($order_id)) {
        $refuse = 'You already have a request open for this order. Your designer will upload the file soon.';
      }
      if ($refuse !== '') {
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message', $refuse);
        redirect($redirect_url);
      }
      $customer_details = $this->CustomerModel->get_customer_details();
      if($order_id){
        $request_additional_file_data = array(
          'order_id' => $order_id,
          'customer_id' => $customer_details->id,
          'customer_user_id' => $this->aauth->get_user_id(),
          'design_manager_user_id' => (isset($order_details->assigned_by) && !empty($order_details->assigned_by)) ? $order_details->assigned_by : '',
          'designer_user_id' => (isset($order_details->designer_user_id) && !empty($order_details->designer_user_id)) ? $order_details->designer_user_id : '',
          'order_name' => (isset($order_details->order_name) && !empty($order_details->order_name)) ? $order_details->order_name : '',
          'message' => $message,
          'status' => 0,
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => $this->aauth->get_user_id()
        );
        $add_data = $this->CommonModel->add_data($request_additional_file_data,'additional_file_request_data');
        if($add_data){

          $order_history_data = array(
            'order_id'=> $order_id,
            'description' => "We have received a request from the customer for an additional final file.",
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => $this->aauth->get_user_id(),
            'status' => 1,
            'order_status' => "pending_for_upload_additional_file",
          );
          $this->CommonModel->add_data($order_history_data, 'order_history');

          $additional_final_file_alert_data = array(
            'show_additional_final_file_alert' => 1,
          );
          if (!empty($order_details->designer_id)) {
            $this->CommonModel->update_data($order_details->designer_id, 'designers', $additional_final_file_alert_data);
          }

          $this->session->set_flashdata('info', 1);
          $this->session->set_flashdata('message',  'The request for an additional final file has been submitted successfully.');
        }else{
          $this->session->set_flashdata('error', 1);
          $this->session->set_flashdata('message',  'Failed to submit the request for the additional final file.');
        }
      }else{
        $this->session->set_flashdata('error', 1);
        $this->session->set_flashdata('message',  'Failed to submit the request for the additional final file.');
      }
      if($redirect_url){
        redirect("$redirect_url");
      }else{
        redirect("customer/completed_orders");
      }
    }
  }

  public function requested_additional_file(){
    $this->check_login();
    $data['requested_final_file_pending_list'] = $this->CustomerModel->get_requested_additional_final_file_list();
    $data['requested_final_file_list'] = $this->CustomerModel->get_requested_additional_final_file_list(1);
    // New design (assets/customer-v2). Previous design: 'customernew/order/requested_additional_final_file'.
    $this->load->helper('portal');
    $user_id = (int) $this->aauth->get_user_id();
    $rows = array();
    $orders = array();
    $files = array();
    foreach (array('Waiting' => $data['requested_final_file_pending_list'], 'Delivered' => $data['requested_final_file_list']) as $status => $list) {
      if (!$list) { continue; }
      foreach ($list as $r) {
        $oid = (int) $r->order_id;
        if ($oid && !array_key_exists($oid, $orders)) { $orders[$oid] = $this->CommonModel->get_order_details($oid); }
        $o = $oid ? $orders[$oid] : null;
        // Only the customer's own, not-deleted orders (the order page 404s otherwise).
        if (!$o || (int) $o->customer_user_id !== $user_id || (int) $o->is_deleted === 1) { continue; }
        if (!array_key_exists($oid, $files)) {
          $files[$oid] = $this->db->select('date_added')->from('additional_final_file')->where('order_id', $oid)
                                  ->order_by('date_added', 'ASC')->get()->result();
        }
        $requested = !empty($r->date_added) ? strtotime($r->date_added) : 0;
        // The designer's upload doesn't record which request it answers: use the first file added after the request.
        $delivered = '';
        if ($status === 'Delivered') {
          $when = !empty($r->date_uploaded) ? strtotime($r->date_uploaded) : 0;
          if (!$when) {
            foreach ($files[$oid] as $f) {
              $t = strtotime($f->date_added);
              if ($t && $t >= $requested) { $when = $t; break; }
            }
          }
          $delivered = $when ? date('Y-m-d', $when) : '';
        }
        $rows[] = array(
          'id'        => (int) $r->id,
          'order'     => $oid,
          'project'   => trim((string) $o->order_name) !== '' ? trim((string) $o->order_name) : 'Order #' . $oid,
          'text'      => trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode((string) $r->message, ENT_QUOTES, 'UTF-8')))),
          'date'      => $requested ? date('Y-m-d', $requested) : '',
          'sortkey'   => $requested ? date('Y-m-d H:i:s', $requested) : '',
          'delivered' => $delivered,
          'files'     => count($files[$oid]),
          'status'    => $status,
        );
      }
    }
    $this->load->view('customer_v2/file_requests', array(
      'requests'       => $rows,
      'waiting_count'  => count(array_filter($rows, function ($r) { return $r['status'] === 'Waiting'; })),
      'delivered_count'=> count(array_filter($rows, function ($r) { return $r['status'] === 'Delivered'; })),
    ));
  }

  public function update_printable_file($order_id, $approval_design_id){
    $this->check_login();
    $order_details = ($order_id) ?  $this->CommonModel->get_order_details($order_id) : '';
    $customer_details = $this->CustomerModel->get_customer_details();
    $approval_design_details = $this->CommonModel->get_approval_design_details($approval_design_id);
    if(isset($approval_design_details) && !empty($approval_design_details) && (($approval_design_details->approval_status == 'approved') || ($approval_design_details->approval_status == 'Approved'))){
      $temp_printable_file = $this->CommonModel->get_temp_printable_final_file($order_id,$approval_design_id);
      if(!empty($temp_printable_file)){
        foreach($temp_printable_file as $tpf){
          $final_file_data = array(
            'order_id' => ((isset($tpf->order_id) && !empty($tpf->order_id)) ? $tpf->order_id : ''),
            'path' => ((isset($tpf->path) && !empty($tpf->path)) ? $tpf->path : ''),
            'description' => ((isset($tpf->description) && !empty($tpf->description)) ? $tpf->description : ''),
            'date_added' => date('Y-m-d H:i:s'),
            'added_by' => ((isset($tpf->added_by) && !empty($tpf->added_by)) ? $tpf->added_by : ''),
            'attachment_link' => ((isset($tpf->attachment_link) && !empty($tpf->attachment_link)) ? $tpf->attachment_link : ''),
            'is_dropbox_uploaded' => ((isset($tpf->is_dropbox_uploaded) && !empty($tpf->is_dropbox_uploaded)) ? $tpf->is_dropbox_uploaded : ''),
          );
          $add_print_design_file_id = $this->CommonModel->add_data($final_file_data,'print_design_file');
        }

        $order_update_data = array(
          'stage_status' => "completed",
          'completed_date' => date('Y-m-d')
        );
        $this->CommonModel->update_data($order_id,'orders',$order_update_data);

        $order_history_data = array(
          'order_id'=> $order_id,
          'description' => "Printable file has been Uploaded",
          'date_added' => date('Y-m-d H:i:s'),
          'added_by' => ($order_details->designer_user_id) ? $order_details->designer_user_id : '',
          'status' => 1,
          'order_status' => "completed",
        );
        $this->CommonModel->add_data($order_history_data, 'order_history');
        // echo '<pre>';
        // print_r($payment_data);
        // echo '</pre>';
        $to = $customer_datails->email_id;
        $template_id = $this->aauth->get_system_var('order_status_mail');
        $admin_mail_id = $this->aauth->get_system_var('admin_email_id');

        $attr = array(
          "CNAME"=> $customer_datails->first_name,
          "ORDERID"=> $order_id,
          "ORDERNAME" => ($order_details->order_name) ? $order_details->order_name : '',
          "DATEADDED" => ($order_details->date_added) ? $order_details->date_added : '',
          "STATUS"=> 'Completed',
          "YEAR" => date('Y')
        );

        $this->aauth->send_transactional_mail($template_id, $to, $attr);
        $this->CommonModel->delete_data_by_column('approval_design_id', $approval_design_id, 'temp_print_design_file');
      }
    }
  }

  public function stripe_data($value='')
  {
    $customer = \Stripe\Customer::retrieve('cus_QPWjP0rJVGBrBx');
    echo "<pre>";
    print_r($customer);
    echo "</pre>";
  }

  public function create_product_page()
  {
      $id = $this->input->get('design_id');
      $entity_type = $this->input->get('entity_type');
      $product_url = $this->input->get('product_url');
      $image_urls = $this->input->get('image_urls');
      $design_name = $this->input->get('design_name');
      $order_id = $this->input->get('oid');
      // print_r($image_urls);
      // die;

      if (empty($id) || empty($entity_type)) {
          show_error('Invalid request.');
      }

      if ($entity_type === 'design') {

          // Get design
          $design = $this->Ready_design_model->get_design_by_id($id);

          // Get images belonging to this design
          // $image_urls = $this->Ready_design_model->get_design_images($id);

      } elseif ($entity_type === 'order') {

          // Get order designs
          $design = $this->Ready_design_model->get_order_designs($id);

          // Get images for those designs
          // $image_urls = $this->Ready_design_model->get_approved_designer_design_file($id);

      } else {
          show_error('Invalid entity type.');
      }

      // Approved design images shown on the form (read from the DB, only for the customer's own order).
      $this->load->helper('portal');
      $preview_images = array();
      if ($entity_type === 'order') {
          $rows = $this->_owned_order($id) ? $this->Ready_design_model->get_approved_designer_design_file((int) $id) : false;
      } else {
          $rows = (!empty($design) && !empty($design->entity_id) && $this->_owned_order($design->entity_id)) ? array($design) : false;
      }
      foreach ($rows ? $rows : array() as $r) {
          $f = pt_file_links($r->path);
          if ($f && $f['is_image'] && $f['view']) {
              $preview_images[] = array('url' => $f['view'], 'name' => $f['name'],
                                        'approved' => strtolower((string) $r->approval_status) === 'approved');
          }
      }

      $data = [
          'entity_type' => $entity_type,
          'design_id'   => $id,
          'design_name' => $design_name,
          'design'      => isset($design) ? $design : null,
          'image_urls'  => $image_urls,
          'product_url' => $product_url,
          'order_id' => $order_id,
          'preview_images' => $preview_images
      ];

      // echo '<pre>';
      // print_r($data);
      // echo '</pre>';
      // die;

      // $this->load->view('customernew/order/shopify_form', $data);
      $this->load->view('customernew/order/shopify_form_new', $data);
  }

}
