<?php
$t = $training;
$hg = harga_training($t);
$next = $jadwal[0] ?? null;
?>
<section class="hx-section" style="padding-top:50px">
    <div class="hx-container hx-detail">
        <div class="main">
            <div class="hx-hero-img"><img src="<?= img_training($t['gambar']) ?>" alt="<?= html_escape($t['judul_training']) ?>" width="600" height="800" decoding="async"></div>

            <section>
                <span class="hx-badge"><?= html_escape($t['nama_kategori']) ?></span>
                <h2 style="margin-top:10px">Tentang Pelatihan</h2>
                <p><?= nl2br(html_escape($t['deskripsi'] ?: $t['ringkasan'])) ?></p>
            </section>

            <?php if ($l = baris_list($t['tujuan'])) : ?>
            <section><h2>Tujuan Pelatihan</h2><ul class="hx-check"><?php foreach ($l as $i) : ?><li><?= html_escape($i) ?></li><?php endforeach; ?></ul></section>
            <?php endif; ?>

            <?php if ($l = baris_list($t['materi'])) : ?>
            <section><h2>Materi Pelatihan</h2><ol class="hx-num"><?php foreach ($l as $i) : ?><li><?= html_escape($i) ?></li><?php endforeach; ?></ol></section>
            <?php endif; ?>

            <?php if ($l = baris_list($t['fasilitas'])) : ?>
            <section><h2>Fasilitas yang Didapat</h2><ul class="hx-check"><?php foreach ($l as $i) : ?><li><?= html_escape($i) ?></li><?php endforeach; ?></ul></section>
            <?php endif; ?>

            <?php if ($l = baris_list($t['persyaratan'])) : ?>
            <section><h2>Persyaratan Peserta</h2><ul class="hx-check"><?php foreach ($l as $i) : ?><li><?= html_escape($i) ?></li><?php endforeach; ?></ul></section>
            <?php endif; ?>

            <section id="batch">
                <h2>Jadwal Batch</h2>
                <?php if ($jadwal) : ?>
                <div class="hx-tablewrap"><table class="hx-table">
                    <thead><tr><th>Tanggal</th><th>Lokasi</th><th>Sisa Kursi</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    <?php foreach ($jadwal as $j) :
                        $sisa = $j['kuota'] ? max(0, $j['kuota'] - $j['terisi']) : null;
                        $penuh = $j['status'] !== 'buka' || ($sisa !== null && $sisa <= 0); ?>
                        <tr>
                            <td><b><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></b><?= $j['kode_batch'] ? '<br><small style="color:var(--muted)">' . html_escape($j['kode_batch']) . '</small>' : '' ?></td>
                            <td><?= html_escape($j['lokasi']) ?></td>
                            <td><?= $sisa === null ? '-' : $sisa ?></td>
                            <td><span class="hx-badge <?= $penuh ? 'red' : '' ?>"><?= $penuh ? 'Penuh' : 'Buka' ?></span></td>
                            <td style="text-align:right"><a class="hx-btn primary sm <?= $penuh ? '' : '' ?>" <?= $penuh ? 'style="opacity:.45;pointer-events:none"' : '' ?> href="<?= base_url('daftar?jadwal=' . $j['id_jadwal']) ?>">Daftar</a></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table></div>
                <?php else : ?>
                <div class="hx-alert ok">Belum ada batch terjadwal. <a href="<?= base_url('daftar?training=' . $t['id_training']) ?>">Daftar minat</a> dan kami hubungi Anda saat batch dibuka.</div>
                <?php endif; ?>
            </section>

            <?php if ($faq) : ?>
            <section><h2>Pertanyaan Umum</h2><div class="hx-acc"><?php foreach ($faq as $f) : ?><details><summary><?= html_escape($f['pertanyaan']) ?></summary><p><?= nl2br(html_escape($f['jawaban'])) ?></p></details><?php endforeach; ?></div></section>
            <?php endif; ?>
        </div>

        <aside class="hx-side">
            <?php if ($hg) : ?>
                <?php if ($hg['earlybird']) : ?><div style="color:var(--muted)"><s><?= rupiah($hg['normal']) ?></s> <span class="hx-badge warn">Hemat <?= rupiah($hg['hemat']) ?></span></div><?php endif; ?>
                <div class="big"><?= rupiah($hg['aktif']) ?> <small style="font-size:.8rem;font-weight:500;color:var(--muted)">/ peserta</small></div>
                <?php if ($hg['earlybird']) : ?><div class="hx-eb"><i class="fas fa-bolt"></i> Harga early bird berlaku sampai <b><?= tgl_pendek($t['earlybird_sampai']) ?></b></div><?php endif; ?>
            <?php else : ?>
                <div class="big" style="font-size:1.3rem">Hubungi kami untuk harga</div>
            <?php endif; ?>
            <ul class="hx-facts">
                <li>Durasi <b><?= html_escape($t['durasi'] ?: '-') ?></b></li>
                <li>Metode <b><?= ucfirst($t['metode']) ?></b></li>
                <li>Sertifikasi <b><?= html_escape($t['sertifikasi']) ?></b></li>
                <?php if ($next) : ?><li>Batch terdekat <b><?= tgl_pendek($next['tgl_mulai']) ?></b></li><?php endif; ?>
            </ul>
            <a class="hx-btn primary block" href="<?= base_url('daftar?training=' . $t['id_training']) ?>"><i class="fas fa-edit"></i> Daftar Sekarang</a>
            <a class="hx-btn outline block" style="margin-top:10px" href="<?= base_url('kontak') ?>"><i class="fas fa-comments"></i> Konsultasi Gratis</a>
        </aside>
    </div>
</section>

<?php if ($terkait) : ?>
<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-head"><h2>Pelatihan Terkait</h2></div>
        <div class="hx-grid g3">
            <?php foreach ($terkait as $r) : ?>
                <article class="hx-card rv"><a class="thumb" href="<?= base_url('training/' . $r['slug_training']) ?>"><img src="<?= img_training($r['gambar']) ?>" alt="<?= html_escape($r['judul_training']) ?>" width="600" height="800" loading="lazy" decoding="async"></a>
                    <div class="body"><h3><a href="<?= base_url('training/' . $r['slug_training']) ?>"><?= html_escape($r['judul_training']) ?></a></h3><p><?= html_escape($r['ringkasan']) ?></p></div></article>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
