<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Impor jadwal dari Excel: format Hari 1..Hari 5 atau grid bulan (file Jadwal Public Training). */
class JadwalImport extends Admin_Controller
{
    protected $menu = 'jadwal';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Training_model');
        $this->load->helper('xlsx');
        $this->load->library('Jadwal_importer');
    }

    private function tmpFile($token)
    {
        return APPPATH . 'cache/impor_' . preg_replace('/[^a-f0-9]/', '', $token) . '.json';
    }

    public function index()
    {
        $this->page('admin_v2/jadwal/import', ['entries' => null, 'warn' => []], 'Impor Jadwal');
    }

    /** Unduh template format Hari 1 - Hari 5. */
    public function template()
    {
        $contoh = [['Pelatihan', 'Kode Batch', 'Lokasi', 'Kuota', 'Harga', 'Hari 1', 'Hari 2', 'Hari 3', 'Hari 4', 'Hari 5', 'Link Grup WA'],
            ['K3 Operator Forklift Kelas I', 'FK1-2027-01', 'Bandung', 45, 4550000, '2027-01-04', '2027-01-05', '2027-01-06', '2027-01-07', '2027-01-08', '']];
        xlsx_download('template-impor-jadwal.xlsx', $contoh, 'Jadwal');
    }

    public function preview()
    {
        $this->postOnly();
        if (empty($_FILES['berkas']['tmp_name']) || !is_uploaded_file($_FILES['berkas']['tmp_name'])) {
            return $this->back('Admin/JadwalImport', null, 'Pilih file Excel (.xlsx) terlebih dahulu.');
        }
        if (strtolower(pathinfo($_FILES['berkas']['name'], PATHINFO_EXTENSION)) !== 'xlsx' || $_FILES['berkas']['size'] > 5 * 1048576) {
            return $this->back('Admin/JadwalImport', null, 'File harus .xlsx dan maksimal 5 MB.');
        }
        $x = xlsx_read($_FILES['berkas']['tmp_name']);
        if (!$x) {
            return $this->back('Admin/JadwalImport', null, 'File Excel tidak dapat dibaca.');
        }
        [$entries, $warn] = Jadwal_importer::parse($x['sheets'], (int) $this->input->post('tahun') ?: null);

        $trainings = [];
        foreach ($this->db->get('tab_training')->result_array() as $t) {
            $trainings[$this->norm($t['judul_training'])] = $t;
        }
        $ada = [];
        foreach ($this->db->select('id_training, tgl_mulai')->get('tab_training_jadwal')->result_array() as $j) {
            $ada[$j['id_training'] . '|' . $j['tgl_mulai']] = true;
        }
        foreach ($entries as $i => &$e) {
            $t = $trainings[$this->norm($e['nama'])] ?? null;
            $e['id_training'] = $t['id_training'] ?? null;
            $e['status_impor'] = !$t ? 'training_baru' : (isset($ada[$t['id_training'] . '|' . $e['mulai']]) ? 'duplikat' : 'baru');
        }
        unset($e);

        $token = bin2hex(random_bytes(8));
        file_put_contents($this->tmpFile($token), json_encode($entries));
        $this->page('admin_v2/jadwal/import', ['entries' => $entries, 'warn' => $warn, 'token' => $token], 'Pratinjau Impor Jadwal');
    }

    public function commit()
    {
        $this->postOnly();
        $f = $this->tmpFile((string) $this->input->post('token'));
        if (!is_file($f)) {
            return $this->back('Admin/JadwalImport', null, 'Sesi impor kedaluwarsa. Unggah ulang file.');
        }
        $entries = json_decode(file_get_contents($f), true) ?: [];
        $pilih = array_map('intval', (array) $this->input->post('pilih'));
        $stat = ['jadwal' => 0, 'training' => 0, 'lewat' => 0];
        $this->db->trans_start();
        $cache = [];
        foreach ($pilih as $i) {
            if (!isset($entries[$i])) {
                continue;
            }
            $e = $entries[$i];
            $key = $this->norm($e['nama']);
            if (!isset($cache[$key])) {
                $t = $this->db->get_where('tab_training', ['judul_training' => $e['nama']])->row_array();
                if (!$t) {
                    foreach ($this->db->get('tab_training')->result_array() as $row) {
                        if ($this->norm($row['judul_training']) === $key) {
                            $t = $row;
                            break;
                        }
                    }
                }
                if (!$t) {
                    $t = $this->buatTraining($e);
                    $stat['training']++;
                } elseif (empty($t['harga_normal']) && !empty($e['harga'])) {
                    $this->db->where('id_training', $t['id_training'])->update('tab_training', ['harga_normal' => $e['harga']]);
                }
                $cache[$key] = (int) $t['id_training'];
            }
            $idT = $cache[$key];
            if ($this->db->where(['id_training' => $idT, 'tgl_mulai' => $e['mulai']])->count_all_results('tab_training_jadwal') > 0) {
                $stat['lewat']++;
                continue;
            }
            $kode = trim($e['kode_batch']) ?: null;
            if ($kode && $this->db->where('kode_batch', $kode)->count_all_results('tab_training_jadwal') > 0) {
                $kode = null;
            }
            $this->db->insert('tab_training_jadwal', [
                'id_training' => $idT, 'kode_batch' => $kode, 'tgl_mulai' => $e['mulai'], 'tgl_selesai' => $e['selesai'], 'lokasi' => $e['lokasi'] ?: null,
                'kuota' => $e['kuota'] ? min((int) $e['kuota'], 45) : null, 'harga_override' => null, 'link_grup_wa' => $e['link_grup_wa'] ?: null, 'status' => 'buka',
            ]);
            $idJ = $this->db->insert_id();
            foreach ($e['hari'] as $u => $tgl) {
                $this->db->insert('tab_jadwal_hari', ['id_jadwal' => $idJ, 'urut' => $u + 1, 'tanggal' => $tgl]);
            }
            $stat['jadwal']++;
        }
        $this->db->trans_complete();
        @unlink($f);
        if (!$this->db->trans_status()) {
            return $this->back('Admin/JadwalImport', null, 'Impor gagal dan dibatalkan. Tidak ada data yang tersimpan.');
        }
        $this->back('Admin/Jadwal', "Impor selesai: {$stat['jadwal']} batch ditambahkan, {$stat['training']} pelatihan baru dibuat, {$stat['lewat']} dilewati (sudah ada).");
    }

    private function norm($s)
    {
        return preg_replace('/[^a-z0-9]+/', '', strtolower(str_replace('&amp;', '&', (string) $s)));
    }

    private function buatTraining($e)
    {
        $namaKat = $e['kategori'] ?: 'Lainnya';
        $kat = null;
        foreach ($this->db->get('tab_training_kategori')->result_array() as $k) {
            if ($this->norm($k['nama_kategori']) === $this->norm($namaKat)) {
                $kat = $k;
                break;
            }
        }
        if (!$kat) {
            $slug = make_slug($namaKat);
            $n = 1;
            while ($this->db->where('slug_kategori', $slug)->count_all_results('tab_training_kategori') > 0) {
                $slug = make_slug($namaKat) . '-' . (++$n);
            }
            $this->db->insert('tab_training_kategori', ['nama_kategori' => $namaKat, 'slug_kategori' => $slug, 'deskripsi_kategori' => '']);
            $kat = ['id_kategori' => $this->db->insert_id()];
        }
        $serti = $e['program'] === 'Lainnya' ? $e['sheet'] : $e['program'];
        $this->db->insert('tab_training', [
            'id_kategori' => $kat['id_kategori'], 'judul_training' => $e['nama'], 'slug_training' => $this->Training_model->slugUnik($e['nama']),
            'durasi' => $e['durasi'] ? $e['durasi'] . ' hari' : null, 'sertifikasi' => substr($serti, 0, 100), 'harga_normal' => $e['harga'] ?: null, 'aktif' => 1,
        ]);
        return ['id_training' => $this->db->insert_id()];
    }
}
