<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Kategori_model');
		is_logged_in();
        check_role('admin');
	}
    
    public function index()
    {
        $data['heading']		= 'Pengaturan Data Kategori Berita';
        $data['kategori']		= $this->Kategori_model->getData();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/kategori/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function addKategori()
    {
        $data['heading']		= 'Pengaturan Data Kategori Berita';
		$data['subheading']     = 'Form Tambah Data Kategori';

        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/kategori/add', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Kategori_model->addData();
            $this->session->set_flashdata('success', 'Data Kategori Berhasil ditambahkan');
            redirect('Admin/Kategori');
        }
    }

    public function updateKategori($id)
    {
        $data['heading']		= 'Pengaturan Data Kategori Berita';
		$data['subheading']     = 'Form Update Data Kategori';
        $data['kategori']		= $this->Kategori_model->getKategoriById($id);

        $this->form_validation->set_rules('nama_kategori', 'Nama Kategori', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/kategori/edit', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Kategori_model->updateData($id);
            $this->session->set_flashdata('success', 'Data Kategori Berhasil diupdate');
            redirect('Admin/Kategori');
        }
    }

    public function destroyKategori($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Kategori_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Kategori berhasil dihapus');
        redirect('Admin/Kategori');
    }

}