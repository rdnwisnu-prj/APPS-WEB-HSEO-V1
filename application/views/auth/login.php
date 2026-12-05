<?php
$CI =& get_instance();
$konfig = [];
$CI->load->model('Setting_model');
$s = $CI->Setting_model->getSetting();
$konfig = is_array($s) ? $s : [];
$nama  = !empty($konfig['nama_web']) ? $konfig['nama_web'] : 'Cakra Training Center';
$logo  = (!empty($konfig['logo']) && is_file(FCPATH . 'uploads/img/' . $konfig['logo'])) ? base_url('uploads/img/' . $konfig['logo']) : '';
$icon  = (!empty($konfig['icon']) && is_file(FCPATH . 'uploads/img/' . $konfig['icon'])) ? base_url('uploads/img/' . $konfig['icon']) : '';
$flash = $this->session->flashdata('flash');
$error = $this->session->flashdata('error');
$verr  = validation_errors('<span>', '</span>');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin - <?= html_escape($nama) ?></title>
    <meta name="robots" content="noindex,nofollow">
    <?= hx_favicon() ?>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap">
    <link rel="stylesheet" href="<?= base_url('assets/medicate/fonts/font-awesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/hseo/css/hseo.css') ?>?v=5">
    <?= hx_theme_css() ?>
    <link rel="stylesheet" href="<?= base_url('assets/hseo/css/login.css') ?>?v=6">
</head>
<body class="lg-body lg-v2">
<?php if ($flash) : ?><div id="lg-flash" hidden data-type="success" data-msg="<?= html_escape($flash) ?>"></div><?php endif; ?>
<?php if ($error) : ?><div id="lg-error" hidden data-type="error" data-msg="<?= html_escape($error) ?>"></div><?php endif; ?>

<main class="lg-shell">
  <div class="v2-frame lg-rise">
    <aside class="v2-brand" aria-label="Tentang <?= html_escape($nama) ?>">
        <div class="v2-brand-top">
            <?php if ($logo) : ?><img class="v2-logo" src="<?= $logo ?>" alt="<?= html_escape($nama) ?>">
            <?php else : ?><span class="v2-wordmark"><i class="fas fa-shield-alt" aria-hidden="true"></i> <?= html_escape($nama) ?></span><?php endif; ?>
            <span class="v2-tag">Panel Administrasi</span>
        </div>
        <div class="v2-brand-body">
            <p class="v2-eyebrow">Keselamatan &amp; Kesehatan Kerja</p>
            <h1>Satu panel.<br>Segala <em>kendali.</em></h1>
            <p class="v2-lead">Jadwal, peserta, dan sertifikat tertata rapi.<br>Konten situs terkelola dalam satu tempat.</p>
        </div>
        <svg class="v2-art" viewBox="0 0 360 220" aria-hidden="true" focusable="false">
            <defs>
                <linearGradient id="v2-a" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#c7d3e6"/><stop offset="1" stop-color="#6b7fa3"/></linearGradient>
                <linearGradient id="v2-b" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#8ea0bf"/><stop offset="1" stop-color="#3d4f73"/></linearGradient>
            </defs>
            <g stroke="#fff" stroke-opacity=".08"><path d="M0 150h360M0 175h360M0 200h360M40 220L200 90M120 220L280 90"/></g>
            <ellipse cx="185" cy="196" rx="120" ry="12" fill="#000" opacity=".25"/>
            <g transform="translate(180 120) rotate(-28) skewX(18)">
                <rect x="-90" y="-62" width="180" height="124" rx="22" fill="url(#v2-b)"/>
                <rect x="-90" y="-72" width="180" height="124" rx="22" fill="url(#v2-a)"/>
                <path d="M-62 -48h96l22 22v52h-24v-30l-10-10h-84z" fill="#e8eef8" opacity=".85"/>
                <rect x="-36" y="-14" width="58" height="46" rx="12" fill="none" stroke="#e8eef8" stroke-width="12" opacity=".9"/>
            </g>
        </svg>
        <div class="v2-brand-foot"><span>Pelatihan K3, dikelola dengan presisi.</span><span aria-hidden="true">K3 / CTC</span></div>
    </aside>

    <section class="v2-panel">
        <div class="v2-top">
            <span>Akses Admin</span>
            <a href="<?= base_url() ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke situs</a>
        </div>
        <div class="v2-form">
            <div class="v2-mlogo">
                <?php if ($logo) : ?><img src="<?= $logo ?>" alt="<?= html_escape($nama) ?>">
                <?php else : ?><span><i class="fas fa-shield-alt" aria-hidden="true"></i> <?= html_escape($nama) ?></span><?php endif; ?>
            </div>
            <p class="v2-kicker">Senang bertemu kembali</p>
            <h2>Selamat datang kembali.</h2>
            <p class="v2-sub">Masuk dengan akun admin untuk melanjutkan.</p>

            <?php if ($verr) : ?>
            <div class="lg-alert" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><div><?= $verr ?></div></div>
            <?php endif; ?>

            <form id="lg-form" action="<?= base_url('Auth') ?>" method="post" autocomplete="on" novalidate>
                <input type="hidden" name="hx_csrf" value="<?= html_escape($csrf) ?>">
                <div class="lg-field">
                    <label for="username">Username atau Email</label>
                    <div class="lg-in">
                        <i class="fas fa-user lg-ico" aria-hidden="true"></i>
                        <input type="text" id="username" name="username" value="<?= set_value('username') ?>"
                               autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus
                               aria-describedby="username-err" placeholder="Masukkan username atau email">
                    </div>
                    <p class="lg-err" id="username-err" hidden></p>
                </div>
                <div class="lg-field">
                    <label for="password">Password</label>
                    <div class="lg-in lg-pw">
                        <i class="fas fa-key lg-ico" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" autocomplete="current-password" required
                               aria-describedby="password-err" placeholder="Masukkan password">
                        <button type="button" id="lg-toggle" aria-label="Tampilkan password" aria-pressed="false" aria-controls="password">
                            <i class="fas fa-eye" aria-hidden="true"></i>
                        </button>
                    </div>
                    <p class="lg-err" id="password-err" hidden></p>
                </div>
                <div class="lg-opts">
                    <?php if (!empty($bisaIngat)) : ?>
                    <label class="lg-check" for="remember">
                        <input type="checkbox" id="remember" name="remember" value="1">
                        <span>Ingat saya</span>
                    </label>
                    <?php else : ?><span></span><?php endif; ?>
                    <a href="<?= base_url('Auth/ForgotPassword') ?>">Lupa password?</a>
                </div>
                <button type="submit" class="lg-btn" id="lg-submit">
                    <span class="lg-btn-text">Masuk</span>
                    <i class="fas fa-arrow-right lg-arrow" aria-hidden="true"></i>
                    <span class="lg-spin" aria-hidden="true"></span>
                </button>
            </form>
            <p class="v2-note"><i class="fas fa-lock" aria-hidden="true"></i> Akses akun dikelola oleh administrator.</p>
        </div>
        <div class="v2-foot"><span>&copy; <?= date('Y') ?> <?= html_escape($nama) ?></span><span>Panel Administrasi</span></div>
    </section>
  </div>
