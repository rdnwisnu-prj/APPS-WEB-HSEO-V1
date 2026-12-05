<?php
/** Layout panel member (peserta): shell admin Sales-CRM yang sama, menu statis khusus peserta (tidak dari tab_menu/tab_access). */
$mk = function ($nama, $icon, $url) {
    return ['id_menu' => 0, 'nama_menu' => $nama, 'icon_menu' => 'ti ' . $icon, 'url_menu' => $url, 'segment_menu' => '', 'is_dropdown' => 0, 'header' => 'Menu Peserta'];
};
$shell = [
    'title' => $page_title . ' | Panel Peserta Cakra Training Center',
    'page_title' => $page_title,
    'sidebar_menu_override' => [
        $mk('Dashboard', 'ti-layout-dashboard', 'akun'),
        $mk('Berkas Persyaratan', 'ti-file-upload', 'akun/berkas'),
        $mk('Materi', 'ti-book', 'akun/materi'),
        $mk('Sertifikat', 'ti-certificate', 'akun/sertifikat'),
        $mk('Ganti Password', 'ti-lock', 'akun/password'),
    ],
    'panel' => [
        'nama' => $me['nama'],
        'jabatan' => 'Peserta',
        'home' => base_url('akun'),
        'password_url' => base_url('akun/password'),
        'password_label' => 'Ganti Password',
        'password_icon' => 'ti-lock',
        'logout_url' => base_url('akun/keluar'),
    ],
];
$this->load->view('templates/header', $shell);
$this->load->view('templates/sidebar', $shell);
$flash = $this->session->flashdata('success');
$flash_err = $this->session->flashdata('error');
?>
                <?php if ($flash) : ?><div class="flash-success" data-flashdata="<?= html_escape($flash) ?>" hidden></div><?php endif; ?>
                <?php if ($flash_err) : ?><div class="flash-failed" data-flashdata="<?= html_escape($flash_err) ?>" hidden></div><?php endif; ?>
                <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
                    <div>
                        <h4 class="mb-1"><?= html_escape($page_title) ?></h4>
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 p-0">
                                <li class="breadcrumb-item"><a href="<?= base_url('akun') ?>">Peserta</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><?= html_escape($page_title) ?></li>
                            </ol>
                        </nav>
                    </div>
                </div>
