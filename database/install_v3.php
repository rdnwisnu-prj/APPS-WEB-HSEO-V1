<?php
// Pemakaian: php database/install_v3.php  (aman diulang). Jalankan SETELAH install_v2.php.
// Menambah: pengaturan branding/PIC/QRIS, hari jadwal, akun peserta, berkas, materi/sertifikat, media galeri.
if (PHP_SAPI !== 'cli') { exit('CLI only'); }
define('BASEPATH', true); define('ENVIRONMENT', 'development');
$db = [];
include __DIR__ . '/../application/config/database.php';
$c = $db['default'];
mysqli_report(MYSQLI_REPORT_OFF);
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database'], (int) ($c['port'] ?? 3306));
if ($m->connect_error) { exit("Koneksi gagal: {$m->connect_error}\n"); }
$m->set_charset('utf8mb4');

function has_col($m, $t, $col) { $r = $m->query("SHOW COLUMNS FROM `$t` LIKE '$col'"); return $r && $r->num_rows > 0; }
function run($m, $sql) { if (!$m->query($sql)) { echo "ERR: {$m->error}\n  $sql\n"; return false; } return true; }

$tables = [
"CREATE TABLE IF NOT EXISTS `tab_jadwal_hari` (
  `id` int NOT NULL AUTO_INCREMENT, `id_jadwal` int NOT NULL, `urut` tinyint NOT NULL, `tanggal` date NOT NULL,
  PRIMARY KEY (`id`), UNIQUE KEY `uk_jadwal_urut` (`id_jadwal`,`urut`),
  CONSTRAINT `fk_hari_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `tab_training_jadwal` (`id_jadwal`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS `tab_peserta` (
  `id_peserta` int NOT NULL AUTO_INCREMENT, `email` varchar(150) NOT NULL, `nama` varchar(150) NOT NULL, `telp` varchar(25) DEFAULT NULL,
  `password` varchar(255) NOT NULL, `is_active` tinyint(1) NOT NULL DEFAULT 1, `wajib_ganti_pw` tinyint(1) NOT NULL DEFAULT 1,
  `last_login` datetime DEFAULT NULL, `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_peserta`), UNIQUE KEY `uk_peserta_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS `tab_peserta_berkas` (
  `id_berkas` int NOT NULL AUTO_INCREMENT, `id_peserta` int NOT NULL, `id_pendaftaran` int DEFAULT NULL,
  `jenis` varchar(30) NOT NULL, `file` varchar(120) NOT NULL, `nama_asli` varchar(190) DEFAULT NULL, `ukuran` int DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_berkas`), KEY `idx_berkas_peserta` (`id_peserta`), KEY `idx_berkas_reg` (`id_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
"CREATE TABLE IF NOT EXISTS `tab_batch_file` (
  `id_file` int NOT NULL AUTO_INCREMENT, `id_jadwal` int NOT NULL, `tipe` enum('materi','sertifikat') NOT NULL DEFAULT 'materi',
  `id_pendaftaran` int DEFAULT NULL, `judul` varchar(190) NOT NULL, `file` varchar(120) NOT NULL, `nama_asli` varchar(190) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_file`), KEY `idx_bf_jadwal` (`id_jadwal`), KEY `idx_bf_reg` (`id_pendaftaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci",
];
foreach ($tables as $sql) { run($m, $sql); }

$cols = [
    'tab_training_jadwal' => ['link_grup_wa' => 'varchar(255) DEFAULT NULL AFTER `catatan`'],
    'tab_pendaftaran' => [
        'nik' => 'varchar(20) DEFAULT NULL', 'tempat_lahir' => 'varchar(100) DEFAULT NULL', 'tgl_lahir' => 'date DEFAULT NULL',
        'jenis_kelamin' => "enum('L','P') DEFAULT NULL", 'pendidikan' => 'varchar(50) DEFAULT NULL', 'alamat' => 'text',
        'id_peserta' => 'int DEFAULT NULL', 'hold_sampai' => 'datetime DEFAULT NULL', 'lunas_at' => 'datetime DEFAULT NULL',
    ],
    'tab_foto_galeri' => ['tipe' => "enum('foto','video') NOT NULL DEFAULT 'foto'", 'video_url' => 'varchar(255) DEFAULT NULL'],
    'tab_galeri_detail' => ['id_jadwal' => 'int DEFAULT NULL'],
];
foreach ($cols as $t => $list) {
    foreach ($list as $col => $def) {
        if (!has_col($m, $t, $col)) { run($m, "ALTER TABLE `$t` ADD COLUMN `$col` $def"); echo "+ $t.$col\n"; }
    }
}
run($m, "ALTER TABLE `tab_pendaftaran` MODIFY `metode_bayar` varchar(20) NOT NULL DEFAULT 'wa'");

$defaults = [
    'warna_utama' => '#1e9e5a', 'warna_gelap' => '#0b2545', 'warna_aksen' => '#ffc20e',
    'wa_pic1_nama' => 'Tiara', 'wa_pic1_nomor' => '', 'wa_pic2_nama' => 'Hafis', 'wa_pic2_nomor' => '',
    'qris_gambar' => '', 'qris_aktif' => '1', 'kuota_default' => '45', 'hold_hari' => '3', 'program_ketiga' => 'Pelatihan Kesehatan',
];
$st = $m->prepare('INSERT IGNORE INTO tab_pengaturan_hseo (kunci, nilai) VALUES (?, ?)');
foreach ($defaults as $k => $v) { $st->bind_param('ss', $k, $v); $st->execute(); }
echo "OK v3\n";

// Menu admin tambahan + hak akses superadmin (role 1)
$menus = [
    ['Impor Jadwal', 'ti ti-file-import', 'Admin/JadwalImport', 'Master Konten', 12],
    ['Materi & Sertifikat', 'ti ti-files', 'Admin/Batch', 'Master Konten', 13],
];
foreach ($menus as [$nama, $icon, $url, $header, $urut]) {
    $r = $m->query("SELECT id_menu FROM tab_menu WHERE url_menu = '" . $m->real_escape_string($url) . "'");
    if ($r && $r->num_rows) { continue; }
    $st = $m->prepare("INSERT INTO tab_menu (header, nama_menu, icon_menu, url_menu, segment_menu, order_menu, is_dropdown) VALUES (?,?,?,?,?,?,0)");
    $seg = substr(basename($url), 0, 10);
    $st->bind_param('sssssi', $header, $nama, $icon, $url, $seg, $urut);
    $st->execute();
    $id = $m->insert_id;
    $m->query("INSERT INTO tab_access (role_id, menu_access, submenu_access, access) VALUES (1, $id, 0, 1)");
}
echo "OK menu\n";
