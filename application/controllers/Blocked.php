<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Blocked extends CI_Controller
{
    public function index()
    {
        $data['title'] = 'Halaman Akses Di tolak';
        $this->load->view('auth/blocked', $data);
    }
}