<?php
defined('BASEPATH') or exit('No direct script access allowed');

/** Helper render form Tabler. $row = array nilai (edit) atau []. */

if (!function_exists('a_val')) {
    function a_val($row, $name, $def = '')
    {
        $p = isset($_POST[$name]) ? $_POST[$name] : null;
        if ($p !== null) {
            return $p;
        }
        return isset($row[$name]) && $row[$name] !== null ? $row[$name] : $def;
    }
}

if (!function_exists('f_input')) {
    function f_input($name, $label, $row = [], $o = [])
    {
        $type = $o['type'] ?? 'text';
        $req = !empty($o['required']) ? ' required' : '';
        $extra = $o['attr'] ?? '';
        $hint = !empty($o['hint']) ? '<small class="form-text text-muted d-block">' . html_escape($o['hint']) . '</small>' : '';
        $col = $o['col'] ?? 12;
        return '<div class="col-md-' . $col . '"><label class="form-label' . ($req ? ' required' : '') . '" for="f_' . $name . '">' . html_escape($label) . '</label>'
            . '<input class="form-control" id="f_' . $name . '" type="' . $type . '" name="' . $name . '" value="' . html_escape(a_val($row, $name, $o['default'] ?? '')) . '"' . $req . ' ' . $extra . '>' . $hint . '</div>';
    }
}

if (!function_exists('f_textarea')) {
    function f_textarea($name, $label, $row = [], $o = [])
    {
        $rows = $o['rows'] ?? 4;
        $hint = !empty($o['hint']) ? '<small class="form-text text-muted d-block">' . html_escape($o['hint']) . '</small>' : '';
        $req = !empty($o['required']) ? ' required' : '';
        return '<div class="col-md-' . ($o['col'] ?? 12) . '"><label class="form-label' . ($req ? ' required' : '') . '" for="f_' . $name . '">' . html_escape($label) . '</label>'
            . '<textarea class="form-control" id="f_' . $name . '" name="' . $name . '" rows="' . $rows . '"' . $req . '>' . html_escape(a_val($row, $name)) . '</textarea>' . $hint . '</div>';
    }
}

if (!function_exists('f_select')) {
    /** $opts: [value => label] */
    function f_select($name, $label, $opts, $row = [], $o = [])
    {
        $cur = (string) a_val($row, $name, $o['default'] ?? '');
        $req = !empty($o['required']) ? ' required' : '';
        $h = '<div class="col-md-' . ($o['col'] ?? 12) . '"><label class="form-label' . ($req ? ' required' : '') . '" for="f_' . $name . '">' . html_escape($label) . '</label><select class="form-select" id="f_' . $name . '" name="' . $name . '"' . $req . '>';
        if (!empty($o['empty'])) {
            $h .= '<option value="">' . html_escape($o['empty']) . '</option>';
        }
        foreach ($opts as $v => $l) {
            $h .= '<option value="' . html_escape($v) . '"' . ((string) $v === $cur ? ' selected' : '') . '>' . html_escape($l) . '</option>';
        }
        return $h . '</select></div>';
    }
}

if (!function_exists('f_check')) {
    function f_check($name, $label, $row = [], $o = [])
    {
        $on = (string) a_val($row, $name, $o['default'] ?? 0) === '1';
        return '<div class="col-md-' . ($o['col'] ?? 12) . '"><label class="form-check form-switch"><input type="hidden" name="' . $name . '" value="0"><input class="form-check-input" type="checkbox" name="' . $name . '" value="1"' . ($on ? ' checked' : '') . '><span class="form-check-label">' . html_escape($label) . '</span></label></div>';
    }
}

if (!function_exists('f_file')) {
    function f_file($name, $label, $current = '', $folder = 'training', $o = [])
    {
        $prev = $current ? '<div class="mb-2"><img src="' . base_url('uploads/img/' . $folder . '/' . $current) . '" alt="" style="max-height:90px;border-radius:8px"></div>' : '';
        return '<div class="col-md-' . ($o['col'] ?? 12) . '"><label class="form-label" for="f_' . $name . '">' . html_escape($label) . '</label>' . $prev
            . '<input class="form-control" id="f_' . $name . '" type="file" name="' . $name . '" accept=".jpg,.jpeg,.png,.webp"><small class="form-text text-muted d-block">JPG/PNG/WebP, maks 2 MB.</small></div>';
    }
}

