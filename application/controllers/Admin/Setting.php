<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Setting extends CI_Controller 
{
	public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Setting_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']        = 'Pengaturan Umum';
        $data['subheading']     = 'Upload Logo';
        $data['konfig']         = $this->Setting_model->getSetting();

        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
    
        if (isset($_POST['form_logo'])) {

            $valid = 1;
            $path = $_FILES['logo']['name'];
            $path_tmp = $_FILES['logo']['tmp_name'];
            
            if ($path != '') {
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $file_name = basename($path, '.' . $ext);
                
                // Validasi ekstensi
                $ext_check = $this->Setting_model->CheckGambar($ext);
                if ($ext_check == FALSE) {
                    $valid = 0;
                    $this->session->set_flashdata('error', 'Anda harus mengunggah file dengan ekstensi jpg, jpeg, gif, atau png');
                }
            } else {
                $valid = 0;
                $this->session->set_flashdata('error', 'Anda harus memilih gambar untuk diunggah');
            }
    
            if ($valid == 1) {
                // Hapus logo lama
                if (file_exists('./uploads/img/' . $data['konfig']['logo'])) {
                    unlink('./uploads/img/' . $data['konfig']['logo']);
                }
    
                // Update logo baru
                $final_name = 'logo' . '.' . $ext;
                move_uploaded_file($path_tmp, './uploads/img/' . $final_name);
    
                // Update database
                $form_data = array(
                    'logo' => $final_name
                );
                $this->Setting_model->Update($form_data);
                $this->session->set_flashdata('flash', 'Logo berhasil diupdate');
                redirect('Admin/Setting');
            } else {
                $this->session->set_flashdata('error', 'Gambar gagal di upload');
                redirect('Admin/Setting');
            }
        }
        $this->load->view('admin/setting/logo', $data);
        $this->load->view('admin/template/footer');
    }
       

    public function Icon()
	{
        $data['heading']        = 'Pengaturan Umum';
        $data['subheading']     = 'Upload Favicon';
        $data['konfig']         = $this->Setting_model->getSetting();
        
		$this->load->view('admin/template/header');
		$this->load->view('admin/template/sidebar');

        if (isset($_POST['form_icon'])) {

            $valid = 1;
            $path = $_FILES['icon']['name'];
            $path_tmp = $_FILES['icon']['tmp_name'];
            
            if ($path != '') {
                $ext = pathinfo($path, PATHINFO_EXTENSION);
                $file_name = basename($path, '.' . $ext);
                
                // Validasi ekstensi
                $ext_check = $this->Setting_model->CheckGambar($ext);
                if ($ext_check == FALSE) {
                    $valid = 0;
                    $this->session->set_flashdata('error', 'Anda harus mengunggah file dengan ekstensi jpg, jpeg, gif, atau png');
                }
            } else {
                $valid = 0;
                $this->session->set_flashdata('error', 'Anda harus memilih gambar untuk diunggah');
            }
    
            if ($valid == 1) {
                // Hapus logo lama
                if (file_exists('./uploads/img/' . $data['konfig']['icon'])) {
                    unlink('./uploads/img/' . $data['konfig']['icon']);
                }
    
                // Update logo baru
                $final_name = 'icon' . '.' . $ext;
                move_uploaded_file($path_tmp, './uploads/img/' . $final_name);
    
                // Update database
                $form_data = array(
                    'icon' => $final_name
                );
                $this->Setting_model->Update($form_data);
                $this->session->set_flashdata('flash', 'Icon berhasil diupdate');
                redirect('Admin/Setting/Icon');
            } else {
                $this->session->set_flashdata('error', 'Icon gagal di upload');
                redirect('Admin/Setting/Icon');
            }
        }


		$this->load->view('admin/setting/icon', $data);
		$this->load->view('admin/template/footer');
	}

    public function General()
    {
        $data['heading']        = 'Pengaturan Umum';
        $data['subheading']     = 'Ubah Nama Web';
        $data['konfig']         = $this->Setting_model->getSetting();
    
        $this->form_validation->set_rules('nama_web', 'Nama Web', 'required');
        $this->form_validation->set_rules('tag_web', 'Nama Tag Web', 'required');
        $this->form_validation->set_rules('deskripsi_web', 'Deskripsi Web', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/setting/general', $data);
            $this->load->view('admin/template/footer');
        } else {
            $form_data = array(
                'nama_web' => $this->input->post('nama_web'),
                'tag_web' => $this->input->post('tag_web'),
                'deskripsi_web' => $this->input->post('deskripsi_web')
            );
            $this->Setting_model->Update($form_data);
            $this->session->set_flashdata('flash', 'Pengaturan Nama Web berhasil diupdate');
            redirect('Admin/Setting/General');
        }
    }
    

    public function Kontak()
	{
        $data['heading']        = 'Pengaturan Umum';
        $data['subheading']     = 'Ubah Kontak Web';
        $data['konfig']         = $this->Setting_model->getSetting();

        $this->form_validation->set_rules('email_web', 'Email Web', 'required');
        $this->form_validation->set_rules('phone_web', 'No Tlp Web', 'required');
        $this->form_validation->set_rules('alamat_web', 'Alamat Web', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/setting/kontak', $data);
            $this->load->view('admin/template/footer');
        } else {
            $form_data = array(
                'email_web' => $this->input->post('email_web'),
                'phone_web' => $this->input->post('phone_web'),
                'alamat_web' => $this->input->post('alamat_web')
            );
            $this->Setting_model->Update($form_data);
            $this->session->set_flashdata('flash', 'Pengaturan Kontak Web berhasil diupdate');
            redirect('Admin/Setting/Kontak');
        }
	}

    public function Sosmed()
    {
        $data['heading']    = 'Pengaturan Umum';
        $data['subheading'] = 'Ubah Media Sosial';
        $data['konfig']     = $this->Setting_model->getSetting();
    
        if ($this->input->post()) {
            // Data dari form
            $form_data = array(
                'twitter'   => $this->input->post('twitter'),
                'facebook'  => $this->input->post('facebook'),
                'instagram' => $this->input->post('instagram'),
                'youtube'   => $this->input->post('youtube')
            );
    
            // Proses update ke database
            $this->Setting_model->Update($form_data);
            $this->session->set_flashdata('flash', 'Pengaturan Sosmed berhasil diupdate');
            
            // Redirect setelah update
            redirect('Admin/Setting/Sosmed');
        }
    
        // Load view
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/setting/sosmed', $data);
        $this->load->view('admin/template/footer');
    }

    public function UpdatePassword()
    {
        $data = [
            'heading'       => 'Pengaturan Umum',
            'subheading'    => 'Update Password',
            'admin'         => $this->Setting_model->getAdmin($this->session->userdata('id_admin'))
        ];
    
        $this->form_validation->set_rules('current_passwordadmin', 'Current Password', 'required|trim');
        $this->form_validation->set_rules('new_passwordadmin1', 'New Password', 'required|trim|min_length[8]|matches[new_passwordadmin2]', [
            'min_length' => 'Password terlalu pendek!',
            'matches' => 'Password tidak sama!',
        ]);
        $this->form_validation->set_rules('new_passwordadmin2', 'Confirm New Password', 'required|trim|min_length[8]|matches[new_passwordadmin1]', [
            'min_length' => 'Password terlalu pendek!',
            'matches' => 'Password tidak sama!',
        ]);
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/setting/password', $data);
            $this->load->view('admin/template/footer');
        } else {
            $current_passwordadmin = $this->input->post('current_passwordadmin');
            $new_password = $this->input->post('new_passwordadmin1');
    
            if (!password_verify($current_passwordadmin, $data['admin']['password'])) {
                $this->session->set_flashdata('error', 'Password Tidak Sesuai!');
                redirect('Admin/Setting/UpdatePassword'); // Konsisten
            } else {
                if ($current_passwordadmin == $new_password) {
                    $this->session->set_flashdata('error', 'Password Harus berbeda dengan password sebelumnya!');
                    redirect('Admin/Setting/UpdatePassword'); // Konsisten
                } else {
                    $password_hash = password_hash($new_password, PASSWORD_DEFAULT);
    
                    $this->db->set('password', $password_hash);
                    $this->db->where('username', $this->session->userdata('username'));
                    $this->db->update('tab_admin');
    
                    $this->session->set_flashdata('flash', 'Password Berhasil Diupdate');
                    redirect('Admin/Setting/UpdatePassword'); // Konsisten
                }
            }
        }
    }    
    
}