<?php /** Daftar materi/sertifikat. Param: $files, $kosong, $jenis_unduh (materi|sertifikat), $icon. */ ?>
<div class="card">
    <div class="card-body">
        <?php if (!$files) : ?><p class="text-muted mb-0"><?= html_escape($kosong) ?></p><?php else : ?>
        <div class="table-responsive"><table class="table table-nowrap mb-0">
            <thead class="thead-light"><tr><th>Judul</th><th>Pelatihan</th><th>Tanggal</th><th class="text-end">Aksi</th></tr></thead>
            <tbody><?php foreach ($files as $f) : ?><tr>
                <td><i class="ti <?= $icon ?> me-1 text-primary"></i><?= html_escape($f['judul']) ?></td>
                <td><?= html_escape($f['judul_training']) ?></td>
                <td><?= tgl_pendek(substr($f['created_at'], 0, 10)) ?></td>
                <td class="text-end"><a class="btn btn-sm btn-primary" href="<?= base_url('akun/unduh/' . $jenis_unduh . '-' . $f['id_file']) ?>"><i class="ti ti-download"></i> Unduh</a></td>
            </tr><?php endforeach; ?></tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div>
