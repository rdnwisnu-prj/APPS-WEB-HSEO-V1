<form method="post" action="<?= base_url('Admin/Role/akses_save/' . $role['id_role']) ?>">
    <div class="card">
        <div class="card-header border-bottom"><h5 class="card-title mb-0">Menu yang boleh diakses</h5></div>
        <div class="card-body">
            <?php if ($locked) : ?><div class="alert alert-info">Superadmin selalu punya akses penuh.</div><?php endif; ?>
            <?php $cur = null; foreach ($menus as $m) : ?>
                <?php if ($m['header'] !== $cur) : $cur = $m['header']; ?><h6 class="mt-3 text-muted"><?= html_escape($cur) ?></h6><?php endif; ?>
                <label class="form-check d-block">
                    <input class="form-check-input" type="checkbox" name="menu[]" value="<?= (int) $m['id_menu'] ?>"
                        <?= ($locked || in_array((int) $m['id_menu'], $granted, true)) ? 'checked' : '' ?> <?= $locked ? 'disabled' : '' ?>>
                    <span class="form-check-label"><i class="<?= html_escape($m['icon_menu']) ?> me-1"></i><?= html_escape($m['nama_menu']) ?> <small class="text-muted">(<?= html_escape($m['url_menu']) ?>)</small></span>
                </label>
            <?php endforeach; ?>
        </div>
        <?php if (!$locked) : ?><div class="card-footer"><button class="btn btn-primary" type="submit">Simpan Akses</button></div><?php endif; ?>
    </div>
</form>
