<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_galeri_detail')->result_array();
    }

    public function getGaleriById($id)
    {
        return $this->db->get_where('tab_galeri_detail', ['id' => $id])->row_array();
    }

    public function addData($data)
    {
        $this->db->insert('tab_galeri_detail', $data);
    }  

    public function updateData($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('tab_galeri_detail', $data);
    }    
    
    public function deleteData($id)
    {
        $this->db->delete('tab_galeri_detail', ['id' => $id]);
    }

    public function getGaleriFoto($id_galeri)
    {
        $this->db->select('tab_galeri_detail.*');
        $this->db->from('tab_galeri_detail');
        $this->db->join('tab_galeri_foto', 'tab_galeri_detail.id_galeri = tab_galeri_foto.galeri_id', 'left');
        $this->db->where('tab_galeri_detail.id_galeri', $id_galeri);
        return $this->db->get()->row_array();
    }

    public function insertFoto($data)
    {
        log_message('debug', 'Memasukkan data ke tab_galeri_foto: ' . json_encode($data));
        $this->db->insert('tab_galeri_foto', $data);
    }
    
    public function getAllData($keyword = null)
    {
        if ($keyword) {
            $this->db->like('nama_galeri', $keyword);
        }
        return $this->db->get('tab_galeri_detail')->result_array();
    }

    public function getTotalFotoByGaleriId($galeri_id)
    {        
        $this->db->where('galeri_id', $galeri_id);
        $this->db->from('tab_foto_galeri'); // Tabel yang berisi data foto
        return $this->db->count_all_results(); // Menghitung jumlah foto berdasarkan galeri_id
    }

    /** Album + jumlah foto/video (satu query, tanpa N+1). */
    public function listDenganJumlah()
    {
        return $this->db->select('g.*, COUNT(f.id_foto) AS jumlah_foto', false)
            ->from('tab_galeri_detail g')
            ->join('tab_foto_galeri f', 'f.galeri_id = g.id', 'left')
            ->group_by('g.id')
            ->order_by('g.tgl_galeri', 'DESC')->order_by('g.id', 'DESC')
            ->get()->result_array();
    }

    /** Item (foto/video) untuk banyak album sekaligus: [galeri_id => [item...]]. */
    public function itemsPerAlbum(array $ids)
    {
        $out = array_fill_keys($ids, []);
        if ($ids) {
            $rows = $this->db->where_in('galeri_id', $ids)->order_by('id_foto', 'ASC')->get('tab_foto_galeri')->result_array();
            foreach ($rows as $r) {
                $out[$r['galeri_id']][] = $r;
            }
        }
        return $out;
    }
}
