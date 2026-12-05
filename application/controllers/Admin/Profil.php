<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pengaturan profil akun admin yang sedang login (tab_user):
 * foto, nama, username, posisi, jabatan, serta ganti password.
 * Mengubah username atau password wajib memasukkan password saat ini.
 */
class Profil extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'user');
    }

    private function me()
    {
        $row = $this->user->getUserById((int) $this->session->userdata('id_admin'));
        if (!$row) {
            redirect('Auth/logout');
        }
        return $row;
    }

    private function csrf()
    {
        $t = $this->session->userdata('hx_profil_csrf');
        if (!$t) {
            $t = bin2hex(random_bytes(32));
            $this->session->set_userdata('hx_profil_csrf', $t);
        }
        return $t;
    }

    private function render($me, $errors = null)
    {
        unset($me['password']);
        $this->shell('admin_v2/profil/index', [
            'title'  => 'Admin Cakra Training Center | Pengaturan Profil',
            'me'     => $me,
            'csrf'   => $this->csrf(),
            'errors' => $errors,
        ]);
    }

    public function index()
    {
        $this->render($this->me());
    }

    public function save()
    {
        $this->postOnly();
        $me = $this->me();
        $t = (string) $this->input->post('hx_csrf');
        if ($t === '' || !hash_equals($this->csrf(), $t)) {
            $this->back('Admin/Profil', null, 'Sesi formulir kedaluwarsa. Silakan coba lagi.');
        }

        $username = trim((string) $this->input->post('username', true));
        $newPass = (string) $this->input->post('password_baru');
        $gantiUser = $username !== $me['username'];
        $gantiPass = $newPass !== '';

        $this->form_validation->set_rules('nama', 'Nama', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('username', 'Username', 'required|trim|min_length[4]|max_length[50]|regex_match[/^[A-Za-z0-9._-]+$/]|callback__username_unik[' . (int) $me['id_user'] . ']', [
            'regex_match' => 'Username hanya boleh huruf, angka, titik, garis bawah, dan tanda hubung.',
        ]);
        $this->form_validation->set_rules('posisi', 'Posisi', 'trim|max_length[255]');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'trim|max_length[255]');
        if ($gantiPass) {
            $this->form_validation->set_rules('password_baru', 'Password Baru', 'min_length[8]|max_length[72]', [
                'min_length' => 'Password terlalu pendek! Minimal 8 karakter.',
            ]);
            $this->form_validation->set_rules('password_konfirmasi', 'Konfirmasi Password', 'required|matches[password_baru]', [
                'matches' => 'Konfirmasi password tidak sama!',
            ]);
        }
        if ($gantiUser || $gantiPass) {
            $this->form_validation->set_rules('password_lama', 'Password Saat Ini', 'required', [
                'required' => 'Masukkan password saat ini untuk mengubah username/password.',
            ]);
        }
        if ($this->form_validation->run() === false) {
            return $this->render($me, validation_errors());
        }

        if (($gantiUser || $gantiPass) && !password_verify((string) $this->input->post('password_lama'), $me['password'])) {
            return $this->render($me, 'Password saat ini tidak sesuai.');
        }
        if ($gantiPass && password_verify($newPass, $me['password'])) {
            return $this->render($me, 'Password baru harus berbeda dengan password sebelumnya.');
        }

        $data = [
            'nama'     => (string) $this->input->post('nama', true),
            'username' => $username,
            'posisi'   => (string) $this->input->post('posisi', true),
            'jabatan'  => (string) $this->input->post('jabatan', true),
        ];
        if ($gantiPass) {
            $data['password'] = password_hash($newPass, PASSWORD_BCRYPT);
        }

        $foto = upload_gambar('foto', 'user', $err, 800);
        if ($foto === false) {
            $this->back('Admin/Profil', null, 'Upload foto gagal: ' . $err);
        }
        if ($foto) {
            $data['foto'] = $foto;
            if ($me['foto'] && $me['foto'] !== 'default.png') {
                hapus_gambar('user', $me['foto']);
            }
        }

        $this->user->updateData((int) $me['id_user'], $data);

        // Segarkan identitas di sesi; ganti password → sesi diregenerasi & cookie "Ingat saya" lama otomatis tidak berlaku.
        $foto = $data['foto'] ?? $me['foto'];
        if ($gantiPass) {
            hx_auth_start_session($me['id_user'], $data['username'], $data['nama'], $foto, (int) $me['role_id']);
            hx_remember_clear();
        } else {
            $this->session->set_userdata(['username' => $data['username'], 'nama' => $data['nama'], 'foto' => $foto]);
        }
        $this->back('Admin/Profil', 'Profil berhasil diperbarui.');
    }

    public function _username_unik($v, $id)
    {
        $n = $this->db->where('username', $v)->where('id_user !=', (int) $id)->count_all_results('tab_user');
        if ($n > 0) {
            $this->form_validation->set_message('_username_unik', 'Username sudah dipakai.');
            return false;
        }
        return true;
    }
}
