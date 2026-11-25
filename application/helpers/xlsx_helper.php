<?php
defined('BASEPATH') or exit('No direct script access allowed');

if (!function_exists('xlsx_download')) {
    /**
     * Tulis file .xlsx sederhana (ZipArchive, tanpa dependensi) dan kirim sebagai unduhan.
     * $rows = array of array (baris pertama = header). Semua sel ditulis sebagai teks (aman untuk NIK/telepon).
     */
    function xlsx_download($filename, array $rows, $sheet = 'Data')
    {
        $esc = function ($v) { return htmlspecialchars((string) $v, ENT_XML1 | ENT_QUOTES, 'UTF-8'); };
        $col = function ($i) { $s = ''; for ($i++; $i > 0; $i = intdiv($i - 1, 26)) { $s = chr(65 + ($i - 1) % 26) . $s; } return $s; };
        $x = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';
        foreach ($rows as $r => $cells) {
            $x .= '<row r="' . ($r + 1) . '">';
            foreach (array_values($cells) as $c => $v) {
                $v = (string) $v;
                // cegah formula injection saat dibuka di Excel
                if ($v !== '' && strpos("=+-@", $v[0]) !== false) {
                    $v = "'" . $v;
                }
                $x .= '<c r="' . $col($c) . ($r + 1) . '" t="inlineStr"' . ($r === 0 ? ' s="1"' : '') . '><is><t xml:space="preserve">' . $esc($v) . '</t></is></c>';
            }
            $x .= '</row>';
        }
        $x .= '</sheetData></worksheet>';
        $tmp = tempnam(sys_get_temp_dir(), 'xl');
        $z = new ZipArchive();
        $z->open($tmp, ZipArchive::OVERWRITE);
        $z->addFromString('[Content_Types].xml', '<?xml version="1.0" encoding="UTF-8"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>');
        $z->addFromString('_rels/.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/></Relationships>');
        $z->addFromString('xl/workbook.xml', '<?xml version="1.0" encoding="UTF-8"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><sheets><sheet name="' . $esc(substr($sheet, 0, 30)) . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
        $z->addFromString('xl/_rels/workbook.xml.rels', '<?xml version="1.0" encoding="UTF-8"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>');
        $z->addFromString('xl/styles.xml', '<?xml version="1.0" encoding="UTF-8"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><fonts count="2"><font><sz val="11"/><name val="Calibri"/></font><font><b/><sz val="11"/><name val="Calibri"/></font></fonts><fills count="2"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill></fills><borders count="1"><border><left/><right/><top/><bottom/><diagonal/></border></borders><cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="2"><xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0"/><xf numFmtId="49" fontId="1" fillId="0" borderId="0" xfId="0"/></cellXfs></styleSheet>');
        $z->addFromString('xl/worksheets/sheet1.xml', $x);
        $z->close();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . preg_replace('/[^A-Za-z0-9._-]/', '_', $filename) . '"');
        header('Content-Length: ' . filesize($tmp));
        readfile($tmp);
        @unlink($tmp);
        exit;
    }
}

if (!function_exists('xlsx_read')) {
    /**
     * Baca .xlsx (tanpa dependensi). Return ['sheets' => [nama => [rowNum => [colLetter => nilai]]]].
     * Nilai tanggal serial dikembalikan apa adanya (angka).
     */
    function xlsx_read($path)
    {
        $z = new ZipArchive();
        if ($z->open($path) !== true) {
            return null;
        }
        libxml_use_internal_errors(true);
        $ss = [];
        if (($x = $z->getFromName('xl/sharedStrings.xml')) !== false) {
            foreach ((new SimpleXMLElement($x))->si as $si) {
                $t = '';
                if (isset($si->t)) { $t = (string) $si->t; } else { foreach ($si->r as $r) { $t .= (string) $r->t; } }
                $ss[] = $t;
            }
        }
        $wb = new SimpleXMLElement($z->getFromName('xl/workbook.xml'));
        $rels = [];
        $rx = new SimpleXMLElement($z->getFromName('xl/_rels/workbook.xml.rels'));
        foreach ($rx->Relationship as $r) { $rels[(string) $r['Id']] = (string) $r['Target']; }
        $out = [];
        foreach ($wb->sheets->sheet as $sh) {
            $rid = (string) $sh->attributes('http://schemas.openxmlformats.org/officeDocument/2006/relationships')['id'];
            $target = ltrim($rels[$rid] ?? '', '/');
            $file = strpos($target, 'xl/') === 0 ? $target : 'xl/' . $target;
            $xml = $z->getFromName($file);
            if ($xml === false) { continue; }
            $rows = [];
            foreach ((new SimpleXMLElement($xml))->sheetData->row as $row) {
                foreach ($row->c as $c) {
                    $ref = (string) $c['r'];
                    $letters = preg_replace('/\d+/', '', $ref);
                    $t = (string) $c['t'];
                    if ($t === 's') { $v = $ss[(int) $c->v] ?? ''; }
                    elseif ($t === 'inlineStr') { $v = (string) $c->is->t; }
                    else { $v = (string) $c->v; }
                    if ($v !== '') { $rows[(int) $row['r']][$letters] = trim($v); }
                }
            }
            $out[(string) $sh['name']] = $rows;
        }
        $z->close();
        return ['sheets' => $out];
    }
}
