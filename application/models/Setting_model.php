<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting_model extends CI_Model
{
    public function getSetting()
    {
        $query = $this->db->get_where('tab_konfig', ['id_konfig' => 1]);
        return $query->first_row('array');
    }

    public function Update($data)
    {
        $this->db->where('id_konfig', 1);
        $this->db->update('tab_konfig', $data);
    }

    public function getAdmin($id_admin)
    {
        return $this->db->get_where('tab_admin', ['id_admin' => $id_admin])->row_array();
    }

    public function getMetaData($pageName)
    {
        $tableName = "tab_" . strtolower($pageName) . "_page";
        $query = $this->db->get($tableName);
        return $query->row();
    }

    public function getMetaDetail($pageName)
    {
        $tableName = "tab_" . strtolower($pageName) . "_detail";
        $query = $this->db->get($tableName);
        return $query->row();
    }

    public function CheckGambar($ext)
    {
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF'];
        if (in_array($ext, $allowed_ext)) {
            return true;
        } else {
            return false;
        }
    }
}