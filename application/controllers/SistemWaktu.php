<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Controller for watering schedule management with ownership checks and soft delete. */
class SistemWaktu extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Sistem_Waktu');
        $this->load->model('M_Tanaman');
        $this->load->model('M_Area_Tanaman');
    }

    public function index()
    {
        $this->require_authenticated(TRUE);

        $data = $this->build_view_data('Sistem Waktu - Smart Siram', 'sistem_waktu');
        if ($this->is_guest_session())
        {
            $data['jadwal'] = array(
                (object) array(
                    'id_jadwal' => 1,
                    'golongan' => 'tanaman',
                    'target_id' => 1,
                    'nama_tanaman' => 'Cabai Rawit (Demo)',
                    'nama_area' => NULL,
                    'hari' => 'Setiap Hari',
                    'jam_mulai' => '06:30:00',
                    'jam_selesai' => '06:45:00',
                    'mode' => 'otomatis',
                    'status' => 'aktif'
                )
            );
            $data['tanaman'] = array();
            $data['area'] = array();
        }
        else
        {
            $userId = $this->current_user_id();
            $data['jadwal'] = $this->M_Sistem_Waktu->get_all_with_target_by_user($userId);
            $data['tanaman'] = $this->M_Tanaman->get_all_by_user($userId);
            $data['area'] = $this->M_Area_Tanaman->get_all_with_tanaman_by_user($userId);
        }

        $this->load->view('sistem_waktu/sistem_waktu', $data);
    }

    public function tambah()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('sistem-waktu');
        $this->require_post('sistem-waktu');

        $this->form_validation->set_rules('golongan', 'Golongan', 'trim|required|in_list[tanaman,area]');
        $this->form_validation->set_rules('target_id', 'Target', 'trim|required|is_natural_no_zero');
        $this->form_validation->set_rules('jam_mulai', 'Jam Mulai', 'trim|required');
        $this->form_validation->set_rules('jam_selesai', 'Jam Selesai', 'trim|required');
        $this->form_validation->set_rules('hari', 'Hari', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('mode', 'Mode', 'trim|required|in_list[otomatis,manual]');
        $this->form_validation->set_rules('status', 'Status', 'trim|required|in_list[aktif,nonaktif]');

        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error(validation_errors(' ', ' '));
            redirect('sistem-waktu');
            return;
        }

        $userId = $this->current_user_id();
        $golongan = $this->input->post('golongan', TRUE);
        $targetId = (int) $this->input->post('target_id', TRUE);

        if (!$this->target_belongs_to_user($golongan, $targetId, $userId))
        {
            $this->set_flash_error('Target jadwal tidak valid atau bukan milik Anda.');
            redirect('sistem-waktu');
            return;
        }

        $this->M_Sistem_Waktu->insert_for_user(array(
            'golongan' => $golongan,
            'target_id' => $targetId,
            'jam_mulai' => $this->input->post('jam_mulai', TRUE),
            'jam_selesai' => $this->input->post('jam_selesai', TRUE),
            'hari' => $this->input->post('hari', TRUE),
            'mode' => $this->input->post('mode', TRUE),
            'status' => $this->input->post('status', TRUE)
        ), $userId);

        $this->set_flash_success('Jadwal berhasil ditambahkan.');
        redirect('sistem-waktu');
    }

    public function edit($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('sistem-waktu');

        $idJadwal = (int) $id;
        $userId = $this->current_user_id();
        $item = $this->M_Sistem_Waktu->get_by_id_and_user($idJadwal, $userId);

        if ($item === NULL)
        {
            $this->set_flash_error('Jadwal tidak ditemukan atau Anda tidak berhak mengaksesnya.');
            redirect('sistem-waktu');
            return;
        }

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('mode', 'Mode', 'trim|required|in_list[otomatis,manual]');
            $this->form_validation->set_rules('status', 'Status', 'trim|required|in_list[aktif,nonaktif]');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('sistemwaktu/edit/' . $idJadwal);
                return;
            }

            $updateData = array(
                'mode' => $this->input->post('mode', TRUE),
                'status' => $this->input->post('status', TRUE)
            );

            $jamMulai = $this->input->post('jam_mulai', TRUE);
            $jamSelesai = $this->input->post('jam_selesai', TRUE);
            $hari = $this->input->post('hari', TRUE);
            if (!empty($jamMulai) && !empty($jamSelesai) && !empty($hari))
            {
                $updateData['jam_mulai'] = $jamMulai;
                $updateData['jam_selesai'] = $jamSelesai;
                $updateData['hari'] = $hari;
            }

            $this->M_Sistem_Waktu->update_for_user($idJadwal, $userId, $updateData);
            $this->set_flash_success('Jadwal berhasil diperbarui.');
            redirect('sistem-waktu');
            return;
        }

        $data = $this->build_view_data('Edit Jadwal - Smart Siram', 'sistem_waktu');
        $data['item'] = $item;
        $this->load->view('sistem_waktu/form', $data);
    }

    public function hapus($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('sistem-waktu');
        $this->require_post('sistem-waktu');

        $idJadwal = (int) $id;
        $userId = $this->current_user_id();

        if ($this->M_Sistem_Waktu->get_by_id_and_user($idJadwal, $userId) === NULL)
        {
            $this->set_flash_error('Jadwal tidak ditemukan atau Anda tidak berhak menghapusnya.');
            redirect('sistem-waktu');
            return;
        }

        $this->M_Sistem_Waktu->soft_delete_for_user($idJadwal, $userId);
        $this->set_flash_success('Jadwal berhasil dihapus.');
        redirect('sistem-waktu');
    }

    private function target_belongs_to_user($golongan, $targetId, $userId)
    {
        if ($golongan === 'tanaman')
        {
            return ($this->M_Tanaman->get_by_id_and_user($targetId, $userId) !== NULL);
        }

        if ($golongan === 'area')
        {
            return ($this->M_Area_Tanaman->get_by_id_and_user($targetId, $userId) !== NULL);
        }

        return FALSE;
    }
}
