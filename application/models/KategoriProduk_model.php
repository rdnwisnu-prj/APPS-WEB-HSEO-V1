<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriProduk_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_produk_kategori')->result_array();
    }

    public function getKategoriProdukById($id)
    {
        return $this->db->get_where('tab_produk_kategori', ['id' => $id])->row_array();
    }

    public function addData()
    {
        $data = [
            "kategori" => $this->input->post('kategori', true),
        ];  
        
        $this->db->insert('tab_produk_kategori', $data);
    }
    

    public function updateData($id)
    {
        $data = [
            "kategori" => $this->input->post('kategori', true),
        ];  
        $this->db->where('id', $id);
        $this->db->update('tab_produk_kategori', $data);
    }

    public function deleteData($id)
    {
        $this->db->delete('tab_produk_kategori', ['id' => $id]);
    }
}