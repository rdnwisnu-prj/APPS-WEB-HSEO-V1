<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan_model extends CI_Model
{
    public function getJabatan()
    {
        return $this->db->get('tab_pengurus_jabatan')->result_array();
    }

    public function getJabatanById($id)
    {
        return $this->db->get_where('tab_pengurus_jabatan', ['id_jabatan' => $id])->row_array();
    }

    public function addJabatan()
    {
        $data = [
            "nama_jabatan" => $this->input->post('nama_jabatan', true),
        ];  
        
        $this->db->insert('tab_pengurus_jabatan', $data);
    }

    public function updateJabatan($id)
    {
        $data = [
            "nama_jabatan" => $this->input->post('nama_jabatan', true),
        ];  
        $this->db->where('id_jabatan', $id);
        $this->db->update('tab_pengurus_jabatan', $data);
    }

    public function deleteJabatan($id)
    {
        $this->db->delete('tab_pengurus_jabatan', ['id_jabatan' => $id]);
    }
}