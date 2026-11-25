<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PagePengurus extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('PagePengurus_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']    = 'Pengaturan Halaman Pengurus';
		$data['subheading']	= 'Informasi SEO';

        $data['page']      = $this->PagePengurus_model->getPage();

		$this->form_validation->set_rules('title', 'Judul Halaman', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/pengurus/halaman', $data);
            $this->load->view('admin/template/footer');
        } else {
            $form_data = array(
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc'),
            );
            $this->PagePengurus_model->Update($form_data);
            $this->session->set_flashdata('success', 'Pengaturan Halaman Pengurus berhasil diupdate');
            redirect('Admin/PagePengurus');
        }
    }
}