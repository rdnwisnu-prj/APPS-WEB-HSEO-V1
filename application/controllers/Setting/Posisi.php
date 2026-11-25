<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Posisi extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Posisi_model','posisi');
        $this->load->library('form_validation');
		is_logged_in();
	}
	
	public function index()
	{
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Posisi',
            'header'    => 'Komponen',
            'subheader' => 'Pengaturan',
            'posisi'    => $this->posisi->getData(),
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/posisi', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $this->form_validation->set_rules('nama_posisi', 'Nama cabang', 'required');
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Cognix Marketing Application | Setting Posisi',
                'header'    => 'Komponen',
                'subheader' => 'Pengaturan',
                'posisi'    => $this->posisi->getData(),
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/posisi', $data);
            $this->load->view('templates/footer');
 
        } else {
    
            $data = [
                "nama_posisi"     => $this->input->post('nama_posisi', true)
            ];
    
            $this->posisi->storeData($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Posisi');
            
        }
    }

    public function edit($id_posisi)
    {
        $edit_data = $this->posisi->getPosisiById($id_posisi);
        
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Posisi',
            'header'    => 'Komponen',
            'subheader' => 'Pengaturan',
            'posisi'    => $this->posisi->getData(),
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/posisi', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_posisi = $this->input->post('id_posisi');
    
        $this->form_validation->set_rules('nama_posisi', 'Nama posisi', 'required');
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->posisi->getPosisiById($id_posisi);
    
            $data = [
                'title'     => 'Cognix Marketing Application | Setting Posisi',
                'header'    => 'Komponen',
                'subheader' => 'Pengaturan',
                'posisi'    => $this->posisi->getData(),
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/posisi', $data);
            $this->load->view('templates/footer');
    
        } else {
    
            $data = [
                "nama_posisi"     => $this->input->post('nama_posisi', true)
            ];
    
            $this->posisi->editData($id_posisi, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Posisi');
            
        }
    }

    public function destroy($id)
    {
        $this->posisi->deleteData($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Posisi');
    }
	
}