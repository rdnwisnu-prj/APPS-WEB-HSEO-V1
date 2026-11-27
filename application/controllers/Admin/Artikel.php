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
    protected $seo = true;
    protected $cols = [['Judul', 'judul_artikel'], ['Kategori', 'nama_kategori'], ['Penulis', 'penulis'], ['Tanggal', 'tgl_pub_artikel', 'tgl']];
    protected $rules = [
        ['judul_artikel', 'Judul', 'required|max_length[255]'],
        ['kategori_artikel', 'Kategori', 'required|integer'],
        ['id_training', 'Pelatihan terkait', 'integer'],
        ['tgl_pub_artikel', 'Tanggal', 'required'],
        ['konten_artikel', 'Konten', 'required'],
    ];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Artikel_model');
        $kat = array_column($this->db->order_by('nama_kategori')->get('tab_artikel_kategori')->result_array(), 'nama_kategori', 'id_kategori');
        $tr = ['' => '- Umum -'] + array_column($this->db->select('id_training, judul_training')->order_by('judul_training')->get('tab_training')->result_array(), 'judul_training', 'id_training');
        $this->fields = [
            ['judul_artikel', 'Judul', 'input', ['required' => 1]],
            ['kategori_artikel', 'Kategori', 'select', ['opts' => $kat, 'col' => 4, 'required' => 1, 'empty' => '- Pilih kategori -']],
            ['id_training', 'Pelatihan terkait', 'select', ['opts' => $tr, 'col' => 4]],
            ['tgl_pub_artikel', 'Tanggal publikasi', 'date', ['required' => 1, 'col' => 4, 'default' => date('Y-m-d')]],
            ['konten_artikel', 'Konten', 'textarea', ['required' => 1, 'rows' => 10]],
        ];
    }

    protected function rows()
    {
        return $this->Artikel_model->adminList();
    }
}
