<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Berita extends CI_Controller
{
    public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Berita_model');
        $this->load->model('Tags_model');
		is_logged_in();
        check_role('admin');
	}

    public function index()
    {
        $data['heading']	= 'Pengaturan Data Berita';
        $data['berita']		= $this->Berita_model->getData();
        
        foreach ($data['berita'] as $key => $berita) {
            $id_tags = explode(",", $berita['tags_id']);
            $tagsNames = [];
    
            foreach ($id_tags as $tag_id) {
                $tagData = $this->Tags_model->getTagsById($tag_id);
                if ($tagData) {
                    $tagsNames[] = $tagData['nama_tags'];
                }
            }
            
            // Gabungkan nama-nama tag menjadi satu string yang dipisahkan oleh koma
            $data['berita'][$key]['nama_tags'] = implode(", ", $tagsNames);
        }
    
        $this->load->view('admin/template/header');
        $this->load->view('admin/template/sidebar');
        $this->load->view('admin/berita/index', $data);
        $this->load->view('admin/template/footer');
    }

    public function store()
    {
        $data['heading'] = 'Pengaturan Data Berita';
        $data['subheading'] = 'Tambah Data Berita';
        $data['subfoto'] = 'Foto dan Banner';
        $data['subseo'] = 'Informasi SEO';
        $data['tag'] = $this->Tags_model->getData();
        $data['form_values'] = $this->input->post(); // Menyimpan data input jika ada error
    
        // Validasi form
        $this->form_validation->set_rules('judul_berita', 'Judul Berita', 'required');
        $this->form_validation->set_rules('konten_berita', 'Konten Berita', 'required');
        $this->form_validation->set_rules('tgl_pub_berita', 'Tanggal Publikasi Berita', 'required');
        $this->form_validation->set_rules('komentar', 'Komentar', 'required');
        $this->form_validation->set_rules('title', 'Judul Halaman', 'required');
    
        if (empty($_FILES['photo_berita']['name'])) {
            $this->form_validation->set_rules('photo_berita', 'Foto Berita', 'required');
        }
        if (empty($_FILES['banner_berita']['name'])) {
            $this->form_validation->set_rules('banner_berita', 'Banner Berita', 'required');
        }
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/berita/add', $data);
            $this->load->view('admin/template/footer');
        } else {
            // Proses Upload Foto
            $configPhoto = [
                'upload_path'   => './uploads/img/berita/photo/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 512,
                'file_name'     => time() . '_' . $_FILES['photo_berita']['name']
            ];
            $this->load->library('upload', $configPhoto, 'photoUpload');
            $this->photoUpload->initialize($configPhoto);
    
            if (!$this->photoUpload->do_upload('photo_berita')) {
                $this->session->set_flashdata('error', 'Foto gagal diupload');
                redirect('Admin/Berita/store');
            } else {
                $photoData = $this->photoUpload->data();
                $data['photo_berita'] = $photoData['file_name'];
            }
    
            // Proses Upload Banner
            $configBanner = [
                'upload_path' => './uploads/img/berita/banner/',
                'allowed_types' => 'jpg|jpeg|png',
                'file_name' => time() . '_' . $_FILES['banner_berita']['name']
            ];
            $this->load->library('upload', $configBanner, 'bannerUpload');
            $this->bannerUpload->initialize($configBanner);
    
            if (!$this->bannerUpload->do_upload('banner_berita')) {
                $this->session->set_flashdata('error', 'Banner gagal diupload');
                redirect('Admin/Berita/store');
            } else {
                $bannerData = $this->bannerUpload->data();
                $data['banner_berita'] = $bannerData['file_name'];
            }

            $admin_id = $this->session->userdata('id_admin'); // Pastikan admin_id tersedia di session
    
            $data = [
                "admin_id" => $admin_id,
                "judul_berita" => $this->input->post('judul_berita', true),
                "konten_berita" => $this->input->post('konten_berita', true),
                "tgl_pub_berita" => $this->input->post('tgl_pub_berita', true),
                "tags_id" => $this->input->post('tags_id', true),
                "komentar" => $this->input->post('komentar', true),
                "photo_berita" => $data['photo_berita'],
                "banner_berita" => $data['banner_berita'],
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc')
            ];

            $this->Berita_model->addData($data);
            $this->session->set_flashdata('success', 'Data Berita Berhasil ditambahkan');
            redirect('Admin/Berita');
        }
    }
    

    public function update($id_berita)
    {
        $data = [
            'heading'       =>  'Pengaturan Data Berita',
            'subheading'    =>  'Form Update Data Berita',
            'subfoto'       =>  'Foto dan Banner',
            'subseo'        =>  'Informasi SEO',
            'tag'           =>  $this->Tags_model->getData(),
            'berita'        =>  $this->Berita_model->getBeritaById($id_berita)
        ];
    
        $this->form_validation->set_rules('judul_berita', 'Judul Berita', 'required');
        $this->form_validation->set_rules('konten_berita', 'Konten Berita', 'required');
        $this->form_validation->set_rules('tgl_pub_berita', 'Tanggal Publikasi Berita', 'required');
        $this->form_validation->set_rules('komentar', 'Komentar', 'required');
    
        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/template/header');
            $this->load->view('admin/template/sidebar');
            $this->load->view('admin/berita/edit', $data);
            $this->load->view('admin/template/footer');
        } else {

            $photo_berita = $data['berita']['photo_berita'];
            $banner_berita = $data['berita']['banner_berita'];

            if (!empty($_FILES['photo_berita']['name'])) {
                $configPhoto = [
                    'upload_path'   => './uploads/img/berita/photo/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'max_size'      => 512,
                    'file_name'     => time() . '_' . $_FILES['photo_berita']['name']
                ];
    
                $this->load->library('upload', $configPhoto, 'photoUpload');
                $this->photoUpload->initialize($configPhoto);
    
                if ($this->photoUpload->do_upload('photo_berita')) {
                    $photoData = $this->photoUpload->data();
                    $photo_berita = $photoData['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Foto gagal diupload');
                    redirect('Admin/Berita/update/' . $id_berita);
                }
            }
    
            // Upload banner jika ada file baru
            if (!empty($_FILES['banner_berita']['name'])) {
                $configBanner = [
                    'upload_path' => './uploads/img/berita/banner/',
                    'allowed_types' => 'jpg|jpeg|png',
                    'file_name' => time() . '_' . $_FILES['banner_berita']['name']
                ];
    
                $this->load->library('upload', $configBanner, 'bannerUpload');
                $this->bannerUpload->initialize($configBanner);
    
                if ($this->bannerUpload->do_upload('banner_berita')) {
                    $bannerData = $this->bannerUpload->data();
                    $banner_berita = $bannerData['file_name'];
                } else {
                    $this->session->set_flashdata('error', 'Banner gagal diupload');
                    redirect('Admin/Berita/update/' . $id_berita);
                }
            }
    
            $admin_id = $this->session->userdata('id_admin');
            
            $updateData = [
                'admin_id'      => $admin_id,
                'judul_berita'  => $this->input->post('judul_berita', true),
                'konten_berita' => $this->input->post('konten_berita', true),
                'tgl_pub_berita'=> $this->input->post('tgl_pub_berita', true),
                'tags_id'       => $this->input->post('tags_id', true),
                'komentar'      => $this->input->post('komentar', true),
                'photo_berita'  => $photo_berita,
                'banner_berita' => $banner_berita,
                'title' => $this->input->post('title'),
                'meta_keyword' => $this->input->post('meta_keyword'),
                'meta_desc' => $this->input->post('meta_desc')
            ];
            
            $this->Berita_model->updateData($id_berita, $updateData);
            $this->session->set_flashdata('success', 'Data Berita Berhasil diperbarui');
            redirect('Admin/Berita');
        }
    }

    public function destroy($id)
    {
        if ($this->input->method() !== 'post') { show_error('Metode tidak diizinkan', 405); }
        $this->Berita_model->deleteData($id);
        $this->session->set_flashdata('flash', 'Data Jabatan berhasil dihapus');
        redirect('Admin/Berita');
    }
    
}