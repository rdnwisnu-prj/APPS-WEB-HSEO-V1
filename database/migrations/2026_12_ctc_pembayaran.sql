-- =====================================================================
-- 2026_12_ctc_pembayaran.sql
-- Tujuan   : Tambah status 'kedaluwarsa' pada pendaftaran agar pendaftaran yang lewat batas
--            bayar 1x24 jam tidak lagi tercampur dengan 'batal' (pembatalan sungguhan).
-- Tabel    : tab_pendaftaran (kolom status).
-- Dampak   : Aplikasi menulis status 'kedaluwarsa' (Pendaftaran_model::expireHold). Sebelum
--            migrasi ini dijalankan, update itu gagal diam-diam (strict mode); tampilan tetap
--            benar karena status efektif dihitung saat dibaca.
-- Locking  : ALTER TABLE ... MODIFY enum (menambah nilai di akhir daftar) pada tabel kecil;
--            MySQL 8 bisa memakai ALGORITHM=INSTANT/INPLACE, penguncian sangat singkat.
--            DDL = implicit commit (tidak bisa di-ROLLBACK). Rollback: file *_rollback.sql.
-- Backup   : mysqldump --single-transaction web_training tab_pendaftaran > tab_pendaftaran_backup.sql
-- Urutan   : [1] ALTER (wajib) -> [2] UPDATE reklasifikasi (opsional) -> [3] verifikasi.
-- =====================================================================

-- Verifikasi sebelum (opsional)
SELECT status, COUNT(*) AS n FROM tab_pendaftaran GROUP BY status;
SHOW COLUMNS FROM tab_pendaftaran LIKE 'status';

-- [1] WAJIB
ALTER TABLE tab_pendaftaran
  MODIFY COLUMN status ENUM('baru','dikonfirmasi','lunas','batal','kedaluwarsa') NOT NULL DEFAULT 'baru';

-- [2] OPSIONAL: reklasifikasi baris yang dulu dibatalkan otomatis oleh sistem (bukan pembatalan admin).
-- Pratinjau dulu:
SELECT id_pendaftaran, kode_reg, status, catatan_admin, hold_sampai
  FROM tab_pendaftaran
 WHERE status = 'batal' AND catatan_admin LIKE 'Dibatalkan otomatis%';
UPDATE tab_pendaftaran
   SET status = 'kedaluwarsa',
       catatan_admin = REPLACE(catatan_admin, 'Dibatalkan otomatis', 'Kedaluwarsa otomatis')
 WHERE status = 'batal' AND catatan_admin LIKE 'Dibatalkan otomatis%';

-- [3] Verifikasi sesudah
SHOW COLUMNS FROM tab_pendaftaran LIKE 'status';
SELECT status, COUNT(*) AS n FROM tab_pendaftaran GROUP BY status;
SELECT COUNT(*) AS sisa_batal_otomatis FROM tab_pendaftaran WHERE status = 'batal' AND catatan_admin LIKE 'Dibatalkan otomatis%'; -- harus 0 bila [2] dijalankan
