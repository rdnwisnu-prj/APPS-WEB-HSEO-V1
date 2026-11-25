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
        $data['title'] = 'Cakra Medika MCU | Login';
        $this->form_validation->set_rules('username', 'Username / NIK', 'required|trim');
        $this->form_validation->set_rules('password', 'Password', 'required|trim');

        if ($this->form_validation->run() == false) {
            $this->load->view('auth/login', $data);
        } else {
            $this->_login();
        }
    }

    private function _login()
    {
        $identifier = $this->input->post('username', TRUE);
        $password = $this->input->post('password', FALSE);
        $admin = $this->db->group_start()->where('username', $identifier)->or_where('email', $identifier)->group_end()
            ->where('is_active', 1)->get('tab_admin')->row_array();
        if ($admin && password_verify($password, $admin['password'])) {
            $this->_startAdmin($admin['id_admin'], $admin['username'], $admin['nama'], $admin['photo'], 1);
        }

        $user = $this->auth->getUserByIdentifier($identifier);
        if ($user && password_verify($password, $user['password'])) {
            $punyaAkses = (int) $user['role_id'] === 1
                || $this->db->where(['role_id' => (int) $user['role_id'], 'access' => 1])->count_all_results('tab_access') > 0;
            if ($punyaAkses) {
                $this->_startAdmin($user['id_user'], $user['username'], $user['nama'], $user['foto'], (int) $user['role_id']);
            }
            $this->session->set_flashdata('error', 'Akun tidak punya akses admin.');
            redirect('Auth');
        }
        $this->session->set_flashdata('error', ($admin || $user) ? 'Password Salah!' : 'Akun Tidak Ditemukan!');
        redirect('Auth');
    }

    private function _startAdmin($id, $username, $nama, $foto, $roleId = 1)
    {
        $this->session->set_userdata([
            'id_admin'  => $id,
            'role_id'   => (int) $roleId,
            'username'  => $username,
            'nama'      => $nama,
            'foto'      => $foto,
            'role'      => 'admin',
            'logged_in' => TRUE
        ]);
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
        redirect('Auth');
    }

    public function blocked()
    {
        $this->load->view('auth/blocked');
    }

    public function ForgotPassword()
    {
        $data['judul'] = 'Cakra Medika MCU | Reset Password';
        $data['temporary_password'] = null;
        $data['reset_user'] = null;

        if ($this->input->method() == 'post') {
            $this->form_validation->set_rules('username', 'Username / NIK', 'required|trim');
            $this->form_validation->set_rules('nik', 'NIK', 'required|trim');

            if ($this->form_validation->run() == FALSE) {
                $this->load->view('auth/forgot', $data);
                return;
            }

            $identifier = $this->input->post('username', TRUE);
            $nik = $this->input->post('nik', TRUE);
            $user = $this->auth->getUserForPasswordReset($identifier, $nik);

            if ($user) {
                $newPassword = substr(str_shuffle('abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 8);
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                if ($this->auth->resetPassword($user['id_user'], $hashedPassword)) {
                    $data['temporary_password'] = $newPassword;
                    $data['reset_user'] = $user;
                    $this->session->set_flashdata('flash', 'Password berhasil direset.');
                } else {
                    $this->session->set_flashdata('error', 'Password gagal direset. Silakan coba lagi.');
                }
            } else {
                $this->session->set_flashdata('error', 'Username/NIK tidak cocok dengan data user.');
            }
        }
    
        $this->load->view('auth/forgot', $data);
    }
}