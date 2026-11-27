<?php
$q = function ($extra) use ($keyword, $kat_aktif) {
    $p = array_filter(array_merge(['kategori' => $kat_aktif ?: null, 'keyword' => $keyword !== '' ? $keyword : null], $extra), function ($v) { return $v !== null && $v !== '' && $v !== 0; });
    return base_url('Artikel') . ($p ? '?' . http_build_query($p) : '');
};
$link = function ($a) { return base_url('Artikel/Detail/' . (int) $a['id_artikel']); };
$tgl = function ($a) { return tgl_pendek($a['tgl_pub_artikel'] ?? ''); };
$featured = ($page === 1 && $keyword === '' && !$kat_aktif && $artikel) ? array_shift($artikel) : null;
?>
<section class="hx-section" style="padding-top:56px">
    <div class="hx-container">
        <div class="hx-art-tools">
            <nav class="hx-chips" aria-label="Kategori artikel">
                <a href="<?= base_url('Artikel') . ($keyword !== '' ? '?keyword=' . rawurlencode($keyword) : '') ?>" class="<?= $kat_aktif ? '' : 'on' ?>" <?= $kat_aktif ? '' : 'aria-current="page"' ?>>Semua</a>
                <?php foreach ($kategori as $k) : $on = (int) $k['id_kategori'] === $kat_aktif; ?>
                    <a href="<?= $q(['kategori' => (int) $k['id_kategori'], 'page' => null]) ?>" class="<?= $on ? 'on' : '' ?>" <?= $on ? 'aria-current="page"' : '' ?>><?= html_escape($k['nama_kategori']) ?> <small><?= (int) $k['jumlah'] ?></small></a>
                <?php endforeach; ?>
            </nav>
            <form class="hx-search" action="<?= base_url('Artikel') ?>" method="get" role="search">
                <?php if ($kat_aktif) : ?><input type="hidden" name="kategori" value="<?= (int) $kat_aktif ?>"><?php endif; ?>
                <i class="fas fa-search" aria-hidden="true"></i>
                <label for="art-q" class="sr-only">Cari artikel</label>
                <input id="art-q" type="search" name="keyword" placeholder="Cari artikel…" value="<?= html_escape($keyword) ?>">
                <button type="submit">Cari</button>
            </form>
        </div>

        <?php if ($keyword !== '' || $kat_aktif) : ?>
            <p style="color:var(--muted);margin:-12px 0 28px" aria-live="polite"><?= (int) $total ?> artikel ditemukan<?= $keyword !== '' ? ' untuk “<b style="color:var(--ink)">' . html_escape($keyword) . '</b>”' : '' ?>. <a href="<?= base_url('Artikel') ?>">Reset filter</a></p>
        <?php endif; ?>

        <?php if ($featured) : ?>
            <a class="hx-feat" href="<?= $link($featured) ?>">
                <div class="img"><img src="<?= artikel_img($featured, 'banner') ?>" alt="" loading="eager"></div>
                <div>
                    <span class="hx-kat"><?= html_escape($featured['nama_kategori'] ?: 'Artikel') ?></span>
                    <h2><?= html_escape($featured['judul_artikel']) ?></h2>
                    <p><?= html_escape(artikel_ringkas($featured['konten_artikel'], 220)) ?></p>
                    <div class="hx-ameta"><span><i class="far fa-calendar"></i><?= $tgl($featured) ?></span><?php if (!empty($featured['nama'])) : ?><span><i class="far fa-user"></i><?= html_escape($featured['nama']) ?></span><?php endif; ?><span><i class="far fa-clock"></i><?= waktu_baca($featured['konten_artikel']) ?> menit baca</span></div>
                </div>
            </a>
        <?php endif; ?>

        <?php if ($artikel) : ?>
            <div class="hx-agrid">
                <?php foreach ($artikel as $a) : ?>
                    <a class="hx-acard" href="<?= $link($a) ?>">
                        <div class="img"><img src="<?= artikel_img($a) ?>" alt="" loading="lazy"></div>
                        <span class="hx-kat"><?= html_escape($a['nama_kategori'] ?: 'Artikel') ?></span>
                        <h3><?= html_escape($a['judul_artikel']) ?></h3>
                        <p><?= html_escape(artikel_ringkas($a['konten_artikel'], 130)) ?></p>
                        <div class="hx-ameta"><span><i class="far fa-calendar"></i><?= $tgl($a) ?></span><span><i class="far fa-clock"></i><?= waktu_baca($a['konten_artikel']) ?> mnt</span></div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php elseif (!$featured) : ?>
            <div class="hx-empty">
                <i class="far fa-newspaper" aria-hidden="true"></i>
                <?php if ($keyword !== '' || $kat_aktif) : ?>
                    <p>Tidak ada artikel yang cocok dengan pencarian Anda. Coba kata kunci lain atau lihat semua artikel.</p>
                    <a class="hx-btn outline sm" href="<?= base_url('Artikel') ?>">Lihat semua artikel</a>
                <?php else : ?>
                    <p>Belum ada artikel yang dipublikasikan. Sementara itu, jelajahi program pelatihan kami.</p>
                    <a class="hx-btn outline sm" href="<?= base_url('training') ?>">Lihat pelatihan</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($pages > 1) : ?>
            <nav class="hx-pager" aria-label="Halaman artikel">
                <?php if ($page > 1) : ?><a href="<?= $q(['page' => $page - 1]) ?>" aria-label="Halaman sebelumnya"><i class="fas fa-chevron-left"></i></a><?php endif; ?>
                <?php for ($i = 1; $i <= $pages; $i++) : if ($i === 1 || $i === $pages || abs($i - $page) <= 1) : ?>
                    <?= $i === $page ? '<span class="on" aria-current="page">' . $i . '</span>' : '<a href="' . $q(['page' => $i > 1 ? $i : null]) . '">' . $i . '</a>' ?>
                <?php elseif (abs($i - $page) === 2) : ?><span aria-hidden="true">…</span><?php endif; endfor; ?>
                <?php if ($page < $pages) : ?><a href="<?= $q(['page' => $page + 1]) ?>" aria-label="Halaman berikutnya"><i class="fas fa-chevron-right"></i></a><?php endif; ?>
            </nav>
        <?php endif; ?>

        <?php if (!empty($iklan_kecil)) : ?>
            <aside class="hx-ads" aria-label="Sponsor" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));margin-top:64px">
                <?php foreach ($iklan_kecil as $iklan) : ?>
                    <a href="<?= html_escape($iklan->link_ads) ?>" target="_blank" rel="noopener sponsored"><img src="<?= base_url('uploads/img/iklan/' . rawurlencode($iklan->img_ads)) ?>" alt="Iklan sponsor" loading="lazy"></a>
                <?php endforeach; ?>
            </aside>
        <?php endif; ?>
    </div>
</section>
