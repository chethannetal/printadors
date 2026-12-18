<?php

class CommonModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function get_dropbox_access_token(){

        $url = "https://printafill.com/api/dropboxtoken";
        // $url = "http://a2zapp.com/api/customers/token";

        //  Initiate curl
        $ch = curl_init();

        // Disable SSL verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        // Will return the response, if false it print the response
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        // Set the url
        curl_setopt($ch, CURLOPT_URL,$url);

        // Execute
        $result=curl_exec($ch);
        $data = json_decode($result, true);
        // print_r($data);
        // die();

        // Closing
        curl_close($ch);

        if(isset($data['access_token']) && !empty($data['access_token'])){
            return $data['access_token'];
        }
        else{
            return false;
            // $this->aauth->set_system_var('dropbox_access_token', 'test token1');
        }

      
  }

  public function create_shared_link($path=FALSE){
    // echo '/'.$path; die();
    // $token = "sl.BIPxoF1Z_ILCuinJZsbaleoCJi43eMkE9__3DTq-WAlQGskZNq9qpxB7f8a7BPpTIoMjoKU8pSBpF_nWM_5HUuId3PQnaNCJYrsDoYHpPZCGBwjFNOSasqDAmwpqtNvV_1eVLI1bZML0";
    // $token = "sl.BIZnVgcR55tEQKldohdKeNzx-L1todQe5XX-y3vRMjIzbjRKCv3oMse_bTY38gl8mHHlq5s2p6o6R_jSJtmBQagoWAKGzft0gp7WnkAyzWHQXaNPHs5vtS98xIAKo2Fy4_b_dpA4iVZx";
    $stored_token = $this->aauth->get_system_var('dropbox_access_token');
    $token = ($stored_token) ? $stored_token : "sl.BKYwypr-c7umxk0mF-oE1h_s6zosIH-kk_5eYdbr3rNT6We6OQYDoUwYZWYCX3LGy79kQUFrCWRgIzc9iW0ptTvPbZ0qaCtnQHIiVXXyvfjiH4TNr20M8RJY2Qm7Lnx5h67npc7M15Mt";
    if($path){
      $in_filepath = '/'.$path;
    }else{
      $in_filepath = '/uploads/orders/designs/Koala2.jpg';
    }
    $curl = curl_init();
    curl_setopt_array($curl, [
        CURLOPT_URL => 'https://api.dropboxapi.com/2/sharing/create_shared_link',
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS => '{"path": "' . $in_filepath . '"}',
        CURLOPT_HTTPHEADER => [
            'Content: application/json',
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ]
    ]);

    $response = curl_exec($curl);
    $data = json_decode($response, true);

    curl_close($curl);

    if(isset($data['url'])){
      $file_url = $data['url'];
      // $furl = strtok($file_url, '?');
      $furl = $this->strip_param_from_url($file_url,'dl');
      // $download_url = $furl.'dl=1';
      // $view_url = $furl.'raw=1';
      $download_url = $furl.'&dl=1';
      $view_url = $furl.'&raw=1';
        // echo "download url = $download_url <br> view url = $view_url <br>";
      // $view_url = $fu
      $result['status'] = 1;
      $result['download_url'] = $download_url;
      $result['view_url'] = $view_url;
    }else{
      $result['status'] = 0;
    }

    // echo "<pre>";
    // print_r($data);
    // print_r($result);
    // echo "<pre>";
    return $result;
  }

  function strip_param_from_url( $url, $param ) {
    $base_url = strtok($url, '?');              // Get the base url
    $parsed_url = parse_url($url);              // Parse it 
    $query = $parsed_url['query'];              // Get the query string
    parse_str( $query, $parameters );           // Convert Parameters into array
    unset( $parameters[$param] );               // Delete the one you want
    $new_query = http_build_query($parameters); // Rebuilt query string
    return $base_url.'?'.$new_query;            // Finally url is ready
  }

  public function upload_file_to_dropbox($path=FALSE,$original_path){
    // $path = 'uploads/caps_new_upload.jpg';
    if($path && $original_path){
      // echo "<br> original_path = $original_path, path = $path";die();
      $fp = fopen($original_path, 'rb');
      $size = filesize($original_path);
      // echo "size : $size";
      // die();

      $stored_token = $this->aauth->get_system_var('dropbox_access_token');
      $token = ($stored_token) ? $stored_token : "sl.BKYwypr-c7umxk0mF-oE1h_s6zosIH-kk_5eYdbr3rNT6We6OQYDoUwYZWYCX3LGy79kQUFrCWRgIzc9iW0ptTvPbZ0qaCtnQHIiVXXyvfjiH4TNr20M8RJY2Qm7Lnx5h67npc7M15Mt";


      $cheaders = array('Authorization: Bearer '.$token,
                        'Content-Type: application/octet-stream',
                        'Dropbox-API-Arg: {"path":"/'.$path.'", "mode":"add"}');

      $ch = curl_init('https://content.dropboxapi.com/2/files/upload');
      curl_setopt($ch, CURLOPT_HTTPHEADER, $cheaders);
      curl_setopt($ch, CURLOPT_PUT, true);
      curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
      curl_setopt($ch, CURLOPT_INFILE, $fp);
      curl_setopt($ch, CURLOPT_INFILESIZE, $size);
      curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
      $response = curl_exec($ch);
      $data = json_decode($response, true);

      // echo $response;
      // echo "<pre>";
      // // print_r($cheaders);
      // print_r($data);
      // die();
      if(isset($data['name']) && !empty($data['name'])){
          // $this->aauth->set_system_var('dropbox_refresh_token', $data['access_token']);
          // echo "uploaded successfully";
          // unlink("uploads/test/caps_new_upload.jpg");
          unlink("$original_path");
          return true;
      }else{
          // echo "failed to upload";
        return false;
      }
      // echo "</pre>";
      curl_close($ch);
      fclose($fp);
    }
        
  }

  

  public function add_data($data, $table){
  	if ($this->db->insert($table, $data)) {
      	return $this->db->insert_id();
  	}
  	return false;
  }

  public function update_data($data_id,$table,$data){
  	$update = $this->db->where('id', $data_id);
  	$update = $this->db->update($table, $data);
  	if ($update) {
      	return true;
  	}
  	return false;
  }

  public function update_data_by_column_and_id($column,$column_value,$table,$data){
    $update = $this->db->where($column, $column_value);
    $update = $this->db->update($table, $data);
    if ($update) {
      return true;
    }
    return false;
  }

  public function delete_data($id,$table){
    $delete = $this->db->where('id', $id);
    $delete = $this->db->delete($table);
    if($delete){
      return true;
    }
    return false;
  }

  public function delete_data_by_column($column,$id,$table){
    $delete = $this->db->where($column, $id);
    $delete = $this->db->delete($table);
    if($delete){
      return true;
    }
    return false;
  }

  public function get_aauth_user_data_by_mail($email){
    $this->db->select('*');
    $this->db->from('aauth_users');
    $this->db->where('email', $email);
    $query = $this->db->get();
    $get_user = $query->row();
    return $get_user;
  }

  public function get_data_list($type){
    $this->db->select('*');
    $this->db->from('data_list');
    $this->db->where('type', $type);
    $this->db->where('status', 1);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_data_name($slug){
    $this->db->select('name');
    $this->db->from('data_list');
    $this->db->where('slug', $slug);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row()->name;
    }else{
      return false;
    }
  }

  public function get_data_name_by_id($id){
    $this->db->select('name');
    $this->db->from('data_list');
    $this->db->where('id', $id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row()->name;
    }else{
      return false;
    }
  }

  public function fetch_country(){
    $this->db->select('*');
    // if(!empty($filters['search_param'])){
    //   $this->db->like('location',$filters['search_param'],'both');
    // }
    $this->db->from('location');
    $this->db->where('type','country');
    $this->db->where('parent','0');
    $query = $this->db->get();
    return $query->result();
	}
	public function fetch_state($filters = false){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
    	$this->db->group_start();
    	$this->db->like('location',$filters['search_param'],'both');
    	$this->db->or_like('location_code',$filters['search_param'],'both');
    	$this->db->group_end();
    }
    $this->db->from('location');
    $this->db->where('type','State');
    if(!empty($filters['parent_id'])){
    	$this->db->where('parent',$filters['parent_id']);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
	}

	public function fetch_city($filters = false){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
      	$this->db->like('location',$filters['search_param'],'both');
    }
    if(!empty($filters['parent_id'])){
      	$this->db->where('parent',$filters['parent_id']);
    }
    $this->db->from('location');
    $this->db->where('type','city');
    $query = $this->db->get();
    return $query->result();
	}

  public function ban($data_id,$table,$data){
    $update = $this->db->where('id', $data_id);
    $update = $this->db->update($table, $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function unban($data_id,$table,$data){
    $update = $this->db->where('id', $data_id);
    $update = $this->db->update($table, $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function get_location_name($slug_name) {
    $this->db->select('location');
    $this->db->from('location');
    $this->db->where('slug', $slug_name);
    $location = $this->db->get();
    $location_name = $location->row();
    if (!empty($location_name)) {
        $name = $location_name->location;
        return $name;
    } else {
        return false;
    }
  }

  public function get_subscription($stripe_sub_id){
    $this->db->select('*');
    $this->db->from('subscription');
    $this->db->where('stripe_subscription_id',$stripe_sub_id);
    $this->db->where('status','active');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_package_details($id){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_address($entity_id, $entity_type){
    $this->db->select('*');
    $this->db->from('addresses');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_credit_card_details($entity_id,$entity_type){
    $this->db->select('*');
    $this->db->from('credit_card');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->result();
  }

  public function list_package_by_time_priod($time_period){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period', $time_period);
    $query = $this->db->get();
    return $query->result();
  }

  public function list_package_by_time_priod_and_designer($time_period,$no_of_designer){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period', $time_period);
    $this->db->where('no_of_designer', $no_of_designer);
    $query = $this->db->get();
    return $query->result();
  }

  public function list_services(){
    $this->db->select('*');
    $this->db->from('services');
    $this->db->where('show_frontend',1);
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

  public function fetch_category(){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
      $this->db->like('name',$filters['search_param'],'both');
    }
    $this->db->from('pcategory');
    $this->db->where('status',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function fetch_sub_category($filters = false){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
      $this->db->group_start();
      $this->db->like('name',$filters['search_param'],'both');
      $this->db->group_end();
    }
    $this->db->from('psub_category');
    if(!empty($filters['category_id'])){
      $this->db->where('category_id',$filters['category_id']);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
  }

  public function fetch_medium(){
    $this->db->select('*');
    if(!empty($filters['search_param'])){
      $this->db->like('name',$filters['search_param'],'both');
    }
    $this->db->from('data_list');
    $this->db->where('type','medium');
    $this->db->where('status',1);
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

  public function get_sub_category_details($id){
    $this->db->select('*');
    $this->db->from('psub_category');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_attachments($entity_type,$entity_id){
    $this->db->select('*');
    $this->db->from('attachments');
    $this->db->where('entity_type',$entity_type);
    $this->db->where('entity_id',$entity_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_order_details($order_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('id', $order_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_designer_details($id){
    $this->db->select('*');
    $this->db->from('designers');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_customer_details_by_user_id($id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('user_id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_order_designs($entity_id,$entity_type,$type=FALSE){
    $this->db->select('*');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    if($type){
      $this->db->where('type',$type);
    }
    $this->db->from('order_designs');
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_order_designs_by_count($entity_id,$entity_type){
    $this->db->select('*');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $this->db->order_by('design_count','DESC');
    $this->db->from('order_designs');
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designer_design_file($entity_id){
    $this->db->select('*');
    $this->db->from('order_designs');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('is_deleted',0);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_order_approval_design_data($id){
    $this->db->select('*');
    $this->db->where('id',$id);
    $this->db->from('approval_design');
    $query = $this->db->get();
    return $query->row();
  }

  public function get_order_designs_by_approval_design_id($approval_design_id,$entity_type){
    $this->db->select('*');
    $this->db->where('approval_design_id',$approval_design_id);
    $this->db->where('entity_type',$entity_type);
    $this->db->where('is_deleted',0);
    $this->db->from('order_designs');
    $query = $this->db->get();
    // echo $this->db->last_query();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_notification_settings_data($stage){
    $this->db->select('*');
    $this->db->from('notification_settings');
    $this->db->where('stage', $stage);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_notification_setup_data($notification_settings_id,$store_id=FALSE){
    $this->db->select('*');
    $this->db->from('store_notification_setup');
    $this->db->where('notification_settings_id', $notification_settings_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_order_designs_by_status($approval_design_id,$entity_type){
    $this->db->select('*');
    $this->db->where('approval_design_id',$approval_design_id);
    $this->db->where('entity_type',$entity_type);
    $this->db->where('is_deleted',0);
    $this->db->group_start();
    $this->db->or_where('approval_status','Pending');
    $this->db->or_where('approval_status', 'pending');
    $this->db->group_end();
    $this->db->from('order_designs');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die();
    if($query->num_rows() > 0){
      return $query->result();
      // die();
      // return $query->row()->path;
    }else{
      return false;
    }
  }

  public function get_printable_file($entity_id){
    $this->db->select('*');
    $this->db->from('print_design_file');
    $this->db->where('order_id',$entity_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_order_temporary_data($id){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('id',$id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_order_details_temporary_data($id){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $this->db->where('order_temporary_data_id',$id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_order_temporary_attachment($id){
    $this->db->select('*');
    $this->db->from('order_temporary_attachment');
    $this->db->where('order_id',$id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_invoice_details($inv_id){
    $this->db->select('*');
    $this->db->from('invoices');
    $this->db->where('id', $inv_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_order_details_by_invoice($inv_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('invoice_id', $inv_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function order_history($order_id){
    $this->db->select('*');
    $this->db->from('order_history');
    $this->db->where('order_id', $order_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_notes($entity_id,$entity_type=FALSE,$assign_to = False){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notes');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $this->db->group_start();
    if($assign_to){
      $this->db->where('assign_to',$assign_to);
    }
    $this->db->or_where('added_by',$user_id);
    $this->db->group_end();
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
  }

  public function get_display_notes($entity_id,$entity_type=FALSE,$assign_to = False){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notes');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    if($assign_to){
      $this->db->where('assign_to',$assign_to);
    }
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
  }

  public function get_customer_contacts($entity_id,$entity_type){
    $this->db->select('*');
    $this->db->from('contacts');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('entity_type',$entity_type);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_package_by_price_id($price_id){
    $this->db->select('*');
    $this->db->where('price_id',$price_id);
    $this->db->from('package');
    $query = $this->db->get();
    return  $query->row();
  }

  public function get_userid_through_subscription_email($stipe_customer_mail){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('stripe_customer_email', $stipe_customer_mail);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_subscription_by_user_id($user_id){
    $this->db->select('*');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 'active');
    $this->db->from('subscription');
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    }
    return  false;
  }

  public function update_subscription($subscription, $user_id, $subscription_id){
    $this->db->where('id', $subscription_id);
    $this->db->where('user_id', $user_id);
    $update = $this->db->update('subscription', $subscription);
    // log_message('debug', $this->db->last_query());
    return $update;
  }

  public function list_package_details_user($user_id){
    $this->db->select('*');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 'active');
    $this->db->from('subscription');
    $query = $this->db->get();
    $result_id = $query->row();
    // $package_name= $result_id->package;
    // $package_details= $this->get_package_name($package_name);
    return $result_id;
  }

  public function get_package_details_by_package_name($package_id){
    $this->db->select('*');
    $this->db->where('id', $package_id);
    $this->db->where('status', 'active');
    $this->db->from('package');
    $query = $this->db->get();
    $result_id = $query->row();
    return $result_id;
  }

  public function get_all_package_requested_to_status_zero($user_id){
    $this->db->select('*');
    $this->db->from('package_change_request');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 0);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    }
    return  false;
  }

  public function update_change_package_request($change_request, $user_id){
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 0);
    $update = $this->db->update('package_change_request', $change_request);
    if ($update) {
        return true;
    }
    return false;
  }

  public function get_userid_through_subscription($stipe_subscription_id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('stripe_subscription_id', $stipe_subscription_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_user_old_package_details($user_id)
  {
    $query = $this->db->query("select p.* from package as p,package_change_request as pcr where pcr.user_id = '".$user_id."' and p.id = pcr.from_package order by pcr.id DESC");
    $old_package = $query->row();
    if(!empty($old_package)) {
        return $old_package;
    }
    return  false;
    // return $query->row();
  }

  public function get_package_requested_to($user_id){
    $this->db->select('*');
    $this->db->from('package_change_request');
    $this->db->where('user_id', $user_id);
    $this->db->where('status', 0);
    $query = $this->db->get();
    if ($query->num_rows() > 0) {
        return $query->row();
    }
    return  false;
    // return $query->row();
  }

  public function get_designer_work_file($entity_id){
    $this->db->select('*');
    $this->db->from('designer_work_file');
    $this->db->where('entity_id',$entity_id);
    $this->db->where('is_deleted',0);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_min_price_from_package(){
    $this->db->select('min(price) as price');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period',1);
    $query = $this->db->get();
    return $query->row();
  }

  public function delete_order_attachments($order_id){
    $delete = $this->db->where('entity_id', $order_id);
    $delete = $this->db->where('entity_type', 'order');
    $delete = $this->db->delete('attachments');
    if($delete){
      return true;
    }
    return false;
  }

  public function delete_temporary_order_attachments($order_id){
    $delete = $this->db->where('entity_id', $order_id);
    $delete = $this->db->where('entity_type', 'order');
    $delete = $this->db->delete('order_temporary_attachment');
    if($delete){
      return true;
    }
    return false;
  }

  public function get_unpaid_temporary_orders_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    // $this->db->where('is_order_submitted', 1);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_draft_temporary_orders_list(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    // $this->db->where('is_order_submitted ', NULL);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_unpaid_temporary_orders_data(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('customer_user_id', $user_id);
    $this->db->order_by('id','DESC');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_unpaid_orders(){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_unpaid_order_data($id){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return  $query->row();
  }

  public function get_unpaid_order_details($order_temp_id){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $this->db->where('order_temporary_data_id',$order_temp_id);
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_order_temporary_attachments($entity_type,$entity_id){
    $this->db->select('*');
    $this->db->from('order_temporary_attachment');
    $this->db->where('entity_type',$entity_type);
    $this->db->where('entity_id',$entity_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_unpaid_order_details_by_id($id){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return  $query->row();
  }

  public function category_list($package_type = false){
    $this->db->select('*');
    $this->db->from('pcategory');
    $this->db->where('status',1);
    if($package_type){
      $this->db->where('package_type',$package_type);
    }
    $query = $this->db->get();
    return $query->result();
  }

  public function get_sub_category_list_by_category($category_id){
    $this->db->select('*');
    $this->db->from('psub_category');
    $this->db->where('category_id',$category_id);
    $this->db->where('status',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function check_sub_category_temporary_data($ord_temp_id,$sub_id){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $this->db->where('order_temporary_data_id',$ord_temp_id);
    $this->db->where('sub_category',$sub_id);
    $query = $this->db->get();
    return  $query->row();
  }

  public function delete_temporary_order_details_by_sub_category($temp_order_id,$sub_cat_id){
    $delete = $this->db->where('order_temporary_data_id', $temp_order_id);
    $delete = $this->db->where('sub_category', $sub_cat_id);
    $delete = $this->db->delete('order_details_temporary_data');
    if($delete){
      return true;
    }
    return false;
  }

  public function check_sub_category_in_order_data($ord_id,$sub_id){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('id',$ord_id);
    $this->db->where('sub_category',$sub_id);
    $query = $this->db->get();
    return  $query->row();
  }

  public function get_contractor_by_referral_code($referral_code){
    $users_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('contractors');
    $this->db->where('referral_code',$referral_code);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_referrals_by_id($id){
    // $users_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('referrals');
    $this->db->where('id',$id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_user_order_notes($entity_type,$assign_to,$read=false){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('notes');
    $this->db->where('entity_type',$entity_type);
    $this->db->where('assign_to',$assign_to);
    if($read){
      $this->db->where('is_read',$read);
    }else{
      // $this->db->where('is_read !=',1);
      $this->db->where('is_read IS NULL');
    }
    $this->db->order_by('id','DESC');
    if($read){
      $this->db->limit(50);
    }
    $query = $this->db->get();
    // echo $this->db->last_query();
    // die;
    return $query->result();
  }

  public function update_comments_read($order_id,$data){
    $user_id = $this->aauth->get_user_id();
    $this->db->where('entity_type', 'order');
    $this->db->where('entity_id', $order_id);
    $this->db->where('assign_to', $user_id);
    $update = $this->db->update('notes', $data);
    if ($update) {
      return true;
    }
    return false;
  }

  public function get_review_questions(){
    $this->db->select('*');
    $this->db->from('review_questions');
    $this->db->where('status',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_review_question_answers($question_id){
    $this->db->select('*');
    $this->db->from('review_answers');
    $this->db->where('question_id',$question_id);
    $this->db->where('status',1);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_order_review_by_customer($customer_user_id,$order_id){
    $this->db->select('*');
    $this->db->from('reviews_ratings');
    $this->db->where('entity_id',$order_id);
    $this->db->where('entity_type','order');
    $this->db->where('customer_user_id',$customer_user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_order_review_details_by_id($review_id){
    $this->db->select('*');
    $this->db->from('reviews_ratings_details');
    $this->db->where('review_id',$review_id);
    $query = $this->db->get();
    return $query->result();
  }

  public function get_review_question_by_id($id){
    $this->db->select('*');
    $this->db->from('review_questions');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_review_question_answer_by_id($id){
    $this->db->select('*');
    $this->db->from('review_answers');
    $this->db->where('id',$id);
    $query = $this->db->get();
    return $query->row();
  }

  public function update_credit_card($entity_id,$entity_type,$data)
  {
    $update = $this->db->where('entity_id', $entity_id);
    $update = $this->db->where('entity_type', $entity_type);
    $update = $this->db->update('credit_card', $data);
    if ($update) {
        return true;
    }
    return false;
  }

  public function get_customer_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function update_assign_to_notes($order_id,$data){
    $update = $this->db->where('entity_id', $order_id);
    $update = $this->db->where('entity_type', 'order');
    $update = $this->db->update('notes', $data);
    if ($update) {
      return true;
    }
    return false;
  }

  public function get_order_id_name($order_id){
    $this->db->select('id,order_name');
    $this->db->from('orders');
    $this->db->where('id', $order_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_pending_rush_order_payment(){
    $this->db->select('*');
    $this->db->from('orders');
    $this->db->where('rush_order_payment_status', 'pending');
    $this->db->or_where('rush_order_payment_status', 'processing');
    $query = $this->db->get();
    return $query->result();
  }

  public function get_pending_temporary_order_payment_data(){
    $this->db->select('*');
    $this->db->from('order_temporary_data');
    $this->db->where('payment_status', 'pending');
    $this->db->or_where('payment_status', 'processing');
    $query = $this->db->get();
    return  $query->result();
  }

  public function get_order_details_temporary_data_by_id($id){
    $this->db->select('*');
    $this->db->from('order_details_temporary_data');
    $this->db->where('id',$id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_designermanager_details_by_user_id($user_id){
    $this->db->select('*');
    $this->db->from('designer_managers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }

  public function check_coupon($coupon_code){
    $this->db->select('*');
    $this->db->from('coupon');
    $this->db->where('coupon_code',$coupon_code);
    $this->db->where('status',1);
    $query = $this->db->get();
    return $query->row();
  }

  public function get_coupon_by_coupon_code($coupon_code){
    $this->db->select('*');
    $this->db->from('coupon');
    $this->db->where('coupon_code',$coupon_code);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->row();
    }else{
      return false;
    }
  }

  public function get_approval_design_details($id){
    $this->db->select('*');
    $this->db->from('approval_design');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return  $query->row();
  }

  public function get_additional_printable_file($entity_id){
    $this->db->select('*');
    $this->db->from('additional_final_file');
    $this->db->where('order_id',$entity_id);
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_temp_printable_file($order_id){
    $this->db->select('tpdf.*');
    $this->db->from('temp_print_design_file as tpdf');
    $this->db->join('approval_design as ad','tpdf.approval_design_id = ad.id');
    $this->db->where('tpdf.order_id',$order_id);
    $this->db->where('ad.approval_status','pending');
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_temp_printable_final_file($order_id, $approval_design_id = false){
    $this->db->select('*');
    $this->db->from('temp_print_design_file');
    $this->db->where('order_id',$order_id);
    if($approval_design_id){
      $this->db->where('approval_design_id',$approval_design_id);
    }
    $query = $this->db->get();
    if($query->num_rows() > 0){
      return $query->result();
    }else{
      return false;
    }
  }

  public function get_customer_details_by_id($id){
    $this->db->select('*');
    $this->db->from('customers');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->row();
  }
  public function fix_url($url) {
    if (substr($url, 0, 7) == 'http://') { return $url; }
    if (substr($url, 0, 8) == 'https://') { return $url; }
    return 'http://'. $url;
  } 

  public function update_customer_credit_card($customer_id,$data){
    $update = $this->db->where('entity_type', 'customer');
    $update = $this->db->where('entity_id', $customer_id);
    $update = $this->db->update('credit_card', $data);
    if ($update) {
      return true;
    }
    return false;
  }

  public function list_shopify_package_by_time_priod($time_period,$no_of_designer){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period', $time_period);
    $this->db->where('package_type', 'shopify');
    $query = $this->db->get();
    return $query->result();
  }

  public function list_subscription_package_by_time_priod_and_designer($time_period,$no_of_designer){
    $this->db->select('*');
    $this->db->from('package');
    $this->db->where('status','active');
    $this->db->where('time_period', $time_period);
    $this->db->where('no_of_designer', $no_of_designer);
    $this->db->where('package_type', 'subscription');
    $query = $this->db->get();
    return $query->result();
  }
  
}
