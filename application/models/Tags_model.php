<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tags_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_berita_tags')->result_array();
    }

    public function getAllTags()
    {
        return $this->db->get('tab_berita_tags')->result_array();
    }

    public function getTagsById($id)
    {
        return $this->db->get_where('tab_berita_tags', ['id_tags' => $id])->row_array();
    }

    public function addData()
    {
        $data = [
            "nama_tags" => $this->input->post('nama_tags', true),
        ];  
        $this->db->insert('tab_berita_tags', $data);
    }
    

    public function updateData($id)
    {
        $data = [
            "nama_tags" => $this->input->post('nama_tags', true),
        ];  
        $this->db->where('id_tags', $id);
        $this->db->update('tab_berita_tags', $data);
    }
    

    public function deleteData($id)
    {
        $this->db->delete('tab_berita_tags', ['id_tags' => $id]);
    }
    
}