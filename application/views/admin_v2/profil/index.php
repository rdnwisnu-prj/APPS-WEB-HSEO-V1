<?php
$ok = $this->session->flashdata('success');
$err = $errors ?: $this->session->flashdata('error');
$v = function ($k) use ($me) {
    $p = $this->input->post($k);
    return html_escape($p !== null ? $p : ($me[$k] ?? ''));
};
$fotoUrl = null;
if (!empty($me['foto']) && $me['foto'] !== 'default.png') {
    foreach (['user', 'admin'] as $dir) {
        if (is_file(FCPATH . 'uploads/img/' . $dir . '/' . $me['foto'])) {
            $fotoUrl = base_url('uploads/img/' . $dir . '/' . rawurlencode($me['foto']));
            break;
        }
    }
}
$pass = function ($name, $label, $req = false) {
    return '<label for="' . $name . '" class="form-label">' . $label . ($req ? ' <span class="text-danger">*</span>' : '') . '</label>'
        . '<div class="input-group input-group-flat pass-group">'
        . '<input type="password" id="' . $name . '" name="' . $name . '" class="form-control pass-input" autocomplete="' . ($name === 'password_lama' ? 'current-password' : 'new-password') . '">'
        . '<span class="input-group-text toggle-password"><i class="ti ti-eye-off"></i></span></div>';
};
?>
    <?php if ($ok): ?><div class="flash-success d-none" data-flashdata="<?= html_escape($ok) ?>"></div><?php endif; ?>

    <div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
        <div>
            <h4 class="mb-1">Pengaturan Profil</h4>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 p-0">
                    <li class="breadcrumb-item"><a href="<?= base_url('Admin/Panel') ?>">Admin</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Pengaturan Profil</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="fw-bold mb-3">Profil</h5>
            <?php if ($err): ?>
            <div class="alert alert-danger"><?= strip_tags($err, '<p><br>') ?></div>
            <?php endif; ?>

            <form action="<?= base_url('Admin/Profil/save') ?>" method="post" enctype="multipart/form-data" autocomplete="off">
                <input type="hidden" name="hx_csrf" value="<?= html_escape($csrf) ?>">

                <div class="border-top pt-3 mb-3">
                    <h6 class="fw-bold mb-1">Informasi Akun</h6>
                    <p class="text-muted fs-13 mb-3">Lengkapi informasi di bawah ini</p>

                    <div class="d-flex align-items-center gap-3 mb-3 flex-wrap">
                        <div class="border rounded d-flex align-items-center justify-content-center overflow-hidden" style="width:80px;height:80px">
                            <?php if ($fotoUrl): ?>
                            <img id="profilPreview" src="<?= $fotoUrl ?>" alt="Foto profil" class="w-100 h-100 object-fit-cover">
                            <?php else: ?>
                            <img id="profilPreview" src="" alt="Foto profil" class="w-100 h-100 object-fit-cover d-none">
                            <i id="profilPlaceholder" class="ti ti-photo fs-24 text-muted"></i>
                            <?php endif; ?>
                        </div>
                        <div>
                            <label class="btn btn-primary btn-sm mb-1" for="foto"><i class="ti ti-file-upload me-1"></i>Upload Foto</label>
                            <input type="file" id="foto" name="foto" accept=".jpg,.jpeg,.png,.webp" class="d-none">
                            <p class="text-muted fs-13 mb-0">JPG, PNG atau WEBP. Maks. 800KB</p>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="nama" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" id="nama" name="nama" class="form-control" maxlength="255" required value="<?= $v('nama') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <input type="text" id="username" name="username" class="form-control" maxlength="50" required autocomplete="username" value="<?= $v('username') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nik" class="form-label">NIK / ID Pegawai</label>
                            <input type="text" id="nik" class="form-control" value="<?= html_escape($me['nik']) ?>" readonly disabled>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="posisi" class="form-label">Posisi</label>
                            <input type="text" id="posisi" name="posisi" class="form-control" maxlength="255" value="<?= $v('posisi') ?>">
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            <input type="text" id="jabatan" name="jabatan" class="form-control" maxlength="255" value="<?= $v('jabatan') ?>">
                        </div>
                    </div>
                </div>

                <div class="border-top pt-3 mb-3">
                    <h6 class="fw-bold mb-1">Keamanan</h6>
                    <p class="text-muted fs-13 mb-3">Kosongkan password baru bila tidak ingin mengganti. Password saat ini wajib diisi bila mengubah username atau password.</p>
                    <div class="row">
                        <div class="col-md-4 mb-3"><?= $pass('password_lama', 'Password Saat Ini') ?></div>
                        <div class="col-md-4 mb-3"><?= $pass('password_baru', 'Password Baru') ?></div>
                        <div class="col-md-4 mb-3"><?= $pass('password_konfirmasi', 'Konfirmasi Password Baru') ?></div>
                    </div>
                </div>

                <div class="border-top pt-3 d-flex justify-content-end gap-2">
                    <a href="<?= base_url('Admin/Panel') ?>" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    document.getElementById('foto').addEventListener('change', function () {
        var f = this.files && this.files[0];
        if (!f) return;
        var img = document.getElementById('profilPreview'), ph = document.getElementById('profilPlaceholder');
        img.src = URL.createObjectURL(f);
        img.classList.remove('d-none');
        if (ph) ph.classList.add('d-none');
    });
    </script>
