<div class="card">
    <div class="card-header border-bottom"><h5 class="card-title mb-0">Data Pelatihan</h5></div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <th></th>
                    <th>Pelatihan</th>
                    <th>Kategori</th>
                    <th>Sertifikasi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : $h = harga_training($r); ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><img class="thumb-sm" src="<?= img_training($r['gambar']) ?>" alt=""></td>
                        <td><div class="fw-semibold"><?= html_escape($r['judul_training']) ?></div><div class="text-muted fs-12"><?= html_escape($r['slug_training']) ?></div></td>
                        <td><?= html_escape($r['nama_kategori']) ?></td>
                        <td><?= html_escape($r['sertifikasi']) ?></td>
                        <td><?= $h ? rupiah($h['aktif']) . ($h['earlybird'] ? ' <span class="badge badge-soft-warning">EB</span>' : '') : '<span class="text-muted">-</span>' ?></td>
                        <td><?= badge_aktif($r['aktif']) ?><?= $r['unggulan'] ? ' <span class="badge badge-soft-orange">Unggulan</span>' : '' ?></td>
                        <td class="text-center"><?= aksi_ubah_hapus(
                            base_url('Admin/Training/form/' . $r['id_training']),
                            base_url('Admin/Training/delete/' . $r['id_training']),
                            [['Batch', base_url('Admin/Jadwal?training=' . $r['id_training']), 'ti-calendar-event']]
                        ) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
