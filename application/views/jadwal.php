<section class="hx-section">
    <div class="hx-container" id="jadwal-filter">
        <div class="hx-toolbar">
            <div class="hx-chips" style="margin:0">
                <button class="hx-chip on" data-fkat="all" type="button">Semua Kategori</button>
                <?php foreach ($menu_kategori as $k) : ?>
                    <button class="hx-chip" data-fkat="<?= html_escape($k['slug_kategori']) ?>" type="button"><?= html_escape($k['nama_kategori']) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="hx-seg"><button class="on" data-view="card" type="button"><i class="fas fa-th-large"></i> Card</button><button data-view="table" type="button"><i class="fas fa-list"></i> Tabel</button></div>
        </div>
        <div class="hx-toolbar">
            <div class="hx-chips" style="margin:0">
                <button class="hx-chip on" data-fsert="all" type="button">Semua Sertifikasi</button>
                <?php foreach ($sertifikasi as $s) : ?>
                    <button class="hx-chip" data-fsert="<?= html_escape($s) ?>" type="button"><?= html_escape($s) ?></button>
                <?php endforeach; ?>
            </div>
            <div class="hx-search"><i class="fas fa-search"></i><input id="jadwal-q" class="hx-input" type="search" placeholder="Cari pelatihan…"></div>
        </div>

        <div id="jadwal-empty" class="hx-alert ok" style="display:<?= $jadwal ? 'none' : 'block' ?>">Tidak ada jadwal yang cocok dengan filter.</div>

        <div id="view-card" class="hx-grid g3">
            <?php foreach ($jadwal as $j) :
                $sisa = $j['kuota'] ? max(0, $j['kuota'] - $j['terisi']) : null;
                $penuh = $j['status'] !== 'buka' || ($sisa !== null && $sisa <= 0);
                $h = harga_training($j, $j);
                $ts = strtotime($j['tgl_mulai']); ?>
                <article class="hx-card" data-kat="<?= html_escape($j['slug_kategori']) ?>" data-sert="<?= html_escape($j['sertifikasi']) ?>" data-title="<?= html_escape(strtolower($j['judul_training'])) ?>">
                    <div class="body">
                        <div style="display:flex;justify-content:space-between;gap:10px;align-items:center">
                            <span class="hx-badge"><?= html_escape($j['sertifikasi']) ?></span>
                            <span class="hx-badge <?= $penuh ? 'red' : 'blue' ?>"><?= $penuh ? 'Penuh' : ($sisa !== null ? $sisa . ' kursi' : 'Buka') ?></span>
                        </div>
                        <h3><a href="<?= base_url('training/' . $j['slug_training']) ?>"><?= html_escape($j['judul_training']) ?></a></h3>
                        <div class="hx-meta" style="flex-direction:column;gap:6px">
                            <span><i class="far fa-calendar-alt"></i><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></span>
                            <span><i class="fas fa-map-marker-alt"></i><?= html_escape($j['lokasi']) ?></span>
                            <span><i class="fas fa-tag"></i><?= html_escape($j['nama_kategori']) ?></span>
                        </div>
                        <div class="foot">
                            <div class="hx-price"><?php if ($h) : ?><?php if ($h['earlybird']) : ?><s><?= rupiah($h['normal']) ?></s><?php endif; ?><?= rupiah($h['aktif']) ?><?php else : ?><small>Hubungi kami</small><?php endif; ?></div>
                            <a class="hx-btn primary sm" <?= $penuh ? 'style="opacity:.45;pointer-events:none"' : '' ?> href="<?= base_url('daftar?jadwal=' . $j['id_jadwal']) ?>">Daftar</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div id="view-table" class="hx-tablewrap" style="display:none"><table class="hx-table">
            <thead><tr><th>Pelatihan</th><th>Tanggal</th><th>Lokasi</th><th>Sertifikasi</th><th>Kursi</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($jadwal as $j) :
                $sisa = $j['kuota'] ? max(0, $j['kuota'] - $j['terisi']) : null;
                $penuh = $j['status'] !== 'buka' || ($sisa !== null && $sisa <= 0); ?>
                <tr data-kat="<?= html_escape($j['slug_kategori']) ?>" data-sert="<?= html_escape($j['sertifikasi']) ?>" data-title="<?= html_escape(strtolower($j['judul_training'])) ?>">
                    <td><a class="t" href="<?= base_url('training/' . $j['slug_training']) ?>"><?= html_escape($j['judul_training']) ?></a><br><small style="color:var(--muted)"><?= html_escape($j['nama_kategori']) ?></small></td>
                    <td><?= rentang_tgl($j['tgl_mulai'], $j['tgl_selesai']) ?></td>
                    <td><?= html_escape($j['lokasi']) ?></td>
                    <td><span class="hx-badge"><?= html_escape($j['sertifikasi']) ?></span></td>
                    <td><?= $penuh ? '<span class="hx-badge red">Penuh</span>' : ($sisa === null ? '-' : $sisa) ?></td>
                    <td style="text-align:right"><a class="hx-btn primary sm" <?= $penuh ? 'style="opacity:.45;pointer-events:none"' : '' ?> href="<?= base_url('daftar?jadwal=' . $j['id_jadwal']) ?>">Daftar</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</section>
