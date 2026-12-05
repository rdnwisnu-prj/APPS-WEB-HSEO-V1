<?php
$base = $kategori_aktif ? base_url('training/kategori/' . $kategori_aktif['slug_kategori']) : base_url('training');
$qs = function ($p) use ($keyword) { return '?' . http_build_query(array_filter(['q' => $keyword, 'page' => $p > 1 ? $p : null])); };
?>
<section class="hx-section">
    <div class="hx-container">
        <div class="hx-toolbar">
            <div class="hx-chips" style="margin:0">
                <a class="hx-chip <?= !$kategori_aktif ? 'on' : '' ?>" href="<?= base_url('training') ?>">Semua</a>
                <?php foreach ($menu_kategori as $k) : ?>
                    <a class="hx-chip <?= ($kategori_aktif && $kategori_aktif['id_kategori'] == $k['id_kategori']) ? 'on' : '' ?>" href="<?= base_url('training/kategori/' . $k['slug_kategori']) ?>"><?= html_escape($k['nama_kategori']) ?></a>
                <?php endforeach; ?>
            </div>
            <form class="hx-search" method="get" action="<?= $base ?>">
                <i class="fas fa-search"></i><input class="hx-input" type="search" name="q" value="<?= html_escape($keyword) ?>" placeholder="Cari pelatihan…">
            </form>
        </div>
        <p style="color:var(--muted)"><?= (int) $total ?> pelatihan ditemukan<?= $keyword !== '' ? ' untuk "' . html_escape($keyword) . '"' : '' ?>.</p>

        <?php if (!$trainings) : ?>
            <div class="hx-alert ok">Belum ada pelatihan yang cocok. Coba kata kunci lain.</div>
        <?php endif; ?>
        <div class="hx-grid g3">
            <?php foreach ($trainings as $t) : $h = harga_training($t); ?>
                <article class="hx-card rv">
                    <a class="thumb" href="<?= base_url('training/' . $t['slug_training']) ?>">
                        <img src="<?= img_training($t['gambar']) ?>" alt="<?= html_escape($t['judul_training']) ?>" width="600" height="800" loading="lazy" decoding="async">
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

        <?php if ($total_page > 1) : ?>
            <nav class="hx-pager" aria-label="Halaman">
                <?php if ($page > 1) : ?><a href="<?= $base . $qs($page - 1) ?>">&laquo;</a><?php endif; ?>
                <?php for ($i = 1; $i <= $total_page; $i++) : ?>
                    <?= $i == $page ? '<span class="on">' . $i . '</span>' : '<a href="' . $base . $qs($i) . '">' . $i . '</a>' ?>
                <?php endfor; ?>
                <?php if ($page < $total_page) : ?><a href="<?= $base . $qs($page + 1) ?>">&raquo;</a><?php endif; ?>
            </nav>
        <?php endif; ?>
    </div>
</section>
