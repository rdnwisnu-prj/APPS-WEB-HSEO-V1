<?php
$hero = $banner_hero[0] ?? ['judul' => 'Pelatihan K3 Bersertifikat', 'subjudul' => '', 'label_tombol' => 'Lihat Jadwal', 'link' => 'jadwal'];
$url = function ($l) { return preg_match('#^https?://#', (string) $l) ? $l : base_url(ltrim((string) $l, '/')); };
$ikon = ['k3-umum' => 'fa-hard-hat', 'k3-kimia' => 'fa-flask', 'k3-listrik' => 'fa-bolt', 'k3-ruang-terbatas' => 'fa-border-all', 'penanggulangan-kebakaran' => 'fa-fire-extinguisher', 'kesehatan-kerja' => 'fa-heartbeat', 'konstruksi' => 'fa-building', 'offshore' => 'fa-ship'];
?>
<?php
$slides = $banner_hero ?: [$hero];
$bg = function ($sl) { return !empty($sl['gambar']) ? base_url('uploads/img/banner/' . $sl['gambar']) : ''; };
?>
<section class="hx-slider" id="hx-slider" aria-roledescription="carousel" aria-label="Sorotan HSEO">
    <div class="hx-slides">
        <?php foreach ($slides as $sl) : ?>
            <div class="hx-slide" style="<?= $bg($sl) ? "background-image:url('" . html_escape($bg($sl)) . "')" : 'background:linear-gradient(135deg,var(--navy),var(--navy-2))' ?>">
                <div class="hx-container">
                    <div class="badges"><span class="hx-pill"><i class="fas fa-certificate"></i> PJK3 Resmi Kemnaker RI</span> <span class="hx-pill"><i class="fas fa-award"></i> Sertifikasi BNSP</span></div>
                    <h1><?= html_escape($sl['judul']) ?></h1>
                    <p><?= html_escape($sl['subjudul']) ?></p>
                    <div class="hx-cta">
                        <a class="hx-btn primary" href="<?= $url($sl['link'] ?: 'jadwal') ?>"><i class="fas fa-calendar-alt"></i> <?= html_escape($sl['label_tombol'] ?: 'Lihat Jadwal') ?></a>
                        <a class="hx-btn ghost" href="<?= base_url('daftar') ?>">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1) : ?>
        <button class="hx-sl-nav prev" type="button" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></button>
        <button class="hx-sl-nav next" type="button" aria-label="Berikutnya"><i class="fas fa-chevron-right"></i></button>
        <div class="hx-dots"><?php foreach ($slides as $i => $_) : ?><button type="button" aria-label="Slide <?= $i + 1 ?>" class="<?= $i ? '' : 'on' ?>"></button><?php endforeach; ?></div>
    <?php endif; ?>
</section>

<section class="hx-section alt" style="padding:56px 0">
    <div class="hx-container">
        <div class="hx-head rv" style="margin-bottom:24px"><span class="hx-eyebrow">Jadwal Terdekat</span><h2>Batch yang segera dibuka</h2></div>
        <div class="hx-grid g4">
            <?php foreach (array_slice($jadwal_terdekat, 0, 4) as $j) : $t = strtotime($j['tgl_mulai']); ?>
                <a class="hx-tile rv" href="<?= base_url('training/' . $j['slug_training']) ?>">
                    <h3><?= html_escape($j['judul_training']) ?></h3>
                    <p><i class="far fa-calendar"></i> <?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?><br><i class="fas fa-map-marker-alt"></i> <?= html_escape($j['lokasi']) ?></p>
                </a>
            <?php endforeach; ?>
            <?php if (!$jadwal_terdekat) : ?><p style="color:var(--muted)">Jadwal baru segera hadir.</p><?php endif; ?>
        </div>
    </div>
</section>

<?php if ($statistik) : ?>
<section class="hx-stats">
    <div class="hx-container"><div class="box">
        <?php foreach ($statistik as $s) : ?>
            <div class="hx-stat"><b data-count="<?= (int) $s['nilai'] ?>" data-suffix="<?= html_escape($s['akhiran']) ?>">0</b><span><?= html_escape($s['label']) ?></span></div>
        <?php endforeach; ?>
    </div></div>
</section>
<?php endif; ?>

