<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Banner extends Admin_Konten_Controller
{
    protected $key = 'banner';
    protected $judul = 'Banner & Promo';
    protected $imgField = 'gambar';
    protected $imgFolder = 'banner';
    protected $cols = [['Tipe', 'tipe'], ['Judul', 'judul'], ['Link', 'link'], ['Mulai', 'mulai'], ['Selesai', 'selesai'], ['Aktif', 'aktif']];
    protected $rules = [['judul', 'Judul', 'required|max_length[150]'], ['tipe', 'Tipe', 'required|in_list[hero,promo,earlybird]']];

    public function __construct()
    {
        $this->fields = [
            ['tipe', 'Tipe', 'select', ['opts' => ['hero' => 'Hero (beranda atas)', 'earlybird' => 'Early Bird', 'promo' => 'Promo'], 'col' => 6]],
            ['urutan', 'Urutan', 'number', ['col' => 6, 'default' => 0]],
            ['judul', 'Judul', 'input', ['required' => 1]],
            ['subjudul', 'Sub judul', 'textarea', ['rows' => 2]],
            ['label_tombol', 'Label tombol', 'input', ['col' => 6]],
            ['link', 'Link tombol', 'input', ['col' => 6, 'hint' => 'Mis. jadwal, daftar, atau URL penuh.']],
            ['mulai', 'Tayang mulai', 'date', ['col' => 6]],
            ['selesai', 'Tayang sampai', 'date', ['col' => 6]],
            ['aktif', 'Aktif', 'check', ['default' => 1]],
        ];
        parent::__construct();
    }
}
