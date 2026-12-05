<?php
$perJenis = [];
foreach ($berkas as $b) {
    $perJenis[$b['jenis']][] = $b;
}
$fmt = function ($tipe) {
    return strtoupper(implode('/', array_diff(explode('|', $tipe), ['jpeg'])));
};
?>
<div class="card mb-4"><div class="card-body">
    <h5 class="mb-1">Unggah Berkas Persyaratan</h5>
    <p class="text-muted mb-0">Unggah setiap berkas pada kartunya masing-masing. Perhatikan format dan ukuran maksimal tiap jenis berkas. Berkas hanya dapat dilihat oleh Anda dan admin Cakra Training Center.</p>
</div></div>

<div class="row">
<?php foreach ($jenis as $k => $label) : $a = $aturan[$k]; $files = $perJenis[$k] ?? []; $mb = $a['maks'] / 1024; ?>
    <div class="col-md-6 col-xl-4 d-flex">
        <div class="card flex-fill">
            <div class="card-header d-flex align-items-center gap-2">
                <span class="avatar avatar-md rounded bg-soft-primary text-primary"><i class="ti <?= $a['icon'] ?> fs-20"></i></span>
                <div class="flex-fill">
                    <h6 class="mb-0"><?= html_escape($label) ?></h6>
                    <small class="text-muted"><?= $fmt($a['tipe']) ?> · maks. <?= $mb ?> MB</small>
                </div>
                <?php if ($files) : ?><span class="badge badge-soft-success"><i class="ti ti-check"></i> Terunggah</span><?php else : ?><span class="badge badge-soft-warning">Belum</span><?php endif; ?>
            </div>
            <div class="card-body d-flex flex-column">
                <p class="text-muted small mb-3"><?= html_escape($a['ket']) ?></p>
                <?php if ($files) : ?>
                <ul class="list-unstyled mb-3">
                    <?php foreach ($files as $b) : ?>
                    <li class="d-flex align-items-center justify-content-between gap-2 border rounded p-2 mb-2">
                        <a class="text-truncate" href="<?= base_url('akun/unduh/berkas-' . $b['id_berkas']) ?>" title="<?= html_escape($b['nama_asli']) ?>"><i class="ti ti-download me-1"></i><?= html_escape($b['nama_asli']) ?></a>
                        <span class="d-flex align-items-center gap-2 flex-shrink-0">
                            <small class="text-muted"><?= tgl_pendek(substr($b['created_at'], 0, 10)) ?></small>
                            <form method="post" action="<?= base_url('akun/hapus/' . $b['id_berkas']) ?>" onsubmit="return confirm('Hapus berkas ini?')"><input type="hidden" name="_t" value="<?= html_escape($csrf) ?>"><button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Hapus"><i class="ti ti-trash"></i></button></form>
                        </span>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
                <form method="post" enctype="multipart/form-data" action="<?= base_url('akun/upload') ?>" class="mt-auto berkas-form">
                    <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
                    <input type="hidden" name="jenis" value="<?= $k ?>">
                    <?php if ($lunas) : ?>
                    <select class="form-select form-select-sm mb-2" name="id_pendaftaran" aria-label="Untuk pelatihan"><option value="">Untuk semua pelatihan</option><?php foreach ($lunas as $r) : ?><option value="<?= (int) $r['id_pendaftaran'] ?>"><?= html_escape($r['judul_training']) ?></option><?php endforeach; ?></select>
                    <?php endif; ?>
                    <input class="form-control form-control-sm mb-1" type="file" name="berkas" required data-maks="<?= (int) $a['maks'] * 1024 ?>" data-label="<?= html_escape($label) ?>" accept="<?= '.' . str_replace('|', ',.', $a['tipe']) ?>">
                    <div class="invalid-feedback">Ukuran <?= html_escape($label) ?> maksimal <?= $mb ?> MB.</div>
                    <button class="btn btn-primary btn-sm w-100 mt-2" type="submit"><i class="ti ti-upload me-1"></i><?= $files ? 'Unggah Lagi' : 'Unggah' ?></button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
<script>
document.querySelectorAll('.berkas-form').forEach(function (f) {
    var inp = f.querySelector('input[type=file]');
    var cek = function () {
        var besar = inp.files[0] && inp.files[0].size > +inp.dataset.maks;
        inp.classList.toggle('is-invalid', !!besar);
        return !besar;
    };
    inp.addEventListener('change', cek);
    f.addEventListener('submit', function (e) { if (!cek()) { e.preventDefault(); } });
});
</script>
