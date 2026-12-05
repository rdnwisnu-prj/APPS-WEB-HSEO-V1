<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Basis controller admin v2 (Tabler UI). Semua controller modul training/konten extends ini. */
class Admin_Controller extends CI_Controller
{
    protected $menu = '';

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        check_role('admin');
        check_role_access();
        $this->load->helper('adminui');
        $this->load->library('form_validation');
    }

    /** Render dalam layout admin_v2. */
    protected function page($view, $data = [], $title = '')
    {
        $data['page_title'] = $title ?: ($data['page_title'] ?? 'Admin');
        $data['menu'] = $this->menu;
        $data['flash_ok'] = $this->session->flashdata('success');
        $data['flash_err'] = $data['flash_err'] ?? $this->session->flashdata('error');
        $data['admin_nama'] = $this->session->userdata('nama') ?: 'Administrator';
        $this->load->view('admin_v2/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('admin_v2/layout/footer', $data);
    }

    /** Render view bergaya Setting (view memiliki page-wrapper sendiri) dalam shell templates/*. */
    protected function shell($view, $data = [])
    {
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view($view, $data);
        $this->load->view('templates/footer');
    }

    protected function back($to, $ok = null, $err = null)
    {
        if ($ok) {
            $this->session->set_flashdata('success', $ok);
        }
        if ($err) {
            $this->session->set_flashdata('error', $err);
        }
        redirect($to);
    }

    protected function postOnly()
    {
        if ($this->input->method() !== 'post') {
            show_error('Metode tidak diizinkan', 405);
        }
    }
}

/**
 * CRUD generik untuk konten dinamis (banner, testimonial, statistik).
 * Subclass mengisi $key (kunci Konten_model::TABLES), $judul, $fields, $cols, $imgField/$imgFolder.
 */
abstract class Admin_Konten_Controller extends Admin_Controller
{
    protected $key;
    protected $judul;
    protected $fields = [];   // [name, label, type(input|number|date|textarea|select|check), opts]
    protected $cols = [];     // [label, field]
    protected $imgField = null;
    protected $imgFolder = '';
    protected $imgExtra = []; // [field => folder] gambar tambahan (mis. banner)
    protected $rowLinks = []; // [[label, 'Admin/X/y/{id}', icon]] aksi tambahan per baris
    protected $setAdmin = null; // kolom yang diisi id admin login saat tambah
    protected $rules = [];    // [field, label, rules]
    protected $seo = false;   // true = tampilkan card "Pengaturan SEO" (kolom title/meta_keyword/meta_desc)
    protected $offcanvas = false; // true = tambah/ubah dibuka di offcanvas (assets/js/offcanvas-crud.js)

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Konten_model');
        $this->menu = $this->key;
    }

    protected function pk()
    {
        return Konten_model::TABLES[$this->key][1];
    }

    public function index()
    {
        $data = ['rows' => $this->rows(), 'cols' => $this->cols, 'cls' => get_class($this), 'pk' => $this->pk(), 'img' => $this->imgField, 'imgFolder' => $this->imgFolder, 'rowLinks' => $this->rowLinks, 'offcanvas' => $this->offcanvas];
        $data['page_actions'] = '<a class="btn btn-primary' . ($this->offcanvas ? ' js-oc' : '') . '" href="' . base_url('Admin/' . get_class($this) . '/form') . '"><i class="ti ti-plus"></i> Tambah</a>';
        $this->page('admin_v2/konten/index', $data, $this->judul);
    }

    /** Data tabel index; subclass boleh override (mis. JOIN/hitung relasi). */
    protected function rows()
    {
        return $this->Konten_model->all($this->key);
    }

    public function form($id = 0)
    {
        $row = $id ? $this->Konten_model->find($this->key, $id) : [];
        if ($id && !$row) {
            show_404();
        }
        $this->renderForm($row);
    }

    protected function renderForm($row, $err = null)
    {
        $data = ['row' => $row, 'fields' => $this->fields, 'pk' => $this->pk(), 'cls' => get_class($this), 'img' => $this->imgField, 'imgFolder' => $this->imgFolder, 'imgExtra' => $this->imgExtra, 'seo' => $this->seo];
        if ($err) {
            $data['flash_err'] = $err;
        }
        $this->page('admin_v2/konten/form', $data, $this->judul);
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post($this->pk());
        foreach ($this->rules as $r) {
            $this->form_validation->set_rules($r[0], $r[1], $r[2]);
        }
        if ($this->form_validation->run() === false) {
            return $this->renderForm($id ? $this->Konten_model->find($this->key, $id) : []);
        }
        $old = $id ? $this->Konten_model->find($this->key, $id) : null;
        if ($id && !$old) {
            show_404();
        }
        $data = [];
        foreach ($this->fields as $f) {
            $v = $this->input->post($f[0], true);
            $t = $f[2];
            if ($t === 'number') {
                $v = ($v === '' || $v === null) ? null : (int) $v;
            } elseif ($t === 'check') {
                $v = (int) $v;
            } elseif ($t === 'date' || $t === 'select') {
                $v = $v ?: null;
            }
            $data[$f[0]] = $v;
        }
        if ($this->seo) {
            $data = array_merge($data, seo_post());
        }
        // Gambar: upload dulu, file lama baru dihapus setelah DB tersimpan.
        $images = $this->imgField ? [$this->imgField => $this->imgFolder] : [];
        $images += $this->imgExtra;
        $baru = [];
        $hapusLama = [];
        foreach ($images as $field => $folder) {
            $file = upload_gambar($field, $folder, $err);
            if ($file === false) {
                foreach ($baru as $fl => $nama) {
                    hapus_gambar($images[$fl], $nama);
                }
                return $this->renderForm($old ?: [], 'Upload gambar gagal: ' . $err);
            }
            if ($file) {
                $data[$field] = $baru[$field] = $file;
                if ($old && !empty($old[$field])) {
                    $hapusLama[$folder][] = $old[$field];
                }
            } elseif (!$id) {
                $data[$field] = ''; // kolom gambar NOT NULL tanpa default
            }
        }
        if ($this->setAdmin && !$id) {
            $data[$this->setAdmin] = (int) $this->session->userdata('id_admin');
        }
        $newId = $this->Konten_model->save($this->key, $id, $data);
        foreach ($hapusLama as $folder => $files) {
            foreach ($files as $nama) {
                hapus_gambar($folder, $nama);
            }
        }
        $this->afterSave($newId, !$id);
        $this->back('Admin/' . get_class($this), $this->judul . ' disimpan.');
    }

    /** Hook subclass setelah simpan sukses. */
    protected function afterSave($id, $isNew)
    {
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $row = $this->Konten_model->find($this->key, $id);
        if ($row && $this->imgField) {
            hapus_gambar($this->imgFolder, $row[$this->imgField]);
        }
        if ($row) {
            foreach ($this->imgExtra as $field => $folder) {
                hapus_gambar($folder, $row[$field]);
            }
        }
        $this->Konten_model->remove($this->key, $id);
        $this->back('Admin/' . get_class($this), 'Data dihapus.');
    }
}
