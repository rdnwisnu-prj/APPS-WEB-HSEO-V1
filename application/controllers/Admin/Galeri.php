<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends Admin_Konten_Controller
{
    protected $key = 'galeri';
    protected $judul = 'Galeri';
    protected $imgField = 'banner_galeri';
    protected $imgFolder = 'galeri/banner';
    protected $cols = [['Nama Galeri', 'nama_galeri'], ['Tanggal', 'tgl_galeri']];
    protected $rowLinks = [['Kelola Foto', 'Admin/Foto/index/{id}', 'ti-photo']];
    protected $rules = [['nama_galeri', 'Nama galeri', 'required|max_length[200]'], ['tgl_galeri', 'Tanggal', 'required']];

    public function __construct()
    {
        parent::__construct();
        $this->fields = [
            ['nama_galeri', 'Nama galeri', 'input', ['required' => 1]],
            ['tgl_galeri', 'Tanggal', 'date', ['required' => 1, 'default' => date('Y-m-d')]],
            ['title', 'SEO: Judul halaman', 'input', ['col' => 6]],
            ['meta_keyword', 'SEO: Keyword', 'input', ['col' => 6]],
            ['meta_desc', 'SEO: Deskripsi', 'textarea', ['rows' => 2]],
        ];
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        foreach ($this->db->get_where('tab_foto_galeri', ['galeri_id' => (int) $id])->result_array() as $f) {
            hapus_gambar('galeri/foto', $f['foto']);
        }
        $this->db->delete('tab_foto_galeri', ['galeri_id' => (int) $id]);
        parent::delete($id);
    }
}