</main>

<script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
(function () {
    var form = document.getElementById('lg-form');
    var btn = document.getElementById('lg-submit');
    var pw = document.getElementById('password');
    var tg = document.getElementById('lg-toggle');
    var busy = false;

    tg.addEventListener('click', function () {
        var show = pw.type === 'password';
        pw.type = show ? 'text' : 'password';
        tg.setAttribute('aria-pressed', show ? 'true' : 'false');
        tg.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
        tg.firstElementChild.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
    });

    function check(input, msg) {
        var err = document.getElementById(input.id + '-err');
        var bad = input.value.trim() === '';
        input.setAttribute('aria-invalid', bad ? 'true' : 'false');
        err.textContent = bad ? msg : '';
        err.hidden = !bad;
        return !bad;
    }
    var u = document.getElementById('username');
    var rules = [[u, 'Username atau email wajib diisi.'], [pw, 'Password wajib diisi.']];
    rules.forEach(function (r) {
        r[0].addEventListener('input', function () { if (r[0].getAttribute('aria-invalid') === 'true') check(r[0], r[1]); });
    });

    form.addEventListener('submit', function (e) {
        if (busy) { e.preventDefault(); return; }
        var first = null;
        rules.forEach(function (r) { if (!check(r[0], r[1]) && !first) first = r[0]; });
        if (first) { e.preventDefault(); first.focus(); return; }
        busy = true;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-disabled', 'true');
        btn.querySelector('.lg-btn-text').textContent = 'Memproses…';
        // disable setelah submit dimulai agar POST tetap terkirim
        setTimeout(function () { btn.disabled = true; }, 0);
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { busy = false; btn.disabled = false; btn.classList.remove('is-loading'); btn.removeAttribute('aria-disabled'); btn.querySelector('.lg-btn-text').textContent = 'Masuk'; }
    });

    ['lg-flash', 'lg-error'].forEach(function (id) {
        var el = document.getElementById(id);
        if (!el || typeof Swal === 'undefined') return;
        Swal.fire({
            toast: true, position: 'top-end', icon: el.dataset.type,
            title: el.dataset.msg, showConfirmButton: false,
            timer: 3000, timerProgressBar: true
        });
    });
})();
</script>
</body>
</html>
