<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Menu extends Admin_Konten_Controller
{
    protected $key = 'menu';
    protected $judul = 'Manajemen Menu';
    protected $cols = [['Grup', 'header'], ['Menu', 'nama_menu'], ['URL', 'url_menu'], ['Urutan', 'order_menu']];
    protected $rowLinks = [['Kelola Submenu', 'Admin/Submenu', 'ti-list']];
    protected $rules = [
        ['nama_menu', 'Nama menu', 'required|max_length[50]'],
        ['header', 'Grup', 'required|max_length[50]'],
        ['url_menu', 'URL', 'required|max_length[25]'],
        ['icon_menu', 'Ikon', 'required|max_length[50]'],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->fields = [
            ['header', 'Grup / header sidebar', 'input', ['required' => 1, 'col' => 6, 'hint' => 'Mis. Master Konten']],
            ['nama_menu', 'Nama menu', 'input', ['required' => 1, 'col' => 6]],
            ['url_menu', 'URL (relatif)', 'input', ['required' => 1, 'col' => 6, 'hint' => 'Mis. Admin/Testimonial (maks 25 karakter)']],
            ['icon_menu', 'Ikon (kelas Tabler)', 'input', ['required' => 1, 'col' => 6, 'default' => 'ti ti-circle']],
            ['segment_menu', 'Segmen', 'input', ['col' => 4, 'hint' => 'Opsional, maks 10']],
            ['order_menu', 'Urutan', 'number', ['col' => 4, 'default' => 0]],
            ['is_dropdown', 'Dropdown (punya submenu)', 'check', ['col' => 4]],
        ];
    }

    /** Menu baru otomatis dapat akses superadmin agar muncul di sidebar. */
    protected function afterSave($id, $isNew)
    {
        if ($isNew) {
            $this->db->insert('tab_access', ['role_id' => 1, 'menu_access' => (int) $id, 'submenu_access' => 0, 'access' => 1]);
        }
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $this->db->delete('tab_access', ['menu_access' => (int) $id]);
        $this->db->delete('tab_submenu', ['menu_id' => (int) $id]);
        parent::delete($id);
    }
}
