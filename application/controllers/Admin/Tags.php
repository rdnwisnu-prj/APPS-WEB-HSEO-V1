<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tags extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Tags_model');
		is_logged_in();
        check_role('admin');
	}
    
    public function index()
    {
        $data['heading']	= 'Pengaturan Data Kategori Tags';
        $data['tags']		= $this->Tags_model->getData();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/tags/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function store()
    {
        $data['heading']		= 'Pengaturan Data Tags';
		$data['subheading']     = 'Form Tambah Data Tags';

        $this->form_validation->set_rules('nama_tags', 'Nama Tags', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/tags/add', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Tags_model->addData();
            $this->session->set_flashdata('success', 'Data Tags Berhasil ditambahkan');
            redirect('Admin/Tags');
        }
    }

    public function update($id)
    {
        $data['heading']		= 'Pengaturan Data Tags';
		$data['subheading']     = 'Form Update Data Tags';
        $data['tags']		    = $this->Tags_model->getTagsById($id);

        $this->form_validation->set_rules('nama_tags', 'Nama Tags', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/tags/edit', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Tags_model->updateData($id);
            $this->session->set_flashdata('success', 'Data Tags Berhasil diupdate');
            redirect('Admin/Tags');
        }
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Tags_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Tags berhasil dihapus');
        redirect('Admin/Tags');
    }

}