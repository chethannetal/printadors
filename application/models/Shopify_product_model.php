<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Shopify_product_model extends CI_Model
{
    private $table = 'ready_design_shopify_products';

    public function get_by_design_and_connection(
        $user_id,
        $design_id,
        $connection_id
    ) {
        return $this->db
            ->where('user_id', $user_id)
            ->where('design_id', $design_id)
            ->where('shopify_connection_id', $connection_id)
            ->get($this->table)
            ->row();
    }

    public function insert_product($data)
    {
        $this->db->insert($this->table, $data);

        return $this->db->insert_id();
    }

    public function update_product($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update($this->table, $data);
    }
}