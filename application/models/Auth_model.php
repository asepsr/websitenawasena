<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Auth_model extends CI_Model
{
    public function loginPegawai($email, $password)
    {
        return $this->authenticateAccount('pegawai', 'id_pegawai', $email, $password);
    }

    public function loginAnggota($email, $password)
    {
        return $this->authenticateAccount('anggota', 'id_anggota', $email, $password);
    }

    private function authenticateAccount($table, $idField, $email, $plainPassword)
    {
        if (!is_string($email) || !is_string($plainPassword) || $email === '' || $plainPassword === '') {
            return false;
        }

        $query = $this->db
            ->from($table)
            ->group_start()
                ->where('username', $email)
                ->or_where('email', $email)
            ->group_end()
            ->limit(1)
            ->get();

        if ($query->num_rows() !== 1) {
            return false;
        }

        $account = $query->row();
        if (!isset($account->password) || !is_string($account->password)) {
            return false;
        }

        $storedPassword = $account->password;
        $legacyHash = preg_match('/\A[a-f0-9]{32}\z/i', $storedPassword) === 1;
        if ($legacyHash) {
            if (!hash_equals(strtolower($storedPassword), md5($plainPassword))) {
                return false;
            }
        } elseif (!password_verify($plainPassword, $storedPassword)) {
            return false;
        }

        if ($legacyHash || password_needs_rehash($storedPassword, PASSWORD_DEFAULT)) {
            $passwordHash = password_hash($plainPassword, PASSWORD_DEFAULT);
            if ($passwordHash === false) {
                log_message('error', 'Unable to hash an authenticated account password.');
                return false;
            }

            $updated = $this->db
                ->where($idField, $account->$idField)
                ->update($table, array('password' => $passwordHash));

            if (!$updated) {
                log_message('error', 'Unable to upgrade an authenticated account password hash.');
                return false;
            }
        }

        return array($account);
    }

    public function registerAnggota()
    {
        $data = [
            'nama_anggota' => htmlspecialchars($this->input->post('nama_lengkap', true)),
            'alamat_anggota' => htmlspecialchars($this->input->post('alamat', true)),
            'no_telp_anggota' => htmlspecialchars($this->input->post('no_telpon', true)),
            'email' => htmlspecialchars($this->input->post('email', true)),
            'username' => htmlspecialchars($this->input->post('username', true)),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT)
        ];
        return $this->db->insert('anggota', $data);
    }
}
