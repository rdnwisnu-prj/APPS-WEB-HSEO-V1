<?php
$seg1 = strtolower((string) $this->uri->segment(1));
$konfig = $konfig ?? [];
$nama = !empty($konfig['nama_web']) ? $konfig['nama_web'] : 'Cakra Training Center';
$title = !empty($title) ? $title : $nama;
$logo_ok = !empty($konfig['logo']) && is_file(FCPATH . 'uploads/img/' . $konfig['logo']);
$canonical = base_url(uri_string());
$og_image = !empty($og_image) ? $og_image : ($logo_ok ? base_url('uploads/img/' . $konfig['logo']) : base_url('assets/hseo/favicon/icon-512.png'));
// Fallback global (Pengaturan Website) bila halaman tidak punya meta sendiri.
$meta_desc = !empty($meta_desc) ? $meta_desc : (string) ($konfig['deskripsi_web'] ?? '');
$is = function ($list) use ($seg1) { return in_array($seg1, (array) $list, true) ? 'active' : ''; };
$logged = $this->session->userdata('logged_in');
$role = $this->session->userdata('role');
?>
<!doctype html>
<html lang="id">
<head>
    <script>document.documentElement.classList.add('hx-js')</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($title) ?></title>
    <meta name="keywords" content="<?= html_escape($meta_keyword ?? '') ?>">
    <meta name="description" content="<?= html_escape($meta_desc ?? '') ?>">
    <link rel="canonical" href="<?= html_escape($canonical) ?>">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= html_escape($nama) ?>">
    <meta property="og:title" content="<?= html_escape($title) ?>">
    <meta property="og:description" content="<?= html_escape($meta_desc) ?>">
    <meta property="og:url" content="<?= html_escape($canonical) ?>">
    <meta property="og:image" content="<?= html_escape($og_image) ?>">
    <meta property="og:locale" content="id_ID">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= html_escape($title) ?>">
    <meta name="twitter:description" content="<?= html_escape($meta_desc) ?>">
    <meta name="twitter:image" content="<?= html_escape($og_image) ?>">
    <?= hx_favicon() ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/medicate/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/medicate/fonts/font-awesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/hseo/css/wordmark.css') ?>?v=1">
    <link rel="stylesheet" href="<?= base_url('assets/hseo/css/hseo.css') ?>?v=6">
    <?= hx_theme_css() ?>
</head>
<body class="hx">
<div class="hx-top">
    <div class="hx-container">
        <div>
            <?php if (!empty($konfig['phone_web'])) : ?><span><i class="fas fa-phone-alt"></i><a href="tel:<?= html_escape($konfig['phone_web']) ?>"><?= html_escape($konfig['phone_web']) ?></a></span><?php endif; ?>
            <?php if (!empty($konfig['email_web'])) : ?><span class="hide-m"><i class="fas fa-envelope"></i><a href="mailto:<?= html_escape($konfig['email_web']) ?>"><?= html_escape($konfig['email_web']) ?></a></span><?php endif; ?>
        </div>
        <div>
            <?php if ($this->session->userdata('id_peserta')) : ?>
                <a href="<?= base_url('akun') ?>"><i class="fas fa-user-circle"></i> Akun Saya</a>
                &nbsp;·&nbsp; <a href="<?= base_url('akun/keluar') ?>">Keluar</a>
            <?php elseif ($logged && $role === 'admin') : ?>
                <a href="<?= base_url('Admin/Panel') ?>"><i class="fas fa-user-shield"></i> Admin</a>
                &nbsp;·&nbsp; <a href="<?= base_url('Auth/logout') ?>">Keluar</a>
            <?php else : ?>
                <a href="<?= base_url('akun/masuk') ?>"><i class="fas fa-sign-in-alt"></i> Masuk Peserta</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<header class="hx-nav">
    <div class="hx-container">
        <a class="hx-brand" href="<?= base_url() ?>">
            <?php if ($logo_ok) : ?><img src="<?= base_url('uploads/img/' . $konfig['logo']) ?>" alt="<?= html_escape($nama) ?>">
            <?php else : ?><span class="hx-wordmark"><span class="mk" aria-hidden="true">CTC</span><span class="nm"><?= html_escape($nama) ?></span></span><?php endif; ?></a>
        <ul class="hx-menu" id="hx-menu">
            <li class="<?= $seg1 === '' || $seg1 === 'home' ? 'active' : '' ?>"><a href="<?= base_url() ?>">Beranda</a></li>
            <li class="<?= $is(['artikel']) ?>"><a href="<?= base_url('Artikel') ?>">Artikel</a></li>
            <li class="<?= $is(['training', 'jadwal', 'daftar', 'program']) ?>">
                <a href="<?= base_url('training') ?>">Pelatihan <i class="fas fa-chevron-down" style="font-size:.6rem"></i></a>
                <ul class="sub">
                    <li><a href="<?= base_url('training') ?>">Semua Pelatihan</a></li>
                    <li><a href="<?= base_url('program/kemnaker') ?>">Sertifikasi Kemnaker RI</a></li>
                    <li><a href="<?= base_url('program/bnsp') ?>">Sertifikasi BNSP</a></li>
                    <li><a href="<?= base_url('program/lainnya') ?>"><?= html_escape(hx_setting('program_ketiga', 'Program Lainnya')) ?></a></li>
                    <li><a href="<?= base_url('jadwal') ?>">Jadwal Pelatihan</a></li>
                    <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
                </ul>
            </li>
            <li class="<?= $is(['tentang-kami', 'about']) ?>"><a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a></li>
            <li class="<?= $is(['dokumentasi']) ?>"><a href="<?= base_url('dokumentasi') ?>">Dokumentasi</a></li>
        </ul>
        <div class="hx-nav-cta">
            <a class="hx-btn primary sm" href="<?= base_url('daftar') ?>"><i class="fas fa-edit"></i> Daftar Sekarang</a>
            <button class="hx-burger" type="button" aria-label="Menu" aria-expanded="false" aria-controls="hx-menu"><i class="fas fa-bars"></i></button>
        </div>
    </div>
</header>
<?php if ($this->session->flashdata('success')) : ?><div data-flash="<?= html_escape($this->session->flashdata('success')) ?>"></div><?php endif; ?>
