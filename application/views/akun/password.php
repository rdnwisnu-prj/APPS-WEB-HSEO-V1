<section class="hx-section alt">
    <div class="hx-container" style="max-width:520px">
        <form class="hx-form" method="post" action="<?= base_url('akun/password') ?>">
            <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
            <h3>Ganti Password</h3>
            <?php if (!empty($me['wajib_ganti_pw'])) : ?><div class="hx-alert">Demi keamanan, ganti password sementara Anda terlebih dahulu.</div><?php endif; ?>
            <?php if ($error) : ?><div class="hx-alert bad"><?= html_escape($error) ?></div><?php endif; ?>
            <div class="hx-field"><label>Password saat ini</label><input class="hx-input" type="password" name="lama" required autocomplete="current-password"></div>
            <div class="hx-field"><label>Password baru (min. 8, huruf + angka)</label><input class="hx-input" type="password" name="baru" required autocomplete="new-password"></div>
            <div class="hx-field"><label>Ulangi password baru</label><input class="hx-input" type="password" name="ulang" required autocomplete="new-password"></div>
            <button class="hx-btn primary block" type="submit">Simpan</button>
        </form>
    </div>
</section>