<section class="hx-section">
    <div class="hx-container">
        <div class="hx-head center rv"><span class="hx-eyebrow">Kategori Pelatihan</span><h2>Program sesuai kebutuhan industri Anda</h2><p>Pilih bidang K3 yang relevan dengan pekerjaan dan regulasi di perusahaan Anda.</p></div>
        <div class="hx-grid g4">
            <?php foreach ($menu_kategori as $k) : ?>
                <a class="hx-tile rv" href="<?= base_url('training/kategori/' . $k['slug_kategori']) ?>">
                    <div class="ico"><i class="fas <?= $ikon[$k['slug_kategori']] ?? 'fa-shield-alt' ?>"></i></div>
                    <h3><?= html_escape($k['nama_kategori']) ?></h3>
                    <p><?= html_escape($k['deskripsi_kategori']) ?></p>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-head rv"><span class="hx-eyebrow">Program Unggulan</span><h2>Pelatihan paling diminati</h2><p>Ahli K3 Umum, Auditor SMK3, AK3 Konstruksi, K3 Listrik, Scaffolding, Offshore, dan lainnya.</p></div>
        <div class="hx-grid g3">
            <?php foreach ($training_unggulan as $t) : $h = harga_training($t); ?>
                <article class="hx-card rv">
                    <a class="thumb" href="<?= base_url('training/' . $t['slug_training']) ?>">
                        <img src="<?= img_training($t['gambar']) ?>" alt="<?= html_escape($t['judul_training']) ?>" loading="lazy">
                        <?php if ($h && $h['earlybird']) : ?><span class="tag">Early Bird</span><?php endif; ?>
                    </a>
                    <div class="body">
                        <span class="hx-badge"><?= html_escape($t['nama_kategori']) ?></span>
                        <h3><a href="<?= base_url('training/' . $t['slug_training']) ?>"><?= html_escape($t['judul_training']) ?></a></h3>
                        <p><?= html_escape($t['ringkasan']) ?></p>
                        <div class="hx-meta"><span><i class="far fa-clock"></i><?= html_escape($t['durasi'] ?: '-') ?></span><span><i class="fas fa-certificate"></i><?= html_escape($t['sertifikasi']) ?></span><span><i class="fas fa-laptop-house"></i><?= ucfirst($t['metode']) ?></span></div>
                        <div class="foot">
                            <div class="hx-price"><?php if ($h) : ?><?php if ($h['earlybird']) : ?><s><?= rupiah($h['normal']) ?></s><?php endif; ?><?= rupiah($h['aktif']) ?><?php else : ?><small>Hubungi kami</small><?php endif; ?></div>
                            <a class="hx-btn dark sm" href="<?= base_url('training/' . $t['slug_training']) ?>">Detail</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div style="text-align:center;margin-top:36px"><a class="hx-btn outline" href="<?= base_url('training') ?>">Lihat Semua Pelatihan <i class="fas fa-arrow-right"></i></a></div>
    </div>
</section>

<section class="hx-section">
    <div class="hx-container">
        <div class="hx-head rv"><span class="hx-eyebrow">Jadwal Pelatihan</span><h2>Batch yang akan datang</h2></div>
        <div class="hx-tablewrap rv"><table class="hx-table">
            <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Lokasi</th><th>Sisa Kuota</th><th></th></tr></thead>
            <tbody>
            <?php foreach (array_slice($jadwal_terdekat, 0, 6) as $j) : $sisa = $j['kuota'] ? max(0, $j['kuota'] - $j['terisi']) : null; ?>
                <tr>
                    <td><a class="t" href="<?= base_url('training/' . $j['slug_training']) ?>"><?= html_escape($j['judul_training']) ?></a><br><small style="color:var(--muted)"><?= html_escape($j['nama_kategori']) ?></small></td>
                    <td><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></td>
                    <td><?= html_escape($j['lokasi']) ?></td>
                    <td><?= $sisa === null ? '-' : $sisa . ' kursi' ?></td>
                    <td style="text-align:right"><a class="hx-btn primary sm" href="<?= base_url('daftar?jadwal=' . $j['id_jadwal']) ?>">Daftar</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</section>

<?php $eb = $banner_earlybird[0] ?? null; if ($eb) : ?>
<section class="hx-section" style="padding-top:0">
    <div class="hx-container"><div class="hx-promo rv">
        <div><h3><i class="fas fa-bolt" style="color:var(--yellow)"></i> <?= html_escape($eb['judul']) ?></h3><p><?= html_escape($eb['subjudul']) ?></p></div>
        <a class="hx-btn primary" href="<?= $url($eb['link'] ?: 'daftar') ?>"><?= html_escape($eb['label_tombol'] ?: 'Daftar Sekarang') ?></a>
    </div></div>
</section>
<?php endif; ?>

<?php if ($testimonial) : ?>
<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-head center rv"><span class="hx-eyebrow">Testimoni</span><h2>Apa kata peserta kami</h2></div>
        <div class="hx-grid g3">
            <?php foreach ($testimonial as $q) : ?>
                <div class="hx-quote rv">
                    <div class="hx-stars"><?= str_repeat('★', (int) $q['rating']) . str_repeat('☆', 5 - (int) $q['rating']) ?></div>
                    <p><?= html_escape($q['isi']) ?></p>
                    <div class="hx-who">
                        <div class="hx-av"><?php if ($q['foto']) : ?><img src="<?= base_url('uploads/img/testimonial/' . $q['foto']) ?>" alt=""><?php else : ?><?= html_escape(strtoupper(substr($q['nama'], 0, 1))) ?><?php endif; ?></div>
                        <div><b><?= html_escape($q['nama']) ?></b><span><?= html_escape(trim($q['jabatan'] . ', ' . $q['perusahaan'], ', ')) ?></span></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $pr = $banner_promo[0] ?? null; if ($pr) : ?>
<section class="hx-section">
    <div class="hx-container"><div class="hx-promo rv" style="background:linear-gradient(120deg,var(--navy),var(--navy-2))">
        <div><h3><?= html_escape($pr['judul']) ?></h3><p><?= html_escape($pr['subjudul']) ?></p></div>
        <a class="hx-btn primary" href="<?= $url($pr['link'] ?: 'kontak') ?>"><?= html_escape($pr['label_tombol'] ?: 'Konsultasi') ?></a>
    </div></div>
</section>
<?php endif; ?>
