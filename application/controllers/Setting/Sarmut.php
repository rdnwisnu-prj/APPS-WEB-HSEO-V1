<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sarmut extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Sarmut_model','sarmut');
        $this->load->model('KPI_model','kpi');
        $this->load->library('form_validation');
		is_logged_in();
	}
	
	public function index()
	{
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Sasaran Mutu',
            'header'    => 'Komponen',
            'subheader' => 'KPI',
            'sarmut'    => $this->sarmut->getData()
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/sarmut', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $this->form_validation->set_rules('nama_sarmut', 'Nama Sasaran Mutu', 'required');
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Cognix Marketing Application | Setting Sasaran Mutu',
                'header'    => 'Komponen',
                'subheader' => 'KPI',
                'sarmut'    => $this->sarmut->getData(),
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/sarmut', $data);
            $this->load->view('templates/footer');
 
        } else {
    
            $data = [
                "nama_sarmut"   => $this->input->post('nama_sarmut', true)
            ];
    
            $this->sarmut->storeData($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Sarmut');
            
        }
    }

    public function edit($id_sarmut)
    {
        $edit_data = $this->sarmut->getSarmutById($id_sarmut);
        
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Sasaran Mutu',
            'header'    => 'Komponen',
            'subheader' => 'KPI',
            'sarmut'    => $this->sarmut->getData(),
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/sarmut', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_sarmut = $this->input->post('id_sarmut');
    
        $this->form_validation->set_rules('nama_sarmut', 'Nama Sasaran Mutu', 'required');
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->sarmut->getSarmutById($id_sarmut);
    
            $data = [
                'title'     => 'Cognix Marketing Application | Setting Sasaran Mutu',
                'header'    => 'Komponen',
                'subheader' => 'KPI',
                'sarmut'    => $this->sarmut->getData(),
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/sarmut', $data);
            $this->load->view('templates/footer');
    
        } else {
    
            $data = [
                "nama_sarmut"   => $this->input->post('nama_sarmut', true)
            ];
    
            $this->sarmut->editData($id_sarmut, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Sarmut');
            
        }
    }

    public function destroy($id_sarmut)
    {
        $this->sarmut->deleteData($id_sarmut);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Sarmut');
    }
	
}