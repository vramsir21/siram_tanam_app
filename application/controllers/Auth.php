<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Authentication controller for user login, registration, guest trial, and logout. */
class Auth extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('M_User');
    }

    public function login()
    {
        if ($this->is_logged_in())
        {
            redirect('dashboard');
            return;
        }

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email');
            $this->form_validation->set_rules('password', 'Password', 'required');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('auth/login');
                return;
            }

            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password', FALSE);
            $user = $this->M_User->verify_credentials($email, $password);

            if ($user === NULL)
            {
                $this->set_flash_error('Email atau password tidak sesuai.');
                redirect('auth/login');
                return;
            }

            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata(array(
                'user_id' => (int) $user->id_user,
                'nama' => $user->nama_pengguna,
                'email' => $user->email,
                'role' => $user->role,
                'is_login' => TRUE,
                'is_guest' => FALSE,
                'guest_start' => NULL
            ));

            $this->set_flash_success('Login berhasil. Selamat datang kembali.');
            redirect('dashboard');
            return;
        }

        $data = array('page_title' => 'Login - Smart Siram');
        $this->load->view('auth/login', $data);
    }

    public function daftar()
    {
        if ($this->is_logged_in())
        {
            redirect('dashboard');
            return;
        }

        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) === 'POST')
        {
            $this->form_validation->set_rules('nama_pengguna', 'Nama Pengguna', 'trim|required|min_length[3]|max_length[100]');
            $this->form_validation->set_rules('no_hp', 'Nomor HP', 'trim|required|min_length[8]|max_length[25]');
            $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[120]');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]|max_length[72]');
            $this->form_validation->set_rules('password_confirm', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run() === FALSE)
            {
                $this->set_flash_error(validation_errors(' ', ' '));
                redirect('auth/daftar');
                return;
            }

            $email = $this->input->post('email', TRUE);
            if ($this->M_User->email_exists($email))
            {
                $this->set_flash_error('Email sudah terdaftar. Silakan gunakan email lain atau login.');
                redirect('auth/daftar');
                return;
            }

            $newUserId = $this->M_User->register_user(array(
                'nama_pengguna' => $this->input->post('nama_pengguna', TRUE),
                'no_hp' => $this->input->post('no_hp', TRUE),
                'email' => $email,
                'password' => $this->input->post('password', FALSE)
            ));

            if ($newUserId === FALSE)
            {
                $this->set_flash_error('Pendaftaran gagal. Silakan coba lagi.');
                redirect('auth/daftar');
                return;
            }

            $this->set_flash_success('Pendaftaran berhasil. Silakan login dengan akun Anda.');
            redirect('auth/login');
            return;
        }

        $data = array('page_title' => 'Daftar Akun - Smart Siram');
        $this->load->view('auth/daftar', $data);
    }

    public function guest()
    {
        $this->require_post('akun_lokal');

        $this->form_validation->set_rules('nama_pengguna', 'Nama Pengguna', 'trim|required|min_length[2]|max_length[60]');
        $this->form_validation->set_rules('nomor_hp', 'Nomor HP', 'trim|required|min_length[8]|max_length[25]');

        if ($this->form_validation->run() === FALSE)
        {
            $this->set_flash_error(validation_errors(' ', ' '));
            redirect('akun_lokal');
            return;
        }

        $this->session->sess_regenerate(TRUE);
        $this->session->set_userdata(array(
            'user_id' => 0,
            'nama' => $this->input->post('nama_pengguna', TRUE),
            'no_hp' => $this->input->post('nomor_hp', TRUE),
            'is_guest' => TRUE,
            'guest_start' => time(),
            'is_login' => FALSE
        ));

        $this->set_flash_success('Masuk sebagai Tamu berhasil (mode preview 3 hari).');
        redirect('dashboard');
    }

    public function logout()
    {
        $this->require_post('dashboard');
        $this->session->sess_destroy();
        redirect('akun_lokal');
    }

    public function guest_trial_expired()
    {
        $data = array('page_title' => 'Masa Trial Habis - Smart Siram');
        $this->load->view('guest/guest_trial_expired', $data);
    }
}
