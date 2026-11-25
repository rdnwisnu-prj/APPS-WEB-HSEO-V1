<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Produk_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']    = 'Daftar Produk';
        $data['produk']     = $this->Produk_model->getAllData();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/produk/index', $data);
        $this->load->view('admin/template/footer');
    }
}