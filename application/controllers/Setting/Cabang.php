<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cabang extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Cabang_model','cabang');
        $this->load->library('form_validation');
		is_logged_in();
	}
	
	public function index()
	{
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Cabang',
            'header'    => 'Setting & Report',
            'subheader' => 'Cabang',
            'cabang'    => $this->cabang->getData(),
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/cabang', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $this->setCabangValidationRules();
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Cognix Marketing Application | Setting Cabang',
                'header'    => 'Setting & Report',
                'subheader' => 'Cabang',
                'cabang'    => $this->cabang->getData(),
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/cabang', $data);
            $this->load->view('templates/footer');
 
        } else {
    
            $data = [
                "nama_cabang" => $this->input->post('nama_cabang', true),
                "tipe_cabang" => $this->input->post('tipe_cabang', true),
                "lokasi"      => $this->input->post('lokasi', true),
                "status"      => (int) $this->input->post('status', true),
            ];
    
            $this->cabang->storeData($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Cabang');
            
        }
    }

    public function edit($id_cabang)
    {
        $edit_data = $this->cabang->getCabangsById($id_cabang);
        
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Cabang',
            'header'    => 'Setting & Report',
            'subheader' => 'Cabang',
            'cabang'    => $this->cabang->getData(),
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/cabang', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_cabang = $this->input->post('id_cabang');
    
        $this->setCabangValidationRules();
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->cabang->getCabangsById($id_cabang);
    
            $data = [
                'title'     => 'Cognix Marketing Application | Setting Cabang',
                'header'    => 'Setting & Report',
                'subheader' => 'Cabang',    
                'cabang'    => $this->cabang->getData(),
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/cabang', $data);
            $this->load->view('templates/footer');
    
        } else {
    
            $data = [
                "nama_cabang" => $this->input->post('nama_cabang', true),
                "tipe_cabang" => $this->input->post('tipe_cabang', true),
                "lokasi"      => $this->input->post('lokasi', true),
                "status"      => (int) $this->input->post('status', true),
            ];
    
            $this->cabang->editData($id_cabang, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Cabang');
            
        }
    }

    public function destroy($id)
    {
        $this->cabang->deleteData($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Cabang');
    }

    private function setCabangValidationRules()
    {
        $this->form_validation->set_rules('nama_cabang', 'Nama Cabang', 'required|trim');
        $this->form_validation->set_rules('tipe_cabang', 'Tipe Cabang', 'required|trim|in_list[Head Office,Branch,Retail,Project,Other]');
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required|trim');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');
    }
	
}
