<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Register_model extends CI_Model
{
    public function getProvinsi()
    {
       return $this->db->get('tab_wilayah_provinsi')->result_array();
    }

    public function getKotabyProvinsi($provinsi_id) {
        $this->db->where('provinsi_id', $provinsi_id);
        $query = $this->db->get('tab_wilayah_kota');
        return $query->result();
    }

    public function getLastUrutan()
    {
        $today = date('dmY');
        $this->db->select('id_gakeslab');
        $this->db->from('tab_member');
        $this->db->like('id_gakeslab', $today, 'after');
        $this->db->order_by('id_gakeslab', 'DESC'); // Ambil data terbaru
        $this->db->limit(1); // Ambil hanya 1 data
    
        $query = $this->db->get();
        $row = $query->row_array();
    
        if ($row) {
            return (int) substr($row['id_gakeslab'], -3); // Ambil 3 digit terakhir untuk urutan
        } else {
            return 0; // Jika tidak ada, mulai dari urutan 0
        }
    }
    
    
    public function registerMember($data)
    {
        $this->db->trans_start(); // Mulai transaksi
        $this->db->insert('tab_member', $data); // Simpan data member
        $this->db->trans_complete(); // Akhiri transaksi
    
        if ($this->db->trans_status() === FALSE) {
            log_message('error', 'Gagal menyimpan data member');
            return false;
        }
    
        return true;
    }
    

    public function isEmailExists($email)
    {
        return $this->db->where('email_perusahaan', $email)->count_all_results('tab_member') > 0;
    }

    public function isUsernameExists($username)
    {
        return $this->db->where('username_member', $username)->count_all_results('tab_member') > 0;
    }
}