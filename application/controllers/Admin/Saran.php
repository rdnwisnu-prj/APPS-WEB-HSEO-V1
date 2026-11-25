<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Saran extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Saran_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data = [
            'heading'   =>  'Daftar Saran yang masuk',
            'saran'     =>   $this->Saran_model->getData()
        ];
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/saran/index', $data);
        $this->load->view('admin/template/footer');
    }
}