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
    
}