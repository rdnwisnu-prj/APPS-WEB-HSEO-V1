<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_Model extends CI_Model
{
    public function getAbout()
    {
        $query = $this->db->get_where('tab_about_page', ['id' => 1]);
        return $query->first_row('array');
    }

    public function Update($data)
    {
        $this->db->where('id', 1);
        $this->db->update('tab_about_page', $data);
    }
}