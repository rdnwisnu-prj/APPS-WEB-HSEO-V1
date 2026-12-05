<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model', 'auth');
        $this->load->library('form_validation');
    }

    public function index()
    {
        if ($this->session->userdata('id_admin') || hx_remember_restore()) {
            redirect('Admin/Panel');
        }
        $data['title'] = 'Masuk Admin';
        $data['csrf'] = $this->_csrfToken();
        $data['bisaIngat'] = hx_auth_secret() !== '';
        $this->form_validation->set_rules('username', 'Username', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
    }

    const LOGIN_MAX = 10;            // gagal login per jendela RESET_WINDOW

    private function _login()
    {
        if (!$this->_csrfValid()) {
            $this->session->set_flashdata('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
            redirect('Auth');
        }
        $identifier = (string) $this->input->post('username', TRUE);
        $password = (string) $this->input->post('password', FALSE);
        $this->ingat = $this->input->post('remember') === '1';
        $kunciIp = 'login_ip_' . $this->input->ip_address();
        $kunciId = 'login_id_' . strtolower($identifier);
        if ($this->_terlaluBanyak($kunciIp, self::LOGIN_MAX, false) || $this->_terlaluBanyak($kunciId, self::LOGIN_MAX, false)) {
            $this->session->set_flashdata('error', 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.');
            redirect('Auth');
        }
        $user = $this->auth->getUserByIdentifier($identifier);
        if ($user && password_verify($password, $user['password'])) {
            $punyaAkses = (int) $user['role_id'] === 1
                || $this->db->where(['role_id' => (int) $user['role_id'], 'access' => 1])->count_all_results('tab_access') > 0;
            if ($punyaAkses) {
                $this->_startAdmin($user['id_user'], $user['username'], $user['nama'], $user['foto'], (int) $user['role_id'], 'user', $user['password']);
            }
            $this->session->set_flashdata('error', 'Akun tidak punya akses admin.');
            redirect('Auth');
        }
        // Pesan generik: tidak membocorkan apakah username/email terdaftar.
        $this->_catatGagal($kunciIp);
        $this->_catatGagal($kunciId);
        $this->session->set_flashdata('error', 'Username/NIK atau password salah.');
        redirect('Auth');
    }

    /** @var bool checkbox "Ingat saya" pada request login ini */
    private $ingat = false;

    private function _startAdmin($id, $username, $nama, $foto, $roleId, $tipe, $passwordHash)
    {
        hx_auth_start_session($id, $username, $nama, $foto, $roleId);
        if ($this->ingat) {
            hx_remember_issue($tipe, $id, $passwordHash);
        } else {
            hx_remember_clear();
        }
        $this->session->set_flashdata('success', 'Login berhasil. Selamat datang!');
        redirect('Admin/Panel');
    }

    public function logout()
    {
        $this->session->set_flashdata('flash', 'Logout Successfully!');
        $this->session->unset_userdata([
            'id_admin',
            'role',
            'id_user',
            'nik',
            'username',
            'nama',
            'jabatan',
            'foto',
            'dept_id',
            'role_id',
            'cabang_id',
            'logged_in'
        ]);
        hx_remember_clear();
        $this->session->sess_regenerate(TRUE);
        redirect('Auth');
    }

    public function blocked()
    {
        $this->load->view('auth/blocked');
    }

    /* ================= Lupa / reset password =================
     * Alur: form identitas -> tautan reset bertanda tangan (HMAC) dikirim ke email akun -> form password baru.
     * Token stateless: base64url(payload).hmac(payload + hash password saat ini). Kedaluwarsa 30 menit dan
     * otomatis tidak berlaku lagi setelah password berubah (sekali pakai). Tidak butuh tabel baru.
     */
    const RESET_TTL = 1800;          // detik
    const RESET_MAX = 5;             // percobaan per jendela
    const RESET_WINDOW = 900;        // detik

    public function ForgotPassword()
    {
        if ($this->input->method() === 'post') {
            $this->_kirimTautanReset();
            redirect('Auth/ForgotPassword'); // PRG: flash tampil sekali di request berikutnya
        }
        $data['judul'] = 'Lupa Password';
        $data['csrf']  = $this->_csrfToken();
        $data['aktif'] = $this->_secret() !== '';
        $this->load->view('auth/forgot', $data);
    }

    private function _kirimTautanReset()
    {
        if (!$this->_csrfValid()) {
            $this->session->set_flashdata('error', 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
            return;
        }
        if ($this->_secret() === '') {
            $this->session->set_flashdata('error', 'Fitur reset password belum dikonfigurasi. Hubungi administrator.');
            return;
        }
        $identitas = trim((string) $this->input->post('identitas', TRUE));
        if ($identitas === '' || strlen($identitas) > 150) {
            $this->session->set_flashdata('error', 'Username, email, atau NIK wajib diisi.');
            return;
        }
        if ($this->_terlaluBanyak('ip_' . $this->input->ip_address()) || $this->_terlaluBanyak('id_' . strtolower($identitas))) {
            $this->session->set_flashdata('error', 'Terlalu banyak percobaan. Coba lagi dalam 15 menit.');
            return;
        }

        $akun = $this->auth->cariAkunReset($identitas);
        if ($akun && !empty($akun['email']) && filter_var($akun['email'], FILTER_VALIDATE_EMAIL)) {
            $link = $this->_appUrl('Auth/ResetPassword?t=' . rawurlencode($this->_buatToken($akun)));
            if (!$this->_emailReset($akun, $link)) {
                log_message('error', 'Reset password: email gagal dikirim untuk akun ' . $akun['tipe'] . '#' . $akun['id']);
                if (ENVIRONMENT === 'development') {
                    log_message('error', '[DEV] Tautan reset ' . $akun['tipe'] . '#' . $akun['id'] . ': ' . $link);
                }
            }
        } elseif ($akun) {
            log_message('error', 'Reset password: akun ' . $akun['tipe'] . '#' . $akun['id'] . ' tidak punya email valid.');
        }
        // Pesan generik: tidak membocorkan apakah akun ada.
        $this->session->set_flashdata('flash', 'Jika akun terdaftar dan memiliki email, tautan reset telah dikirim. Periksa kotak masuk Anda.');
    }

    public function ResetPassword()
    {
        $token = (string) ($this->input->method() === 'post' ? $this->input->post('t') : $this->input->get('t'));
        $akun = $this->_cekToken($token);
        if (!$akun) {
            $this->session->set_flashdata('error', 'Tautan reset tidak valid atau sudah kedaluwarsa.');
            redirect('Auth/ForgotPassword');
        }

        $data['judul']  = 'Atur Password Baru';
        $data['token']  = $token;
        $data['akun']   = $akun;
        $data['errors'] = [];

        if ($this->input->method() === 'post') {
            $pw  = (string) $this->input->post('password', FALSE);
            $pw2 = (string) $this->input->post('password_confirm', FALSE);
            if (!$this->_csrfValid()) {
                $data['errors'][] = 'Sesi formulir kedaluwarsa. Silakan coba lagi.';
            }
            if (strlen($pw) < 8 || !preg_match('/[A-Za-z]/', $pw) || !preg_match('/\d/', $pw)) {
                $data['errors'][] = 'Password minimal 8 karakter dan mengandung huruf serta angka.';
            }
            if ($pw !== $pw2) {
                $data['errors'][] = 'Konfirmasi password tidak sama.';
            }
            if (!$data['errors']) {
                $this->auth->simpanPassword($akun['tipe'], $akun['id'], password_hash($pw, PASSWORD_DEFAULT));
                $this->session->set_flashdata('flash', 'Password berhasil diperbarui. Silakan masuk.');
                redirect('Auth');
            }
        }
        $data['csrf'] = $this->_csrfToken();
        $this->load->view('auth/reset', $data);
    }

    /* ---------- helper reset ---------- */

    private function _secret()
    {
        return hx_auth_secret();
    }

    /**
     * Base URL tepercaya untuk tautan di email. base_url() diturunkan dari header Host (bisa dipalsukan
     * -> reset link poisoning), jadi pakai HSEO_APP_URL / config hseo_secret['app_url'] bila diset.
     */
    private function _appUrl($path)
    {
        $u = (string) getenv('HSEO_APP_URL');
        if ($u === '') {
            $this->config->load('hseo_secret', TRUE, TRUE);
            $u = (string) $this->config->item('app_url', 'hseo_secret');
        }
        if ($u === '' || !filter_var($u, FILTER_VALIDATE_URL)) {
            log_message('error', 'Reset password: HSEO_APP_URL/app_url belum diset, tautan memakai Host header.');
            return base_url($path);
        }
        return rtrim($u, '/') . '/' . ltrim($path, '/');
    }


    private function _buatToken(array $akun)
    {
        $payload = hx_b64(json_encode(['k' => $akun['tipe'], 'i' => (int) $akun['id'], 'e' => time() + self::RESET_TTL]));
        return $payload . '.' . hx_b64(hash_hmac('sha256', $payload . '|' . $akun['password'], $this->_secret(), true));
    }

    private function _cekToken($token)
    {
        if ($this->_secret() === '' || !preg_match('/^[A-Za-z0-9_-]+\.[A-Za-z0-9_-]+$/', $token)) {
            return null;
        }
        list($payload, $sig) = explode('.', $token, 2);
        $d = json_decode((string) hx_unb64($payload), true);
        if (!is_array($d) || empty($d['k']) || empty($d['i']) || empty($d['e']) || (int) $d['e'] < time()) {
            return null;
        }
        $akun = $this->auth->akunById($d['k'], $d['i']);
        if (!$akun) {
            return null;
        }
        $expect = hx_b64(hash_hmac('sha256', $payload . '|' . $akun['password'], $this->_secret(), true));
        return hash_equals($expect, $sig) ? $akun : null;
    }

    private function _emailReset(array $akun, $link)
    {
        $this->load->library('email');
        $web  = $this->db->get('tab_konfig')->row_array();
        $nama = !empty($web['nama_web']) ? $web['nama_web'] : 'Cakra Training Center';
        $from = !empty($web['email_web']) ? $web['email_web'] : 'no-reply@localhost';
        $this->email->clear(true);
        $this->email->from($from, $nama);
        $this->email->to($akun['email']);
        $this->email->subject('Reset password akun ' . $nama);
        $this->email->message('<p>Halo ' . html_escape($akun['nama']) . ',</p>'
            . '<p>Kami menerima permintaan reset password untuk akun <b>' . html_escape($akun['username']) . '</b>.</p>'
            . '<p><a href="' . html_escape($link) . '">Atur password baru</a> (berlaku ' . (self::RESET_TTL / 60) . ' menit, sekali pakai).</p>'
            . '<p>Jika Anda tidak meminta reset, abaikan email ini; password Anda tidak berubah.</p>');
        return (bool) @$this->email->send(false);
    }

    /**
     * Rate limit sederhana berbasis file cache (application/cache).
     * $hitung=true: setiap panggilan dihitung (reset); false: hanya cek, hitung via _catatGagal (login).
     */
    private function _terlaluBanyak($kunci, $max = self::RESET_MAX, $hitung = true)
    {
        $this->load->driver('cache', ['adapter' => 'file']);
        $n = (int) $this->cache->get('hx_reset_' . hash('sha256', $kunci));
        if ($n >= $max) {
            return true;
        }
        if ($hitung) {
            $this->_catatGagal($kunci);
        }
        return false;
    }

    private function _catatGagal($kunci)
    {
        $this->load->driver('cache', ['adapter' => 'file']);
        $k = 'hx_reset_' . hash('sha256', $kunci);
        $this->cache->save($k, (int) $this->cache->get($k) + 1, self::RESET_WINDOW);
    }

    /** CSRF per sesi khusus form reset (csrf global CI masih nonaktif karena form legacy). */
    private function _csrfToken()
    {
        $t = $this->session->userdata('hx_reset_csrf');
        if (!$t) {
            $t = bin2hex(random_bytes(32));
            $this->session->set_userdata('hx_reset_csrf', $t);
        }
        return $t;
    }

    private function _csrfValid()
    {
        $t = (string) $this->session->userdata('hx_reset_csrf');
        $p = (string) $this->input->post('hx_csrf');
        return $t !== '' && $p !== '' && hash_equals($t, $p);
    }
}