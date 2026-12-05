<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Data Kategori Pelatihan</h5></div>
    <div class="card-body">
        <div class="table-responsive"><table id="general" class="table table-nowrap">
            <thead class="thead-light">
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
                        <td><div class="fw-semibold"><?= html_escape($r['nama_kategori']) ?></div><div class="small text-muted"><?= html_escape($r['deskripsi_kategori']) ?></div></td>
                        <td><?= (int) $r['jml'] ?></td>
                        <td><?= badge_aktif($r['aktif']) ?></td>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/TrainingKategori/form/' . $r['id_kategori']), base_url('Admin/TrainingKategori/delete/' . $r['id_kategori']), [], 'js-oc') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
