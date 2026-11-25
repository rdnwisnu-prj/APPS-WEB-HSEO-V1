<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saran extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model');
		$this->load->model('PageSaran_model');
		$this->load->model('Saran_model');
	}
	
	public function index()
	{
		$data['konfig'] = $this->Setting_model->getSetting();
		$metaData = $this->Setting_model->getMetaData('saran');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;

		$this->form_validation->set_rules('pesan_saran', 'Saran', 'required');
    
        if ($this->form_validation->run() == FALSE) {
	
			$this->load->view('layouts/header_medicate', $data);
			$this->load->view('layouts/breadcrumb_medicate', $data);
			$this->load->view('saran');
			$this->load->view('layouts/footer_medicate', $data);
        } else {
			$this->Saran_model->storeData();
			$this->session->set_flashdata('success', 'Terima kasih atas saran yang anda berikan kepada kami');
            redirect('Saran');
        }
	}
	
}