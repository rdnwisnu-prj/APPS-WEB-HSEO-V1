<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MenuTrainingHook
{
    public function shareKategori()
    {
        $CI =& get_instance();
        if (in_array($CI->uri->segment(1), array("Admin", "Member", "Auth", "Login"), true)) {
            return;
        }
        $CI->load->model('Training_model');
        $CI->load->vars('menu_kategori', $CI->Training_model->getKategori());
    }
}
