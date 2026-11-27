<?php $base = 'Admin/Dokumentasi/'; $gid = (int) $galeri['id']; ?>
<div class="card mb-3">
    <div class="card-body d-flex flex-wrap gap-3 align-items-center">
        <?php if (!empty($galeri['banner_galeri'])) : ?>
            <img src="<?= base_url('uploads/img/galeri/banner/' . rawurlencode($galeri['banner_galeri'])) ?>" alt="" style="width:120px;height:80px;object-fit:cover;border-radius:8px">
        <?php endif; ?>
        <div class="flex-grow-1">
            <h5 class="mb-1"><?= html_escape($galeri['nama_galeri']) ?></h5>
            <div class="text-muted small"><i class="ti ti-calendar"></i> <?= html_escape(tgl_pendek($galeri['tgl_galeri'])) ?> · <i class="ti ti-photo"></i> <?= count($fotos) ?> foto/video</div>
        </div>
        <a class="btn btn-outline-primary" href="<?= base_url($base . 'form/' . $gid) ?>"><i class="ti ti-pencil"></i> Ubah Data</a>
    </div>
</div>
<div class="card mb-3">
    <div class="card-body">
        <form method="post" action="<?= base_url($base . 'fotoStore/' . $gid) ?>" enctype="multipart/form-data" class="row g-2 align-items-end">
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
        <form method="post" action="<?= base_url($base . 'fotoVideo/' . $gid) ?>" class="row g-2 align-items-end">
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
                <?php if (($f['tipe'] ?? 'foto') === 'video') : ?><div class="bg-dark text-white text-center" style="height:160px;display:grid;place-items:center"><div><i class="ti ti-player-play" style="font-size:2.5rem"></i><div class="small px-2" style="word-break:break-all"><?= html_escape($f['video_url']) ?></div></div></div>
                <?php else : $src = base_url('uploads/img/galeri/foto/' . rawurlencode($f['foto'])); ?><a href="<?= $src ?>" target="_blank" rel="noopener" title="Lihat foto"><img src="<?= $src ?>" class="card-img-top" alt="" style="height:160px;object-fit:cover"></a><?php endif; ?>
                <div class="card-body p-2 text-center">
                    <a class="btn btn-sm btn-outline-danger btn-destroy" href="<?= base_url($base . 'fotoDelete/' . $gid . '/' . (int) $f['id_foto']) ?>">Hapus</a>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    <?php if (!$fotos) : ?><div class="col-12 text-muted">Belum ada foto.</div><?php endif; ?>
</div>
