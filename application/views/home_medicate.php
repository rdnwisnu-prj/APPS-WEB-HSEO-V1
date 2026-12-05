<?php
$hero = $banner_hero[0] ?? ['judul' => 'Pelatihan K3 Bersertifikat', 'subjudul' => '', 'label_tombol' => 'Lihat Jadwal', 'link' => 'jadwal'];
$url = function ($l) { return preg_match('#^https?://#', (string) $l) ? $l : base_url(ltrim((string) $l, '/')); };
$ikon = ['k3-umum' => 'fa-hard-hat', 'k3-kimia' => 'fa-flask', 'k3-listrik' => 'fa-bolt', 'k3-ruang-terbatas' => 'fa-border-all', 'penanggulangan-kebakaran' => 'fa-fire-extinguisher', 'kesehatan-kerja' => 'fa-heartbeat', 'konstruksi' => 'fa-building', 'offshore' => 'fa-ship'];
$slides = $banner_hero ?: [$hero];
$bg = function ($sl) { return !empty($sl['gambar']) ? base_url('uploads/img/banner/' . $sl['gambar']) : ''; };
// Background foto per slide: gambar banner dari admin, jika kosong pakai foto kegiatan bergantian.
$nama = !empty($konfig['nama_web']) ? $konfig['nama_web'] : 'Cakra Training Center';
// Foto kegiatan hero: SATU-satunya tempat rujukan. Ganti placeholder dengan menaruh
// assets/hseo/img/banner/kegiatan-1.(webp|jpg|jpeg|png) dan kegiatan-2.(...) - otomatis dipakai.
$foto_kegiatan = [];
foreach ([1, 2] as $n) {
    $file = 'kegiatan-' . $n . '.svg';
    foreach (['webp', 'jpg', 'jpeg', 'png'] as $ext) {
        if (is_file(FCPATH . 'assets/hseo/img/banner/kegiatan-' . $n . '.' . $ext)) { $file = 'kegiatan-' . $n . '.' . $ext; break; }
    }
    $foto_kegiatan[$n] = base_url('assets/hseo/img/banner/' . $file);
}
$alasan = [
    ['fa-certificate', 'Sertifikat resmi & diakui', 'Program bersertifikat Kemnaker RI dan BNSP sesuai regulasi K3 yang berlaku di Indonesia.'],
    ['fa-user-tie', 'Instruktur praktisi', 'Materi dibawakan praktisi K3 berpengalaman lapangan, bukan sekadar teori di kelas.'],
    ['fa-calendar-check', 'Jadwal batch fleksibel', 'Batch reguler setiap bulan, kelas offline maupun online, plus opsi in-house untuk perusahaan.'],
    ['fa-headset', 'Pendampingan sampai lulus', 'Tim kami membantu berkas, ujian, hingga penerbitan sertifikat dan lisensi.'],
];
?>
<section class="hx-slider hx-hero4 hx-hero5" id="hx-slider" aria-roledescription="carousel" aria-label="Sorotan <?= html_escape($nama) ?>">
    <div class="hx-slides">
        <?php foreach ($slides as $si => $sl) : ?>
            <div class="hx-slide">
                <div class="hx-par-bg" data-parallax="0.35" style="background-image:url('<?= html_escape($bg($sl) ?: $foto_kegiatan[$si % 2 + 1]) ?>')" aria-hidden="true"></div>
                <div class="hx-deco" aria-hidden="true"></div>
                <div class="hx-container hx-hero-grid" data-parallax-fg>
                    <div class="hx-hero-copy">
                        <div class="badges"><span class="hx-pill"><i class="fas fa-certificate"></i> PJK3 Resmi Kemnaker RI</span><span class="hx-pill"><i class="fas fa-award"></i> Sertifikasi BNSP</span></div>
                        <h1><?= html_escape($sl['judul']) ?></h1>
                        <?php if (!empty($sl['subjudul'])) : ?><p><?= html_escape($sl['subjudul']) ?></p><?php endif; ?>
                        <div class="hx-cta">
                            <a class="hx-btn primary" href="<?= $url($sl['link'] ?: 'jadwal') ?>"><i class="fas fa-calendar-alt"></i> <?= html_escape($sl['label_tombol'] ?: 'Lihat Jadwal') ?></a>
                            <a class="hx-btn ghost" href="<?= base_url('daftar') ?>">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (count($slides) > 1) : ?>
        <button class="hx-sl-nav prev" type="button" aria-label="Slide sebelumnya"><i class="fas fa-chevron-left"></i></button>
        <button class="hx-sl-nav next" type="button" aria-label="Slide berikutnya"><i class="fas fa-chevron-right"></i></button>
        <div class="hx-dots"><?php foreach ($slides as $i => $_) : ?><button type="button" aria-label="Slide <?= $i + 1 ?>" class="<?= $i ? '' : 'on' ?>"></button><?php endforeach; ?></div>
    <?php endif; ?>
