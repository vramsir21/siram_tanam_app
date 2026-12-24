<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Main application controller for local guest entry, dashboard, and device controls. */
class SmartSiram extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Alat');
        $this->load->model('M_Sistem_Waktu');
    }

    public function akun_lokal()
    {
        $data = array(
            'page_title' => 'Akun Lokal - Smart Siram',
            'active_menu' => 'akun_lokal',
            'is_guest' => $this->is_guest_session(),
            'is_login' => $this->is_logged_in(),
            'display_name' => (string) ($this->session->userdata('nama') ?: 'Tamu'),
            'sisa_detik' => NULL
        );
        $this->load->view('akun_lokal/akun_lokal', $data);
    }

    public function dashboard()
    {
        $this->require_authenticated(TRUE);

        $data = $this->build_view_data('Dashboard - Smart Siram', 'dashboard');

        if ($this->is_guest_session())
        {
            $data['alat'] = array(
                (object) array('id_alat' => 1, 'nama_alat' => 'Pompa Demo Taman', 'kode_alat' => 'DEMO-01', 'status' => 'aktif')
            );
            $data['alat_aktif'] = $data['alat'][0];
            $data['total_alat'] = 1;
            $data['tanaman_diseram'] = array(
                (object) array('nama_tanaman' => 'Cabai Rawit (Demo)', 'jam_mulai' => '06:30:00')
            );
            $data['jadwal'] = array(
                (object) array('hari' => 'Setiap Hari', 'jam_mulai' => '06:30:00', 'jam_selesai' => '06:45:00', 'mode' => 'otomatis', 'status' => 'aktif')
            );
            $data['chart_counts'] = array('tanaman' => 1, 'area' => 1);
        }
        else
        {
            $userId = $this->current_user_id();
            $data['alat'] = $this->M_Alat->get_all_by_user($userId);
            $data['alat_aktif'] = $this->M_Alat->get_active_device_by_user($userId);
            $data['total_alat'] = $this->M_Alat->count_active_by_user($userId);
            $data['tanaman_diseram'] = $this->M_Sistem_Waktu->get_today_watered_plants_by_user($userId);
            $data['jadwal'] = $this->M_Sistem_Waktu->get_active_schedules_by_user($userId);
            $data['chart_counts'] = $this->M_Sistem_Waktu->count_active_by_golongan($userId);
        }

        $this->load->view('dashboard/dashboard', $data);
    }

    public function tambah_alat()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('dashboard');
        $this->require_post('dashboard');

        $userId = $this->current_user_id();
        if ($this->M_Alat->count_active_by_user($userId) >= 3)
        {
            $this->set_flash_error('Maksimal 3 alat aktif per akun.');
            redirect('dashboard');
            return;
        }

        $this->form_validation->set_rules('nama_alat', 'Nama Alat', 'trim|required|min_length[2]|max_length[100]');
        $this->form_validation->set_rules('kode_alat', 'Kode Alat', 'trim|required|min_length[2]|max_length[50]');

        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error(validation_errors(' ', ' '));
            redirect('dashboard');
            return;
        }

        $this->M_Alat->insert_for_user(array(
            'nama_alat' => $this->input->post('nama_alat', TRUE),
            'kode_alat' => $this->input->post('kode_alat', TRUE),
            'status' => 'nonaktif'
        ), $userId);

        $this->set_flash_success('Alat berhasil ditambahkan.');
        redirect('dashboard');
    }

    public function update_status()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('dashboard');
        $this->require_post('dashboard');

        $this->form_validation->set_rules('id_alat', 'Alat', 'trim|required|is_natural_no_zero');
        $this->form_validation->set_rules('status', 'Status', 'trim|required|in_list[aktif,nonaktif]');

        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error('Input alat atau status tidak valid.');
            redirect('dashboard');
            return;
        }

        $idAlat = (int) $this->input->post('id_alat', TRUE);
        $status = $this->input->post('status', TRUE);
        $userId = $this->current_user_id();

        $updated = $this->M_Alat->update_device_status($idAlat, $userId, $status);
        if (!$updated)
        {
            $this->set_flash_error('Alat tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('dashboard');
            return;
        }

        $this->set_flash_success('Status alat berhasil diperbarui.');
        redirect('dashboard');
    }

    public function hapus_alat()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('dashboard');
        $this->require_post('dashboard');

        $this->form_validation->set_rules('id_alat', 'Alat', 'trim|required|is_natural_no_zero');
        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error('ID alat tidak valid.');
            redirect('dashboard');
            return;
        }

        $idAlat = (int) $this->input->post('id_alat', TRUE);
        $userId = $this->current_user_id();

        if ($this->M_Alat->get_by_id_and_user($idAlat, $userId) === NULL)
        {
            $this->set_flash_error('Alat tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('dashboard');
            return;
        }

        $this->M_Alat->soft_delete_for_user($idAlat, $userId);
        $this->set_flash_success('Alat berhasil dihapus.');
        redirect('dashboard');
    }
}
