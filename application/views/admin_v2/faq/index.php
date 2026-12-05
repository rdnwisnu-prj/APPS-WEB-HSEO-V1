<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <h5 class="card-title mb-0">Data FAQ Pelatihan</h5>
        <form method="get" style="min-width:280px">
            <select class="form-select" name="training" onchange="this.form.submit()">
                <option value="">Semua pelatihan</option>
                <?php foreach ($trainings as $id => $t) : ?><option value="<?= $id ?>" <?= $filter == $id ? 'selected' : '' ?>><?= html_escape($t) ?></option><?php endforeach; ?>
            </select>
        </form>
    </div>
    <div class="card-body">
        <div class="table-responsive"><table id="general" class="table table-nowrap">
            <thead class="thead-light">
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <th>Pelatihan</th><th>Pertanyaan</th><th>Urutan</th>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($r['judul_training']) ?></td>
                        <td><?= html_escape($r['pertanyaan']) ?></td>
                        <td><?= (int) $r['urutan'] ?></td>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/Faq/form/' . $r['id_faq']), base_url('Admin/Faq/delete/' . $r['id_faq'])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
