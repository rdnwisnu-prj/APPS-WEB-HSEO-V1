<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Pengaturan HSEO: branding (logo, warna hex), kontak, PIC marketing, QRIS, kuota. */
class PengaturanHseo extends Admin_Controller
{
    protected $menu = 'sethseo';

    /** [kunci, label, tipe, kolom, hint] per grup. */
    private $groups = [
        'Branding' => [
            ['warna_utama', 'Warna utama (hex)', 'color', 4, 'Tombol & aksen. Contoh #1e9e5a'],
            ['warna_gelap', 'Warna gelap/navigasi (hex)', 'color', 4, 'Header, footer, hero. Contoh #0b2545'],
            ['warna_aksen', 'Warna aksen (hex)', 'color', 4, 'Highlight kecil. Contoh #ffc20e'],
        ],
        'Kontak website' => [
            ['@phone_web', 'Nomor telepon', 'input', 6, ''],
            ['@email_web', 'Email', 'input', 6, ''],
        ],
        'PIC Marketing (tombol WhatsApp)' => [
            ['wa_pic1_nama', 'PIC 1 - nama', 'input', 3, ''], ['wa_pic1_nomor', 'PIC 1 - nomor WA', 'input', 3, 'Format 08xx / 62xx'],
            ['wa_pic2_nama', 'PIC 2 - nama', 'input', 3, ''], ['wa_pic2_nomor', 'PIC 2 - nomor WA', 'input', 3, 'Format 08xx / 62xx'],
        ],
        'Pendaftaran & pembayaran' => [
            ['kuota_default', 'Kuota default per batch (maks. 45)', 'number', 4, ''],
            ['hold_hari', 'Lama slot ditahan sebelum bayar (hari)', 'number', 4, ''],
            ['program_ketiga', 'Nama program sertifikasi ke-3', 'input', 4, 'Tampil di menu HSEO'],
            ['earlybird_default_hari', 'Default masa earlybird (hari)', 'number', 4, ''],
            ['wa_admin', 'WhatsApp admin (cadangan)', 'input', 4, 'Format 62xxxxxxxxxx'],
            ['email_notifikasi', 'Email notifikasi pendaftaran', 'input', 4, ''],
            ['rekening', 'Info rekening pembayaran', 'textarea', 12, 'Dipakai marketing sebagai acuan.'],
            ['teks_pendaftaran', 'Teks pengantar form pendaftaran', 'textarea', 12, ''],
        ],
    ];

    private function values()
    {
        $v = array_column($this->db->get('tab_pengaturan_hseo')->result_array(), 'nilai', 'kunci');
        return $v + ($this->db->get('tab_konfig')->row_array() ?: []);
    }

    private function view($row = null)
    {
        $data = ['row' => $row ?? $this->values(), 'groups' => $this->groups];
        $data['page_actions'] = '<a class="btn btn-outline-light border" href="' . base_url('Admin/Banner') . '">Banner</a> <a class="btn btn-outline-light border" href="' . base_url('Admin/Statistik') . '">Statistik</a>';
        $this->page('admin_v2/pengaturan/hseo', $data, 'Pengaturan HSEO');
    }

    public function index()
    {
        $this->view();
    }

    public function save()
    {
        $this->postOnly();
        $this->form_validation->set_rules('email_notifikasi', 'Email notifikasi', 'valid_email');
        $this->form_validation->set_rules('email_web', 'Email', 'valid_email');
        $this->form_validation->set_rules('kuota_default', 'Kuota default', 'integer|greater_than[0]|less_than[46]');
        $this->form_validation->set_rules('hold_hari', 'Lama hold', 'integer|greater_than[0]|less_than[31]');
        $this->form_validation->set_rules('earlybird_default_hari', 'Masa earlybird', 'integer');
        foreach (['warna_utama', 'warna_gelap', 'warna_aksen'] as $w) {
            $this->form_validation->set_rules($w, $w, ['regex_match[/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/]'], ['regex_match' => 'Kode warna harus hex, contoh #1e9e5a.']);
        }
        if ($this->form_validation->run() === false) {
            return $this->view($this->input->post(null, true) + $this->values());
        }

        $konfig = $this->db->get('tab_konfig')->row_array();
        $upd = [];
        foreach ($this->groups as $fields) {
            foreach ($fields as $f) {
                $k = $f[0];
                $val = $this->input->post(ltrim($k, '@'), true);
                if ($k[0] === '@') {
                    $upd[ltrim($k, '@')] = (string) $val;
                    continue;
                }
                $this->db->query('INSERT INTO tab_pengaturan_hseo (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)', [$k, (string) $val]);
            }
        }
        $this->db->query('INSERT INTO tab_pengaturan_hseo (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)', ['qris_aktif', $this->input->post('qris_aktif') ? '1' : '0']);

        foreach (['logo' => '', 'icon' => ''] as $img => $folder) {
            $file = upload_gambar($img, $folder, $err);
            if ($file === false) {
                return $this->back('Admin/PengaturanHseo', null, 'Upload ' . $img . ' gagal: ' . $err);
            }
            if ($file) {
                $upd[$img] = $file;
                if (!empty($konfig[$img])) {
                    hapus_gambar('', $konfig[$img]);
                }
            }
        }
        $qris = upload_gambar('qris', 'qris', $err);
        if ($qris === false) {
            return $this->back('Admin/PengaturanHseo', null, 'Upload QRIS gagal: ' . $err);
        }
        if ($qris) {
            hapus_gambar('qris', hx_setting('qris_gambar'));
            $this->db->query('INSERT INTO tab_pengaturan_hseo (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)', ['qris_gambar', $qris]);
        }
        if ($upd) {
            $this->db->where('id_konfig', $konfig['id_konfig'] ?? 1)->update('tab_konfig', $upd);
        }
        $this->back('Admin/PengaturanHseo', 'Pengaturan disimpan.');
    }
}
