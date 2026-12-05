<section class="hx-section alt">
    <div class="hx-container" style="max-width:520px">
        <form class="hx-form" method="post" action="<?= base_url('akun/lupa') ?>">
            <h3>Lupa Password</h3>
            <p style="color:var(--muted)">Masukkan email yang terdaftar sebagai peserta. Kami akan mengirim tautan untuk mengatur password baru (berlaku 30 menit, sekali pakai).</p>
            <?php if (!empty($info)) : ?><div class="hx-alert ok"><?= html_escape($info) ?></div><?php endif; ?>
            <?php if (!empty($error)) : ?><div class="hx-alert bad" role="alert"><?= html_escape($error) ?></div><?php endif; ?>
            <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
            <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="hx-field"><label for="email">Email</label><input class="hx-input" id="email" type="email" name="email" maxlength="190" required autocomplete="email"></div>
            <button class="hx-btn primary block" type="submit">Kirim Tautan Reset</button>
            <p style="margin-top:16px;font-size:.95rem"><a href="<?= base_url('akun/masuk') ?>">&larr; Kembali ke halaman masuk</a>. Tidak menerima email? Hubungi marketing via WhatsApp.</p>
        </form>
    </div>
</section>
