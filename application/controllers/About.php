<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
		$this->load->model('About_model');
	}
	
	public function index()
	{
		$data['konfig']	= $this->Setting_model->getSetting();
		$data['about']	= $this->About_model->getAbout();

		$metaData = $this->Setting_model->getMetaData('about');
        $data['title'] = $metaData->title;
        $data['meta_keyword'] = $metaData->meta_keyword;
        $data['meta_desc'] = $metaData->meta_desc;
		$data['page_title'] = 'Tentang Kami';
		
		$this->load->view('layouts/hseo_header',$data);
		$this->load->view('layouts/hseo_breadcrumb', $data);
		$this->load->view('about', $data);
		$this->load->view('layouts/hseo_footer',$data);
	}
}