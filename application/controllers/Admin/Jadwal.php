<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jadwal extends Admin_Controller
{
    protected $menu = 'jadwal';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Training_model');
    }

    public function index()
    {
        $idT = (int) $this->input->get('training');
        $data['rows'] = $this->Training_model->jadwalAdminList($idT ?: null);
        $data['trainings'] = array_column($this->Training_model->adminList(), 'judul_training', 'id_training');
        $data['filter'] = $idT;
        $data['page_actions'] = '<a class="btn btn-outline-success" href="' . base_url('Admin/JadwalImport') . '"><i class="ti ti-file-import"></i> Impor Excel</a> <a class="btn btn-primary js-oc" href="' . base_url('Admin/Jadwal/form' . ($idT ? '?training=' . $idT : '')) . '"><i class="ti ti-plus"></i> Tambah Batch</a>';
        $this->page('admin_v2/jadwal/index', $data, 'Jadwal / Batch');
    }

    private function formData($id)
    {
        $row = $id ? $this->db->get_where('tab_training_jadwal', ['id_jadwal' => (int) $id])->row_array() : [];
        if ($id && !$row) {
            show_404();
        }
        if (!$id && $this->input->get('training')) {
            $row['id_training'] = (int) $this->input->get('training');
        }
        $hari = [];
        if (!empty($row['id_jadwal'])) {
            foreach ($this->db->order_by('urut')->get_where('tab_jadwal_hari', ['id_jadwal' => (int) $row['id_jadwal']])->result_array() as $h) {
                $hari[$h['urut']] = $h['tanggal'];
            }
        }
        return ['row' => $row, 'hari' => $hari, 'trainings' => array_column($this->Training_model->adminList(), 'judul_training', 'id_training')];
    }

    public function form($id = 0)
    {
        $this->page('admin_v2/jadwal/form', $this->formData($id), $id ? 'Ubah Batch' : 'Tambah Batch');
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post('id_jadwal');
        $this->form_validation->set_rules('id_training', 'Pelatihan', 'required|integer');
        $hari = [];
        for ($h = 1; $h <= 5; $h++) {
            $d = trim((string) $this->input->post('hari_' . $h));
            if ($d !== '') {
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $d) || !strtotime($d)) {
                    return $this->back('Admin/Jadwal/form/' . ($id ?: ''), null, 'Tanggal Hari ' . $h . ' tidak valid.');
                }
                $hari[] = $d;
            }
        }
        sort($hari);
        if ($hari) {
            $_POST['tgl_mulai'] = $hari[0];
            $_POST['tgl_selesai'] = end($hari);
        }
        $this->form_validation->set_rules('tgl_mulai', 'Tanggal mulai', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[buka,penuh,selesai]');
        $this->form_validation->set_rules('kuota', 'Kuota', 'integer');
        if ($this->form_validation->run() === false) {
            return $this->page('admin_v2/jadwal/form', $this->formData($id), 'Batch');
        }
        $mulai = $this->input->post('tgl_mulai');
        $selesai = $this->input->post('tgl_selesai') ?: null;
        if ($selesai && $selesai < $mulai) {
            return $this->back('Admin/Jadwal/form/' . ($id ?: ''), null, 'Tanggal selesai tidak boleh sebelum tanggal mulai.');
        }
        $kode = trim((string) $this->input->post('kode_batch')) ?: null;
        if ($kode) {
            $this->db->where('kode_batch', $kode);
            if ($id) {
                $this->db->where('id_jadwal !=', $id);
            }
            if ($this->db->count_all_results('tab_training_jadwal') > 0) {
                return $this->back('Admin/Jadwal/form/' . ($id ?: ''), null, 'Kode batch sudah dipakai.');
            }
        }
        $int = function ($k) { $v = $this->input->post($k); return $v === '' || $v === null ? null : (int) $v; };
        $kuota = $int('kuota');
        if ($kuota !== null && $kuota > 45) {
            return $this->back('Admin/Jadwal/form/' . ($id ?: ''), null, 'Kuota maksimal 45 peserta per batch.');
        }
        $idSaved = $this->Training_model->jadwalSave($id, [
            'id_training' => (int) $this->input->post('id_training'),
            'kode_batch' => $kode,
            'tgl_mulai' => $mulai,
            'tgl_selesai' => $selesai,
            'lokasi' => $this->input->post('lokasi'),
            'kuota' => $kuota,
            'link_grup_wa' => trim((string) $this->input->post('link_grup_wa')) ?: null,
            'harga_override' => $int('harga_override'),
            'instruktur' => $this->input->post('instruktur'),
            'catatan' => $this->input->post('catatan'),
            'status' => $this->input->post('status'),
        ]);
        $this->db->delete('tab_jadwal_hari', ['id_jadwal' => $idSaved]);
        foreach (array_values(array_unique($hari)) as $u => $d) {
            $this->db->insert('tab_jadwal_hari', ['id_jadwal' => $idSaved, 'urut' => $u + 1, 'tanggal' => $d]);
        }
        $this->back('Admin/Jadwal', 'Batch disimpan.');
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $this->Training_model->jadwalDelete($id);
        $this->back('Admin/Jadwal', 'Batch dihapus.');
    }
}
