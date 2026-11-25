<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel_model extends CI_Model
{
    public function getData()
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->db->from('tab_artikel_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_artikel_detail.admin_id', 'left');
        $this->db->join('tab_artikel_kategori', 'tab_artikel_kategori.id_kategori = tab_artikel_detail.kategori_artikel', 'left');
        return $this->db->get()->result_array();
    }

    public function searchData($keyword)
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->db->from('tab_artikel_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_artikel_detail.admin_id', 'left');
        $this->db->join('tab_artikel_kategori', 'tab_artikel_kategori.id_kategori = tab_artikel_detail.kategori_artikel', 'left');
        $this->db->like('tab_artikel_detail.judul_artikel', $keyword); // Filter berdasarkan judul
        return $this->db->get()->result_array();
    }


    public function getArtikelById($id)
    {
        return $this->db->get_where('tab_artikel_detail', ['id_artikel' => $id])->row_array();
    }

    public function getDetailArtikelById($id)
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->db->from('tab_artikel_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_artikel_detail.admin_id', 'left');
        $this->db->join('tab_artikel_kategori', 'tab_artikel_kategori.id_kategori = tab_artikel_detail.kategori_artikel', 'left');
        $this->db->where('tab_artikel_detail.id_artikel', $id);

        return $this->db->get()->row_array();
    }

    public function addData($data)
    {
        $this->db->insert('tab_artikel_detail', $data);
    }
    

    public function updateData($id_artikel, $data)
    {
        $this->db->where('id_artikel', $id_artikel);
        $this->db->update('tab_artikel_detail', $data);
    }    
    
    public function deleteData($id)
    {
        $this->db->delete('tab_artikel_detail', ['id_artikel' => $id]);
    }

    public function getLatestArticles($limit = 10)
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->db->from('tab_artikel_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_artikel_detail.admin_id', 'left');
        $this->db->join('tab_artikel_kategori', 'tab_artikel_kategori.id_kategori = tab_artikel_detail.kategori_artikel', 'left');
        $this->db->order_by('tab_artikel_detail.tgl_pub_artikel', 'DESC'); // Urutkan berdasarkan tanggal terbaru
        $this->db->limit($limit); // Batasi jumlah artikel
        return $this->db->get()->result_array(); // Kembalikan hasil sebagai array
    }

    
}