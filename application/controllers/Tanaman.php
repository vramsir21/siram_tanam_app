<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Controller for managing plant master data with user scoping and soft delete. */
class Tanaman extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Tanaman');
    }

    public function index()
    {
        $this->require_authenticated(TRUE);

        $data = $this->build_view_data('Data Tanaman - Smart Siram', 'tanaman');
        if ($this->is_guest_session())
        {
            $data['tanaman'] = array(
                (object) array('id_tanaman' => 1, 'nama_tanaman' => 'Cabai Rawit (Demo)', 'jenis' => 'Sayuran', 'lokasi' => 'Halaman Depan'),
                (object) array('id_tanaman' => 2, 'nama_tanaman' => 'Tomat Cherry (Demo)', 'jenis' => 'Buah', 'lokasi' => 'Greenhouse')
            );
        }
        else
        {
            $data['tanaman'] = $this->M_Tanaman->get_all_by_user($this->current_user_id());
        }

        $this->load->view('tanaman/tanaman', $data);
    }

    public function tambah()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('tanaman');

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('nama_tanaman', 'Nama Tanaman', 'trim|required|min_length[2]|max_length[120]');
            $this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|min_length[2]|max_length[80]');
            $this->form_validation->set_rules('lokasi', 'Lokasi', 'trim|required|min_length[2]|max_length[120]');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('tanaman/tambah');
                return;
            }

            $this->M_Tanaman->insert_for_user(array(
                'nama_tanaman' => $this->input->post('nama_tanaman', TRUE),
                'jenis' => $this->input->post('jenis', TRUE),
                'lokasi' => $this->input->post('lokasi', TRUE)
            ), $this->current_user_id());

            $this->set_flash_success('Tanaman berhasil ditambahkan.');
            redirect('tanaman');
            return;
        }

        $data = $this->build_view_data('Tambah Tanaman - Smart Siram', 'tanaman');
        $data['form_action'] = site_url('tanaman/tambah');
        $data['item'] = NULL;
        $this->load->view('tanaman/form', $data);
    }

    public function edit($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('tanaman');

        $idTanaman = (int) $id;
        $userId = $this->current_user_id();
        $item = $this->M_Tanaman->get_by_id_and_user($idTanaman, $userId);

        if ($item === NULL)
        {
            $this->set_flash_error('Data tanaman tidak ditemukan atau Anda tidak berhak mengaksesnya.');
            redirect('tanaman');
            return;
        }

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('nama_tanaman', 'Nama Tanaman', 'trim|required|min_length[2]|max_length[120]');
            $this->form_validation->set_rules('jenis', 'Jenis', 'trim|required|min_length[2]|max_length[80]');
            $this->form_validation->set_rules('lokasi', 'Lokasi', 'trim|required|min_length[2]|max_length[120]');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('tanaman/edit/' . $idTanaman);
                return;
            }

            $this->M_Tanaman->update_for_user($idTanaman, $userId, array(
                'nama_tanaman' => $this->input->post('nama_tanaman', TRUE),
                'jenis' => $this->input->post('jenis', TRUE),
                'lokasi' => $this->input->post('lokasi', TRUE)
            ));

            $this->set_flash_success('Data tanaman berhasil diperbarui.');
            redirect('tanaman');
            return;
        }

        $data = $this->build_view_data('Edit Tanaman - Smart Siram', 'tanaman');
        $data['form_action'] = site_url('tanaman/edit/' . $idTanaman);
        $data['item'] = $item;
        $this->load->view('tanaman/form', $data);
    }

    public function hapus($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('tanaman');
        $this->require_post('tanaman');

        $idTanaman = (int) $id;
        $userId = $this->current_user_id();

        if ($this->M_Tanaman->get_by_id_and_user($idTanaman, $userId) === NULL)
        {
            $this->set_flash_error('Data tanaman tidak ditemukan atau Anda tidak berhak menghapusnya.');
            redirect('tanaman');
            return;
        }

        $this->M_Tanaman->soft_delete_for_user($idTanaman, $userId);
        $this->set_flash_success('Tanaman berhasil dihapus.');
        redirect('tanaman');
    }
}
