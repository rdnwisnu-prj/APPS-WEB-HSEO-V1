<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pengurus extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Pengurus_model');
        $this->load->model('Jabatan_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']		= 'Pengaturan Halaman Data Pengurus';
        $data['pengurus']		= $this->Pengurus_model->getPengurus();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/pengurus/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function store()
    {
        $data['heading'] = 'Pengaturan Data Pengurus';
        $data['subheading'] = 'Tambah Data Pengurus';
        $data['jabatan'] = $this->Jabatan_model->getJabatan();
    
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');
        $this->form_validation->set_rules('nama_pengurus', 'Nama Pengurus', 'required');
    
        if (empty($_FILES['foto_pengurus']['name'])) {
            $this->form_validation->set_rules('foto_pengurus', 'Foto Pengurus', 'required');
        }
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/pengurus/add', $data);
            $this->load->view('admin/template/footer');
        } else {

            $configFoto = [
                'upload_path'   => './uploads/img/foto_pengurus/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 512,
                'file_name'     => time() . '_' . $_FILES['foto_pengurus']['name']
            ];
            $this->load->library('upload', $configFoto, 'fotoUpload');
            $this->fotoUpload->initialize($configFoto);
    
            if (!$this->fotoUpload->do_upload('foto_pengurus')) {
                $this->session->set_flashdata('error', 'Foto gagal diupload');
                redirect('Admin/Pengurus/store');
            } else {
                $fotoData = $this->fotoUpload->data();
                $data['foto_pengurus'] = $fotoData['file_name'];
            }
    
            // Data Utama
            $dataPengurus = [
                "foto_pengurus" => $data['foto_pengurus'],
                "jabatan" => $this->input->post('jabatan', true),
                "nama_pengurus" => $this->input->post('nama_pengurus', true),
            ];

            $this->Pengurus_model->addData($dataPengurus);
            $this->session->set_flashdata('success', 'Data Pengurus Berhasil ditambahkan');
            redirect('Admin/Pengurus');
        }
    }    

    public function update($id)
    {
        $data['heading']        = 'Pengaturan Data Pengurus';
        $data['subheading']     = 'Update Data Pengurus';
        $data['jabatan']        = $this->Jabatan_model->getJabatan();
        $data['pengurus']       = $this->Pengurus_model->getPengurusById($id);
    
        $this->form_validation->set_rules('nama_pengurus', 'Nama Pengurus', 'required');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/pengurus/edit', $data);
            $this->load->view('admin/template/footer');
        } else {

            $foto_pengurus = $data['pengurus']['foto_pengurus'];

            if (!empty($_FILES['foto_pengurus']['name'])) {
                $configPhoto = [
                    'upload_path'   => './uploads/img/foto_pengurus/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 512,
                    'file_name'     => time() . '_' . $_FILES['foto_pengurus']['name']
                ];
    
                $this->load->library('upload', $configPhoto, 'photoUpload');
                $this->photoUpload->initialize($configPhoto);
    
                if ($this->photoUpload->do_upload('foto_pengurus')) {
                    $photoData = $this->photoUpload->data();
                    $foto_pengurus = $photoData['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Foto gagal diupload');
                    redirect('Admin/Pengurus/update/' . $id_pengurus);
                }
            }
    
            $updateData = [
                'foto_pengurus' => $foto_pengurus,
                'jabatan'       => $this->input->post('jabatan', true),
                'nama_pengurus' => $this->input->post('nama_pengurus', true)
            ];
    
            $this->Pengurus_model->updatePengurus($id, $updateData);
            $this->session->set_flashdata('success', 'Data Pengurus Berhasil diperbarui');
            redirect('Admin/Pengurus');
        }
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Pengurus_model->deleteData($id);
        $this->session->set_flashdata('success', 'Data Pengurus berhasil dihapus');
        redirect('Admin/Pengurus');
    }
    
}