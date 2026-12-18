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
	              $this->db->like('cu.first_name', $keyword);
	              $this->db->or_like('cu.last_name', $keyword);
	              $this->db->or_like('cu.email_id', $keyword);
	              $this->db->or_like('cu.phone_no', $keyword);
	              $this->db->or_like('pro.project_name', $keyword);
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
	    $this->db->select("pro.*,DATE_FORMAT(pro.date_added,'%d-%b-%Y') as date_add,cu.first_name,cu.last_name,cu.email_id,des.first_name as fname,des.last_name as lname");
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
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('projects as pro');
	    $this->db->join('customers as cu', 'cu.user_id = pro.user_id', 'left');
	    $this->db->join('designers as des', 'pro.designer_id = des.id', 'left');
	    $this->db->where('pro.user_id',$user_id);
	    // $this->db->where('pro.stage_status','pending_for_design');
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

  	public function orders_count($filter){
	    $user_id = $this->aauth->get_user_id();
	    // $designer_information = $this->get_designer_information();
	    $this->db->select('*');
	    $this->conditions_for_order_list($filter);
	    $this->db->from('projects as pro');
	    $this->db->join('customers as cu', 'cu.user_id = pro.user_id', 'left');
	    $this->db->join('designers as des', 'pro.designer_id = des.id', 'left');
	    $this->db->where('pro.user_id',$user_id);
	    // $this->db->where('pro.stage_status','pending_for_design');
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
	    return $rowcount;
  	}
}