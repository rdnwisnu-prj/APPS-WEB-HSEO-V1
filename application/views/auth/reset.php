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
    <title>Atur Password Baru - <?= html_escape($nama) ?></title>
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
            <h1 class="lg-rise"><span>Akses aman,</span> kembali dalam hitungan menit.</h1>
            <p class="lg-lead lg-rise">Kami kirimkan tautan aman ke email akun Anda untuk membuat password baru.</p>
            <ol class="lg-index lg-rise" aria-label="Langkah reset password">
                <li><b>01</b> Isi username / email</li>
                <li><b>02</b> Buka email Anda</li>
                <li><b>03</b> Klik tautan reset</li>
                <li><b>04</b> Buat password baru</li>
            </ol>
        </div>
        <p class="lg-brand-foot">&copy; <?= date('Y') ?> <?= html_escape($nama) ?></p>
    </aside>

    <section class="lg-panel">
        <div class="lg-card lg-rise">
            <a class="lg-back" href="<?= base_url('Auth') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke login</a>
            <p class="lg-kicker"><i class="fas fa-shield-alt" aria-hidden="true"></i> Tautan terverifikasi</p>
            <h2>Atur password baru</h2>
            <p class="lg-sub">Untuk akun <b><?= html_escape($akun['username']) ?></b>. Gunakan minimal 8 karakter berisi huruf dan angka.</p>

            <?php if (!empty($errors)) : ?>
            <div class="lg-alert" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><div><?php foreach ($errors as $e) : ?><span><?= html_escape($e) ?></span><?php endforeach; ?></div></div>
            <?php endif; ?>

            <form id="lg-form" action="<?= base_url('Auth/ResetPassword') ?>" method="post" autocomplete="off" novalidate>
                <input type="hidden" name="hx_csrf" value="<?= html_escape($csrf) ?>">
                <input type="hidden" name="t" value="<?= html_escape($token) ?>">
                <input type="text" name="username" value="<?= html_escape($akun['username']) ?>" autocomplete="username" hidden>
                <div class="lg-field">
                    <label for="password">Password baru</label>
                    <div class="lg-in lg-pw">
                        <i class="fas fa-key lg-ico" aria-hidden="true"></i>
                        <input type="password" id="password" name="password" autocomplete="new-password" required minlength="8" autofocus
                               aria-describedby="password-err" placeholder="Minimal 8 karakter">
                        <button type="button" data-toggle-pw aria-label="Tampilkan password" aria-pressed="false" aria-controls="password"><i class="fas fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <p class="lg-err" id="password-err" hidden></p>
                </div>
                <div class="lg-field">
                    <label for="password_confirm">Ulangi password baru</label>
                    <div class="lg-in lg-pw">
                        <i class="fas fa-check-double lg-ico" aria-hidden="true"></i>
                        <input type="password" id="password_confirm" name="password_confirm" autocomplete="new-password" required
                               aria-describedby="password_confirm-err" placeholder="Ketik ulang password">
                        <button type="button" data-toggle-pw aria-label="Tampilkan password" aria-pressed="false" aria-controls="password_confirm"><i class="fas fa-eye" aria-hidden="true"></i></button>
                    </div>
                    <p class="lg-err" id="password_confirm-err" hidden></p>
                </div>
                <button type="submit" class="lg-btn" id="lg-submit">
                    <span class="lg-btn-text">Simpan password</span>
                    <i class="fas fa-arrow-right lg-arrow" aria-hidden="true"></i>
                    <span class="lg-spin" aria-hidden="true"></span>
                </button>
            </form>
        </div>
    </section>
</main>
<script>window.HX_RULES = [
    { id: 'password', check: function (v) { return v.length < 8 || !/[A-Za-z]/.test(v) || !/\d/.test(v) ? 'Minimal 8 karakter, berisi huruf dan angka.' : ''; } },
    { id: 'password_confirm', check: function (v) { return !v ? 'Ulangi password baru.' : (v !== document.getElementById('password').value ? 'Konfirmasi password tidak sama.' : ''); } }
];</script>
<script src="<?= base_url('assets/libs/sweetalert2/sweetalert2.min.js') ?>"></script>
<script>
(function () {
    function toast(type, msg) {
        if (typeof Swal === 'undefined' || !msg) return;
        Swal.fire({ toast: true, position: 'top-end', icon: type, title: msg, showConfirmButton: false, timer: 4000, timerProgressBar: true });
    }
    ['lg-flash', 'lg-error'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) toast(el.dataset.type, el.dataset.msg);
    });
    [].forEach.call(document.querySelectorAll('[data-toggle-pw]'), function (tg) {
        var pw = document.getElementById(tg.getAttribute('aria-controls'));
        tg.addEventListener('click', function () {
            var show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            tg.setAttribute('aria-pressed', show ? 'true' : 'false');
            tg.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Tampilkan password');
            tg.firstElementChild.className = show ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    });

    var form = document.getElementById('lg-form');
    if (!form) return;
    var btn = document.getElementById('lg-submit'), label = btn.querySelector('.lg-btn-text').textContent, busy = false;
    function setErr(input, msg) {
        var err = document.getElementById(input.id + '-err');
        input.setAttribute('aria-invalid', msg ? 'true' : 'false');
        err.textContent = msg || '';
        err.hidden = !msg;
        return !msg;
    }
    var rules = window.HX_RULES || [];
    rules.forEach(function (r) {
        var el = document.getElementById(r.id);
        el.addEventListener('input', function () { if (el.getAttribute('aria-invalid') === 'true') setErr(el, r.check(el.value)); });
    });
    form.addEventListener('submit', function (e) {
        if (busy) { e.preventDefault(); return; }
        var first = null;
        rules.forEach(function (r) { var el = document.getElementById(r.id); if (!setErr(el, r.check(el.value)) && !first) first = el; });
        if (first) { e.preventDefault(); first.focus(); return; }
        busy = true;
        btn.classList.add('is-loading');
        btn.setAttribute('aria-disabled', 'true');
        btn.querySelector('.lg-btn-text').textContent = 'Memproses…';
        setTimeout(function () { btn.disabled = true; }, 0);
    });
    window.addEventListener('pageshow', function (e) {
        if (e.persisted) { busy = false; btn.disabled = false; btn.classList.remove('is-loading'); btn.removeAttribute('aria-disabled'); btn.querySelector('.lg-btn-text').textContent = label; }
    });
})();
</script>
</body>
</html>
