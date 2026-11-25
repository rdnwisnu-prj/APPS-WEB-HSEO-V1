<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model
{
    public function getData()
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        return $this->db->get()->result_array();  // Menghilangkan parameter di get()
    }

    public function getDataByMember($id_member)
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->where('tab_member_produk.member_id', $id_member); // Filter berdasarkan member_id
        return $this->db->get()->result_array();
    }


    public function getProdukById($id)
    {
        return $this->db->get_where('tab_member_produk', ['id_produk' => $id])->row_array();
    }

    public function storeData($data) 
    {
        return $this->db->insert('tab_member_produk', $data);
    }

    public function updateData($id, $data)
    {
        $this->db->where('id_produk', $id);
        $this->db->update('tab_member_produk', $data);
    }

    public function deleteData($id)
    {
        $this->db->delete('tab_member_produk', ['id_produk' => $id]);
    }
    
    public function getAllData()
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori, tab_member.nama_perusahaan');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_member_produk.member_id', 'left'); // join yang benar ke tab_member
        return $this->db->get()->result_array();
    }

    public function getProdukByMemberId($id_produk)
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori, tab_member.nama_perusahaan, tab_member.alamat_perusahaan, tab_member.nama_web_perusahaan, tab_member.email_perusahaan, tab_member.tlp_perusahaan');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_member_produk.member_id', 'left'); // Join dengan tab_member
        $this->db->where('tab_member_produk.id_produk', $id_produk);
        return $this->db->get()->row_array(); // Menggunakan row_array agar hanya mengambil satu data produk
    }

    public function getOtherProdukByMemberId($member_id, $exclude_produk_id)
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori, tab_member.nama_perusahaan, tab_member.alamat_perusahaan, tab_member.nama_web_perusahaan, tab_member.email_perusahaan, tab_member.tlp_perusahaan');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_member_produk.member_id', 'left');
        $this->db->where('tab_member_produk.member_id', $member_id); // Menggunakan member_id, bukan id_produk
        $this->db->where('tab_member_produk.id_produk !=', $exclude_produk_id); // Mengecualikan produk utama
        return $this->db->get()->result_array();
    }

    public function getFilteredData($searchKeyword = '', $categoryId = '')
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori, tab_member.nama_perusahaan');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_member_produk.member_id', 'left'); // join yang benar ke tab_member

        // Filter berdasarkan kategori
        if ($categoryId) {
            $this->db->where('tab_member_produk.kategori_produk', $categoryId);
        }

        // Filter berdasarkan kata kunci
        if ($searchKeyword) {
            $this->db->group_start();
            $this->db->like('tab_member_produk.nama_produk', $searchKeyword);
            $this->db->or_like('tab_member.nama_perusahaan', $searchKeyword);
            $this->db->group_end();
        }

        return $this->db->get()->result_array();
    }

    public function getFilteredDataProdukHome($searchKeyword = '')
    {
        $this->db->select('tab_member_produk.*, tab_produk_kategori.kategori, tab_member.nama_perusahaan');
        $this->db->from('tab_member_produk');
        $this->db->join('tab_produk_kategori', 'tab_produk_kategori.id = tab_member_produk.kategori_produk', 'left');
        $this->db->join('tab_member', 'tab_member.id_member = tab_member_produk.member_id', 'left');
        
        // Filter by keyword
        if ($searchKeyword) {
            $this->db->group_start();
            $this->db->like('tab_member_produk.nama_produk', $searchKeyword);
            $this->db->or_like('tab_member.nama_perusahaan', $searchKeyword);
            $this->db->group_end();
        }
    
        return $this->db->get()->result_array();
    }
    

    // Model
    public function countMemberProducts($id_member)
    {
        $this->db->from('tab_member_produk');
        $this->db->where('member_id', $id_member);
        return $this->db->count_all_results();
    }

    public function getTotalProdukByMember($member_id)
    {
        $this->db->where('member_id', $member_id);
        return $this->db->count_all_results('tab_member_produk');
    }

    public function getProdukCountByMember($id_member)
    {
        $this->db->where('member_id', $id_member);
        return $this->db->count_all_results('tab_member_produk');
    }

}