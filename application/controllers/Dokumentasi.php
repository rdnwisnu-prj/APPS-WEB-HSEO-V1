<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Halaman publik Dokumentasi (sebelumnya "Galeri"). Data dari tab_galeri_detail (album) & tab_foto_galeri (foto), dikelola di Admin/Dokumentasi. */
class Dokumentasi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Setting_model');
		$this->load->model('Galeri_model');
		$this->load->model('Foto_model');
	}

	/** Meta SEO dari tab_galeri_page, dengan istilah "Galeri" diganti "Dokumentasi". */
	private function _meta()
	{
		$m = $this->Setting_model->getMetaData('galeri');
		$ganti = function ($v) { return str_ireplace('Galeri', 'Dokumentasi', (string) $v); };
		return [
			'title'        => $m ? $ganti($m->title) : 'Dokumentasi',
			'meta_keyword' => $m ? $ganti($m->meta_keyword) : '',
			'meta_desc'    => $m ? $ganti($m->meta_desc) : '',
		];
	}

	public function index()
	{
		$data = $this->_meta();
		$data['page_title'] = 'Dokumentasi';
		$data['konfig'] = $this->Setting_model->getSetting();
		$data['menu_kategori'] = $this->db->get('tab_training_kategori')->result_array();

		// Semua album, terbaru dulu; item foto/video diambil sekaligus (tanpa N+1).
		$albums = $this->db->order_by('tgl_galeri', 'DESC')->order_by('id', 'DESC')->get('tab_galeri_detail')->result_array();
		$items = $this->Galeri_model->itemsPerAlbum(array_column($albums, 'id'));
		foreach ($albums as &$a) {
			$a['items'] = $items[$a['id']];
		}
		unset($a);
		$data['albums'] = $albums;

		$this->load->view('layouts/hseo_header', $data);
		$this->load->view('layouts/hseo_breadcrumb', $data);
		$this->load->view('dokumentasi', $data);
		$this->load->view('layouts/hseo_footer', $data);
	}

	public function detail($id = null)
	{
		$galeri = $this->Galeri_model->getGaleriById((int) $id);
		if (!$galeri) {
			show_404();
		}
		// SEO album -> judul album -> meta halaman Dokumentasi.
		$data = seo_meta($galeri, $galeri['nama_galeri'], '', $this->_meta());
		$data['konfig']      = $this->Setting_model->getSetting();
		$data['galeri']      = $galeri;
		$data['foto_galeri'] = $this->Foto_model->getFotoByGaleriId((int) $id);

		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-dokumentasi', $data);
		$this->load->view('layouts/footer_medicate', $data);
	}
}
