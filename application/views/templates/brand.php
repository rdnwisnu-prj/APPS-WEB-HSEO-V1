<?php
/**
 * Brand admin: logo upload (tab_konfig.logo) bila ada, jika tidak wordmark teks Cakra Training Center.
 * Param opsional: $variant = 'full' (default) | 'mono' (monogram, sidebar ciut); $dark = true untuk mode gelap.
 */
static $ctc_brand = null;
if ($ctc_brand === null) {
    $row = $this->db->select('nama_web, logo')->get('tab_konfig')->row_array() ?: [];
    $ctc_brand = [
        'nama' => !empty($row['nama_web']) ? $row['nama_web'] : 'Cakra Training Center',
        'logo' => (!empty($row['logo']) && is_file(FCPATH . 'uploads/img/' . $row['logo'])) ? base_url('uploads/img/' . $row['logo']) : '',
    ];
}
$variant = isset($variant) ? $variant : 'full';
if ($ctc_brand['logo'] && $variant === 'full') : ?>
<img class="ctc-brand-img" src="<?= $ctc_brand['logo'] ?>" alt="<?= html_escape($ctc_brand['nama']) ?>">
<?php else : ?>
<span class="ctc-brand<?= !empty($dark) ? ' on-dark' : '' ?>"><span class="ctc-mk" aria-hidden="true">CTC</span><?php if ($variant === 'full') : ?><span class="ctc-nm"><?= html_escape($ctc_brand['nama']) ?></span><?php else : ?><span class="visually-hidden"><?= html_escape($ctc_brand['nama']) ?></span><?php endif; ?></span>
<?php endif; ?>
