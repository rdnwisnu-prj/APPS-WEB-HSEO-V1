<div class="card">
    <div class="card-header border-bottom d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="card-title mb-0">Data Jadwal / Batch</h5>
        <form method="get" style="min-width:280px">
            <select class="form-select" name="training" onchange="this.form.submit()">
                <option value="">Semua pelatihan</option>
                <?php foreach ($trainings as $id => $t) : ?><option value="<?= $id ?>" <?= $filter == $id ? 'selected' : '' ?>><?= html_escape($t) ?></option><?php endforeach; ?>
            </select>
        </form>
    </div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <th>Batch</th><th>Pelatihan</th><th>Tanggal</th><th>Lokasi</th><th>Terisi</th><th>Status</th>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($r['kode_batch'] ?: '-') ?></td>
                        <td><?= html_escape($r['judul_training']) ?></td>
                        <td><?= rentang_tgl($r['tgl_mulai'], $r['tgl_selesai']) ?></td>
                        <td><?= html_escape($r['lokasi']) ?></td>
                        <td><?= (int) $r['terisi'] ?> / <?= kuota_batch($r) ?></td>
                        <td><?= badge_status($r['status']) ?></td>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/Jadwal/form/' . $r['id_jadwal']), base_url('Admin/Jadwal/delete/' . $r['id_jadwal']), [['Peserta', base_url('Admin/Pendaftar?jadwal=' . $r['id_jadwal']), 'ti-users'], ['Materi & Sertifikat', base_url('Admin/Batch/index/' . $r['id_jadwal']), 'ti-files'], ['Export Excel', base_url('Admin/Pendaftar/export?format=xlsx&status=lunas&jadwal=' . $r['id_jadwal']), 'ti-file-spreadsheet']]) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
