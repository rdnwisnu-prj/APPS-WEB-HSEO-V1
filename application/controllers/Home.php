<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Training_model');
        $this->load->model('Konten_model');
    }

    public function index()
    {
        $meta = $this->Setting_model->getMetaData('home');
        $data['title'] = $meta->title;
        $data['meta_keyword'] = $meta->meta_keyword;
        $data['meta_desc'] = $meta->meta_desc;
        $data['konfig'] = $this->Setting_model->getSetting();
        $data['menu_kategori'] = $this->Training_model->getKategori();
        $data['training_unggulan'] = $this->Training_model->getUnggulanPopuler(6);
        $data['jadwal_terdekat'] = $this->Training_model->getJadwalTerdekat(6);
        $data['statistik'] = $this->Konten_model->statistik();
        $data['testimonial'] = $this->Konten_model->testimonialAktif(6);
        $data['banner_hero'] = $this->Konten_model->banner('hero');
        $data['banner_earlybird'] = $this->Konten_model->banner('earlybird');
        $data['banner_promo'] = $this->Konten_model->banner('promo');

        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('home_medicate', $data);
        $this->load->view('layouts/hseo_footer', $data);
    }
}
