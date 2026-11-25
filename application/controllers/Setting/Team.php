<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Team extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Team_model','team');
        $this->load->library('form_validation');
		is_logged_in();
	}
	
	public function index()
	{
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Team',
            'header'    => 'Users & Team',
            'subheader' => 'Team Setting',
            'team'      => $this->team->getDataTeam(),
            'user'      => $this->team->getDataSPV(),
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/team', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $this->form_validation->set_rules('nama_team', 'Nama Team', 'required');
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Cognix Marketing Application | Setting Team',
                'header'    => 'Users & Team',
                'subheader' => 'Team Setting',
                'team'      => $this->team->getDataTeam(),
                'user'      => $this->team->getDataSPV(),
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/team', $data);
            $this->load->view('templates/footer');
 
        } else {
    
            $data = [
                "nama_team" => $this->input->post('nama_team', true),
                "id_spv"    => $this->input->post('id_spv', true),
                "deskripsi" => $this->input->post('deskripsi', true),
            ];
    
            $this->team->storeDataTeam($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Team');
            
        }
    }

    public function edit($id_team)
    {
        $edit_data = $this->team->getTeamById($id_team);
        
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Team',
            'header'    => 'Users & Team',
            'subheader' => 'Team Setting',
            'team'      => $this->team->getDataTeam(),
            'user'      => $this->team->getDataSPV(),
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/team', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_team = $this->input->post('id_team');
    
        $this->form_validation->set_rules('nama_team', 'Nama Team', 'required');
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->team->getTeamById($id_team);
    
            $data = [
                'title'     => 'Cognix Marketing Application | Setting Team',
                'header'    => 'Users & Team',
                'subheader' => 'Team Setting',
                'team'      => $this->team->getDataTeam(),
                'user'      => $this->team->getDataSPV(),
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/team', $data);
            $this->load->view('templates/footer');
    
        } else {
    
            $data = [
                "nama_team" => $this->input->post('nama_team', true),
                "id_spv"    => $this->input->post('id_spv', true),
                "deskripsi" => $this->input->post('deskripsi', true),
            ];
    
            $this->team->editDataTeam($id_team, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Team');
            
        }
    }

    public function destroy($id)
    {
        $this->team->deleteDataTeam($id);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Team');
    }
	
}