<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PageAgenda_model extends CI_Model
{
    public function getPage()
    {
        $query = $this->db->get_where('tab_agenda_page', ['id' => 1]);
        return $query->first_row('array');
    }

    public function Update($data)
    {
        $this->db->where('id', 1);
        $this->db->update('tab_agenda_page', $data);
    }
}