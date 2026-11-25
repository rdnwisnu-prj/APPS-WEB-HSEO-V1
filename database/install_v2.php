<?php
// Pemakaian: php database/install_v2.php   (baca kredensial dari application/config/database.php)
if (PHP_SAPI !== 'cli') { exit('CLI only'); }

define('BASEPATH', true); define('ENVIRONMENT', 'development');
$db = [];
include __DIR__ . '/../application/config/database.php';
$c = $db['default'];

mysqli_report(MYSQLI_REPORT_OFF);
$m = new mysqli($c['hostname'], $c['username'], $c['password'], $c['database'], (int) ($c['port'] ?? 3306));
if ($m->connect_error) { exit("Koneksi gagal: {$m->connect_error}\n"); }
$m->set_charset('utf8mb4');

function has_col($m, $t, $col) {
    $r = $m->query("SHOW COLUMNS FROM `$t` LIKE '$col'");
    return $r && $r->num_rows > 0;
}
function has_idx($m, $t, $idx) {
    $r = $m->query("SHOW INDEX FROM `$t` WHERE Key_name = '$idx'");
    return $r && $r->num_rows > 0;
}
function run($m, $sql) {
    if (!$m->query($sql)) { echo "ERR: {$m->error}\n  $sql\n"; }
}

$cols = [
    'tab_training' => [
        'harga_normal' => 'int(11) DEFAULT NULL AFTER `harga`',
        'harga_earlybird' => 'int(11) DEFAULT NULL AFTER `harga_normal`',
        'earlybird_sampai' => 'date DEFAULT NULL AFTER `harga_earlybird`',
    ],
    'tab_training_jadwal' => [
        'kode_batch' => 'varchar(30) DEFAULT NULL AFTER `id_training`',
        'harga_override' => 'int(11) DEFAULT NULL AFTER `kuota`',
        'instruktur' => 'varchar(150) DEFAULT NULL AFTER `harga_override`',
        'catatan' => 'varchar(255) DEFAULT NULL AFTER `instruktur`',
    ],
];
foreach ($cols as $t => $list) {
    foreach ($list as $col => $def) {
        if (!has_col($m, $t, $col)) { run($m, "ALTER TABLE `$t` ADD COLUMN `$col` $def"); echo "+ $t.$col\n"; }
    }
}
if (!has_idx($m, 'tab_training_jadwal', 'uk_kode_batch')) {
    run($m, 'ALTER TABLE `tab_training_jadwal` ADD UNIQUE KEY `uk_kode_batch` (`kode_batch`)');
}

if (!$m->multi_query(file_get_contents(__DIR__ . '/hseo_v2.sql'))) { exit("SQL error: {$m->error}\n"); }
do { if ($r = $m->store_result()) { $r->free(); } } while ($m->more_results() && $m->next_result());
if ($m->errno) { exit("SQL error: {$m->error}\n"); }
echo "Selesai.\n";
foreach (['tab_training', 'tab_training_jadwal', 'tab_pendaftaran', 'tab_testimonial', 'tab_banner', 'tab_statistik'] as $t) {
    $n = $m->query("SELECT COUNT(*) FROM `$t`")->fetch_row()[0];
    echo str_pad($t, 22) . $n . "\n";
}
