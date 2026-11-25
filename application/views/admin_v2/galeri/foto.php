<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= base_url('Admin/Foto/store/' . $galeri['id']) ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
            <div class="col-md-8">
                <label class="form-label" for="f_foto">Tambah foto (bisa pilih banyak)</label>
                <input class="form-control" id="f_foto" type="file" name="foto[]" accept=".jpg,.jpeg,.png,.webp" multiple required>
                <small class="form-text text-muted">JPG/PNG/WebP, maks 2 MB per foto.</small>
            </div>
            <div class="col-md-4"><button class="btn btn-primary" type="submit"><i class="ti ti-upload"></i> Unggah</button></div>
        </form>
    </div>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= base_url('Admin/Foto/video/' . $galeri['id']) ?>" class="row g-2 align-items-end">
            <div class="col-md-8"><label class="form-label" for="f_video">Tambah video (link YouTube / Vimeo)</label>
                <input class="form-control" id="f_video" type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required></div>
            <div class="col-md-4"><button class="btn btn-outline-primary" type="submit"><i class="ti ti-video"></i> Tambah Video</button></div>
        </form>
    </div>
</div>
<div class="row g-3">
    <?php foreach ($fotos as $f) : ?>
        <div class="col-6 col-md-3">
            <div class="card h-100">
                <?php if (($f['tipe'] ?? 'foto') === 'video') : ?><div class="d-grid place-items-center bg-dark text-white text-center" style="height:160px;display:grid;place-items:center"><div><i class="ti ti-player-play" style="font-size:2.5rem"></i><div class="small px-2" style="word-break:break-all"><?= html_escape($f['video_url']) ?></div></div></div>
                <?php else : ?><img src="<?= base_url('uploads/img/galeri/foto/' . $f['foto']) ?>" class="card-img-top" alt="" style="height:160px;object-fit:cover"><?php endif; ?>
                <div class="card-body p-2 text-center">
                    <a class="btn btn-sm btn-outline-danger btn-destroy" href="<?= base_url('Admin/Foto/delete/' . $galeri['id'] . '/' . $f['id_foto']) ?>">Hapus</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$fotos) : ?><div class="col-12 text-muted">Belum ada foto.</div><?php endif; ?>
</div>
