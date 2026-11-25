<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		redirect('Artikel', 'location', 301); // menu Berita dihapus; fokus ke Artikel
		$this->load->library('pagination');
        $this->load->model('Setting_model');
        $this->load->model('Berita_model');
        $this->load->model('Tags_model');
		$this->load->model('Ads_model');
		$this->load->library('form_validation');
	}
	
	public function index($page = 1)
	{
		$metaData = $this->Setting_model->getMetaData('berita');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
		$data['konfig'] = $this->Setting_model->getSetting();
	
		// Ambil keyword dari form pencarian (jika ada)
		$keyword = $this->input->get('q'); // "q" adalah nama parameter pencarian di URL
		
		// Tentukan jumlah data per halaman
		$items_per_page = 5;
		
		if ($keyword) {
			// Hitung jumlah data hasil pencarian
			$total_berita = $this->Berita_model->countSearchData($keyword);
			// Ambil data berdasarkan pencarian dan pagination
			$data['berita'] = $this->Berita_model->getSearchDataPaginated($keyword, $page, $items_per_page);
		} else {
			// Hitung jumlah data total
			$total_berita = $this->Berita_model->countAllData();
			// Ambil data berdasarkan pagination
			$data['berita'] = $this->Berita_model->getDataPaginated($page, $items_per_page);
		}
		
		// Hitung jumlah halaman
		$total_pages = ceil($total_berita / $items_per_page);

		// Passing data ke view
		$data['current_page'] = $page;
		$data['total_pages'] = $total_pages;
		$data['keyword'] = $keyword;
		$data['iklan_kecil'] = $this->Ads_model->get_ads_by_size('Kecil');

		// Load views
		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('berita', $data);
		$this->load->view('layouts/footer_medicate', $data);
	}
	

	public function Detail($id)
	{
		$metaData = $this->Setting_model->getMetaDetail('berita');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
	
		$data['konfig'] = $this->Setting_model->getSetting();
		$data['berita'] = $this->Berita_model->getDetailBeritaById($id);
	
		// Periksa apakah komentar diaktifkan
		$data['komentar'] = $data['berita']['komentar'] === 'On';
	
		// Dapatkan komentar hanya jika komentar diaktifkan
		if ($data['komentar']) {
			$data['comments'] = $this->Berita_model->getCommentsByBeritaId($id);
			$data['total_comments'] = count($data['comments']);
		} else {
			$data['comments'] = [];
			$data['total_comments'] = 0;
		}

		$data['replies'] = $this->Berita_model->getRepliesByCommentId();
	
		$data['previous_berita'] = $this->Berita_model->getPreviousBerita($id);
		$data['next_berita'] = $this->Berita_model->getNextBerita($id);
	
		$data['isUserLoggedIn'] = $this->session->userdata('logged_in') ? true : false;
	
		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-berita', $data);
		$this->load->view('layouts/footer_medicate', $data);
	}	
	

	public function submitComment()
	{
		if (!$this->session->userdata('logged_in')) {
			$this->session->set_flashdata('error', 'Anda harus login untuk membalas komentar.');
		}
		
		$data = [
			'berita_id' => $this->input->post('berita_id'),
			'member_id' => $this->session->userdata('id_member'),
			'berita_komentar' => $this->input->post('berita_komentar'),
			'tgl_komentar' => date('Y-m-d H:i:s')
		];
	
		if ($this->Berita_model->insertComment($data)) {
			$this->session->set_flashdata('success', 'Komentar berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', 'Gagal menambahkan komentar. Coba lagi.');
		}
	
		redirect($this->input->post('redirect_url'));
	}

	public function submitReply()
	{
		if (!$this->session->userdata('logged_in')) {
			$this->session->set_flashdata('error', 'Anda harus login untuk membalas komentar.');
			redirect($this->input->post('redirect_url'));
		}
	
		// Tentukan apakah pengguna adalah admin
		$is_admin = $this->session->userdata('role') === 'admin';
	
		$data = [
			'komentar_id' => $this->input->post('komentar_id'),
			'member_id' => $is_admin ? null : $this->session->userdata('id_member'),
			'admin_id' => $is_admin ? $this->session->userdata('id_admin') : null,
			'replay_komentar' => $this->input->post('replay_komentar'),
			'tgl_replay' => date('Y-m-d H:i:s'),
		];
	
		if ($this->Berita_model->insertReply($data)) {
			$this->session->set_flashdata('success', 'Balasan berhasil ditambahkan.');
		} else {
			$this->session->set_flashdata('error', 'Gagal menambahkan balasan. Coba lagi.');
		}
	
		redirect($this->input->post('redirect_url'));
	}
	
}