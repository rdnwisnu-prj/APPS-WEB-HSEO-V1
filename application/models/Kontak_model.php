<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak_model extends CI_Model
{
    public function getData()
    {
        return $this->db->get('tab_kontak')->result_array();
    }
}