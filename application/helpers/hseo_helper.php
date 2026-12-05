<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('rupiah')) {
    function rupiah($n)
    {
        return 'Rp ' . number_format((float) $n, 0, ',', '.');
    }
}

if (!function_exists('tgl_pendek')) {
    function tgl_pendek($date)
    {
        if (!$date || $date === '0000-00-00') {
            return '-';
        }
        $b = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $t = strtotime($date);
        return date('j', $t) . ' ' . $b[(int) date('n', $t) - 1] . ' ' . date('Y', $t);
    }
}

if (!function_exists('rentang_tgl')) {
    function rentang_tgl($mulai, $selesai)
    {
        if (!$selesai || $selesai === $mulai) {
            return tgl_pendek($mulai);
        }
        return tgl_pendek($mulai) . ' - ' . tgl_pendek($selesai);
    }
}

if (!function_exists('baris_list')) {
    /** Pecah teks multi-baris menjadi array item (untuk materi, tujuan, fasilitas). */
    function baris_list($text)
    {
        $out = [];
        foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $l) {
            $l = trim(ltrim(trim($l), "-*\xE2\x80\xA2 "));
            if ($l !== '') {
                $out[] = $l;
            }
        }
        return $out;
    }
}

if (!function_exists('harga_training')) {
    /**
     * Hitung harga efektif. Return: ['normal','aktif','earlybird'(bool),'hemat'] atau null bila belum ada harga.
     */
    function harga_training($t, $jadwal = null)
    {
        $normal = (int) ($t['harga_normal'] ?? 0);
        if ($jadwal && !empty($jadwal['harga_override'])) {
            $normal = (int) $jadwal['harga_override'];
        }
        if ($normal <= 0) {
            return null;
        }
        $eb = (int) ($t['harga_earlybird'] ?? 0);
        $ebAktif = $eb > 0 && $eb < $normal && !empty($t['earlybird_sampai']) && $t['earlybird_sampai'] >= date('Y-m-d')
            && !($jadwal && !empty($jadwal['harga_override']));
        return [
            'normal' => $normal,
            'aktif' => $ebAktif ? $eb : $normal,
            'earlybird' => $ebAktif,
            'hemat' => $ebAktif ? $normal - $eb : 0,
        ];
    }
}

if (!function_exists('img_training')) {
    function img_training($file)
    {
        $path = $file ? FCPATH . 'uploads/img/training/' . basename($file) : '';
        if ($path !== '' && is_file($path)) {
            return base_url('uploads/img/training/' . rawurlencode(basename($file))) . '?v=' . filemtime($path);
        }
        return base_url('assets/hseo/img/placeholder.svg');
    }
}

if (!function_exists('make_slug')) {
    function make_slug($text)
    {
        $s = strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', (string) $text), '-'));
        return $s !== '' ? $s : 'item';
    }
}

if (!function_exists('upload_gambar')) {
    /**
     * Upload gambar aman. Return nama file, null bila tidak ada file, false bila gagal (pesan di $err).
     */
    function upload_gambar($field, $folder, &$err = null, $maxKb = 2048)
    {
        if (empty($_FILES[$field]['name'])) {
            return null;
        }
        $ci = get_instance();
        $dir = FCPATH . 'uploads/img/' . trim($folder, '/') . '/';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        $cfg = [
            'upload_path' => $dir,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size' => $maxKb,
            'encrypt_name' => true,
        ];
        $ci->load->library('upload');
        $ci->upload->initialize($cfg, true);
        if (!$ci->upload->do_upload($field)) {
            $err = strip_tags($ci->upload->display_errors('', ''));
            return false;
        }
        return $ci->upload->data('file_name');
    }
}

if (!function_exists('hapus_gambar')) {
    function hapus_gambar($folder, $file)
    {
        if ($file) {
            $p = FCPATH . 'uploads/img/' . trim($folder, '/') . '/' . basename($file);
            if (is_file($p)) {
                @unlink($p);
            }
        }
    }
}

