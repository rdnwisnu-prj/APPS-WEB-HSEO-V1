<section class="hx-section alt">
    <div class="hx-container" style="max-width:520px">
        <form class="hx-form" method="post" action="<?= base_url('akun/masuk') ?>" autocomplete="on">
            <h3>Masuk Portal Peserta</h3>
            <p style="color:var(--muted)">Khusus peserta terdaftar. Akun dikirim ke email Anda setelah pembayaran
                pelatihan dinyatakan lunas.</p>
            <?php if (!empty($flash)) : ?><div class="hx-alert ok"><?= html_escape($flash) ?></div><?php endif; ?>
            <?php if ($error) : ?><div class="hx-alert bad" role="alert"><?= html_escape($error) ?></div><?php endif; ?>
            <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
            <div style="position:absolute;left:-9999px" aria-hidden="true"><label>Website<input type="text"
                        name="website" tabindex="-1" autocomplete="off"></label></div>
            <div class="hx-field">
                <label for="email">Email</label>
                <input class="hx-input" id="email" type="email" name="email" value="<?= html_escape($email) ?>"
                    maxlength="190" required autocomplete="username" placeholder="Input Email">
            </div>
            <div class="hx-field">
                <label for="password">Password</label>
                <input class="hx-input" id="password" type="password" name="password" maxlength="200" required
                    autocomplete="current-password" placeholder="Input Password">
            </div>
            <?php if (!empty($bisaIngat)) : ?>
            <div class="hx-field"
                style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap">
                <label style="display:flex;align-items:center;gap:8px;font-weight:400;margin:0"><input type="checkbox"
                        name="ingat" value="1"> Ingat saya</label>
                <a href="<?= base_url('akun/lupa') ?>">Lupa password?</a>
            </div>
            <?php endif; ?>
            <button class="hx-btn primary block" type="submit">Masuk</button>
            <p style="margin-top:16px;font-size:.95rem">Belum punya akun? <a href="<?= base_url('daftar') ?>">Daftar
                    pelatihan</a>.<?php if (empty($bisaIngat)) : ?> Lupa password? Hubungi marketing via
                WhatsApp.<?php endif; ?></p>
            <p style="margin-top:8px;font-size:.85rem;color:var(--muted)">Jangan centang "Ingat saya" di komputer
                umum/bersama.</p>
        </form>
    </div>
</section>