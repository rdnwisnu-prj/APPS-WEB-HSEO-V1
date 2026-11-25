<form method="post" action="<?= base_url('Admin/PengaturanWeb/save') ?>" enctype="multipart/form-data">
    <div class="card">
        <div class="card-header border-bottom"><h5 class="card-title mb-0">Identitas & Kontak</h5></div>
        <div class="card-body"><div class="row g-3">
            <?php foreach ($fields as [$n, $l, $t, $c]) {
                echo $t === 'textarea' ? f_textarea($n, $l, $row, ['col' => $c, 'rows' => 3]) : f_input($n, $l, $row, ['col' => $c]);
            } ?>
            <?= f_file('logo', 'Logo', $row['logo'] ?? '', '', ['col' => 6]) ?>
            <?= f_file('icon', 'Favicon', $row['icon'] ?? '', '', ['col' => 6]) ?>
        </div></div>
        <div class="card-footer"><button class="btn btn-primary" type="submit">Simpan</button></div>
    </div>
</form>
