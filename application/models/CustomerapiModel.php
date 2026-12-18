<?php
class CustomerapiModel extends CI_Model
{
  	public function __construct()
  	{
      	parent::__construct();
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
	    $this->db->select("od.id,od.order_name,od.stage_status,od.is_rush_order,DATE_FORMAT(od.date_added,'%m-%d-%Y') as added_date,DATE_FORMAT(od.due_date,'%m-%d-%Y') as due_date,od.designer_name,od.approval_link");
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
	    $this->db->where('od.customer_user_id',$user_id);
	    $this->db->where('od.stage_status !=','completed');
	    $this->db->where('od.stage_status !=','cancelled');
	 	$this->db->where('od.is_deleted',NULL);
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
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    // $this->db->join('designers as des', 'od.designer_id = des.id', 'left');
	    $this->db->where('od.customer_user_id',$user_id);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->where('od.stage_status !=','completed');
	    $this->db->where('od.stage_status !=','cancelled');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

    public function pending_for_approval_orders_list($filter){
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

	    // if(isset($filter['stage_status'])){
	    //   	$stage_status = $filter['stage_status'];
	    // }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.customer_user_id',$user_id);
	    $this->db->where('od.stage_status','pending_for_approval');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function pending_for_approval_orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    // if(isset($filter['stage_status'])){
	    //   	$stage_status = $filter['stage_status'];
	    // }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    // $this->db->join('designers as des', 'od.designer_id = des.id', 'left');
	    $this->db->where('od.customer_user_id',$user_id);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.stage_status','pending_for_approval');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function completed_orders_list($filter){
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
	    $order_direction = "desc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }

	    // if(isset($filter['stage_status'])){
	    //   	$stage_status = $filter['stage_status'];
	    // }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.customer_user_id',$user_id);
	    $this->db->where('od.stage_status','completed');
	 	$this->db->where('od.is_deleted',NULL);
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
	    // if(isset($filter['stage_status'])){
	    //   	$stage_status = $filter['stage_status'];
	    // }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    // $this->db->join('designers as des', 'od.designer_id = des.id', 'left');
	    $this->db->where('od.customer_user_id',$user_id);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->where('od.stage_status','completed');
	 	$this->db->where('od.is_deleted',NULL);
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
	              $this->db->or_like('inv.order_name', $keyword);
	              $this->db->or_like('inv.order_id', $keyword);
	          }
	          $this->db->group_end();
	      }

	    if(isset($filter['status'])){
	      	$this->db->where('status', $filter['status']);
	    }
  	}

  	public function invoices_list($filter){
	    $user_id = $this->aauth->get_user_id();
	    $this->db->select("inv.order_name,inv.id,inv.grand_total,inv.order_id,inv.payment_intent_id,inv.payment_method,DATE_FORMAT(inv.date_added,'%m-%d-%Y') as added_date");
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
	    $invoice_direction = "DESC";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['invoice_direction'])){
	      $invoice_direction = $filter['invoice_direction'];
	    }
	    $this->db->order_by($order_by, $invoice_direction);
	    $this->db->group_by("inv.id");
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('invoices as inv');
     	// $this->db->join('orders as od', 'od.invoice_id = inv.id', 'left');
	    $this->db->where('inv.customer_user_id',$user_id);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function invoices_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    $this->db->select('inv.id');
	    $this->conditions_for_invoice_list($filter);
	    $this->db->from('invoices as inv');
     	// $this->db->join('orders as od', 'od.invoice_id = inv.id', 'left');
	    $this->db->where('inv.customer_user_id',$user_id);
	    $this->db->group_by("inv.id");
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}
}
