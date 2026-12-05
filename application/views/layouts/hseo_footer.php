<?php
$konfig = $konfig ?? [];
?>
<footer class="hx-footer">
    <div class="hx-container">
        <div class="cols">
            <div>
                <div class="brand"><?php if (!empty($konfig['logo']) && is_file(FCPATH . 'uploads/img/' . $konfig['logo'])) : ?><img src="<?= base_url('uploads/img/' . $konfig['logo']) ?>" alt="<?= html_escape($konfig['nama_web'] ?? 'Cakra Training Center') ?>" style="height:48px;background:#fff;border-radius:8px;padding:4px"><?php else : ?><span class="hx-wordmark on-dark"><span class="mk" aria-hidden="true">CTC</span><span class="nm"><?= html_escape(!empty($konfig['nama_web']) ? $konfig['nama_web'] : 'Cakra Training Center') ?></span></span><?php endif; ?></div>
                <p><?= html_escape($konfig['tag_web'] ?? '') ?></p>
                <p><?= html_escape($konfig['deskripsi_web'] ?? '') ?></p>
                <div class="hx-social">
                    <?php if (!empty($konfig['instagram'])) : ?><a href="<?= html_escape($konfig['instagram']) ?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
                    <?php if (!empty($konfig['facebook'])) : ?><a href="<?= html_escape($konfig['facebook']) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
                    <?php if (!empty($konfig['youtube'])) : ?><a href="<?= html_escape($konfig['youtube']) ?>" target="_blank" rel="noopener" aria-label="YouTube"><i class="fab fa-youtube"></i></a><?php endif; ?>
                </div>
            </div>
            <div>
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="<?= base_url() ?>">Beranda</a></li>
                    <li><a href="<?= base_url('Artikel') ?>">Artikel</a></li>
                    <li><a href="<?= base_url('training') ?>">Pelatihan</a></li>
                    <li><a href="<?= base_url('dokumentasi') ?>">Dokumentasi</a></li>
                    <li><a href="<?= base_url('jadwal') ?>">Jadwal</a></li>
                    <li><a href="<?= base_url('daftar') ?>">Pendaftaran</a></li>
                    <li><a href="<?= base_url('tentang-kami') ?>">Tentang Kami</a></li>
                    <li><a href="<?= base_url('kontak') ?>">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h4>Kategori</h4>
                <ul>
                    <?php foreach (array_slice($menu_kategori ?? [], 0, 6) as $k) : ?>
                        <li><a href="<?= base_url('training/kategori/' . $k['slug_kategori']) ?>"><?= html_escape($k['nama_kategori']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div>
                <h4>Hubungi Kami</h4>
                <ul>
                    <?php if (!empty($konfig['alamat_web'])) : ?><li><i class="fas fa-map-marker-alt" style="color:var(--yellow)"></i> <?= html_escape($konfig['alamat_web']) ?></li><?php endif; ?>
                    <?php if (!empty($konfig['phone_web'])) : ?><li><i class="fas fa-phone-alt" style="color:var(--yellow)"></i> <a href="tel:<?= html_escape($konfig['phone_web']) ?>"><?= html_escape($konfig['phone_web']) ?></a></li><?php endif; ?>
                    <?php if (!empty($konfig['email_web'])) : ?><li><i class="fas fa-envelope" style="color:var(--yellow)"></i> <a href="mailto:<?= html_escape($konfig['email_web']) ?>"><?= html_escape($konfig['email_web']) ?></a></li><?php endif; ?>
                </ul>
            </div>
        </div>
        <div class="hx-copy">&copy; <?= date('Y') ?> <?= html_escape(!empty($konfig['nama_web']) ? $konfig['nama_web'] : 'Cakra Training Center') ?>. Hak cipta dilindungi.</div>
    </div>
</footer>
<?php $pics = wa_pics(); if ($pics) : ?>
<div class="hx-wa-wrap">
    <div class="hx-wa-pop" id="hx-wa-pop" hidden>
        <b>Chat Marketing</b>
        <?php foreach ($pics as $p) : ?><a href="<?= wa_link($p['nomor'], 'Halo ' . $p['nama'] . ', saya ingin bertanya tentang pelatihan di Cakra Training Center.') ?>" target="_blank" rel="noopener"><i class="fab fa-whatsapp"></i> <?= html_escape($p['nama']) ?></a><?php endforeach; ?>
    </div>
    <button class="hx-wa" type="button" id="hx-wa-btn" aria-label="WhatsApp marketing" aria-expanded="false"><i class="fab fa-whatsapp"></i></button>
</div>
<script>(function(){var b=document.getElementById('hx-wa-btn'),p=document.getElementById('hx-wa-pop');if(!b)return;b.addEventListener('click',function(){var h=p.hidden;p.hidden=!h;b.setAttribute('aria-expanded',h);});})();</script>
<?php endif; ?>
<script src="<?= base_url('assets/medicate/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/medicate/js/bootstrap.min.js') ?>"></script>
<script src="<?= base_url('assets/hseo/js/hseo.js') ?>?v=6"></script>
</body>
</html>
