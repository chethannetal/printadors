<?php

class DesignermanagerModel extends CI_Model
{
  public function __construct()
  {
      parent::__construct();
  }

  public function get_designermanager_details(){
    $user_id = $this->aauth->get_user_id();
    $this->db->select('*');
    $this->db->from('designer_managers');
    $this->db->where('user_id',$user_id);
    $query = $this->db->get();
    return $query->row();
  }
}