<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Materi (untuk semua peserta lunas batch) dan sertifikat (per peserta) per batch. */
class Batch extends Admin_Controller
{
    protected $menu = 'jadwal';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Training_model', 'Pendaftaran_model']);
    }

    private function jadwal($id)
    {
        $j = $this->Training_model->getJadwalById((int) $id);
        if (!$j) {
            show_404();
        }
        return $j;
    }

    public function index($idJadwal = 0)
    {
        if (!$idJadwal) {
            redirect('Admin/Jadwal');
        }
        $j = $this->jadwal($idJadwal);
        $data = [
            'j' => $j,
            'files' => $this->db->order_by('tipe, created_at DESC')->get_where('tab_batch_file', ['id_jadwal' => (int) $idJadwal])->result_array(),
            'peserta' => $this->Pendaftaran_model->byJadwal($idJadwal, true),
        ];
        $this->page('admin_v2/batch/index', $data, 'Materi & Sertifikat - ' . $j['judul_training']);
    }

    public function upload($idJadwal = 0)
    {
        $this->postOnly();
        $this->jadwal($idJadwal);
        $tipe = $this->input->post('tipe') === 'sertifikat' ? 'sertifikat' : 'materi';
        $idReg = $tipe === 'sertifikat' ? (int) $this->input->post('id_pendaftaran') : null;
        if ($tipe === 'sertifikat' && !$this->db->where(['id_pendaftaran' => $idReg, 'id_jadwal' => (int) $idJadwal, 'status' => 'lunas'])->count_all_results('tab_pendaftaran')) {
            return $this->back('Admin/Batch/index/' . (int) $idJadwal, null, 'Pilih peserta (lunas) untuk sertifikat.');
        }
        $dir = APPPATH . 'storage/materi/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $this->load->library('upload');
        $this->upload->initialize(['upload_path' => $dir, 'allowed_types' => 'pdf|doc|docx|ppt|pptx|xls|xlsx|zip|jpg|jpeg|png', 'max_size' => 20480, 'encrypt_name' => true], true);
        if (empty($_FILES['berkas']['name']) || !$this->upload->do_upload('berkas')) {
            return $this->back('Admin/Batch/index/' . (int) $idJadwal, null, 'Upload gagal: ' . (empty($_FILES['berkas']['name']) ? 'pilih file.' : strip_tags($this->upload->display_errors('', ''))));
        }
        $f = $this->upload->data();
        $this->db->insert('tab_batch_file', [
            'id_jadwal' => (int) $idJadwal, 'tipe' => $tipe, 'id_pendaftaran' => $idReg,
            'judul' => trim((string) $this->input->post('judul', true)) ?: $f['orig_name'], 'file' => $f['file_name'], 'nama_asli' => substr($f['orig_name'], 0, 190),
        ]);
        $this->back('Admin/Batch/index/' . (int) $idJadwal, ucfirst($tipe) . ' diunggah.');
    }

    public function hapus($idFile = 0)
    {
        $this->postOnly();
        $f = $this->db->get_where('tab_batch_file', ['id_file' => (int) $idFile])->row_array();
        if ($f) {
            @unlink(APPPATH . 'storage/materi/' . basename($f['file']));
            $this->db->delete('tab_batch_file', ['id_file' => $f['id_file']]);
        }
        $this->back('Admin/Batch/index/' . ($f['id_jadwal'] ?? 0), 'File dihapus.');
    }
}
