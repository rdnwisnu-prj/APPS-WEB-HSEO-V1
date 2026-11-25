<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengurus_Model extends CI_Model
{
    public function getPengurus()
    {        
        $this->db->select('tab_pengurus_detail.*, tab_pengurus_jabatan.nama_jabatan');
        $this->db->from('tab_pengurus_detail');
        $this->db->join('tab_pengurus_jabatan', 'tab_pengurus_jabatan.id_jabatan = tab_pengurus_detail.jabatan', 'left');
        return $this->db->get()->result_array();
    }

    public function getPengurusById($id)
    {
        return $this->db->get_where('tab_pengurus_detail', ['id_pengurus' => $id])->row_array();
    }

    public function addData($data)
    {
        $this->db->insert('tab_pengurus_detail', $data);
    }

    public function updatePengurus($id, $data)
    {
        $this->db->where('id_pengurus', $id);
        $this->db->update('tab_pengurus_detail', $data);
    }

    public function deleteData($id)
    {
        $this->db->delete('tab_pengurus_detail', ['id_pengurus' => $id]);
    }
}