<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jabatan extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Jabatan_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']		= 'Pengaturan Data Jabatan';
        $data['jabatan']		= $this->Jabatan_model->getJabatan();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/pengurus/jabatan/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function store()
    {
        $data['heading']		= 'Pengaturan Data Jabatan';
		$data['subheading']     = 'Tambah Data Jabatan';

        $this->form_validation->set_rules('nama_jabatan', 'Nama Jabatan', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/pengurus/jabatan/add', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Jabatan_model->addJabatan();
            $this->session->set_flashdata('success', 'Data Jabatan Berhasil ditambahkan');
            redirect('Admin/Jabatan');
        }
    }

    public function update($id)
    {
        $data['heading']		= 'Pengaturan Data Jabatan';
		$data['subheading']     = 'Update Data Jabatan';
        $data['jabatan']		= $this->Jabatan_model->getJabatanById($id);

        $this->form_validation->set_rules('nama_jabatan', 'Nama Jabatan', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/pengurus/jabatan/edit', $data);
            $this->load->view('admin/template/footer');
        } else {
            $this->Jabatan_model->updateJabatan($id);
            $this->session->set_flashdata('success', 'Data Jabatan Berhasil diupdate');
            redirect('Admin/Jabatan');
        }
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Jabatan_model->deleteJabatan($id);
        $this->session->set_flashdata('flash', 'Data Jabatan berhasil dihapus');
        redirect('Admin/Jabatan');
    }
}