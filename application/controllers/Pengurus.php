<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengurus extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Pengurus_model');
        $this->load->model('Jabatan_model');
	}
	
	public function index()
	{
		$metaData = $this->Setting_model->getMetaData('pengurus');
        $data['title'] = $metaData->title;
        $data['meta_keyword'] = $metaData->meta_keyword;
        $data['meta_desc'] = $metaData->meta_desc;
		
		$data['konfig']         = $this->Setting_model->getSetting();
		$data['pengurus']		= $this->Pengurus_model->getPengurus();
		$data['jabatan']		= $this->Jabatan_model->getJabatan();

		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('pengurus');
		$this->load->view('layouts/footer_medicate',$data);
	}
}