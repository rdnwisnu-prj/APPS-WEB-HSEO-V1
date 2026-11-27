<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Dokumentasi = album (tab_galeri_detail) + foto/video (tab_foto_galeri).
 * Menggantikan modul Admin/Galeri & Admin/Foto. File tetap di uploads/img/galeri/{banner,foto}.
 */
class Dokumentasi extends Admin_Konten_Controller
{
    const FOTO_FOLDER = 'galeri/foto';

    protected $key = 'dokumentasi';
    protected $judul = 'Dokumentasi';
    protected $imgField = 'banner_galeri';
    protected $imgFolder = 'galeri/banner';
    protected $seo = true;
    protected $cols = [['Judul Dokumentasi', 'nama_galeri'], ['Tanggal', 'tgl_galeri', 'tgl'], ['Jumlah Foto', 'jumlah_foto']];
    protected $rowLinks = [['Kelola Foto', 'Admin/Dokumentasi/foto/{id}', 'ti-photo']];
    protected $rules = [['nama_galeri', 'Judul dokumentasi', 'required|max_length[255]'], ['tgl_galeri', 'Tanggal', 'required']];

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Galeri_model');
        $this->fields = [
            ['nama_galeri', 'Judul Dokumentasi', 'input', ['required' => 1, 'col' => 8]],
            ['tgl_galeri', 'Tanggal Dokumentasi', 'date', ['required' => 1, 'col' => 4, 'default' => date('Y-m-d')]],
        ];
    }

    protected function rows()
    {
        return $this->Galeri_model->listDenganJumlah();
    }

    /** Hapus album beserta seluruh foto (record + file). */
    public function delete($id = 0)
    {
        $this->postOnly();
        $this->album($id); // 404 bila album tidak ada
        foreach ($this->db->get_where('tab_foto_galeri', ['galeri_id' => (int) $id])->result_array() as $f) {
            hapus_gambar(self::FOTO_FOLDER, $f['foto']);
        }
        $this->db->delete('tab_foto_galeri', ['galeri_id' => (int) $id]);
        parent::delete($id);
    }

    /* ---------- Kelola Foto ---------- */

    private function album($id)
    {
        $g = $this->Galeri_model->getGaleriById((int) $id);
        if (!$g) {
            show_404();
        }
        return $g;
    }

    public function foto($id = 0)
    {
        $g = $this->album($id);
        $data = ['galeri' => $g, 'fotos' => $this->db->order_by('id_foto', 'DESC')->get_where('tab_foto_galeri', ['galeri_id' => $g['id']])->result_array()];
        $data['page_actions'] = '<a class="btn btn-outline-light border" href="' . base_url('Admin/Dokumentasi') . '"><i class="ti ti-arrow-left"></i> Kembali</a>';
        $this->page('admin_v2/dokumentasi/foto', $data, 'Kelola Foto: ' . $g['nama_galeri']);
    }

    /** Unggah satu/banyak foto (input foto[]). */
    public function fotoStore($id = 0)
    {
        $this->postOnly();
        $g = $this->album($id);
        $back = 'Admin/Dokumentasi/foto/' . $g['id'];
        $f = $_FILES['foto'] ?? null;
        if (!$f || !is_array($f['name']) || empty($f['name'][0])) {
            return $this->back($back, null, 'Pilih foto terlebih dahulu.');
        }
        $ok = 0;
        $errs = [];
        foreach (array_keys($f['name']) as $i) {
            $_FILES['foto_one'] = ['name' => $f['name'][$i], 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
            $file = upload_gambar('foto_one', self::FOTO_FOLDER, $e);
            if ($file) {
                if ($this->db->insert('tab_foto_galeri', ['galeri_id' => $g['id'], 'foto' => $file])) {
                    $ok++;
                } else {
                    hapus_gambar(self::FOTO_FOLDER, $file); // jaga konsistensi file vs record
                }
            } elseif ($file === false) {
                $errs[] = basename((string) $f['name'][$i]) . ': ' . $e;
            }
        }
        unset($_FILES['foto_one']);
        $this->back($back, $ok ? $ok . ' foto ditambahkan.' : null, $errs ? 'Gagal diunggah — ' . implode('; ', $errs) : null);
    }

    /** Tambah video via link YouTube/Vimeo (disimpan sebagai embed URL aman). */
    public function fotoVideo($id = 0)
    {
        $this->postOnly();
        $g = $this->album($id);
        $back = 'Admin/Dokumentasi/foto/' . $g['id'];
        $u = trim((string) $this->input->post('video_url'));
        $embed = null;
        if (preg_match('#^https?://(?:www\.)?(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube\.com/embed/)([A-Za-z0-9_-]{11})#', $u, $m)) {
            $embed = 'https://www.youtube.com/embed/' . $m[1];
        } elseif (preg_match('#^https?://(?:www\.)?vimeo\.com/(\d+)#', $u, $m)) {
            $embed = 'https://player.vimeo.com/video/' . $m[1];
        }
        if (!$embed) {
            return $this->back($back, null, 'Link harus dari YouTube atau Vimeo.');
        }
        $this->db->insert('tab_foto_galeri', ['galeri_id' => $g['id'], 'foto' => '', 'tipe' => 'video', 'video_url' => $embed]);
        $this->back($back, 'Video ditambahkan.');
    }

    /** Hapus satu foto; hanya bila foto milik album $id. */
    public function fotoDelete($id = 0, $id_foto = 0)
    {
        $this->postOnly();
        $g = $this->album($id);
        $row = $this->db->get_where('tab_foto_galeri', ['id_foto' => (int) $id_foto, 'galeri_id' => $g['id']])->row_array();
        if (!$row) {
            return $this->back('Admin/Dokumentasi/foto/' . $g['id'], null, 'Foto tidak ditemukan.');
        }
        $this->db->delete('tab_foto_galeri', ['id_foto' => $row['id_foto'], 'galeri_id' => $g['id']]);
        hapus_gambar(self::FOTO_FOLDER, $row['foto']);
        $this->back('Admin/Dokumentasi/foto/' . $g['id'], 'Foto dihapus.');
    }
}
