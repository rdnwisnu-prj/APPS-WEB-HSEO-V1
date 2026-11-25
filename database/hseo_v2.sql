-- HSEO v2: harga, batch, pendaftaran, testimonial, banner, statistik.
-- Jalankan SETELAH gakeslab.sql dan training.sql. Jalankan via: php database/install_v2.php (aman diulang).
SET NAMES utf8mb4;

-- ---------- Kolom tambahan ----------
-- (kolom tambahan + unique key ditangani install_v2.php, kompatibel MySQL 8)

-- ---------- Tabel baru ----------
CREATE TABLE IF NOT EXISTS `tab_pendaftaran` (
  `id_pendaftaran` int(11) NOT NULL AUTO_INCREMENT,
  `kode_reg` varchar(20) NOT NULL,
  `id_training` int(11) NOT NULL,
  `id_jadwal` int(11) DEFAULT NULL,
  `nama` varchar(150) NOT NULL,
  `email` varchar(150) NOT NULL,
  `telp` varchar(25) NOT NULL,
  `perusahaan` varchar(150) DEFAULT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `kota` varchar(100) DEFAULT NULL,
  `jumlah_peserta` int(11) NOT NULL DEFAULT 1,
  `metode_bayar` enum('transfer','invoice') NOT NULL DEFAULT 'transfer',
  `catatan` text,
  `status` enum('baru','dikonfirmasi','lunas','batal') NOT NULL DEFAULT 'baru',
  `catatan_admin` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_pendaftaran`),
  UNIQUE KEY `uk_kode_reg` (`kode_reg`),
  KEY `idx_reg_training` (`id_training`),
  KEY `idx_reg_jadwal` (`id_jadwal`),
  KEY `idx_reg_status` (`status`),
  CONSTRAINT `fk_reg_training` FOREIGN KEY (`id_training`) REFERENCES `tab_training` (`id_training`) ON DELETE CASCADE,
  CONSTRAINT `fk_reg_jadwal` FOREIGN KEY (`id_jadwal`) REFERENCES `tab_training_jadwal` (`id_jadwal`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_testimonial` (
  `id_testimonial` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `jabatan` varchar(100) DEFAULT NULL,
  `perusahaan` varchar(100) DEFAULT NULL,
  `isi` text NOT NULL,
  `rating` tinyint(1) NOT NULL DEFAULT 5,
  `foto` varchar(150) DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_testimonial`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_banner` (
  `id_banner` int(11) NOT NULL AUTO_INCREMENT,
  `tipe` enum('hero','promo','earlybird') NOT NULL DEFAULT 'promo',
  `judul` varchar(150) NOT NULL,
  `subjudul` varchar(255) DEFAULT NULL,
  `label_tombol` varchar(50) DEFAULT NULL,
  `link` varchar(255) DEFAULT NULL,
  `gambar` varchar(150) DEFAULT NULL,
  `mulai` date DEFAULT NULL,
  `selesai` date DEFAULT NULL,
  `aktif` tinyint(1) NOT NULL DEFAULT 1,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_banner`),
  KEY `idx_banner_tipe` (`tipe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `tab_statistik` (
  `id_statistik` int(11) NOT NULL AUTO_INCREMENT,
  `label` varchar(80) NOT NULL,
  `nilai` int(11) NOT NULL DEFAULT 0,
  `akhiran` varchar(10) DEFAULT NULL,
  `urutan` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_statistik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------- Kategori & training tambahan ----------
INSERT IGNORE INTO `tab_training_kategori` (`nama_kategori`, `slug_kategori`, `deskripsi_kategori`, `urutan`) VALUES
('Konstruksi', 'konstruksi', 'Pelatihan K3 konstruksi, scaffolding, dan bekerja di ketinggian.', 7),
('Offshore', 'offshore', 'Pelatihan keselamatan operasi lepas pantai.', 8);

INSERT IGNORE INTO `tab_training` (`id_kategori`, `judul_training`, `slug_training`, `ringkasan`, `sertifikasi`, `unggulan`, `urutan`)
SELECT k.`id_kategori`, t.`judul`, t.`slug`, t.`ringkasan`, t.`sert`, t.`unggulan`, t.`urutan`
FROM (
  SELECT 'konstruksi' AS kat, 'Ahli K3 Konstruksi (AK3 Konstruksi)' AS judul, 'ahli-k3-konstruksi' AS slug, 'Kompetensi ahli K3 untuk proyek konstruksi sesuai regulasi.' AS ringkasan, 'BNSP' AS sert, 1 AS unggulan, 19 AS urutan UNION ALL
  SELECT 'konstruksi', 'Scaffolding Inspector', 'scaffolding-inspector', 'Inspeksi dan sertifikasi perancah (scaffolding) di proyek.', 'Kemnaker RI', 1, 20 UNION ALL
  SELECT 'offshore', 'Basic Offshore Safety Induction', 'basic-offshore-safety-induction', 'Induksi keselamatan dasar untuk pekerja lepas pantai.', 'Offshore', 1, 21
) t JOIN `tab_training_kategori` k ON k.`slug_kategori` = t.`kat`;

-- Sertifikasi per training (dipakai filter Kemnaker / BNSP / Offshore)
UPDATE `tab_training` SET `sertifikasi` = 'BNSP' WHERE `slug_training` IN ('auditor-smk3', 'ahli-k3-listrik');

-- ---------- Konten & harga contoh (hanya baris yang masih kosong) ----------
UPDATE `tab_training` SET
  `deskripsi`   = COALESCE(NULLIF(`deskripsi`, ''),   CONCAT('Program ', `judul_training`, ' dirancang untuk membekali peserta dengan pengetahuan, keterampilan, dan sikap kerja aman sesuai regulasi K3 yang berlaku di Indonesia. Dibawakan oleh instruktur berpengalaman dengan studi kasus industri nyata.')),
  `tujuan`      = COALESCE(NULLIF(`tujuan`, ''),      'Memahami dasar hukum dan regulasi K3 terkini\nMampu mengidentifikasi bahaya dan menilai risiko di tempat kerja\nMampu menerapkan prosedur kerja aman dan pengendalian risiko\nMemenuhi persyaratan kompetensi untuk sertifikasi'),
  `materi`      = COALESCE(NULLIF(`materi`, ''),      'Regulasi dan perundangan K3\nIdentifikasi bahaya, penilaian dan pengendalian risiko\nProsedur kerja aman dan APD\nTanggap darurat dan investigasi insiden\nPraktik lapangan dan studi kasus\nUjian akhir dan evaluasi'),
  `persyaratan` = COALESCE(NULLIF(`persyaratan`, ''), 'Fotokopi KTP\nPas foto 3x4 (2 lembar)\nFotokopi ijazah terakhir\nSurat keterangan sehat'),
  `fasilitas`   = COALESCE(NULLIF(`fasilitas`, ''),   'Sertifikat resmi\nModul dan materi pelatihan\nSnack dan makan siang\nInstruktur bersertifikat\nAlat tulis dan tas peserta\nKonsultasi pasca pelatihan'),
  `durasi`      = COALESCE(NULLIF(`durasi`, ''),      '5 hari'),
  `harga_normal`     = COALESCE(`harga_normal`, 2500000 + (`id_training` MOD 5) * 500000),
  `harga_earlybird`  = COALESCE(`harga_earlybird`, 2000000 + (`id_training` MOD 5) * 500000),
  `earlybird_sampai` = COALESCE(`earlybird_sampai`, DATE_ADD(CURDATE(), INTERVAL 45 DAY));

-- FAQ default (satu set per training yang belum punya FAQ)
INSERT INTO `tab_training_faq` (`id_training`, `pertanyaan`, `jawaban`, `urutan`)
SELECT t.`id_training`, f.`q`, f.`a`, f.`u`
FROM `tab_training` t
JOIN (
  SELECT 'Apakah sertifikat diakui secara resmi?' AS q, 'Ya. Sertifikat diterbitkan sesuai ketentuan lembaga penyelenggara dan dapat diverifikasi.' AS a, 1 AS u UNION ALL
  SELECT 'Apakah bisa mendaftar secara berkelompok?', 'Bisa. Isi jumlah peserta pada form pendaftaran atau hubungi kami untuk penawaran khusus perusahaan.', 2 UNION ALL
  SELECT 'Bagaimana cara pembayaran?', 'Transfer bank atau invoice perusahaan. Detail dikirim setelah pendaftaran dikonfirmasi tim kami.', 3
) f
WHERE NOT EXISTS (SELECT 1 FROM `tab_training_faq` x WHERE x.`id_training` = t.`id_training`);

-- ---------- Batch contoh (2 per training) ----------
INSERT IGNORE INTO `tab_training_jadwal` (`id_training`, `kode_batch`, `tgl_mulai`, `tgl_selesai`, `lokasi`, `kuota`, `status`, `instruktur`)
SELECT t.`id_training`, CONCAT('B', LPAD(t.`id_training`, 2, '0'), '-', b.`n`),
       DATE_ADD(CURDATE(), INTERVAL (b.`off` + (t.`id_training` MOD 7)) DAY),
       DATE_ADD(CURDATE(), INTERVAL (b.`off` + (t.`id_training` MOD 7) + 4) DAY),
       b.`lokasi`, 25, 'buka', 'Tim Instruktur HSEO'
FROM `tab_training` t
JOIN (
  SELECT 1 AS n, 14 AS off, 'Jakarta' AS lokasi UNION ALL
  SELECT 2, 42, 'Bandung'
) b;

-- ---------- Banner, statistik, testimoni ----------
INSERT INTO `tab_banner` (`tipe`, `judul`, `subjudul`, `label_tombol`, `link`, `urutan`)
SELECT * FROM (
  SELECT 'hero' AS tipe, 'Pelatihan K3 Bersertifikat, Kerja Lebih Aman' AS judul, 'PJK3 resmi Kemnaker RI. Instruktur berpengalaman, jadwal fleksibel, sertifikat diakui.' AS subjudul, 'Lihat Jadwal' AS label_tombol, 'jadwal' AS link, 1 AS urutan UNION ALL
  SELECT 'earlybird', 'Early Bird: hemat hingga Rp 500.000', 'Daftar sebelum kuota batch awal habis dan dapatkan harga spesial.', 'Daftar Sekarang', 'daftar', 1 UNION ALL
  SELECT 'promo', 'Paket Perusahaan', 'Diskon khusus untuk 5 peserta atau lebih dari satu perusahaan.', 'Konsultasi', 'kontak', 1
) x WHERE NOT EXISTS (SELECT 1 FROM `tab_banner`);

INSERT INTO `tab_statistik` (`label`, `nilai`, `akhiran`, `urutan`)
SELECT * FROM (
  SELECT 'Alumni Terlatih' AS label, 12500 AS nilai, '+' AS akhiran, 1 AS urutan UNION ALL
  SELECT 'Perusahaan Mitra', 480, '+', 2 UNION ALL
  SELECT 'Program Pelatihan', 21, '', 3 UNION ALL
  SELECT 'Tingkat Kepuasan', 98, '%', 4
) x WHERE NOT EXISTS (SELECT 1 FROM `tab_statistik`);

INSERT INTO `tab_testimonial` (`nama`, `jabatan`, `perusahaan`, `isi`, `rating`, `urutan`)
SELECT * FROM (
  SELECT 'Andi Pratama' AS nama, 'HSE Officer' AS jabatan, 'PT Karya Mandiri' AS perusahaan, 'Materi runtut, instruktur sangat paham kondisi lapangan. Sertifikat keluar tepat waktu.' AS isi, 5 AS rating, 1 AS urutan UNION ALL
  SELECT 'Siti Rahmawati', 'Supervisor K3', 'PT Nusa Energi', 'Praktiknya banyak dan relevan dengan pekerjaan kami. Proses pendaftaran juga mudah.', 5, 2 UNION ALL
  SELECT 'Budi Santoso', 'Manager Operasional', 'CV Sinar Konstruksi', 'Kami kirim 8 karyawan sekaligus, semua puas. Tim admin responsif.', 4, 3
) x WHERE NOT EXISTS (SELECT 1 FROM `tab_testimonial`);

-- Halaman pendaftaran (meta)
CREATE TABLE IF NOT EXISTS `tab_daftar_page` LIKE `tab_training_page`;
INSERT INTO `tab_daftar_page` (`title`, `meta_keyword`, `meta_desc`)
SELECT 'HSEO - Daftar Pelatihan', 'daftar pelatihan K3, HSEO', 'Form pendaftaran pelatihan K3 HSEO.'
WHERE NOT EXISTS (SELECT 1 FROM `tab_daftar_page`);
