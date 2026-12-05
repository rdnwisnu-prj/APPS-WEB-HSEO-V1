<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Portal peserta: login, berkas persyaratan, materi, sertifikat, riwayat pelatihan. */
class Akun extends CI_Controller
{
    const JENIS = ['ktp' => 'KTP', 'ijazah' => 'Ijazah', 'pasfoto' => 'Pas foto', 'surat_sehat' => 'Surat sehat', 'sertifikat_pendukung' => 'Sertifikat pendukung', 'lainnya' => 'Lainnya'];

    /** Aturan unggah per jenis berkas: format yang diizinkan, batas ukuran (KB), ikon, keterangan. */
    const ATURAN = [
        'ktp' => ['tipe' => 'jpg|jpeg|png|pdf', 'maks' => 2048, 'icon' => 'ti-id', 'ket' => 'Kartu Tanda Penduduk yang masih berlaku, terbaca jelas.'],
        'ijazah' => ['tipe' => 'jpg|jpeg|png|pdf', 'maks' => 2048, 'icon' => 'ti-school', 'ket' => 'Ijazah terakhir (scan berwarna).'],
        'pasfoto' => ['tipe' => 'jpg|jpeg|png', 'maks' => 1024, 'icon' => 'ti-user-square', 'ket' => 'Pas foto berwarna latar merah/biru, format gambar.'],
        'surat_sehat' => ['tipe' => 'jpg|jpeg|png|pdf', 'maks' => 2048, 'icon' => 'ti-heartbeat', 'ket' => 'Surat keterangan sehat dari dokter/faskes.'],
        'sertifikat_pendukung' => ['tipe' => 'jpg|jpeg|png|pdf', 'maks' => 2048, 'icon' => 'ti-certificate', 'ket' => 'Sertifikat pelatihan/kompetensi pendukung (bila ada).'],
        'lainnya' => ['tipe' => 'jpg|jpeg|png|pdf', 'maks' => 2048, 'icon' => 'ti-file', 'ket' => 'Berkas lain yang diminta admin.'],
    ];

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
            'title' => $judul . ' - ' . ($this->Setting_model->getSetting()['nama_web'] ?? 'Cakra Training Center'),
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

    /* ================= Keamanan sesi peserta =================
     * - Hanya peserta aktif yang punya minimal satu pendaftaran LUNAS yang boleh login (akun bodong ditolak).
     * - Sesi diikat ke sidik jari password (logout otomatis di semua perangkat setelah ganti/reset password)
     *   dan ke User-Agent; idle timeout IDLE_TTL.
     * - "Ingat saya": cookie HMAC terpisah dari admin (domain & nama cookie beda), terikat hash password.
     */
    const IDLE_TTL = 1800;            // 30 menit tanpa aktivitas -> sesi berakhir
    const REMEMBER_TTL = 1209600;     // 14 hari
    const REMEMBER_COOKIE = 'hseo_remember_peserta';
    const LOGIN_MAX_EMAIL = 5;        // gagal per email per jendela
    const LOGIN_MAX_IP = 20;          // gagal per IP per jendela
    const RESET_MAX_EMAIL = 3;
    const RESET_MAX_IP = 10;
    const RL_WINDOW = 900;            // 15 menit
    const RESET_TTL = 1800;           // tautan reset berlaku 30 menit
    // Hash dummy agar waktu respons sama saat email tidak terdaftar (cegah enumerasi via timing).
    const DUMMY_HASH = '$2y$10$ei0N6yvUCY5dX11CmNFkyuZ40LTjiwlptIuoBw9L6P5ix.EsKTFUy';

    /** Peserta yang boleh memakai portal: aktif + punya pendaftaran lunas. @return array|null */
    private function pesertaSah($where)
    {
        $u = $this->db->get_where('tab_peserta', $where + ['is_active' => 1], 1)->row_array();
        if (!$u) {
            return null;
        }
        $lunas = $this->db->where(['id_peserta' => (int) $u['id_peserta'], 'status' => 'lunas'])->count_all_results('tab_pendaftaran');
        return $lunas > 0 ? $u : null;
    }

