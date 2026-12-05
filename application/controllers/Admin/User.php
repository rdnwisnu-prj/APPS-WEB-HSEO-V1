<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Manajemen user admin (implementasi dari Setting/User),
 * dipetakan ke kolom tab_user yang ada: nik, nama, username, password, foto, posisi, jabatan, role_id.
 */
class User extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model', 'user');
        $this->load->model('Role_model', 'role');
    }

    private function base($extra = [])
    {
        return $extra + [
            'title'  => 'Admin Cakra Training Center | Pengaturan User',
            'header' => 'User Management',
            'user'   => $this->user->getData(),
            'role'   => $this->role->getData(),
        ];
    }

    private function rules($id_user, $isNew)
    {
        $roles = implode(',', array_column($this->role->getData(), 'id_role'));
        $this->form_validation->set_rules('nik', 'NIK', 'required|max_length[50]');
        $this->form_validation->set_rules('nama', 'Nama', 'required|max_length[255]');
        $this->form_validation->set_rules('username', 'Username', 'required|max_length[255]|callback__username_unik[' . (int) $id_user . ']');
        $this->form_validation->set_rules('posisi', 'Posisi', 'max_length[255]');
        $this->form_validation->set_rules('jabatan', 'Jabatan', 'max_length[255]');
        $this->form_validation->set_rules('role_id', 'Role', 'required|integer|in_list[' . $roles . ']');
        if ($isNew || (string) $this->input->post('password') !== '') {
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[8]', [
                'min_length' => 'Password terlalu pendek! Minimal 8 karakter.',
            ]);
        }
    }

    private function collect()
    {
        $data = [];
        foreach (['nik', 'nama', 'username', 'posisi', 'jabatan'] as $k) {
            $data[$k] = (string) $this->input->post($k, true);
        }
        $data['role_id'] = (int) $this->input->post('role_id');
        $pass = (string) $this->input->post('password');
        if ($pass !== '') {
            $data['password'] = password_hash($pass, PASSWORD_BCRYPT);
        }
        return $data;
    }

    /** @return string|null|false nama file baru, null bila tidak upload, false bila gagal. */
    private function uploadFoto($old = null)
    {
        $file = upload_gambar('foto', 'user', $err);
        if ($file === false) {
            $this->session->set_flashdata('error', 'Upload foto gagal: ' . $err);
            return false;
        }
        if ($file && $old && $old !== 'default.png') {
            hapus_gambar('user', $old);
        }
        return $file;
    }

    /** Hanya superadmin yang boleh memberi role superadmin atau mengubah/menghapus user superadmin. */
    private function guardSuperadmin($row, $newRole = null)
    {
        if ((int) $this->session->userdata('role_id') === 1) {
            return true;
        }
        if (($row && (int) $row['role_id'] === 1) || (int) $newRole === 1) {
            $this->back('Admin/User', null, 'Hanya Superadmin yang dapat mengelola akun Superadmin.');
            return false;
        }
        return true;
    }

    private function isSelf($row)
    {
        return $row && $row['username'] === $this->session->userdata('username');
    }

    public function index()
    {
        $this->shell('admin_v2/setting/user', $this->base());
    }

    public function create()
    {
        $this->postOnly();
        $this->rules(0, true);
        if ($this->form_validation->run() === false) {
            return $this->shell('admin_v2/setting/user', $this->base(['errors' => validation_errors()]));
        }
        $data = $this->collect();
        if (!$this->guardSuperadmin(null, $data['role_id'])) {
            return;
        }
        $foto = $this->uploadFoto();
        if ($foto === false) {
            redirect('Admin/User');
        }
        $data['foto'] = $foto ?: 'default.png';
        $this->user->storeData($data);
        $this->session->set_flashdata('flash', 'Ditambahkan');
        redirect('Admin/User');
    }

    public function edit($id_user = 0)
    {
        $edit = $this->user->getUserById((int) $id_user);
        if (!$edit) {
            show_404();
        }
        unset($edit['password']);
        $this->shell('admin_v2/setting/user', $this->base(['edit_data' => $edit]));
    }

    public function update()
    {
        $this->postOnly();
        $id_user = (int) $this->input->post('id_user');
        $old = $this->user->getUserById($id_user);
        if (!$old) {
            show_404();
        }
        $this->rules($id_user, false);
        if ($this->form_validation->run() === false) {
            unset($old['password']);
            return $this->shell('admin_v2/setting/user', $this->base(['edit_data' => $old, 'errors' => validation_errors()]));
        }
        $data = $this->collect();
        if (!$this->guardSuperadmin($old, $data['role_id'])) {
            return;
        }
        if ($this->isSelf($old) && $data['role_id'] !== (int) $old['role_id']) {
            return $this->back('Admin/User', null, 'Tidak dapat mengubah role akun sendiri.');
        }
        $foto = $this->uploadFoto($old['foto']);
        if ($foto === false) {
            redirect('Admin/User/edit/' . $id_user);
        }
        if ($foto) {
            $data['foto'] = $foto;
        }
        $this->user->updateData($id_user, $data);
        $this->session->set_flashdata('flash', 'Diubah');
        redirect('Admin/User');
    }

    public function destroy($id_user = 0)
    {
        $this->postOnly();
        $row = $this->user->getUserById((int) $id_user);
        if (!$row) {
            show_404();
        }
        if (!$this->guardSuperadmin($row)) {
            return;
        }
        if ($this->isSelf($row)) {
            return $this->back('Admin/User', null, 'Tidak dapat menghapus akun sendiri.');
        }
        $this->user->deleteData((int) $id_user);
        if ($row['foto'] && $row['foto'] !== 'default.png') {
            hapus_gambar('user', $row['foto']);
        }
        $this->session->set_flashdata('flash', 'Dihapus');
        redirect('Admin/User');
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
}
