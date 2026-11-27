<?php
$a = $artikel;
$url = base_url('Artikel/Detail/' . (int) $a['id_artikel']);
$judul = (string) $a['judul_artikel'];
$enc = rawurlencode($url);
?>
<div class="hx-progress" aria-hidden="true"></div>
<article>
    <header class="hx-container hx-post-head">
        <nav class="hx-crumbs" aria-label="breadcrumb" style="justify-content:center;color:var(--muted)">
            <a href="<?= base_url() ?>" style="color:var(--muted)">Beranda</a><span>/</span><a href="<?= base_url('Artikel') ?>" style="color:var(--muted)">Artikel</a>
        </nav>
        <?php if (!empty($a['nama_kategori'])) : ?><a class="hx-kat" style="margin-top:18px" href="<?= base_url('Artikel?kategori=' . (int) $a['kategori_artikel']) ?>"><?= html_escape($a['nama_kategori']) ?></a><?php endif; ?>
        <h1><?= html_escape($judul) ?></h1>
        <div class="hx-ameta">
            <?php if (!empty($a['nama'])) : ?><span><i class="far fa-user"></i><?= html_escape($a['nama']) ?></span><?php endif; ?>
            <?php if (!empty($a['tgl_pub_artikel']) && $a['tgl_pub_artikel'] !== '0000-00-00') : ?><span><i class="far fa-calendar"></i><time datetime="<?= html_escape($a['tgl_pub_artikel']) ?>"><?= tgl_pendek($a['tgl_pub_artikel']) ?></time></span><?php endif; ?>
            <span><i class="far fa-clock"></i><?= waktu_baca($a['konten_artikel']) ?> menit baca</span>
        </div>
    </header>

    <div class="hx-container">
        <figure class="hx-post-cover"><img src="<?= artikel_img($a, 'banner') ?>" alt=""></figure>
        <div class="hx-prose">
            <?php /* konten HTML dari editor admin (perilaku existing dipertahankan) */ echo $a['konten_artikel']; ?>
        </div>
        <footer class="hx-post-foot">
            <a class="hx-link" href="<?= base_url('Artikel') ?>"><i class="fas fa-arrow-left"></i> Semua artikel</a>
            <div class="hx-share">
                <span>Bagikan</span>
                <a href="https://wa.me/?text=<?= rawurlencode($judul . ' ' . $url) ?>" target="_blank" rel="noopener" aria-label="Bagikan ke WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= $enc ?>" target="_blank" rel="noopener" aria-label="Bagikan ke LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="https://www.facebook.com/sharer/sharer.php?u=<?= $enc ?>" target="_blank" rel="noopener" aria-label="Bagikan ke Facebook"><i class="fab fa-facebook-f"></i></a>
                <button type="button" data-copy="<?= html_escape($url) ?>" aria-label="Salin tautan"><i class="fas fa-link"></i></button>
            </div>
        </footer>
    </div>
</article>

<?php if (!empty($terkait)) : ?>
<section class="hx-section alt" style="margin-top:80px">
    <div class="hx-container">
        <div class="hx-head4"><div><span class="hx-eyebrow">Baca juga</span><h2>Artikel terkait</h2></div><a class="hx-link" href="<?= base_url('Artikel') ?>">Semua artikel <i class="fas fa-arrow-right"></i></a></div>
        <div class="hx-agrid">
            <?php foreach ($terkait as $t) : ?>
                <a class="hx-acard" href="<?= base_url('Artikel/Detail/' . (int) $t['id_artikel']) ?>">
                    <div class="img"><img src="<?= artikel_img($t) ?>" alt="" loading="lazy"></div>
                    <span class="hx-kat"><?= html_escape($t['nama_kategori'] ?: 'Artikel') ?></span>
                    <h3><?= html_escape($t['judul_artikel']) ?></h3>
                    <div class="hx-ameta"><span><i class="far fa-calendar"></i><?= tgl_pendek($t['tgl_pub_artikel']) ?></span></div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($iklan_besar)) : ?>
<section class="hx-section" style="padding:56px 0">
    <div class="hx-container hx-ads" style="max-width:1000px">
        <?php foreach ($iklan_besar as $iklan) : ?>
            <a href="<?= html_escape($iklan->link_ads) ?>" target="_blank" rel="noopener sponsored"><img src="<?= base_url('uploads/img/iklan/' . rawurlencode($iklan->img_ads)) ?>" alt="Iklan sponsor" loading="lazy"></a>
        <?php endforeach; ?>
    </div>
</section>
<?php endif; ?>
