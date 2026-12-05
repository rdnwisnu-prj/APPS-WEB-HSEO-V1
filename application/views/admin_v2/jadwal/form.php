<form method="post" action="<?= base_url('Admin/Jadwal/save') ?>" data-oc-form data-oc-open data-oc-size="lg" data-oc-title="<?= empty($row['id_jadwal']) ? 'Tambah' : 'Ubah' ?> Batch">
    <input type="hidden" name="id_jadwal" value="<?= (int) ($row['id_jadwal'] ?? 0) ?>">
    <div class="row"><div class="col-12 col-lg-9">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0"><?= empty($row['id_jadwal']) ? 'Tambah' : 'Ubah' ?> Batch</h5></div>
            <div class="card-body"><div class="row g-3">
                <?= f_select('id_training', 'Pelatihan', $trainings, $row, ['required' => 1, 'empty' => '— pilih —']) ?>
                <?= f_input('kode_batch', 'Kode batch', $row, ['col' => 4, 'hint' => 'Opsional, unik. Mis. AK3U-2026-01']) ?>
                <?= f_input('tgl_mulai', 'Tanggal mulai', $row, ['type' => 'date', 'col' => 4, 'hint' => 'Otomatis dari Hari 1-5 bila diisi']) ?>
                <?= f_input('tgl_selesai', 'Tanggal selesai', $row, ['type' => 'date', 'col' => 4]) ?>
                <div class="col-12"><label class="form-label">Tanggal pelaksanaan per hari (opsional, tidak harus berurutan)</label>
                    <div class="row g-2"><?php for ($h = 1; $h <= 5; $h++) : ?><div class="col"><small class="text-muted">Hari <?= $h ?></small><input class="form-control" type="date" name="hari_<?= $h ?>" value="<?= html_escape($hari[$h] ?? '') ?>"></div><?php endfor; ?></div></div>
                <?= f_input('lokasi', 'Lokasi', $row, ['col' => 6]) ?>
                <?= f_input('instruktur', 'Instruktur', $row, ['col' => 6]) ?>
                <?= f_input('kuota', 'Kuota peserta', $row, ['type' => 'number', 'col' => 4, 'attr' => 'min="0" max="45"', 'hint' => 'Maks. 45. Kosong = default pengaturan.']) ?>
                <?= f_input('harga_override', 'Harga khusus batch (Rp)', $row, ['type' => 'number', 'col' => 4, 'hint' => 'Kosong = pakai harga pelatihan.']) ?>
                <?= f_select('status', 'Status', ['buka' => 'Buka', 'penuh' => 'Penuh', 'selesai' => 'Selesai'], $row, ['col' => 4, 'default' => 'buka']) ?>
                <?= f_input('link_grup_wa', 'Link grup WhatsApp peserta', $row, ['hint' => 'Dibagikan ke peserta di portal setelah lunas.']) ?>
                <?= f_input('catatan', 'Catatan', $row) ?>
            </div></div>
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-light" data-oc-cancel href="<?= base_url('Admin/Jadwal') ?>">Batal</a>
            </div>
        </div>
    </div></div>
</form>
