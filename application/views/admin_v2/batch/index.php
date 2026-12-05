<div class="row">
    <div class="col-lg-5">
        <form class="card" method="post" enctype="multipart/form-data" action="<?= base_url('Admin/Batch/upload/' . $j['id_jadwal']) ?>">
            <div class="card-header"><h5 class="card-title mb-0">Unggah file</h5></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-12 text-muted"><?= html_escape($j['judul_training']) ?> · <?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></div>
                <?= f_select('tipe', 'Jenis', ['materi' => 'Materi (semua peserta lunas)', 'sertifikat' => 'Sertifikat (satu peserta)'], [], ['default' => 'materi']) ?>
                <?php $po = []; foreach ($peserta as $p) { $po[$p['id_pendaftaran']] = $p['nama'] . ' (' . $p['kode_reg'] . ')'; } ?>
                <?= f_select('id_pendaftaran', 'Peserta (khusus sertifikat)', $po, [], ['empty' => '— pilih —']) ?>
                <?= f_input('judul', 'Judul / keterangan') ?>
                <div class="col-12"><label class="form-label">File (maks. 20 MB)</label><input class="form-control" type="file" name="berkas" required></div>
            </div></div>
            <div class="card-footer"><button class="btn btn-primary" type="submit">Unggah</button> <a class="btn btn-light" href="<?= base_url('Admin/Jadwal') ?>">Kembali</a></div>
        </form>
    </div>
    <div class="col-lg-7">
        <div class="card"><div class="card-header"><h5 class="card-title mb-0">File batch ini</h5></div>
            <div class="card-body">
                <?php if (!$files) : ?><div class="text-center py-5"><span class="avatar avatar-xl rounded-circle bg-light text-dark mb-2"><i class="ti ti-database-off fs-24"></i></span><p class="text-muted mb-0">Belum ada file.</p></div><?php else : ?>
                <div class="table-responsive"><table class="table table-nowrap no-dt"><thead class="thead-light"><tr><th>Jenis</th><th>Judul</th><th>Untuk</th><th></th></tr></thead><tbody>
                    <?php $nm = array_column($peserta, 'nama', 'id_pendaftaran'); foreach ($files as $f) : ?><tr>
                        <td><span class="badge badge-soft-<?= $f['tipe'] === 'materi' ? 'info' : 'success' ?>"><?= $f['tipe'] ?></span></td><td><?= html_escape($f['judul']) ?></td>
                        <td><?= $f['id_pendaftaran'] ? html_escape($nm[$f['id_pendaftaran']] ?? '#' . $f['id_pendaftaran']) : 'Semua peserta lunas' ?></td>
                        <td><form method="post" action="<?= base_url('Admin/Batch/hapus/' . $f['id_file']) ?>" onsubmit="return confirm('Hapus file ini?')"><button class="btn btn-sm btn-outline-danger" type="submit"><i class="ti ti-trash"></i></button></form></td></tr><?php endforeach; ?></tbody></table></div><?php endif; ?>
            </div></div>
    </div>
</div>
