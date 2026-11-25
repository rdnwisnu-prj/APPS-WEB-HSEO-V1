<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Agenda extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Setting_model');
        $this->load->model('Agenda_model');
	}
	
	public function index()
	{
		$metaData = $this->Setting_model->getMetaData('agenda');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
	
		$data['konfig'] = $this->Setting_model->getSetting();
		$data['agenda'] = $this->Agenda_model->getData();
	
	
		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('agenda', $data);
		$this->load->view('layouts/footer_medicate', $data);
	}
	

	public function Detail($id)
	{
		$metaData = $this->Setting_model->getMetaDetail('agenda');
		$data['title'] = $metaData->title;
		$data['meta_keyword'] = $metaData->meta_keyword;
		$data['meta_desc'] = $metaData->meta_desc;
		
		$data['konfig'] = $this->Setting_model->getSetting();
		$data['agenda'] = $this->Agenda_model->getAgendaById($id);
	
		// Cek apakah member sudah mendaftar agenda
		$member_id = $this->session->userdata('id_member');
		$data['is_logged_in'] = $this->session->userdata('logged_in');
		$data['is_member'] = $this->session->userdata('role') == 'member';
		$data['is_registered'] = false; // Default false, artinya member belum terdaftar
	
		if ($data['is_logged_in']) {
			// Cek apakah member sudah terdaftar di agenda
			$is_registered = $this->Agenda_model->checkMemberRegistration($id, $member_id);
			if ($is_registered) {
				$data['is_registered'] = true;
			}
		}
	
		$this->load->view('layouts/header_medicate', $data);
		$this->load->view('layouts/breadcrumb_medicate', $data);
		$this->load->view('detail-agenda', $data);
		$this->load->view('layouts/footer_medicate', $data);
	}
	

	public function search()
	{
		$keyword = $this->input->get('keyword', true);
		$result = $this->Agenda_model->searchAgenda($keyword);
		echo json_encode($result);
	}

	public function registerAgenda()
	{
		$agenda_id = $this->input->post('agenda_id');
		$member_id = $this->session->userdata('id_member');

		// Insert data ke tabel tab_agenda_list
		$data = [
			'agenda_id' => $agenda_id,
			'member_id' => $member_id
		];

		$this->db->insert('tab_agenda_list', $data);

		echo json_encode(['status' => 'success', 'message' => 'Successfully registered']);
	}
}