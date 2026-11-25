<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Pengaturan website (tab_konfig, 1 baris). */
class PengaturanWeb extends Admin_Controller
{
    protected $menu = 'setweb';
    private $fields = [
        ['nama_web', 'Nama website', 'input', 6], ['tag_web', 'Tagline', 'input', 6],
        ['email_web', 'Email', 'input', 6], ['phone_web', 'Telepon / WA', 'input', 6],
        ['alamat_web', 'Alamat', 'textarea', 12], ['deskripsi_web', 'Deskripsi', 'textarea', 12],
        ['facebook', 'Facebook (URL)', 'input', 6], ['instagram', 'Instagram (URL)', 'input', 6],
        ['twitter', 'Twitter / X (URL)', 'input', 6], ['youtube', 'YouTube (URL)', 'input', 6],
    ];

    private function row()
    {
        return $this->db->order_by('id_konfig')->get('tab_konfig')->row_array() ?: [];
    }

    public function index()
    {
        $this->page('admin_v2/pengaturan/web', ['row' => $this->row(), 'fields' => $this->fields], 'Pengaturan Website');
    }

    public function save()
    {
        $this->postOnly();
        $this->form_validation->set_rules('nama_web', 'Nama website', 'required|max_length[100]');
        $this->form_validation->set_rules('email_web', 'Email', 'valid_email');
        $old = $this->row();
        if ($this->form_validation->run() === false) {
            return $this->page('admin_v2/pengaturan/web', ['row' => $old, 'fields' => $this->fields], 'Pengaturan Website');
        }
        $data = [];
        foreach ($this->fields as $f) {
            $data[$f[0]] = $this->input->post($f[0], true);
        }
        foreach (['logo', 'icon'] as $img) {
            $file = upload_gambar($img, '', $err);
            if ($file === false) {
                return $this->back('Admin/PengaturanWeb', null, 'Upload ' . $img . ' gagal: ' . $err);
            }
            if ($file) {
                $data[$img] = $file;
                if (!empty($old[$img])) {
                    hapus_gambar('', $old[$img]);
                }
            }
        }
        if ($old) {
            $this->db->where('id_konfig', $old['id_konfig'])->update('tab_konfig', $data);
        } else {
            $this->db->insert('tab_konfig', $data);
        }
        $this->back('Admin/PengaturanWeb', 'Pengaturan website disimpan.');
    }
}
