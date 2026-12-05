<?php
$st = $reg['status'];
$pics = wa_pics();
$pesan = wa_pesan_pendaftaran($reg);
$badge = (reg_status_map()[$st][1] ?? 'warn');
?>
<section class="hx-section alt">
    <div class="hx-container" style="max-width:720px">
        <div class="hx-form hx-success">
            <?php if (!empty($notice)) : ?><div class="hx-alert"><?= html_escape($notice) ?></div><?php endif; ?>
            <div class="ck"><i class="fas <?= in_array($st, ['kedaluwarsa', 'batal'], true) ? 'fa-clock' : 'fa-check' ?>"></i></div>
            <?php if ($st === 'kedaluwarsa') : ?>
                <h2>Pendaftaran kedaluwarsa</h2>
                <p>Batas pembayaran 1x24 jam telah terlewati sehingga pendaftaran ini tidak lagi aktif. Silakan hubungi admin bila Anda masih ingin mengikuti pelatihan.</p>
            <?php elseif ($st === 'lunas') : ?>
                <h2>Pembayaran terkonfirmasi</h2>
                <p>Terima kasih, pembayaran Anda sudah kami konfirmasi. Detail akun peserta dikirim ke email Anda; link grup WhatsApp tersedia di portal peserta setelah Anda masuk.</p>
            <?php elseif ($st === 'batal') : ?>
                <h2>Pendaftaran dibatalkan</h2>
                <p>Pendaftaran ini telah dibatalkan. Hubungi admin bila ada pertanyaan.</p>
            <?php else : ?>
                <h2>Pendaftaran berhasil dikirim</h2>
                <p>Simpan kode registrasi berikut dan selesaikan pembayaran sebelum batas waktu agar pendaftaran Anda tidak kedaluwarsa.</p>
            <?php endif; ?>
            <div class="hx-code"><?= html_escape($reg['kode_reg']) ?></div>
            <div class="hx-summary" style="text-align:left"><dl>
                <dt>Pelatihan</dt><dd><?= html_escape($reg['judul_training']) ?></dd>
                <dt>Batch</dt><dd><?= $reg['tgl_mulai'] ? html_escape(($reg['kode_batch'] ? $reg['kode_batch'] . ' · ' : '') . rentang_tgl($reg['tgl_mulai'], $reg['tgl_selesai']) . ' · ' . $reg['lokasi']) : 'Belum ditentukan' ?></dd>
                <dt>Peserta</dt><dd><?= html_escape($reg['nama']) ?> (<?= (int) $reg['jumlah_peserta'] ?> orang)</dd>
                <dt>Status</dt><dd><span class="hx-badge <?= $badge ?>"><?= html_escape(reg_status_label($st)) ?></span></dd>
                <dt>Waktu daftar</dt><dd><?= tgl_waktu_wib($reg['created_at']) ?></dd>
                <?php if (in_array($st, ['baru', 'dikonfirmasi', 'kedaluwarsa'], true) && $reg['hold_sampai']) : ?>
                    <dt>Batas pembayaran</dt><dd><?= tgl_waktu_wib($reg['hold_sampai']) ?><?php if ($sisa > 0) : ?> · sisa <b data-hx-countdown="<?= (int) $sisa ?>">--:--:--</b><?php endif; ?></dd>
                <?php endif; ?>
            </dl></div>

            <?php if ($st === 'kedaluwarsa') : ?>
                <div class="hx-paybox" style="margin:20px 0">
                    <?php foreach ($pics as $p) : ?>
                        <a class="hx-btn primary" target="_blank" rel="noopener" href="<?= wa_link($p['nomor'], wa_pesan_kedaluwarsa($reg)) ?>"><i class="fab fa-whatsapp"></i> Hubungi Admin via WhatsApp<?= count($pics) > 1 ? ' (' . html_escape($p['nama']) . ')' : '' ?></a>
                    <?php endforeach; ?>
                    <?php if (!$pics) : ?><p style="color:var(--muted)">Kontak admin belum diatur.</p><?php endif; ?>
                </div>
            <?php elseif ($st === 'baru' || $st === 'dikonfirmasi') : ?>
                <?php if (!empty($auto_wa) && $pics) : ?>
                    <div class="hx-alert" id="wa-auto">Anda akan dialihkan ke WhatsApp <b><?= html_escape($pics[0]['nama']) ?></b> dalam <b id="wa-sec">3</b> detik untuk meminta info pembayaran. <a href="#" id="wa-cancel">Batalkan pengalihan</a></div>
                <?php endif; ?>
                <h3 style="margin-top:24px">Lanjut pembayaran via WhatsApp</h3>
                <div class="hx-paybox" style="margin-bottom:20px">
                    <?php foreach ($pics as $p) : ?>
                        <a class="hx-btn primary" target="_blank" rel="noopener" href="<?= wa_link($p['nomor'], $pesan) ?>"><i class="fab fa-whatsapp"></i> Chat <?= html_escape($p['nama']) ?></a>
                    <?php endforeach; ?>
                    <?php if (!$pics) : ?><p style="color:var(--muted)">Kontak marketing belum diatur. Tim kami akan menghubungi Anda.</p><?php endif; ?>
                </div>
                <?php if ($reg['metode_bayar'] === 'qris' && hx_setting('qris_gambar')) : ?>
                    <div class="hx-qris" style="margin:0 auto 20px"><b>Bayar dengan QRIS</b><img src="<?= base_url('uploads/img/qris/' . hx_setting('qris_gambar')) ?>" alt="QRIS Cakra Training Center"><small>Setelah transfer, kirim bukti ke WhatsApp marketing.</small></div>
                <?php endif; ?>
                <p style="color:var(--muted);font-size:.95rem">Setelah pembayaran dikonfirmasi, akun login peserta dikirim ke email Anda. Simpan alamat halaman ini untuk memantau status pendaftaran.</p>
            <?php endif; ?>
            <a class="hx-btn dark" href="<?= base_url() ?>">Kembali ke Beranda</a>
            <a class="hx-btn outline" href="<?= base_url('training') ?>">Lihat Pelatihan Lain</a>
        </div>
    </div>
</section>
<?= hx_countdown_script() ?>
<?php if (!empty($auto_wa) && $pics) : ?>
<script>
(function () {
    var url = <?= json_encode(wa_link($pics[0]['nomor'], $pesan), JSON_UNESCAPED_SLASHES) ?>;
    var sec = 3, el = document.getElementById('wa-sec'), box = document.getElementById('wa-auto');
    var timer = setInterval(function () {
        sec--;
        if (sec <= 0) { clearInterval(timer); window.location.href = url; return; }
        el.textContent = sec;
    }, 1000);
    document.getElementById('wa-cancel').addEventListener('click', function (e) {
        e.preventDefault(); clearInterval(timer); box.style.display = 'none';
    });
})();
</script>
<?php endif; ?>
