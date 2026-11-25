<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member_model extends CI_Model
{
    public function getData()
    {
        $this->db->select('tab_member.*, tab_wilayah_kota.nama_kota');
        $this->db->from('tab_member');
        $this->db->join('tab_wilayah_kota', 'tab_wilayah_kota.id_kota = tab_member.kota_perusahaan', 'left');
        return $this->db->get()->result_array(); 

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

    public function updateStatus($id_member, $is_member)
    {
        $this->db->where('id_member', $id_member);
        return $this->db->update('tab_member', ['is_member' => $is_member]);
    }

    public function getProdukByMemberId($member_id)
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->where('member_id', $member_id);
        return $this->db->get()->result_array(); 
    }

}