if (!function_exists('hx_setting')) {
    /** Baca satu nilai pengaturan situs (tab_pengaturan_hseo), di-cache per request. */
    function hx_setting($key, $default = '')
    {
        static $all = null;
        if ($all === null) {
            $ci = get_instance();
            $all = [];
            if ($ci->db->table_exists('tab_pengaturan_hseo')) {
                $all = array_column($ci->db->get('tab_pengaturan_hseo')->result_array(), 'nilai', 'kunci');
            }
        }
        return (isset($all[$key]) && $all[$key] !== '') ? $all[$key] : $default;
    }
}

if (!function_exists('hx_hex')) {
    /** Validasi kode warna hex (#rgb / #rrggbb); fallback bila tidak valid. */
    function hx_hex($v, $fallback)
    {
        return preg_match('/^#([0-9a-f]{3}|[0-9a-f]{6})$/i', (string) $v) ? $v : $fallback;
    }
}

if (!function_exists('hx_theme_css')) {
    /** Blok <style> override variabel warna dari pengaturan admin. */
    function hx_theme_css()
    {
        $g = hx_hex(hx_setting('warna_utama'), '#1e9e5a');
        $n = hx_hex(hx_setting('warna_gelap'), '#0b2545');
        $y = hx_hex(hx_setting('warna_aksen'), '#ffc20e');
        return '<style id="hx-theme">:root{--green:' . $g . ';--green-d:color-mix(in srgb,' . $g . ' 80%,#000);--green-l:color-mix(in srgb,' . $g . ' 12%,#fff);--navy:' . $n . ';--navy-2:color-mix(in srgb,' . $n . ' 85%,#fff);--yellow:' . $y . '}</style>';
    }
}

if (!function_exists('wa_nomor')) {
    /** Normalisasi nomor ke format 62xxxxxxxxxx untuk wa.me. */
    function wa_nomor($n)
    {
        $n = preg_replace('/\D+/', '', (string) $n);
        if ($n === '') {
            return '';
        }
        if (strpos($n, '0') === 0) {
            $n = '62' . substr($n, 1);
        } elseif (strpos($n, '8') === 0) {
            $n = '62' . $n;
        }
        return $n;
    }
}

if (!function_exists('wa_link')) {
    function wa_link($nomor, $pesan = '')
    {
        $n = wa_nomor($nomor);
        return $n === '' ? '#' : 'https://wa.me/' . $n . ($pesan !== '' ? '?text=' . rawurlencode($pesan) : '');
    }
}

if (!function_exists('wa_pics')) {
    /** Daftar PIC marketing [[nama, nomor]] yang nomornya sudah diisi. */
    function wa_pics()
    {
        $out = [];
        foreach ([1, 2] as $i) {
            $no = hx_setting('wa_pic' . $i . '_nomor');
            if ($no !== '') {
                $out[] = ['nama' => hx_setting('wa_pic' . $i . '_nama', 'Marketing ' . $i), 'nomor' => $no];
            }
        }
        return $out;
    }
}

if (!function_exists('reg_status_map')) {
    /** Satu-satunya sumber label & warna status pendaftaran: status => [label, kelas badge peserta, kelas badge admin]. */
    function reg_status_map()
    {
        return [
            'baru' => ['Menunggu Pembayaran', 'warn', 'badge-soft-warning'],
            'dikonfirmasi' => ['Dikonfirmasi', 'warn', 'badge-soft-info'],
            'lunas' => ['Pembayaran Terkonfirmasi', 'ok', 'badge-soft-success'],
            'kedaluwarsa' => ['Kedaluwarsa', 'bad', 'badge-soft-secondary'],
            'batal' => ['Dibatalkan', 'bad', 'badge-soft-danger'],
        ];
    }
}

if (!function_exists('reg_status_label')) {
    function reg_status_label($status)
    {
        $m = reg_status_map();
        return isset($m[$status]) ? $m[$status][0] : ucfirst((string) $status);
    }
}

