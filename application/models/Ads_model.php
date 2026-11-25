<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ads_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_iklan')->result_array();
    }

    public function getAdsById($id)
    {
        return $this->db->get_where('tab_iklan', ['id_iklan' => $id])->row_array();
    }

    public function addData($data)
    {
        $this->db->insert('tab_iklan', $data);
    }

    public function updateData($id_iklan, $data)
    {
        $this->db->where('id_iklan', $id_iklan);
        $this->db->update('tab_iklan', $data);
    }    
    
    public function deleteData($id)
    {
        $this->db->delete('tab_iklan', ['id_iklan' => $id]);
    }

    public function get_ads_by_size($size) 
    {
        $this->db->where('size', $size);
        $query = $this->db->get('tab_iklan');
        return $query->result();
    }
    
}