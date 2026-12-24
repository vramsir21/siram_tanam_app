<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Controller for managing planting areas with ownership validation and soft delete. */
class AreaTanaman extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_Area_Tanaman');
        $this->load->model('M_Tanaman');
    }

    public function index()
    {
        $this->require_authenticated(TRUE);

        $data = $this->build_view_data('Area Tanaman - Smart Siram', 'area_tanaman');
        if ($this->is_guest_session())
        {
            $data['area'] = array(
                (object) array('id_area' => 1, 'nama_area' => 'Bedengan Demo', 'nama_tanaman' => 'Cabai Rawit (Demo)')
            );
            $data['tanaman'] = array();
        }
        else
        {
            $userId = $this->current_user_id();
            $data['area'] = $this->M_Area_Tanaman->get_all_with_tanaman_by_user($userId);
            $data['tanaman'] = $this->M_Tanaman->get_all_by_user($userId);
        }

        $this->load->view('area_tanaman/area_tanaman', $data);
    }

    public function tambah()
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('area_tanaman');
        $this->require_post('area_tanaman');

        $this->form_validation->set_rules('nama_area', 'Nama Area', 'trim|required|min_length[2]|max_length[120]');
        $this->form_validation->set_rules('id_tanaman', 'Tanaman', 'trim|required|is_natural_no_zero');

        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error(validation_errors(' ', ' '));
            redirect('area_tanaman');
            return;
        }

        $userId = $this->current_user_id();
        $idTanaman = (int) $this->input->post('id_tanaman', TRUE);
        if ($this->M_Tanaman->get_by_id_and_user($idTanaman, $userId) === NULL)
        {
            $this->set_flash_error('Tanaman tidak ditemukan atau Anda tidak memiliki akses.');
            redirect('area_tanaman');
            return;
        }

        $this->M_Area_Tanaman->insert_for_user(array(
            'nama_area' => $this->input->post('nama_area', TRUE),
            'id_tanaman' => $idTanaman
        ), $userId);

        $this->set_flash_success('Area tanaman berhasil ditambahkan.');
        redirect('area_tanaman');
    }

    public function edit($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('area_tanaman');

        $idArea = (int) $id;
        $userId = $this->current_user_id();
        $item = $this->M_Area_Tanaman->get_by_id_and_user($idArea, $userId);

        if ($item === NULL)
        {
            $this->set_flash_error('Area tanaman tidak ditemukan atau Anda tidak berhak mengaksesnya.');
            redirect('area_tanaman');
            return;
        }

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('nama_area', 'Nama Area', 'trim|required|min_length[2]|max_length[120]');
            $this->form_validation->set_rules('id_tanaman', 'Tanaman', 'trim|required|is_natural_no_zero');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('areatanaman/edit/' . $idArea);
                return;
            }

            $idTanaman = (int) $this->input->post('id_tanaman', TRUE);
            if ($this->M_Tanaman->get_by_id_and_user($idTanaman, $userId) === NULL)
            {
                $this->set_flash_error('Tanaman tidak valid.');
                redirect('areatanaman/edit/' . $idArea);
                return;
            }

            $this->M_Area_Tanaman->update_for_user($idArea, $userId, array(
                'nama_area' => $this->input->post('nama_area', TRUE),
                'id_tanaman' => $idTanaman
            ));

            $this->set_flash_success('Area tanaman berhasil diperbarui.');
            redirect('area_tanaman');
            return;
        }

        $data = $this->build_view_data('Edit Area Tanaman - Smart Siram', 'area_tanaman');
        $data['item'] = $item;
        $data['tanaman'] = $this->M_Tanaman->get_all_by_user($userId);
        $this->load->view('area_tanaman/form', $data);
    }

    public function hapus($id = NULL)
    {
        $this->require_authenticated(TRUE);
        $this->require_registered_user('area_tanaman');
        $this->require_post('area_tanaman');

        $idArea = (int) $id;
        $userId = $this->current_user_id();

        if ($this->M_Area_Tanaman->get_by_id_and_user($idArea, $userId) === NULL)
        {
            $this->set_flash_error('Area tanaman tidak ditemukan atau Anda tidak berhak menghapusnya.');
            redirect('area_tanaman');
            return;
        }

        $this->M_Area_Tanaman->soft_delete_for_user($idArea, $userId);
        $this->set_flash_success('Area tanaman berhasil dihapus.');
        redirect('area_tanaman');
    }
}
