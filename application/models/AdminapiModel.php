<?php
class AdminapiModel extends CI_Model
{
  	public function __construct()
  	{
      	parent::__construct();
  	}

  	//Customer List
  	public function customers_list($filter){
	    $this->db->select("id, first_name, last_name, email_id, phone_no, DATE_FORMAT(date_added,'%d-%b-%Y') as added_date, status,subscribed,is_pay_as_you_go_selected");
	    $this->conditions_for_customer_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      	$page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      	$page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "desc";
	    if(isset($filter['order_by'])){
	      	$order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      	$order_direction = $filter['order_direction'];
	    }

	    if(isset($filter['subscription'])){
	      	$subscription = $filter['subscription'];
	    }

	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('customers');
	    if(isset($subscription) && ($subscription==1)){
	      	$this->db->where('subscribed',$subscription);
	    }

	    if(isset($subscription) && ($subscription==2)){
	      	$this->db->where('is_pay_as_you_go_selected',1);
	    }

	    if(isset($subscription) && ($subscription==3)){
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

	    $query = $this->db->get();
	    // echo $this->db->last_query();
	    // $users = array();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	        // $cards['card'] = $result;
	        // foreach($result as $value){
	        //   // $value['user'] = $value;
	        //   // $users[] = $value;
	        // }
	      	return $result;
	    } else {
	        return false;
	    }
	}

  	public function conditions_for_customer_list($filter){
    	if (isset($filter['keywords']) && !empty($filter['keywords'])) {
      		$this->db->group_start();
      		foreach ($filter['keywords'] as $keyword) {
        		// $this->db->or_like('b.title', $keyword);
		        // $this->db->or_like('b.specification', $keyword);
		        $this->db->like('first_name', $keyword);
		        $this->db->or_like('last_name', $keyword);
		        $this->db->or_like('email_id', $keyword);
		        $this->db->or_like('phone_no', $keyword);
      		}
      		$this->db->group_end();
    	}

    	if(isset($filter['status'])){
      		$this->db->where('status', $filter['status']);
    	}
  	}

