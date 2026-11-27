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

    /** Daftar publik: filter kategori/keyword, urut terbaru, dengan paginasi. */
    private function _publik($kategori = null, $keyword = null)
    {
        $this->db->from('tab_artikel_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_artikel_detail.admin_id', 'left');
        $this->db->join('tab_artikel_kategori', 'tab_artikel_kategori.id_kategori = tab_artikel_detail.kategori_artikel', 'left');
        if ($kategori) {
            $this->db->where('tab_artikel_detail.kategori_artikel', (int) $kategori);
        }
        if ($keyword !== null && $keyword !== '') {
            $this->db->group_start()->like('tab_artikel_detail.judul_artikel', $keyword)->or_like('tab_artikel_detail.konten_artikel', $keyword)->group_end();
        }
    }

    public function listPublik($kategori, $keyword, $limit, $offset)
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->_publik($kategori, $keyword);
        $this->db->order_by('tab_artikel_detail.tgl_pub_artikel', 'DESC')->order_by('tab_artikel_detail.id_artikel', 'DESC');
        return $this->db->limit((int) $limit, (int) $offset)->get()->result_array();
    }

    public function countPublik($kategori, $keyword)
    {
        $this->_publik($kategori, $keyword);
        return (int) $this->db->count_all_results();
    }

    /** Kategori yang punya artikel, beserta jumlahnya. */
    public function kategoriDenganJumlah()
    {
        return $this->db->select('k.id_kategori, k.nama_kategori, COUNT(a.id_artikel) AS jumlah')
            ->from('tab_artikel_kategori k')
            ->join('tab_artikel_detail a', 'a.kategori_artikel = k.id_kategori', 'inner')
            ->group_by('k.id_kategori, k.nama_kategori')->order_by('k.nama_kategori', 'ASC')
            ->get()->result_array();
    }

    public function terkait($id, $kategori, $limit = 3)
    {
        $this->db->select('tab_artikel_detail.*, tab_artikel_kategori.nama_kategori, tab_admin.nama');
        $this->_publik();
        $this->db->where('tab_artikel_detail.id_artikel !=', (int) $id);
        $this->db->order_by('(tab_artikel_detail.kategori_artikel = ' . (int) $kategori . ')', 'DESC', FALSE);
        $this->db->order_by('tab_artikel_detail.tgl_pub_artikel', 'DESC');
        return $this->db->limit((int) $limit)->get()->result_array();
    }

    /** Tabel admin: artikel + nama kategori & penulis (LEFT JOIN, 1 baris per artikel). */
    public function adminList()
    {
        return $this->db->select('a.id_artikel, a.judul_artikel, a.tgl_pub_artikel, a.photo_artikel, k.nama_kategori, ad.nama AS penulis')
            ->from('tab_artikel_detail a')
            ->join('tab_artikel_kategori k', 'k.id_kategori = a.kategori_artikel', 'left')
            ->join('tab_admin ad', 'ad.id_admin = a.admin_id', 'left')
            ->order_by('a.tgl_pub_artikel', 'DESC')->order_by('a.id_artikel', 'DESC')
            ->get()->result_array();
    }
}
