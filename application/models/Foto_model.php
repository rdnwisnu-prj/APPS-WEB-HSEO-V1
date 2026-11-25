<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Foto_model extends CI_Model
{
    public function getFoto($id = null)
    {
        $this->db->select('tab_foto_galeri.*, tab_galeri_detail.nama_galeri');
        $this->db->from('tab_foto_galeri');
        $this->db->join('tab_galeri_detail', 'tab_galeri_detail.id = tab_foto_galeri.galeri_id', 'left');
        
        if ($id) {
            $this->db->where('tab_foto_galeri.galeri_id', $id);
        }
        
        $query = $this->db->get();
        return $query->result_array();
    }

    public function getGaleri($id_galeri)
    {
        $this->db->select('tab_galeri_detail.*');
        $this->db->from('tab_galeri_detail');
        $this->db->join('tab_foto_galeri', 'tab_galeri_detail.id_galeri = tab_foto_galeri.galeri_id', 'left');
        $this->db->where('tab_galeri_detail.id_galeri', $id_galeri);
        return $this->db->get()->row_array();
    }

        // Model : Galeri_model
    public function getFotoByGaleriId($galeri_id)
    {
        return $this->db->get_where('tab_foto_galeri', ['galeri_id' => $galeri_id])->result_array();
    }


    public function storeFoto($data)
    {
        $this->db->insert('tab_foto_galeri', $data);
    }

    public function deleteData($id_foto)
    {
        if (!$this->db->delete('tab_foto_galeri', ['id_foto' => $id_foto])) {
            // Jika penghapusan gagal
            log_message('error', 'Gagal menghapus data nilai dengan id: ' . $id_foto);
        }
    }
    
}