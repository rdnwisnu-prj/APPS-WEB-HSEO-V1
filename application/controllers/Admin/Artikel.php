<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends Admin_Konten_Controller
{
    protected $key = 'artikel';
    protected $judul = 'Artikel Pelatihan';
    protected $imgField = 'photo_artikel';
    protected $imgFolder = 'artikel/photo';
    protected $imgExtra = ['banner_artikel' => 'artikel/banner'];
    protected $setAdmin = 'admin_id';
    protected $cols = [['Judul', 'judul_artikel'], ['Tanggal', 'tgl_pub_artikel']];
    protected $rules = [['judul_artikel', 'Judul', 'required|max_length[255]'], ['konten_artikel', 'Konten', 'required'], ['tgl_pub_artikel', 'Tanggal', 'required']];

    public function __construct()
    {
        parent::__construct();
        $kat = array_column($this->db->get('tab_artikel_kategori')->result_array(), 'nama_kategori', 'id_kategori');
        $tr = ['' => '- Umum -'] + array_column($this->db->select('id_training, judul_training')->order_by('judul_training')->get('tab_training')->result_array(), 'judul_training', 'id_training');
        $this->fields = [
            ['judul_artikel', 'Judul', 'input', ['required' => 1]],
            ['kategori_artikel', 'Kategori', 'select', ['opts' => $kat, 'col' => 4]],
            ['id_training', 'Pelatihan terkait', 'select', ['opts' => $tr, 'col' => 4]],
            ['tgl_pub_artikel', 'Tanggal publikasi', 'date', ['required' => 1, 'col' => 4, 'default' => date('Y-m-d')]],
            ['konten_artikel', 'Konten', 'textarea', ['required' => 1, 'rows' => 10]],
            ['title', 'SEO: Judul halaman', 'input', ['col' => 6]],
            ['meta_keyword', 'SEO: Keyword', 'input', ['col' => 6]],
            ['meta_desc', 'SEO: Deskripsi', 'textarea', ['rows' => 2]],
        ];
    }
}
