<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Manajemen menu & submenu sidebar (implementasi dari Setting/Menu). */
class Menu extends Admin_Controller
{
    const SUPERADMIN = 1;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Menu_model', 'menu_model');
    }

    private function base($extra = [])
    {
        return $extra + [
            'title'     => 'Admin Cakra Training Center | Setting Menu',
            'header'    => 'Komponen',
            'subheader' => 'Pengaturan',
            'menus'     => $this->menu_model->getData(),
        ];
    }

    private function menuRules()
    {
        $this->form_validation->set_rules('header', 'Header', 'max_length[50]');
        $this->form_validation->set_rules('nama_menu', 'Nama Menu', 'required|max_length[50]');
        $this->form_validation->set_rules('icon_menu', 'Icon Menu', 'required|max_length[50]');
        $this->form_validation->set_rules('url_menu', 'Url Menu', 'max_length[25]');
        $this->form_validation->set_rules('segment_menu', 'Url Segment', 'max_length[10]');
        $this->form_validation->set_rules('order_menu', 'Urutan', 'required|integer');
        $this->form_validation->set_rules('is_dropdown', 'Dropdown', 'in_list[0,1]');
    }

    private function menuInput()
    {
        $data = [];
        foreach (['header', 'nama_menu', 'icon_menu', 'url_menu', 'segment_menu'] as $k) {
            $data[$k] = (string) $this->input->post($k, true);
        }
        $data['order_menu'] = (int) $this->input->post('order_menu');
        $data['is_dropdown'] = (int) $this->input->post('is_dropdown') === 1 ? 1 : 0;
        return $data;
    }

    public function index()
    {
        $this->shell('admin_v2/setting/menu', $this->base());
    }

    public function create()
    {
        $this->postOnly();
        $this->menuRules();
        if ($this->form_validation->run() === false) {
            return $this->shell('admin_v2/setting/menu', $this->base(['errors' => validation_errors()]));
        }
        $id = $this->menu_model->storeData($this->menuInput());
        // Menu baru otomatis dapat akses superadmin agar muncul di sidebar.
        $this->db->insert('tab_access', ['role_id' => self::SUPERADMIN, 'menu_access' => (int) $id, 'submenu_access' => 0, 'access' => 1]);
        $this->session->set_flashdata('flash', 'Ditambahkan');
        redirect('Admin/Menu');
    }

    public function edit($id_menu = 0)
    {
        $edit = $this->menu_model->getMenusById((int) $id_menu);
        if (!$edit) {
            show_404();
        }
        $this->shell('admin_v2/setting/menu', $this->base(['edit_data' => $edit]));
    }

    public function update()
    {
        $this->postOnly();
        $id_menu = (int) $this->input->post('id_menu');
        $edit = $this->menu_model->getMenusById($id_menu);
        if (!$edit) {
            show_404();
        }
        $this->menuRules();
        if ($this->form_validation->run() === false) {
            return $this->shell('admin_v2/setting/menu', $this->base(['edit_data' => $edit, 'errors' => validation_errors()]));
        }
        $this->menu_model->editData($id_menu, $this->menuInput());
        $this->session->set_flashdata('flash', 'Diperbarui');
        redirect('Admin/Menu');
    }

    public function destroy($id = 0)
    {
        $this->postOnly();
        $id = (int) $id;
        $this->db->trans_start();
        $this->db->delete('tab_access', ['menu_access' => $id]);
        $this->menu_model->deleteData($id);
        $this->db->trans_complete();
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Admin/Menu');
    }

    /* ---------------- Submenu ---------------- */

    private function subData($id_menu, $extra = [])
    {
        $menu = $this->menu_model->getMenusById((int) $id_menu);
        if (!$menu) {
            show_404();
        }
        return $extra + [
            'title'   => 'Admin Cakra Training Center | Setting Sub Menu',
            'header'  => 'Sub Menu',
            'menu'    => $menu,
            'submenu' => $this->menu_model->getSubmenu((int) $id_menu),
            'id_menu' => (int) $id_menu,
        ];
    }

    private function subRules()
    {
        $this->form_validation->set_rules('nama_submenu', 'Nama Sub Menu', 'required|max_length[100]');
        $this->form_validation->set_rules('url_submenu', 'Url Sub Menu', 'required|max_length[100]');
        $this->form_validation->set_rules('segment_submenu', 'Url Segment Sub Menu', 'required|max_length[100]');
        $this->form_validation->set_rules('order_submenu', 'Urutan Sub Menu', 'required|integer');
    }

    public function Submenu($id_menu = 0)
    {
        $this->shell('admin_v2/setting/submenu', $this->subData($id_menu));
    }

    public function StoreSubmenu($id_menu = 0)
    {
        $this->postOnly();
        $data = $this->subData($id_menu);
        $this->subRules();
        if ($this->form_validation->run() === false) {
            return $this->shell('admin_v2/setting/submenu', $data + ['errors' => validation_errors()]);
        }
        $this->menu_model->insertSubMenu((int) $id_menu);
        $this->session->set_flashdata('flash', 'Ditambahkan');
        redirect('Admin/Menu/Submenu/' . (int) $id_menu);
    }

    public function EditSubmenu($id_menu = 0, $id_submenu = 0)
    {
        $edit = $this->menu_model->getDetailSubmenu((int) $id_submenu);
        if (!$edit || (int) $edit['menu_id'] !== (int) $id_menu) {
            show_404();
        }
        $this->shell('admin_v2/setting/submenu', $this->subData($id_menu, ['edit_data' => $edit]));
    }

    public function UpdateSubmenu($id_menu = 0)
    {
        $this->postOnly();
        $id_submenu = (int) $this->input->post('id_submenu');
        $edit = $this->menu_model->getDetailSubmenu($id_submenu);
        if (!$edit || (int) $edit['menu_id'] !== (int) $id_menu) {
            show_404();
        }
        $this->subRules();
        if ($this->form_validation->run() === false) {
            return $this->shell('admin_v2/setting/submenu', $this->subData($id_menu, ['edit_data' => $edit, 'errors' => validation_errors()]));
        }
        $this->menu_model->updateSubMenu($id_submenu, [
            'nama_submenu'    => $this->input->post('nama_submenu', true),
            'url_submenu'     => $this->input->post('url_submenu', true),
            'segment_submenu' => $this->input->post('segment_submenu', true),
            'order_submenu'   => (int) $this->input->post('order_submenu'),
        ]);
        $this->session->set_flashdata('flash', 'Diperbarui');
        redirect('Admin/Menu/Submenu/' . (int) $id_menu);
    }

    public function DeleteSubmenu($id_menu = 0, $id_submenu = 0)
    {
        $this->postOnly();
        $sub = $this->menu_model->getDetailSubmenu((int) $id_submenu);
        if (!$sub || (int) $sub['menu_id'] !== (int) $id_menu) {
            show_404();
        }
        $this->db->trans_start();
        $this->db->delete('tab_access', ['submenu_access' => (int) $id_submenu]);
        $this->menu_model->deleteSubMenu((int) $id_submenu);
        $this->db->trans_complete();
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Admin/Menu/Submenu/' . (int) $id_menu);
    }
}
