<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Manajemen role & matriks akses menu (implementasi dari Setting/Role). */
class Role extends Admin_Controller
{
    const SUPERADMIN = 1;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Role_model', 'role');
    }

    private function json($data)
    {
        $this->output->set_content_type('application/json')->set_output(json_encode($data));
    }

    public function index()
    {
        $this->shell('admin_v2/setting/role', [
            'title'     => 'Admin Cakra Training Center | Setting Role',
            'header'    => 'Setting & Report',
            'subheader' => 'Role & Access',
            'roles'     => $this->role->getData(),
        ]);
    }

    public function store()
    {
        $this->postOnly();
        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|max_length[100]');
        if ($this->form_validation->run() === false) {
            return $this->json(['status' => 'error', 'message' => strip_tags(validation_errors())]);
        }
        $this->role->storeData(['nama_role' => $this->input->post('nama_role', true)]);
        $this->json(['status' => 'success', 'message' => 'Data berhasil ditambahkan']);
    }

    public function update()
    {
        $this->postOnly();
        $id_role = (int) $this->input->post('id_role');
        if (!$this->role->getRoleById($id_role)) {
            show_404();
        }
        $this->form_validation->set_rules('nama_role', 'Nama Role', 'required|max_length[100]');
        if ($this->form_validation->run() === false) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
        } else {
            $this->role->updateData($id_role, ['nama_role' => $this->input->post('nama_role', true)]);
            $this->session->set_flashdata('flash', 'Diperbarui');
        }
        redirect('Admin/Role');
    }

    public function getRoleById($id_role = 0)
    {
        $this->json($this->role->getRoleById((int) $id_role));
    }

    public function destroy($id_role = 0)
    {
        $this->postOnly();
        $id_role = (int) $id_role;
        if ($id_role === self::SUPERADMIN) {
            return $this->back('Admin/Role', null, 'Role Superadmin tidak boleh dihapus.');
        }
        if ($this->db->where('role_id', $id_role)->count_all_results('tab_user') > 0) {
            return $this->back('Admin/Role', null, 'Role masih dipakai user.');
        }
        $this->db->trans_start();
        $this->db->delete('tab_access', ['role_id' => $id_role]);
        $this->role->deleteData($id_role);
        $this->db->trans_complete();
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Admin/Role');
    }

    /** Daftar menu/submenu beserta status akses role (dipakai panel Access). */
    public function getMenuAccess($role_id = 0)
    {
        $role_id = (int) $role_id;
        $rows = $this->db->get_where('tab_access', ['role_id' => $role_id, 'access' => 1])->result_array();
        $menuOk = [];
        $subOk = [];
        foreach ($rows as $r) {
            $menuOk[(int) $r['menu_access']] = true;
            foreach (explode(',', (string) $r['submenu_access']) as $s) {
                if ((int) $s) {
                    $subOk[(int) $s] = true;
                }
            }
        }

        $out = [];
        foreach ($this->db->order_by('order_menu')->get('tab_menu')->result_array() as $menu) {
            $item = [
                'menu_id'     => (int) $menu['id_menu'],
                'menu_header' => $menu['header'],
                'menu_name'   => $menu['nama_menu'],
                'submenus'    => [],
            ];
            $subs = $this->db->order_by('order_submenu')->get_where('tab_submenu', ['menu_id' => $menu['id_menu']])->result_array();
            foreach ($subs as $s) {
                $item['submenus'][] = [
                    'submenu_id'   => (int) $s['id_submenu'],
                    'submenu_name' => $s['nama_submenu'],
                    'has_access'   => isset($subOk[(int) $s['id_submenu']]),
                ];
            }
            if (!$subs) {
                $item['has_access'] = isset($menuOk[(int) $menu['id_menu']]);
            }
            $out[] = $item;
        }
        $this->json($out);
    }

    /** Simpan ulang akses role: satu baris per menu (tanpa submenu) atau per submenu. */
    public function saveAccess()
    {
        $this->postOnly();
        $role_id = (int) $this->input->post('role_id');
        if ($role_id === self::SUPERADMIN) {
            return $this->json(['status' => 'error', 'message' => 'Akses Superadmin tidak dapat diubah.']);
        }
        if ($role_id === (int) $this->session->userdata('role_id')) {
            return $this->json(['status' => 'error', 'message' => 'Tidak dapat mengubah akses role sendiri.']);
        }
        if (!$this->role->getRoleById($role_id)) {
            return $this->json(['status' => 'error', 'message' => 'Role tidak ditemukan.']);
        }

        $validMenu = array_flip(array_map('intval', array_column($this->db->select('id_menu')->get('tab_menu')->result_array(), 'id_menu')));
        $subParent = array_map('intval', array_column($this->db->select('id_submenu, menu_id')->get('tab_submenu')->result_array(), 'menu_id', 'id_submenu'));

        $rows = [];
        foreach ((array) $this->input->post('access_data') as $a) {
            $m = (int) ($a['menu_id'] ?? 0);
            $s = (int) ($a['submenu_id'] ?? 0);
            if (!isset($validMenu[$m]) || ($s && ($subParent[$s] ?? 0) !== $m)) {
                continue;
            }
            $rows[$m . '-' . $s] = ['role_id' => $role_id, 'menu_access' => $m, 'submenu_access' => $s, 'access' => 1];
        }

        $this->db->trans_start();
        $this->db->delete('tab_access', ['role_id' => $role_id]);
        if ($rows) {
            $this->db->insert_batch('tab_access', array_values($rows));
        }
        $this->db->trans_complete();

        $this->json($this->db->trans_status()
            ? ['status' => 'success', 'message' => 'Berhasil Update Access']
            : ['status' => 'error', 'message' => 'Gagal menyimpan akses.']);
    }
}
