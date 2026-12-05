<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class TrainingKategori extends Admin_Controller
{
    protected $menu = 'kategori';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Training_model');
    }

    public function index()
    {
        $data['rows'] = $this->Training_model->kategoriAll();
        $data['page_actions'] = '<a class="btn btn-primary js-oc" href="' . base_url('Admin/TrainingKategori/form') . '"><i class="ti ti-plus"></i> Tambah Kategori</a>';
        $this->page('admin_v2/kategori/index', $data, 'Kategori Pelatihan');
    }

    public function form($id = 0)
    {
        $row = $id ? $this->Training_model->kategoriById($id) : [];
        if ($id && !$row) {
            show_404();
        }
        $this->page('admin_v2/kategori/form', ['row' => $row], $id ? 'Ubah Kategori' : 'Tambah Kategori');
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post('id_kategori');
        $this->form_validation->set_rules('nama_kategori', 'Nama kategori', 'required|max_length[100]');
        if ($this->form_validation->run() === false) {
            return $this->page('admin_v2/kategori/form', ['row' => $id ? $this->Training_model->kategoriById($id) : []], 'Kategori');
        }
        $nama = trim($this->input->post('nama_kategori'));
        $slug = make_slug($nama);
        $i = 2;
        while ($this->db->where('slug_kategori', $slug)->where('id_kategori !=', $id)->count_all_results('tab_training_kategori') > 0) {
            $slug = make_slug($nama) . '-' . $i++;
        }
        $this->Training_model->kategoriSave($id, [
            'nama_kategori' => $nama,
            'slug_kategori' => $slug,
            'deskripsi_kategori' => $this->input->post('deskripsi_kategori'),
            'urutan' => (int) $this->input->post('urutan'),
            'aktif' => (int) $this->input->post('aktif'),
        ]);
        $this->back('Admin/TrainingKategori', 'Kategori disimpan.');
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        if ($this->Training_model->kategoriPunyaTraining($id)) {
            return $this->back('Admin/TrainingKategori', null, 'Kategori masih dipakai pelatihan. Pindahkan atau hapus pelatihannya dulu.');
        }
        $this->Training_model->kategoriDelete($id);
        $this->back('Admin/TrainingKategori', 'Kategori dihapus.');
    }
}
