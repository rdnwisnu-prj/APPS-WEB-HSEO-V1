<?php
/*
 * Halaman Tentang Kami — sumber konten: dokumen "Company Profil HSEO".
 * Konten profil bersifat statis (legalitas, kebijakan) sehingga ditulis langsung di view.
 * Data $konfig (kontak) tetap dari Pengaturan Website.
 */
$legal = [
    ['Akta Pendirian Perusahaan', 'Akta Nomor 2, tanggal 7 April 2014, dibuat di hadapan Notaris Paulus Simamora, S.H.'],
    ['Akta Perubahan Terakhir', 'Akta Nomor 38, tanggal 4 September 2026, dibuat di hadapan Notaris Dra. Pitri Warsyam, S.H., M.M., M.H.'],
    ['SK Pengesahan Kemenkumham', 'Nomor AHU-0089578.AH.01.02.TAHUN 2026, tanggal 9 September 2026'],
    ['Nomor Induk Berusaha (NIB)', '9120307770658'],
    ['NPWP Perusahaan', '701167199435000'],
    ['BPJS Ketenagakerjaan', 'Nomor Kepesertaan 160000000041896'],
    ['Surat Keterangan Domisili Perusahaan', 'Nomor PM.05.04/38/KEL.JTM.2026, tanggal 25 Juni 2026'],
    ['Tanda Daftar Perusahaan (TDP)', '9120307770658'],
    ['Klasifikasi Baku Lapangan Usaha Indonesia (KBLI)', '78429 — Pelatihan Kerja Swasta Lainnya'],
];
$misi = [
    ['fa-chalkboard-teacher', 'Menyelenggarakan pelatihan dan pembinaan K3 yang berkualitas, profesional, dan relevan dengan kebutuhan industri.'],
    ['fa-hard-hat', 'Mendorong terciptanya budaya keselamatan dan kesehatan kerja melalui pengembangan kompetensi dan penerapan praktik kerja yang aman.'],
    ['fa-handshake', 'Menghadirkan layanan pelatihan yang inovatif serta membangun kemitraan strategis untuk mendukung peningkatan kualitas dan daya saing tenaga kerja.'],
];
$kebijakan = [
    ['Komitmen Mutu', 'Manajemen bertanggung jawab memastikan seluruh pelatihan dan pembinaan K3 dilaksanakan secara profesional, berkualitas, serta sesuai dengan peraturan dan kebutuhan industri.'],
    ['Keselamatan dan Kepuasan Pelanggan', 'Seluruh personel, instruktur, dan penyelenggara pelatihan bertanggung jawab menerapkan prinsip K3 serta memberikan pelayanan yang aman, responsif, dan berorientasi pada kepuasan pelanggan.'],
    ['Peningkatan Berkelanjutan', 'Manajemen bersama seluruh tim bertanggung jawab melakukan evaluasi, pengembangan kompetensi, dan perbaikan berkelanjutan untuk meningkatkan mutu layanan dan efektivitas pelatihan.'],
];
?>
<style>
.ab-intro{display:grid;grid-template-columns:1.1fr .9fr;gap:64px;align-items:start}
.ab-lead{font-family:'Plus Jakarta Sans',Inter,sans-serif;font-size:clamp(1.35rem,2.4vw,1.75rem);line-height:1.4;color:var(--ink);font-weight:700;letter-spacing:-.015em;margin:0 0 24px}
.ab-lead em{font-style:normal;color:var(--green)}
.ab-body p{margin:0 0 16px;max-width:62ch}
.ab-facts{border-left:3px solid var(--green);padding:4px 0 4px 28px;display:grid;gap:26px}
.ab-fact small{display:block;font-size:.75rem;font-weight:700;letter-spacing:.1em;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
.ab-fact b{display:block;color:var(--navy);font-size:1.08rem;line-height:1.35}
.ab-fact span{font-size:.9rem;color:var(--muted)}
.ab-pillars{display:flex;flex-wrap:wrap;gap:10px;margin-top:8px}
.ab-pillars span{padding:7px 14px;border-radius:999px;background:var(--green-l);color:var(--green-d);font-size:.85rem;font-weight:600}
.ab-tagline{background:var(--navy);color:#fff;position:relative;overflow:hidden;padding:56px 0}
.ab-tagline::before{content:"";position:absolute;inset:0;background:radial-gradient(600px 300px at 90% 0,rgba(30,158,90,.35),transparent 60%);pointer-events:none}
.ab-tagline .hx-container{position:relative;display:flex;align-items:center;justify-content:space-between;gap:24px;flex-wrap:wrap}
.ab-tagline p{margin:0;font-family:'Plus Jakarta Sans',Inter,sans-serif;font-weight:800;font-size:clamp(1.4rem,3vw,2.2rem);letter-spacing:-.02em;line-height:1.2}
.ab-tagline p span{color:var(--yellow)}
.ab-tagline small{color:#94a3b8;font-size:.8rem;letter-spacing:.14em;text-transform:uppercase;font-weight:700}
.ab-visi{display:grid;grid-template-columns:.8fr 1.2fr;gap:64px;align-items:start}
.ab-visi blockquote{margin:0;font-family:'Plus Jakarta Sans',Inter,sans-serif;font-size:clamp(1.2rem,2vw,1.5rem);line-height:1.5;color:var(--ink);font-weight:600;position:relative;padding-top:36px}
.ab-visi blockquote::before{content:"\201C";position:absolute;top:-18px;left:-4px;font-size:5rem;line-height:1;color:var(--green);opacity:.35;font-family:Georgia,serif}
.ab-misi{list-style:none;margin:56px 0 0;padding:0;display:grid;grid-template-columns:repeat(3,1fr);gap:0;border-top:1px solid var(--line)}
.ab-misi li{padding:28px 28px 8px 0;display:flex;flex-direction:column;gap:14px}
.ab-misi li+li{padding-left:28px;border-left:1px solid var(--line)}
.ab-misi .n{display:flex;align-items:center;gap:12px;color:var(--green);font-weight:800;font-family:'Plus Jakarta Sans',Inter,sans-serif}
.ab-misi .n i{width:40px;height:40px;display:grid;place-items:center;border-radius:10px;background:var(--green-l);font-size:1rem}
.ab-misi p{margin:0}
.ab-policy{display:grid;grid-template-columns:.85fr 1.15fr;gap:64px}
.ab-policy .intro p{color:#cbd5e1;margin:0}
.ab-policy ol{list-style:none;counter-reset:pol;margin:0;padding:0}
.ab-policy li{counter-increment:pol;display:grid;grid-template-columns:56px 1fr;gap:18px;padding:26px 0;border-top:1px solid rgba(255,255,255,.14)}
.ab-policy li:first-child{border-top:0;padding-top:0}
.ab-policy li::before{content:counter(pol,decimal-leading-zero);font-family:'Plus Jakarta Sans',Inter,sans-serif;font-weight:800;font-size:1.6rem;color:var(--yellow);line-height:1.1}
.ab-policy h3{font-size:1.1rem;margin:0 0 6px}
.ab-policy li p{margin:0;color:#cbd5e1}
.ab-legal{display:grid;grid-template-columns:.8fr 1.2fr;gap:64px;align-items:start}
.ab-pjk3{margin-top:28px;border:1px solid var(--line);border-radius:var(--radius);padding:24px;background:#fff;box-shadow:var(--shadow)}
.ab-pjk3 .hd{display:flex;align-items:center;gap:12px;margin-bottom:14px}
.ab-pjk3 .hd i{width:44px;height:44px;border-radius:12px;display:grid;place-items:center;background:var(--navy);color:var(--yellow)}
.ab-pjk3 .hd b{color:var(--navy);display:block;line-height:1.3}
.ab-pjk3 dl{margin:0;display:grid;gap:10px;font-size:.92rem}
.ab-pjk3 dt{color:var(--muted);font-weight:600;font-size:.78rem;text-transform:uppercase;letter-spacing:.08em}
.ab-pjk3 dd{margin:0;color:var(--ink);word-break:break-word}
.ab-dl{margin:0;border-top:1px solid var(--line)}
.ab-dl>div{display:grid;grid-template-columns:minmax(0,.9fr) minmax(0,1.1fr);gap:24px;padding:16px 0;border-bottom:1px solid var(--line)}
.ab-dl dt{font-weight:600;color:var(--ink)}
.ab-dl dd{margin:0;color:var(--text);font-variant-numeric:tabular-nums;word-break:break-word}
.ab-cta{display:flex;align-items:center;justify-content:space-between;gap:28px;flex-wrap:wrap;padding:40px;border-radius:20px;background:var(--green-l)}
.ab-cta h2{font-size:clamp(1.3rem,2.4vw,1.75rem);margin:0 0 6px}.ab-cta p{margin:0;color:var(--text)}
.ab-cta .hx-cta{flex-shrink:0}
@media (max-width:600px){.ab-cta .hx-cta,.ab-cta .hx-btn{width:100%}}
@media (max-width:960px){
  .ab-intro,.ab-visi,.ab-policy,.ab-legal{grid-template-columns:1fr;gap:36px}
  .ab-misi{grid-template-columns:1fr}
  .ab-misi li,.ab-misi li+li{padding:22px 0;border-left:0}
  .ab-misi li+li{border-top:1px solid var(--line)}
}
@media (max-width:600px){
  .ab-dl>div{grid-template-columns:1fr;gap:4px}
  .ab-cta{padding:28px 22px}
  .ab-policy li{grid-template-columns:44px 1fr;gap:12px}
}
</style>

<!-- 1. Profil perusahaan -->
<section class="hx-section" aria-labelledby="ab-profil">
    <div class="hx-container ab-intro">
        <div class="rv">
            <span class="hx-eyebrow">Profil Perusahaan</span>
            <h2 id="ab-profil" class="ab-lead">Mitra strategis dunia usaha dan industri untuk <em>pelatihan dan pembinaan K3</em> serta pengembangan kompetensi SDM.</h2>
            <div class="ab-body">
                <p>PT Cakra Mitra Sentosa melalui unit layanan <strong>Cakra Training Center</strong> (Health, Safety, Environment &amp; Organizer) bergerak di bidang pelatihan, pembinaan Keselamatan dan Kesehatan Kerja (K3), pengembangan kompetensi sumber daya manusia, serta layanan pendukung kesehatan dan keselamatan kerja.</p>
                <p>Sebagai Perusahaan Jasa Keselamatan dan Kesehatan Kerja (PJK3), kami membantu meningkatkan kompetensi tenaga kerja, memperkuat penerapan budaya K3, dan mendukung lingkungan kerja yang aman, sehat, produktif, serta berkelanjutan.</p>
                <p>Program pelatihan dan pembinaan kami disusun secara terstruktur, disesuaikan dengan kebutuhan industri, perkembangan standar profesional, dan ketentuan peraturan perundang-undangan yang berlaku.</p>
            </div>
        </div>
        <aside class="rv" aria-label="Ringkasan perusahaan">
            <div class="ab-facts">
                <div class="ab-fact"><small>Badan Usaha</small><b>PT Cakra Mitra Sentosa</b><span>Unit layanan Cakra Training Center</span></div>
                <div class="ab-fact"><small>Status</small><b>Perusahaan Jasa K3 (PJK3)</b><span>Bidang Jasa Pembinaan dan Kesehatan Kerja</span></div>
                <div class="ab-fact"><small>Lapangan Usaha</small><b>KBLI 78429</b><span>Pelatihan Kerja Swasta Lainnya</span></div>
                <div class="ab-fact">
                    <small>Nilai yang Kami Pegang</small>
                    <div class="ab-pillars"><span>Profesionalisme</span><span>Kualitas</span><span>Inovasi</span><span>Kepuasan Pelanggan</span></div>
                </div>
            </div>
        </aside>
    </div>
</section>

<!-- Tagline -->
<section class="ab-tagline" aria-label="Tagline">
    <div class="hx-container">
        <p>Building Competence, <span>Creating Health &amp; Safety</span></p>
        <small>Cakra Training Center</small>
    </div>
</section>

<!-- 2. Visi & Misi -->
<section class="hx-section" aria-labelledby="ab-visi">
    <div class="hx-container">
        <div class="ab-visi">
            <div class="rv">
                <span class="hx-eyebrow">Visi</span>
                <h2 id="ab-visi" style="font-size:clamp(1.7rem,3.2vw,2.4rem)">Arah yang kami tuju</h2>
            </div>
            <blockquote class="rv">Menjadi penyelenggara pelatihan dan pembinaan K3 yang unggul, profesional, inovatif, dan terpercaya dalam mengembangkan sumber daya manusia yang kompeten serta mewujudkan budaya kerja yang sehat, aman, dan berkelanjutan.</blockquote>
        </div>
        <h3 class="hx-eyebrow" style="margin:64px 0 0;display:block;color:var(--green);font-size:.78rem">Misi</h3>
        <ol class="ab-misi" style="margin-top:14px">
            <?php foreach ($misi as $i => $m) : ?>
                <li class="rv"><span class="n"><i class="fas <?= $m[0] ?>" aria-hidden="true"></i> <?= sprintf('%02d', $i + 1) ?></span><p><?= $m[1] ?></p></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- 3. Kebijakan -->
<section class="hx-section dark" aria-labelledby="ab-kebijakan">
    <div class="hx-container ab-policy">
        <div class="intro rv">
            <span class="hx-eyebrow" style="color:var(--yellow)">Kebijakan Cakra Training Center</span>
            <h2 id="ab-kebijakan" style="font-size:clamp(1.7rem,3.2vw,2.4rem)">Komitmen kami dalam setiap pelatihan</h2>
            <p>Manajemen dan seluruh karyawan PT Cakra Mitra Sentosa melalui Cakra Training Center berkomitmen menjadi perusahaan jasa pelatihan dan pembinaan K3 yang unggul, profesional, dan terpercaya di Indonesia melalui tiga komitmen berikut.</p>
        </div>
        <ol>
            <?php foreach ($kebijakan as $k) : ?>
                <li class="rv"><div><h3><?= $k[0] ?></h3><p><?= $k[1] ?></p></div></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<!-- 4. Legalitas -->
<section class="hx-section alt" aria-labelledby="ab-legal">
    <div class="hx-container ab-legal">
        <div class="rv">
            <span class="hx-eyebrow">Legalitas Perusahaan</span>
            <h2 id="ab-legal" style="font-size:clamp(1.7rem,3.2vw,2.4rem)">Terdaftar dan berizin resmi</h2>
            <p style="color:var(--muted)">Cakra Training Center merupakan unit layanan pelatihan dan pembinaan di bawah naungan PT Cakra Mitra Sentosa, dengan dokumen legalitas sebagai berikut.</p>
            <div class="ab-pjk3">
                <div class="hd"><i class="fas fa-award" aria-hidden="true"></i><b>Surat Penunjukan PJK3</b></div>
                <dl>
                    <div><dt>Nomor</dt><dd>5/001248/AS.01.01.7648.6.11/IX/2026</dd></div>
                    <div><dt>Tanggal &amp; Masa Berlaku</dt><dd>4 September 2026, berlaku 2 (dua) tahun</dd></div>
                    <div><dt>Bidang Penunjukan</dt><dd>Jasa Pembinaan dan Kesehatan Kerja</dd></div>
                </dl>
            </div>
        </div>
        <dl class="ab-dl rv" aria-label="Dokumen legalitas perusahaan">
            <?php foreach ($legal as $l) : ?>
                <div><dt><?= $l[0] ?></dt><dd><?= $l[1] ?></dd></div>
            <?php endforeach; ?>
        </dl>
    </div>
</section>

<!-- 5. CTA -->
<section class="hx-section" style="padding-top:64px" aria-labelledby="ab-cta">
    <div class="hx-container">
        <div class="ab-cta rv">
            <div>
                <h2 id="ab-cta">Bangun SDM yang kompeten dan berbudaya keselamatan</h2>
                <p>Lihat jadwal pelatihan terdekat atau diskusikan kebutuhan pelatihan perusahaan Anda bersama tim kami.</p>
            </div>
            <div class="hx-cta">
                <a class="hx-btn primary" href="<?= base_url('jadwal') ?>"><i class="fas fa-calendar-alt" aria-hidden="true"></i> Lihat Jadwal Pelatihan</a>
                <a class="hx-btn outline" href="<?= base_url('kontak') ?>">Hubungi Kami</a>
            </div>
        </div>
    </div>
</section>
