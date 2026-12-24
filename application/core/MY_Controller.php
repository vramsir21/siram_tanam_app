<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* Base controller handling session authentication, guest trial, POST guards, and flash messages. */
class MY_Controller extends CI_Controller
{
    protected $guestRemainingSeconds = NULL;

    public function __construct()
    {
        parent::__construct();
        if (!headers_sent())
        {
            header_remove('X-Powered-By');
        }
    }

    protected function is_logged_in()
    {
        return ($this->session->userdata('is_login') === TRUE && (int) $this->session->userdata('user_id') > 0);
    }

    protected function is_guest_session()
    {
        return ($this->session->userdata('is_guest') === TRUE);
    }

    protected function current_user_id()
    {
        return (int) $this->session->userdata('user_id');
    }

    protected function get_guest_trial_limit()
    {
        $envSeconds = getenv('GUEST_TRIAL_SECONDS');
        if ($envSeconds !== FALSE && (int) $envSeconds > 0)
        {
            return (int) $envSeconds;
        }
        return 259200;
    }

    protected function require_authenticated($allowGuest = TRUE)
    {
        if ($this->is_logged_in())
        {
            return;
        }

        if ($allowGuest && $this->is_guest_session())
        {
            $guestStart = (int) $this->session->userdata('guest_start');
            $remaining = $this->get_guest_trial_limit() - (time() - $guestStart);
            if ($remaining <= 0)
            {
                $this->session->sess_destroy();
                redirect('auth/guest_trial_expired');
                exit;
            }
            $this->guestRemainingSeconds = $remaining;
            return;
        }

        $this->set_flash_error('Silakan login terlebih dahulu.');
        redirect('auth/login');
        exit;
    }

    protected function require_registered_user($redirectPath = 'dashboard')
    {
        if ($this->is_logged_in())
        {
            return;
        }

        if ($this->is_guest_session())
        {
            $this->set_flash_error('Fitur ini hanya tersedia untuk pengguna terdaftar.');
            redirect($redirectPath);
            exit;
        }

        $this->set_flash_error('Silakan login terlebih dahulu.');
        redirect('auth/login');
        exit;
    }

    protected function require_post($redirectPath = 'dashboard')
    {
        if (strtoupper((string) $this->input->server('REQUEST_METHOD')) !== 'POST')
        {
            $this->set_flash_error('Metode permintaan tidak valid.');
            redirect($redirectPath);
            exit;
        }
    }

    protected function set_flash_success($message)
    {
        $cleanMessage = trim(strip_tags((string) $message));
        $this->session->set_flashdata('flash_success', $cleanMessage);
    }

    protected function set_flash_error($message)
    {
        $cleanMessage = trim(strip_tags((string) $message));
        $this->session->set_flashdata('flash_error', $cleanMessage);
    }

    protected function build_view_data($pageTitle, $activeMenu)
    {
        return array(
            'page_title' => $pageTitle,
            'active_menu' => $activeMenu,
            'is_guest' => $this->is_guest_session(),
            'is_login' => $this->is_logged_in(),
            'display_name' => (string) ($this->session->userdata('nama') ?: 'Pengguna'),
            'sisa_detik' => $this->guestRemainingSeconds
        );
    }
}
