<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pengaturan website + Cakra Training Center dalam satu halaman/form.
 * Kunci berawalan '@' = kolom tab_konfig (1 baris); selain itu = tab_pengaturan_hseo (kunci-nilai).
 */
class PengaturanWeb extends Admin_Controller
{
    protected $menu = 'setweb';

    /** [kunci, label, tipe, kolom, hint] per grup. */
    private $groups = [
        'Identitas & Kontak' => [
            ['@nama_web', 'Nama website', 'input', 6, ''], ['@tag_web', 'Tagline', 'input', 6, ''],
            ['@email_web', 'Email', 'input', 6, ''], ['@phone_web', 'Telepon / WA', 'input', 6, ''],
            ['@alamat_web', 'Alamat', 'textarea', 12, ''], ['@deskripsi_web', 'Deskripsi', 'textarea', 12, ''],
            ['@facebook', 'Facebook (URL)', 'input', 6, ''], ['@instagram', 'Instagram (URL)', 'input', 6, ''],
            ['@twitter', 'Twitter / X (URL)', 'input', 6, ''], ['@youtube', 'YouTube (URL)', 'input', 6, ''],
        ],
        'Branding' => [
            ['warna_utama', 'Warna utama (hex)', 'color', 4, 'Tombol & aksen. Contoh #1e9e5a'],
            ['warna_gelap', 'Warna gelap/navigasi (hex)', 'color', 4, 'Header, footer, hero. Contoh #0b2545'],
            ['warna_aksen', 'Warna aksen (hex)', 'color', 4, 'Highlight kecil. Contoh #ffc20e'],
        ],
        'PIC Marketing (tombol WhatsApp)' => [
            ['wa_pic1_nama', 'PIC 1 - nama', 'input', 3, ''], ['wa_pic1_nomor', 'PIC 1 - nomor WA', 'input', 3, 'Format 08xx / 62xx'],
            ['wa_pic2_nama', 'PIC 2 - nama', 'input', 3, ''], ['wa_pic2_nomor', 'PIC 2 - nomor WA', 'input', 3, 'Format 08xx / 62xx'],
        ],
        'Pendaftaran & pembayaran' => [
            ['kuota_default', 'Kuota default per batch (maks. 45)', 'number', 4, ''],
            ['program_ketiga', 'Nama program sertifikasi ke-3', 'input', 4, 'Tampil di menu Cakra Training Center'],
            ['earlybird_default_hari', 'Default masa earlybird (hari)', 'number', 4, ''],
            ['wa_admin', 'WhatsApp admin (cadangan)', 'input', 4, 'Format 62xxxxxxxxxx'],
            ['email_notifikasi', 'Email notifikasi pendaftaran', 'input', 4, ''],
            ['rekening', 'Info rekening pembayaran', 'textarea', 12, 'Dipakai marketing sebagai acuan.'],
            ['teks_pendaftaran', 'Teks pengantar form pendaftaran', 'textarea', 12, ''],
        ],
    ];

    private function konfig()
    {
        return $this->db->order_by('id_konfig')->get('tab_konfig')->row_array() ?: [];
    }

    private function values()
    {
        $v = array_column($this->db->get('tab_pengaturan_hseo')->result_array(), 'nilai', 'kunci');
        return $v + $this->konfig();
    }

    private function setting($k, $v)
    {
        $this->db->query('INSERT INTO tab_pengaturan_hseo (kunci, nilai) VALUES (?, ?) ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)', [$k, (string) $v]);
    }

    private function view($row = null)
    {
        $data = ['row' => $row ?? $this->values(), 'groups' => $this->groups];
        $data['page_actions'] = '<a class="btn btn-outline-light shadow" href="' . base_url('Admin/Banner') . '">Banner</a> <a class="btn btn-outline-light shadow" href="' . base_url('Admin/Statistik') . '">Statistik</a>';
        $this->page('admin_v2/pengaturan/web', $data, 'Pengaturan Website');
    }

    public function index()
    {
        $this->view();
    }

    public function save()
    {
        $this->postOnly();
        $this->form_validation->set_rules('nama_web', 'Nama website', 'required|max_length[100]');
        $this->form_validation->set_rules('email_web', 'Email', 'valid_email');
        $this->form_validation->set_rules('email_notifikasi', 'Email notifikasi', 'valid_email');
        $this->form_validation->set_rules('kuota_default', 'Kuota default', 'integer|greater_than[0]|less_than[46]');
        $this->form_validation->set_rules('earlybird_default_hari', 'Masa earlybird', 'integer');
        foreach (['warna_utama', 'warna_gelap', 'warna_aksen'] as $w) {
            $this->form_validation->set_rules($w, $w, ['regex_match[/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/]'], ['regex_match' => 'Kode warna harus hex, contoh #1e9e5a.']);
        }
        if ($this->form_validation->run() === false) {
            return $this->view($this->input->post(null, true) + $this->values());
        }

        $konfig = $this->konfig();
        $upd = [];
        foreach ($this->groups as $fields) {
            foreach ($fields as $f) {
                $k = ltrim($f[0], '@');
                $val = (string) $this->input->post($k, true);
                if ($f[0][0] === '@') {
                    $upd[$k] = $val;
                } else {
                    $this->setting($k, $val);
                }
            }
        }
        $this->setting('qris_aktif', $this->input->post('qris_aktif') ? '1' : '0');

        foreach (['logo', 'icon'] as $img) {
            $file = upload_gambar($img, '', $err);
            if ($file === false) {
                return $this->back('Admin/PengaturanWeb', null, 'Upload ' . $img . ' gagal: ' . $err);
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
            return $this->back('Admin/PengaturanWeb', null, 'Upload QRIS gagal: ' . $err);
        }
        if ($qris) {
            hapus_gambar('qris', hx_setting('qris_gambar'));
            $this->setting('qris_gambar', $qris);
        }

        if ($konfig) {
            $this->db->where('id_konfig', $konfig['id_konfig'])->update('tab_konfig', $upd);
        } else {
            $this->db->insert('tab_konfig', $upd);
        }
        $this->back('Admin/PengaturanWeb', 'Pengaturan disimpan.');
    }
}
