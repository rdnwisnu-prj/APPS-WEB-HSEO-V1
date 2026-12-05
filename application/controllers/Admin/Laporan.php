<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Laporan pendaftaran per pelatihan, filter periode/status, export CSV. */
class Laporan extends Admin_Controller
{
    protected $menu = 'laporan';

    private function filters()
    {
        $this->load->model('Pendaftaran_model');
        $dari = $this->input->get('dari') ?: date('Y-m-01');
        $sampai = $this->input->get('sampai') ?: date('Y-m-d');
        $ok = '/^\d{4}-\d{2}-\d{2}$/';
        return [
            'dari' => preg_match($ok, $dari) ? $dari : date('Y-m-01'),
            'sampai' => preg_match($ok, $sampai) ? $sampai : date('Y-m-d'),
            'status' => in_array($this->input->get('status'), Pendaftaran_model::STATUS, true) ? $this->input->get('status') : '',
        ];
    }

    private function rekap($f)
    {
        $this->Pendaftaran_model->expireHold();
        $this->db->select('t.id_training, t.judul_training, COUNT(p.id_pendaftaran) AS jml_daftar, COALESCE(SUM(p.jumlah_peserta),0) AS jml_peserta, SUM(p.status="lunas") AS jml_lunas, SUM(p.status="batal") AS jml_batal, SUM(p.status="kedaluwarsa") AS jml_kedaluwarsa', false)
            ->from('tab_pendaftaran p')->join('tab_training t', 't.id_training = p.id_training', 'left')
            ->where('DATE(p.created_at) >=', $f['dari'])->where('DATE(p.created_at) <=', $f['sampai']);
        if ($f['status']) {
            $this->db->where('p.status', $f['status']);
        }
        return $this->db->group_by('t.id_training, t.judul_training')->order_by('jml_daftar', 'DESC')->get()->result_array();
    }

    public function index()
    {
        $f = $this->filters();
        $data = $f + ['rows' => $this->rekap($f)];
        $data['page_actions'] = '<a class="btn btn-outline-success" href="' . base_url('Admin/Laporan/export?' . http_build_query($f)) . '"><i class="ti ti-download"></i> Export CSV</a>';
        $this->page('admin_v2/laporan/index', $data, 'Laporan');
    }

    public function export()
    {
        $f = $this->filters();
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="laporan-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fwrite($out, "\xEF\xBB\xBF");
        fputcsv($out, ['Pelatihan', 'Jumlah Pendaftaran', 'Jumlah Peserta', 'Lunas', 'Kedaluwarsa', 'Batal']);
        foreach ($this->rekap($f) as $r) {
            fputcsv($out, [$r['judul_training'] ?: '(dihapus)', $r['jml_daftar'], $r['jml_peserta'], $r['jml_lunas'], $r['jml_kedaluwarsa'], $r['jml_batal']]);
        }
        fclose($out);
        exit;
    }
}