</section>

<?php if ($statistik) : ?>
<section class="hx-stats4" aria-label="Capaian">
    <div class="hx-container"><div class="box">
        <?php foreach ($statistik as $s) : ?>
            <div class="hx-stat"><b data-count="<?= (int) $s['nilai'] ?>" data-suffix="<?= html_escape($s['akhiran']) ?>"><?= number_format((int) $s['nilai'], 0, ',', '.') . html_escape($s['akhiran']) ?></b><span><?= html_escape($s['label']) ?></span></div>
        <?php endforeach; ?>
    </div></div>
</section>
<?php endif; ?>

<section class="hx-section hx-upcoming">
    <div class="hx-container">
        <div class="hx-head4 rv">
            <div><span class="hx-eyebrow">Jadwal Terdekat</span><h2>Batch yang segera dibuka</h2></div>
            <a class="hx-link" href="<?= base_url('jadwal') ?>">Semua jadwal <i class="fas fa-arrow-right"></i></a>
        </div>
        <?php if ($jadwal_terdekat) : ?>
        <ol class="hx-batches">
            <?php foreach (array_slice($jadwal_terdekat, 0, 6) as $j) : $t = strtotime($j['tgl_mulai']); $sisa = $j['kuota'] ? max(0, $j['kuota'] - $j['terisi']) : null; ?>
                <li class="hx-batch rv">
                    <time class="d" datetime="<?= html_escape($j['tgl_mulai']) ?>"><b><?= date('d', $t) ?></b><span><?= html_escape(substr(tgl_pendek($j['tgl_mulai']), strpos(tgl_pendek($j['tgl_mulai']), ' ') + 1)) ?></span></time>
                    <div class="info">
                        <small><?= html_escape($j['nama_kategori']) ?></small>
                        <h3><a href="<?= base_url('training/' . $j['slug_training']) ?>"><?= html_escape($j['judul_training']) ?></a></h3>
                        <p><span><i class="far fa-calendar"></i> <?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></span><span><i class="fas fa-map-marker-alt"></i> <?= html_escape($j['lokasi'] ?: 'Lokasi menyusul') ?></span></p>
                    </div>
                    <div class="act">
                        <?php if ($sisa !== null) : ?><span class="hx-seat <?= $sisa <= 5 ? 'low' : '' ?>"><?= $sisa ? $sisa . ' kursi tersisa' : 'Kuota penuh' ?></span><?php endif; ?>
                        <a class="hx-btn primary sm" href="<?= base_url('daftar?jadwal=' . $j['id_jadwal']) ?>">Daftar</a>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
        <?php else : ?>
            <div class="hx-empty"><i class="far fa-calendar-alt"></i><p>Jadwal batch baru sedang disusun. Hubungi kami untuk info terbaru atau kelas in-house.</p><a class="hx-btn outline sm" href="<?= base_url('kontak') ?>">Hubungi Kami</a></div>
        <?php endif; ?>
    </div>
