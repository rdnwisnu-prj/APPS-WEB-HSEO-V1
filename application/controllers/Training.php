<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Training extends CI_Controller
{
    const PER_PAGE = 9;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Training_model');
        $this->load->library('pagination');
    }

    public function index()
    {
        $this->showList(null);
    }

    public function kategori($slug = '')
    {
        $kategori = $this->Training_model->getKategoriBySlug($slug);
        if (!$kategori) {
            show_404();
        }
        $this->showList($kategori);
    }

    public function program($kode = '')
    {
        $judul = ['kemnaker' => 'Sertifikasi Kemnaker RI', 'bnsp' => 'Sertifikasi BNSP', 'lainnya' => hx_setting('program_ketiga', 'Program Lainnya')];
        if (!isset($judul[$kode])) {
            show_404();
        }
        $this->Training_model->program = $kode;
        $this->showList(null, $judul[$kode]);
    }

    public function detail($slug = '')
    {
        $training = $this->Training_model->getBySlug($slug);
        if (!$training) {
            show_404();
        }

        $data = $this->baseData();
        // SEO pelatihan (bila diisi) -> fallback lama: judul, keyword turunan, ringkasan/deskripsi.
        $nama = $data['konfig']['nama_web'] ?? '';
        $data = array_merge($data, seo_meta($training, $training['judul_training'], $training['ringkasan'] ?: $training['deskripsi'], [
            'title' => $nama,
            'meta_keyword' => $training['judul_training'] . ', pelatihan K3, ' . $nama,
        ]));
        $data['page_title'] = $training['judul_training'];
        $data['training'] = $training;
        $data['jadwal'] = $this->Training_model->getJadwalByTraining($training['id_training']);
        $data['faq'] = $this->Training_model->getFaq($training['id_training']);
        $data['terkait'] = $this->Training_model->getTerkait($training['id_kategori'], $training['id_training']);

        $this->renderPage('training-detail', $data);
    }

    private function showList($kategori, $judulProgram = null)
    {
        $keyword = trim((string) $this->input->get('q'));
        $idKategori = $kategori ? $kategori['id_kategori'] : null;
        $page = max(1, (int) $this->input->get('page'));
        $total = $this->Training_model->countList($idKategori, $keyword);

        $data = $this->baseData();
        $meta = $this->Setting_model->getMetaData('training');
        $data['title'] = $kategori ? $kategori['nama_kategori'] . ' - ' . $data['konfig']['nama_web'] : $meta->title;
        $data['meta_keyword'] = $meta->meta_keyword;
        $data['meta_desc'] = $meta->meta_desc;
        $data['page_title'] = $judulProgram ?: ($kategori ? $kategori['nama_kategori'] : 'Daftar Pelatihan');
        if ($judulProgram) {
            $data['title'] = $judulProgram . ' - ' . $data['konfig']['nama_web'];
        }
        $data['kategori_aktif'] = $kategori;
        $data['keyword'] = $keyword;
        $data['total'] = $total;
        $data['page'] = $page;
        $data['total_page'] = max(1, (int) ceil($total / self::PER_PAGE));
        $data['trainings'] = $this->Training_model->getList($idKategori, $keyword, self::PER_PAGE, ($page - 1) * self::PER_PAGE);

        $this->renderPage('training', $data);
    }

    private function baseData()
    {
        return [
            'konfig' => $this->Setting_model->getSetting(),
            'menu_kategori' => $this->Training_model->getKategori(),
        ];
    }

    private function renderPage($view, $data)
    {
        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/hseo_footer', $data);
    }
}
