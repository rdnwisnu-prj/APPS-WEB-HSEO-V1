<div class="row">
    <?php $cards = [
        ['Pendaftar Baru', $status['baru'], 'ti-user-plus', 'primary', 'Admin/Pendaftar?status=baru'],
        ['Dikonfirmasi', $status['dikonfirmasi'], 'ti-circle-check', 'info', 'Admin/Pendaftar?status=dikonfirmasi'],
        ['Lunas', $status['lunas'], 'ti-cash', 'success', 'Admin/Pendaftar?status=lunas'],
        ['Pelatihan Aktif', $total_training, 'ti-school', 'warning', 'Admin/Training'],
    ];
    foreach ($cards as $c) : ?>
        <div class="col-xl-3 col-sm-6 d-flex">
            <a class="card flex-fill text-reset text-decoration-none" href="<?= base_url($c[4]) ?>">
                <div class="card-body position-relative">
                    <p class="fw-medium mb-1"><?= html_escape($c[0]) ?></p>
                    <h4 class="mb-0"><?= (int) $c[1] ?></h4>
                    <span class="avatar avatar-lg rounded-circle bg-soft-<?= $c[3] ?> text-<?= $c[3] ?> position-absolute top-0 end-0 mt-3 me-3"><i class="ti <?= $c[2] ?> fs-24"></i></span>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</div>
<div class="row">
    <div class="col-12 col-lg-7 d-flex">
        <div class="card flex-fill">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Pendaftaran Terbaru</h5>
                <a href="<?= base_url('Admin/Pendaftar') ?>" class="btn btn-sm btn-outline-light shadow">Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-nowrap mb-0">
                        <thead class="thead-light"><tr><th>Kode</th><th>Nama</th><th>Pelatihan</th><th>Status</th></tr></thead>
                        <tbody>
                            <?php foreach ($terbaru as $r) : ?>
                                <tr>
                                    <td><a href="<?= base_url('Admin/Pendaftar/detail/' . $r['id_pendaftaran']) ?>"><?= html_escape($r['kode_reg']) ?></a></td>
                                    <td><?= html_escape($r['nama']) ?></td>
                                    <td><?= html_escape($r['judul_training']) ?></td>
                                    <td><?= badge_status($r['status']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$terbaru) : ?><tr><td colspan="4"><div class="text-center py-5"><span class="avatar avatar-xl rounded-circle bg-light text-dark mb-2"><i class="ti ti-database-off fs-24"></i></span><p class="text-muted mb-0">Belum ada pendaftaran.</p></div></td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5 d-flex">
        <div class="card flex-fill">
            <div class="card-header d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0">Batch Terdekat</h5>
                <a href="<?= base_url('Admin/Jadwal') ?>" class="btn btn-sm btn-outline-light shadow">Kelola</a>
            </div>
            <div class="card-body">
                <?php foreach ($jadwal as $j) : ?>
                    <div class="pb-2 mb-2 border-bottom">
                        <div class="fw-semibold"><?= html_escape($j['judul_training']) ?></div>
                        <div class="text-muted fs-13"><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?> · <?= html_escape($j['lokasi']) ?> · terisi <?= (int) $j['terisi'] ?><?= $j['kuota'] ? '/' . (int) $j['kuota'] : '' ?></div>
                    </div>
                <?php endforeach; ?>
                <?php if (!$jadwal) : ?><div class="text-center py-5"><span class="avatar avatar-xl rounded-circle bg-light text-dark mb-2"><i class="ti ti-database-off fs-24"></i></span><p class="text-muted mb-0">Belum ada batch.</p></div><?php endif; ?>
            </div>
        </div>
    </div>
</div>
