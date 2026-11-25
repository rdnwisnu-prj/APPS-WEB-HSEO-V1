<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function get_total_member()
    {
        return $this->db->count_all('tab_member'); // Menghitung semua member di tabel tab_member
    }

    // Fungsi untuk menghitung total member aktif
    public function get_total_member_aktif()
    {
        $this->db->where('is_member', 1); // Menghitung member dengan kondisi is_member = 1
        return $this->db->count_all_results('tab_member'); // Menghitung member aktif
    }

    public function get_total_produk()
    {
        return $this->db->count_all('tab_member_produk'); // Menghitung semua produk di tabel tab_member_produk
    }

    public function get_total_pengurus()
    {
        return $this->db->count_all('tab_pengurus_detail'); // Menghitung semua pengurus di tabel tab_pengurus_detail
    }
}