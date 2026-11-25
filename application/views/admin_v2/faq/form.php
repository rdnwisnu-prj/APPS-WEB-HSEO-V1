<form method="post" action="<?= base_url('Admin/Faq/save') ?>">
    <input type="hidden" name="id_faq" value="<?= (int) ($row['id_faq'] ?? 0) ?>">
    <div class="row"><div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header border-bottom"><h5 class="card-title mb-0"><?= empty($row['id_faq']) ? 'Tambah' : 'Ubah' ?> FAQ</h5></div>
            <div class="card-body"><div class="row g-3">
                <?= f_select('id_training', 'Pelatihan', $trainings, $row, ['required' => 1, 'empty' => '— pilih —']) ?>
                <?= f_input('pertanyaan', 'Pertanyaan', $row, ['required' => 1]) ?>
                <?= f_textarea('jawaban', 'Jawaban', $row, ['required' => 1]) ?>
                <?= f_input('urutan', 'Urutan', $row, ['type' => 'number', 'col' => 4, 'default' => 0]) ?>
            </div></div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-light border" href="<?= base_url('Admin/Faq') ?>">Batal</a>
            </div>
        </div>
    </div></div>
</form>