</section>

<section class="hx-why" aria-labelledby="why-title">
    <div class="hx-container">
        <div class="intro rv">
            <span class="hx-eyebrow">Kenapa <?= html_escape($nama) ?></span>
            <h2 id="why-title">Pelatihan yang berujung pada kompetensi, bukan sekadar sertifikat.</h2>
            <p>Dari pemilihan program hingga sertifikat terbit, setiap tahap kami dampingi agar peserta benar-benar siap bekerja lebih aman.</p>
            <a class="hx-btn primary" href="<?= base_url('tentang-kami') ?>">Tentang <?= html_escape($nama) ?> <i class="fas fa-arrow-right"></i></a>
        </div>
        <ul class="hx-why-grid">
            <?php foreach ($alasan as $i => $a) : ?>
                <li class="rv">
                    <span class="ico"><i class="fas <?= $a[0] ?>" aria-hidden="true"></i></span>
                    <h3><?= $a[1] ?></h3>
                    <p><?= $a[2] ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<section class="hx-section alt" aria-labelledby="pop-title">
    <div class="hx-container">
        <div class="hx-head4 rv">
            <div><span class="hx-eyebrow">Program Unggulan</span><h2 id="pop-title">Pelatihan paling diminati</h2></div>
            <a class="hx-link" href="<?= base_url('training') ?>">Lihat semua pelatihan <i class="fas fa-arrow-right"></i></a>
        </div>
        <?php if ($training_unggulan) : ?>
        <div class="hx-grid g3">
            <?php foreach ($training_unggulan as $t) : $h = harga_training($t); ?>
                <article class="hx-card hx-pcard rv">
                    <a class="thumb" href="<?= base_url('training/' . $t['slug_training']) ?>" tabindex="-1" aria-hidden="true">
                        <img src="<?= img_training($t['gambar']) ?>" alt="<?= html_escape($t['judul_training']) ?>" width="600" height="800" loading="lazy" decoding="async">
                        <?php if ($h && $h['earlybird']) : ?><span class="tag">Early Bird</span><?php endif; ?>
                    </a>
                    <div class="body">
                        <span class="hx-badge"><?= html_escape($t['nama_kategori']) ?></span>
                        <h3><a href="<?= base_url('training/' . $t['slug_training']) ?>"><?= html_escape($t['judul_training']) ?></a></h3>
                        <?php if (!empty($t['ringkasan'])) : ?><p><?= html_escape($t['ringkasan']) ?></p><?php endif; ?>
                        <div class="hx-meta"><span><i class="far fa-clock"></i><?= html_escape($t['durasi'] ?: '-') ?></span><?php if (!empty($t['sertifikasi'])) : ?><span><i class="fas fa-certificate"></i><?= html_escape($t['sertifikasi']) ?></span><?php endif; ?><span><i class="fas fa-laptop-house"></i><?= html_escape(ucfirst((string) $t['metode'])) ?></span></div>
                        <div class="foot">
                            <div class="hx-price"><?php if ($h) : ?><?php if ($h['earlybird']) : ?><s><?= rupiah($h['normal']) ?></s><?php endif; ?><?= rupiah($h['aktif']) ?><?php else : ?><small>Hubungi kami</small><?php endif; ?></div>
                            <a class="hx-btn dark sm" href="<?= base_url('training/' . $t['slug_training']) ?>" aria-label="Detail <?= html_escape($t['judul_training']) ?>">Detail</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?php else : ?>
            <div class="hx-empty"><i class="fas fa-user-check" aria-hidden="true"></i><p>Semua kelas unggulan sedang penuh. Lihat program lain atau hubungi kami untuk batch berikutnya.</p><a class="hx-btn outline sm" href="<?= base_url('training') ?>">Lihat semua pelatihan</a></div>
        <?php endif; ?>
    </div>
</section>

