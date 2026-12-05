<div class="row"><div class="col-lg-6">
<div class="card">
    <div class="card-body">
        <form method="post" action="<?= base_url('akun/password') ?>">
            <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
            <?php if (!empty($me['wajib_ganti_pw'])) : ?><div class="alert alert-warning">Demi keamanan, ganti password sementara Anda terlebih dahulu.</div><?php endif; ?>
            <?php if ($error) : ?><div class="alert alert-danger"><?= html_escape($error) ?></div><?php endif; ?>
            <div class="mb-3"><label class="form-label">Password saat ini</label><input class="form-control" type="password" name="lama" required autocomplete="current-password"></div>
            <div class="mb-3"><label class="form-label">Password baru (min. 8, huruf + angka)</label><input class="form-control" type="password" name="baru" required autocomplete="new-password"></div>
            <div class="mb-3"><label class="form-label">Ulangi password baru</label><input class="form-control" type="password" name="ulang" required autocomplete="new-password"></div>
            <button class="btn btn-primary" type="submit"><i class="ti ti-device-floppy me-1"></i>Simpan</button>
        </form>
    </div>
</div>
</div></div>
