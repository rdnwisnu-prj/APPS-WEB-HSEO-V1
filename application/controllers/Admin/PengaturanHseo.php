<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** Digabung ke Admin/PengaturanWeb; URL lama dialihkan agar bookmark/menu lama tetap jalan. */
class PengaturanHseo extends CI_Controller
{
    public function _remap()
    {
        redirect('Admin/PengaturanWeb');
    }
}
