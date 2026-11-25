<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-detail" style="grid-template-columns:1fr 1.3fr">
            <div>
                <span class="hx-eyebrow">Konsultasi</span>
                <h2>Ada pertanyaan seputar pelatihan?</h2>
                <p style="color:var(--muted)">Tim kami siap membantu memilih program, menyusun penawaran perusahaan, dan menjawab kebutuhan sertifikasi Anda.</p>
                <ul class="hx-facts" style="margin-top:26px">
                    <?php if (!empty($konfig['alamat_web'])) : ?><li><span><i class="fas fa-map-marker-alt" style="color:var(--green)"></i> Alamat</span><b><?= html_escape($konfig['alamat_web']) ?></b></li><?php endif; ?>
                    <?php if (!empty($konfig['phone_web'])) : ?><li><span><i class="fas fa-phone-alt" style="color:var(--green)"></i> Telepon</span><b><?= html_escape($konfig['phone_web']) ?></b></li><?php endif; ?>
                    <?php if (!empty($konfig['email_web'])) : ?><li><span><i class="fas fa-envelope" style="color:var(--green)"></i> Email</span><b><?= html_escape($konfig['email_web']) ?></b></li><?php endif; ?>
                </ul>
            </div>
            <form class="hx-form" method="post" action="" novalidate>
                <?php if (validation_errors()) : ?><div class="hx-alert bad"><?= strip_tags(validation_errors(' ', ' ')) ?></div><?php endif; ?>
                <div class="hx-row">
                    <div class="hx-field"><label for="nama_kontak">Nama</label><input class="hx-input" id="nama_kontak" name="nama_kontak" value="<?= set_value('nama_kontak') ?>"></div>
                    <div class="hx-field"><label for="email_kontak">Email <em>*</em></label><input class="hx-input" id="email_kontak" type="email" name="email_kontak" value="<?= set_value('email_kontak') ?>" required></div>
                </div>
                <div class="hx-row">
                    <div class="hx-field"><label for="phone_kontak">No. telepon <em>*</em></label><input class="hx-input" id="phone_kontak" name="phone_kontak" value="<?= set_value('phone_kontak') ?>" required></div>
                    <div class="hx-field"><label for="company_kontak">Perusahaan <em>*</em></label><input class="hx-input" id="company_kontak" name="perusahaan_kontak" value="<?= set_value('perusahaan_kontak') ?>" required></div>
                </div>
                <div class="hx-field"><label for="pesan_kontak">Pesan</label><textarea class="hx-textarea" id="pesan_kontak" name="pesan_kontak" rows="5"><?= set_value('pesan_kontak') ?></textarea></div>
                <button type="submit" class="hx-btn primary"><i class="fas fa-paper-plane"></i> Kirim Pesan</button>
            </form>
        </div>
    </div>
</section>
