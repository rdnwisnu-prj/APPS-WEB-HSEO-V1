<form method="post" action="<?= base_url('Admin/TrainingKategori/save') ?>">
    <input type="hidden" name="id_kategori" value="<?= (int) ($row['id_kategori'] ?? 0) ?>">
    <div class="row"><div class="col-12 col-lg-6">
        <div class="card">
            <div class="card-header border-bottom"><h5 class="card-title mb-0"><?= empty($row['id_kategori']) ? 'Tambah' : 'Ubah' ?> Kategori</h5></div>
            <div class="card-body"><div class="row g-3">
                <?= f_input('nama_kategori', 'Nama kategori', $row, ['required' => 1]) ?>
                <?= f_textarea('deskripsi_kategori', 'Deskripsi', $row, ['rows' => 3]) ?>
                <?= f_input('urutan', 'Urutan', $row, ['type' => 'number', 'col' => 6, 'default' => 0]) ?>
                <?= f_check('aktif', 'Aktif', $row, ['default' => 1, 'col' => 6]) ?>
            </div></div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-light border" href="<?= base_url('Admin/TrainingKategori') ?>">Batal</a>
            </div>
        </div>
    </div></div>
</form>
