<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita_model extends CI_Model
{
    public function getData()
    {
        $this->db->select('tab_berita_detail.*, tab_admin.nama, tab_berita_tags.nama_tags');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        return $this->db->get()->result_array();
    }

    public function getBeritaById($id)
    {
        return $this->db->get_where('tab_berita_detail', ['id_berita' => $id])->row_array();
    }
    
    public function getDetailBeritaById($id)
    {
        $this->db->select('tab_berita_detail.*, tab_admin.nama, tab_berita_tags.nama_tags');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        $this->db->where('tab_berita_detail.id_berita', $id);

        return $this->db->get()->row_array();
    }


    public function addData($data)
    {
        $this->db->insert('tab_berita_detail', $data);
    }
    

    public function updateData($id_berita, $data)
    {
        $this->db->where('id_berita', $id_berita);
        $this->db->update('tab_berita_detail', $data);
    }    
    
    public function deleteData($id)
    {
        $this->db->delete('tab_berita_detail', ['id_berita' => $id]);
    }

    public function getAllTags()
    {
        return $this->db->get('tab_berita_tags')->result_array();
    }

    public function getPreviousBerita($id)
    {
        $this->db->select('id_berita, judul_berita');
        $this->db->from('tab_berita_detail');
        $this->db->where('id_berita <', $id);
        $this->db->order_by('id_berita', 'DESC');
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }

    public function getNextBerita($id)
    {
        $this->db->select('id_berita, judul_berita');
        $this->db->from('tab_berita_detail');
        $this->db->where('id_berita >', $id);
        $this->db->order_by('id_berita', 'ASC');
        $this->db->limit(1);
        return $this->db->get()->row_array();
    }

    // Mendapatkan data berita dengan pagination
    public function getBerita($limit, $start)
    {
        // Pilih kolom yang diperlukan
        $this->db->select('tab_berita_detail.*, tab_admin.nama, tab_berita_tags.nama_tags');
        // Tentukan tabel utama
        $this->db->from('tab_berita_detail');
        // Lakukan join dengan tabel tab_admin dan tab_berita_tags
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        
        // Terapkan limit dan offset untuk pagination
        $this->db->limit($limit, $start);
        
        // Jalankan query dan kembalikan hasilnya
        return $this->db->get()->result_array();
    }
    
    
    public function countAllData()
    {
        return $this->db->count_all('tab_berita_detail');
    }

    public function countCommentsByBeritaId($berita_id)
    {
        $this->db->where('berita_id', $berita_id);
        return $this->db->count_all_results('tab_berita_komentar');
    }

    public function getDataPaginated($page, $items_per_page)
    {
        $offset = ($page - 1) * $items_per_page;

        // Select berita dan jumlah komentar
        $this->db->select('tab_berita_detail.*, (SELECT COUNT(*) FROM tab_berita_komentar WHERE tab_berita_komentar.berita_id = tab_berita_detail.id_berita) as total_comments, tab_admin.nama, tab_berita_tags.nama_tags');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        $this->db->limit($items_per_page, $offset);
        $this->db->order_by('tgl_pub_berita', 'DESC');
        return $this->db->get()->result_array();
    }

    // Model: Berita_model.php
    public function getLatestNews()
    {
        $this->db->select('tab_berita_detail.*, tab_admin.nama, tab_berita_tags.nama_tags, 
                          (SELECT COUNT(*) FROM tab_berita_komentar WHERE tab_berita_komentar.berita_id = tab_berita_detail.id_berita) as total_comments');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        $this->db->order_by('tab_berita_detail.tgl_pub_berita', 'DESC');
        $this->db->limit(1);
        
        return $this->db->get()->row_array();
    }
    
    public function getOlderNewsExcluding($exclude_id, $limit = 5)
    {
        $this->db->select('tab_berita_detail.*, tab_admin.nama, tab_berita_tags.nama_tags, 
                          (SELECT COUNT(*) FROM tab_berita_komentar WHERE tab_berita_komentar.berita_id = tab_berita_detail.id_berita) as total_comments');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        $this->db->where('tab_berita_detail.id_berita !=', $exclude_id);
        $this->db->order_by('tab_berita_detail.tgl_pub_berita', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result_array();
    }
    
    public function insertComment($data)
    {
        return $this->db->insert('tab_berita_komentar', $data);
    }

    public function getCommentsByBeritaId($berita_id)
    {
        $this->db->select('
            tab_berita_komentar.id_komentar,
            tab_berita_komentar.berita_komentar,
            tab_berita_komentar.tgl_komentar,
            tab_berita_komentar.member_id,
            tab_member.nama_member,
            tab_member.logo_perusahaan
        ');
        $this->db->from('tab_berita_komentar');
        $this->db->join('tab_member', 'tab_berita_komentar.member_id = tab_member.id_member', 'left');
        $this->db->where('tab_berita_komentar.berita_id', $berita_id);
        $this->db->order_by('tab_berita_komentar.tgl_komentar', 'DESC');
        return $this->db->get()->result_array();
    }
    
    

    public function insertReply($data)
    {
        // Validasi jika data kosong
        if (empty($data['komentar_id']) || empty($data['replay_komentar'])) {
            return false;
        }
    
        return $this->db->insert('tab_berita_komentar_replay', $data);
    }
    

    public function getRepliesByCommentId()
    {
        $this->db->select('
            tab_berita_komentar_replay.*,
            tab_member.nama_member,
            tab_member.logo_perusahaan,
            tab_admin.nama AS admin_nama
        ');
        $this->db->from('tab_berita_komentar_replay');
        $this->db->join('tab_member', 'tab_berita_komentar_replay.member_id = tab_member.id_member', 'left');
        $this->db->join('tab_admin', 'tab_berita_komentar_replay.admin_id = tab_admin.id_admin', 'left');
        $this->db->order_by('tab_berita_komentar_replay.tgl_replay', 'ASC');
        return $this->db->get()->result_array();
    }

    public function countSearchData($keyword)
    {
        $this->db->like('judul_berita', $keyword);
        $this->db->from('tab_berita_detail');
        return $this->db->count_all_results();
    }

    public function getSearchDataPaginated($keyword, $page, $items_per_page)
    {
        $offset = ($page - 1) * $items_per_page;

        $this->db->select('tab_berita_detail.*, 
                        (SELECT COUNT(*) FROM tab_berita_komentar WHERE tab_berita_komentar.berita_id = tab_berita_detail.id_berita) as total_comments, 
                        tab_admin.nama, tab_berita_tags.nama_tags');
        $this->db->from('tab_berita_detail');
        $this->db->join('tab_admin', 'tab_admin.id_admin = tab_berita_detail.admin_id', 'left');
        $this->db->join('tab_berita_tags', 'tab_berita_tags.id_tags = tab_berita_detail.tags_id', 'left');
        $this->db->like('judul_berita', $keyword);
        $this->db->limit($items_per_page, $offset);
        $this->db->order_by('tgl_pub_berita', 'DESC');

        return $this->db->get()->result_array();
    }  
}