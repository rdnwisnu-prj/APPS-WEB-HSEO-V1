<section class="hx-section alt">
    <div class="hx-container" style="max-width:520px">
        <form class="hx-form" method="post" action="<?= base_url('akun/masuk') ?>">
            <h3>Masuk Portal Peserta</h3>
            <p style="color:var(--muted)">Akun dikirim ke email Anda setelah pembayaran pelatihan dinyatakan lunas.</p>
            <?php if ($error) : ?><div class="hx-alert bad"><?= html_escape($error) ?></div><?php endif; ?>
            <div class="hx-field"><label for="email">Email</label><input class="hx-input" id="email" type="email" name="email" required autocomplete="username"></div>
            <div class="hx-field"><label for="password">Password</label><input class="hx-input" id="password" type="password" name="password" required autocomplete="current-password"></div>
            <button class="hx-btn primary block" type="submit">Masuk</button>
            <p style="margin-top:16px;font-size:.95rem">Belum punya akun? <a href="<?= base_url('daftar') ?>">Daftar pelatihan</a>. Lupa password? Hubungi marketing via WhatsApp.</p>
        </form>
    </div>
</section>
