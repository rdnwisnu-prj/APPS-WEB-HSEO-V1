<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PageKontak_model extends CI_Model
{
    public function getPage()
    {
        $query = $this->db->get_where('tab_kontak_page', ['id' => 1]);
        return $query->first_row('array');
    }

    public function Update($data)
    {
        $this->db->where('id', 1);
        $this->db->update('tab_kontak_page', $data);
    }

    public function storeData()
    {
        $data = [
            "nama_kontak" => $this->input->post('nama_kontak', true),
            "email_kontak" => $this->input->post('email_kontak', true),
            "phone_kontak" => $this->input->post('phone_kontak', true),
            "perusahaan_kontak" => $this->input->post('perusahaan_kontak', true),
            "pesan_kontak" => $this->input->post('pesan_kontak', true),
        ];  
 
        $this->db->insert('tab_kontak', $data);
    }
}