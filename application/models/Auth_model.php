<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model 
{
    public function getUser($username)
    {
        $this->db->where('username', $username);
        return $this->db->get('tab_user')->row_array();
    }

    public function getUserByIdentifier($identifier)
    {
        $this->db->group_start();
        $this->db->where('username', $identifier);
        $this->db->or_where('nik', $identifier);
        $this->db->group_end();
        return $this->db->get('tab_user')->row_array();
    }


    public function get_member_by_username_or_email($username)
    {
        $this->db->where('username_member', $username);
        $this->db->or_where('id_gakeslab', $username);
        return $this->db->get('tab_member')->row_array();
    }

    public function get_dinas_by_username($username)
    {
        $this->db->where('username', $username);
        return $this->db->get('tab_user_dinas')->row_array();
    }


    /**
     * Cari akun untuk reset password.
     * - tab_admin  : username / email, hanya is_active = 1
     * - tab_user   : username / NIK (email hanya bila kolom `email` sudah ada, lihat database/2026_11_27_tab_user_email.sql)
     * @return array|null ['tipe' => 'admin'|'user', 'id', 'nama', 'username', 'email', 'password']
     */
    public function cariAkunReset($identitas)
    {
        $identitas = trim((string) $identitas);
        if ($identitas === '') {
            return null;
        }
        $a = $this->db->group_start()->where('username', $identitas)->or_where('email', $identitas)->group_end()
            ->where('is_active', 1)->get('tab_admin')->row_array();
        if ($a) {
            return ['tipe' => 'admin', 'id' => (int) $a['id_admin'], 'nama' => $a['nama'], 'username' => $a['username'], 'email' => $a['email'], 'password' => $a['password']];
        }
        $adaEmail = $this->db->field_exists('email', 'tab_user');
        $this->db->group_start()->where('username', $identitas)->or_where('nik', $identitas);
        if ($adaEmail) {
            $this->db->or_where('email', $identitas);
        }
        $u = $this->db->group_end()->get('tab_user')->row_array();
        if ($u) {
            return ['tipe' => 'user', 'id' => (int) $u['id_user'], 'nama' => $u['nama'], 'username' => $u['username'], 'email' => $adaEmail ? $u['email'] : null, 'password' => $u['password']];
        }
        return null;
    }

    /** Ambil akun berdasarkan tipe + id (untuk verifikasi token reset). */
    public function akunById($tipe, $id)
    {
        if ($tipe === 'admin') {
            $a = $this->db->where(['id_admin' => (int) $id, 'is_active' => 1])->get('tab_admin')->row_array();
            return $a ? ['tipe' => 'admin', 'id' => (int) $a['id_admin'], 'nama' => $a['nama'], 'username' => $a['username'], 'password' => $a['password']] : null;
        }
        if ($tipe === 'user') {
            $u = $this->db->where('id_user', (int) $id)->get('tab_user')->row_array();
            return $u ? ['tipe' => 'user', 'id' => (int) $u['id_user'], 'nama' => $u['nama'], 'username' => $u['username'], 'password' => $u['password']] : null;
        }
        return null;
    }

    public function simpanPassword($tipe, $id, $hash)
    {
        if ($tipe === 'admin') {
            return $this->db->where('id_admin', (int) $id)->update('tab_admin', ['password' => $hash]);
        }
        return $this->db->where('id_user', (int) $id)->update('tab_user', ['password' => $hash]);
    }
}
