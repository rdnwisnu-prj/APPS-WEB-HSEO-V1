<form method="post" enctype="multipart/form-data" action="<?= base_url('Admin/PengaturanHseo/save') ?>">
    <?php foreach ($groups as $judul => $fields) : ?>
    <div class="card">
        <div class="card-header border-bottom"><h5 class="card-title mb-0"><?= html_escape($judul) ?></h5></div>
        <div class="card-body"><div class="row g-3">
            <?php foreach ($fields as [$n, $l, $t, $c, $h]) {
                $n = ltrim($n, '@');
                $o = ['col' => $c, 'hint' => $h, 'rows' => 3];
                if ($t === 'textarea') { echo f_textarea($n, $l, $row, $o); }
                elseif ($t === 'color') {
                    $val = html_escape(a_val($row, $n));
                    echo '<div class="col-md-' . $c . '"><label class="form-label" for="f_' . $n . '">' . html_escape($l) . '</label><div class="input-group"><input type="color" class="form-control form-control-color" value="' . ($val ?: '#000000') . '" oninput="document.getElementById(\'f_' . $n . '\').value=this.value"><input class="form-control" id="f_' . $n . '" name="' . $n . '" value="' . $val . '" maxlength="7" pattern="#[0-9a-fA-F]{3,6}" oninput="if(/^#[0-9a-fA-F]{6}$/.test(this.value))this.previousElementSibling.value=this.value"></div><small class="form-text text-muted d-block">' . html_escape($h) . '</small></div>';
                }
                else { $o['type'] = $t === 'number' ? 'number' : 'text'; echo f_input($n, $l, $row, $o); }
            }
            if ($judul === 'Branding') {
                foreach (['logo' => 'Logo website', 'icon' => 'Ikon / favicon'] as $k => $lb) {
                    echo '<div class="col-md-6"><label class="form-label">' . $lb . '</label>' . (!empty($row[$k]) ? '<div class="mb-2"><img src="' . base_url('uploads/img/' . $row[$k]) . '" alt="" style="max-height:70px;background:#eee;border-radius:8px;padding:4px"></div>' : '')
                        . '<input class="form-control" type="file" name="' . $k . '" accept=".jpg,.jpeg,.png,.webp"><small class="form-text text-muted d-block">JPG/PNG/WebP, maks 2 MB.</small></div>';
                }
            }
            if ($judul === 'Pendaftaran & pembayaran') {
                echo '<div class="col-md-6"><label class="form-label">Gambar QRIS</label>' . (!empty($row['qris_gambar']) ? '<div class="mb-2"><img src="' . base_url('uploads/img/qris/' . $row['qris_gambar']) . '" alt="QRIS" style="max-height:140px;border-radius:8px"></div>' : '')
                    . '<input class="form-control" type="file" name="qris" accept=".jpg,.jpeg,.png,.webp"></div>';
                echo '<div class="col-md-6 d-flex align-items-end"><label class="form-check form-switch"><input class="form-check-input" type="checkbox" name="qris_aktif" value="1"' . (($row['qris_aktif'] ?? '1') === '1' ? ' checked' : '') . '><span class="form-check-label">Tampilkan opsi QRIS di pendaftaran</span></label></div>';
            } ?>
        </div></div>
    </div>
    <?php endforeach; ?>
    <div class="mb-4"><button class="btn btn-primary" type="submit">Simpan Pengaturan</button></div>
</form>
