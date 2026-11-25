<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('KategoriProduk_model');
		$this->load->model('Member_model');
        $this->load->model('Produk_model');
		$this->load->model('Ads_model');

	}
	
	public function index()
	{
		$metaData = $this->Setting_model->getMetaData('produk');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
	
		$data['konfig'] = $this->Setting_model->getSetting();
	
		$searchKeyword = $this->input->get('search_keyword', TRUE); // Filter berdasarkan nama_produk atau nama_perusahaan
		$categoryId = $this->input->get('category', TRUE); // Filter berdasarkan kategori produk
	
		$data['produk'] = $this->Produk_model->getFilteredData($searchKeyword, $categoryId);        
		$data['kategori'] = $this->KategoriProduk_model->getData();
		$data['iklan_besar'] = $this->Ads_model->get_ads_by_size('BesarSilver');
		// Pastikan variabel isUserLoggedIn dikirim ke view
		$data['isUserLoggedIn'] = $this->session->userdata('logged_in') ? true : false;
	
		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('produk',$data);
		$this->load->view('layouts/footer_medicate', $data);
	}
	

	public function Details($id_produk)
	{
		$metaData				= $this->Setting_model->getMetaData('produk');
        $data['title']			= $metaData->title;
        $data['meta_keyword']	= $metaData->meta_keyword;
        $data['meta_desc']		= $metaData->meta_desc;
		
		$data['konfig']         = $this->Setting_model->getSetting();
		$data['produk']			= $this->Produk_model->getProdukByMemberId($id_produk);
		$data['iklan_besar'] = $this->Ads_model->get_ads_by_size('BesarSilver');

		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('produk-detail');
		$this->load->view('layouts/footer_medicate',$data);
	}
}