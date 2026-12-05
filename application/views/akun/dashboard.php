<?php
$n = ['total' => count($riwayat), 'lunas' => 0, 'baru' => 0];
foreach ($riwayat as $r) {
    if (isset($n[$r['status']])) {
        $n[$r['status']]++;
    }
}
$stat = [
    ['Total Pendaftaran', $n['total'], 'ti-clipboard-list', 'primary'],
    ['Terkonfirmasi', $n['lunas'], 'ti-circle-check', 'success'],
    ['Menunggu Pembayaran', $n['baru'], 'ti-clock', 'warning'],
    ['Sertifikat', $jml_sertifikat, 'ti-certificate', 'info'],
];
?>
<div class="card mb-4"><div class="card-body">
    <h5 class="mb-1">Halo, <?= html_escape($me['nama']) ?></h5>
    <p class="mb-0 text-muted">Selamat datang di panel peserta Cakra Training Center.</p>
</div></div>

<div class="row">
    <?php foreach ($stat as $s) : ?>
    <div class="col-sm-6 col-xl-3 d-flex"><div class="card flex-fill"><div class="card-body d-flex align-items-center gap-3">
        <span class="avatar avatar-lg rounded bg-soft-<?= $s[3] ?> text-<?= $s[3] ?>"><i class="ti <?= $s[2] ?> fs-24"></i></span>
        <div><p class="mb-1 text-muted"><?= $s[0] ?></p><h4 class="mb-0"><?= (int) $s[1] ?></h4></div>
    </div></div></div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header"><h5 class="mb-0">Riwayat Pelatihan</h5></div>
    <div class="card-body">
        <?php if (!$riwayat) : ?><p class="text-muted mb-0">Belum ada pendaftaran.</p><?php else : ?>
        <div class="table-responsive"><table class="table table-nowrap mb-0">
            <thead class="thead-light"><tr><th>Kode</th><th>Pelatihan</th><th>Batch</th><th>Status</th><th>Batas Pembayaran</th><th>Grup WA</th></tr></thead>
            <tbody>
            <?php foreach ($riwayat as $r) : $st = $r['status']; $sisa = $st === 'baru' ? reg_sisa_detik($r) : 0; ?><tr>
                <td><?= html_escape($r['kode_reg']) ?></td>
                <td><?= html_escape($r['judul_training']) ?></td>
                <td><?= $r['tgl_mulai'] ? html_escape(($r['kode_batch'] ? $r['kode_batch'] . ' · ' : '') . rentang_tgl($r['tgl_mulai'], $r['tgl_selesai'])) : '-' ?></td>
                <td><span class="badge <?= reg_status_map()[$st][2] ?? 'badge-soft-secondary' ?>"><?= html_escape(reg_status_label($st)) ?></span></td>
                <td><?php if ($st === 'baru' && $r['hold_sampai']) : ?><?= tgl_waktu_wib($r['hold_sampai']) ?><?php if ($sisa > 0) : ?><br><small>Sisa <b data-hx-countdown="<?= (int) $sisa ?>">--:--:--</b></small><?php endif; ?>
                    <?php elseif ($st === 'kedaluwarsa') : ?><small class="text-muted">Pendaftaran kedaluwarsa.</small><br>
                        <?php foreach (wa_pics() as $p) : ?><a class="btn btn-sm btn-success mt-1" target="_blank" rel="noopener" href="<?= wa_link($p['nomor'], wa_pesan_kedaluwarsa($r)) ?>"><i class="ti ti-brand-whatsapp"></i> Hubungi Admin</a> <?php endforeach; ?>
                    <?php else : ?>-<?php endif; ?></td>
                <td><?php if ($st === 'lunas' && !empty($grup[$r['id_pendaftaran']])) : ?><a class="btn btn-sm btn-success" target="_blank" rel="noopener" href="<?= html_escape($grup[$r['id_pendaftaran']]) ?>"><i class="ti ti-brand-whatsapp"></i> Gabung</a><?php else : ?>-<?php endif; ?></td>
            </tr><?php endforeach; ?>
            </tbody>
        </table></div>
        <?php endif; ?>
    </div>
</div>
<?= hx_countdown_script() ?>
