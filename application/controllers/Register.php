<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Controller lama sudah tidak dipakai (method model hilang). Alihkan ke form registrasi member yang aktif. */
class Register extends CI_Controller
{
    public function index()
    {
        redirect('Auth/Register');
    }
}
