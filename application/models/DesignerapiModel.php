<?php
class DesignerapiModel extends CI_Model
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
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->where('od.designer_user_id',$user_id);
	    if(isset($approval_status)){
	    	$this->db->where('od.approval_status',$approval_status);
	    }
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->group_start();
        $this->db->where('od.is_archived !=',1);
        $this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.stage_status !=','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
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
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->where('od.designer_user_id',$user_id);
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
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function declined_orders_list($filter){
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
	    $this->db->where('od.designer_user_id',$user_id);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->group_start();
        $this->db->where('od.is_archived !=',1);
        $this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.stage_status','pending_for_design');
	    $this->db->where('od.approval_status','declined');
	    $this->db->where('od.stage_status !=','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function declined_orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->where('od.designer_user_id',$user_id);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $this->db->group_start();
        $this->db->where('od.is_archived !=',1);
        $this->db->or_where('od.is_archived IS NULL');
        $this->db->group_end();
	    $this->db->where('od.stage_status','pending_for_design');
	    $this->db->where('od.approval_status','declined');
	    $this->db->where('od.stage_status !=','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}

  	public function rush_orders_list($filter){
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
	    $this->db->where('od.designer_user_id',$user_id);
	    $this->db->where('od.is_rush_order',1);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->where('od.stage_status !=','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    $query = $this->db->get();
	    if ($query->num_rows() > 0) {
	        $result = $query->result_array();
	      return $result;
	    } else {
	        return false;
	    }
  	}

  	public function rush_orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    if(isset($filter['stage_status'])){
	      	$stage_status = $filter['stage_status'];
	    }
	    $this->db->select('od.id');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('orders as od');
	    $this->db->where('od.designer_user_id',$user_id);
	    if(isset($stage_status)){
	    	$this->db->where('od.stage_status',$stage_status);
	    }
	    $this->db->where('od.stage_status !=','completed');
	    $this->db->where('od.priority',4);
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
	    $order_direction = "desc";
	    if(isset($filter['order_by'])){
	      $order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      $order_direction = $filter['order_direction'];
	    }
	    // if(isset($filter['stage_status'])){
	    //   $stage_status = $filter['stage_status'];
	    // }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('orders as od');
	    $this->db->where('od.designer_user_id',$user_id);
	    $this->db->where('od.stage_status','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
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
	    $this->db->where('od.designer_user_id',$user_id);
	    $this->db->where('od.stage_status','completed');
	 	$this->db->where('od.is_deleted',NULL);
	    // if(isset($stage_status)){
	    // 	$this->db->where('od.stage_status',$stage_status);
	    // }
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}
}