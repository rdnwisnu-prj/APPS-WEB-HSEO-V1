<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Training_model');
    }

    public function index()
    {
        $meta = $this->Setting_model->getMetaData('jadwal');
        $data['title'] = $meta->title;
        $data['meta_keyword'] = $meta->meta_keyword;
        $data['meta_desc'] = $meta->meta_desc;
        $data['page_title'] = 'Jadwal Pelatihan';
        $data['konfig'] = $this->Setting_model->getSetting();
        $data['menu_kategori'] = $this->Training_model->getKategori();
        $data['jadwal'] = $this->Training_model->getJadwalTerdekat();
        $data['sertifikasi'] = $this->Training_model->getSertifikasiList();

        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view('jadwal', $data);
        $this->load->view('layouts/hseo_footer', $data);
    }
}
