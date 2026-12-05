<?php $f = $form; $v = function ($k) use ($f) { return html_escape($f[$k] ?? ''); }; ?>
<section class="hx-section alt">
    <div class="hx-container" style="max-width:860px">
        <div class="hx-steps" aria-label="Langkah pendaftaran">
            <div class="hx-step on"><i>1</i><span>Pilih Pelatihan</span></div>
            <div class="hx-step"><i>2</i><span>Data Peserta</span></div>
            <div class="hx-step"><i>3</i><span>Konfirmasi</span></div>
        </div>

        <form class="hx-form" id="daftar-form" method="post" action="<?= base_url('daftar/submit') ?>" data-start="<?= (int) ($start ?? 0) ?>" novalidate>
            <input type="hidden" name="_dt" value="<?= html_escape($form_token ?? '') ?>">
            <?php if (!empty(trim($errors))) : ?><div class="hx-alert bad"><?= html_escape($errors) ?></div><?php endif; ?>

            <div class="hx-pane on">
                <h3>Pilih pelatihan &amp; batch</h3>
                <div class="hx-field"><label for="id_training">Pelatihan <em>*</em></label>
                    <select class="hx-select" id="id_training" name="id_training" data-req>
                        <option value="">— Pilih pelatihan —</option>
                        <?php foreach ($trainings as $t) : ?><option value="<?= $t['id_training'] ?>" <?= $f['id_training'] == $t['id_training'] ? 'selected' : '' ?>><?= html_escape($t['judul_training']) ?></option><?php endforeach; ?>
                    </select><div class="msg">Wajib dipilih</div></div>
                <div class="hx-field"><label for="id_jadwal">Batch / jadwal</label>
                    <select class="hx-select" id="id_jadwal" name="id_jadwal">
                        <option value="">— Belum menentukan batch —</option>
                        <?php foreach ($jadwal_opsi as $j) : ?>
                            <option value="<?= $j['id_jadwal'] ?>" data-t="<?= $j['id_training'] ?>" <?= $f['id_jadwal'] == $j['id_jadwal'] ? 'selected' : '' ?>><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?> · <?= html_escape($j['lokasi']) ?><?= $j['kuota'] ? ' · sisa ' . max(0, $j['kuota'] - $j['terisi']) : '' ?></option>
                        <?php endforeach; ?>
                    </select>
                    <small id="jadwal-hint" style="display:none;color:var(--muted)">Belum ada batch untuk pelatihan ini; tim kami akan menghubungi Anda.</small></div>
                <div class="hx-field"><label for="jumlah_peserta">Jumlah peserta <em>*</em></label>
                    <input class="hx-input" id="jumlah_peserta" type="number" min="1" max="45" name="jumlah_peserta" value="<?= (int) $f['jumlah_peserta'] ?>" data-req><div class="msg">Wajib diisi</div></div>
                <div class="hx-actions"><span></span><button type="button" class="hx-btn primary" data-next>Lanjut <i class="fas fa-arrow-right"></i></button></div>
            </div>

            <div class="hx-pane">
                <h3>Data peserta / penanggung jawab</h3>
                <div class="hx-row">
                    <div class="hx-field"><label for="nama">Nama lengkap <em>*</em></label><input class="hx-input" id="nama" name="nama" value="<?= $v('nama') ?>" data-req autocomplete="name"><div class="msg">Wajib diisi</div></div>
                    <div class="hx-field"><label for="email">Email <em>*</em></label><input class="hx-input" id="email" type="email" name="email" value="<?= $v('email') ?>" data-req autocomplete="email"><div class="msg">Wajib diisi</div></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="telp">No. telepon / WhatsApp <em>*</em></label><input class="hx-input" id="telp" type="tel" name="telp" value="<?= $v('telp') ?>" data-req data-tel="1" autocomplete="tel"><div class="msg">Wajib diisi</div></div>
                    <div class="hx-field"><label for="kota">Kota</label><input class="hx-input" id="kota" name="kota" value="<?= $v('kota') ?>"></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="nik">NIK (16 digit) <em>*</em></label><input class="hx-input" id="nik" name="nik" inputmode="numeric" maxlength="16" value="<?= $v('nik') ?>" data-req><div class="msg">Wajib diisi</div></div>
                    <div class="hx-field"><label for="jenis_kelamin">Jenis kelamin <em>*</em></label>
                        <select class="hx-select" id="jenis_kelamin" name="jenis_kelamin" data-req><option value="">— Pilih —</option><option value="L" <?= $f['jenis_kelamin'] === 'L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= $f['jenis_kelamin'] === 'P' ? 'selected' : '' ?>>Perempuan</option></select><div class="msg">Wajib dipilih</div></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="tempat_lahir">Tempat lahir <em>*</em></label><input class="hx-input" id="tempat_lahir" name="tempat_lahir" value="<?= $v('tempat_lahir') ?>" data-req><div class="msg">Wajib diisi</div></div>
                    <div class="hx-field"><label for="tgl_lahir">Tanggal lahir <em>*</em></label><input class="hx-input" id="tgl_lahir" type="date" name="tgl_lahir" value="<?= $v('tgl_lahir') ?>" data-req><div class="msg">Wajib diisi</div></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="pendidikan">Pendidikan terakhir <em>*</em></label>
                        <select class="hx-select" id="pendidikan" name="pendidikan" data-req><option value="">— Pilih —</option><?php foreach (['SMA/SMK', 'D3', 'D4/S1', 'S2', 'S3', 'Lainnya'] as $pd) : ?><option <?= $f['pendidikan'] === $pd ? 'selected' : '' ?>><?= $pd ?></option><?php endforeach; ?></select><div class="msg">Wajib dipilih</div></div>
                    <div class="hx-field"><label for="alamat">Alamat domisili <em>*</em></label><input class="hx-input" id="alamat" name="alamat" value="<?= $v('alamat') ?>" data-req><div class="msg">Wajib diisi</div></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="perusahaan">Perusahaan / instansi</label><input class="hx-input" id="perusahaan" name="perusahaan" value="<?= $v('perusahaan') ?>" autocomplete="organization"></div>
                    <div class="hx-field"><label for="jabatan">Jabatan</label><input class="hx-input" id="jabatan" name="jabatan" value="<?= $v('jabatan') ?>"></div>
                </div>
                <div class="hx-field"><label>Cara pembayaran</label>
                    <div class="hx-radio">
                        <label class="hx-opt"><input type="radio" name="metode_bayar" value="wa" <?= $f['metode_bayar'] !== 'qris' ? 'checked' : '' ?>><span><b>Konfirmasi via WhatsApp</b><small>Admin marketing mengirim detail pembayaran lewat WhatsApp.</small></span></label>
                        <?php if (hx_setting('qris_aktif', '1') === '1' && hx_setting('qris_gambar')) : ?><label class="hx-opt"><input type="radio" name="metode_bayar" value="qris" <?= $f['metode_bayar'] === 'qris' ? 'checked' : '' ?>><span><b>QRIS</b><small>Scan QRIS di halaman berikutnya, lalu kirim bukti bayar ke WhatsApp.</small></span></label><?php endif; ?>
                    </div></div>
                <div class="hx-field"><label for="catatan">Catatan</label><textarea class="hx-textarea" id="catatan" name="catatan" rows="3" placeholder="Opsional"><?= $v('catatan') ?></textarea></div>
                <div class="hx-actions"><button type="button" class="hx-btn outline" data-prev><i class="fas fa-arrow-left"></i> Kembali</button><button type="button" class="hx-btn primary" data-next>Lanjut <i class="fas fa-arrow-right"></i></button></div>
            </div>

            <div class="hx-pane">
                <h3>Periksa kembali data Anda</h3>
                <div class="hx-summary"><dl>
                    <dt>Pelatihan</dt><dd id="sum-training">-</dd>
                    <dt>Batch</dt><dd id="sum-jadwal">-</dd>
                    <dt>Jumlah peserta</dt><dd id="sum-jumlah_peserta">-</dd>
                    <dt>Nama</dt><dd id="sum-nama">-</dd>
                    <dt>Email</dt><dd id="sum-email">-</dd>
                    <dt>Telepon</dt><dd id="sum-telp">-</dd>
                    <dt>Perusahaan</dt><dd id="sum-perusahaan">-</dd>
                    <dt>Jabatan</dt><dd id="sum-jabatan">-</dd>
                    <dt>Kota</dt><dd id="sum-kota">-</dd>
                    <dt>NIK</dt><dd id="sum-nik">-</dd>
                    <dt>Pembayaran</dt><dd id="sum-bayar">-</dd>
                </dl></div>
                <p style="color:var(--muted);font-size:.88rem">Dengan mengirim, Anda setuju dihubungi tim kami untuk konfirmasi dan pembayaran. Data hanya dipakai untuk keperluan pelatihan.</p>
                <div class="hx-actions"><button type="button" class="hx-btn outline" data-prev><i class="fas fa-arrow-left"></i> Kembali</button><button type="submit" class="hx-btn primary"><i class="fas fa-paper-plane"></i> Kirim Pendaftaran</button></div>
            </div>
        </form>
    </div>
</section>
<script>
(function () {
    var f = document.getElementById('daftar-form');
    if (!f) { return; }
    f.addEventListener('submit', function (e) {
        if (f.getAttribute('data-sent') === '1') { e.preventDefault(); return; }
        setTimeout(function () {
            if (e.defaultPrevented) { return; }
            f.setAttribute('data-sent', '1');
            var b = f.querySelector('[type=submit]');
            if (b) { b.disabled = true; b.textContent = 'Mengirim…'; }
        }, 0);
    });
    window.addEventListener('pageshow', function (ev) { if (ev.persisted) { f.removeAttribute('data-sent'); } });
})();
</script>