<?php if ($menu_kategori) : ?>
<section class="hx-section">
    <div class="hx-container">
        <div class="hx-head4 rv"><div><span class="hx-eyebrow">Kategori Pelatihan</span><h2>Program sesuai kebutuhan industri Anda</h2></div><p>Pilih bidang K3 yang relevan dengan pekerjaan dan regulasi di perusahaan Anda.</p></div>
        <div class="hx-cats">
            <?php foreach ($menu_kategori as $k) : ?>
                <a class="hx-cat rv" href="<?= base_url('training/kategori/' . $k['slug_kategori']) ?>">
                    <span class="ico"><i class="fas <?= $ikon[$k['slug_kategori']] ?? 'fa-shield-alt' ?>" aria-hidden="true"></i></span>
                    <span class="tx"><b><?= html_escape($k['nama_kategori']) ?></b><?php if (!empty($k['deskripsi_kategori'])) : ?><small><?= html_escape($k['deskripsi_kategori']) ?></small><?php endif; ?></span>
                    <i class="fas fa-arrow-right go" aria-hidden="true"></i>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $eb = $banner_earlybird[0] ?? null; if ($eb) : ?>
<section class="hx-section" style="padding-bottom:0">
    <div class="hx-container"><div class="hx-promo rv">
        <div><h3><i class="fas fa-bolt" style="color:var(--yellow)"></i> <?= html_escape($eb['judul']) ?></h3><p><?= html_escape($eb['subjudul']) ?></p></div>
        <a class="hx-btn primary" href="<?= $url($eb['link'] ?: 'daftar') ?>"><?= html_escape($eb['label_tombol'] ?: 'Daftar Sekarang') ?></a>
    </div></div>
</section>
<?php endif; ?>

<?php if ($testimonial) : ?>
<section class="hx-section">
    <div class="hx-container">
        <div class="hx-head4 rv"><div><span class="hx-eyebrow">Testimoni</span><h2>Apa kata peserta kami</h2></div></div>
        <div class="hx-grid g3">
            <?php foreach ($testimonial as $q) : $r = max(0, min(5, (int) $q['rating'])); ?>
                <figure class="hx-quote rv">
                    <div class="hx-stars" role="img" aria-label="Rating <?= $r ?> dari 5"><?= str_repeat('★', $r) . str_repeat('☆', 5 - $r) ?></div>
                    <blockquote><?= html_escape($q['isi']) ?></blockquote>
                    <figcaption class="hx-who">
                        <div class="hx-av"><?php if ($q['foto']) : ?><img src="<?= base_url('uploads/img/testimonial/' . $q['foto']) ?>" alt=""><?php else : ?><?= html_escape(strtoupper(substr($q['nama'], 0, 1))) ?><?php endif; ?></div>
                        <div><b><?= html_escape($q['nama']) ?></b><span><?= html_escape(trim($q['jabatan'] . ', ' . $q['perusahaan'], ', ')) ?></span></div>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $pr = $banner_promo[0] ?? null; ?>
<section class="hx-section" style="padding-top:<?= $testimonial ? '0' : '96px' ?>">
    <div class="hx-container"><div class="hx-cta4 rv">
        <div>
            <h2><?= html_escape($pr['judul'] ?? 'Butuh pelatihan K3 untuk tim Anda?') ?></h2>
            <p><?= html_escape($pr['subjudul'] ?? 'Konsultasikan kebutuhan sertifikasi, jadwal, dan kelas in-house bersama tim kami.') ?></p>
        </div>
        <div class="btns">
            <a class="hx-btn primary" href="<?= $url(($pr['link'] ?? '') ?: 'kontak') ?>"><?= html_escape(($pr['label_tombol'] ?? '') ?: 'Konsultasi Gratis') ?></a>
            <a class="hx-btn ghost" href="<?= base_url('jadwal') ?>">Lihat Jadwal</a>
        </div>
    </div></div>
</section>
