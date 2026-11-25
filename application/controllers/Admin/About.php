<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
        $this->load->model('About_model');
		is_logged_in();
        check_role('admin');
	}

	public function index()
	{
		$data['heading']		= 'Pengaturan Halaman Tentang Kami';
		$data['subheading1']	= 'Informasi SEO';
		$data['subheading2']	= 'Informasi Section';

        $data['about']         = $this->About_model->getAbout();

		$this->form_validation->set_rules('title', 'Judul Halaman', 'required');
        $this->form_validation->set_rules('meta_keyword', 'Kata kunci', 'required');
        $this->form_validation->set_rules('meta_desc', 'Deskripsi Kata kunci', 'required');
		$this->form_validation->set_rules('title_sec', 'Judul Seksi', 'required');
        $this->form_validation->set_rules('detail_about', 'Deskripsi Tentang Kami', 'required');
        $this->form_validation->set_rules('visi', 'Visi', 'required');
        $this->form_validation->set_rules('misi', 'Misi', 'required');
    
        if ($this->form_validation->run() == FALSE) {
			$this->load->view('admin/template/header');
			$this->load->view('admin/template/sidebar');
			$this->load->view('admin/about', $data);
			$this->load->view('admin/template/footer');
        } else {
            $form_data = array(
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc'),
				'title_sec' => $this->input->post('title_sec'),
                'detail_about' => $this->input->post('detail_about'),
                'visi' => $this->input->post('visi'),
                'misi' => $this->input->post('misi')
            );
            $this->About_model->Update($form_data);
            $this->session->set_flashdata('success', 'Pengaturan Halaman Tentang Kami berhasil diupdate');
            redirect('Admin/About');
        }
	}
}