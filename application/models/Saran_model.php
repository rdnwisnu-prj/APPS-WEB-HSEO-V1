<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saran_model extends CI_Model
{
    public function getData()
    {
        $this->db->select('tab_saran_list.*, tab_member.nama_member, tab_member.nama_perusahaan, tab_member.phone_member, tab_member.email_perusahaan');
        $this->db->from('tab_saran_list');
        $this->db->join('tab_member', 'tab_member.id_member = tab_saran_list.member_id', 'left');
        return $this->db->get()->result_array();
    }
    

    public function getTagsById($id)
    {
        return $this->db->get_where('tab_saran_list', ['id_saran' => $id])->row_array();
    }

    public function storeData()
    {
        $data = [
            "member_id" => $this->session->userdata('id_member'), // ambil dari session
            "pesan_saran" => $this->input->post('pesan_saran', true),
        ];  
        $this->db->insert('tab_saran_list', $data);
    }
    
    

    public function deleteData($id)
    {
        $this->db->delete('tab_saran_list', ['id_saran' => $id]);
    }

    public function checkMemberRegistration($member_id)
    {
        $this->db->select('*');
        $this->db->from('tab_saran_list');
        $this->db->where('member_id', $member_id);
        $query = $this->db->get();
        return $query->num_rows() > 0; // Jika ada, berarti member sudah terdaftar
    }
    
}