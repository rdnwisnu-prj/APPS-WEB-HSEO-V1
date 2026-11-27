<div class="card">
    <div class="card-header border-bottom"><h5 class="card-title mb-0">Impor jadwal dari Excel</h5></div>
    <div class="card-body">
        <?php if ($entries === null) : ?>
        <div class="row g-4">
            <div class="col-lg-6">
                <form method="post" enctype="multipart/form-data" action="<?= base_url('Admin/JadwalImport/preview') ?>">
                    <label class="form-label">File Excel (.xlsx, maks. 5 MB)</label>
                    <input class="form-control mb-3" type="file" name="berkas" accept=".xlsx" required>
                    <label class="form-label">Tahun (dipakai bila judul sheet tidak memuat tahun)</label>
                    <input class="form-control mb-3" type="number" name="tahun" value="<?= date('Y') + 1 ?>" min="2020" max="2100">
                    <button class="btn btn-primary" type="submit"><i class="ti ti-eye"></i> Pratinjau</button>
                    <a class="btn btn-outline-light border" href="<?= base_url('Admin/JadwalImport/template') ?>"><i class="ti ti-download"></i> Unduh template Hari 1-5</a>
                </form>
            </div>
            <div class="col-lg-6">
                <div class="alert alert-info mb-2"><b>Dua format didukung (terdeteksi otomatis per sheet):</b></div>
                <ol class="mb-0">
                    <li><b>Hari 1 s/d Hari 5</b> — satu baris per batch. Kolom: Pelatihan, Kode Batch, Lokasi, Kuota, Harga, Hari 1 … Hari 5, Link Grup WA. Tanggal boleh <code>2027-01-04</code> atau <code>04/01/2027</code>. Tanggal tidak harus berurutan.</li>
                    <li><b>Grid bulan</b> — format file "Jadwal Public Training": kolom JAN–DES berisi rentang <code>4-8</code>. Tahun dibaca dari judul sheet. Hari pelaksanaan diisi berurutan dari tanggal mulai sampai selesai.</li>
                </ol>
                <p class="text-muted mt-3 mb-0">Impor tidak menimpa data: batch yang sudah ada (pelatihan + tanggal mulai sama) dilewati. Anda bisa meninjau dan memilih baris sebelum disimpan.</p>
            </div>
        </div>
        <?php else : ?>
            <?php foreach ($warn as $w) : ?><div class="alert alert-warning py-2 mb-2"><?= html_escape($w) ?></div><?php endforeach; ?>
            <?php $n = array_count_values(array_column($entries, 'status_impor')); ?>
            <p><b><?= count($entries) ?></b> baris terbaca: <span class="badge bg-success"><?= $n['baru'] ?? 0 ?> baru</span> <span class="badge bg-info"><?= $n['training_baru'] ?? 0 ?> pelatihan baru</span> <span class="badge bg-secondary"><?= $n['duplikat'] ?? 0 ?> sudah ada</span></p>
            <form method="post" action="<?= base_url('Admin/JadwalImport/commit') ?>">
                <input type="hidden" name="token" value="<?= html_escape($token) ?>">
                <div class="mb-2 d-flex gap-2"><button class="btn btn-primary" type="submit">Simpan yang dipilih</button><a class="btn btn-outline-light border" href="<?= base_url('Admin/JadwalImport') ?>">Batal</a>
                    <label class="form-check ms-3 mb-0 align-self-center"><input class="form-check-input" type="checkbox" id="cekSemua" checked> <span class="form-check-label">Pilih semua</span></label></div>
                <div class="table-responsive" style="max-height:60vh;overflow:auto"><table class="table table-sm table-hover align-middle no-dt">
                    <thead style="position:sticky;top:0;background:#fff"><tr><th></th><th>Pelatihan</th><th>Program</th><th>Tanggal</th><th>Hari</th><th>Harga</th><th>Status</th></tr></thead><tbody>
                    <?php foreach ($entries as $i => $e) : $dup = $e['status_impor'] === 'duplikat'; ?>
                        <tr class="<?= $dup ? 'text-muted' : '' ?>"><td><input class="form-check-input cek" type="checkbox" name="pilih[]" value="<?= $i ?>" <?= $dup ? '' : 'checked' ?>></td>
                            <td><?= html_escape($e['nama']) ?></td><td><?= html_escape($e['program']) ?></td><td><?= rentang_tgl($e['mulai'], $e['selesai']) ?></td><td><?= count($e['hari']) ?></td>
                            <td><?= $e['harga'] ? rupiah($e['harga']) : '-' ?></td>
                            <td><?= ['baru' => '<span class="badge bg-success">Baru</span>', 'training_baru' => '<span class="badge bg-info">Pelatihan baru</span>', 'duplikat' => '<span class="badge bg-secondary">Sudah ada</span>'][$e['status_impor']] ?></td></tr>
                    <?php endforeach; ?></tbody></table></div>
            </form>
            <script>document.getElementById('cekSemua').addEventListener('change',function(){document.querySelectorAll('.cek').forEach(function(c){c.checked=this.checked}.bind(this))});</script>
        <?php endif; ?>
    </div>
</div>
