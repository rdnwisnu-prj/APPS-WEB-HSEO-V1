<section class="hx-section alt">
    <div class="hx-container" style="max-width:720px">
        <div class="hx-form hx-success">
            <div class="ck"><i class="fas fa-check"></i></div>
            <h2>Pendaftaran berhasil dikirim</h2>
            <p>Simpan kode registrasi berikut. Slot Anda ditahan sampai <b><?= $reg['hold_sampai'] ? tgl_pendek($reg['hold_sampai']) : '-' ?></b>. Selesaikan pembayaran lewat WhatsApp marketing agar slot tidak dilepas.</p>
            <div class="hx-code"><?= html_escape($reg['kode_reg']) ?></div>
            <div class="hx-summary" style="text-align:left"><dl>
                <dt>Pelatihan</dt><dd><?= html_escape($reg['judul_training']) ?></dd>
                <dt>Batch</dt><dd><?= $reg['tgl_mulai'] ? rentang_tgl($reg['tgl_mulai'], $reg['tgl_selesai']) . ' · ' . html_escape($reg['lokasi']) : 'Belum ditentukan' ?></dd>
                <dt>Peserta</dt><dd><?= html_escape($reg['nama']) ?> (<?= (int) $reg['jumlah_peserta'] ?> orang)</dd>
                <dt>Status</dt><dd><span class="hx-badge warn">Menunggu konfirmasi</span></dd>
            </dl></div>
            <?php
            $pesan = "Halo, saya sudah mendaftar pelatihan *{$reg['judul_training']}*.\nKode registrasi: {$reg['kode_reg']}\nNama: {$reg['nama']}\nMohon info pembayaran. Terima kasih.";
            ?>
            <h3 style="margin-top:24px">Lanjut pembayaran via WhatsApp</h3>
            <div class="hx-paybox" style="margin-bottom:20px">
                <?php foreach (wa_pics() as $p) : ?>
                    <a class="hx-btn primary" target="_blank" rel="noopener" href="<?= wa_link($p['nomor'], $pesan) ?>"><i class="fab fa-whatsapp"></i> Chat <?= html_escape($p['nama']) ?></a>
                <?php endforeach; ?>
                <?php if (!wa_pics()) : ?><p style="color:var(--muted)">Kontak marketing belum diatur. Tim kami akan menghubungi Anda.</p><?php endif; ?>
            </div>
            <?php if ($reg['metode_bayar'] === 'qris' && hx_setting('qris_gambar')) : ?>
                <div class="hx-qris" style="margin:0 auto 20px"><b>Bayar dengan QRIS</b><img src="<?= base_url('uploads/img/qris/' . hx_setting('qris_gambar')) ?>" alt="QRIS HSEO"><small>Setelah transfer, kirim bukti ke WhatsApp marketing.</small></div>
            <?php endif; ?>
            <p style="color:var(--muted);font-size:.95rem">Setelah pembayaran dinyatakan lunas, akun login peserta dikirim ke email Anda.</p>
            <a class="hx-btn dark" href="<?= base_url() ?>">Kembali ke Beranda</a>
            <a class="hx-btn outline" href="<?= base_url('training') ?>">Lihat Pelatihan Lain</a>
        </div>
    </div>
</section>
