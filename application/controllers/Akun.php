<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Portal peserta: login, berkas persyaratan, materi, sertifikat, riwayat pelatihan. */
class Akun extends CI_Controller
{
    const JENIS = ['ktp' => 'KTP', 'ijazah' => 'Ijazah', 'pasfoto' => 'Pas foto', 'surat_sehat' => 'Surat sehat', 'sertifikat_pendukung' => 'Sertifikat pendukung', 'lainnya' => 'Lainnya'];

    private $me;

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Setting_model', 'Training_model', 'Pendaftaran_model']);
        $this->load->library('form_validation');
    }

    private function base($judul)
    {
        return [
            'title' => $judul . ' - ' . ($this->Setting_model->getSetting()['nama_web'] ?? 'HSEO'),
            'page_title' => $judul,
            'konfig' => $this->Setting_model->getSetting(),
            'menu_kategori' => $this->Training_model->getKategori(),
            'csrf' => $this->csrf(),
        ];
    }

    private function csrf()
    {
        if (!$this->session->userdata('akun_csrf')) {
            $this->session->set_userdata('akun_csrf', bin2hex(random_bytes(16)));
        }
        return $this->session->userdata('akun_csrf');
    }

    private function cekPost()
    {
        if ($this->input->method() !== 'post' || !hash_equals((string) $this->session->userdata('akun_csrf'), (string) $this->input->post('_t'))) {
            show_error('Permintaan tidak valid (token).', 403);
        }
    }

    private function wajibLogin()
    {
        $id = (int) $this->session->userdata('id_peserta');
        $this->me = $id ? $this->db->get_where('tab_peserta', ['id_peserta' => $id, 'is_active' => 1])->row_array() : null;
        if (!$this->me) {
            $this->session->unset_userdata('id_peserta');
            redirect('akun/masuk');
        }
        $m = $this->uri->segment(2);
        if ($this->me['wajib_ganti_pw'] && !in_array($m, ['password', 'keluar'], true)) {
            redirect('akun/password');
        }
    }

    private function render($view, $data)
    {
        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/hseo_footer', $data);
    }

    public function masuk()
    {
        if ($this->session->userdata('id_peserta')) {
            redirect('akun');
        }
        $data = $this->base('Masuk Peserta');
        $data['error'] = '';
        if ($this->input->method() === 'post') {
            $tries = (int) $this->session->userdata('login_gagal');
            $lock = (int) $this->session->userdata('login_lock');
            if ($lock > time()) {
                $data['error'] = 'Terlalu banyak percobaan. Coba lagi beberapa menit lagi.';
            } else {
                $u = $this->db->get_where('tab_peserta', ['email' => strtolower(trim((string) $this->input->post('email'))), 'is_active' => 1])->row_array();
                if ($u && password_verify((string) $this->input->post('password', false), $u['password'])) {
                    $this->session->sess_regenerate(true);
                    $this->session->set_userdata(['id_peserta' => (int) $u['id_peserta'], 'login_gagal' => 0]);
                    $this->db->where('id_peserta', $u['id_peserta'])->update('tab_peserta', ['last_login' => date('Y-m-d H:i:s')]);
                    redirect($u['wajib_ganti_pw'] ? 'akun/password' : 'akun');
                }
                $tries++;
                $this->session->set_userdata('login_gagal', $tries);
                if ($tries >= 5) {
                    $this->session->set_userdata(['login_lock' => time() + 600, 'login_gagal' => 0]);
                }
                $data['error'] = 'Email atau password salah.';
            }
        }
        $this->render('akun/masuk', $data);
    }

    public function keluar()
    {
        $this->session->unset_userdata(['id_peserta', 'akun_csrf']);
        redirect('akun/masuk');
    }

    public function index()
    {
        $this->wajibLogin();
        $data = $this->base('Akun Saya');
        $data['me'] = $this->me;
        $data['riwayat'] = $this->Pendaftaran_model->riwayatPeserta($this->me['id_peserta']);
        $data['berkas'] = $this->db->order_by('created_at', 'DESC')->get_where('tab_peserta_berkas', ['id_peserta' => $this->me['id_peserta']])->result_array();
        $data['jenis'] = self::JENIS;
        $data['materi'] = $this->db->query("SELECT f.*, t.judul_training FROM tab_batch_file f JOIN tab_pendaftaran p ON p.id_jadwal = f.id_jadwal AND p.id_peserta = ? AND p.status = 'lunas' JOIN tab_training t ON t.id_training = p.id_training WHERE f.tipe = 'materi' ORDER BY f.created_at DESC", [$this->me['id_peserta']])->result_array();
        $data['sertifikat'] = $this->db->query("SELECT f.*, t.judul_training FROM tab_batch_file f JOIN tab_pendaftaran p ON p.id_pendaftaran = f.id_pendaftaran AND p.id_peserta = ? JOIN tab_training t ON t.id_training = p.id_training WHERE f.tipe = 'sertifikat' ORDER BY f.created_at DESC", [$this->me['id_peserta']])->result_array();
        $data['grup'] = [];
        foreach ($data['riwayat'] as $r) {
            if ($r['status'] === 'lunas' && $r['id_jadwal']) {
                $j = $this->Training_model->getJadwalById($r['id_jadwal']);
                if ($j && !empty($j['link_grup_wa'])) {
                    $data['grup'][$r['id_pendaftaran']] = $j['link_grup_wa'];
                }
            }
        }
        $this->render('akun/dashboard', $data);
    }

    public function upload()
    {
        $this->wajibLogin();
        $this->cekPost();
        $jenis = (string) $this->input->post('jenis');
        if (!isset(self::JENIS[$jenis]) || empty($_FILES['berkas']['name'])) {
            $this->session->set_flashdata('success', 'Pilih jenis berkas dan file terlebih dahulu.');
            redirect('akun#berkas');
        }
        $dir = APPPATH . 'storage/berkas/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        $this->load->library('upload');
        $this->upload->initialize(['upload_path' => $dir, 'allowed_types' => 'jpg|jpeg|png|pdf', 'max_size' => 3072, 'encrypt_name' => true], true);
        if (!$this->upload->do_upload('berkas')) {
            $this->session->set_flashdata('success', 'Gagal: ' . strip_tags($this->upload->display_errors('', '')));
            redirect('akun#berkas');
        }
        $f = $this->upload->data();
        $this->db->insert('tab_peserta_berkas', [
            'id_peserta' => $this->me['id_peserta'], 'id_pendaftaran' => (int) $this->input->post('id_pendaftaran') ?: null,
            'jenis' => $jenis, 'file' => $f['file_name'], 'nama_asli' => substr($f['orig_name'], 0, 190), 'ukuran' => (int) $f['file_size'],
        ]);
        $this->session->set_flashdata('success', 'Berkas ' . self::JENIS[$jenis] . ' berhasil diunggah.');
        redirect('akun#berkas');
    }

    public function hapus($id = 0)
    {
        $this->wajibLogin();
        $this->cekPost();
        $b = $this->db->get_where('tab_peserta_berkas', ['id_berkas' => (int) $id, 'id_peserta' => $this->me['id_peserta']])->row_array();
        if ($b) {
            @unlink(APPPATH . 'storage/berkas/' . basename($b['file']));
            $this->db->delete('tab_peserta_berkas', ['id_berkas' => $b['id_berkas']]);
            $this->session->set_flashdata('success', 'Berkas dihapus.');
        }
        redirect('akun#berkas');
    }

    /** Unduh: akun/unduh/<jenis>-<id>, jenis = berkas|materi|sertifikat. */
    public function unduh($kode = '')
    {
        $this->wajibLogin();
        [$jenis, $id] = array_pad(explode('-', (string) $kode, 2), 2, 0);
        $id = (int) $id;
        $uid = (int) $this->me['id_peserta'];
        if ($jenis === 'berkas') {
            $b = $this->db->get_where('tab_peserta_berkas', ['id_berkas' => $id, 'id_peserta' => $uid])->row_array();
            $path = $b ? APPPATH . 'storage/berkas/' . basename($b['file']) : null;
        } elseif ($jenis === 'materi') {
            $b = $this->db->query("SELECT f.* FROM tab_batch_file f JOIN tab_pendaftaran p ON p.id_jadwal = f.id_jadwal AND p.id_peserta = ? AND p.status = 'lunas' WHERE f.id_file = ? AND f.tipe = 'materi' LIMIT 1", [$uid, $id])->row_array();
            $path = $b ? APPPATH . 'storage/materi/' . basename($b['file']) : null;
        } elseif ($jenis === 'sertifikat') {
            $b = $this->db->query("SELECT f.* FROM tab_batch_file f JOIN tab_pendaftaran p ON p.id_pendaftaran = f.id_pendaftaran AND p.id_peserta = ? WHERE f.id_file = ? AND f.tipe = 'sertifikat' LIMIT 1", [$uid, $id])->row_array();
            $path = $b ? APPPATH . 'storage/materi/' . basename($b['file']) : null;
        } else {
            show_404();
        }
        if (!$b) {
            show_404();
        }
        kirim_berkas_privat($path, $b['nama_asli'] ?: ($b['judul'] ?? 'file'));
    }

    public function password()
    {
        $this->wajibLogin();
        $data = $this->base('Ganti Password');
        $data['me'] = $this->me;
        $data['error'] = '';
        if ($this->input->method() === 'post') {
            $this->cekPost();
            $lama = (string) $this->input->post('lama', false);
            $baru = (string) $this->input->post('baru', false);
            if (!password_verify($lama, $this->me['password'])) {
                $data['error'] = 'Password saat ini salah.';
            } elseif (strlen($baru) < 8 || !preg_match('/[A-Za-z]/', $baru) || !preg_match('/\d/', $baru)) {
                $data['error'] = 'Password baru minimal 8 karakter, mengandung huruf dan angka.';
            } elseif ($baru !== (string) $this->input->post('ulang', false)) {
                $data['error'] = 'Konfirmasi password tidak sama.';
            } else {
                $this->db->where('id_peserta', $this->me['id_peserta'])->update('tab_peserta', ['password' => password_hash($baru, PASSWORD_DEFAULT), 'wajib_ganti_pw' => 0]);
                $this->session->set_flashdata('success', 'Password berhasil diganti.');
                redirect('akun');
            }
        }
        $this->render('akun/password', $data);
    }
}
