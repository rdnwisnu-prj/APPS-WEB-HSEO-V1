<?php
/**
 * Topbar + sidebar template Sales-CRM. Menu dinamis dari tab_menu/tab_submenu/tab_access (per role) — logika tidak berubah.
 * Membuka <div class="page-wrapper"><div class="content">; ditutup oleh templates/footer.
 */
$role_id = $this->session->userdata('role_id');

if (isset($sidebar_menu_override)) {
    $menu = $sidebar_menu_override;
} else {
    $this->db->select('tm.id_menu, tm.nama_menu, tm.icon_menu, tm.url_menu, tm.segment_menu, tm.is_dropdown, tm.header');
    $this->db->from('tab_menu tm');
    $this->db->join('tab_access ta', 'tm.id_menu = ta.menu_access');
    $this->db->where('ta.role_id', $role_id);
    $this->db->where('ta.access', 1);
    $this->db->group_by('tm.id_menu');
    $this->db->order_by('tm.order_menu', 'ASC');
    $menu = $this->db->get()->result_array();
}

$grouped_menu = [];
$sub_by_menu = [];
$search_items = [];
// Menu aktif: path request (huruf kecil) cocok persis atau diawali URL menu + "/" (mis. Admin/Training/form -> Admin/Training).
// Bila beberapa cocok, URL terpanjang menang sehingga hanya satu item yang aktif.
$cur_path = strtolower(trim((string) $this->uri->uri_string(), '/'));
$active_url = '';
$match = function ($url) use ($cur_path, &$active_url) {
    $u = strtolower(trim((string) $url, '/'));
    if ($u === '' || $u === '#') {
        return;
    }
    if (($cur_path === $u || strpos($cur_path . '/', $u . '/') === 0) && strlen($u) > strlen($active_url)) {
        $active_url = $u;
    }
};
foreach ($menu as $m) {
    // Normalisasi header agar spasi tidak memecah satu section menjadi duplikat.
    $header = trim((string) $m['header']);
    $header = $header !== '' ? $header : 'Umum';
    if ($m['is_dropdown'] == 1) {
        $this->db->select('tsm.id_submenu, tsm.nama_submenu, tsm.url_submenu, tsm.segment_submenu');
        $this->db->from('tab_submenu tsm');
        $this->db->join('tab_access ta', 'FIND_IN_SET(tsm.id_submenu, ta.submenu_access)');
        $this->db->where('tsm.menu_id', $m['id_menu']);
        $this->db->where('ta.role_id', $role_id);
        $this->db->where('ta.menu_access', $m['id_menu']);
        $this->db->where('ta.access', 1);
        $this->db->order_by('tsm.order_submenu', 'ASC');
        $sub_by_menu[$m['id_menu']] = $this->db->get()->result_array();
        foreach ($sub_by_menu[$m['id_menu']] as $sm) {
            $match($sm['url_submenu']);
            $search_items[] = ['label' => $sm['nama_submenu'], 'url' => base_url() . $sm['url_submenu'], 'category' => $m['nama_menu'], 'description' => 'Buka ' . $sm['nama_submenu'], 'icon' => $m['icon_menu']];
        }
    } else {
        $match($m['url_menu']);
        $search_items[] = ['label' => $m['nama_menu'], 'url' => base_url() . $m['url_menu'], 'category' => $header, 'description' => 'Buka ' . $m['nama_menu'], 'icon' => $m['icon_menu']];
    }
    $grouped_menu[$header][] = $m;
}
$is_active = function ($url) use (&$active_url) {
    return $active_url !== '' && strtolower(trim((string) $url, '/')) === $active_url;
};

