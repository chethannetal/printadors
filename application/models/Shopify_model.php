<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Shopify_model extends CI_Model
{
    private $table = 'shopify_connections';

    public function get_connection_by_user($user_id)
    {
        return $this->db
            ->where('user_id', $user_id)
            ->where('status', 1)
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->row();
    }

    public function get_connection($user_id, $shop_domain)
    {
        return $this->db
            ->where('user_id', $user_id)
            ->where('shop_domain', $shop_domain)
            ->where('status', 1)
            ->get($this->table)
            ->row();
    }

    public function save_connection($data)
    {
        $existing = $this->db
            ->where('user_id', $data['user_id'])
            ->where('shop_domain', $data['shop_domain'])
            ->get($this->table)
            ->row();

        if ($existing) {
            $this->db
                ->where('id', $existing->id)
                ->update($this->table, [
                    'access_token' => $data['access_token'],
                    'scope'        => $data['scope'],
                    'updated_at'   => date('Y-m-d H:i:s'),
                    'status'       => 1
                ]);

            return $existing->id;
        }

        $this->db->insert($this->table, [
            'user_id'       => $data['user_id'],
            'shop_domain'   => $data['shop_domain'],
            'access_token'  => $data['access_token'],
            'scope'         => $data['scope'],
            'installed_at'  => date('Y-m-d H:i:s'),
            'status'        => 1
        ]);

        return $this->db->insert_id();
    }

    public function disconnect($user_id, $connection_id)
    {
        return $this->db
            ->where('id', $connection_id)
            ->where('user_id', $user_id)
            ->update($this->table, [
                'status'     => 0,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
    }
}