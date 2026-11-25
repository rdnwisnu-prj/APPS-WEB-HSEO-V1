<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_artikel_kategori')->result_array();
    }

    public function getKategoriById($id)
    {
        return $this->db->get_where('tab_artikel_kategori', ['id_kategori' => $id])->row_array();
    }

    public function addData()
    {
        $data = [
            "nama_kategori" => $this->input->post('nama_kategori', true),
        ];  
        
        $this->db->insert('tab_artikel_kategori', $data);
    }

    public function updateData($id)
    {
        $data = [
            "nama_kategori" => $this->input->post('nama_kategori', true),
        ];  
        $this->db->where('id_kategori', $id);
        $this->db->update('tab_artikel_kategori', $data);
    }

    public function deleteData($id)
    {
        $this->db->delete('tab_artikel_kategori', ['id_kategori' => $id]);
    }
    
}