if (!function_exists('badge_status')) {
    function badge_status($s)
    {
        $m = ['baru' => 'badge-soft-warning', 'dikonfirmasi' => 'badge-soft-info', 'lunas' => 'badge-soft-success', 'batal' => 'badge-soft-danger',
              'buka' => 'badge-soft-success', 'penuh' => 'badge-soft-danger', 'selesai' => 'badge-soft-secondary'];
        return '<span class="badge ' . ($m[$s] ?? 'badge-soft-secondary') . '">' . html_escape(ucfirst($s)) . '</span>';
    }
}

if (!function_exists('badge_aktif')) {
    function badge_aktif($on, $yes = 'Aktif', $no = 'Nonaktif')
    {
        return $on ? '<span class="badge badge-soft-success">' . $yes . '</span>' : '<span class="badge badge-soft-secondary">' . $no . '</span>';
    }
}

if (!function_exists('aksi_tabel')) {
    /**
     * Dropdown aksi baris tabel (gaya Setting/Menu).
     * $items: [[label, url, icon, class]]; class 'btn-destroy' = konfirmasi hapus (POST via proses.js).
     */
    function aksi_tabel(array $items)
    {
        $h = '<div class="dropdown table-action"><button class="action-icon btn btn-xs shadow btn-icon btn-outline-light" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="ti ti-dots-vertical"></i></button><ul class="dropdown-menu dropdown-menu-right">';
        foreach ($items as $i) {
            $h .= '<li><a class="dropdown-item ' . ($i[3] ?? '') . '" href="' . $i[1] . '"><i class="ti ' . ($i[2] ?? 'ti-point') . ' me-2 text-muted"></i>' . html_escape($i[0]) . '</a></li>';
        }
        return $h . '</ul></div>';
    }
}

if (!function_exists('aksi_ubah_hapus')) {
    function aksi_ubah_hapus($ubahUrl, $hapusUrl, array $extra = [])
    {
        $items = $extra;
        $items[] = ['Ubah', $ubahUrl, 'ti-pencil'];
        $items[] = ['Hapus', $hapusUrl, 'ti-trash', 'btn-destroy'];
        return aksi_tabel($items);
    }
}

if (!function_exists('btn_hapus')) {
    /** Kompatibilitas: tautan konfirmasi SweetAlert (POST via proses.js). */
    function btn_hapus($url, $label = 'Hapus')
    {
        return '<a class="btn btn-sm btn-outline-danger btn-destroy" href="' . $url . '">' . $label . '</a>';
    }
}

if (!function_exists('f_seo_card')) {
    /** Card "Pengaturan SEO" (kolom title/meta_keyword/meta_desc) dengan penghitung karakter. */
    function f_seo_card($row = [])
    {
        $cnt = function ($id, $max) { return '<small class="form-text text-muted d-block">Rekomendasi ±' . $max . ' karakter · <span data-seo-count="' . $id . '" data-max="' . $max . '">0</span> karakter</small>'; };
        return '<div class="card"><div class="card-header border-bottom"><h5 class="card-title mb-0">Pengaturan SEO</h5></div><div class="card-body"><div class="row g-3">'
            . f_input('title', 'SEO: Judul Halaman', $row, ['attr' => 'maxlength="255"', 'hint' => 'Kosongkan untuk memakai judul konten.']) . $cnt('f_title', 60)
            . f_input('meta_keyword', 'SEO: Keyword', $row, ['attr' => 'maxlength="500"', 'hint' => 'Pisahkan dengan koma. Untuk kebutuhan internal, bukan faktor ranking Google.'])
            . f_textarea('meta_desc', 'SEO: Deskripsi', $row, ['rows' => 3, 'hint' => 'Kosongkan untuk memakai ringkasan konten.']) . $cnt('f_meta_desc', 160)
            . '</div></div></div>'
            . '<script>document.querySelectorAll("[data-seo-count]").forEach(function(c){var i=document.getElementById(c.dataset.seoCount),m=+c.dataset.max;if(!i)return;var u=function(){var n=i.value.length;c.textContent=n;c.className=n>m?"text-warning fw-bold":"";};i.addEventListener("input",u);u();});</script>';
    }
}

if (!function_exists('seo_post')) {
    /** Ambil & bersihkan field SEO dari POST (boleh kosong). */
    function seo_post()
    {
        $ci = get_instance();
        return [
            'title'        => mb_substr(seo_bersih($ci->input->post('title')), 0, 255),
            'meta_keyword' => mb_substr(seo_bersih($ci->input->post('meta_keyword')), 0, 500),
            'meta_desc'    => mb_substr(seo_bersih($ci->input->post('meta_desc')), 0, 1000),
        ];
    }
}
