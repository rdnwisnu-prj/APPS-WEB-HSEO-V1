<?php
$cover = function ($a) {
    if (!empty($a['banner_galeri']) && is_file(FCPATH . 'uploads/img/galeri/banner/' . $a['banner_galeri'])) {
        return base_url('uploads/img/galeri/banner/' . $a['banner_galeri']);
    }
    foreach ($a['items'] as $it) {
        if (($it['tipe'] ?? 'foto') === 'foto' && $it['foto']) {
            return base_url('uploads/img/galeri/foto/' . $it['foto']);
        }
    }
    return base_url('assets/hseo/img/placeholder.svg');
};
$json = [];
foreach ($albums as $a) {
    $json[$a['id']] = ['judul' => $a['nama_galeri'], 'items' => array_map(function ($it) {
        return ($it['tipe'] ?? 'foto') === 'video'
            ? ['t' => 'v', 'u' => $it['video_url']]
            : ['t' => 'f', 'u' => base_url('uploads/img/galeri/foto/' . $it['foto'])];
    }, $a['items'])];
}
?>
<section class="hx-section alt">
    <div class="hx-container">
        <div class="hx-head"><span class="hx-eyebrow">Dokumentasi</span><h2>Dokumentasi kegiatan Cakra Training Center</h2><p>Dokumentasi pelatihan 2 tahun terakhir. Klik thumbnail untuk melihat foto dan video per batch.</p></div>
        <?php if (!$albums) : ?><p style="color:var(--muted)">Belum ada dokumentasi.</p><?php endif; ?>
        <div class="hx-thumbs">
            <?php foreach ($albums as $a) : ?>
                <button class="hx-thumb" type="button" data-album="<?= $a['id'] ?>" aria-label="Buka album <?= html_escape($a['nama_galeri']) ?>">
                    <img src="<?= html_escape($cover($a)) ?>" alt="" loading="lazy">
                    <span class="cnt"><i class="far fa-images"></i> <?= count($a['items']) ?></span>
                    <span class="cap"><b><?= html_escape($a['nama_galeri']) ?></b><small><?= tgl_pendek($a['tgl_galeri']) ?></small></span>
                </button>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<div class="hx-lb" id="hx-lb" role="dialog" aria-modal="true" aria-label="Dokumentasi">
    <header><b id="lb-title"></b><button type="button" id="lb-close" aria-label="Tutup">&times;</button></header>
    <div class="stage" id="lb-stage"><button class="nv p" type="button" id="lb-prev" aria-label="Sebelumnya"><i class="fas fa-chevron-left"></i></button><button class="nv n" type="button" id="lb-next" aria-label="Berikutnya"><i class="fas fa-chevron-right"></i></button></div>
    <div class="strip" id="lb-strip"></div>
</div>
<script>
(function () {
  var data = <?= json_encode($json, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
  var lb = document.getElementById('lb'), box = document.getElementById('hx-lb'), stage = document.getElementById('lb-stage'), strip = document.getElementById('lb-strip'), ttl = document.getElementById('lb-title');
  var cur = null, idx = 0;
  function show(i) {
    var al = data[cur]; if (!al || !al.items.length) return; idx = (i + al.items.length) % al.items.length;
    var old = stage.querySelector('.m'); if (old) old.remove();
    var it = al.items[idx], el;
    if (it.t === 'v') { el = document.createElement('iframe'); el.src = it.u; el.allow = 'fullscreen; encrypted-media'; el.setAttribute('allowfullscreen', ''); }
    else { el = document.createElement('img'); el.src = it.u; el.alt = al.judul; }
    el.className = 'm'; stage.insertBefore(el, stage.firstChild);
    [].forEach.call(strip.children, function (c, k) { c.classList.toggle('on', k === idx); });
  }
  function open(id) {
    cur = id; var al = data[id]; ttl.textContent = al.judul; strip.innerHTML = '';
    al.items.forEach(function (it, k) { var im = document.createElement('img'); im.src = it.t === 'f' ? it.u : '<?= base_url('assets/hseo/img/placeholder.svg') ?>'; im.alt = ''; im.addEventListener('click', function () { show(k); }); strip.appendChild(im); });
    box.classList.add('open'); document.body.style.overflow = 'hidden'; show(0);
  }
  function close() { box.classList.remove('open'); document.body.style.overflow = ''; var old = stage.querySelector('.m'); if (old) old.remove(); }
  [].forEach.call(document.querySelectorAll('.hx-thumb'), function (b) { b.addEventListener('click', function () { open(b.getAttribute('data-album')); }); });
  document.getElementById('lb-close').addEventListener('click', close);
  document.getElementById('lb-prev').addEventListener('click', function () { show(idx - 1); });
  document.getElementById('lb-next').addEventListener('click', function () { show(idx + 1); });
  document.addEventListener('keydown', function (e) { if (!box.classList.contains('open')) return; if (e.key === 'Escape') close(); if (e.key === 'ArrowLeft') show(idx - 1); if (e.key === 'ArrowRight') show(idx + 1); });
})();
</script>
