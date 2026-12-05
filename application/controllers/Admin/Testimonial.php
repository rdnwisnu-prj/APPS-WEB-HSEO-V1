<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial extends Admin_Konten_Controller
{
    protected $key = 'testimonial';
    protected $judul = 'Testimoni';
    protected $offcanvas = true;
    protected $imgField = 'foto';
    protected $imgFolder = 'testimonial';
    protected $cols = [['Nama', 'nama'], ['Perusahaan', 'perusahaan'], ['Rating', 'rating'], ['Aktif', 'aktif']];
    protected $rules = [['nama', 'Nama', 'required|max_length[100]'], ['isi', 'Isi testimoni', 'required'], ['rating', 'Rating', 'required|integer|greater_than[0]|less_than[6]']];

    public function __construct()
    {
        $this->fields = [
            ['nama', 'Nama', 'input', ['required' => 1, 'col' => 6]],
            ['rating', 'Rating (1-5)', 'number', ['col' => 6, 'default' => 5, 'attr' => 'min="1" max="5"']],
            ['jabatan', 'Jabatan', 'input', ['col' => 6]],
            ['perusahaan', 'Perusahaan', 'input', ['col' => 6]],
            ['isi', 'Isi testimoni', 'textarea', ['required' => 1, 'rows' => 4]],
            ['urutan', 'Urutan', 'number', ['col' => 6, 'default' => 0]],
            ['aktif', 'Aktif', 'check', ['default' => 1, 'col' => 6]],
        ];
        parent::__construct();
    }
}
