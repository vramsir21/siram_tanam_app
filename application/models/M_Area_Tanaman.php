<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Planting area model with user-scoped plant joins and soft delete. */
class M_Area_Tanaman extends MY_Model
{
    protected $table = 'tb_area_tanaman';
    protected $primaryKey = 'id_area';

    public function get_all_with_tanaman_by_user($userId)
    {
        $this->db->select('tb_area_tanaman.*, tb_tanaman.nama_tanaman');
        $this->db->from($this->table);
        $this->db->join(
            'tb_tanaman',
            'tb_area_tanaman.id_tanaman = tb_tanaman.id_tanaman AND tb_tanaman.deleted_at IS NULL',
            'left'
        );
        $this->db->where('tb_area_tanaman.user_id', (int) $userId);
        $this->db->where('tb_area_tanaman.deleted_at IS NULL', NULL, FALSE);
        $this->db->order_by('tb_area_tanaman.id_area', 'DESC');
        return $this->db->get()->result();
    }
}
