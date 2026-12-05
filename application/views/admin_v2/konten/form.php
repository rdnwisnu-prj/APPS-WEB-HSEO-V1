<form method="post" action="<?= base_url('Admin/' . $cls . '/save') ?>" enctype="multipart/form-data" data-oc-form data-oc-open data-oc-title="<?= empty($row[$pk]) ? 'Tambah' : 'Ubah' ?> <?= html_escape($page_title) ?>">
    <input type="hidden" name="<?= $pk ?>" value="<?= (int) ($row[$pk] ?? 0) ?>">
    <div class="row"><div class="col-12 col-lg-8">
        <div class="card">
            <div class="card-header"><h5 class="card-title mb-0"><?= empty($row[$pk]) ? 'Tambah' : 'Ubah' ?> <?= html_escape($page_title) ?></h5></div>
            <div class="card-body"><div class="row g-3">
                <?php foreach ($fields as $f) {
                    [$n, $l, $t, $o] = $f;
                    switch ($t) {
                        case 'textarea': echo f_textarea($n, $l, $row, $o); break;
                        case 'select': echo f_select($n, $l, $o['opts'], $row, $o); break;
                        case 'check': echo f_check($n, $l, $row, $o); break;
                        case 'number': $o['type'] = 'number'; echo f_input($n, $l, $row, $o); break;
                        case 'date': $o['type'] = 'date'; echo f_input($n, $l, $row, $o); break;
                        default: echo f_input($n, $l, $row, $o);
                    }
                } ?>
                <?php if ($img) { echo f_file($img, 'Gambar', $row[$img] ?? '', $imgFolder); } ?>
                <?php foreach (($imgExtra ?? []) as $fld => $fol) { echo f_file($fld, ucfirst(str_replace('_', ' ', $fld)), $row[$fld] ?? '', $fol); } ?>
            </div></div>
        </div>
        <?php if (!empty($seo)) { echo f_seo_card($row); } ?>
        <div class="card">
            <div class="card-footer d-flex gap-2">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a class="btn btn-light" data-oc-cancel href="<?= base_url('Admin/' . $cls) ?>">Batal</a>
            </div>
        </div>
    </div></div>
</form>
