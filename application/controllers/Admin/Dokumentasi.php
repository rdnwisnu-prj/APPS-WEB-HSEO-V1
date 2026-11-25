<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokumentasi extends Admin_Konten_Controller
{
    protected $key = 'dokumentasi';
    protected $judul = 'Dokumentasi Pelatihan';
    protected $imgField = 'foto';
    protected $imgFolder = 'dokumentasi';
    protected $cols = [['Judul', 'judul'], ['Tanggal', 'tgl_dokumentasi'], ['Aktif', 'aktif']];
    protected $rules = [['judul', 'Judul', 'required|max_length[200]']];

    public function __construct()
    {
        parent::__construct();
        $tr = ['' => '- Umum -'] + array_column($this->db->select('id_training, judul_training')->order_by('judul_training')->get('tab_training')->result_array(), 'judul_training', 'id_training');
        $jd = ['' => '- Tidak spesifik -'];
        foreach ($this->db->select('id_jadwal, kode_batch, tgl_mulai')->order_by('tgl_mulai', 'DESC')->get('tab_training_jadwal')->result_array() as $j) {
            $jd[$j['id_jadwal']] = ($j['kode_batch'] ?: 'Batch #' . $j['id_jadwal']) . ' (' . $j['tgl_mulai'] . ')';
        }
        $this->fields = [
            ['judul', 'Judul', 'input', ['required' => 1, 'col' => 12]],
            ['id_training', 'Pelatihan', 'select', ['opts' => $tr, 'col' => 6]],
            ['id_jadwal', 'Batch / Jadwal', 'select', ['opts' => $jd, 'col' => 6]],
            ['tgl_dokumentasi', 'Tanggal', 'date', ['col' => 6]],
            ['urutan', 'Urutan', 'number', ['col' => 3, 'default' => 0]],
            ['aktif', 'Aktif', 'check', ['default' => 1, 'col' => 3]],
            ['deskripsi', 'Deskripsi', 'textarea', ['rows' => 4]],
        ];
    }
}
