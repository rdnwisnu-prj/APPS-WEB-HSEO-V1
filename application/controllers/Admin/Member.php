<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->model('Member_model');
        $this->load->model('Profile_model');
        $this->load->model('Produk_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data = [
            'heading'   =>  'Pengaturan Data Member',
            'member'    =>  $this->Member_model->getData()
        ];
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/member/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function update_status()
    {
        $id_member = $this->input->post('id_member');
        $is_member = $this->input->post('is_member');

        $this->load->model('Member_model');
        
        // Panggil fungsi model untuk update data
        $update = $this->Member_model->updateStatus($id_member, $is_member);

        if ($update) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function Details($id_member)
    {
        $profile = $this->Profile_model->getMemberById($id_member);
    
        if (!$profile) {
            // Jika data tidak ditemukan, arahkan ke halaman Admin/Member
            $this->session->set_flashdata('error', 'Data Member tidak ditemukan');
            redirect('Admin/Member');
            return;
        }
    
        $data = [
            'subheading'       => 'Informasi Data Perusahaan',
            'subheading2'      => 'Informasi Dokumen Member',
            'profile'          => $profile,
            'is_member'        => $profile['is_member']
        ];
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar', $data);
        $this->load->view('admin/member/details', $data);
        $this->load->view('admin/template/footer');
    }
    

    public function Produk($id_member)
    {
        $data = [
            'heading'       =>  'Daftar Produk Member',
            'profile'       => $this->Profile_model->getMemberById($id_member),
            'produk'        => $this->Produk_model->getDataByMember($id_member),
            'totalProduk'   => $this->Produk_model->getTotalProdukByMember($id_member)
        ];

        $data['is_member'] = $data['profile']['is_member']; 
        
		$this->load->view('admin/template/header');
		$this->load->view('admin/template/sidebar', $data);
		$this->load->view('admin/member/produk', $data);
		$this->load->view('admin/template/footer');
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $is_deleted = $this->Profile_model->deleteData($id);
        if ($is_deleted) {
            $this->session->set_flashdata('success', 'Data Pengurus berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Data Pengurus gagal dihapus');
        }
        redirect('Admin/Member'); // Pastikan redirect ke halaman utama Admin/Member
    }
    
}