<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Parser impor jadwal. Mendukung dua format:
 *  - "hari"  : satu baris per batch, kolom Hari 1 ... Hari N berisi tanggal (YYYY-MM-DD, DD/MM/YYYY, atau serial Excel).
 *  - "grid"  : grid bulan (JAN..DES) per pelatihan, sel berisi rentang tanggal "4-8" (format file Jadwal Public Training).
 * Hanya parsing murni (tanpa akses DB) agar bisa diuji dari CLI.
 */
class Jadwal_importer
{
    const BULAN = ['JAN' => 1, 'FEB' => 2, 'MAR' => 3, 'APR' => 4, 'MEI' => 5, 'JUN' => 6, 'JUL' => 7, 'AGT' => 8, 'AGU' => 8, 'SEP' => 9, 'SEPT' => 9, 'OKT' => 10, 'NOV' => 11, 'DES' => 12];

    /** @return array [entries[], warnings[]] ; entry: nama, mulai, selesai, hari[], harga, durasi, kategori, program, lokasi, kuota, kode_batch, link_grup_wa, sheet, baris */
    public static function parse(array $sheets, $tahunDefault = null)
    {
        $entries = [];
        $warn = [];
        foreach ($sheets as $nama => $rows) {
            if (!$rows) {
                continue;
            }
            $hdr = self::cariHeader($rows);
            if (!$hdr) {
                $warn[] = "Sheet \"$nama\": header tidak dikenali (butuh kolom Hari 1..N atau JAN..DES) - dilewati.";
                continue;
            }
            $program = self::program($nama, $rows);
            [$e, $w] = $hdr['tipe'] === 'hari' ? self::parseHari($nama, $rows, $hdr, $program) : self::parseGrid($nama, $rows, $hdr, $program, $tahunDefault);
            $entries = array_merge($entries, $e);
            $warn = array_merge($warn, $w);
        }
        return [$entries, $warn];
    }

    private static function cariHeader($rows)
    {
        foreach ($rows as $r => $cells) {
            $hari = [];
            $bulan = [];
            $kolom = [];
            foreach ($cells as $col => $v) {
                $t = strtoupper(trim($v));
                if (preg_match('/^HARI\s*(\d+)$/', $t, $m)) {
                    $hari[(int) $m[1]] = $col;
                } elseif (isset(self::BULAN[$t])) {
                    $bulan[self::BULAN[$t]] = $col;
                } else {
                    $kolom[$col] = $t;
                }
            }
            if (count($hari) >= 1) {
                ksort($hari);
                return ['tipe' => 'hari', 'baris' => $r, 'hari' => $hari, 'kolom' => $kolom];
            }
            if (count($bulan) >= 6) {
                // judul kolom bisa berada 1-2 baris di atas baris bulan (sel digabung)
                foreach ([$r - 1, $r - 2] as $rp) {
                    foreach ($rows[$rp] ?? [] as $col => $v) {
                        if (!isset($kolom[$col]) && !isset(array_flip($bulan)[$col])) {
                            $kolom[$col] = strtoupper(trim($v));
                        }
                    }
                }
                return ['tipe' => 'grid', 'baris' => $r, 'bulan' => $bulan, 'kolom' => $kolom];
            }
        }
        return null;
    }

    private static function program($nama, $rows)
    {
        $teks = strtoupper($nama);
        foreach (array_slice($rows, 0, 4, true) as $cells) {
            $teks .= ' ' . strtoupper(implode(' ', $cells));
        }
        if (strpos($teks, 'KEMNAKER') !== false) {
            return 'Kemnaker RI';
        }
        if (strpos($teks, 'BNSP') !== false) {
            return 'BNSP';
        }
        return 'Lainnya';
    }

    private static function kategoriDari($cells)
    {
        foreach ($cells as $v) {
            if (preg_match('/BIDANG\s*\/\s*KELOMPOK\s*:\s*(.+)$/i', $v, $m)) {
                return ucwords(strtolower(trim($m[1])));
            }
        }
        return null;
    }

