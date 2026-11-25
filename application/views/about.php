<section class="hx-section">
    <div class="hx-container">
        <div class="hx-grid g2" style="align-items:center;gap:48px">
            <div class="rv">
                <span class="hx-eyebrow">Tentang Kami</span>
                <h2 style="font-size:2rem"><?= html_escape($about['title_sec']) ?></h2>
                <div><?= $about['detail_about'] ?></div>
                <div style="margin-top:24px"><a class="hx-btn primary" href="<?= base_url('jadwal') ?>">Lihat Jadwal</a> <a class="hx-btn outline" href="<?= base_url('kontak') ?>">Hubungi Kami</a></div>
            </div>
            <div class="rv">
                <div class="hx-card" style="padding:28px"><h3><i class="fas fa-eye" style="color:var(--green)"></i> Visi</h3><div><?= $about['visi'] ?></div></div>
                <div class="hx-card" style="padding:28px;margin-top:18px"><h3><i class="fas fa-bullseye" style="color:var(--green)"></i> Misi</h3><div><?= $about['misi'] ?></div></div>
            </div>
        </div>
    </div>
</section>
<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-head center"><span class="hx-eyebrow">Mengapa Kami</span><h2>Mitra pelatihan K3 yang dapat diandalkan</h2></div>
        <div class="hx-grid g3">
            <div class="hx-tile rv"><div class="ico"><i class="fas fa-certificate"></i></div><h3>PJK3 Resmi</h3><p>Ditunjuk resmi Kemnaker RI sebagai penyedia jasa K3.</p></div>
            <div class="hx-tile rv"><div class="ico"><i class="fas fa-chalkboard-teacher"></i></div><h3>Instruktur Praktisi</h3><p>Dibawakan praktisi dengan pengalaman industri nyata.</p></div>
            <div class="hx-tile rv"><div class="ico"><i class="fas fa-calendar-check"></i></div><h3>Jadwal Fleksibel</h3><p>Batch rutin, offline, online, maupun in-house untuk perusahaan.</p></div>
        </div>
    </div>
</section>
