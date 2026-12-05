<div class="card">
    <div class="card-header"><h5 class="card-title mb-0">Data <?= html_escape($page_title) ?></h5></div>
    <div class="card-body">
        <div class="table-responsive"><table id="general" class="table table-nowrap">
            <thead class="thead-light">
                <tr>
                    <th class="text-center" style="width:5%">No</th>
                    <?php if ($img) : ?><th class="col-thumb">Gambar</th><?php endif; ?>
                    <?php foreach ($cols as $c) : ?><th><?= html_escape($c[0]) ?></th><?php endforeach; ?>
                    <th class="text-center" style="width:5%">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($rows as $r) : ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <?php if ($img) : ?>
                            <td class="col-thumb">
                                <?php if (!empty($r[$img])) : $src = base_url('uploads/img/' . $imgFolder . '/' . rawurlencode($r[$img])); ?>
                                    <a href="<?= html_escape($src) ?>" target="_blank" rel="noopener"><img class="thumb-sm" src="<?= html_escape($src) ?>" alt="" loading="lazy" onerror="this.parentNode.outerHTML='<span class=&quot;thumb-empty&quot;><i class=&quot;ti ti-photo-off&quot;></i></span>'"></a>
                                <?php else : ?>
                                    <span class="thumb-empty" title="Belum ada gambar"><i class="ti ti-photo"></i></span>
                                <?php endif; ?>
                            </td>
                        <?php endif; ?>
                        <?php foreach ($cols as $i => $c) : $v = $r[$c[1]] ?? ''; $fmt = $c[2] ?? ''; ?>
                            <td<?= $i === 0 ? ' class="col-judul"' : '' ?>><?php if ($c[1] === 'aktif') { echo badge_aktif($v); } elseif ($fmt === 'tgl') { echo html_escape(tgl_pendek($v)); } else { echo html_escape((string) $v); } ?></td>
                        <?php endforeach; ?>
                        <td class="text-center"><?= aksi_ubah_hapus(base_url('Admin/' . $cls . '/form/' . $r[$pk]), base_url('Admin/' . $cls . '/delete/' . $r[$pk]), array_map(function ($l) use ($r, $pk) { return [$l[0], base_url(str_replace('{id}', $r[$pk], $l[1])), $l[2] ?? 'ti-point']; }, $rowLinks ?? []), !empty($offcanvas) ? 'js-oc' : '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
