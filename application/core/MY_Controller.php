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
        $data['flash_err'] = $this->session->flashdata('error');
        $data['admin_nama'] = $this->session->userdata('nama') ?: 'Administrator';
        $this->load->view('admin_v2/layout/header', $data);
        $this->load->view($view, $data);
        $this->load->view('admin_v2/layout/footer', $data);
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
        $data = ['rows' => $this->Konten_model->all($this->key), 'cols' => $this->cols, 'cls' => get_class($this), 'pk' => $this->pk(), 'img' => $this->imgField, 'imgFolder' => $this->imgFolder, 'rowLinks' => $this->rowLinks];
        $data['page_actions'] = '<a class="btn btn-primary" href="' . base_url('Admin/' . get_class($this) . '/form') . '"><i class="ti ti-plus"></i> Tambah</a>';
        $this->page('admin_v2/konten/index', $data, $this->judul);
    }

    public function form($id = 0)
    {
        $row = $id ? $this->Konten_model->find($this->key, $id) : [];
        if ($id && !$row) {
            show_404();
        }
        $this->renderForm($row);
    }

    protected function renderForm($row)
    {
        $this->page('admin_v2/konten/form', ['row' => $row, 'fields' => $this->fields, 'pk' => $this->pk(), 'cls' => get_class($this), 'img' => $this->imgField, 'imgFolder' => $this->imgFolder, 'imgExtra' => $this->imgExtra], $this->judul);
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
        if ($this->imgField) {
            $file = upload_gambar($this->imgField, $this->imgFolder, $err);
            if ($file === false) {
                return $this->back('Admin/' . get_class($this) . '/form/' . ($id ?: ''), null, 'Upload gambar gagal: ' . $err);
            }
            if ($file) {
                $data[$this->imgField] = $file;
                if ($old) {
                    hapus_gambar($this->imgFolder, $old[$this->imgField]);
                }
            }
        }
        foreach ($this->imgExtra as $field => $folder) {
            $file = upload_gambar($field, $folder, $err);
            if ($file === false) {
                return $this->back('Admin/' . get_class($this) . '/form/' . ($id ?: ''), null, 'Upload gambar gagal: ' . $err);
            }
            if ($file) {
                $data[$field] = $file;
                if ($old) {
                    hapus_gambar($folder, $old[$field]);
                }
            }
        }
        if ($this->setAdmin && !$id) {
            $data[$this->setAdmin] = (int) $this->session->userdata('id_admin');
        }
        $newId = $this->Konten_model->save($this->key, $id, $data);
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
