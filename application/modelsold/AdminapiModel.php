<?php
class AdminapiModel extends CI_Model
{
  	public function __construct()
  	{
      	parent::__construct();
  	}

  	//Customer List
  	public function customers_list($filter){
	    $this->db->select("id, first_name, last_name, email_id, phone_no, DATE_FORMAT(date_added,'%d-%b-%Y') as added_date, status");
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
	    $order_direction = "asc";
	    if(isset($filter['order_by'])){
	      	$order_by = $filter['order_by'];
	    }
	    if(isset($filter['order_direction'])){
	      	$order_direction = $filter['order_direction'];
	    }
	    $this->db->order_by($order_by, $order_direction);
	    $this->db->limit($page_limit, ($page_number - 1) * $page_limit);
	    $this->db->from('customers');
	    // $this->db->join('aauth_users as au', 'au.id = c.user_id', 'left');
	    // $this->db->join('attachments as at', 'at.entity_id = a.id', 'left');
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
	    $this->db->select('*');
	    $this->conditions_for_customer_list($filter);
	    $this->db->from('customers');
	    $query = $this->db->get();
	    // echo $this->db->last_query();die();
	    $rowcount = $query->num_rows();
	    // echo $rowcount;
    	return $rowcount;
  	}

}