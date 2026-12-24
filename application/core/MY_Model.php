<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Base model providing user-scoped CRUD, audit trail, and soft delete operations. */
class MY_Model extends CI_Model
{
    protected $table = '';
    protected $primaryKey = 'id';

    public function __construct()
    {
        parent::__construct();
    }

    public function get_all_by_user($userId)
    {
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        $this->db->order_by($this->primaryKey, 'DESC');
        return $this->db->get($this->table)->result();
    }

    public function get_by_id_and_user($id, $userId)
    {
        $this->db->where($this->primaryKey, (int) $id);
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        return $this->db->get($this->table)->row();
    }

    public function insert_for_user(array $data, $userId)
    {
        $payload = $data;
        $payload['user_id'] = (int) $userId;
        $payload['created_at'] = date('Y-m-d H:i:s');
        $payload['created_by'] = (int) $userId;
        return $this->db->insert($this->table, $payload);
    }

    public function update_for_user($id, $userId, array $data)
    {
        $payload = $data;
        $payload['updated_at'] = date('Y-m-d H:i:s');
        $payload['updated_by'] = (int) $userId;

        $this->db->where($this->primaryKey, (int) $id);
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        return $this->db->update($this->table, $payload);
    }

    public function soft_delete_for_user($id, $userId)
    {
        $payload = array(
            'deleted_at' => date('Y-m-d H:i:s'),
            'deleted_by' => (int) $userId
        );

        $this->db->where($this->primaryKey, (int) $id);
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        return $this->db->update($this->table, $payload);
    }
}
