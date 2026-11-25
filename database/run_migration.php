<?php
// Pakai: php database/run_migration.php migrations/2026_admin_modules.sql
$f = __DIR__ . '/' . ($argv[1] ?? '');
if (!is_file($f)) { exit("file tidak ada\n"); }
$m = new mysqli('127.0.0.1', 'root', 'root', 'web_training', 3310);
$m->set_charset('utf8mb4');
// backup baris tabel yang disentuh
$bk = [];
foreach (['tab_role', 'tab_menu', 'tab_access'] as $t) { $bk[$t] = $m->query("SELECT * FROM $t")->fetch_all(MYSQLI_ASSOC); }
file_put_contents(__DIR__ . '/backup_' . date('Ymd_His') . '.json', json_encode($bk, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
if (!$m->multi_query(file_get_contents($f))) { exit('ERR ' . $m->error . "\n"); }
do { if ($r = $m->store_result()) { $r->free(); } } while ($m->more_results() && $m->next_result());
echo $m->errno ? 'ERR ' . $m->error : 'OK', "\n";
foreach (['tab_menu', 'tab_access', 'tab_training_dokumentasi', 'tab_pengaturan_hseo'] as $t) {
    echo $t, ': ', $m->query("SELECT COUNT(*) FROM $t")->fetch_row()[0], "\n";
}
