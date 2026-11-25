<div class="card">
    <div class="card-header border-bottom"><h5 class="card-title mb-0">Data Kategori Pelatihan</h5></div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <th>Urutan</th>
                    <th>Kategori</th>
                    <th>Pelatihan</th>
                    <th>Status</th>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= (int) $r['urutan'] ?></td>
                        <td><div class="fw-semibold"><?= html_escape($r['nama_kategori']) ?></div><div class="text-muted fs-12"><?= html_escape($r['deskripsi_kategori']) ?></div></td>
                        <td><?= (int) $r['jml'] ?></td>
                        <td><?= badge_aktif($r['aktif']) ?></td>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/TrainingKategori/form/' . $r['id_kategori']), base_url('Admin/TrainingKategori/delete/' . $r['id_kategori'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
