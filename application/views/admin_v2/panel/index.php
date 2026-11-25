<div class="row">
    <?php $cards = [
        ['Pendaftar Baru', $status['baru'], 'ti-user-plus', 'warning', 'Admin/Pendaftar?status=baru'],
        ['Dikonfirmasi', $status['dikonfirmasi'], 'ti-circle-check', 'info', 'Admin/Pendaftar?status=dikonfirmasi'],
        ['Lunas', $status['lunas'], 'ti-cash', 'success', 'Admin/Pendaftar?status=lunas'],
        ['Pelatihan Aktif', $total_training, 'ti-certificate', 'purple', 'Admin/Training'],
    ];
    foreach ($cards as $c) : ?>
        <div class="col-xl-3 col-sm-6 d-flex">
            <a class="card flex-fill text-decoration-none" href="<?= base_url($c[4]) ?>">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <p class="text-muted mb-1"><?= $c[0] ?></p>
                        <h4 class="mb-0"><?= (int) $c[1] ?></h4>
                    </div>
                    <span class="avatar avatar-lg rounded-circle badge-soft-<?= $c[3] ?>"><i class="ti <?= $c[2] ?> fs-24"></i></span>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<div class="row">
    <div class="col-12 col-lg-7 d-flex">
        <div class="card flex-fill">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Pendaftaran Terbaru</h5>
                <a href="<?= base_url('Admin/Pendaftar') ?>" class="btn btn-sm btn-outline-light border">Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table align-middle table-hover bordered-table mb-0">
                        <thead><tr><th>Kode</th><th>Nama</th><th>Pelatihan</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($terbaru as $r) : ?>
                                <tr>
                                    <td><a href="<?= base_url('Admin/Pendaftar/detail/' . $r['id_pendaftaran']) ?>"><?= html_escape($r['kode_reg']) ?></a></td>
                                    <td><?= html_escape($r['nama']) ?></td>
                                    <td><?= html_escape($r['judul_training']) ?></td>
                                    <td><?= badge_status($r['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$terbaru) : ?><tr><td colspan="4" class="text-muted text-center">Belum ada pendaftaran.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5 d-flex">
        <div class="card flex-fill">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Batch Terdekat</h5>
                <a href="<?= base_url('Admin/Jadwal') ?>" class="btn btn-sm btn-outline-light border">Kelola</a>
            </div>
            <div class="card-body">
                <?php foreach ($jadwal as $j) : ?>
                    <div class="border-bottom pb-2 mb-2">
                        <div class="fw-semibold"><?= html_escape($j['judul_training']) ?></div>
                        <div class="text-muted fs-12"><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?> · <?= html_escape($j['lokasi']) ?> · terisi <?= (int) $j['terisi'] ?><?= $j['kuota'] ? '/' . (int) $j['kuota'] : '' ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$jadwal) : ?><p class="text-muted mb-0">Belum ada batch.</p><?php endif; ?>
            </div>
        </div>
    </div>
</div>
