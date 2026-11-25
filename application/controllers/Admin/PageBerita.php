<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PageBerita extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('PageBerita_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']    = 'Pengaturan Halaman Berita';
		$data['subheading']	= 'Informasi SEO';
        $data['page']       = $this->PageBerita_model->getPage();

		$this->form_validation->set_rules('title', 'Judul Halaman', 'required');
        
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/page-berita', $data);
            $this->load->view('admin/template/footer');
        } else {
            $form_data = array(
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc'),
            );
            $this->PageBerita_model->Update($form_data);
            $this->session->set_flashdata('success', 'Pengaturan Halaman Berita berhasil diupdate');
            redirect('Admin/PageBerita');
        }
    }
}