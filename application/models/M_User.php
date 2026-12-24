<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* User authentication and registration model using bcrypt password hashing. */
class M_User extends CI_Model
{
    protected $table = 'tb_user';

    public function __construct()
    {
        parent::__construct();
    }

    public function find_active_by_email($email)
    {
        $normalizedEmail = strtolower(trim((string) $email));
        $this->db->where('email', $normalizedEmail);
        $this->db->where('deleted_at IS NULL', NULL, FALSE);
        return $this->db->get($this->table)->row();
    }

    public function email_exists($email)
    {
        return ($this->find_active_by_email($email) !== NULL);
    }

    public function register_user(array $input)
    {
        $payload = array(
            'nama_pengguna' => trim((string) $input['nama_pengguna']),
            'no_hp' => trim((string) $input['no_hp']),
            'email' => strtolower(trim((string) $input['email'])),
            'password' => password_hash((string) $input['password'], PASSWORD_BCRYPT),
            'role' => 'user',
            'created_at' => date('Y-m-d H:i:s'),
            'created_by' => NULL
        );

        $inserted = $this->db->insert($this->table, $payload);
        if (!$inserted)
        {
            return FALSE;
        }

        $newUserId = (int) $this->db->insert_id();
        $this->db->where('id_user', $newUserId);
        $this->db->update($this->table, array('created_by' => $newUserId));

        return $newUserId;
    }

    public function verify_credentials($email, $plainPassword)
    {
        $user = $this->find_active_by_email($email);
        if ($user === NULL)
        {
            return NULL;
        }

        if (!password_verify((string) $plainPassword, (string) $user->password))
        {
            return NULL;
        }

        return $user;
    }
}
