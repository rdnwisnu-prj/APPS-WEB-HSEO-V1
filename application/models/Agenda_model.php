<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda_model extends CI_Model
{
    public function getData()
    {
        $this->db->order_by('tgl_agenda', 'DESC'); // Urutkan berdasarkan tanggal agenda terbaru
        return $this->db->get('tab_agenda_detail')->result_array();
    }
    

    public function getAgendaById($id)
    {
        return $this->db->get_where('tab_agenda_detail', ['id_agenda' => $id])->row_array();
    }

    public function addData($data)
    {
        $this->db->insert('tab_agenda_detail', $data);
    }
    

    public function updateData($id_agenda, $data)
    {
        $this->db->where('id_agenda', $id_agenda);
        $this->db->update('tab_agenda_detail', $data);
    }    
    
    public function deleteData($id)
    {
        $this->db->delete('tab_agenda_detail', ['id_agenda' => $id]);
    }

    // Model : Agenda_model.php
    public function getLatestAgenda()
    {
        // Mendapatkan satu data agenda terbaru
        $this->db->order_by('tgl_agenda', 'DESC'); // Sesuaikan 'tgl_agenda' dengan kolom yang ada pada tabel Anda
        return $this->db->get('tab_agenda_detail', 1)->row_array();
    }

    public function getLatestAgendas($limit = 5)
    {
        // Mendapatkan lima data agenda terbaru
        $this->db->order_by('tgl_agenda', 'DESC'); // Sesuaikan 'tgl_agenda' dengan kolom yang ada pada tabel Anda
        return $this->db->get('tab_agenda_detail', $limit)->result_array();
    }

    public function searchAgenda($keyword)
    {
        $this->db->like('nama_agenda', $keyword);
        return $this->db->get('tab_agenda_detail')->result_array();
    }

    public function checkMemberRegistration($agenda_id, $member_id)
    {
        $this->db->select('*');
        $this->db->from('tab_agenda_list');
        $this->db->where('agenda_id', $agenda_id);
        $this->db->where('member_id', $member_id);
        $query = $this->db->get();
        return $query->num_rows() > 0; // Jika ada, berarti member sudah terdaftar
    }

    public function getListAgenda($id_agenda)
    {
        $this->db->select('
            tab_agenda_list.*, 
            tab_agenda_detail.nama_agenda,
            tab_member.nama_member,
            tab_member.nama_perusahaan,
            tab_member.phone_member,
        ');
    
        $this->db->from('tab_agenda_list');
        $this->db->join('tab_agenda_detail', 'tab_agenda_detail.id_agenda = tab_agenda_list.agenda_id', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_agenda_list.member_id', 'left');
    
        // Filter berdasarkan agenda_id
        $this->db->where('tab_agenda_list.agenda_id', $id_agenda);
    
        return $this->db->get()->result_array();
    }

    public function getAgendaByMemberId($member_id) 
    {
        $this->db->select('ad.id_agenda, ad.nama_agenda, ad.waktu_agenda'); // Tambahkan id_agenda di sini
        $this->db->from('tab_agenda_list al');
        $this->db->join('tab_agenda_detail ad', 'al.agenda_id = ad.id_agenda');
        $this->db->where('al.member_id', $member_id);
        
        $query = $this->db->get();
        return $query->result_array();
    }

    public function countMemberAgenda($id_member)
    {
        $this->db->from('tab_agenda_list'); // Sesuaikan dengan tabel agenda Anda
        $this->db->where('member_id', $id_member);
        return $this->db->count_all_results();
    }
}