<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Galeri extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Galeri_model');
        $this->load->model('Foto_model');
	}
	
	public function index()
	{
		$metaData = $this->Setting_model->getMetaData('galeri');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
		$data['page_title'] = 'Galeri';
		$data['konfig'] = $this->Setting_model->getSetting();
		$data['menu_kategori'] = $this->db->get('tab_training_kategori')->result_array();

		// Dokumentasi 2 tahun terakhir, per batch/album
		$batas = date('Y-m-d', strtotime('-2 years'));
		$albums = $this->db->where('tgl_galeri >=', $batas)->order_by('tgl_galeri', 'DESC')->get('tab_galeri_detail')->result_array();
		foreach ($albums as &$a) {
			$a['items'] = $this->db->order_by('id_foto', 'ASC')->get_where('tab_foto_galeri', ['galeri_id' => $a['id']])->result_array();
		}
		unset($a);
		$data['albums'] = $albums;

		$this->load->view('layouts/hseo_header', $data);
		$this->load->view('layouts/hseo_breadcrumb', $data);
		$this->load->view('galeri', $data);
		$this->load->view('layouts/hseo_footer', $data);
	}

    public function Detail($id)
	{
		$metaData 				= $this->Setting_model->getMetaDetail('galeri');
		$data['title'] 			= $metaData->title;
        $data['meta_keyword'] 	= $metaData->meta_keyword;
        $data['meta_desc'] 		= $metaData->meta_desc;
		
		$data['konfig']         = $this->Setting_model->getSetting();
		$data['galeri']			= $this->Galeri_model->getGaleriById($id);
		$data['foto_galeri']    = $this->Foto_model->getFotoByGaleriId($id);

		$this->load->view('layouts/header_medicate',$data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-galeri');
		$this->load->view('layouts/footer_medicate',$data);
	}
}