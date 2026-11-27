<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function getData() 
    {
        $this->db->select('tab_user.*, tab_role.nama_role');
        $this->db->from('tab_user');
        $this->db->join('tab_role', 'tab_role.id_role = tab_user.role_id', 'left');
        $this->db->order_by('tab_user.id_user', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getUserById($id_user)
    {
        $this->db->select('tab_user.*, tab_role.nama_role');
        $this->db->from('tab_user');
        $this->db->join('tab_role', 'tab_role.id_role = tab_user.role_id', 'left');
        $this->db->where('tab_user.id_user', $id_user);
        return $this->db->get()->row_array();
    }

    public function storeData($data) 
    {
        return $this->db->insert('tab_user', $data);
    }

    public function updateData($id_user, $data) 
    {
        $this->db->where('id_user', $id_user);
        $result = $this->db->update('tab_user', $data);
        return $result;
    }
        
    public function deleteData($id_user)
    {
        $this->db->delete('tab_user', ['id_user' => $id_user]);
    }
}