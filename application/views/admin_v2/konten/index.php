<div class="card">
    <div class="card-header border-bottom"><h5 class="card-title mb-0">Data <?= html_escape($page_title) ?></h5></div>
    <div class="card-body">
        <table id="general" class="table nowrap dt-responsive align-middle table-hover bordered-table" style="width:100%">
            <thead>
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <?php if ($img) : ?><th></th><?php endif; ?>
                    <?php foreach ($cols as $c) : ?><th><?= html_escape($c[0]) ?></th><?php endforeach; ?>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <?php if ($img) : ?><td><?= $r[$img] ? '<img class="thumb-sm" src="' . base_url('uploads/img/' . $imgFolder . '/' . $r[$img]) . '" alt="">' : '' ?></td><?php endif; ?>
                        <?php foreach ($cols as $c) : $v = $r[$c[1]]; ?>
                            <td><?= $c[1] === 'aktif' ? badge_aktif($v) : html_escape((string) $v) ?></td>
                        <?php endforeach; ?>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/' . $cls . '/form/' . $r[$pk]), base_url('Admin/' . $cls . '/delete/' . $r[$pk]), array_map(function ($l) use ($r, $pk) { return [$l[0], base_url(str_replace('{id}', $r[$pk], $l[1])), $l[2] ?? 'ti-point']; }, $rowLinks ?? [])) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
