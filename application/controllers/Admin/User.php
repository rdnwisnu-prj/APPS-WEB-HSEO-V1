<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends Admin_Konten_Controller
{
    protected $key = 'user';
    protected $judul = 'Manajemen User';
    protected $imgField = 'foto';
    protected $imgFolder = 'user';
    protected $cols = [['NIK', 'nik'], ['Nama', 'nama'], ['Username', 'username'], ['Jabatan', 'jabatan'], ['Role', 'role_id']];

    public function __construct()
    {
        parent::__construct();
        $roles = array_column($this->db->order_by('id_role')->get('tab_role')->result_array(), 'nama_role', 'id_role');
        $this->roles = $roles;
        $this->fields = [
            ['nama', 'Nama', 'input', ['required' => 1, 'col' => 6]],
            ['nik', 'NIK / ID pegawai', 'input', ['col' => 6]],
            ['username', 'Username', 'input', ['required' => 1, 'col' => 6]],
            ['role_id', 'Role', 'select', ['opts' => $roles, 'required' => 1, 'col' => 6]],
            ['jabatan', 'Jabatan', 'input', ['col' => 6]],
            ['posisi', 'Posisi', 'input', ['col' => 6]],
            ['password', 'Password', 'input', ['type' => 'password', 'col' => 6, 'hint' => 'Kosongkan saat ubah bila tidak ingin mengganti.']],
        ];
    }

    private $roles = [];

    /** Jangan pernah tampilkan hash password di form. */
    protected function renderForm($row)
    {
        unset($row['password']);
        parent::renderForm($row);
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post('id_user');
        $old = $id ? $this->Konten_model->find('user', $id) : null;
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[100]');
        $this->form_validation->set_rules('username', 'Username', 'required|max_length[50]|callback__username_unik[' . $id . ']');
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer|in_list[' . implode(',', array_keys($this->roles)) . ']');
        $pass = (string) $this->input->post('password');
        if (!$id || $pass !== '') {
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        }
        if ($this->form_validation->run() === false) {
            return $this->renderForm($old ?: []);
        }
        if ($old && $old['username'] === $this->session->userdata('username') && (int) $this->input->post('role_id') !== (int) $old['role_id']) {
            return $this->back('Admin/User', null, 'Tidak dapat mengubah role akun sendiri.');
        }
        $data = [];
        foreach (['nama', 'nik', 'username', 'jabatan', 'posisi'] as $k) {
            $data[$k] = $this->input->post($k, true);
        }
        $data['role_id'] = (int) $this->input->post('role_id');
        if ($pass !== '') {
            $data['password'] = password_hash($pass, PASSWORD_DEFAULT);
        }
        $file = upload_gambar('foto', 'user', $err);
        if ($file === false) {
            return $this->back('Admin/User/form/' . ($id ?: ''), null, 'Upload foto gagal: ' . $err);
        }
        if ($file) {
            $data['foto'] = $file;
            if ($old && $old['foto'] !== 'default.png') {
                hapus_gambar('user', $old['foto']);
            }
        } elseif (!$old) {
            $data['foto'] = 'default.png';
        }
        $this->Konten_model->save('user', $id, $data);
        $this->back('Admin/User', 'User disimpan.');
    }

    public function _username_unik($v, $id)
    {
        $this->db->where('username', $v);
        if ((int) $id) {
            $this->db->where('id_user !=', (int) $id);
        }
        if ($this->db->count_all_results('tab_user') > 0) {
            $this->form_validation->set_message('_username_unik', 'Username sudah dipakai.');
            return false;
        }
        return true;
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $u = $this->Konten_model->find('user', $id);
        if ($u && $u['username'] === $this->session->userdata('username')) {
            return $this->back('Admin/User', null, 'Tidak dapat menghapus akun sendiri.');
        }
        parent::delete($id);
    }
}
