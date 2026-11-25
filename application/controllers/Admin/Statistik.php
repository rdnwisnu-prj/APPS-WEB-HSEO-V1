<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Statistik extends Admin_Konten_Controller
{
    protected $key = 'statistik';
    protected $judul = 'Statistik Beranda';
    protected $cols = [['Label', 'label'], ['Nilai', 'nilai'], ['Akhiran', 'akhiran'], ['Urutan', 'urutan']];
    protected $rules = [['label', 'Label', 'required|max_length[80]'], ['nilai', 'Nilai', 'required|integer']];

    public function __construct()
    {
        $this->fields = [
            ['label', 'Label', 'input', ['required' => 1]],
            ['nilai', 'Nilai (angka)', 'number', ['required' => 1, 'col' => 4]],
            ['akhiran', 'Akhiran', 'input', ['col' => 4, 'hint' => 'Mis. + atau %']],
            ['urutan', 'Urutan', 'number', ['col' => 4, 'default' => 0]],
        ];
        parent::__construct();
    }
}