    private function sidik($u)
    {
        return hash('sha256', 'pw|' . $u['password']);
    }

    private function uaHash()
    {
        return hash('sha256', (string) $this->input->user_agent());
    }

    private function mulaiSesi(array $u)
    {
        $this->session->sess_regenerate(true);
        $this->session->set_userdata([
            'id_peserta' => (int) $u['id_peserta'], 'peserta_fp' => $this->sidik($u),
            'peserta_ua' => $this->uaHash(), 'peserta_aktif' => time(),
            'akun_csrf' => bin2hex(random_bytes(16)),
        ]);
    }

    private function akhiriSesi()
    {
        $this->session->unset_userdata(['id_peserta', 'peserta_fp', 'peserta_ua', 'peserta_aktif', 'akun_csrf']);
        $this->session->sess_regenerate(true);
    }

    private function ingatSaya(array $u)
    {
        $t = hx_token_make(['i' => (int) $u['id_peserta']], self::REMEMBER_TTL, $u['password'], 'remember_peserta');
        if ($t !== '') {
            hx_set_cookie(self::REMEMBER_COOKIE, $t, time() + self::REMEMBER_TTL);
        }
    }

    /** Pulihkan sesi dari cookie "Ingat saya". @return array|null peserta */
    private function pulihkanDariCookie()
    {
        $t = (string) ($_COOKIE[self::REMEMBER_COOKIE] ?? '');
        if ($t === '') {
            return null;
        }
        $d = hx_token_payload($t);
        $u = $d && !empty($d['i']) ? $this->pesertaSah(['id_peserta' => (int) $d['i']]) : null;
        if (!$u || !hx_token_verify($t, $u['password'], 'remember_peserta')) {
            hx_set_cookie(self::REMEMBER_COOKIE, '', time() - 3600);
            return null;
        }
        $this->mulaiSesi($u);
        return $u;
    }

    /** Validasi sesi aktif. @return array|null peserta */
    private function sesiValid()
    {
        $id = (int) $this->session->userdata('id_peserta');
        if (!$id) {
            return $this->pulihkanDariCookie();
        }
        $u = $this->pesertaSah(['id_peserta' => $id]);
        $ok = $u
            && hash_equals((string) $this->session->userdata('peserta_fp'), $this->sidik($u))
            && hash_equals((string) $this->session->userdata('peserta_ua'), $this->uaHash())
            && (int) $this->session->userdata('peserta_aktif') + self::IDLE_TTL >= time();
        if (!$ok) {
            $this->akhiriSesi();
            return $u ? $this->pulihkanDariCookie() : null;
        }
        $this->session->set_userdata('peserta_aktif', time());
        return $u;
    }

    private function wajibLogin()
    {
        $this->me = $this->sesiValid();
        if (!$this->me) {
            redirect('akun/masuk');
        }
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $m = $this->uri->segment(2);
        if ($this->me['wajib_ganti_pw'] && !in_array($m, ['password', 'keluar'], true)) {
            redirect('akun/password');
        }
    }

    /** CSRF untuk form publik (masuk/lupa/reset). */
    private function csrfPublikValid()
    {
        $t = (string) $this->session->userdata('akun_csrf');
        $p = (string) $this->input->post('_t');
        return $t !== '' && $p !== '' && hash_equals($t, $p);
    }

