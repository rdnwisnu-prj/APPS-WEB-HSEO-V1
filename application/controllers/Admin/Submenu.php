<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Submenu sidebar (untuk menu dropdown). Akses mengikuti modul Menu. */
class Submenu extends Admin_Konten_Controller
{
    protected $key = 'submenu';
    protected $judul = 'Submenu';
    protected $cols = [['Menu induk', 'menu_id'], ['Submenu', 'nama_submenu'], ['URL', 'url_submenu'], ['Urutan', 'order_submenu']];
    protected $rules = [['menu_id', 'Menu induk', 'required|integer'], ['nama_submenu', 'Nama', 'required|max_length[100]'], ['url_submenu', 'URL', 'required|max_length[100]']];

    public function __construct()
    {
        parent::__construct();
        $induk = array_column($this->db->where('is_dropdown', 1)->get('tab_menu')->result_array(), 'nama_menu', 'id_menu');
        $this->fields = [
            ['menu_id', 'Menu induk (dropdown)', 'select', ['opts' => $induk, 'required' => 1, 'col' => 6]],
            ['nama_submenu', 'Nama submenu', 'input', ['required' => 1, 'col' => 6]],
            ['url_submenu', 'URL', 'input', ['required' => 1, 'col' => 6]],
            ['segment_submenu', 'Segmen', 'input', ['col' => 3]],
            ['order_submenu', 'Urutan', 'number', ['col' => 3, 'default' => 0]],
        ];
    }
}
