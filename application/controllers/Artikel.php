<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Artikel extends CI_Controller
{
	const PER_PAGE = 9;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model');
		$this->load->model('Artikel_model');
		$this->load->model('Ads_model');
		$this->load->model('Training_model');
	}

	public function index()
	{
		$metaData             = $this->Setting_model->getMetaData('artikel') ?: (object) ['title' => 'Artikel', 'meta_keyword' => '', 'meta_desc' => ''];
		$data['konfig']       = $this->Setting_model->getSetting();
		$data['title']        = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc']    = $metaData->meta_desc;
		$data['menu_kategori'] = $this->Training_model->getKategori();

		$keyword  = trim((string) $this->input->get('keyword', TRUE));
		$kategori = (int) $this->input->get('kategori');
		$page     = max(1, (int) $this->input->get('page'));

		$total = $this->Artikel_model->countPublik($kategori, $keyword);
		$pages = max(1, (int) ceil($total / self::PER_PAGE));
		$page  = min($page, $pages);

		$data['artikel']   = $this->Artikel_model->listPublik($kategori, $keyword, self::PER_PAGE, ($page - 1) * self::PER_PAGE);
		$data['kategori']  = $this->Artikel_model->kategoriDenganJumlah();
		$data['iklan_kecil'] = $this->Ads_model->get_ads_by_size('Kecil');
		$data['total']     = $total;
		$data['page']      = $page;
		$data['pages']     = $pages;
		$data['keyword']   = $keyword;
		$data['kat_aktif'] = $kategori;
		$data['page_title'] = 'Artikel & Wawasan K3';

		$this->load->view('layouts/hseo_header', $data);
		$this->load->view('layouts/hseo_breadcrumb', $data);
		$this->load->view('artikel', $data);
		$this->load->view('layouts/hseo_footer', $data);
	}

	public function Detail($id = null)
	{
		$artikel = $this->Artikel_model->getDetailArtikelById((int) $id);
		if (!$artikel) {
			show_404();
		}
		// Fallback: SEO artikel -> judul/ringkasan artikel -> meta halaman Artikel (tab_artikel_page).
		$page = (array) ($this->Setting_model->getMetaData('artikel') ?: ['title' => 'Artikel', 'meta_keyword' => '', 'meta_desc' => '']);
		$data = seo_meta($artikel, $artikel['judul_artikel'], $artikel['konten_artikel'], $page);

		$data['konfig']        = $this->Setting_model->getSetting();
		$data['menu_kategori'] = $this->Training_model->getKategori();
		$data['artikel']       = $artikel;
		$data['terkait']       = $this->Artikel_model->terkait($artikel['id_artikel'], $artikel['kategori_artikel'], 3);
		$data['iklan_besar']   = $this->Ads_model->get_ads_by_size('BesarSilver');

		$this->load->view('layouts/hseo_header', $data);
		$this->load->view('detail-artikel', $data);
		$this->load->view('layouts/hseo_footer', $data);
	}
}
