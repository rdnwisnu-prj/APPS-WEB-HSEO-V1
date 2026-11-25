<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Metas -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="keywords" content="<?= $meta_keyword ?>" />
    <meta name="description" content="<?= $meta_desc ?>" />
    <meta name="author" content="" />

    <!-- Title  -->
    <title><?= $title ?></title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="<?php echo base_url(); ?>uploads/img/<?php echo $konfig['icon']; ?>" title="Favicon"
        sizes="16x16" />

    <!-- bootstrap 5 -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/bootstrap.min.css">

    <!-- font family -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <!-- Select2 -->
    <!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/libs/select2/select2.css" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

    <!-- ionicons icons  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/ionicons.css">
    <!-- line-awesome icons  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/line-awesome.css">
    <!-- animate css  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/animate.css" />
    <!-- fancybox popup  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/jquery.fancybox.css" />
    <!-- lity popup  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/lity.css" />
    <!-- swiper slider  -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/lib/swiper.min.css" />

    <link rel="stylesheet"
        href="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/bootstrap-select/bootstrap-select.css" />

    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/select2/select2.css" />

    <link rel="stylesheet"
        href="<?php echo base_url(); ?>vendor/vuexy/assets/vendor/libs/sweetalert2/sweetalert2.css" />
    <!-- ====== main style ====== -->
    <link rel="stylesheet" href="<?php echo base_url(); ?>vendor/newz/assets/css/style.css" />

    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css" />
</head>

