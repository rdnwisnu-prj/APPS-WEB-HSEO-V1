<section class="hx-section alt">
    <div class="hx-container" style="max-width:520px">
        <form class="hx-form" method="post" action="<?= base_url('akun/reset') ?>">
            <h3>Atur Password Baru</h3>
            <?php if ($error) : ?><div class="hx-alert bad" role="alert"><?= html_escape($error) ?></div><?php endif; ?>
            <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
            <input type="hidden" name="t" value="<?= html_escape($token) ?>">
            <div class="hx-field"><label for="baru">Password baru (min. 8, huruf + angka)</label><input class="hx-input" id="baru" type="password" name="baru" minlength="8" maxlength="200" required autocomplete="new-password"></div>
            <div class="hx-field"><label for="ulang">Ulangi password baru</label><input class="hx-input" id="ulang" type="password" name="ulang" minlength="8" maxlength="200" required autocomplete="new-password"></div>
            <button class="hx-btn primary block" type="submit">Simpan Password</button>
            <p style="margin-top:12px;font-size:.85rem;color:var(--muted)">Setelah disimpan, semua sesi & "Ingat saya" di perangkat lain otomatis keluar.</p>
        </form>
    </div>
</section>