    private static function kolomDengan($kolom, $pola)
    {
        foreach ($kolom as $col => $t) {
            if (preg_match($pola, $t)) {
                return $col;
            }
        }
        return null;
    }

    public static function angka($v)
    {
        $n = preg_replace('/[^\d]/', '', (string) $v);
        return $n === '' ? null : (int) $n;
    }

    public static function tanggal($v)
    {
        $v = trim((string) $v);
        if ($v === '') {
            return null;
        }
        if (preg_match('/^\d{4}-\d{2}-\d{2}/', $v)) {
            $d = substr($v, 0, 10);
        } elseif (preg_match('#^(\d{1,2})[/\-.](\d{1,2})[/\-.](\d{4})$#', $v, $m)) {
            $d = sprintf('%04d-%02d-%02d', $m[3], $m[2], $m[1]);
        } elseif (is_numeric($v) && $v > 30000 && $v < 80000) {
            $d = gmdate('Y-m-d', (int) (($v - 25569) * 86400));
        } else {
            return false;
        }
        $p = explode('-', $d);
        return checkdate((int) $p[1], (int) $p[2], (int) $p[0]) ? $d : false;
    }

    private static function parseHari($sheet, $rows, $hdr, $program)
    {
        $e = [];
        $w = [];
        $kNama = self::kolomDengan($hdr['kolom'], '/PELATIHAN|NAMA/');
        $kLok = self::kolomDengan($hdr['kolom'], '/LOKASI/');
        $kKuota = self::kolomDengan($hdr['kolom'], '/KUOTA/');
        $kHarga = self::kolomDengan($hdr['kolom'], '/HARGA|INVESTASI/');
        $kKode = self::kolomDengan($hdr['kolom'], '/KODE/');
        $kLink = self::kolomDengan($hdr['kolom'], '/LINK|GRUP/');
        if (!$kNama) {
            $w[] = "Sheet \"$sheet\": kolom nama pelatihan tidak ditemukan.";
            return [[], $w];
        }
        foreach ($rows as $r => $cells) {
            if ($r <= $hdr['baris'] || empty($cells[$kNama])) {
                continue;
            }
            $hari = [];
            $bad = false;
            foreach ($hdr['hari'] as $urut => $col) {
                if (!isset($cells[$col])) {
                    continue;
                }
                $d = self::tanggal($cells[$col]);
                if ($d === false) {
                    $w[] = "Sheet \"$sheet\" baris $r: tanggal Hari $urut \"{$cells[$col]}\" tidak valid.";
                    $bad = true;
                } else {
                    $hari[] = $d;
                }
            }
            if ($bad || !$hari) {
                if (!$hari && !$bad) {
                    $w[] = "Sheet \"$sheet\" baris $r: tidak ada tanggal - dilewati.";
                }
                continue;
            }
            sort($hari);
            $e[] = ['nama' => $cells[$kNama], 'mulai' => $hari[0], 'selesai' => end($hari), 'hari' => array_values(array_unique($hari)),
                'harga' => $kHarga ? self::angka($cells[$kHarga] ?? '') : null, 'durasi' => null, 'kategori' => null, 'program' => $program,
                'lokasi' => $kLok ? ($cells[$kLok] ?? '') : '', 'kuota' => $kKuota ? self::angka($cells[$kKuota] ?? '') : null,
                'kode_batch' => $kKode ? ($cells[$kKode] ?? '') : '', 'link_grup_wa' => $kLink ? ($cells[$kLink] ?? '') : '', 'sheet' => $sheet, 'baris' => $r];
        }
        return [$e, $w];
    }

