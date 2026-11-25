<?php if ($ak = $this->session->flashdata('akun_baru')) : ?>
<div class="alert alert-warning"><b>Akun baru dibuat (ditampilkan sekali):</b> email <code><?= html_escape($ak['email']) ?></code> · password sementara <code><?= html_escape($ak['password']) ?></code>.
    <?= $ak['sent'] ? '' : 'Email gagal terkirim — kirim manual lewat WhatsApp.' ?>
    <a class="btn btn-sm btn-success ms-2" target="_blank" rel="noopener" href="<?= wa_link($ak['telp'], "Pembayaran Anda sudah lunas. Login portal peserta HSEO: " . base_url('akun/masuk') . "\nEmail: " . $ak['email'] . "\nPassword sementara: " . $ak['password']) ?>">Kirim via WhatsApp</a></div>
<?php endif; ?>
<div class="row">
    <div class="col-12 col-lg-7">
        <div class="card">
            <div class="card-header border-bottom d-flex align-items-center justify-content-between">
                <h5 class="card-title mb-0"><?= html_escape($r['kode_reg']) ?></h5>
                <?= badge_status($r['status']) ?>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <?php $rows = ['Nama' => $r['nama'], 'Email' => $r['email'], 'Telepon' => $r['telp'], 'NIK' => $r['nik'], 'Tempat, tgl lahir' => trim($r['tempat_lahir'] . ', ' . $r['tgl_lahir'], ', '), 'Jenis kelamin' => $r['jenis_kelamin'] === 'L' ? 'Laki-laki' : ($r['jenis_kelamin'] === 'P' ? 'Perempuan' : ''), 'Pendidikan' => $r['pendidikan'], 'Alamat' => $r['alamat'], 'Perusahaan' => $r['perusahaan'], 'Jabatan' => $r['jabatan'], 'Kota' => $r['kota'],
                        'Pelatihan' => $r['judul_training'], 'Batch' => $r['tgl_mulai'] ? rentang_tgl($r['tgl_mulai'], $r['tgl_selesai']) . ' · ' . $r['lokasi'] : 'Belum dipilih',
                        'Jumlah peserta' => $r['jumlah_peserta'], 'Pembayaran' => strtoupper($r['metode_bayar']), 'Batas bayar' => $r['hold_sampai'], 'Lunas pada' => $r['lunas_at'], 'Catatan peserta' => $r['catatan'], 'Terdaftar' => $r['created_at']];
                    foreach ($rows as $k => $v) : ?><dt class="col-sm-4 text-muted fw-medium"><?= $k ?></dt><dd class="col-sm-8"><?= nl2br(html_escape((string) $v)) ?: '-' ?></dd><?php endforeach; ?>
                </dl>
            </div>
        </div>
        <div class="card">
            <div class="card-header border-bottom"><h5 class="card-title mb-0">Berkas peserta</h5></div>
            <div class="card-body">
                <?php if (!$r['id_peserta']) : ?><p class="text-muted mb-0">Peserta belum punya akun (aktif setelah lunas).</p>
                <?php elseif (!$berkas) : ?><p class="text-muted mb-0">Belum ada berkas diunggah.</p>
                <?php else : ?><ul class="list-unstyled mb-0"><?php foreach ($berkas as $b) : ?><li class="mb-2"><i class="ti ti-paperclip"></i> <b><?= html_escape(strtoupper($b['jenis'])) ?></b> — <a href="<?= base_url('Admin/Pendaftar/berkas/' . $b['id_berkas']) ?>"><?= html_escape($b['nama_asli']) ?></a> <small class="text-muted"><?= $b['created_at'] ?></small></li><?php endforeach; ?></ul><?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-5">
        <form class="card" method="post" action="<?= base_url('Admin/Pendaftar/status/' . $r['id_pendaftaran']) ?>">
            <div class="card-header border-bottom"><h5 class="card-title mb-0">Ubah Status</h5></div>
            <div class="card-body"><div class="row g-3">
                <?= f_select('status', 'Status', ['baru' => 'Baru', 'dikonfirmasi' => 'Dikonfirmasi', 'lunas' => 'Lunas', 'batal' => 'Batal'], $r) ?>
                <?= f_input('catatan_admin', 'Catatan internal', $r) ?>
            </div></div>
            <div class="card-footer d-flex gap-2 flex-wrap">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-outline-light border" href="<?= base_url('Admin/Pendaftar') ?>">Kembali</a>
                <a class="btn btn-outline-success ms-auto" target="_blank" rel="noopener" href="<?= wa_link($r['telp']) ?>"><i class="ti ti-brand-whatsapp"></i> WhatsApp</a>
            </div>
        </form>
    </div>
</div>
