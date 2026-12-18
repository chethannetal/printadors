<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Ready_design_model extends CI_Model
{
    private $table = 'order_designs'; //'ready_designs';

    public function get($design_id)
    {
        return $this->db
            ->where('id', $design_id)
            ->get($this->table)
            ->row();
    }

    public function get_approved_designer_design_file($entity_id)
    {
      $this->db->select('*');
      $this->db->from('order_designs');
      $this->db->where('entity_id',$entity_id);
      $this->db->where('is_deleted',0);
      $this->db->group_start();
      $this->db->where('approval_status','Approved','both');
      $this->db->or_where('approval_status','approved','both');
      $this->db->group_end();
      $query = $this->db->get();
      if($query->num_rows() > 0){
        return $query->result();
        echo $this->db->last_query();
        // return $query->row()->path;
      }else{
        return false;
      }
    }

    public function get_design_by_id($design_id){
      return $this->db
            ->where('id', $design_id)
            ->get($this->table)
            ->row();
    }

    public function get_design_images($design_id){
      return $this->db
            ->where('id', $design_id)
            ->get($this->table)
            ->row();
    }

    public function get_order_designs($order_id){
      return $this->db
            ->where('entity_id', $order_id)
            ->get($this->table)
            ->row();
    }
}