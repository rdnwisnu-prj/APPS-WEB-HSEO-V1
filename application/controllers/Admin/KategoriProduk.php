<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class KategoriProduk extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
        $this->load->model('KategoriProduk_model');
		is_logged_in();
        check_role('admin');
	}

	public function index()
	{
        $data = [
            'heading'       =>  'Pengaturan Data Kategori Produk',
        ];

        $data['kategori']		= $this->KategoriProduk_model->getData();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/produk/kategori/index', $data);
        $this->load->view('admin/template/footer');
	}

    public function store()
    {
        $data = [
            'heading'       =>  'Pengaturan Data Kategori Produk',
            'subheading'    =>  'Form Tambah Data Kategori Produk'
        ];

        $this->form_validation->set_rules('kategori', 'Nama Kategori', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/produk/kategori/add', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->KategoriProduk_model->addData();
            $this->session->set_flashdata('success', 'Data Kategori Produk Berhasil ditambahkan');
            redirect('Admin/KategoriProduk');
        }
    }

    public function update($id)
    {
        $data = [
            'heading'       =>  'Pengaturan Data Kategori Produk',
            'subheading'    =>  'Form Update Data Kategori Produk'
        ];

        $data['kategori']		= $this->KategoriProduk_model->getKategoriProdukById($id);

        $this->form_validation->set_rules('kategori', 'Nama Kategori', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/produk/kategori/edit', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->KategoriProduk_model->updateData($id);
            $this->session->set_flashdata('success', 'Data Kategori Produk Berhasil diupdate');
            redirect('Admin/KategoriProduk');
        }
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->KategoriProduk_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Kategori Produk berhasil dihapus');
        redirect('Admin/KategoriProduk');
    }
}