// $panel (opsional) dipakai panel lain (mis. panel member/peserta) agar identitas & tautan profil tidak memakai sesi admin.
$panel = isset($panel) && is_array($panel) ? $panel : [];
$u_nama = (string) ($panel['nama'] ?? ($this->session->userdata('nama') ?: 'Administrator'));
$u_jab = (string) ($panel['jabatan'] ?? ($this->session->userdata('jabatan') ?: 'Admin'));
$u_foto = array_key_exists('nama', $panel) ? null : $this->session->userdata('foto');
$u_init = '';
foreach (preg_split('/\s+/', trim($u_nama)) as $w) {
    if ($w !== '' && strlen($u_init) < 2) {
        $u_init .= strtoupper(substr($w, 0, 1));
    }
}
$avatar = function ($size) use ($u_foto, $u_init, $u_nama) {
    $u_dir = $u_foto ? (is_file(FCPATH . 'uploads/img/user/' . $u_foto) ? 'user' : 'admin') : '';
    if ($u_foto && is_file(FCPATH . 'uploads/img/' . $u_dir . '/' . $u_foto)) {
        return '<img src="' . base_url('uploads/img/' . $u_dir . '/' . rawurlencode($u_foto)) . '" width="' . $size . '" height="' . $size . '" class="rounded-circle object-fit-cover d-flex" alt="' . html_escape($u_nama) . '">';
    }
    return '<span class="avatar rounded-circle bg-primary text-white fw-semibold" style="width:' . $size . 'px;height:' . $size . 'px" aria-hidden="true">' . html_escape($u_init ?: 'A') . '</span>';
};
$home = $panel['home'] ?? base_url('Admin/Panel');
$pw_url = $panel['password_url'] ?? base_url('Admin/Profil');
$pw_label = $panel['password_label'] ?? 'Pengaturan Profil';
$pw_icon = $panel['password_icon'] ?? 'ti-user-cog';
$logout_url = $panel['logout_url'] ?? base_url('Auth/logout');
?>
        <!-- Topbar Start -->
        <header class="navbar-header">
            <div class="page-container topbar-menu">
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= $home ?>" class="logo">
                        <span class="logo-light"><span class="logo-lg"><?php $this->load->view('templates/brand', ['variant' => 'full', 'dark' => false]); ?></span><span class="logo-sm"><?php $this->load->view('templates/brand', ['variant' => 'mono', 'dark' => false]); ?></span></span>
                        <span class="logo-dark"><span class="logo-lg"><?php $this->load->view('templates/brand', ['variant' => 'full', 'dark' => true]); ?></span></span>
                    </a>
                    <a id="mobile_btn" class="mobile-btn" href="#sidebar" aria-label="Buka menu"><i class="ti ti-menu-deep fs-24"></i></a>
                    <button class="sidenav-toggle-btn btn border-0 p-0" id="toggle_btn2" type="button" aria-label="Perluas menu"><i class="ti ti-arrow-bar-to-right"></i></button>
                    <div class="me-auto d-flex align-items-center header-search d-lg-flex d-none">
                        <h5 class="mb-0 ctc-app-title">Cakra Training Center</h5>
                    </div>
                </div>
                <div class="d-flex align-items-center">
                    <div class="header-item d-flex d-lg-none me-2">
                        <button class="topbar-link btn header-search-trigger" type="button" aria-label="Buka pencarian halaman"><i class="ti ti-search fs-16"></i></button>
                    </div>
                    <div class="d-none d-lg-flex align-items-center me-2">
                        <button type="button" class="header-search-bar header-search-trigger" aria-label="Buka pencarian halaman">
                            <span class="header-search-icon"><i class="ti ti-search"></i></span>
                            <span class="header-search-placeholder">Pencarian halaman, menu...</span>
                            <span class="header-search-shortcut"><kbd>Ctrl</kbd><kbd>K</kbd></span>
                        </button>
                    </div>
                    <div class="header-item d-none d-sm-flex">
                        <div class="dropdown me-2">
                            <a href="<?= base_url() ?>" target="_blank" rel="noopener" class="btn topbar-link topbar-teal-link" data-bs-toggle="tooltip" data-bs-placement="bottom" title="Lihat website"><i class="ti ti-world"></i></a>
                        </div>
                    </div>
                    <div class="header-item">
                        <div class="dropdown me-2">
                            <a href="javascript:void(0);" class="btn topbar-link btnFullscreen" aria-label="Layar penuh"><i class="ti ti-maximize"></i></a>
                        </div>
                    </div>
                    <div class="header-item d-none d-sm-flex me-2">
                        <button class="topbar-link btn topbar-link" id="light-dark-mode" type="button" aria-label="Mode gelap/terang"><i class="ti ti-moon fs-16"></i></button>
                    </div>
                    <div class="header-line"></div>
                    <div class="dropdown profile-dropdown d-flex align-items-center justify-content-center">
                        <a href="javascript:void(0);" class="topbar-link dropdown-toggle drop-arrow-none position-relative" data-bs-toggle="dropdown" data-bs-offset="0,22" aria-haspopup="true" aria-expanded="false" aria-label="Menu pengguna">
                            <?= $avatar(38) ?>
                            <span class="online text-success"><i class="ti ti-circle-filled d-flex bg-white rounded-circle border border-1 border-white"></i></span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end dropdown-menu-md p-2">
                            <div class="d-flex align-items-center bg-light rounded-3 p-2 mb-2">
                                <?= $avatar(42) ?>
                                <div class="ms-2">
                                    <p class="fw-medium text-dark mb-0"><?= html_escape($u_nama) ?></p>
                                    <span class="d-block fs-13"><?= html_escape($u_jab) ?></span>
                                </div>
                            </div>
                            <a href="<?= $home ?>" class="dropdown-item"><i class="ti ti-dashboard me-1 align-middle"></i><span class="align-middle">Dashboard</span></a>
                            <a href="<?= $pw_url ?>" class="dropdown-item"><i class="ti <?= $pw_icon ?> me-1 align-middle"></i><span class="align-middle"><?= html_escape($pw_label) ?></span></a>
                            <div class="pt-2 mt-2 border-top">
                                <a href="<?= $logout_url ?>" class="dropdown-item text-danger btn-logout"><i class="ti ti-logout me-1 fs-17 align-middle"></i><span class="align-middle">Keluar</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!-- Topbar End -->

        <!-- Sidenav Menu Start -->
        <div class="sidebar" id="sidebar">
            <div class="sidebar-logo">
                <div>
                    <a href="<?= $home ?>" class="logo logo-normal"><?php $this->load->view('templates/brand', ['variant' => 'full', 'dark' => false]); ?></a>
                    <a href="<?= $home ?>" class="logo-small"><?php $this->load->view('templates/brand', ['variant' => 'mono', 'dark' => false]); ?></a>
                    <a href="<?= $home ?>" class="dark-logo"><?php $this->load->view('templates/brand', ['variant' => 'full', 'dark' => true]); ?></a>
                </div>
                <button class="sidenav-toggle-btn btn border-0 p-0 active" id="toggle_btn" type="button" aria-label="Ciutkan menu"><i class="ti ti-arrow-bar-to-left"></i></button>
                <button class="sidebar-close" type="button" aria-label="Tutup menu"><i class="ti ti-x align-middle"></i></button>
            </div>
            <div class="sidebar-inner" data-simplebar>
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <?php foreach ($grouped_menu as $header => $menu_items) : ?>
                        <li class="menu-title" data-sec><span><?= html_escape($header) ?></span></li>
                        <li data-sec-body>
                            <ul>
                                <?php foreach ($menu_items as $m) : ?>
                                    <?php if ($m['is_dropdown'] == 0) :
                                        $act = $is_active($m['url_menu']); ?>
                                    <li data-leaf<?= $act ? ' class="active"' : '' ?>>
                                        <a href="<?= base_url() . html_escape($m['url_menu']) ?>"<?= $act ? ' class="active" aria-current="page"' : '' ?>>
                                            <i class="<?= html_escape($m['icon_menu']) ?>"></i><span><?= html_escape($m['nama_menu']) ?></span>
                                        </a>
                                    </li>
                                    <?php elseif ($m['is_dropdown'] == 1) :
                                        $subMenu = isset($sub_by_menu[$m['id_menu']]) ? $sub_by_menu[$m['id_menu']] : [];
                                        if (!$subMenu) {
                                            continue;
                                        } ?>
                                    <li class="submenu" data-group>
                                        <a href="javascript:void(0);">
                                            <i class="<?= html_escape($m['icon_menu']) ?>"></i><span><?= html_escape($m['nama_menu']) ?></span><span class="menu-arrow"></span>
                                        </a>
                                        <ul>
                                            <?php foreach ($subMenu as $sm) :
                                                $sact = $is_active($sm['url_submenu']); ?>
                                            <li data-leaf<?= $sact ? ' class="active"' : '' ?>><a href="<?= base_url() . html_escape($sm['url_submenu']) ?>"<?= $sact ? ' class="active" aria-current="page"' : '' ?>><?= html_escape($sm['nama_submenu']) ?></a></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </li>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Sidenav Menu End -->

        <div id="ctcSearchOverlay" class="cognix-search-overlay" aria-hidden="true">
            <section class="cognix-search-dialog" role="dialog" aria-modal="true" aria-labelledby="ctcSearchTitle">
                <h2 id="ctcSearchTitle" class="visually-hidden">Pencarian halaman</h2>
                <div class="cognix-search-input-wrap">
                    <i class="ti ti-search cognix-search-input-icon" aria-hidden="true"></i>
                    <input type="search" id="ctcSearchInput" class="cognix-search-input" placeholder="Cari halaman, menu..." autocomplete="off" aria-label="Cari halaman dan menu">
                    <button type="button" id="ctcSearchClose" class="cognix-search-close" aria-label="Tutup pencarian"><i class="ti ti-x"></i></button>
                </div>
                <div class="cognix-search-meta"><span>HALAMAN</span><span id="ctcSearchCount"></span></div>
                <div id="ctcSearchResults" class="cognix-search-results" role="listbox" aria-label="Hasil pencarian"></div>
                <div class="cognix-search-footer">
                    <span><kbd>&uarr;</kbd><kbd>&darr;</kbd> Navigasi</span>
                    <span><kbd>Enter</kbd> Buka</span>
                    <span><kbd>Esc</kbd> Tutup</span>
                </div>
            </section>
        </div>
        <script>window.CTCSearchItems = <?= json_encode($search_items, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;</script>

        <div class="page-wrapper">
            <div class="content">
