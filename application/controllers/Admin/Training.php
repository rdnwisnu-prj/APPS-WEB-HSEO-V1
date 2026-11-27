<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Training extends Admin_Controller
{
    protected $menu = 'training';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Training_model');
    }

    /** Kolom SEO tab_training ada setelah migrasi 2026_11_seo_dokumentasi.sql dijalankan. */
    private function seoReady()
    {
        return $this->db->field_exists('meta_desc', 'tab_training');
    }

    public function index()
    {
        $data['rows'] = $this->Training_model->adminList();
        $data['page_actions'] = '<a class="btn btn-primary" href="' . base_url('Admin/Training/form') . '"><i class="ti ti-plus"></i> Tambah Pelatihan</a>';
        $this->page('admin_v2/training/index', $data, 'Pelatihan');
    }

    public function form($id = 0)
    {
        $row = $id ? $this->Training_model->getById($id) : [];
        if ($id && !$row) {
            show_404();
        }
        $data['row'] = $row;
        $data['kategori'] = array_column($this->Training_model->kategoriAll(), 'nama_kategori', 'id_kategori');
        $data['seo'] = $this->seoReady();
        $this->page('admin_v2/training/form', $data, $id ? 'Ubah Pelatihan' : 'Tambah Pelatihan');
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post('id_training');
        $this->form_validation->set_rules('judul_training', 'Judul', 'required|max_length[200]');
        $this->form_validation->set_rules('id_kategori', 'Kategori', 'required|integer');
        $this->form_validation->set_rules('metode', 'Metode', 'required|in_list[offline,online,hybrid]');
        $this->form_validation->set_rules('harga_normal', 'Harga normal', 'integer');
        $this->form_validation->set_rules('harga_earlybird', 'Harga early bird', 'integer');
        if ($this->form_validation->run() === false) {
            $row = $id ? $this->Training_model->getById($id) : [];
            $data['row'] = $row;
            $data['kategori'] = array_column($this->Training_model->kategoriAll(), 'nama_kategori', 'id_kategori');
            $data['seo'] = $this->seoReady();
            return $this->page('admin_v2/training/form', $data, $id ? 'Ubah Pelatihan' : 'Tambah Pelatihan');
        }

        $old = $id ? $this->Training_model->getById($id) : null;
        $gambar = upload_gambar('gambar', 'training', $err);
        if ($gambar === false) {
            return $this->back('Admin/Training/form/' . ($id ?: ''), null, 'Upload gambar gagal: ' . $err);
        }

        $int = function ($k) { $v = $this->input->post($k); return $v === '' || $v === null ? null : (int) $v; };
        $judul = trim($this->input->post('judul_training'));
        $slugIn = trim((string) $this->input->post('slug_training'));
        $data = [
            'id_kategori' => (int) $this->input->post('id_kategori'),
            'judul_training' => $judul,
            'slug_training' => $this->Training_model->slugUnik($slugIn !== '' ? $slugIn : ($old ? $old['slug_training'] : $judul), $id),
            'ringkasan' => $this->input->post('ringkasan'),
            'deskripsi' => $this->input->post('deskripsi'),
            'tujuan' => $this->input->post('tujuan'),
            'materi' => $this->input->post('materi'),
            'persyaratan' => $this->input->post('persyaratan'),
            'fasilitas' => $this->input->post('fasilitas'),
            'durasi' => $this->input->post('durasi'),
            'metode' => $this->input->post('metode'),
            'sertifikasi' => $this->input->post('sertifikasi') ?: 'Kemnaker RI',
            'harga_normal' => $int('harga_normal'),
            'harga_earlybird' => $int('harga_earlybird'),
            'earlybird_sampai' => $this->input->post('earlybird_sampai') ?: null,
            'unggulan' => (int) $this->input->post('unggulan'),
            'aktif' => (int) $this->input->post('aktif'),
            'urutan' => (int) $this->input->post('urutan'),
        ];
        if ($this->seoReady()) {
            $data = array_merge($data, seo_post());
        }
        if ($gambar) {
            $data['gambar'] = $gambar;
        }
        $data[$id ? 'updated_by' : 'created_by'] = $this->session->userdata('id_admin');
        $this->Training_model->save($id, $data);
        if ($gambar && $old) {
            hapus_gambar('training', $old['gambar']); // setelah DB tersimpan
        }
        $this->back('Admin/Training', 'Pelatihan disimpan.');
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $this->Training_model->deleteTraining($id);
        $this->back('Admin/Training', 'Pelatihan dihapus.');
    }
}