if (!function_exists('reg_status_efektif')) {
    /** Status yang benar-benar berlaku: 'baru' yang melewati batas bayar dianggap 'kedaluwarsa' walau update DB belum jalan. */
    function reg_status_efektif($reg)
    {
        if (($reg['status'] ?? '') === 'baru' && !empty($reg['hold_sampai']) && strtotime($reg['hold_sampai']) < time()) {
            return 'kedaluwarsa';
        }
        return $reg['status'] ?? '';
    }
}

if (!function_exists('reg_sisa_detik')) {
    /** Sisa detik sampai batas bayar (dihitung server), 0 bila tidak ada/lewat. */
    function reg_sisa_detik($reg)
    {
        return empty($reg['hold_sampai']) ? 0 : max(0, strtotime($reg['hold_sampai']) - time());
    }
}

if (!function_exists('tgl_waktu_wib')) {
    function tgl_waktu_wib($dt)
    {
        return $dt ? tgl_pendek($dt) . ' ' . date('H:i', strtotime($dt)) . ' WIB' : '-';
    }
}

if (!function_exists('reg_secret')) {
    function reg_secret()
    {
        $s = (string) getenv('HSEO_RESET_SECRET');
        if ($s === '') {
            $ci = get_instance();
            $ci->config->load('hseo_secret', true, true);
            $s = (string) $ci->config->item('reset_secret', 'hseo_secret');
        }
        return strlen($s) >= 32 ? $s : '';
    }
}

if (!function_exists('reg_token')) {
    /** Token HMAC untuk halaman status pendaftaran (tanpa login). Kosong bila secret belum diatur. */
    function reg_token($kode)
    {
        $s = reg_secret();
        return $s === '' ? '' : substr(hash_hmac('sha256', 'reg-status|' . $kode, $s), 0, 32);
    }
}

if (!function_exists('reg_token_valid')) {
    function reg_token_valid($kode, $token)
    {
        $t = reg_token($kode);
        return $t !== '' && is_string($token) && hash_equals($t, $token);
    }
}

if (!function_exists('reg_url_status')) {
    function reg_url_status($kode)
    {
        return base_url('daftar/sukses/' . rawurlencode($kode)) . '?t=' . reg_token($kode);
    }
}

if (!function_exists('wa_pesan_pendaftaran')) {
    /** Pesan WhatsApp prefill setelah pendaftaran (tidak dikirim otomatis). */
    function wa_pesan_pendaftaran($reg)
    {
        $batch = !empty($reg['tgl_mulai'])
            ? trim(($reg['kode_batch'] ? $reg['kode_batch'] . ' - ' : '') . rentang_tgl($reg['tgl_mulai'], $reg['tgl_selesai']) . ($reg['lokasi'] ? ', ' . $reg['lokasi'] : ''))
            : 'Belum ditentukan';
        return "Halo Admin Cakra Training Center, saya sudah mendaftar pelatihan.\n"
            . "Nama: {$reg['nama']}\nKode registrasi: {$reg['kode_reg']}\nPelatihan: {$reg['judul_training']}\nBatch: {$batch}\n"
            . 'Jumlah peserta: ' . (int) $reg['jumlah_peserta'] . " orang\n"
            . 'Metode pembayaran: ' . ($reg['metode_bayar'] === 'qris' ? 'QRIS' : 'Konfirmasi via WhatsApp') . "\n"
            . 'Batas pembayaran: ' . tgl_waktu_wib($reg['hold_sampai']) . "\n"
            . 'Mohon informasi pembayaran. Terima kasih.';
    }
}

if (!function_exists('wa_pesan_kedaluwarsa')) {
    function wa_pesan_kedaluwarsa($reg)
    {
        return "Halo Admin Cakra Training Center, pendaftaran saya dengan kode {$reg['kode_reg']} ({$reg['judul_training']}) atas nama {$reg['nama']} sudah kedaluwarsa karena melewati batas pembayaran 1x24 jam. Mohon bantuan untuk tindak lanjutnya. Terima kasih.";
    }
}

