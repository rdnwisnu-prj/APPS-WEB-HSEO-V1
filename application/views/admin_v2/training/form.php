<form method="post" action="<?= base_url('Admin/Training/save') ?>" enctype="multipart/form-data">
    <input type="hidden" name="id_training" value="<?= (int) ($row['id_training'] ?? 0) ?>">
    <div class="row">
        <div class="col-12 col-lg-8">
            <div class="card">
                <div class="card-header border-bottom"><h5 class="card-title mb-0">Informasi Pelatihan</h5></div>
                <div class="card-body"><div class="row g-3">
                    <?= f_input('judul_training', 'Judul', $row, ['required' => 1]) ?>
                    <?= f_select('id_kategori', 'Kategori', $kategori, $row, ['required' => 1, 'col' => 6, 'empty' => '— pilih —']) ?>
                    <?= f_input('slug_training', 'Slug URL', $row, ['col' => 6, 'hint' => 'Kosongkan untuk otomatis dari judul.']) ?>
                    <?= f_input('ringkasan', 'Ringkasan singkat', $row, ['attr' => 'maxlength="300"']) ?>
                    <?= f_textarea('deskripsi', 'Deskripsi', $row, ['rows' => 5]) ?>
                    <?= f_textarea('tujuan', 'Tujuan pelatihan', $row, ['hint' => 'Satu poin per baris.']) ?>
                    <?= f_textarea('materi', 'Materi', $row, ['rows' => 6, 'hint' => 'Satu materi per baris.']) ?>
                    <?= f_textarea('fasilitas', 'Fasilitas', $row, ['hint' => 'Satu fasilitas per baris.']) ?>
                    <?= f_textarea('persyaratan', 'Persyaratan peserta', $row, ['hint' => 'Satu poin per baris.']) ?>
                </div></div>
            </div>
            <?php if (!empty($seo)) { echo f_seo_card($row); } ?>
        </div>
        <div class="col-12 col-lg-4">
            <div class="card">
                <div class="card-header border-bottom"><h5 class="card-title mb-0">Pengaturan</h5></div>
                <div class="card-body"><div class="row g-3">
                    <?= f_input('durasi', 'Durasi', $row, ['col' => 6, 'attr' => 'placeholder="5 hari"']) ?>
                    <?= f_select('metode', 'Metode', ['offline' => 'Offline', 'online' => 'Online', 'hybrid' => 'Blended'], $row, ['col' => 6, 'default' => 'offline']) ?>
                    <?= f_input('sertifikasi', 'Sertifikasi', $row, ['default' => 'Kemnaker RI', 'hint' => 'Mis. Kemnaker RI, BNSP, Offshore (dipakai filter jadwal).']) ?>
                    <?= f_input('urutan', 'Urutan', $row, ['type' => 'number', 'col' => 6, 'default' => 0]) ?>
                    <?= f_check('aktif', 'Tampilkan di website', $row, ['default' => 1]) ?>
                    <?= f_check('unggulan', 'Program unggulan (beranda)', $row) ?>
                </div></div>
            </div>
            <div class="card">
                <div class="card-header border-bottom"><h5 class="card-title mb-0">Harga (Rp)</h5></div>
                <div class="card-body"><div class="row g-3">
                    <?= f_input('harga_normal', 'Harga normal', $row, ['type' => 'number', 'attr' => 'min="0"']) ?>
                    <?= f_input('harga_earlybird', 'Harga early bird', $row, ['type' => 'number', 'attr' => 'min="0"']) ?>
                    <?= f_input('earlybird_sampai', 'Early bird sampai', $row, ['type' => 'date']) ?>
                </div></div>
            </div>
            <div class="card">
                <div class="card-header border-bottom"><h5 class="card-title mb-0">Gambar</h5></div>
                <div class="card-body"><div class="row g-3">
                    <?= f_file('gambar', 'Gambar utama', $row['gambar'] ?? '', 'training') ?>
                </div></div>
            </div>
        </div>
    </div>
    <div class="d-flex gap-2 mb-4">
        <button class="btn btn-primary" type="submit">Simpan</button>
        <a class="btn btn-outline-light border" href="<?= base_url('Admin/Training') ?>">Batal</a>
    </div>
</form>
