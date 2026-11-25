<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Target extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->model('Target_model','target');
        $this->load->model('Sarmut_model','sarmut');
        $this->load->model('Team_model','team');
        $this->load->library('form_validation');
		is_logged_in();
	}

    private function getNamaBulan($bulan)
    {
        $nama_bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        return isset($nama_bulan[$bulan]) ? $nama_bulan[$bulan] : '';
    }
	
	public function index()
	{
        $filter_tahun = $this->input->get('tahun');
        $filter_bulan = $this->input->get('bulan');
        $filter_user = $this->input->get('user_id');
        $team = $this->getTargetUserOptions();
        $allowed_user_ids = $this->getTargetUserIds($team);

        if ($filter_tahun || $filter_bulan || $filter_user) {
            $target = $this->target->getDataFiltered($filter_tahun, $filter_bulan, $filter_user, $allowed_user_ids);
        } else {
            $target = $this->target->getData($allowed_user_ids);
        }

        $data = [
            'title'         => 'Cognix Marketing Application | Setting Target Sasaran Mutu',
            'header'        => 'Komponen',
            'subheader'     => 'KPI',
            'target'        => $target,
            'sarmut'        => $this->sarmut->getData(),
            'team'          => $team,
            'filter_tahun'  => $filter_tahun,
            'filter_bulan'  => $filter_bulan,
            'filter_user'   => $filter_user
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/target', $data);
		$this->load->view('templates/footer');
	}

    public function create() 
    {
        $team = $this->getTargetUserOptions();
        $allowed_user_ids = $this->getTargetUserIds($team);

        $this->form_validation->set_rules('user_id', 'Nama Karyawan', 'required');
        $this->form_validation->set_rules('sarmut', 'Sasaran Mutu', 'required');
        $this->form_validation->set_rules('tahun', 'Tahun', 'required');
        $this->form_validation->set_rules('bulan', 'Bulan', 'required');
        $this->form_validation->set_rules('target', 'Target', 'required|numeric');
       
        if ($this->form_validation->run() == FALSE) {

            $data = [
                'title'     => 'Cognix Marketing Application | Setting Target Sasaran Mutu',
                'header'    => 'Komponen',
                'subheader' => 'KPI',
                'target'    => $this->target->getData($allowed_user_ids),
                'sarmut'    => $this->sarmut->getData(),
                'team'      => $team,
                'errors'    => validation_errors()
            ];
 
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/target', $data);
            $this->load->view('templates/footer');
 
        } else {
            
            $user_id = $this->input->post('user_id', true);
            $sarmut = $this->input->post('sarmut', true);
            $tahun = $this->input->post('tahun', true);
            $bulan = $this->input->post('bulan', true);
            $target_value = $this->input->post('target', true);

            if (!$this->isAllowedTargetUser($user_id, $allowed_user_ids)) {
                $this->session->set_flashdata('error', 'Karyawan tidak sesuai dengan akses role Anda!');
                redirect('Setting/Target');
                return;
            }

            if (!$this->isValidTargetValue($sarmut, $target_value)) {
                $this->session->set_flashdata('error', 'Target persentase untuk Jumlah Customer Repeat Order harus diisi antara 0 sampai 100!');
                redirect('Setting/Target');
                return;
            }

            // Check if data already exists for this combination
            $existing = $this->target->checkExisting($user_id, $sarmut, $tahun, $bulan);
            
            if ($existing) {
                $this->session->set_flashdata('error', 'Data target untuk kombinasi karyawan, sasaran mutu, tahun, dan bulan tersebut sudah ada!');
                redirect('Setting/Target');
                return;
            }
    
            $data = [
                "user_id"   => $user_id,
                "sarmut"    => $sarmut,
                "tahun"     => $tahun,
                "bulan"     => $bulan,
                "target"    => $target_value,
            ];
    
            $this->target->storeData($data);
            $this->session->set_flashdata('flash', 'Ditambahkan');
            redirect('Setting/Target');
            
        }
    }

    public function edit($id_target)
    {
        $team = $this->getTargetUserOptions();
        $allowed_user_ids = $this->getTargetUserIds($team);
        $edit_data = $this->target->getTargetById($id_target);
        
        if (!$edit_data) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('Setting/Target');
            return;
        }

        if (!$this->isAllowedTargetUser($edit_data['user_id'], $allowed_user_ids)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses mengubah target karyawan ini!');
            redirect('Setting/Target');
            return;
        }
        
        $data = [
            'title'     => 'Cognix Marketing Application | Setting Target Sasaran Mutu',
            'header'    => 'Komponen',
            'subheader' => 'KPI',
            'target'    => $this->target->getData($allowed_user_ids),
            'sarmut'    => $this->sarmut->getData(),
            'team'      => $team,
            'edit_data' => $edit_data
        ];
        
		$this->load->view('templates/header', $data);
		$this->load->view('templates/sidebar');
		$this->load->view('setting/target', $data);
		$this->load->view('templates/footer');
    }

    public function update() 
    {
        $id_target = $this->input->post('id_target');
        $team = $this->getTargetUserOptions();
        $allowed_user_ids = $this->getTargetUserIds($team);
    
        $this->form_validation->set_rules('user_id', 'Nama Karyawan', 'required');
        $this->form_validation->set_rules('sarmut', 'Sasaran Mutu', 'required');
        $this->form_validation->set_rules('tahun', 'Tahun', 'required');
        $this->form_validation->set_rules('bulan', 'Bulan', 'required');
        $this->form_validation->set_rules('target', 'Target', 'required|numeric');
    
        if ($this->form_validation->run() == FALSE) {
    
            $edit_data = $this->target->getTargetById($id_target);
    
            $data = [
                'title'     => 'Cognix Marketing Application | Setting Target Sasaran Mutu',
                'header'    => 'Komponen',
                'subheader' => 'KPI',
                'target'    => $this->target->getData($allowed_user_ids),
                'sarmut'    => $this->sarmut->getData(),
                'team'      => $team,
                'edit_data' => $edit_data,
                'errors'    => validation_errors()
            ];
    
            $this->load->view('templates/header', $data);
            $this->load->view('templates/sidebar');
            $this->load->view('setting/target', $data);
            $this->load->view('templates/footer');
    
        } else {
            
            $user_id = $this->input->post('user_id', true);
            $sarmut = $this->input->post('sarmut', true);
            $tahun = $this->input->post('tahun', true);
            $bulan = $this->input->post('bulan', true);
            $target_value = $this->input->post('target', true);

            $edit_data = $this->target->getTargetById($id_target);
            if (!$edit_data || !$this->isAllowedTargetUser($edit_data['user_id'], $allowed_user_ids) || !$this->isAllowedTargetUser($user_id, $allowed_user_ids)) {
                $this->session->set_flashdata('error', 'Karyawan tidak sesuai dengan akses role Anda!');
                redirect('Setting/Target');
                return;
            }

            if (!$this->isValidTargetValue($sarmut, $target_value)) {
                $this->session->set_flashdata('error', 'Target persentase untuk Jumlah Customer Repeat Order harus diisi antara 0 sampai 100!');
                redirect('Setting/Target/edit/' . $id_target);
                return;
            }

            $existing = $this->target->checkExisting($user_id, $sarmut, $tahun, $bulan, $id_target);
            
            if ($existing) {
                $this->session->set_flashdata('error', 'Data target untuk kombinasi karyawan, sasaran mutu, tahun, dan bulan tersebut sudah ada!');
                redirect('Setting/Target');
                return;
            }
    
            $data = [
                "user_id"   => $user_id,
                "sarmut"    => $sarmut,
                "tahun"     => $tahun,
                "bulan"     => $bulan,
                "target"    => $target_value,
            ];
    
            $this->target->editData($id_target, $data);
            $this->session->set_flashdata('flash', 'Diperbarui');
            redirect('Setting/Target');
            
        }
    }

    public function destroy($id_target)
    {
        $team = $this->getTargetUserOptions();
        $allowed_user_ids = $this->getTargetUserIds($team);
        $target = $this->target->getTargetById($id_target);

        if (!$target || !$this->isAllowedTargetUser($target['user_id'], $allowed_user_ids)) {
            $this->session->set_flashdata('error', 'Anda tidak memiliki akses menghapus target karyawan ini!');
            redirect('Setting/Target');
            return;
        }

        $this->target->deleteData($id_target);
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Setting/Target');
    }

    private function isValidTargetValue($sarmut_id, $target_value)
    {
        if (!$this->isRepeatOrderSarmut($sarmut_id)) {
            return true;
        }

        $target_value = (float) $target_value;
        return $target_value >= 0 && $target_value <= 100;
    }

    private function isRepeatOrderSarmut($sarmut_id)
    {
        $sarmut = $this->sarmut->getSarmutById($sarmut_id);
        $nama_sarmut = isset($sarmut['nama_sarmut']) ? trim($sarmut['nama_sarmut']) : '';

        return strtolower($nama_sarmut) === strtolower('Jumlah Customer Repeat Order');
    }

    private function getTargetUserOptions()
    {
        $role_id = (int) $this->session->userdata('role_id');

        if ($role_id === 5) {
            return $this->team->getProjectMarketingUsers();
        }

        if ($role_id === 6) {
            return $this->team->getRetailMarketingUsers();
        }

        return $this->sarmut->getMarketingUsers();
    }

    private function getTargetUserIds($users)
    {
        return array_values(array_filter(array_map('intval', array_column((array) $users, 'id_user'))));
    }

    private function isAllowedTargetUser($user_id, $allowed_user_ids)
    {
        return in_array((int) $user_id, $allowed_user_ids, true);
    }
	
}
