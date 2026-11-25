<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kpi extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Kpi_model','kpi');
        $this->load->library('form_validation');
		is_logged_in();
	}
	
	public function index()
	{
        $data = [
            'title'     => 'Pengaturan KPI - Aplikasi CRM Cakra Medika',
            'header'    => 'KPI Management',
            'kpi'       => $this->kpi->getData(),
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/kpi', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $this->form_validation->set_rules('nama_kpi', 'Nama KPI', 'required');
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Pengaturan KPI - Aplikasi CRM Cakra Medika',
                'header'    => 'KPI Management',
                'kpi'       => $this->kpi->getData(),
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/kpi', $data);
            $this->load->view('templates/footer');
 
        } else {
    
            $data = [
                "nama_kpi"      => $this->input->post('nama_kpi', true),
                "satuan"        => $this->input->post('satuan', true),
                "tipe_target"   => $this->input->post('tipe_target', true),
            ];
    
            $this->kpi->storeData($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Kpi');
            
        }
    }

    public function edit($id_kpi)
    {
        $edit_data = $this->kpi->getKPIById($id_kpi);
        
        $data = [
            'title'     => 'Pengaturan KPI - Aplikasi CRM Cakra Medika',
            'header'    => 'KPI Management',
            'kpi'       => $this->kpi->getData(),
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/kpi', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_kpi = $this->input->post('id_kpi');
    
        $this->form_validation->set_rules('nama_kpi', 'Nama KPI', 'required');
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->kpi->getKPIById($id_kpi);
    
            $data = [
                'title'     => 'Pengaturan KPI - Aplikasi CRM Cakra Medika',
                'header'    => 'KPI Management',
                'kpi'       => $this->kpi->getData(),
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/kpi', $data);
            $this->load->view('templates/footer');
    
        } else {
    
            $data = [
                "nama_kpi"      => $this->input->post('nama_kpi', true),
                "satuan"        => $this->input->post('satuan', true),
                "tipe_target"   => $this->input->post('tipe_target', true),
            ];
    
            $this->kpi->editData($id_kpi, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Kpi');
            
        }
    }

    public function destroy($id)
    {
        $this->kpi->deleteData($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Kpi');
    }
	
}