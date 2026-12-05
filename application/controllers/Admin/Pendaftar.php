<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pendaftar extends Admin_Controller
{
    protected $menu = 'pendaftar';

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Pendaftaran_model', 'Training_model']);
        $this->load->helper('xlsx');
    }

    private function filters()
    {
        return [
            (string) $this->input->get('status'),
            (int) $this->input->get('training'),
            trim((string) $this->input->get('q')),
            (int) $this->input->get('jadwal'),
        ];
    }

    private function jadwalOpsi()
    {
        $out = [];
        foreach ($this->Training_model->jadwalAdminList() as $j) {
            $out[$j['id_jadwal']] = ($j['kode_batch'] ? $j['kode_batch'] . ' · ' : '') . $j['judul_training'] . ' · ' . rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']);
        }
        return $out;
    }

    public function index()
    {
        $this->Pendaftaran_model->expireHold();
        [$status, $idT, $q, $idJ] = $this->filters();
        $data['rows'] = $this->Pendaftaran_model->search($status, $idT, $q, $idJ);
        $data['status'] = $status;
        $data['filter_training'] = $idT;
        $data['filter_jadwal'] = $idJ;
        $data['q'] = $q;
        $data['trainings'] = array_column($this->Training_model->adminList(), 'judul_training', 'id_training');
        $data['jadwal_opsi'] = $this->jadwalOpsi();
        $data['count'] = $this->Pendaftaran_model->countByStatus();
        $qs = http_build_query(['status' => $status, 'training' => $idT ?: '', 'q' => $q, 'jadwal' => $idJ ?: '']);
        $data['page_actions'] = '<a class="btn btn-outline-success" href="' . base_url('Admin/Pendaftar/export?format=xlsx&' . $qs) . '"><i class="ti ti-file-spreadsheet"></i> Export Excel</a> '
            . '<a class="btn btn-outline-light shadow" href="' . base_url('Admin/Pendaftar/export?format=csv&' . $qs) . '"><i class="ti ti-download"></i> CSV</a>';
        $this->page('admin_v2/pendaftar/index', $data, 'Pendaftar');
    }

    public function detail($id = 0)
    {
        $this->Pendaftaran_model->expireHold();
        $row = $this->Pendaftaran_model->getById($id);
        if (!$row) {
            show_404();
        }
        $berkas = $row['id_peserta'] ? $this->db->order_by('created_at', 'DESC')->get_where('tab_peserta_berkas', ['id_peserta' => (int) $row['id_peserta']])->result_array() : [];
        $this->page('admin_v2/pendaftar/detail', ['r' => $row, 'berkas' => $berkas], 'Detail ' . $row['kode_reg']);
    }

    public function status($id = 0)
    {
        $this->postOnly();
        $status = (string) $this->input->post('status');
        $reg = $this->Pendaftaran_model->getById($id);
        if (!$reg) {
            show_404();
        }
        if ($status === 'lunas' && $reg['status'] !== 'lunas') {
            // slot dikunci dulu; pastikan kuota batch belum melebihi 45 oleh pendaftar lain
            $res = $this->Pendaftaran_model->tandaiLunas($id);
            if (!$res) {
                return $this->back('Admin/Pendaftar/detail/' . (int) $id, null, 'Gagal menandai lunas.');
            }
            $sent = kirim_email_akun($res['peserta'], $res['password'], $res['reg']);
            $this->db->where('id_pendaftaran', (int) $id)->update('tab_pendaftaran', ['catatan_admin' => $this->input->post('catatan_admin', true)]);
            $msg = 'Ditandai lunas. Akun peserta ' . ($res['password'] === null ? 'sudah ada (dipakai ulang).' : 'dibuat.') . ' Email ' . ($sent ? 'terkirim.' : 'GAGAL terkirim (cek konfigurasi SMTP).');
            if ($res['password'] !== null) {
                // tampil sekali ke admin agar bisa dikirim manual via WA bila email gagal
                $this->session->set_flashdata('akun_baru', ['email' => $res['peserta']['email'], 'password' => $res['password'], 'telp' => $reg['telp'], 'sent' => $sent]);
            }
            return $this->back('Admin/Pendaftar/detail/' . (int) $id, $msg);
        }
        $ok = $this->Pendaftaran_model->updateStatus($id, $status, $this->input->post('catatan_admin'));
        $this->back('Admin/Pendaftar/detail/' . (int) $id, $ok ? 'Status diperbarui.' : null, $ok ? null : 'Status tidak valid.');
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $this->Pendaftaran_model->delete($id);
        $this->back('Admin/Pendaftar', 'Pendaftar dihapus.');
    }

    /** Unduh berkas peserta (hanya admin). */
    public function berkas($idBerkas = 0)
    {
        $b = $this->db->get_where('tab_peserta_berkas', ['id_berkas' => (int) $idBerkas])->row_array();
        if (!$b) {
            show_404();
        }
        kirim_berkas_privat(APPPATH . 'storage/berkas/' . basename($b['file']), $b['nama_asli'] ?: $b['file']);
    }

    public function export()
    {
        $this->Pendaftaran_model->expireHold();
        [$status, $idT, $q, $idJ] = $this->filters();
        $rows = $this->Pendaftaran_model->search($status, $idT, $q, $idJ);
        $head = ['Kode', 'Tanggal Daftar', 'Nama Lengkap', 'NIK', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin', 'Pendidikan Terakhir', 'Alamat', 'Email', 'Telepon/WA', 'Perusahaan', 'Jabatan', 'Kota', 'Pelatihan', 'Batch', 'Jumlah', 'Pembayaran', 'Status', 'Catatan'];
        $data = [$head];
        foreach ($rows as $r) {
            $data[] = [$r['kode_reg'], $r['created_at'], $r['nama'], $r['nik'], $r['tempat_lahir'], $r['tgl_lahir'], $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($r['jenis_kelamin'] === 'P' ? 'Perempuan' : ''), $r['pendidikan'], $r['alamat'], $r['email'], $r['telp'], $r['perusahaan'], $r['jabatan'], $r['kota'], $r['judul_training'],
                $r['tgl_mulai'] ? rentang_tgl($r['tgl_mulai'], $r['tgl_selesai']) : '', $r['jumlah_peserta'], strtoupper($r['metode_bayar']), reg_status_label($r['status']), $r['catatan']];
        }
        $nama = 'peserta' . ($idJ ? '-batch' . $idJ : '') . '-' . date('Ymd-His');
        if ($this->input->get('format') === 'csv') {
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="' . $nama . '.csv"');
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            foreach ($data as $cells) {
                fputcsv($out, array_map(function ($c) { return (is_string($c) && $c !== '' && strpos("=+-@\t\r", $c[0]) !== false) ? "'" . $c : $c; }, $cells));
            }
            fclose($out);
            return;
        }
        xlsx_download($nama . '.xlsx', $data, 'Peserta');
    }
}