  	public function customers_count($filter){
  		if(isset($filter['subscription'])){
	      	$subscription = $filter['subscription'];
	    }

	    $this->db->select('*');
	    $this->conditions_for_customer_list($filter);
	    $this->db->from('customers');
	    if(isset($subscription) && ($subscription==1)){
	      	$this->db->where('subscribed',$subscription);
	    }

	    if(isset($subscription) && ($subscription==2)){
	      	$this->db->where('is_pay_as_you_go_selected',1);
	    }

	    if(isset($subscription) && ($subscription==3)){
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
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
    	return $rowcount;
  	}

  	public function conditions_for_invoice_list($filter){
	    if (isset($filter['keywords']) && !empty($filter['keywords'])) {
	          $this->db->group_start();
	          foreach ($filter['keywords'] as $keyword) {
	              // $this->db->or_like('b.title', $keyword);
	              // $this->db->or_like('b.specification', $keyword);
	              // $this->db->like('od.order_name', $keyword);
	              $this->db->like('inv.id', $keyword);
	          }
	          $this->db->group_end();
	      }

	    if(isset($filter['status'])){
	      	$this->db->where('status', $filter['status']);
	    }
  	}

  	public function invoices_list($filter){
	    // $user_id = $this->aauth->get_user_id();
	    $this->db->select("inv.id,inv.grand_total,inv.order_id,inv.payment_intent_id,inv.payment_method,DATE_FORMAT(inv.date_added,'%m-%d-%Y') as added_date,cu.first_name,cu.last_name,cu.email_id,cu.phone_no,inv.order_name");
	    $this->conditions_for_invoice_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $invoice_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['invoice_direction'])){
	      $invoice_direction = $filter['invoice_direction'];
	    }
	    $this->db->order_by($order_by, $invoice_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('invoices as inv');
	    $this->db->join('customers as cu', 'cu.id = inv.customer_id', 'left');
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function invoices_count($filter){
	    // $user_id = $this->aauth->get_user_id();
	    $this->db->select('inv.id');
	    $this->conditions_for_invoice_list($filter);
	    $this->db->from('invoices as inv');
	    $this->db->join('customers as cu', 'cu.id = inv.customer_id', 'left');
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function conditions_for_order_list($filter){
	    if (isset($filter['keywords']) && !empty($filter['keywords'])) {
	          $this->db->group_start();
	          foreach ($filter['keywords'] as $keyword) {
	              // $this->db->or_like('b.title', $keyword);
	              // $this->db->or_like('b.specification', $keyword);
	              $this->db->like('od.order_name', $keyword);
	              $this->db->or_like('od.id', $keyword);
	          }
	          $this->db->group_end();
	      }

	    if(isset($filter['status'])){
	      	$this->db->where('status', $filter['status']);
	    }
  	}

  	public function orders_list($filter){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.first_name,od.last_name,od.email_id,od.stage_status,od.approval_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    if(isset($filter['stage_status'])){
	      $stage_status = $filter['stage_status'];
	    }
	    if(isset($filter['approval_status'])){
	      $approval_status = $filter['approval_status'];
	    }
	    if(isset($filter['designer'])){
	      	$designer = $filter['designer'];
	    }
      	if(isset($filter['designer_manager'])){
	      	$designer_manager = $filter['designer_manager'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.stage_status !=','completed');
	    $this->db->where('od.stage_status !=','cancelled');
	    $this->db->where('od.stage_status !=','pending_for_assign');
	    $this->db->where('od.is_deleted',NULL);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }

	    if(isset($approval_status)){
	    	$this->db->where('od.approval_status',$approval_status);
	    }

	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

      if(isset($designer_manager)){
	    	$this->db->where('od.assigned_by',$designer_manager);
	    }

	    $query = $this->db->get();
      // echo $this->db->last_query();die();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }

	    if(isset($filter['approval_status'])){
	      	$approval_status = $filter['approval_status'];
	    }

	    if(isset($filter['designer'])){
	      	$designer = $filter['designer'];
	    }

      	if(isset($filter['designer_manager'])){
	      	$designer_manager = $filter['designer_manager'];
	    }

	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    if(isset($approval_status)){
	    	$this->db->where('od.approval_status',$approval_status);
	    }
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.stage_status !=','completed');
	    $this->db->where('od.stage_status !=','cancelled');
	    $this->db->where('od.stage_status !=','pending_for_assign');
	    $this->db->where('od.is_deleted',NULL);
	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

      if(isset($designer_manager)){
	    	$this->db->where('od.assigned_by',$designer_manager);
	    }

	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function completed_orders_list($filter){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.first_name,od.last_name,od.email_id,od.stage_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    // if(isset($filter['stage_status'])){
	    //   $stage_status = $filter['stage_status'];
	    // }
	    if(isset($filter['designer'])){
	      	$designer = $filter['designer'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->where('od.stage_status','completed');
	    $this->db->where('od.is_deleted',NULL);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }

	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function completed_orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }

	    // if(isset($filter['designer'])){
	    //   	$designer = $filter['designer'];
	    // }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.stage_status','completed');
	    $this->db->where('od.is_deleted',NULL);

	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function pending_for_assign_orders_list($filter){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.first_name,od.last_name,od.email_id,od.stage_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    // if(isset($filter['stage_status'])){
	    //   $stage_status = $filter['stage_status'];
	    // }
	    if(isset($filter['designer'])){
	      	$designer = $filter['designer'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->where('od.stage_status','pending_for_assign');
	    $this->db->where('od.is_deleted',NULL);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }

	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function pending_for_assign_orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }

	    // if(isset($filter['designer'])){
	    //   	$designer = $filter['designer'];
	    // }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.stage_status','pending_for_assign');
	    $this->db->where('od.is_deleted',NULL);

	    if(isset($designer)){
	    	$this->db->where('od.designer_id',$designer);
	    }

	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function customer_orders_list($filter,$customer_id){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.stage_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name,od.approval_link");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }

	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.customer_id',$customer_id);
	    $this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function customer_orders_count($filter, $customer_id){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    // $this->db->join('designers as des', 'od.designer_id = des.id', 'left');
	    $this->db->where('od.customer_id',$customer_id);
	    $this->db->where('od.is_deleted',NULL);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function designer_orders_list($filter,$designer_id){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.first_name,od.last_name,od.email_id,od.stage_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    if(isset($filter['stage_status'])){
	      $stage_status = $filter['stage_status'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.designer_id',$designer_id);
	    $this->db->where('od.is_deleted',NULL);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function designer_orders_count($filter,$designer_id){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.designer_id',$designer_id);
	    $this->db->where('od.is_deleted',NULL);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function designer_manager_orders_list($filter,$designer_manager_id){
	    // $user_id = $this->aauth->get_user_id();
	    $designer_manager_details = $this->designer_manager_details($designer_manager_id);
	    // $designer_information = $this->get_designer_information();
	    $this->db->select("od.id,od.order_name,od.first_name,od.last_name,od.email_id,od.stage_status,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name");
	    $this->conditions_for_order_list($filter);
	    $page_limit = 100;
	    $page_number = 1;
	    if(isset($filter['page_limit'])){
	      $page_limit = $filter['page_limit'];
	    }
	    if(isset($filter['page_number'])){
	      $page_number = $filter['page_number'];
	    }

	    $order_by = "id";
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    if(isset($filter['stage_status'])){
	      $stage_status = $filter['stage_status'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->group_start();
	    $this->db->where('od.assigned_by',$designer_manager_details->user_id);
    	$this->db->or_where('assigned_by',NULL);
    	$this->db->group_end();
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function designer_manager_orders_count($filter,$designer_manager_id){
	    // $user_id = $this->aauth->get_user_id();
	    $designer_manager_details = $this->designer_manager_details($designer_manager_id);
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->group_start();
      	$this->db->where('od.is_archived !=',1);
      	$this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->group_start();
	    $this->db->where('od.assigned_by',$designer_manager_details->user_id);
    	$this->db->or_where('assigned_by',NULL);
    	$this->db->group_end();
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function designer_manager_details($designer_manager_id){
	    $this->db->select('*');
	    $this->db->from('designer_managers');
	    $this->db->where('id',$designer_manager_id);
	    $query = $this->db->get();
	    return $query->row();
	 }


   public function reviews_list($filter){
     // $user_id = $this->aauth->get_user_id();
     $this->db->select("rev.id,rev.entity_id,DATE_FORMAT(rev.date_added,'%m-%d-%Y') as added_date,cu.first_name,cu.last_name,cu.email_id,cu.phone_no,od.order_name,od.id as order_id");
     $this->conditions_for_review_list($filter);
     $page_limit = 100;
     $page_number = 1;
     if(isset($filter['page_limit'])){
       $page_limit = $filter['page_limit'];
     }
     if(isset($filter['page_number'])){
       $page_number = $filter['page_number'];
     }

     $order_by = "id";
     $review_direction = "desc";
     if(isset($filter['order_by'])){
       $order_by = $filter['order_by'];
     }
     if(isset($filter['review_direction'])){
       $review_direction = $filter['review_direction'];
     }
     $this->db->order_by($order_by, $review_direction);
     $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
     $this->db->from('reviews_ratings as rev');
     $this->db->join('customers as cu', 'cu.id = rev.customer_id', 'left');
     $this->db->join('orders as od', 'od.id = rev.entity_id', 'left');
	 $this->db->where('od.is_deleted',NULL);
     $query = $this->db->get();
     if ($query->num_rows() > 0) {
         $result = $query->result_array();
       return $result;
     } else {
         return false;
     }
   }

   public function reviews_count($filter){
     // $user_id = $this->aauth->get_user_id();
     $this->db->select('rev.id');
     $this->conditions_for_review_list($filter);
     $this->db->from('reviews_ratings as rev');
     $this->db->join('customers as cu', 'cu.id = rev.customer_id', 'left');
     $this->db->join('orders as od', 'od.id = rev.entity_id', 'left');
	 $this->db->where('od.is_deleted',NULL);
     $query = $this->db->get();
     // echo $this->db->last_query();die();
     $rowcount = $query->num_rows();
     // echo $rowcount;
     return $rowcount;
   }

   public function conditions_for_review_list($filter){
     if (isset($filter['keywords']) && !empty($filter['keywords'])) {
           $this->db->group_start();
           foreach ($filter['keywords'] as $keyword) {
               $this->db->or_like('od.first_name', $keyword);
               $this->db->or_like('od.last_name', $keyword);
               $this->db->or_like('od.email_id', $keyword);
               $this->db->or_like('od.phone_no', $keyword);
               $this->db->or_like('od.id', $keyword);
               $this->db->like('od.order_name', $keyword);
               $this->db->like('rev.id', $keyword);
           }
           $this->db->group_end();
       }

     if(isset($filter['status'])){
         $this->db->where('status', $filter['status']);
     }
   }

}
