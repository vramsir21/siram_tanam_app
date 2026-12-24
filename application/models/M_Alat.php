<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Device management model with user scoping and transactional active-device switching. */
class M_Alat extends MY_Model
{
    protected $table = 'tb_alat';
    protected $primaryKey = 'id_alat';

    public function count_active_by_user($userId)
    {
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        return (int) $this->db->count_all_results($this->table);
    }

    public function get_active_device_by_user($userId)
    {
        $this->db->where('user_id', (int) $userId);
        $this->db->where('status', 'aktif');
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        $this->db->order_by('id_alat', 'ASC');
        return $this->db->get($this->table)->row();
    }

    public function update_device_status($idAlat, $userId, $status)
    {
        $device = $this->get_by_id_and_user($idAlat, $userId);
        if ($device === NULL)
        {
            return FALSE;
        }

        $now = date('Y-m-d H:i:s');
        $this->db->trans_start();

        if ($status === 'aktif')
        {
            $this->db->where('user_id', (int) $userId);
            $this->db->where('deleted_at IS NULL', NULL, FALSE);
            $this->db->update($this->table, array(
                'status' => 'nonaktif',
                'updated_at' => $now,
                'updated_by' => (int) $userId
            ));
        }

        $this->db->where('id_alat', (int) $idAlat);
        $this->db->where('user_id', (int) $userId);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        $this->db->update($this->table, array(
            'status' => $status,
            'updated_at' => $now,
            'updated_by' => (int) $userId
        ));

        $this->db->trans_complete();
        return $this->db->trans_status();
    }
}