    private static function parseGrid($sheet, $rows, $hdr, $program, $tahunDefault)
    {
        $e = [];
        $w = [];
        $tahun = null;
        foreach (array_slice($rows, 0, $hdr['baris'] + 1, true) as $cells) {
            foreach ($cells as $v) {
                if (preg_match('/TAHUN\s*(20\d{2})/i', $v, $m)) {
                    $tahun = (int) $m[1];
                }
            }
        }
        if (!$tahun) {
            $tahun = $tahunDefault ?: (int) date('Y');
            $w[] = "Sheet \"$sheet\": tahun tidak ditemukan di judul, memakai $tahun.";
        }
        $kNama = self::kolomDengan($hdr['kolom'], '/PELATIHAN/');
        $kDur = self::kolomDengan($hdr['kolom'], '/DURASI/');
        $kHarga = self::kolomDengan($hdr['kolom'], '/INVESTASI|HARGA/');
        if (!$kNama) {
            $w[] = "Sheet \"$sheet\": kolom nama pelatihan tidak ditemukan.";
            return [[], $w];
        }
        $kategori = null;
        $kategori = self::kategoriDari($rows[$hdr['baris']]);
        foreach ($rows as $r => $cells) {
            if ($r <= $hdr['baris']) {
                continue;
            }
            if (($k = self::kategoriDari($cells)) !== null && empty($cells[$kNama])) {
                $kategori = $k;
                continue;
            }
            $nama = $cells[$kNama] ?? '';
            if ($nama === '') {
                continue;
            }
            $punya = false;
            foreach ($hdr['bulan'] as $bln => $col) {
                if (!isset($cells[$col])) {
                    continue;
                }
                $punya = true;
                foreach (preg_split('/\s*[,;&]\s*|\s+dan\s+/i', $cells[$col]) as $rg) {
                    if ($rg === '') {
                        continue;
                    }
                    if (!preg_match('/^(\d{1,2})(?:\s*[-–]\s*(\d{1,2}))?$/', $rg, $m)) {
                        $w[] = "Sheet \"$sheet\" baris $r, " . array_search($bln, self::BULAN) . ": sel \"$rg\" tidak dikenali - dilewati.";
                        continue;
                    }
                    $d1 = (int) $m[1];
                    $d2 = isset($m[2]) ? (int) $m[2] : $d1;
                    $mulai = sprintf('%04d-%02d-%02d', $tahun, $bln, $d1);
                    $bSelesai = $d2 < $d1 ? $bln + 1 : $bln;
                    $tSelesai = $tahun + ($bSelesai > 12 ? 1 : 0);
                    $bSelesai = $bSelesai > 12 ? 1 : $bSelesai;
                    $selesai = sprintf('%04d-%02d-%02d', $tSelesai, $bSelesai, $d2);
                    if (!checkdate($bln, $d1, $tahun) || !checkdate($bSelesai, $d2, $tSelesai)) {
                        $w[] = "Sheet \"$sheet\" baris $r: tanggal \"$rg\" tidak valid untuk bulan tsb - dilewati.";
                        continue;
                    }
                    $hari = [];
                    for ($t = strtotime($mulai); $t <= strtotime($selesai) && count($hari) < 31; $t += 86400) {
                        $hari[] = date('Y-m-d', $t);
                    }
                    $e[] = ['nama' => $nama, 'mulai' => $mulai, 'selesai' => $selesai, 'hari' => $hari, 'harga' => $kHarga ? self::angka($cells[$kHarga] ?? '') : null,
                        'durasi' => $kDur ? self::angka($cells[$kDur] ?? '') : null, 'kategori' => $kategori, 'program' => $program, 'lokasi' => '', 'kuota' => null,
                        'kode_batch' => '', 'link_grup_wa' => '', 'sheet' => $sheet, 'baris' => $r];
                }
            }
            if (!$punya && isset($cells[$kDur ?: 'D']) ) {
                // pelatihan tanpa jadwal pada tahun ini: abaikan tanpa peringatan
            }
        }
        return [$e, $w];
    }
}
