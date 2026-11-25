<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profile_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_member')->result_array();
    }

    public function getMemberById($id)
    {
        $this->db->select('tab_member.*, tab_wilayah_kota.nama_kota, tab_wilayah_provinsi.nama_provinsi');
        $this->db->from('tab_member');
        $this->db->join('tab_wilayah_provinsi', 'tab_wilayah_provinsi.id_provinsi = tab_member.provinsi_perusahaan', 'left');
        $this->db->join('tab_wilayah_kota', 'tab_wilayah_kota.id_kota = tab_member.kota_perusahaan', 'left');
        $this->db->where('tab_member.id_member', $id);

        return $this->db->get()->row_array();
        
        return $this->db->get_where('tab_member', ['id_member' => $id])->row_array();
    }

    public function updatePassword($id_member, $hashed_password) 
    {
        $this->db->set('password_member', $hashed_password);
        $this->db->where('id_member', $id_member);
        return $this->db->update('tab_member');
    }

    public function updateMember($id, $data)
    {
        $this->db->where('id_member', $id);
        $this->db->update('tab_member', $data);
    }

    public function deleteData($id)
    {
        $this->db->trans_start();
    
        // Hapus data dari tabel tab_member_produk
        $this->db->delete('tab_member_produk', ['member_id' => $id]);
    
        // Ambil semua id_komentar terkait dari tab_berita_komentar
        $this->db->select('id_komentar');
        $this->db->from('tab_berita_komentar');
        $this->db->where('member_id', $id);
        $komentar_ids = $this->db->get()->result_array();
    
        // Jika ada komentar terkait, hapus dari tab_berita_komentar_replay
        if (!empty($komentar_ids)) {
            $komentar_ids = array_column($komentar_ids, 'id_komentar');
            $this->db->where_in('komentar_id', $komentar_ids);
            $this->db->delete('tab_berita_komentar_replay');
        }
    
        // Hapus data dari tab_berita_komentar
        $this->db->delete('tab_berita_komentar', ['member_id' => $id]);
    
        // Hapus data dari tab_agenda_list
        $this->db->delete('tab_agenda_list', ['member_id' => $id]);
    
        // Hapus data dari tab_member
        $this->db->delete('tab_member', ['id_member' => $id]);
    
        $this->db->trans_complete();
    
        return $this->db->trans_status();
    }
    
    

}