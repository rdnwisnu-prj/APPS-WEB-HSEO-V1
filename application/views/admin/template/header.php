<?php
/** Shell admin lama: memakai layout yang sama dengan Setting/* dan admin_v2. */
$ci = get_instance();
$judul = isset($heading) ? $heading : ucfirst((string) $ci->uri->segment(2));
$this->load->view('templates/header', ['title' => $judul . ' | Admin HSEO']);
$this->load->view('templates/sidebar');
?>
        <div class="page-wrapper">
            <?php if ($this->session->flashdata('flash')) : ?><div class="flash-data" data-flashdata="<?= html_escape($this->session->flashdata('flash')) ?>"></div><?php endif; ?>
            <?php if ($this->session->flashdata('error')) : ?><div class="flash-failed" data-flashdata="<?= html_escape($this->session->flashdata('error')) ?>"></div><?php endif; ?>
            <div class="content pb-0 legacy-admin">
