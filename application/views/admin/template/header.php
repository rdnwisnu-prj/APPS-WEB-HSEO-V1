<?php
/** Shell admin modul lama: memakai layout Sales-CRM yang sama dengan admin_v2 dan Setting/*. */
$ci = get_instance();
$judul = isset($heading) ? $heading : ucfirst((string) $ci->uri->segment(2));
$this->load->view('templates/header', ['title' => $judul . ' | Admin Cakra Training Center', 'page_title' => $judul]);
$this->load->view('templates/sidebar', ['page_title' => $judul]); 
?>
<?php if ($this->session->flashdata('flash')) : ?><div class="flash-data"
    data-flashdata="<?= html_escape($this->session->flashdata('flash')) ?>" hidden></div><?php endif; ?>
<?php if ($this->session->flashdata('error')) : ?><div class="flash-failed"
    data-flashdata="<?= html_escape($this->session->flashdata('error')) ?>" hidden></div><?php endif; ?>