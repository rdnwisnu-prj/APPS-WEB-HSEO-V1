<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo">
        <a href="<?php echo base_url(); ?>Member/Dashboard" class="app-brand-link">
            <img src="<?php echo base_url(); ?>vendor/newz/assets/img/logo.png"
                class="app-brand-logo demo img-fluid img-thumbnail mx-auto"
                style="max-width: 70% !important; height:auto;">
            <span class="app-brand-text demo menu-text fw-bold text-white">Gakeslab</span>
        </a>

        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
            <i class="ti menu-toggle-icon d-none d-xl-block align-middle"></i>
            <i class="ti ti-x d-block d-xl-none ti-md align-middle"></i>
        </a>
    </div>

    <div class="menu-inner-shadow"></div>



    <ul class="menu-inner py-1">
        <!-- Misc -->
        <li class="menu-header small">
            <span class="menu-header-text" data-i18n="Dashboard">Dashboard</span>
        </li>
        <li class="menu-item <?= $this->uri->segment(2) == 'Dashboard' ? 'active' : '' ?>">
            <a href="<?php echo base_url(); ?>Member/Dashboard" class="menu-link">
                <i class="menu-icon tf-icons ti ti-smart-home"></i>
                <div data-i18n="Beranda">Beranda</div>
            </a>
        </li>

        <li class="menu-header small">
            <span class="menu-header-text" data-i18n="Pengaturan">Pengaturan</span>
        </li>

        <li class="menu-item <?= $this->uri->segment(2) == 'Profile' ? 'active' : '' ?>">
            <a href="<?php echo base_url(); ?>Member/Profile" class="menu-link">
                <i class="menu-icon tf-icons ti ti-user-circle"></i>
                <div data-i18n="Lihat Profile">Lihat Profile</div>
            </a>
        </li>

        <li class="menu-item <?= $this->uri->segment(2) == 'Form' ? 'active' : '' ?>"
            <?= $this->session->userdata('is_member') == 0 ? 'data-require-membership="true"' : '' ?>>
            <a href="<?php echo base_url(); ?>Member/Form" class="menu-link">
                <i class="menu-icon tf-icons ti ti-forms"></i>
                <div data-i18n="Form Member">Form Member</div>
            </a>
        </li>

        <li class="menu-item <?= $this->uri->segment(2) == 'Agenda' ? 'active' : '' ?>">
            <a href="<?php echo base_url(); ?>Member/Agenda" class="menu-link">
                <i class="menu-icon tf-icons ti ti-calendar-event"></i>
                <div data-i18n="Agenda">Agenda</div>
            </a>
        </li>

        <li class="menu-item <?= $this->uri->segment(2) == 'Produk' ? 'active' : '' ?>"
            <?= $this->session->userdata('is_member') == 0 ? 'data-require-membership="true"' : '' ?>>
            <a href="<?php echo base_url(); ?>Member/Produk" class="menu-link">
                <i class="menu-icon tf-icons ti ti-brand-producthunt"></i>
                <div data-i18n="Data Produk">Data Produk</div>
            </a>
        </li>


    </ul>
</aside>
<!-- / Menu -->

<!-- Layout container -->
<div class="layout-page">
    <!-- Navbar -->

    <nav class="layout-navbar container-fluid navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme"
        id="layout-navbar">
        <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
            <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
                <i class="ti ti-menu-2 ti-md"></i>
            </a>
        </div>

        <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
            <div class="navbar-nav align-items-center">
                <div class="nav-item navbar-search-wrapper mb-0">
                    <a class="nav-item nav-link search-toggler d-flex align-items-center px-0"
                        href="<?php echo base_url()?>" target="_blank">
                        Kunjungi Website
                    </a>
                </div>
            </div>
            <ul class="navbar-nav flex-row align-items-center ms-auto">
                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                    <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);"
                        data-bs-toggle="dropdown">
                        <div class="avatar avatar-online">
                            <img src="<?= base_url('uploads/img/member/logo/' . $profile['logo_perusahaan']); ?>" alt
                                class="rounded-circle" />
                        </div>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item mt-0" href="pages-account-settings-account.html">
                                <div class="d-flex align-items-center">
                                    <div class="flex-shrink-0 me-2">
                                        <div class="avatar avatar-online">
                                            <img src="<?= base_url('uploads/img/member/logo/' . $profile['logo_perusahaan']); ?>"
                                                alt class="rounded-circle" />
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0"><?= $this->session->userdata('nama_member'); ?></h6>
                                        <small class="text-muted"><?= $this->session->userdata('role'); ?></small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        <li>
                            <div class="dropdown-divider my-1 mx-n2"></div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="<?php echo base_url(); ?>Member/Profile">
                                <i class="ti ti-user me-3 ti-md"></i><span class="align-middle">
                                    Profile Saya</span>
                            </a>
                        </li>

                        <li>
                            <div class="d-grid px-2 pt-2 pb-1">
                                <a class="btn btn-sm btn-danger d-flex btn-logout" href="<?= base_url('Auth/logout') ?>"
                                    target="_blank">
                                    <small class="align-middle">Logout</small>
                                    <i class="ti ti-logout ms-2 ti-14px"></i>
                                </a>
                            </div>
                        </li>
                    </ul>
                </li>
                <!--/ User -->
            </ul>
        </div>
    </nav>

    <!-- / Navbar -->

    <!-- Content wrapper -->