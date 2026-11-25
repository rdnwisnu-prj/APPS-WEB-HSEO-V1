<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Panel extends Admin_Controller
{
    protected $menu = 'panel';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Training_model', 'Pendaftaran_model']);
    }

    public function index()
    {
        $data['status'] = $this->Pendaftaran_model->countByStatus();
        $data['total_training'] = $this->Training_model->countAktif();
        $data['jadwal'] = $this->Training_model->getJadwalTerdekat(5);
        $data['terbaru'] = $this->Pendaftaran_model->latest(6);
        $this->page('admin_v2/panel/index', $data, 'Dashboard');
    }
}
