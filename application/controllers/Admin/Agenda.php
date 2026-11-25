<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Agenda_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data = [
            'heading'       =>  'Pengaturan Data Agenda',
            'agenda'       =>  $this->Agenda_model->getData()
        ];
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/agenda/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function store()
    {
        $data = [
            'heading'       =>  'Pengaturan Data Agenda',
            'subheading'    =>  'Form Tambah Data Agenda',
            'subseo'        =>  'Informasi SEO',
            'form_values'   =>  $this->input->post()
        ];
    
        $this->form_validation->set_rules('nama_agenda', 'Nama Agenda', 'required');
        $this->form_validation->set_rules('tgl_agenda', 'Tanggal Agenda', 'required');
        $this->form_validation->set_rules('waktu_agenda', 'Waktu Agenda', 'required');
        $this->form_validation->set_rules('lokasi_agenda', 'Lokasi Agenda', 'required');
        $this->form_validation->set_rules('kontak_agenda', 'Kontak Agenda', 'required|numeric');
        $this->form_validation->set_rules('title', 'Judul Halaman Agenda', 'required');
    
        if (empty($_FILES['banner_agenda']['name'])) {
            $this->form_validation->set_rules('banner_agenda', 'Banner Agenda', 'required');
        }

        $this->form_validation->set_rules('desc_agenda', 'Deskripsi Agenda', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/agenda/add', $data);
            $this->load->view('admin/template/footer');
        } else {
                
            $configBanner = [
                'upload_path' => './uploads/img/agenda/banner/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 512,
                'file_name' => time() . '_' . $_FILES['banner_agenda']['name']
            ];
            $this->load->library('upload', $configBanner, 'bannerUpload');
            $this->bannerUpload->initialize($configBanner);
    
            if (!$this->bannerUpload->do_upload('banner_agenda')) {
                $this->session->set_flashdata('error', 'Banner gagal diupload');
                redirect('Admin/Agenda/store');
            } else {
                $bannerData = $this->bannerUpload->data();
                $data['banner_agenda'] = $bannerData['file_name'];
            }

            $is_active = $this->input->post('is_active');
    
            $data = [
                "nama_agenda" => $this->input->post('nama_agenda', true),
                "tgl_agenda" => $this->input->post('tgl_agenda', true),
                "waktu_agenda" => $this->input->post('waktu_agenda', true),
                "lokasi_agenda" => $this->input->post('lokasi_agenda', true),
                "kontak_agenda" => $this->input->post('kontak_agenda', true),
                "banner_agenda" => $data['banner_agenda'],
                "desc_agenda" => $this->input->post('desc_agenda', true),
                "is_active" => ($is_active) ? 1 : 0,
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc')
            ];
    
            $this->Agenda_model->addData($data);
            $this->session->set_flashdata('success', 'Data Agenda Berhasil ditambahkan');
            redirect('Admin/Agenda');
        }
    }
    

    public function update($id_agenda)
    {
        $data = [
            'heading'       =>  'Pengaturan Data Agenda',
            'subheading'    =>  'Form Tambah Data Agenda',
            'subseo'        =>  'Informasi SEO',
            'form_values'   =>  $this->input->post(),
            'agenda'        =>  $this->Agenda_model->getAgendaById($id_agenda)
        ];
    
        $this->form_validation->set_rules('nama_agenda', 'Nama Agenda', 'required');
        $this->form_validation->set_rules('tgl_agenda', 'Tanggal Agenda', 'required');
        $this->form_validation->set_rules('waktu_agenda', 'Waktu Agenda', 'required');
        $this->form_validation->set_rules('lokasi_agenda', 'Lokasi Agenda', 'required');
        $this->form_validation->set_rules('kontak_agenda', 'Kontak Agenda', 'required|numeric');
        $this->form_validation->set_rules('desc_agenda', 'Deskripsi Agenda', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/agenda/edit', $data);
            $this->load->view('admin/template/footer');
        } else {

            $banner_agenda = $data['agenda']['banner_agenda'];

            if (!empty($_FILES['banner_agenda']['name'])) {
                $configPhoto = [
                    'upload_path'   => './uploads/img/agenda/banner/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 512,
                    'file_name'     => time() . '_' . $_FILES['banner_agenda']['name']
                ];
    
                $this->load->library('upload', $configPhoto, 'photoUpload');
                $this->photoUpload->initialize($configPhoto);
    
                if ($this->photoUpload->do_upload('banner_agenda')) {
                    $photoData = $this->photoUpload->data();
                    $banner_agenda = $photoData['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Banner gagal diupload');
                    redirect('Admin/Agenda/update/' . $id_agenda);
                }
            }

            $is_active = isset($_POST['is_active']) ? 1 : 0;
    
            $updateData = [
                "nama_agenda" => $this->input->post('nama_agenda', true),
                "tgl_agenda" => $this->input->post('tgl_agenda', true),
                "waktu_agenda" => $this->input->post('waktu_agenda', true),
                "lokasi_agenda" => $this->input->post('lokasi_agenda', true),
                "kontak_agenda" => $this->input->post('kontak_agenda', true),
                'banner_agenda' => $banner_agenda,
                "desc_agenda" => $this->input->post('desc_agenda', true),
                "is_active" => $is_active,
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc')
            ];    
            
            $this->Agenda_model->updateData($id_agenda, $updateData);
            $this->session->set_flashdata('success', 'Data Agenda Berhasil diperbarui');
            redirect('Admin/Agenda');
        }
    }

    public function destroy($id)
    {
        $this->Agenda_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Agenda berhasil dihapus');
        redirect('Admin/Agenda');
    }

    public function Peserta($id)
    {
        $data = [
            'heading'  =>  'Daftar Member yang mengikuti Agenda',
            'agenda'   =>  $this->Agenda_model->getAgendaById($id),
            'peserta'  =>  $this->Agenda_model->getListAgenda($id) // Pass id agenda
        ];
    
        if (!$data['agenda']) {
            show_404();
        }
    
        $data['id_agenda'] = $id;
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/agenda/peserta', $data);
        $this->load->view('admin/template/footer');
    }
    
    
}