if (!function_exists('hx_countdown_script')) {
    /** Skrip hitung mundur untuk elemen [data-hx-countdown=detik]; dicetak sekali per halaman. */
    function hx_countdown_script()
    {
        static $done = false;
        if ($done) {
            return '';
        }
        $done = true;
        return '<script>(function(){var els=document.querySelectorAll("[data-hx-countdown]");if(!els.length)return;var t0=Date.now();var p=function(n){return n<10?"0"+n:n};'
            . 'var tick=function(){var any=false;els.forEach(function(el){var s=Math.max(0,parseInt(el.getAttribute("data-hx-countdown"),10)-Math.floor((Date.now()-t0)/1000));'
            . 'if(s>0){any=true;var d=Math.floor(s/86400),h=Math.floor(s%86400/3600),m=Math.floor(s%3600/60);el.textContent=(d?d+" hari ":"")+p(h)+":"+p(m)+":"+p(s%60);}else{el.textContent="Waktu pembayaran habis";}});'
            . 'if(any){setTimeout(tick,1000);}else{setTimeout(function(){location.reload();},2000);}};tick();})();</script>';
    }
}

if (!function_exists('kuota_batch')) {
    /** Kuota efektif batch: nilai kuota batch atau default (maks. 45 slot). */
    function kuota_batch($jadwal)
    {
        $maks = max(1, (int) hx_setting('kuota_default', 45));
        $k = (int) ($jadwal['kuota'] ?? 0);
        return $k > 0 ? min($k, 45) : min($maks, 45);
    }
}

if (!function_exists('tanggal_hari')) {
    /** Daftar tanggal pelaksanaan: dari tab_jadwal_hari bila ada, jika tidak dari rentang mulai-selesai. */
    function tanggal_hari($jadwal)
    {
        $ci = get_instance();
        $rows = $ci->db->order_by('urut')->get_where('tab_jadwal_hari', ['id_jadwal' => (int) $jadwal['id_jadwal']])->result_array();
        if ($rows) {
            return array_column($rows, 'tanggal');
        }
        $out = [];
        $a = strtotime($jadwal['tgl_mulai']);
        $b = strtotime($jadwal['tgl_selesai'] ?: $jadwal['tgl_mulai']);
        for ($t = $a; $t <= $b && count($out) < 31; $t += 86400) {
            $out[] = date('Y-m-d', $t);
        }
        return $out;
    }
}

if (!function_exists('kirim_email_akun')) {
    /** Kirim email akun login peserta. Return true bila MTA menerima. */
    function kirim_email_akun($peserta, $passwordPlain, $reg)
    {
        $ci = get_instance();
        $ci->load->library('email');
        $web = $ci->db->get('tab_konfig')->row_array();
        $nama = $web['nama_web'] ?? 'Cakra Training Center';
        $from = $web['email_web'] ?? 'no-reply@localhost';
        $url = base_url('akun/masuk');
        $pw = $passwordPlain !== null
            ? '<p>Password sementara: <b>' . html_escape($passwordPlain) . '</b><br>Anda diminta mengganti password saat pertama masuk.</p>'
            : '<p>Gunakan password akun Anda yang sudah ada.</p>';
        $ci->email->clear(true);
        $ci->email->from($from, $nama);
        $ci->email->to($peserta['email']);
        $ci->email->subject('Akun peserta ' . $nama . ' - ' . $reg['kode_reg']);
        $ci->email->message('<p>Halo ' . html_escape($peserta['nama']) . ',</p><p>Pembayaran pelatihan <b>' . html_escape($reg['judul_training']) . '</b> (' . html_escape($reg['kode_reg']) . ') telah kami konfirmasi lunas.</p>'
            . '<p>Masuk ke portal peserta: <a href="' . $url . '">' . $url . '</a><br>Email: <b>' . html_escape($peserta['email']) . '</b></p>' . $pw
            . '<p>Di portal Anda dapat mengunggah berkas persyaratan, mengunduh materi dan sertifikat, serta melihat link grup WhatsApp pelatihan.</p>');
        return (bool) @$ci->email->send(false);
    }
}

