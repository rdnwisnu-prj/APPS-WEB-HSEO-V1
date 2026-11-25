<div class="card">
    <div class="card-header border-bottom">
        <form method="get"><div class="row g-2 align-items-center">
            <div class="col-md-12 col-lg-4">
                <select class="form-select" name="jadwal" onchange="this.form.submit()"><option value="">Semua batch</option>
                    <?php foreach ($jadwal_opsi as $id => $t) : ?><option value="<?= $id ?>" <?= $filter_jadwal == $id ? 'selected' : '' ?>><?= html_escape($t) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status" onchange="this.form.submit()"><option value="">Semua status</option>
                    <?php foreach ($count as $s => $n) : ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?> (<?= $n ?>)</option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4 col-lg-3">
                <select class="form-select" name="training" onchange="this.form.submit()"><option value="">Semua pelatihan</option>
                    <?php foreach ($trainings as $id => $t) : ?><option value="<?= $id ?>" <?= $filter_training == $id ? 'selected' : '' ?>><?= html_escape($t) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-5 col-lg-5">
                <div class="input-group"><input class="form-control" name="q" value="<?= html_escape($q) ?>" placeholder="Cari nama / email / perusahaan / kode"><button class="btn btn-primary" type="submit"><i class="ti ti-search"></i></button></div>
            </div>
        </div></form>
    </div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <th>Kode</th><th>Peserta</th><th>Pelatihan</th><th>Batch</th><th>Jml</th><th>Status</th><th>Daftar</th>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><a href="<?= base_url('Admin/Pendaftar/detail/' . $r['id_pendaftaran']) ?>"><?= html_escape($r['kode_reg']) ?></a></td>
                        <td><div class="fw-semibold"><?= html_escape($r['nama']) ?></div><div class="text-muted fs-12"><?= html_escape($r['perusahaan']) ?> · <?= html_escape($r['telp']) ?></div></td>
                        <td><?= html_escape($r['judul_training']) ?></td>
                        <td><?= $r['tgl_mulai'] ? tgl_pendek($r['tgl_mulai']) : '-' ?></td>
                        <td><?= (int) $r['jumlah_peserta'] ?></td>
                        <td><?= badge_status($r['status']) ?></td>
                        <td class="text-muted fs-12"><?= tgl_pendek(substr($r['created_at'], 0, 10)) ?></td>
                        <td class="text-center"><?= aksi_tabel([
                            ['Detail', base_url('Admin/Pendaftar/detail/' . $r['id_pendaftaran']), 'ti-eye'],
                            ['Hapus', base_url('Admin/Pendaftar/delete/' . $r['id_pendaftaran']), 'ti-trash', 'btn-destroy'],
                        ]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
