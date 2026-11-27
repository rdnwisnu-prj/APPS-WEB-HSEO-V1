<?php
$CI =& get_instance();
$konfig = [];
$CI->load->model('Setting_model');
$s = $CI->Setting_model->getSetting();
$konfig = is_array($s) ? $s : [];
$nama  = !empty($konfig['nama_web']) ? $konfig['nama_web'] : 'HSEO';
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
    <link rel="stylesheet" href="<?= base_url('assets/hseo/css/login.css') ?>?v=4">
</head>
<body class="lg-body">
<?php if ($flash) : ?><div id="lg-flash" hidden data-type="success" data-msg="<?= html_escape($flash) ?>"></div><?php endif; ?>
<?php if ($error) : ?><div id="lg-error" hidden data-type="error" data-msg="<?= html_escape($error) ?>"></div><?php endif; ?>

<main class="lg-shell">
    <aside class="lg-brand" aria-label="Tentang <?= html_escape($nama) ?>">
        <svg class="lg-swoosh" viewBox="0 0 900 900" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
            <defs>
                <linearGradient id="lg-g" x1="0" y1="1" x2="1" y2="0">
                    <stop offset="0" stop-color="#1fb5a8" stop-opacity="0"/>
                    <stop offset=".55" stop-color="#1fb5a8" stop-opacity=".55"/>
                    <stop offset="1" stop-color="#5fe0d0" stop-opacity=".9"/>
                </linearGradient>
            </defs>
            <path class="lg-sw-fill" d="M-40 760C170 520 420 700 640 430C760 285 850 190 960 40C905 330 780 520 600 650C380 810 130 700 -40 900Z" fill="url(#lg-g)" opacity=".38"/>
            <path class="lg-sw-line" pathLength="1" d="M-40 760C170 520 420 700 640 430C760 285 850 190 960 40" fill="none" stroke="#5fe0d0" stroke-width="2.5" stroke-linecap="round"/>
            <path class="lg-sw-line l2" pathLength="1" d="M-40 810C190 590 430 760 660 490C780 350 870 250 960 120" fill="none" stroke="#fff" stroke-opacity=".22" stroke-width="1.25"/>
            <path class="lg-sw-line l3" pathLength="1" d="M-40 860C200 660 440 810 680 550C800 420 880 320 960 200" fill="none" stroke="#fff" stroke-opacity=".14" stroke-width="1.25"/>
            <g stroke="#fff" stroke-opacity=".35" stroke-width="1.5" fill="none">
                <path d="M60 840v-28h28"/>
                <path d="M820 780h16M828 772v16"/>
            </g>
        </svg>
        <div class="lg-brand-top lg-rise">
            <?php if ($logo) : ?><img class="lg-logo" src="<?= $logo ?>" alt="<?= html_escape($nama) ?>">
            <?php else : ?><span class="lg-wordmark"><i class="fas fa-shield-alt" aria-hidden="true"></i> <?= html_escape($nama) ?></span><?php endif; ?>
            <span class="lg-tag">Panel Administrasi</span>
        </div>
        <div class="lg-brand-body">
            <p class="lg-eyebrow lg-rise"><span class="lg-hazard" aria-hidden="true"></span>Keselamatan &amp; Kesehatan Kerja</p>
            <h1 class="lg-rise"><span>Pelatihan K3,</span> dikelola dengan presisi.</h1>
            <p class="lg-lead lg-rise">Atur jadwal, peserta, sertifikat, dan konten situs HSEO dengan rapi dan terpusat.</p>
            <ol class="lg-index lg-rise" aria-label="Yang dapat dikelola">
                <li><b>01</b> Jadwal pelatihan</li>
                <li><b>02</b> Peserta</li>
                <li><b>03</b> Sertifikat</li>
                <li><b>04</b> Konten situs</li>
            </ol>
        </div>
        <p class="lg-brand-foot">&copy; <?= date('Y') ?> <?= html_escape($nama) ?></p>
    </aside>

    <section class="lg-panel">
        <div class="lg-card lg-rise">
            <a class="lg-back" href="<?= base_url() ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke situs</a>
            <p class="lg-kicker"><i class="fas fa-lock" aria-hidden="true"></i> Akses terbatas</p>
            <h2>Masuk ke akun Anda</h2>
            <p class="lg-sub">Gunakan akun admin untuk melanjutkan.</p>

            <?php if ($verr) : ?>
            <div class="lg-alert" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><div><?= $verr ?></div></div>
            <?php endif; ?>

            <form id="lg-form" action="<?= base_url('Auth') ?>" method="post" autocomplete="on" novalidate>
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
                    <div class="lg-label-row">
                        <label for="password">Password</label>
                        <a href="<?= base_url('Auth/ForgotPassword') ?>">Lupa password?</a>
                    </div>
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
                <button type="submit" class="lg-btn" id="lg-submit">
                    <span class="lg-btn-text">Masuk</span>
                    <i class="fas fa-arrow-right lg-arrow" aria-hidden="true"></i>
                    <span class="lg-spin" aria-hidden="true"></span>
                </button>
            </form>
        </div>
    </section>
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
