-- =====================================================================
-- 2026_12_ctc_rebrand_data.sql
-- Tujuan   : Rebranding teks yang TAMPIL ke pengguna "HSEO" -> "Cakra Training Center".
-- Tabel    : tab_konfig(nama_web, logo), tab_*_page(title, meta_keyword, meta_desc, detail_about),
--            tab_menu(nama_menu SAJA; url_menu/segment_menu TIDAK diubah karena dipakai routing/akses),
--            tab_training_jadwal(instruktur).
-- Dampak   : hanya data teks; tidak ada DDL pada tabel aplikasi. tab_konfig.logo dikosongkan karena
--            file lama adalah logo HSEO -> header memakai wordmark teks sampai logo resmi diunggah.
-- Locking  : UPDATE baris kecil, instan.
-- Backup   : nilai lama disimpan di tabel zz_bak_ctc_rebrand (dibuat skrip ini). Tetap disarankan
--            mysqldump web_training sebelum menjalankan di server mana pun.
-- Rollback : database/migrations/2026_12_ctc_rebrand_data_rollback.sql
-- Jalankan sekali. JANGAN jalankan di production tanpa persetujuan.
-- =====================================================================

CREATE TABLE IF NOT EXISTS zz_bak_ctc_rebrand (
  tbl VARCHAR(64) NOT NULL, pk_col VARCHAR(64) NOT NULL, pk_val VARCHAR(64) NOT NULL,
  col VARCHAR(64) NOT NULL, old_val MEDIUMTEXT NULL,
  PRIMARY KEY (tbl, pk_val, col)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

START TRANSACTION;

INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_konfig','id_konfig',id_konfig,'nama_web',nama_web FROM tab_konfig;
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_konfig','id_konfig',id_konfig,'logo',logo FROM tab_konfig;
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_menu','id_menu',id_menu,'nama_menu',nama_menu FROM tab_menu WHERE nama_menu LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_training_jadwal','id_jadwal',id_jadwal,'instruktur',instruktur FROM tab_training_jadwal WHERE instruktur LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_about_page','id',id,'detail_about',detail_about FROM tab_about_page WHERE detail_about LIKE '%HSEO%';

UPDATE tab_konfig SET nama_web = 'Cakra Training Center', logo = '' WHERE id_konfig = 1;
UPDATE tab_menu SET nama_menu = REPLACE(nama_menu, 'HSEO', 'Cakra Training Center') WHERE nama_menu LIKE '%HSEO%';
UPDATE tab_training_jadwal SET instruktur = REPLACE(instruktur, 'HSEO', 'Cakra Training Center') WHERE instruktur LIKE '%HSEO%';
UPDATE tab_about_page SET detail_about = REPLACE(detail_about, 'HSEO', 'Cakra Training Center') WHERE detail_about LIKE '%HSEO%';

COMMIT;
-- Halaman SEO per modul (title/meta). Backup dulu, lalu ganti. Diulang per tabel karena struktur sama.
START TRANSACTION;
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_about_page','id',id,'title',title FROM tab_about_page WHERE title LIKE '%HSEO%';
UPDATE tab_about_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_about_page','id',id,'meta_keyword',meta_keyword FROM tab_about_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_about_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_about_page','id',id,'meta_desc',meta_desc FROM tab_about_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_about_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_daftar_page','id',id,'title',title FROM tab_daftar_page WHERE title LIKE '%HSEO%';
UPDATE tab_daftar_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_daftar_page','id',id,'meta_keyword',meta_keyword FROM tab_daftar_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_daftar_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_daftar_page','id',id,'meta_desc',meta_desc FROM tab_daftar_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_daftar_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_home_page','id',id,'title',title FROM tab_home_page WHERE title LIKE '%HSEO%';
UPDATE tab_home_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_home_page','id',id,'meta_keyword',meta_keyword FROM tab_home_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_home_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_home_page','id',id,'meta_desc',meta_desc FROM tab_home_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_home_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_jadwal_page','id',id,'title',title FROM tab_jadwal_page WHERE title LIKE '%HSEO%';
UPDATE tab_jadwal_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_jadwal_page','id',id,'meta_keyword',meta_keyword FROM tab_jadwal_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_jadwal_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_jadwal_page','id',id,'meta_desc',meta_desc FROM tab_jadwal_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_jadwal_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_kontak_page','id',id,'title',title FROM tab_kontak_page WHERE title LIKE '%HSEO%';
UPDATE tab_kontak_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_kontak_page','id',id,'meta_keyword',meta_keyword FROM tab_kontak_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_kontak_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_kontak_page','id',id,'meta_desc',meta_desc FROM tab_kontak_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_kontak_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_training_page','id',id,'title',title FROM tab_training_page WHERE title LIKE '%HSEO%';
UPDATE tab_training_page SET title = REPLACE(title, 'HSEO', 'Cakra Training Center') WHERE title LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_training_page','id',id,'meta_keyword',meta_keyword FROM tab_training_page WHERE meta_keyword LIKE '%HSEO%';
UPDATE tab_training_page SET meta_keyword = REPLACE(meta_keyword, 'HSEO', 'Cakra Training Center') WHERE meta_keyword LIKE '%HSEO%';
INSERT IGNORE INTO zz_bak_ctc_rebrand SELECT 'tab_training_page','id',id,'meta_desc',meta_desc FROM tab_training_page WHERE meta_desc LIKE '%HSEO%';
UPDATE tab_training_page SET meta_desc = REPLACE(meta_desc, 'HSEO', 'Cakra Training Center') WHERE meta_desc LIKE '%HSEO%';
COMMIT;

-- Verifikasi (harus 0 baris kecuali tab_menu.url_menu/segment_menu yang sengaja dipertahankan):
-- SELECT nama_web, logo FROM tab_konfig;
-- SELECT COUNT(*) FROM tab_home_page WHERE title LIKE '%HSEO%';
-- SELECT tbl, col, COUNT(*) FROM zz_bak_ctc_rebrand GROUP BY tbl, col;
