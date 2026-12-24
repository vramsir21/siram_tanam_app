<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Watering schedule model supporting plant/area target resolution and daily summaries. */
class M_Sistem_Waktu extends MY_Model
{
    protected $table = 'tb_sistem_waktu';
    protected $primaryKey = 'id_jadwal';

    public function get_all_with_target_by_user($userId)
    {
        $this->db->select('sw.*, t.nama_tanaman, a.nama_area');
        $this->db->from($this->table . ' sw');
        $this->db->join(
            'tb_tanaman t',
            "sw.golongan = 'tanaman' AND sw.target_id = t.id_tanaman AND t.deleted_at IS NULL",
            'left'
        );
        $this->db->join(
            'tb_area_tanaman a',
            "sw.golongan = 'area' AND sw.target_id = a.id_area AND a.deleted_at IS NULL",
            'left'
        );
        $this->db->where('sw.user_id', (int) $userId);
        $this->db->where('sw.deleted_at IS NULL', NULL, FALSE);
        $this->db->order_by('sw.created_at', 'DESC');
        return $this->db->get()->result();
    }

    public function get_active_schedules_by_user($userId)
    {
        $rows = $this->get_all_with_target_by_user($userId);
        $activeRows = array();
        foreach ($rows as $row)
        {
            if ($row->status === 'aktif')
            {
                $activeRows[] = $row;
            }
        }
        return $activeRows;
    }

    public function get_today_watered_plants_by_user($userId)
    {
        $dayMap = array(
            'Sunday' => 'Minggu',
            'Monday' => 'Senin',
            'Tuesday' => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis',
            'Friday' => 'Jumat',
            'Saturday' => 'Sabtu'
        );

        $englishDay = date('l');
        $indonesianDay = isset($dayMap[$englishDay]) ? $dayMap[$englishDay] : $englishDay;

        $schedules = $this->get_active_schedules_by_user($userId);
        $wateredToday = array();

        foreach ($schedules as $schedule)
        {
            if ($schedule->golongan !== 'tanaman' || empty($schedule->nama_tanaman))
            {
                continue;
            }

            $matchesDay = (
                stripos($schedule->hari, 'Setiap Hari') !== FALSE
                || stripos($schedule->hari, $indonesianDay) !== FALSE
                || stripos($schedule->hari, $englishDay) !== FALSE
            );

            if ($matchesDay)
            {
                $wateredToday[] = (object) array(
                    'nama_tanaman' => $schedule->nama_tanaman,
                    'jam_mulai' => $schedule->jam_mulai
                );
            }
        }

        return $wateredToday;
    }

    public function count_active_by_golongan($userId)
    {
        $counts = array(
            'tanaman' => 0,
            'area' => 0
        );

        $schedules = $this->get_active_schedules_by_user($userId);
        foreach ($schedules as $schedule)
        {
            if ($schedule->golongan === 'tanaman')
            {
                $counts['tanaman']++;
            }
            else if ($schedule->golongan === 'area')
            {
                $counts['area']++;
            }
        }

        return $counts;
    }
}
