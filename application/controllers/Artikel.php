<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Artikel_model');
		$this->load->model('Ads_model');
	}
	
	public function index()
	{
		$metaData 				= $this->Setting_model->getMetaData('artikel');
		$data['konfig']         = $this->Setting_model->getSetting();
        $data['title']			= $metaData->title;
        $data['meta_keyword'] 	= $metaData->meta_keyword;
        $data['meta_desc'] 		= $metaData->meta_desc;
		
		$keyword = $this->input->get('keyword'); // Ambil keyword dari query string
    
		// Periksa apakah ada kata kunci pencarian
		if (!empty($keyword)) {
			$data['artikel'] = $this->Artikel_model->searchData($keyword); // Panggil fungsi pencarian
		} else {
			$data['artikel'] = $this->Artikel_model->getData(); // Tampilkan semua data
		}
		$data['iklan_kecil'] = $this->Ads_model->get_ads_by_size('Kecil');
		
		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('artikel',$data);
		$this->load->view('layouts/footer_medicate',$data);
	}

    public function Detail($id)
	{
		$metaData = $this->Setting_model->getMetaDetail('artikel');
		$data['title'] = $metaData->title;
        $data['meta_keyword'] = $metaData->meta_keyword;
        $data['meta_desc'] = $metaData->meta_desc;
		
		$data['konfig']         = $this->Setting_model->getSetting();
		$data['artikel']		= $this->Artikel_model->getDetailArtikelById($id);
		$data['iklan_besar'] = $this->Ads_model->get_ads_by_size('BesarSilver');

		
		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-artikel');
		$this->load->view('layouts/footer_medicate',$data);
	}
}