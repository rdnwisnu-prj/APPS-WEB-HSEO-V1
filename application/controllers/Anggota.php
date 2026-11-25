<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Anggota extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Member_model');
		$this->load->model('Ads_model');

	}
	
	public function index()
	{
		$metaData				= $this->Setting_model->getMetaData('member');
        $data['title']			= $metaData->title;
        $data['meta_keyword']	= $metaData->meta_keyword;
        $data['meta_desc']		= $metaData->meta_desc;
		
		$data['konfig']         = $this->Setting_model->getSetting();
		$data['member']			= $this->Member_model->getData();
		$data['iklan_besar'] 	= $this->Ads_model->get_ads_by_size('BesarSilver');


		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('anggota',$data);
		$this->load->view('layouts/footer_medicate',$data);
	}

	public function Detail($id)
	{
		$metaData 				= $this->Setting_model->getMetaData('member');
        $data['title']			= $metaData->title;
        $data['meta_keyword'] 	= $metaData->meta_keyword;
        $data['meta_desc']		= $metaData->meta_desc;

		$data['konfig']         = $this->Setting_model->getSetting();		
		$data['member']			= $this->Member_model->getMemberById($id);
		$data['produk'] 		= $this->Member_model->getProdukByMemberId($id);
		$data['iklan_besar'] 	= $this->Ads_model->get_ads_by_size('BesarSilver');


		$data['isUserLoggedIn'] = $this->session->userdata('logged_in') ? true : false;

		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-anggota');
		$this->load->view('layouts/footer_medicate',$data);
	}
}