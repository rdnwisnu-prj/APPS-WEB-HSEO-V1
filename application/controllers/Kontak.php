<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kontak extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Setting_model');
		$this->load->model('PageKontak_model');
	}
	
	public function index()
	{
		// Mengambil konfigurasi dan metadata
		$data['konfig'] = $this->Setting_model->getSetting();
		$metaData = $this->Setting_model->getMetaData('kontak');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;

		$this->form_validation->set_rules('email_kontak', 'Email', 'required');
		$this->form_validation->set_rules('phone_kontak', 'No Tlp', 'required');
		$this->form_validation->set_rules('perusahaan_kontak', 'Nama Perusahaan', 'required');
    
        if ($this->form_validation->run() == FALSE) {
			$this->load->view('layouts/hseo_header', $data);
			$this->load->view('layouts/hseo_breadcrumb', $data);
			$this->load->view('kontak');
			$this->load->view('layouts/hseo_footer', $data);
        } else {
			$this->PageKontak_model->storeData();
			$this->session->set_flashdata('success', 'Terima kasih sudah menghubungi kami');
			redirect('Kontak');
        }
	}
	
}