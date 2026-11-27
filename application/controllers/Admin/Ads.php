<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Ads extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
        $this->load->model('Ads_model');
		is_logged_in();
        check_role('admin');
	}

	public function index()
	{
        $data = [
            'heading'   =>  'Pengaturan Data Iklan',
            'iklan'     =>  $this->Ads_model->getData()
        ];

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/iklan/index', $data);
        $this->load->view('admin/template/footer');
	}

    public function store()
    {
        $data = [
            'heading'       =>  'Pengaturan Data Iklan',
            'subheading'    =>  'Form Tambah Data Iklan'
        ];

        $this->form_validation->set_rules('size', 'Ukuran Iklan', 'required');
        if (empty($_FILES['img_ads']['name'])) {
            $this->form_validation->set_rules('img_ads', 'Banner Iklan', 'required');
        }
        $this->form_validation->set_rules('nama_client', 'Nama Client', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/iklan/add', $data);
            $this->load->view('admin/template/footer');
        } else {    
            // Proses Upload Banner
            $configBanner = [
                'upload_path' => './uploads/img/iklan/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size' => 512,
                'file_name' => time() . '_' . $_FILES['img_ads']['name']
            ];

            $this->load->library('upload', $configBanner, 'bannerUpload');
            $this->bannerUpload->initialize($configBanner);
    
            if (!$this->bannerUpload->do_upload('img_ads')) {
                $this->session->set_flashdata('error', 'Banner Iklan gagal diupload');
                redirect('Admin/Ads/store');
            } else {
                $bannerData = $this->bannerUpload->data();
                $data['img_ads'] = $bannerData['file_name'];
            }
    
            $data = [
                "size" => $this->input->post('size', true),
                "img_ads" => $data['img_ads'],
                "nama_client" => $this->input->post('nama_client', true),
                'link_ads' => $this->input->post('link_ads')
            ];
    
            $this->Ads_model->addData($data);
            $this->session->set_flashdata('success', 'Data Iklan Berhasil ditambahkan');
            redirect('Admin/Ads');
        }
    }

    public function update($id) 
    {
        $data = [
            'heading'       =>  'Pengaturan Data Iklan',
            'subheading'    =>  'Form Tambah Data Iklan',
            'iklan'         =>  $this->Ads_model->getAdsById($id)
        ];
    
        $this->form_validation->set_rules('size', 'Ukuran Iklan', 'required');
        $this->form_validation->set_rules('nama_client', 'Nama Client', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/iklan/edit', $data);
            $this->load->view('admin/template/footer');
        } else {    
            $img_ads = $data['iklan']['img_ads'];
            if (!empty($_FILES['img_ads']['name'])) {
                $configBanner = [
                    'upload_path' => './uploads/img/iklan/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 512,
                    'file_name' => time() . '_' . $_FILES['img_ads']['name']
                ];
    
                $this->load->library('upload', $configBanner, 'bannerUpload');
                $this->bannerUpload->initialize($configBanner);
    
                if ($this->bannerUpload->do_upload('img_ads')) {
                    $bannerData = $this->bannerUpload->data();
                    $img_ads = $bannerData['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Banner Iklan gagal diupload');
                    redirect('Admin/Ads/update/' . $id);
                }
            }
    
            $data = [
                "size" => $this->input->post('size', true),
                "img_ads" => $img_ads,
                "nama_client" => $this->input->post('nama_client', true),
                'link_ads' => $this->input->post('link_ads')
            ];
    
            $this->Ads_model->updateData($id, $data);
            $this->session->set_flashdata('success', 'Data Iklan Berhasil diupdate');
            redirect('Admin/Ads');
        }
    }
    

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Ads_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Iklan berhasil dihapus');
        redirect('Admin/Ads');
    }
}