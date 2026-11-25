<?php
$badge = ['lunas' => 'ok', 'baru' => 'warn', 'dikonfirmasi' => 'warn', 'batal' => 'bad'];
$label = ['lunas' => 'Lunas', 'baru' => 'Menunggu pembayaran', 'dikonfirmasi' => 'Dikonfirmasi', 'batal' => 'Batal'];
$lunas = array_values(array_filter($riwayat, function ($r) { return $r['status'] === 'lunas'; }));
?>
<?php if ($this->session->flashdata('success')) : ?><div data-flash="<?= html_escape($this->session->flashdata('success')) ?>"></div><div class="hx-container" style="padding-top:20px"><div class="hx-alert"><?= html_escape($this->session->flashdata('success')) ?></div></div><?php endif; ?>
<section class="hx-section alt" style="padding-top:40px">
    <div class="hx-container">
        <div class="hx-tabs"><a class="on" href="#riwayat">Riwayat</a><a href="#berkas">Berkas Persyaratan</a><a href="#materi">Materi</a><a href="#sertifikat">Sertifikat</a><a href="<?= base_url('akun/password') ?>">Ganti Password</a></div>

        <div class="hx-panel" id="riwayat" style="margin-bottom:24px">
            <h3>Halo, <?= html_escape($me['nama']) ?></h3>
            <h4 style="margin-top:20px">Riwayat pelatihan</h4>
            <?php if (!$riwayat) : ?><p style="color:var(--muted)">Belum ada pendaftaran.</p><?php else : ?>
            <div style="overflow-x:auto"><table class="hx-table"><thead><tr><th>Kode</th><th>Pelatihan</th><th>Batch</th><th>Status</th><th>Grup WA</th></tr></thead><tbody>
                <?php foreach ($riwayat as $r) : ?><tr>
                    <td><?= html_escape($r['kode_reg']) ?></td><td><?= html_escape($r['judul_training']) ?></td>
                    <td><?= $r['tgl_mulai'] ? rentang_tgl($r['tgl_mulai'], $r['tgl_selesai']) : '-' ?></td>
                    <td><span class="hx-tag <?= $badge[$r['status']] ?? '' ?>"><?= $label[$r['status']] ?? $r['status'] ?></span></td>
                    <td><?php if (!empty($grup[$r['id_pendaftaran']])) : ?><a class="hx-btn primary sm" target="_blank" rel="noopener" href="<?= html_escape($grup[$r['id_pendaftaran']]) ?>"><i class="fab fa-whatsapp"></i> Gabung</a><?php else : ?>-<?php endif; ?></td>
                </tr><?php endforeach; ?></tbody></table></div>
            <?php endif; ?>
        </div>

        <div class="hx-panel" id="berkas" style="margin-bottom:24px">
            <h3>Berkas persyaratan</h3>
            <p style="color:var(--muted)">Unggah KTP, ijazah, pas foto, dan berkas lain yang diminta. Format JPG/PNG/PDF, maks. 3 MB. Berkas hanya dapat dilihat oleh Anda dan admin HSEO.</p>
            <form method="post" enctype="multipart/form-data" action="<?= base_url('akun/upload') ?>" class="hx-row" style="align-items:end;margin-bottom:20px">
                <input type="hidden" name="_t" value="<?= html_escape($csrf) ?>">
                <div class="hx-field"><label>Jenis berkas</label><select class="hx-select" name="jenis" required><?php foreach ($jenis as $k => $l) : ?><option value="<?= $k ?>"><?= $l ?></option><?php endforeach; ?></select></div>
                <div class="hx-field"><label>Untuk pelatihan</label><select class="hx-select" name="id_pendaftaran"><option value="">Semua</option><?php foreach ($lunas as $r) : ?><option value="<?= $r['id_pendaftaran'] ?>"><?= html_escape($r['judul_training']) ?></option><?php endforeach; ?></select></div>
                <div class="hx-field"><label>File</label><input class="hx-input" type="file" name="berkas" accept=".jpg,.jpeg,.png,.pdf" required></div>
                <div class="hx-field"><button class="hx-btn primary" type="submit"><i class="fas fa-upload"></i> Unggah</button></div>
            </form>
            <?php if ($berkas) : ?><table class="hx-table"><thead><tr><th>Jenis</th><th>File</th><th>Diunggah</th><th></th></tr></thead><tbody>
                <?php foreach ($berkas as $b) : ?><tr><td><?= html_escape($jenis[$b['jenis']] ?? $b['jenis']) ?></td><td><a href="<?= base_url('akun/unduh/berkas-' . $b['id_berkas']) ?>"><?= html_escape($b['nama_asli']) ?></a></td><td><?= tgl_pendek(substr($b['created_at'], 0, 10)) ?></td>
                    <td><form method="post" action="<?= base_url('akun/hapus/' . $b['id_berkas']) ?>" onsubmit="return confirm('Hapus berkas ini?')"><input type="hidden" name="_t" value="<?= html_escape($csrf) ?>"><button class="hx-btn outline sm" type="submit">Hapus</button></form></td></tr><?php endforeach; ?></tbody></table><?php endif; ?>
        </div>

        <div class="hx-panel" id="materi" style="margin-bottom:24px">
            <h3>Materi pelatihan</h3>
            <?php if (!$materi) : ?><p style="color:var(--muted)">Materi tersedia setelah dipublikasikan admin untuk batch yang Anda ikuti.</p><?php else : ?>
            <ul style="list-style:none;padding:0;margin:0"><?php foreach ($materi as $f) : ?><li style="padding:10px 0;border-bottom:1px solid var(--line)"><i class="fas fa-file-download" style="color:var(--green)"></i> <a href="<?= base_url('akun/unduh/materi-' . $f['id_file']) ?>"><?= html_escape($f['judul']) ?></a> <small style="color:var(--muted)">· <?= html_escape($f['judul_training']) ?></small></li><?php endforeach; ?></ul><?php endif; ?>
        </div>

        <div class="hx-panel" id="sertifikat">
            <h3>Sertifikat</h3>
            <?php if (!$sertifikat) : ?><p style="color:var(--muted)">Sertifikat akan muncul di sini setelah diterbitkan.</p><?php else : ?>
            <ul style="list-style:none;padding:0;margin:0"><?php foreach ($sertifikat as $f) : ?><li style="padding:10px 0;border-bottom:1px solid var(--line)"><i class="fas fa-certificate" style="color:var(--yellow)"></i> <a href="<?= base_url('akun/unduh/sertifikat-' . $f['id_file']) ?>"><?= html_escape($f['judul']) ?></a> <small style="color:var(--muted)">· <?= html_escape($f['judul_training']) ?></small></li><?php endforeach; ?></ul><?php endif; ?>
        </div>
    </div>
</section>
