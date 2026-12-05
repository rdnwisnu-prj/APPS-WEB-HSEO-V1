-- =====================================================================
-- 2026_12_ctc_pembayaran_rollback.sql
-- Tujuan   : Membalik 2026_12_ctc_pembayaran.sql (hapus status 'kedaluwarsa' dari enum).
-- Tabel    : tab_pendaftaran.
-- Dampak   : Semua baris 'kedaluwarsa' dikembalikan menjadi 'batal' (catatan dikembalikan ke
--            "Dibatalkan otomatis..."). Info pembeda kedaluwarsa vs batal hilang. Kode aplikasi
--            baru tetap berjalan (update ke 'kedaluwarsa' gagal diam-diam, tampilan tetap efektif).
-- Locking  : ALTER pada tabel kecil, singkat. DDL = implicit commit.
-- Backup   : mysqldump --single-transaction web_training tab_pendaftaran > tab_pendaftaran_backup.sql
-- PENTING  : jalankan UPDATE sebelum ALTER; bila urutan terbalik, ALTER gagal/memotong data (strict mode).
-- =====================================================================

-- Verifikasi sebelum
SELECT status, COUNT(*) AS n FROM tab_pendaftaran GROUP BY status;

-- [1] Petakan kembali ke 'batal'
UPDATE tab_pendaftaran
   SET status = 'batal',
       catatan_admin = CASE WHEN catatan_admin LIKE 'Kedaluwarsa otomatis%'
                            THEN REPLACE(catatan_admin, 'Kedaluwarsa otomatis', 'Dibatalkan otomatis')
                            ELSE catatan_admin END
 WHERE status = 'kedaluwarsa';

-- [2] Persempit enum
ALTER TABLE tab_pendaftaran
  MODIFY COLUMN status ENUM('baru','dikonfirmasi','lunas','batal') NOT NULL DEFAULT 'baru';

-- Verifikasi sesudah
SHOW COLUMNS FROM tab_pendaftaran LIKE 'status';
SELECT status, COUNT(*) AS n FROM tab_pendaftaran GROUP BY status;
