<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Foto per galeri (v2). Menu aktif & akses mengikuti modul Galeri. */
class Foto extends Admin_Controller
{
    protected $menu = 'galeri';

    private function galeri($id)
    {
        $g = $this->db->get_where('tab_galeri_detail', ['id' => (int) $id])->row_array();
        if (!$g) {
            show_404();
        }
        return $g;
    }

    public function index($id = 0)
    {
        $g = $this->galeri($id);
        $data = ['galeri' => $g, 'fotos' => $this->db->order_by('id_foto', 'DESC')->get_where('tab_foto_galeri', ['galeri_id' => $g['id']])->result_array()];
        $data['page_actions'] = '<a class="btn btn-outline-light border" href="' . base_url('Admin/Galeri') . '">Kembali</a>';
        $this->page('admin_v2/galeri/foto', $data, 'Foto: ' . $g['nama_galeri']);
    }

    /** Unggah satu/banyak foto (input foto[]). */
    public function store($id = 0)
    {
        $this->postOnly();
        $g = $this->galeri($id);
        $f = $_FILES['foto'] ?? null;
        if (!$f || empty($f['name'][0])) {
            return $this->back('Admin/Foto/index/' . $g['id'], null, 'Pilih foto terlebih dahulu.');
        }
        $ok = 0;
        $err = '';
        $n = count($f['name']);
        for ($i = 0; $i < $n; $i++) {
            $_FILES['foto_one'] = ['name' => $f['name'][$i], 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
            $file = upload_gambar('foto_one', 'galeri/foto', $e);
            if ($file) {
                $this->db->insert('tab_foto_galeri', ['galeri_id' => $g['id'], 'foto' => $file]);
                $ok++;
            } elseif ($file === false) {
                $err = $e;
            }
        }
        $this->back('Admin/Foto/index/' . $g['id'], $ok ? $ok . ' foto ditambahkan.' : null, $err ? 'Sebagian gagal: ' . $err : null);
    }

    /** Tambah video via link YouTube/Vimeo (disimpan sebagai embed URL aman). */
    public function video($id = 0)
    {
        $this->postOnly();
        $g = $this->galeri($id);
        $u = trim((string) $this->input->post('video_url'));
        $embed = null;
        if (preg_match('#^https?://(?:www\.)?(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})#', $u, $m)) {
            $embed = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('#^https?://(?:www\.)?vimeo\.com/(\d+)#', $u, $m)) {
            $embed = 'https://player.vimeo.com/video/' . $m[1];
        }
        if (!$embed) {
            return $this->back('Admin/Foto/index/' . $g['id'], null, 'Link harus dari YouTube atau Vimeo.');
        }
        $this->db->insert('tab_foto_galeri', ['galeri_id' => $g['id'], 'foto' => '', 'tipe' => 'video', 'video_url' => $embed]);
        $this->back('Admin/Foto/index/' . $g['id'], 'Video ditambahkan.');
    }

    public function delete($id = 0, $id_foto = 0)
    {
        $this->postOnly();
        $row = $this->db->get_where('tab_foto_galeri', ['id_foto' => (int) $id_foto, 'galeri_id' => (int) $id])->row_array();
        if ($row) {
            if ($row['foto']) {
                hapus_gambar('galeri/foto', $row['foto']);
            }
            $this->db->delete('tab_foto_galeri', ['id_foto' => (int) $id_foto]);
        }
        $this->back('Admin/Foto/index/' . (int) $id, 'Foto dihapus.');
    }
}
