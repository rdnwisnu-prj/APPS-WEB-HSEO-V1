<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Faq extends Admin_Controller
{
    protected $menu = 'faq';

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Training_model');
    }

    public function index()
    {
        $idT = (int) $this->input->get('training');
        $this->db->select('f.*, t.judul_training')->from('tab_training_faq f')->join('tab_training t', 't.id_training = f.id_training');
        if ($idT) {
            $this->db->where('f.id_training', $idT);
        }
        $data['rows'] = $this->db->order_by('t.urutan, f.urutan')->get()->result_array();
        $data['trainings'] = array_column($this->Training_model->adminList(), 'judul_training', 'id_training');
        $data['filter'] = $idT;
        $data['page_actions'] = '<a class="btn btn-primary" href="' . base_url('Admin/Faq/form' . ($idT ? '?training=' . $idT : '')) . '"><i class="ti ti-plus"></i> Tambah FAQ</a>';
        $this->page('admin_v2/faq/index', $data, 'FAQ Pelatihan');
    }

    private function formData($id)
    {
        $row = $id ? $this->Training_model->faqById($id) : [];
        if ($id && !$row) {
            show_404();
        }
        if (!$id && $this->input->get('training')) {
            $row['id_training'] = (int) $this->input->get('training');
        }
        return ['row' => $row, 'trainings' => array_column($this->Training_model->adminList(), 'judul_training', 'id_training')];
    }

    public function form($id = 0)
    {
        $this->page('admin_v2/faq/form', $this->formData($id), $id ? 'Ubah FAQ' : 'Tambah FAQ');
    }

    public function save()
    {
        $this->postOnly();
        $id = (int) $this->input->post('id_faq');
        $this->form_validation->set_rules('id_training', 'Pelatihan', 'required|integer');
        $this->form_validation->set_rules('pertanyaan', 'Pertanyaan', 'required|max_length[255]');
        $this->form_validation->set_rules('jawaban', 'Jawaban', 'required');
        if ($this->form_validation->run() === false) {
            return $this->page('admin_v2/faq/form', $this->formData($id), 'FAQ');
        }
        $this->Training_model->faqSave($id, [
            'id_training' => (int) $this->input->post('id_training'),
            'pertanyaan' => $this->input->post('pertanyaan'),
            'jawaban' => $this->input->post('jawaban'),
            'urutan' => (int) $this->input->post('urutan'),
        ]);
        $this->back('Admin/Faq', 'FAQ disimpan.');
    }

    public function delete($id = 0)
    {
        $this->postOnly();
        $this->Training_model->faqDelete($id);
        $this->back('Admin/Faq', 'FAQ dihapus.');
    }
}
