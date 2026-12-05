<?php
/**
 * Shell admin Sales-CRM (template Dreams "CRMS" — assets/crm): <head> + pembuka .main-wrapper.
 * Dipakai oleh admin_v2 (Admin_Controller::page/shell), admin/template (modul lama) dan Setting/*.
 * Urutan: templates/header -> templates/sidebar (topbar + sidebar) -> konten -> templates/footer.
 */
$crm = function ($rel) {
    $f = FCPATH . 'assets/crm/' . $rel;
    return base_url('assets/crm/' . $rel) . (is_file($f) ? '?v=' . filemtime($f) : '');
};
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title><?= html_escape(isset($title) ? $title : 'Admin Cakra Training Center') ?></title>
    <?= hx_favicon() ?>
    <script src="<?= $crm('js/theme-script.js') ?>"></script>
    <link rel="stylesheet" href="<?= $crm('css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/tabler-icons/tabler-icons.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/simplebar/simplebar.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/datatables/css3/dataTables.bootstrap5.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/flatpickr/flatpickr.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/choices.js/public/assets/styles/choices.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/quill/quill.snow.css') ?>">
    <link rel="stylesheet" href="<?= $crm('plugins/sweetalert2/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= $crm('css/style.css') ?>" id="app-style">
    <link rel="stylesheet" href="<?= $crm('css/ctc-admin.css') ?>">
</head>

<body>
    <div class="main-wrapper">