    private function publik($view, $judul, $data)
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
        $this->output->set_header('X-Frame-Options: DENY');
        $this->render($view, $data + $this->base($judul));
    }

    private function render($view, $data)
    {
        $this->load->view('layouts/hseo_header', $data);
        $this->load->view('layouts/hseo_breadcrumb', $data);
        $this->load->view($view, $data);
        $this->load->view('layouts/hseo_footer', $data);
    }

    /** Halaman setelah login: panel member (shell admin, menu statis peserta). */
    private function panel($view, $judul, $data = [])
    {
        $data += ['page_title' => $judul, 'me' => $this->me, 'csrf' => $this->csrf()];
        $this->load->view('akun/panel/header', $data);
        $this->load->view($view, $data);
        $this->load->view('akun/panel/footer', $data);
    }

    private function materiQuery($tipe)
    {
        $join = $tipe === 'materi'
            ? "p.id_jadwal = f.id_jadwal AND p.id_peserta = ? AND p.status = 'lunas'"
            : 'p.id_pendaftaran = f.id_pendaftaran AND p.id_peserta = ?';
        return $this->db->query("SELECT f.*, t.judul_training FROM tab_batch_file f JOIN tab_pendaftaran p ON $join JOIN tab_training t ON t.id_training = p.id_training WHERE f.tipe = ? ORDER BY f.created_at DESC", [$this->me['id_peserta'], $tipe])->result_array();
    }

    public function masuk()
    {
        if ($this->sesiValid()) {
            redirect('akun');
        }
        $data = ['error' => '', 'email' => '', 'flash' => $this->session->flashdata('akun_info')];
        if ($this->input->method() === 'post') {
            $email = strtolower(trim((string) $this->input->post('email')));
            $pass = (string) $this->input->post('password', false);
            $data['email'] = $email;
            $kIp = 'peserta_login_ip|' . $this->input->ip_address();
            $kEm = 'peserta_login_em|' . $email;
            if (!$this->csrfPublikValid()) {
                $data['error'] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
            } elseif ((string) $this->input->post('website') !== '') {
                $data['error'] = 'Email atau password salah.'; // honeypot bot
            } elseif (hx_rate_blocked($kIp, self::LOGIN_MAX_IP) || hx_rate_blocked($kEm, self::LOGIN_MAX_EMAIL)) {
                $data['error'] = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit atau gunakan "Lupa password".';
            } elseif ($email === '' || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL) || $pass === '' || strlen($pass) > 200) {
                $data['error'] = 'Email atau password salah.';
            } else {
                $u = $this->pesertaSah(['email' => $email]);
                $cocok = password_verify($pass, $u ? $u['password'] : self::DUMMY_HASH);
                if ($u && $cocok) {
                    hx_rate_reset($kEm);
                    $this->mulaiSesi($u);
                    if ($this->input->post('ingat') === '1') {
                        $this->ingatSaya($u);
                    } else {
                        hx_set_cookie(self::REMEMBER_COOKIE, '', time() - 3600);
                    }
                    $upd = ['last_login' => date('Y-m-d H:i:s')];
                    if (password_needs_rehash($u['password'], PASSWORD_DEFAULT)) {
                        $upd['password'] = password_hash($pass, PASSWORD_DEFAULT);
                    }
                    $this->db->where('id_peserta', $u['id_peserta'])->update('tab_peserta', $upd);
                    if (isset($upd['password'])) {
                        $u['password'] = $upd['password'];
                        $this->session->set_userdata('peserta_fp', $this->sidik($u));
                    }
                    redirect($u['wajib_ganti_pw'] ? 'akun/password' : 'akun');
                }
                hx_rate_hit($kIp, self::RL_WINDOW);
                hx_rate_hit($kEm, self::RL_WINDOW);
                log_message('info', 'Login peserta gagal: ip=' . $this->input->ip_address());
                // Pesan generik: tidak membocorkan apakah email terdaftar / belum lunas.
                $data['error'] = 'Email atau password salah.';
            }
        }
        $data['csrf'] = $this->csrf();
        $data['bisaIngat'] = hx_auth_secret() !== '';
        $this->publik('akun/masuk', 'Masuk Peserta', $data);
    }

    /** Lupa password: kirim tautan reset (HMAC, 30 menit, sekali pakai) ke email peserta. */
    public function lupa()
    {
        if ($this->input->method() === 'post') {
            $email = strtolower(trim((string) $this->input->post('email')));
            $kIp = 'peserta_reset_ip|' . $this->input->ip_address();
            $kEm = 'peserta_reset_em|' . $email;
            if (!$this->csrfPublikValid()) {
                $this->session->set_flashdata('akun_err', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
            } elseif (hx_auth_secret() === '') {
                $this->session->set_flashdata('akun_err', 'Fitur reset password belum dikonfigurasi. Hubungi marketing via WhatsApp.');
            } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 190) {
                $this->session->set_flashdata('akun_err', 'Masukkan alamat email yang valid.');
            } elseif (hx_rate_blocked($kIp, self::RESET_MAX_IP) || hx_rate_blocked($kEm, self::RESET_MAX_EMAIL)) {
                $this->session->set_flashdata('akun_err', 'Terlalu banyak permintaan. Coba lagi dalam 15 menit.');
            } else {
                hx_rate_hit($kIp, self::RL_WINDOW);
                hx_rate_hit($kEm, self::RL_WINDOW);
                if ((string) $this->input->post('website') === '' && ($u = $this->pesertaSah(['email' => $email]))) {
                    $t = hx_token_make(['i' => (int) $u['id_peserta']], self::RESET_TTL, $u['password'], 'reset_peserta');
                    $link = hx_app_url('akun/reset?t=' . rawurlencode($t));
                    if (!$this->emailReset($u, $link)) {
                        log_message('error', 'Reset password peserta: email gagal dikirim untuk peserta#' . $u['id_peserta']);
                        if (ENVIRONMENT === 'development') {
                            log_message('error', '[DEV] Tautan reset peserta#' . $u['id_peserta'] . ': ' . $link);
                        }
                    }
                }
                // Pesan generik: tidak membocorkan apakah email terdaftar.
                $this->session->set_flashdata('akun_info', 'Jika email terdaftar sebagai peserta, tautan reset password telah dikirim. Periksa kotak masuk/spam Anda.');
            }
            redirect('akun/lupa'); // PRG
        }
        $this->publik('akun/lupa', 'Lupa Password', [
            'csrf' => $this->csrf(), 'info' => $this->session->flashdata('akun_info'), 'error' => $this->session->flashdata('akun_err'),
        ]);
    }

    public function reset()
    {
        $t = (string) ($this->input->method() === 'post' ? $this->input->post('t') : $this->input->get('t'));
        $d = hx_token_payload($t);
        $u = $d && !empty($d['i']) ? $this->pesertaSah(['id_peserta' => (int) $d['i']]) : null;
        if (!$u || !hx_token_verify($t, $u['password'], 'reset_peserta')) {
            $this->session->set_flashdata('akun_err', 'Tautan reset tidak valid, sudah dipakai, atau kedaluwarsa. Silakan minta tautan baru.');
            redirect('akun/lupa');
        }
        $data = ['error' => '', 'token' => $t];
        if ($this->input->method() === 'post') {
            $baru = (string) $this->input->post('baru', false);
            if (!$this->csrfPublikValid()) {
                $data['error'] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
            } elseif (($e = $this->cekKekuatan($baru, $u['email'])) !== '') {
                $data['error'] = $e;
            } elseif ($baru !== (string) $this->input->post('ulang', false)) {
                $data['error'] = 'Konfirmasi password tidak sama.';
            } else {
                // Hash baru -> token reset, cookie "ingat saya" & sesi lain otomatis tidak berlaku.
                $this->db->where('id_peserta', $u['id_peserta'])->update('tab_peserta', ['password' => password_hash($baru, PASSWORD_DEFAULT), 'wajib_ganti_pw' => 0]);
                hx_rate_reset('peserta_login_em|' . strtolower($u['email']));
                $this->akhiriSesi();
                hx_set_cookie(self::REMEMBER_COOKIE, '', time() - 3600);
                $this->session->set_flashdata('akun_info', 'Password berhasil diperbarui. Silakan masuk dengan password baru.');
                redirect('akun/masuk');
            }
        }
        $data['csrf'] = $this->csrf();
        $this->output->set_header('Referrer-Policy: no-referrer'); // token tidak bocor via Referer
        $this->publik('akun/reset', 'Atur Password Baru', $data);
    }

    /** @return string pesan error, '' bila lolos */
    private function cekKekuatan($pw, $email)
    {
        if (strlen($pw) < 8 || strlen($pw) > 200 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) {
            return 'Password baru minimal 8 karakter, mengandung huruf dan angka.';
        }
        $lokal = strtok((string) $email, '@');
        if ((strlen($lokal) >= 4 && stripos($pw, $lokal) !== false) || in_array(strtolower($pw), ['password1', 'password123', '12345678a', 'qwerty123', 'abc12345'], true)) {
            return 'Password terlalu mudah ditebak. Jangan memakai email atau pola umum.';
        }
        return '';
    }

    private function emailReset(array $u, $link)
    {
        $this->load->library('email');
        $web = $this->Setting_model->getSetting();
        $nama = !empty($web['nama_web']) ? $web['nama_web'] : 'Cakra Training Center';
        $from = !empty($web['email_web']) ? $web['email_web'] : 'no-reply@localhost';
        $this->email->clear(true);
        $this->email->from($from, $nama);
        $this->email->to($u['email']);
        $this->email->subject('Reset password portal peserta ' . $nama);
        $this->email->message('<p>Halo ' . html_escape($u['nama']) . ',</p>'
            . '<p>Kami menerima permintaan reset password akun portal peserta Anda.</p>'
            . '<p><a href="' . html_escape($link) . '">Atur password baru</a> (berlaku ' . (self::RESET_TTL / 60) . ' menit, sekali pakai).</p>'
            . '<p>Jika Anda tidak meminta reset, abaikan email ini; password Anda tidak berubah.</p>');
        return (bool) @$this->email->send(false);
    }

    public function keluar()
    {
        hx_set_cookie(self::REMEMBER_COOKIE, '', time() - 3600);
        $this->akhiriSesi();
        redirect('akun/masuk');
    }

    public function index()
    {
        $this->wajibLogin();
        $data['riwayat'] = $this->Pendaftaran_model->riwayatAkun($this->me);
        $data['jml_sertifikat'] = count($this->materiQuery('sertifikat'));
        $data['grup'] = [];
        foreach ($data['riwayat'] as $r) {
            if ($r['status'] === 'lunas' && $r['id_jadwal']) {
                $j = $this->Training_model->getJadwalById($r['id_jadwal']);
                if ($j && (int) $j['id_jadwal'] === (int) $r['id_jadwal'] && preg_match('#^https?://#i', (string) $j['link_grup_wa'])) {
                    $data['grup'][$r['id_pendaftaran']] = $j['link_grup_wa'];
                }
            }
        }
        $this->panel('akun/dashboard', 'Dashboard', $data);
    }

    public function berkas()
    {
        $this->wajibLogin();
        $riwayat = $this->Pendaftaran_model->riwayatAkun($this->me);
        $this->panel('akun/berkas', 'Berkas Persyaratan', [
            'berkas' => $this->db->order_by('created_at', 'DESC')->get_where('tab_peserta_berkas', ['id_peserta' => $this->me['id_peserta']])->result_array(),
            'jenis' => self::JENIS,
            'aturan' => self::ATURAN,
            'lunas' => array_values(array_filter($riwayat, function ($r) { return $r['status'] === 'lunas'; })),
        ]);
    }

    public function materi()
    {
        $this->wajibLogin();
        $this->panel('akun/file_list', 'Materi Pelatihan', ['files' => $this->materiQuery('materi'), 'jenis_unduh' => 'materi', 'icon' => 'ti-file-text',
            'kosong' => 'Materi tersedia setelah dipublikasikan admin untuk batch yang Anda ikuti.']);
    }

    public function sertifikat()
    {
        $this->wajibLogin();
        $this->panel('akun/file_list', 'Sertifikat', ['files' => $this->materiQuery('sertifikat'), 'jenis_unduh' => 'sertifikat', 'icon' => 'ti-certificate',
            'kosong' => 'Sertifikat akan muncul di sini setelah diterbitkan.']);
    }

    public function upload()
    {
        $this->wajibLogin();
        $this->cekPost();
        $jenis = (string) $this->input->post('jenis');
        if (!isset(self::JENIS[$jenis]) || empty($_FILES['berkas']['name'])) {
            $this->session->set_flashdata('error', 'Pilih jenis berkas dan file terlebih dahulu.');
            redirect('akun/berkas');
        }
        $dir = APPPATH . 'storage/berkas/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }
        if (!is_dir($dir) || !is_really_writable($dir)) {
            log_message('error', 'Folder berkas peserta tidak dapat ditulis: ' . $dir);
            $this->session->set_flashdata('error', 'Penyimpanan berkas sedang bermasalah. Silakan hubungi admin.');
            redirect('akun/berkas');
        }
        $a = self::ATURAN[$jenis];
        if ((int) $_FILES['berkas']['size'] > $a['maks'] * 1024) {
            $this->session->set_flashdata('error', 'Ukuran ' . self::JENIS[$jenis] . ' maksimal ' . ($a['maks'] / 1024) . ' MB.');
            redirect('akun/berkas');
        }
        $this->load->library('upload');
        $this->upload->initialize(['upload_path' => $dir, 'allowed_types' => $a['tipe'], 'max_size' => $a['maks'], 'encrypt_name' => true], true);
        if (!$this->upload->do_upload('berkas')) {
            $this->session->set_flashdata('error', 'Gagal: ' . strip_tags($this->upload->display_errors('', '')));
            redirect('akun/berkas');
        }
        $f = $this->upload->data();
        $this->db->insert('tab_peserta_berkas', [
            'id_peserta' => $this->me['id_peserta'], 'id_pendaftaran' => (int) $this->input->post('id_pendaftaran') ?: null,
            'jenis' => $jenis, 'file' => $f['file_name'], 'nama_asli' => substr($f['orig_name'], 0, 190), 'ukuran' => (int) $f['file_size'],
        ]);
        $this->session->set_flashdata('success', 'Berkas ' . self::JENIS[$jenis] . ' berhasil diunggah.');
        redirect('akun/berkas');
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
        redirect('akun/berkas');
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
        $data = ['error' => ''];
        if ($this->input->method() === 'post') {
            $this->cekPost();
            $lama = (string) $this->input->post('lama', false);
            $baru = (string) $this->input->post('baru', false);
            if (!password_verify($lama, $this->me['password'])) {
                $data['error'] = 'Password saat ini salah.';
            } elseif (($e = $this->cekKekuatan($baru, $this->me['email'])) !== '') {
                $data['error'] = $e;
            } elseif ($baru === $lama) {
                $data['error'] = 'Password baru harus berbeda dari password saat ini.';
            } elseif ($baru !== (string) $this->input->post('ulang', false)) {
                $data['error'] = 'Konfirmasi password tidak sama.';
            } else {
                $hash = password_hash($baru, PASSWORD_DEFAULT);
                $this->db->where('id_peserta', $this->me['id_peserta'])->update('tab_peserta', ['password' => $hash, 'wajib_ganti_pw' => 0]);
                // Sesi lain & cookie "ingat saya" lama otomatis batal; perangkat ini tetap login.
                $this->me['password'] = $hash;
                $this->mulaiSesi($this->me);
                if (!empty($_COOKIE[self::REMEMBER_COOKIE])) {
                    $this->ingatSaya($this->me);
                }
                $this->session->set_flashdata('success', 'Password berhasil diganti. Sesi di perangkat lain telah dikeluarkan.');
                redirect('akun');
            }
        }
        $this->panel('akun/password', 'Ganti Password', $data);
    }
}