<body class="home-style2 tc-about-page tc-team-page tc-shop-page tc-single-post-creative-page">

    <!-- ====== start navbar-container ====== -->
    <div class="navbar-container">
        <section class="nav-discount py-2 bg-blue1">
            <div class="container">
                <div class="d-flex justify-content-between">
                    <div class="content text-white">
                        <small class="op-10 fsz-12px me-2"><i class="la la-phone me-1"></i>
                            <?php echo $konfig['phone_web']; ?></small>
                        <small class="op-10 fsz-12px"><i
                                class="la la-envelope me-1"></i><?php echo $konfig['email_web']; ?></small>
                    </div>
                    <div class="content text-white">
                        <?php if (!$this->session->userdata('logged_in')) : ?>
                        <!-- Tampilkan tombol Daftar jika user belum login -->
                        <a href="<?php echo base_url(); ?>Auth/Register"
                            class="btn bg-gakeslab text-white py-1 px-3 fsz-14px text-uppercase me-2">Daftar</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
        <div class="container">
            <div class="top-navbar style-2">
                <div class="container p-0">
                    <h2 class="title-home"><?php echo $konfig['nama_web']; ?></h2>
                    <h5 class="subtitle-home"><?php echo $konfig['tag_web']; ?></h5>
                    <div class="row align-items-center justify-content-between">
                        <div class="col-lg-5">
                            <div class="date-weather mb-3 mb-lg-0 d-none d-lg-block">
                                <div class="row align-items-center">
                                    <div class="col-7">
                                        <a href="<?php echo base_url(); ?>Home" class="logo-brand">
                                            <img src="<?php echo base_url(); ?>uploads/img/<?php echo $konfig['logo']; ?>"
                                                alt="" style="max-width: 50%;"> </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="sub-darkLight">
                                <div class="row text-end align-items-center">
                                    <div class="col-12">
                                        <div class="nav-side">
                                            <a href="#"
                                                class="text-uppercase fs-6 border-bottom border-1 border-dark subs">
                                                <i class="la la-envelope fs-5 me-1"></i>
                                                Subscribe
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ====== end top navbar ====== -->

            <!-- ====== start navbar ====== -->
            <nav class="navbar navbar-expand-lg navbar-light style-2">
                <div class="container p-0">
                    <div class="mob-nav-toggles d-flex align-items-center justify-content-between">
                        <a href="#" class="logo-brand d-block d-lg-none w-50 my-4">
                            <img src="<?php echo base_url(); ?>vendor/newz/assets/img/logo.png" alt=""
                                style="max-width: 50%;">
                        </a>
                        <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                            aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                    </div>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav me-auto mb-2 mb-lg-0 flex-shrink-0">
                            <li class="nav-item">
                                <a class="nav-link <?= $this->uri->segment(1) == '' ? 'active' : '' ?>"
                                    href="<?= base_url(); ?>">
                                    Beranda
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= $this->uri->segment(1) == 'About' ? 'active' : '' ?>"
                                    href="<?= base_url(); ?>About">
                                    Tentang Kami
                                </a>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?= $this->uri->segment(1) == 'Pengurus' || $this->uri->segment(1) == 'Anggota' || $this->uri->segment(1) == 'Produk' ? 'active' : '' ?>"
                                    href="#" id="navbarDropdown1" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Keanggotaan
                                </a>
                                <ul class="dropdownMenu" aria-labelledby="navbarDropdown1">
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Pengurus' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Pengurus">Pengurus</a></li>
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Anggota' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Anggota">Anggota</a></li>
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Produk' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Produk">Produk</a></li>
                                </ul>
                            </li>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?= $this->uri->segment(1) == 'Berita' || $this->uri->segment(1) == 'Artikel' ? 'active' : '' ?>"
                                    href="#" id="navbarDropdown1" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Berita
                                </a>
                                <ul class="dropdownMenu" aria-labelledby="navbarDropdown1">
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Berita' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Berita">Berita</a></li>
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Artikel' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Artikel">Artikel</a></li>
                                </ul>
                            </li>

                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle <?= $this->uri->segment(1) == 'Agenda' || $this->uri->segment(1) == 'Galeri' ? 'active' : '' ?>"
                                    href="#" id="navbarDropdown1" role="button" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Kegiatan
                                </a>
                                <ul class="dropdownMenu" aria-labelledby="navbarDropdown1">
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Agenda' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Agenda">Agenda</a></li>
                                    <li><a class="dropdown-item <?= $this->uri->segment(1) == 'Galeri' ? 'active' : '' ?>"
                                            href="<?= base_url(); ?>Galeri">Galeri</a></li>
                                </ul>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link <?= $this->uri->segment(1) == 'Kontak' ? 'active' : '' ?>"
                                    href="<?= base_url(); ?>Kontak">
                                    Hubungi Kami
                                </a>
                            </li>

                            <?php if ($this->session->userdata('logged_in')) : ?>
                            <li class="nav-item">
                                <a class="nav-link <?= $this->uri->segment(1) == 'Saran' ? 'active' : '' ?>"
                                    href="<?= base_url(); ?>Saran">
                                    Saran dan Masukan
                                </a>
                            </li>
                            <?php endif; ?>

                        </ul>
                        <div class="side-navbar">

                            <div class="social-links">
                                <?php if ($this->session->userdata('logged_in')) : ?>
                                <!-- User sudah login, tampilkan dropdown navbar -->
                                <ul class="navbar-nav side-navbar me-auto mb-2 mb-lg-0 flex-shrink-0">
                                    <li class="nav-item dropdown">
                                        <a class="nav-link dropdown-toggle <?= ($this->uri->segment(2) == 'Member/Dashboard' || $this->uri->segment(1) == 'Auth/Logout') ? 'active' : '' ?>"
                                            href="#" id="navbarDropdown1" role="button" data-bs-toggle="dropdown"
                                            aria-expanded="false">
                                            Hi,
                                            <?= $this->session->userdata('nama') ?? $this->session->userdata('nama_member'); ?>
                                        </a>
                                        <ul class="dropdownMenu" aria-labelledby="navbarDropdown1">
                                            <?php if ($this->session->userdata('role') != 'dinas') : ?>
                                            <li>
                                                <a class="dropdown-item <?= ($this->session->userdata('role') == 'admin' && $this->uri->segment(2) == 'Admin/Dashboard') || ($this->session->userdata('role') == 'member' && $this->uri->segment(2) == 'Member/Dashboard') ? 'active' : '' ?>"
                                                    href="<?php echo base_url($this->session->userdata('role') == 'admin' ? 'Admin/Dashboard' : 'Member/Dashboard'); ?>">
                                                    Lihat Profil
                                                </a>
                                            </li>
                                            <?php endif; ?>
                                            <li>
                                                <a class="dropdown-item btn-logout <?= ($this->uri->segment(1) == 'Auth/Logout') ? 'active' : '' ?>"
                                                    href="<?php echo base_url('Auth/logout'); ?>">Keluar</a>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                                <?php else : ?>
                                <!-- User belum login, tampilkan tombol login -->
                                <a href="<?php echo base_url(); ?>Auth"
                                    class="btn bg-gakeslab text-white py-1 px-3 fsz-14px text-uppercase me-2">Login</a>
                                <?php endif; ?>
                            </div>



                        </div>
                    </div>
                </div>
            </nav>
            <!-- ====== end navbar ====== -->
        </div>
    </div>
    <!-- ====== start navbar-container ====== -->