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
    <title>Reset Password - <?= html_escape($nama) ?></title>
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
            <p class="v2-eyebrow">Pemulihan Akun</p>
            <h1>Akses aman,<br>kembali dalam <em>menit.</em></h1>
            <p class="v2-lead">Kami kirimkan tautan aman ke email akun Anda untuk membuat password baru.</p>
            <ol class="v2-steps" aria-label="Langkah reset password">
                <li><b>1</b> Isi username, email, atau NIK</li>
                <li><b>2</b> Buka email dari kami</li>
                <li><b>3</b> Klik tautan reset (30 menit)</li>
                <li><b>4</b> Buat password baru</li>
            </ol>
        </div>
        <div class="v2-brand-foot" style="margin-top:auto"><span>Pelatihan K3, dikelola dengan presisi.</span><span aria-hidden="true">K3 / CTC</span></div>
    </aside>

    <section class="v2-panel">
        <div class="v2-top">
            <span>Reset Password</span>
            <a href="<?= base_url('Auth') ?>"><i class="fas fa-arrow-left" aria-hidden="true"></i> Kembali ke login</a>
        </div>
        <div class="v2-form">
            <div class="v2-mlogo">
                <?php if ($logo) : ?><img src="<?= $logo ?>" alt="<?= html_escape($nama) ?>">
                <?php else : ?><span><i class="fas fa-shield-alt" aria-hidden="true"></i> <?= html_escape($nama) ?></span><?php endif; ?>
            </div>
            <div class="v2-icon" aria-hidden="true"><i class="fas fa-key"></i></div>
            <p class="v2-kicker">Pemulihan akun</p>
            <h2>Lupa password?</h2>
            <p class="v2-sub">Masukkan username, email, atau NIK akun Anda. Jika terdaftar, kami kirim tautan reset ke email akun.</p>

            <?php if (empty($aktif)) : ?>
            <div class="lg-alert" role="alert"><i class="fas fa-exclamation-circle" aria-hidden="true"></i><div><span>Fitur reset password belum dikonfigurasi. Hubungi administrator.</span></div></div>
            <?php else : ?>
            <form id="lg-form" action="<?= base_url('Auth/ForgotPassword') ?>" method="post" autocomplete="off" novalidate>
                <input type="hidden" name="hx_csrf" value="<?= html_escape($csrf) ?>">
                <div class="lg-field">
                    <label for="identitas">Username, email, atau NIK</label>
                    <div class="lg-in">
                        <i class="fas fa-user lg-ico" aria-hidden="true"></i>
                        <input type="text" id="identitas" name="identitas" maxlength="150"
                               autocomplete="username" autocapitalize="none" spellcheck="false" required autofocus
                               aria-describedby="identitas-err identitas-hint" placeholder="Contoh: admin@perusahaan.com">
                    </div>
                    <p class="lg-err" id="identitas-err" hidden></p>
                </div>
                <p class="lg-note" id="identitas-hint"><i class="fas fa-info-circle" aria-hidden="true"></i> Tautan berlaku 30 menit dan hanya bisa dipakai sekali. Akun tanpa email terdaftar perlu direset oleh administrator.</p>
                <button type="submit" class="lg-btn" id="lg-submit">
                    <span class="lg-btn-text">Kirim tautan reset</span>
                    <i class="fas fa-paper-plane lg-arrow" aria-hidden="true"></i>
                    <span class="lg-spin" aria-hidden="true"></span>
                </button>
            </form>
            <?php endif; ?>
            <p class="v2-note">Ingat password? <a href="<?= base_url('Auth') ?>" style="font-weight:600;color:#0b6b3a">Masuk</a></p>
        </div>
        <div class="v2-foot"><span>&copy; <?= date('Y') ?> <?= html_escape($nama) ?></span><span>Panel Administrasi</span></div>
    </section>
  </div>
</main>
<script>window.HX_RULES = [{ id: 'identitas', check: function (v) { return v.trim() ? '' : 'Username, email, atau NIK wajib diisi.'; } }];</script>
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
