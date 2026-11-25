<div class="card mb-3"><div class="card-body">
    <form method="get" class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Dari</label><input class="form-control" type="date" name="dari" value="<?= html_escape($dari) ?>"></div>
        <div class="col-md-3"><label class="form-label">Sampai</label><input class="form-control" type="date" name="sampai" value="<?= html_escape($sampai) ?>"></div>
        <div class="col-md-3"><label class="form-label">Status</label>
            <select class="form-select" name="status"><option value="">Semua</option>
                <?php foreach (['baru', 'dikonfirmasi', 'lunas', 'batal'] as $s) : ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option><?php endforeach; ?>
            </select></div>
        <div class="col-md-3"><button class="btn btn-primary" type="submit">Tampilkan</button></div>
    </form>
</div></div>
<div class="card">
    <div class="card-header border-bottom"><h5 class="card-title mb-0">Rekap pendaftaran per pelatihan</h5></div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover" style="width:100%">
            <thead><tr><th>Pelatihan</th><th class="text-end">Pendaftaran</th><th class="text-end">Peserta</th><th class="text-end">Lunas</th><th class="text-end">Batal</th></tr></thead>
            <tbody>
                <?php foreach ($rows as $r) : ?>
                    <tr><td><?= html_escape($r['judul_training'] ?: '(dihapus)') ?></td><td class="text-end"><?= (int) $r['jml_daftar'] ?></td><td class="text-end"><?= (int) $r['jml_peserta'] ?></td><td class="text-end"><?= (int) $r['jml_lunas'] ?></td><td class="text-end"><?= (int) $r['jml_batal'] ?></td></tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot><tr class="fw-bold"><td>Total</td>
                <td class="text-end"><?= array_sum(array_column($rows, 'jml_daftar')) ?></td>
                <td class="text-end"><?= array_sum(array_column($rows, 'jml_peserta')) ?></td>
                <td class="text-end"><?= array_sum(array_column($rows, 'jml_lunas')) ?></td>
                <td class="text-end"><?= array_sum(array_column($rows, 'jml_batal')) ?></td></tr></tfoot>
        </table>
    </div>
</div>
