<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Role extends Admin_Konten_Controller
{
    protected $key = 'role';
    protected $judul = 'Manajemen Role / Akses';
    protected $cols = [['ID', 'id_role'], ['Nama Role', 'nama_role']];
    protected $rowLinks = [['Atur Akses Menu', 'Admin/Role/akses/{id}', 'ti-shield-lock']];
    protected $rules = [['nama_role', 'Nama role', 'required|max_length[100]']];

    public function __construct()
    {
        parent::__construct();
        $this->fields = [['nama_role', 'Nama role', 'input', ['required' => 1]]];
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        if ((int) $id === 1) {
            return $this->back('Admin/Role', null, 'Role Superadmin tidak boleh dihapus.');
        }
        if ($this->db->where('role_id', (int) $id)->count_all_results('tab_user') > 0) {
            return $this->back('Admin/Role', null, 'Role masih dipakai user.');
        }
        $this->db->delete('tab_access', ['role_id' => (int) $id]);
        parent::delete($id);
    }

    /** Matriks akses menu per role. */
    public function akses($id = 0)
    {
        $role = $this->Konten_model->find('role', $id);
        if (!$role) {
            show_404();
        }
        $granted = array_column($this->db->get_where('tab_access', ['role_id' => (int) $id, 'access' => 1])->result_array(), 'menu_access');
        $data = [
            'role' => $role,
            'menus' => $this->db->order_by('order_menu')->get('tab_menu')->result_array(),
            'granted' => array_map('intval', $granted),
            'locked' => (int) $id === 1,
        ];
        $data['page_actions'] = '<a class="btn btn-outline-light border" href="' . base_url('Admin/Role') . '">Kembali</a>';
        $this->page('admin_v2/role/akses', $data, 'Akses: ' . $role['nama_role']);
    }

    public function akses_save($id = 0)
    {
        $this->postOnly();
        $id = (int) $id;
        if ($id === 1) {
            return $this->back('Admin/Role', null, 'Akses Superadmin tidak dapat diubah.');
        }
        if (!$this->Konten_model->find('role', $id)) {
            show_404();
        }
        $ids = array_map('intval', (array) $this->input->post('menu'));
        $valid = array_column($this->db->select('id_menu')->get('tab_menu')->result_array(), 'id_menu');
        $this->db->trans_start();
        $this->db->delete('tab_access', ['role_id' => $id]);
        foreach (array_intersect($ids, $valid) as $m) {
            $sub = array_column($this->db->select('id_submenu')->get_where('tab_submenu', ['menu_id' => $m])->result_array(), 'id_submenu');
            $this->db->insert('tab_access', ['role_id' => $id, 'menu_access' => $m, 'submenu_access' => implode(',', $sub) ?: 0, 'access' => 1]);
        }
        $this->db->trans_complete();
        $this->back('Admin/Role', 'Akses role disimpan.');
    }
}