if (!function_exists('kirim_berkas_privat')) {
    /** Kirim file dari storage privat sebagai unduhan (tanpa URL langsung). */
    function kirim_berkas_privat($path, $namaUnduh)
    {
        if (!is_file($path)) {
            show_404();
        }
        $mime = function_exists('mime_content_type') ? mime_content_type($path) : 'application/octet-stream';
        header('Content-Type: ' . $mime);
        header('X-Content-Type-Options: nosniff');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._ -]/', '_', $namaUnduh) . '"');
        header('Content-Length: ' . filesize($path));
        readfile($path);
        exit;
    }
}

if (!function_exists('artikel_img')) {
    /** URL gambar artikel ('photo' | 'banner') dengan fallback ke jenis lain lalu placeholder. */
    function artikel_img($a, $jenis = 'photo')
    {
        $urut = $jenis === 'banner' ? ['banner' => 'banner_artikel', 'photo' => 'photo_artikel'] : ['photo' => 'photo_artikel', 'banner' => 'banner_artikel'];
        foreach ($urut as $folder => $kolom) {
            $f = isset($a[$kolom]) ? basename((string) $a[$kolom]) : '';
            if ($f !== '' && is_file(FCPATH . 'uploads/img/artikel/' . $folder . '/' . $f)) {
                return base_url('uploads/img/artikel/' . $folder . '/' . rawurlencode($f));
            }
        }
        return base_url('assets/hseo/img/placeholder.svg');
    }
}

if (!function_exists('artikel_ringkas')) {
    /** Ringkasan teks polos dari konten HTML. */
    function artikel_ringkas($html, $max = 160)
    {
        $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $html), ENT_QUOTES, 'UTF-8')));
        return mb_strlen($t) > $max ? rtrim(mb_substr($t, 0, $max)) . '…' : $t;
    }
}

if (!function_exists('waktu_baca')) {
    function waktu_baca($html)
    {
        $n = str_word_count(strip_tags((string) $html));
        return max(1, (int) ceil($n / 200));
    }
}

if (!function_exists('hx_favicon')) {
    /** Tag favicon Cakra Training Center (satu sumber untuk situs, admin, dan auth). */
    function hx_favicon()
    {
        $b = base_url('assets/hseo/favicon/');
        return '<link rel="icon" href="' . $b . 'favicon-cakra.png" sizes="48x48">'
            . '<meta name="theme-color" content="#0b2545">';
    }
}

if (!function_exists('seo_bersih')) {
    /** Teks polos satu baris untuk field SEO (tanpa HTML/JS). */
    function seo_bersih($v)
    {
        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags((string) $v), ENT_QUOTES, 'UTF-8')));
    }
}

if (!function_exists('seo_meta')) {
    /**
     * Metadata halaman detail: SEO konten -> fallback konten -> meta halaman/global.
     * $row memakai kolom title/meta_keyword/meta_desc. $global: ['title','meta_keyword','meta_desc'].
     */
    function seo_meta(array $row, $judul, $teks, array $global)
    {
        $s = function ($k) use ($row) { return seo_bersih($row[$k] ?? ''); };
        $desc = $s('meta_desc') ?: artikel_ringkas($teks, 160);
        return [
            'title'        => $s('title') ?: trim(seo_bersih($judul) . (!empty($global['title']) ? ' | ' . $global['title'] : '')),
            'meta_keyword' => $s('meta_keyword') ?: (string) ($global['meta_keyword'] ?? ''),
            'meta_desc'    => $desc !== '' ? $desc : (string) ($global['meta_desc'] ?? ''),
        ];
    }
}
