<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Dashboard_model');
		is_logged_in();
        check_role('admin');
	}

	public function index()
	{
		$total_member = $this->Dashboard_model->get_total_member(); // Total semua member
		$total_member_aktif = $this->Dashboard_model->get_total_member_aktif(); // Total member aktif
		$total_produk = $this->Dashboard_model->get_total_produk(); // Total produk
		$total_pengurus = $this->Dashboard_model->get_total_pengurus();
		
		// Kirim data ke view
		$data['total_member'] = $total_member;
		$data['total_member_aktif'] = $total_member_aktif;
		$data['total_produk'] = $total_produk;
		$data['total_pengurus'] = $total_pengurus;
		
		$this->load->view('admin/template/header');
		$this->load->view('admin/template/sidebar');
		$this->load->view('admin/dashboard', $data);
		$this->load->view('admin/template/footer');
	}
}